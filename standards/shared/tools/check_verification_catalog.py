#!/usr/bin/env python3
"""Validate rule identities, source anchors, tool references, and coverage."""

from __future__ import annotations

import argparse
from collections import Counter
import json
from pathlib import Path
import re

RULE_ID = re.compile(r"[A-Z][A-Z0-9]*-[0-9]{3}")
MAX_BYTES = 16 * 1024 * 1024
COVERAGE = {"pending", "partial", "complete"}
METHODS = {"automated", "partial", "manual"}
IMPLEMENTATIONS = {"existing", "planned", "project-specific"}
SEVERITIES = {"blocking", "review"}


def safe_file(root: Path, relative: str) -> Path:
    """Resolve a nonempty relative path inside the approved root."""
    path = Path(relative)
    if path.is_absolute() or not relative.strip():
        raise ValueError("Expected a relative file path")
    resolved = (root / path).resolve()
    if not resolved.is_relative_to(root):
        raise ValueError("Path leaves the approved root")
    if not resolved.is_file():
        raise ValueError(f"Missing file: {relative}")
    return resolved


def read_text(path: Path) -> str:
    """Read bounded UTF-8 input without executing its contents."""
    with path.open("rb") as stream:
        data = stream.read(MAX_BYTES + 1)
    if len(data) > MAX_BYTES:
        raise ValueError(f"Oversized file: {path.name}")
    return data.decode("utf-8")


def inventory_paths(root: Path) -> set[str]:
    """Locate authoritative framework Markdown sources, not templates or tools."""
    paths = {"AGENTS.md", "START_HERE.md"}
    for file in (root / "framework/standards").rglob("*.md"):
        relative = file.relative_to(root)
        if "templates" not in relative.parts and "tools" not in relative.parts:
            paths.add(relative.as_posix())
    for file in (root / "framework/skills").glob("*/SKILL.md"):
        paths.add(file.relative_to(root).as_posix())
    return paths


def check_sources(root: Path, entries: list[dict]) -> tuple[dict, list[str]]:
    """Validate source coverage metadata and read referenced documents."""
    sources: dict[str, tuple[str, str]] = {}
    failures: list[str] = []
    for entry in entries:
        path, coverage = entry["path"], entry["coverage"]
        if path in sources:
            failures.append(f"Duplicate source: {path}")
            continue
        if coverage not in COVERAGE:
            failures.append(f"Invalid source coverage: {path}")
        sources[path] = (coverage, read_text(safe_file(root, path)))
    return sources, failures


def check_rule(root: Path, rule: dict, sources: dict) -> list[str]:
    """Validate one active or retired rule without running its tool."""
    identifier = rule["id"]
    findings: list[str] = []
    if not RULE_ID.fullmatch(identifier):
        findings.append(f"Invalid rule ID: {identifier}")
    if rule.get("status") == "retired":
        if not rule.get("retirement_reason", "").strip():
            findings.append(f"{identifier}: missing retirement reason")
        return findings
    if rule.get("status") != "active":
        findings.append(f"{identifier}: invalid rule status")
    source = rule["source"]
    anchor = rule["anchor"]
    if source not in sources:
        findings.append(f"{identifier}: source not inventoried: {source}")
    elif not anchor.strip() or anchor not in sources[source][1]:
        findings.append(f"{identifier}: source text changed or missing")
    if rule["verification"] not in METHODS:
        findings.append(f"{identifier}: invalid verification capability")
    if rule["implementation"] not in IMPLEMENTATIONS:
        findings.append(f"{identifier}: invalid implementation status")
    if rule["severity"] not in SEVERITIES:
        findings.append(f"{identifier}: invalid severity")
    for field in ("method", "limitations"):
        if not rule[field].strip():
            findings.append(f"{identifier}: missing {field}")
    tool = rule.get("tool")
    if tool:
        try:
            safe_file(root, tool)
        except ValueError as error:
            findings.append(f"{identifier}: {error}")
    if rule["implementation"] == "existing" and not tool:
        findings.append(f"{identifier}: missing existing tool reference")
    return findings


def inspect(root: Path, catalog: dict, full_inventory: bool) -> dict:
    """Return mapping defects and honest counts of mapped and pending coverage."""
    failures: list[str] = []
    if catalog["schema_version"] != 1:
        failures.append("Unsupported catalog schema version")
    sources, source_failures = check_sources(root, catalog["sources"])
    failures.extend(source_failures)
    if full_inventory:
        actual = inventory_paths(root)
        for path in sorted(actual - sources.keys()):
            failures.append(f"Source not inventoried: {path}")
        for path in sorted(sources.keys() - actual):
            failures.append(f"Unexpected source in inventory: {path}")
    identifiers: set[str] = set()
    active_sources: Counter = Counter()
    capabilities: Counter = Counter()
    implementations: Counter = Counter()
    for rule in catalog["rules"]:
        identifier = rule["id"]
        if identifier in identifiers:
            failures.append(f"Duplicate rule ID: {identifier}")
        identifiers.add(identifier)
        failures.extend(check_rule(root, rule, sources))
        if rule.get("status") == "active":
            active_sources[rule["source"]] += 1
            capabilities[rule["verification"]] += 1
            implementations[rule["implementation"]] += 1
    for rule in catalog["rules"]:
        successor = rule.get("replaced_by")
        if successor and (successor not in identifiers or successor == rule["id"]):
            failures.append(f"{rule['id']}: invalid replacement ID")
    for path, (coverage, _) in sources.items():
        if coverage == "pending" and active_sources[path]:
            failures.append(f"Pending source has mapped rules: {path}")
        if coverage in {"partial", "complete"} and not active_sources[path]:
            failures.append(f"Mapped source has no active rules: {path}")
    pending = sorted(path for path, (state, _) in sources.items() if state != "complete")
    return {
        "status": "FAIL" if failures else "CHECKED",
        "failures": failures,
        "source_counts": dict(Counter(state for state, _ in sources.values())),
        "verification_counts": dict(capabilities),
        "implementation_counts": dict(implementations),
        "incomplete_sources": pending,
        "scope": "Catalog consistency only; no rule execution or compliance verified.",
    }


def main() -> int:
    """Print compact results and return a nonzero status for invalid mappings."""
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--root", type=Path, default=Path("."))
    parser.add_argument("--catalog", required=True)
    parser.add_argument("--full-inventory", action="store_true")
    parser.add_argument("--json", action="store_true")
    args = parser.parse_args()
    try:
        root = args.root.resolve()
        catalog = json.loads(read_text(safe_file(root, args.catalog)))
        result = inspect(root, catalog, args.full_inventory)
    except (OSError, ValueError, TypeError, KeyError, AttributeError) as error:
        result = {"status": "FAIL", "failures": [str(error)]}
    if args.json:
        print(json.dumps(result, indent=2))
    else:
        print(f"{result['status']}: {len(result['failures'])} mapping defects.")
        for key in ("source_counts", "verification_counts", "implementation_counts"):
            if key in result:
                print(f"{key}: {result[key]}")
        for failure in result["failures"]:
            print(f"- {failure}")
        print("Catalog validation does not execute the mapped checks.")
    return 1 if result["status"] == "FAIL" else 0


if __name__ == "__main__":
    raise SystemExit(main())
