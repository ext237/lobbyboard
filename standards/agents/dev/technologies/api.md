# HTTP API Standard

**Use when:** The project exposes HTTP endpoints or consumes an external HTTP API.

## Contract and naming

1. Document the supported HTTP API version and endpoint identity.
2. Give each operation one stable name and purpose.
3. Describe its request fields, response fields, status codes, and error codes.
4. Document required authentication and the effective permission check.
5. State input limits, optional defaults, pagination, and sorting behavior.
6. Document idempotency and version handling for state-changing requests.
7. Use one approved schema source for generated documentation and clients.
8. Do not edit generated clients without updating and validating their source.
9. Do not invent an endpoint because a test or client would be easier with it.

## Request boundary

1. Authenticate the caller before protected operations.
2. Derive the acting identity from verified credentials or trusted session context.
3. Authorize the operation, target record, Account scope, and visible fields.
4. Validate JSON structure and values at runtime.
5. Reject or explicitly ignore unknown fields according to the published contract.
6. Apply request size, pagination, and rate limits to untrusted input.
7. Protect session-backed state changes against CSRF when applicable.
8. Use approved TLS and origin restrictions.
9. Do not accept a client-supplied role as proof of authority.

## Response and error mapping

1. Return only the fields that the current actor can see.
2. Use documented HTTP status codes and typed error responses.
3. Use `401` when a protected request lacks valid authentication.
4. Use `403` when the approved policy denies an authenticated caller.
5. Apply `404` concealment rules when the approved product contract requires them.
6. Use `409` or another documented code for a state conflict.
7. Return validation details that help the caller fix safe input errors.
8. Do not disclose secret data, SQL, stack traces, or hidden record names.
9. Use safe correlation IDs to connect a response with server diagnostics.
10. Do not return success until required durable state is confirmed.

## Collections, versions, and repeated requests

Apply [release lifecycle](../../../shared/release-lifecycle.md) to provided and consumed API contracts.
Keep the documented contract version distinct from the application release when their lifecycles differ.

1. Define ordering that stays stable across pages.
2. Document the maximum page size and invalid cursor behavior.
3. Apply authorization to counts, search suggestions, exports, and cached results.
4. Describe expected behavior when the client repeats a write.
5. Use a documented version check when an update may overwrite new work.
6. Define expiration and invalidation for publicly cached and private data.
7. Do not cache a protected response without a reviewed cache key and scope.

## Client safety

1. Treat received HTTP data as untrusted, including responses from familiar providers.
2. Set explicit timeouts for remote calls.
3. Limit retries to approved safe operations.
4. Do not retry a non-idempotent write without a documented strategy.
5. Validate redirects and outbound URLs when the server can fetch user-supplied targets.
6. Keep credentials out of URLs, logs, and error messages.
7. Use the approved error and recovery path when a dependency is unavailable.

## Tests and review

1. Run contract tests against actual request and response schemas.
2. Test valid, missing, unexpected, oversized, and malformed input.
3. Test unauthenticated, denied, revoked, and allowed access.
4. Test cross-Account record IDs and forbidden field projection when applicable.
5. Test pagination, counts, search, cache isolation, and exports when present.
6. Test repeat requests, version conflicts, timeouts, and dependency failures.
7. Test error responses for protected data disclosure.
8. Confirm that each published endpoint has direct test coverage.
9. Record actual commands, covered routes, environment, and tested commit.
10. Use a security scanner only on an expressly approved disposable target.

## Local HTTP security checks

1. Define an allowed host and port for each HTTP service.
2. Reject requests with missing, unapproved, or malformed Host authority values.
3. Do not trust forwarded host metadata without an approved proxy boundary.
4. Bind local services explicitly to `127.0.0.1` and not `0.0.0.0`.
5. Use the project's required authentication for internal and loopback APIs.
6. Check read permissions before returning any record or protected field.
7. Check write permissions before changing any record or protected field.
8. Reject client-supplied actor claims and unauthorized extra fields.
9. Restrict CORS to approved exact origins when cross-origin use is required.
10. Keep CORS and CSRF checks separate from server authorization.
11. Run Host, CORS, injection, tampering, and direct-object-ID tests.
12. Treat a missing mandatory scanner or test as a failed acceptance gate.

## API performance review

1. Check payload size, call count, pagination, serialization, and cache behavior.
2. Measure median and p95 latency, errors, and resource use when applicable.
3. Test representative request sizes and concurrent access for affected routes.
4. Avoid repeated service calls and data reads for one response.
5. Do not cache protected data without correct authorization isolation.
6. Record the result in the required performance impact assessment.

## Browser clients, caching, and partial updates

1. Provide focused endpoints for partial-page updates when justified by the task.
2. Keep each endpoint's authentication and authorization independent of the UI.
3. Use safe request methods for reads. Do not mutate state in a GET endpoint.
4. Return only permitted fields, including after a cache hit or conditional request.
5. Apply explicit cache headers to protected responses and shared intermediaries.
6. Do not place user-private responses in shared public caches.
7. Define freshness, invalidation, and revision behavior for cached records.
8. Use conflict responses when an update uses a stale record version.
9. Set approved response size, timeout, and pagination limits.
10. Test concurrent writes, conditional requests, and access revocation.
11. Measure requests saved against extra server work and cache memory.

## Source structure check

Run `python3 standards/shared/tools/check_code_structure.py <changed-source-paths>` after code changes.
Use the matching language analyzer and record the result.
A missing parser or manual check is NOT VERIFIED, not PASS.
Refactor oversized functions or components before accepting the change.

## Identifier naming and code formatting

### Platform and toolchain rules

- Preserve names and values of published wire fields, paths, headers, and version identifiers.
- Keep each OpenAPI `operationId` unique when it is present.
- Preserve generated schema names required by the approved client generator.

### Project conventions

- Use a stable action-plus-resource pattern for operation IDs, such as `listOrders` or `createOrder`.
- Use lowercase kebab-case for new URL path segments when contracts permit it.
- Use a single schema field naming convention, such as `camelCase`, for each newly approved API contract.
- Name error codes for stable failure categories rather than transient implementation messages.
- Avoid changing public names to follow a new agent session preference.
- Use two spaces in YAML or JSON and the approved OpenAPI formatter settings.

### Verification

Run the approved OpenAPI schema validator and a compatibility check for renamed public fields.

**Reference:** https://spec.openapis.org/oas/v3.1.2.html

## File names and file placement

### Platform and toolchain rules

- An OpenAPI contract must use fields and references supported by its selected OpenAPI version.
- Keep external paths and version identifiers unchanged unless the approved API contract permits a change.
- A generator may require exact schema and output names. Check its configuration before renaming files.
- Server routing systems may prescribe handler paths. Apply the server technology guide first.

### Project conventions

- Keep hand-authored API contracts in `api/`. Use one contract owner.
- Name the primary contract `api/openapi.yaml` when the project uses OpenAPI.
- Put shared schemas in `api/schemas/`, such as `order-response.yaml`.
- Put safe examples in `api/examples/`, such as `create-order.json`.
- Use lowercase kebab-case for hand-authored contract filenames.
- Keep HTTP handlers and authorization code in the server source tree.
- Keep API contract tests in the existing `tests/` owner.
- Keep generated clients in a dedicated generated output directory.
- Use the server platform's private log destination for API diagnostics.
- Do not add parallel `swagger/`, `openapi/`, and `api/` contract roots.

## Web API dynamic security testing

1. Select an approved scanner for the API protocol, authentication flow, and deployment model.
2. Use OWASP ZAP by default for applicable authorized HTTP and browser-backed API security tests.
   Use an approved alternative with equivalent required coverage.
3. Use an approved authenticated scan plan with safe test actors and routes.
4. Run active tests only against an explicitly authorized disposable target.
5. Keep scanner control interfaces private and confirm actual endpoint coverage.
6. A scanner in a container does not share the host loopback network automatically.
7. Keep local service bindings on `127.0.0.1` and use an approved isolated connection method.
8. Do not treat a successful scanner exit as proof of per-record authorization.
9. Run explicit allowed and denied API tests in addition to the scanner.
10. Obtain approval before installing ZAP, its runtimes, containers, or other new tools.

**Official sources:**

- https://www.zaproxy.org/download/
- https://www.zaproxy.org/docs/automate/automation-framework/
