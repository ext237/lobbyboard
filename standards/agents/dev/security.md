# Security Engineering Standard

**Scope:** All application code, APIs, browser interfaces, local services, internal tools, jobs, and test systems.

Use zero trust at each boundary. A valid session never grants permission to every object or field.
Apply the approved project security policy when it requires stronger controls.

Use only sections applicable to the task and approved project policy.
Record excluded checks with reasons in the verification plan.
Git evidence uses commits and PRs. Directory evidence uses saved review records and manifests with content hashes.
Run selected tools in the recorded environment, working directory, and installed location.
Reuse existing approvals within their recorded scope.

## 1. Security plan before implementation

1. Identify protected records, fields, operations, credentials, and services.
2. Identify each actor and the actor's approved permissions.
3. Identify entry points, network exposure, and untrusted data sources.
4. Identify how each security control fails.
5. Map each boundary to an applicable test and accountable reviewer.
6. Record the approved data classification and encryption needs.
7. Record any new dependency and obtain human approval before installation.

## 2. Authenticate and authorize every operation

1. Authenticate every actor through a trusted service boundary.
2. Require authentication for internal tools and internal service APIs.
3. Apply the project's approved authentication requirements even on loopback interfaces.
4. Deny access when identity, scope, or permission data is missing.
5. Authorize every protected operation for the current actor.
6. Authorize the requested record before reading or changing it.
7. Authorize each protected field for reading and writing separately.
8. Recheck authorization before delayed jobs act on protected data.
9. Recheck authorization after role, membership, or session changes.
10. Apply the same access controls to searches, lists, counts, reports, exports, and caches.
11. Check scope in database selection before protected rows reach the response layer.
12. Never accept a submitted role, user ID, owner field, or account ID as proof of authority.
13. Treat hidden, disabled, or absent HTML controls as presentation only.
14. Return only the records and fields the current actor may view.
15. Reject unauthorized changes even when the submitted values are valid.

## 3. Validate all incoming and outgoing data

1. Treat form values, URL parameters, headers, cookies, and JSON as untrusted.
2. Validate input structure, type, size, range, and permitted values.
3. Validate the actor's permission for every requested change.
4. Use a field allowlist for each writable operation.
5. Reject added, unknown, or protected fields under the approved input contract.
6. Prevent mass assignment to roles, owners, scope IDs, and protected state.
7. Apply parameterized SQL queries and allowlisted identifiers.
8. Use destination-specific output encoding and approved rich HTML sanitization.
9. Apply an approved content security policy to browser output.
10. Filter outgoing records and field values before serialization or HTML rendering.
11. Keep denied records out of metadata, errors, logs, and exported files.
12. Use CSRF protection on state-changing session-backed browser requests.
13. Protect sessions against fixation, replay, and invalid origin behavior.

## 4. Validate Host and prevent DNS rebinding

1. Define allowed hosts and ports for every HTTP service at startup.
2. Validate each request's `Host` header or HTTP/2 `:authority` against the allowlist.
3. Reject missing, malformed, duplicate, or unapproved host authority values.
4. Include the port in validation when the service uses a fixed port.
5. Do not trust unverified `Forwarded` or `X-Forwarded-Host` values.
6. Accept forwarded host data only from an explicitly trusted reverse proxy.
7. Do not derive authorization, tenant routing, or reset links from an unchecked host.
8. Test DNS rebinding using a foreign hostname that resolves to a local address.
9. Require rejection even when the request reaches the correct loopback IP.
10. Apply the host policy to internal tools, development servers, and test services.

Host validation does not replace authentication, CSRF protection, origin checks, or outbound URL controls.
For outbound requests, validate address resolution, redirects, and the actual destination.

## 5. Bind local services safely

1. Bind each local development network service explicitly to `127.0.0.1`.
2. Do not bind development services to `0.0.0.0`.
3. Do not depend on a tool's default bind address.
4. Verify the active listening address before running a browser or security test.
5. Do not assume that loopback binding makes an endpoint private from browser attacks.
6. Require authentication for protected local endpoints and all internal tools.
7. Validate Host and applicable Origin values on loopback endpoints.
8. Block remote access to local diagnostics, scanner control APIs, and test databases.
9. Stop and request human approval if a test topology cannot use the required local bind.

Container networking can place the scanner and application in different loopback networks.
Do not weaken binding rules to make an automated scan appear to work.
Use an approved, isolated test design that preserves the required exposure limits.

## 6. Apply an explicit CORS policy

1. Do not enable CORS when no approved cross-origin client needs it.
2. Allow only approved, exact origins with scheme, host, and port.
3. Reject an unapproved or `null` Origin for protected cross-origin operations.
4. Do not reflect an arbitrary Origin into an allow header.
5. Do not use a wildcard for credentialed cross-origin responses.
6. Define allowed methods and headers for each approved use.
7. Apply the approved cookie, credential, and CSRF protections independently of CORS.
8. Verify preflight and actual response headers against the same policy.
9. Test requests from permitted, denied, similar-looking, and malformed origins.

CORS is not authentication or authorization. A non-browser client can send its own Origin header.

## 7. Protect data at rest and in transit

1. Classify sensitive records, secrets, backups, and transmitted data.
2. Use current approved TLS for network traffic, including internal service links.
3. Do not transmit credentials or protected data over unapproved plaintext channels.
4. Encrypt sensitive stored values and backups using approved authenticated encryption.
5. Use disk or volume encryption where the deployment requires it.
6. Use one-way, salted, approved password hashing for passwords.
7. Do not encrypt passwords as a substitute for password hashing.
8. Keep encryption keys outside source code, web assets, and ordinary data exports.
9. Restrict key access, rotation, backup, and recovery through approved procedures.
10. Do not create custom cryptographic algorithms.
11. Test successful decryption, failed authentication, key loss, and recovery when applicable.
12. Document any approved loopback-only transport exception and its scope.

Storage encryption does not replace record authorization. TLS does not protect stored data.

## 8. Approve dependencies before installation

1. Review the entire proposed package and its transitive dependency graph.
2. Check source origin, maintainer history, release integrity, licenses, and advisories.
3. Review package install scripts and required filesystem, process, network, and credential access.
4. Compare the package with approved libraries already in use.
5. Record security findings and the approved version.
6. Obtain explicit human project manager approval before adding or activating the package.
7. Do not use stars, download counts, or popularity as proof of security.
8. Do not install a new tool or package to bypass an unavailable security check.
9. Pin approved versions and commit required lockfiles after approval.
10. Rerun applicable security checks after a dependency change.

See [dependency review](../../shared/dependencies.md) for the required review record.

## Secrets, retention, and recovery

1. Keep secrets out of source code, browser assets, build logs, and test fixtures.
2. Scan changes for credentials and private keys before each commit.
3. Treat a secret found in history as exposed. Revoke or rotate it under the response plan.
4. Use approved secret storage with access limits and a documented owner.
5. Minimize personal data collected, copied, logged, cached, and exported.
6. Define retention and deletion rules for each protected data class.
7. Clear protected client caches when a user signs out or loses access.
8. Keep protected responses out of shared caches and public service-worker storage.
9. Protect backups with the same data classification and key controls as live data.
10. Test backup restoration and access to restored data in an isolated environment.
11. Verify that deletion and retention controls cover backups when required.

## Abuse and failure boundaries

1. Review path traversal in file reads, downloads, uploads, and archive extraction.
2. Prevent SSRF through allowed destinations and verified resolved addresses.
3. Recheck destination addresses after redirects and DNS changes.
4. Reject unsafe object deserialization and untrusted executable payloads.
5. Test concurrent record changes, replay, duplicate requests, and stale versions.
6. Bound request size, CPU cost, concurrency, and time spent on untrusted input.
7. Use rate limits where needed without leaking whether protected records exist.
8. Test error handling when a database, cache, scanner, or external service fails.
9. Use permitted synthetic fixtures for active attack tests. Never target unknown systems.
10. Require independent review for new access boundaries and high-risk data flows.

## Filesystem ownership and sensitive paths

1. Keep application secrets, private uploads, and user records outside public directories.
2. Apply least-privilege file and directory permissions to writable paths.
3. Do not write logs, session files, or caches to a browser-served path.
4. Verify the final resolved path before reading or writing user-supplied filenames.
5. Reject path traversal and unsafe symbolic links for sensitive file operations.
6. Ensure logs, uploads, and generated data are excluded from version control.
7. Use the approved platform location for credentials, logs, and writable data.
8. Review path changes and web-server exposure when files are moved.
9. Separate private uploads from published static assets by default.
10. Keep runtime data and generated reports outside public paths and tracked source.
11. Confirm file permissions and public exposure after a path or storage change.

## Secrets and dependency verification

1. Run the selected secret checks before accepting changes that could contain credentials or private values.
2. Scan changed files and the relevant commit history for passwords, keys, and tokens.
3. Do not rely only on a list of ignored paths to prevent secret exposure.
4. Treat detected real secrets as compromised and follow the rotation plan.
5. Check direct and transitive dependencies when they change or the approved advisory refresh policy requires it.
6. Confirm that selected scans evaluated the reviewed revision and required scope.
7. Fail the merge when either mandatory scan cannot execute or finds a blocking problem.
8. Do not expose sensitive scanner findings in public CI output.

## Verification handoff

Use [security review](../security/review.md) for independent tests, missing tools, and security evidence.
Apply only controls relevant to the approved project and affected behavior.
Record excluded controls with a requirement-based reason.
