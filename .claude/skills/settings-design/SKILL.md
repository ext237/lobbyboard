---
name: settings-design
description: Design or review configuration and settings across deployment, administration, account, user, and device scopes.
---

# Settings design

Resolve guide paths from source `framework/standards/` or installed `standards/`.
Read `shared/configuration-settings.md`, the settings registry template, and applicable security and accessibility rules.

1. Identify the approved requirement and setting owner.
2. Reuse the authoritative setting registry and existing configuration boundary.
3. Define scope, validation, storage, access, precedence, and defaults.
4. Select the platform-appropriate Settings destination and category.
5. Define accessible controls, saving, errors, and recovery.
6. Record audit and cache effects without exposing secrets.
7. Update applicable installation, user, and administrator documentation.
8. Assign independent tests for access, persistence, navigation, and failure behavior.

Use the controlled writing skill for requirements and acceptance criteria.
Do not introduce a setting that lacks an approved owner or behavior.
