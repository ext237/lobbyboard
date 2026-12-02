# Maintaining LobbyBoard

This guide is for people and AI assistants who change, check, or release LobbyBoard.
For what the plugin does and how to use it, see [README.md](README.md).

## Project rules

- The maintainer, Joe Lippeatt, approves changes, merges, and releases. Do not push, merge, or publish a release without approval.
- Build only what the [specification](docs/SPEC.md) or the maintainer asks for. The [WordPress guide](docs/wordpress-standards.md) lists approved deviations from the specification and from the guide.
- Use native WordPress APIs, PHP 8.0 or later, HTML, CSS, and plain JavaScript. Do not add a build step, React, or third-party runtime libraries.
- Get the maintainer's approval before you add any package or tool, including development tools.
- Apply WCAG 2.2 AA to every screen.
- This repository is public. Do not commit credentials, private data, or real tenant data. Use example data in screenshots and tests.
- Do not log in to, change, or scan a production site. Run checks on source code, or on a staging site that the maintainer controls.
- When you change code, ask for a review by someone or something other than the author before release.

## Repository layout

| Path | Contents |
| --- | --- |
| `lobbyboard.php` | Main plugin file: header, version, constants, bootstrap |
| `uninstall.php` | Deletes all data, only when the "Delete all data" setting is on |
| `includes/` | PHP classes, one class in each `class-*.php` file |
| `includes/admin/` | Admin menu, Companies screen, Sections screen, Import, Settings |
| `includes/import/` | CSV and TablePress import: source, row parsing, plan, runner |
| `templates/directory.php` | Front-end directory markup |
| `assets/css/`, `assets/js/` | Front-end and admin styles and scripts, served without a build step |
| `readme.txt` | WordPress.org readme and changelog |
| `docs/SPEC.md` | Approved specification |
| `docs/wordpress-standards.md` | WordPress coding guide and approved project deviations |
| `docs/manual-tests.md` | Manual test checklist for a release |
| `bin/build-zip.sh` | Builds the release ZIP |
| `phpcs.xml.dist` | PHPCS rules: WordPress, PHP 8.0 compatibility, prefixes, text domain |
| `.distignore` | Files that the release ZIP leaves out |

## How the plugin works

- Companies are the `lobbyboard_company` post type. A hidden company is a draft. The directory shows only published companies.
- Sections are the `lobbyboard_section` taxonomy. A company can be in several sections.
- Company meta: `_lobbyboard_suite`, `_lobbyboard_website`, and `_lobbyboard_contacts`. Contacts are an array of name, phone, phone_ext, and email. Phones are stored as digits.
- The `lobbyboard_manage` capability controls all directory management. The Settings screen needs `manage_options`.
- The Companies screen uses the `lobbyboard/v1` REST routes. Core `wp/v2` routes for directory data are limited to `lobbyboard_manage`.
- `Installer::DB_VERSION` is the data schema version. Increase it and add an upgrade step in `Installer::install()` when stored data must change.

## Coding rules

Follow the [WordPress guide](docs/wordpress-standards.md). The main points:

- WordPress Coding Standards: tabs, Yoda conditions, `array()`, spaces inside parentheses.
- Prefix every global name with `lobbyboard_`, `LobbyBoard\`, or `lobbyboard-`. Use the `lobbyboard` text domain.
- Put each class in `includes/` as `class-name.php`. Add a DocBlock with `@since` to each file, class, and function.
- Register hooks with named methods, not closures.
- Do not add `declare(strict_types=1);`.
- Keep functions short. Review a function longer than 60 lines.
- Write comments in short, plain sentences that explain why.

## Security checklist

Check each item for every change:

- Each REST route has a `permission_callback` that checks `lobbyboard_manage`.
- Each admin action checks a capability and a nonce. A nonce is not a permission check.
- Each input is unslashed, sanitized for its type, and validated. Closed value sets use an allowlist.
- Each output is escaped at output time for its context: `esc_html()`, `esc_attr()`, `esc_url()`.
- Each SQL statement with a variable uses `$wpdb->prepare()`. Prefer WordPress APIs to SQL.
- Values that are saved with `wp_insert_post()`, `update_post_meta()`, or `wp_insert_term()` are slashed with `wp_slash()`.
- JavaScript sets text with `textContent`, never `innerHTML`.
- The plugin makes no external requests and loads no external files.
- Errors show no file paths, SQL, or stack traces.
- Users with `lobbyboard_manage` cannot read data from other plugins. For example, the TablePress import needs `manage_options` or `tablepress_list_tables`.

## Accessibility checklist

- Each input has a visible label. Placeholder text is not a label.
- Each action is a real `<button>` and works with the keyboard. Focus is visible.
- After a dialog or the company editor closes, focus returns to the control that opened it.
- Errors are text, not color alone, and screen readers announce them.
- Text has a contrast of 4.5:1 or more. Test the directory with the site theme.

## Checks before a release

Run these checks from the repository root. Record the results in the pull request.

| Check | Command or method | Required result |
| --- | --- | --- |
| PHP syntax | `find . -name '*.php' -not -path './docs/*' -exec php -l {} \;` | No errors |
| JavaScript syntax | `for f in assets/js/*.js; do node --check "$f"; done` | No errors |
| Coding standards and PHP 8.0 compatibility | `~/.composer/vendor/bin/phpcs` | 0 errors, 0 warnings |
| WordPress Plugin Check | Install the Plugin Check plugin on staging and run it on LobbyBoard | No errors |
| Manual tests | [docs/manual-tests.md](docs/manual-tests.md) on the staging site, with `WP_DEBUG` on | All relevant cases pass. No new lines in `debug.log` |
| Security and accessibility review | The checklists above | No open findings |

GitHub Actions runs the PHP and JavaScript syntax checks on each push and pull request.

Record a check that you did not run as "not executed", with the reason. Do not report a passing result for a check that did not run.

### Development tools

The PHPCS tools are installed globally on the maintainer's computer, not in this repository. They are development tools only and are not in the release ZIP.

```sh
composer global require --dev wp-coding-standards/wpcs:"^3.0" phpcompatibility/phpcompatibility-wp:"*"
```

| Package | Version used for 0.1.12 |
| --- | --- |
| wp-coding-standards/wpcs | 3.4.1 |
| phpcompatibility/phpcompatibility-wp | 2.1.8 |

The plugin has no runtime dependencies. Its scripts use `wp-api-fetch`, `wp-i18n`, and `wp-a11y`, which WordPress includes. The optional PHP `intl` extension improves locale-aware sorting.

## Releasing a new version

1. Increase the version in all three places, for example to `0.1.13`:
   - the `Version:` header in `lobbyboard.php`
   - `LOBBYBOARD_VERSION` in `lobbyboard.php`
   - `Stable tag:` in `readme.txt`

   Increase the version for every test build too. WordPress adds the version to script and style URLs. Without a new version, browsers keep the old files.
2. Add a changelog entry at the top of `== Changelog ==` in `readme.txt`. Update `Tested up to:` when a new WordPress version is out.
3. Run the [checks](#checks-before-a-release).
4. Commit, then build the ZIP:

   ```sh
   bin/build-zip.sh
   ```

   The script stops if the three version numbers differ or if files have uncommitted changes. It writes `dist/lobbyboard-{version}.zip` and prints its SHA-256.
5. Install the ZIP on staging and run the manual tests.
6. Open a pull request into `main`. After approval and review, merge it.
7. Create a GitHub release with the tag `v{version}`. Attach the ZIP and include its SHA-256.
