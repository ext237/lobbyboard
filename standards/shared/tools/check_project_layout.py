#!/usr/bin/env python3
"""Find common file layout conflicts without changing repository files."""

from __future__ import annotations

import os
import re
import subprocess
import sys
from collections import defaultdict
from pathlib import Path

SKIP_DIRS = {
    '.git', '.venv', '.tox', '.mypy_cache', '.pytest_cache', '__pycache__',
    'node_modules', 'vendor', '.build', '.next', '.nuxt', '.idea', '.vscode',
    'obj', 'dist', 'build', 'DerivedData', 'coverage', '.turbo',
}
# Check bin/ directories because they may contain first-party CLI source.
ALIASES = (
    frozenset({'img', 'images', 'image', 'pics', 'pictures'}),
    frozenset({'css', 'styles', 'style'}),
    frozenset({'js', 'javascript', 'scripts'}),
    frozenset({'doc', 'docs', 'documentation'}),
    frozenset({'test', 'tests', '__tests__'}),
)
SUSPICIOUS_FILES = re.compile(r'(^|[-_.])(copy|final[0-9]*|old|temp|backup)([-_.]|$)', re.I)
SUSPICIOUS_SUFFIX = re.compile(r'[-_.](new|tmp)$', re.I)


def scan(root: Path) -> tuple[list[str], list[str], int]:
    failures: list[str] = []
    reviews: list[str] = []
    checked = 0
    parents: dict[Path, list[str]] = defaultdict(list)
    lower_names: dict[tuple[str, str], str] = {}
    tracked = tracked_paths(root)

    for dirpath, dirs, filenames in os.walk(root, followlinks=False):
        here = Path(dirpath)
        rel_dir = here.relative_to(root)
        # Do not hide generic project directories based on a framework-specific name.
        dirs[:] = [d for d in dirs if d not in SKIP_DIRS]

        names = dirs + filenames
        for name in names:
            rel = str(rel_dir / name)
            normalized = name.casefold()
            key = (str(rel_dir).casefold(), normalized)
            if key in lower_names and lower_names[key] != name:
                failures.append(f'Case collision: {rel_dir / lower_names[key]} and {rel}')
            lower_names[key] = name
            checked += 1
            if (SUSPICIOUS_FILES.search(Path(name).stem) or
                    SUSPICIOUS_SUFFIX.search(Path(name).stem)) and name not in {'README.md'}:
                reviews.append(f'Unclear filename: {rel}')
            if name in filenames and name.endswith('.log'):
                if 'tests' not in rel_dir.parts and 'fixtures' not in rel_dir.parts:
                    if tracked is None or Path(rel) in tracked:
                        failures.append(f'Runtime log in source tree: {rel}')
            if name in filenames and name == '.env':
                if tracked is not None and Path(rel) in tracked:
                    failures.append(f'Credentials file tracked in source tree: {rel}')
                else:
                    reviews.append(f'Review local credentials file: {rel}; confirm it is not published')
        parents[rel_dir] += dirs

    for parent, names in parents.items():
        lowercase = {name.casefold() for name in names if not name.endswith('.xcassets')}
        for aliases in ALIASES:
            overlap = lowercase & aliases
            if len(overlap) > 1:
                reviews.append(f'Review duplicate directory roles under {parent}: {", ".join(sorted(overlap))}')
        # Similar owners can be valid in a mixed-language workspace.
        for aliases in (
            {'src', 'source', 'sources'},
            {'helper', 'helpers', 'utils', 'utilities', 'common', 'shared'},
        ):
            overlap = lowercase & aliases
            if len(overlap) > 1:
                reviews.append(f'Review overlapping directory roles under {parent}: {", ".join(sorted(overlap))}')
        # Native Assets/ and Assets.xcassets can coexist with feature folders.
        if 'assets' in lowercase and lowercase & {'img', 'images', 'pictures', 'pics'}:
            reviews.append(f'Review competing asset owners under {parent}')

    return sorted(set(failures)), sorted(set(reviews)), checked


def tracked_paths(root: Path) -> set[Path] | None:
    """Return tracked relative paths, or None for a directory without Git."""
    if not (root / '.git').exists():
        return None
    try:
        result = subprocess.run(
            ['git', '-C', str(root), 'ls-files', '-z'],
            check=True, capture_output=True, timeout=15,
        )
        return {Path(p.decode('utf-8', 'surrogateescape'))
                for p in result.stdout.split(b'\0') if p}
    except (OSError, subprocess.CalledProcessError, subprocess.TimeoutExpired):
        return None


def main() -> int:
    if len(sys.argv) > 2:
        print('Usage: python3 standards/shared/tools/check_project_layout.py [project-root]')
        return 2
    root = Path(sys.argv[1] if len(sys.argv) == 2 else '.').resolve()
    if not root.is_dir():
        print(f'FAIL: Project directory is missing: {root}')
        return 1
    failures, reviews, count = scan(root)
    for finding in failures:
        print(f'FAIL: {finding}')
    for finding in reviews:
        print(f'REVIEW: {finding}')
    if failures:
        print(f'FAIL: {len(failures)} blocking issues; checked {count} paths')
        return 1
    if reviews:
        print(f'NOT VERIFIED: {len(reviews)} layout findings need review; checked {count} paths')
        return 2
    print(f'PASS: Generic file-layout checks; checked {count} paths')
    print('NOT VERIFIED: Native technology layout requires independent review')
    return 0


if __name__ == '__main__':
    raise SystemExit(main())
