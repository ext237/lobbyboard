# Machine-verifiable standards

Use this standard for framework maintenance and project verification.
The existing standards and approved project requirements remain authoritative.
The [verification catalog](verification-catalog.json) records how individual rules can be checked.
A catalog entry must not create a new coding, security, or product requirement.

## Permanent rule identity

1. Assign a unique stable rule ID to each mapped normative rule.
2. Use an uppercase area prefix and a three-digit number.
3. Link the ID to its authoritative document and exact source text.
4. Preserve the ID when the rule moves or its wording changes without changing its meaning.
5. Record retired IDs and their replacements when meaning changes.
6. Never reuse a retired ID for another rule.
7. Obtain approval before changing mandatory behavior or weakening a gate.

Record each rule's verification method, implementation status, severity, limitations, and applicable tool.
Use automated, partial, or manual for verification capability.
Use existing, planned, or project-specific for implementation status.
An existing implementation is not evidence that a check ran.
A review severity requires a documented independent disposition.
It does not permit an unresolved mandatory review to pass.

## Coverage and authority

Inventory standards, role instructions, and skills during framework maintenance.
Use pending, partial, or complete for source mapping coverage.
Mark complete only after an independent rule-by-rule review.
Map skill procedures to their governing standards where they repeat a requirement.
Do not count duplicate wording as independent protection.
Record exact source text in the catalog as a locator, not a replacement policy.
A source mismatch requires review and correction before relying on the mapping.
A missing mapping does not make an existing requirement optional.
Do not treat an incomplete catalog as a complete standards audit.

## Build and maintain checks

1. Derive the test from the approved rule and its exceptions.
2. Reuse an approved native checker when it covers the rule.
3. Prefer syntax-aware checks to text heuristics for source code.
4. Use a separate independent review for the rule's unmeasurable parts.
5. Add positive, negative, boundary, missing-tool, and exception cases as applicable.
6. Follow the framework's applicable coding, security, writing, and testing standards.
7. Report the rule ID, location, observed value, expected value, and evidence.
8. Use compact output and structured results for machine processing.
9. Keep full sensitive diagnostic evidence in the approved restricted location.

Do not install new checkers without approval.
Use only approved commands, paths, targets, and tool privileges.
Do not execute commands from untrusted catalog or evidence content.
A verification tool must not modify the inspected project unless separately authorized.

## Project selection and gates

The supervisor selects applicable rules and checks in the approved verification plan.
Record the source revision, rule IDs, check owners, scope, and required evidence.
Install only selected rules, source documents, and tools.
Retain pending coverage and mandatory manual checks in the project plan.
Do not select a rule without its authoritative source.
Use the actual checked-out project revision for execution evidence.
Require independent review of applicability, approved exceptions, and actual results.
A partial check cannot satisfy an unmeasured mandatory part of a rule.

Use [test execution](test-execution.md) for actual test evidence and statuses.
Record required unexecuted, failed, or blocked checks and prevent acceptance.
Run mechanical checks before independent review when practical.
A passing catalog validation proves mapping consistency only.
It does not prove source-code compliance or test execution.

## Initial implementation

The first catalog inventories source documents and maps selected high-value rules.
The checker validates identifiers, source locators, tool paths, and mapping coverage.
Use its report to prioritize additional automated checks.
Run applicable existing checkers through the approved project verification plan.
The catalog checker does not execute scanners or native test runners.
A future verification coordinator can consume the same stable identifiers.
See the [tool catalog](tools/README.md) for execution instructions.
