---
name: defect-diagnosis
description: Diagnose an observed defect from evidence, preserve requirement-linked correction history, and obtain independent verification before closure.
---

# Defect diagnosis

Resolve guide paths from the source `framework/standards/` or installed `standards/` directory.
Follow approved project paths and permissions.
Read `shared/defect-management.md`, its defect template, and the approved requirement.
Use `asd-ste100` when writing controlled test procedures or acceptance criteria.

1. Read the complete existing defect record or report a new finding to the supervisor.
2. Reproduce the failure or record why reproduction is unavailable.
3. Inspect relevant code, tests, diagnostics, contracts, and dependencies.
4. Distinguish observed evidence from hypotheses.
5. Identify the cause and record the correction plan before implementation.
6. Stop speculative work if evidence does not establish the cause.
7. Correct the authoritative source within the approved scope.
8. Record the attempt, revision, and applicable regression tests.
9. Send the record to independent QA and review owners.
10. Stop after two unsuccessful submitted corrections until the supervisor authorizes another investigation.
11. Append observed results and retain the prior history.

Do not weaken an expected result or security control to pass a test.
Do not close a defect you corrected.
