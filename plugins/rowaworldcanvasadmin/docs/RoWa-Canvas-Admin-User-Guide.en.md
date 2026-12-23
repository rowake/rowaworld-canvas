# RoWa Canvas Admin - User Guide

[Deutsch](RoWa-Canvas-Admin-Benutzerhandbuch.md) · [Technical Guide](RoWa-Canvas-Admin-Technical-Guide.en.md)

This guide is for wiki administrators and editors. Editors can use Canvas markup on pages they have permission to edit.

## Open template configuration

1. Sign in to DokuWiki with an administrator account.
2. Open **Admin** under **User tools** or in the corresponding wiki menu.
3. Select **Template configuration (rowaworldcanvas)** under **Additional Plugins**.
4. Use the tab bar to open the section you need.

DokuWiki also provides a separate template styling editor and a general configuration manager. Before changing several areas, create a backup. Preview the changes, then check saved settings on a wiki page and the affected device classes. Protected values are set in DokuWiki's protected configuration.

## Contents

- [General](#general)
- [Content elements](#content-elements)
- [Layout areas](#layout-areas)
- [Page layout](#page-layout)
- [Navigation](#navigation)
- [Colors](#colors)
- [Typography](#typography)
- [Design profiles](#design-profiles)
- [Backups](#backups)
- [CSS selectors for configuration settings](#css-selectors-for-configuration-settings)
- [Show page information in the footer](#show-page-information-in-the-footer)
- [Set up a footer with multiple columns](#set-up-a-footer-with-multiple-columns)
- [Create a navigation menu and assign it to the footer](#create-a-navigation-menu-and-assign-it-to-the-footer)
- [Create a text widget and assign it to the footer](#create-a-text-widget-and-assign-it-to-the-footer)
- [Create a link list widget and assign it to the footer](#create-a-link-list-widget-and-assign-it-to-the-footer)
- [Create an image widget and assign it to the footer](#create-an-image-widget-and-assign-it-to-the-footer)
- [Create an HTML and CSS widget and assign it to the footer](#create-an-html-and-css-widget-and-assign-it-to-the-footer)
- [Show copyright and tagline in the footer](#show-copyright-and-tagline-in-the-footer)
- [Show the logo in the footer](#show-the-logo-in-the-footer)
- [Set footer visibility on desktops, tablets, and phones](#set-footer-visibility-on-desktops-tablets-and-phones)
- [Hide the footer on selected pages, in namespaces, or for user groups](#hide-the-footer-on-selected-pages-in-namespaces-or-for-user-groups)
- [Examples for administrators and editors](#examples-for-administrators-and-editors)
- [Complete settings reference](#complete-settings-reference)

## General

The **General** tab controls which details appear beside local file links and what is included when a wiki page is printed. As an administrator, open **Admin → Template configuration → General**.

### Show the file format and size

1. Open **File links**.
1. Choose whether to show or hide **Show file format on local file links** and **Show file size on local file links**.
1. Click **Save settings**, then open a wiki page that contains a file link.

Upload a PDF in the Media Manager to try this out. Replace the media ID in the following DokuWiki example with the ID of your file.

```text
{{:handbuch:abholschein.pdf|Collection slip}}
```

When both options are enabled, you might see **Collection slip** followed by `(PDF, 20 KB)`. The size depends on the file. RoWa Canvas adds these details to links to existing local files that the reader can access. External links and files the reader cannot access are displayed without these details.

### Configure the print view

1. Open **Print view**.
1. Choose whether to include **Logo in print**, **Last modified date in print**, and **Source URL in print**. The logo option requires an available wiki logo.
1. For the last modified date, source URL, and copyright notice, choose **In the print header** or **Below the page content**.
1. To add a custom notice, enter it in **Custom print copyright text**, then click **Save print options**.

```text
© Example Editorial Team
```

If you leave the field blank, the print view uses the copyright text from the footer. If there is no footer copyright text, it displays the copyright symbol and the wiki title.

Open a regular wiki page and choose **Print page** from the page tools, or open your browser's print preview. Check that the selected details appear where you expect them. **Use default values** fills the form with the defaults. Click **Save print options** to apply them.

### Open the widget library

The **Widget library** link below the settings takes you directly to the library on the [Content elements](#content-elements) tab.

## Content elements

As an administrator, open **Admin → Template configuration → Content elements** to edit the elements and their settings. To assign an element to an area or change which devices show it, open [Page layout](#page-layout). Each area lists the elements available for assignment.

### Settings overview

| Group | Settings | What you can configure |
| --- | --- | --- |
| Wiki identity | Wiki title | Set the wiki name that appears in places such as the browser tab. |
| Wiki identity | Logo | Use the DokuWiki logo, select an image from the Media Manager, or choose a logo from a design package when one is available. |
| Wiki identity | Tagline | Enter a short description of the wiki. Leave the field blank to remove the tagline. |
| Wiki identity | Copyright | Set the text, an optional link, and the year. |
| Navigation and users | Search | Configure the search field or icon, placeholder text, live suggestions, and defaults for full-text search. |
| Navigation and users | Page path and recently visited pages | Configure breadcrumbs and browsing history, including the number of recently visited pages and whether navigation stays visible while scrolling. |
| Navigation and users | Page index and page tree | Configure labels, sorting, namespace depth, and excluded pages or namespaces. |
| Navigation and users | Navigation menus | Create, edit, and reorder menus and menu items. |
| Navigation and users | Site, page, and user tools | Show or hide groups and individual tools and adjust their appearance. Available actions also depend on DokuWiki permissions. |
| Navigation and users | Login display | Choose whether signed-in users see their login name. |
| Article and supplementary content | Wiki article | Configure typographic substitutions and the heading level for section editing. Edit the article text on the wiki page itself. |
| Article and supplementary content | Table of contents | Set the minimum number of headings, choose heading levels, and configure how the table of contents behaves. |
| Article and supplementary content | Included wiki page | Set the page name, heading, icon, and whether the included page can be expanded or collapsed. |
| Article and supplementary content | Widget library | Create and manage reusable text, link list, image, HTML and CSS, and page information widgets. |
| Page information and messages | Page information | Choose whether to show the page name, last edit, and editor, and configure how they appear in the footer. |
| Page information and messages | Success and error messages | Set message colors for light and dark modes. These settings are also available on the **Colors** tab. |

### Example 1 - Save a tagline

Open **Tagline**, enter a short line, and click **Save settings**. You can use this example:

```text
Collecting and sharing knowledge
```

To display the tagline in the footer, see [Show copyright and tagline in the footer](#show-copyright-and-tagline-in-the-footer). To add a logo, see [Show the logo in the footer](#show-the-logo-in-the-footer).

### Example 2 - Check the table of contents

1. Open **Table of contents**. In the DokuWiki settings, set the minimum number of headings to **3**, the first level to **1**, and the last level to **3** for this test. These settings apply to the entire wiki.
1. Enable the option to show the table of contents on wiki pages and click **Save table of contents**. In **Page layout**, check that the table of contents is assigned to an area and visible on the device you are testing.
1. Save the following DokuWiki markup on a test page. Open the page and check that each table of contents link jumps to the corresponding section.

```text
====== Wiki handbook ======

===== Introduction =====
This guide explains how to use the wiki.

===== Getting started =====
Create your first wiki page.

==== Edit a page ====
Open the page and click Edit.

===== Help =====
Find more information here.
```

### Example 3 - Create a notice widget

Open **Widget library → New widget**. Name the widget **Editorial notice** and select **HTML and CSS**. Copy the first block into **Text** and the second into **CSS for this widget**.

```html
<p>Found an error? Send the editors a link to this page.</p>
```

```css
color: #24292f;
background-color: #fff3cd;
padding: 12px;
```

Check the preview, click **Create widget**, and confirm that **Active** is checked in the library. Then follow [Create an HTML and CSS widget and assign it to the footer](#create-an-html-and-css-widget-and-assign-it-to-the-footer) to assign the widget. For a notice without custom formatting, see [Create a text widget and assign it to the footer](#create-a-text-widget-and-assign-it-to-the-footer).

## Layout areas

As an administrator, open **Admin → Template configuration → Layout areas** to set the width, spacing, and visibility of the wiki page and its areas. To add a menu or widget to an area, use [Page layout](#page-layout).

### Settings overview

| Panel | What you can configure |
| --- | --- |
| Entire page | Device breakpoints and the overall layout width, with optional widths for individual device classes. |
| Header | Visibility and spacing of the area that contains the wiki title, logo, and other assigned elements. |
| Header navigation | Visibility of the menu bar between the header and the information area. |
| Information area | Visibility and spacing. Success and error messages still appear above the content when needed. |
| Content area | Article width, alignment, and spacing. The device settings under **Additional content** control supplementary elements. The wiki article remains visible. |
| Sidebar | Visibility, position, width, spacing, and behavior when scrolling, expanding, or collapsing. |
| Footer | Spacing, behavior, rules for hiding the footer, and the number and device visibility of its columns. |

### Example 1 - Set device breakpoints and overall width

1. Open **Entire page → Device breakpoints**. Enter whole pixel values from **320** to **2560**. The desktop breakpoint must be higher than the tablet breakpoint.
1. For this example, keep **Tablet starts at (px)** at **768** and **Desktop starts at (px)** at **992**. The layout follows the browser window width. Narrowing the window on a desktop computer can switch the wiki to the tablet or phone layout.
1. Use **Global overall width in pixels (0 for full width)** to limit the width of the entire page layout. Under **Overall width by device**, you can use the global setting, choose full width, or set a custom maximum width for each device class.

This PHP example illustrates how the default breakpoints classify a browser window. Change the actual values in the configuration interface.

```php
$windowWidth = 820;
$tabletStartsAt = 768;
$desktopStartsAt = 992;

if ($windowWidth >= $desktopStartsAt) {
    $device = 'Desktop';
} elseif ($windowWidth >= $tabletStartsAt) {
    $device = 'Tablet';
} else {
    $device = 'Phone';
}
// At 820 pixels, the result is "Tablet".
```

### Example 2 - Center a narrower article

1. Open **Content area**. Turn off full content width. Under **Content width by device → Desktop**, select **Custom maximum width** and enter **800 px**.
1. Set **Content block alignment by device → Desktop** to **Center**. This positions the entire block. The text within the article keeps its current alignment.
1. Expand **Content spacing by device** if needed. Horizontal padding adds space between the content and the block edges. Vertical margins add space between the block and the areas above and below it.
1. Select a sample width in **Content width preview** and click **Save layout**. Open a wiki page in a wide browser window to check the result. If less space is available, the block stays within the available width.

```text
Entire page  → Global overall width              1200 px
Content area → Full content width               Off
Content area → Content width by device: Desktop Custom maximum width, 800 px
Content area → Content block alignment: Desktop Center
```

### Check the sidebar and footer

Under **Sidebar → Sidebar position by device**, set **Desktop** to **Right**, for example. To use the position from the general sidebar settings, select the option to inherit it. Click **Save layout**. If the sidebar should appear on a particular device, also check its visibility and device mode.

The **Footer** has separate save buttons for behavior and columns. Use the footer settings to configure multiple columns, adjust visibility by device, or hide the footer for selected pages, namespaces, and user groups.

## Page layout

As an administrator, open **Admin → Template configuration → Page layout**. Each panel shows the content elements assigned to that area. Manage text, menus, and widgets under [Content elements](#content-elements). To control the visibility of entire areas or set the number of footer columns, use [Layout areas](#layout-areas).

### Layout areas at a glance

| Area | Typical task |
| --- | --- |
| Header | Arrange the wiki title, logo, search, or a widget. |
| Header navigation | Add a navigation menu and set its visibility by device. |
| Information area | Set device visibility for the page path and recently visited pages. A table of contents assigned here opens as an overlay below the information area. Messages appear above the content when needed. |
| Content area | Arrange supplementary elements below the wiki article. A table of contents assigned here appears above the content. The article has a fixed position. |
| Sidebar | Arrange modules such as the page index, tools, menus, and table of contents. Search, logo, tagline, and copyright appear at the top when assigned. |
| Footer | Assign content elements to a specific column and arrange them within that column. |

### Example 1 - Add a notice to the header

Under **Content elements → Widget library**, create an active text widget called **Editorial notice**. You can paste this text into the widget:

```text
Questions about a wiki page? Send the editors a link.
```

1. Open **Page layout → Header**. Under **Add content element**, select **Editorial notice** and click **Add**.
1. Set **Header arrangement** to **Vertical** to stack the elements and click **Save arrangement**. With **Horizontal**, the elements appear side by side where space permits.
1. Use the arrows to move the widget to the desired position. Clicking an arrow saves the new order for all devices.
1. To show the notice only on desktops, leave only **Desktop** checked in its row and click **Save visibility**.

Click **Remove** to remove the assignment. The widget remains in the library. If a widget is missing from the list of available elements, check whether it is active and published.

### Example 2 - Open the table of contents below the information area

First, enable the table of contents under **Content elements → Table of contents**. Open **Page layout → Information area** and select **Table of contents** under **Add content element**. If it is already listed in the assignment table, you can edit its device visibility there.

Check the result on a page with several headings. The second example in [Content elements](#content-elements) provides test markup you can copy. Assigning the table of contents to the **Content area** places it above the article. In the **Sidebar**, you can position it among the movable modules. When you change its location, check the assignment for every device class where it should appear.

### Example 3 - Assign content to a footer column

Under **Layout areas → Footer**, configure at least one column. Open **Page layout → Footer** and expand the desired column. Select **Copyright** under **Add content element** and click **Add**. If there are multiple columns, you can choose a destination column for an existing item and click **Move**.

This JSON example illustrates what an assignment to the second column can look like for desktop and tablet. Set the values in the configuration interface.

```json
{
  "count": 2,
  "managed": true,
  "assignments": { "copyright": 2 },
  "visibility": { "copyright": ["desktop", "tablet"] }
}
```

The copyright appears when both the footer and its column are visible on the device. See [Set up a footer with multiple columns](#set-up-a-footer-with-multiple-columns) and [Set footer visibility on desktops, tablets, and phones](#set-footer-visibility-on-desktops-tablets-and-phones) for the related settings.

## Navigation

As an administrator, open **Admin → Template configuration → Navigation**. The tab provides shortcuts to navigation menus, the table of contents, and header navigation. Select the panel for your task, then edit and save the settings on the destination tab.

| Panel on the Navigation tab | Destination |
| --- | --- |
| **Navigation menus** | [Content elements](#content-elements) → **Navigation menus**. Create menus and edit their links. |
| **Table of contents** | **Content elements → Table of contents**. Choose the heading levels, minimum number of headings, and behavior. |
| **Assign menus to header navigation** | [Page layout](#page-layout) → **Header navigation**. Assign menus and set their order and device visibility. |
| **Header navigation visibility** | [Layout areas](#layout-areas) → **Header navigation**. Choose which devices show the entire area. |

### Example - Create a header navigation menu

1. On the **Navigation** tab, click **Navigation menus**. Enter **Handbook navigation** as the **Menu name** and click **Create menu**.
1. Expand the menu and check that it is **Active**. In the form below the existing entries, enter **Handbooks** as the **Link text**. Select **Wiki page** as the **Link type**, then paste this page ID into the destination field:

```text
canvas_handbuch:de:start
```

1. Leave **Parent entry** set to **Top level** and click **Add entry**.
1. Add a second entry called **External help**. Select **External link** and enter a complete HTTP or HTTPS address. Replace this placeholder with the actual address of the help page:

```text
https://example.org/hilfe
```

The JSON below illustrates the same two entries. Use the menu form to create and edit them.

```json
[
  {
    "id": "handbuch-navigation",
    "title": "Handbook navigation",
    "active": true,
    "entries": [
      { "id": "handbuecher", "label": "Handbooks", "type": "wiki", "target": "canvas_handbuch:de:start" },
      { "id": "hilfe", "label": "External help", "type": "external", "target": "https://example.org/hilfe" }
    ]
  }
]
```

### Assign and test the menu

1. On the **Navigation** tab, click **Assign menus to header navigation**. Under **Add content element**, select **Handbook navigation** and click **Add**.
1. For this example, show the menu on **Desktop** and **Tablet**. Clear the **Phone** checkbox and click **Save visibility** in the menu's row.
1. Under **Navigation → Header navigation visibility**, check that the entire area is visible on desktop and tablet. Click **Save layout** if you change these settings.
1. Open a wiki page and check the menu at different window widths. The **Handbooks** link should open the overview. Readers need permission to view the linked wiki pages.

You can assign the same menu to the sidebar or a footer column. See [Create a navigation menu and assign it to the footer](#create-a-navigation-menu-and-assign-it-to-the-footer) for the footer workflow. For a table of contents example, see [Content elements](#content-elements).

## Colors

As an administrator, open **Admin → Template configuration → Colors**. Start with the color mode and base colors. To adjust a single area, such as the footer, open its layout color panel.

### Settings overview

| Panel | What you can configure |
| --- | --- |
| Color mode | Choose the available modes, the default mode, and whether readers can switch modes. |
| Base colors | Set primary, secondary, text, background, and border colors for light and dark modes. |
| Layout area colors | Set colors for the header, header navigation, information area, content area, sidebar, and footer. |
| Signal colors | Set colors for information, success, warning, and error messages. Use the preview to check how well text and icons stand out against each background. |
| Element colors | Set colors for individual elements such as links, tables, buttons, input fields, and code blocks. |

### 1. Set the color mode

Open **Color mode**. Under **Available color modes**, enable the modes you want to offer. **Automatic** follows the browser or operating system color preference. Keep at least one mode enabled and select an enabled mode as the **Default color mode**.

Use **Allow personal color mode** to let readers choose their own mode. **Show the color mode switch** adds a selector to wiki pages when personal choice is enabled and at least two modes are available. Click **Save color mode**, then open a regular wiki page and check that it offers the expected options.

### 2. Set base colors for light and dark modes

Open **Base colors** and use the color picker or enter a value in `#RRGGBB` format. Choose a background and text color for **Light** and **Dark**. To try the following example, copy the color values into the corresponding fields.

```css
/* Light */
.example-light {
    background-color: #F4F7FB;
    color: #243247;
}

/* Dark */
.example-dark {
    background-color: #18212B;
    color: #EAF0F6;
}
```

The CSS property `background-color` corresponds to **Background color**, and `color` corresponds to **Text color**. An empty field uses the Bootstrap default. Use the reset control next to a field to restore its default. Check the sample text in both previews and click **Save base colors**.

### 3. Give the footer its own colors

Open **Layout area colors → Footer layout colors**. Enter the following values in **Background color** and **Link color**. Leave the other fields blank to inherit the base colors for the respective mode.

```text
              Background    Link
Light         #E8EEF6        #174A87
Dark          #101820        #9BC4FF
```

Click **Save footer colors** and check that the footer text, links, and icons are easy to see in both modes. **Inherit base color** clears the selected field. Save again to apply the inherited color.

In the **Header navigation layout colors** and **Info area layout colors** panels, an empty field uses the previous shared navigation color if one is set. Otherwise, it uses the base color for the current mode.

## Typography

As an administrator, open **Admin → Template configuration → Typography** to set the font family, size, and spacing for your wiki. Start with the base font, then adjust individual areas or elements as needed.

### Settings overview

| Panel | What you can configure |
| --- | --- |
| Base font | Choose the font family and fallback font, and review the preview. The **Base typography** panel includes settings for size, weight, spacing, and text alignment, with optional values by device. |
| Headings | Set the font and spacing for each heading level from **H1 through H6**. You can also add a rule below a heading. |
| Typography in layout areas | Set the typography for the header, header navigation, information area, content area, sidebar, and footer. The header has separate settings for the wiki title and tagline. |
| Typography for page elements | Set the typography for elements such as menu links, article links, buttons, tables, lists, quotations, forms, code, notices, and captions. |
| Check and manage custom fonts | Validate and store your own font files and manage the available font faces. |

### 1. Choose a font family and fallback font

Open **Base font** and select **Source Sans 3 (bundled)**, for example. You can leave **Fallback font** set to **Automatic** or choose a specific fallback. The fallback is used if the selected font is unavailable or lacks a character.

Compare regular, bold, and italic text in the preview, then click **Save base font**.

### 2. Adjust the size and spacing of body text

Under **Base font**, expand **Base typography**. In **Base values**, try **1.05** for the base font size on wide screens, **400** for font weight, **1.65** for line height, and **1.2** for paragraph spacing. A line height of 1.65 is 1.65 times the font size. The `rem` unit is relative to the browser's root element font size.

This CSS example shows how the values work together. In the template configuration, enter only the numbers in the corresponding fields.

```css
.example-text {
    font-size: 1.05rem;
    font-weight: 400;
    line-height: 1.65;
}

.example-text p {
    margin-block-end: 1.2rem;
}
```

To try a fixed font size on phones, open **Values by device** and enter **0.95** for **Phone font size (rem)**. Empty device fields use the base values. Without a font size override for the device, the base font size scales with the browser window width.

Click **Save base typography** and compare the wiki page in a narrow and a wide browser window. **Use defaults** fills the form with its default values. Save again to apply them.

### 3. Check headings on a wiki page

Open **Headings**. For this example, enter **2.2** for the H1 **Font size (rem)** and **1.6** for H2. Leave the other settings at **Default** or blank to use the defaults for each level. Check the preview and click **Save headings**.

Use the following DokuWiki markup on a test page to compare headings, body text, and inline code.

```text
====== Check wiki typography ======

This paragraph contains **bold** and //italic// text.

===== Subheading =====

This paragraph shows the space after the heading.
The value ''1.65'' appears as inline code.
```

To change the appearance of an individual area or element, open **Typography in layout areas** or **Typography for page elements** and save in the relevant panel. For example, you can set a different font for menu links or code while the other content still uses the base font.

### Use a custom font file

Open **Check and manage custom fonts**. Select a WOFF2, WOFF, or TTF file up to 8 MiB and click **Check file**. To use **Store checked font**, provide a font name and license information and make sure the file passes the decoding check. You can then select the font under **Base font** or another typography setting. Add other faces from the same font family to provide bold or italic styles.

## Design profiles

As an administrator, open **Admin → Template configuration → Design profiles**. A design profile captures the wiki's design settings. You can compare it with the current design, open a live preview, and later apply the entire profile or selected sections.

### Settings overview

| Panel | What you can do |
| --- | --- |
| Saved design profiles | View profiles as a list or as cards, compare them, manage them, and export them. |
| Create profile from current design | Save the current design settings under a new name. |
| Bundled design templates | Start a new profile from a template such as **Default** or **Compact**. |
| Custom design templates | Use a saved design as the starting point for more profiles. |
| Import design profiles | Check a JSON file or ZIP package and save the profiles it contains. |
| Design profile scope | See which settings a profile stores and which local resources it references. |

### 1. Save the current design as a profile

Open **Create profile from current design**. Enter a **Profile name**, such as **Before changing the colors**. Optionally add a description or the wiki media ID of a preview image you have uploaded. Click **Save current design**. The new profile appears under **Saved design profiles**.

Use **Edit or copy profile** to update the details, create a copy or design template, or protect an important profile from deletion. **Set as default** marks the profile in the list. To apply its design settings, open the comparison.

### 2. Compare differences and apply selected settings

1. Click **Compare with current design** for the profile you want to check. Expand a section that has differences. The table shows the **Current value** and the **Saved value**. Protected settings are listed separately.
1. Open **Live preview** if needed. Choose a device class and color mode to view both designs on the same sample page. Comparing and previewing leave the active settings as they are.
1. To apply only the colors, for example, select **Colors** under **Select design sections**. Confirm your selection and click **Apply selected sections**. Use **Activate profile globally** to apply all profile settings when the entire profile can be applied.

Before applying the profile, RoWa Canvas creates a backup on the [Backups](#backups) tab. You can also find backups of settings outside the scope of design profiles there. Open **Design profile scope** to see which settings a profile includes.

### 3. Export and import profiles

Under **Saved design profiles**, select the profiles you want to export. Expand **Export selected profiles** and click **Download selection as JSON**. The JSON file contains design settings and resource references. To include available font or logo files, open **ZIP with resources** and review the selected resources and their licensing information.

On the destination wiki, open **Import design profiles**, select the file, and click **Check file**. Review the names and notices in the import preview. If a profile name is already in use, enter a different name. For ZIP packages, also review the included resources. **Save profiles** adds the imported profiles to the list. You can then compare them and apply their settings as needed.

### Code example - A small profile for version 1.0.3

This example sets the overall width to **1200 pixels** and the light base background color to **#F4F7FB**. Save the block as `compact-design-profile.json`, then open it with **Check file**. The example is for template version **1.0.3**. For a different version, use an export from that version of the template.

```json
{
  "format_version": 1,
  "template": "rowaworld_canvas",
  "kind": "design_profiles",
  "profiles": [
    {
      "name": "Compact and light",
      "description": "Example with an overall width of 1200 pixels and a light background.",
      "preview_image": "",
      "template_version": "1.0.3",
      "settings": {
        "layout": { "layout_max_width": 1200 },
        "colors": { "color_base_light_background": "#F4F7FB" }
      },
      "font_references": []
    }
  ]
}
```

To apply only the background color, select **Colors** when comparing the imported profile. The overall width stays at its current value.

## Backups

As an administrator, open **Admin → Template configuration → Backups**. Here you can back up template settings and later restore the entire configuration or selected sections. Back up wiki pages, media, and user accounts separately as part of your DokuWiki backup.

### Settings overview

| Panel or action | What you can do |
| --- | --- |
| Saved backups | Search, filter, sort, download, and select backups for restoration. Use **Manage backup** to rename a backup or protect it from deletion. |
| Create backup | Save a full or partial backup of the current template configuration. |
| Import backup | Verify and store a JSON backup, or review and import a ZIP backup with resources. |
| Automatic backup | Enable backups before saving template settings and limit how many automatic backups are retained. |
| Review factory settings | Preview the default values and reset selected settings. |

### 1. Create a backup before making changes

1. Open **Create backup**. Enter a name, such as **Before changing the colors**, and add a description if needed.
1. Choose **Full template configuration** to save all template settings. For this example, choose **Selected sections** and select only **Colors**.
1. Click **Create backup**. The new entry appears under **Saved backups**.

### 2. Find and download backups

Expand **Search and filter backups**. Search by name or description, or select an included section. Click **Apply filters**. To keep an important backup from being deleted, open **Manage backup** and select **Protect from deletion**.

**Download JSON** saves a copy of the settings and their resource references. **ZIP with resources** may be available when the backup references available logos or fonts. Select resources that you have permission to share and include the required license information.

### 3. Restore a selected section

1. Click **Review restore** for the backup you want to use. Expand **Changed settings** and check whether the expected fields are listed.
1. For this example, select only **Colors** and confirm the restore. Click **Restore selection**. RoWa Canvas backs up the current configuration before applying the changes.
1. Open a wiki page in the affected color mode to check the result. The backup created before the restore appears under **Saved backups**.

If you select **Design profiles and custom templates** for restoration, the backup replaces the existing collection. Profiles that are currently protected from deletion are kept.

### 4. Import a backup file

Open **Import backup**. For a JSON file, choose **Verify and store JSON**. For a ZIP file, first click **Review ZIP backup** and check the listed resources. Select the same file again, confirm the import, and click **Import ZIP backup**. The imported backup appears in the list. Its settings are applied when you restore it.

This short JSON example contains one color value. Save it as `sample-color-backup.json` and import it to try the workflow. The restore preview lists `color_base_light_background` under changed settings if the current value differs.

```json
{
  "format_version": 1,
  "template": "rowaworld_canvas",
  "template_version": "1.0.2",
  "kind": "manual",
  "created_at": "2026-12-10T09:00:00+00:00",
  "name": "Sample color backup",
  "description": "Light base background color for the restore preview.",
  "settings": {
    "colors": {
      "color_base_light_background": "#F4F7FB"
    }
  }
}
```

RoWa Canvas **1.0.3** supports restoring backups from **1.0.2**. This example illustrates that version transition. For other versions, use a compatible backup from your wiki.

### 5. Configure automatic backups and review factory settings

Under **Automatic backup**, enable **Back up automatically before saving template settings**. Enter a value such as **10** for **Maximum automatic backups** and click **Save preference**. When the limit is exceeded, the oldest eligible automatic backups are removed. Manual, imported, and protected backups are excluded from this cleanup.

Click **Review factory settings** to preview the defaults. You can select sections, panels, or individual settings. RoWa Canvas creates a full backup before applying the confirmed reset.

## CSS selectors for configuration settings

The tables below map RoWa Canvas Admin settings to their CSS targets. The selectors are simplified for custom styling. Depending on the setting, RoWa Canvas can narrow the scope further. For example, heading typography applies to page content outside widgets and the table of contents.

| Configuration area | CSS selector | Target element |
| --- | --- | --- |
| General | `[data-canvas-page-content] a.mediafile` | File links in the page content |
| Layout areas / Colors | `#dokuwiki__top` | Entire wiki page |
| Layout areas / Colors | `[data-canvas-layout-color="header"]` | Header |
| Layout areas / Colors | `[data-canvas-layout-color="headnav"]` | Header navigation |
| Layout areas / Colors | `[data-canvas-layout-color="info"]` | Information area |
| Layout areas / Colors | `[data-canvas-layout-color="navigation"]` | Breadcrumb area when it is not sticky |
| Layout areas / Colors | `[data-canvas-layout-color="sidebar"]` | Sidebar |
| Layout areas / Colors | `[data-canvas-layout-color="content"]` | Content area |
| Layout areas / Colors | `[data-canvas-layout-color="footer"]` | Footer |
| Navigation / Typography | `#canvas-head-navigation` | Header navigation |
| Navigation / Typography | `[data-canvas-navigation-menu] ul` | Link lists in configured navigation menus |
| Navigation / Typography | `#canvas-breadcrumbs .breadcrumb` | Breadcrumb navigation |
| Content elements / Typography | `[data-canvas-header-title]` | Wiki title in the header |
| Content elements / Typography | `[data-canvas-header-tagline]` | Tagline in the header |
| Content elements / Colors | `#qsearch__in` | Search field |
| Content elements / Page layout | `[data-canvas-widget-id]` | Widgets displayed in layout areas |
| Typography | `#rowaworld-canvas-sidebar` | Sidebar typography |
| Typography | `#dokuwiki__footer` | Footer typography |
| Colors / Typography | `[data-canvas-page-content]` | Content of a displayed wiki page |
| Colors / Typography | `[data-canvas-page-content] :is(h1,h2,h3,h4,h5,h6)` | Headings at levels 1 through 6 |
| Typography | `[data-canvas-page-content] a:is(.wikilink1,.wikilink2,.urlextern,.interwiki,.mail,.mediafile)` | Internal links, external links, and other links including file links |
| Colors / Typography | `[data-canvas-page-content] :is(button,input[type=button],input[type=submit],input[type=reset],a.btn)` | Buttons in the page content |
| Colors / Typography | `[data-canvas-page-content] table.inline th` | Header cells in wiki tables |
| Colors / Typography | `[data-canvas-page-content] table.inline td` | Data cells in wiki tables |
| Colors / Typography | `[data-canvas-page-content] :is(ul,ol)` | Bulleted and numbered lists |
| Colors | `[data-canvas-page-content] :is(ul,ol) li::marker` | Bullet markers and list numbers |
| Colors / Typography | `[data-canvas-page-content] blockquote` | Block quotations |
| Colors / Typography | `[data-canvas-page-content] figcaption` | Image captions |
| Colors / Typography | `[data-canvas-page-content] pre:is(.code,.file):not(.console-output)` | Source code and file blocks |
| Colors / Typography | `[data-canvas-page-content] pre.console-output` | Console output |
| Typography | `[data-canvas-page-content] code:not(pre *)` | Monospace text within a paragraph |
| Colors / Typography | `[data-canvas-page-content] :is(.alert,div.plugin_wrap:is(.wrap_info,.wrap_tip,.wrap_important,.wrap_alert,.wrap_question,.wrap_recommendation,.wrap_canvas-success,.wrap_canvas-example,.wrap_canvas-experience,.wrap_canvas-notice))` | Messages and supported WRAP notices |
| Colors | `[data-canvas-page-content] .card` | Cards |
| Colors | `[data-canvas-page-content] :is(.border,.border-top,.border-end,.border-bottom,.border-start):not(.card)` | Elements with border classes outside the card rule |
| Typography | `[data-canvas-form-content] form` | Forms in the content area |
| Colors / Typography | `[data-canvas-form-content] :is(input,textarea,select)` | Input fields and selection lists. Configuration distinguishes between field types. |
| Colors | `html[data-bs-theme="light"], html[data-bs-theme="dark"]` | Active light or dark color mode. Put the appropriate selector before your target selector. |

### CSS examples

Add one example at a time to the end of conf/userstyle.css in the test wiki, then reload the affected page. If an existing rule gives the same property a higher priority, adjust that rule.

#### Add space above tables

Open a wiki page with a table and check that there is more space above it.

```css
[data-canvas-page-content] table.inline {
    margin-block-start: 1.5rem;
}
```

#### Make inline code readable in light mode

On a wiki page with ``(PDF, 20 KB)``, check that the file size uses the surrounding text color.

```css
html[data-bs-theme="light"] [data-canvas-page-content] code:not(pre *) {
    color: inherit;
}
```

#### Increase letter spacing in the wiki title

With the wiki title visible, check that the letters have slightly more space between them.

```css
[data-canvas-header-title] {
    letter-spacing: 0.04em;
}
```

## Show page information in the footer

The **Page information** widget can show the current wiki page's name, who last edited it, and when it was last modified. Set up the widget once and reuse it across pages.

### 1. Create or open the widget

Sign in as an administrator and open **Admin → Template configuration → Content elements → Widget library**. Use **Manage** to edit an existing **Page information** widget. To create one, select the **Page information** template.

### 2. Choose which details to display

In the widget, select **Page name**, **Last modified**, and **Last editor**. Clear any detail you want to omit. In the display settings, choose the order, separator, layout, alignment, and whether to show text, icons, or both for each device. Save the widget or click **Create widget** for a new one.

Check **Active** in the widget library to make the widget available for display. In this example, **Page information** is active and the sample text widget is inactive.

### 3. Assign the widget to a footer column

1. Under **Layout areas → Footer**, check that the footer is visible on the devices you want to support. Under **Footer columns**, you can name a column **About this page**, for example.
1. Open **Page layout → Footer** and expand the desired column.
1. Under **Add content element**, select the **Page information** widget and click **Add**.
1. Check the **Desktop**, **Tablet**, and **Phone** options in the widget's row. Click **Save visibility** if you change them.
1. Open a regular wiki page and scroll to the footer. Open a second page and check that the widget shows that page's name.

### Try it out

Create a wiki test page and paste this example into the editor. After saving, check the footer for the page title and the new modification date.

```text
====== Footer test ======

This page is for testing the page information widget.
```

The following excerpt shows the saved display options for a widget that displays only the modification date.

```json
{
  "page_info_name": false,
  "page_info_modified": true,
  "page_info_editor": false
}
```

### Troubleshooting

- **The footer is missing.** Check device visibility for the whole footer, then for the selected column.
- **The column is visible, but the widget is missing.** Check the assignment and the **Active** checkbox in the widget library. A widget filter can limit the output to certain pages.
- **One detail is missing.** Check the corresponding option in the widget. The modification date is available after the page has been saved.
- **The details appear twice.** Check whether the built-in **Page information** element is also assigned to the footer. Remove one of the assignments if needed.

## Set up a footer with multiple columns

In this example, the footer has two columns. **About this page** shows page information. **Quick links** contains links and appears on tablets and desktops. On phones, only the first column is visible.

### 1. Create the columns

1. As an administrator, open **Admin → Template configuration → Layout areas → Footer**.
1. Under **Behavior and visibility**, check that the footer is enabled for the device classes you want to support.
1. Open **Footer columns**, set **Number of columns** to **2**, and save. You can then name both columns.
1. Enter **About this page** and **Quick links** as the column names. Clear the **Phone** checkbox for **Quick links** and save the column settings.

### 2. Assign content

1. Open **Page layout → Footer**. Expand **About this page** and add the **Page information** widget. See [Show page information in the footer](#show-page-information-in-the-footer) for instructions on creating it.
1. Expand **Quick links** and add a navigation menu or a link list widget.
1. If a column contains several elements, use the arrows in the table to reorder them. To move an element to another column, select a destination and click **Move**.

### Link list widget example

In the **Widget library**, choose **Link list**. Each line contains the link text, a vertical bar, and the destination. Paste these lines into the text field if the wiki pages exist:

```text
Home | wiki:start
RoWa Canvas handbooks | wiki:canvas_handbuch:de:start
```

The `wiki:` prefix marks an internal link. For the home page, put your wiki's home page ID after the prefix. This example uses `start`.

### 3. Check the layout

Open a regular wiki page and check the footer in both a wide and a narrow browser window. When two columns are visible on phones, they stack vertically.

If an element is missing, check its device visibility at all three levels: the **footer**, the **column**, and the **content element**. If you later remove a column that contains elements, select a remaining column to receive them.

## Create a navigation menu and assign it to the footer

In this example, you create a **Quick links** menu with links to the home page and the RoWa Canvas handbooks, then assign it to a footer column. Later edits to the menu update its links wherever it is assigned.

### 1. Create a menu

1. Sign in as an administrator and open **Admin → Template configuration → Content elements → Navigation menus**.
1. Enter **Quick links** as the **Menu name** and click **Create menu**.
1. Expand the new menu and check that it is **Active**.

### 2. Add links

1. In the form below the existing menu entries, enter the text that readers will click in **Link text**.
1. Set **Link type** to **Wiki page**. Enter the page ID and click **Add entry**.
1. Repeat for the second link. Leave **Parent entry** set to **Top level** for both links.

#### Example destinations

Enter the page ID for an internal wiki page. For the link labeled **RoWa Canvas handbooks**, use:

```text
canvas_handbuch:de:start
```

For the link labeled **Home**, use `start` in a default installation. If your wiki uses a different home page ID, enter that ID.

For a web address, select **External link** and enter the full URL. For example:

```text
https://example.org/hilfe
```

### 3. Assign the menu to a footer column

1. Open **Page layout → Footer** and expand the desired column, such as **Quick links**. If you have not set up any columns, follow [Set up a footer with multiple columns](#set-up-a-footer-with-multiple-columns).
1. Under **Add content element**, select the **Quick links** navigation menu and click **Add**.
1. Check the device visibility settings in the menu's row. If you change any checkboxes, click **Save visibility**.

### 4. Check the result

Open a regular wiki page, scroll to the footer, and try both links. If the menu is missing, check that it is active and that the **footer**, **column**, and **menu** are all visible for the device you are testing. Readers need permission to open the linked wiki pages.

## Create a text widget and assign it to the footer

Use a text widget to display a short notice in the footer of several wiki pages. In this example, you create a widget named **Contact the editors** and assign it to the **Quick links** column.

### 1. Create a text widget

1. As an administrator, open **Admin → Template configuration → Content elements → Widget library**.
1. Open **New widget**. Enter **Contact the editors** as the **Name** and select **Text** as the **Widget type**.
1. Paste the sample below into the **Text** field. Leave the filters blank so the notice can appear on all eligible pages.
1. Click **Create widget** at the bottom of the form. Check that the **Active** checkbox is selected for the widget in the library.

```text
Found an error?
Contact the editors and tell them which wiki page is affected.
```

The widget preserves line breaks and displays DokuWiki markup and HTML as literal text. For an example with clickable links, see [Set up a footer with multiple columns](#set-up-a-footer-with-multiple-columns).

### 2. Assign the widget to a footer column

1. Open **Page layout → Footer** and expand the **Quick links** column. If you need to create columns first, follow [Set up a footer with multiple columns](#set-up-a-footer-with-multiple-columns).
1. Under **Add content element**, select **Contact the editors** and click **Add**.
1. Check the **Desktop**, **Tablet**, and **Phone** options. Click **Save visibility** if you change them.

### 3. Check the output and update the text

Open a regular wiki page and scroll to the footer. The **Contact the editors** title and the two lines of text should appear. If the widget is missing, check that it is active and published and that the footer, column, and widget are visible on the device you are testing. Namespace, page, or group filters can also restrict where the notice appears.

To update the text, open **Manage → Edit widget** in the widget library. Replace the text with this shorter example, then click **Publish changes**. The new text appears wherever the widget is already assigned.

```text
Questions about this page?
Contact the editors.
```

## Create a link list widget and assign it to the footer

Use a link list widget to offer a short list of useful links in the footer. This example creates a **Quick links** widget with links to the RoWa Canvas handbooks and an external help page.

### 1. Create a link list

1. As an administrator, open **Admin → Template configuration → Content elements → Widget library**.
1. Open **New widget**. Enter **Quick links** as the **Name** and choose **Link list** as the **Widget type**.
1. Enter **RoWa Canvas handbooks** as the **Label** for the first link. Select **Wiki page** as the **Target type** and enter `canvas_handbuch:de:start` in **Wiki page ID**.
1. Click **Add link** to add another row. Enter **External help** as the label, select **Web address**, and enter a complete HTTP or HTTPS address.
1. Click **Create widget**, then check that **Active** is selected for the widget in the library.

#### Example destinations

Enter the page ID in **Wiki page ID**:

```text
canvas_handbuch:de:start
```

In **HTTP or HTTPS address**, enter the full URL. Replace the placeholder below with the URL of your help page:

```text
https://example.org/hilfe
```

### 2. Add the link list to the footer

1. Open **Page layout → Footer** and expand the desired column. To create a column, see [Set up a footer with multiple columns](#set-up-a-footer-with-multiple-columns).
1. Under **Add content element**, select the **Quick links** widget and click **Add**. It appears in the table as **Widget – Link list**.
1. Check the **Desktop**, **Tablet**, and **Phone** options. Click **Save visibility** if you make changes.

### 3. Check the links

Open a regular wiki page, scroll to the footer, and try the links. If the entire list is missing, check that the widget is active and that the footer, column, and widget are all visible on the device you are testing. If only an internal link is missing, check that the destination page exists and that the intended readers can access it.

To update the links later, open **Manage → Edit widget**, make your changes, and click **Publish changes**. To maintain a shared navigation menu across layout areas, see [Create a navigation menu and assign it to the footer](#create-a-navigation-menu-and-assign-it-to-the-footer).

## Create an image widget and assign it to the footer

Use an image widget to show a wiki image in the footer, such as a project badge. This example uses a small image included with the handbook.

### 1. Find the image in the wiki

Open the **Media Manager**. To use your own image, upload it as a PNG, JPEG, GIF, or WebP file. The **Media ID** identifies the namespace and filename. You will need it when creating the widget. The included image has this ID:

```text
canvas_handbuch:admin:benutzung:bild_widget_beispiel.png
```

To try the media ID on a regular wiki page, paste this DokuWiki markup into the page editor:

```text
{{canvas_handbuch:admin:benutzung:bild_widget_beispiel.png|Blue dot on a white background}}
```

{{canvas_handbuch:admin:benutzung:bild_widget_beispiel.png|Blue dot on a white background}}

### 2. Create an image widget

1. As an administrator, open **Admin → Template configuration → Content elements → Widget library**.
1. Open **New widget**. Enter **Project badge** as the name and select **Image** as the **Widget type**.
1. Paste the media ID into **Media ID**. Omit the braces from the DokuWiki markup.
1. For an informative image, enter a short description in **Alternative text**, such as **Blue dot on a white background**. Leave the field blank for a purely decorative image. Add an **Image description** and **Source credit** if needed.
1. Click **Create widget**, then check that **Active** is selected for the widget in the library.

### 3. Assign the widget to the footer

1. Open **Page layout → Footer** and expand the desired column, such as **Quick links**. To create a column, see [Set up a footer with multiple columns](#set-up-a-footer-with-multiple-columns).
1. Under **Add content element**, select **Project badge** and click **Add**.
1. Check the **Desktop**, **Tablet**, and **Phone** options. Click **Save visibility** if you make changes.

### 4. Check the result

Open a regular wiki page and scroll to the footer. The **Project badge** title and the image should appear. If only the title is visible, check the media ID and make sure the intended readers can access the image in the Media Manager. If the entire widget is missing, check **Active** and verify that the footer, column, and widget are visible on the device you are testing.

## Create an HTML and CSS widget and assign it to the footer

In this example, you create a short **Editorial notice** with a heading and a colored background. You can use the widget to show the same notice in the footer of several wiki pages.

### 1. Create the widget

1. As an administrator, open **Admin → Template configuration → Content elements → Widget library**.
1. Open **New widget**. Enter **Editorial notice** as the name and select **HTML and CSS** as the **Widget type**.
1. Copy the following HTML into **Text**. The heading and paragraph make up the notice. The widget name identifies it when you assign it and appears as its title in the footer.

```html
<h4>Editing notice</h4>
<p>Found an error? Tell the editors which wiki page is affected.</p>
```

### 2. Set colors and padding

Copy these lines into **CSS for this widget**:

```css
color: #24292f;
background-color: #fff3cd;
padding: 12px;
```

The lines set the text color, background color, and padding, in that order. Enter the CSS declarations directly in the field, without a selector or curly braces. Set the text and background colors together so the notice stays readable in light and dark modes.

Check the preview, click **Create widget**, and confirm that **Active** is checked in the widget library.

### 3. Assign the widget to the footer

1. Open **Page layout → Footer** and expand the desired column, such as **Quick links**. To create columns, see [Set up a footer with multiple columns](#set-up-a-footer-with-multiple-columns).
1. Under **Add content element**, select **Editorial notice** and click **Add**.
1. Check the **Desktop**, **Tablet**, and **Phone** options. Click **Save visibility** if you make changes.

### 4. Check the result

Open a regular wiki page and scroll to the footer. Switch the color mode to **Light**, then to **Dark**. Check that the notice is readable in both modes. If the widget is missing, verify that it is **Active** and that the footer, column, and widget are visible on the device you are testing.

If you cannot save the widget, check that the HTML tags are properly closed and that the CSS properties are listed as supported in the form help. For a notice with simple line breaks, use a [text widget](#create-a-text-widget-and-assign-it-to-the-footer).

## Show copyright and tagline in the footer

In this example, the footer displays a copyright notice and a short tagline. Save both under **Content elements**, then choose the column where they should appear under **Page layout**.

### 1. Enter a copyright notice

1. As an administrator, open **Admin → Template configuration → Content elements → Copyright**.
1. Copy the sample into **Copyright text** and replace the example name with the name you want to display.

```text
© Example Editorial Team
```

1. Leave the year out of the text if you want the template to add it. Under **Year display**, select **No year**, **Current year**, or **Start year to current year**. For a range, also enter a **Start year**, such as `2024`.
1. To make the copyright notice clickable, enter a full HTTP or HTTPS address in **Copyright link (optional, HTTP or HTTPS)**. Save the settings.

With a start year of `2024` and a current year of `2026`, the notice looks like this:

```text
© Example Editorial Team 2024-2026
```

### 2. Enter a tagline

Under **Content elements**, open **Tagline**. Enter and save a short line that describes the wiki. Leave the field blank to remove the tagline.

```text
Collecting and sharing knowledge
```

### 3. Assign both items to the footer

1. Open **Page layout → Footer** and expand the desired column, such as **About this wiki**. If you need to create columns, see [Set up a footer with multiple columns](#set-up-a-footer-with-multiple-columns).
1. Under **Add content element**, select **Copyright** and click **Add**. Repeat for **Tagline**.
1. Use the arrows in the table to set the order. For both entries, check **Desktop**, **Tablet**, and **Phone**. Click **Save visibility** if you make changes.

### 4. Check the result

Open a regular wiki page and scroll to the footer. Check that both items appear in the chosen order. If either is missing, check that its text field is filled in and that the footer, column, and content element are visible on the device you are testing. If you entered a copyright link, click it to check the destination.

## Show the logo in the footer

Choose the wiki logo under **Content elements**, then use **Page layout** to select the footer column where it appears.

### 1. Prepare the logo

If your wiki already uses a DokuWiki logo, you can select it in step 2. To provide a new logo, open the **Media Manager** and upload an image. If you want DokuWiki to pick up a PNG automatically, upload it to the `wiki` namespace as `logo.png`. The full media ID is:

```text
wiki:logo.png
```

If a suitable SVG logo already exists, DokuWiki may pick it before the PNG. Check the preview in step 2. A change to the logo source also affects any other area where the logo is assigned.

To make your own example logo, save the following as an `.svg` file and export it as `logo.png` for upload. Adjust the colors and text as needed.

```xml
<svg xmlns="http://www.w3.org/2000/svg" width="300" height="96" viewBox="0 0 300 96">
  <rect width="300" height="96" rx="14" fill="#134d69"/>
  <path d="M22 30h32v36H22z M28 39h20 M28 48h20 M28 57h14"
        fill="none" stroke="#fff" stroke-width="3"/>
  <text x="70" y="58" fill="#fff" font-family="sans-serif" font-size="26">
    Example wiki
  </text>
</svg>
```

### 2. Choose the logo source

1. As an administrator, open **Admin → Template configuration → Content elements → Logo**.
1. Under **Logo source**, select **Use the DokuWiki logo**, choose an image from the Media Manager, or select a logo from an available design package. Click **Save logo**.
1. Check that the intended image appears in the preview above the selector.

### 3. Assign the logo to a footer column

1. Open **Page layout → Footer** and expand the desired column, such as **About this wiki**. If columns are not yet configured, see [Set up a footer with multiple columns](#set-up-a-footer-with-multiple-columns).
1. Under **Add content element**, select **Logo** and click **Add**.
1. Use the arrows to order items in the column. Check the desired **Desktop**, **Tablet**, and **Phone** options and click **Save visibility**.

### 4. Check the result

Open a regular wiki page and scroll to the footer. If the logo is missing, check the preview in **Logo** and confirm that the footer, column, and logo are visible on the device you are testing.

## Set footer visibility on desktops, tablets, and phones

In this example, the footer is visible on all three device classes. The tagline appears everywhere. The copyright notice is in the second column and appears only on desktops.

| Setting | Desktop | Tablet | Phone |
| --- | --- | --- | --- |
| Footer and column 1 with the tagline | On | On | On |
| Column 2 with the copyright notice | On | Off | Off |

If you have not created any columns, first [set up two footer columns](#set-up-a-footer-with-multiple-columns). See [Show copyright and tagline in the footer](#show-copyright-and-tagline-in-the-footer) for instructions on creating and assigning the content.

### 1. Show the entire footer

1. As an administrator, open **Admin → Template configuration → Layout areas → Footer**.
1. Expand **Behavior and visibility**. Set **Visibility** to **Visible**.
1. Select **Phone**, **Tablet**, and **Desktop**, then click **Save display** in this panel. Clear a checkbox here if you want to hide the entire footer on that device class.

### 2. Set the visibility of individual columns

1. In the same area, open **Footer columns**. Leave all three device checkboxes selected in the first row.
1. In the second row, leave only **Desktop** selected. Click **Save display** in this panel.

### 3. Show or hide individual content elements

Open **Page layout → Footer** and expand the desired column. Each content row has separate options for the device classes. Click **Save visibility** in the same row after making changes. For this example, you can leave all three boxes selected for **Copyright** because the second column is already limited to desktops.

### 4. Check the result

At the bottom of **Page layout → Footer**, open **Live footer preview** and expand **Desktop**, **Tablet**, and **Phone** in turn. You can also open a regular wiki page and resize the browser window. By default, the tablet layout starts at 768 pixels and the desktop layout starts at 992 pixels. To check for custom values, open **Layout areas → Entire page → Device breakpoints**.

With the default breakpoints, use your browser's responsive design view to test widths such as these:

```text
390 px    Phone     Tagline
800 px    Tablet    Tagline
1200 px   Desktop   Tagline and copyright
```

An item appears only when the footer, its column, and the item itself are all enabled for the device class. The PHP example below illustrates how the rule applies to the copyright notice on tablets. Set visibility in the configuration interface.

```php
$footerVisible = true;
$columnVisible = false;    // Column 2 is hidden on tablets.
$copyrightVisible = true; // The checkbox in the content row is selected.
$showCopyright = $footerVisible && $columnVisible && $copyrightVisible;
// Result: false. The copyright notice does not appear on tablets.
```

If the entire footer is missing from a wiki page, check that it has at least one visible item. Also check the [footer visibility rules](#hide-the-footer-on-selected-pages-in-namespaces-or-for-user-groups) for the page, namespace, or user group.

## Hide the footer on selected pages, in namespaces, or for user groups

Visibility rules can hide the entire footer in the regular page view. Device settings and content assignments are preserved. A single matching rule is enough to hide the footer.

### 1. Open the visibility settings

1. As an administrator, open **Admin → Template configuration → Layout areas → Footer**.
1. Expand **Behavior and visibility**. Leave the footer visible and select the device classes you want to support. See [Set footer visibility on desktops, tablets, and phones](#set-footer-visibility-on-desktops-tablets-and-phones).
1. Enter exceptions in the three visibility rule fields below the device options. Separate multiple entries in the same field with commas. Leave a field blank if you do not need that type of exception.

### 2. Enter the rules you need

**Individual pages.** Under **Hide the footer on these pages**, enter complete page IDs including namespaces. This example hides the footer on exactly the two listed pages.

```text
canvas_handbuch:en:admin:user:footer_columns, handbuch:druckansicht
```

**Entire namespaces.** Under **Hide the footer in these namespaces**, enter each namespace without a trailing colon. A rule for `entwuerfe` also matches `entwuerfe:2026:notiz`. The rule `intern:archiv` applies to that branch of `intern`, including its nested namespaces.

```text
entwuerfe, intern:archiv
```

**User groups.** Under **Hide the footer for these user groups**, enter DokuWiki group names. The footer is hidden for a reader who belongs to at least one of the listed groups. Replace the sample names with groups from your wiki.

```text
gastredaktion, praktikanten
```

The three kinds of rules apply independently. On a page in the `entwuerfe` namespace, the footer is hidden even for readers outside the two example groups. For a member of `gastredaktion`, the footer is also hidden on regular articles outside the listed namespaces.

### 3. Save and check the result

Click **Save display** under **Behavior and visibility**. Open an affected wiki page and a comparison page that matches none of the rules. To test a group rule, check the page using an account that belongs to the group and another account outside the listed groups.

With the page rule above, the footer disappears on **Set up a footer with multiple columns**. It remains visible on the handbook overview as long as no other rule applies and the footer has visible content.

To remove an exception, delete its entry from the corresponding field and save again. If the footer is still hidden, check the other fields because more than one rule can match. These rules control footer display. DokuWiki access control governs permissions for wiki pages.

## Examples for administrators and editors

**Try a design.** Back up the current settings and save the current design as a profile. Change the colors or typography and save that design as a second profile. Use the live preview to compare the profiles, then apply one profile or the sections you want.

**Number steps.**

```text
<canvassteps>
<canvasstep>
**Open the request**

Select the request in the overview.
</canvasstep>
<canvasstep>
**Check the details**

Compare the contact and appointment with the request.
</canvasstep>
</canvassteps>
```

**Caption a table.** Put the caption directly before the table.

```text
<canvascaption>Collection appointments</canvascaption>
^ Day ^ Time ^
| Monday | 09:00 |
| Wednesday | 14:00 |
```

**Show a gallery or comparison.** Create two image widgets under **Content elements** and replace the example IDs with their actual 32-character IDs. The widgets and media must be visible to the reader. The first comparison image is **Before** and the second is **After**.

```text
{{canvasgallery>aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa,bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb}}

{{canvascompare>aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa,bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb}}
```

**Embed an external video.** Use a supported YouTube or Vimeo address and a descriptive title. The wiki displays a placeholder and contacts the external provider when the reader chooses to load the video.

```text
<canvasvideo>https://vimeo.com/76979871|Example walkthrough video</canvasvideo>
```

## Complete settings reference

These tables list the 792 saved template settings. Use the keys to find entries in a backup or DokuWiki configuration. Defaults apply to a fresh configuration. **Empty** may mean inheritance, empty text, or no resource selected. A dash in the last column indicates that the metadata does not define a fixed list or numeric range. The configuration panel can impose additional rules.

Several keys can belong to one control. Use your viewer's search to find a key directly.

### General

| Key | Meaning | Package default | Choices or range |
| --- | --- | --- | --- |
| `copyright` | Custom print copyright text | Empty | — |
| `file_link_show_format` | Show file format on local file links | Off | On / Off |
| `file_link_show_size` | Show file size on local file links | Off | On / Off |
| `page_info_editor` | Last editor | On | On / Off |
| `page_info_modified` | Last modified | On | On / Off |
| `page_info_name` | Page name | On | On / Off |
| `print_copyright_position` | Copyright notice position | `header` | `header` / `after` |
| `print_date_position` | Last modified date position | `header` | `header` / `after` |
| `print_show_date` | Last modified date in print | On | On / Off |
| `print_show_logo` | Logo in print | On | On / Off |
| `print_show_source` | Source URL in print | On | On / Off |
| `print_source_position` | Source URL position | `header` | `header` / `after` |
| `widget_templates` | Custom widget templates | Empty list | — |
| `widgets` | Central widget instances | Empty list | — |

### Layout

| Key | Meaning | Package default | Choices or range |
| --- | --- | --- | --- |
| `media_logo` | Media ID of the logo selected through the Media Manager. | Empty | Managed in the relevant configuration panel |
| `page_areas` | Page area visibility and content elements (JSON) | Empty | Managed in the relevant configuration panel |
| `header_show_signed_in_user` | Show the signed-in user name in the header | On | On / Off |
| `content_align_desktop` | Align content on desktops | `center` | Left / Center / Right |
| `content_align_mobile` | Align content on smartphones | `center` | Left / Center / Right |
| `content_align_tablet` | Align content on tablets | `center` | Left / Center / Right |
| `content_full_width` | Use the full available content width | Off | On / Off |
| `content_margin_x_desktop` | Horizontal content margin on desktops (inherit or Bootstrap step 0–5) | `inherit` | — |
| `content_margin_x_mobile` | Horizontal content margin on smartphones (inherit or Bootstrap step 0–5) | `inherit` | — |
| `content_margin_x_tablet` | Horizontal content margin on tablets (inherit or Bootstrap step 0–5) | `inherit` | — |
| `content_margin_y_desktop` | Vertical content margin on desktops (inherit or Bootstrap step 0–5) | `inherit` | — |
| `content_margin_y_mobile` | Vertical content margin on smartphones (inherit or Bootstrap step 0–5) | `inherit` | — |
| `content_margin_y_tablet` | Vertical content margin on tablets (inherit or Bootstrap step 0–5) | `inherit` | — |
| `content_max_width` | Maximum content width (320–2560 px) | `1200` | 320–2560 |
| `content_padding_x_desktop` | Horizontal content padding on desktops (inherit or Bootstrap step 0–5) | `inherit` | — |
| `content_padding_x_mobile` | Horizontal content padding on smartphones (inherit or Bootstrap step 0–5) | `inherit` | — |
| `content_padding_x_tablet` | Horizontal content padding on tablets (inherit or Bootstrap step 0–5) | `inherit` | — |
| `content_padding_y_desktop` | Vertical content padding on desktops (inherit or Bootstrap step 0–5) | `inherit` | — |
| `content_padding_y_mobile` | Vertical content padding on smartphones (inherit or Bootstrap step 0–5) | `inherit` | — |
| `content_padding_y_tablet` | Vertical content padding on tablets (inherit or Bootstrap step 0–5) | `inherit` | — |
| `content_width_desktop` | Content width on desktops (inherit, full, or 320–2560 pixels) | `inherit` | — |
| `content_width_mobile` | Content width on phones (inherit, full, or 320–2560 pixels) | `inherit` | — |
| `content_width_tablet` | Content width on tablets (inherit, full, or 320–2560 pixels) | `inherit` | — |
| `design_logo` | Managed logo ID set by the logo selector. | Empty | Managed in the relevant configuration panel |
| `footer_margin_x_desktop` | Horizontal footer margin on desktops (inherit or Bootstrap step 0–5) | `inherit` | — |
| `footer_margin_x_mobile` | Horizontal footer margin on smartphones (inherit or Bootstrap step 0–5) | `inherit` | — |
| `footer_margin_x_tablet` | Horizontal footer margin on tablets (inherit or Bootstrap step 0–5) | `inherit` | — |
| `footer_margin_y_desktop` | Vertical footer margin on desktops (inherit or Bootstrap step 0–5) | `inherit` | — |
| `footer_margin_y_mobile` | Vertical footer margin on smartphones (inherit or Bootstrap step 0–5) | `inherit` | — |
| `footer_margin_y_tablet` | Vertical footer margin on tablets (inherit or Bootstrap step 0–5) | `inherit` | — |
| `footer_padding_x_desktop` | Horizontal footer padding on desktops (inherit or Bootstrap step 0–5) | `inherit` | — |
| `footer_padding_x_mobile` | Horizontal footer padding on smartphones (inherit or Bootstrap step 0–5) | `inherit` | — |
| `footer_padding_x_tablet` | Horizontal footer padding on tablets (inherit or Bootstrap step 0–5) | `inherit` | — |
| `footer_padding_y_desktop` | Vertical footer padding on desktops (inherit or Bootstrap step 0–5) | `inherit` | — |
| `footer_padding_y_mobile` | Vertical footer padding on smartphones (inherit or Bootstrap step 0–5) | `inherit` | — |
| `footer_padding_y_tablet` | Vertical footer padding on tablets (inherit or Bootstrap step 0–5) | `inherit` | — |
| `header_margin_x_desktop` | Horizontal header margin on desktops (inherit or Bootstrap step 0–5) | `inherit` | — |
| `header_margin_x_mobile` | Horizontal header margin on smartphones (inherit or Bootstrap step 0–5) | `inherit` | — |
| `header_margin_x_tablet` | Horizontal header margin on tablets (inherit or Bootstrap step 0–5) | `inherit` | — |
| `header_margin_y_desktop` | Vertical header margin on desktops (inherit or Bootstrap step 0–5) | `inherit` | — |
| `header_margin_y_mobile` | Vertical header margin on smartphones (inherit or Bootstrap step 0–5) | `inherit` | — |
| `header_margin_y_tablet` | Vertical header margin on tablets (inherit or Bootstrap step 0–5) | `inherit` | — |
| `header_padding_x_desktop` | Horizontal header padding on desktops (inherit or Bootstrap step 0–5) | `inherit` | — |
| `header_padding_x_mobile` | Horizontal header padding on smartphones (inherit or Bootstrap step 0–5) | `inherit` | — |
| `header_padding_x_tablet` | Horizontal header padding on tablets (inherit or Bootstrap step 0–5) | `inherit` | — |
| `header_padding_y_desktop` | Vertical header row padding on desktops (inherit or Bootstrap step 0–5) | `inherit` | — |
| `header_padding_y_mobile` | Vertical header row padding on smartphones (inherit or Bootstrap step 0–5) | `inherit` | — |
| `header_padding_y_tablet` | Vertical header row padding on tablets (inherit or Bootstrap step 0–5) | `inherit` | — |
| `heading_margin_after_h1` | Space below (rem) H1 | Empty | — |
| `heading_margin_after_h2` | Space below (rem) H2 | Empty | — |
| `heading_margin_after_h3` | Space below (rem) H3 | Empty | — |
| `heading_margin_after_h4` | Space below (rem) H4 | Empty | — |
| `heading_margin_after_h5` | Space below (rem) H5 | Empty | — |
| `heading_margin_after_h6` | Space below (rem) H6 | Empty | — |
| `heading_margin_before_h1` | Space above (rem) H1 | Empty | — |
| `heading_margin_before_h2` | Space above (rem) H2 | Empty | — |
| `heading_margin_before_h3` | Space above (rem) H3 | Empty | — |
| `heading_margin_before_h4` | Space above (rem) H4 | Empty | — |
| `heading_margin_before_h5` | Space above (rem) H5 | Empty | — |
| `heading_margin_before_h6` | Space above (rem) H6 | Empty | — |
| `info_margin_x_desktop` | Horizontal info bar margin on desktops (inherit or Bootstrap step 0–5) | `inherit` | — |
| `info_margin_x_mobile` | Horizontal info bar margin on smartphones (inherit or Bootstrap step 0–5) | `inherit` | — |
| `info_margin_x_tablet` | Horizontal info bar margin on tablets (inherit or Bootstrap step 0–5) | `inherit` | — |
| `info_margin_y_desktop` | Vertical info bar margin on desktops (inherit or Bootstrap step 0–5) | `inherit` | — |
| `info_margin_y_mobile` | Vertical info bar margin on smartphones (inherit or Bootstrap step 0–5) | `inherit` | — |
| `info_margin_y_tablet` | Vertical info bar margin on tablets (inherit or Bootstrap step 0–5) | `inherit` | — |
| `info_padding_x_desktop` | Horizontal info bar padding on desktops (inherit or Bootstrap step 0–5) | `inherit` | — |
| `info_padding_x_mobile` | Horizontal info bar padding on smartphones (inherit or Bootstrap step 0–5) | `inherit` | — |
| `info_padding_x_tablet` | Horizontal info bar padding on tablets (inherit or Bootstrap step 0–5) | `inherit` | — |
| `info_padding_y_desktop` | Vertical info bar padding on desktops (inherit or Bootstrap step 0–5) | `inherit` | — |
| `info_padding_y_mobile` | Vertical info bar padding on smartphones (inherit or Bootstrap step 0–5) | `inherit` | — |
| `info_padding_y_tablet` | Vertical info bar padding on tablets (inherit or Bootstrap step 0–5) | `inherit` | — |
| `layout_breakpoint_desktop` | Desktop starts at this viewport width (320–2560 pixels, above the tablet breakpoint) | `992` | — |
| `layout_breakpoint_tablet` | Tablet starts at this viewport width (320–2560 pixels, below the desktop breakpoint) | `768` | — |
| `layout_max_width` | Maximum overall layout width (0 or 320–2560 pixels) | `0` | — |
| `layout_variant_desktop` | Layout variants (desktop) | `standard` | `standard` / `sidebar-left` / `sidebar-right` / `without-footer` |
| `layout_variant_mobile` | Layout variants (mobile) | `standard` | `standard` / `sidebar-left` / `sidebar-right` / `without-footer` |
| `layout_variant_tablet` | Layout variants (tablet) | `standard` | `standard` / `sidebar-left` / `sidebar-right` / `without-footer` |
| `layout_width_desktop` | Overall width on desktops (inherit, full, or 320–2560 pixels) | `inherit` | — |
| `layout_width_mobile` | Overall width on phones (inherit, full, or 320–2560 pixels) | `inherit` | — |
| `layout_width_tablet` | Overall width on tablets (inherit, full, or 320–2560 pixels) | `inherit` | — |
| `sidebar_margin_x_desktop` | Horizontal sidebar margin on desktops (inherit or Bootstrap step 0–5) | `inherit` | — |
| `sidebar_margin_x_mobile` | Horizontal sidebar margin on smartphones (inherit or Bootstrap step 0–5) | `inherit` | — |
| `sidebar_margin_x_tablet` | Horizontal sidebar margin on tablets (inherit or Bootstrap step 0–5) | `inherit` | — |
| `sidebar_margin_y_desktop` | Vertical sidebar margin on desktops (inherit or Bootstrap step 0–5) | `inherit` | — |
| `sidebar_margin_y_mobile` | Vertical sidebar margin on smartphones (inherit or Bootstrap step 0–5) | `inherit` | — |
| `sidebar_margin_y_tablet` | Vertical sidebar margin on tablets (inherit or Bootstrap step 0–5) | `inherit` | — |
| `sidebar_padding_x_desktop` | Horizontal sidebar padding on desktops (inherit or Bootstrap step 0–5) | `inherit` | — |
| `sidebar_padding_x_mobile` | Horizontal sidebar padding on smartphones (inherit or Bootstrap step 0–5) | `inherit` | — |
| `sidebar_padding_x_tablet` | Horizontal sidebar padding on tablets (inherit or Bootstrap step 0–5) | `inherit` | — |
| `sidebar_padding_y_desktop` | Vertical sidebar padding on desktops (inherit or Bootstrap step 0–5) | `inherit` | — |
| `sidebar_padding_y_mobile` | Vertical sidebar padding on smartphones (inherit or Bootstrap step 0–5) | `inherit` | — |
| `sidebar_padding_y_tablet` | Vertical sidebar padding on tablets (inherit or Bootstrap step 0–5) | `inherit` | — |

### Colors

| Key | Meaning | Package default | Choices or range |
| --- | --- | --- | --- |
| `color_palette_library` | Custom color palettes (JSON) | Empty list | Managed in the relevant configuration panel |
| `color_headnav_light_background` | Background color (Header navigation, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_headnav_light_text` | Text color (Header navigation, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_headnav_light_border` | Border color (Header navigation, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_headnav_light_link` | Link color (Header navigation, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_headnav_light_hover` | Hover color (Header navigation, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_headnav_dark_background` | Background color (Header navigation, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_headnav_dark_text` | Text color (Header navigation, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_headnav_dark_border` | Border color (Header navigation, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_headnav_dark_link` | Link color (Header navigation, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_headnav_dark_hover` | Hover color (Header navigation, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_info_light_background` | Background color (Info area, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_info_light_text` | Text color (Info area, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_info_light_border` | Border color (Info area, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_info_light_link` | Link color (Info area, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_info_light_hover` | Hover color (Info area, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_info_dark_background` | Background color (Info area, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_info_dark_text` | Text color (Info area, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_info_dark_border` | Border color (Info area, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_info_dark_link` | Link color (Info area, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_info_dark_hover` | Hover color (Info area, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_base_dark_background` | Background color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_base_dark_border` | Border color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_base_dark_primary` | Primary color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_base_dark_secondary` | Secondary color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_base_dark_text` | Text color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_base_light_background` | Background color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_base_light_border` | Border color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_base_light_primary` | Primary color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_base_light_secondary` | Secondary color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_base_light_text` | Text color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_content_dark_background` | Background color (Content, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_content_dark_border` | Border color (Content, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_content_dark_hover` | Hover color (Content, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_content_dark_link` | Link color (Content, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_content_dark_text` | Text color (Content, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_content_light_background` | Background color (Content, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_content_light_border` | Border color (Content, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_content_light_hover` | Hover color (Content, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_content_light_link` | Link color (Content, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_content_light_text` | Text color (Content, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_primary_dark_active_background` | Primary buttons (Activation, Background color, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_primary_dark_active_text` | Primary buttons (Activation, Text color, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_primary_dark_focus_background` | Primary buttons (Keyboard focus, Background color, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_primary_dark_focus_text` | Primary buttons (Keyboard focus, Text color, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_primary_dark_hover_background` | Primary buttons (Hover, Background color, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_primary_dark_hover_text` | Primary buttons (Hover, Text color, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_primary_dark_normal_background` | Primary buttons (Normal, Background color, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_primary_dark_normal_text` | Primary buttons (Normal, Text color, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_primary_light_active_background` | Primary buttons (Activation, Background color, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_primary_light_active_text` | Primary buttons (Activation, Text color, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_primary_light_focus_background` | Primary buttons (Keyboard focus, Background color, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_primary_light_focus_text` | Primary buttons (Keyboard focus, Text color, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_primary_light_hover_background` | Primary buttons (Hover, Background color, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_primary_light_hover_text` | Primary buttons (Hover, Text color, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_primary_light_normal_background` | Primary buttons (Normal, Background color, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_primary_light_normal_text` | Primary buttons (Normal, Text color, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_secondary_dark_active_background` | Secondary buttons (Activation, Background color, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_secondary_dark_active_text` | Secondary buttons (Activation, Text color, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_secondary_dark_focus_background` | Secondary buttons (Keyboard focus, Background color, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_secondary_dark_focus_text` | Secondary buttons (Keyboard focus, Text color, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_secondary_dark_hover_background` | Secondary buttons (Hover, Background color, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_secondary_dark_hover_text` | Secondary buttons (Hover, Text color, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_secondary_dark_normal_background` | Secondary buttons (Normal, Background color, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_secondary_dark_normal_text` | Secondary buttons (Normal, Text color, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_secondary_light_active_background` | Secondary buttons (Activation, Background color, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_secondary_light_active_text` | Secondary buttons (Activation, Text color, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_secondary_light_focus_background` | Secondary buttons (Keyboard focus, Background color, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_secondary_light_focus_text` | Secondary buttons (Keyboard focus, Text color, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_secondary_light_hover_background` | Secondary buttons (Hover, Background color, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_secondary_light_hover_text` | Secondary buttons (Hover, Text color, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_secondary_light_normal_background` | Secondary buttons (Normal, Background color, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_button_secondary_light_normal_text` | Secondary buttons (Normal, Text color, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_caption_dark_background` | Captions – Background color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_caption_dark_text` | Captions – Text color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_caption_light_background` | Captions – Background color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_caption_light_text` | Captions – Text color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_card_dark_background` | Cards – Background color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_card_dark_border` | Cards – Border color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_card_dark_text` | Cards – Text color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_card_light_background` | Cards – Background color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_card_light_border` | Cards – Border color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_card_light_text` | Cards – Text color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_code_dark_background` | Source code – Background color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_code_dark_border` | Source code – Border color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_code_dark_text` | Source code – Text color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_code_light_background` | Source code – Background color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_code_light_border` | Source code – Border color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_code_light_text` | Source code – Text color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_console_output_dark_background` | Console output – Background color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_console_output_dark_border` | Console output – Border color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_console_output_dark_text` | Console output – Text color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_console_output_light_background` | Console output – Background color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_console_output_light_border` | Console output – Border color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_console_output_light_text` | Console output – Text color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_frame_dark_border` | Frames – Border color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_frame_light_border` | Frames – Border color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_heading_dark_h1` | Heading H1 (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_heading_dark_h2` | Heading H2 (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_heading_dark_h3` | Heading H3 (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_heading_dark_h4` | Heading H4 (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_heading_dark_h5` | Heading H5 (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_heading_dark_h6` | Heading H6 (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_heading_light_h1` | Heading H1 (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_heading_light_h2` | Heading H2 (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_heading_light_h3` | Heading H3 (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_heading_light_h4` | Heading H4 (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_heading_light_h5` | Heading H5 (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_heading_light_h6` | Heading H6 (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_input_dark_background` | Input fields – Background color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_input_dark_border` | Input fields – Border color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_input_dark_focus_border` | Input fields – Focus border (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_input_dark_hover_border` | Input fields – Hover border (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_input_dark_placeholder` | Input fields – Placeholder color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_input_dark_text` | Input fields – Text color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_input_light_background` | Input fields – Background color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_input_light_border` | Input fields – Border color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_input_light_focus_border` | Input fields – Focus border (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_input_light_hover_border` | Input fields – Hover border (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_input_light_placeholder` | Input fields – Placeholder color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_input_light_text` | Input fields – Text color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_links_dark_active` | Content links (Activation, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_links_dark_focus` | Content links (Keyboard focus, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_links_dark_hover` | Content links (Hover, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_links_dark_link` | Content links (Normal, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_links_light_active` | Content links (Activation, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_links_light_focus` | Content links (Keyboard focus, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_links_light_hover` | Content links (Hover, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_links_light_link` | Content links (Normal, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_list_dark_marker` | Lists – Marker color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_list_dark_text` | Lists – Text color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_list_light_marker` | Lists – Marker color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_list_light_text` | Lists – Text color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_quote_dark_background` | Quotes – Background color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_quote_dark_border` | Quotes – Border color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_quote_dark_text` | Quotes – Text color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_quote_light_background` | Quotes – Background color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_quote_light_border` | Quotes – Border color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_quote_light_text` | Quotes – Text color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_table_dark_border` | Border color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_table_dark_header_background` | Header cell – Background color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_table_dark_header_text` | Header cell – Text color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_table_dark_highlight_background` | Highlighted row – Background color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_table_dark_highlight_text` | Highlighted row – Text color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_table_dark_row_background` | Data cell – Background color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_table_dark_row_text` | Data cell – Text color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_table_dark_stripe_background` | Alternating row – Background color (Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_table_light_border` | Border color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_table_light_header_background` | Header cell – Background color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_table_light_header_text` | Header cell – Text color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_table_light_highlight_background` | Highlighted row – Background color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_table_light_highlight_text` | Highlighted row – Text color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_table_light_row_background` | Data cell – Background color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_table_light_row_text` | Data cell – Text color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_element_table_light_stripe_background` | Alternating row – Background color (Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_footer_dark_background` | Background color (Footer, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_footer_dark_border` | Border color (Footer, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_footer_dark_hover` | Hover color (Footer, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_footer_dark_link` | Link color (Footer, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_footer_dark_text` | Text color (Footer, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_footer_light_background` | Background color (Footer, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_footer_light_border` | Border color (Footer, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_footer_light_hover` | Hover color (Footer, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_footer_light_link` | Link color (Footer, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_footer_light_text` | Text color (Footer, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_header_dark_background` | Background color (Header, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_header_dark_border` | Border color (Header, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_header_dark_hover` | Hover color (Header, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_header_dark_link` | Link color (Header, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_header_dark_text` | Text color (Header, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_header_light_background` | Background color (Header, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_header_light_border` | Border color (Header, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_header_light_hover` | Hover color (Header, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_header_light_link` | Link color (Header, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_header_light_text` | Text color (Header, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_mode_allow_user` | Allow personal color mode | On | On / Off |
| `color_mode_default` | Default color mode for the wiki (light, dark, or auto) | `auto` | `light` / `dark` / `auto` |
| `color_mode_enabled_auto` | Enable automatic color mode | On | On / Off |
| `color_mode_enabled_dark` | Enable dark color mode | On | On / Off |
| `color_mode_enabled_light` | Enable light color mode | On | On / Off |
| `color_mode_show_switch` | Show the color mode switch | On | On / Off |
| `color_navigation_dark_background` | Background color (Navigation, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_navigation_dark_border` | Border color (Navigation, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_navigation_dark_hover` | Hover color (Navigation, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_navigation_dark_link` | Link color (Navigation, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_navigation_dark_text` | Text color (Navigation, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_navigation_light_background` | Background color (Navigation, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_navigation_light_border` | Border color (Navigation, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_navigation_light_hover` | Hover color (Navigation, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_navigation_light_link` | Link color (Navigation, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_navigation_light_text` | Text color (Navigation, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_sidebar_dark_background` | Background color (Sidebar, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_sidebar_dark_border` | Border color (Sidebar, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_sidebar_dark_hover` | Hover color (Sidebar, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_sidebar_dark_link` | Link color (Sidebar, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_sidebar_dark_text` | Text color (Sidebar, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_sidebar_light_background` | Background color (Sidebar, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_sidebar_light_border` | Border color (Sidebar, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_sidebar_light_hover` | Hover color (Sidebar, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_sidebar_light_link` | Link color (Sidebar, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_sidebar_light_text` | Text color (Sidebar, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_danger_dark_background` | Background color (Error, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_danger_dark_border` | Border color (Error, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_danger_dark_icon` | Icon color (Error, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_danger_dark_text` | Text color (Error, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_danger_light_background` | Background color (Error, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_danger_light_border` | Border color (Error, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_danger_light_icon` | Icon color (Error, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_danger_light_text` | Text color (Error, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_info_dark_background` | Background color (Information, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_info_dark_border` | Border color (Information, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_info_dark_icon` | Icon color (Information, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_info_dark_text` | Text color (Information, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_info_light_background` | Background color (Information, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_info_light_border` | Border color (Information, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_info_light_icon` | Icon color (Information, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_info_light_text` | Text color (Information, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_success_dark_background` | Background color (Success, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_success_dark_border` | Border color (Success, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_success_dark_icon` | Icon color (Success, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_success_dark_text` | Text color (Success, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_success_light_background` | Background color (Success, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_success_light_border` | Border color (Success, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_success_light_icon` | Icon color (Success, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_success_light_text` | Text color (Success, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_warning_dark_background` | Background color (Warning, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_warning_dark_border` | Border color (Warning, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_warning_dark_icon` | Icon color (Warning, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_warning_dark_text` | Text color (Warning, Dark, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_warning_light_background` | Background color (Warning, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_warning_light_border` | Border color (Warning, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_warning_light_icon` | Icon color (Warning, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |
| `color_signal_warning_light_text` | Text color (Warning, Light, #RRGGBB) | Empty | Hex color (#RRGGBB), optionally empty |

### Typography

| Key | Meaning | Package default | Choices or range |
| --- | --- | --- | --- |
| `headnav_font_family` | Head navigation font family | Empty | — |
| `headnav_font_size` | Head navigation size (rem) | Empty | — |
| `headnav_font_weight` | Head navigation font weight | Empty | Empty / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `headnav_font_style` | Head navigation font style | Empty | Empty / `normal` / `italic` |
| `headnav_font_line_height` | Head navigation line height (multiplier) | Empty | — |
| `headnav_font_letter_spacing` | Head navigation letter spacing (em) | Empty | — |
| `headnav_font_align` | Head navigation alignment | Empty | Empty / `start` / `center` / `end` / `justify` |
| `headnav_font_transform` | Head navigation text transformation | Empty | Empty / `none` / `uppercase` / `lowercase` / `capitalize` |
| `info_font_family` | Info area font family | Empty | — |
| `info_font_size` | Info area size (rem) | Empty | — |
| `info_font_weight` | Info area font weight | Empty | Empty / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `info_font_style` | Info area font style | Empty | Empty / `normal` / `italic` |
| `info_font_line_height` | Info area line height (multiplier) | Empty | — |
| `info_font_letter_spacing` | Info area letter spacing (em) | Empty | — |
| `info_font_align` | Info area alignment | Empty | Empty / `start` / `center` / `end` / `justify` |
| `info_font_transform` | Info area text transformation | Empty | Empty / `none` / `uppercase` / `lowercase` / `capitalize` |
| `breadcrumb_font_align` | Breadcrumb alignment | Empty | `` / `start` / `center` / `end` / `justify` |
| `breadcrumb_font_family` | Breadcrumb font family | Empty | — |
| `breadcrumb_font_letter_spacing` | Breadcrumb letter spacing (em) | Empty | — |
| `breadcrumb_font_line_height` | Breadcrumb line height (multiplier) | Empty | — |
| `breadcrumb_font_size` | Breadcrumb size (rem) | Empty | — |
| `breadcrumb_font_style` | Breadcrumb font style | Empty | `` / `normal` / `italic` |
| `breadcrumb_font_transform` | Breadcrumb text transformation | Empty | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `breadcrumb_font_weight` | Breadcrumb font weight | Empty | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `button_font_family` | Buttons – Font family | Empty | — |
| `button_font_letter_spacing` | Buttons – Letter spacing (em) | Empty | — |
| `button_font_line_height` | Buttons – Line height (multiplier) | Empty | — |
| `button_font_size` | Buttons – Font size (rem) | Empty | — |
| `button_font_style` | Buttons – Font style | Empty | `` / `normal` / `italic` |
| `button_font_transform` | Buttons – Text transformation | Empty | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `button_font_weight` | Buttons – Font weight | Empty | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `caption_font_align` | Image caption · Text alignment | Empty | `` / `start` / `center` / `end` / `justify` |
| `caption_font_family` | Image caption · Font family | Empty | — |
| `caption_font_letter_spacing` | Image caption · Letter spacing (em) | Empty | — |
| `caption_font_line_height` | Image caption · Line height (multiplier) | Empty | — |
| `caption_font_size` | Image caption · Font size (rem) | Empty | — |
| `caption_font_style` | Image caption · Font style | Empty | `` / `normal` / `italic` |
| `caption_font_transform` | Image caption · Text transformation | Empty | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `caption_font_weight` | Image caption · Font weight | Empty | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `code_font_family` | Code · Font family | Empty | — |
| `code_font_letter_spacing` | Code · Letter spacing (em) | Empty | — |
| `code_font_line_height` | Code · Line height (multiplier) | Empty | — |
| `code_font_size` | Code · Font size (rem) | Empty | — |
| `code_font_style` | Code · Font style | Empty | `` / `normal` / `italic` |
| `code_font_weight` | Code · Font weight | Empty | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `console_font_family` | Console · Font family | Empty | — |
| `console_font_letter_spacing` | Console · Letter spacing (em) | Empty | — |
| `console_font_line_height` | Console · Line height (multiplier) | Empty | — |
| `console_font_size` | Console · Font size (rem) | Empty | — |
| `console_font_style` | Console · Font style | Empty | `` / `normal` / `italic` |
| `console_font_weight` | Console · Font weight | Empty | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `content_font_align` | Content – Text alignment | Empty | `` / `start` / `center` / `end` / `justify` |
| `content_font_family` | Content – Font family | Empty | — |
| `content_font_letter_spacing` | Content – Letter spacing (em) | Empty | — |
| `content_font_line_height` | Content – Line height (multiplier) | Empty | — |
| `content_font_size` | Content – Font size (rem) | Empty | — |
| `content_font_style` | Content – Font style | Empty | `` / `normal` / `italic` |
| `content_font_transform` | Content – Text transformation | Empty | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `content_font_weight` | Content – Font weight | Empty | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `field_font_align` | Field · Text alignment | Empty | `` / `start` / `center` / `end` / `justify` |
| `field_font_family` | Field · Font family | Empty | — |
| `field_font_letter_spacing` | Field · Letter spacing (em) | Empty | — |
| `field_font_line_height` | Field · Line height (multiplier) | Empty | — |
| `field_font_size` | Field · Font size (rem) | Empty | — |
| `field_font_style` | Field · Font style | Empty | `` / `normal` / `italic` |
| `field_font_weight` | Field · Font weight | Empty | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `font_fallback` | Fallback font | `automatic` | Automatic / System font / Sans serif (Arial) / Serif (Georgia) / Monospace |
| `font_family` | Template base font | `bootstrap` | — |
| `font_letter_spacing` | Letter spacing (em) | `0` | — |
| `font_letter_spacing_desktop` | Letter spacing · Desktop (em) | Empty | — |
| `font_letter_spacing_mobile` | Letter spacing · Smartphone (em) | Empty | — |
| `font_letter_spacing_tablet` | Letter spacing · Tablet (em) | Empty | — |
| `font_line_height` | Line height (multiplier) | `1.5` | — |
| `font_line_height_desktop` | Desktop line height (multiplier) | Empty | — |
| `font_line_height_mobile` | Phone line height (multiplier) | Empty | — |
| `font_line_height_tablet` | Tablet line height (multiplier) | Empty | — |
| `font_paragraph_spacing` | Paragraph spacing (rem) | `1` | — |
| `font_paragraph_spacing_desktop` | Paragraph spacing · Desktop (rem) | Empty | — |
| `font_paragraph_spacing_mobile` | Paragraph spacing · Smartphone (rem) | Empty | — |
| `font_paragraph_spacing_tablet` | Paragraph spacing · Tablet (rem) | Empty | — |
| `font_size` | Base font size on wide screens (rem) | `1` | — |
| `font_size_desktop` | Desktop font size (rem) | Empty | — |
| `font_size_mobile` | Phone font size (rem) | Empty | — |
| `font_size_tablet` | Tablet font size (rem) | Empty | — |
| `font_text_align` | Text alignment | `start` | Start / Centered / End / Justified |
| `font_weight` | Font weight | `400` | — |
| `font_word_spacing` | Word spacing (em) | `0` | — |
| `font_word_spacing_desktop` | Word spacing · Desktop (em) | Empty | — |
| `font_word_spacing_mobile` | Word spacing · Smartphone (em) | Empty | — |
| `font_word_spacing_tablet` | Word spacing · Tablet (em) | Empty | — |
| `footer_font_align` | Footer – Text alignment | Empty | `` / `start` / `center` / `end` / `justify` |
| `footer_font_family` | Footer – Font family | Empty | — |
| `footer_font_letter_spacing` | Footer – Letter spacing (em) | Empty | — |
| `footer_font_line_height` | Footer – Line height (multiplier) | Empty | — |
| `footer_font_size` | Footer – Font size (rem) | Empty | — |
| `footer_font_style` | Footer – Font style | Empty | `` / `normal` / `italic` |
| `footer_font_transform` | Footer – Text transformation | Empty | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `footer_font_weight` | Footer – Font weight | Empty | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `form_font_align` | Form · Text alignment | Empty | `` / `start` / `center` / `end` / `justify` |
| `form_font_family` | Form · Font family | Empty | — |
| `form_font_letter_spacing` | Form · Letter spacing (em) | Empty | — |
| `form_font_line_height` | Form · Line height (multiplier) | Empty | — |
| `form_font_size` | Form · Font size (rem) | Empty | — |
| `form_font_style` | Form · Font style | Empty | `` / `normal` / `italic` |
| `form_font_transform` | Form · Text transformation | Empty | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `form_font_weight` | Form · Font weight | Empty | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `header_tagline_align` | Tagline alignment | Empty | `` / `start` / `center` / `end` / `justify` |
| `header_tagline_family` | Tagline font family | Empty | — |
| `header_tagline_letter_spacing` | Tagline letter spacing (em) | Empty | — |
| `header_tagline_line_height` | Tagline line height (multiplier) | Empty | — |
| `header_tagline_size` | Tagline size (rem) | Empty | — |
| `header_tagline_style` | Tagline font style | Empty | `` / `normal` / `italic` |
| `header_tagline_transform` | Tagline text transformation | Empty | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `header_tagline_weight` | Tagline font weight | Empty | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `header_title_align` | Title alignment | Empty | `` / `start` / `center` / `end` / `justify` |
| `header_title_family` | Title font family | Empty | — |
| `header_title_letter_spacing` | Title letter spacing (em) | Empty | — |
| `header_title_line_height` | Title line height (multiplier) | Empty | — |
| `header_title_size` | Title size (rem) | Empty | — |
| `header_title_style` | Title font style | Empty | `` / `normal` / `italic` |
| `header_title_transform` | Title text transformation | Empty | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `header_title_weight` | Title font weight | Empty | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `heading_align_h1` | Text alignment H1 | Empty | `` / `start` / `center` / `end` / `justify` |
| `heading_align_h2` | Text alignment H2 | Empty | `` / `start` / `center` / `end` / `justify` |
| `heading_align_h3` | Text alignment H3 | Empty | `` / `start` / `center` / `end` / `justify` |
| `heading_align_h4` | Text alignment H4 | Empty | `` / `start` / `center` / `end` / `justify` |
| `heading_align_h5` | Text alignment H5 | Empty | `` / `start` / `center` / `end` / `justify` |
| `heading_align_h6` | Text alignment H6 | Empty | `` / `start` / `center` / `end` / `justify` |
| `heading_divider_h1` | Bottom divider H1 | Empty | `` / `0` / `1px solid currentColor` |
| `heading_divider_h2` | Bottom divider H2 | Empty | `` / `0` / `1px solid currentColor` |
| `heading_divider_h3` | Bottom divider H3 | Empty | `` / `0` / `1px solid currentColor` |
| `heading_divider_h4` | Bottom divider H4 | Empty | `` / `0` / `1px solid currentColor` |
| `heading_divider_h5` | Bottom divider H5 | Empty | `` / `0` / `1px solid currentColor` |
| `heading_divider_h6` | Bottom divider H6 | Empty | `` / `0` / `1px solid currentColor` |
| `heading_family_h1` | Font family H1 | `serif` | — |
| `heading_family_h2` | Font family H2 | `serif` | — |
| `heading_family_h3` | Font family H3 | `serif` | — |
| `heading_family_h4` | Font family H4 | `serif` | — |
| `heading_family_h5` | Font family H5 | `serif` | — |
| `heading_family_h6` | Font family H6 | `serif` | — |
| `heading_letter_spacing_h1` | Letter spacing (em) H1 | Empty | — |
| `heading_letter_spacing_h2` | Letter spacing (em) H2 | Empty | — |
| `heading_letter_spacing_h3` | Letter spacing (em) H3 | Empty | — |
| `heading_letter_spacing_h4` | Letter spacing (em) H4 | Empty | — |
| `heading_letter_spacing_h5` | Letter spacing (em) H5 | Empty | — |
| `heading_letter_spacing_h6` | Letter spacing (em) H6 | Empty | — |
| `heading_line_height_h1` | Line height (multiplier) H1 | Empty | — |
| `heading_line_height_h2` | Line height (multiplier) H2 | Empty | — |
| `heading_line_height_h3` | Line height (multiplier) H3 | Empty | — |
| `heading_line_height_h4` | Line height (multiplier) H4 | Empty | — |
| `heading_line_height_h5` | Line height (multiplier) H5 | Empty | — |
| `heading_line_height_h6` | Line height (multiplier) H6 | Empty | — |
| `heading_size_h1` | Font size H1 (rem) | Empty | — |
| `heading_size_h2` | Font size H2 (rem) | Empty | — |
| `heading_size_h3` | Font size H3 (rem) | Empty | — |
| `heading_size_h4` | Font size H4 (rem) | Empty | — |
| `heading_size_h5` | Font size H5 (rem) | Empty | — |
| `heading_size_h6` | Font size H6 (rem) | Empty | — |
| `heading_style_h1` | Font style H1 | Empty | `` / `normal` / `italic` |
| `heading_style_h2` | Font style H2 | Empty | `` / `normal` / `italic` |
| `heading_style_h3` | Font style H3 | Empty | `` / `normal` / `italic` |
| `heading_style_h4` | Font style H4 | Empty | `` / `normal` / `italic` |
| `heading_style_h5` | Font style H5 | Empty | `` / `normal` / `italic` |
| `heading_style_h6` | Font style H6 | Empty | `` / `normal` / `italic` |
| `heading_transform_h1` | Text transformation H1 | Empty | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `heading_transform_h2` | Text transformation H2 | Empty | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `heading_transform_h3` | Text transformation H3 | Empty | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `heading_transform_h4` | Text transformation H4 | Empty | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `heading_transform_h5` | Text transformation H5 | Empty | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `heading_transform_h6` | Text transformation H6 | Empty | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `heading_weight_h1` | Font weight H1 | Empty | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `heading_weight_h2` | Font weight H2 | Empty | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `heading_weight_h3` | Font weight H3 | Empty | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `heading_weight_h4` | Font weight H4 | Empty | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `heading_weight_h5` | Font weight H5 | Empty | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `heading_weight_h6` | Font weight H6 | Empty | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `link_font_family` | Content links – Font family | Empty | — |
| `link_font_letter_spacing` | Content links – Letter spacing (em) | Empty | — |
| `link_font_line_height` | Content links – Line height (multiplier) | Empty | — |
| `link_font_size` | Content links – Font size (rem) | Empty | — |
| `link_font_style` | Content links – Font style | Empty | `` / `normal` / `italic` |
| `link_font_transform` | Content links – Text transformation | Empty | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `link_font_weight` | Content links – Font weight | Empty | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `list_font_align` | List · Text alignment | Empty | `` / `start` / `center` / `end` / `justify` |
| `list_font_family` | List · Font family | Empty | — |
| `list_font_letter_spacing` | List · Letter spacing (em) | Empty | — |
| `list_font_line_height` | List · Line height (multiplier) | Empty | — |
| `list_font_size` | List · Font size (rem) | Empty | — |
| `list_font_style` | List · Font style | Empty | `` / `normal` / `italic` |
| `list_font_transform` | List · Text transformation | Empty | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `list_font_weight` | List · Font weight | Empty | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `navigation_font_align` | Menu link alignment | Empty | `` / `start` / `center` / `end` / `justify` |
| `navigation_font_family` | Menu link font family | Empty | — |
| `navigation_font_letter_spacing` | Menu link letter spacing (em) | Empty | — |
| `navigation_font_line_height` | Menu link line height (multiplier) | Empty | — |
| `navigation_font_size` | Menu link size (rem) | Empty | — |
| `navigation_font_style` | Menu link font style | Empty | `` / `normal` / `italic` |
| `navigation_font_transform` | Menu link text transformation | Empty | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `navigation_font_weight` | Menu link font weight | Empty | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `notice_font_align` | Notice · Text alignment | Empty | `` / `start` / `center` / `end` / `justify` |
| `notice_font_family` | Notice · Font family | Empty | — |
| `notice_font_letter_spacing` | Notice · Letter spacing (em) | Empty | — |
| `notice_font_line_height` | Notice · Line height (multiplier) | Empty | — |
| `notice_font_size` | Notice · Font size (rem) | Empty | — |
| `notice_font_style` | Notice · Font style | Empty | `` / `normal` / `italic` |
| `notice_font_transform` | Notice · Text transformation | Empty | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `notice_font_weight` | Notice · Font weight | Empty | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `quote_font_align` | Quote · Text alignment | Empty | `` / `start` / `center` / `end` / `justify` |
| `quote_font_family` | Quote · Font family | Empty | — |
| `quote_font_letter_spacing` | Quote · Letter spacing (em) | Empty | — |
| `quote_font_line_height` | Quote · Line height (multiplier) | Empty | — |
| `quote_font_size` | Quote · Font size (rem) | Empty | — |
| `quote_font_style` | Quote · Font style | Empty | `` / `normal` / `italic` |
| `quote_font_transform` | Quote · Text transformation | Empty | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `quote_font_weight` | Quote · Font weight | Empty | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `sidebar_font_align` | Sidebar – Text alignment | Empty | `` / `start` / `center` / `end` / `justify` |
| `sidebar_font_family` | Sidebar – Font family | Empty | — |
| `sidebar_font_letter_spacing` | Sidebar – Letter spacing (em) | Empty | — |
| `sidebar_font_line_height` | Sidebar – Line height (multiplier) | Empty | — |
| `sidebar_font_size` | Sidebar – Font size (rem) | Empty | — |
| `sidebar_font_style` | Sidebar – Font style | Empty | `` / `normal` / `italic` |
| `sidebar_font_transform` | Sidebar – Text transformation | Empty | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `sidebar_font_weight` | Sidebar – Font weight | Empty | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `table_cell_font_align` | Table cell · Text alignment | Empty | `` / `start` / `center` / `end` / `justify` |
| `table_cell_font_family` | Table cell · Font family | Empty | — |
| `table_cell_font_letter_spacing` | Table cell · Letter spacing (em) | Empty | — |
| `table_cell_font_line_height` | Table cell · Line height (multiplier) | Empty | — |
| `table_cell_font_size` | Table cell · Font size (rem) | Empty | — |
| `table_cell_font_style` | Table cell · Font style | Empty | `` / `normal` / `italic` |
| `table_cell_font_transform` | Table cell · Text transformation | Empty | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `table_cell_font_weight` | Table cell · Font weight | Empty | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `table_heading_font_align` | Table heading · Text alignment | Empty | `` / `start` / `center` / `end` / `justify` |
| `table_heading_font_family` | Table heading · Font family | Empty | — |
| `table_heading_font_letter_spacing` | Table heading · Letter spacing (em) | Empty | — |
| `table_heading_font_line_height` | Table heading · Line height (multiplier) | Empty | — |
| `table_heading_font_size` | Table heading · Font size (rem) | Empty | — |
| `table_heading_font_style` | Table heading · Font style | Empty | `` / `normal` / `italic` |
| `table_heading_font_transform` | Table heading · Text transformation | Empty | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `table_heading_font_weight` | Table heading · Font weight | Empty | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |

### Navigation

| Key | Meaning | Package default | Choices or range |
| --- | --- | --- | --- |
| `breadcrumb_compact` | Use compact spacing for the page path and history | Off | On / Off |
| `breadcrumb_history` | Show the DokuWiki page history trail | Off | On / Off |
| `breadcrumb_home_display` | Start page display in the page path and history | `text` | Text / Icon / Icon and text |
| `breadcrumb_path` | Show the hierarchical page path | On | On / Off |
| `breadcrumb_separator` | Separator in the page path and history | `slash` | Slash (/) / Winkelzeichen (›) / Dot (·) |
| `breadcrumb_show_current` | Show the current page in the page path and history | On | On / Off |
| `breadcrumb_sticky` | Keep the page path and history visible while scrolling | On | On / Off |
| `breadcrumb_visible_desktop` | Show the page path and history on desktops | On | On / Off |
| `breadcrumb_visible_mobile` | Show the page path and history on smartphones | On | On / Off |
| `breadcrumb_visible_tablet` | Show the page path and history on tablets | On | On / Off |
| `navigation_menus` | Centrally managed navigation menus | Empty list | — |
| `search_display` | Search display | `field` | Search field / Search icon |
| `search_max_suggestions` | Maximum live search suggestions (1–50) | `8` | 1–50 |
| `search_min_chars` | Minimum characters for live search suggestions (1–20) | `3` | 1–20 |
| `search_placeholder` | Search field placeholder (empty = DokuWiki default) | Empty | — |
| `search_position` | Search position | `header` | Header / Sidebar |
| `search_suggestions` | Show live search suggestions | On | On / Off |
| `search_visible_desktop` | Show search on desktop | On | On / Off |
| `search_visible_mobile` | Show search on smartphones | On | On / Off |
| `search_visible_tablet` | Show search on tablets | On | On / Off |
| `sitemap_excluded_namespaces` | Namespaces excluded from the page index (technical names separated by commas) | Empty | — |
| `sitemap_excluded_pages` | Pages excluded from the page index (full page IDs separated by commas) | Empty | — |
| `sitemap_hide_empty` | Hide namespaces without visible pages in the page index | Off | On / Off |
| `sitemap_icons` | Show folder and page icons in the page index | Off | On / Off |
| `sitemap_labels` | Page index labels | `native` | DokuWiki default / Page titles / Page IDs |
| `sitemap_max_depth` | Maximum namespace depth in the page index (0 = unlimited) | `0` | — |
| `sitemap_remember_branches` | Remember expanded page index branches in the browser | Off | On / Off |
| `sitemap_sort` | Page index sort order | `id` | By page ID / By page title |
| `toc_content_sticky` | Keep the table of contents above the page content visible while scrolling | Off | On / Off |
| `toc_enabled` | Show table of contents on wiki pages | On | On / Off |
| `toc_highlight_active` | Highlight the current section in the table of contents | On | On / Off |
| `toc_overlay_state` | Initial state of the table of contents overlay | `closed` | Collapsed / Expanded / Restore last state |
| `toc_position` | Table of contents position | `overlay` | Overlay below the information area / Above the page content / Sidebar |
| `toc_position_desktop` | Table of contents position (Desktop) | `inherit` | Use general position / Overlay below the information area / Above the page content / Sidebar |
| `toc_position_mobile` | Table of contents position (Phone) | `inherit` | Use general position / Overlay below the information area / Above the page content / Sidebar |
| `toc_position_tablet` | Table of contents position (Tablet) | `inherit` | Use general position / Overlay below the information area / Above the page content / Sidebar |
| `toc_smooth_scroll` | Scroll smoothly when following table of contents links | Off | On / Off |
| `toc_visible_desktop` | Show table of contents on desktop | On | On / Off |
| `toc_visible_mobile` | Show table of contents on smartphones | On | On / Off |
| `toc_visible_tablet` | Show table of contents on tablets | On | On / Off |
| `tools_custom_groups` | Custom tool groups (e.g. organisation=Organisation &#124; maintenance=Maintenance) | Empty | — |
| `tools_disabled_items` | Hide individual sidebar tools (comma-separated DokuWiki types, e.g. recent, revs) | Empty | — |
| `tools_display` | Sidebar tool display | `text` | Text / Icon / Icon and text |
| `tools_group_assignments` | Assign tools to custom groups (e.g. recent=organisation &#124; revs=maintenance) | Empty | — |
| `tools_group_labels` | Standard tool group headings (site_tools, page_tools, user_tools) | Empty | — |
| `tools_group_order` | Order of tool groups (site_tools, page_tools, user_tools) | Empty | — |
| `tools_item_icons` | Tool icons (e.g. recent=document; options: calendar, folder, document, history, link, arrow, settings) | Empty | — |
| `tools_item_labels` | Custom tool labels (e.g. recent=Changes &#124; revs=Versions) | Empty | — |
| `tools_item_order` | Order tools within their groups (comma-separated DokuWiki types) | Empty | — |
| `tools_page_enabled` | Show page tools in the sidebar | On | On / Off |
| `tools_site_enabled` | Show site tools in the sidebar | On | On / Off |
| `tools_user_enabled` | Show user tools in the sidebar | On | On / Off |
| `tools_visible_desktop` | Show tool groups on desktops | On | On / Off |
| `tools_visible_mobile` | Show tool groups on smartphones | On | On / Off |
| `tools_visible_tablet` | Show tool groups on tablets | On | On / Off |

### Sidebar

| Key | Meaning | Package default | Choices or range |
| --- | --- | --- | --- |
| `sidebar_allow_resize` | Allow users to resize the expanded sidebar | Off | On / Off |
| `sidebar_allow_toggle` | Allow collapsing and expanding the sidebar on tablets and desktops | On | On / Off |
| `sidebar_animation_ms` | Compact sidebar animation in milliseconds (0 = off) | `0` | — |
| `sidebar_assigned_module_collapsible` | Collapsible assigned sidebar modules | `{}` | — |
| `sidebar_assigned_module_devices` | Device filters for assigned sidebar modules | `{}` | — |
| `sidebar_assigned_module_hide_groups` | Group rules for assigned sidebar modules | `{}` | — |
| `sidebar_assigned_module_hide_namespaces` | Namespace rules for assigned sidebar modules | `{}` | — |
| `sidebar_assigned_module_hide_pages` | Page rules for assigned sidebar modules | `{}` | — |
| `sidebar_assigned_module_icon` | Icons for assigned sidebar modules | `{}` | — |
| `sidebar_assigned_module_spacing` | Spacing for assigned sidebar modules | `{}` | — |
| `sidebar_assigned_module_title` | Headings for assigned sidebar modules | `{}` | — |
| `sidebar_collapsed_display` | Collapsed sidebar on tablets and desktops | `compact` | Compact icon bar / Fully hidden |
| `sidebar_enabled` | Enable the sidebar | On | On / Off |
| `sidebar_hidden_modules` | Hidden sidebar modules (toc, sitemap, wiki_page, tools) | Empty | — |
| `sidebar_hide_groups` | Hide the sidebar for these user groups (comma-separated) | Empty | — |
| `sidebar_hide_namespaces` | Hide the sidebar in these namespaces (comma-separated) | Empty | — |
| `sidebar_hide_pages` | Hide the sidebar on these pages (comma-separated page IDs) | Empty | — |
| `sidebar_initial_desktop` | Initial sidebar state on desktops | `expanded` | Compact / Expanded |
| `sidebar_initial_tablet` | Initial sidebar state on tablets | `compact` | Compact / Expanded |
| `sidebar_mode_desktop` | Sidebar on desktops | `inherit` | Use existing behavior / Expanded / Compact icon bar / Offcanvas / Fully hidden |
| `sidebar_mode_mobile` | Sidebar on phones | `inherit` | Use existing behavior / Expanded / Compact icon bar / Offcanvas / Fully hidden |
| `sidebar_mode_tablet` | Sidebar on tablets | `inherit` | Use existing behavior / Expanded / Compact icon bar / Offcanvas / Fully hidden |
| `sidebar_module_collapsible_toc` | Table of contents collapsible | Off | On / Off |
| `sidebar_module_collapsible_tools` | Tool groups collapsible | Off | On / Off |
| `sidebar_module_collapsible_wiki_page` | Included wiki page collapsible | Off | On / Off |
| `sidebar_module_dividers` | Sidebar modules with a divider (toc, sitemap, wiki_page, tools) | Empty | — |
| `sidebar_module_hide_groups_sitemap` | Sitemap – For user groups (comma-separated) | Empty | — |
| `sidebar_module_hide_groups_toc` | Table of contents – For user groups (comma-separated) | Empty | — |
| `sidebar_module_hide_groups_tools` | Tool groups – For user groups (comma-separated) | Empty | — |
| `sidebar_module_hide_groups_wiki_page` | Included wiki page – For user groups (comma-separated) | Empty | — |
| `sidebar_module_hide_namespaces_sitemap` | Sitemap – In namespaces (comma-separated) | Empty | — |
| `sidebar_module_hide_namespaces_toc` | Table of contents – In namespaces (comma-separated) | Empty | — |
| `sidebar_module_hide_namespaces_tools` | Tool groups – In namespaces (comma-separated) | Empty | — |
| `sidebar_module_hide_namespaces_wiki_page` | Included wiki page – In namespaces (comma-separated) | Empty | — |
| `sidebar_module_hide_pages_sitemap` | Sitemap – On pages (comma-separated) | Empty | — |
| `sidebar_module_hide_pages_toc` | Table of contents – On pages (comma-separated) | Empty | — |
| `sidebar_module_hide_pages_tools` | Tool groups – On pages (comma-separated) | Empty | — |
| `sidebar_module_hide_pages_wiki_page` | Included wiki page – On pages (comma-separated) | Empty | — |
| `sidebar_module_icon_sitemap` | Icon for sitemap | `default` | `default` / `document` / `tree` / `folder` / `settings` |
| `sidebar_module_icon_toc` | Icon for table of contents | `default` | `default` / `document` / `tree` / `folder` / `settings` |
| `sidebar_module_icon_tools` | Icon for tool groups | `default` | `default` / `document` / `tree` / `folder` / `settings` |
| `sidebar_module_icon_wiki_page` | Icon for included wiki page | `default` | `default` / `document` / `tree` / `folder` / `settings` |
| `sidebar_module_order` | Sidebar module order (toc, sitemap, wiki_page, tools) | Empty | — |
| `sidebar_module_sitemap_visible_desktop` | Sitemap – On Desktop | On | On / Off |
| `sidebar_module_sitemap_visible_mobile` | Sitemap – On Smartphone | On | On / Off |
| `sidebar_module_sitemap_visible_tablet` | Sitemap – On Tablet | On | On / Off |
| `sidebar_module_spacing_sitemap` | Additional spacing above sitemap (0 / 0.25 / 0.5 / 1 / 1.5 rem) | `0` | `0` / `1` / `2` / `3` / `4` |
| `sidebar_module_spacing_toc` | Additional spacing above table of contents (0 / 0.25 / 0.5 / 1 / 1.5 rem) | `0` | `0` / `1` / `2` / `3` / `4` |
| `sidebar_module_spacing_tools` | Additional spacing above tool groups (0 / 0.25 / 0.5 / 1 / 1.5 rem) | `0` | `0` / `1` / `2` / `3` / `4` |
| `sidebar_module_spacing_wiki_page` | Additional spacing above included wiki page (0 / 0.25 / 0.5 / 1 / 1.5 rem) | `0` | `0` / `1` / `2` / `3` / `4` |
| `sidebar_module_title_sitemap` | Heading for sitemap | Empty | — |
| `sidebar_module_title_toc` | Heading for table of contents | Empty | — |
| `sidebar_module_title_tools` | Heading for tool groups | Empty | — |
| `sidebar_module_title_wiki_page` | Heading for included wiki page | Empty | — |
| `sidebar_module_toc_visible_desktop` | Table of contents – On Desktop | On | On / Off |
| `sidebar_module_toc_visible_mobile` | Table of contents – On Smartphone | On | On / Off |
| `sidebar_module_toc_visible_tablet` | Table of contents – On Tablet | On | On / Off |
| `sidebar_module_tools_visible_desktop` | Tool groups – On Desktop | On | On / Off |
| `sidebar_module_tools_visible_mobile` | Tool groups – On Smartphone | On | On / Off |
| `sidebar_module_tools_visible_tablet` | Tool groups – On Tablet | On | On / Off |
| `sidebar_module_wiki_page_visible_desktop` | Included wiki page – On Desktop | On | On / Off |
| `sidebar_module_wiki_page_visible_mobile` | Included wiki page – On Smartphone | On | On / Off |
| `sidebar_module_wiki_page_visible_tablet` | Included wiki page – On Tablet | On | On / Off |
| `sidebar_offcanvas_close_link` | Close the offcanvas after following a link | On | On / Off |
| `sidebar_offcanvas_close_outside` | Close the offcanvas when clicking outside | On | On / Off |
| `sidebar_offcanvas_effect` | Offcanvas opening effect | `overlay` | Overlay content / Push content |
| `sidebar_position` | Sidebar position | `left` | Left / Right |
| `sidebar_remember_state` | Remember the sidebar state on tablets and desktops | On | On / Off |
| `sidebar_scroll_fit_height` | Fit the fixed sidebar to the available viewport height | On | On / Off |
| `sidebar_scroll_keep_search` | Keep the sidebar search visible while scrolling | Off | On / Off |
| `sidebar_scroll_keep_toggle` | Keep the sidebar button visible while scrolling | On | On / Off |
| `sidebar_scroll_mode` | Sidebar scrolling on desktop and tablet | `fixed` | Sticky with independent scrolling / Scroll with the page content |
| `sidebar_scroll_mode_desktop` | Scroll mode on desktops | `inherit` | Use shared scroll mode / Sticky with independent scrolling / Scroll with the page content |
| `sidebar_scroll_mode_tablet` | Scroll mode on tablets | `inherit` | Use shared scroll mode / Sticky with independent scrolling / Scroll with the page content |
| `sidebar_toggle_display` | Sidebar button display | `text` | Text / Icon / Icon and text |
| `sidebar_toggle_position` | Sidebar button position in the information bar | `default` | Default / Start / End |
| `sidebar_toggle_tooltip` | Show a tooltip on the sidebar button | Off | On / Off |
| `sidebar_width_collapsed` | Collapsed sidebar width (48–160 px) | `48` | 48–160 |
| `sidebar_width_collapsed_max` | Maximum compact width in pixels | `160` | 48–160 |
| `sidebar_width_collapsed_min` | Minimum compact width in pixels | `48` | 48–160 |
| `sidebar_width_expanded` | Expanded sidebar width (180–480 px) | `280` | 180–480 |
| `sidebar_width_expanded_max` | Maximum expanded width in pixels | `480` | 180–480 |
| `sidebar_width_expanded_min` | Minimum expanded width in pixels | `180` | 180–480 |

### Footer

| Key | Meaning | Package default | Choices or range |
| --- | --- | --- | --- |
| `footer_columns` | Footer column configuration (JSON) | Empty | Managed in the relevant configuration panel |
| `footer_area_align_desktop` | Area alignment (desktop) | `auto` | `auto` / `start` / `center` / `end` |
| `footer_area_align_mobile` | Area alignment (mobile) | `auto` | `auto` / `start` / `center` / `end` |
| `footer_area_align_tablet` | Area alignment (tablet) | `auto` | `auto` / `start` / `center` / `end` |
| `footer_area_info` | Wiki title and page information | On | On / Off |
| `footer_area_info_desktop` | Wiki title and page information (desktop) | `1` | `1` / `0` |
| `footer_area_info_mobile` | Wiki title and page information (mobile) | `1` | `1` / `0` |
| `footer_area_info_tablet` | Wiki title and page information (tablet) | `1` | `1` / `0` |
| `footer_area_navigation` | Footer navigation | On | On / Off |
| `footer_area_navigation_desktop` | Footer navigation (desktop) | `1` | `1` / `0` |
| `footer_area_navigation_mobile` | Footer navigation (mobile) | `1` | `1` / `0` |
| `footer_area_navigation_tablet` | Footer navigation (tablet) | `1` | `1` / `0` |
| `footer_area_order` | Area order | `info-navigation-widgets` | `info-navigation-widgets` / `info-widgets-navigation` / `navigation-info-widgets` / `navigation-widgets-info` / `widgets-info-navigation` / `widgets-navigation-info` |
| `footer_area_order_desktop` | Area order (desktop) | `inherit` | `inherit` / `info-navigation-widgets` / `info-widgets-navigation` / `navigation-info-widgets` / `navigation-widgets-info` / `widgets-info-navigation` / `widgets-navigation-info` |
| `footer_area_order_mobile` | Area order (mobile) | `inherit` | `inherit` / `info-navigation-widgets` / `info-widgets-navigation` / `navigation-info-widgets` / `navigation-widgets-info` / `widgets-info-navigation` / `widgets-navigation-info` |
| `footer_area_order_tablet` | Area order (tablet) | `inherit` | `inherit` / `info-navigation-widgets` / `info-widgets-navigation` / `navigation-info-widgets` / `navigation-widgets-info` / `widgets-info-navigation` / `widgets-navigation-info` |
| `footer_area_rows_desktop` | Row layout (desktop) | `inherit` | `inherit` / `stacked` / `single` / `columns-2` / `columns-3` |
| `footer_area_rows_mobile` | Row layout (mobile) | `inherit` | `inherit` / `stacked` / `single` / `columns-2` / `columns-3` |
| `footer_area_rows_tablet` | Row layout (tablet) | `inherit` | `inherit` / `stacked` / `single` / `columns-2` / `columns-3` |
| `footer_area_widgets` | Widgets | On | On / Off |
| `footer_area_widgets_desktop` | Widgets (desktop) | `1` | `1` / `0` |
| `footer_area_widgets_mobile` | Widgets (mobile) | `1` | `1` / `0` |
| `footer_area_widgets_tablet` | Widgets (tablet) | `1` | `1` / `0` |
| `footer_copyright_enabled` | Show copyright in the footer | Off | On / Off |
| `footer_copyright_start_year` | Start year | Empty | — |
| `footer_copyright_text` | Copyright text | Empty | — |
| `footer_copyright_url` | Copyright link (optional, HTTP or HTTPS) | Empty | — |
| `footer_copyright_year_mode` | Year display | `none` | `none` / `current` / `range` |
| `footer_enabled` | Show footer | On | On / Off |
| `footer_hide_groups` | Hide the footer for these user groups (comma-separated) | Empty | — |
| `footer_hide_namespaces` | Hide the footer in these namespaces (comma-separated) | Empty | — |
| `footer_hide_pages` | Hide the footer on these pages (comma-separated page IDs) | Empty | — |
| `footer_info_align_desktop` | Page information alignment (desktop) | `start` | `start` / `center` / `end` |
| `footer_info_align_mobile` | Page information alignment (mobile) | `start` | `start` / `center` / `end` |
| `footer_info_align_tablet` | Page information alignment (tablet) | `start` | `start` / `center` / `end` |
| `footer_info_layout_desktop` | Page information layout (desktop) | `horizontal` | `horizontal` / `vertical` / `columns` |
| `footer_info_layout_mobile` | Page information layout (mobile) | `horizontal` | `horizontal` / `vertical` / `columns` |
| `footer_info_layout_tablet` | Page information layout (tablet) | `horizontal` | `horizontal` / `vertical` / `columns` |
| `footer_info_mode_desktop` | Page information display (desktop) | `text` | `text` / `icons` / `both` |
| `footer_info_mode_mobile` | Page information display (mobile) | `text` | `text` / `icons` / `both` |
| `footer_info_mode_tablet` | Page information display (tablet) | `text` | `text` / `icons` / `both` |
| `footer_info_order` | Page information order | `name-modified-editor` | `name-modified-editor` / `name-editor-modified` / `modified-name-editor` / `modified-editor-name` / `editor-name-modified` / `editor-modified-name` |
| `footer_info_separator` | Separator | `dot` | `dot` / `bar` / `dash` / `none` |
| `footer_mode` | Footer position | `sticky` | `sticky` / `normal` |
| `footer_navigation_align_desktop` | Alignment (Desktop) | `start` | `start` / `center` / `end` |
| `footer_navigation_align_mobile` | Alignment (Phone) | `start` | `start` / `center` / `end` |
| `footer_navigation_align_tablet` | Alignment (Tablet) | `start` | `start` / `center` / `end` |
| `footer_navigation_collapsible_mobile` | Collapsible navigation groups on phones | Off | On / Off |
| `footer_navigation_headings` | Show group headings | On | On / Off |
| `footer_navigation_icons` | Show link icons | On | On / Off |
| `footer_navigation_layout_desktop` | Layout (Desktop) | `vertical` | `vertical` / `horizontal` / `columns` |
| `footer_navigation_layout_mobile` | Layout (Phone) | `vertical` | `vertical` / `horizontal` / `columns` |
| `footer_navigation_layout_tablet` | Layout (Tablet) | `vertical` | `vertical` / `horizontal` / `columns` |
| `footer_navigation_limit` | Maximum number of navigation groups (0 = unlimited) | `0` | — |
| `footer_navigation_order` | Navigation group order | Empty | — |
| `footer_notice_align_desktop` | Alignment (desktop) | `start` | `start` / `center` / `end` |
| `footer_notice_align_mobile` | Alignment (mobile) | `start` | `start` / `center` / `end` |
| `footer_notice_align_tablet` | Alignment (tablet) | `start` | `start` / `center` / `end` |
| `footer_notice_layout_desktop` | Row layout (desktop) | `stacked` | `stacked` / `inline` |
| `footer_notice_layout_mobile` | Row layout (mobile) | `stacked` | `stacked` / `inline` |
| `footer_notice_layout_tablet` | Row layout (tablet) | `stacked` | `stacked` / `inline` |
| `footer_notice_order_desktop` | Order (desktop) | `copyright-tagline` | `copyright-tagline` / `tagline-copyright` |
| `footer_notice_order_mobile` | Order (mobile) | `copyright-tagline` | `copyright-tagline` / `tagline-copyright` |
| `footer_notice_order_tablet` | Order (tablet) | `copyright-tagline` | `copyright-tagline` / `tagline-copyright` |
| `footer_rows` | Row layout | `stacked` | `stacked` / `single` |
| `footer_tagline_enabled` | Show tagline in the footer | Off | On / Off |
| `footer_tagline_url` | Tagline link (optional, HTTP or HTTPS) | Empty | — |
| `footer_visible_desktop` | Show the footer on desktops | On | On / Off |
| `footer_visible_mobile` | Show the footer on phones | On | On / Off |
| `footer_visible_tablet` | Show the footer on tablets | On | On / Off |
| `footer_widget_layout` | Widget layout | `vertical` | `vertical` / `horizontal` / `columns` |
| `footer_widget_order` | Footer widget order | Empty list | — |

### Design profiles

| Key | Meaning | Package default | Choices or range |
| --- | --- | --- | --- |
| `active_design_profile` | ID of the globally active design profile. | Empty | Managed in the relevant configuration panel |

### Backups

| Key | Meaning | Package default | Choices or range |
| --- | --- | --- | --- |
| `backup_automatic_limit` | Maximum number of automatic backups. | `10` | Managed in the relevant configuration panel |
| `backup_before_save` | Automatically back up settings before saving changes. | `0` | Managed in the relevant configuration panel |
