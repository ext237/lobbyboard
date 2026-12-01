# JavaScript Development Standard

**Use when:** A task changes JavaScript in a browser, Node.js service, or command-line tool.

Read `html.md` and `css.md` when the task changes a browser interface.
Read `api.md` when the task calls or serves an HTTP endpoint.
Read `../security.md` and `../../../shared/performance.md`.

## 1. Code organization

1. Use supported modern JavaScript syntax with clear names and small functions.
2. Use ES modules for new browser code when the approved platform supports them.
3. Keep event handling, display logic, data access, and domain rules separate.
4. Keep trusted business decisions and authorization in server services.
5. Keep module exports narrow. Do not expose internal data through global variables.
6. Prefer `const` for values that do not need reassignment.
7. Use `let` when reassignment is necessary. Do not use `var` in new code.
8. Use strict equality unless the task explicitly requires a coercion rule.
9. Keep calculations and state transitions separate from network effects.
10. Avoid hidden side effects in getters, import execution, and utility functions.
11. Add JSDoc for named functions and exported interfaces when it adds useful contracts.
12. Use a single approved formatter and applicable linter for consistent output.
13. Do not add a transpiler or JavaScript library without human approval.

## 2. Script loading and placement

1. Place ordered classic scripts in `head` with `defer` when they need parsed HTML.
2. Use `type="module"` for approved browser modules. They defer by default.
3. Use `async` only for scripts that can execute in any order.
4. Do not use blocking classic scripts in `head` without measured justification.
5. Loading a script at the end of `body` is valid when the order needs it.
6. Do not move scripts to the footer as a blanket optimization.
7. Load code for optional features only when the user needs it.
8. Use dynamic imports when a measured split reduces initial work.
9. Avoid duplicate module downloads or separate bundles with the same library.
10. Measure transferred bytes, parse time, execution cost, and interaction delay.
11. Apply approved CSP rules and avoid inline executable event handlers.
12. Do not add third-party scripts without a security review and human approval.

## 3. Safe DOM and events

1. Use `textContent` to insert ordinary untrusted text into the document.
2. Do not use `innerHTML` with untrusted values without approved sanitization.
3. Do not use `eval`, dynamic code construction, or unsafe URL schemes.
4. Use event delegation when many similar controls share an event handler.
5. Clean up listeners, timers, and observers when the owning view is removed.
6. Batch DOM changes where repeated layout work is measurable.
7. Avoid reading layout values repeatedly between style writes.
8. Keep focus and keyboard behavior correct after content updates.
9. Do not put private data into HTML attributes or browser-visible script data.
10. Treat external messages and cross-window events as untrusted input.

## 4. Requests and page state

1. Use `fetch` for focused updates when a full page load would waste user work.
2. Use navigation for a new document or a workflow that needs a direct URL.
3. Preserve input, scroll position, focus, and history during partial updates.
4. Use an accessible dialog only for a focused action that fits in a dialog.
5. Keep a page-based alternative when the approved workflow requires it.
6. Cancel obsolete requests with `AbortController` where appropriate.
7. Ignore stale responses when a newer request replaces an older request.
8. Set finite timeouts and retry limits for requests that need them.
9. Do not repeat unsafe write requests without an approved retry contract.
10. Handle loading, success, validation, conflict, denied, and network failures.
11. Wait for confirmed server success before reporting a durable save as complete.
12. Never use disabled buttons or hidden controls as server permission checks.
13. Protect state-changing requests with the approved session and CSRF controls.

## 5. Data cache and prefetch

1. Cache data only when it reduces measured work or improves an approved workflow.
2. Choose a cache key that includes user and record scope where required.
3. Define maximum cache size, age, and invalidation before caching data.
4. Use short-lived memory storage for protected UI data by default.
5. Do not place tokens or private records into public caches or unsafe storage.
6. Clear protected caches on logout, access revocation, and identity changes.
7. Invalidate affected entries after a confirmed write or version change.
8. Recheck server authorization even when cached data exists.
9. Prefetch only likely next resources with a clear benefit.
10. Do not prefetch state-changing URLs or protected data without approval.
11. Respect data-saving choices and avoid prefetch on costly networks when possible.
12. Keep background refresh, timers, and polling within approved resource budgets.

## 6. Error handling and security

1. Validate untrusted JSON and messages before using their fields.
2. Enforce an explicit allowlist for user-controlled operations.
3. Never trust a client-provided actor ID, owner field, or role as authority.
4. Keep the server response limited to fields the actor may read.
5. Avoid exposing secrets through errors, logs, source maps, or client bundles.
6. Reject unapproved origins and event-message senders when applicable.
7. Handle unavailable storage, failed fetches, and revoked sessions safely.
8. Prevent CPU loops and unbounded in-memory collections on hostile input.
9. Use native platform APIs rather than adding a dependency for simple behavior.

## 7. Performance tests and review

1. Record a performance impact assessment for every source change.
2. Measure initial loading when scripts, bundles, or routes change.
3. Measure interaction delay, CPU, memory, network requests, and transferred bytes.
4. Test repeat operations for duplicate requests, listeners, and retained objects.
5. Test cancellation, response races, and denied operations with real requests.
6. Test partial updates for navigation history, focus, and unsaved values.
7. Test cache expiry, logout, access revocation, and stale data behavior.
8. Test dialogs with keyboard and screen-reader workflows when applicable.
9. Compare results against approved resource limits on representative devices.
10. Do not claim improved speed without repeatable measured evidence.

## Source structure check

Run `python3 standards/shared/tools/check_code_structure.py <changed-source-paths>` after code changes.
JavaScript function checks require the approved TypeScript parser.
Do not install a parser without human project manager approval.
A missing parser or manual review is NOT VERIFIED, not PASS.

**References:** https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/script

https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API/Using_Fetch

## Browser cache and partial-update performance

1. Use client caching only with approved scope, size, age, and invalidation rules.
2. Clear protected client caches after logout, role changes, or denied access.
3. Use partial-page updates only when they reduce work and preserve state.
4. Keep direct navigation available for recovery, history, and accessible routing.
5. Cancel obsolete requests and bound retries, concurrency, and background refresh.
6. Measure main-thread cost, requests, memory, and transferred bytes.
7. Reject faster code that breaks authorization or keyboard access.

## Identifier naming and code formatting

### Platform and toolchain rules

- Preserve required ECMAScript keywords, module exports, DOM properties, and framework-reserved names.
- Do not rename public JSON fields or callback names without an approved compatibility change.

### Project conventions

- Use `camelCase` for functions, methods, variables, properties, and parameters.
- Use `PascalCase` for classes and constructor functions; use `UPPER_SNAKE_CASE` for module-level fixed configuration constants.
- Use `camelCase` for ordinary `const` variables, even when their bindings cannot be reassigned.
- Name predicates `isReady`, `hasAccess`, or `canEdit` when the name describes a Boolean result.
- Give async functions an action name that matches the effect or returned data.
- Use the approved project-local Prettier settings when the project uses that formatter.
- Select two-space indentation, double quotes, semicolons, and a 100-column print width for new JavaScript projects.
- Avoid ambiguous acronyms, hidden prefixes, and event handlers named only `handler`.

### Verification

For a JavaScript project using Prettier, commit this configuration at the project root.
Pin the approved Prettier version before writing application code.

```json
{
  "useTabs": false,
  "tabWidth": 2,
  "semi": true,
  "singleQuote": false,
  "trailingComma": "all",
  "printWidth": 100,
  "endOfLine": "lf"
}
```

Save the selected values in `.prettierrc.json` only when Prettier is approved.
Run the approved ESLint and formatter checks using the project's checked-in configuration.

**Reference:** https://eslint.org/docs/latest/rules/camelcase

## File names and file placement

### Platform and toolchain rules

- Keep `package.json` at the package root when using a Node-compatible package manager.
- Preserve the selected lockfile and the module format used by the runtime.
- Use `.mjs` or `.cjs` when needed for explicit Node module formats.
- Preserve entry-point filenames and export paths declared by the package or build tool.
- Follow reserved route names and file suffixes of the active web framework.

### Project conventions

- Put hand-written application source in `src/` unless the platform owns another path.
- Use `src/main.js` as the entry for a simple, standalone bundled app.
- Place feature logic in `src/features/<feature>/`.
- Keep HTTP clients in one `src/services/` owner when needed.
- Keep reusable logic in one `src/shared/` owner, not competing helper folders.
- Use lowercase kebab-case for ordinary files, such as `order-status.js`.
- Name tests `order-status.test.js` beside the source or in `tests/`, per project policy.
- Keep directly served scripts in `public/assets/scripts/` only for unbundled sites.
- Use `public/assets/` for URL-served assets and `src/assets/` for imported assets.
- Keep generated bundles in `dist/` or the configured build output.
- Do not commit `node_modules/`, generated bundles, or runtime logs.

## JavaScript dependencies and generated files

Keep `package.json` and the selected lockfile at the package root.
Ignore locally installed `node_modules/` and generated `dist/` or `build/` output as applicable.
Commit approved formatter, linter, and module configuration with the application.
Do not commit private runtime state, test reports, or local secrets.
