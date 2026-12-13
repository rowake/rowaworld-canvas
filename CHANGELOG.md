# Änderungsübersicht

## 1.1.1 – 14.12.2026

- Verbessert die Textkontraste der WRAP-Varianten `help`, `todo`, `download`, `hi`, `lo`, `em`, `safety` und `button` in den betroffenen Farbmodi.

## 1.1.0 – 13.12.2026

- Die Widget-Bibliothek öffnet zum Anlegen und Bearbeiten von Widgets einen Dialog. Vorlagen stehen in einer sortierbaren Tabelle mit Filter. „HTML und CSS“ ist als Vorlage mit einem kurzen Beispiel enthalten.
- Die Farbpaletten-Bibliothek enthält mitgelieferte Paletten für Hell und Dunkel. Eigene Paletten lassen sich je Farbmodus verwalten und direkt anwenden.
- Widgets für Seiteninformationen speichern ihre Anzeigeoptionen pro Widget. Bestehende Widgets übernehmen einmalig ihre bisher wirksamen Optionen.
- Das Logo im Kopfbereich ist mit der Wiki-Startseite verlinkt. Die DokuWiki-Schaltfläche zur Abschnittsbearbeitung berücksichtigt den hellen und dunklen Farbmodus.
- Der Import älterer Sicherungen und Designprofile wurde für den aktuellen Template-Stand korrigiert.

## 1.0.6 – 11.12.2026

- Die native DokuWiki-Schaltfläche zur Abschnittsbearbeitung erhält eine einheitliche Gestaltung für den hellen und dunklen Farbmodus.
- Die Schaltfläche berücksichtigt die Bootstrap-Farbvariablen und bietet eine sichtbare Hervorhebung bei Maus- und Tastaturbedienung.

## 1.0.5 – 11.12.2026

- Das neue Paketdatum ermöglicht die Aktualisierung über den DokuWiki-Erweiterungsmanager.

## 1.0.4 – 10.12.2026

- Die allgemeine DokuWiki-Konfiguration zeigt die Standardwerte für Grundschrift und Ersatzschrift korrekt an.
- Sicherungen aus 1.0.2 und 1.0.3 sowie exportierte Designprofile aus 1.0.3 bleiben importierbar.

## 1.0.3 – 10.12.2026

- Die Tabs folgen dem Einrichtungsablauf. Die Geräteoptionen des bisherigen Tabs **Layout** stehen unter **Layoutbereiche**. Farben und Typografie folgen den sechs Layoutbereichen.
- Slogan, Copyright und Suche lassen sich in übersichtlicheren Karten bearbeiten. Der Medien-Manager-Link in der Logo-Karte verwendet die DokuWiki-Adresse.
- Das Widget **Seiteninformationen** zeigt Angaben zur geöffneten Wiki-Seite. Widgets lassen sich direkt in der Liste aktivieren und deaktivieren.
- Die Erweiterungsverwaltung und die Symbole im Fußbereich berücksichtigen den Farbmodus. Der ZIP-Export wird nur bei Sicherungen mit verfügbaren Ressourcen angeboten.

## 1.0.2 – 09.12.2026

- Die Template-Konfiguration trennt die Eigenschaften der Inhaltselemente, die Gestaltung der Layoutbereiche und die Zuordnung im Seitenlayout.
- Die Bereichskarten im Seitenlayout bündeln Zuordnung, Reihenfolge und Gerätesichtbarkeit. Das Inhaltsverzeichnis erscheint je nach Zuordnung als Overlay unter dem Infobereich, oberhalb des Inhalts oder in der Seitenleiste.
- Die Fußzeile unterstützt eine bis fünf benennbare Spalten. Inhalte werden direkt einer Spalte zugeordnet und lassen sich zwischen Spalten verschieben. Beim Verkleinern belegter Spalten ist eine Zielspalte erforderlich. Eine Vorschau zeigt die Fußzeile für drei Gerätebreiten.
- Das Admin-Benutzerhandbuch beschreibt die neuen Karten und die Übernahme des bisherigen Fußzeilenaufbaus.

## 1.0.1 – 09.12.2026

- Die Template-Konfiguration gliedert die neun Reiter in aufklappbare Karten. Tabellen erleichtern den Vergleich von Einstellungen, und Farbpaletten zeigen Hell und Dunkel bei ausreichender Breite nebeneinander.
- Die Widget-Bibliothek, die Seitenleistenmodule, die Designprofile und die Sicherungsliste zeigen die wichtigsten Informationen und Aktionen zuerst. Detailfelder lassen sich bei Bedarf öffnen.
- Der Layout-Tab und das Admin-Benutzerhandbuch erläutern die geräteabhängigen Varianten für Seitenleiste und Fußbereich sowie die Ausrichtung des Inhaltsblocks.
- Die Administration und der Medien-Manager berücksichtigen den gewählten Farbmodus. Das Inhaltsverzeichnis und der Profilvergleich wurden auf bessere Lesbarkeit abgestimmt.

## Entwicklung seit der Basis 21246dd

- Der Fußbereich erscheint nur auf Geräten mit ausgabefähigen Inhalten. Die primäre native Seitenaktion zum Bearbeiten oder Anlegen erscheint einmal. Die Quelltextaktion für lesende Benutzer bleibt bei den Seitenwerkzeugen.
- Wiki-Fehleransichten für HTTP 403 und 404 mit Startseitenlink und kontextabhängiger Rücknavigation. Statische Apache-Fehlerseiten für HTTP 403, 404 und 500 können je Installation eingebunden werden.

- Native Wiki-Unterstreichungen sind in Bildschirm und Druck sichtbar. Bootstrap-Karten verwenden im Druck dunklen Text auf weißem Hintergrund.
- Die Bestätigung für externe Medien lässt sich mit Escape schließen. Der Fokus kehrt zur Schaltfläche für die Freigabe zurück.
- Das Startseiten-Symbol hat im Breadcrumb-Pfad und Seitenverlauf einen eindeutigen zugänglichen Namen. Die Sicherungsliste benennt Anwenden und Zurücksetzen als Filteraktionen.
- Bei geräteweise ausgeblendeter Seitenleiste bleiben die nativen Kontolinks für Anmeldung, Abmeldung und Administration im Kopf erreichbar.
- Statusmeldungen der Galerie, Designprofile und Sicherungen wurden im lokalen Wiki mit der Windows-Sprachausgabe geprüft.
- Die Darstellungsprüfung in Hell und Dunkel umfasst Hinweisboxen, Bilder und Galerien, Anleitungen, Quellcode, Tabellen, Links und Multimedia.
- Rechtegeprüfte Dateiverweise können Größe und Format anzeigen. Die Gestaltung enthält erweiterte Wiki-Blöcke für Bilder, Anleitungen, Tabellen und externe Medien mit Zwei-Klick-Freigabe.
- Die neun Konfigurationsreiter verwenden die gemeinsame Vorlage für Formularrückmeldungen. Die technischen Installationsprüfungen decken Template und Admin-Plugin getrennt ab.

## 0.1.0 – Entwicklungsbasis vom 30.11.2026

Technischer Name und erste Versionsangabe laut `template.info.txt`. Die Veröffentlichungsentscheidung wird getrennt von der technischen Paketprüfung geführt.
