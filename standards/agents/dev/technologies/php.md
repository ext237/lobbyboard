# PHP Code Standard

**Use when:** The project includes PHP code.

**Read first:** `../coding.md`, `../security.md`, `../logging.md`, and `../../qa/testing.md`.

## Framework guide precedence

A selected framework guide can replace a rule in this guide for files that the framework owns.
The framework guide names each replaced rule and gives the reason.
Apply the framework rule to those files. Apply this guide to all other PHP files.
Do not report a replaced rule as a defect in a framework-owned file.
For example, `wordpress.md` replaces the strict types, callback parameter type, naming, formatting, and file placement rules.

## Language and project configuration

1. Record the supported PHP version in the project configuration.
2. Use `declare(strict_types=1);` in first-party PHP source files, unless a selected framework guide prohibits it.
3. Use the approved PSR-12, PER, or framework formatting for first-party PHP. Preserve approved generator formats.
4. Use Composer for declared PHP dependencies. Commit `composer.lock` for applications.
5. Set the target PHP version in Composer. Match local and deployed runtimes.
6. Use a PSR-4 namespace that identifies the component and domain.
7. Avoid implicit global state. Inject dependencies into constructors or named operations.
8. Do not use dynamic properties or runtime reflection when normal typed objects will work.

## Names and types

| Element | Required form | Example |
| --- | --- | --- |
| Class or interface | Descriptive `PascalCase` | `InvoiceApprovalPolicy` |
| Method or variable | Descriptive `camelCase` | `$approvedInvoiceCount` |
| Constant | `UPPER_SNAKE_CASE` | `MAX_BATCH_SIZE` |
| Boolean | Name the true condition | `$canApproveInvoice` |
| Value object | Name its domain meaning | `InvoiceReference` |
| Exception | Name the failure | `InvoiceNotFoundException` |

1. Give every parameter and return value an explicit PHP type when PHP supports the type.
2. Use a nullable type only when `null` has an approved meaning.
3. Document array element types and shapes when PHP cannot express them.
4. Use an enum or validated domain type for closed value sets.
5. Do not use a generic `array` as a hidden replacement for a public input contract.
6. Separate IDs for different domains. Do not treat an Account ID as an Invoice ID.
7. Omit a scalar parameter type on a framework callback only when the framework guide requires it.
8. Validate each untyped callback parameter inside the callback before use.

## PHPDoc rules

1. Add a PHPDoc header to each developer-authored named function and method.
2. Add a PHPDoc header to each nontrivial class. State the class responsibility.
3. Describe the observable result in the first sentence.
4. Document authorization, side effects, concurrency, and transaction rules when they apply.
5. Use `@param` or `@return` when native types cannot show the complete contract.
6. Use `@throws` for expected exceptions that a caller must handle.
7. Keep comments consistent with the current behavior. Remove obsolete comments.
8. Do not write comments that only repeat the function name or type declaration.

### PHPDoc example

```php
/**
 * Approves an invoice after the current actor passes an authorization check.
 *
 * The service records the approved state in the same transaction as the audit event.
 *
 * @throws AuthorizationException If the actor cannot approve this invoice.
 * @throws InvoiceVersionConflict If another request changed the invoice.
 */
public function approveInvoice(ApproveInvoiceRequest $request): Invoice
{
    return $this->invoiceService->approve($request);
}
```

The example shows the contract. It does not authorize a specific invoice feature.

## Parameters and request objects

1. Use ordinary typed parameters for one or two related values.
2. Prefer a named, validated request object for three independent options.
3. Use a named request object for more than three independent parameters.
4. Use a typed request object for public operations with optional or evolving inputs.
5. Do not use a request object to hide a large set of unrelated responsibilities.
6. Document a fixed library callback signature when it needs more positional parameters.
7. Measure the cost before you approve a performance exception.

```php
final readonly class ApproveInvoiceRequest
{
    public function __construct(
        public string $invoiceId,
        public int $expectedVersion,
        public string $reason,
        public bool $notifyOwner = false,
    ) {}
}
```

Do not put trusted actor identity or permission decisions in an untrusted request object.

## Classes and control flow

1. Give each class one clear responsibility. Keep transport and domain decisions separate.
2. Move a repeated domain rule to one named service. Do not copy its logic into controllers.
3. Return early for invalid preconditions when this improves clarity.
4. Use explicit branches for permission and transaction decisions.
5. Avoid hidden writes in constructors, getters, or serialization methods.
6. Prefer immutable value objects for identifiers, money, dates, and versioned requests.
7. Use dependency injection for services that need test substitutes.
8. Do not create a new abstraction solely to reduce file length.

## Inputs, errors, and security

1. Validate all external values at the trust boundary.
2. Derive the authenticated actor from trusted server context.
3. Authorize each protected read and write before data disclosure.
4. Use prepared statements or the approved database query layer.
5. Encode output for its destination, including HTML, URLs, and JavaScript.
6. Do not print stack traces, SQL text, secrets, or internal paths to API users.
7. Use typed domain exceptions for expected failures.
8. Let unexpected failures reach a central safe exception handler.
9. Use structured PSR-3 logging with safe context and correlation IDs.
10. Do not log protected request bodies, credentials, or encryption keys.

## Function-size review

1. Run `php standards/shared/tools/check_php_structure.php <changed-php-path>` before submitting a PHP change.
2. Review a function that exceeds 60 physical source lines.
3. Block acceptance when a function exceeds 120 lines without approved exception.
4. Review functions with more than 15 detected branch points.
5. Split functions by named responsibility, not by arbitrary line boundaries.
6. Keep transaction and authorization invariants intact during refactoring.
7. Document an exception when a generator or required interface prevents a safe split.
8. Verify code behavior with unit and integration tests after refactoring.

The token check is a size heuristic, not a complete complexity analysis.
Use the approved static analyzer and independent human review as additional checks.

## Tests and code review

1. Run the approved PHP formatter in check mode.
2. Run the approved PHP static analyzer at its recorded strictness level.
3. Run unit tests for domain decisions, boundaries, defaults, and failure cases.
4. Run integration tests for database, authentication, and authorization boundaries.
5. Verify each security operation with an allowed actor and a denied actor.
6. Test exceptions and error mapping without exposing protected diagnostic details.
7. Test race conditions when an operation uses versions or locking.
8. Record the commands, exit codes, test counts, and tested commit.
9. Reject empty PHPDoc, broad suppressions, weak types, and unreviewed magic behavior.
10. Accept a framework-required untyped parameter when the function validates it before use.

**Review result:** A code change passes only when the applicable checks ran and independent review found no blocking defects.

## HTML, local services, and zero trust

1. Read `html.md` when PHP renders HTML or processes form data.
2. Read `css.md` when PHP templates change appearance or class names.
3. Keep permission checks, database operations, and business rules outside HTML templates.
4. Authenticate each caller from trusted server context.
5. Authorize each requested operation, record, and writable field before updating data.
6. Validate submitted values separately from authorization decisions.
7. Reject added or changed form fields that the actor cannot modify.
8. Authorize protected reads before loading or returning data.
9. Filter protected output fields before rendering or serializing responses.
10. Require matching authentication and authorization in internal PHP tools.
11. Validate the allowed Host header on PHP HTTP services.
12. Bind local development HTTP services to `127.0.0.1`, never `0.0.0.0`.
13. Test tampered forms, direct record IDs, and hidden fields with denied actors.
14. Run the required security review when PHP renders security-sensitive HTML.

## Performance review

1. Check algorithm cost, repeated conversions, allocations, and PHP memory use.
2. Avoid repeat database access and external calls inside request loops.
3. Stream or batch large input and output rather than loading all records.
4. Measure request time, memory, and query count for affected operations.
5. Keep required permission checks when improving cache or query efficiency.
6. Record the result in the required performance impact assessment.

## Rendering and dynamic requests

1. Use approved templates for HTML and keep business logic in server services.
2. Deliver essential page styles from the HTML head rather than the footer.
3. Keep classic client scripts deferred when they depend on parsed HTML.
4. Implement partial-update endpoints only when the workflow requires them.
5. Apply the same server validation and authorization to full and partial requests.
6. Reject added form fields and unauthorized record or field changes in both paths.
7. Filter read results before rendering HTML, JSON, and cached responses.
8. Use correct private cache controls for user-specific responses.
9. Keep a complete page path where approved navigation or recovery requires it.
10. Test stale versions, cache invalidation, duplicate submits, and denied actors.

## Source structure check

Run `python3 standards/shared/tools/check_code_structure.py <changed-source-paths>` after code changes.
Use the matching language analyzer and record the result.
A missing parser or manual check is NOT VERIFIED, not PASS.
Refactor oversized functions or components before accepting the change.

## PHP logging levels

Use PSR-3 levels in an application that uses a PSR-compatible logger.
The defined levels are EMERGENCY, ALERT, CRITICAL, ERROR, WARNING, NOTICE, INFO, and DEBUG.
Preserve level meaning across application components and map levels to project incident policy.
Do not add a second incompatible PHP logging vocabulary.

**Reference:** https://www.php-fig.org/psr/psr-3/

## Identifier naming and code formatting

### Platform and toolchain rules

- Follow the approved PHP-FIG PSR-12 or PER coding style, unless a framework has its own approved formatter.
- Use four spaces for indentation in PSR-based PHP. Do not use tabs for indentation.
- Keep PSR-4 class, interface, trait, and enum names consistent with their namespaces and source paths.
- Preserve identifier names imposed by an implemented interface, trait contract, or external API.

### Project conventions

- Name classes, interfaces, traits, enums, and methods in `PascalCase` or `camelCase` as appropriate to their role.
- Use `PascalCase` for type names, `camelCase` for methods and variables, and `UPPER_SNAKE_CASE` for constants.
- Name Boolean values by their true condition, such as `$isApproved` or `$hasPermission`.
- Use meaningful action verbs for commands and precise nouns for returned values.
- Do not introduce Hungarian notation, redundant type suffixes, or single-letter domain names.
- Keep brace, import ordering, line wrapping, and quote style under the approved PHP formatter.

### Verification

Run the existing approved PHP formatter in check mode. Use PHPStan or Psalm only when approved and configured.

**Reference:** https://www.php-fig.org/psr/psr-12/

## File names and file placement

### Platform and toolchain rules

- Use the class-to-path and case mapping declared by PSR-4 when Composer autoloading uses PSR-4.
- Name an autoloaded class file for its class, such as `OrderService.php`.
- Preserve the namespace prefix and base directory configured in `composer.json`.
- Keep `composer.json` at the Composer package root.
- Follow framework-specific paths when a framework, such as Laravel, owns the file.

### Project conventions

- For standalone Composer applications, put autoloaded application classes in `src/`.
- Put a public web entry in `public/index.php` when using a front controller.
- Store private server templates in `templates/` and non-secret settings in `config/`.
- Put independent SQL migrations in `database/migrations/` when no tool owns them.
- Keep matching tests in `tests/`, such as `tests/Orders/OrderServiceTest.php`.
- Keep static images and fonts in `public/assets/images/` and `public/assets/fonts/`.
- Keep user uploads and runtime state in approved private storage.
- Send server logs to the selected collector or private storage path.
- Do not create parallel `classes/`, `includes/`, and `lib/` source roots.
- Keep generated files and caches outside tracked application source.

## PHP dependency and ignore paths

Use the Composer manifest `composer.json` and the approved lockfile at the package root.
Ignore `vendor/` and PHP test output when they are generated locally.
Do not ignore dependency manifests or required lockfiles.
