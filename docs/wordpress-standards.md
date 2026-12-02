# WordPress Plugin Standard

**Use when:** The project is a WordPress plugin, or it adds plugin code to a WordPress site.

**In this project:** This guide is the coding reference for LobbyBoard. Read [MAINTAINING.md](../MAINTAINING.md) first.
The guide came from a larger standards set. It still names the general PHP, JavaScript, CSS, and HTML guides of that set,
such as `php.md`. This repository does not include them. Where this guide refers to them, follow the WordPress coding standards.

**Precedence:** WordPress owns the formatting and naming of plugin code.
The project-specific choices in [Approved project deviations](#approved-project-deviations) override this guide.

## Replaced dependency rules

| Dependency rule | WordPress plugin rule | Reason |
| --- | --- | --- |
| `php.md`: PSR-12 or PER style, four spaces | WordPress Coding Standards (WPCS), tab indentation | WordPress platform standard |
| `php.md`: `PascalCase` types, `camelCase` methods and variables | `Capitalized_Words` types, `lowercase_underscores` functions and variables | WordPress platform standard |
| `php.md`: PSR-4 class files in `src/` | `class-*.php` files in `includes/` | WPCS file name rule |
| `php.md`: `declare(strict_types=1);` in source files | Do not declare strict types by default | WordPress APIs return many numbers as strings |
| `php.md`: explicit type on every parameter | No scalar types on hook callback parameters | Other code can pass unexpected types to hooks |
| `php.md`: PSR-3 logger | Conditional `error_log()` | WordPress core has no PSR-3 logger |
| `javascript.md`: two spaces, double quotes, Prettier defaults | Tabs, single quotes, `@wordpress/scripts` defaults | WordPress JavaScript standard |
| `css.md`: two-space indentation | Tab indentation | WordPress CSS standard |

A project can approve a different choice. Record it in [Approved project deviations](#approved-project-deviations).

## Scope and compatibility

1. Record the minimum WordPress version in the `Requires at least` plugin header.
2. Record the minimum PHP version in the `Requires PHP` plugin header.
3. Do not declare a PHP minimum lower than the minimum of the declared WordPress version.
4. Use only PHP syntax that the declared minimum PHP version supports.
5. Use only WordPress functions with an `@since` version at or below the declared minimum.
6. Set `minimum_wp_version` in the PHPCS configuration to the declared minimum WordPress version.
7. Test on the minimum and the current WordPress versions.
8. Test on the minimum and the newest supported PHP versions.
9. Record multisite support as supported, network-only, or not supported.
10. Record whether the plugin is for WordPress.org distribution. The distribution section applies only then.

**Verified fact (2026-12-01):** WordPress 7.0 and later require PHP 7.4 or later. WordPress recommends PHP 8.3.
Check the WordPress requirements page again before you change a minimum version.

## Plugin structure and lifecycle

### Main plugin file

1. Give the main plugin file the same name as the plugin folder, such as `acme-board/acme-board.php`.
2. Put the plugin header comment only in the main plugin file.
3. Include these header fields: `Plugin Name`, `Description`, `Version`, `Requires at least`, `Requires PHP`.
4. Also include `Author`, `License`, `License URI`, and `Text Domain`.
5. Add `Requires Plugins` with WordPress.org slugs when the plugin needs another plugin.
6. Add `Update URI` only when the plugin is not distributed through WordPress.org.
7. Keep the `Description` header under 140 characters.
8. Define the version, main file, directory path, and URL as prefixed constants.
9. Keep the main file small. It loads the bootstrap class and registers lifecycle hooks.

```php
<?php
/**
 * Plugin Name:       Acme Board
 * Description:       Shows a searchable tenant directory for an office building.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            Example Author
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       acme-board
 *
 * @package Acme_Board
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ACME_BOARD_VERSION', '1.0.0' );
define( 'ACME_BOARD_FILE', __FILE__ );
define( 'ACME_BOARD_DIR', plugin_dir_path( __FILE__ ) );
define( 'ACME_BOARD_URL', plugin_dir_url( __FILE__ ) );

require_once ACME_BOARD_DIR . 'includes/class-plugin.php';

register_activation_hook( __FILE__, array( 'Acme_Board\Plugin', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'Acme_Board\Plugin', 'deactivate' ) );

add_action( 'plugins_loaded', array( 'Acme_Board\Plugin', 'init' ) );
```

The example shows the structure. It does not authorize a specific feature.

### Load order

1. Put `if ( ! defined( 'ABSPATH' ) ) { exit; }` at the top of each PHP file that runs code.
2. At file load, only define symbols and register hooks. Do not query, output, or write data.
3. Register post types, taxonomies, and post meta on the `init` hook.
4. Register REST routes on the `rest_api_init` hook.
5. Register admin menus on the `admin_menu` hook.
6. Enqueue public assets on `wp_enqueue_scripts` and admin assets on `admin_enqueue_scripts`.
7. Do not call translation functions before the `init` hook.

### Activation, upgrade, deactivation, and uninstall

1. On activation, add capabilities, add default options, register post types, and flush rewrite rules.
2. Do not flush rewrite rules on ordinary requests.
3. Store the installed data schema version in a prefixed option.
4. Run upgrade routines when the stored version is lower than the code version.
5. Do not use the activation hook for upgrades. WordPress does not run it when a plugin updates.
6. On deactivation, remove scheduled events and flush rewrite rules.
7. Do not delete content, settings, capabilities, or tables on deactivation.
8. Add a "Delete all plugin data on uninstall" setting. Set its default to off.
9. Put data removal in a root `uninstall.php` file.
10. In `uninstall.php`, exit when the `WP_UNINSTALL_PLUGIN` constant is not defined.
11. If the delete setting is off, exit `uninstall.php` without changes.
12. If the delete setting is on, delete all plugin data.
13. All plugin data includes content, meta, settings, capabilities, custom tables, transients, and scheduled events.
14. On multisite, read the delete setting and remove data separately for each site.
15. Do not activate or deactivate other plugins. Use `Requires Plugins` for dependencies.

Keep all data by default. A site owner can deactivate or reinstall the plugin without reconfiguring it.
WordPress shows no plugin-specific prompt when a plugin is deleted. The setting must be on the plugin's settings screen.

## Secure implementation

Treat these values as untrusted: superglobals, REST parameters, shortcode attributes, block attributes, uploaded files, and remote responses.
Also treat stored options and meta as untrusted at output, because other code can change them.

### Authorization and request integrity

1. Check `current_user_can()` before each privileged read, write, and admin screen.
2. Check a capability, not a role name.
3. Use meta capabilities, such as `edit_post` with the post ID, for object-level checks.
4. Do not use `is_admin()` as a permission check. It only identifies an admin screen request.
5. Verify a nonce for each state-changing form, admin-post, and AJAX request.
6. Use `check_admin_referer()`, `check_ajax_referer()`, or `wp_verify_nonce()` for the nonce check.
7. Do not use a nonce as authorization. Always check the capability too.
8. Give each REST route a `permission_callback`.
9. Use `'__return_true'` only for public read routes. Add a comment that states why the route is public.
10. Send the `wp_rest` nonce in the `X-WP-Nonce` header for cookie-authenticated REST requests.
11. Prefer REST routes to `admin-ajax.php` for new endpoints.
12. Register a `wp_ajax_nopriv_` action only for an approved public operation.

### Input

1. Read only the named keys that the operation needs. Do not loop over a whole superglobal array.
2. Apply `wp_unslash()` to superglobal values before sanitization.
3. Sanitize each value for its type with the matching WordPress function.
4. Use `sanitize_text_field()`, `sanitize_textarea_field()`, `sanitize_email()`, `sanitize_key()`, and `absint()` for plain values.
5. Use `esc_url_raw()` for stored URLs and `wp_kses_post()` for stored HTML.
6. Validate closed value sets against an allowlist with a strict `in_array()` comparison.
7. Pass a sanitizing filter to `filter_input()` and `filter_var()`. The default filter does not sanitize.
8. Give `register_setting()`, `register_meta()`, and REST arguments a sanitize callback.

### Output

1. Escape each value when you output it, not when you build it.
2. Use `esc_html()`, `esc_attr()`, `esc_url()`, and `esc_textarea()` for their output contexts.
3. Use `wp_kses_post()` or `wp_kses()` when the output must keep approved HTML.
4. Use `esc_html__()`, `esc_attr__()`, `esc_html_e()`, and `esc_attr_e()` for translated strings.
5. Use `wp_json_encode()` for JSON. Do not disable its escape options.
6. Do not use HEREDOC or NOWDOC syntax. Code scanners cannot check their escaping.
7. Do not use a sanitization function as an escaping function.

### Database, files, and remote requests

1. Prefer WordPress data APIs to direct SQL.
2. Use `$wpdb->prepare()` for each query that contains a variable.
3. Use the `%d`, `%f`, `%s`, and `%i` placeholders without quotation marks.
4. Use `%i` for identifiers only when the minimum WordPress version is 6.2 or later.
5. For an `IN` list, create one placeholder for each value.
6. Use `wp_handle_upload()` for uploads. Do not use `move_uploaded_file()`.
7. Use the `upload_mimes` filter to permit a file type. Never use `ALLOW_UNFILTERED_UPLOADS`.
8. Use the WordPress HTTP API for remote requests. Do not use cURL in plugin-owned code.
9. Use `wp_safe_remote_get()` or `wp_safe_remote_post()` when a user supplies the URL.
10. Use `wp_safe_redirect()` followed by `exit` for redirects.

### Prohibited constructs

1. Do not use `eval()`, `create_function()`, `goto`, backtick shell execution, or `extract()`.
2. Do not use the `@` error control operator.
3. Do not unserialize untrusted data. Store structured data as arrays or JSON.
4. Do not change PHP settings globally with `ini_set()`, `error_reporting()`, or `date_default_timezone_set()`.
5. Do not put credentials in source files.

## Data storage

1. Use core storage first: post types, taxonomies, post meta, term meta, user meta, and options.
2. Add a custom table only with an approved need, such as volume or query patterns.
3. Use a post type key of 20 characters or fewer.
4. Use a taxonomy key of 32 characters or fewer.
5. Register meta with `register_post_meta()` or `register_term_meta()`.
6. Give registered meta a type, `single`, a sanitize callback, and an authorization callback.
7. Add `show_in_rest` and a schema when the block editor or REST clients need the meta.
8. Store plugin settings in one array option when the settings are read together.
9. Set autoload to false for options that most requests do not need.
10. Prefix transient names and keep them to 172 characters or fewer.
11. Do not depend on a transient value being present. Rebuild it when it is missing.
12. Use `wp_cache_get()` and `wp_cache_set()` with a plugin cache group for repeated lookups.
13. Create custom tables with `dbDelta()` and `$wpdb->get_charset_collate()`.
14. Follow the `dbDelta()` statement format exactly. It does not report most format errors.
15. Do not change the schema of WordPress core tables.

## Hooks and extensibility

1. Register hook callbacks as named functions or class methods.
2. Do not pass closures to `add_action()` or `add_filter()`. Other code cannot remove them.
3. Set the accepted argument count when a callback needs more than one argument.
4. Use the default priority of 10. Add a comment for each other priority.
5. Return a value of the received type from each filter callback. Do not echo output from a filter.
6. Validate hook callback parameters inside the callback.
7. Add a filter where site owners need to change plugin data or output.
8. Add an action at plugin lifecycle points that other code needs.
9. Write dynamic hook names with braces inside double quotes, such as `"acme_board_{$event}"`.
10. Do not remove core hooks or hooks from other plugins without approval.

## Admin screens and settings

1. Use `add_menu_page()` and `add_submenu_page()` with the required capability.
2. Use the Settings API for settings screens. `settings_fields()` adds the nonce field.
3. Load admin assets only on plugin screens. Compare the `$hook_suffix` value first.
4. Use core admin classes, such as `wrap`, `button`, `notice`, and `form-table`.
5. Show admin notices only on related screens.
6. Make each admin notice dismissible or clear it automatically. State the action that resolves it.
7. Do not add advertisements to the dashboard.
8. Apply WCAG 2.2 AA to admin screen controls and forms. See the accessibility checklist in [MAINTAINING.md](../MAINTAINING.md).

## Front end, shortcodes, blocks, and assets

### Assets

1. Register and enqueue scripts and styles with WordPress functions only.
2. Do not print `<script>` or `<style>` tags. Use `wp_add_inline_script()` or `wp_add_inline_style()`.
3. Pass data to scripts with `wp_add_inline_script()` and `wp_json_encode()`.
4. Use the plugin version constant as the asset version.
5. Use the `defer` loading strategy for scripts that run after the document loads.
6. Enqueue assets only on pages that use the feature.
7. Declare WordPress script handles, such as `wp-api-fetch`, as dependencies.
8. Do not bundle a library that WordPress includes, such as jQuery.
9. Do not load scripts, styles, fonts, or images from an external server.

### Shortcodes and templates

1. Return a string from a shortcode callback. Do not echo output.
2. Merge shortcode attributes with `shortcode_atts()` and sanitize each attribute.
3. Use `ob_start()` and `ob_get_clean()` when a template file produces shortcode output.
4. Keep PHP template files in `templates/`. Keep data queries and permission checks out of templates.
5. Escape every value in a template.
6. Use the alternative control syntax, such as `if:` and `endif;`, in templates.

### Blocks

1. Describe each block with a `block.json` metadata file.
2. Register each block from its built `block.json` directory with `register_block_type()`.
3. Name each block `plugin-slug/block-name`.
4. Use `get_block_wrapper_attributes()` on the outer element of server-rendered blocks.
5. Read `react.md` for block editor components.

### Styles

1. Prefix each class name with the plugin slug.
2. Do not style unprefixed global elements or core classes on public pages.
3. Keep selector specificity low so that themes can override the styles.
4. Expose colors, sizes, and spacing as prefixed CSS custom properties.

## Internationalization

1. Use the plugin slug as the text domain.
2. Pass the text domain as a literal string. Do not use a variable or constant.
3. Wrap each user-facing string in a translation function.
4. Use `_x()` when a word needs context and `_n()` for plural forms.
5. Use `printf()` or `sprintf()` placeholders for dynamic values. Do not concatenate translated fragments.
6. Use numbered placeholders, such as `%1$s`, when a string has more than one placeholder.
7. Add a `/* translators: */` comment above each string that contains a placeholder.
8. Use `wp_set_script_translations()` for scripts that use `@wordpress/i18n`.
9. Do not call `load_plugin_textdomain()` for a WordPress.org plugin. WordPress loads its translations.
10. For other distribution, call `load_plugin_textdomain()` on the `init` hook.
11. Use `wp_date()` and `number_format_i18n()` for displayed dates and numbers.

```php
printf(
	/* translators: 1: Number of companies. 2: Section name. */
	esc_html( _n( '%1$d company in %2$s', '%1$d companies in %2$s', $count, 'acme-board' ) ),
	absint( $count ),
	esc_html( $section_name )
);
```

## Performance

1. Do not run queries or remote requests on each page load when a cached value can serve the request.
2. Delete or update cached values on the save hooks that change their source data.
3. Bound each `WP_Query`. Do not use `posts_per_page` of `-1` on data that can grow without limit.
4. Set `no_found_rows` to true when the query does not paginate.
5. Request `'fields' => 'ids'` when the code needs only IDs.
6. Load meta and term caches in one query. Do not read meta inside a loop of separate queries.
7. Measure `meta_query` and `tax_query` performance on representative data.
8. Check `wp_next_scheduled()` before you schedule a cron event.
9. Do not schedule heavy work frequently. WordPress cron runs on site traffic.
10. Use REST routes, not `admin-ajax.php`, for frequent public requests.
11. Record query count, time, and memory for affected requests in the performance impact assessment.

## Logging

1. WordPress has no PSR-3 logger. Use `error_log()` for plugin diagnostics.
2. Write diagnostic messages only when `WP_DEBUG` is true.
3. Do not create log files inside the plugin directory. Web servers can expose them.
4. Do not log credentials, nonces, personal data, or full request bodies.
5. Show visitors a safe message. Do not show stack traces, SQL, or file paths.

## Dependencies and build

1. Use Composer for PHP development tools. Commit `composer.json` and `composer.lock`.
2. Keep runtime Composer packages out of the plugin unless a human approves each package.
3. Prefix the namespaces of approved runtime packages with an approved tool. This prevents conflicts with other plugins.
4. Ship `composer.json` when the distributed plugin includes Composer packages.
5. Install production packages with `composer install --no-dev` for a release.
6. Use npm and `@wordpress/scripts` for JavaScript and CSS tooling. Commit `package-lock.json`.
7. Pin the approved `@wordpress/scripts` version in `package.json`.
8. Use `npm ci` to install JavaScript tools in a release build.
9. Make each bundled library GPL-compatible. Record it in the project dependency register.
10. Ship the source of minified or built files, or link to the source in `readme.txt`.
11. Exclude development files from the release package with a `.distignore` file.

Get the maintainer's approval before you add a package. See [MAINTAINING.md](../MAINTAINING.md).

## Identifier naming and code formatting

### Platform and toolchain rules

- Follow the WordPress PHP, JavaScript, CSS, and HTML coding standards for plugin-owned code.
- Use tabs for indentation. Use spaces only for alignment inside a line.
- Put spaces inside the parentheses of control structures and function calls, such as `foo( $bar )`.
- Use braces for all control structures, including single statements.
- Use `elseif`, not `else if`.
- Put constants, literals, and function calls on the left side of `==`, `!=`, `===`, and `!==` comparisons.
- Do not use Yoda order for `<`, `>`, `<=`, and `>=` comparisons.
- Use the long array syntax `array()`. Do not use `[]` for arrays in PHP.
- Use single quotes for PHP strings without interpolation.
- Do not use PHP short open tags or the short ternary operator `?:`.
- Declare the visibility of each property, method, and class constant.
- Put one class, interface, trait, or enum in each file.
- Do not use the `wp_`, `WordPress`, `_`, or `__` prefixes for plugin names.
- Preserve hook names, function signatures, and array keys that WordPress defines.

### Project conventions

Replace `acme-board` and `acme_board` with the approved plugin slug and prefix.
The prefix is the slug with underscores. It must have four characters or more.

| Element | Required form | Example |
| --- | --- | --- |
| Plugin folder, main file, and text domain | Lowercase slug with hyphens | `acme-board/acme-board.php` |
| Root namespace | Capitalized words joined by underscores | `Acme_Board` |
| Class, interface, trait, or enum | Capitalized words joined by underscores; acronyms in capitals | `REST_Companies_Controller` |
| Class file | `class-` and the lowercase class name with hyphens | `class-rest-companies-controller.php` |
| Global function | Prefix, verb, and noun in lowercase with underscores | `acme_board_get_sections()` |
| Method, variable, or parameter | Lowercase with underscores | `$company_id` |
| Boolean value | Name the true condition | `$has_contacts` |
| Global constant | Uppercase prefix and name | `ACME_BOARD_VERSION` |
| Class constant | Uppercase with underscores | `META_SUITE` |
| Action hook | Prefix, noun, and past-tense event | `acme_board_company_saved` |
| Filter hook | Prefix and the filtered value | `acme_board_sort_key` |
| Option | Prefix and name | `acme_board_settings` |
| Private meta key | Underscore, prefix, and name | `_acme_board_suite` |
| Post type and taxonomy | Prefix and singular noun | `acme_board_company` |
| Capability | Prefix and verb | `acme_board_manage` |
| Nonce action and field | Prefix and action; underscore, prefix, and `nonce` | `acme_board_save_settings`, `_acme_board_nonce` |
| REST namespace and route | Slug and version; plural lowercase nouns | `acme-board/v1`, `/companies/(?P<id>\d+)` |
| Shortcode | Prefix in lowercase with underscores | `[acme_board]` |
| Block name | Slug and block name with hyphens | `acme-board/directory` |
| Script or style handle | Slug and purpose with hyphens | `acme-board-admin-grid` |
| Admin page slug | Slug and page name with hyphens | `acme-board-settings` |
| Transient, cache group, or cron hook | Prefix and name | `acme_board_daily_cleanup` |
| Custom table | Database prefix, plugin prefix, and plural noun | `{$wpdb->prefix}acme_board_logs` |
| JavaScript function or variable | `camelCase` | `renderCompanyRow()` |
| JavaScript data object | `camelCase` prefix and purpose | `acmeBoardSettings` |
| CSS class | Slug, component, and part with hyphens | `acme-board-company-row` |
| CSS custom property | Slug and role with hyphens | `--acme-board-stripe` |
| JavaScript, CSS, and template file | Lowercase with hyphens | `admin-grid.js` |

Use these additional naming rules:

1. Shorten the post type or taxonomy key when the prefix makes it longer than the WordPress limit.
2. Record a shortened key in the project setup record so that later sessions reuse it.
3. Use the root namespace for all plugin classes. Load classes with `require_once` or one plugin-owned autoloader.
4. Do not add scalar type declarations to hook callback parameters. Validate each value in the callback.
5. Do not add a return type to a filter callback that can return the received value.
6. Add return types and parameter types to internal methods when the minimum PHP version supports them.
7. Do not add `declare(strict_types=1);` to plugin files.

### Documentation comments

1. Add a file header DocBlock with a summary, `@package`, and `@since` to each PHP file.
2. Add a DocBlock with a summary and `@since` to each class.
3. Add a DocBlock to each function and method with a summary, `@since`, `@param`, and `@return`.
4. Start each summary with a third-person verb, such as `Registers` or `Returns`. End it with a period.
5. Use the plugin version in `@since`, in `x.y.z` format.
6. Align the type, variable, and description columns of `@param` tags with spaces.
7. Document each array key with an indented `@type` line.
8. Put a DocBlock immediately before each `do_action()` and `apply_filters()` call. Do not use `@return` there.
9. For a repeated hook, write a one-line comment that names the file with the full DocBlock.
10. Use `//` for single-line comments. Do not start an inline comment with `/**`.
11. Explain why the code does something. Do not repeat what the code says.
12. Document JavaScript functions with JSDoc.
13. Write comments in short, plain sentences. Use one idea in each sentence and the present tense. Explain why, not what.

```php
/**
 * Returns the published companies in a section, sorted by name.
 *
 * @since 1.0.0
 *
 * @param int   $section_id Section term ID.
 * @param array $args {
 *     Optional. Query arguments.
 *
 *     @type int $limit Maximum number of companies. Default 500.
 * }
 * @return WP_Post[] Published companies. An empty array when the section has none.
 */
function acme_board_get_section_companies( $section_id, $args = array() ) {
	$args = wp_parse_args( $args, array( 'limit' => 500 ) );

	/**
	 * Filters the maximum number of companies in one section query.
	 *
	 * @since 1.0.0
	 *
	 * @param int $limit      Maximum number of companies.
	 * @param int $section_id Section term ID.
	 */
	$limit = (int) apply_filters( 'acme_board_section_limit', $args['limit'], $section_id );

	return get_posts(
		array(
			'post_type'      => 'acme_board_company',
			'posts_per_page' => $limit,
			'orderby'        => 'title',
			'order'          => 'ASC',
			'no_found_rows'  => true,
			'tax_query'      => array(
				array(
					'taxonomy' => 'acme_board_section',
					'terms'    => absint( $section_id ),
				),
			),
		)
	);
}
```

The example shows the format. It does not authorize a specific feature.

### Verification

Install WPCS 3 as a development dependency only after human approval.

```sh
composer config allow-plugins.dealerdirect/phpcodesniffer-composer-installer true
composer require --dev wp-coding-standards/wpcs:"^3.0"
```

Commit this `phpcs.xml.dist` at the plugin root. Replace the slug, prefixes, and minimum version.

```xml
<?xml version="1.0"?>
<ruleset name="Acme Board">
	<description>WordPress Coding Standards for Acme Board.</description>

	<file>.</file>
	<exclude-pattern>/build/*</exclude-pattern>
	<exclude-pattern>/node_modules/*</exclude-pattern>
	<exclude-pattern>/vendor/*</exclude-pattern>

	<arg name="extensions" value="php"/>
	<arg value="ps"/>

	<config name="minimum_wp_version" value="6.5"/>

	<rule ref="WordPress"/>

	<rule ref="WordPress.WP.I18n">
		<properties>
			<property name="text_domain" type="array">
				<element value="acme-board"/>
			</property>
		</properties>
	</rule>

	<rule ref="WordPress.NamingConventions.PrefixAllGlobals">
		<properties>
			<property name="prefixes" type="array">
				<element value="acme_board"/>
				<element value="Acme_Board"/>
			</property>
		</properties>
	</rule>
</ruleset>
```

The `prefixes` property is mandatory. The prefix sniff does not run without it.

Commit this `.editorconfig` at the plugin root.

```ini
root = true

[*]
charset = utf-8
end_of_line = lf
insert_final_newline = true
trim_trailing_whitespace = true
indent_style = tab

[*.{yml,yaml}]
indent_style = space
indent_size = 2

[*.md]
trim_trailing_whitespace = false
```

Add these scripts to `package.json` when `@wordpress/scripts` is approved.
Add a `"build": "wp-scripts build"` script only when a build step is approved.

```json
{
	"scripts": {
		"format": "wp-scripts format",
		"lint:css": "wp-scripts lint-style",
		"lint:js": "wp-scripts lint-js",
		"lint:php": "phpcs",
		"plugin-zip": "wp-scripts plugin-zip"
	}
}
```

Run these checks from the plugin root. Treat each nonzero exit code as a failure.

```sh
vendor/bin/phpcs
npm run lint:js
npm run lint:css
```

In LobbyBoard, PHPCS is installed globally and `@wordpress/scripts` is not used. See [MAINTAINING.md](../MAINTAINING.md) for the checks that this project runs.

Use `vendor/bin/phpcbf` to correct fixable formatting. Review the diff before you commit it.
Do not add `phpcs:ignore` comments without a reason in the same comment and reviewer approval.

**Reference:** https://developer.wordpress.org/coding-standards/wordpress-coding-standards/

## File names and file placement

### Platform and toolchain rules

- Name the main plugin file for the plugin folder and slug.
- Keep `uninstall.php` at the plugin root. WordPress runs it from there.
- Use `readme.txt`, not `readme.md`, for WordPress.org distribution.
- Keep each block's `block.json` file in that block's directory.
- Keep translation files in the directory named by the `Domain Path` header.
- Name PHP class files with the `class-` prefix and hyphens, as WPCS requires.
- `@wordpress/scripts` reads sources from `src/` and writes output to `build/` by default.
- `@wordpress/scripts` reads end-to-end specs from `specs/` by default.

### Project conventions

```text
acme-board/
  acme-board.php          Main file: header, guard, constants, and bootstrap.
  uninstall.php           Data removal when the plugin is deleted.
  readme.txt              WordPress.org readme.
  LICENSE                 Full license text.
  composer.json           PHP development tools and approved runtime packages.
  composer.lock
  package.json            JavaScript and CSS tooling.
  package-lock.json
  phpcs.xml.dist
  .editorconfig
  .distignore             Files to exclude from the release package.
  includes/               PHP classes, one class in each file.
    class-plugin.php      Bootstrap class that registers hooks.
    admin/                Admin screens and settings classes.
    rest/                 REST controller classes.
  templates/              Public PHP view templates.
  assets/                 Directly served CSS, JavaScript, and images.
    css/
    js/
    images/
  languages/              Translation template files.
  tests/
    php/                  PHPUnit tests.
  specs/                  Playwright end-to-end tests.
```

1. Put all PHP classes in `includes/`. Do not add `classes/`, `lib/`, or `src/` PHP roots.
2. Add a feature subdirectory under `includes/` when the feature has three or more class files.
3. Put scripts and styles in `assets/` and serve them without a build step.
4. Do not add a build step, `src/`, or `build/` unless the task or a human requests it.
5. With an approved build step, put sources in `src/` and generated output in `build/`.
6. Do not keep the same file type in both `assets/` and `src/`.
7. Do not commit `build/`, `node_modules/`, or `vendor/` to Git. Generate them for a release.
8. Keep WordPress.org banners, icons, and screenshots in the SVN `assets/` directory, not in the plugin.
9. Do not add `helpers/`, `utils/`, or `common/` directories.

## Testing

### Required test cases

1. Test each protected operation with an allowed role, a denied role, and a logged-out visitor.
2. Test each state-changing request with a missing nonce and an incorrect nonce.
3. Test each REST route with no authentication, a denied capability, and invalid arguments.
4. Test sanitization with malformed, oversized, and unexpected input values.
5. Test that output containing `<script>` text is escaped.
6. Test that deactivation keeps content, settings, and capabilities.
7. Test that uninstall keeps all data when the delete setting is off.
8. Test that uninstall removes all plugin data when the delete setting is on.
9. Test an upgrade from the previous released schema version.
10. Test each multisite behavior when the plugin supports multisite.
11. Run tests with `WP_DEBUG` true. Fail the test on PHP notices, deprecations, and `_doing_it_wrong` notices.

### Test tools

1. Use PHPUnit with the WordPress test library for PHP integration tests.
2. Use `@wordpress/env` or an approved local WordPress site for the test environment.
3. Use Playwright with `@wordpress/e2e-test-utils-playwright` for end-to-end tests.
4. Run end-to-end tests with `wp-scripts test-playwright`.
5. Run JavaScript unit tests with `wp-scripts test-unit-js`.
6. Run Plugin Check before each release: `wp plugin check acme-board`.
7. Test the public output with a default WordPress theme and one approved third-party theme.
8. Record commands, exit codes, test counts, WordPress versions, PHP versions, and the tested commit.

**NOT VERIFIED:** Exact `@wordpress/env` commands depend on the installed package version.
Record the verified commands in the project setup record before use.

## WordPress.org distribution

Apply this section only when the plugin is distributed through WordPress.org.

1. License all code, data, and images under GPLv2 or later, or a GPL-compatible license.
2. Declare the same license in the plugin header and `readme.txt`.
3. Keep all code human-readable. Do not obfuscate code.
4. Do not lock features behind payment, time limits, or quotas inside the plugin.
5. Do not contact external servers without explicit opt-in consent from the user.
6. Document each external service in `readme.txt`, with links to its terms and privacy policy.
7. Do not load executable code from servers other than WordPress.org.
8. Do not add credit links to public pages unless the user turns them on.
9. Do not add update checks for your own server.
10. Use five tags or fewer in `readme.txt`.
11. Increase the `Version` header for each release.
12. Make the `readme.txt` stable tag match the `Version` header.
13. Validate `readme.txt` with the WordPress.org readme validator.
14. Commit only release-ready code to the WordPress.org SVN repository.
15. Do not start the slug with another product's trademark.
16. Choose the plugin name with care. WordPress.org creates the slug from it and cannot change the slug after approval.

## Review checklist

- Does each privileged operation check a capability on the server?
- Does each state-changing request verify a nonce?
- Does each REST route have a `permission_callback`?
- Is each input value unslashed, sanitized, and validated?
- Is each output value escaped at output time for its context?
- Does each SQL statement with a variable use `$wpdb->prepare()`?
- Does each global name use the plugin prefix?
- Do assets load only where the feature needs them?
- Are all user-facing strings translatable with the literal text domain?
- Do deactivation and uninstall keep all data unless the site owner turned on the delete setting?
- Are hook callback parameters untyped and validated inside the callback?
- Do plugin files omit `declare(strict_types=1);`?
- Does the change avoid a build step that the task did not request?
- Do source comments follow the ASD-STE100-inspired comment rules?
- Do WPCS, the JavaScript and CSS linters, and Plugin Check pass?

## Function size

Keep each function to one responsibility. Review a function longer than 60 lines.
Split a function longer than 120 lines, unless the maintainer approves an exception.

## Documentation and review

1. Update `readme.txt` when behavior, requirements, or external services change.
2. Add a changelog entry to `readme.txt` for each release.
3. Document each public hook, shortcode attribute, and REST route for site developers.
4. Record review evidence, known limits, and the tested WordPress and PHP versions.
5. Request an independent review of capability checks, nonce checks, escaping, and prepared queries.

## Approved project deviations

Approved by the maintainer, Joe Lippeatt, during the 0.1.x development.

| Rule | LobbyBoard choice | Reason |
| --- | --- | --- |
| Root namespace in `Capitalized_Words` form | `LobbyBoard\` | The approved specification names this namespace. |
| Minimum PHP version | PHP 8.0 | The specification targets PHP 8.0. WordPress 6.5 supports it. |
| Shortcode output | The shortcode replaces line breaks in its HTML with spaces | Divi and other builders run `wpautop()` after shortcodes and add empty paragraphs. |
| Low selector specificity in front-end CSS | List resets and link color use `!important`, scoped to LobbyBoard classes | Some themes set list padding with `!important` or color links with ID selectors. |
| Phone values stored as entered | Phones are stored as digits, with the extension separate | The maintainer chose consistent storage. Display follows the Phone display setting. |
| Tests with PHPUnit and Playwright | Not set up | The maintainer chose source checks and manual testing on a staging site. |

## Sources

Sources were checked on 2026-12-01.

- [WordPress PHP coding standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/php/)
- [WordPress JavaScript coding standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/javascript/)
- [WordPress CSS coding standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/css/)
- [WordPress PHP documentation standards](https://developer.wordpress.org/coding-standards/inline-documentation-standards/php/)
- [WordPress Coding Standards for PHP_CodeSniffer](https://github.com/WordPress/WordPress-Coding-Standards)
- [WPCS customizable sniff properties](https://github.com/WordPress/WordPress-Coding-Standards/wiki/Customizable-sniff-properties)
- [Plugin header requirements](https://developer.wordpress.org/plugins/plugin-basics/header-requirements/)
- [Plugin review common issues](https://developer.wordpress.org/plugins/wordpress-org/common-issues/)
- [Detailed plugin guidelines](https://developer.wordpress.org/plugins/wordpress-org/detailed-plugin-guidelines/)
- [Adding custom REST endpoints](https://developer.wordpress.org/rest-api/extending-the-rest-api/adding-custom-endpoints/)
- [wp_register_script() reference](https://developer.wordpress.org/reference/functions/wp_register_script/)
- [@wordpress/scripts package](https://developer.wordpress.org/block-editor/reference-guides/packages/packages-scripts/)
- [Plugin Check](https://github.com/WordPress/plugin-check)
- [Internationalization improvements in WordPress 6.7](https://make.wordpress.org/core/2024/10/21/i18n-improvements-6-7/)
- [WordPress 7.0 server compatibility](https://make.wordpress.org/hosting/handbook/compatibility/version/7-0/)
