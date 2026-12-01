# Lobbyboard standards installation plan (draft)

Source revision: 0e89cdbcc7cf7c1b0bb3e4cf8b67544f2e2c89a5 in ext237/developer-agents-standards.

## Scope

Standalone WordPress plugin for a multi-tenant office building directory. PHP 8.2 or later, native WordPress APIs, HTML, CSS and JavaScript only. No third-party runtime dependencies. Use WordPress coding standards and WCAG 2.2 AA. Support current stable WordPress and previous major release, and current Chrome, Firefox, Safari and Edge.

## Proposed installation

- Root AGENTS.md: human supervisor, independent review, restricted production testing and project-specific rule precedence.
- standards/agents/dev/technologies/{wordpress,php,html,css,javascript}.md: matching source guides.
- standards/agents/{dev,qa,security,doc-writer}/: applicable role instructions and supporting guides.
- standards/agents/supervisor/: delivery gates, integration and CI guidance adapted for human supervisor.
- standards/shared/: agent security, documentation, repository documentation, writing, accessibility, dependencies, test execution, test integrity, defect management, performance and applicable security, architecture, settings and verification guidance.
- Native skill roots: select ASD-STE100, code review, security review, QA verification, documentation review, repository documentation, requirements writing, task decomposition, environment preflight, delivery verification and defect diagnosis; confirm runtime paths and transitive dependencies before installation. No optional design skills selected.
- docs/requirements, docs/tasks, docs/qa, docs/security, docs/defects: minimal records as needed.
- README.md: retain project description and add setup and usage as available.
- LICENSE: replace existing MIT text with approved GPL-2.0-or-later license notice and full license text. Earlier MIT grants are not revoked.
- Project map and dependency register: record actual files and absence of runtime dependencies.
- GitHub Actions: source-only checks. No production credentials or deployment job.

All paths and selections above are proposed. Resolve individual source files, dependencies, exact tool versions, commands, verification rule catalog and document ownership before plan approval. Do not install the entire framework.

## Verification policy

| Check | Method | Owner |
| --- | --- | --- |
| PHP syntax | php -l on plugin PHP files in CI | QA |
| WordPress conventions and common security errors | PHP_CodeSniffer with WPCS in CI, subject to tool version approval | QA/security |
| Static PHP analysis | PHPStan if approved and usable without a live WordPress site | QA |
| WordPress authorization and security | Independent source review of capabilities, nonces, validation, sanitization, escaping, prepared queries and public endpoints | Security |
| Accessibility | Independent source review of semantic HTML, keyboard controls, focus, accessible names and relevant WCAG 2.2 AA requirements | QA |
| Public production smoke checks | Safe read-only checks, no authentication or mutation, when authorized target is available | QA |
| Authenticated, mutating, database-backed or active production scanner checks | NOT EXECUTED until an isolated environment is authorized | QA/security |

Do not report source review as proof of runtime security or accessibility conformance. No active ZAP scans, authenticated automation or state-changing production checks. Record actual test evidence, skipped checks and reasons with the reviewed commit. Do not report a passing check where no applicable source exists.

## Acceptance

Human supervisor approves exact installation plan and merges after independent review and required checks. GitHub branch protection is currently absent; do not change it without explicit approval. Setup remains incomplete until installation and verification are performed. No production access or agent skill activation has been verified.

## Implementation progress

Installed selected guides, worker roles, 14 skills in both native roots, selected checkers and filtered catalogs, project records, GPL license, and source-only CI. Pending: full link and dependency reconciliation, WPCS/PHPStan configuration, execution evidence, independent review and runtime skill activation. Setup remains incomplete. No production tests executed.
