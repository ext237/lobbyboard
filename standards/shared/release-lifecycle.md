# Application and API release lifecycle

**Scope:** Versioned applications, utilities, libraries, APIs, and applicable external API consumers.

Use the approved project versioning policy.
Use Semantic Versioning for applications and API contracts by default when they define a public compatibility contract.
Respect an approved existing version scheme or platform requirement.
Record the application version separately from the API contract version when their compatibility lifecycles differ.

## Application versions

Use MAJOR.MINOR.PATCH for the default version scheme.
Use a major increment for incompatible public behavior or contract changes.
Use a minor increment for backward-compatible capabilities.
Use a patch increment for backward-compatible defect corrections.
A patch release is a version category, not permission for a temporary workaround.
Record prerelease identifiers for unreleased builds when applicable.
Do not label a development build as a published release.
Use a single authoritative version source and derive display, build, package, and release metadata from it where possible.

Record the current application version and release status in README.md.
Link to CHANGELOG.md, installation instructions, and supported versions.
Update affected version references and release notes together.
Preserve published release identities and artifacts.
Do not silently replace a published artifact with different contents under the same release identifier.

## API contract lifecycle

Apply this section when the project provides or consumes an API.
Declare the provided API version or versions separately from the application version.
For consumed APIs, record the upstream provider and selected contract version or compatibility policy.
Do not claim an upstream version when the provider does not publish one.
Choose the native version negotiation or routing convention and record it in the architecture.
Preserve approved endpoints, methods, payloads, errors, permissions, and semantics within a compatible version.
Test consumers against the affected contract.
Identify a breaking change before implementation.
Use an approved new major contract version, compatibility layer, or migration plan for incompatible changes.
Do not make a security fix conditional on retaining unsafe behavior.

Record deprecations with their replacement, affected versions, migration instructions, support window, and removal approval.
Communicate the deprecation before removal when the approved lifecycle permits it.
Test old and new supported clients and applicable data compatibility.
Document exceptions required for urgent security protection.

## API documentation

Keep the user-facing API guide at `docs/api/README.md` by default.
Link it from README.md and the user guide when applicable.
For provided APIs, document base location, version selection, authentication, permission requirements, operations, examples, error behavior, rate limits, pagination, and compatibility policy as applicable.
For consumed APIs, document integration setup, provider versions, configuration key names, limits, failure behavior, and operational dependencies.
Link the canonical machine-readable contract, such as the approved OpenAPI document, rather than duplicate it.
Never place credentials or private endpoints in public documentation.
Keep examples executable against authorized synthetic environments when practical.
Test documentation and contracts against the reviewed implementation.
Update the API guide and affected clients in the same change set as the contract change.

## Release and database compatibility

Build from the exact reviewed revision, locked dependencies, and recorded environment.
Record toolchain versions, build command, artifact identity, and release approval.
Use deterministic inputs and test the reproducibility required by the approved project policy.
Do not claim byte-for-byte reproducibility without verification.
Run applicable functional, security, accessibility, documentation, dependency, and migration gates.
Follow the existing SQL and integration standards for forward migration and recovery.
Verify supported old and new application and schema combinations when rolling deployment requires them.
Define backup and recovery steps before a migration that changes protected or durable data.
Test against representative isolated data with the actual database engine.
Do not claim that a destructive migration is reversible without tested recovery.

Use feature flags only for approved release or product behavior.
Record owner, scope, access rules, default, expiry or permanent purpose, and removal plan.
Test both applicable flag states.
Do not use a flag to conceal a defect or bypass a security control.

Follow the approved deployment authority.
Record the released revision, versions, artifacts, migration results, and recovery evidence.
Keep production release approval separate from code merge approval.

**Reference:** https://semver.org/spec/v2.0.0.html
