# Security test setup

Use when selecting or repairing security checks for the project's actual risks.

1. Read the approved verification plan and relevant technology guides.
2. Identify the protected data, actors, trust boundaries, and applicable misuse cases.
3. Select tools and direct tests that cover those risks.
4. Record versions, prerequisites, authorized targets, test identities, and coverage limits.
5. Reuse available approved tools before proposing additions.
6. Request required approval for a new tool with its purpose, privileges, dependencies, and installation method.
7. Verify package integrity, configuration, and failure exit behavior before relying on the tool.
8. Use isolated targets and synthetic data.
9. Confirm that authenticated tests reach the intended operations.
10. Record commands, exit codes, scanned routes or files, and redacted findings.

Select scanners only when their coverage applies to the project.
Direct authorization and field-level tests remain necessary where those boundaries exist.
Check dependencies against current advisories and review direct and transitive risks.
Use the approved environment's network restrictions. Keep local-only services on loopback.
A missing required scanner, stale advisory source, or inadequate coverage blocks acceptance.
Report the gap and recommend a correction. Continue independent checks.

## Default dynamic web scanner

Use ZAP by default for applicable dynamic HTTP and browser-backed API scans.
An approved alternative must provide equivalent required coverage.
The security agent owns scan configuration, scope, and blocking thresholds.
Record any approved exception with its risk, owner, and expiry.

### Install and configure

1. Select an official distribution from the ZAP downloads page.
2. Record its exact version, dependencies, installation method, and approval.
3. Use an approved local installation or isolated container.
4. Verify the installed version and required automation add-ons.
5. Bind scanner control interfaces to an approved private address.
6. Protect the control API with the approved authentication configuration.
7. Define the allowed target origins, routes, exclusions, and test identities.
8. Block external network access and production targets.
9. Use separate synthetic data and credentials for each scan scope.
10. Create the project automation plan under the approved security test owner.
11. Configure reports, blocking alert thresholds, and failure exit behavior.

Use the Automation Framework for repeatable scan plans.
Run its approved plan with the selected distribution's documented command.
For a local CLI distribution, the command form is:

```sh
zap.sh -cmd -autorun <approved-plan.yaml>
```

Use the platform-specific launcher when required.
Replace the placeholder with the recorded plan path before execution.
Confirm required add-ons, authentication, and actual route coverage.

### Collect browser workflow traffic

1. Start an isolated authorized application and a private ZAP proxy.
2. Configure the selected Playwright workflow to use that proxy.
3. Confirm that the browser reaches only approved targets through the proxy.
4. Use the approved test certificate trust configuration for HTTPS interception.
5. Run reviewed browser workflows for the applicable roles and routes.
6. Confirm that ZAP observed the expected authenticated requests.
7. Wait for passive scanning to finish.
8. Run active scans only when separately authorized for that disposable target.
9. Generate the approved report and evaluate the configured exit status.
10. Reset disposable data after security scanning.

Use the approved ZAP API or Automation Framework to coordinate proxy collection and scanning.
Keep the proxy running until traffic collection and passive scanning finish.
Do not expose the scanner control API to untrusted networks.
Do not disable TLS validation globally to make a proxy test pass.
Keep ordinary functional QA separate from active scanning.
Do not scan production or third-party systems.

### Required evidence and gate

Record the application revision, plan revision, tool version, command, and exit code.
Record expected routes, observed routes, test roles, and authentication evidence.
Retain a redacted report at the approved restricted evidence location.
Check scan completion, required route coverage, and blocking findings.
Fail the gate for missing required coverage, incomplete scans, or unresolved blocking findings.
A scanner's successful exit alone does not establish adequate coverage.
Run independent authorization, field-level, and business-rule tests.
Do not treat ZAP as proof of correct business permissions.

**Official references:**

- https://www.zaproxy.org/download/
- https://www.zaproxy.org/docs/automate/automation-framework/
- https://www.zaproxy.org/docs/desktop/addons/automation-framework/job-pscanwait/
- https://www.zaproxy.org/docs/desktop/addons/automation-framework/job-exitstatus/
- https://www.zaproxy.org/docs/api/

Follow [test execution](../../shared/test-execution.md) for evidence and result status.
