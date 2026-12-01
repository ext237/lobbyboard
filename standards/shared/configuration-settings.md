# Configuration and settings standard

**Scope:** Deployment configuration, administrator settings, account settings, user preferences, and task-specific options.

Define settings as part of the approved architecture.
Do not add a setting without defining its owner, storage, access rules, and discoverable location.
Use native platform conventions when they take priority.

## Setting definition and scope

Maintain an authoritative settings registry at `docs/architecture/settings.md`, or its approved equivalent.
Use the [settings registry template](templates/settings-registry.md).
Give each setting a stable key.
Record its purpose, type, allowed values, default, scope, storage, access, effective-value precedence, and lifecycle.
Identify the requirement and configuration or interface location.
Define whether a change takes effect immediately, after an explicit save, or after a restart.
Identify the migration procedure for changed keys or value formats.

Separate these scopes:

| Scope | Typical owner | Storage |
| --- | --- | --- |
| Deployment and infrastructure | Authorized operator | Approved environment or deployment configuration |
| Application-wide policy | Authorized application administrator | Protected application configuration |
| Account or tenant | Authorized account administrator | Account-scoped persistent storage |
| User preference | Individual authorized user | User-scoped persistent storage |
| Device or session | User or client runtime | Approved local or session storage |

Select only the scopes that the application needs.
Define inheritance and override precedence for each setting.
An account or user override cannot weaken a higher-level mandatory policy.
Do not silently substitute an insecure default after a validation error.
Use the server as the authority for protected configuration.
Do not use client-side storage as an authorization or policy source.

## Deployment configuration

1. Define required configuration keys, types, defaults, and validation.
2. Separate runtime secrets from ordinary configuration and tracked source.
3. Supply safe examples without live values.
4. Validate required configuration before affected services start.
5. Reject unsupported or unsafe values with redacted diagnostics.
6. Document environment-specific differences and reload or restart requirements.
7. Restrict operator access and changes to the approved deployment authority.
8. Record the change and recovery procedure for material configuration changes.

Keep the native environment and configuration conventions.
Use the approved secret provider for credentials and keys.
Never display a stored secret in a settings response or diagnostics.
Use masked metadata, replacement, revocation, or rotation controls where applicable.

## Find and organize settings

Provide a stable Settings destination for applications with user-configurable preferences.
Make it reachable from the normal signed-in application navigation.
Use the visible label Settings or an accessible gear control with the name Settings.
Follow native platform menus and accessibility conventions for desktop and mobile applications.
Do not require users to remember an undocumented route or command.
Provide a direct link from affected workflows when useful.
Keep frequently used view options near the feature they change.
Link contextual controls to the same authoritative setting rather than duplicate storage.

Use these layout defaults:

| Content | Preferred organization |
| --- | --- |
| Small collection of related settings | One page with headings and grouped controls |
| Several distinct peer categories | Labeled tabs within one page |
| Many categories or separate administrative destinations | Section navigation with separate routes |
| Extensive settings with difficult discovery | Search within authorized settings plus category navigation |

Use a visible heading and the current category indicator.
Group by purpose and user need, not by internal database design.
Use short descriptive categories, such as Profile, Appearance, Notifications, Security, or Integrations.
Show only applicable categories.
Preserve section identity and navigation on narrow screens.
Avoid nested or wrapped tab rows.
Use real navigation links for separate routes, not simulated ARIA tabs.
For in-page tabs, follow the accessible tab pattern and keyboard behavior.
Keep links to sections stable when possible.

Separate personal settings, account administration, and privileged system administration.
Show the active scope when an authorized user changes accounts or roles.
Do not expose controls or protected values through hidden panels or unauthorized settings search.
Enforce the same permission checks on direct requests.

## Controls and persistence

Use controls that match the value type.
Use a labeled switch or checkbox for a binary value.
Use a labeled choice control for a small exclusive set.
Use a validated input for a value that needs entry.
Explain material consequences, units, permitted ranges, and inherited values.
Give each control a persistent label and accessible description.

Choose an explicit save model for each settings group.
Use immediate saving for safe independent preferences when the result is clear.
Use an explicit save action for related changes that require atomic validation.
Show pending, saved, and failed states.
Preserve unsaved changes after a recoverable error.
Warn before navigation discards material unsaved changes.
Provide reset only to a defined default or inherited value.
Confirm destructive changes and require additional authentication when policy requires it.

Validate and authorize every settings read and write at the authoritative boundary.
Prevent cross-account reads and writes and unauthorized field changes.
Apply the approved transaction model for related settings.
Use revision or concurrency controls where simultaneous edits can conflict.
Record material administrative changes in the audit system without storing secret values.
Invalidate affected caches and sessions when required by the setting's behavior.

## Verification and documentation

Update the registry, user guide, administration guide, and installation instructions as applicable.
Use browser tests to find settings through normal navigation and direct links.
Test labels, keyboard access, narrow layouts, active scope, save behavior, persistence, reset, and failures.
Test allowed and denied reads and writes at the service or API boundary.
Test defaults, inheritance, invalid values, concurrent edits, migrations, and secret redaction.
Require independent review of scope and permissions.
Run the selected accessibility checks and measure material resource effects.

**Research references:** Android settings patterns, Apple Human Interface Guidelines, GOV.UK tabs guidance, and W3C accessible tabs pattern.

- https://developer.android.com/design/ui/mobile/guides/patterns/settings
- https://developer.apple.com/design/human-interface-guidelines/settings
- https://design-system.service.gov.uk/components/tabs/
- https://www.w3.org/WAI/ARIA/apg/patterns/tabs/
