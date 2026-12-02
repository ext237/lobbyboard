![LobbyBoard: a tenant directory for WordPress](.github/images/lobbyboard-header.png)

# LobbyBoard: Tenant Directory Plugin for WordPress

**LobbyBoard** is a free WordPress plugin for a searchable, mobile-friendly **tenant directory**. Use it on the website of an office building, medical plaza, professional center, co-working space, or any other multi-tenant property. It replaces the printed **lobby directory**, the static **building directory** table, and the spreadsheet of tenant contacts with one directory that editors manage from the WordPress admin.

A client was struggling to maintain the tenant directory on their office building website. I created LobbyBoard so that they can add and update tenants directly from the WordPress admin, without a developer.

Built by Joe Lippeatt of [24Moves.com](https://24moves.com).

---

## Contents

- [What it does](#what-it-does)
- [Screenshots](#screenshots)
- [Who it is for](#who-it-is-for)
- [Requirements](#requirements)
- [Installation](#installation)
- [Quick start](#quick-start)
- [Managing the directory](#managing-the-directory)
- [Settings](#settings)
- [Importing tenants from a CSV file](#importing-tenants-from-a-csv-file)
- [Migrating from TablePress](#migrating-from-tablepress)
- [Shortcode reference](#shortcode-reference)
- [Customizing the look](#customizing-the-look)
- [For developers](#for-developers)
- [Security and privacy](#security-and-privacy)
- [Frequently asked questions](#frequently-asked-questions)
- [Development](#development)
- [License](#license)

## What it does

LobbyBoard turns a list of tenants into a clean **office directory** on any WordPress page.

- **One shortcode.** Put `[lobbyboard]` on a page. New sections and companies show automatically. You never edit the page again.
- **Sections.** Group tenants by type, such as Attorneys, Insurance, or Healthcare. Sections and companies sort alphabetically.
- **One company, many sections.** Enter a company once. Show it in each section where it belongs.
- **Contacts.** Each company can list several people, with phone, extension, and email. Contacts sort by last name.
- **Live search.** Visitors find a tenant by company, person, or category. The list filters as they type, without a page reload.
- **Click to call and email.** Phone numbers become `tel:` links. Email addresses become `mailto:` links. The company name can link to its website.
- **Mobile layout.** On a phone, contact details fold behind a "More" button.
- **Suite numbers.** Each company shows its suite, such as "Suite 200-B" or, for a company with several suites, "Suite 306 C&D, 306-F".
- **Hide without deleting.** Hide a company that is moving out. A section with no visible companies hides itself.
- **Access for any role.** Let Contributors or other roles maintain the **tenant list** without giving them other publishing rights.
- **CSV import.** Load an existing **tenant roster** from a spreadsheet. A preview shows the result before anything changes.
- **TablePress migration.** Move an old TablePress directory into LobbyBoard. The TablePress import is off by default.

LobbyBoard makes no external requests, loads nothing from other servers, and adds no tracking.

## Screenshots

**The directory on a page, as visitors see it:**

![LobbyBoard tenant directory on a WordPress page, with sections, suite tags, and phone and email links](.github/images/display-example.png)

**Editing a company in the WordPress admin:**

![LobbyBoard company editor with name, suite, website, sections, and contacts](.github/images/edit-example.png)

## Who it is for

- Office buildings and business centers that need a **building tenant directory** on their website
- Property managers who want a **digital lobby directory** that front-desk staff can update
- Medical plazas and professional buildings that need a **suite directory** or **practitioner directory**
- Co-working spaces and incubators that list **members and companies**
- Any WordPress site with a **business directory** of companies, contacts, and locations

## Requirements

- WordPress 6.5 or later. Tested up to WordPress 7.1.
- PHP 8.0 or later.
- No other plugins. LobbyBoard uses only WordPress itself.

## Installation

### From a release ZIP (recommended)

1. Download `lobbyboard-x.y.z.zip` from the [Releases](https://github.com/ext237/lobbyboard/releases) page.
2. In WordPress, go to **Plugins → Add New Plugin → Upload Plugin**.
3. Choose the ZIP file and select **Install Now**.
4. Select **Activate**.

To update, upload the new ZIP the same way and select **Replace current with uploaded**. Your data stays.

### From this repository

Clone the repository into your plugins folder, with the folder name `lobbyboard`:

```sh
cd wp-content/plugins
git clone https://github.com/ext237/lobbyboard.git lobbyboard
```

Then activate **LobbyBoard** on the Plugins screen. The repository also contains development files. A release ZIP contains only the plugin.

## Quick start

1. **Add a section.** Go to **LobbyBoard → Sections**. Enter a name, such as "Insurance", and select **Add Section**.
2. **Add a company.** Go to **LobbyBoard → Companies** and select **Add company**.
   - Enter the company name and suite.
   - Under **Sections**, select **Select sections** to choose an existing section, or **Add new section** to create one.
   - Under **Contacts**, select **Add contact** for each person. Enter the name, phone, extension, and email.
   - Select **Save changes**.
3. **Show the directory.** Create or edit a page, add the shortcode `[lobbyboard]`, and publish the page.

The Companies screen shows the shortcode with a **Copy** button.

## Managing the directory

### Companies

The **LobbyBoard → Companies** screen lists every company as a card, with its suite, sections, and contacts. Use the search box and the section list above the cards to find a company.

Select **Edit** to open a company. One company is open at a time.

| Field | Notes |
| --- | --- |
| Company name | Required. |
| Suite | Optional. For example: `200`, `300-B`, or `306 C&D, 306-F`. |
| Website | Optional. For example: `example.com`. The company name in the directory links to it. |
| Show in the directory | Clear this box to hide the company without deleting it. |
| Sections | A company shows in each of its sections. A company with no section does not show in the directory. |
| Contacts | Name, phone, extension, and email. Each field is optional. Contacts sort by last name. Credentials such as "LPC" or "M.A." do not affect the order. |

Select **Save changes** to keep your changes, or **Cancel** to discard them. **Delete company** moves the company to the Trash.

### Phone numbers

Type phone numbers in any format, such as `361.555.1234`, `(361) 555-1234 x12`, or `+44 20 7946 0958`. LobbyBoard stores the digits and moves an extension such as "x12" or "ext. 12" to the Ext. field. The directory shows each number in the format from Settings.

### Sections

Use **LobbyBoard → Sections** to rename, describe, or delete a section. The section description shows under its heading in the directory.

- A section with no visible companies does not show. You do not need to delete an empty section.
- If you delete a section, the companies stay. They lose only that section.
- The **Slug** column gives the name to use in the `sections` shortcode attribute.

## Settings

Go to **LobbyBoard → Settings**. Only administrators can open this screen.

| Setting | What it does |
| --- | --- |
| Who can manage the directory | Select the roles that can add, edit, and delete companies and sections. Administrators always have access. Editors have access by default. Select **Contributor** to let contributors keep the tenant directory up to date. They get no other new permissions. |
| Phone display | **North American format**, such as (361) 555-1234, or **As entered**. Numbers that do not have 10 digits always show as entered. |
| Default country calling code | Added to phone links for numbers that do not start with `+`. Use `1` for the United States and Canada. |
| Search box | Shows the search box above the directory. The shortcode can override it on one page. |
| Delete all LobbyBoard data when the plugin is deleted | Off by default. If off, deactivating or deleting the plugin keeps all data. |

## Importing tenants from a CSV file

Use **LobbyBoard → Import** to load a tenant list from a spreadsheet. Save the spreadsheet as CSV with these columns, one row for each contact:

| section | company | suite | contact | phone | ext | email |
| --- | --- | --- | --- | --- | --- | --- |
| Accounting | Example Accounting LLC | 110 | Janice Cook | (361) 555-1234 | | janice@example.com |
| Accounting | Example Accounting LLC | 110 | Main office | (361) 555-1200 | 12 | |
| Legal | Sample Law Group | 200B | Sam Lee | +44 20 7946 0958 | | sam@example.com |

The Import screen has a **Download a sample CSV file** link.

1. Upload the CSV file (2 MB maximum).
2. Check the field for each column.
3. Check the preview. It lists the new and existing sections and companies, the merged rows, and any problems, such as an email address that is not valid.
4. Select **Run import**.

The import:

- merges rows for the same company into one company with several contacts,
- puts a company that appears in several sections into each section,
- never creates duplicates, so you can run the same file again,
- adds only new contacts and sections to existing companies.

## Migrating from TablePress

LobbyBoard can import directory tables from TablePress, even when TablePress is inactive. The TablePress import is off by default. To turn it on, add this line to your theme's `functions.php` file or to a small plugin:

```php
add_filter( 'lobbyboard_enable_tablepress_import', '__return_true' );
```

Then, as an administrator, go to **LobbyBoard → Import** and select the tables to import. Each table becomes one section.

The TablePress import also handles:

- **Header rows.** A first row such as "Company, Contact, Phone" is detected and skipped.
- **Stacked cells.** Several names, phones, or emails in one cell, one per line, become separate contacts, paired in order. If several names share one phone, each contact gets it.
- **Hidden rows.** A company whose rows are all hidden in TablePress is imported as hidden.
- **Website addresses.** A domain such as `example.com` in the email column becomes the company website.

Your TablePress tables do not change. After the import, replace the TablePress shortcodes on your directory page with `[lobbyboard]`.

## Shortcode reference

```
[lobbyboard]
```

| Attribute | Values | Default |
| --- | --- | --- |
| `filter` | `yes` or `no`. Shows or hides the search box. | The Settings value |
| `sections` | Section slugs, separated by commas. Shows only these sections. | All sections |

Examples:

```
[lobbyboard filter="no"]
[lobbyboard sections="attorneys-at-law,cpa"]
```

You can put more than one directory on a page.

## Customizing the look

LobbyBoard uses your theme's fonts, text color, and heading styles. It works with block themes, classic themes, and page builders such as Divi.

Change colors, spacing, and column widths with CSS custom properties. For example, in **Appearance → Customize → Additional CSS**:

```css
.lobbyboard {
	--lobbyboard-tag-bg: #1f3a5f;      /* Suite tag background */
	--lobbyboard-tag-color: #fff;      /* Suite tag text */
	--lobbyboard-link-color: #1f3a5f;  /* Phone and email links */
	--lobbyboard-stripe: #f5f7fa;      /* Alternate company background */
	--lobbyboard-radius: 4px;          /* Panel corners */
}
```

| Property | Controls |
| --- | --- |
| `--lobbyboard-border` | Panel and divider lines |
| `--lobbyboard-stripe` | Background of every second company |
| `--lobbyboard-tag-bg`, `--lobbyboard-tag-color` | Suite tag |
| `--lobbyboard-link-color` | Phone and email links. Default: the text color |
| `--lobbyboard-muted-opacity` | Contact names and section descriptions |
| `--lobbyboard-radius` | Rounded corners |
| `--lobbyboard-company-padding`, `--lobbyboard-contact-indent` | Spacing |
| `--lobbyboard-company-size`, `--lobbyboard-contact-size` | Text sizes |
| `--lobbyboard-section-gap` | Space between sections |
| `--lobbyboard-company-columns`, `--lobbyboard-contact-columns` | Column widths. The same columns apply in every section, so the directory lines up. |

Every part of the directory has its own class, such as `lobbyboard-section`, `lobbyboard-company`, `lobbyboard-company-name`, `lobbyboard-suite`, `lobbyboard-contact-row`, `lobbyboard-phone`, and `lobbyboard-email`. See `readme.txt` for the full list.

## For developers

### Filters

| Filter | Use |
| --- | --- |
| `lobbyboard_format_phone( $display, $phone, $ext, $mode )` | Change the displayed phone text. |
| `lobbyboard_sort_key( $key, $name, $context )` | Change how a section, company, or contact name sorts. `$context` is `section`, `company`, or `contact`. For example, ignore a leading "The". |
| `lobbyboard_default_roles( $roles )` | Roles that get access on a new install. Default: administrator and editor. |
| `lobbyboard_enable_tablepress_import( $enabled )` | Show the TablePress import. Default: false. |

Example: sort "The Example Company" under E.

```php
add_filter( 'lobbyboard_sort_key', function ( $key ) {
	return preg_replace( '/^the /', '', $key );
} );
```

### Data

- Companies are the `lobbyboard_company` post type. They are not public and have no single pages.
- Sections are the `lobbyboard_section` taxonomy.
- Company meta: `_lobbyboard_suite`, `_lobbyboard_website`, and `_lobbyboard_contacts` (an ordered array of name, phone, phone_ext, and email).
- The capability `lobbyboard_manage` controls all directory management.
- A hidden company is a draft. The directory shows only published companies.

### REST API

The Companies screen uses the `lobbyboard/v1` routes: `GET` and `POST /companies`, `PUT` and `DELETE /companies/{id}`, and `GET` and `POST /sections`. Every route requires the `lobbyboard_manage` capability.

## Security and privacy

- Only users with the `lobbyboard_manage` capability can read or change directory data through the REST API, including the core `wp/v2` routes.
- Every change checks the capability and a nonce.
- The TablePress import needs administrator rights or the TablePress list capability, because TablePress can hold other site data.
- All input is sanitized and all output is escaped.
- The plugin sends no data anywhere and loads no external files.

The directory shows the names, phone numbers, and email addresses that you enter on a public page. Publish only contact details that your tenants agree to show.

## Frequently asked questions

**Is this a TablePress alternative for a directory?**
Yes. TablePress is a general table plugin. LobbyBoard is made for a tenant directory: one company in several sections, contacts, search, mobile layout, and editing without a developer.

**Can I use it for something other than an office building?**
Yes. It works for any categorized list of organizations with contacts and locations, such as a medical plaza, shopping center, school, association, or co-working space.

**Why does a company not show in the directory?**
The company has no section, or "Show in the directory" is cleared. Check its card on the Companies screen.

**Does it work with my theme?**
LobbyBoard uses your theme's fonts and colors, and resets theme list styles inside the directory. It was tested with a Divi child theme.

**What happens to my data if I deactivate or delete the plugin?**
LobbyBoard keeps all data. To delete everything when you delete the plugin, first select "Delete all LobbyBoard data when the plugin is deleted" in Settings.

**Is there a Gutenberg block?**
Not yet. Use the shortcode in a Shortcode block.

## Development

The plugin uses plain PHP, JavaScript, and CSS with no build step and no third-party runtime libraries.

```text
lobbyboard.php        Main plugin file
uninstall.php         Optional data removal
includes/             PHP classes (admin screens, import, REST, data)
templates/            Directory template
assets/css, assets/js Styles and scripts
readme.txt            WordPress.org readme
docs/                 Specification, coding guide, manual tests
bin/build-zip.sh      Release ZIP build script
```

Code checks:

```sh
# WordPress Coding Standards and PHP 8.0 compatibility
composer global require --dev wp-coding-standards/wpcs:"^3.0" phpcompatibility/phpcompatibility-wp:"*"
~/.composer/vendor/bin/phpcs

# Build the release ZIP from the last commit
bin/build-zip.sh
```

The project passes WPCS 3 and the WordPress Plugin Check with no errors. See [MAINTAINING.md](MAINTAINING.md) for the coding rules, checklists, and release steps. Contributions are welcome. Open an issue or a pull request.

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).

---

*Keywords: WordPress tenant directory plugin, lobby directory, building directory, office building directory, tenant list, suite directory, business directory, directory board, digital lobby board, property management, commercial real estate, medical office directory, co-working member directory, TablePress alternative.*
