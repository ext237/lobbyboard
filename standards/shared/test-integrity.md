# Test integrity and reliability standard

Preserve the approved behavior and independent acceptance tests.
Use mechanical change detection before spending model context on test review.

## Detect affected tests

Record the approved test and acceptance-criteria baseline in the task.
Use the actual reviewed commit or saved directory snapshot with content hashes.
Compare the proposed revision with that baseline.
For Git projects, inspect the changed path list and relevant diff.
Include added, deleted, modified, and renamed test files, fixtures, helpers, runner settings, coverage thresholds, CI definitions, and requirement documents.
Include indirect changes that can alter test selection or outcomes.
For directory projects, compare the approved file manifests.
Do not use an arbitrary earlier commit to avoid a changed test.

Run the inexpensive change detector when affected paths change and before final acceptance.
Reuse current evidence for an identical revision and scope.
Use the approved native parser or focused diff inspection for changed tests.
Escalate only suspicious changes, uncovered rules, and risk-based review to the independent reviewer.
Do not load unchanged test suites into model context solely to detect edits.

## Review suspicious changes

Flag removed tests, skipped cases, disabled suites, weakened assertions, broad exception handling, altered fixtures, reduced thresholds, narrowed runner selection, and changed expected results.
Use language-aware analysis where available.
A changed line or assertion count alone does not establish weaker coverage.
Review the approved behavior and actual test semantics.
Require independent authorization for a change to an acceptance test or criterion.
Do not let the implementation author approve such a change.
Record affected case IDs, reason, approving role, and verification evidence.
Block acceptance when required checks are missing or unauthorized changes remain.

## Test-driven verification

Prepare independent functional and security test definitions before implementation.
Write and run the affected executable tests before implementation when practical.
Verify that an expected failure identifies the intended missing behavior.
Do not count unavailable infrastructure or an unrelated failure as valid pre-change evidence.
Run the approved tests on the corrected revision.
Keep pre-change and post-change results separate.
Document a reason when pre-change execution is not practical.
Require the existing independent review and regression gates.

## Reliability and coverage

Retain all observed results when a test is retried.
Do not convert an unexplained failure into PASS because a later retry succeeded.
Investigate nondeterminism, timing, data isolation, resource contention, and environmental differences.
Use bounded repeated execution for an intermittent test when it is safe and relevant.
Avoid arbitrary waits and shared mutable fixtures when deterministic synchronization or isolation is available.
Use actual assertions and requirement coverage, not line coverage alone, to assess test quality.
Use targeted mutation or equivalent negative tests when the risk and approved toolchain justify their cost.
Do not require expensive full-suite analysis for every small change.

## Coverage gap work

Create a linked coverage finding when evidence shows a missing case, ineffective assertion, unreliable test, misleading coverage measure, or test configuration defect.
Use the [coverage finding template](templates/test-coverage-finding.md).
For Git projects, use a PR finding for work in the current change and a linked Issue for separate work.
Keep an equivalent saved record for local projects.
Link the requirement, affected test or suite, evidence, proposed coverage change, risk, and QA owner.
Distinguish a confirmed implementation defect from a test quality gap.
Use the [defect management](defect-management.md) record for confirmed defects.
The supervisor prioritizes coverage work and assigns an independent test owner.
Replace an inadequate test or add cases only after the expected behavior is confirmed.
Block acceptance if a required test is unreliable, absent, or unable to prove the approved behavior.
Record approved follow-up for unrelated nonblocking improvements.
