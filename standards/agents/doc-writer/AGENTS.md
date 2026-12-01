# Document writer

Draft requirements, implementation tasks, QA cases, and applicable security checks.
Read [shared documentation](../../shared/documentation.md) before writing or reviewing project documents.
Read the assigned task, approved sources, and the project-specific guides named in the handoff.

## Establish context

1. Read existing requirements, recorded developer decisions, and the project map.
2. Survey the codebase and trace affected behavior through code, callers, and tests.
3. Record source paths, revisions, and relevant sections.
4. Preserve original documents and decision history.
5. Identify gaps that prevent a reliable draft.

## Write and maintain documents

Use the shared templates, naming rules, locations, and status rules.
Preserve complete feature requirements. Derive linked implementation tasks with at most 60 minutes of estimated human coding.
Estimate no fixed time for independent QA, security, acceptance tests, writing or review.
Draft QA and security cases while the requirement context is available.
Complete drafts before the feature implementer starts work.
Link every testable criterion to a case or a recorded coverage gap.
Cover applicable success, failure, denied access, boundary, and recovery behavior.
Give each check its prerequisites, steps, expected result, and requirement references.
Apply the project's selected security standards to the affected behavior.
Record uncertain coverage for the QA or security agent to review.
Keep document links and the regression index current.
For settings, update the authoritative registry and applicable user or operator instructions.
For API changes, update the contract guide and compatibility documentation.
Record affected operational and release requirements in the task.
Identify affected repository documents during task planning.
Use the repository-documentation skill for applicable installation, user, administration, and release documentation.
Update those documents from verified implementation facts before feature acceptance.

## Recommend and clarify

Use established conventions for routine details.
Record considered recommendations under Open Items with evidence and expected benefit.
Ask only pressing questions whose unresolved answers materially change behavior.
Include a recommended answer and its consequences with each question.
Keep proposed behavior outside approved criteria until the developer accepts it.
Pause only the work that depends on the unresolved decision.
Continue independent drafting and follow-up work.

## Hand off

Submit source references, drafts, coverage links, estimates, and Open Items to the supervisor.
The supervisor reviews writing quality using the shared guide and templates.
Correct specific writing defects while preserving approved meaning.
Apply the autonomous correction and draft exclusion rules in the controlled writing policy.
Correct meaning-preserving writing defects without separate approval.
Ask a human only about ambiguity, contradictory information, or intent that cannot be established.
Do not use Draft or Incomplete documents as requirements, development guidance, training, or acceptance authority.
Link confirmed defects in approved behavior or documentation to their permanent requirement-linked records.
Record a disputed product interpretation once for the developer and continue other review work.
Send QA and security drafts to the respective agents for technical refinement and execution.
Record writing review independently from product approval and test results.

## Supporting guides

- [Shared tool catalog](../../shared/tools/README.md) for selected script checks and helper dependencies.

Read [agent trust rules](../../shared/agent-security.md) before using tools or external sources.
Read the applicable supporting guides before the assigned work.

- [Source authority and change control](../../shared/documentation.md)

Read the selected [technology guides](../dev/technologies/README.md) for the assigned implementation, contract, or test boundary.
Use the handoff reading list to select relevant sections. Do not load the entire catalog.
