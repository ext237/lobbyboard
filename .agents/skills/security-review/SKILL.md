---
name: security-review
description: Independently review protected boundaries, permissions, dependencies, and security test evidence in an authorized environment.
---

# Security Review

Resolve guide paths from the source `framework/standards/` or the installed `standards/` directory. Follow approved project path overrides. A missing required guide blocks the affected work.

Read `agents/security/review.md`, `agents/dev/security.md`, and applicable security setup guidance.
Use `asd-ste100` when drafting or revising security test procedures.

1. Confirm the approved scope and authorized test environment.
2. Identify actors, trust boundaries, protected data, and misuse cases.
3. Refine the applicable security checks and synthetic fixtures.
   Own independent security tests and scanner configuration.
   For web scans, follow `agents/security/security-test-setup.md`.
   Verify the authorized target, authentication, scan coverage, and report.
4. Execute approved checks and record actual results.
5. Protect credentials and sensitive evidence.
6. Link findings to requirements, test cases, and the tested revision.
7. Report incomplete checks and material risks.
8. Verify corrections independently.
   Follow `shared/defect-management.md` and append evidence to the corresponding attempt.
