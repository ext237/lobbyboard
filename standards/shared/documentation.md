# Project documentation

This guide defines the common rules for all document authors and reviewers.
Use the templates as writing guides and review checklists.

Follow the [repository documentation standard](repository-documentation.md) for user-facing, installation, release, and dependency documentation.

## Locations and ownership

Paths below are relative to the installed project root.

| Content | Default location | Responsible role |
| --- | --- | --- |
| Feature requirements | `docs/requirements/` | Document writer |
| Implementation tasks | `docs/tasks/` | Document writer |
| QA cases and regression suites | `docs/qa/` | Writer drafts; QA refines and executes |
| Security checks and findings | `docs/security/` | Writer drafts; security refines and executes |
| Permanent defect records | `docs/defects/` | Finding owner creates; assigned roles append; supervisor closes |
| Agent instructions | `standards/agents/` | Supervisor coordinates setup |
| Reusable checkers | `standards/shared/tools/` | Supervisor selects them for each assigned role |
| Shared guidance and templates | `standards/shared/` | Supervisor coordinates setup |

Create a document folder when its first document is needed.
Record document links, area codes, and ownership in `docs/README.md`.
Keep each document in one authoritative location. Link to that location from related documents.
Keep executable tests in the project's established test directories.
Use the default test owners in [browser QA](../agents/qa/browser-testing.md) for applicable web projects.
Preserve approved native test locations and record any path overrides.
Store execution evidence at the project's approved location and link to it from the relevant checks.

Setup records approved path overrides in `standards/asdst-project.jsonc` and applies them to this installed guide.
Resolve a mismatch between those records before writing to the affected path.
Use an existing approved project convention when setup has adopted it.

## Names and identifiers

Use lowercase filenames, hyphens between words, and descriptive names.
Use `<type>-<area>-<number>-<description>.md`.
For example, `req-rep-0001-invoice-report.md` describes a Reports requirement.
Define `REP` as Reports in the documentation index.

Use uppercase permanent IDs inside documents, such as `REQ-REP-0001`.
Use the requirement-linked defect exception defined in [defect management](defect-management.md).
For example, `REQ-SEC-0012_DEF-001` uses filename `req-sec-0012_def-001-unauthorized-task-modification.md`.
Keep the allocated defect filename and ID stable.
Use `REQ`, `TASK`, `QA`, and `SEC` for the four document types.
Allocate an unused number within each type and area.
Check pending assignments before reserving an ID when writers work concurrently.
Keep IDs stable across revisions, moves, and changes of priority. Retain retired IDs in the index.
Update inbound links when a filename changes.

Companion files may use matching area numbers when available.
List covered requirement IDs explicitly in every task and test document.
One check may cover several requirements. One requirement may need several checks.
Give individual acceptance criteria and test cases stable identifiers within their documents.

## Writing and document status

Apply [general writing](general-writing.md) to all prose.
Apply [controlled technical writing](technical-writing.md) to requirements, tasks, agent instructions, and QA or security procedures.
Load the mandatory ASD-STE100 skill for controlled documents.
Preserve exact API names, permissions, exceptions, and source meaning.
Describe observed implementation and approved desired behavior separately.
Claim full ASD-STE100 compliance only after a complete check against the official standard.

Record the document ID, status, source revisions, and applicable approval evidence.
Use Draft, Awaiting decision, Approved, or Superseded for requirement status.
Record writing review separately from product approval and test execution.
Apply Awaiting decision to the affected section when other sections can proceed.
Apply the autonomous correction and draft exclusion rules in the controlled writing policy.
Correct meaning-preserving writing defects without separate approval.
Ask a human only about ambiguity, contradictory information, or intent that cannot be established.
Do not use Draft or Incomplete documents as requirements, development guidance, training, or acceptance authority.
Keep such files exempt from controlled writing checks until their status changes.

Keep feature requirements intact as lasting descriptions of behavior.
Create linked implementation tasks with one testable result each.
Estimate human coding time for a developer familiar with the project.
Exclude QA, security, acceptance tests, documentation and review from this estimate.
Split coding tasks estimated above 60 minutes. Preserve all required behavior and record dependencies.
Give independent checks the time necessary to verify the required behavior.
Obtain approval for the task plan through the project's agreed process.

## Open Items

Give each item an ID, affected document or criterion, recommendation, reason, consequence, and decision status.
Use established project conventions to resolve routine details.
Ask for developer input when unresolved choices materially change behavior.
Recommend a specific answer and explain its effect.
Keep proposed improvements outside approved acceptance criteria until accepted.
Record the developer's decision and update affected documents.
Continue work that does not depend on that decision.

## Templates and review

- [Requirement](templates/requirement.md) defines lasting feature behavior.
- [Implementation task](templates/implementation-task.md) defines a bounded coding assignment.
- [QA](templates/qa.md) defines functional checks and regression coverage.
- [Defect](templates/defect.md) preserves the requirement-linked investigation and correction history.
- [Security](templates/security.md) defines applicable risks and security checks.

Replace template prompts with project facts. Record a reason when a section is not applicable.
Keep documentation proportional to the change.
Small QA or security sections may remain in the requirement with stable case IDs.
Create companion documents when separate maintenance or execution makes them useful.
Link every acceptance criterion to a case or an explicit coverage gap.
Draft QA and security cases from approved requirements before feature implementation.
Record independently reviewed case revisions in the task before implementation starts.
The feature implementer cannot weaken approved criteria or independently owned acceptance tests.

The supervisor reviews clarity, structure, terminology, and preservation of the cited wording.
Each requested correction identifies a passage and a concrete writing defect.
The writer owns drafting, estimates, and recommendations.
QA and security agents refine technical test coverage.
The developer decides unresolved product behavior.
Record a disputed product interpretation once in Open Items and continue the remaining writing review.

For architecture or public-contract decisions, use the [architecture decision template](templates/architecture-decision.md) when selected.
Record the approved decision location and naming convention in the documentation index.

## Regression and evidence

Maintain `docs/qa/regression.md` as the regression suite index.
List suites, covered requirement IDs, prerequisites, execution instructions, and relevant security checks.
Link to cases even when those cases are embedded in requirements.
Update coverage links when approved requirements change.
Flag affected cases and prior evidence for review after behavior changes.

For each execution, record the case revision, tested revision, environment, command or steps, observed result, and evidence link.
Use PASS, FAIL, BLOCKED, or NOT RUN.
Claim PASS only when the check ran and the observed result meets the expected result.
Retain earlier evidence with its original revision.

## Retained writing and verification controls

Read [general writing](general-writing.md) and [technical terms](technical-terms.md) for prose and code comments.
Use the controlled writing policy and skill for controlled documents.
Run the installed Markdown checker with the applicable general or controlled profile.
Record the actual command, results, and independent writing review.
Use the source authority and change control rules below when changing behavior or public contracts.

Individual executions use PASS, FAIL, BLOCKED, or NOT RUN.
A required blocked or unexecuted check yields NOT VERIFIED or FAIL at its acceptance gate.
NOT APPLICABLE requires the documented applicability decision and independent review.

## Source authority and change control

Use the approved specification as the source of required behavior.
Record source paths, revisions, and requirement IDs in implementation tasks.
Preserve original sources and distinguish observed behavior, approved decisions, proposals, and open decisions.
Keep examples, old tests, and mockups identified by their actual authority.
Record approved architecture decisions before public contract changes.
Assess security, accessibility, migration, and performance effects when behavior changes.
Keep approved API and storage paths stable until a change is authorized.
Record approved import, namespace, route, and deployed-path changes.
Use established file owners and obtain approval for structural exceptions.
Link requirements, criteria, tasks, checks, and tested revisions.
Independent implementation reviewers verify coverage. The supervisor reviews requirement writing.

## QA case maintenance

Give each independent behavior a stable case ID, whether embedded or in a companion document.
Never assign an existing case ID to a different behavior.
Link permanent cases to executable tests. A case may require several assertions.
Keep synthetic fixtures with the tests that own them.
Follow the selected technology and runner's file placement rules.
Keep disposable test output outside tracked source files and protect retained evidence at its approved location.
Use Git history or saved versioned files to preserve case revisions.
