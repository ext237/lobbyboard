# Testing, Code Review, and QA Standard

**Scope:** Automated tests, security testing, code reviews, human QA, and defect records.

Use local isolated environments as the primary test targets.
Keep permanent QA definitions separate from test execution results.

Use only sections applicable to the task and approved project policy.
Record excluded checks with reasons in the verification plan.
Git evidence uses commits and PRs. Directory evidence uses saved review records and manifests with content hashes.
Run selected tools in the recorded environment, working directory, and installed location.
Reuse existing approvals within their recorded scope.

## 1. Test definitions and traceability

1. Give each requirement, QA case, and defect a stable ID.
2. Give each independent QA case a stable ID, whether embedded or in a companion document.
3. Use the approved document paths from the shared documentation guide.
4. Store executable tests in the owner defined by the active technology guide.
5. State actor identity, permissions, conditions, input data, and expected results.
6. State the expected result for denied or failed operations.
7. Link each QA case to approved requirements and executable tests.
8. Maintain a separate result for every actual execution.

One QA case can use several executable tests.
Related executable tests can share one source file.

## Independent test authorship

The document writer drafts QA and security cases before feature implementation.
QA and security refine their respective cases from approved requirements.
The supervisor confirms the reviewed case revisions before assigning implementation.
QA owns executable functional acceptance, browser, and accessibility tests.
Security owns independent executable security checks and scanner configuration.
The developer owns implementation unit tests and assigned integration tests.
The implementer must not edit independent acceptance tests without separate authorization and independent review.
Do not remove an expected result or change a fixture to conceal a defect.
Write the applicable independent tests before feature implementation where practical.
Run them against the pre-change application and record the expected failure.
Confirm that the failure is caused by missing or incorrect behavior, not missing prerequisites.
Run the same approved tests after implementation and require the expected passing results.
For a defect, establish a regression case that detects the original failure where practical.
Confirm that an expected failure results from missing behavior, not a broken test setup.
Record a reason when a pre-change execution is not practical.
Additional cases can be added when review identifies a coverage gap.

## Test integrity and reliability

Follow the [test integrity standard](../../shared/test-integrity.md).
Use deterministic change detection before independent test review.
Review changed tests, fixtures, runner configuration, and acceptance criteria against the approved baseline.
Create linked coverage-gap work when the tests do not adequately detect incorrect behavior.
Do not treat a passing rerun as proof that an intermittent failure was corrected.

## 2. Required task plan

Run selected task checks when the task changes or required validation is missing.
Use the task preflight before assigning a worker.
Reject tasks with missing evidence or more than 60 estimated human work minutes.
Check actual code shape with applicable language tooling before code review.

Every coding Issue must state these items:

- Approved requirements and source revisions.
- Bounded implementation scope and dependencies.
- QA case IDs and expected allowed and denied outcomes.
- A performance impact assessment for each source change, including presentation changes.
- A benchmark plan and approved targets when performance may change.
- Applicable code, security, accessibility, and performance checks.
- Required human QA and independent security review.
- Required log events and safe diagnostic evidence.
- New packages or project components that need human approval.
- Exact evidence needed to accept the task.

## 3. Test schedule

1. Run directly related tests during development.
2. Run direct, affected, and fast smoke tests at task completion.
3. Run all applicable delivery gates before PR acceptance.
4. Run broad negative security regression before a critical security change is approved.
5. Run the full available automated regression suite on the approved local schedule.
6. Run full release QA and selected human checks before a major release.
7. Rerun affected checks whenever the tested commit changes.

The supervisor must expand affected test selection when shared code changes.
Do not describe a partial run as complete regression testing.

## Performance checks in code review

1. Require a written performance impact assessment for each source change.
2. Record why no material effect is expected when measurements are not required.
3. Compare baseline and changed measurements for performance-sensitive operations.
4. Use an approved target for a new operation without a baseline.
5. Test affected interfaces for loading, rendering, and interaction costs.
6. Check data size, network requests, query counts, and memory where applicable.
7. Record the actual benchmark command, environment, data, and tested commit.
8. Mark missing required measurements NOT VERIFIED and block acceptance.
9. Block an unapproved material regression or a failed mandatory target.
10. Require independent approval of the assessment and any tradeoff.

## Risk-based review and regression scope

1. Assess the risk of each change before selecting tests and reviewers.
2. Treat identity, authorization, secrets, migrations, and network exposure as high risk.
3. Treat a shared UI token or shared API contract as a possible broad regression.
4. Use focused tests for a low-risk change when no shared boundary changes.
5. Run additional independent tests when user data or access rules can change.
6. Keep all mandatory applicable security and accessibility tests in the selected set.
7. Do not use the risk category to excuse a missing required runner.
8. Record the risk level, selected tests, excluded tests, and approval reason.
9. Expand the test set when a failure suggests wider impact.
10. Request human review for any disputed risk decision.

## Failure and adversarial test coverage

1. Test simultaneous updates, version conflicts, repeated requests, and replays.
2. Test timeouts, network loss, partial writes, and unavailable dependencies.
3. Test corrupt files, traversal attempts, and unsafe archive paths.
4. Test SSRF, redirects, and DNS changes when the code fetches remote URLs.
5. Test parsing and deserialization of untrusted structured data.
6. Use property-based testing or fuzzing for parsers with complex inputs.
7. Test cache invalidation and data visibility after user permission changes.
8. Test the actual restore path before accepting changes to backup logic.
9. Run agent prompt-injection cases when tools read untrusted project data.
10. Record the expected denied behavior and the actual result.

## Browser workflow verification

Use [browser QA](browser-testing.md) for applicable web user flows.
Playwright and axe-core are the default browser and accessibility tools.
Use approved alternatives only with equivalent required coverage.
Run the affected browser workflows against a running isolated application.
Reuse approved workflows for passive ZAP traffic collection when applicable.
Keep security scans separate from ordinary functional execution.

## Web delivery acceptance checks

1. Inspect the critical network path and render-blocking resources.
2. Check that the selected interface loads critical resources before first use.
3. Check module, deferred, and asynchronous script order for correct behavior.
4. Measure critical font requests, text visibility, and layout shifts.
5. Test selective prefetch for waste, private data leaks, and unexpected writes.
6. Test partial-page updates for state, history, focus, and offline errors.
7. Test dialog keyboard access, focus return, and screen-reader announcements.
8. Test client cache expiry, signout, access revocation, and stale records.
9. Measure CPU time, memory, requests, and transferred bytes when material.
10. Block acceptance for missing mandatory evidence or unapproved regressions.

## 4. Security coverage selection

Assess applicable groups against the actual project risks and record excluded groups with reasons.

| Test group | Expected coverage |
| --- | --- |
| Authentication | Missing, expired, invalid, and revoked identity |
| Authorization | Permitted and denied actors, objects, and fields |
| Form tampering | Added, removed, duplicate, modified, and privileged values |
| Mass assignment | Rejected writes to protected or unapproved fields |
| SQL injection | Parameters and query boundaries on disposable data |
| Browser injection | HTML encoding, rich HTML filtering, and XSS defenses |
| Cross-origin requests | Permitted and denied CORS origins; CSRF protection |
| DNS rebinding | Unapproved Host header reaching a loopback address |
| Local network | Explicit `127.0.0.1` binding; no `0.0.0.0` exposure |
| Data disclosure | Responses, exports, search, counts, caches, and logs |
| Cryptography | Transport, protected storage, and keys as applicable |
| Dependency risk | Approval, lockfile, advisories, scripts, and package access |
| Secret exposure | Commit scanning, safe logs, token rotation and storage |
| Input abuse | Path traversal, SSRF, redirects and unsafe deserialization |
| Concurrency | Repeated requests, conflicting updates and partial failure |
| Recovery | Isolated restore, migration rollback and release integrity |
| Agent security | Hostile project text and forged tool output |
| Dynamic security | Authorized scanner with verified authenticated route coverage when applicable |
| Penetration review | Targeted abuse tests and independent human review when required |
| Accessibility | WCAG checks and required manual keyboard and screen-reader QA |

Markup with security-sensitive fields requires the applicable security review.
An interface that fails required accessibility criteria must be rejected.
An automated scanner cannot replace direct authorization or field-level tests.

## 5. Missing tools and failed execution

1. Check that every required test runner and scanner exists before execution.
2. If a selected required scanner is missing, follow `framework/standards/agents/security/security-test-setup.md`.
3. Tell the human project manager what must be installed.
4. Obtain approval before installing any new tool or dependency.
5. Verify the test target, scanner identity, authentication, and route coverage.
6. If a required check cannot run, mark that acceptance gate FAIL.
7. Block review acceptance and merge until the required check passes.
8. Record the setup problem and its resolution in the test evidence.
9. Use NOT APPLICABLE only with an approved requirement-based reason.

An unavailable required runner is not a passing test.

## 6. Results and defects

1. Store the observed result separately from the permanent QA case.
2. Record the QA ID, case revision, tested commit, and environment.
3. Record each command, runner, execution time, exit code, and evidence.
4. Use PASS, FAIL, BLOCKED, or NOT RUN for individual execution records.
5. Set the acceptance gate to FAIL when required test evidence is missing.
6. Create a permanent requirement-linked repository record for every confirmed defect.
7. Create a blocking PR finding for a defect in the current PR and link its record.
8. Create a linked Issue when the defect needs separate work.
9. Add a regression test for each corrected defect.
10. Rerun affected tests against the new final commit.
11. Require an independent reviewer for acceptance.

Follow [defect management](../../shared/defect-management.md) for ID allocation, attempt history, escalation, retest, and independent closure.
Append each retest result to the same defect and attempt.
Do not create a new defect for each failed correction.

Human QA records its own outcome.
Automated QA cannot replace required human review.

## 7. Synthetic security data

1. Create disposable users with explicit effective permissions.
2. Create separate record scopes when the application supports multi-tenant data.
3. Use safe sentinel values for protected records and fields.
4. Test both allowed and forbidden operations.
5. Test service, API, and browser boundaries separately.
6. Confirm that denied operations do not change protected state.
7. Confirm that outbound data does not contain forbidden sentinel values.
8. Reset test data and sessions between independent test runs.
9. Keep real customer data out of tests and reports.

**Official source:** https://wstg.owasp.org/v4.2/ (stable versioned release; review newer releases before changing test guidance).

## 8. Source structure verification

1. Run the shared source structure check on changed code.
2. Apply the approved language analyzer for each changed source type.
3. Inspect source types not supported by the generic tool using native checks.
4. Mark missing parsers and skipped language checks NOT VERIFIED.
5. Require independent review for long functions, complex components, and large query operations.
6. Block acceptance on hard failures or missing required verification.

## Test directories and filenames

1. Follow the selected technology guide for test project and file locations.
2. Keep QA definitions at their approved document paths and executable tests under their native test owner.
3. Use matching feature or module names to locate related tests.
4. Name test files according to the selected test runner, not an invented project convention.
5. Keep synthetic fixtures under the owning test directory.
6. Do not create competing directories for the same test responsibility.
7. Run `python3 standards/shared/tools/check_project_layout.py` after adding files or directories.
8. Require an independent check of filename and file placement conventions.
9. Keep synthetic fixtures under the tests that own them.
10. Store disposable test reports outside tracked source files.
11. Verify that generated output is not edited as if it were source.
