# Shared project checking tools

Install only the tools selected by the project verification plan. These sources are shared, not copied into each agent directory.

## Tool catalog

| Tool | Intended roles | Prerequisites | Scope |
| --- | --- | --- | --- |
| `check_defect_records.py` | QA, security, developer, supervisor, reviewer | Python 3.10+ | Requirement-linked filenames, record identity, event structure, and prior history comparison |
| `check_verification_catalog.py` | Supervisor, reviewers | Python 3.10+ | Stable rule IDs, source locators, tool references, and coverage inventory |
| `check_documentation.py` | Writer, supervisor, reviewers | Python 3 | General or controlled Markdown writing defects |
| `check_repository_documentation.py` | Writer, supervisor, reviewers | Python 3.10+ | Required repository files, headings, links, inventory and notice records |
| `check_skills.py` | Supervisor, developer | Python 3 | Required skill selection and manifest checks |
| `check_environment.py` | Developer, supervisor | Python 3; Git optional | Selected environment prerequisites, required tools and files, and optional layout check |
| `check_project_layout.py` | Developer, QA, supervisor | Python 3; Git optional | Case collisions, file hazards, and layout review flags |
| `check_code_structure.py` | Developer, code reviewer, QA | Python 3; relevant approved runtimes | Python function sizes and file sizes; delegates supported languages |
| `check_php_structure.php` | Developer, code reviewer | PHP 8 or newer | PHP function heuristics; helper for the shared code checker |
| `check_typescript_structure.cjs` | Developer, code reviewer | Node.js and approved project TypeScript package | JavaScript and TypeScript function heuristics; helper for the shared code checker |

Use `--workflow local`, `--workflow git`, or `--workflow git-ci` according to the project's approved setup. For CI, supply each selected configuration path with `--ci-config`. Use repeated `--require-tool` and `--require-path` options for actual project prerequisites. Add `--check-layout` only when the layout checker is installed beside this tool; use `--check-write` only when a temporary write has been approved. A PASS verifies only these selected checks, not the approved tool versions, successful tests, or full compliance with framework standards.

The two language helpers belong beside `check_code_structure.py`. Install the PHP helper for PHP projects and the JavaScript/TypeScript helper for projects using those languages. The caller checks whether a required helper exists.

## Commands and results

Run commands from the target project root after installing the selected scripts under `standards/shared/tools/`.

```sh
python3 standards/shared/tools/check_documentation.py --profile controlled docs/requirements
python3 standards/shared/tools/check_documentation.py --profile general README.md
python3 standards/shared/tools/check_skills.py --catalog standards/shared/skill-catalog.json --skill-root .agents/skills --assignment task-decomposition --skill asd-ste100 --skill task-decomposition --json
python3 standards/shared/tools/check_environment.py . --workflow git --require-tool python3 --require-path AGENTS.md --check-layout --json
python3 standards/shared/tools/check_project_layout.py .
python3 standards/shared/tools/check_code_structure.py src
```

Use `php standards/shared/tools/check_php_structure.php <php-path>` for a direct PHP check. Do not execute a missing parser or install packages without approval.

- Exit 0: The measured checks ran without blocking findings. This does not replace independent review.
- Exit 1: A measured blocking defect or invalid requested input was detected.
- Exit 2: Scope, required analyzers, or manual review remain NOT VERIFIED. Do not report PASS.

The controlled profile retains sentence limits and is the default for existing callers.
Use the general profile for ordinary prose without hard sentence-length limits.
The skill checker verifies selection and manifest structure, not activation or work quality.
Use the recorded native skill root in its command.

Warnings are advisory unless the project's selected policy makes them blocking. The documentation checker can enforce warnings with `--fail-on-warning`. Layout heuristics do not prove that two directories have the same owner. Inspect their actual use before approving a move.

Record the exact command, working directory, tool version, observed results, and tested revision. These scripts do not replace native language checks, QA, security testing, or formal ASD-STE100 review.

## Repository documentation checker

Create the approved plan from `standards/shared/templates/repository-documentation-plan.json`.
Record all document applicability decisions and approved heading names.
Include the API guide decision for projects that provide or consume APIs.
When adopting an older documentation plan, add the API guide applicability decision before verification.
Keep its path in the setup record.
The plan's `dependency_sources` lists the actual manifest, lockfile, and other inventory inputs.
Set `inventory` to the project-relative path of a generated JSON inventory.
Run the approved native inventory generator or adapter before the check.

The normalized inventory has a `sources` object of project-relative paths to SHA-256 hashes.
Its `components` array contains `name`, `version`, `direct`, `license`, and `notice_required`.
Use exact resolved versions and verified license expressions.
Use JSON booleans for direct and notice-required classifications.
Use null for unknown classifications or license evidence; the checker reports NOT VERIFIED.
Include external prerequisites through the approved inventory adapter and supporting evidence.
An empty inventory requires independent evidence that no applicable components exist.
Do not hand-author an inventory to conceal an undocumented dependency.

```sh
python3 standards/shared/tools/check_repository_documentation.py --root . --plan standards/repository-documentation.json --json
```

The checker compares the selected source hashes and inventory metadata with Markdown tables.
It does not discover dependencies or resolve legal obligations.
It checks relative inline Markdown link paths, not remote URLs or fragment anchors.
Use an approved native parser for additional link syntax when required.
A missing inventory is NOT VERIFIED.
Record separate independent installation, source accuracy, and licensing checks.

## Verification catalog checker

Validate the selected installed catalog from the project root.

```sh
python3 standards/shared/tools/check_verification_catalog.py --root . --catalog standards/shared/verification-catalog.json --json
```

In the framework source repository, use:

```sh
python3 framework/standards/shared/tools/check_verification_catalog.py --root . --catalog framework/standards/shared/verification-catalog.json --full-inventory
```

The full-inventory option checks source-framework document coverage.
Do not use it for installed projects.
Exit 0 means catalog consistency checks passed, not rule compliance.
Exit 1 identifies an invalid mapping or missing referenced file.
Pending and partial mapping coverage remains visible in the report.
The checker does not invoke tools, run tests, or authorize exceptions.

## Defect record checker

Run the checker on applicable permanent defect records from the project root.

```sh
python3 standards/shared/tools/check_defect_records.py docs/defects/req-sec-0012_def-001-unauthorized-task-modification.md --json
```

Supply all relevant records to check duplicate IDs in the selected set.
For an existing record, use `--previous` with a trusted copy of the prior reviewed record at a separate project-relative path with the same filename.
Obtain this copy from the approved revision or saved manifest.
The comparison checks previous event text, apart from surrounding whitespace.
Do not copy protected evidence into an unapproved location.
Run independent checks for diagnosis, actual evidence, allocation history, attempt outcomes, escalation, and closure.
Exit 0 means the selected structural checks passed.
It does not establish complete defect discovery or actual approval.

The controlled profile reports whole-document Draft and Incomplete markers as exempt.
Exempt files are not passed checks or approved development sources.
The general profile still checks ordinary writing.
