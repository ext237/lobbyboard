---
name: incident-intake
description: Collect relevant production incident facts and produce a sanitized reproducible incident record for authorized development, QA, and security follow-up.
---

# Incident intake

Resolve guide paths from source `framework/standards/` or installed `standards/`.
Read `shared/incident-management.md`, its template, and the applicable security rules.

1. Inspect available authorized evidence and identify missing facts.
2. Ask the reporter targeted questions about the failure and impact.
3. Record the version, time, environment, expected result, actual result, and reproduction steps.
4. Separate confirmed facts from hypotheses.
5. Redact sensitive information and link restricted evidence.
6. Route urgent risks to the approved operational or security owner.
7. Give the supervisor the completed record and recommended investigation scope.
8. Link subsequent requirement-linked defects and independent retest evidence.

Do not ask for live credentials or authorize production changes.
