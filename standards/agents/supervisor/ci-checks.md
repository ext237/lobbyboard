# Project verification policy

The supervisor builds the verification plan during setup and updates affected checks when project risks change.

## Choose the execution workflow

| Workflow | Acceptance evidence |
| --- | --- |
| Local directory | Executed checks, saved file manifest with content hashes, and independent approval |
| Git without CI | Executed checks tied to the reviewed commit and independent approval |
| Git with CI | Required CI results tied to the merge candidate and independent approval |

CI and branch protection are optional project-owner choices. The selected workflow determines where checks run. Do not create or change repository-level enforcement without approval.
Use existing provider job names when suitable. Jobs may group checks if each result remains visible.
Keep execution requirements proportional to the affected behavior.

## Select applicable checks

| Category | Select when |
| --- | --- |
| Test integrity | Tests, fixtures, runner configuration, acceptance criteria, or verification scope change; final acceptance |
| Architecture boundaries | Imports, module definitions, service registration, storage boundaries, or architecture policy change |
| Configuration and settings | Configuration keys, settings scope, storage, permissions, or interface behavior change |
| Observability | Monitoring, diagnostics, alerts, or operational resource budgets change |
| Release compatibility | Application versions, API contracts, migrations, build or deployment behavior change |
| Functional tests | Behavior changes or an existing regression suite covers the change |
| Type and static analysis | Supported source types change |
| Formatting and lint | Applicable code changes |
| Structure and layout | Source structure or paths change |
| Security tests | Data, identity, authorization, input, network, or another protected boundary is affected |
| Performance | The impact assessment identifies a material resource or responsiveness risk |
| Secret scanning | Proposed files or changes could contain credentials or private values |
| Dependency review | Dependencies change or the project policy requires refreshed advisory checks |
| Documentation | Requirements, comments, or instructions change |
| Defect record verification | New or changed defect records; inspect prior history and unresolved applicable defects |
| Repository documentation | Installation, user behavior, operations, dependencies, licensing, or release content changes |
| Skill selection and activation | A required skill applies to the assigned work |

Assess every category and record a short reason for exclusions.
A small change may use focused tests. Expand coverage for shared code, access rules, migrations, or other broad risks.
An unavailable tool remains BLOCKED when its check is required.

For each selected check, record its owner, tool, command, working directory, execution environment, and expected evidence.
Use [machine-verifiable standards](../../shared/verification-rules.md) to link mapped rules to selected checks.
Record the applicable rule IDs, limitations, and remaining independent review.
Keep unmapped mandatory requirements in the approved plan.
Do not treat catalog validation as execution evidence.
Reuse verified setup records until a relevant tool, environment, permission, or policy changes.
Define who reviews findings and grants final approval.
Retain the project's human approval policy for new dependencies and security exceptions.

## CI projects

Configure only the selected required jobs.
Check actual execution, exit codes, coverage, and artifacts.
Treat skipped, neutral, stale, or empty results as unverified when execution was required.
Keep job credentials minimal and exclude production credentials from untrusted jobs.
Verify a deliberate failing check blocks acceptance through the configured process.
If the owner has chosen protected branches, verify the configured rules when the provider supports them.
If protection is not selected or not available, record the approved review and integration procedure.
Documented instructions do not enforce branch protection.

## Accept and release

Follow [delivery gates](delivery-gates.md) for review and final acceptance.
Verify current evidence, required approvals, and project records before accepting the change.
The author cannot provide independent approval of the same change.
Use only the recorded integration authority.
Keep release permission separate from merge permission.
Use explicit human release approval and the approved release process.
