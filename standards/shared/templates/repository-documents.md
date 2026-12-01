# Repository document outlines

Use these headings in new repositories.
Adapt headings to existing approved documents and record the exact names in the documentation plan.
Write project facts instead of leaving empty template sections.
Use explicit applicability reasons for excluded sections.

## README.md

- Overview: Purpose, intended users, and principal capabilities.
- Requirements: Supported platforms and prerequisites.
- Quick start: Minimal verified steps to begin using the project.
- Documentation: Links to applicable installation, user, administrator, and contributor guides.
- License and support: Project license, support channel, and security reporting link.

## API guide

Use the [API guide template](api-guide.md) when the project provides or consumes APIs.
Link the guide and applicable contract versions from the README.

## INSTALL.md

- Requirements: Runtime, operating system, database, tools, versions, and required dependencies.
- Installation: Verified commands for an approved clean environment.
- Configuration: Required settings, environment variable names, and safe examples.
- Verification: Startup, smoke test, and expected results.
- Troubleshooting: Common failures, recovery, upgrade, and removal as applicable.

## CHANGELOG.md

- Unreleased: Pending changes grouped by meaningful category.
- Released versions: Actual release date, version, changes, compatibility, and upgrade instructions.

Do not add a release heading before a release occurs.
An Unreleased section can state that no changes are pending.

## LICENSE

Use the owner's approved license or private-use terms.
Preserve the complete required text and copyright notices.

## THIRD_PARTY_NOTICES.md

- Notices: Applicable components, versions, copyright notices, license terms, and required additional material.
- Generation and review: Inventory source, generator command, reviewed revision, and evidence.

Use a table with Name and Resolved version columns for components with recorded notice obligations.
Link to retained complete license texts when required.
Do not replace required license text with a short identifier.

## DEPENDENCY_REGISTER.md

- Inventory: Explain the source-of-truth manifests and lockfiles.
- Dependency table: Use the columns defined in the dependency standard.
- External prerequisites: Required system tools, services, and optional developer tools.

## PROJECT_MAP.md

- Architecture: Major components, public interfaces, and responsibilities.
- Paths and owners: Canonical source, test, documentation, and configuration locations.
- Verification: Approved test commands, restrictions, and operational references.

## CONTRIBUTING.md

- Development setup: Link to installation and development prerequisites.
- Workflow: Tasks, changes, reviews, tests, and approvals.
- Standards: Link to applicable coding and documentation policies.

## SECURITY.md

- Reporting: Approved private disclosure channel and handling procedure.
- Supported versions: Actual supported versions and security maintenance policy.

Do not invent an email address, response commitment, or support policy.

## User guide

- Getting started: Access, prerequisites, and permissions.
- Workflows: Supported user actions, expected results, and recovery.

## Administration guide

- Configuration: Approved settings and access requirements.
- Operations: Deployment, monitoring, upgrades, and maintenance.
- Recovery: Backup, restore, and troubleshooting procedures.
