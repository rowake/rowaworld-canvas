# RoWa Canvas - User Guide

[Deutsch](RoWa-Canvas-Benutzerhandbuch.md)

Write, navigate, and check DokuWiki pages with RoWa Canvas. The examples distinguish standard DokuWiki markup from features that require RoWa Canvas Admin or WRAP.

- [Create and edit wiki pages](#create-and-edit-wiki-pages)
- [Create a page with a table of contents](#create-a-page-with-a-table-of-contents)
- [Add an image with a description](#add-an-image-with-a-description)
- [Images, galleries, and before-and-after comparisons](#images-galleries-and-before-and-after-comparisons)
- [Links, file references, and media](#links-file-references-and-media)
- [Source code, console commands, and downloads](#source-code-console-commands-and-downloads)
- [Create a simple table](#create-a-simple-table)
- [Structure text, notices, and instructions](#structure-text-notices-and-instructions)
- [Page overviews and reusable content](#page-overviews-and-reusable-content)
- [Navigate the wiki](#navigate-the-wiki)
- [Screen and print layout](#screen-and-print-layout)
- [Check print and HTML output](#check-print-and-html-output)
- [Before publishing a wiki page](#before-publishing-a-wiki-page)

## Create and edit wiki pages

In this chapter, you create a page for an equipment handover, preview it, and save it. The first example uses standard DokuWiki markup.

### 1. Create a page

1. Open an existing overview page where you want to link to the new page. Choose **Edit this page** if it is available.
1. Add the following link and save the overview page. Use a different namespace if `werkstatt` is already reserved for other content in your wiki.
1. Open the **Equipment handover** link. If the destination page does not exist and you have permission to create it, choose **Create this page**.

```text
[[werkstatt:geraeteuebergabe|Equipment handover]]
```

`werkstatt` is the namespace, `geraeteuebergabe` is the page within it, and **Equipment handover** is the link text. A new page may show a **404 – Page not found** notice. If the page already exists, the link opens the existing article.

### 2. Add markup and check the preview

Paste the following markup into the editor. The equals signs mark the page title and section headings. Two spaces followed by an asterisk start a list item.

```text
====== Equipment handover ======

Use this checklist before issuing a loan device.

===== Preparation =====

  * Check the inventory number
  * Set out the charger and bag

===== Handover =====

  * Check the accessories together
  * Record who received the device

===== Return =====

Record the return date and storage location.
```

Choose **Preview** to check the headings, spacing, and lists before saving. Under **Edit summary**, describe what you changed, for example `Added a handover checklist`, then click **Save**.

### 3. Edit an existing page

Open the article and choose **Edit this page**. If DokuWiki shows an **Edit** button for a section, use it to open that section directly. Preview the changes, then save them with a short summary. To open earlier revisions, choose **Old revisions** in the page tools if it is available.

If a button is missing, sign in if necessary and check whether you have permission to create or edit pages in that namespace. DokuWiki controls permissions. The location of the tools depends on the Canvas configuration.

### What RoWa Canvas provides

| Feature | How to use it |
| --- | --- |
| **Edit action in the page layout** | RoWa Canvas can place the action for creating or editing a page above the article. |
| **Table of contents in different locations** | When there are enough headings, you can jump straight to a section. Depending on the configuration, the table of contents appears in the sidebar, above the article, or as an expandable overlay below the information area. |
| **Layout for narrow windows** | Check tables, images, and navigation at phone widths. Depending on the configuration, you can open the sidebar with a button. |
| **Color mode and print view** | If the color mode switch is available, check the article in **Light** and **Dark** modes. Use **Print page** in the page tools or the browser's print preview to review the printed output. |
| **Canvas step lists** | With RoWa Canvas Admin, you can present detailed instructions as numbered steps. |

If RoWa Canvas Admin is active, replace the simple list under **Handover** with the following markup. In the preview, both steps should be numbered.

```text
<canvassteps>
<canvasstep>
**Check the accessories**

Check the charger and bag against the handover form.
</canvasstep>
<canvasstep>
**Record who received the device**

Write down who received the equipment.
</canvasstep>
</canvassteps>
```

## Create a page with a table of contents

A table of contents lets you jump straight to the section you need on a long page. DokuWiki builds it from the headings. RoWa Canvas styles and positions it according to the wiki configuration.

### 1. Write the page headings

Open a test page for editing and paste the following DokuWiki markup. Use six equals signs on each side for the page title, five for main sections, and four for subsections. In this example, **Accessories** is one level below **Preparation**.

```text
====== Equipment handover ======

Use this guide to issue and take back a loan device.

===== Preparation =====

Check which device is scheduled for handover.

==== Accessories ====

Set out the charger and bag.

===== Handover =====

Record who received the device.

===== Return =====

Check the returned accessories against the handover form.
```

Choose short, distinct headings. Place each subsection under the relevant main section. Bold text at the beginning of a paragraph does not create a table of contents entry.

### 2. Check the table of contents and try a link

Check the heading structure in **Preview**, then save the page and open it in the regular reading view. Find the **Table of contents** and choose **Accessories**. The link should take you to that heading. To share the section directly, copy its link from the table of contents.

### 3. Check the layout on a narrow screen

RoWa Canvas can place the table of contents **in the sidebar**, **above the article**, or **in an expandable overlay below the information area**. Placement and visibility can differ across desktops, tablets, and phones.

If you see a **Table of contents** button, open it and choose a section. If highlighting is enabled, Canvas marks the current section as you scroll. Depending on the settings, links can scroll smoothly, and a table of contents above the article can stay visible while scrolling.

### If the table of contents is missing

1. Check that the sections use DokuWiki heading markup.
1. DokuWiki counts only the configured heading levels. If there are too few eligible headings, the table of contents stays hidden. Ask the wiki administrator to check the minimum number of headings and the included heading levels if needed.
1. Check whether the table of contents appears in another layout area or is hidden at the current window width.
1. Look for the following directive in the source. It hides the table of contents for the entire page. Use it when appropriate, for example on a short overview page.

```text
~~NOTOC~~
```

To learn about direct section links and returning to a parent page, see [Navigate the wiki](#navigate-the-wiki).

## Add an image with a description

This example uses a workstation illustration to show how to insert an image, write alternative text, and add a description that all readers can see.

### 1. Upload the image in the Media Manager

1. Open the **Media Manager** from the site tools or the media picker in the wiki editor. The available tools depend on the wiki configuration and your permissions.
1. Select the media namespace. This example uses `beispiele`. Upload `arbeitsplatz.png` and note its media ID, `beispiele:arbeitsplatz.png`.
1. If you do not have upload permission, contact the wiki administrator or use an image that is already available to your readers.

### 2. Set the image width and alternative text

Paste the following markup into the wiki page and replace the media ID if needed. The leading colon makes the path independent of the page's namespace. The number `420` sets the requested width in pixels. The alternative text follows the vertical bar.

```text
{{:beispiele:arbeitsplatz.png?420&nolink|Sketch with a monitor in the center, a docking station to its left, and a keyboard in front}}
```

The `nolink` option displays the image without making it clickable. Otherwise, DokuWiki uses its default destination for image links. Keep the alternative text brief and describe what matters in the context of the page. Screen readers can read this text aloud, and browsers can display it if the image is unavailable. To give all readers a visible description, add a separate paragraph.

### 3. Add a visible description and check the preview

Place a paragraph below the image to explain what readers should look for or to credit the source.

```text
{{:beispiele:arbeitsplatz.png?420&nolink|Sketch with a monitor in the center, a docking station to its left, and a keyboard in front}}

**Figure - Workstation for issuing equipment.** The docking station is below and to the left of the monitor.
```

Choose **Preview**. Check that the image appears and that the description remains readable underneath it. Narrow the browser window to check the layout. RoWa Canvas limits images in the article to the available space. Save the page once the image and description look right.

### What RoWa Canvas provides for images

| Feature | When to use it |
| --- | --- |
| **Fit images to the content width** | Keep an image within the article at both desktop and narrow window widths. |
| **Image widget with title, description, and source credit** | Reuse an image with these details or place it in a layout area. This requires RoWa Canvas Admin. |
| **Image dialog, gallery, and before-and-after comparison** | Let readers enlarge an image or browse several. This Canvas syntax uses published image widgets from RoWa Canvas Admin. |
| **Confirmation before loading external images** | With the admin plugin enabled, Canvas can show the provider and a load button before displaying an external image in the regular reading view. Locally uploaded images follow DokuWiki media permissions. |

For an enlargable view of a single image, use the gallery syntax with one image widget. Replace the placeholder ID with the ID shown in the widget editor. Press **Esc** to close the image dialog.

```text
{{canvasgallery>aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa}}
```

If the image is missing, check the media ID, filename, and read permissions. To create and publish an image widget, see **Create an image widget and assign it to the footer** (RoWa Canvas Admin User Guide).

## Images, galleries, and before-and-after comparisons

Two sketches show the same workstation before and after it was tidied up. RoWa Canvas lets you open each image, browse them in a gallery, or compare them side by side.

### 1. Prepare the image widgets

Upload the images in the Media Manager. With **RoWa Canvas Admin**, have them set up as two active, published **image widgets**, or create them yourself if you have the required permissions. Each image can have its own title, alternative text, visible description, and source credit. For a comparison, use similar framing and viewing angles.

Copy the markup or widget ID from the widget editor. The 32-character IDs in these examples are placeholders. Replace them with the **widget IDs** from the editor. To display a single image with a descriptive paragraph, use a standard [DokuWiki image reference](#add-an-image-with-a-description).

### 2. Enlarge an image or browse a gallery

Use one ID for a single image that readers can enlarge. Put the markup on its own line.

```text
{{canvasgallery>aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa}}
```

For several images, separate the IDs with commas. Their order in the markup determines their order in the gallery.

```text
{{canvasgallery>aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa,bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb}}
```

Click an image to open it in the Canvas image dialog. If the gallery contains several images, use **Previous image** and **Next image** or the arrow keys to browse them. Press **Esc** or choose **Close** to exit. Keyboard focus returns to the image link you used to open the dialog.

### 3. Show two images as a before-and-after comparison

Use exactly two IDs. Canvas labels the first image **Before** and the second **After**. If the labels are the wrong way around, swap the IDs in the markup.

```text
{{canvascompare>aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa,bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb}}
```

In the reading view, you can compare both states at a glance and open either image to see more detail. Check the order and descriptions in the preview, then open the saved page in a narrow browser window as well.

### If an image is missing

1. Compare the ID with the one in the widget editor and check that the image widget is active and published.
1. Check for page, namespace, or user group filters on the widget and verify the DokuWiki read permissions for the image file. Test with an account from the intended audience.
1. A gallery can still show the other available images. A before-and-after comparison appears only when both images are available.

## Links, file references, and media

A service page can link to another wiki page, an external website, or a file. You can also play supported audio and video formats directly in the article.

### 1. Link to wiki pages and external websites

Put the destination and descriptive link text in double square brackets, separated by a vertical bar. The first example uses a wiki page ID and the second uses a web address. Replace both destinations with the ones you want to use.

```text
[[service:kontakt|Contact the service team]]
[[https://example.org/handbuch|Open the external handbook]]
```

RoWa Canvas shows links to missing wiki pages with a dashed underline and marks external HTTP and HTTPS links with an icon. Try both links after saving. The wiki administrator can configure whether links open in a new tab.

### 2. Link to a local file

Upload the PDF in the Media Manager. If it is in the `beispiele` namespace, the following markup references the media ID `beispiele:abholschein.pdf`. The leading colon makes the path independent of the current page's namespace. The text after the vertical bar becomes the link label.

```text
{{:beispiele:abholschein.pdf|Open the collection slip}}
```

Depending on the browser, the file opens directly or downloads. If the administrator enabled Canvas file details, the link can also show the file format and size. DokuWiki checks media permissions. Test restricted links with an account that should be able to access the file.

### 3. Embed audio and video

Upload the files in the Media Manager and replace the media IDs in these examples. Supported formats display a player. Use the preview to see how the browser presents the media.

```text
{{:beispiele:kurzhinweis.wav|Short collection instructions}}
{{:beispiele:geraet-erstellen.mp4|Setup video}}
```

Provide a transcript for important audio. For instructional videos, captions or a short description of the steps help readers who cannot hear the audio.

### 4. Ask before loading external media

With RoWa Canvas Admin enabled and the matching template active, Canvas initially shows a placeholder with the provider's name for supported external media. Click **Show consent options** to open the prompt. Canvas contacts the external provider for that media item only after you click **Load external media**. **Cancel** closes the prompt and keeps the media blocked.

The first example uses a direct image URL. The second uses Canvas markup for an external video. Replace the placeholder image URL with the address of the actual image file. The `canvasvideo` markup supports common YouTube and Vimeo URLs.

```text
{{https://example.org/bilder/arbeitsplatz.png?nolink|Workstation image from an external provider}}

<canvasvideo>https://vimeo.com/76979871|Example video showing how to use the equipment</canvasvideo>
```

Use a link if readers only need to open a file. For images with alternative text or visible descriptions, see [Add an image with a description](#add-an-image-with-a-description).

## Source code, console commands, and downloads

Source code and commands are easier to read in separate blocks. DokuWiki preserves indentation and line breaks. RoWa Canvas adds features such as a language label and separate labels for commands and output.

### 1. Show source code with a language label

Paste this example into the wiki editor. The `php` language identifier tells DokuWiki how to highlight the code. Preview displays the source without executing it.

```text
<code php>
echo "Test passed";
</code>
```

If the **Copy** button is available, use it to copy the code to the clipboard. DokuWiki provides this button when the browser allows clipboard access on the page, for example over HTTPS. You can also select and copy the text manually. Scroll horizontally within the block to read long lines.

### 2. Offer a downloadable code block with line numbers

Use `file` with a filename to make the block downloadable. The two options in this example enable line numbers and start numbering at line 7 so you can refer to specific lines.

```text
<file php beispiel.php [enable_line_numbers=true start_line_numbers_at=7]>
<?php
echo "Test passed", PHP_EOL;
</file>
```

In the reading view, click **beispiel.php** to download the source. The line numbers appear on the page. The downloaded file contains the source code without the line numbers.

### 3. Separate the console command from its expected output

With **WRAP** installed, you can label the command and its expected output as separate blocks. This example uses Bash. The command prints `Test passed`.

```text
<WRAP canvas-console-command>
<code bash>
printf '%s\n' 'Test passed'
</code>
</WRAP>

<WRAP canvas-console-output>
<code>
Test passed
</code>
</WRAP>
```

RoWa Canvas labels the blocks **Console command** and **Console output** and styles the output separately. Canvas hides the DokuWiki copy button in the output block. To try the example, copy the command and compare the terminal output with the second block.

This layout requires WRAP in addition to DokuWiki and the Canvas template. Without WRAP, use two ordinary code blocks with separate headings.

To link to an existing attachment in the Media Manager, use its media ID. See [Links, file references, and media](#links-file-references-and-media) for an example.

## Create a simple table

A table makes similar entries easy to compare. In this example, a workshop records a task, the team responsible, and the status on each row.

### 1. Add column headings and rows

Open a test page for editing and paste this DokuWiki markup. This table works with standard DokuWiki.

```text
^ Task ^ Team ^ Status ^
| Check the accessories | Technical | Done |
| Confirm the appointment | Service | Open |
| Record the handover | Service | Done |
```

Use `^` before, between, and after the column headings. Use `|` for data cells. Each row has three cells in this example. Keep the table rows together without blank lines. If a value is missing, enter `-` in the cell. Select **Preview**, check that each value is under the right heading, and save the page.

### 2. Read wide tables on narrow screens

Narrow the browser window. If the table is wider than the article, RoWa Canvas lets you scroll horizontally within the table. On a phone, swipe across the table. On a desktop, press Tab to focus the scrollable area, then use the arrow keys. Short headings and concise entries make tables easier to read without scrolling.

### 3. Add sorting, a filter, and a table caption

If **WRAP** is enabled, wrap the table as shown below. The visible caption uses `canvascaption`, which requires **RoWa Canvas Admin**. Omit the caption line if that plugin is unavailable.

```text
<WRAP canvas-table-sort canvas-table-filter>
<canvascaption>Equipment handover checklist</canvascaption>
^ Task ^ Position ^ Team ^ Status ^
| Check the accessories | 10 | Technical | Done |
| Confirm the appointment | 2 | Service | Open |
| Record the handover | 1 | Service | Done |
</WRAP>
```

Click **Position** to sort by number. In ascending order, the values appear as 1, 2, and 10. Click again to reverse the order. Enter `Service` in the filter field. Canvas displays the two rows that contain that text. Clear the filter to show all rows again.

For sorting, use exactly one header row and the same number of separate cells in every row. Merged cells can prevent sorting. Sorting and filtering change the current view. The printed table also includes rows hidden by the on-screen filter. See [Screen and print layout](#screen-and-print-layout).

## Structure text, notices, and instructions

Instructions for issuing equipment should be easy to scan. Use headings for topics, paragraphs for explanations, and numbered steps for actions that must happen in order.

### 1. Structure text with DokuWiki markup

Paste the following markup into a test page. Equals signs mark headings, and blank lines separate paragraphs. Two asterisks on each side make a short passage bold. Two single quotes on each side mark the filename as inline code. A greater-than sign at the start of a line creates a quotation.

```text
====== Issue a loan device ======

===== Preparation =====

**Check the inventory number.** The checks are listed in ''checkliste.txt''.

> Return by Friday.

===== Handover =====

  - Set out the device and its accessories.
  - Record receipt on the handover form.
```

Put two spaces before the hyphen to start a numbered list. Use an asterisk for items that can appear in any order. DokuWiki can use headings to build a [table of contents](#create-a-page-with-a-table-of-contents).

### 2. Make tips and warnings stand out

With **WRAP** installed, you can format notices as boxes. RoWa Canvas uses different colors and icons for different types. Include a visible label such as **Tip**, **Warning**, or **Done** so readers can understand the notice without relying on color.

```text
<WRAP tip>
**Tip**

Check the device and its accessories together at the collection desk.
</WRAP>

<WRAP alert>
**Warning**

Get approval before issuing a device with visible damage.
</WRAP>

<WRAP canvas-success>
**Done**

The device and accessories have been recorded on the handover form.
</WRAP>
```

| Box | When to use it |
| --- | --- |
| `info` and `tip` | Background information and practical advice |
| `important` and `alert` | Important notices, warnings, and errors |
| `canvas-success` | Confirmation that a task is complete |
| `canvas-example`, `canvas-experience`, and `canvas-notice` | Examples, lessons learned, and other notices |

The RoWa Canvas template includes the additional styling for these WRAP boxes. If WRAP is unavailable, use a regular paragraph with a bold label.

### 3. Use Canvas steps for longer instructions

A numbered list works well for short actions. With **RoWa Canvas Admin**, use a Canvas step list when a step needs several paragraphs or an image. The `canvassteps` element wraps the entire list. Each `canvasstep` and `/canvasstep` pair creates one numbered step.

```text
<canvassteps>
<canvasstep>
**Identify the device**

Find the inventory number on the case and compare it with the handover form.
</canvasstep>
<canvasstep>
**Record the handover**

Enter the date and the recipient's name on the form.

File the form in the equipment handover folder.
</canvasstep>
</canvassteps>
```

Open **Preview** and check that both steps are numbered and that the second step's two paragraphs appear under the same number. If the wiki offers **Light** and **Dark** modes, check the page in both.

## Page overviews and reusable content

A service overview helps readers find frequently used pages. When a notice or contact information appears in several places, keep a single copy that you can update centrally.

### 1. Link to topics with short descriptions

Create a page such as `service:start`. Use one heading per topic. Give each link a label that explains its destination and add a short description if needed. Replace the page IDs with existing destinations in your wiki.

```text
====== Service overview ======

===== Equipment =====

[[service:geraete:uebersicht|Open equipment management]]

Find information about issuing equipment, returns, and accessories.

===== Help =====

[[service:hilfe|Get help with equipment handover]]

Find out what to do if an accessory is missing or a device is faulty.
```

The example uses standard DokuWiki links. Create missing destination pages if needed and check the links in the reading view. Depending on the Canvas configuration, the same topics may also appear in a menu or on an included wiki page in the sidebar.

### 2. Show contact information on several pages

Put the contact information on the `service:kontakt` wiki page so the person responsible can maintain it in one place.

```text
====== Service contact ======

**Workshop service team**

If you have questions about collecting equipment, ask the team at the collection desk.
```

If the **Include plugin** is installed, add this line where the contact information should appear. Use the same markup on as many pages as needed. Update the contact text on the source page.

```text
{{page>service:kontakt}}
```

If Include is unavailable, or readers only need to open the contact information on demand, use `[[service:kontakt|Open the service contact page]]`. Check the inclusion with an account that represents your intended readers. The source page's DokuWiki read permissions also apply when the page is included.

### 3. Place reusable content in the Canvas layout

| Where should the content appear? | What to use |
| --- | --- |
| In an article as a starting point for a topic | Use a standard wiki link with descriptive link text. |
| In several articles | Maintain the text on one wiki page and embed it with Include. |
| In the Canvas sidebar | If configured, use **Included wiki page**. DokuWiki can use the nearest sidebar page in the namespace hierarchy. |
| In the header, sidebar, content area, or footer | An administrator can create a **widget** in RoWa Canvas Admin and assign it to the relevant area. In the footer, assign it to a column. |

Use a **text widget** for a short service notice or a **link list widget** for commonly used forms. An administrator can filter visibility by page, namespace, or user group and set device visibility when assigning the widget.

For step-by-step instructions, see **Create a text widget and assign it to the footer** (RoWa Canvas Admin User Guide).

## Navigate the wiki

Suppose you need to find out how to return a loan device. This example shows how to find the page, jump to the relevant section, and return to the overview.

### 1. Find a page

1. Enter `Equipment handover` in **Search**. If live suggestions are enabled, you can open a matching suggestion directly. Press Enter to see the full results.
1. If you already know the topic, use a menu in the header, sidebar, or footer. The menu entries and their locations depend on the wiki configuration.
1. To see which pages are available for a topic, open the page index and expand the **Workshop** branch in the page tree. Select **Equipment handover**.

### 2. Jump to a section and return

Select **Return** in the **Table of contents** to jump to that heading on the same page. Depending on the configuration, the table of contents appears in the sidebar, above the article, or behind the **Table of contents** button. It appears when the page has enough headings at the configured levels.

In the breadcrumb path, **Workshop** takes you to the start page of that namespace. The wiki title in the header takes you to the wiki home page. If the list of recently visited pages is visible, you can also reopen a page you visited earlier.

### 3. Navigate on a narrow screen

If RoWa Canvas displays the sidebar as an expandable panel, click **Sidebar** to open it. It shows the menus and tools configured for phones. If the button is missing, use the visible menus or search. Depending on the configuration, some layout areas may be hidden at that width. DokuWiki also applies your read permissions.

### Wiki markup to try

Add these links to a workshop overview page. The first opens the page at the top. The second jumps directly to **Return**. The text after `#` is the section ID.

```text
  * [[werkstatt:geraeteuebergabe|Open Equipment handover]]
  * [[werkstatt:geraeteuebergabe#return|Jump to Return]]
```

Paste this example into the destination page. The headings provide the table of contents entries. For more about editing, see [Create and edit wiki pages](#create-and-edit-wiki-pages).

```text
====== Equipment handover ======

===== Preparation =====

Check the inventory number and accessories.

===== Handover =====

Record receipt on the handover form.

===== Return =====

Return the device and accessories on the agreed date.
```

Use the actual page ID from your wiki. Copy the exact section link from the destination page's table of contents and test it in the preview or after saving.

### What RoWa Canvas provides for navigation

| Feature | How it helps |
| --- | --- |
| **Search with live suggestions** | Open a suggested page directly when the feature is enabled. |
| **Sidebar that adapts to the window width** | Navigation can stay visible, use a compact layout, or open with a button. |
| **Configurable table of contents placement** | Jump to sections within the article. Depending on the configuration, Canvas can highlight the current section. |
| **Configurable page tree** | The page index can show page titles and icons. If remembering branches is enabled, branches you expanded can reopen on your next visit in the same browser. |
| **Configurable breadcrumb path** | Configure the hierarchical path and recently visited pages independently. Depending on the settings, they can remain visible while you scroll. |

## Screen and print layout

A short inventory list shows how the same wiki page appears on screen and in print. Start with a standard table, then add sorting and filtering if you need them.

### 1. Check the page in the browser

Open the wiki page. If the **Color mode** switch is available, choose **Light** or **Dark**. The available options depend on the wiki settings. Switching modes changes the appearance in the browser. The page text stays the same.

Narrow the browser window. If a table is too wide, RoWa Canvas lets you scroll horizontally within the table to see the other columns. Short column headings help on narrow screens.

Paste this DokuWiki markup into a test page. Carets delimit the column headings, and vertical bars separate the data cells.

```text
====== Inventory list ======

Use this list to check the stock of loan equipment.

^ Equipment ^ Quantity ^ Status ^
| Laptop | 2 | Available |
| Headset | 10 | Available |
| Projector | 1 | On loan |
```

### 2. Add sorting and filtering to the table

If **WRAP** is enabled, wrap the table as shown below. The `canvascaption` line adds a visible caption and requires **RoWa Canvas Admin**. Omit that line if the admin plugin is unavailable.

```text
<WRAP canvas-table-sort canvas-table-filter>
<canvascaption>Loan equipment overview</canvascaption>
^ Equipment ^ Quantity ^ Status ^
| Laptop | 2 | Available |
| Headset | 10 | Available |
| Projector | 1 | On loan |
</WRAP>
```

Click a column heading to sort. Click it again to reverse the order. Enter `Headset` in the filter field to show just that row. Clear the filter to show all rows again. Sorting and filtering affect the current view and leave the wiki markup unchanged.

### 3. Print or save as PDF

1. Choose **Print page** in the page tools if available. You can also open your browser's print preview, for example with **Ctrl+P** on Windows.
1. In the preview, check the table width, page breaks, and print header. Select a printer or choose **Save as PDF** if your browser offers it.
1. To omit the date, URL, or page number added by the browser, turn off its **Headers and footers** option if available. Information added by the Canvas print layout remains visible.

RoWa Canvas uses light pages for printing and hides the screen navigation, edit buttons, and table filter. Rows hidden by the screen filter also appear in print. Depending on the wiki configuration, the print layout can add the logo, last modified date, source URL, or a copyright notice. The print styles specify A4. Also check the paper size in the print dialog.

See [Create and edit wiki pages](#create-and-edit-wiki-pages) for help creating a test page.

## Check print and HTML output

Compare a short inspection guide in three views. Read and edit it in the wiki, check the printed version in print preview, and use the HTML export to reuse the rendered content.

### 1. Prepare a test page

Create a page such as `pruefanleitung`. Upload a suitable sketch to the `beispiele` media namespace or replace the media ID with an existing image. The example uses standard DokuWiki markup.

```text
====== Loan equipment inspection guide ======

===== Procedure =====

  - Record the inventory number on the inspection form.
  - Check the accessories against the checklist.

{{:beispiele:pruefplatz.png?360&nolink|Sketch with the checklist on the left and the loan device on the right}}

===== Inspection checklist =====

^ Item ^ Result ^
| Device | Present |
| Charger | Present |
```

Save the page and check that both steps, the image, and both table rows are visible in the reading view.

### 2. Check the print version

Choose **Print page** in the page tools or open the browser's print preview. Check image legibility, table width, and page breaks. For a multi-page document, check where headings and their content fall across page breaks. Then select a printer or use **Save as PDF** if your browser offers it.

RoWa Canvas uses a light A4 print layout with its own page margins. It hides navigation and controls such as the sidebar and edit buttons. Depending on the wiki settings, the logo, last modified date, source URL, or copyright notice can appear in the print header or below the article. Set the browser's own headers and footers separately in the print dialog.

### 3. Open the HTML export

If HTML export is allowed in the wiki, open the page URL with the `do=export_xhtml` parameter. In this example, `pruefanleitung` is the page ID. Replace the address and page ID with those for your wiki.

```text
http://rowaworld.local/doku.php?id=pruefanleitung&do=export_xhtml
```

DokuWiki returns a complete HTML document. If you only need the rendered page content as an HTML fragment, use `do=export_xhtmlbody`.

```text
http://rowaworld.local/doku.php?id=pruefanleitung&do=export_xhtmlbody
```

The export includes DokuWiki content such as headings, lists, images, and tables. The Canvas page layout and interactive features, including the table filter, image dialog, and color mode switch, are available in the regular browser view. A standard DokuWiki table of contents can appear in the full export. Use the print view for the Canvas print header. Images in the exported HTML may still reference files in the original wiki. Check that the intended audience can access those files.

| What you want to do | Output to use |
| --- | --- |
| Read a wiki page and use the Canvas tools | Regular reading view |
| Print on paper or save a PDF with the Canvas print layout | Browser print preview |
| Reuse the rendered article as an HTML document or fragment | DokuWiki HTML export |

For more examples of printing tables, see [Screen and print layout](#screen-and-print-layout).

## Before publishing a wiki page

Before sharing a page, check it the way your readers will see it. If guests can read the page, clicking **Save** can make the changes visible immediately. For substantial drafts, use a namespace with appropriate DokuWiki access permissions.

### 1. Check the preview with a short example

Paste the markup into a test page and replace the link and image with existing destinations. The text after the vertical bar identifies the link destination or describes the image.

```text
====== Return a loan device ======

===== Procedure =====

  - Return the device and accessories to the collection desk.
  - Ask for the return to be confirmed on the form.

===== Return location =====

{{:beispiele:rueckgabe.png?300&nolink|Sign with a right-pointing arrow toward the return desk}}

Follow the arrow to the desk.

===== Help =====

[[service:kontakt|Contact the workshop service team]]
```

Choose **Preview** in the editor. Read the headings, steps, and captions. Check that the image appears and that the visible text conveys the essential information. Preview leaves the page unsaved.

### 2. Check the saved page in the reading view

After saving, open the page in the regular reading view. Depending on the Canvas configuration, the table of contents appears in the sidebar or opens from the **Table of contents** button. Try a section link and the contact link.

1. **Narrow window.** Check that images, text, and tables remain readable. If Canvas uses an expandable sidebar, open it with **Sidebar**.
1. **Keyboard.** Press Tab to move through links and buttons. Check that the keyboard focus is visible. Press Enter to open a link. If the Canvas skip link appears on the first Tab press, use it to jump straight to the content.
1. **Color mode.** If the switch is visible, try **Light** and **Dark**. Check that text, links, notices, and captions are easy to read in both modes.

### 3. Check access and output for your audience

| What to check | How to check it |
| --- | --- |
| Can the intended readers open the page and its media? | Test with a suitable DokuWiki account. For public content, also use a private browser window without signing in. Check linked files and included wiki pages as well. |
| Are the image description and source clear? | Check the alternative text in the markup and the visible description. Add source credit if needed. |
| Do the Canvas features work? | If the page uses a gallery, step list, or sortable table, test it on the saved page. Some features require RoWa Canvas Admin or WRAP. |
| Will the page be printed or shared as HTML? | Check the [print or HTML output](#check-print-and-html-output) separately. |
| Can others tell what changed? | Enter a short **Edit summary** when saving, for example `Added return instructions and contact information`. |

After these checks, share the link. If you find an issue, edit the page and repeat the relevant check.
