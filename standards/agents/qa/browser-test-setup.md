# Browser test setup

Use this procedure with the [browser QA standard](browser-testing.md).
The QA agent owns browser configuration and independent executable acceptance tests.
Use Playwright Test and axe-core by default.
Use project-approved alternatives only with equivalent verification coverage.

## Install the selected tools

1. Inspect the existing package manager, Node.js version, lockfile, and test configuration.
2. Select supported versions from official documentation.
3. Review package provenance, dependencies, and applicable security advisories.
4. Record the exact versions and obtain required installation approval.
5. Add the approved packages with the existing package manager.
6. Download only the browser engines required by the verification plan.
7. Obtain approval for required system packages before installing them.
8. Record the resolved versions, lockfile, browser binaries, and test commands.

For an approved npm project, use the following command forms.
Replace the version placeholders before execution.

```sh
npm install --save-dev --save-exact @playwright/test@<approved-version> @axe-core/playwright@<approved-version>
```

After installation, use the local executable.
Do not download an unapproved package through a test command.

```sh
npm exec --offline -- playwright --version
npm exec --offline -- playwright install chromium firefox webkit
npm exec --offline -- playwright test
```

Install only the selected browser engines.
Use the approved operating system procedure for missing browser dependencies.
Do not assume the browser runtime is compatible with the host.

## Configure the project

1. Set the approved test directory and browser projects in the Playwright configuration.
2. Configure the isolated application URL and approved application startup command.
3. Reject production URLs and unapproved external origins.
4. Use separate browser contexts and disposable test identities.
5. Reset test state between independent cases.
6. Configure explicit timeouts and deterministic test data.
7. Use a JSON or JUnit reporter for machine-readable results.
8. Configure restricted diagnostic output, including failure screenshots and traces.
9. Keep authentication state and output paths out of Git.
10. Use the project lockfile and recorded browser versions for repeatable runs.

Use axe-core through the approved Playwright integration.
Run the accessibility scan after the browser reaches each relevant interface state.
Keep the scanner rule configuration tied to the approved accessibility requirements.
Use the approved browser proxy configuration for separate ZAP traffic collection.
Keep the browser sandbox and normal certificate checks enabled.
Use an isolated approved test trust configuration for HTTPS interception.

## Verify installation

Run a representative browser workflow against the isolated application.
Confirm that the expected browser projects and tests execute.
Run a representative accessibility scan.
Confirm that a deliberate failing assertion produces a failing result.
Confirm that a known accessibility violation is detected in a disposable fixture.
Verify that reports contain case identifiers and do not contain protected data.
Record the exact tool versions, commands, results, and evidence.
Report missing browsers, skipped cases, or incomplete scans as not verified.
Do not claim runtime readiness from package installation alone.

**Official references:**

- https://playwright.dev/docs/intro
- https://playwright.dev/docs/browsers
- https://playwright.dev/docs/test-cli
- https://playwright.dev/docs/accessibility-testing
- https://playwright.dev/docs/network
