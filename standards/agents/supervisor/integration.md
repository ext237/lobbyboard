# Git and Agent Delivery Workflow

**Scope:** Task isolation, reviews, test evidence, integration, and release.

Apply Git, Issue, PR, and branch steps only when the selected workflow uses them.
For directory projects, use saved tasks, isolated working copies, and revision manifests with content hashes.
Store review findings and approval in the saved project record.
Reuse recorded authorization and unchanged review evidence. Repeat affected checks after relevant inputs change.

## Define a bounded task

1. Link the Issue to the current approved requirement IDs.
2. State one observable result and its expected failure behavior.
3. List required prerequisites and exact in-scope components.
4. List files or contracts that must not change.
5. Identify relevant security, data, logging, and accessibility checks.
6. Link the Issue to permanent QA case IDs.
7. State whether human QA is required for acceptance.
8. Stop the Issue when an approved source is missing or contradictory.

## Work in isolation

1. Create a separate branch or Git worktree for each writing agent.
2. Do not let two agents modify one mutable checkout at the same time.
3. Restrict each agent to the files and tools it needs.
4. Keep all implementation work off `main` and other protected integration branches.
5. Make small commits that describe a complete change.
6. Record the base commit and final commit SHA for review.
7. Do not let an agent change branch protection or approval gates without separate authorization.

## Implementation and local tests

1. Read the applicable universal and technology standards.
2. Implement only the approved behavior.
3. Add or update automated tests for the new behavior.
4. Include denied, invalid, failure, and boundary cases as applicable.
5. Run direct and impacted tests in a disposable local environment.
6. Record actual commands and outcomes rather than a proposed test plan.
7. Use the same final commit for review and test evidence.
8. Keep credentials, customer data, and private log values out of PR artifacts.

## Independent review

1. Give a reviewer the approved sources and the diff.
2. Require the reviewer to inspect the implementation rather than repeat agent claims.
3. Confirm that names, contracts, documentation, and scope remain consistent.
4. Review authorization and data disclosure boundaries for protected features.
5. Compare test cases with the approved success and failure requirements.
6. Record confirmed defects in their permanent requirement-linked repository records.
7. Link each PR finding to its record and precise file or test reference.
8. Block acceptance while a material finding remains open.
9. Require a regression test when a defect receives a code fix.
10. Repeat affected checks after the fix changes the final commit.

Follow [defect management](../../shared/defect-management.md) for attempt history and supervisor closure.

## Merge and release

1. Confirm the selected delivery evidence against the current commit.
2. Record automated and human QA separately.
3. Apply the approved independent writing review to authored text.
4. Confirm that no required check has status NOT VERIFIED.
5. Verify authorized approval before the merge.
6. Record a platform limitation when GitHub cannot enforce a required gate.
7. When platform branch protection is unavailable, use the recorded supervised integration procedure and selected check evidence.
8. Do not claim that a manual rule is an enforced GitHub branch control.
9. Follow `framework/standards/agents/supervisor/ci-checks.md` for applicable checks and evidence.
10. Block acceptance when required applicable tests or QA have not passed.

## Release, migration, and recovery

Follow [release lifecycle](../../shared/release-lifecycle.md) for application and API versions, build evidence, and deployment compatibility.
Use [incident management](../../shared/incident-management.md) for production failure intake and authorized recovery.

1. Identify database and API compatibility changes before release.
2. Check forward and backward migration behavior with representative data.
3. Use a tested rollback or recovery path for a failed deployment.
4. Rehearse data restore in an isolated environment when protected state changes.
5. Confirm that the deployed artifact matches the tested commit and build.
6. Record the exact build inputs and approved dependency versions.
7. Generate an SBOM and provenance evidence when the release policy requires it.
8. Keep build and signing credentials outside untrusted jobs.
9. Verify application health and key user actions after deployment.
10. Stop release if a mandatory rollback, restore, or integrity check fails.
11. Record the human release approval and the recovery owner.

A successful PR review does not certify the entire application.

## Directory changes and review

1. Include proposed new paths in the change description.
2. Explain the owner and naming reason for each new directory.
3. Require project manager approval for exceptions and structural migrations.
4. Include import, link, build, and test updates with an approved move.
5. Do not leave old copied files after a migration.
6. Run `python3 standards/shared/tools/check_project_layout.py` before requesting review.
7. Record any remaining warnings and the independent layout review result.
8. Reject new tracked runtime logs or generated build output.

## Project integration controls

Apply the workflow selected during setup.
For Git projects, confirm the target branch and authorized integration process.
For CI projects, configure selected required checks and inspect their execution evidence.
Follow the project owner's approved branch-protection choice. When protection is unavailable or not selected, document the review and integration procedure.
Require the configured independent approvals for the reviewed change.
Keep authorship separate from approval and integration.
Preserve existing branch restrictions and required checks.
Use the approved release process with human authorization for production changes.

Local-directory projects use the shared verification policy and a saved snapshot with content hashes.
