# RoWa Canvas Admin – Technisches Handbuch

Für DokuWiki-Administratoren. Die Plugin-Kennung lautet `rowaworldcanvasadmin`. Das Plugin arbeitet mit dem aktiven Template `rowaworldcanvas`.

## Paketinhalt

| Dateien und Ordner | Aufgabe |
| --- | --- |
| `plugin.info.txt`, `admin.php` | DokuWiki-Metadaten und Administrationsoberfläche |
| `action.php` | Anbindung an DokuWiki-Ereignisse |
| `syntax.php`, `syntax/` | Galerie, Bildvergleich, Tabellenbeschriftung, Schrittlisten und externe Videos |
| `font.php` | Ausgabe lokaler hochgeladener Schriften |
| `js/`, `lang/` | Bedienfunktionen der Administrationsoberfläche und Sprachtexte |
| `LICENSE` | GNU GPL Version 2 |

Das zugehörige Template bringt die gemeinsame Darstellungs- und Konfigurationslogik sowie die mitgelieferten Bibliotheken und Schriften mit.

## Voraussetzungen

| Voraussetzung | Anwendungsbereich |
| --- | --- |
| DokuWiki und PHP | Geprüft mit DokuWiki 2026-07-14c „Mort“ und PHP 8.4.25 |
| RoWa Canvas und DokuWiki Config | Aktives Template mit passender Kennung und Zugriff auf die native Konfigurationsverwaltung |
| Administratorzugang | Zugriff auf die Template-Konfiguration und die Verwaltung von Profilen, Ressourcen und Sicherungen |
| PHP ZIP | Austausch von Profilen und Sicherungen als ZIP-Pakete |
| PHP DOM | Prüfung von SVG-Logos |
| OpenType Sanitizer | Prüfung und Übernahme eigener Schriften. Der Server stellt den absoluten Pfad über `ROWAWORLD_OTS_BINARY` bereit. Der PHP-Prozess benötigt Zugriff auf das Programm und `proc_open`. |

WRAP und Include werden separat installiert, wenn die entsprechenden Inhaltsfunktionen verwendet werden. Die mitgelieferten Standardschriften sind bereits im Template enthalten.

## Manuelle Installation

1. Wiki-Konfiguration und Daten sichern. Bei einem Update auch den bisherigen Plugin-Ordner sichern.
2. `rowaworldcanvasadmin.zip` lokal entpacken. Den Ordner `rowaworldcanvasadmin` nach `lib/plugins/` kopieren. Der Zielpfad lautet `lib/plugins/rowaworldcanvasadmin/plugin.info.txt`.
3. Als Administrator im Erweiterungsmanager prüfen, ob das Plugin vorhanden und aktiviert ist. Unter **Administration → Konfiguration** das zugehörige Template `rowaworldcanvas` aktivieren.
4. **Template-Konfiguration (rowaworldcanvas)** öffnen. Danach einen Reiter speichern oder eine Testseite mit Canvas-Syntax aufrufen und die Wirkung prüfen.

## Konfiguration, Dateien und Sicherungen

Die neun Reiter heißen **Allgemein**, **Inhaltselemente**, **Layoutbereiche**, **Seitenlayout**, **Navigation**, **Farben**, **Typografie**, **Designprofile** und **Sicherung**. Globale Template-Einstellungen werden über das DokuWiki-Konfigurationssystem gespeichert. Von der DokuWiki-Konfiguration geschützte Werte bleiben schreibgeschützt.

Die Profilregistrierung, lokale Sicherungen, Logos und Schriften liegen im DokuWiki-Metadatenverzeichnis unter `rowaworldcanvas/`. Seiten und gewöhnliche Wiki-Medien verbleiben in den entsprechenden DokuWiki-Datenverzeichnissen. Wenn ein Logo, ein Profilbild oder ein Widget auf ein Wiki-Medium verweist, bei einem Serverwechsel auch das referenzierte Medium übernehmen.

Vor einer Änderung an mehreren Bereichen im Reiter **Sicherung** eine Sicherung anlegen. Für einen Umzug sowohl die Wiki-Konfiguration als auch den Datenbestand sichern. Ein Canvas-Konfigurationspaket hat einen begrenzten Umfang und ergänzt die vollständige Wiki-Sicherung.

## PHP-Ablauf und Darstellung der Administration

`admin.php` rendert die Reiter und verarbeitet deren Formulare. Schreibende Aktionen prüfen Administratorrechte und das DokuWiki-Sicherheitstoken. Die Formularlogik prüft Werte und berücksichtigt schreibgeschützte Felder. Gespeichert wird über die native DokuWiki-Konfiguration. Der Rücksprung nach dem Speichern öffnet den zugehörigen Reiter oder die zugehörige Karte.

Viele Formulare verwenden dieselben PHP-Bausteine wie die Seitenausgabe. Gültige Widget-Typen und Datenformate liegen beispielsweise im Template unter `php/widgets.php`. Neue Widget-Typen betreffen die Validierung, die Widget- und Vorlagenformulare, die Sprachausgabe sowie das eigentliche Rendering.

Die Admin-Regeln liegen im Template unter `css/admin.css`. `[data-canvas-admin]` begrenzt sie auf die Administration, `[data-canvas-admin-content]` auf deren Inhaltsbereich. Die Aktiv-Checkbox in der Widget-Liste nutzt per JavaScript dasselbe POST-Formular wie die Aktivierungsaktion unter **Verwalten**. Der Server bleibt für Validierung und Speicherung zuständig.

`php/config-restore.php` prüft Format, Template-Kennung, Template-Version und erlaubte Felder einer Sicherung. Version 1.0.3 akzeptiert zusätzlich Sicherungen aus 1.0.2 im Sicherungsformat 1. Dieselbe Regel gilt für lokale Sicherungen, JSON-Importe und ZIP-Pakete. Die ursprüngliche Versionsangabe bleibt erhalten. Bei der Wiederherstellung werden nur ausgewählte, in der Sicherung vorhandene Werte übernommen. Beim ZIP-Export prüft `php/design-profile-package.php` zusätzlich Verfügbarkeit, Lizenz und Dateigröße der Ressourcen.

## Fehler eingrenzen

- **Menü fehlt oder ist inaktiv.** Plugin-Aktivierung, Administratorrechte, aktives Template und die Schreibweise der Paketordner prüfen.
- **Ein Konfigurationsfeld ist gesperrt.** Prüfen, ob ein Wert in der geschützten DokuWiki-Konfiguration vorgegeben ist.
- **ZIP-Austausch fehlt oder schlägt fehl.** PHP-ZIP-Unterstützung im Webserver und die Kompatibilität der Paketversion prüfen.
- **Schriftimport schlägt fehl.** Erreichbarkeit und Ausführbarkeit des OpenType Sanitizers im PHP-Webprozess prüfen. Gegebenenfalls die mitgelieferte Schrift auswählen.
- **Galerie oder Vergleich ist unvollständig.** Widget-IDs, Sichtbarkeitsregeln und Leserechte der Medien prüfen.

[Benutzerhandbuch zu RoWa Canvas Admin](RoWa-Canvas-Admin-Benutzerhandbuch.md)
