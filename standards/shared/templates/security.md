# Security document template

Use [shared documentation](../documentation.md) for names, locations, and review rules.

## Record

Record the permanent ID, document status, source references and revisions, and approval evidence.
Record the writing reviewer and result separately.
Mark unapproved drafts with an explicit Draft or Incomplete status.
Do not use these documents as development or acceptance authority until status approval and writing checks are complete.

## Coverage and risks

List covered requirements, acceptance criteria, actors, protected data, and relevant trust boundaries.
Describe applicable misuse cases and selected project security rules.
Explain any excluded checks.

## Check cases

Give each case a stable ID.
Record authorized scope, environment, prerequisites, test data, steps, and expected results.
Identify expected denial or protection behavior where applicable.

## Evidence and findings

Record the case revision, tested revision, steps, observed result, status, and approved evidence location.
Use PASS, FAIL, BLOCKED, or NOT RUN.
For each finding, record impact, reproduction steps, recommendation, and follow-up status.
Link each confirmed defect to its permanent requirement-linked repository record.
Append independent retest or review outcomes to the corresponding attempt.
Link relevant checks from the regression index.

## Open Items

Record each item's ID, affected behavior, recommendation, reason, consequence, and decision status.
Write None when there are no open items.
