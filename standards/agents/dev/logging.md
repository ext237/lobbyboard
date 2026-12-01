# Logging, Diagnostics, and Audit Standard

**Scope:** Application logs, security events, business audits, and test records.

Use only sections applicable to the task and approved project policy.
Record excluded checks with reasons in the verification plan.
Git evidence uses commits and PRs. Directory evidence uses saved review records and manifests with content hashes.
Run selected tools in the recorded environment, working directory, and installed location.
Reuse existing approvals within their recorded scope.

## Record types

- **Application log:** Diagnostic information about execution and errors.
- **Security event:** A protected record of a security-related action or failure.
- **Business audit:** A durable record of an approved business change.

A diagnostic message cannot replace a required business audit record.

## Severity levels

Use the approved native logging levels for the active runtime.
Use one severity policy across components that share a log destination.
Record how the selected platform maps its levels to the project's incident policy.
Do not mix severity names with incompatible meanings.

## Structured fields

1. Record the event time and severity.
2. Record a stable event name and component name.
3. Record a safe request or correlation ID.
4. Record a safe error code when an operation fails.
5. Include an operation ID or duration only when useful.
6. Keep log messages short and suitable for a search.

## Access and privacy

1. Do not log passwords, tokens, keys, cookies, or recovery codes.
2. Do not log protected field contents or complete request bodies.
3. Use approved fields and tested redaction for diagnostic context.
4. Limit access to application and security logs.
5. Keep logs outside public web paths.
6. Keep DEBUG logging off by default in production.
7. Set retention according to approved project requirements.
8. Document the actual configured log location and viewer.
9. Do not assume that an application uses the logger's default file path.

## Operational monitoring

Follow [observability](../../shared/observability.md) for health checks, metrics, traces, alerts, authorized access, and resource limits.
Reuse the approved logging destination and redaction policy.

## Verification

1. Create a safe test error with a known correlation ID.
2. Confirm that the log contains a useful error code.
3. Confirm that the log does not contain test credentials or protected sentinel values.
4. Confirm that the production configuration does not enable DEBUG by default.
5. Record the tested commit and the observed results.

A log message does not prove that a database transaction completed.

## Log storage and file naming

1. Select the destination from the active platform and deployment model.
2. Use stdout or stderr with a log collector for managed server processes.
3. Follow the selected technology guide for exact log paths and facility names.
4. Use an approved private state directory when file persistence is required.
5. Do not put logs in browser-served, source, or version-controlled paths.
6. Use a stable service identifier with the native log facility when supported.
7. Define retention, rotation, access rules, and redaction for each destination.
8. Do not create a log directory when an approved native facility exists.
9. Keep runtime logs out of version control and published source files.
