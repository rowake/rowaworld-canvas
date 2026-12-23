# RoWa Canvas for DokuWiki

RoWa Canvas is a responsive DokuWiki template with configurable navigation, light and dark modes, and an A4 print layout. The companion RoWa Canvas Admin plugin provides the configuration interface, widget management, and additional wiki syntax.

- [Live demo](https://demo.rowake.net/)
- [Downloads and release notes](https://github.com/rowake/rowaworld-canvas/releases)
- [Template catalog entry](https://www.dokuwiki.org/template:rowaworldcanvas) and [admin plugin catalog entry](https://www.dokuwiki.org/plugin:rowaworldcanvasadmin)
- [Questions and feedback](https://forum.dokuwiki.org/d/26343-rowa-canvas-a-configurable-page-layout-for-dokuwiki) and [issue tracker](https://github.com/rowake/rowaworld-canvas/issues)

## Installation

1. Install the template ZIP through DokuWiki's Extension Manager and select the template in **Configuration Settings**.
2. To configure Canvas features, install the matching RoWa Canvas Admin ZIP and keep DokuWiki's bundled Configuration Manager enabled.
3. Open **Template configuration** from the administration menu. Check layout and navigation on a guest-readable page.

Back up the existing configuration and wiki data before updating. WRAP and Include are optional plugins used by specific examples.

## Documentation

| Component | English | German |
| --- | --- | --- |
| RoWa Canvas | [User guide](docs/RoWa-Canvas-User-Guide.en.md) · [Technical guide](docs/RoWa-Canvas-Technical-Guide.en.md) | [Benutzerhandbuch](docs/RoWa-Canvas-Benutzerhandbuch.md) · [Technisches Handbuch](docs/RoWa-Canvas-Technisches-Handbuch.md) |
| RoWa Canvas Admin | [User guide](https://github.com/rowake/rowaworld-canvas/blob/main/plugins/rowaworldcanvasadmin/docs/RoWa-Canvas-Admin-User-Guide.en.md) · [Technical guide](https://github.com/rowake/rowaworld-canvas/blob/main/plugins/rowaworldcanvasadmin/docs/RoWa-Canvas-Admin-Technical-Guide.en.md) | [Benutzerhandbuch](https://github.com/rowake/rowaworld-canvas/blob/main/plugins/rowaworldcanvasadmin/docs/RoWa-Canvas-Admin-Benutzerhandbuch.md) · [Technisches Handbuch](https://github.com/rowake/rowaworld-canvas/blob/main/plugins/rowaworldcanvasadmin/docs/RoWa-Canvas-Admin-Technisches-Handbuch.md) |

See the [wiki handbook import instructions](docs/wiki/INSTALLATION.txt) to install the wiki pages and images. The [optional CSS example](examples/userstyle.css) provides WRAP layouts for card grids and banners. Copy the rules you want into your wiki's existing `conf/userstyle.css`.

## Layout examples

![Desktop view with the table of contents in the sidebar](docs/rowa-canvas-desktop.jpg)

![Phone view with a collapsed sidebar](docs/rowa-canvas-smartphone.jpg)

![Widget library with filters and activation controls](docs/rowa-canvas-admin-widget-library.png)

![Sidebar configuration with device visibility controls](docs/rowa-canvas-admin-sidebar.png)

See the [changelog](CHANGELOG.md) and [third-party notices](THIRD_PARTY_NOTICES.md) for details.
