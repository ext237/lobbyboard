# QA document template

Use [shared documentation](../documentation.md) for names, locations, and review rules.

## Record

Record the permanent ID, document status, source references and revisions, and approval evidence.
Record the writing reviewer and result separately.
Mark unapproved drafts with an explicit Draft or Incomplete status.
Do not use these documents as development or acceptance authority until status approval and writing checks are complete.

## Coverage

List covered requirements and acceptance criteria.
Identify coverage gaps and recommended additions.

## Test cases

Give each case a stable ID.
Record prerequisites, synthetic test data, environment, and actor identity, role, scope, and effective permissions.
Write one action per step and use the approved project terms.
State expected output, denial, side effects, and error behavior.
Link actual executable test names or record NOT IMPLEMENTED.
List required human checks or explain why they are inapplicable.
Include applicable success, boundary, failure, recovery, and regression behavior.

## Execution evidence

Record the case revision, tested revision, environment, command or steps, observed result, status, and evidence link.
Use PASS, FAIL, BLOCKED, or NOT RUN.
Link confirmed failures to the permanent requirement-linked defect record and current attempt.
Link other review findings and follow-up work as applicable.
Append the actual retest result to the defect history.
Keep execution records separate from permanent case definitions.
Preserve expected behavior when a test fails.
Use [test execution](../test-execution.md) and its structured result schema for execution records.
Add suite membership and a link from the regression index.

## Open Items

Record each item's ID, affected behavior, recommendation, reason, consequence, and decision status.
Write None when there are no open items.
