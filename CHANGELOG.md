# Changelog

## 1.1.4 - 2026-12-31

- Import Google Fonts families and their licenses into the local font library.
- Show saved profiles and bundled templates in tables, and create profiles from templates in a dedicated dialog.
- Update the active profile with the current design after confirmation.
- Fix favicon rendering, the sidebar overview icon, and the header color save message.
- Update the German and English design profile guides.

## 1.1.3 - 2026-12-23

- Added English user and technical guides for RoWa Canvas and RoWa Canvas Admin alongside the German editions.
- Added an optional `examples/userstyle.css` with reusable WRAP layouts for card grids and banners.
- Added distinct icons for the WRAP `question` and `recommendation` variants.
- Aligned section edit buttons to the right and placed the wiki logo beside the title.
- Added a logo picker for images already uploaded to the Media Manager.
- Improved contrast for the sitemap icon, the editor's Save hint, and inline code.

## 1.1.2 - 2026-12-22

- Restored spacing between the icon and text in RoWaWorld's WRAP info boxes.
- Moved the CSV bulk import below both user forms and aligned wrapped lines in the form notes.
- Made the Media Manager file picker visible in both color modes and added a keyboard focus indicator.
- Kept upload error messages visible for failed uploads only.
- Restored distinct thumbnail and list layouts in the Media Manager.

## 1.1.1 - 2026-12-14

- Improved text contrast for the WRAP variants `help`, `todo`, `download`, `hi`, `lo`, `em`, `safety`, and `button` in the affected color modes.

## 1.1.0 - 2026-12-13

- The widget library opens a dialog for creating and editing widgets. Templates are listed in a sortable, filterable table. The "HTML and CSS" template includes a short example.
- The color palette library includes built-in palettes for light and dark mode. Custom palettes can be managed separately for each mode and applied directly.
- Page Information widgets store display options individually. Existing widgets inherit their previously effective settings once.
- The header logo links to the wiki home page. DokuWiki's section edit button adapts to light and dark mode.
- Fixed the import of older backups and design profiles for the current template version.

## 1.0.6 - 2026-12-11

- DokuWiki's native section edit button has consistent styling in light and dark mode.
- The button uses Bootstrap color variables and has visible hover and keyboard focus states.

## 1.0.5 - 2026-12-11

- The updated package date enables updates through the DokuWiki Extension Manager.

## 1.0.4 - 2026-12-10

- The main DokuWiki configuration correctly displays the default values for the base and fallback fonts.
- Backups from 1.0.2 and 1.0.3 and design profiles exported from 1.0.3 can still be imported.

## 1.0.3 - 2026-12-10

- The tabs follow the setup workflow. Device settings from the former **Layout** tab are now under **Layout Areas**. Color and typography settings are organized by the six layout areas.
- Clearer cards make it easier to edit the tagline, copyright, and search settings. The Media Manager link in the logo card uses the DokuWiki URL.
- The **Page Information** widget shows details about the current wiki page. Widgets can be enabled and disabled directly in the list.
- The Extension Manager and footer icons adapt to the selected color mode. ZIP export is available for backups whose resources are available.

## 1.0.2 - 2026-12-09

- The template configuration separates content element settings, layout area styling, and placement within the page layout.
- The area cards in the page layout group placement, order, and visibility by device. Depending on its placement, the table of contents appears as an overlay below the information area, above the content, or in the sidebar.
- The footer supports one to five named columns. Content can be assigned directly to a column and moved between columns. Reducing the number of columns requires a destination for content in the columns being removed. A preview shows the footer at three device widths.
- The admin user guide describes the new cards and how the previous footer layout is carried over.

## 1.0.1 - 2026-12-09

- The template configuration organizes its nine tabs into collapsible cards. Tables make it easier to compare settings. Light and dark palettes appear side by side when there is enough room.
- The widget library, sidebar modules, design profiles, and backup list show the most important information and actions first. Detailed fields can be expanded as needed.
- The Layout tab and admin user guide explain the device-specific sidebar and footer layouts and the alignment of the content block.
- The admin interface and Media Manager adapt to the selected color mode. The table of contents and design profile comparison are easier to read.

## Development since commit 21246dd

- The footer appears only on devices where it has content to display. The primary native action for editing or creating a page appears once. Users with read-only access can still view the page source from the page tools.
- Wiki error views for HTTP 403 and 404 provide a link to the home page and context-specific navigation back. Static Apache error pages for HTTP 403, 404, and 500 can be configured per installation.
- Native wiki underlining is visible on screen and in print. Bootstrap cards use dark text on a white background when printed.
- The external media confirmation can be dismissed with Escape. Focus returns to the button that enables the media.
- The home icon has an unambiguous accessible name in breadcrumbs and the page trail. The backup list labels the filter actions Apply and Reset.
- When the sidebar is hidden for a device, the native login, logout, and administration links remain available in the header.
- Gallery, design profile, and backup status messages were checked in the local wiki with Windows Narrator.
- Visual checks in light and dark mode cover notice boxes, images and galleries, instructions, source code, tables, links, and multimedia.
- File links can display file size and format subject to access permissions. Extended wiki blocks support images, instructions, tables, and external media with two-click activation.
- All nine configuration tabs use a shared template for form feedback. Technical installation checks cover the template and admin plugin separately.

## 0.1.0 - Development baseline from 2026-11-30

The technical name and initial version are recorded in `template.info.txt`. The release decision is tracked separately from technical package validation.
