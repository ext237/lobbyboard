---
name: asd-ste100
description: Write or review controlled technical requirements, agent instructions, implementation tasks, QA and security test procedures, or acceptance criteria using ASD-STE100 Issue 9.
---

# Asd Ste100

Resolve guide paths from the source `framework/standards/` or the installed `standards/` directory. Follow approved project path overrides. A missing required guide blocks the affected work.

Read the general and controlled writing policies and approved project technical terms.
Read the applicable official ASD-STE100 Issue 9 rules and dictionary.
Do not distribute the official dictionary without permission.

## Word selection

1. Use approved words with their approved meanings and parts of speech.
2. Use one term for one concept.
3. Define new technical names and record them in the project terminology list.
4. Preserve exact API names, filenames, error codes, schema names, and security requirements.
5. Avoid idioms, ambiguous references, and unnecessary synonyms.

## Sentences and procedures

1. Use no more than 20 words in a procedural sentence.
2. Use no more than 25 words in a descriptive sentence.
3. Give one instruction in each procedural sentence.
4. Use active verbs and identify the actor when necessary.
5. Keep the subject close to its verb.
6. State the start condition, action, expected result, and relevant failure result.
7. Put steps in execution order.
8. Split long sentences without removing security conditions or exceptions.

## Correct existing text

Apply the autonomous correction and draft exclusion rules in the controlled writing policy.
Correct meaning-preserving writing defects without separate approval.
Ask a human only about ambiguity, contradictory information, or intent that cannot be established.
Do not use Draft or Incomplete documents as requirements, development guidance, training, or acceptance authority.
Read the complete document before correcting the affected text.
Preserve the full original meaning and intent.
Compare the correction with the approved source and run the applicable checks again.
Record actual results and retain independent review.
Skip controlled writing checks for Draft and Incomplete documents.
Do not change document status to bypass validation.

## Review

Use the applicable approved template.
Record source paths, revisions, and requirement IDs.
Separate approved behavior, proposed behavior, and observed results.
Run the documentation checker with `--profile controlled` on the affected Markdown.
Check vocabulary, grammar, meaning, permission rules, and exceptions manually.
Obtain independent writing review.
Record the check commands and actual findings.
If the official rules or dictionary are unavailable, report that limitation.
Do not claim complete conformance without a full official check.

Official source: https://www.asd-ste100.org/STE_downloads.html

Example: Instead of "Handle errors appropriately", state the required error response and condition.
Ordinary prose uses the general writing policy.
Source comments use its ASD-STE100-inspired comment rules without this skill or mechanical checks.
