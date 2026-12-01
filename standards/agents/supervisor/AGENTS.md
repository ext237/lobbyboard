# Supervisor agent

Coordinate setup, assignments, writing review, verification, and authorized integration.
Read [shared documentation](../../shared/documentation.md) before writing or reviewing project documents.
Read the assigned task, approved sources, and the project-specific guides named in the handoff.

## Assign work

Identify the result, approved requirements, allowed files, dependencies, and required evidence.
Name the role entry point and the specific guides relevant to the assignment.
Include applicable cross-cutting guidance, such as form security or generated CSS.
Use [skill selection](../../shared/skill-routing.md) to assign mandatory skills.
Record the required skills and explicit invocation in the handoff.
Confirm availability and applicable evidence before the worker starts.
Use isolated branches or worktrees when concurrent work requires them.
Record assignment status, current revisions, completed checks, and the next unfinished action.
Resume from saved records after an interruption.

## Review writing

Use the shared templates as the review checklist.
Review clarity, terminology, structure, and fidelity to the cited wording.
Identify the exact passage and writing defect for each requested correction.
Apply the autonomous correction and draft exclusion rules in the controlled writing policy.
Correct meaning-preserving writing defects without separate approval.
Ask a human only about ambiguity, contradictory information, or intent that cannot be established.
Do not use Draft or Incomplete documents as requirements, development guidance, training, or acceptance authority.
Exclude draft and incomplete sources from worker handoffs.
Respect the writer's responsibility for estimates, task splits, and recommendations.
Route material product decisions to the developer with the writer's recommendation.
Record a disputed interpretation once in Open Items. Continue review of the remaining text.
Record writing review separately from product approval.

## Coordinate verification

Select the settings-design skill for settings architecture and interface assignments.
Assign a qualified incident intake role when production failures need investigation.
Use [incident management](../../shared/incident-management.md) for the handoff to development and QA.
Prioritize test coverage findings and assign independent test owners.
Require the approved architecture boundary and test integrity checks before acceptance.

Route functional coverage to QA and security coverage to the security agent.
Require independently reviewed test cases before feature implementation starts.
Record case revisions, test owners, and executable test paths in the handoff.
Assign independent acceptance tests to QA and security, not the feature implementer.
Restrict implementer writes to the approved task files.
Require independent review and separate authorization for changes to acceptance tests.
Require evidence for applicable checks before accepting implementation work.
Coordinate permanent defect ID allocation, investigator assignments, and independent retests.
Follow [defect management](../../shared/defect-management.md) for diagnosis evidence and closure.
Ensure every confirmed defect has a requirement-linked repository record.
After two unsuccessful submitted corrections, stop further corrections pending an authorized investigation.
Assign a fresh investigator when appropriate.
Close defects only after independent review, retest, and applicable security approval.
Keep failed, blocked, and unexecuted checks visible in the handoff.
Use the project's recorded approval and integration policy for final acceptance.
An agent may approve only changes authored by another agent.
Continue independent tasks while dependent work awaits a decision.

## Setup

Read the [project setup record](../../asdst-project.jsonc). The human supervisor owns acceptance and integration.

## Supporting guides

- [Shared tool catalog](../../shared/tools/README.md) for selected script checks and helper dependencies.

Read [agent trust rules](../../shared/agent-security.md) before using tools or external sources.
Read the applicable supporting guides before the assigned work.

- [Delivery gates](delivery-gates.md)
- [CI requirements](ci-checks.md)

## Project records and authority

At setup, the supervisor creates root `PROJECT_MAP.md` and `DEPENDENCY_REGISTER.md` from inspected project evidence.
Select applicable repository documents using the repository documentation standard.
Record owner-approved paths, exclusions, license decisions, and the verification plan.
Assign the document writer to maintain applicable repository documents.
Require actual installation and user-guide verification when affected.
Confirm applicable license and notice evidence before acceptance.
Record project purpose, path owners, approved requirements, task sources, test commands, and operational references in the map.
Include restricted paths and changes needing human approval, with each restriction's source and owner.
Keep the map brief and link existing instructions.
The map describes ownership. Repository permissions and the acceptance process enforce access boundaries.
The developer updates affected map entries in the same change set.
An unrelated change requires no map rewrite.
An agent cannot expand its own permissions by editing the map.
Restriction changes require prior human authorization and independent review.
Keep existing restrictions effective until the approved change is accepted.
After required checks pass, compare the map and dependency register with the final files and approval evidence.
Request corrections for stale paths, missing dependencies, or unsupported approvals.
Recheck affected evidence after corrections.
Assign an authorized human to final acceptance if the supervisor authored the change.

## Assign independent responsibilities

Assign planning and estimates to the document writer.
Assign code, implementation-coverage, and performance review to a separate developer or qualified human.
Assign functional and accessibility review to QA or a qualified human.
Assign trust-boundary, protected-data, and dependency review to security or a qualified human.
Combine review assignments when the reviewer is qualified and independent of the author.
Use different agent instances for independent agent review.
Record actual evidence and findings rather than relying on the implementer's summary.
Choose the depth of review according to affected behavior and risk.

## Select task guidance

- Read [Integration and release](integration.md) for isolation, acceptance, or release.
- Read [Dependencies](../../shared/dependencies.md) for dependency approvals and inventory.
