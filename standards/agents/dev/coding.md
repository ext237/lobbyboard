# Code Quality Standard

**Scope:** All application source files, tests, scripts, APIs, and data operations.

**Authority:** Approved project requirements define behavior. Technology guides define language syntax, naming forms, tools, and library-specific rules.

Use only sections applicable to the task and approved project policy.
Record excluded checks with reasons in the verification plan.
Git evidence uses commits and PRs. Directory evidence uses saved review records and manifests with content hashes.
Run selected tools in the recorded environment, working directory, and installed location.
Reuse existing approvals within their recorded scope.

## Decision priorities

Apply this order when requirements or design choices compete:

1. **Security and correctness:** Keep every required protection and approved result.
2. **Accessibility and reliability:** Preserve usable access and predictable failure behavior.
3. **Performance and resource efficiency:** Avoid needless work and meet approved limits.
4. **Readability and maintainability:** Keep the implementation clear and testable.
5. **Delivery speed and novelty:** Do not select a tool or technique for novelty alone.

These priorities do not permit failures in a lower item.
Meet all approved requirements rather than exchanging one failure for another.
Prefer a current, supported language feature when it improves the result.
Do not use a newer feature without a verified compatibility plan.
Require measured evidence and human approval for a material performance or maintainability tradeoff.
Stop and request a decision if two mandatory requirements cannot both be met.

## Purpose and readability

1. Give every class, function, variable, field, and test a name that identifies its meaning.
2. Use one approved term for one domain concept.
3. Keep names consistent with the approved data dictionary and public contracts.
4. Give each function one observable responsibility.
5. Keep related decisions together when separation would make the code harder to follow.
6. Avoid an abstraction that serves no real reuse, validation, or domain boundary.
7. Make important inputs, outputs, failures, and side effects clear to a reviewer.
8. Give each nontrivial class a clear responsibility and a documented public contract.
9. Use the selected technology guide for exact type and documentation syntax.
10. Remove comments that are no longer correct.

## Design and boundaries

Follow [architecture boundaries](../../shared/architecture-boundaries.md) for approved internal dependency rules.
Use the selected language analyzer to check prohibited dependencies and cycles.

1. Separate external input handling from domain decisions.
2. Keep protected operations behind an approved authorization boundary.
3. Validate values before the trusted service uses them.
4. Treat every network message, file, command argument, and external record as untrusted.
5. Avoid hidden I/O in functions that appear to calculate or read values.
6. Define which component owns each durable record and state transition.
7. Keep shared behavior in one authoritative implementation.
8. Do not create a second permission, logging, scheduling, or UI system without approval.
9. Use small typed request objects for complex inputs where the language supports them.
10. Apply exact parameter rules from the active language guide.

## Correctness and failure behavior

Implement durable solutions at their authoritative source.
Do not introduce temporary application-code workarounds, duplicate control paths, or speculative fixes.
Escalate unresolved causes or constraints instead of weakening the design.
Follow [defect management](../../shared/defect-management.md) for evidence-led correction.

1. State the expected result before implementation.
2. Define behavior for invalid, missing, denied, stale, and duplicate requests.
3. Use a clear error type or result when the caller can recover.
4. Do not hide a failed operation behind a success result.
5. Protect related durable writes with the approved transaction model.
6. Make retries safe when a caller or worker can repeat an operation.
7. Define cancellation and cleanup for work that can stop early.
8. Keep secret and protected data out of errors, logs, and test evidence.
9. Do not add a new behavior or public interface without approved requirements.

## Performance and maintainability

1. Assess performance for every source-code change, including presentation files.
2. Record the expected impact and the reason for that assessment.
3. Measure before and after when a change can affect response time or resource use.
4. Use an approved target when a new feature has no existing baseline.
5. Check algorithms, queries, network calls, memory, rendering, and asset costs as applicable.
6. Avoid unbounded loops, queries, retries, payloads, and background work.
7. Keep test data and environment stable during comparisons.
8. Record the cost of new dependencies and network requests.
9. Do not weaken security, correctness, accessibility, or reliability for speed.
10. Prefer code that is efficient and understandable without needless abstractions.
11. Require measured evidence and human approval for material tradeoffs.
12. Follow `framework/standards/shared/performance.md` for the assessment and review evidence.

## Documentation and review

1. Use the general writing standard for authored text.
   Write source comments with its ASD-STE100-inspired comment rules.
   Apply controlled technical writing only to controlled instructions and criteria.
2. Use the active technology guide for function and class documentation rules.
3. Document exceptions only when they change the caller's required behavior.
4. Keep public examples consistent with the actual interface.
5. Record an approved exception when a required coding rule cannot apply.
6. Do not suppress an analysis warning without a documented technical reason.
7. Require an independent reviewer for important behavior changes.
8. Include the exact commit and observed test evidence in the review.

## Function size and code complexity

1. Keep each function focused on one observable responsibility.
2. Prefer smaller functions when this makes control flow easier to review.
3. Do not move code into meaningless helper functions only to meet a line limit.
4. Review high branch counts, deep nesting, repeated logic, and large functions.
5. Use available language tools to detect large functions before review.
6. Apply function-size and complexity checks to each applicable source language.
7. Review large source units, components, templates, styles, and data operations for their actual risks.
8. Run `python3 standards/shared/tools/check_code_structure.py` on the changed source paths.
9. Review authored source files above 600 lines for mixed responsibilities.
10. Block authored source files above 2,000 lines without an approved exception.
11. A missing analyzer is NOT VERIFIED. Do not record it as PASS.
12. Treat a hard function-size failure as a code-review blocker.
13. Request an explicit human exception when a large function cannot be simplified safely.
14. Review security and test impact before splitting a transaction or state machine.

## Minimum acceptance checks

- **Correctness:** Tests prove the approved success and failure outcomes.
- **Authorization:** Relevant negative tests reject forbidden actors and protected data access.
- **Readability:** Names and documentation identify purpose, inputs, results, and side effects.
- **Maintainability:** The change follows the selected technology and project architecture.
- **Performance:** Every source change has an impact assessment and required measurements.
- **Safety:** Logs, errors, and test artifacts do not expose protected values.
- **Traceability:** The task links its requirement IDs, tests, reviewer, and exact tested commit.

**Acceptance rule:** A change does not pass because the developer or agent reports that it appears correct.

## Presentation and server trust boundaries

1. Read the applicable technology guides when a task changes markup or forms.
2. Read the applicable interface guide when a task changes layout or visual styles.
3. Keep presentation separate from server validation and business decisions.
4. Authorize each protected read, write, record, and field at the server boundary.
5. Treat valid data as untrusted until the actor has permission to use it.
6. Filter outgoing records and field values before rendering or serialization.
7. Apply the same authentication standards to internal tools and services.
8. Flag security-sensitive markup for the applicable security tests.
9. Reject nonconforming interfaces when applicable accessibility tests fail.

## Reproducible naming and formatting

1. Use the native language rules in the selected technology guide before applying template preferences.
2. Use one approved coding style for each language in the repository.
3. Follow the selected guide and approved checked-in formatter configuration.
4. Preserve required framework identifiers, published APIs, database names, and wire field names.
5. Use approved domain terms for functions, variables, parameters, types, and components.
6. Name Boolean values for their true state and include units in names when useful.
7. Name operations for their observable effect and values for the data they represent.
8. Avoid temporary names, personal initials, unexplained abbreviations, and redundant type prefixes.
9. Do not mix conflicting quote, brace, semicolon, import, or indentation styles within one language.
10. Keep formatter and linter versions stable through an approved project toolchain and lockfile.
11. Commit formatter and linter configuration before agents perform application development.
12. Do not install a new formatter, linter, or plug-in without human project manager approval.
13. Run each installed approved formatter in check mode on the changed files.
14. Run native identifier and quality lint checks on the changed code.
15. Treat an unavailable mandatory check as not verified and block acceptance.
16. Record approved project exceptions before coding. Do not invent exceptions per session.
17. Do not reformat unrelated code during a bounded change.
18. Require reviewer approval before renaming an established public symbol or adopting a new style.

A formatting check verifies syntax layout, not the quality or meaning of identifiers.
A generic source checker cannot replace each language's native naming analyzer.
Use the approved project configuration, not personal style or an agent's previous session.

## File ownership, naming, and placement

1. Inspect the repository tree before creating or moving a file or directory.
2. Identify the runtime, build system, package manager, and deployment model.
3. Read the selected technology guide before choosing a new filename or location.
4. Apply the platform and toolchain rules before any project convention.
5. Use the project convention when no platform rule controls the path.
6. Preserve an approved layout when it meets the native tool requirements.
7. Give each source file, test, document, asset, and generated file one owner.
8. Use one directory for each responsibility. Do not add competing owner directories.
9. Create a directory only when its first approved file needs that directory.
10. Do not create a directory for work that is not in the approved task.
11. Keep entry points small. Place reusable behavior with its owning feature.
12. Keep HTTP transport, domain rules, authorization, and storage in their approved owners.
13. Place shared code in one approved owner. Avoid competing `common/`, `helpers/`, and `utils/` trees.
14. Keep tests with their owning feature or in the native test directory.
15. Keep developer scripts separate from published command entry points.
16. Keep configuration files in the native tool location. Do not commit live secrets.
17. Keep generated output separate from source. Do not edit generated files by hand.
18. Keep public assets separate from private uploads and runtime state.
19. Name files for their purpose. Do not use `new`, `temp`, `final2`, or arbitrary dates.
20. Follow the native naming and case rules for types, modules, assets, and tool files.
21. Check for filename case conflicts before committing cross-platform source.
22. Do not copy a file into several directories to avoid fixing an incorrect reference.
23. Obtain human approval before changing a published path or established layout.
24. Do not reorganize unrelated files as part of a small assigned task.
25. Update imports, build settings, tests, and documentation after an approved move.
26. Run `python3 standards/shared/tools/check_project_layout.py` after changing the file tree.
27. Have an independent reviewer confirm native paths and unresolved findings.

**Platform and toolchain rules:** These rules keep builds, imports, routes, and package loading valid.
A filename or path required by the selected tool has priority over our naming preference.

**Project conventions:** These rules choose a consistent name when several names are valid.
Use the technology guide's stated convention for every new file or directory.
An existing approved project layout takes priority over a different optional example.
Do not apply a generic pattern to a name required by the native toolchain.

Before creating or moving a file, record its full path, owner, purpose, and naming rule.
Check the actual build and import configuration, not only the apparent folder names.
Preserve public paths and applied migration filenames without an approved migration plan.
The layout checker cannot prove native filename or path compliance.
Request independent review of toolchain rules and project naming conventions.

## Root project map

1. Maintain a root `PROJECT_MAP.md` that identifies major directories, key instruction paths, and approved owners.
2. Keep the map short and current. Do not use it as a second technology guide or full file inventory.
3. Consult it before adding files or directories. Validate the existing owner before creating another one.
4. Update it in the same feature PR when an approved change alters mapped paths or responsibilities.
5. A map entry cannot authorize access to a restricted path. A restriction change needs human approval.
6. Follow `framework/standards/agents/supervisor/AGENTS.md` for initial ownership and final orchestration review.
