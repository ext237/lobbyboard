#!/usr/bin/env python3
"""Check technical Markdown for measurable writing and structure defects."""

from __future__ import annotations

import argparse
import json
from pathlib import Path
import re
import sys

INLINE_CODE = re.compile(r"`[^`]*`")
LINK = re.compile(r"\[([^]]+)\]\([^)]*\)")
URL = re.compile(r"https?://\S+")
WORD = re.compile(r"[A-Za-z0-9][A-Za-z0-9'_-]*")
NUMBERED_STEP = re.compile(r"^\s*\d+\.\s+")
LIST_STEP = re.compile(
    r"^\s*[-*]\s+(?:\*\*)?(?:Read|Write|Use|Add|Set|Run|Do|Create|Give|Record|Test|"
    r"Keep|Make|Start|Stop|Open|Move|Save|Check|Confirm|Verify|Apply|Include|Remove|"
    r"Store|Link|Mark|Load|Report|Treat|Compare|Require|Prefer|Define|Put|Never|"
    r"Do not|Must|Must not|Select|Review|Reject|Show|Protect|Avoid|Return|Handle|"
    r"Install|Commit|Validate|Document|Limit|Inspect|Enable|Disable)\b",
    re.IGNORECASE,
)
SENTENCE_BOUNDARY = re.compile(r"(?<=[.!?])\s+(?=[A-Z0-9*`])")
EXCLUDED_DIRS = frozenset({
    ".git", ".venv", "node_modules", "dist", "build", "__pycache__", "vendor",
})
UNCLEAR = re.compile(r"\b(?:simply|obviously|just|etc\.|as needed|easy to|clearly)\b", re.I)
PLACEHOLDER = re.compile(r"\b(?:TODO|TBD|TBC|lorem ipsum)\b", re.I)


def draft_reason(path: Path) -> str | None:
    """Identify explicit whole-document status markers."""
    if any(part.casefold() in {"draft", "drafts", "incomplete"} for part in path.parts[:-1]):
        return "draft/incomplete directory"
    if re.search(r"(?:^|[-_. ])(?:draft|incomplete)(?:$|[-_. ])", path.stem, re.I):
        return "draft/incomplete filename"
    lines = path.read_text(encoding="utf-8").splitlines()
    frontmatter = bool(lines and lines[0].strip() == "---")
    fence = None
    for number, raw in enumerate(lines):
        line = raw.strip()
        if frontmatter:
            if number and line == "---":
                frontmatter = False
            elif number and re.match(r"""^status\s*:\s*['"]?(?:draft|incomplete)\b""", line, re.I):
                return "draft/incomplete front matter"
            continue
        if line.startswith(("~" * 3, chr(96) * 3)):
            marker = line[:3]
            if fence is None:
                fence = marker
            elif fence == marker:
                fence = None
            continue
        if fence is not None:
            continue
        if re.match(r"^#{2,6}\s", line):
            if re.fullmatch(r"##\s+(?:Record|Document status|Status)", line, re.I):
                continue
            break
        if re.match(r"^#\s+(?:draft|incomplete)\s*:\s", line, re.I) or re.match(
            r"^#\s+.*(?:\((?:draft|incomplete)\)|\[(?:draft|incomplete)\]|[-:]\s*(?:draft|incomplete))\s*$", line, re.I
        ):
            return "draft/incomplete title"
        marker = line.replace("**", "").replace("__", "")
        if re.match(r"""^(?:document\s+)?status\s*:\s*['"]?(?:draft|incomplete)\b""", marker, re.I):
            return "draft/incomplete status"
        if re.match(r"^(?:draft|incomplete)\s*(?:[:.]|$)", marker, re.I) and line.startswith("**"):
            return "draft/incomplete status"
    return None


def markdown_files(inputs: list[str]) -> tuple[list[Path], list[str]]:
    """Find Markdown sources and reject missing requested paths."""
    found: set[Path] = set()
    failures: list[str] = []
    for name in inputs:
        location = Path(name)
        if not location.exists():
            failures.append(f"Missing writing-check path: {name}")
            continue
        if location.is_file() and location.suffix.lower() != ".md":
            failures.append(f"Unsupported writing-check file: {name}")
            continue
        candidates = location.rglob("*") if location.is_dir() else [location]
        for candidate in candidates:
            if candidate.suffix.lower() == ".md" and not EXCLUDED_DIRS.intersection(candidate.parts):
                found.add(candidate)
    return sorted(found), failures


def clean_prose(line: str) -> str:
    """Remove Markdown markers without changing ordinary sentence words."""
    line = INLINE_CODE.sub("CODE", line)
    line = URL.sub("URL", line)
    line = LINK.sub(r"\1", line)
    line = re.sub(r"\*\*|__|\*", "", line)
    line = NUMBERED_STEP.sub("", re.sub(r"^\s*[-*]\s+", "", line))
    return line.strip()


def inspect_file(path: Path, profile: str = "controlled") -> tuple[list[str], list[str]]:
    """Report measurable failures and advisory writing risks."""
    failures: list[str] = []
    warnings: list[str] = []
    fenced = False
    fence_kind = ""
    saw_title = False
    previous_heading = 0
    frontmatter = False
    for number, raw in enumerate(path.read_text(encoding="utf-8").splitlines(), start=1):
        line = raw.strip()
        if number == 1 and line == "---":
            frontmatter = True
            continue
        if frontmatter:
            if line == "---":
                frontmatter = False
            continue
        if line.startswith(("```", "~~~")):
            marker = line[:3]
            if not fenced:
                fenced = True
                fence_kind = marker
            elif marker == fence_kind:
                fenced = False
            continue
        if fenced or not line or line.startswith("<!--"):
            continue
        heading = re.match(r"^(#{1,6})\s+(.+)", line)
        if heading:
            level = len(heading.group(1))
            if level == 1:
                if saw_title:
                    failures.append(f"{path}:{number}: more than one H1 title")
                saw_title = True
            elif previous_heading and level > previous_heading + 1:
                failures.append(f"{path}:{number}: heading level skips from {previous_heading} to {level}")
            previous_heading = level
            continue
        if line.startswith("|") and line.endswith("|"):
            cells = [c.strip() for c in re.split(r"(?<!\\)\|", line)[1:-1]]
            if all(re.fullmatch(r":?-{3,}:?", c) for c in cells):
                continue
            segments = cells
        else:
            if raw.startswith("    ") or line.startswith((">", "<!--")):
                continue
            segments = [line]
        if "—" in raw:
            failures.append(f"{path}:{number}: em dash in prose")
        if PLACEHOLDER.search(raw) and "`" not in raw:
            warnings.append(f"{path}:{number}: unresolved marker needs review")
        if UNCLEAR.search(raw) and "`" not in raw:
            warnings.append(f"{path}:{number}: vague wording needs review")
        limit = 20 if NUMBERED_STEP.match(line) or LIST_STEP.match(line) else 25
        for segment in segments:
            for sentence in SENTENCE_BOUNDARY.split(clean_prose(segment)):
                words = len(WORD.findall(sentence))
                if profile == "controlled" and words > limit:
                    failures.append(f"{path}:{number}: {words} words; limit {limit}: {sentence[:120]}")
    if frontmatter:
        failures.append(f"{path}: unclosed YAML frontmatter")
    if fenced:
        failures.append(f"{path}: unclosed Markdown code fence")
    if not saw_title:
        failures.append(f"{path}: missing H1 document title")
    return failures, warnings


def main() -> int:
    """Check Markdown and return a nonzero status for measured failures."""
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("paths", nargs="*", default=["."])
    parser.add_argument("--json", action="store_true", help="Print machine-readable results")
    parser.add_argument("--fail-on-warning", action="store_true")
    parser.add_argument("--profile", choices=("general", "controlled"), default="controlled",
                        help="General prose or controlled technical documents")
    args = parser.parse_args()
    paths, failures = markdown_files(args.paths)
    warnings: list[str] = []
    exempt: list[dict[str, str]] = []
    checked = 0
    for path in paths:
        try:
            reason = draft_reason(path) if args.profile == "controlled" else None
            if reason:
                exempt.append({"path": str(path), "reason": reason})
                continue
            file_failures, file_warnings = inspect_file(path, args.profile)
            checked += 1
        except (OSError, UnicodeError) as error:
            failures.append(f"Cannot read writing-check file {path}: {error}")
            continue
        failures.extend(file_failures)
        warnings.extend(file_warnings)
    result = {
        "status": "FAIL" if failures or (warnings and args.fail_on_warning) else ("NOT_VERIFIED" if not paths else "EXEMPT" if not checked else "CHECKED"),
        "files": len(paths),
        "checked_files": checked,
        "exempt_files": exempt,
        "profile": args.profile,
        "failures": failures,
        "warnings": warnings,
        "scope": "Mechanical checks only. Official vocabulary, grammar, and meaning need independent review.",
    }
    if args.json:
        print(json.dumps(result, indent=2))
    else:
        for failure in failures:
            print(f"ERROR: {failure}", file=sys.stderr)
        for warning in warnings:
            print(f"WARNING: {warning}", file=sys.stderr)
        for item in exempt:
            print("EXEMPT: {}: {}".format(item["path"], item["reason"]))
        print(f"WRITING CHECK: {checked} checked; {len(exempt)} exempt; {len(failures)} failures; {len(warnings)} warnings.")
        print("NOT VERIFIED: official ASD-STE100 vocabulary, grammar, and complete conformance.")
    return 1 if result["status"] == "FAIL" else (2 if result["status"] == "NOT_VERIFIED" else 0)


if __name__ == "__main__":
    raise SystemExit(main())
