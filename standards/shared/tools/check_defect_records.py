#!/usr/bin/env python3
"""Check requirement-linked defect record names and event structure."""

from __future__ import annotations

import argparse
from datetime import datetime
import json
from pathlib import Path
import re

IDENTITY = r"REQ-[A-Z][A-Z0-9]*(?:-[A-Z0-9]+)*-\d{4,}_DEF-\d{3,}"
FILENAME = re.compile(rf"({IDENTITY.lower()})-[a-z0-9]+(?:-[a-z0-9]+)*\.md")
EVENT = re.compile(r"^### EVT-(\d{3,})\s*$", re.M)
FIELDS = {"Type", "UTC", "Actor", "Role", "Attempt", "Revision", "Evidence", "Details"}
EVENT_TYPES = {
    "REPORTED", "ASSIGNED", "DIAGNOSIS", "DIAGNOSIS_REJECTED",
    "CORRECTION_SUBMITTED", "RETEST_FAILED", "RETEST_PASSED", "RETEST_BLOCKED",
    "REVIEW_REJECTED", "REVIEW_ACCEPTED", "ESCALATED", "AUTHORIZED", "CLOSED",
    "REOPENED", "NOTE",
}
ATTEMPT_TYPES = {
    "DIAGNOSIS", "DIAGNOSIS_REJECTED", "CORRECTION_SUBMITTED", "RETEST_FAILED",
    "RETEST_PASSED", "RETEST_BLOCKED", "REVIEW_REJECTED", "REVIEW_ACCEPTED",
}
MAX_BYTES = 4 * 1024 * 1024


def read_record(root: Path, relative: str) -> tuple[Path, str]:
    """Read a bounded UTF-8 file within the selected project root."""
    path = (root / relative).resolve()
    if Path(relative).is_absolute() or not path.is_relative_to(root):
        raise ValueError("Record path leaves the selected root")
    if not path.is_file() or path.stat().st_size > MAX_BYTES:
        raise ValueError("Record missing or exceeds size limit")
    with path.open("rb") as stream:
        data = stream.read(MAX_BYTES + 1)
    if len(data) > MAX_BYTES:
        raise ValueError("Record exceeds size limit")
    return path, data.decode("utf-8")


def history(content: str) -> list[tuple[str, str]]:
    """Extract immutable event entries from the required History section."""
    match = re.search(r"^## History\s*$([\s\S]*?)(?=^## |\Z)", content, re.M)
    if match is None:
        return []
    section = match.group(1)
    headings = list(EVENT.finditer(section))
    entries = []
    for index, heading in enumerate(headings):
        end = headings[index + 1].start() if index + 1 < len(headings) else len(section)
        entries.append((heading.group(1), section[heading.start():end].strip()))
    return entries


def event_findings(number: str, entry: str, expected: int) -> list[str]:
    """Check event identity, required metadata, timestamp, and attempt form."""
    findings = []
    if int(number) != expected:
        findings.append(f"DEF-004 EVT-{number}: event numbering is not consecutive")
    pairs = re.findall(r"^- ([A-Za-z]+):[ \t]*(.*)$", entry, re.M)
    metadata = dict(pairs)
    missing = sorted(field for field in FIELDS if not metadata.get(field, "").strip())
    if missing:
        findings.append(f"DEF-004 EVT-{number}: missing fields: {', '.join(missing)}")
    if len(pairs) != len(metadata):
        findings.append(f"DEF-004 EVT-{number}: repeated event field")
    kind = metadata.get("Type")
    if kind not in EVENT_TYPES:
        findings.append(f"DEF-004 EVT-{number}: invalid event type")
    attempt = metadata.get("Attempt", "")
    if attempt != "NONE" and not re.fullmatch(r"ATT-\d{3,}", attempt):
        findings.append(f"DEF-004 EVT-{number}: invalid attempt ID")
    if kind in ATTEMPT_TYPES and (attempt == "NONE" or attempt == "ATT-000"):
        findings.append(f"DEF-004 EVT-{number}: attempt ID required")
    stamp = metadata.get("UTC", "")
    try:
        date = datetime.fromisoformat(stamp.replace("Z", "+00:00"))
        if date.utcoffset() is None or date.utcoffset().total_seconds() != 0:
            raise ValueError("Timestamp must be UTC")
    except ValueError:
        findings.append(f"DEF-004 EVT-{number}: invalid UTC timestamp")
    return findings


def inspect_record(path: Path, content: str) -> tuple[str | None, list[str]]:
    """Check one record without interpreting its diagnostic claims."""
    findings = []
    name = FILENAME.fullmatch(path.name)
    identity = name.group(1).upper() if name else None
    if identity is None or int(identity.rsplit("-", 1)[1]) == 0:
        findings.append("DEF-002: invalid requirement-linked filename")
    else:
        requirement = identity.split("_DEF-", 1)[0]
        for pattern in (
            rf"^# {re.escape(identity)}: .+\S\s*$",
            rf"^- Defect ID: {re.escape(identity)}\s*$",
            rf"^- Primary requirement: {re.escape(requirement)}\s*$",
        ):
            if not re.search(pattern, content, re.M):
                findings.append("DEF-002: title or record identity does not match filename")
    for heading in ("Record", "Observed failure", "History", "Current disposition"):
        if not re.search(rf"^## {heading}\s*$", content, re.M):
            findings.append(f"DEF-001: missing section: {heading}")
    entries = history(content)
    if not entries:
        findings.append("DEF-004: missing history events")
    for index, (number, entry) in enumerate(entries, 1):
        findings.extend(event_findings(number, entry, index))
    if entries and not re.search(r"^- Type: REPORTED\s*$", entries[0][1], re.M):
        findings.append("DEF-004: first event must be REPORTED")
    return identity, findings


def main() -> int:
    """Report structural findings and optional comparison with a prior record."""
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("records", nargs="+", help="Project-relative defect record paths")
    parser.add_argument("--root", type=Path, default=Path("."))
    parser.add_argument("--previous", help="Trusted prior record path; one current record only")
    parser.add_argument("--json", action="store_true")
    args = parser.parse_args()
    root = args.root.resolve()
    failures: list[str] = []
    identities: set[str] = set()
    if args.previous and len(args.records) != 1:
        parser.error("--previous requires exactly one current record")
    for relative in args.records:
        try:
            path, content = read_record(root, relative)
            identity, findings = inspect_record(path, content)
            if identity in identities:
                findings.append("DEF-002: duplicate defect ID in selected records")
            if identity:
                identities.add(identity)
            if args.previous:
                prior_path, prior = read_record(root, args.previous)
                previous_events = history(prior)
                if prior_path == path or prior_path.name != path.name or not previous_events:
                    findings.append("DEF-004: invalid prior record")
                elif history(content)[:len(previous_events)] != previous_events:
                    findings.append("DEF-004: prior history was removed or changed")
            failures.extend(f"{relative}: {finding}" for finding in findings)
        except (OSError, ValueError) as error:
            failures.append(f"{relative}: {error}")
    result = {
        "status": "FAIL" if failures else "CHECKED", "failures": failures,
        "records": len(args.records), "prior_comparison_requested": bool(args.previous),
        "scope": "Structure only; independent diagnosis, evidence and closure review required.",
    }
    if args.json:
        print(json.dumps(result, indent=2))
    else:
        print(f"{result['status']}: {len(failures)} findings in {len(args.records)} records.")
        for failure in failures:
            print(failure)
        print(result["scope"])
    return 1 if failures else 0


if __name__ == "__main__":
    raise SystemExit(main())
