#!/usr/bin/env python3
"""Check repository documentation against an approved plan and resolved inventory."""

from __future__ import annotations

import argparse
import hashlib
import json
from pathlib import Path
import re
from urllib.parse import unquote, urlsplit

ROLES = {
    "readme": "README.md",
    "install": "INSTALL.md",
    "changelog": "CHANGELOG.md",
    "license": "LICENSE",
    "notices": "THIRD_PARTY_NOTICES.md",
    "dependencies": "DEPENDENCY_REGISTER.md",
    "project_map": "PROJECT_MAP.md",
    "contributing": "CONTRIBUTING.md",
    "security": "SECURITY.md",
    "user_guide": "docs/user-guide/README.md",
    "administration": "docs/administration/README.md",
    "api_guide": "docs/api/README.md",
}
ALWAYS_REQUIRED = {"readme", "license", "dependencies", "project_map"}
MAX_BYTES = 16 * 1024 * 1024
LINK = re.compile(r"!?\[[^\]]*\]\(([^)\s]+)(?:\s+[^)]*)?\)")
HEADING = re.compile(r"^#{1,6}\s+(.+?)\s*#*\s*$")


def safe_path(root: Path, relative: str) -> Path:
    """Resolve a project-relative path without reading outside the project."""
    path = Path(relative)
    if path.is_absolute() or not relative.strip():
        raise ValueError("Expected a project-relative path")
    resolved = (root / path).resolve()
    if not resolved.is_relative_to(root):
        raise ValueError("Path leaves the project root")
    return resolved


def read_text(path: Path) -> str:
    """Read a bounded UTF-8 file without executing its contents."""
    if not path.is_file() or path.stat().st_size > MAX_BYTES:
        raise ValueError(f"Missing, nonregular, or oversized file: {path.name}")
    with path.open("rb") as stream:
        data = stream.read(MAX_BYTES + 1)
    if len(data) > MAX_BYTES:
        raise ValueError(f"Oversized file: {path.name}")
    return data.decode("utf-8")


def markdown_lines(content: str) -> list[str]:
    """Exclude fenced examples from heading and link checks."""
    lines: list[str] = []
    fence = ""
    for raw in content.splitlines():
        line = raw.strip()
        if line.startswith(("~~~", "\x60\x60\x60")):
            marker = line[:3]
            if not fence:
                fence = marker
            elif fence == marker:
                fence = ""
        elif not fence:
            lines.append(line)
    return lines


def inspect_document(
    root: Path, relative: str, sections: list[str]
) -> tuple[str, list[str]]:
    """Check one document for required headings and local link targets."""
    path = safe_path(root, relative)
    content = read_text(path)
    failures: list[str] = []
    if not content.strip():
        failures.append(f"{relative}: empty document")
    if path.suffix.lower() != ".md":
        return content, failures
    lines = markdown_lines(content)
    headings = {match.group(1).casefold() for line in lines
                if (match := HEADING.match(line))}
    for section in sections:
        if section.casefold() not in headings:
            failures.append(f"{relative}: missing heading {section}")
    for line in lines:
        for match in LINK.finditer(line):
            target = urlsplit(match.group(1))
            if target.scheme or target.netloc or not target.path:
                continue
            try:
                link = safe_path(root, str(path.parent.relative_to(root) /
                                           unquote(target.path)))
                if not link.exists():
                    failures.append(f"{relative}: broken link {target.path}")
            except ValueError:
                failures.append(f"{relative}: local link leaves project")
    return content, failures


def inspect_plan(root: Path, plan: dict) -> tuple[dict[str, str], list[str]]:
    """Check applicable documents and require reasons for exclusions."""
    contents: dict[str, str] = {}
    failures: list[str] = []
    documents = plan["documents"]
    for role in ROLES:
        entry = documents.get(role)
        if not isinstance(entry, dict):
            failures.append(f"Missing document decision: {role}")
            continue
        if entry.get("applicable") is False:
            if role in ALWAYS_REQUIRED or not entry.get("reason", "").strip():
                failures.append(f"Invalid document exclusion: {role}")
            continue
        if entry.get("applicable") is not True:
            failures.append(f"Missing applicability decision: {role}")
            continue
        relative = entry.get("path", ROLES[role])
        sections = entry.get("sections", [])
        if role == "readme" and not sections:
            failures.append("README heading requirements are missing")
        if not isinstance(sections, list) or not all(
            isinstance(section, str) and section.strip() for section in sections
        ):
            failures.append(f"Invalid section requirements: {role}")
            continue
        try:
            content, findings = inspect_document(root, relative, sections)
        except (OSError, ValueError) as error:
            failures.append(f"{role}: {error}")
            continue
        contents[role] = content
        failures.extend(findings)
    return contents, failures


def table_rows(content: str) -> dict[tuple[str, str], dict[str, str]]:
    """Read inventory rows by named Markdown table columns."""
    records: dict[tuple[str, str], dict[str, str]] = {}
    header: list[str] = []
    for line in markdown_lines(content):
        if not line.startswith("|") or not line.endswith("|"):
            header = []
            continue
        cells = [cell.strip().strip("\x60") for cell in line[1:-1].split("|")]
        if "Name" in cells and "Resolved version" in cells:
            header = cells
            continue
        if not header or len(cells) != len(header):
            continue
        if all(re.fullmatch(r":?-{3,}:?", cell) for cell in cells):
            continue
        record = dict(zip(header, cells))
        key = (record["Name"], record["Resolved version"])
        if key in records:
            raise ValueError(f"Duplicate inventory record: {key[0]}")
        records[key] = record
    return records


def check_source_hashes(root: Path, plan: dict, inventory: dict) -> list[str]:
    """Detect inventory evidence that does not match selected source files."""
    sources = inventory["sources"]
    expected = set(plan["dependency_sources"])
    failures: list[str] = []
    if set(sources) != expected:
        failures.append("Inventory source coverage differs from the approved plan")
    for relative, digest in sources.items():
        path = safe_path(root, relative)
        # Hash bounded source bytes without changing line endings.
        if not path.is_file() or path.stat().st_size > MAX_BYTES:
            failures.append(f"Missing or oversized inventory source: {relative}")
            continue
        with path.open("rb") as stream:
            data = stream.read(MAX_BYTES + 1)
        if len(data) > MAX_BYTES or hashlib.sha256(data).hexdigest() != digest:
            failures.append(f"Stale inventory source: {relative}")
    return failures


def check_inventory(
    root: Path, plan: dict, contents: dict[str, str]
) -> tuple[list[str], list[str]]:
    """Compare resolved direct components and recorded notice obligations."""
    relative = plan.get("inventory")
    if not relative:
        return [], ["Resolved dependency inventory is not supplied"]
    inventory = json.loads(read_text(safe_path(root, relative)))
    failures = check_source_hashes(root, plan, inventory)
    gaps: list[str] = []
    register = table_rows(contents.get("dependencies", ""))
    notices = table_rows(contents.get("notices", ""))
    seen: set[tuple[str, str]] = set()
    direct_count = 0
    if inventory["components"] and not inventory["sources"]:
        gaps.append("Resolved component source evidence is missing")
    for component in inventory["components"]:
        name, version = component["name"], component["version"]
        key = (name, version)
        if key in seen:
            failures.append(f"Duplicate resolved component: {name}")
        seen.add(key)
        if not name.strip() or not version.strip():
            failures.append("Incomplete resolved component identity")
            continue
        if not isinstance(component.get("direct"), bool):
            gaps.append(f"Direct dependency classification missing: {name}")
        license_id = component.get("license")
        if not license_id or license_id in {"UNKNOWN", "NOASSERTION"}:
            gaps.append(f"License not verified: {name}")
        if component.get("direct") is True:
            direct_count += 1
            row = register.get(key)
            if row is None:
                failures.append(f"Missing dependency or version: {name} {version}")
            else:
                if license_id and row.get("License") != license_id:
                    failures.append(f"License record differs: {name}")
                if not row.get("Notice obligations"):
                    failures.append(f"Missing notice review record: {name}")
        notice_required = component.get("notice_required")
        if notice_required is True and key not in notices:
            failures.append(f"Missing required notice record: {name} {version}")
        elif not isinstance(notice_required, bool):
            gaps.append(f"Notice applicability not verified: {name}")
    none_recorded = any(key[0] == "None" for key in register)
    if direct_count == 0 and not none_recorded:
        failures.append("Register must record None when there are no direct dependencies")
    if direct_count and none_recorded:
        failures.append("Register contains None and direct dependencies")
    for key in register:
        if key[0] != "None" and key not in seen:
            failures.append(f"Register entry absent from resolved inventory: {key[0]}")
    return failures, gaps


def main() -> int:
    """Report compact mechanical findings without changing project files."""
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--root", type=Path, default=Path("."))
    parser.add_argument("--plan", required=True)
    parser.add_argument("--json", action="store_true")
    args = parser.parse_args()
    failures: list[str] = []
    gaps: list[str] = []
    try:
        root = args.root.resolve()
        plan = json.loads(read_text(safe_path(root, args.plan)))
        contents, failures = inspect_plan(root, plan)
        inventory_failures, gaps = check_inventory(root, plan, contents)
        failures.extend(inventory_failures)
    except (OSError, ValueError, KeyError, TypeError, AttributeError) as error:
        failures.append(f"Invalid documentation input: {error}")
    status = "FAIL" if failures else ("NOT_VERIFIED" if gaps else "CHECKED")
    result = {
        "status": status, "failures": failures, "not_verified": gaps,
        "scope": "Mechanical checks only; installation, source fidelity, and "
                 "license compliance require independent verification.",
    }
    if args.json:
        print(json.dumps(result, indent=2))
    else:
        print(f"{status}: {len(failures)} failures; {len(gaps)} unverified items.")
        for finding in failures + gaps:
            print(f"- {finding}")
        print(result["scope"])
    return {"CHECKED": 0, "FAIL": 1, "NOT_VERIFIED": 2}[status]


if __name__ == "__main__":
    raise SystemExit(main())
