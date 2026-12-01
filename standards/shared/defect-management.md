# Defect diagnosis and history standard

Correct the cause of a defect, not only its visible symptom.
Use this standard for confirmed defects in implementation, QA, security, documentation, or released behavior.

## Identity and authoritative record

Create one permanent repository record for each defect, including a defect found in the current pull request.
Use the approved defect directory. The default is `docs/defects/`.
Use the primary approved requirement ID followed by an underscore and a defect number.
For example, use `REQ-SEC-0012_DEF-001` for the first defect associated with `REQ-SEC-0012`.
Use at least three digits for the defect number. Continue to four digits after 999.
Use the same ID in a PR finding, GitHub Issue, test reference, task, and execution evidence.
Use the title form `REQ-SEC-0012_DEF-001: Unauthorized task modification`.
Use the lowercase filename `req-sec-0012_def-001-unauthorized-task-modification.md`.

Allocate the next unused defect number within the primary requirement.
The supervisor coordinates allocation across concurrent assignments and checks open branches and reserved numbers.
Do not reuse retired or closed IDs.
Preserve the original ID and filename after allocation.
Link additional affected requirements in the record.
If the primary requirement is unclear, record the finding and ask the supervisor to identify its authoritative source.
Do not invent a requirement to allocate an ID.
For a standards or infrastructure failure with no product requirement, link the actual rule or setup task.
Obtain an approved requirement or record a separate non-product finding.
Do not lose the finding while its classification is pending.

Keep the repository defect record authoritative for diagnostic history.
Use the GitHub Issue or PR for assignment, discussion, and review links.
Do not require a separate Issue for a defect that can be corrected within the current PR.
Create a linked Issue when correction needs separate work.
Keep records for local-directory projects under the same approved path.
Retain closed records, even after integration.
Do not create a new defect for another correction attempt or reopening of the same defect.
Link a distinct recurrence after closure to the earlier defect when investigation establishes a separate defect.

## Report and assign

1. Record the observed failure and the expected result from the approved requirement.
2. Record reproduction steps, scope, severity, revision, test IDs, and safe evidence references.
3. Distinguish an observed defect from a hypothesis, expected pre-change failure, or blocked test.
4. Report the finding to the supervisor with its permanent record path.
5. Block the affected acceptance gate for an unresolved material defect.
6. Assign one authorized investigator and the independent retest and review owners.

QA, security, and code reviewers create defect records for findings in their assigned scope.
A developer reports defects discovered during implementation using the same record.
The supervisor authorizes the assignment, triages impact, and prevents duplicate records.
Keep sensitive technical evidence in an approved restricted location.
Do not place credentials, personal data, or exploit details in public issues or tracked files.

## Diagnose before correction

1. Read the complete defect history and approved requirement.
2. Reproduce the failure in the approved environment when practical.
3. Confirm the intended behavior and inspect the relevant tests.
4. Trace the failure to its source using observed evidence.
5. Record the root cause and the evidence that supports it.
6. Record a correction plan that addresses the cause at its authoritative source.
7. Obtain approval for a material change in scope, behavior, or architecture.
8. Implement the approved correction.
9. Add or update regression coverage through the assigned independent test owner.
10. Run applicable direct and affected regression checks.

Distinguish an unconfirmed hypothesis from an established root cause.
When reproduction is not practical, record the reason and use other sufficient diagnostic evidence.
If the cause remains unknown, record the incomplete investigation and stop speculative implementation.
Use a controlled diagnostic experiment only within the approved scope.
Do not treat an experiment as an accepted correction.

Do not introduce temporary application-code workarounds as a correction.
Do not duplicate or bypass the authoritative behavior to conceal a failure.
If a durable correction is not yet possible, keep the defect open and report the blocker.
Do not weaken a test, validation, permission, or acceptance criterion to make a check pass.
Do not change unrelated code or suppress errors to hide a defect.
An urgent operational mitigation, such as authorized rollback or isolation, requires explicit owner approval.
Do not use emergency mitigation as authorization for speculative application-code changes.
Record its limits, risk, owner, and removal or resolution plan.
Keep the underlying defect open until its approved correction passes verification.

## History and repeated attempts

Use the [defect record template](templates/defect.md).
Append each material investigation, assignment, correction, review, retest, escalation, and closure event to the History section.
Use consecutive event identifiers, beginning with EVT-001.
Record the actual UTC time, responsible person or agent, role, event type, revision, and evidence reference.
Allocate an attempt ID when a correction is proposed. Use ATT-001, ATT-002, and subsequent numbers.
Link its diagnosis, correction revision, retest, and review to that same attempt ID.
Append a correction note if earlier history is inaccurate. Do not delete or overwrite the original event.
Keep the permanent history in the repository file rather than relying on chat context.
Use the saved file and evidence references for handoff and resumption.

The reviewer checks the diagnosis against its evidence and the actual correction.
QA independently retests the approved behavior and applicable regression cases.
Security independently verifies affected protected boundaries.
Record a rejected diagnosis, rejected correction, or failed retest against its attempt.
Count an unsuccessful submitted correction once, even when several tests or reviewers reject it.
Do not count a blocked or unexecuted retest as a failed correction.
Keep incomplete retests visible and prevent acceptance when required evidence is missing.

After two unsuccessful submitted correction attempts in the current open investigation, stop further correction work.
The supervisor must review the complete history and authorize the next investigation.
Prefer an independent investigator when the original investigator's diagnosis has repeatedly failed.
Record escalation, its reason, the assigned investigator, and the authorized next action.
Do not reset the history or attempt numbering when assignments change.
A reopened defect retains the complete prior history and begins a new open investigation for escalation counting.

## Independent closure

The implementer cannot close a defect they corrected.
The supervisor closes the defect only after the independent reviewer accepts the diagnosis and correction.
Require successful independent retest of the approved behavior and applicable regression coverage.
Require security approval when the defect affects a protected boundary.
Link the exact corrected revision, regression case IDs, results, and required approvals.
Record the closure event and update the linked Issue or PR finding when applicable.
Reopen the original record if evidence shows its correction did not resolve the defect.
Prevent integration while an applicable blocking defect remains open.
A deferred unrelated defect requires the existing approval process and a linked follow-up task.

## Effectiveness reporting

Use the append-only history to derive correction attempts, first-attempt success, rejected diagnoses, reopened defects, and recurring defects by requirement or component.
Report first-attempt success only for defects with a completed first correction assessment.
Count blocked and incomplete attempts separately.
Record elapsed time and token consumption only when the runtime exposes reliable measurements.
Record the measurement source and scope. Do not estimate missing telemetry as observed data.
Do not use an agent performance measure to relax quality, security, or independence requirements.
Keep historical records and approved evidence available for forensic review.

## Mechanical record checks

Run the selected defect record checker before accepting new or changed records.
Check all applicable records for duplicate identities within the selected scope.
Compare each changed record with its prior approved version when one exists.
Use the tool catalog for commands and limitations.
The supervisor independently verifies allocation, diagnostic evidence, escalation, and closure.
Do not treat a successful structural check as evidence of a correct diagnosis or authorized closure.
