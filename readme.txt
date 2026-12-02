=== LobbyBoard ===
Contributors: ext237
Tags: directory, tenant directory, office building, business directory, listings
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 8.0
Stable tag: 0.1.12
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A searchable, mobile-friendly tenant directory for office buildings, medical plazas, co-working spaces, and other multi-tenant properties.

== Description ==

LobbyBoard shows a categorized tenant directory on any page. Editors manage every company on one spreadsheet-style screen. Visitors get a clean list that they can search, and that works on phones.

* **One screen for all companies.** Edit names, suites, sections, and contacts in place. Each change saves when you leave the field.
* **Sections are automatic.** Put the `[lobbyboard]` shortcode on a page once. New sections show without page edits. Empty sections are hidden.
* **One company, many sections.** Enter a company once and show it in each section where it belongs.
* **Alphabetical order.** Sections and companies sort by name.
* **Live search.** Visitors can search by company, contact name, or section. The search does not reload the page.
* **Phone and email links.** Phone numbers become tel: links, with international numbers supported. Email addresses become mailto: links.
* **Mobile layout.** Contacts fold behind a "More" button on small screens.
* **Access for any role.** Let Contributors or other roles manage the directory without giving them other publishing rights.
* **Import.** Move existing data from TablePress tables or a CSV file. A preview shows the result before anything changes.

LobbyBoard makes no external requests and loads no files from other servers.

= Shortcode =

`[lobbyboard]` shows all sections.

Optional attributes:

* `filter="yes"` or `filter="no"` shows or hides the search box. The default comes from Settings.
* `sections="slug-a,slug-b"` shows only these sections. Find each slug on the LobbyBoard > Sections screen.

= For developers =

Filters:

* `lobbyboard_format_phone( $display, $phone, $ext, $mode )` changes the displayed phone text.
* `lobbyboard_sort_key( $key, $name, $context )` changes the sort key of a section or company name. `$context` is `section` or `company`.
* `lobbyboard_default_roles( $roles )` changes the roles that get access on a new install. Default: administrator and editor.
* `lobbyboard_enable_tablepress_import( $enabled )` shows the TablePress import on the Import screen. Default: false. Example: `add_filter( 'lobbyboard_enable_tablepress_import', '__return_true' );`

The directory markup uses stable class names: `lobbyboard`, `lobbyboard-filter`, `lobbyboard-filter-label`, `lobbyboard-filter-input`, `lobbyboard-filter-status`, `lobbyboard-section`, `lobbyboard-section-title`, `lobbyboard-section-desc`, `lobbyboard-company-list`, `lobbyboard-company`, `lobbyboard-company-row`, `lobbyboard-company-name`, `lobbyboard-company-link`, `lobbyboard-suite`, `lobbyboard-toggle`, `lobbyboard-contact-list`, `lobbyboard-contact-row`, `lobbyboard-contact-name`, `lobbyboard-contact-phone`, `lobbyboard-phone`, `lobbyboard-contact-email`, `lobbyboard-email`, and `lobbyboard-no-results`.

Change colors, spacing, and column widths with CSS custom properties on `.lobbyboard`, such as `--lobbyboard-link-color`, `--lobbyboard-border`, `--lobbyboard-stripe`, `--lobbyboard-tag-bg`, `--lobbyboard-tag-color`, `--lobbyboard-radius`, `--lobbyboard-muted-opacity`, `--lobbyboard-company-columns`, and `--lobbyboard-contact-columns`.

The Companies screen uses the REST routes `lobbyboard/v1/companies` and `lobbyboard/v1/sections`. Only users with the `lobbyboard_manage` capability can use them. The core `wp/v2` routes for companies and sections are also limited to those users.

== Installation ==

1. Upload the `lobbyboard` folder to `/wp-content/plugins/`, or install the plugin from the Plugins screen.
2. Activate the plugin.
3. Go to LobbyBoard > Companies and add companies, or use LobbyBoard > Import.
4. Add the `[lobbyboard]` shortcode to a page.

== Frequently Asked Questions ==

= How do I let Contributors edit the directory? =

Go to LobbyBoard > Settings. Under "Who can manage the directory", select Contributor and save. Contributors can then add, edit, and delete companies and sections. They get no other new permissions. Only administrators can open the Settings screen.

= How do I migrate from TablePress? =

Turn on the TablePress import first. Add `add_filter( 'lobbyboard_enable_tablepress_import', '__return_true' );` to your theme's functions.php file or a small plugin. Then go to LobbyBoard > Import as an administrator. The screen lists your TablePress tables, even when TablePress is inactive. Other directory managers can import CSV files, but cannot see TablePress tables, because those tables can hold other site data. Select the tables to import. Each table becomes one section. Check the column for each field, then check the preview. Select "Run import". Your TablePress tables do not change. Replace the TablePress shortcodes on your directory page with `[lobbyboard]`.

= Why does a company not show in the directory? =

A company shows only when it has at least one section. Check the Sections column on the Companies screen.

= Can I hide a company or a section without deleting it? =

Edit the company and clear "Show in the directory". A section with no visible companies is hidden automatically. To hide a section that has companies, use the `sections` shortcode attribute to list only the sections that you want to show.

= What happens to my data if I deactivate or delete the plugin? =

LobbyBoard keeps all data when you deactivate or delete it. To delete all data when you delete the plugin, first select "Delete all LobbyBoard data when the plugin is deleted" in Settings.

== Screenshots ==

1. The directory on a page, with the search box.
2. The directory on a phone, with contacts folded.
3. The Companies screen.
4. The Import preview.
5. The Settings screen.

== Changelog ==

= 0.1.12 =
* Suite tags use a dark background with white text. New custom property: --lobbyboard-tag-color.

= 0.1.11 =
* The TablePress import is hidden by default. Turn it on with the lobbyboard_enable_tablepress_import filter. The CSV import is unchanged.

= 0.1.10 =
* The shortcode output has no line breaks, so themes and page builders that format content after shortcodes no longer add empty paragraphs.

= 0.1.9 =
* Tested up to WordPress 7.1.
* Plugin Check: remove a redundant query argument in the uninstall routine.

= 0.1.8 =
* Code passes the WordPress Coding Standards (WPCS 3.4.1) and PHP 8.0 compatibility checks with no errors or warnings.

= 0.1.7 =
* Security: only administrators, or users who can list TablePress tables, can see and import TablePress tables.
* The Companies screen checks the website format and keeps http addresses unchanged.
* A word such as "box" at the end of a phone number is no longer read as an extension.

= 0.1.6 =
* "Show in the directory" option for each company. Hidden companies do not show, and a section with only hidden companies does not show.
* The TablePress import reads hidden rows. A new company whose rows are all hidden is imported as hidden.

= 0.1.5 =
* The directory now resists theme list styles that use !important, such as list padding.
* Phone and email links use the text color with an underline, for readable contrast. Set --lobbyboard-link-color to change it.

= 0.1.4 =
* Directory design: sections in bordered panels, suite tags, tighter spacing, full-color links, and a search icon. Theme list bullets no longer show.

= 0.1.3 =
* Companies screen: a clear list of companies with an Edit button. Edit opens one company as a labeled form with Save changes and Cancel.
* Phones show formatted on the Companies screen. Saved phones are stored as digits.

= 0.1.2 =
* The website belongs to the company. The company name links to it. Existing contact websites move to their company.
* Contacts sort by last name. The move up and move down buttons are removed.

= 0.1.1 =
* Companies screen: contacts always show, section Select and Add new buttons, trash icon for delete.
* Import: tables without header rows, stacked cells, multiple suites, website links, phone cleanup.

= 0.1.0 =
* First release candidate.
