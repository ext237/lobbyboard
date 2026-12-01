# Authorization test data

Use when the project protects identities, objects, fields, or separate data scopes.
Select cases from approved requirements and the project's actual permission model.
QA agents use this guide when functional tests cross those boundaries.

## Prepare synthetic records

1. Create disposable actors with explicit effective permissions.
2. Create independent data scopes when the product supports tenancy or separate ownership.
3. Add unique safe marker values to protected fields so tests can detect disclosure.
4. Keep real customer data and production credentials out of fixtures.
5. Reset sessions and records between independent tests.
6. Isolate parallel runs with separate databases or namespaces.

## Check authorization

1. Verify the permitted actor can complete the approved action.
2. Verify a denied actor cannot complete that action or change protected state.
3. Request another actor's protected record by its identifier when direct record access exists.
4. Test private fields when the product has field permissions.
5. Test permission revocation during an active session when sessions exist.
6. Check applicable search, counts, reports, exports, caches, and background operations.
7. Confirm that denied responses, errors, and diagnostic records expose no protected marker values.

Test service boundaries when services return protected data.
Test direct API requests when an API exists.
Use separate authenticated browser contexts when a browser interface exists.
A general scanner cannot establish correct authorization for each protected operation.

## Request tampering

Use these checks when structured requests or forms can change protected records.

1. Submit an allowed record identifier with a forbidden field change.
2. Add a privileged field omitted from the form or normal request.
3. Remove required fields and submit duplicate fields where the request format permits them.
4. Verify that syntactically valid input still fails for an unauthorized actor.
5. Confirm that outgoing data excludes fields the actor cannot read.
6. Confirm that denied operations leave stored state unchanged.

## HTTP and local-service boundaries

Use origin tests for cross-origin HTTP services.
Test allowed and denied origins using synthetic sessions where authentication applies.
Use Host checks for local HTTP services exposed to browser requests.
Send a foreign Host value to the loopback listener and verify rejection.
Verify local-only services bind to the approved loopback interface.
Test protected internal endpoints without authentication when those endpoints exist.

## Evidence

Record the case ID, fixture version, tested revision, observed result, and redacted evidence.
Follow [test execution](../../shared/test-execution.md) for Git and directory projects.
Store fixtures with their owning executable tests.
