# Operational observability

**Scope:** Applications and services that require operational monitoring.

Use existing logging, security, performance, and dependency standards.
Design monitoring to help authorized operators diagnose failures without exposing protected information or imposing unbounded resource costs.
Select signals according to application risk and deployment size.
Do not require a large monitoring stack for a small application.

## Monitoring plan

Record the approved signals, collection method, access owner, destination, retention, and resource budget.
Include applicable service availability, error rates, operation latency, queue depth, job failures, and resource saturation.
Choose thresholds and alert recipients according to the approved service targets.
Record a response procedure and a clear owner for each actionable alert.
Do not invent a service availability commitment.

Provide a minimal health result for the approved deployment health probe.
Separate liveness from readiness when the deployment uses those concepts.
Keep public health responses limited to approved non-sensitive status.
Protect detailed dependency, configuration, and resource diagnostics.
Use timeouts and bounded checks so health requests do not create excessive database or service work.
Do not trigger writes or expensive full-system scans on ordinary health requests.

## Authorized operator access

Provide an approved read-only monitoring path, such as a restricted administration page, command, or existing monitoring service.
Apply server-side authorization to each diagnostic query.
Restrict system-level diagnostics to authorized operators.
Separate tenant-specific information from infrastructure monitoring.
Audit material administrative actions and access to protected diagnostic evidence.
Do not include secrets, raw request bodies, personal data, or protected records in default telemetry.
Redact and bound errors, logs, metrics, and traces before export.
Do not export to an unapproved destination.

## Cost and reliability

Use bounded collection intervals, sampling, aggregation, and retention.
Keep metric dimensions limited; do not use unique user IDs or arbitrary request paths as default labels.
Set limits for telemetry queues, disk use, trace volume, CPU, memory, and network traffic.
Keep detailed tracing off or sampled unless approved diagnostic needs justify it.
Rotate and expire retained data according to policy.
Stop or reduce optional collection when its resource budget is exceeded.
Telemetry delivery failures must not block normal application behavior unless an approved mandatory audit requirement requires a safe failure.
Alert on dropped mandatory monitoring or audit evidence according to the approved policy.
Measure overhead under representative workloads.
Do not claim zero overhead without measurement.

## Verification and operations

1. Test normal, degraded, and unavailable dependencies.
2. Verify authorized and denied operator access.
3. Test redaction, retention, queue limits, and storage exhaustion behavior.
4. Confirm alerts reach the approved owner with useful non-sensitive context.
5. Record monitoring overhead and compare it with the approved budget.
6. Test monitoring failure without unintended application failure.
7. Document health checks, access, troubleshooting, and alert response in the administration guide.

Use standard interfaces such as OpenTelemetry only when approved and appropriate to the project.
See https://opentelemetry.io/docs/concepts/signals/ and https://opentelemetry.io/docs/concepts/sampling/ for general concepts.
