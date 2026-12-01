---
name: code-review
description: Independently review a code change against approved requirements, standards, tests, performance, and public contracts.
---

# Code Review

Resolve guide paths from the source `framework/standards/` or the installed `standards/` directory. Follow approved project path overrides. A missing required guide blocks the affected work.

Read `agents/dev/implementation.md`, `agents/dev/coding.md`, and the applicable technology guides.

1. Confirm independence from the author and inspect the actual diff.
2. Check requirements, naming, scope, boundaries, errors, and documentation.
3. Apply framework guide rules to the files that the framework owns.
   Do not report a language guide rule that the framework guide replaces.
   For example, do not report a missing `declare(strict_types=1);` in a WordPress plugin file.
4. Complete the review checklist in each applicable technology guide.
5. Check source comments against the comment rules in `shared/general-writing.md`.
   Report comments that a shorter or clearer form can replace without loss of meaning.
6. Inspect applicable tests and execution evidence.
7. Check security, accessibility, dependencies, and performance when applicable.
8. Run the selected code structure and native analysis checks.
9. Record findings with precise file, line, or test references.
   Follow `shared/defect-management.md` for confirmed defects.
   For a correction, independently assess root-cause evidence and append the review disposition.
10. Report unresolved findings and missing evidence to the supervisor.
11. Verify corrections against the new revision.
12. Do not approve work you authored.
