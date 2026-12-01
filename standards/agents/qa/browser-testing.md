# Browser QA standard

**Scope:** Web applications and browser-based user interfaces.

Use Playwright Test for browser automation and axe-core for automated accessibility by default.
Use OWASP ZAP for applicable dynamic web security scans.
The project owner can approve alternatives with equivalent applicable coverage.
Record the chosen tools, versions, test locations, and commands during setup.
Do not install tools until the recorded dependency authorization permits installation.

## Test locations and ownership

Use these default paths relative to the project root.
Preserve native runner paths and approved existing conventions.
Record the selected paths and owners in the project map and setup record.

| Content | Default path | Owner |
| --- | --- | --- |
| Permanent QA cases | `docs/qa/` | Document writer; QA refines |
| Permanent security cases | `docs/security/` | Document writer; security refines |
| Unit tests | `tests/unit/` | Developer |
| Integration tests | `tests/integration/` | Assigned developer or QA |
| Browser acceptance tests | `tests/e2e/` | QA |
| Independent security tests | `tests/security/` | Security |
| Independent accessibility tests | `tests/accessibility/` | QA |
| Playwright configuration | `playwright.config.ts` | QA |
| ZAP scan plan | `tests/security/zap/` | Security |

Keep reusable workflow fixtures and helpers with their test owner.
Reuse shared workflows instead of copying them into separate suites.
Use `*.spec.ts` or `*.spec.js` for Playwright test files.
Keep output, browser storage state, screenshots, and traces outside tracked files.
Keep credentials and sensitive evidence in approved restricted locations.
Use the approved native test runner for server unit and integration tests.

## Required browser coverage

1. Derive workflow tests from reviewed QA cases before implementation.
2. Run them against a running isolated application with synthetic data.
3. Cover the affected user actions, including navigation, forms, and persisted results.
4. Cover applicable permitted and denied actors, failures, and recovery.
5. Use stable role-based or label-based locators when possible.
6. Use approved test identifiers when semantic locators cannot identify a control.
7. Use web-first assertions instead of arbitrary sleep intervals.
8. Reset browser contexts and test data between independent tests.
9. Run selected browser engines, viewports, and device settings.
10. Include keyboard navigation, focus, and dynamic interface states.
11. Link test cases and executable test names to approved criteria.
12. Capture diagnostic artifacts on failure without exposing protected data.

The QA owner can share a browser workflow with the security agent.
The security agent selects the authorized traffic scope and scan plan.
Reuse workflows for performance checks when the performance plan requires them.
Do not treat browser visibility as proof of server-side authorization.

## Automated accessibility

Use axe-core with the selected Playwright integration.
Run accessibility scans on relevant rendered pages and dynamic states.
Include opened dialogs, form errors, expanded controls, and updated content.
Test keyboard operation and focus explicitly with browser assertions.
Test reflow, zoom, and reduced-motion behavior where applicable.
Apply the project accessibility target and approved rule configuration.
Report each violation with its rule, affected element, and case ID.
Record incomplete automated findings for manual review.
Perform the mandatory manual checks in [accessibility](../../shared/accessibility.md).
Automated checks cannot certify WCAG conformance.

## Browser execution and gates

Run directly affected workflows before acceptance.
Expand coverage for shared components, navigation, and access changes.
Run the full approved suite on the selected regression schedule.
Record the test revision, application revision, command, browser, and result.
Reject missing, skipped, or failed required cases.
A zero exit code does not establish coverage when required tests did not execute.
Use the setup record for approved runner commands and artifact paths.
Read the [browser test setup procedure](browser-test-setup.md) for tool configuration.
Read the [security test setup procedure](../security/security-test-setup.md) for scanner configuration.
