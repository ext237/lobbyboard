# Controlled technical writing policy

**Scope:** Requirements, specifications, agent instructions, development task instructions, QA and security test procedures, and acceptance criteria.

Apply the [general writing standard](general-writing.md) to all text.
Use the mandatory `asd-ste100` skill to write, revise, or review controlled documents.
Follow [skill selection](skill-routing.md) before work begins.
The skill defines the detailed writing procedure and uses ASD-STE100 Issue 9.

Preserve the approved behavior, permissions, conditions, exceptions, and technical identifiers.
Give each instruction one action and an observable result.
Use the approved project templates and stable IDs.
Do not invent a requirement to remove ambiguity.
Record material unresolved requirements in Open Items.

Run the selected Markdown checker with `--profile controlled` on changed controlled documents.
Require independent review of vocabulary, grammar, source meaning, and coverage.
Do not claim formal ASD-STE100 conformance without the complete official rules and dictionary check.
The mechanical checker does not certify conformance.
Keep incomplete checks visible and apply the approved acceptance policy.

General prose uses the general standard. Source comments use its ASD-STE100-inspired comment rules.
Apply this controlled policy when a comment itself defines a mandatory procedure or acceptance criterion.

## Correct writing defects

All agents must correct ASD-STE100 defects in the controlled documents they encounter.
Read the complete document and its approved sources first.
Rewrite the affected text and related passages necessary for consistency.
Preserve all original meaning, intent, conditions, exceptions, identifiers, permissions, and acceptance criteria.
Check the revised text against the source and the official rules.
Run the applicable mechanical checks again.
Record the changes and actual results.
Do not wait for separate approval to correct wording that preserves meaning.
Use the existing authorized write access, file ownership, and review process.
Coordinate with the file owner when concurrent edits are possible.
Correct the source generator instead of editing generated output directly.
Do not change approved behavior or weaken an acceptance criterion.
Ask a human only when the information is ambiguous or contradictory, or its actual intent cannot be established.
Record the question in Open Items and continue unrelated work.
Keep independent review and integration controls in effect.
A correction to wording does not require a new product approval.

## Draft and incomplete documents

Mark a whole document with an explicit Draft or Incomplete status.
An explicit status, filename, title suffix, or draft/incomplete directory identifies an exempt document.
The controlled writing checker reports these files as exempt, not as passed.
Do not use exempt documents as requirements, implementation instructions, agent development guidance, training, or acceptance authority.
Use them only for drafting, discussion, or review of the draft itself.
Do not mark a document Draft or Incomplete to hide a failed check.
Do not remove an existing draft marker without the required status approval.
Resolve open issues before promotion.
Prepare the proposed status removal in an authorized isolated change.
Move or rename the file if its path still marks it as Draft or Incomplete.
Run applicable writing checks on the proposed active revision.
Obtain the required status approval and source review before integration or development use.
An approved decision cited inside a draft must be available in a separate approved source.
The draft itself is not authority for that decision.
General writing, security, and repository controls still apply.
