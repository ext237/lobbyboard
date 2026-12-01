# Skill selection and verification

Skills contain reusable procedures. Standards contain mandatory rules.
A skill cannot relax a standard, change a permission, or grant an approval.
Use the [skill catalog](skill-catalog.json) to select required skills.
Select only the applicable guides and skills for each assignment.

## Assign skills

1. Identify all assignment types from the task scope.
2. Use the catalog to list mandatory skills for those types.
3. Add other skills when the assignment needs their procedures.
4. Record the skill name, installed path, source revision, and required assignment type.
5. Name each required skill explicitly in the worker handoff.
6. Instruct the worker to load each required skill before the applicable action.
7. Keep mandatory standards and approved project sources in the handoff reading list.

Use the native skill invocation when the runtime supports it.
Otherwise, read the exact installed `SKILL.md` before the applicable action.
Automatic discovery alone is not proof of invocation.

## Preflight and evidence

Confirm required files and their front matter with the selected checker.
Confirm installed copies match the approved source revision.
Record actual skill activation or file-read events when the runtime exposes them.
If the runtime has no event evidence, record activation as NOT VERIFIED.
A worker statement alone does not prove a skill was read.
Do not start affected work when a required skill or supporting guide is missing.
Route missing prerequisites to the supervisor.

Run the required output checks and obtain independent review.
Inspect the actual diff, instructions, test evidence, and acceptance criteria.
Do not accept an assertion of skill use as evidence of correct work.
Apply the project's approved gates to unavailable activation evidence.
Record any capability limitation and its approved alternative.

## Installation and portability

The source catalog is under `framework/skills/`.
Install only selected skill folders.
Use `.agents/skills/` for Codex and `.claude/skills/` for Claude Code.
For another runtime, use its documented project skill location.
Record the approved roots in the setup record.
When two runtimes need the same skill, keep copies identical to the same source revision.
Do not edit one installed copy independently.
Use explicit file reads when native discovery is unavailable.

The project-initialization skill is for the source setup workflow.
Do not install source-only maintenance procedures in target projects.
