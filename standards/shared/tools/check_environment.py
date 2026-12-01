#!/usr/bin/env python3
"""Check a target project's selected development-environment prerequisites."""

from __future__ import annotations

import argparse
import json
import shutil
import subprocess
import sys
import tempfile
from pathlib import Path


def inspect(root: Path, workflow: str, commands: list[str], paths: list[str],
            check_write: bool, check_layout: bool, ci_configs: list[str]) -> list[dict[str, str]]:
    """Return observed checks without modifying project source files."""
    results: list[dict[str, str]] = []

    def record(name: str, status: str, detail: str) -> None:
        results.append({"check": name, "status": status, "detail": detail})

    if not root.is_dir():
        record("project", "FAIL", f"Project directory not found: {root}")
        return results
    try:
        next(root.iterdir(), None)
    except OSError as error:
        record("project", "FAIL", f"Cannot list project directory: {error}")
        return results
    record("project", "PASS", f"Directory accessible: {root}")

    if workflow == "local" and not (commands or paths or check_write or check_layout):
        record("scope", "NOT_VERIFIED", "Select the project tools, installed paths, or checks to verify")

    if check_write:
        try:
            with tempfile.TemporaryFile(dir=root) as sample:
                sample.write(b"preflight\n")
        except OSError as error:
            record("write_access", "FAIL", f"Cannot create temporary file: {error}")
        else:
            record("write_access", "PASS", "Temporary write succeeded; file removed")

    for value in paths:
        supplied = Path(value)
        if supplied.is_absolute():
            record(f"required_path:{value}", "FAIL", "Use a path relative to the project root")
            continue
        candidate = (root / supplied).resolve()
        try:
            candidate.relative_to(root)
        except ValueError:
            record(f"required_path:{value}", "FAIL", "Path resolves outside project root")
            continue
        record(f"required_path:{value}", "PASS" if candidate.exists() else "NOT_VERIFIED",
               "Present" if candidate.exists() else "Required project path is missing")

    for command in commands:
        if not command.strip() or command != Path(command).name:
            record(f"required_tool:{command}", "FAIL", "Specify a tool name, not a shell command or path")
        else:
            location = shutil.which(command)
            record(f"required_tool:{command}", "PASS" if location else "NOT_VERIFIED",
                   f"Executable found: {location}; version not verified" if location else "Required executable not found")

    if workflow != "local":
        if not shutil.which("git"):
            record("git", "NOT_VERIFIED", "Git executable not found")
        else:
            try:
                result = subprocess.run(["git", "-C", str(root), "rev-parse", "--show-toplevel"],
                                        text=True, capture_output=True, timeout=15, check=False)
            except (OSError, subprocess.TimeoutExpired) as error:
                record("git", "NOT_VERIFIED", f"Cannot inspect Git working tree: {error}")
            else:
                if result.returncode != 0:
                    record("git", "NOT_VERIFIED", "Directory is not an accessible Git working tree")
                else:
                    record("git", "PASS", f"Git working tree: {result.stdout.strip()}")

    if ci_configs and workflow != "git-ci":
        record("ci_configuration", "FAIL", "--ci-config requires --workflow git-ci")
    if workflow == "git-ci":
        if not ci_configs:
            record("ci_configuration", "NOT_VERIFIED", "Name the approved CI configuration with --ci-config")
        else:
            for value in ci_configs:
                supplied = Path(value)
                candidate = (root / supplied).resolve()
                if supplied.is_absolute() or not candidate.is_relative_to(root):
                    record(f"ci_config:{value}", "FAIL", "CI configuration path must be inside the project")
                else:
                    record(f"ci_config:{value}", "PASS" if candidate.is_file() else "NOT_VERIFIED",
                           "Configuration present; CI execution not verified" if candidate.is_file()
                           else "Required CI configuration missing")

    if check_layout:
        helper = Path(__file__).resolve().with_name("check_project_layout.py")
        if not helper.is_file():
            record("layout", "NOT_VERIFIED", "Install check_project_layout.py alongside this checker")
        else:
            try:
                result = subprocess.run([sys.executable, str(helper), str(root)],
                                        text=True, capture_output=True, timeout=45, check=False)
            except (OSError, subprocess.TimeoutExpired) as error:
                record("layout", "NOT_VERIFIED", f"Layout checker unavailable: {error}")
            else:
                status = {0: "PASS", 1: "FAIL", 2: "NOT_VERIFIED"}.get(result.returncode, "NOT_VERIFIED")
                detail = (result.stdout + "\n" + result.stderr).strip()
                record("layout", status, detail[:600] or "Layout checker gave no details")

    return results


def main() -> int:
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("project", nargs="?", default=".", help="Target project root")
    parser.add_argument("--workflow", choices=("local", "git", "git-ci"), default="local")
    parser.add_argument("--require-tool", action="append", default=[], metavar="NAME")
    parser.add_argument("--require-path", action="append", default=[], metavar="RELATIVE_PATH")
    parser.add_argument("--ci-config", action="append", default=[], metavar="RELATIVE_PATH")
    parser.add_argument("--check-layout", action="store_true")
    parser.add_argument("--check-write", action="store_true")
    parser.add_argument("--json", action="store_true")
    args = parser.parse_args()
    root = Path(args.project).resolve()
    checks = inspect(root, args.workflow, args.require_tool, args.require_path,
                     args.check_write, args.check_layout, args.ci_config)
    status = ("FAIL" if any(c["status"] == "FAIL" for c in checks) else
              "NOT_VERIFIED" if any(c["status"] == "NOT_VERIFIED" for c in checks) else "PASS")
    report = {"status": status, "project": str(root), "workflow": args.workflow,
              "checks": checks,
              "limits": "Readiness only. Tool versions, native builds, tests, security, and code quality require separate verification."}
    if args.json:
        print(json.dumps(report, indent=2))
    else:
        for check in checks:
            print(f"{check['status']}: {check['check']}: {check['detail']}")
        print(f"ENVIRONMENT PREFLIGHT: {status}")
        print(report["limits"])
    return {"PASS": 0, "FAIL": 1, "NOT_VERIFIED": 2}[status]


if __name__ == "__main__":
    raise SystemExit(main())
