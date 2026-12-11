# RoWaWorld Canvas für DokuWiki

`rowaworld_canvas` stellt das Wiki-Layout und die Gestaltungselemente bereit. Das getrennte Plugin `rowaworldcanvasadmin` ergänzt die Template-Konfiguration und die Canvas-Wiki-Syntax. Beide gehören zum Paketstand `1.0.3`.

## Seitenlayout auf Desktop und Smartphone

In RoWa Canvas Admin legst du fest, in welchen Bereichen Suche, Navigationsmenüs und Widgets erscheinen und auf welchen Geräten sie sichtbar sind. Im [DokuWiki-Forum](https://forum.dokuwiki.org/d/26343-rowa-canvas-a-configurable-page-layout-for-dokuwiki) kannst du Fragen stellen und Feedback zum Seitenlayout geben.

**Desktop** · Das Inhaltsverzeichnis steht in der Seitenleiste neben dem Artikel.

![Desktop-Ansicht der Wiki-Seite mit geöffneter Seitenleiste](docs/rowa-canvas-desktop.jpg)

**Smartphone** · Der Artikel nutzt eine Spalte. Die Seitenleiste lässt sich per Schaltfläche öffnen.

![Smartphone-Ansicht derselben Wiki-Seite mit eingeklappter Seitenleiste](docs/rowa-canvas-smartphone.jpg)

## RoWa Canvas Admin

Der [Forumsbeitrag zu RoWa Canvas Admin](https://forum.dokuwiki.org/d/26344-rowa-canvas-admin-manage-widgets-and-sidebar-content-in-dokuwiki) zeigt, wie du Widgets verwaltest und die Seitenleiste einrichtest.

**Inhaltselemente → Widget-Bibliothek** · Widgets anlegen, filtern und über die Checkbox „Aktiv“ ein- oder ausschalten.

![Widget-Bibliothek mit Filtern, Widget-Typen und Aktiv-Checkboxen](docs/rowa-canvas-admin-widget-library.png)

**Seitenlayout → Seitenleiste** · Inhaltselemente zuordnen, sortieren und ihre Sichtbarkeit je Geräteklasse einstellen.

![Seitenleisten-Konfiguration mit Reihenfolge und Sichtbarkeit je Geräteklasse](docs/rowa-canvas-admin-sidebar.png)

## Installation im Test-Wiki

1. Das Template-Archiv so nach `lib/tpl/` entpacken, dass `lib/tpl/rowaworld_canvas/template.info.txt` vorhanden ist.
2. Das Admin-Plugin-Archiv so nach `lib/plugins/` entpacken, dass `lib/plugins/rowaworldcanvasadmin/plugin.info.txt` vorhanden ist.
3. In der DokuWiki-Administration unter **Konfiguration** das Template `rowaworld_canvas` auswählen und speichern.
4. Als Administrator **Template-Konfiguration (rowaworld_canvas)** öffnen. Die Reiter reichen von **Allgemein** bis **Sicherung**.
5. Eine öffentliche Testseite und einen Gastaufruf prüfen. Zum Test einer Konfigurationsänderung zuerst eine Sicherung im gleichnamigen Reiter erstellen.

Der lokale Prüflauf verwendet DokuWiki 2026-07-14c „Mort“ und PHP 8.4.25. DokuWikis mitgeliefertes Config-Plugin ist für die Konfigurationsoberfläche erforderlich. WRAP wird für Hinweisboxen und optionale Tabellenfunktionen gebraucht. Include wird für die Einbindung anderer Wiki-Seiten gebraucht. Beide werden gesondert in DokuWiki installiert. ZIP-Austausch in Designprofilen und Sicherungen benötigt die PHP-Erweiterung ZIP. Für eigene hochgeladene Schriften wird OpenType Sanitizer über `ROWAWORLD_OTS_BINARY` bereitgestellt.

Vor einem Update die bestehende Konfiguration und die im Wiki gespeicherten Ressourcen sichern. Die Themenstruktur, Seiten und Inhalte werden im Wiki gepflegt.

Die [Importanleitung für die Wiki-Handbücher](docs/wiki/INSTALLATION.txt) erklärt, wie du die mitgelieferte Übersicht, Kapitel und Bilder in den Namensraum `canvas_handbuch` übernimmst.

Die [Änderungsübersicht](CHANGELOG.md) beschreibt den Entwicklungsstand. Die [Hinweise zu mitgelieferten Komponenten](THIRD_PARTY_NOTICES.md) verweisen auf deren Lizenzdateien.
