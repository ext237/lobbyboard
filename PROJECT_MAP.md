# Project map

Lobbyboard is a standalone WordPress plugin for multi-tenant office building directories. The repository root is the plugin root. `.distignore` lists the files that the release package excludes.

| Path | Owner and purpose |
| --- | --- |
| AGENTS.md | Human supervisor; project policy |
| lobbyboard.php | Developer; main plugin file: header, constants, bootstrap |
| uninstall.php | Developer; data removal when the delete setting is on |
| readme.txt | Developer; WordPress.org readme |
| includes/ | Developer; core PHP classes, one class in each `class-*.php` file |
| includes/admin/ | Developer; admin menu, Companies grid, Sections, Import, and Settings screens |
| includes/import/ | Developer; TablePress and CSV import: source, plan, runner |
| templates/ | Developer; front-end directory template |
| assets/css/, assets/js/ | Developer; front-end and admin styles and scripts, no build step |
| .distignore, .editorconfig | Developer; release exclusions and editor formatting |
| standards/ | Supervisor; standards and setup record |
| .agents/skills/, .claude/skills/ | Supervisor; selected skills |
| docs/requirements/, docs/tasks/ | Document writer |
| docs/qa/, docs/security/ | Independent QA and security |
| docs/defects/ | Supervisor allocates IDs; investigator maintains records |
| .github/workflows/ | Supervisor; source-only checks |
| DEPENDENCY_REGISTER.md | Developer maintains; security reviews |

Human supervisor approves dependencies, test scope and integration. No production URL or deployment access has been supplied. Keep sensitive evidence outside this public repository.
