# Internal architecture boundary enforcement

Define application component ownership before implementation.
Keep internal component dependencies distinct from external package approval.
Follow the [dependency standard](dependencies.md) for external components.

## Define allowed relationships

Maintain the approved component boundary map at `docs/architecture/component-boundaries.md` or its approved equivalent.
Link it from PROJECT_MAP.md.
Record layers, modules, package namespaces or paths, public contracts, permitted dependency directions, and prohibited relationships.
Identify allowed shared facilities and composition roots.
State whether each relationship applies to source imports, runtime calls, database access, generated code, or build dependencies.
Use stable rule IDs for required boundaries.
Do not invent a generic layer order that contradicts approved project architecture.
Record explicit exclusions with their authorization.

## Enforce boundaries

Use the selected language's native parser, import graph, static analyzer, or approved project-specific checker.
Check changed source and affected dependent modules.
Detect prohibited direct relationships and cycles.
Check transitive paths when a rule prohibits indirect access.
Use runtime or integration tests for dynamically resolved relationships that static analysis cannot determine.
Do not rely on filename text searches alone for dynamic imports or dependency injection.
Report the rule ID, source component, target component, offending path, and expected relationship.
Mark unsupported or unresolved relationships NOT VERIFIED.
Require independent review of architecture, tool coverage, and exceptions.
Do not let a component change the boundary map to authorize its own prohibited access.

## Verification

Run applicable boundary checks when imports, module definitions, service registration, storage access, or architecture rules change.
Run the full selected dependency graph check before acceptance when shared boundaries change.
Use positive and negative fixtures to verify a new enforcement rule.
Block acceptance on prohibited relationships or missing required verification.
Select the approved tool during setup rather than install an unreviewed analyzer.
