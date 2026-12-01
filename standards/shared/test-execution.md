# Test execution and evidence

Read before running assigned checks.
Use the task's verification plan and approved environment.

## Execute

1. Confirm the target, selected tools, versions, data, and required permissions.
2. Use isolated test data and credentials without production privileges.
3. Keep concurrent runs in separate workspaces and data environments.
4. Run direct tests and affected integration or regression tests.
5. Follow the native test runner's commands and exit codes.
6. Record the source revision, case revision, command, environment, observed result, and evidence location.
7. Record human judgment separately from automated results.
8. Redact protected values from diagnostic logs.

Use a commit for Git projects and a saved file manifest with content hashes for directory projects.
Evidence must identify the exact files tested.

## Handle results

Use PASS only after execution meets the expected result.
Use FAIL for an observed failure, BLOCKED for missing prerequisites, and NOT RUN for pending execution.
A required FAIL, BLOCKED, or NOT RUN result prevents acceptance.
Use NOT APPLICABLE only with a recorded reason based on the affected behavior.
Retain prior evidence with its original revision.

Save reproduction details when a check fails.
Inspect approved diagnostics, identify the cause, and reset test data before retesting.
Follow [defect management](defect-management.md) for confirmed defects.
Record the permanent defect ID and link the current attempt and tested revision.
Append the actual outcome without replacing prior results.
Keep expected behavior tied to approved requirements.
Expand regression coverage when a failure indicates wider impact.
Link each execution to stable QA or security case IDs.

## Environment

Use synthetic data and approved test targets.
Bind local-only services to loopback and check permitted Host values.
Security scans require the [security test setup](../agents/security/security-test-setup.md).
Keep active or destructive tests inside their authorized environment.
Record missing tools with a recommendation for resolving the gap.

## Structured execution records

Use [the result schema](schemas/test-result.schema.json) for machine-readable QA and security results.
New records must set schema_version to 2.
The qa_case_id field accepts the actual QA or security case ID.
Record the case revision, tested revision, runner, start time, environment, actual result, and evidence links.
Git projects supply commit_sha. Directory projects supply snapshot_manifest and snapshot_sha256.
Retain the manifest and its file hashes with the execution evidence.
Record human review separately from automated results.

For version 2, use PASS, FAIL, BLOCKED, or NOT_RUN.
A PASS requires a nonblank actual_result and at least one nonblank evidence reference.
Schema validation checks record structure. The reviewer must verify actual execution and the referenced evidence.

Existing unversioned records and explicit version 1 records retain the previous schema rules and status values.
Preserve those historical records and their source evidence.
When upgrading a record to version 2, verify its evidence and map its status accurately.
Keep legacy NOT_APPLICABLE decisions with their rationale outside a new execution record.
Use BLOCKED or NOT_RUN for unresolved legacy NOT_VERIFIED results according to the actual cause.
An accepted legacy record alone does not establish that required verification passed.
