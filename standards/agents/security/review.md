# Security review and evidence

Read the applicable [development security controls](../dev/security.md) before reviewing a boundary.
Select required tests from project risks and the approved verification plan.
Use [test execution](../../shared/test-execution.md) for result statuses and revision evidence.

Use only sections applicable to the task and approved project policy.
Record excluded checks with reasons in the verification plan.
Git evidence uses commits and PRs. Directory evidence uses saved review records and manifests with content hashes.
Run selected tools in the recorded environment, working directory, and installed location.
Reuse existing approvals within their recorded scope.

## 9. Test security with independent methods

1. Run positive and negative authentication and authorization tests.
2. Test record-ID substitution, actor impersonation, and field-level denial.
3. Test added, modified, removed, duplicate, and protected form fields.
4. Test SQL injection using safe, disposable test inputs and a real database.
5. Test output encoding and cross-site scripting defenses.
6. Test CSRF, CORS, Host header abuse, and DNS rebinding.
7. Test sessions, permission revocation, file handling, and security headers.
8. Test scope limits in search, reports, counts, caches, and exports.
9. Run approved SAST, dependency, secret, and dynamic security scans.
10. Run authorized penetration tests against a disposable local target.
11. Run active scans only against approved targets and safe endpoints.
12. Verify scanner authentication, route coverage, and actual findings.
13. Keep full scan results and redacted evidence linked to the tested commit.
14. Require an independent security reviewer for applicable security-sensitive changes.

Automated scanners cannot prove per-record authorization. Use explicit actor and fixture tests for those boundaries.
A full penetration test may require human work beyond automated scans.

## 10. Stop when a required security test cannot run

1. Check the required scanner and test-runner availability before starting the security gate.
2. If a selected required scanner is missing, follow `framework/standards/agents/security/security-test-setup.md`.
3. Tell the human project manager what is missing and how to install it.
4. Obtain installation approval before adding a scanner or its dependencies.
5. Verify the approved scanner installation and active test target.
6. If the required test still cannot run, record the security gate as FAIL.
7. Block acceptance, merge, and release until the required test executes and passes.
8. Do not quietly skip, replace, or describe a missing test as PASS.
9. Record failed setup and scanner coverage as part of the QA evidence.

Use NOT APPLICABLE only with an approved requirement-based reason.
Do not use NOT VERIFIED as an acceptance result for a mandatory security gate.

## 11. Security evidence

1. Record the threat boundary, test IDs, and exact Git commit.
2. Record the test environment, scanner versions, commands, exit codes, and route coverage.
3. Record the observed allowed and denied behavior.
4. Remove credentials and protected records from reports.
5. Record every material finding, correction, and independent review.
6. Rerun affected tests after each material security correction.
7. Do not certify OWASP conformance because a scanner completed.

**Official references:**

- https://asvs.owasp.org/
- https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html
- https://cheatsheetseries.owasp.org/cheatsheets/CORS_Security_Cheat_Sheet.html
- https://cheatsheetseries.owasp.org/cheatsheets/Cryptographic_Storage_Cheat_Sheet.html
- https://wstg.owasp.org/latest/15-Client-side/19-DNS_Rebinding/
- https://www.zaproxy.org/docs/automate/automation-framework/

