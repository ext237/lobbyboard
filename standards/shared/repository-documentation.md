# Repository documentation standard

**Scope:** New and existing project repositories, including distributable libraries, applications, and internal tools.

The repository must enable a new user or developer to understand, install, operate, and maintain the project.
Keep each fact in one authoritative location.
Link to that location instead of copying instructions.
Use the [general writing standard](general-writing.md) for ordinary explanatory prose.
Apply [controlled technical writing](technical-writing.md) to required technical procedures and acceptance criteria.

## Required documents

Use these default paths. Preserve approved existing documentation paths.
Record all applicable documents, owners, required sections, and exclusions in the setup record.
The project owner must approve exclusions and path overrides.
Do not create empty placeholder documents.

| Document | Default path | Applicability |
| --- | --- | --- |
| Overview | `README.md` | Every repository |
| Installation | `INSTALL.md` | Installable or executable projects |
| Release changes | `CHANGELOG.md` | Versioned or distributed projects |
| Project license | `LICENSE` | Every repository; use the owner's approved terms |
| Third-party notices | `THIRD_PARTY_NOTICES.md` | Applicable redistribution or attribution obligations |
| Dependency register | `DEPENDENCY_REGISTER.md` | Every project |
| Project map | `PROJECT_MAP.md` | Every project |
| Contribution guidance | `CONTRIBUTING.md` | Projects with multiple contributors |
| Security reporting | `SECURITY.md` | Projects with reportable security issues |
| User guide | `docs/user-guide/README.md` | Projects with user-facing behavior |
| Administration guide | `docs/administration/README.md` | Projects with operational or administrative duties |
| API guide | `docs/api/README.md` | Projects that provide or consume APIs |

The owner must select the project license. Never choose or change licensing terms on the owner's behalf.
For a private project, use the approved private-use terms.
Preserve required upstream copyright and license text.

## Content requirements

Use the [document outlines](templates/repository-documents.md) to create the applicable files.
Keep the README concise. Link to installation, user, contributor, security, and license documentation as applicable.
Record the application release version and status.
For projects that provide or consume APIs, document the applicable contract versions and link the API guide.
Follow [release lifecycle](release-lifecycle.md) for version, compatibility, and API documentation rules.
State supported environments, prerequisites, and a quick start.
Make the full installation procedure reproducible from a clean approved environment.
Document configuration, environment variable names, database setup, build steps, test commands, and removal or recovery where applicable.
Distinguish required runtime dependencies from optional development and test tools.
Use safe sample values. Do not include credentials or private data.
Record actual installation commands and supported versions rather than guessing.

Maintain a release-oriented changelog, including an Unreleased section.
Record user-visible changes, fixes, security changes, compatibility changes, and upgrade instructions.
Do not duplicate individual Git commits in the changelog.
Keep unreleased work distinct from published releases.
Do not invent release dates or version numbers.

Create user guides for approved workflows and expected results.
Include prerequisites, permissions, error recovery, and relevant limitations.
Document administrative setup, monitoring, backup, restore, updates, and troubleshooting where applicable.
Keep operational procedures consistent with approved security controls.
Link documentation to the relevant feature or operational requirements.

## Dependencies and licensing

Follow the [dependency standard](dependencies.md).
Document direct runtime, build, development, test, service, and system prerequisites.
Record exact resolved versions, license expressions, purpose, and review evidence.
Use manifests, lockfiles, and approved inventory tools as sources.
Record applicable third-party copyright and license notices.
Include full license text or source offers when the applicable terms require them.
Include applicable transitive and bundled components in redistribution review.
Do not infer legal compliance from a scanner or SPDX identifier alone.
Refer unresolved license compatibility or obligations to the owner.
Keep generated inventories and notices reproducible from the reviewed release inputs.

## Maintenance workflow

1. The document writer identifies affected documentation during requirement and task planning.
2. The developer records actual implementation, configuration, and dependency changes.
3. The writer updates applicable user and operational documentation in the same change set.
4. QA checks the affected instructions against the running application.
5. Security reviews applicable dependency and license evidence.
6. The supervisor checks required files, links, ownership, and current evidence.
7. Obtain independent review before acceptance.

A feature is incomplete when its required documentation is missing or inaccurate.
Do not defer required user documentation to an unspecified future task.
For a changed installation procedure, test installation in a clean disposable environment.
For unchanged procedures, reuse current evidence only when the relevant inputs remain unchanged.
Record the tested revision, environment, commands, and observed outcomes.
Keep human review separate from mechanical checks.

## Mechanical verification

Use the selected `check_repository_documentation.py` checker.
Use the approved documentation plan to identify applicable files and paths.
Run the approved dependency inventory generator before verification.
Check document presence, required headings, local links, dependency records, and selected version and license metadata.
Record incomplete inventory or notice evidence as NOT VERIFIED.
The checker cannot prove instruction correctness, complete dependency discovery, or legal compliance.
Verify actual installation and usage separately.
See the [tool catalog](tools/README.md) for command forms and input formats.
