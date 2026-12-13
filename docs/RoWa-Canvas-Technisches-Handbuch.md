# RoWa Canvas – Technisches Handbuch

Für Betreiber einer bestehenden DokuWiki-Installation. Die Template-Kennung lautet `rowaworldcanvas`.

## Paketinhalt

| Dateien und Ordner | Aufgabe |
| --- | --- |
| `template.info.txt`, `main.php` | DokuWiki-Metadaten und Einstieg für die Seitenausgabe |
| `conf/`, `lang/` | Standardwerte, Konfigurationsmetadaten und deutsche sowie englische Sprachtexte |
| `style.ini`, `css/`, `script.js`, `js/` | Bildschirm- und Druckdarstellung sowie Bedienfunktionen |
| `php/`, `errors/` | Bausteine für Darstellung und Konfiguration sowie optionale Server-Fehlerseiten |
| `vendor/` | Bootstrap 5.3.9 mit Popper 2.11.8 und die lokale Schrift Source Sans 3, Version 3.052 |
| `README.md`, `CHANGELOG.md`, `LICENSE`, `THIRD_PARTY_NOTICES.md` | Einstieg, Versionshistorie, GPL-2.0-Lizenztext und Hinweise zu Fremdkomponenten |

Bootstrap und die Standardschrift werden lokal ausgeliefert. Bootstrap und Popper stehen unter MIT, Source Sans 3 unter SIL Open Font License 1.1.

## Voraussetzungen

Der vorliegende Paketstand wurde mit DokuWiki 2026-07-14c „Mort“ und PHP 8.4.25 geprüft. Für andere Kombinationen empfiehlt sich eine separate Testinstallation. Der PHP-Prozess benötigt die für DokuWiki üblichen Schreibrechte auf Konfiguration und Daten.

- **RoWa Canvas Admin** ergänzt die neun Konfigurationsreiter und die Canvas-Wiki-Syntax. Das separate Plugin ist für diese Funktionen erforderlich.
- **Config** gehört zu DokuWiki und stellt die Konfigurationsverwaltung bereit.
- **WRAP** ergänzt Hinweisboxen und optionale Tabellenfunktionen. **Include** wird für Einbindungen anderer Wiki-Seiten benötigt.
- **PHP GD** ermöglicht die lokale Bildskalierung, sofern DokuWiki GD als Bildprozessor nutzt. Bei nicht verfügbarer Skalierung kann die Originaldatei verwendet werden.
- **PHP ZIP**, **DOM** und **OpenType Sanitizer** betreffen bestimmte Administrationsfunktionen wie ZIP-Austausch, SVG-Logos und eigene Schriftarten. Details stehen im technischen Handbuch im Paket RoWa Canvas Admin.

## Manuelle Installation

1. Wiki-Konfiguration, Daten und bei einer Aktualisierung das bisherige Template sichern. Den Namen des aktuell aktiven Templates für einen Rückwechsel festhalten.
2. `rowaworldcanvas.zip` lokal entpacken. Den vollständigen Ordner `rowaworldcanvas` in das DokuWiki-Verzeichnis `lib/tpl/` kopieren. Der Zielpfad lautet `lib/tpl/rowaworldcanvas/template.info.txt`. Bei einem entfernten Server kann der Ordner per SFTP hochgeladen werden.
3. Für die vollständige Konfiguration und Canvas-Syntax RoWa Canvas Admin nach dem Abschnitt „Manuelle Installation“ im technischen Handbuch des Plugin-Pakets installieren.
4. Als Administrator unter **Administration → Konfiguration** das Template `rowaworldcanvas` auswählen und speichern.
5. Eine normale Wiki-Seite, die Anmeldung und die Darstellung als Gast prüfen. Bei aktiviertem Admin-Plugin auch **Template-Konfiguration (rowaworldcanvas)** öffnen.

## Konfiguration und Betrieb

DokuWiki hält die lokalen Template-Werte im Bereich `$conf['tpl']['rowaworldcanvas']`, üblicherweise in `conf/local.php`. Die Standardwerte liegen in `conf/default.php` innerhalb des Pakets. Änderungen über die Administrationsoberfläche speichern, damit Paketaktualisierungen die lokalen Einstellungen erhalten.

Für den Ersteinsatz eignen sich Farbschema und Schrift, die Anordnung der Navigation sowie Seitenleiste und Fußbereich. Ein Gasttest und ein Test mit einem Konto für geschützte Seiten zeigen, welche Inhalte und Aktionen in der jeweiligen Rolle verfügbar sind. Seiten- und Medienrechte werden in DokuWiki verwaltet.

Das Paket enthält optionale statische Fehlerseiten und eine Apache-Anbindung als separate Einrichtung. Die reguläre Template-Installation benötigt keine Anpassung der Apache-Konfiguration.

Vor einem Update Konfiguration und Wiki-Daten einschließlich des Template-Bereichs im Metadatenverzeichnis sichern. Bei einem Wechsel von einer anderen Template-Kennung müssen die Einstellungen und gespeicherten Ressourcen der neuen Kennung zugeordnet werden. Bei Problemen das vorherige Template erneut aktivieren oder die gesicherte Konfiguration zurückspielen.

## PHP und CSS im Template

DokuWiki ruft `main.php` für die Seitenausgabe auf. Das Template liest die Einstellungen mit `tpl_getConf()` und verwendet den vorhandenen DokuWiki-Seitenkontext. Die Layoutbereiche und Geräteklassen sind in `php/layout-breakpoints.php` definiert. `php/widgets.php` prüft Widget-Formate und rendert ihre Inhalte. Das Widget **Seiteninformationen** übergibt den aktuellen Seitentitel und die DokuWiki-Metadaten an `php/footer-layout.php`. Für die Ausgabe übergibt das Widget seine eigenen Anzeigeoptionen. Beim ersten Aufruf der Canvas-Administration nach dem Update werden bei bestehenden Widgets die bisher wirksamen Optionen einmalig gespeichert. Der Widget-Zweig gibt diese Daten nur beim Anzeigen einer vorhandenen, lesbaren Seite aus.

| Stylesheet | Zuständigkeit |
| --- | --- |
| `style.ini` | Ersatzwerte für Farben in den von DokuWiki kompilierten Plugin-Styles |
| `css/layout.css` | Layoutbereiche, Geräteklassen, Sidebar, Inhaltsverzeichnis, Fußbereich und gemeinsame Komponenten |
| `css/admin.css` | Administration einschließlich Erweiterungsverwaltung und Template-Konfiguration |
| `css/media-manager.css` | Vollbild-Medien-Manager |
| `css/print.css` | Drucklayout |
| `errors/error.css` | Statische Fehlerseiten |

`php/base-colors.php` und `php/typography.php` erzeugen CSS aus den geprüften Konfigurationswerten. Vorhandene Farbvariablen wie `--bs-body-color` und `--bs-tertiary-bg` sorgen für passende Farben je Modus. Symbole der Seiteninformationen sind eingebettete SVGs und beziehen ihre Farbe mit `currentColor` aus dem Text.

Bei abweichenden Gerätebreiten ersetzt `main.php` die Werte `768px` und `992px` in `css/layout.css` beim Ausliefern der Seite. Neue Regeln, die denselben Gerätegrenzen folgen sollen, müssen diesen Mechanismus berücksichtigen. Installationsspezifisches CSS wie die RoWaWorld-Kacheln gehört in die lokale `conf/userstyle.css`.

Änderungen an der Darstellung in Hell und Dunkel sowie knapp unter und über den betroffenen Gerätebreiten prüfen. Bei Administrations-CSS zusätzlich die betreffende DokuWiki-Ansicht im Browser aufrufen.

[Benutzerhandbuch zu RoWa Canvas](RoWa-Canvas-Benutzerhandbuch.md)
