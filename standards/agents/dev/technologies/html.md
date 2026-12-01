# HTML Development Standard

**Use when:** A change creates or modifies HTML, templates, server-rendered views, or form markup.

Read `../../../shared/accessibility.md` and `../security.md` before changing protected markup.
Read `css.md` for presentation rules. Read the server language guide for data access and business operations.

## 1. Semantic structure

1. Use valid HTML with one main content landmark per document.
2. Use `header`, `nav`, `main`, `section`, `article`, `aside`, and `footer` for their intended meaning.
3. Give each distinct section a heading that identifies its content.
4. Use heading levels to express hierarchy. Do not select a heading level for its appearance.
5. Use `button` for actions and `a` for navigation.
6. Use `ul`, `ol`, `dl`, and `table` only for the matching information structure.
7. Give data tables proper header cells and associations.
8. Give meaningful images accurate text alternatives. Mark decorative images as decorative.
9. Use native HTML controls before adding ARIA to a custom component.
10. Preserve logical reading order when a visual layout changes.

## 2. Separate markup, presentation, and business logic

1. HTML defines document meaning and the available controls.
2. CSS controls appearance, spacing, layout, and responsive behavior.
3. Approved browser code handles client interaction, not trusted authorization.
4. Server services own validation, business decisions, record access, and durable changes.
5. Keep SQL, authorization policy, and domain operations out of view templates.
6. Pass views only the approved values that the current actor may read.
7. Keep templates limited to safe presentation conditions and encoding.
8. Do not hide an authorization check inside a template helper.
9. Do not use a hidden field, disabled control, or omitted button to enforce permission.
10. Do not move sensitive data into `data-*`, hidden inputs, comments, or inline scripts.

## 3. Forms and accessible controls

1. Give each input an accessible name. Prefer a visible `label` linked by `for` and `id`.
2. Do not use placeholder text as the only field label.
3. Use `fieldset` and `legend` to identify a related control group.
4. Use an appropriate input type and supported `autocomplete` token.
5. State required fields in visible text. Set the native `required` attribute when appropriate.
6. Explain formats, limits, and unusual conditions before the user submits the form.
7. Link help text and error details with `aria-describedby` when needed.
8. Use `aria-invalid` only when the control has a validation error.
9. Use a clear, specific submit button label.
10. Preserve the entered values when validation fails.
11. Move focus to an accessible error summary when the workflow requires it.
12. Ensure forms work with keyboard, touch, zoom, and assistive technology.
13. Preserve user zoom. Do not use restrictive viewport scale settings.
14. Keep the form method and action explicit when using native submission.

## 4. Zero-trust data flow

1. Treat every submitted field and client-side value as untrusted input.
2. Authenticate the actor from trusted server context for every protected request.
3. Authorize the operation before the server changes any record.
4. Authorize the specific record before the server reads or modifies it.
5. Authorize each protected field for reading and for writing separately.
6. Validate types, permitted values, size, ownership, and expected version on the server.
7. Permit writes only to approved fields. Reject unauthorized added fields and mass assignment.
8. Reject unauthorized changes even if the field appeared in the original form.
9. Check authorization again when a session or permission can change between requests.
10. Project only authorized records and fields into outgoing HTML, JSON, and other responses.
11. Do not return protected values in error text, embedded metadata, or form defaults.
12. Protect state-changing session requests against CSRF.
13. Encode server values for their destination context. Sanitize permitted rich HTML.
14. Apply the approved content security policy. Avoid executable inline handlers.

**Required test:** Change a record ID and add a privileged field to a submitted request.
The request must not disclose or change data without the current actor's permission.

## 5. Security-sensitive markup review

Flag HTML for a full applicable security review when it contains any of these elements:

- Authentication, session, password, MFA, or recovery controls.
- Authorization-related fields, actor IDs, role IDs, or account and record identifiers.
- Private data, hidden values, security tokens, or permission-based rendering.
- Forms that create, change, delete, approve, export, or reveal protected records.
- File uploads, external URLs, embedded frames, or rich HTML content.
- Script elements, inline event handlers, cross-origin attributes, or security-policy metadata.

A security flag requires threat review, negative tests, and independent approval before acceptance.
Do not claim that a safe-looking element is exempt when it participates in a protected workflow.

## 6. WCAG acceptance gate

1. Target WCAG 2.2 Level AA and stronger approved project requirements.
2. Test keyboard access, visible focus, reading order, accessible names, and error feedback.
3. Test text zoom, reflow, contrast, and reduced motion with the matching CSS.
4. Run automated accessibility checks and the required manual tests.
5. Record the actual browser, screen reader, tested commit, and failed criteria.
6. Flag nonconforming markup for rejection when an applicable requirement cannot be met.
7. Do not accept an accessibility exception without an authorized, documented decision.
8. Do not call an automated scan proof of complete WCAG conformance.

## 7. Review and automated tests

1. Validate HTML syntax and semantic landmarks with the approved tools.
2. Test each form's labels, grouped controls, required fields, and error associations.
3. Test an allowed actor and a denied actor with the same direct request.
4. Test extra, removed, modified, duplicate, and hidden field values.
5. Test direct record-ID changes and access revocation during an active session.
6. Test response bodies for unauthorized record and field disclosure.
7. Test output encoding against HTML injection and script execution.
8. Test CSRF, security headers, and cross-origin behavior when applicable.
9. Run the required security review for security-sensitive markup.
10. Record QA cases, actual results, and the exact tested commit.

**Official references:** https://www.w3.org/TR/WCAG22/ and https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html

## HTML performance review

1. Keep the document structure focused. Avoid unnecessary repeated DOM nodes.
2. Provide image dimensions or reserved space to prevent layout shifts.
3. Use responsive image sources and efficient formats when applicable.
4. Load below-the-fold media lazily when this does not harm critical content.
5. Do not lazy-load a critical first-view image without measured justification.
6. Review script and style loading for blocking effects and extra requests.
7. Test page loading, layout stability, and interactive behavior with CSS.
8. Record the result in the required performance impact assessment.

## Resource placement and browser loading

1. Put required first-view stylesheets in `head` with `rel="stylesheet"`.
2. Do not place essential styles in the document footer.
3. Split route-specific CSS only when the result improves measured loading.
4. Do not hide critical styles behind late JavaScript execution.
5. Place ordered classic scripts in `head` with `defer`, or after the needed markup.
6. Use `type="module"` for approved JavaScript modules. They defer by default.
7. Use `async` only for scripts that can run without a fixed order.
8. Avoid inline executable scripts when they conflict with the approved CSP.
9. Use `preload` for measured critical assets, with the correct `as` value.
10. Preload a critical font with the required `crossorigin` attribute when justified.
11. Use `preconnect` only for an important required external origin.
12. Do not use `prefetch` as a default for every link or route.
13. Never prefetch requests that change server state.
14. Set image sizes and prioritize the critical hero image when measurements support it.
15. Keep navigation links working without client scripting when practical.
16. Use accessible dialogs only for focused actions. Preserve focus and escape behavior.
17. Preserve browser history, direct links, and unsaved form data during partial updates.
18. Load user-specific data only after the server checks read permissions.
19. Record request counts, first render, interaction cost, and layout shifts.

**References:** https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/script

https://web.dev/learn/performance/optimize-web-fonts

## Browser resource and navigation review

1. Keep required first-view styles in the document head.
2. Load optional styles only on routes that need them.
3. Preload only measured critical resources, not every font or script.
4. Use preconnect only for an important required external origin.
5. Prefetch only likely next resources. Do not prefetch state-changing URLs.
6. Preserve deep links, history, recovery, and keyboard access during partial-page updates.
7. Use a focused accessible dialog for a short workflow, not as a replacement for every page.
8. Measure critical requests, layout stability, and main-thread interaction costs.

## Web performance acceptance targets

Use these initial web performance targets unless the project approves stricter limits:

| Metric | Initial good target |
| --- | --- |
| Largest Contentful Paint (LCP) | At most 2.5 seconds |
| Interaction to Next Paint (INP) | At most 200 milliseconds |
| Cumulative Layout Shift (CLS) | At most 0.1 |

Use the 75th percentile of real-user measurements when enough valid field data exists.
Label local laboratory results as laboratory measurements.
Record approved project targets and the tested browser and device.

**Reference:** https://web.dev/articles/vitals

## Source structure check

Run `python3 standards/shared/tools/check_code_structure.py <changed-source-paths>` after code changes.
Use the matching language analyzer and record the result.
A missing parser or manual check is NOT VERIFIED, not PASS.
Refactor oversized functions or components before accepting the change.

## Identifier naming and code formatting

### Platform and toolchain rules

- Preserve standard HTML element and attribute names and framework-defined template directives.
- Keep HTML ID references, form names, ARIA relationships, and URL contracts valid when renaming identifiers.

### Project conventions

- Use lowercase kebab-case for new `id` and `class` values when the selected framework permits it.
- Name form fields after their approved data purpose rather than their visual position.
- Give each identified element a stable ID that is unique within its document.
- Use semantic `data-*` names for non-sensitive behavior hooks, not identifiers that encode permissions.
- Prefer semantic elements over adding arbitrary identifiers or wrapper classes.
- Use two spaces for standalone HTML and the approved template formatter for embedded markup.

### Verification

Run the approved HTML formatter, template parser, accessibility checks, and duplicate-ID tests.

**Reference:** https://developer.mozilla.org/en-US/docs/MDN/Writing_guidelines/Code_style_guide/HTML

## File names and file placement

### Platform and toolchain rules

- The configured server or static site generator controls page routes and document entry points.
- Preserve reserved filenames required by the configured server, such as `index.html` when used.
- Preserve the template extension and placement required by the selected server renderer.
- A build tool may place HTML entry files outside `public/`. Follow its approved configuration.

### Project conventions

- For a directly served site, place public pages under `public/`.
- Use `public/index.html` as the site entry when that matches server configuration.
- Name other static pages in lowercase kebab-case, such as `account-settings.html`.
- Put directly served CSS in `public/assets/styles/` and JS in `public/assets/scripts/`.
- Put directly served images in `public/assets/images/` and fonts in `public/assets/fonts/`.
- Keep server-rendered templates and partials in the server technology's private template owner.
- Keep application secrets, logs, server logic, and private uploads out of `public/`.
- Keep generated HTML in the selected build output instead of source folders.
- Do not add competing `img/`, `images/`, and `media/` asset folders.
