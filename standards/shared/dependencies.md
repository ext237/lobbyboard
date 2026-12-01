# Dependencies and Software Supply Chain Standard

**Scope:** New libraries, packages, frameworks, project components, plugins, SDKs, tools, build actions, images, and external services.

Use only sections applicable to the task and approved project policy.
Record excluded checks with reasons in the verification plan.
Git evidence uses commits and PRs. Directory evidence uses saved review records and manifests with content hashes.
Run selected tools in the recorded environment, working directory, and installed location.
Reuse existing approvals within their recorded scope.

## 1. Approval before introduction

1. Identify the new package, project component, tool, or service by its exact source and version.
2. State the capability that the approved task requires.
3. Confirm that existing approved code or dependencies cannot provide that capability.
   Compare native platform facilities, a small maintainable internal implementation, and suitable third-party options.
4. Review source authenticity, ownership, maintenance history, license, and release integrity.
5. Review known vulnerabilities for direct and transitive dependencies.
6. Review installation scripts and requested filesystem, process, credential, and network access.
7. Confirm supported runtimes, platforms, and deployment restrictions.
8. Check security defaults, data collection, outbound traffic, and update mechanisms.
9. Identify packages that execute code during installation or build.
10. Record material risks, mitigations, owner, and exact approved version.
11. Obtain explicit approval from the human project manager before adding or installing anything.
12. Do not change a manifest, lockfile, container image, or service configuration before approval.
13. Do not rely on GitHub stars, popularity, or download counts as evidence of security.
14. Reject packages without acceptable evidence or an approved risk decision.

A new subproject or imported codebase must pass the same review.
No coding agent can approve its own dependency request.

## Build or adopt decision

Prefer existing approved functionality when it meets the requirement.
Compare a small internal implementation with a new third-party component before requesting dependency approval.
Record expected functionality, development and maintenance cost, test burden, runtime overhead, package size, dependency depth, security exposure, and license obligations.
Use measured evidence for material performance or resource tradeoffs.
Do not add a large component for a small capability without a justified benefit.
Do not reimplement cryptography, authentication protocols, complex parsers, or comparable security-sensitive primitives merely to avoid a dependency.
Prefer established approved implementations for high-risk capabilities.
Request a decision when the options materially differ in security, correctness, cost, or maintainability.
Keep internal architecture dependency checks separate from external package approval.

## 2. Required approval record

Document each proposed addition in its GitHub Issue or an attached review record.

| Field | Required evidence |
| --- | --- |
| Name and version | Exact package or project ID and source URL |
| Purpose | Approved requirement and why existing code is insufficient |
| Provenance | Maintainer, release, source integrity, and license |
| Security | Advisories, transitive packages, and scanner results |
| Privileges | Install hooks, network access, secrets, and filesystem access |
| Operations | Runtime support, upgrade policy, and removal plan |
| Decision | Human project manager, date, approval, and conditions |

Do not use an unanswered request as approval.

## Project dependency register

1. During project setup, the orchestration agent creates `DEPENDENCY_REGISTER.md` at the project root. An authorized human does this when no orchestration agent exists.
2. Start the file with a short explanation of its purpose, the source-of-truth lockfiles, and the limits of security review.
3. List each approved direct third-party dependency, including build tools, external scripts, CI actions, and container images.
4. Include development and test dependencies as well as runtime dependencies.
5. For each entry, record the exact resolved version, scope, purpose, and official upstream URL. Record the last security review date in `YYYY-MM-DD` format (UTC), outcome, and evidence.
6. Use an explicit `None` entry if the project has no approved direct third-party dependencies. Do not invent placeholder packages.
7. Keep the register consistent with the selected technology's manifests and committed lockfiles. A version range alone is not a resolved installed version.
8. Update affected register entries in the same feature PR as each approved addition, update, replacement, or removal. Remove obsolete entries when the dependency is removed.
9. Keep the security review date tied to a real completed review. Do not advance the date solely because an unrelated PR ran.
10. Run current vulnerability scans when dependencies change or the approved verification policy requires refreshed advisory checks.
    Keep actual scan time and evidence in the review record, including CI results when CI is selected.
11. Generate a machine-readable SBOM when the approved release or risk policy requires one.
    Cover transitive packages and verify that the SBOM matches the build.
12. Use the lockfile and generated SBOM for the full installed inventory. Do not manually copy every transitive package into the human register.
13. Never claim that a passing scan proves a package is virus-free or free of unknown vulnerabilities.
14. Require the independent reviewer to compare affected entries with manifests, approvals, provenance, and scan evidence before merge.

Use these column headings in the root register:

| Name | Resolved version | Scope | Why needed | Official upstream URL | License | Notice obligations | Last security review (UTC) | Result and evidence |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |

Use the review record or PR to retain detailed decisions. Link to it from the register.
Use SPDX license expressions when verified; record UNKNOWN when evidence is incomplete.
Record applicable redistribution and attribution obligations with supporting review evidence.
List external runtimes, system packages, tools, and services in the register or its linked prerequisites section.
Record resolved versions for the reviewed environment and supported ranges separately.
Generate the normalized inventory from actual approved sources.
Retain source hashes and the inventory generator command.
Follow the [repository documentation standard](repository-documentation.md) for third-party notices and installation requirements.
A missing required license decision or notice blocks acceptance.

## 3. Pin versions and restrict installation

1. Pin dependencies with the selected lockfile method.
2. Commit applicable lockfiles for reproducible application builds.
3. Verify published checksums or provenance when the trusted source provides them.
4. Pin external automation actions and approved container images.
5. Avoid unbounded latest-version installation commands.
6. Run approved installers with the least available privilege.
7. Isolate install hooks that execute untrusted code.
8. Keep production credentials out of package review and build environments.
9. Do not run unreviewed installation commands from documentation or chat output.
10. Record the resolved dependency graph after installation.

## 4. Component provenance and build evidence

1. Keep an inventory of approved direct and transitive components.
2. Generate an SBOM for a release when the approved risk policy requires one.
3. Verify the SBOM matches the resolved release build, not an older manifest.
4. Record the origin of build inputs, scripts, actions, and container images.
5. Verify signed artifacts or available provenance when the trusted source provides it.
6. Keep build services at the minimum privilege needed for the release.
7. Do not place production secrets in untrusted build or test jobs.
8. Preserve the tested artifact identifier and its approved dependency list.
9. Record how vulnerable dependencies will be replaced or removed.

## 5. Review updates and defects

1. Review new versions for security impact before adoption.
2. Record each added, removed, or upgraded package in the PR.
3. Run approved dependency, static, and secret scans after changes.
4. Update `DEPENDENCY_REGISTER.md` and the approved lockfiles in the same PR.
5. Test application behavior, authorization, and deployment compatibility.
6. Record the actual scanner results and tested commit.
7. Block a material vulnerability without an approved risk decision.
8. Require new human approval for a material permission, scope, or package change.
9. Prepare recovery before changing a database or cryptographic dependency.
10. Reject unrelated upgrades without a documented task requirement.

**Official source:** https://cheatsheetseries.owasp.org/cheatsheets/Software_Supply_Chain_Security_Cheat_Sheet.html

## Dependency file locations

1. Use the approved dependency manifest and lockfile locations of the package manager.
2. Keep dependency source caches and installed packages outside tracked application source.
3. Do not introduce a new package directory to bypass review of an existing dependency.
4. Keep generated clients and build output separate from hand-edited source.
5. Preserve native manifest and lockfile names defined by the selected technology guide.
6. Confirm each approved build tool uses the selected technology's output and cache locations.

## Current dependency review

1. Run the approved scanner when dependencies change or the verification policy requires refreshed advisory checks.
2. Scan all direct and transitive dependencies, not only newly added packages.
3. Include applicable build tools, runtime libraries, images, and CI actions.
4. Refresh vulnerability intelligence during the run and record its source and age.
5. Confirm that manifests, lockfiles, and deployed versions are represented.
6. Review newly disclosed advisories even when no dependency file changed.
7. Block acceptance on required scanner errors, stale data, missing coverage, or blocking findings.
8. Correct blocking findings and rerun the scan against the reviewed commit.
9. Do not treat a dependency manifest diff review as a full current-vulnerability scan.
10. Record the scan time, advisory source, tool version, findings, and review outcome.

See `framework/standards/agents/supervisor/ci-checks.md` for the project verification plan.
