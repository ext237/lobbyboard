#!/usr/bin/env python3
"""Check required skill selection and installed skill manifests."""

import argparse
import json
from pathlib import Path
import re
import sys


def required_skills(catalog, assignments):
    """Return the union of skills required for all assignment types."""
    routes = catalog["required_by_assignment"]
    unknown = set(assignments) - routes.keys()
    if unknown:
        raise ValueError("Unknown assignment types: " + ", ".join(sorted(unknown)))
    return sorted({skill for assignment in assignments for skill in routes[assignment]})


def inspect_skill(path, name):
    """Check the required name and description in the skill front matter."""
    if not path.is_file():
        return f"Missing skill: {path}"
    text = path.read_text(encoding="utf-8")
    match = re.match(r"^---\r?\n(.*?)\r?\n---(?:\r?\n|$)", text, re.S)
    if not match:
        return f"Missing front matter: {path}"
    header = match.group(1)
    if not re.search(r"^name: " + re.escape(name) + r"$", header, re.M):
        return f"Skill name mismatch: {path}"
    if not re.search(r"^description: \S.+$", header, re.M):
        return f"Missing skill description: {path}"
    if not text[match.end():].strip():
        return f"Missing skill instructions: {path}"
    return None


def main():
    """Check assignment selections or the entire source catalog."""
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--catalog", required=True, type=Path)
    parser.add_argument("--skill-root", required=True, type=Path)
    parser.add_argument("--assignment", action="append", default=[])
    parser.add_argument("--skill", action="append", default=[])
    parser.add_argument("--all", action="store_true")
    parser.add_argument("--json", action="store_true")
    args = parser.parse_args()
    errors = []
    required = []
    selected = []
    try:
        catalog = json.loads(args.catalog.read_text(encoding="utf-8"))
        names = {item["name"] for item in catalog["skills"]}
        if len(names) != len(catalog["skills"]):
            errors.append("Duplicate skill names in the catalog")
        routed = {name for route in catalog["required_by_assignment"].values() for name in route}
        if routed - names:
            errors.append("Catalog routes contain unknown skill names")
        if args.all:
            if args.assignment or args.skill:
                raise ValueError("--all cannot be combined with assignment selections")
            required = selected = sorted(names)
        else:
            if not args.assignment:
                raise ValueError("Supply at least one assignment type or --all")
            required = required_skills(catalog, args.assignment)
            selected = sorted(set(args.skill))
            if set(required) - set(selected):
                errors.append("Missing required selections: " + ", ".join(sorted(set(required) - set(selected))))
            if set(selected) - names:
                errors.append("Unknown selected skills: " + ", ".join(sorted(set(selected) - names)))
        for name in sorted(set(selected) & names):
            if not re.fullmatch(r"[a-z0-9]+(?:-[a-z0-9]+)*", name):
                errors.append(f"Invalid skill name: {name}")
                continue
            finding = inspect_skill(args.skill_root / name / "SKILL.md", name)
            if finding:
                errors.append(finding)
    except (OSError, ValueError, KeyError, TypeError) as error:
        errors.append(str(error))
    result = {"status": "FAIL" if errors else "CHECKED", "required": required,
              "selected": selected, "errors": errors,
              "scope": "Selection and manifest checks only; model activation and output quality are not verified."}
    if args.json:
        print(json.dumps(result, indent=2))
    else:
        for error in errors:
            print(error, file=sys.stderr)
        print(result["status"] + ": " + result["scope"])
    return 1 if errors else 0


if __name__ == "__main__":
    raise SystemExit(main())
