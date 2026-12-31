# Arbeitsliste für die Weiterentwicklung

Hier sammeln wir Fehler und neue Anforderungen aus dem Betrieb von RoWa Canvas und RoWa Canvas Admin. Lege für jede Beobachtung einen eigenen Eintrag an. Gib das betroffene Wiki und die installierte Version an, soweit bekannt. Ergänze bei der Umsetzung den Commit und das Prüfergebnis. Falls es bereits eine passende Anforderung gibt, verlinke ihre FA- oder NFA-ID.

Als Test-Wiki verwenden wir das lokale [RoWaWorld-Wiki](http://rowaworld.local/).

## Vorlage für einen Fehler

- **Titel**
- **Beobachtet am · Wiki · installierte Version**
- **Schritte zum Nachstellen**
- **Tatsächliches Verhalten**
- **Erwartetes Verhalten**
- **Status** Offen
- **Commit und Prüfergebnis**

## Vorlage für eine neue Anforderung

- **Titel**
- **Erfasst am · betroffener Bereich**
- **Anwendungsfall und Bedarf**
- **Gewünschtes Ergebnis**
- **Abnahmekriterium**
- **Status** Offen
- **Commit und Prüfergebnis**

## Einträge

| Nr. | Anforderung | Status |
| --- | --- | --- |
| 01 | Eigene Optionen für das Widget „Seiteninformationen“ | Erledigt |
| 02 | Farbpaletten-Bibliothek für Hell und Dunkel | Erledigt |
| 03 | Öffentliche Demo für RoWa Canvas | Erledigt |
| 04 | Kalender-Widget mit Google-Kalender als Datenquelle | Offen |
| 05 | Widget-Bibliothek mit Dialogen und filterbarer Vorlagentabelle | Erledigt |
| 06 | CSS-Selektoren der Konfiguration im Benutzerhandbuch | Offen |
| 07 | Schaltfläche „Datei auswählen …“ sichtbar machen | Offen |
| 08 | Uploadstatus nach erfolgreichem Dateiupload korrigieren | Offen |
| 09 | Zwischen Miniatur- und Listenansicht der Medien wechseln | Offen |

### Fehler 01 · Beispielsicherung lässt sich unter Template 1.0.6 nicht importieren

- **Beobachtet am · Wiki · installierte Version** 2026-12-11 · temporäres DokuWiki des Pakettests · RoWa Canvas 1.0.6 und RoWa Canvas Admin 1.0.5
- **Schritte zum Nachstellen** Den öffentlichen Paketbau mit `Regressionstests/Test-CanvasPackages.ps1 -Public` ausführen. Der Testfall `wiki-manual` versucht, die JSON-Beispielsicherung aus dem Admin-Handbuch zu importieren.
- **Tatsächliches Verhalten** Der Import meldet `UnexpectedValueException: Incompatible backup`. Der Handbuchtest bricht ab. Die separate Archivprüfung beider ZIPs war erfolgreich.
- **Erwartetes Verhalten** Der Import der dokumentierten Beispielsicherung gelingt und der Handbuchtest läuft erfolgreich durch.
- **Status** Behoben
- **Commit und Prüfergebnis** Korrektur in Commit `219a2e2`. Der vollständige öffentliche Pakettest am 2026-12-11 war mit Template 1.0.6 und Admin-Plugin 1.0.5 erfolgreich. Der Handbuchtest `wiki-manual` importierte die Beispielsicherung und das Beispiel-Designprofil. Die Sicherungskompatibilität, die Handbuchbeispiele und die Migration bestanden ebenfalls. Beide ZIPs wurden gebaut. Die Git-Prüfung bestätigte, dass Commit `5f14434` den Prüfvermerk mit der Korrekturcommit-ID `219a2e2` enthält. Der Arbeitsbaum des internen RoWaWorld-Repositorys war bei der Prüfung sauber.

### Anforderung 01 · Eigene Optionen für das Widget „Seiteninformationen“

- **Erfasst am · betroffener Bereich** 2026-12-11 · Inhaltselemente → Widget-Bibliothek
- **Anwendungsfall und Bedarf** Mehrere Widgets sollen die Seiteninformationen unterschiedlich darstellen können, etwa nur das Änderungsdatum in der Fußzeile und zusätzlich den Bearbeiter in einem anderen Widget.
- **Gewünschtes Ergebnis** Jedes Widget speichert die bisher vom Inhaltselement übernommenen Anzeigeoptionen pro Instanz. Bestehende Widgets übernehmen beim Übergang einmalig ihre bisher wirksamen Optionen. Neue Widgets erhalten eigene Standardwerte. Zuordnung und Gerätesichtbarkeit bleiben im Seitenlayout.
- **Abnahmekriterium** Zwei Widgets mit unterschiedlichen Optionen behalten ihre jeweilige Darstellung, wenn die Optionen des eigenständigen Inhaltselements geändert werden. Ein bestehendes Widget behält nach der Übernahme seine bisherige Darstellung.
- **Status** Erledigt
- **Commit und Prüfergebnis** Umsetzung in Commit `206a6e8`. Der XAMPP-Test mit einer lokalen Kopie von `rowawiki.local` bestätigte, dass der erste Aufruf der Canvas-Administration die bisherigen Optionen eines bestehenden Widgets einmalig übernimmt und seine Ausgabe erhält. Zwei Widgets zeigten unabhängig voneinander das Änderungsdatum bzw. Seitentitel und Bearbeiter. Änderungen am eigenständigen Inhaltselement wirkten sich auf keines der beiden Widgets aus. Auch nach erneutem Öffnen der Administration blieben beide Konfigurationen erhalten.
- **GitHub-Issue** [#1 – Eigene Anzeigeoptionen für das Widget „Seiteninformationen“](https://github.com/rowake/rowaworld-canvas/issues/1)

### Anforderung 02 · Farbpaletten-Bibliothek für Hell und Dunkel

- **Erfasst am · betroffener Bereich** 2026-12-11 · Farben
- **Anwendungsfall und Bedarf** Farbpaletten sollen im Tab „Farben“ für den hellen und dunklen Farbmodus getrennt ausgewählt und verwaltet werden können.
- **Gewünschtes Ergebnis** Das Template liefert je Farbmodus zwei bis drei vordefinierte Paletten. Diese sind auswählbar und vor Bearbeitung und Löschung geschützt. Benutzer können für jeden Farbmodus eigene Paletten anlegen, bearbeiten und löschen.
- **Abnahmekriterium** Die vordefinierten Paletten sind für beide Modi auswählbar und schreibgeschützt. Eigene Paletten lassen sich je Modus anlegen, bearbeiten und löschen. Die Auswahl für einen Modus beeinflusst die Farben des anderen Modus nicht.
- **Status** Erledigt
- **Commit und Prüfergebnis** Umsetzung in `1f4b017` und `abeb8d1`. Am 2026-12-13 bestätigte ein isolierter PHP-Funktionstest mit simulierter DokuWiki-Konfiguration für beide Farbmodi das Anwenden und den Schreibschutz der Standardpaletten, das Anlegen, Bearbeiten, Anwenden und Löschen eigener Paletten sowie die getrennte Übernahme der Farben. PHP- und JavaScript-Syntaxprüfungen waren erfolgreich. Die Browserabnahme am 2026-12-13 im lokalen RoWaWorld-Testwiki mit dem Entwicklungsstand aus `5d1e211` war erfolgreich. Der Tab „Farben“ zeigte je drei mitgelieferte Paletten. Der Detaildialog der geprüften Standardpalette bot keine Bearbeitungs- oder Löschfunktion. Eigene Paletten wurden in beiden Modi angelegt, umbenannt und gelöscht. Das Anwenden von „Kontrast“ für Hell und „Natur“ für Dunkel änderte jeweils nur die Grundfarben des gewählten Modus. Die ursprünglichen Grundfarben wurden wiederhergestellt und geprüft.
- **GitHub-Issue** [#2 – Farbpaletten-Bibliothek für Hell und Dunkel](https://github.com/rowake/rowaworld-canvas/issues/2)

### Anforderung 03 · Öffentliche Demo für RoWa Canvas

- **Erfasst am · betroffener Bereich** 2026-12-11 · RoWa Canvas
- **Anwendungsfall und Bedarf** Interessierte möchten das Template vor der Installation in einem laufenden DokuWiki ausprobieren. Tibi hat im DokuWiki-Forum nach einer Demo gefragt.
- **Gewünschtes Ergebnis** Ein öffentlich erreichbares DokuWiki zeigt typische Beispielseiten mit RoWa Canvas. Die Template-Konfiguration ist ein zentraler Teil der Demo und für alle Besucher ohne Anmeldung aufrufbar. Die öffentliche Ansicht zeigt die Einstellungen der Demo und erlaubt das Durchsehen der Konfigurations-Tabs.
- **Englische Beispielseiten**
  - **Start here** – Einstieg mit Navigation, Suche, Farbmodus und Links zu den beiden Beispielen.
  - **Sample article** – Beispielartikel mit Inhaltsverzeichnis, aufklappbarer Seitenleiste und Druckansicht. Dieselbe Seite zeigt das Layout auf Desktop und Smartphone.
  - **How this demo is configured** – Erläutert die eingesetzten Menüs und Widgets, darunter das Widget „Seiteninformationen“. Zwei Screenshots zeigen die Widget-Bibliothek und die Seitenleisten-Konfiguration mit Gerätesichtbarkeit.
- **Bevorzugtes Hosting** Eine separate öffentliche DokuWiki-Installation unter `demo.rowake.net` mit HTTPS, sofern das bestehende Webhosting PHP und eine eigene Subdomain unterstützt. Die Demo ist für Gäste lesbar.
- **Abnahmekriterium** Die Demo ist ohne Anmeldung erreichbar. Eine Beispielseite zeigt das Seitenlayout am Desktop und auf dem Smartphone, einschließlich der aufklappbaren Seitenleiste. Von der Startseite aus lässt sich die Template-Konfiguration öffnen und durchsehen. Gäste können keine Änderungen an der Konfiguration speichern.
- **Status** Erledigt
- **Prüfstand der öffentlichen Demo** Die [Demo](https://demo.rowake.net/) läuft mit RoWa Canvas und RoWa Canvas Admin [1.1.1](https://github.com/rowake/rowaworld-canvas/releases/tag/v1.1.1). Am 2026-12-13 hat der DokuWiki-Erweiterungsmanager beide Pakete nach Aktualisierung der Katalogdaten erfolgreich von 1.1.0 auf 1.1.1 aktualisiert. Anschließend ließen sich die WRAP-Beispielseite und die Template-Konfiguration als Administrator öffnen. Die Startseite verlinkt auf die Erläuterungsseite mit Screenshots. In Version 1.1.1 ist die interaktive Template-Konfiguration als DokuWiki-Admin-Plugin registriert und gemäß dessen Standardzugriffsprüfung Administratoren vorbehalten. Die von der Startseite verlinkte [öffentliche Konfigurationsübersicht](https://demo.rowake.net/doku.php?id=how_this_demo_is_configured) beschreibt alle neun Tabs. Die neun Sprunglinks wurden im Browser geprüft. Die Startseite verlinkt außerdem eine [Konfigurationsvorschau](https://demo.rowake.net/doku.php?id=configuration_preview:general) mit neun untereinander verlinkten Wiki-Seiten und ausgewählten tatsächlichen Einstellungen des Demo-Wikis. Die Werte sind eine redaktionelle Momentaufnahme. Alle neun Seiten und der Wechsel von der Startseite über General zu Colors wurden als Administrator geprüft. Die Gastabnahme am 2026-12-13 bestätigte den Einstieg von der Startseite und die Navigation durch alle neun Bereiche. In der Vorschau gab es für Gäste keine Bearbeitungs- oder Speicherfunktion. Auf der Beispielseite „Numbered steps“ ließ sich die Seitenleiste im Desktop-Browser und bei 390 CSS-Pixeln umschalten. Die Vorschauseite „Colors“ ließ sich bei 390 CSS-Pixeln ohne horizontalen Überlauf öffnen.
- **Forum** [Tibis Frage nach einer Demo](https://forum.dokuwiki.org/d/26343/2)
- **GitHub-Issue** [#3 – Öffentliche Demo für RoWa Canvas](https://github.com/rowake/rowaworld-canvas/issues/3)

### Anforderung 04 · Kalender-Widget mit Google-Kalender als Datenquelle

- **Erfasst am · betroffener Bereich** 2026-12-13 · Inhaltselemente → Widget-Bibliothek
- **Anwendungsfall und Bedarf** Termine, die in Google Kalender gepflegt werden, sollen als Kalender im Wiki sichtbar sein.
- **Gewünschtes Ergebnis** Ein neuer Widget-Typ „Kalender“ zeigt die Termine eines ausgewählten Google-Kalenders an. Das Widget soll sich über „Seitenlayout“ einem geeigneten Layoutbereich zuordnen lassen.
- **Abnahmekriterium** Ein zugeordnetes Kalender-Widget zeigt die Termine des konfigurierten Google-Kalenders im lokalen RoWaWorld-Wiki an. Änderungen an Terminen werden nach der vorgesehenen Aktualisierung im Widget sichtbar.
- **Offene Details** Kalenderansicht, Aktualisierungsintervall und Unterstützung öffentlicher oder privater Kalender.
- **Status** Offen
- **GitHub-Issue** [#4 – Kalender-Widget mit Google-Kalender als Datenquelle](https://github.com/rowake/rowaworld-canvas/issues/4)

### Anforderung 05 · Widget-Bibliothek mit Dialogen und filterbarer Vorlagentabelle

- **Erfasst am · betroffener Bereich** 2026-12-13 · Konfiguration → Inhaltselemente → Widget-Bibliothek
- **Anwendungsfall und Bedarf** Widgets sollen sich direkt aus der Bibliothek anlegen und bearbeiten lassen. Vorlagen sollen bei größeren Beständen schnell auffindbar sein.
- **Gewünschtes Ergebnis** Beim Anlegen oder Bearbeiten eines Widgets öffnet sich ein Popup-Dialog. Die Widget-Vorlagen werden in einer sortierbaren Tabelle mit Filter angezeigt.
- **Abnahmekriterium** Ein neues Widget lässt sich im Popup-Dialog anlegen und ein bestehendes Widget dort bearbeiten. Beide Änderungen bleiben nach dem Speichern erhalten. Die Vorlagentabelle lässt sich sortieren und der Filter grenzt die sichtbaren Vorlagen ein.
- **Status** Erledigt
- **Prüfergebnis** Im lokalen RoWaWorld-Testwiki öffnen „Neues Widget“, „Widget bearbeiten“ und „Vorlage verwenden“ den Dialog mit den erwarteten Werten. Die Sortierung nach Vorlagenname und der Textfilter wurden im Browser geprüft. Die mitgelieferte Vorlage „HTML und CSS“ erscheint in der Tabelle und übernimmt den Typ sowie das HTML- und CSS-Beispiel in den Dialog. Am 2026-12-13 wurde im RoWaWorld-Testwiki ein Text-Widget im Dialog angelegt, erneut geöffnet, geändert und veröffentlicht. Beim erneuten Öffnen war der geänderte Text vorhanden. Das Test-Widget wurde anschließend archiviert.
- **GitHub-Issue** [#5 – Widget-Bibliothek mit Dialogen und filterbarer Vorlagentabelle](https://github.com/rowake/rowaworld-canvas/issues/5)

### Anforderung 06 – CSS-Selektoren der Konfiguration im Benutzerhandbuch

- **Erfasst am – betroffener Bereich** 2026-12-14 – Benutzerhandbuch → CSS-Selektoren aus der Konfiguration
- **Anwendungsfall und Bedarf** Anwender sollen den passenden CSS-Selektor für eine eigene Gestaltung schnell finden und nachvollziehen können, welches Element er anspricht.
- **Gewünschtes Ergebnis** Das Benutzerhandbuch führt alle in der RoWa-Canvas-Konfiguration ausgewiesenen CSS-Selektoren in einer Tabelle auf. Die Tabelle nennt den Selektor, den zugehörigen Konfigurationsbereich und das angesprochene Element. Kopierbare CSS-Beispiele zeigen typische Anpassungen.
- **Abnahmekriterium** Die Tabelle deckt alle in der Konfiguration ausgewiesenen CSS-Selektoren ab. Die Beispiele lassen sich im Testwiki nachvollziehen und wirken auf die beschriebenen Elemente.
- **Status** Offen

### Anforderung 07 – Schaltfläche „Datei auswählen …“ sichtbar machen

- **Erfasst am – betroffener Bereich** 2026-12-14 – Dateiauswahl
- **Beobachtung** Die Schaltfläche „Datei auswählen …“ ist nicht sichtbar.
- **Gewünschtes Ergebnis** Die Schaltfläche ist als Bedienelement klar erkennbar und ihre Beschriftung ist lesbar.
- **Abnahmekriterium** Die Schaltfläche ist im hellen und dunklen Farbmodus sichtbar, ihr Tastaturfokus ist erkennbar und sie öffnet per Maus und Tastatur den Dateiauswahldialog.
- **Status** Offen
- **GitHub-Issue** [#6](https://github.com/rowake/rowaworld-canvas/issues/6)

### Anforderung 08 – Uploadstatus nach erfolgreichem Dateiupload korrigieren

- **Erfasst am – betroffener Bereich** 2026-12-14 – DokuWiki-Medienverwaltung → Dateiupload
- **Beobachtung** Nach einem erfolgreichen Upload erscheint neben der Dateigröße „Failed“. Die hochgeladene Datei ist in der Medienverwaltung vorhanden.
- **Gewünschtes Ergebnis** Der angezeigte Status entspricht dem tatsächlichen Ergebnis des Uploads.
- **Abnahmekriterium** Eine erfolgreich hochgeladene Datei wird als erfolgreich angezeigt und ist in der Medienverwaltung verfügbar. Ein tatsächlich fehlgeschlagener Upload wird als Fehler angezeigt.
- **Status** Offen
- **GitHub-Issue** [#7](https://github.com/rowake/rowaworld-canvas/issues/7)

### Anforderung 09 – Zwischen Miniatur- und Listenansicht der Medien wechseln

- **Erfasst am – betroffener Bereich** 2026-12-14 – DokuWiki-Medienverwaltung → Medienansicht
- **Beobachtung** Beim Anklicken von „Medien anzeigen als Miniaturansicht“ oder „Medien anzeigen als Listenansicht“ bleibt die Darstellung unverändert.
- **Gewünschtes Ergebnis** Die Medienverwaltung wechselt zur gewählten Ansicht.
- **Abnahmekriterium** In einem Namensraum mit Medien wechselt die Anzeige von der Listenansicht zur Miniaturansicht und wieder zurück. In beiden Ansichten werden dieselben Medien des gewählten Namensraums angezeigt.
- **Status** Offen
- **GitHub-Issue** [#8](https://github.com/rowake/rowaworld-canvas/issues/8)

## GitHub-Issues 22 bis 27

| Issue | Thema | Stand |
| --- | --- | --- |
| [#22](https://github.com/rowake/rowaworld-canvas/issues/22) | Übersichtssymbol bei deaktivierter Seitenleiste | Korrigiert und in rowaworld.local erfolgreich getestet. |
| [#23](https://github.com/rowake/rowaworld-canvas/issues/23) | Rückmeldung nach dem Speichern der Kopfbereichsfarben | Korrigiert und in rowaworld.local erfolgreich getestet. |
| [#24](https://github.com/rowake/rowaworld-canvas/issues/24) | Verlorene Eingaben beim Dateiimport | Erledigt durch den Wechsel zum Google-Fonts-Import in #27. |
| [#25](https://github.com/rowake/rowaworld-canvas/issues/25) | Mitgelieferte Designvorlagen als Tabelle mit Aktionsschaltflächen | Umgesetzt. Tabellenausgabe und Profilerstellung für beide Vorlagen technisch geprüft. Anlage eines Profils aus „Kompakt“ in rowaworld.local erprobt. |
| [#26](https://github.com/rowake/rowaworld-canvas/issues/26) | Einbindung von wiki:favicon.ico | Korrigiert. |
| [#27](https://github.com/rowake/rowaworld-canvas/issues/27) | Schriften lokal aus Google Fonts importieren | Umgesetzt und in rowaworld.local erfolgreich getestet. |

[#4](https://github.com/rowake/rowaworld-canvas/issues/4) bleibt zurückgestellt.

Die Designprofil-Ansicht zeigt den Aktivstatus, gespeicherte Profile und mitgelieferte Vorlagen in getrennten Bereichen. Das aktive Profil lässt sich nach einer Abweichung mit dem aktuellen Design aktualisieren. Die Ablehnung einer veralteten Bestätigung ist technisch geprüft. Der Browsertest in rowaworld.local am 31.12.2026 bestätigte die Aktivierung von „Kompakt (Funktionstest)“, den Abweichungshinweis und dessen Verschwinden nach der Profilaktualisierung.
