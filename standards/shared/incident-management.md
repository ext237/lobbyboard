# Production incident intake and resolution

**Scope:** User-reported production defects, service disruptions, and suspected security or data incidents.

Protect production access, customer data, and incident evidence.
Use the existing [defect management](defect-management.md) process for confirmed requirement-linked defects.
Do not let an investigator modify production data or configuration without separate operational authorization.

## Intake

The supervisor assigns a support or incident intake role to a qualified agent or human.
Use the [incident template](templates/incident.md) to collect facts.
Ask only relevant questions.
Prefer available authorized evidence over repeatedly questioning the reporter.
Separate observations, suspected causes, and unknown facts.
Give the incident a permanent ID before investigation and link confirmed defects when the primary requirement is identified.
Store the incident under the approved restricted record location.
Use `docs/incidents/` only for sanitized records suitable for repository access.

Confirm the affected version, environment, approximate time and timezone, user action, expected result, observed result, frequency, scope, and business impact.
Ask for a safe error reference or redacted evidence when useful.
Do not request a password, live access token, real personal data, or an unredacted production database.
Record whether the failure is reproducible and whether a user can safely continue work.

## Triage and handoff

1. Assess urgency, affected functions, and suspected security or data impact.
2. Notify the approved operational or security owner for urgent risks.
3. Preserve authorized evidence with the affected revision and time.
4. Assign diagnosis to the developer or relevant specialist.
5. Reproduce in an isolated environment using synthetic data.
6. Link confirmed defects and correction attempts to the incident.
7. Assign independent QA and security verification as applicable.
8. Require approved deployment and recovery evidence for a production correction.

Use the approved incident response process for suspected compromise or disclosure.
Do not perform active testing against production merely to reproduce a defect.
If an urgent operational action is necessary, prefer approved rollback, isolation, disabling the affected feature, or traffic restriction.
Do not make speculative application-code changes in production.
Keep the defect open until its root cause is corrected and independently verified.

## Close and learn

Record the confirmed cause, impact, approved recovery, affected release, and independent verification.
Verify restoration of the affected production function through authorized observation.
Record preventive requirements, regression coverage, or monitoring improvements as linked work.
Keep unresolved risks and follow-up ownership visible.
Use the supervisor's independent defect closure procedure for linked defects.
Do not claim an incident is resolved merely because the symptom stopped.
