# LobbyBoard 0.1.0 release candidate: manual tests

Status: draft from the developer. QA must review these cases before they count as acceptance evidence.
Use a test or staging site, not the live Heritage Mark site.
Turn on `WP_DEBUG` and `WP_DEBUG_LOG` in `wp-config.php`. After the tests, check `wp-content/debug.log` for LobbyBoard notices or errors.

Record for each run: the tested commit, WordPress version, PHP version, theme, browser, and the result of each case (PASS, FAIL, or NOT EXECUTED with the reason).

## 1. Install and activate

| ID | Steps | Expected result |
| --- | --- | --- |
| 1.1 | Upload `lobbyboard-0.1.0.zip` on Plugins > Add New > Upload. Activate it. | No errors. A "LobbyBoard" menu with a building icon shows. |
| 1.2 | Open LobbyBoard. | Submenus: Companies, Sections, Import, Settings. |
| 1.3 | Log in as an Editor. | The LobbyBoard menu shows, without Settings. |

## 2. Settings

| ID | Steps | Expected result |
| --- | --- | --- |
| 2.1 | Open LobbyBoard > Settings. | Administrator is checked and locked. Editor is checked. Phone display is "North American format". Country code is 1. Search box is on. Delete data is off. |
| 2.2 | Check Contributor. Save. | The setting saves. Contributor stays checked after the page reloads. |
| 2.3 | Clear Editor. Save. Log in as an Editor. | The LobbyBoard menu does not show. Check Editor again after the test. |

## 3. Companies screen

| ID | Steps | Expected result |
| --- | --- | --- |
| 3.1 | Open LobbyBoard > Companies. | Each company shows as a card with its name, suite, website, section pills, and contacts in plain text. Phones are formatted, such as (361) 237-0342. A company with no section shows a warning. |
| 3.2 | Select "Add company". | A "New company" form opens at the top with labeled fields. The cursor is in Company name. |
| 3.3 | Fill in the name, suite, and website `example.com`. Add a section with "Add new section" (Submit). Add one with "Select sections". Add two contacts. Select "Save changes". | The form closes. The card shows the data and "Saved". The website shows as example.com. Contacts sort by last name. |
| 3.4 | Select Edit on a company. Change the phone to `361.555.1234 x7`. Save. Edit again. | The phone shows as (361) 555-1234 with extension 7. |
| 3.4a | Select Edit. Clear "Show in the directory". Save. View the front end. | The card shows a "Hidden" tag. The company does not show on the front end. If it was the only company in a section, the section heading does not show either. Check the box again to show it. |
| 3.4b | Select Edit. Type `not a site` in Website. Save. Then type `http://example.com`. Save. Edit again. | The first save shows "Enter a website such as example.com". The second save keeps `http://example.com`. |
| 3.5 | Select Edit. Clear the company name. Type `bad-email` in an email field. Save. | The form stays open. An error list names both problems. The fields have a red border. Nothing saves. |
| 3.6 | Select Edit. Change a field. Select Cancel, then Escape on a second try. | Each time, a prompt asks to discard the changes. OK closes the form with no change. |
| 3.7 | Select Edit on one company, then Edit on another. | Only one form is open at a time. Unsaved changes prompt first. |
| 3.8 | In the form, select Remove on a contact. Save. | The contact is gone. |
| 3.9 | In "Select sections", type in the filter, check and clear sections, press Escape. | The list filters. Pills update. Escape closes only the list. |
| 3.10 | Select "Delete company". Confirm. | The card is removed. It does not come back after a reload. |
| 3.11 | Use the search box and the section list above the cards. | Cards filter immediately. The count updates. |
| 3.12 | Select "Copy" next to the shortcode. | "Copied." Paste shows `[lobbyboard]`. |
| 3.13 | Use only the keyboard to edit and save a company. | Every control is reachable. Focus is visible. After Save or Cancel, focus returns to the Edit button. |
| 3.14 | Make the window narrow (phone width). Edit a company. | The fields stack. Each contact field shows its label. |

## 4. Sections screen

| ID | Steps | Expected result |
| --- | --- | --- |
| 4.1 | Open LobbyBoard > Sections. | The LobbyBoard menu stays open. A "Companies" column shows the count. A note under the table explains empty sections. |
| 4.2 | Add a description to a section. | The description shows under the section heading on the front end. |

## 5. Front end

Create a page with `[lobbyboard]`. Add at least three sections, one company in two sections, and one empty section.

| ID | Steps | Expected result |
| --- | --- | --- |
| 5.1 | View the page. | Sections and companies sort alphabetically. The empty section does not show. The shared company shows under both sections. |
| 5.2 | Check columns. | Suite and contact columns line up across all sections. Each company block (company and its contacts) has one stripe color. |
| 5.3 | Select a phone link and an email link. | The phone link opens a call with the number in `+1…` form, with `,ext` when there is an extension. The email link opens a mail program. |
| 5.4 | In Settings, select "As entered". Reload. Then select "North American format" again. | "As entered" shows the stored value. North American shows 10-digit numbers as (361) 555-1234. |
| 5.5 | Search for a section name. | That section shows with all its companies. Other sections are hidden. |
| 5.6 | Search for a company name. | That company shows with all its contacts, in each of its sections. |
| 5.7 | Search for a contact name only. | Only that company shows, with only the matching contact. The section heading shows. |
| 5.8 | Search for `zzzz`. | "No matches found." A screen reader announces "0 results". |
| 5.9 | Press Escape in the search box. | The full list comes back. |
| 5.10 | Make the window 640 px wide or less, or use a phone. | Contacts fold. Each company with contacts has a "More" button with a caret. Contact fields stack. |
| 5.11 | Select "More". | The contacts show. The caret turns. |
| 5.12 | On mobile width, search for a contact name. | The matching contacts show. You do not need to select "More". |
| 5.13 | Make the window wide again. | All contacts show. "More" buttons are hidden. |
| 5.14 | Turn off JavaScript in the browser. Reload. | All contacts show. The search box does not show. |
| 5.15 | Use `[lobbyboard filter="no"]` and `[lobbyboard sections="slug-a"]`. | No search box. Only the named section shows. |
| 5.16 | Put two `[lobbyboard]` shortcodes on one page. | Both work. Each search box filters only its own directory. |
| 5.17 | View a page without the shortcode. View the page source. | No `lobbyboard.css` or `lobbyboard.js` loads. |
| 5.18 | Repeat 5.1 to 5.13 with Twenty Twenty-Five and one popular third-party theme. | The layout is readable and uses the theme fonts. |

## 6. Contributor access

| ID | Steps | Expected result |
| --- | --- | --- |
| 6.1 | Turn on Contributor in Settings (2.2). Log in as a Contributor. | The LobbyBoard menu shows without Settings. |
| 6.2 | As the Contributor: create a section, add a company to two sections, and add several contacts. | Everything saves. The front end shows the changes without help from an administrator. |
| 6.3 | As the Contributor, open Posts > Add New and write a post. | The Contributor still cannot publish posts. Only "Submit for Review" shows. |
| 6.4 | As the Contributor, open LobbyBoard > Import and run a small CSV import. | The import works. The "From TablePress" list does not show for the Contributor. |

## 7. Import

| ID | Steps | Expected result |
| --- | --- | --- |
| 7.1 | On LobbyBoard > Import, select "Download a sample CSV file". | The browser saves `lobbyboard-sample.csv`. |
| 7.2 | Upload the sample CSV. | The header row box is checked. Each column has the matching field. |
| 7.3 | Select "Next: preview". | The preview lists 2 sections and 2 companies. "Example Accounting LLC" shows "merged from 3 rows" in Accounting and Legal. Nothing has changed yet. |
| 7.4 | Select "Run import". | The report shows the counts. The data shows on the Companies screen. |
| 7.5 | Import the same file again. | The preview shows the companies as "Exists". The report shows 0 created and 0 contacts added. No duplicates. |
| 7.5a | Open LobbyBoard > Import with no filter added. | Only "From a CSV file" shows. The TablePress import is hidden. |
| 7.6 | Add `add_filter( 'lobbyboard_enable_tablepress_import', '__return_true' );` to the theme's functions.php. On a copy of the Heritage Mark site, open Import with TablePress active. Then repeat with TablePress deactivated. | The TablePress tables list both times. |
| 7.7 | Select "Select all tables", then clear any tables that are not part of the directory. Select Next. | One mapping shows for all tables. The header row box is clear. The columns are Company, Contact name, Suite, Phone, Email. The example shows the first company of the first table. |
| 7.7a | Preview. Run. | Each table becomes a section, including its first row. Phones import as digits only, such as 9795436485, and show as (979) 543-6485. An "x12" at the end of a phone moves to the extension. Emails in `mailto:` links import as plain addresses. A domain without "@" in the email column, such as mytbdmarketing.com, becomes a website link. Each row with no company name has a notice. |
| 7.7b | Check companies with stacked lines, such as New Directions Counseling Center and Coldwell Banker D'Ann Harper Realtors. | Each line becomes its own contact. Names, phones, and emails pair in order. When several names share one phone line, each contact shows that phone. A second phone for one person shows as an extra contact row with no name. |
| 7.7c | Check a company in two rows with different suites, such as TEAM Retirement Solutions. | One company with both suites, such as "306 C&D, 306-F", and both contacts. No warning. |
| 7.7d | In TablePress, hide a row (or use the Heritage Mark data, which has 7 hidden rows). Import into a site without those companies. | The preview lists each hidden company under "For your information" and marks it "New, hidden". After the import, the companies show a "Hidden" tag and are not on the front end. |
| 7.8 | Compare the new directory with the old TablePress page. | All companies and contacts are present. TablePress tables are unchanged. |
| 7.9 | Upload a file that is not a CSV, and a CSV larger than 2 MB. | Clear error messages. Nothing imports. |

## 8. Data safety

| ID | Steps | Expected result |
| --- | --- | --- |
| 8.1 | Deactivate and reactivate the plugin. | All companies, sections, contacts, settings, and role access remain. |
| 8.2 | With "Delete all data" off, delete the plugin. Install it again. | All data remains. |
| 8.3 | Turn on "Delete all data". Delete the plugin. | Companies, sections, settings, and the role access are gone. (Check the Sections screen after a new install: it is empty.) |

## 9. Security checks (read-only)

| ID | Steps | Expected result |
| --- | --- | --- |
| 9.1 | Log out. Open `/wp-json/lobbyboard/v1/companies` and `/wp-json/wp/v2/lobbyboard-companies`. | Both return an error with status 401. No company data shows. |
| 9.2 | As a Subscriber, open the same URLs. | Both return an error with status 403. |
| 9.3 | Add a company named `<script>alert(1)</script>`. View the front end. | The text shows as text. No alert opens. Delete the company after the test. |
