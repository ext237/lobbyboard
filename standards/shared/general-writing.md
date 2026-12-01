# General writing standard

**Scope:** All authored text, including source comments, reviews, help text, and ordinary documentation.

Use clear American English. Use familiar words and consistent technical names.
Prefer active voice. Keep sentences easy to read.
Explain purpose, reasoning, limitations, and unexpected behavior when relevant.
Use exact API names, identifiers, filenames, and approved domain terms.
Avoid vague wording, unnecessary jargon, idioms, and em dashes.
Keep comments accurate when code changes.
Do not repeat code in comments when the code already explains the behavior.

Use the language-specific guide for required class, function, and public interface documentation.
Write source comments with the [source comment rules](#source-comments).
Apply the [technical writing policy](technical-writing.md) to controlled documents.

## Document structure

- Use one title and logical heading levels.
- Give links descriptive names and images appropriate text alternatives.
- Define table columns and use code blocks for literal commands.
- Separate approved requirements from examples and proposals.
- Use canonical paths and exact filename spelling.
- Update affected links after approved file moves.
- Keep each document in its approved owner directory.

Read [project documentation](documentation.md) and [technical terms](technical-terms.md) as applicable.
Run the selected Markdown checker with the general profile for ordinary prose.
Use the controlled profile for controlled documents.
Record actual check results and applicable review evidence.

Apply the draft exemption only to controlled writing checks.
General writing and repository controls still apply.

## Source comments

Write source comments with ASD-STE100-inspired patterns.
These rules guide the author and the independent reviewer. No tool checks them mechanically.
Do not claim ASD-STE100 conformance for source comments.

1. Write one idea in each sentence.
2. Keep an instruction sentence to 20 words or fewer.
3. Keep a descriptive sentence to 25 words or fewer.
4. Use active voice and the present tense.
5. Use the imperative form for an instruction, such as "Check the nonce before saving."
6. Use one approved term for one concept in code, comments, and documents.
7. Use common words. Do not use idioms, slang, or humor.
8. Name the item when "it", "this", or "that" could refer to more than one item.
9. Put a condition before its action, such as "If the cache is empty, rebuild it."
10. State units, limits, and exceptions in full.
11. Explain why the code does something when the code does not show the reason.

Keep exact identifiers, quoted error text, URLs, and required tool syntax unchanged.
The technology guide controls required documentation syntax, such as PHPDoc and JSDoc tags.
Do not rewrite comments in third-party, vendored, or generated code.
Do not rewrite unchanged comments outside the assigned change.
A reviewer reports a comment that a shorter or clearer form can replace without loss of meaning.
