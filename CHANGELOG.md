# Changelog

## v4.18.2 - 2026-12-18

### Description
The Shortcode builder remembers the last shortcode created, has a reset button, and updates the preview automatically.

### Type
Patch

### Notes
- The last valid shortcode settings (including notes) are kept in the browser and reopened when the Shortcode tab is visited again.
- "Azzera" clears them after a confirmation.
- The shortcode and the preview update as soon as the required fields are filled; "Genera anteprima" is still available.
- The tabs and accordions inside previews now work in the admin (Shortcode and Launcher previews).

## v4.18.1 - 2026-12-18

### Description
The "Importa shortcode" and "Azzera" buttons move to the opposite side of the section title, on the same row.

### Type
Patch

### Notes
- Applies to the Shortcode and Launcher tabs.

## v4.18.0 - 2026-12-18

### Description
Shortcodes already created can be pasted into the Shortcode and Launcher builders to edit them, and the Launcher tab has a reset button.

### Type
Minor

### Notes
- "Importa shortcode" in the Shortcode tab reads a [calendari ...] shortcode (including notes) and reopens it in the builder with the preview.
- "Importa shortcode" in the Launcher tab reads a [calendari_aa ...] shortcode and replaces the current draft with its year and cards.
- "Azzera" clears the launcher draft kept in the browser, after a confirmation.

## v4.17.3 - 2026-12-18

### Description
Launcher card modal: the two checkboxes share one row, the note field is removed, and unavailable cards show "NON DISPONIBILE" automatically.

### Type
Patch

### Notes
- Database cards keep the automatic "Ultimo aggiornamento" date (or "Presto disponibile" when there are no records); a card marked not available shows "NON DISPONIBILE"; other cards show no text.

## v4.17.2 - 2026-12-18

### Description
Launcher cards linked to a database get an automatic title, "not available" is a checkbox instead of a card type, and the section is a dropdown.

### Type
Patch

### Notes
- Appelli d'Esame cards are titled "Calendario Esami CdS" (or "Calendario Esami" plus the course type) and Sessioni di Laurea cards "Calendario Sessioni di Laurea"; the title fields are hidden for these types.
- "Card non disponibile" is a checkbox available for every type; the old "Non disponibile" type is still read from existing shortcodes.
- Section is a dropdown with "Corsi di Laurea" and "Corsi Post Lauream e Corsi Online".

## v4.17.1 - 2026-12-18

### Description
The launcher builder moves to its own "Launcher" tab, cards are defined in a modal with a live preview, and the database card types are always selectable.

### Type
Patch

### Notes
- The Appelli d'Esame and Sessioni di Laurea card types were greyed out until an academic year of 2026/2027 or later was chosen; they are now always available and the year rule is checked when the card is saved.
- Each card is created or edited in a modal that shows the card as the public page will render it, updating as you type. The shortcode and the full launcher preview update after every change, with the real update dates. The work in progress is kept in the browser.
- Icon follows the card type until one is chosen by hand.
- "Sessioni di Laurea" and "Sessione di Laurea" are now capitalized everywhere in the interface.

## v4.17.0 - 2026-12-17

### Description
New launcher shortcode [calendari_aa] that shows an academic year as an accordion of sections and cards linking to calendars, with a builder in the Shortcode tab.

### Type
Minor

### Notes
- Cards can link to the exam database (by course type), to the degree sessions database, to any link or PDF (optionally in a new tab), or be shown as not available. Database cards show "Ultimo aggiornamento" from the most recent change to the visible records, in the date format set in Formato, and turn into "Presto disponibile" while the calendar has no records. Database cards are available from A.A. 2026/2027.
- The "Corrente" badge and the open state go to the latest academic year in the database that has already started (A.A. runs 1 August - 31 July). A year that is only previewed never becomes current.
- Colors, font and radius follow the Formato tab; disabled cards keep the greyed-out style. Icons are inline SVG, with no external requests.
- The cards attribute uses blocks separated by "||" with fields separated by "§".

## v4.16.7 - 2026-12-17

### Description
Fixed the pale line on the rounded corners of generated tables by drawing the frame as an overlay on a transparent wrapper.

### Type
Patch

### Notes
- Cause: the wrapper background and the clipped header were two anti-aliased edges on the same curve, so the page color leaked between them.
- The frame keeps the original light border color. Checked at 8x zoom on all four corners, in table and tabbed views.
- Replaces the header-colored frame of 4.16.6.

## v4.16.6 - 2026-12-17

### Description
Fixed the light halo on the rounded corners of generated tables: the table frame now uses the header color.

### Type
Patch

### Notes
- The 4.16.5 fix was not enough: the 1px lighter border still showed as a pale line along the curved header corners.
- Table border and wrapper background now use the header color, so the corners are a single solid color.

## v4.16.5 - 2026-12-17

### Description
Fixed a thin white line between the table border and the header on the rounded corners of generated tables.

### Type
Patch

### Notes
- The table wrapper background now matches its border color, so the anti-aliased edge of the rounded corners no longer shows the white card color.

## v4.16.4 - 2026-12-17

### Description
Formato labels now show "globale" and "note" in parentheses.

### Type
Patch

### Notes
- Labels: ACCENT (GLOBALE), ACCENT (NOTE), FONT WEIGHT (NOTE).

## v4.16.3 - 2026-12-17

### Description
Formato tab reordered, note font weight now defaults to 700 and the reset buttons use the same icon as the activity log revert.

### Type
Patch

### Notes
- New order: ACCENT GLOBALE, ACCENT NOTE, FONT, FONT WEIGHT NOTE, GRANDEZZA FONT TABELLE (REM), FORMATO DATA, BORDER RADIUS.
- The "ACCENT" label is now "ACCENT GLOBALE" and "PESO FONT NOTE" is now "FONT WEIGHT NOTE".
- Note font weight default changed from 400 to 700 (applies where no value was saved).
- Reset buttons and the reset confirmation use the arrow-back-up icon.

## v4.16.2 - 2026-12-17

### Description
The Note button now sits in the builder grid right after the last dropdown, and the Formato tab gets a note accent color and a note font weight.

### Type
Patch

### Notes
- New Formato settings: "Accent note" (default #E9B949) and "Peso font note" (default 400), each with a reset button and live preview.
- The note background, border and text colors are derived from the note accent, like the other colors.
- The sample table in the Formato preview now shows a sample note.

## v4.16.1 - 2026-12-17

### Description
Shortcode notes are now edited in a modal opened by a "Note" button, with separate notes for each tab and each group.

### Type
Patch

### Notes
- Replaces the note fields and the tab selector introduced in 4.16.0 (attribute note_scheda removed).
- The modal shows one text area for the table view, one per tab (Prova scritta, Prova orale) for the tabbed view, and one set per group when the calendar has several groups. Notes are loaded for the selected calendar and kept when the view changes.
- The note attribute now holds all notes: blocks separated by "||", each as group§tab=line|line. It uses no ">" character, which WordPress rewrites for users without HTML rights.
- Quotes, brackets, "=" and "|" typed in notes are escaped by the builder.

## v4.16.0 - 2026-12-17

### Description
New notes field for shortcodes (shown under the generated table, with a tab selector for the tabbed view) and removal of the "Griglia" and "Tabella e griglia" views.

### Type
Minor

### Notes
- New shortcode attributes: note="Note one|Note two" (lines separated by "|") and note_scheda="scritta|orale|entrambe" (tabbed view only). The builder escapes quotes, brackets and pipes.
- Notes use the existing group note style, for exam and degree calendars.
- The grid views (view="grid" and view="both") are removed from the builder and the renderer; existing shortcodes using them now show a notice asking to regenerate the shortcode.
- Unused grid styles removed.

## v4.15.15 - 2026-12-17

### Description
Remove every visible change while the admin page loads: plain selects now match the custom dropdowns exactly, and Nunito and the icon font are shipped with the plugin and preloaded.

### Type
Patch

### Notes
- Plain selects (Shortcode, Formato, edit forms) have the same size, text style, padding and chevron as the custom dropdown that replaces them.
- The dropdown chevron no longer depends on the icon font.
- Nunito and Tabler Icons are no longer loaded from Google Fonts and jsDelivr (no external requests from the admin page).
- Option label corrected to "Sessioni di Laurea".
- Verified by recording every rendered frame of the real admin page load, normal and throttled network.

## v4.15.14 - 2026-12-17

### Description
Revert the uppercase select style from 4.15.13: select fields keep normal case in both the plain and the custom dropdowns, and the option is now labelled "Sessioni di Laurea".

### Type
Patch

### Notes
- The custom dropdown text no longer inherits the uppercase label style, so field text no longer changes case or overflows while loading.

## v4.15.13 - 2026-12-17

### Description
Native select menus now use the same uppercase style as the custom dropdowns, so field text no longer changes case while the page loads.

### Type
Patch

### Notes
- Applies to select fields in the Shortcode, Formato and edit forms.

## v4.15.12 - 2026-12-17

### Description
Revert the temporary hiding of native select menus added in 4.15.11.

### Type
Patch

### Notes
- The hiding did not address the reported lowercase/uppercase flash and prevented observing it.

## v4.15.11 - 2026-12-17

### Description
Stop the flash of native select menus (different font and raw option text) while admin tabs load, notably the Shortcode tab.

### Type
Patch

### Notes
- Native selects are hidden with their final height reserved until the custom dropdowns replace them.
- A CSS animation reveals them after 2 seconds if the script fails to run.

## v4.15.10 - 2026-12-17

### Description
Hide third-party admin notices on the Calendari screen so they no longer appear between the title and the tab bar.

### Type
Patch

### Notes
- Notice hooks are cleared in in_admin_header only on the toplevel_page_calendari screen; other admin pages are unaffected.
- A CSS rule also hides notices that scripts inject into the header after load.

## v4.15.9 - 2026-12-17

### Description
Show the booking opening and booking closing dots in orange in the date pickers.

### Type
Patch

### Notes
- Booking opening was green; both booking dots are now orange. The hover tooltip still names the date.

## v4.15.8 - 2026-12-17

### Description
Show the other dates of the same record (exam, booking opening, booking closing, Project Work deadline) as colored dots with hover tooltips in every exam date picker; remove the legend.

### Type
Patch

### Notes
- Dot colors: red exam date, green booking opening, orange booking closing, purple Project Work deadline.
- Several dates on the same day show several dots; the tooltip lists all labels.

## v4.15.7 - 2026-12-17

### Description
Let users type or paste dates in date fields (picker opens only from the calendar button) and mark the exam date with a red dot in the booking and Project Work pickers.

### Type
Patch

### Notes
- Accepted input: DD/MM/YYYY, DD-MM-YYYY, DD.MM.YYYY, YYYY-MM-DD and long Italian dates; invalid input restores the previous value.
- The booking opening, booking closing and Project Work deadline pickers show the exam date (if set) with a red dot and legend, and open on its month when empty.
- Picker labels and placeholders are now Italian.

## v4.15.6 - 2026-12-16

### Description
Open the LatinoF author link in a new tab from the plugin details window too.

### Type
Patch

### Notes
- The author link script now also runs on plugin-install.php, which hosts the details iframe.

## v4.15.5 - 2026-12-16

### Description
Show the new version's changelog next to "Update now" and in the details window, and open the LatinoF link in a new tab.

### Type
Patch

### Notes
- The pending version's CHANGELOG-IT.md is read from GitHub (cached for a day) and summarized in the update notice.
- The author link in the plugin row and details window uses target=_blank.

## v4.15.4 - 2026-12-16

### Description
Swap the Registro and Data tabs, point the plugin author link to LinkedIn and show an Italian changelog in the plugin "View details" window.

### Type
Patch

### Notes
- New CHANGELOG-IT.md (Italian) feeds the details window through the plugins_api filter.
- Author URI header added.

## v4.15.3 - 2026-12-16

### Description
Use the standard confirmation modal for log reverts, rename the tab to "Registro Attività" and add a "Svuota registro" button.

### Type
Patch

### Notes
- Clearing the log opens a modal to keep the last 24 hours, 1 week or 1 month; older entries are deleted and the clear is logged.

## v4.15.2 - 2026-12-16

### Description
Add a revert button next to activity log entries to undo edits, creations, deletions and visibility changes.

### Type
Patch

### Notes
- Reverting restores the previous values, deletes a created record or recreates a deleted one; each entry can be reverted once.
- Every revert is logged as a new "Ripristino" entry. Imports, exports and database clears cannot be reverted.
- The log table gains revert_data and reverted_at columns (schema 1.1.0).

## v4.15.1 - 2026-12-16

### Description
Log export events (exam, degree-session and activity log exports) in the activity log.

### Type
Patch

### Notes
- New "Esportazione" action; the format (CSV/XLSX) is recorded in the entry.

## v4.15.0 - 2026-12-16

### Description
Add an activity log with a "Registro" admin tab, filters and CSV export.

### Type
Minor

### Notes
- Logs create, edit, delete and visibility changes of exams and degree sessions, CSV/XLSX imports and database clears, with user and old/new values.
- Entries are kept indefinitely; no IP address is stored.

## v4.14.18 - 2026-12-16

### Description
Move the exam date column after the booking closing date in the exam database view.

### Type
Patch

### Notes
- Column order is now Mese, Apertura prenotazioni, Chiusura prenotazioni, Data esame; the Vista menu follows the same order.

## v4.14.17 - 2026-12-16

### Description
Remove the brief flash of hidden columns when reloading the database views.

### Type
Patch

### Notes
- Saved column visibility is now applied while the page is rendering, before the table is shown.

## v4.14.16 - 2026-12-16

### Description
Add an icon to "Mostra tutte" in the column menu and unify its hover with the other menu items.

### Type
Patch

### Notes
- "Mostra tutte" now uses the same rounded option style and hover as the column rows.

## v4.14.15 - 2026-12-16

### Description
Use real checkboxes in the column-visibility menu; the eye icon is kept only on the Vista button.

### Type
Patch

### Notes
- Checkboxes are drawn with fixed dimensions so theme input styles cannot stretch them.

## v4.14.14 - 2026-12-16

### Description
Use an eye icon and dropdown-style menu for column visibility, and add it to the degree-sessions database view.

### Type
Patch

### Notes
- Column menu items are now eye/eye-off toggles instead of checkboxes.
- The Vista button is available in both the exam and degree-session databases, each remembering its own choice.

## v4.14.13 - 2026-12-16

### Description
Make the column-view button icon-only, place it right of the clear-filters button and match the admin dropdown style.

### Type
Patch

### Notes
- The Vista menu now uses the same panel and option styling as the filter dropdowns.

## v4.14.12 - 2026-12-16

### Description
Add booking opening/closing date columns and a column-visibility "Vista" menu to the exam database view.

### Type
Patch

### Notes
- New columns: Apertura prenotazioni and Chiusura prenotazioni.
- The "Vista" button lets admins choose visible columns; the choice is remembered in the browser and applies to rows loaded later.

## v4.14.11 - 2026-12-04

### Description
Correct shortcode table spacing/alignment and degree-import date parsing.

### Type
Patch

### Notes
- Override external table margins that created excess space below the last row.
- Vertically center shortcode table cells against third-party theme styles.
- Accept common year-first, dotted, and date-time formats for degree-session imports.

## v4.14.10 - 2026-12-04

### Description
Repair booking-date column nullability that can prevent CSV imports.

### Type
Patch

### Notes
- Detect and convert legacy non-nullable booking-date columns before importing records.
- Keep reporting the underlying database error if an import upsert still fails.

## v4.14.9 - 2026-12-04

### Description
Harden database schema checks and expose the underlying exam-import database error.

### Type
Patch

### Notes
- Re-run schema installation if required exam columns are missing, even when the stored schema version appears current.
- Include a sanitized database error detail when an import upsert fails.

## v4.14.8 - 2026-12-04

### Description
Fix exam import upserts and accept the `Scritto` type label.

### Type
Patch

### Notes
- Bind the current date in the upsert comparison instead of relying on the database-specific `CURRENT_DATE` expression.
- Normalize `Scritto` to `Scritta`, allowing the supplied exam file to validate all rows.

## v4.14.7 - 2026-12-04

### Description
Bold the per-exam extraordinary notes shown below calendar tables.

### Type
Patch

### Notes
- Apply bold weight to extraordinary note list entries while preserving their numbering.

## v4.14.6 - 2026-12-04

### Description
Add an eye icon to the shortcode builder's Generate Preview button.

### Type
Patch

### Notes
- Match the Format preview action's icon-and-label treatment.

## v4.14.5 - 2026-12-04

### Description
Reorder database filters and match their background to the Format controls.

### Type
Patch

### Notes
- Place Mese immediately after Anno accademico.
- Use the Format control surface color for database filter triggers.

## v4.14.4 - 2026-12-04

### Description
Add a database filter for appello type.

### Type
Patch

### Notes
- Place the Tipo appello filter after Tipo prova.
- Apply the filter to database queries, result counts, and editor-save filter restoration.

## v4.14.3 - 2026-12-04

### Description
Group the appello type and extraordinary note fields together and expose appello type in the exam database.

### Type
Patch

### Notes
- Place Tipo appello and its note field next to each other before Sede in the exam editor.
- Add a Tipo appello column between Tipo prova and Sede in the database table.

## v4.14.2 - 2026-12-04

### Description
Correct the extraordinary exam flow so appello type and CLIL group are independent.

### Type
Patch

### Notes
- Store `Ordinario` or `Straordinario` per exam, migrate legacy group values, and retain `CLIL` as a separate group.
- Filter extraordinary shortcodes by appello type, rendering separate non-CLIL and CLIL tables only when records exist.
- Edit a per-exam note in the database modal; show sequential superscript references and a numbered list after each table.
- Use the `Appelli straordinari` heading for extraordinary calendars.
- Include appello type and notes in database import/export.

## v4.14.1 - 2026-12-03

### Description
Correct extraordinary exam notes to be stored per exam in the database.

### Type
Patch

### Notes
- Add an editable database note for each `STRAORDINARIO` or `STRAORDINARIO CLIL` exam.
- Number non-empty notes in table order, with superscript references and a note list below the table.
- Replace the standard course/year title with `Appelli straordinari`.

## v4.14.0 - 2026-12-03

### Description
Add shortcode-only support for extraordinary exam calendars.

### Type
Minor

### Notes
- Add ordinary, extraordinary, and extraordinary CLIL options to the shortcode builder, mapped to the `STRAORDINARIO` and `STRAORDINARIO CLIL` database groups.
- Keep extraordinary records out of ordinary shortcode calendars by default.
- Add an optional shortcode-managed note rendered after each extraordinary exam table; notes are not stored in the database.

## v4.13.7 - 2026-12-02

### Description
Balance the tab-item spacing with the navigator's outer inset.

### Type
Patch

### Notes
- Set the gap between tab items to 4px, matching the navigator's 4px inner padding.

## v4.13.6 - 2026-12-02

### Description
Prevent tab widths from shifting when the active tab changes.

### Type
Patch

### Notes
- Keep the same font weight on active and inactive tabs so selection does not resize the navigation items.

## v4.13.5 - 2026-12-02

### Description
Remove the blue focus ring from the tab navigator and tighten its content spacing.

### Type
Patch

### Notes
- Suppress the browser/admin focus outline and shadow without changing tab dimensions.
- Reduce the gap below the navigator to 0.75rem.

## v4.13.4 - 2026-12-02

### Description
Correct spacing within and below the segmented tab navigator.

### Type
Patch

### Notes
- Add separation between adjacent navigation items.
- Align the space below the navigator with the existing card spacing.

## v4.13.3 - 2026-12-02

### Description
Align segmented tab styling with the existing admin controls.

### Type
Patch

### Notes
- Match the established 8px control radius and existing soft hover treatment.
- Remove the additional tab-specific focus ring.

## v4.13.2 - 2026-12-02

### Description
Restyle the admin navigation as a compact segmented tab bar.

### Type
Patch

### Notes
- Add Tabler icons and a clear active state while preserving the existing navigation links.
- Allow horizontal scrolling on narrow screens without causing page-level overflow.

## v4.13.1 - 2026-12-02

### Description
Separate the generated calendar preview and update it live as Format settings change.

### Type
Patch

### Notes
- Display the generated calendar in its own card, separate from the Format controls.
- Update accent colors, border radius, font, table font size, and date formatting without regenerating or saving.
- Reflect draft accent-color picker changes in the preview.

## v4.13.0 - 2026-12-02

### Description
Replace the static Format sample with an on-demand preview of the latest CDS calendar.

### Type
Minor

### Notes
- Restore the original Format settings layout and place Generate Preview opposite Save Settings.
- Render the generated calendar below the settings, including all visible CDS records from the highest academic year containing CDS records.
- Keep Reset success feedback in the shared top-right toast position.

## v4.12.1 - 2026-12-02

### Description
Show Format Reset success messages as top-right toasts.

### Type
Patch

### Notes
- Replace the inline reset status with the shared dismissible toast style used elsewhere in the admin.
- Keep reset errors visible inside the confirmation dialog.

## v4.12.0 - 2026-12-02

### Description
Add a live style preview to the Formato settings page.

### Type
Minor

### Notes
- Preview accent color, border radius, font, table font size, and date format as settings change.
- Reuse the front-end calendar stylesheet so the preview reflects the real calendar appearance.
- Keep the preview responsive beside the controls on wide screens and below them on narrow screens.

## v4.11.15 - 2026-12-02

### Description
Fix the Data tab horizontal overflow caused by the hidden file input.

### Type
Patch

### Notes
- Constrain the absolutely positioned file input so the Format control width rule cannot expand it to viewport width.
- Keep the hidden input positioned inside its folder picker.

## v4.11.14 - 2026-12-02

### Description
Prevent horizontal overflow in the Data tab at narrow content widths.

### Type
Patch

### Notes
- Let export action labels wrap and collapse the paired database cards before their controls become cramped.
- Constrain the Data page grid and child cards to the available width.

## v4.11.13 - 2026-12-02

### Description
Fix the graduation import form action dispatch.

### Type
Patch

### Notes
- Match the `calendari_degree_import` form field in the admin action handler so submitted graduation files reach the importer.

## v4.11.12 - 2026-12-02

### Description
Match Data deletion confirmations to the Format Reset dialog.

### Type
Patch

### Notes
- Reuse the Reset dialog's size, spacing, heading, and action layout with the required `CANCELLA` field.
- Use the exact database-specific confirmation descriptions requested.

## v4.11.11 - 2026-12-02

### Description
Apply the exact requested Danger Zone color palette.

### Type
Patch

### Notes
- Set the section background, border, heading/icon, action buttons, and hover state to the supplied hex values.
- Apply the same palette to the modal deletion button.

## v4.11.10 - 2026-12-02

### Description
Match Data card spacing, text, file field, and button states to the Format controls.

### Type
Patch

### Notes
- Remove excess vertical distribution inside database cards and match the Format control spacing.
- Force the filename field to a white rounded control with the correct text color.
- Add visible hover/focus feedback to the folder picker and maintain separated icon/text spacing on Importa.

## v4.11.9 - 2026-12-02

### Description
Match the Data page controls and Danger Zone to the requested Format styling.

### Type
Patch

### Notes
- Add a visible Data section title inside the page-level card containing all three cards.
- Use compact Format-style headings and controls for both database cards.
- Style Importa and the folder picker as light, outlined controls with a spaced upload icon.
- Keep Danger Zone pale red with compact red accents and standard-size actions.

## v4.11.8 - 2026-12-02

### Description
Keep Danger Zone buttons red against the global admin button styles.

### Type
Patch

### Notes
- Increase Danger Zone selector specificity so its buttons remain red instead of inheriting the global blue button style.
- Apply the same red treatment to the modal deletion button.

## v4.11.7 - 2026-12-02

### Description
Wrap all Data tab sections in one page card and apply the requested Danger Zone treatment.

### Type
Patch

### Notes
- Put the two Format-style database cards and the Danger Zone card inside one main Data page card.
- Use a pale-red Danger Zone background with red borders, heading, icons, and actions.
- Retain the icon-only folder picker, filename field, Italian action labels, and exact `CANCELLA` confirmation.

## v4.11.6 - 2026-12-02

### Description
Finalize the requested Data page cards, controls, and deletion confirmation.

### Type
Patch

### Notes
- Use one Format-style card per database with a folder icon, filename field, import action, model download, and CSV/XLSX exports.
- Keep all Data controls in Italian except Database and Danger Zone.
- Require the exact confirmation text `CANCELLA` before deleting records.

## v4.11.5 - 2026-12-02

### Description
Rebuild the Data page around one consistent card per database.

### Type
Patch

### Notes
- Set the tab label to Data and group Importa, Scarica modello, and Esporta controls in each database card.
- Add an icon-only folder picker, a read-only filename field, and aligned CSV/XLSX actions.
- Match the Format card treatment and require the exact text `CANCELLA` for destructive actions.

## v4.11.4 - 2026-12-02

### Description
Unify DATA page tool panels with the existing admin card style.

### Type
Patch

### Notes
- Replace horizontal separators with consistent, softly filled tool panels.
- Align panel spacing, padding, and controls across Import and Export.

## v4.11.3 - 2026-12-02

### Description
Correct the DATA page hierarchy and align its paired cards.

### Type
Patch

### Notes
- Place Import and Export in equal-width, equal-height columns.
- Move Danger Zone below them and arrange its actions as a consistent pair.

## v4.11.2 - 2026-12-01

### Description
Fix XLSX export temporary-file creation in standard WordPress admin requests.

### Type
Patch

### Notes
- Use PHP's built-in `tempnam()` instead of an unloaded WordPress helper.

## v4.11.1 - 2026-12-01

### Description
Make exact graduation-venue duplicate detection compatible with SQLite and MySQL.

### Type
Patch

### Notes
- Compare venue values byte-for-byte using `HEX()` so case variants remain distinct across supported database engines.

## v4.11.0 - 2026-12-01

### Description
Complete the DATA page redesign with separate import, export, and Danger Zone columns.

### Type
Minor

### Notes
- Add separate exam and graduation import controls and CSV templates.
- Add graduation imports with exact duplicate skipping by AA_ID, DATA, and SEDE.
- Export both databases as import-compatible CSV and XLSX files.
- Require a modal confirmation with the exact text `CONFERMO` before clearing either database.
- Add styled file pickers and responsive three-column DATA page layout.

## v4.10.0 - 2026-12-01

### Description
Reorganize the DATA page and add database export and clear actions.

### Type
Minor

### Notes
- Replace the Importazione tab with a compact DATA page containing Import/Export and a Danger Zone.
- Export exam and graduation records as streamed CSV files.
- Add nonce-protected, confirmed actions to clear each database without dropping its table.
- Remove the import instruction paragraphs and keep only essential controls.

## v4.9.4 - 2026-12-01

### Description
Remove excess vertical space from Format setting cards.

### Type
Patch

### Notes
- Remove the fixed minimum height from Format setting cards while retaining their padding.

## v4.9.3 - 2026-12-01

### Description
Show a pointer cursor on the Accent color control.

### Type
Patch

### Notes
- Add `cursor: pointer` to the Accent color trigger.

## v4.9.2 - 2026-12-01

### Description
Clarify the table font-size setting and remove its save-section separator.

### Type
Patch

### Notes
- Rename the Format setting to GRANDEZZA FONT TABELLE (REM).
- Remove the divider line above the Save button while preserving its spacing.

## v4.9.1 - 2026-12-01

### Description
Set the requested language and order for Format controls.

### Type
Patch

### Notes
- Keep Accent, Border Radius, and Font labels in English.
- Label the new setting Grandezza testo tabelle and order the controls as requested.

## v4.9.0 - 2026-12-01

### Description
Add a Format setting for table body text size.

### Type
Minor

### Notes
- Add a resettable rem-based font-size control for all table body cells, defaulting to 0.95rem.
- Apply the setting consistently to month, exam-type, booking, deadline, date, and venue cells.

## v4.8.16 - 2026-12-01

### Description
Match the exam-type label font size to the month label.

### Type
Patch

### Notes
- Increase the exam-type cell font size from `.75rem` to `.95rem`, matching the month cell.

## v4.8.15 - 2026-12-01

### Description
Match the exam-type label to the table text color and emphasize it.

### Type
Patch

### Notes
- Use the shared table text color for the exam-type cell and render its label in bold.

## v4.8.14 - 2026-12-01

### Description
Restore activation after both single and bulk updates when WordPress changes the plugin path.

### Type
Patch

### Notes
- Track the per-plugin successful install result so bulk updates do not rely on the upgrader's last result.
- Migrate activation from the pre-update path to the verified canonical plugin path.
- Log failed reactivation after a successful install.

## v4.8.13 - 2026-12-01

### Description
Restore the canonical plugin path after successful updates and report activation failures.

### Type
Patch

### Notes
- Resolve the installed plugin path from the completed WordPress upgrader result rather than assuming the pre-update path still exists.
- Require the canonical `calendari/calendari.php` file and Calendari plugin header before restoring activation.
- Log any failed recovery activation instead of silently leaving the plugin inactive.

## v4.8.12 - 2026-12-01

### Description
Finish import and updater hardening, move state changes to POST, and remove stale code.

### Type
Patch

### Notes
- Stream CSV/XLSX rows, ignore unrecognized columns, reject unsafe XML, and bound workbook parsing by available memory without imposing an application column or row limit.
- Validate GitHub release URLs and SHA-256 digests before automatic updates; separate schema versions from plugin versions.
- Use nonce-protected POST actions, clean up uploaded files, remove unused code, and restore the sample CSV download.
- Bound spreadsheet dates and avoid memory-heavy row concatenation.

## v4.8.11 - 2026-11-30

### Description
Harden imports and plugin updates, move state changes to POST, and remove unused code.

### Type
Patch

### Notes
- Stream CSV/XLSX rows, ignore unrecognized columns, bound XML parsing by available resources, and reject malformed spreadsheet coordinates.
- Validate GitHub update asset URLs and verify SHA-256 before WordPress installs a package.
- Use a dedicated database schema version to avoid rerunning migrations on every plugin patch.
- Replace state-changing GET actions with nonce-protected POST forms.
- Remove unused helpers and styles and restore the missing CSV sample download.

## v4.8.10 - 2026-11-30

### Description
Compact the accent preview bar and keep its hex value as plain editable text.

### Type
Patch

### Notes
- Reduce the modal preview bar to the standard field height and remove the hex input's separate backdrop and border.
- Add a pointer cursor to color presets without adding hover movement.

## v4.8.9 - 2026-11-30

### Description
Keep accent color edits in the modal preview until saved and remove preset hover movement.

### Type
Patch

### Notes
- Keep the accent field swatch unchanged while editing; apply its draft only from the modal save action.
- Show the draft color in a rounded preview bar with centered, editable white hex text.
- Remove all preset hover transforms while preserving each preset's color.

## v4.8.8 - 2026-11-30

### Description
Restore the requested settings terminology and refine the color picker controls.

### Type
Patch

### Notes
- Keep the labels “Border Radius”, “Accent”, and “Reset” unchanged.
- Remove the extra picker instruction, square the preset swatches with color-preserving hover feedback, and narrow the hue handle.
- Localize the reset confirmation and picker interface in Italian and simplify its button layout.

## v4.8.7 - 2026-11-30

### Description
Refine the Italian settings dialogs and custom accent picker controls.

### Type
Patch

### Notes
- Move preset colors above the color spectrum, correct the spectrum edges, and make the hue selector taller and rectangular.
- Remove the redundant close control, add icons to save and cancel actions, and localize picker and reset dialogs in Italian.
- Improve reset button backgrounds and hover feedback.

## v4.8.6 - 2026-11-30

### Description
Restore the accent field's original appearance and open the custom color picker in a modal.

### Type
Patch

### Notes
- Keep the full-width accent swatch field, adjusting only the swatch corner radius.
- Present custom color selection in an Apply/Cancel modal.

## v4.8.5 - 2026-11-30

### Description
Add confirmed, in-place settings resets and a custom accent color picker.

### Type
Patch

### Notes
- Confirm resets in an accessible modal and update only the selected setting over AJAX.
- Replace the native accent input with a custom hue, saturation, brightness, preset, and hex picker.

## v4.8.4 - 2026-11-30

### Description
Align Format reset buttons and accent color control to the standard field dimensions.

### Type
Patch

### Notes
- Make reset buttons square and the same height as the form controls, aligned to the input row.
- Give the accent color picker the same full-width dimensions as the other fields.

## v4.8.3 - 2026-11-30

### Description
Reorganize the Format settings tab and improve its reset, save, and font controls.

### Type
Patch

### Notes
- Lay out Format controls in a consistent responsive grid.
- Replace text reset buttons with accessible icon-only controls and add an icon to Save Settings.
- Add an inherit option and common font families.

## v4.8.2 - 2026-11-30

### Description
Fix the v4.8.1 update package structure and prevent activation attempts when the plugin file is missing.

### Type
Patch

### Notes
- Include an explicit `calendari/` root directory entry in the update ZIP so WordPress installs files under the expected plugin path.
- Verify the upgrader succeeded and the plugin file exists before restoring activation.

## v4.8.1 - 2026-11-30

### Description
Ensure only one custom dropdown remains open at a time in the Create Shortcode section.

### Type
Patch

### Notes
- Close the currently open custom dropdown when another dropdown is opened.

## v4.8.0 - 2026-11-27

### Description
Show month and year together in both database month filters.

### Type
Minor

### Notes
- Change month filter options to chronological month-year values, such as “Novembre 2026”.
- Filter exam and degree-session records by the selected month and year.
- Rename the academic-year filter prompt to “Tutti gli Anni Accademici”.

## v4.7.3 - 2026-11-27

### Description
Clarify academic-year and session-date labels in the admin modals.

### Type
Patch

### Notes
- Label the academic-year field “ANNO ACCADEMICO (ID)” in both modals.
- Shorten the degree-session date field label to “DATA”.

## v4.7.2 - 2026-11-27

### Description
Standardize add/edit modal field labels in uppercase Italian.

### Type
Patch

### Notes
- Replace technical import-style field labels with natural Italian labels without underscores.
- Uppercase the course and exam type choices shown in the exam modal.

## v4.7.1 - 2026-11-27

### Description
Increase the calendar icon size in the custom date-picker trigger.

### Type
Patch

### Notes
- Keep the existing 40px hit area and center the larger Tabler icon.

## v4.7.0 - 2026-11-27

### Description
Style admin dropdowns as popovers consistent with the custom date picker.

### Type
Minor

### Notes
- Replace native select menus with rounded, floating option panels across the admin interface.
- Preserve native select values, disabled states, dynamic options, and keyboard interaction.

## v4.6.3 - 2026-11-27

### Description
Polish date-picker hover states and pointer affordances.

### Type
Patch

### Notes
- Show pointer cursors for calendar navigation, day cells, and footer actions.
- Round Rimuovi and Annulla hover backgrounds to match other plugin controls.

## v4.6.2 - 2026-11-27

### Description
Clarify custom date-picker actions.

### Type
Patch

### Notes
- Replace the ambiguous clear action with “Rimuovi” and a Tabler trash icon.
- Add “Annulla” with a Tabler X icon to close the calendar without changing the selected date.

## v4.6.1 - 2026-11-27

### Description
Keep the custom date picker above the modal without affecting its layout.

### Type
Patch

### Notes
- Render the calendar in the browser top layer so it is not clipped by or reflows the modal.

## v4.6.0 - 2026-11-27

### Description
Add a custom date picker and use the existing hide setting for missing booking dates.

### Type
Minor

### Notes
- Replace native modal date controls with a styled, locale-aware calendar while preserving ISO date values.
- Keep opening and closing dates optional; automatically set the existing booking hide flag when either date is missing in imports or saves.
- Persist the hide flag and display `DA DEFINIRE` only when that flag is enabled.

## v4.5.0 - 2026-11-27

### Description
Make booking opening and closing dates optional.

### Type
Minor

### Notes
- Permit blank booking dates in the admin modal and CSV/XLSX imports, and store them as NULL.
- Display `DA DEFINIRE` in public calendars whenever either booking date is missing.
- Convert legacy zero dates to NULL during the database upgrade.

## v4.4.0 - 2026-11-27

### Description
Automatically assign the CLIL group to exam records with a Project Work deadline when no group is specified.

### Type
Minor

### Notes
- Apply the CLIL default during imports and database saves.
- Prefill the group in the exam modal when a Project Work deadline is entered, while preserving explicit group choices.

## v4.3.2 - 2026-11-27

### Description
Save database modal edits in place without reloading or resetting the list.

### Type
Patch

### Notes
- Send exam and degree-session modal saves through AJAX.
- Update only the affected table row and close the modal while preserving the current scroll position.

## v4.3.1 - 2026-11-27

### Description
Keep each database view's filters, loaded rows, and scroll position after saving a modal.

### Type
Patch

### Notes
- Restore the previous filter state, loaded batch count, and scroll offset after saving an exam or degree-session record.
- Remove the unused sample CSV.

## v4.3.0 - 2026-11-27

### Description
Replace numbered pagination with scroll-based loading in both admin databases.

### Type
Minor

### Notes
- Load exam records and degree sessions in additional batches as the user scrolls.
- Preserve filtering and append new rows without repeating table headings.

## v4.2.2 - 2026-11-20

### Description
Sort course-type dropdown options alphabetically by their visible labels.

### Type
Patch

### Notes
- Apply the same alphabetical order to the exam modal, shortcode builder, and database filters.
- Generate the modal options from the shared course-type label list.

## v4.2.1 - 2026-11-20

### Description
Show descriptive course-type names consistently throughout the interface.

### Type
Patch

### Notes
- Display full course-type labels in the shortcode builder, exam filters, repository table, and public calendar headings.
- Normalize case-insensitive course codes and full names from imports to canonical codes while keeping legacy `MASTER` records and shortcodes compatible.
- Update the sample CSV to use the canonical `M` course code.

## v4.2.0 - 2026-11-20

### Description
Add fixed course-type choices with descriptive labels to the exam-session modal.

### Type
Minor

### Notes
- Store the selected course-type codes while showing their full Italian descriptions in the add/edit modal.
- Support the `M` and `AF` codes in public calendar headings and keep legacy `MASTER` records editable.

## v4.1.0 - 2026-11-20

### Description
Store academic-year IDs while displaying complete academic-year labels.

### Type
Minor

### Notes
- Normalize legacy YYYY/YYYY+1 academic-year values to the four-digit start-year ID during migration.
- Accept legacy full-year inputs and shortcodes while storing and generating canonical IDs.
- Reconstruct full academic-year labels across admin tables, filters, shortcode controls, and public calendars.


## v4.0.13 - 2026-11-20

### Description
Invalidate stale update metadata when a new plugin version loads.

### Type
Patch

### Notes
- Clear WordPress and GitHub update transients once when the installed Calendari version changes.
- Register the GitHub updater in cron as well as admin requests.


## v4.0.12 - 2026-11-20

### Description
Allow editing course IDs and groups on past exam records.

### Type
Patch

### Notes
- Remove the legacy historical-record guard that ignored modal changes to `CDS_IDS` and `GRUPPO`.
- Keep direct degree-session editing unchanged; its modal save was verified separately.


## v4.0.11 - 2026-11-20

### Description
Remove stale update offers after WordPress installs the current plugin version.

### Type
Patch

### Notes
- Clear an older cached plugin update response once it is no newer than the installed version.
- Keep the current release listed as supported when no update is available.

## v4.0.10 - 2026-11-20

### Description
Correct the plugin version metadata used by WordPress after updates.

### Type
Patch

### Notes
- Set the plugin header and runtime version to v4.0.10 so WordPress no longer repeats the same update offer.

## v4.0.9 - 2026-11-20

### Description
Match the Actions column's right inset to the other table columns.

### Type
Patch

### Notes
- Add the same right padding as the first column while keeping the Actions heading aligned with its controls.

## v4.0.8 - 2026-11-20

### Description
Tighten the Actions column and simplify CDS_IDS editing.

### Type
Patch

### Notes
- Reduce empty space in the Actions column and increase the gap between controls.
- Use a single-line comma-separated CDS_IDS editor with the requested optional label.
- Preserve compact exam rows and the responsive shortcode field layout.


## v4.0.7 - 2026-11-20

### Description
Align admin table controls, row spacing, and shortcode builder fields.

### Type
Patch

### Notes
- Align the Actions heading with the left edge of its action buttons.
- Give CDS_IDS more table width and compact its line height so normal rows match the degree-session table.
- Fill the shortcode builder row with six equal fields, then reflow based on container width.


## v4.0.6 - 2026-11-20

### Description
Align the admin tables and make the shortcode builder fit available width.

### Type
Patch

### Notes
- Center the exam Actions heading and controls in the same responsive column.
- Match exam-table row spacing to the degree-session table while allowing course codes to wrap only between IDs.
- Use a fluid shortcode-builder grid so fields share a row whenever the viewport allows.

## v4.0.5 - 2026-11-20

### Description
Preserve Calendari's active state after WordPress completes a plugin update.

### Type
Patch

### Notes
- Record whether this plugin was active before its update begins.
- Restore activation after a successful update only when it was active beforehand.
- Preserve network activation state on multisite installations.

## v4.0.4 - 2026-11-20

### Description
Expand the admin workspace fluidly and make course-code lists wrap naturally.

### Type
Patch

### Notes
- Use the available WordPress admin content width instead of a fixed maximum.
- Let backend forms, filters, tables, and dialogs adapt to the expanded space.
- Keep each CDS ID intact and wrap the list between IDs only when needed.

## v4.0.3 - 2026-11-19

### Description
Expose automatic-update controls and refresh GitHub release data on demand.

### Type
Patch

### Notes
- Report update support to WordPress even when the installed version is already current.
- Bypass the cached GitHub release response during a forced update check.

## v4.0.2 - 2026-11-19

### Description
Wrap course-code lists in the exam database editor and table.

### Type
Patch

### Notes
- Display each `CDS_IDS` code on a separate line in the admin database.
- Use a multiline field for editing course codes while preserving comma-separated storage and imports.

## v4.0.1 - 2026-11-19

### Description
Fix automatic update matching for GitHub release asset names.

### Type
Patch

### Notes
- Accept GitHub's period-normalized release ZIP name as well as names containing spaces.

## v4.0.0 - 2026-11-19

### Description
Return to event-level course assignments and simplify grouped calendar output.

### Type
Major

### Notes
- Store comma-separated course IDs directly on each exam event row and import them with the event.
- Keep the group name optional; render one table per named group while preserving course-code pills and omitting an ungrouped heading.
- Add secure one-click updates from public GitHub Releases without embedding credentials.
- Migrate existing course assignments into event rows without discarding calendar records.

## v3.0.1 - 2026-10-16

### Description
Complete flexible course-group management and screenshot calendar population.

### Type
Patch

### Notes
- Store course IDs in group-membership and event-history relations, not in schedule rows.
- Add editable groups, nullable assignments, effective-dated membership changes, audit history, and ungrouped calendar sections.
- Add the new `GRUPPO` event import format, optional Project Work deadlines, and Italian group notes.
- Seed the 2026/2027 CP, CO, Master, and ungrouped CDS calendars from the supplied screenshots.

## v3.0.0 - 2026-10-16

### Description
Replace per-event course codes with configurable course groups and rebuild the 2026/2027 exam calendar data.

### Type
Major

### Notes
- Remove `CDS_ID` from exam event records and use nullable groups with separate, academic-year-scoped course membership and assignment history.
- Add Project Work deadlines and group-level public notes for CLIL cohorts.
- Replace the legacy event CSV format with `GRUPPO`; manage course membership separately.
- Reset exam events and group mappings on the v3 upgrade, retain degree-session records and appearance settings, and seed the screenshot calendar dataset.
- Keep oral/written exam types specific to CDS exam events.

## v2.13.2 - 2026-10-16

### Description
Dismiss transient admin notifications automatically.

### Type
Patch

### Notes
- Automatically dismiss action-result notices and informational builder toasts after five seconds.
- Keep builder validation and error alerts visible until the user corrects or clears them.

## v2.13.1 - 2026-10-16

### Description
Replace the booking-date checkbox with a styled visibility dropdown.

### Type
Patch

### Notes
- Add a `Date prenotazioni` selector with `Mostra` as the default and `Nascondi` as the option to show `DA DEFINIRE` publicly.
- Keep the selection synchronized when opening existing exam records for editing.

## v2.13.0 - 2026-10-12

### Description
Add public visibility controls for calendar records and booking dates.

### Type
Minor

### Notes
- Add eye/eye-off actions to hide or restore exam and degree-session records in public calendars while keeping them in admin.
- Add one exam setting to show both booking dates as `DA DEFINIRE` in public table and grid views.
- Preserve visibility settings when importing updates to existing records.

## v2.12.4 - 2026-10-12

### Description
Restrict Tabbed View to the All exam-type filter in the builder.

### Type
Patch

### Notes
- Disable Tabbed View when `TIPO PROVA` is set to Oral or Written, and re-enable it for All.
- Reset the builder preview to Table if a specific exam type is selected while Tabbed View is active.
- Preserve direct shortcode behavior and the existing public tab rendering.

## v2.12.3 - 2026-10-12

### Description
Preserve the selected tab styling in the shortcode preview.

### Type
Patch

### Notes
- Override admin preview hover and focus styles for the selected tab so its accent fill remains visible.
- Keep the public shortcode tab styling unchanged.

## v2.12.2 - 2026-10-12

### Description
Keep the selected tab clearly visible in the shortcode preview.

### Type
Patch

### Notes
- Preserve the active accent fill, border, shadow, and contrast text over admin preview hover and focus styles.
- Leave the public shortcode tab appearance unchanged.

## v2.12.1 - 2026-10-12

### Description
Refine tab controls to match the configured calendar styling.

### Type
Patch

### Notes
- Make the written/oral tabs two equal-width floating controls without the underline.
- Use the configured table radius and existing accent palette for tab surfaces and active state.

## v2.12.0 - 2026-10-12

### Description
Add a tabbed exam-calendar view with separate written and oral tables.

### Type
Minor

### Notes
- Add the `view="tabs"` shortcode view and expose it as `Tabbed View` in the builder for exam calendars.
- Render separate `Prova Scritta` and `Prova Orale` table tabs with keyboard-accessible tab navigation.
- Preserve existing table, grid, combined, and degree-session views.

## v2.11.5 - 2026-10-12

### Description
Keep missing-field highlights neutral until the user attempts to generate a preview.

### Type
Patch

### Notes
- Do not render invalid field classes or ARIA flags from a stale preview query on page load.
- Apply danger styling only from the current preview submission, and clear each field as its required value is selected.

## v2.11.4 - 2026-10-12

### Description
Apply missing-field danger styling only after a preview attempt.

### Type
Patch

### Notes
- Keep fields visually neutral on initial builder load, including pages with a stale preview query.
- Apply `aria-invalid` and danger styling from the current client-side preview attempt, then clear completed fields as selections change.

## v2.11.3 - 2026-10-12

### Description
Highlight missing shortcode builder fields with accessible danger feedback.

### Type
Patch

### Notes
- Mark missing required fields for exam and degree-session previews with a subtle red border and label treatment.
- Identify invalid fields with `aria-invalid`, focus the first missing field, and show a danger toast.
- Clear the missing-field state as the required selections are completed.

## v2.11.2 - 2026-10-12

### Description
Use the existing toast presentation for shortcode builder AJAX feedback.

### Type
Patch

### Notes
- Show builder option updates, empty states, and AJAX errors through the established top-right toast styling.
- Keep loading feedback accessible with a screen-reader status and form busy state.

## v2.11.1 - 2026-10-12

### Description
Prevent duplicate plugin instances from colliding during ZIP-based updates.

### Type
Patch

### Notes
- Skip loading additional Calendari copies and show an admin notice to deactivate duplicates.
- Preserve the no-reload, AJAX-backed shortcode builder introduced in v2.11.0.

## v2.11.0 - 2026-10-09

### Description
Make shortcode builder selections responsive and require an explicit calendar type.

### Type
Minor

### Notes
- Start with no calendar type selected and keep dependent controls disabled until a type is chosen.
- Load academic years and course types through a nonce-protected AJAX endpoint without reloading the admin page.
- Clear stale shortcode and preview output when builder selections change.

## v2.10.3 - 2026-10-07

### Description
Let database columns size to their content while keeping the Actions column fixed.

### Type
Patch

### Notes
- Use automatic table layout for both database tables so long and short fields receive content-appropriate widths.
- Keep the Actions column fixed at 112px for consistent icon placement.

## v2.10.2 - 2026-10-07

### Description
Keep the actions column fixed-width and distribute remaining database table width across data columns.

### Type
Patch

### Notes
- Apply consistent fixed-width Actions columns to the degree-session and exam database tables.
- Use fixed table layout so all remaining columns share the available width.

## v2.10.1 - 2026-10-07

### Description
Fix exam edit actions after AJAX filtering and show date-derived month/year values.

### Type
Patch

### Notes
- Display `DATA_ESAMI` as month and year in both the exam database and public exam calendar.
- Delegate degree-session and exam edit clicks so replaced AJAX rows remain editable.

## v2.10.0 - 2026-10-07

### Description
Add modal-based exam-call management and derive exam months from DATA_ESAMI.

### Type
Minor

### Notes
- Add shared create/edit modals and icon-only row actions to the exam database.
- Derive and store `mese` from `DATA_ESAMI` on admin saves, imports, and database writes.
- Derive exam month display and month filters directly from `DATA_ESAMI`.
- Continue accepting legacy import files containing `MESE`, but ignore the supplied month; update the sample CSV to omit it.
- Use pointer cursors for icon actions.

## v2.9.0 - 2026-10-07

### Description
Apply both database filters and pagination asynchronously without full-page reloads.

### Type
Minor

### Notes
- Update results over a nonce-protected admin AJAX endpoint when filters change or are cleared.
- Preserve the active filter state, result count, pagination, and accessible loading/error feedback.
- Keep the clear-filters icon disabled until filters are active.

## v2.8.2 - 2026-10-07

### Description
Apply database filters automatically and make the compact filter icon clear active filters.

### Type
Patch

### Notes
- Apply a filter immediately when an option is selected.
- Keep the filter icon disabled when no filters are active; enable it to clear all filters.
- Let filter fields flex to the available width and retain the compact icon-button footprint.

## v2.8.1 - 2026-10-07

### Description
Compact the degree-session filter, distinguish delete actions, and show the date-derived year beside the month.

### Type
Patch

### Notes
- Replace the filter text button with an accessible Tabler filter icon button.
- Use red styling and matching hover/focus states for delete icon actions.
- Display month and year from each session date in the degree-session database table.

## v2.8.0 - 2026-10-07

### Description
Redesign degree-session entry and row actions around a shared create/edit modal.

### Type
Minor

### Notes
- Replace the inline add row and record-count badge with a “Nuova Sessione” button.
- Use one modal for creating and editing sessions, with AA_ID, DATA, and SEDE fields.
- Replace visible edit/delete labels with accessible icon-only row actions.
- Load the pinned Tabler Icons webfont from jsDelivr for modal and action icons.

## v2.7.8 - 2026-10-07

### Description
Remove the unnecessary existing-row month backfill while retaining date-derived values for new saves.

### Type
Patch

### Notes
- Remove the startup scan and rewrite of stored degree-session month values.
- Keep deriving the stored month from the date on insert and update, and keep date-based output.

## v2.7.7 - 2026-10-07

### Description
Continue normalizing valid degree-session months when legacy rows contain invalid dates.

### Type
Patch

### Notes
- Skip and log invalid legacy dates instead of aborting the remaining month backfill.
- Advance the versioned migration marker only after all valid rows have been synchronized.

## v2.7.6 - 2026-10-07

### Description
Make the one-time degree-session month migration update each stored row through the date parser.

### Type
Patch

### Notes
- Derive each existing month from its date and persist mismatches row by row.
- Advance the independent migration marker only after every record is synchronized.

## v2.7.5 - 2026-10-07

### Description
Ensure the degree-session month backfill runs independently of the general database version setting.

### Type
Patch

### Notes
- Track the date-to-month backfill with its own one-time migration option and retry it until successful.
- Preserve date-derived month values for new and edited degree sessions.

## v2.7.4 - 2026-10-07

### Description
Made the session date the single source for degree-session month and year values.

### Type
Patch

### Notes
- Removed manual month entry from degree-session creation and editing.
- Derive and persist the month from the date on every degree-session insert and update.
- Normalize existing stored degree-session months from their dates during the database upgrade.
- Derive degree-session month and year labels directly from the saved date.

## v2.7.3 - 2026-10-07

### Description
Capitalized degree-session month-year labels and made exam-only builder fields react to calendar type changes.

### Type
Patch

### Notes
- Capitalized the month in degree-session table labels while continuing to derive the year from `DATA`.
- Disabled and greyed exam-only shortcode fields immediately when degree sessions are selected.
- Refreshed the academic-year choices when switching between exam and degree-session calendars.

## v2.7.2 - 2026-10-02

### Description
Clarified degree-session shortcode settings and month-year output.

### Type
Patch

### Notes
- Kept exam-only shortcode controls visible but disabled for degree-session calendars.
- Added the year from each session's date beside its month in the generated degree-session table.

## v2.7.1 - 2026-10-02

### Description
Fixed shortcode initialization for degree-session calendars.

### Type
Patch

### Notes
- Passed the degree-session database dependency to the shortcode renderer during plugin startup.
- Prevented the shortcode constructor argument mismatch that caused a WordPress boot error.

## v2.7.0 - 2026-10-02

### Description
Added degree-session calendars to the shortcode builder and public renderer.

### Type
Minor

### Notes
- Added degree-session academic years to the shortcode builder.
- Generated degree-session shortcodes with `tipologia="laurea"`, `aa_id`, and the selected view.
- Rendered degree sessions in table, grid, or combined views using month, date, and venue data.
- Preserved existing exam shortcode syntax and behavior.

## v2.6.3 - 2026-10-02

### Description
Moved all plugin-generated admin notices into top-right toasts.

### Type
Patch

### Notes
- Applied fixed toast positioning to shortcode validation and information/warning notices.
- Converted missing-record errors to toasts so they do not shift page content.
- Kept all save, import, update, and delete status notices in the same toast layer.

## v2.6.2 - 2026-10-02

### Description
Moved admin action notifications into a fixed top-right toast.

### Type
Patch

### Notes
- Positioned status notices over the admin interface so they no longer shift cards or tables.
- Styled the toast to match the existing admin palette and rounded card treatment.
- Adjusted toast placement for the WordPress mobile admin toolbar.

## v2.6.1 - 2026-10-02

### Description
Reworked the degree-session admin page into a filtered table with inline entry.

### Type
Patch

### Notes
- Added searchable, database-backed filters for academic year, month, date, and venue.
- Replaced the always-visible entry form with an empty first table row and a `Salva` action.
- Kept editing and deletion available for saved degree sessions.

## v2.6.0 - 2026-10-02

### Description
Added a separate backend database for degree sessions.

### Type
Minor

### Notes
- Added manual degree-session records with academic year, month, date, and venue fields.
- Added backend listing, editing, and deletion for degree-session records.
- Kept degree-session data in its own WordPress table, separate from exam records.
- Added automatic table installation and version-based upgrades.

## v2.5.3 - 2026-10-02

### Description
Removed the duplicate dropdown arrow and enforced pointer cursors.

### Type
Patch

### Notes
- Draws a single CSS chevron on each dropdown trigger, without a separate arrow glyph.
- Forces pointer cursors on dropdown triggers and selectable options.

## v2.5.2 - 2026-10-02

### Description
Removed the duplicate dropdown arrow and restored pointer cursors.

### Type
Patch

### Notes
- Removed the text arrow that duplicated the CSS chevron.
- Added pointer cursors to dropdown triggers and selectable options.

## v2.5.1 - 2026-10-02

### Description
Rounded the repository dropdown controls to match the existing admin design.

### Type
Patch

### Notes
- Rounded dropdown triggers and option rows to match the existing form-control styling.
- Matched the open dropdown panel radius and shadow to the admin card design.
- Added a consistent focus-visible outline to dropdown triggers.

## v2.5.0 - 2026-10-02

### Description
Redesigned exam repository filters as single searchable dropdowns.

### Type
Minor

### Notes
- Replaced the separate search boxes and select controls with one dropdown trigger per filter.
- Added an in-dropdown search field and selectable database-backed options for academic year, course type, course code, exam type, and month.
- Kept full Italian month names in the repository table and month filter.
- Preserved exact filtering, pagination, and the selected repository tab.

## v2.4.0 - 2026-10-02

### Description
Added searchable, database-backed filters to the exam repository.

### Type
Minor

### Notes
- Replaced the numeric month values in the admin repository with full Italian month names.
- Added searchable dropdown filters populated from stored academic years, course types, course codes, exam types, and months.
- Applied exact-value filtering and preserved the selected repository tab when submitting filters.
- Added an option to filter records with no exam type when such records exist.

## v2.3.3 - 2026-10-02

### Description
Updated calendar and admin labels for consistency.

### Type
Patch

### Notes
- Renamed reservation-window labels to `Prenotazioni` in the public table and grid.
- Replaced visible `Codice breve` labels with `Shortcode` terminology.
- Updated the format settings labels to `ACCENT`, `FONT`, and `BORDER RADIUS`.
- Renamed the shortcode builder filter label to `TIPO PROVA`.

## v2.3.2 - 2026-10-02

### Description
Renamed the exam and degree-session database sections.

### Type
Patch

### Notes
- Renamed the exam section to `Database Appelli d'Esame` in navigation and its page heading.
- Renamed the degree-session section to `Database Sessioni di Laurea` in navigation and its page heading.
- Preserved the existing tab keys and URLs.

## v2.3.1 - 2026-10-02

### Description
Refined standalone month capitalization and date-format examples.

### Type
Patch

### Notes
- Capitalized standalone month names in the public table and admin month filter while keeping month-year headings and dates lowercase.
- Standardized every date-format selector label to show an example followed by its format pattern, using 25/08/1998 as the reference date.
- Kept `DD/MM/YYYY` as the default and labeled the extended option `25 agosto 1998 (DD month YYYY)`.

## v2.3.0 - 2026-10-02

### Description
Added Italian month names and configurable date display formats.

### Type
Minor

### Notes
- Added date-format presets, including the Italian long format `1 settembre 2026`, with `DD/MM/YYYY` as the default.
- Applied the selected format to public calendar dates and admin repository dates.
- Made month names Italian in table, grid, and month-filter output regardless of the WordPress locale.
- Renamed the visible Grafica section to Formato while preserving existing appearance settings.
- Translated remaining plugin-interface labels, plugin description, and bundled example values into Italian.
- Kept native date-edit fields and imported/database date values unchanged.

## v2.2.25 - 2026-09-04

### Description
Removed the final parent-structure difference from the admin title rows.

### Type
Patch

### Notes
- Made Database Esami use the same direct shared heading structure as every other content card.
- Removed the remaining nested title wrapper and kept the shared title spacing rules.

## v2.2.24 - 2026-09-04

### Description
Unified admin title structure and removed parent layout offsets.

### Type
Patch

### Notes
- Replaced the remaining view-specific title wrapper usage with one shared heading class.
- Made the shared heading the direct first child of every content card, including Database Esami.
- Normalized title and description spacing with explicit heading rules.
- Moved the edit back-link outside the card so it cannot shift the title position.

## v2.2.23 - 2026-09-04

### Description
Corrected the remaining admin title alignment differences.

### Type
Patch

### Notes
- Anchored the Importazione heading to the same top edge as the other sections.
- Normalized navigation tab title height, alignment, and line-height.

## v2.2.22 - 2026-09-04

### Description
Standardized admin section title placement and removed confirmed dead code.

### Type
Patch

### Notes
- Routed every admin section heading through the shared section-intro wrapper.
- Removed unused admin and public CSS selectors.
- Removed the unused accent RGB variable and unused notice type metadata.

## v2.2.21 - 2026-09-04

### Description
Aligned Importazione section spacing with the other admin sections.

### Type
Patch

### Notes
- Restored the shared card padding for the Importazione title.
- Applied the shared section-intro wrapper used by the other tabs.
- Made the Browse/Import subform padding uniform on all sides.

## v2.2.20 - 2026-09-04

### Description
Corrected Importazione control rendering and balanced card spacing.

### Type
Patch

### Notes
- Centered the native Browse control text without flex rendering artifacts.
- Kept Browse and Import on one row with fixed shared control geometry.
- Reduced inner and outer vertical padding symmetrically.

## v2.2.19 - 2026-09-04

### Description
Corrected the final Importazione control rendering and vertical spacing.

### Type
Patch

### Notes
- Vertically centered Browse and Import on the same row.
- Replaced the flex-based native Browse button rendering that clipped its label.
- Matched control typography and reduced excess lower card space.

## v2.2.18 - 2026-09-04

### Description
Completed the Importazione control alignment and sizing cleanup.

### Type
Patch

### Notes
- Normalized Browse and Import typography, dimensions, padding, and width.
- Kept both controls on the same row with matching top alignment.
- Reduced inner and outer Importazione spacing while preserving the existing structure.

## v2.2.17 - 2026-09-04

### Description
Aligned Browse and Import on the same row and vertical edge.

### Type
Patch

### Notes
- Kept both controls side by side.
- Forced the Import button to use the same top alignment and control height as the file input.

## v2.2.16 - 2026-09-04

### Description
Aligned the Import button directly beneath the file control.

### Type
Patch

### Notes
- Removed the end alignment that pushed the Import button to the far edge.
- Kept the existing Importazione card structure and Browse alignment unchanged.

## v2.2.15 - 2026-09-04

### Description
Removed the unintended left gap before the Importazione Browse control.

### Type
Patch

### Notes
- Removed left and right padding from the file input container.
- Left the existing Importazione structure and all unrelated styles unchanged.

## v2.2.14 - 2026-09-04

### Description
Restored the original Importazione structure and corrected plugin author metadata.

### Type
Patch

### Notes
- Restored the original two-column import card and nested form panel.
- Kept only the existing file-control and button alignment corrections.
- Set the plugin author to `LatinoF`.

## v2.2.13 - 2026-09-04

### Description
Aligned Importazione with the shared admin card layout and Shortcode notice spacing.

### Type
Patch

### Notes
- Removed the nested Importazione panel background and border.
- Matched Importazione structure to the other admin sections.
- Removed the extra status-notice margin so it matches the Shortcode validation notice exactly.

## v2.2.12 - 2026-09-04

### Description
Placed action status messages inside their originating forms and sections.

### Type
Patch

### Notes
- Reused the Shortcode validation notice structure for graphics, import, database, and edit messages.
- Added section-specific transient storage only to preserve each message across its redirect.
- Removed the global notice slot that caused messages to appear outside their originating section.

## v2.2.11 - 2026-09-04

### Description
Corrected tab hover behavior, import control alignment, and status notice routing.

### Type
Patch

### Notes
- Kept tab hover static with text color only and no movement or animated transition.
- Aligned the file chooser and Import button in one consistent responsive layout.
- Scoped status notices to their originating admin tab so they cannot appear in another section.

## v2.2.10 - 2026-09-04

### Description
Corrected admin palette states, import layout, shadows, tabs, and notice styling.

### Type
Patch

### Notes
- Matched the version pill to the primary button accent.
- Added a static tab hover state without text movement.
- Changed shadows to neutral black and removed accent-colored shadow treatment.
- Rebuilt the import form layout for consistent desktop and mobile alignment.
- Normalized all WordPress notice variants to the derived notice palette.

## v2.2.9 - 2026-09-04

### Description
Removed WordPress table skinning and blue tab focus artifacts from the admin interface.

### Type
Patch

### Notes
- Removed `widefat striped` from the Database Esami table.
- Added complete derived styling for admin table rows, borders, hover state, and width.
- Replaced WordPress blue focus outlines on tabs with accent-colored focus styling.

## v2.2.8 - 2026-09-04

### Description
Removed remaining WordPress default colors from plugin-controlled sections.

### Type
Patch

### Notes
- Styled generic admin buttons, notices, file controls, form fields, and pagination with the derived palette.
- Prevented WordPress striped-table colors from leaking into admin and public calendar rows.
- Preserved all grouping, ordering, and data logic.

## v2.2.7 - 2026-09-04

### Description
Removed legacy hardcoded secondary palette values from the CSS fallbacks.

### Type
Patch

### Notes
- CSS fallback shades now derive from the master accent with `color-mix()`.
- Retained `#037aa4` only as the intentional default accent value.
- Removed hardcoded RGB shadow fallback usage.

## v2.2.6 - 2026-09-04

### Description
Made the complete palette derive from the selected accent without fixed legacy hue targets.

### Type
Patch

### Notes
- Derived deep, soft, row, surface, card, text, muted, line, border, and contrast colors from the accent.
- Removed fixed blue target influence from custom accent colors.
- Preserved existing grouping, ordering, and table rendering logic.

## v2.2.5 - 2026-09-04

### Description
Removed remaining independent white colors from the themed calendar and admin UI.

### Type
Patch

### Notes
- Added derived card and contrast colors to the shared accent palette.
- Applied those derived colors to public headers, cards, and admin headers/cards.
- Preserved all grouping and table data behavior.

## v2.2.4 - 2026-09-04

### Description
Corrected complete custom accent propagation and restored alternate group coloring.

### Type
Patch

### Notes
- Fixed mismatched palette keys that prevented custom derived colors from reaching the public calendar.
- Routed surfaces, borders, separators, text, and admin controls through derived palette variables.
- Restored the existing `calendari-row-alt` group coloring without changing grouping logic.

## v2.2.3 - 2026-09-04

### Description
Fixed custom accent palette propagation.

### Type
Patch

### Notes
- Corrected the shortcode renderer to use the shared derived palette keys.
- Applied derived surfaces and borders to the remaining themed CSS areas.
- Restored visible alternate-group coloring without changing table grouping logic.

## v2.2.2 - 2026-09-04

### Description
Corrected the derived table palette hierarchy.

### Type
Patch

### Notes
- Strengthened the outer table border using the accent-derived border color.
- Kept internal separators soft and maintained the reference blue row hierarchy.

## v2.2.1 - 2026-09-04

### Description
Completed the accent palette and per-field graphics reset implementation.

### Type
Patch

### Notes
- Applied the shared derived palette to the admin settings interface.
- Added working reset controls for border radius, font, and accent.
- Ensured table border colors are derived from the selected accent.

## v2.2.0 - 2026-09-04

### Description
Extended accent-based palette generation and added per-field graphics resets.

### Type
Minor

### Notes
- Derived table and admin setting borders from the selected accent.
- Applied the table palette to the administration settings interface.
- Added individual reset actions for border radius, font, and accent.
- Preserved `#037aa4` as the default accent.

## v2.1.0 - 2026-09-04

### Description
Simplified calendar color customization to a single accent color.

### Type
Minor

### Notes
- Kept the table header exactly equal to the selected accent.
- Derived soft, deep, row, and text colors automatically from the accent.
- Removed independent header, row, text, and secondary accent color controls.
- Set `#037aa4` as the default accent.

## v2.0.5 - 2026-09-04

### Description
Fixed the shortcode validation notice at its source.

### Type
Patch

### Notes
- Replaced the generic WordPress notice component with a dedicated form validation element.
- Removed the JavaScript repositioning workaround.
- Kept the validation element directly after the preview button in the form grid.

## v2.0.4 - 2026-09-04

### Description
Added a client-side fallback for the shortcode validation notice position.

### Type
Patch

### Notes
- Moves the validation warning after the preview button when it arrives through the generic admin notice path.
- Preserves the full-width builder notice styling.

## v2.0.3 - 2026-09-04

### Description
Fixed the shortcode validation notice appearing in the global admin notice area.

### Type
Patch

### Notes
- Prevented generic transient notices from rendering above the tabs on the Shortcode tab.
- Kept the missing-fields validation notice directly below `Genera anteprima`.

## v2.0.2 - 2026-09-04

### Description
Fixed the position of the shortcode builder validation notice.

### Type
Patch

### Notes
- Kept the missing academic-year and course-type notice directly below the preview button.
- Made the notice span the full builder form width.

## v2.0.1 - 2026-09-04

### Description
Simplified the administration panel labels and headings.

### Type
Patch

### Notes
- Removed redundant kicker labels from the admin sections.
- Renamed the preview heading to `Anteprima`.
- Renamed the graphics section to `Personalizzazione`.
- Renamed the repository heading to `Database Esami`.
- Simplified the import form labels and button text.
- Renamed the table corner control to `Border radius`.

## v2.0.0 - 2026-09-04

### Description
Separated exam-type column visibility from exam-type filtering in the shortcode builder and renderer.

### Type
Major

### Notes
- Replaced the combined `tipo_prova` shortcode parameter with `mostra_tipo_prova` and `filtro_tipo_prova`.
- Added independent `Mostra`/`Nascosta` column control and `Tutti`/`Orali`/`Scritte` filtering.
- Changed the generated shortcode display to a fixed-height readonly text input labeled `SHORTCODE`.
- Existing shortcodes using `tipo_prova` require regeneration with the new builder.

## v1.4.0 - 2026-09-03

### Description
Improved the shortcode builder with database-backed selections and content type handling.

### Type
Minor

### Notes
- Added the first `Tipologia` selector with `Esami` and `Laurea (WIP)` options.
- Replaced manual `AA_ID` and `TIPO_CORSO` fields with database-backed dropdowns.
- Limited course-type choices to values available for the selected academic year.
- Added a clear work-in-progress state for degree-session shortcodes.

## v1.3.3 - 2026-09-03

### Description
Corrected vertical text alignment in administration dropdowns.

### Type
Patch

### Notes
- Removed vertical padding from admin selects.
- Applied a compact line height so dropdown labels are vertically centered.

## v1.3.2 - 2026-09-03

### Description
Normalized the administration control dimensions.

### Type
Patch

### Notes
- Unified text inputs, dropdowns, numeric fields, file fields, and buttons at the text-field height.
- Aligned button content vertically within the shared control height.

## v1.3.1 - 2026-09-03

### Description
Corrected shortcode localization and value handling.

### Type
Patch

### Notes
- Translated all public calendar labels into Italian.
- Removed the legacy English shortcode aliases.
- Normalized generated course values and view values to lowercase.

## v1.3.0 - 2026-09-03

### Description
Restructured and redesigned the WordPress administration panel.

### Type
Minor

### Notes
- Added Shortcode, Database Esami, Database Sessioni di Laurea, Grafica, and Importazione tabs.
- Added visual shortcode generation, copy action, and server-side preview.
- Added saved graphics settings for table radius, palette, and font family.
- Translated the administration interface into Italian.
- Replaced the legacy administration styling with the calendar visual language.

## v1.2.11 - 2026-09-03

### Description
Applied the equal title spacing consistently on mobile.

### Type
Patch

### Notes
- Removed the mobile override that expanded the title gap to `2rem`.
- Kept the shared `1.15rem` spacing between title, pills, and table at all widths.

## v1.2.10 - 2026-09-03

### Description
Equalized spacing between the calendar title, CDS pills, and table.

### Type
Patch

### Notes
- Reduced the excessive title-to-table spacing.
- Reused the same gap between title, pills, and table.
- Avoided rendering an empty pill container when pills are not applicable.

## v1.2.9 - 2026-09-03

### Description
Refined calendar heading and table header presentation.

### Type
Patch

### Notes
- Reduced the calendar title size and explicitly applied Nunito.
- Removed the `Exam sessions` label while preserving CDS pills.
- Removed table-header letter spacing.

## v1.2.8 - 2026-09-03

### Description
Matched the table header and Exam date typography.

### Type
Patch

### Notes
- Set both table headers and Exam date to the requested `700` weight and matching size.
- Kept Month at `700` and the remaining table content at regular weight.
- Removed the unrequested `800` adjustment.

## v1.2.7 - 2026-09-03

### Description
Increased the visual weight of the required bold table elements.

### Type
Patch

### Notes
- Set headers, Month, and Exam date to weight `800`.
- Kept Exam type, Booking window, and Venue at regular weight.

## v1.2.6 - 2026-09-03

### Description
Explicitly preserved bold weight for table headers.

### Type
Patch

### Notes
- Protected table header weight from theme overrides.
- Kept the intended bold set limited to headers, Month, and Exam date.

## v1.2.5 - 2026-09-03

### Description
Made table font weights deterministic against theme overrides.

### Type
Patch

### Notes
- Explicitly enforced bold weight for Exam date.
- Explicitly kept Exam type, Booking window, and Venue regular weight.
- Preserved bold weight for Month and table headers.

## v1.2.4 - 2026-09-03

### Description
Adjusted table typography to limit bold text to key fields.

### Type
Patch

### Notes
- Kept table headers bold.
- Made Month and Exam date bold.
- Set Exam type, Booking window, and Venue to regular weight.

## v1.2.3 - 2026-09-03

### Description
Corrected table corner rendering after proportional scaling.

### Type
Patch

### Notes
- Moved the table border and radius to the overflow wrapper.
- Removed conflicting radius and border rendering from the transformed table.
- Accounted for the wrapper border in the scaled height calculation.

## v1.2.2 - 2026-09-03

### Description
Improved table fit and removed the duplicated table background surface.

### Type
Patch

### Notes
- Removed the nested appeal background behind the table.
- Kept table content on single lines without horizontal scrolling.
- Added proportional table scaling when the available width is smaller than the table.
- Recalculated the wrapper height after scaling to prevent clipped content.

## v1.2.1 - 2026-09-03

### Description
Corrected calendar table grouping and exam-type column placement.

### Type
Patch

### Notes
- Grouped table bodies by month and `TIPO_PROVA`, not by booking window.
- Placed `TIPO_PROVA` as the second table column with group-level rowspan.
- Kept booking-window rowspans inside each type group without using them as group boundaries.

## v1.2.0 - 2026-09-03

### Description
Added optional exam-type data and shortcode display/filter modes.

### Type
Minor

### Notes
- Added optional `TIPO_PROVA` import, storage, validation, and admin editing.
- Accepted non-empty exam types are `Orale` and `Scritta`.
- Added case-insensitive shortcode modes for showing all types or filtering by type.
- Restored the active CSS to the pre-v1.1.8 state.

## v1.1.8 - 2026-09-03

### Description
Prevented theme CSS from reintroducing unwanted calendar cell borders.

### Type
Patch

### Notes
- Added a scoped high-priority reset for table body cell borders.
- Preserved only the plugin-controlled full-width group separators.
- Protected table border-collapse and header border behavior from theme overrides.

## v1.1.7 - 2026-09-03

### Description
Rebuilt grouped table separators to eliminate cell-border artifacts.

### Type
Patch

### Notes
- Rendered each booking-window group in its own table row group.
- Removed borders from spanning cells.
- Added one continuous divider between booking groups.

## v1.1.6 - 2026-09-03

### Description
Matched the reference table cell structure and border behavior.

### Type
Patch

### Notes
- Replaced body month header cells with reference-compatible data cells.
- Removed intermediate borders inside grouped rows.
- Applied borders only to spanning cells and booking-group boundaries.
- Removed the final-row border beneath the table content.

## v1.1.5 - 2026-09-03

### Description
Corrected grouped table borders to match the reference layout.

### Type
Patch

### Notes
- Removed intermediate borders inside multi-row booking groups.
- Kept borders on group boundaries and spanning cells only.
- Preserved clean borders for multi-group months such as November.

## v1.1.4 - 2026-09-03

### Description
Aligned month row spans and group borders with the reference calendar layout.

### Type
Patch

### Notes
- Rendered one month cell per booking-window group.
- Corrected multi-group months such as November.
- Restored clean group-end borders across all table cells.

## v1.1.3 - 2026-09-03

### Description
Fixed grouped rendering for multiple exam dates within the same month.

### Type
Patch

### Notes
- Added month row spans for consecutive records in the same month.
- Added booking-window row spans for records sharing the same booking dates.
- Kept each exam date and venue on its own row.

## v1.1.2 - 2026-09-03

### Description
Fixed imports containing multiple exam dates in the same month.

### Type
Patch

### Notes
- Included `DATA_ESAMI` in the record identity.
- Added a safe database migration from the previous four-field identity.
- Preserved update behavior for the same course and exam date.

## v1.1.1 - 2026-09-03

### Description
Fixed multi-venue rendering for imported calendar records.

### Type
Patch

### Notes
- Split semicolon-, comma-, and line-break-separated venues into separate lines.
- Applied the venue formatting consistently in table, grid, and admin output.
- Preserved the original stored venue value.

## v1.1.0 - 2026-09-03

### Description
Added venue support to imported and rendered calendar records.

### Type
Minor

### Notes
- Added the `SEDE` field to the repository and database migration.
- Added venue import support for CSV and XLSX files.
- Added venue editing and display in the admin repository and shortcode.
- Preserved compatibility with legacy seven-column imports.

## v1.0.1 - 2026-09-03

### Description
Refined the public calendar presentation to match the approved manual design.

### Type
Patch

### Notes
- Made the table the default shortcode view.
- Added the Nunito, blue, teal, and light-blue visual system.
- Added scoped CSS to reduce theme-style interference.
- Limited CDS ID pills to Master, CO, and CP calendars.
- Removed CDS ID from public output for other calendar types.

## v1.0.0 - 2026-09-03

### Description
Initial release of the Calendari WordPress plugin.

### Type
Minor

### Notes
- Added a custom calendar repository with a composite record identity.
- Added CSV and XLSX imports with validation and insert-or-update behavior.
- Added an admin repository for searching, editing, and deleting records.
- Added the `[calendari]` shortcode with table, grid, and combined views.
