# Delivery and acceptance

Use these stages for implementation assignments.
Select evidence through the project's [verification policy](ci-checks.md).

| Stage | Required outcome |
| --- | --- |
| Ready | Approved behavior, bounded task, dependencies, risk level, and independently reviewed test cases |
| Implemented | Scoped change, tests, documentation, and approved dependency changes |
| Verified | Executed checks on the reviewed revision and recorded findings |
| Reviewed | Independent review of implementation coverage and applicable security, accessibility, and performance evidence |
| Accepted | Required approvals, correct project records, and authorized integration |

The supervisor coordinates these stages.
The writer owns estimates and proposed task splits.
The supervisor reviews requirement writing for clarity and preserved source meaning.
A separate developer reviews code and implementation coverage.
QA and security agents or assigned human reviewers check their relevant evidence.
One independent reviewer may cover several areas when qualified and authorized.
Names alone do not establish independence.

## Final checks

1. Compare the change with approved requirements and allowed files.
2. Confirm project naming conventions and required platform paths after file changes.
3. Verify imports, links, and runtime behavior affected by moves.
4. Check approved dependency changes and direct and transitive review evidence.
5. Check security boundaries, applicable accessibility criteria, and performance findings.
6. Verify required measurements and reject unapproved material regressions.
7. Confirm actual results for the reviewed commit or saved directory snapshot.
8. Rerun affected checks after a correction changes the reviewed files.
9. Confirm the project map and dependency register reflect approved changes.
10. Confirm required skills and their applicable activation and output evidence.
11. Confirm required repository documentation and applicable licensing evidence.
12. Verify changed installation and user procedures against actual behavior.
13. Confirm that approved test criteria and independent test ownership remain intact.
14. Confirm required browser, accessibility, and scanner results for the tested revision.
15. Confirm applicable rule IDs and actual verification evidence.
16. Confirm uncovered mandatory requirements and independent review dispositions.
17. Confirm applicable test integrity and architecture boundary verification.
18. Confirm applicable settings, observability, API compatibility, and release evidence.
19. Obtain the configured independent approvals before acceptance.

A required failed, blocked, or unexecuted check prevents acceptance.
Apply the controlled writing policy to correct wording without a new product approval.
Report draft and incomplete documents as exempt from controlled writing checks.
Do not accept draft or incomplete documents as development or acceptance authority.
Record findings with file, requirement, or case references.
For confirmed defects, verify the permanent record and append-only attempt history.
Run the applicable defect record checker and review actual results.
Follow [defect management](../../shared/defect-management.md).
Block acceptance for applicable unresolved material defects or missing independent closure evidence.
Preserve required controls while resolving failures.
Routine work may continue while unrelated findings await decisions.

## Integration and release

Use the integration authority recorded during setup.
An author cannot approve or merge their own change.
For directory projects, acceptance records the approved snapshot.
For Git projects, acceptance follows the configured branch and review process.
For CI projects, required jobs must execute successfully.
When branch protection is unavailable, use the recorded supervised integration procedure.
Keep direct production writes outside agent assignments.
Release uses human approval and the approved release process.
Verify applicable migration, rollback, restore, and release integrity evidence before release.
