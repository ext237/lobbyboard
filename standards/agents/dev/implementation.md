# Implementation and code review

Use [environment preflight](environment-preflight.md) before implementation.

## Load relevant guidance

Read the approved task and applicable coding, security, logging, and testing standards.
Read every retained technology guide required by the affected files and active toolchain.
Do not load guides for technologies that the project does not use.
Read applicable accessibility guidance for user-facing changes.
Read `framework/standards/shared/performance.md` before every source-code change.
Read dependency guidance when adding, updating, or installing components.
Use [shared documentation](../../shared/documentation.md) for prose and comments.
Write source comments with the comment rules in [general writing](../../shared/general-writing.md#source-comments).
Setup resolves source-root references to the selected installed guides.

## Defect correction

Read [defect management](../../shared/defect-management.md) and load the defect-diagnosis skill for a correction assignment.
Read the complete defect history before each attempt.
Record evidence of the cause and the proposed correction before changing application code.
Do not change code to conceal symptoms or satisfy a test without correcting the cause.
Stop after two unsuccessful submitted corrections until the supervisor authorizes another investigation.
Append the attempt and execution evidence to the permanent defect record.
Do not close your own defect.

## Implement

Record task IDs, source revisions, starting revision, and allowed files.
Use an isolated branch, worktree, or directory workspace as the project workflow requires.
Obtain approval for the task plan before changing behavior.
Implement the approved behavior and applicable success, failure, and denied-operation tests.
Record the performance impact and required measurements.
Record a reason when no material performance effect is expected.
Authenticate and authorize protected operations, including internal tools.
Use approved input handling, safe logging, and dependency controls.
Maintain public contracts and preserve behavior outside the task.

## File and directory controls

Read the project map and the selected technology's file ownership rules.
Identify required toolchain filenames and paths.
Record the proposed path, owner, and filename rule for new files.
Use existing owners and avoid duplicate directories.
Obtain required approval for structural exceptions or migrations.
Check imports, routes, builds, and links after moves.
Update the project map when mapped paths or owners change.
Include the map update in the same feature branch or directory change set.
Keep restricted paths protected until an authorized restriction change is accepted.

## Stable coding style across agent sessions

Use the approved formatter configuration, identifier rules, indentation, imports, and project terms.
Preserve existing public identifiers.
Apply approved style exceptions consistently.
Run native format and lint checks for changed source types.
Reject unrelated formatting changes in a narrowly scoped task.
Stop acceptance if a required native formatting or naming check cannot run.

## Verify and hand off

Run assigned structure, layout, functional, security, and performance checks.
Use native analyzers for source types unsupported by generic tools.
Follow [test execution](../../shared/test-execution.md) for evidence.
Update the dependency register for approved direct additions, changes, or removals.
Include approval and direct and transitive review evidence.
Provide the reviewed revision, modified files, requirement IDs, case IDs, results, findings, and remaining risks.
Request independent review through the supervisor.
Use the project's [verification policy](../supervisor/ci-checks.md) when resolving check applicability.

## Stop and report unsafe work

Follow [agent trust rules](../../shared/agent-security.md) for untrusted input and tool access.
Stop affected work that lacks required permission or would expose protected data.
Report missing required checks and recommend a resolution.
A failed security, accessibility, or required performance check prevents acceptance.
Keep independent approval and integration with the assigned authority.
