---
name: task-decomposition
description: Split approved requirements into ordered, testable development tasks estimated at 60 minutes of estimated human coding or less.
---

# Task Decomposition

Resolve guide paths from the source `framework/standards/` or the installed `standards/` directory. Follow approved project path overrides. A missing required guide blocks the affected work.

Use the `asd-ste100` skill.
Read `shared/documentation.md` and `shared/templates/implementation-task.md`.

1. Trace approved requirements and their dependencies. Exclude Draft and Incomplete documents.
2. Define one observable result for each task.
3. Estimate only the human coding time for a developer familiar with the project.
4. Split coding tasks estimated above 60 minutes. Do not limit QA, security, acceptance tests, writing or review to this estimate.
5. Give each task a permanent ID and descriptive title.
6. Record allowed files, exclusions, prerequisites, and acceptance criteria.
7. Link each task to its source requirements and applicable QA cases.
8. Order tasks by dependency and preserve existing IDs.
9. Mark unresolved requirements as blocked.
10. Compare the task inventory against all approved requirements.
11. Run the controlled writing check and request independent review.
