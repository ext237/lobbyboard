# Accessibility Standard

**Scope:** User interfaces, user documents, and command output.

Use WCAG 2.2 Level AA for applicable web interfaces.
Use a stronger requirement when the approved project specification requires it.

Use only sections applicable to the task and approved project policy.
Record excluded checks with reasons in the verification plan.
Git evidence uses commits and PRs. Directory evidence uses saved review records and manifests with content hashes.
Run selected tools in the recorded environment, working directory, and installed location.
Reuse existing approvals within their recorded scope.

## Interface rules

1. Use native accessible controls where the active platform supports them.
2. Give each control an accessible name.
3. Make each required action available with a keyboard.
4. Keep the keyboard focus visible.
5. Restore focus after a dialog closes.
6. Use the correct dialog behavior for modal and nonmodal windows.
7. Give errors clear text descriptions.
8. Do not show a state with color alone.
9. Give meaningful images useful text alternatives.
10. Support text size changes and narrow layouts.
11. Respect reduced-motion settings.
12. Measure text and control contrast against the actual background.
13. Do not treat UI visibility as a security control.

## Contrast and layout

- Normal text must have a contrast ratio of at least 4.5:1 when WCAG requires it.
- Large text must have a contrast ratio of at least 3:1 when WCAG requires it.
- Applicable non-text graphics must have a contrast ratio of at least 3:1.
- Do a test of text at 200% size.
- Do a test of reflow at 320 CSS pixels when WCAG requires it.
- Use the approved project minimum for control target size.

## Verification

1. Run the applicable automated accessibility tests.
   For web interfaces, use axe-core in the approved browser workflow by default.
   Check rendered pages and relevant dynamic interface states.
2. Do a manual keyboard test of each important workflow.
3. Do a manual screen-reader test of the approved workflows.
4. Do a test of supported browsers and display sizes.
5. Record the tested commit, tools, results, and unresolved failures.

An automated scan cannot prove complete WCAG conformance.

**Official source:** https://www.w3.org/TR/WCAG22/

## Interface acceptance

1. Apply the relevant technology guide to markup and input controls.
2. Apply the relevant interface guide to spacing, focus, layout, and sizing.
3. Flag any interface that cannot meet an applicable accessibility requirement.
4. Do not use a passing automated scanner as the only accessibility evidence.
5. Record failed criteria and require correction before acceptance.
