# Development environment preflight

Before working on an installed project, inspect its approved setup record and verify the environment required for the assigned change.

1. Confirm the target project directory and selected local, Git, or Git-with-CI workflow.
2. Run the selected [environment checker](../../shared/tools/README.md) with the required tool names, installed instruction paths, and applicable layout check.
3. Verify approved tool versions and execute project-specific build, lint, and test commands separately. The checker does not run them.
4. Confirm access permissions, selected project conventions, task dependencies, allowed files, and acceptance criteria.
5. Report missing tools, permissions, broken paths, unavailable checks, and unresolved security or configuration risks to the supervisor.
6. Record observed output and the tested project revision. Do not treat missing or skipped checks as passed.
7. Continue work independent of unresolved decisions; get approval before changing project policy or installing dependencies.

The writer may recommend splitting overly broad implementation work. A declared time estimate is not an environment-health test or a prediction produced by this script.

Read [implementation guidance](implementation.md) before modifying source files.
