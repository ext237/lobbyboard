# Verification policy

Run source checks in GitHub Actions. Do not log in to production, modify production data or run active scanners.

| Check | Method | Result when unavailable |
| --- | --- | --- |
| PHP syntax | php -l on tracked application PHP files | NOT EXECUTED if no files |
| JavaScript syntax | node --check on tracked application JavaScript | NOT EXECUTED if no files |
| WordPress and PHP security | Independent source review of capabilities, nonces, validation, escaping, SQL, direct access and secrets | NOT EXECUTED without implementation |
| Accessibility | Independent source review of semantic HTML, names, keyboard, focus, contrast and WCAG 2.2 AA | NOT EXECUTED without implementation |
| Public production smoke | Authorized read-only requests | NOT EXECUTED without target |
| Authenticated, mutating or active scan tests | Prohibited at present | NOT EXECUTED |

Record tested commit, case ID, method, actual result, evidence and reason for exclusions. Syntax checks do not prove security or accessibility. WPCS and PHPStan remain pending exact configuration and tool verification.
