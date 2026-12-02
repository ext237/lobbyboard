# LobbyBoard — Plugin Spec

**LobbyBoard – Tenant Directory for Office Buildings**

A WordPress plugin for a categorized tenant directory: an office building, medical plaza, co-working space, or any multi-tenant property. Editors manage it from one admin screen, and visitors get a clean, mobile-friendly, searchable list.

It will be released publicly on WordPress.org. The first real-world deployment replaces a TablePress-based directory at https://heritagemark.com/directory/. Use that page as the reference for the current content and problems, but **nothing in the plugin is specific to that site.**

- Plugin name: **LobbyBoard**
- Slug / folder / text domain: `lobbyboard`
- PHP prefix (functions, options, meta, hooks, constants, capability): `lobbyboard_`
- PHP namespace (if classes are namespaced): `LobbyBoard\`
- CSS/JS prefix: `lobbyboard-`
- Targets: current WordPress 6.x, PHP 8.0+
- License: GPLv2 or later

---

## 1. Problems this solves (vs. TablePress)

- With TablePress each section is a separate table. Only a developer can create one, and they must also add its shortcode to the page by hand.
- Lower-level editors, like Contributors, can't create sections.
- Sections and companies aren't sorted alphabetically.
- Each table sizes its columns independently, so widths are inconsistent across the page.
- The output is a static `<table>` that looks bad on phones.
- Editors have to find the right table to edit and switch between tables to update several entries.
- Phone numbers and emails aren't links.
- There's no search or filter.
- A company listed under two sections has to be entered twice.
- An empty section's heading still shows, so it has to be deleted to hide it.

---

## 2. Data model

### Sections → custom taxonomy `lobbyboard_section`
- Non-hierarchical. Uses the term's built-in **name** and **description**.
- `show_ui` true, shown under the plugin's own admin menu (not under Posts).
- `show_in_rest` true.
- Capabilities mapped to `lobbyboard_manage` (see §3).

### Companies → custom post type `lobbyboard_company`
- `public` false and `publicly_queryable` false, so no single-company pages. `show_ui` true, `show_in_rest` true.
- Company name is the `post_title`.
- Assigned to **one or more** `lobbyboard_section` terms (many-to-many). A company is stored once, no matter how many sections it appears in.
- Meta:
  - `_lobbyboard_suite` (string, e.g. "110", "200B")
  - `_lobbyboard_contacts` (array of contact objects, see below)

### Contacts → repeatable rows inside each company (parent → children)
Stored as an ordered array in `_lobbyboard_contacts`. Register the meta with a schema so it's exposed through REST:

```json
[
  { "name": "Janice Cook", "phone": "(361) 555-1234", "phone_ext": "", "email": "janice@example.com" },
  { "name": "",            "phone": "+44 20 7946 0958", "phone_ext": "12", "email": "" }
]
```

- A company may have **zero or more** contacts. Display them in the stored order; editors can reorder.
- Every field is optional. A contact with no name but with a phone or email is valid, for example a main office line.
- **Email:** sanitize with `sanitize_email()` and validate with `is_email()`. The admin UI should flag invalid emails, not drop them silently.
- **Phone:** see §2a.
- If you find a strong reason to store contacts as child posts or in a custom table instead, explain the trade-off before switching. The default is the meta array.

> There's no street-address field. Every tenant is at the same building address.

### 2a. Phone numbers (international-safe)
- **Store the phone exactly as the editor typed it**, trimmed and sanitized as text. Never discard what they entered.
- **Link:** build the `tel:` URI from the stored value:
  - If it starts with `+`, keep the `+` and the digits.
  - Otherwise, strip it to digits and add the **default country calling code** from Settings, if one is set (default `1`).
  - Append `,{ext}` when there's an extension.
- **Display** depends on the Settings → Phone display option:
  - **As entered** (default for new installs): show the stored value.
  - **North American format**: when the number has 10 digits (or 11 starting with 1), show `(361) 555-1234`. Otherwise fall back to the value as entered.
  - Append ` x12` when there's an extension.
- Provide a filter hook `lobbyboard_format_phone` so developers can add their own formatting.

---

## 3. Permissions

- Custom capability: **`lobbyboard_manage`**. It controls managing companies and creating, editing and deleting sections.
- The CPT uses a custom `capability_type` with `map_meta_cap`, so every company capability maps to `lobbyboard_manage`.
- The taxonomy's `manage_terms`, `edit_terms`, `delete_terms` and `assign_terms` all map to `lobbyboard_manage`.
- On activation, grant `lobbyboard_manage` to **administrator** and **editor**.
- **Settings → Who can manage the directory:** a checkbox per role, with Administrator always checked and locked. Saving adds or removes the capability on each role. This is how a site owner gives **Contributors** access. (The Heritage Mark site will enable Contributor.)
- Wrap the default role list in a filter (`lobbyboard_default_roles`). Remove the capability from every role only when uninstall deletes all data (§8).
- A role granted access must be able to create, edit, publish and delete companies and sections **without** gaining publish rights anywhere else on the site. Test this with a real Contributor account.
- Every REST endpoint and admin action checks `current_user_can( 'lobbyboard_manage' )` and verifies a nonce.

---

## 4. Admin UI

Add one top-level menu, **LobbyBoard**, using a dashicon such as `dashicons-building`, with these submenus:

### 4a. Companies (main screen) — spreadsheet-style grid
A custom admin page (not the default post list) where **every company is editable on one screen**, similar to TablePress or Excel:

- One row per company with columns: **Company name · Suite · Sections · Contacts · Actions**.
- Edit cells inline: click or Tab into a cell, type, and the change saves on blur or Enter. Show a clear saving / saved / error state for each row.
- **Sections** cell: a multi-select with search, shown as chips. It can **create a new section on the fly** by typing a name that doesn't exist yet.
- **Contacts:** a row shows a contact count with an expand toggle. Expanding it shows contact sub-rows (Name · Phone · Ext · Email) that are inline-editable, plus "Add contact", remove and reorder (up/down buttons are enough; drag is optional).
- "**Add company**" button adds a blank row at the top with the cursor in it.
- Delete company with a confirmation step (moves it to Trash).
- A search box and a section dropdown above the grid filter the rows on the client side.
- Rows are sorted alphabetically by company name.
- Keyboard: Tab / Shift+Tab move between cells, Enter saves, Esc cancels the current cell edit.
- Tech: plain JavaScript plus `wp.apiFetch`, and only libraries bundled with WordPress core. **No build step** and no third-party grid library unless you justify it first.
- It should handle a few hundred companies without pagination.

### 4b. Sections
- Use the standard taxonomy screen for `lobbyboard_section` (name, description, count), placed under the LobbyBoard menu. It's enough as long as granted roles can use it. Add a column showing how many companies each section has. Note that empty sections are hidden on the front end automatically and don't need to be deleted.
- If the standard screen gets in the way, build a simple grid like 4a: name, description and company count, all inline-editable.

### 4c. Import — see §7

### 4d. Settings
- Who can manage the directory: role checkboxes (§3)
- Phone display: As entered / North American format (§2a)
- Default country calling code for `tel:` links (default `1`)
- Show search box by default (yes/no)
- Delete all LobbyBoard data on uninstall (default **off**). WordPress doesn't prompt when a plugin is deleted, so this setting is the only way to opt in.

### 4e. Usage note
At the top of the Companies screen, show the shortcode `[lobbyboard]` with a copy button.

---

## 5. Front end

### Shortcode: `[lobbyboard]`
Placed once on the directory page. It outputs **all** sections automatically, so new sections appear without editing the page.

Attributes (all optional):
- `filter="yes|no"`: show the search box (default from Settings)
- `sections="slug-a,slug-b"`: limit output to these sections (default: all)

### Rules
- **Sections** are sorted alphabetically by name, case-insensitive and locale-aware where possible.
- **Companies** within each section are sorted alphabetically, case-insensitive.
- Provide a filter hook `lobbyboard_sort_key` so the sort key can be changed, for example to ignore a leading "The".
- **Sections with no published companies are not output.**
- Section description renders under the heading when it isn't empty.
- Phones become `tel:` links (§2a) and emails become `mailto:` links.
- Load CSS and JS only on pages where the shortcode is used.
- Escape all output properly.

### Markup (semantic, with stable class names for styling)
Roughly:

```html
<div class="lobbyboard">
  <div class="lobbyboard-filter">
    <label for="lobbyboard-filter-input" class="lobbyboard-filter-label">Search the directory</label>
    <input id="lobbyboard-filter-input" class="lobbyboard-filter-input" type="search" placeholder="Search by company, person, or category">
    <p class="lobbyboard-filter-status" aria-live="polite"></p>
  </div>

  <section class="lobbyboard-section" data-lobbyboard-section="adoption-foster-care">
    <h2 class="lobbyboard-section-title">Adoption/Foster Care</h2>
    <p class="lobbyboard-section-desc">…</p>
    <ul class="lobbyboard-company-list">
      <li class="lobbyboard-company">                <!-- zebra stripe applies to this whole block -->
        <div class="lobbyboard-company-row">
          <span class="lobbyboard-company-name">Example Agency</span>
          <span class="lobbyboard-suite">Suite 110</span>
          <button class="lobbyboard-toggle" aria-expanded="false" aria-controls="…">More</button>  <!-- mobile only -->
        </div>
        <ul class="lobbyboard-contact-list" id="…">
          <li class="lobbyboard-contact-row">
            <span class="lobbyboard-contact-name">Janice Cook</span>
            <a class="lobbyboard-phone" href="tel:+13615551234">(361) 555-1234</a>
            <a class="lobbyboard-email" href="mailto:janice@example.com">janice@example.com</a>
          </li>
        </ul>
      </li>
    </ul>
  </section>
  <p class="lobbyboard-no-results" hidden>No matches found.</p>
</div>
```

The final markup can change, but every element listed here needs a distinct, documented class. In particular, the company/suite row and the contact rows must have different classes. Allow multiple directories on one page by making element IDs unique per instance.

### Look and layout
- More modern than a table. On each **company row**, the company name is larger and bold, with the suite next to it. The **contact rows** sit below, indented, in smaller, lighter text with name · phone · email in columns.
- **Zebra striping applies to the whole company block** (`.lobbyboard-company`), so a company and its contacts share one stripe.
- **Consistent column widths across the entire directory**, not per section. Use CSS Grid with shared column templates defined as custom properties on `.lobbyboard`. Size the company column for long company names (e.g. `minmax(16rem, 2fr)`).
- Expose colors, spacing and font sizes as CSS custom properties (`--lobbyboard-stripe`, `--lobbyboard-muted`, etc.). Keep specificity low and inherit the theme's fonts, so it looks reasonable in any theme with no extra CSS.
- **Mobile (≤ 640px):**
  - Contact fields stack vertically under the contact name.
  - Contact rows collapse behind a "More" toggle with a caret on each company. The toggle uses `aria-expanded`.
  - Progressive enhancement: with JS disabled, contacts are always visible. JS adds the collapse behavior only at the mobile breakpoint (`matchMedia`), and contacts show again when the window is resized to desktop width.

### Live filter (client-side only, no reload or AJAX)
- Case-insensitive substring match against **section name**, **company name** and **contact names**. Ignore extra whitespace. Debounce about 150ms.
- Matching rules:
  - **Section name matches** → show that section with all its companies.
  - **Company name matches** → show that company with all its contacts, under each section it belongs to.
  - **Only a contact name matches** → show that company with **only the matching contact(s)**.
  - Hide everything else, **including headings of sections with nothing left to show**.
  - Example: searching "Janice" shows only Janice Cook's company and contact row under the "Adoption/Foster Care" heading.
- When filtering, auto-expand collapsed contacts on mobile so matches are visible.
- Show "No matches found" when nothing matches. Announce the result count through the `aria-live` element.
- Esc or clearing the field restores the full list.
- Plain JS, no dependencies, roughly 50–80 lines.

---

## 6. REST API

Namespace `lobbyboard/v1` (or use core `wp/v2` endpoints with registered meta if that's cleaner; your call, explain it):

- `GET /companies`: all companies with suite, sections (ids and names) and contacts
- `POST /companies` · `PUT /companies/{id}` · `DELETE /companies/{id}`
- `POST /sections`: create a section (for the on-the-fly create in the grid)
- Every route: `permission_callback` checking `lobbyboard_manage`, full sanitization and validation, and clear error messages that the grid can display.

---

## 7. Importers

Under LobbyBoard → Import. Both importers share the same dedupe and preview logic.

### 7a. From TablePress
- Show this only when TablePress data exists.
- Read every TablePress table directly from the database. TablePress (v1/v2) stores each table as a post of type `tablepress_table`: the table name is `post_title`, the description is `post_excerpt`, and the cell data is a JSON 2-D array in `post_content`. The `tablepress_tables` option maps table IDs to post IDs. **Check this against the TablePress version actually installed before relying on it.** It must work even when the TablePress plugin is deactivated.
- The user selects which tables to import, since a site may use TablePress for other things too.
- Each table → one `lobbyboard_section` (name and description).
- **Column mapping:** guess from the header row (Company / Name, Contact, Suite, Phone, Email) and let the user confirm or change the mapping before importing. Skip the header row.
- Strip HTML from cells. Emails may be wrapped in `<a href="mailto:…">`.

### 7b. From CSV
- Upload a CSV with columns `section, company, suite, contact, phone, ext, email`. Map columns the same way as 7a.
- Provide a downloadable sample CSV.

### Shared logic
- **Dedupe companies** by normalized name (trimmed, case-insensitive, collapsed whitespace):
  - The same company in several sections → one company assigned to all those sections.
  - Several rows for the same company in one section → one company with several contacts.
  - Dedupe contacts by name + email.
  - If the suite conflicts between rows, keep the first one and list the conflict in the report.
- **Dry run first:** show a preview listing sections to be created, companies (with merged duplicates marked), contacts, and warnings such as invalid emails or empty sections. Then a "Run import" button.
- Running it twice must not create duplicates. Match existing companies by normalized name.
- Never modify or delete the source data.

---

## 8. WordPress.org readiness and quality bar

If the `developer-agents-standards` WordPress guide (`wordpress.md`) is installed in this project, follow it. Where this spec is more specific, this spec wins.

The plugin must pass WordPress.org plugin review:

- **Prefix everything** that's public: functions, classes (or use the `LobbyBoard\` namespace), constants, options, transients, meta keys, hooks, REST namespace, script/style handles, shortcode. Prefixes must be at least 4 characters; use `lobbyboard_` / `lobbyboard-`.
- Use the **Plugin Check** plugin (PCP) and PHPCS with the `WordPress` ruleset, and fix everything they report. If the repo has a CLAUDE.md or coding-standards docs, follow those too.
- Sanitize input, escape output late, use nonces, check capabilities on every write path, and prepare SQL statements (`$wpdb->prepare`).
- Make no external HTTP calls and load nothing from a CDN. Enqueue all assets with `wp_enqueue_*`; no inline `<script>`/`<style>` tags except through `wp_add_inline_*`.
- Wrap all user-facing strings for translation with the `lobbyboard` text domain. Set up `load_plugin_textdomain` and the JS translation calls the review requires.
- Include a `readme.txt` in WordPress.org format: description, installation, FAQ (including "How do I let Contributors edit the directory?" and "How do I migrate from TablePress?"), screenshots list, changelog. Set `Requires at least`, `Tested up to`, `Requires PHP` and `Stable tag`.
- Include a `LICENSE` file (GPLv2 or later) and the GPL header in the main plugin file.
- Deactivating or uninstalling **keeps everything** by default: companies, sections, meta, settings and capabilities. A site owner can take the plugin offline and bring it back without reconfiguring it.
- `uninstall.php` exits without changes unless "Delete all data on uninstall" is checked. When it is checked, it deletes everything: companies, sections, meta, settings, the capability on every role, and any transients or scheduled events.
- Accessibility: labeled inputs, visible focus states, a real `<button>` for toggles, color contrast at WCAG AA or better.
- Clean structure, roughly:

```
lobbyboard/
  lobbyboard.php
  uninstall.php
  readme.txt
  LICENSE
  includes/   (post type & taxonomy, caps, settings, rest, shortcode/render, importers, admin)
  assets/     (admin-grid.js, admin-grid.css, lobbyboard.js, lobbyboard.css)
  languages/
  docs/SPEC.md
```

---

## 9. Suggested build order

1. Post type, taxonomy, meta registration, capabilities, activation/uninstall.
2. Settings page, including the roles checkboxes.
3. Shortcode output, CSS and mobile behavior. Test with hand-entered data.
4. Live filter.
5. REST endpoints.
6. Companies grid admin screen.
7. Importers: TablePress and CSV, dry run, then import. Do a real migration of the Heritage Mark tables.
8. Test pass with a **Contributor** account after enabling it in Settings: create a section, add a company to two sections, add several contacts, confirm the front end updates with no developer help.
9. WordPress.org readiness: Plugin Check, PHPCS, readme.txt, screenshots, test with a default theme (Twenty Twenty-Five) and a popular third-party theme.

## 10. Out of scope for v1 (possible later)
- Gutenberg block version of the shortcode
- Drag-and-drop reordering
- Company logos or website links
- Custom (non-alphabetical) sort orders
- Export to CSV
