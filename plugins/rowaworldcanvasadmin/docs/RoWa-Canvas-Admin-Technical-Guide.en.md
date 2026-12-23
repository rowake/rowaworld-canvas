# RoWa Canvas Admin - Technical Guide

[Deutsch](RoWa-Canvas-Admin-Technisches-Handbuch.md)

This guide is for DokuWiki administrators. The plugin ID is `rowaworldcanvasadmin`. The plugin works with the active `rowaworldcanvas` template.

## Package contents

| Files and directories | Purpose |
| --- | --- |
| `plugin.info.txt`, `admin.php` | DokuWiki metadata and administration interface |
| `action.php` | Integration with DokuWiki events |
| `syntax.php`, `syntax/` | Galleries, image comparisons, table captions, step lists, and external videos |
| `font.php` | Serves locally uploaded fonts |
| `js/`, `lang/` | Interactive administration features and language strings |
| `LICENSE` | GNU GPL version 2 |

The matching template provides shared rendering and configuration logic, along with the bundled libraries and fonts.

## Requirements

| Requirement | Used for |
| --- | --- |
| DokuWiki and PHP | Tested with DokuWiki 2026-07-14c "Mort" and PHP 8.4.25 |
| RoWa Canvas and DokuWiki Config | The matching active template and access to DokuWiki's native configuration manager |
| Administrator access | Template configuration and management of profiles, resources, and backups |
| PHP ZIP | Import and export of profiles and backups as ZIP packages |
| PHP DOM | SVG logo validation |
| OpenType Sanitizer | Validates custom fonts before import. Set its absolute path on the server through `ROWAWORLD_OTS_BINARY`. The PHP process needs access to the program and to `proc_open`. |

Install WRAP and Include separately if your pages use their content features. The template already contains the bundled fonts.

## Manual installation

1. Back up the wiki configuration and data. For an update, also back up the existing plugin directory.
2. Unpack `rowaworldcanvasadmin.zip` locally. Copy the complete `rowaworldcanvasadmin` directory to `lib/plugins/`. The resulting metadata path should be `lib/plugins/rowaworldcanvasadmin/plugin.info.txt`.
3. As an administrator, use **Extension Manager** to check that the plugin is installed and enabled. Under **Admin → Configuration Settings**, activate the matching `rowaworldcanvas` template.
4. Open **Template configuration (rowaworldcanvas)**. Save settings on one tab or open a test page containing Canvas syntax and check the result.

## Configuration, files, and backups

The nine tabs are **General**, **Content elements**, **Layout areas**, **Page layout**, **Navigation**, **Colors**, **Typography**, **Design profiles**, and **Backups**. Global template settings are saved through DokuWiki's configuration system. Values protected by the DokuWiki configuration remain read-only.

The design profile registry, local backups, logos, and fonts are stored under `rowaworldcanvas/` in DokuWiki's metadata directory. Pages and regular wiki media remain in their respective DokuWiki data directories. If a logo, profile image, or widget references a wiki media file, include that file when migrating to another server.

Create a backup on the **Backups** tab before changing settings across several areas. For a migration, back up both the wiki configuration and data. A Canvas configuration package covers its own settings and resources and supplements a full wiki backup.

## PHP workflow and administration styling

`admin.php` renders the tabs and processes their forms. Actions that write data check administrator permissions and the DokuWiki security token. Form handling validates submitted values and respects read-only fields. Settings are saved through DokuWiki's native configuration system. After saving, the interface returns to the relevant tab or panel.

Many forms use the same PHP components as the page renderer. For example, the template defines valid widget types and data formats in `php/widgets.php`. Adding a widget type affects validation, widget and template forms, language strings, and rendering.

The template's administration styles are in `css/admin.css`. The selectors `[data-canvas-admin]` and `[data-canvas-admin-content]` scope rules to the administration interface and its content area. JavaScript uses the same POST form for the widget list's **Active** checkbox as the activation action under **Manage**. The server validates and saves the change.

`php/config-restore.php` checks the backup format, template ID, template version, and allowed fields. Version 1.0.3 also accepts backups from 1.0.2 in backup format 1. The same rule applies to local backups, JSON imports, and ZIP packages. The original version value is preserved. Restore applies only the selected values that exist in the backup. For ZIP exports, `php/design-profile-package.php` also checks resource availability, licensing information, and file size.

## Troubleshooting

- **The menu is missing or inactive.** Check whether the plugin is enabled, your account has administrator permissions, the correct template is active, and the package directories have the expected names.
- **A setting is read-only.** Check whether it is set in the protected DokuWiki configuration.
- **ZIP import or export is unavailable or fails.** Check PHP ZIP support in the web server and package version compatibility.
- **Font import fails.** Check that the web server's PHP process can access and execute OpenType Sanitizer. Use a bundled font if needed.
- **A gallery or comparison is incomplete.** Check widget IDs, visibility rules, and media read permissions.

[RoWa Canvas Admin User Guide](RoWa-Canvas-Admin-User-Guide.en.md)
