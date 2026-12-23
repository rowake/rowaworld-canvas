# RoWa Canvas - Technical Guide

[Deutsch](RoWa-Canvas-Technisches-Handbuch.md)

This guide is for administrators of an existing DokuWiki installation. The template ID is `rowaworldcanvas`.

## Package contents

| Files and directories | Purpose |
| --- | --- |
| `template.info.txt`, `main.php` | DokuWiki metadata and the entry point for page rendering |
| `conf/`, `lang/` | Defaults, configuration metadata, and German and English interface text |
| `style.ini`, `css/`, `script.js`, `js/` | Screen and print styles and interactive features |
| `php/`, `errors/` | Rendering and configuration components and optional server error pages |
| `vendor/` | Bootstrap 5.3.9 with Popper 2.11.8 and the locally hosted Source Sans 3 font, version 3.052 |
| `README.md`, `CHANGELOG.md`, `LICENSE`, `THIRD_PARTY_NOTICES.md` | Getting started, release history, GPL-2.0 license text, and third-party notices |

Bootstrap and the default font are served locally. Bootstrap and Popper use the MIT license. Source Sans 3 uses the SIL Open Font License 1.1.

## Requirements

This package was tested with DokuWiki 2026-07-14c "Mort" and PHP 8.4.25. For other combinations, use a separate test installation. The PHP process needs the standard DokuWiki write permissions for the configuration and data directories.

- **RoWa Canvas Admin** provides the nine configuration tabs and Canvas wiki syntax. These features require the separate plugin.
- **Config** ships with DokuWiki and handles configuration.
- **WRAP** provides notice boxes and optional table features. **Include** is needed to embed other wiki pages.
- **PHP GD** enables local image resizing when DokuWiki uses GD as its image processor. If resizing is unavailable, the original image can be used.
- **PHP ZIP**, **DOM**, and **OpenType Sanitizer** support administration features such as ZIP import and export, SVG logos, and custom fonts. See the Technical Guide in the RoWa Canvas Admin package for details.

## Manual installation

1. Back up the wiki configuration and data. For an update, also back up the existing template. Record the active template name so you can switch back if needed.
2. Unpack `rowaworldcanvas.zip` locally. Copy the complete `rowaworldcanvas` directory into DokuWiki's `lib/tpl/` directory. The resulting metadata path should be `lib/tpl/rowaworldcanvas/template.info.txt`. For a remote server, you can upload the directory via SFTP.
3. For the full configuration interface and Canvas syntax, follow the manual installation instructions in the RoWa Canvas Admin Technical Guide.
4. As an administrator, open **Admin → Configuration Settings**, select the `rowaworldcanvas` template, and save.
5. Check a regular wiki page, the login view, and the guest view. If the admin plugin is enabled, also open **Template configuration (rowaworldcanvas)**.

## Configuration and operation

DokuWiki stores local template settings under `$conf['tpl']['rowaworldcanvas']`, usually in `conf/local.php`. The package defaults are in `conf/default.php`. Save changes through the administration interface so package updates preserve the local settings.

Start with the color scheme, fonts, navigation, sidebar, and footer. Test with both a guest and an account allowed to read protected pages to see which content and actions each role can access. DokuWiki manages page and media permissions.

The package provides optional static error pages and a separate Apache integration. Regular template installation requires no Apache configuration changes.

Before updating, back up the wiki configuration and data, including the template's metadata directory. If switching from another template ID, migrate the settings and saved resources to the new ID. If you encounter problems, reactivate the previous template or restore the backed-up configuration.

## PHP and CSS in the template

DokuWiki calls `main.php` to render a page. The template reads settings with `tpl_getConf()` and uses DokuWiki's page context. `php/layout-breakpoints.php` defines layout areas and device classes. `php/widgets.php` validates widget formats and renders widget content. The **Page information** widget passes the current page title, DokuWiki metadata, and its own display options to `php/footer-layout.php`. The first visit to Canvas administration after an update saves the previously effective options for existing widgets in a one-time migration. The widget outputs these details only when an existing, readable page is displayed.

| Stylesheet | Purpose |
| --- | --- |
| `style.ini` | Fallback color values for plugin styles compiled by DokuWiki |
| `css/layout.css` | Layout areas, device classes, sidebar, table of contents, footer, and shared components |
| `css/admin.css` | Administration views, including Extension Manager and template configuration |
| `css/media-manager.css` | Full-page Media Manager |
| `css/print.css` | Print layout |
| `errors/error.css` | Static error pages |

`php/base-colors.php` and `php/typography.php` generate CSS from validated configuration values. Color variables such as `--bs-body-color` and `--bs-tertiary-bg` adapt to the active color mode. Page information icons are inline SVGs that inherit the text color through `currentColor`.

When custom breakpoints are configured, `main.php` replaces `768px` and `992px` in the served version of `css/layout.css`. Account for this mechanism when adding rules that should follow the same breakpoints. Wiki-specific CSS, such as the RoWaWorld tiles, belongs in the local `conf/userstyle.css`.

Check visual changes in Light and Dark modes and just below and above the affected breakpoints. For administration CSS, also check the affected DokuWiki admin view in the browser.

[RoWa Canvas User Guide](RoWa-Canvas-User-Guide.en.md)
