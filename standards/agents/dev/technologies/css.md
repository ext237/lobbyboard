# CSS Development Standard

**Use when:** A change adds or modifies CSS, component styles, layout rules, or design tokens.

Use the approved project design rules when they provide stricter values.
Read `html.md` for document structure and `../../../shared/accessibility.md` for accessibility requirements.

## 1. Syntax and browser support

1. Prefer modern CSS supported by current stable Chrome, Edge, Firefox, and Safari.
2. Check browser support before using a newer CSS feature for essential behavior.
3. Provide a tested fallback when a supported browser cannot use that feature.
4. Use CSS Grid for two-dimensional layouts and Flexbox for one-dimensional alignment.
5. Use `gap` to separate direct children of a grid or flex container.
6. Write mobile-first responsive styles. Avoid fixed dimensions that clip content.
7. Prefer logical properties, such as `padding-inline`, for direction-aware spacing.
8. Prefer relative sizes, such as `rem`, `em`, `%`, and `fr`, when appropriate.
9. Do not add a CSS library, preprocessor, or compatibility hack without approved need.
10. Do not add unsupported vendor prefixes without a tested compatibility reason.

## 2. Shared design tokens

1. Store recurring design values in CSS custom properties.
2. Keep one consistent spacing scale for related components.
3. Store repeated colors, radii, font sizes, control sizes, and shadows as tokens.
4. Name a token for its purpose, such as `--field-gap` or `--card-padding`.
5. Derive component tokens from shared scales when possible.
6. Reuse existing tokens. Do not create a second token with the same meaning.
7. Check contrast against the actual computed colors, including transparent backgrounds.

A possible project spacing scale is:

```css
:root {
  --space-1: 0.25rem;
  --space-2: 0.5rem;
  --space-3: 0.75rem;
  --space-4: 1rem;
  --space-6: 1.5rem;
  --space-8: 2rem;
}
```

## 3. Spacing and vertical rhythm

1. Use padding for space inside a component border.
2. Use a parent `gap` for space between related fields, cards, or controls.
3. Reset heading and paragraph margins inside the application's shared UI components.
4. Do not reset margins in third-party or article content without a specific rule.
5. Do not add bottom padding to every heading or paragraph.
6. Define the gap between headings, descriptions, labels, controls, sections, and cards.
7. Use a separate prose style for article text and long-form content.
8. Do not combine a child margin with a parent gap unless the added spacing is intentional.
9. Keep spacing consistent across forms and controls with the same purpose.

Use these values as a shared starting pattern unless the project defines another scale:

| Relationship | Default token |
| --- | --- |
| Heading to supporting text | `--space-2` |
| Label to control | `--space-2` |
| Field to next field | `--space-4` |
| Section heading to fields | `--space-4` |
| Section to next section | `--space-6` |
| Button to adjacent button | `--space-2` |
| Card edge to content | `--space-4` |

Change related spacing tokens together. Do not apply one-off adjustments to similar forms.

## 4. Project-specific column system

1. Preserve an existing approved layout system. Otherwise, define one lightweight CSS Grid class system with a unique project namespace.
2. Document the chosen namespace and exact supported column and span classes.
3. Use the same classes for cards, forms, and panels with equivalent layout needs.
4. Do not mix competing grid systems or one-off widths for equivalent layouts.
5. Use one column at narrow widths. Preserve the natural document order.
6. Use `minmax(0, 1fr)` for flexible equal-width columns.
7. Define a shared column-gap token and consistent breakpoint rules.
8. Apply span classes only when the parent grid has enough columns.
9. Keep component padding and field spacing independent of the column span.
10. Use container queries only when they add value and have a verified fallback.

For example, a project may select the namespace `app-`:

| Class | Behavior |
| --- | --- |
| `app-grid` | Grid container with one column by default |
| `app-grid--2` | Two equal columns at the approved breakpoint |
| `app-grid--3` | Three equal columns at the approved breakpoint |
| `app-span--2` | Element spans two available tracks |
| `app-span--full` | Element spans the full grid row |

For a one-third/two-thirds layout, use `app-grid app-grid--3` on the parent.
Give the wider child `app-span--2`.

```css
:root { --field-gap: var(--space-4); }

.app-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: var(--field-gap); }

@media (min-width: 48rem) {
  .app-grid--2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .app-grid--3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
  .app-span--2 { grid-column: span 2; }
  .app-span--full { grid-column: 1 / -1; }
}
```

The example uses the shared spacing scale from Section 2.
Select the actual namespace and breakpoint in the approved project design rules.

## 5. Buttons and form controls

1. Use shared styles for buttons, labels, inputs, select controls, and text areas.
2. Add explicit variants when controls need different approved behavior.
3. Use at least a 44 CSS-pixel target size unless the project requires more.
4. Use consistent button padding and one approved border radius.
5. Keep control outer margins at zero. Use parent gaps between fields and buttons.
6. Give labels, help text, errors, and inputs one shared field pattern.
7. Let long labels, translated text, and larger text wrap without clipping.
8. Provide visible focus, hover, disabled, error, and loading states.
9. Never remove focus indication without an accessible visible replacement.

A starting control size is `2.75rem` at a standard 16px root size.
A starting button padding is `0.625rem` vertically and `1rem` horizontally.

### Mobile input focus

1. Set the computed font size of mobile `input`, `select`, and `textarea` to at least 16 CSS pixels.
2. Keep the minimum in compact field variants.
3. Use `font-size: max(1rem, 16px);` when it fits the project font system.
4. Do not use restrictive viewport zoom settings to prevent iPhone focus zoom.
5. Test narrow-screen forms for unintended horizontal overflow.
6. Use flexible widths and `min-width: 0` where needed.

The 16-pixel rule concerns input text size. It does not specify field width.
Smaller mobile input text can cause automatic focus zoom on iPhones.

## 6. Maintainability and security

1. Use low-specificity selectors and reusable component classes.
2. Avoid ID selectors, deep selector chains, and unnecessary `!important` declarations.
3. Prefer classes and tokens over repeated inline styles.
4. Do not style a component solely by its position when a semantic class is clearer.
5. Do not use CSS visibility, overlays, or disabled styles as authorization controls.
6. Do not include sensitive values in generated CSS, class names, or pseudo-element content.
7. Keep presentation separate from server business logic and permissions.
8. Reuse the approved UI component patterns instead of creating conflicting variants.

## 7. CSS performance review

1. Review stylesheet size, unused rules, and blocking requests on affected screens.
2. Inspect CSS coverage across routes, states, and responsive breakpoints.
3. Do not delete a conditional rule based on one page-load coverage report.
4. Keep first-view styles available without loading unnecessary page styles.
5. Avoid deep selectors or wide matching patterns without a specific need.
6. Measure style, layout, and paint costs for changes to frequent interactions.
7. Prefer `transform` and `opacity` for motion when they fit the effect.
8. Avoid frequent animation of layout properties when measured cost is high.
9. Do not use `will-change` as a default optimization.
10. Limit heavy filters, shadows, and large-area repaints when they cause delays.
11. Check font loading and layout shifts after font or spacing changes.
12. Verify that minification and compression preserve correct styles.
13. Review shared design tokens and grid changes across affected forms and pages.
14. Test reduced motion, zoom, focus, and supported browsers after optimization.
15. Record the result in the required performance impact assessment.

Measure first. Do not optimize selector syntax for tiny unmeasured gains.

## 8. Tests and review

1. Test the supported browsers at narrow and wide sizes.
2. Test zoom, text resize, and reflow with long and translated content.
3. Check contrast, visible focus, forced colors, and reduced-motion preferences.
4. Check similar forms for matching labels, field spacing, and control sizing.
5. Check one-column layouts and multi-column spans against the same DOM order.
6. Run affected component and browser regression tests after changing shared tokens.
7. Record browser versions, test results, and the final commit.

**Official reference:** https://www.w3.org/TR/WCAG22/

## Stylesheet delivery and font policy

1. Load CSS needed for the first visible screen from the document head.
2. Do not put essential stylesheets at the end of the body.
3. Avoid a flash of unstyled content from delayed first-view CSS.
4. Keep large optional styles out of routes that do not use them.
5. Use media-specific stylesheets only for their matching media and purpose.
6. Measure critical CSS extraction before adding inline CSS to the page.
7. Do not duplicate large rules in both inline and external stylesheets.
8. Reuse cached stylesheets with approved versioned asset names.
9. Prefer WOFF2 for supported downloadable fonts and limit font variants.
10. Apply a deliberate `font-display` value to each downloadable font.
11. Select fallback fonts with similar metrics to reduce layout shifts.
12. Use a measured font preload only for critical first-view text.
13. Do not preload every font weight or language subset.
14. Avoid large font files when system fonts meet the visual requirement.
15. Test cold-load text visibility, font swapping, and real layout shifts.

For an affected web interface, inspect DOM growth, unused CSS, rendering cost, and layout shifts.
Use `transform` or `opacity` for motion when the behavior allows it.
Do not add `will-change` without a measured reason.
Inspect CSS coverage across the affected routes before deleting shared rules.

**References:** https://web.dev/articles/font-best-practices

https://developer.mozilla.org/en-US/docs/Web/Performance/Guides/Lazy_loading

## Source structure check

Run `python3 standards/shared/tools/check_code_structure.py <changed-source-paths>` after code changes.
Use the matching language analyzer and record the result.
A missing parser or manual check is NOT VERIFIED, not PASS.
Refactor oversized functions or components before accepting the change.

## Identifier naming and code formatting

### Platform and toolchain rules

- Preserve standard CSS property names, syntax, selector semantics, and tool-generated CSS Module identifiers.
- Do not rename public selectors referenced by JavaScript, templates, tests, or third-party integrations without migration.

### Project conventions

- Use lowercase kebab-case for hand-authored class names, IDs, and CSS custom properties.
- Use purpose-based component names, such as `.order-summary` or `.form-field`.
- Name design tokens for their role, such as `--space-field` or `--color-danger`, not one theme color value.
- Use a single approved prefix for project-specific CSS hooks when names could collide.
- Avoid redundant synonyms, short aliases, and selectors named for incidental layout positions.
- Use two-space indentation and the approved formatter for spacing, braces, and declarations.
- Keep CSS-in-JS and CSS Module naming aligned with their owning build tool.

### Verification

Run the approved Stylelint and CSS formatter checks. Use configured class and custom-property naming patterns.

**Reference:** https://stylelint.io/user-guide/rules/

## File names and file placement

### Platform and toolchain rules

- The browser loads CSS from the URLs declared by HTML or the active build tool.
- Preserve the exact filenames and import paths used by the approved build and page entry points.
- CSS Modules and other tooling may prescribe filename suffixes. Use the selected tool's rule.
- Generated CSS filenames belong to the build process. Do not edit them by hand.

### Project conventions

- For a site without a bundler, keep styles in `public/assets/styles/`.
- For bundled styles, keep shared sources in `src/styles/`.
- Use `tokens.css` for shared tokens and `base.css` for common foundations.
- Use `components/<component-name>.css` for reusable component styles when needed.
- Use `pages/<route-name>.css` for page-only styles when they need a separate file.
- Name ordinary stylesheets in lowercase kebab-case, such as `order-form.css`.
- Keep component CSS beside its owner when the UI project uses colocation.
- Load critical CSS from the head and route-specific CSS as required by the performance standard.
- Put directly served images and fonts in `public/assets/images/` and `public/assets/fonts/`.
- Use the bundler's imported asset owner for compiled assets.
- Avoid parallel `styles/` and `css/` folders serving the same purpose.
- Do not create numbered copies such as `layout-final2.css`.
