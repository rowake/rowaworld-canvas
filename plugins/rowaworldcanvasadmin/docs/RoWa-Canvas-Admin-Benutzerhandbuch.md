# RoWa Canvas Admin – Benutzerhandbuch

Für Wiki-Administratoren und Redaktionen. Redaktionen können die Canvas-Syntax auf Seiten verwenden, für die sie Bearbeitungsrechte haben.

## Template-Konfiguration öffnen

1. Melde dich in DokuWiki mit einem Administratorkonto an.
2. Öffne in der Seitenleiste unter **Benutzer-Werkzeuge** den Eintrag **Admin**. Je nach Layout findest du **Admin** in einem anderen Wiki-Menü.
3. Wähle auf der Seite **Administration** unter **Zusätzliche Plugins** den Eintrag **Template-Konfiguration (rowaworldcanvas)**.
4. Oben auf der Seite beginnt die Reiterleiste mit **Allgemein**. Wenn du bereits weiter unten im Widget-Formular bist, scrolle nach oben.

**Einstellungen fürs Template-Design** führt zum separaten DokuWiki-Farbeditor. **Konfiguration** öffnet den allgemeinen DokuWiki-Konfigurationsmanager. Der Eintrag unter **Zusätzliche Plugins** öffnet RoWa Canvas Admin.

Die folgenden Reiter erläutern, wie sich die Einstellungen auf ein Wiki auswirken. Der [vollständige Einstellungsnachschlag](#vollständiger-einstellungsnachschlag) enthält die Konfigurationsschlüssel mit ihren Bezeichnungen und Standardwerten. Vor einer Änderung an mehreren Bereichen eine Sicherung anlegen. Eine Vorschau zeigt die beabsichtigte Änderung. Gespeicherte Einstellungen anschließend an einer Wiki-Seite und auf den betreffenden Geräten prüfen. Gesperrte Werte werden durch die geschützte DokuWiki-Konfiguration vorgegeben.

## Konfigurationsreiter

| Reiter | Typische Aufgabe |
| --- | --- |
| Allgemein | Dateiverweise und Druckansicht einstellen |
| Inhaltselemente | Grundeinstellungen für Wiki-Identität, Navigation, Artikel und Meldungen bearbeiten |
| Layoutbereiche | Grundgestaltung der gesamten Seite und der sechs einzelnen Bereiche bearbeiten |
| Seitenlayout | Inhaltselemente Layoutbereichen und Fußspalten zuordnen |
| Navigation | Zu den Einstellungen für Navigation und Werkzeuge wechseln |
| Farben | Farbmodi und Farben einzelner Bereiche festlegen |
| Typografie | Standardschrift, Schriftgrößen und eigene Schriften verwalten |
| Designprofile | Gestaltungsstände speichern, prüfen, übernehmen und austauschen |
| Sicherung | Konfiguration sichern, wiederherstellen und austauschen |

## Allgemein

| Einstellungsbereich | Wirkung und Beispiel |
| --- | --- |
| Dateiverweise | Dateiformat und Größe für lesbare lokale Dateien getrennt zuschalten. Aus „Abholschein“ kann „Abholschein (PDF, 20 KB)“ werden. Bei fehlenden oder gesperrten Medien gibt das Template diese Zusatzdaten nicht aus. |
| Druck | Logo, Änderungsdatum und Quell-URL einzeln anzeigen. Für Datum, URL und den eigenen Copyright-Text die Druckposition festlegen. Druckvorschau öffnen und die Einstellungen mit einer mehrseitigen Anleitung überprüfen. |
| Widget-Sichtbarkeit | Veröffentlichung, Seiten- und Namensraumbezug sowie Benutzergruppen berücksichtigen. Ein Bild-Widget für einen internen Bereich prüfen, indem du die Seite sowohl als Mitglied der vorgesehenen Gruppe als auch als Gast öffnest. Die DokuWiki-Medienrechte gelten zusätzlich. |

### Ein Bild-Widget für die Redaktion vorbereiten

1. Ein Bild in den DokuWiki-Medienmanager laden und der Redaktion Leserechte geben.
2. Unter **Allgemein** ein Bild-Widget anlegen. Name, Medienziel, Alternativtext sowie bei Bedarf sichtbare Beschriftung und Quelle ausfüllen.
3. Das Widget veröffentlichen. Die im Editor angezeigte Canvas-Syntax für das Bild an die Redaktion weitergeben.
4. Die geplante Seite mit dem Widget öffnen und prüfen, ob Bild, Beschriftung und Quelle im Bilddialog sichtbar sind.

## Farben

- **Farbmodus.** Standardmodus, zugelassene Modi, persönliche Wahl und sichtbaren Umschalter gesondert einstellen. Falls Besucher wählen dürfen, sowohl den Startwert für einen neuen Browser als auch das Umschalten prüfen.
- **Grundpalette.** Hintergrund, Text, Rahmen, Links und Akzente für die Gesamtgestaltung bestimmen. Für ein ruhiges Farbschema zuerst die Grundpalette einstellen.
- **Farben der Layoutbereiche.** Kopfbereich, Kopfnavigation, Infobereich, Inhaltsbereich, Seitenleiste und Fußbereich haben jeweils eine Palette für Hell und Dunkel. Kopfnavigation und Infobereich übernehmen bei leeren Feldern die bisherige gemeinsame Navigationsfarbe, sofern sie gesetzt ist. Andernfalls gilt die Grundfarbe des Farbmodus.
- **Signal- und Elementfarben.** Bedienelemente, Tabellen, Code, Hinweise und Statusfarben gezielt gestalten. Eine Erfolgsmeldung braucht neben Grün auch einen verständlichen Text. Links und Tastaturfokus auf den gewählten Hintergründen prüfen.

Soweit ein Feld dies anbietet, übernimmt ein leerer Wert oder eine Vererbungsoption den zugehörigen Standard. Eine explizite Bereichsfarbe kann die Grundpalette an dieser Stelle überschreiben.

## Typografie

- **Standardschrift und Ersatzschrift.** Die Standardschrift auf Wiki-Ebene auswählen. Eine Ersatzschrift sorgt dafür, dass Text auch bei fehlender ausgewählter Schrift lesbar bleibt.
- **Eigene Schriften.** Zulässige Schriftdateien über die Schriftverwaltung importieren und Lizenzinformationen hinterlegen. Je nach Schriftfamilie und verfügbaren Dateien zusätzliche Schnitte für Gewicht und Kursivstil zuordnen. Vor dem Löschen prüfen, ob die Schrift in der aktiven Konfiguration oder in Profilen verwendet wird.
- **Kopf- und Überschriftentypografie.** Wiki-Titel, Tagline und Überschriftenebenen gestalten. Beispielsweise die Seitenüberschrift hervorheben und Unterabschnitte abgestuft kleiner setzen.
- **Schrift in Layoutbereichen.** Die Karten folgen der Reihenfolge im Tab **Layoutbereiche**: Kopfbereich, Kopfnavigation, Infobereich, Inhaltsbereich, Seitenleiste und Fußbereich. In der Karte **Infobereich** lässt sich auch die Schrift des Seitenpfads und der zuletzt besuchten Seiten gesondert einstellen.
- **Schrift für Elemente.** Hier lässt sich die Schrift der Menülinks, Links im Artikel, Schaltflächen, Formulare, Tabellen, Listen, Zitate, Codeblöcke, Konsolenausgaben, Hinweise und Beschriftungen einstellen. Die Schriftwerte der Kopfnavigation haben dort Vorrang vor den allgemeinen Schriftwerten der Menülinks.

Als Probe eine Seite mit zwei Überschriftenebenen, Absatz, Tabelle, Formularfeld und Codeblock öffnen. Für Fließtext und Code unterschiedliche Schriftfamilien wählen, wenn dadurch Code und Erläuterung leichter unterscheidbar werden.

## Navigation

| Einstellungsbereich | Wirkung und Beispiel |
| --- | --- |
| Seitenpfad und zuletzt besuchte Seiten | Sichtbarkeit je Geräteklasse in der Zuordnungstabelle des Infobereichs steuern. |
| Platzierung der Suche | Kopfbereich oder Seitenleiste wählen und die Suche pro Geräteklasse ein- oder ausblenden. |
| Werkzeuggruppen | Die Anzeige auf Smartphone, Tablet und Desktop in der Zuordnungstabelle der Seitenleiste ein- oder ausblenden. |

## Inhaltselemente

### Identität des Wikis

- **Wiki-Titel.** Den globalen Namen des Wikis bearbeiten. Die Karte verwendet denselben Wert wie das Feld **Wiki Titel** in der DokuWiki-Konfiguration. Er erscheint unter anderem im Kopfbereich und im Titel des Browser-Tabs.
- **Logo.** Das aktuelle Logo prüfen und als Quelle das DokuWiki-Logo oder ein bereits importiertes Designlogo wählen.
- **Slogan.** Den DokuWiki-Slogan als Text eingeben und speichern. Ein leeres Feld löscht den Slogan. Unter **Seitenlayout** stellst du ein, wo er erscheint.
- **Copyright.** Text, optionalen Link und Jahresangabe einstellen. Das Startjahr gilt bei einem Zeitraum. Unter **Seitenlayout** stellst du ein, wo das Copyright erscheint.

### Navigation und Benutzer

- **Suche.** Suchfeld oder Suchsymbol, Platzhalter und Live-Vorschläge einstellen. Für die DokuWiki-Volltextsuche kannst du den Suchbereich nach Namensraum begrenzen und festlegen, wie Wörter standardmäßig gefunden werden. Bei `0` durchsucht DokuWiki standardmäßig das gesamte Wiki. Position und allgemeine Gerätesichtbarkeit stellst du unter **Seitenlayout → Seitenleiste** ein. Die Sichtbarkeit im Kopfbereich kannst du zusätzlich in dessen Zuordnungstabelle steuern.
- **Seitenpfad und zuletzt besuchte Seiten.** Seitenpfad und Verlauf ein- oder ausblenden. Du kannst die aktuelle Seite anzeigen, die Darstellung kürzen sowie Trennzeichen und Startseiten-Symbol wählen. Die Anzahl der zuletzt besuchten Seiten ist dieselbe Einstellung wie in der DokuWiki-Konfiguration. Der Wert `0` schaltet den Verlauf ab. Position und Gerätesichtbarkeit stellst du unter **Seitenlayout → Infobereich** ein.
- **Übersicht und Seitenbaum.** Beschriftung, Sortierung, Symbole und maximale Namensraumtiefe der Wiki-Übersicht einstellen. Bei Tiefe `0` gibt es keine Begrenzung. Du kannst Seiten und Namensräume ausschließen, leere Zweige ausblenden und den Klappzustand speichern. In der Vorschau kannst du Zweige aufklappen. Die XML-Sitemap für Suchmaschinen wird separat in DokuWiki eingestellt.
- **Navigationsmenüs.** Menüs und Einträge mit Wiki-Seiten oder externen Links anlegen, bearbeiten und ordnen. Ein inaktives Menü erscheint in keinem Bereich. Unter **Seitenlayout** ordnest du Menüs der Kopfnavigation, der Seitenleiste oder dem Fußbereich zu und wählst die sichtbaren Geräteklassen.
- **Webseiten-, Seiten- und Benutzerwerkzeuge.** Die drei DokuWiki-Werkzeuggruppen separat aktivieren, einzelne Aktionen ausblenden und Beschriftung, Symbole und Reihenfolge anpassen. Eigene Werkzeuggruppen kannst du innerhalb des Elements zusammenstellen. DokuWiki entscheidet anhand deiner Rechte und der aktuellen Seite, welche Aktionen verfügbar sind. Die Sichtbarkeit pro Geräteklasse stellst du unter **Seitenlayout → Seitenleiste** ein.
- **Anmeldeanzeige.** Die Anzeige „Angemeldet als …“ im Kopfbereich ein- oder ausblenden. Die Einstellung betrifft den Hinweis mit dem Anmeldenamen. Die Links zum Anmelden und Abmelden gehören zu den Benutzerwerkzeugen.

### Artikel und ergänzende Inhalte

- **Wiki-Artikel.** Typografische Ersetzungen und die maximale Überschriftenebene für die Abschnittsbearbeitung einstellen. Beide Werte entsprechen der DokuWiki-Konfiguration. Der Artikel steht im Inhaltsbereich und wird auf der jeweiligen Wiki-Seite bearbeitet. Breite und Abstände stellst du unter **Layoutbereiche → Inhaltsbereich** ein, Schrift und Überschriften unter **Typografie**.
- **Inhaltsverzeichnis.** Mindestanzahl und Überschriftenebenen direkt bearbeiten. Es sind dieselben globalen Werte wie in der DokuWiki-Konfiguration. Hier stellst du auch das Verhalten ein, darunter Anfangszustand des Overlays, Fixierung beim Scrollen, Hervorhebung des aktuellen Abschnitts und sanftes Scrollen. Die Zuordnung und Gerätesichtbarkeit stellst du unter **Seitenlayout** im Infobereich, im Inhaltsbereich oder in der Seitenleiste ein.
- **Eingebundene Wiki-Seite.** Den Namen der Seite, eine optionale Überschrift, das Symbol und das Aufklappverhalten einstellen. Der Seitenname entspricht dem DokuWiki-Feld **Seitenleiste**. Bei `sidebar` sucht DokuWiki zuerst nach einer lesbaren Seite dieses Namens im aktuellen Namensraum und anschließend in den übergeordneten Namensräumen. Ein leeres Namensfeld schaltet die Einbindung aus. Die vorhandene Einbindung befindet sich in der Seitenleiste.
- **Widget-Bibliothek.** Text, Linkliste, HTML, Bild und Seiteninformationen als wiederverwendbare Widgets pflegen. Das Widget **Seiteninformationen** zeigt die Angaben der geöffneten Wiki-Seite. Welche Angaben erscheinen und wie sie dargestellt werden, stellst du direkt beim jeweiligen Widget ein. Standardvorlagen und eigene Vorlagen findest du in der Bibliothek. Filter für Wiki-Seite, Namensraum oder Benutzergruppe gelten an allen Platzierungen des Widgets. Unter **Seitenlayout** ordnest du Widgets zu und stellst ihre Gerätesichtbarkeit ein.

### Seiteninformationen und Meldungen

- **Seiteninformationen.** Seitenname, Zeitpunkt der letzten Bearbeitung und Bearbeiterangabe einzeln ein- oder ausblenden. Unter **Darstellung im Fußbereich** stellst du Reihenfolge, Trennzeichen, Ausrichtung und Symbole ein.
- **Erfolgs- und Fehlermeldungen.** Hintergrund-, Text-, Rahmen- und Symbolfarben für helle und dunkle Ansicht bearbeiten und in der Vorschau prüfen. Die Karte verwendet dieselben Signalfarben wie der Tab **Farben**. Änderungen wirken auch auf entsprechend gestaltete Hinweise im Wiki-Inhalt. DokuWiki gibt Meldungen weiterhin im Infobereich aus.

## Layoutbereiche

Unter **Layoutbereiche → Seitenleiste → Position der Seitenleiste nach Gerät** wählst du für Smartphone, Tablet und Desktop **Links**, **Rechts** oder **Allgemeine Position übernehmen**. Die Sichtbarkeit der gesamten Fußzeile stellst du unter **Layoutbereiche → Fußbereich** ein. Die bisherigen Gerätevarianten werden beim Öffnen berücksichtigt.

Öffne die Karte des Bereichs, dessen Gestaltung du ändern möchtest.

| Karte | Einstellungen |
| --- | --- |
| Gesamte Seite | Umschaltpunkte für Smartphone, Tablet und Desktop sowie die Gesamtbreite. Eine gerätespezifische Breite kann den globalen Wert übernehmen oder überschreiben. |
| Kopfbereich | Gerätesichtbarkeit, Innen- und Außenabstände. |
| Kopfnavigation | Gerätesichtbarkeit. Die Kopfnavigation steht zwischen Kopf- und Infobereich. |
| Infobereich | Gerätesichtbarkeit, Innen- und Außenabstände. Statusmeldungen erscheinen bei ausgeblendetem Infobereich oberhalb des Inhalts. |
| Inhaltsbereich | Breite, Ausrichtung und Abstände des Inhaltsblocks. Die Geräteschalter gelten für zusätzliche Inhalte. Der Wiki-Artikel bleibt sichtbar. |
| Seitenleiste | Gerätesichtbarkeit, Abstände, Position, Breite, Umschalter und Scrollverhalten. |
| Fußbereich | Gerätesichtbarkeit, Abstände, Spalten und Darstellung der Fußzeile. |

Die Vorschau zeigt die gewählte Geräteklasse. Speichere die bereichsübergreifenden Einstellungen für Breiten, Abstände und Gerätesichtbarkeit über die Schaltfläche unter der Vorschau. Die zusätzlichen Einstellungen der Seitenleiste und des Fußbereichs haben eigene Speicherschaltflächen in der jeweiligen Karte.

### Inhaltsblock nach Gerät ausrichten

Öffne unter **Layoutbereiche → Inhaltsbereich** die Karte **Inhaltsblock nach Gerät ausrichten**. Wähle für Smartphone, Tablet und Desktop **Links**, **Mittig** oder **Rechts**. Die Auswahl verschiebt den gesamten Inhaltsblock mit Überschriften, Text und Bildern. Die Textausrichtung innerhalb des Blocks bleibt gleich.

Der Unterschied ist sichtbar, wenn der Inhaltsblock schmaler als der verfügbare Platz ist. Ist der Block beispielsweise 800 px breit und stehen 1.100 px zur Verfügung, bleiben bei **Mittig** links und rechts je 150 px frei. Bei **Links** liegt der freie Platz rechts, bei **Rechts** links. Füllt der Block die verfügbare Breite aus, sehen alle drei Varianten gleich aus.

### Seitenleiste

- **Position und Geräte.** Seitenleiste ein- oder ausschalten, links oder rechts anordnen und den Modus je Geräteklasse wählen. Ein typischer Aufbau nutzt die ausgeklappte Leiste am Desktop und eine einblendbare Leiste am Smartphone.
- **Breite und Umschalter.** Breiten für ausgeklappte und kompakte Leiste einstellen. Verstellbarkeit, Umschalter, Symbol- oder Textausgabe, Tooltip und Animation nach Bedarf anpassen. Den gespeicherten Zustand einschalten, wenn die gewählte Darstellung beim nächsten Besuch wieder verwendet werden soll.
- **Scrollen und mobiles Overlay.** Festen oder mitlaufenden Bereich wählen und festlegen, wie Suche und Umschalter beim Scrollen behandelt werden. Für die mobile Leiste prüfen, ob sie beim Auswählen eines Links oder beim Tippen außerhalb schließen soll.

Unter **Seitenlayout → Seitenleiste** verwaltest du Inhaltsverzeichnis, Übersicht, eingebundene Wiki-Seite, Werkzeuggruppen, Menüs und Widgets in der Zuordnungstabelle. Mit den Pfeilen änderst du die Reihenfolge der Module. Suche, Logo, Slogan und Copyright erscheinen bei Zuordnung oben. Die Checkboxen steuern die Sichtbarkeit je Gerät. Weiterführende Regeln zur Darstellung und zum Ein- oder Ausblenden der gesamten Seitenleiste findest du unter **Layoutbereiche → Seitenleiste**.

### Fußbereich

Öffne **Layoutbereiche → Fußbereich**. In der Karte **Spalten der Fußzeile** wählst du eine bis fünf Spalten. Für jede definierte Spalte kannst du einen Namen vergeben und ihre Sichtbarkeit pro Geräteklasse einstellen. Auf Smartphones stehen die sichtbaren Spalten untereinander. Beim ersten Speichern übernimmt RoWaWorld den bisherigen Inhalt. Wenn du eine belegte Spalte durch Verkleinern entfernst, wähle vor dem Speichern eine verbleibende Zielspalte.

Unter **Verhalten und Sichtbarkeit** wählst du, ob der Fußbereich aktiv ist, wie er sich beim Scrollen verhält und wann die gesamte Fußzeile nach Gerät, Seite, Namensraum oder Benutzergruppe sichtbar ist. Die Darstellung der Navigationsgruppen und Seiteninformationen stellst du in den jeweiligen Karten unter **Inhaltselemente** ein. Bei einer bestehenden Fußzeile ohne übernommene Spalten bleiben die bisherigen Optionen bis zur Übernahme in einer eigenen Karte erreichbar.

Die Inhalte der Spalten wählst du unter **Seitenlayout → Fußbereich**.

## Seitenlayout

Hier ordnest du Inhalte den sechs Bereichen zu. **Gesamte Seite** steuert die übergreifende Gestaltung unter **Layoutbereiche**.

| Inhalt | Zuordnung |
| --- | --- |
| Logo, Slogan und Copyright | Direkt in der Karte des jeweiligen Layoutbereichs hinzufügen und die Sichtbarkeit pro Geräteklasse einstellen. Ein Inhalt kann gleichzeitig in mehreren Bereichen erscheinen. Im Fußbereich erfolgt die Zuordnung zur jeweiligen Spalte. |
| Navigationsmenüs | Kopfnavigation, Seitenleiste oder Fußbereich. Je Zuordnung die Geräteklassen wählen. |
| Widgets | Kopfbereich, Inhaltsbereich, Seitenleiste oder Fußbereich. Je Zuordnung die Geräteklassen wählen. |
| Suche | Kopfbereich oder Seitenleiste. Die Einstellung findest du in der Karte **Kopfbereich**. |
| Inhaltsverzeichnis | Über dem Artikel, in der Seitenleiste oder als Einblendung. Die Einstellung findest du in der Karte **Inhaltsbereich**. |
| Seitenpfad und zuletzt besuchte Seiten | Unter **Infobereich** die Geräteklassen wählen. |
| Werkzeuggruppen | Unter **Seitenleiste** die Sichtbarkeit pro Geräteklasse einstellen. |

Unter **Seitenlayout → Kopfbereich** bestimmst du mit **Anordnung im Kopfbereich**, wie die Elemente erscheinen. **Horizontal** reiht sie nebeneinander und bricht bei Platzmangel in die nächste Zeile um. **Vertikal** zeigt sie untereinander. **Standard** verwendet die bisherige Darstellung. Speichere die Auswahl mit **Anordnung speichern**.

Mit **Inhaltselement hinzufügen** wählst du ein verfügbares Element aus und ordnest es mit **Hinzufügen** direkt dem Kopfbereich zu. Bestehende, veröffentlichte Widgets stehen dort zur Auswahl. Neue Zuordnungen für Logo, Slogan, Copyright und Widgets gelten zunächst für alle Geräte und lassen sich danach pro Geräteklasse anpassen. Wenn du die Suche hinzufügst, wechselt ihre Position in den Kopfbereich.

Unter **Seitenlayout → Kopfnavigation** verwaltest du Navigationsmenüs, Logo, Slogan und Copyright in derselben Tabellenansicht. Wähle die Anordnung für den Bereich. Mit den Pfeilen änderst du die Reihenfolge, und mit den Checkboxen sowie **Sichtbarkeit speichern** legst du fest, auf welchen Geräten das jeweilige Element angezeigt wird. **Entfernen** löst die Zuordnung zur Kopfnavigation.

Unter **Seitenlayout → Infobereich** kannst du Logo, Slogan und Copyright hinzufügen, anordnen und für einzelne Geräte einblenden. Die Geräteauswahl für Seitenpfad und zuletzt besuchte Seiten findest du ebenfalls in der Tabelle. Ob diese beim Scrollen oben bleiben, stellst du unter **Inhaltselemente → Seitenpfad und zuletzt besuchte Seiten** ein. Erfolgs- und Fehlermeldungen erscheinen bei Bedarf fest oberhalb des Inhalts.

Unter **Seitenlayout → Inhaltsbereich** ordnest du Widgets, Logo, Slogan und Copyright unterhalb des Wiki-Artikels an. Mit Pfeilen änderst du die Reihenfolge. Die Checkboxen steuern die Sichtbarkeit je Gerät. Die Anordnung der Ergänzungen kann horizontal oder vertikal sein. Der Wiki-Artikel bleibt fest platziert. **Übersicht und Seitenbaum** kannst du hinzufügen oder entfernen. Solange die Übersicht zugeordnet ist, öffnet sie sich bei Aufruf im Inhaltsbereich. Das Inhaltsverzeichnis verwaltest du direkt in der Zuordnungstabelle.

Das Inhaltsverzeichnis erscheint bei Zuordnung zum **Infobereich** als Overlay unterhalb des Bereichs und bei Zuordnung zum **Inhaltsbereich** oberhalb des Inhalts. In der **Seitenleiste** lässt es sich über die Reihenfolge der Seitenleistenmodule verschieben. Falls die Seitenleiste für das jeweilige Gerät oder die aktuelle Seite ausgeblendet ist, verwendet das Wiki das Overlay als Ersatz.

Im **Infobereich** und im **Inhaltsbereich** kannst du das Inhaltsverzeichnis über **Inhaltselement hinzufügen** für die bearbeitbaren Geräteklassen zuordnen. Es erscheint im Infobereich als Overlay und im Inhaltsbereich oberhalb des Inhalts. **Entfernen** löst die Zuordnung für die in dieser Zeile aufgeführten Geräteklassen.

Die Tabelle **Zugeordnete Inhaltselemente** zeigt Position, Name und Typ der Inhalte. Mit den Pfeilen änderst du die Reihenfolge. Jede Änderung wird sofort gespeichert und gilt für alle Geräte. Die Sichtbarkeitsregeln der einzelnen Inhalte bleiben wirksam. **Standardreihenfolge wiederherstellen** setzt die Reihenfolge zurück.

Die Karten weisen auf fest positionierte Inhalte wie den Wiki-Artikel hin. Die Sichtbarkeit des gesamten Bereichs hat Vorrang vor den Geräteoptionen seiner Inhalte.

Unter **Seitenlayout → Fußbereich** gibt es eine Karte pro Spalte. Weise Logo, Slogan, Copyright, Seiteninformationen, Menüs und Widgets über **Inhaltselement hinzufügen** direkt einer Spalte zu. Mit den Pfeilen änderst du die Reihenfolge innerhalb der Spalte. Über **Verschieben** wählst du eine andere Spalte, und **Entfernen** löst die Zuordnung. Ein Element erscheint, wenn der Fußbereich, seine Spalte und das Element für das jeweilige Gerät sichtbar sind. Die Live-Vorschau unter den Spaltenkarten zeigt den gespeicherten Fußbereich für drei Gerätebreiten.

## Designprofile

Ein Designprofil hält die Gestaltungswerte des Wikis fest. Öffne **Admin → Template-Konfiguration → Designprofile**. Oben siehst du, welches Profil aktiv ist. Unter **Umfang von Designprofilen** findest du die gespeicherten Gestaltungsbereiche und die referenzierten Schriften und Logos.

### Aktuelles Design speichern oder Profil aktualisieren

Mit **Als neues Profil speichern** öffnest du das Formular für einen neuen Gestaltungsstand. Gib einen Namen und bei Bedarf eine Beschreibung oder die Wiki-Medien-ID eines Vorschaubilds an. Klicke auf **Aktuelles Design speichern**. Das neue Profil erscheint unter **Gespeicherte Designprofile**.

Wenn du nach der Aktivierung eines Profils zum Beispiel Farben oder die Grundschrift änderst, erscheint ein Abweichungshinweis. Mit **Profil aktualisieren** übernimmst du nach Bestätigung das aktuelle Design in das aktive Profil. Name, Beschreibung und Vorschaubild bleiben erhalten. Wähle **Als neues Profil speichern**, wenn du beide Gestaltungsstände behalten möchtest.

### Gespeicherte Profile verwenden

Die Tabelle zeigt **Name**, **Beschreibung** und **Aktionen**. **Live-Vorschau** zeigt die aktuelle und die gespeicherte Gestaltung auf derselben Beispielseite. Geräteklasse und Farbmodus lassen sich umschalten. Über **Aktivieren** öffnest du die Bestätigung **Profil global aktivieren**. RoWa Canvas erstellt vor der Übernahme eine Vorsicherung im Reiter **Sicherung**.

Unter **Weitere Aktionen** findest du **Mit aktuellem Design vergleichen**. Klappe dort einen Gestaltungsbereich auf, um die aktuellen und gespeicherten Werte, geschützte Einstellungen und fehlende Schriften zu prüfen. Für eine Teilübernahme markierst du die gewünschten Gestaltungsbereiche und klickst nach Bestätigung auf **Ausgewählte Bereiche übernehmen**. Unter **Weitere Aktionen** kannst du außerdem Profilangaben ändern, Profile duplizieren und den Löschschutz verwalten.

### Profil aus einer mitgelieferten Vorlage erstellen

Unter **Mitgelieferte Designvorlagen** stehen **Standard** und **Kompakt** mit ihrer Beschreibung in einer Tabelle. Klicke in der gewünschten Zeile auf **Neues Profil aus Vorlage**. Das Dialogfenster enthält den Namen und die Beschreibung der Vorlage. Beide Angaben lassen sich bearbeiten. Das Vorschaubild ist optional. **Speichern** legt das Profil an. Über die Tabelle der gespeicherten Profile kannst du es anschließend aktivieren.

### Erweiterte Funktionen

Hier findest du eigene Designvorlagen sowie Import und Export. Öffne **Ausgewählte Profile exportieren**, markiere die gewünschten Profile und klicke auf **Auswahl als JSON herunterladen**. JSON enthält Gestaltungswerte und Ressourcenreferenzen. Über **ZIP mit Ressourcen** kannst du verfügbare Schriften und Logos mitgeben.

Im Zielwiki öffnest du unter **Erweiterte Funktionen** den Bereich **Designprofile importieren**. Wähle die JSON- oder ZIP-Datei, klicke auf **Datei prüfen** und kontrolliere Namen, Hinweise und bei ZIP-Paketen die Ressourcen. Mit **Profile speichern** fügst du die Profile zur Tabelle hinzu.

## Sicherung

| Einstellung oder Aktion | Wirkung und Beispiel |
| --- | --- |
| Manuelle Sicherung | Einen Namen, bei Bedarf eine Beschreibung und die gewünschten Bereiche wählen. Vor dem Umbau einer Navigation etwa „Vor Menüumbau“ als Referenz anlegen. |
| Automatische Sicherung vor dem Speichern | Vorsicherung bei geänderten Einstellungen in der Template-Konfiguration aktivieren. Für bestimmte Wiederherstellungs-, Profil- und Rücksetzvorgänge sind Vorsicherungen zusätzlich fest vorgesehen. |
| Höchstzahl automatischer Sicherungen | Begrenzen, wie viele löschbare automatische Sicherungen behalten werden. Geschützte, manuelle oder importierte Sicherungen werden von dieser Rotation ausgenommen. |
| Liste und Schutz | Sicherungen suchen, filtern, sortieren und wichtige Stände schützen. So lässt sich etwa eine Sicherung vor der Erstkonfiguration schnell wiederfinden. |
| Export und Import | Eine Sicherung herunterladen oder ein kompatibles Paket importieren. Bei ZIP-Austausch vor dem Anwenden die angezeigten Einstellungen und Ressourcen prüfen. |
| Wiederherstellen | Sicherung auswählen, Unterschiede ansehen und die vorgesehenen Bereiche übernehmen. Nach dem Wiederherstellen eine betroffene Wiki-Seite prüfen. |
| Auf Werkseinstellungen zurücksetzen | In der Vorschau den Umfang kontrollieren, bevor ein Bereich oder die Konfiguration zurückgesetzt wird. |

In Version **1.0.3** kannst du Sicherungen aus **1.0.2** wiederherstellen. Klicke bei einer vorhandenen Sicherung auf **Wiederherstellung prüfen**. Eine exportierte JSON- oder ZIP-Datei kannst du zuerst im Reiter **Sicherung** importieren und anschließend die gewünschten Bereiche zur Wiederherstellung auswählen.

## Beispiel für Administratoren

**Ein Design ausprobieren.** Im Reiter **Sicherung** den aktuellen Stand sichern. Im Reiter **Designprofile** ein Profil aus dem aktuellen Stand anlegen. Anschließend beispielsweise Farben und Typografie verändern, den neuen Stand als zweites Profil speichern und die angebotene Vorschau nutzen. Nach dem Vergleich das gewünschte Profil oder die gewünschten Profilbereiche übernehmen.

## Beispiele für die Redaktion

### Schritte nummerieren

```text
<canvassteps>
<canvasstep>
**Anfrage öffnen**

Die Anfrage in der Übersicht auswählen.
</canvasstep>
<canvasstep>
**Angaben prüfen**

Kontakt und Termin mit dem Auftrag abgleichen.
</canvasstep>
</canvassteps>
```

### Eine Tabelle beschriften

Die Beschriftung direkt vor die Tabelle setzen.

```text
<canvascaption>Übersicht der Abholtermine</canvascaption>
^ Tag ^ Uhrzeit ^
| Montag | 09:00 |
| Mittwoch | 14:00 |
```

### Bilder als Galerie oder Vergleich zeigen

Ein Administrator legt unter **Allgemein** zwei Bild-Widgets an. Dann die tatsächlichen 32-stelligen Widget-IDs in die Syntax einsetzen. Beim Vergleich legt die Reihenfolge fest, welches Bild „Vorher“ und welches „Nachher“ ist. Die Widgets und Medien müssen für das jeweilige Konto sichtbar sein.

```text
{{canvasgallery>aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa,bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb}}

{{canvascompare>aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa,bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb}}
```

### Ein externes Video verlinken

Eine unterstützte YouTube- oder Vimeo-Adresse und einen aussagekräftigen Titel eintragen. Das Wiki zeigt zunächst einen Platzhalter. Beim aktiven Laden des Videos wird eine Verbindung zum externen Anbieter aufgebaut.

```text
<canvasvideo>https://vimeo.com/76979871|Beispielvideo zum Ablauf</canvasvideo>
```

Das Benutzerhandbuch für die Wiki-Oberfläche liegt im Paket RoWa Canvas. [Technisches Handbuch zu RoWa Canvas Admin](RoWa-Canvas-Admin-Technisches-Handbuch.md)

## CSS-Selektoren der Konfiguration

Die Tabelle ordnet die CSS-Ziele den Einstellungen von RoWa Canvas Admin zu. Die Selektoren sind für eigene Anpassungen lesbar zusammengefasst. Je nach Einstellung grenzt RoWa Canvas das Ziel zusätzlich ein, etwa bei der Typografie von Überschriften auf den Seiteninhalt außerhalb von Widgets und Inhaltsverzeichnis.

| Konfigurationsbereich | CSS-Selektor | Angesprochenes Element |
| --- | --- | --- |
| Allgemein | `[data-canvas-page-content] a.mediafile` | Dateiverweise im Seiteninhalt |
| Layoutbereiche / Farben | `#dokuwiki__top` | Gesamte Wiki-Seite |
| Layoutbereiche / Farben | `[data-canvas-layout-color="header"]` | Kopfbereich |
| Layoutbereiche / Farben | `[data-canvas-layout-color="headnav"]` | Kopfnavigation |
| Layoutbereiche / Farben | `[data-canvas-layout-color="info"]` | Infobereich |
| Layoutbereiche / Farben | `[data-canvas-layout-color="navigation"]` | Seitenpfad (wenn nicht fixiert) |
| Layoutbereiche / Farben | `[data-canvas-layout-color="sidebar"]` | Seitenleiste |
| Layoutbereiche / Farben | `[data-canvas-layout-color="content"]` | Inhaltsbereich |
| Layoutbereiche / Farben | `[data-canvas-layout-color="footer"]` | Fußbereich |
| Navigation / Typografie | `#canvas-head-navigation` | Kopfnavigation |
| Navigation / Typografie | `[data-canvas-navigation-menu] ul` | Linklisten der konfigurierten Navigationsmenüs |
| Navigation / Typografie | `#canvas-breadcrumbs .breadcrumb` | Brotkrumennavigation |
| Inhaltselemente / Typografie | `[data-canvas-header-title]` | Wiki-Titel im Kopfbereich |
| Inhaltselemente / Typografie | `[data-canvas-header-tagline]` | Slogan im Kopfbereich |
| Inhaltselemente / Farben | `#qsearch__in` | Suchfeld |
| Inhaltselemente / Seitenlayout | `[data-canvas-widget-id]` | Ausgegebene Widgets in den Layoutbereichen |
| Typografie | `#rowaworld-canvas-sidebar` | Schrift im Seitenleistenbereich |
| Typografie | `#dokuwiki__footer` | Schrift im Fußbereich |
| Farben / Typografie | `[data-canvas-page-content]` | Inhalt einer angezeigten Wiki-Seite |
| Farben / Typografie | `[data-canvas-page-content] :is(h1,h2,h3,h4,h5,h6)` | Überschriften der Ebenen 1 bis 6 |
| Typografie | `[data-canvas-page-content] a:is(.wikilink1,.wikilink2,.urlextern,.interwiki,.mail,.mediafile)` | Interne, externe und weitere Dateiverweise oder Links |
| Farben / Typografie | `[data-canvas-page-content] :is(button,input[type=button],input[type=submit],input[type=reset],a.btn)` | Schaltflächen im Seiteninhalt |
| Farben / Typografie | `[data-canvas-page-content] table.inline th` | Kopfzellen von Wiki-Tabellen |
| Farben / Typografie | `[data-canvas-page-content] table.inline td` | Datenzellen von Wiki-Tabellen |
| Farben / Typografie | `[data-canvas-page-content] :is(ul,ol)` | Unnummerierte und nummerierte Listen |
| Farben | `[data-canvas-page-content] :is(ul,ol) li::marker` | Aufzählungszeichen und Listennummern |
| Farben / Typografie | `[data-canvas-page-content] blockquote` | Zitatblöcke |
| Farben / Typografie | `[data-canvas-page-content] figcaption` | Bildbeschriftungen |
| Farben / Typografie | `[data-canvas-page-content] pre:is(.code,.file):not(.console-output)` | Quellcode- und Dateiblöcke |
| Farben / Typografie | `[data-canvas-page-content] pre.console-output` | Konsolenausgaben |
| Typografie | `[data-canvas-page-content] code:not(pre *)` | Festbreitenschrift im Fließtext |
| Farben / Typografie | `[data-canvas-page-content] :is(.alert,div.plugin_wrap:is(.wrap_info,.wrap_tip,.wrap_important,.wrap_alert,.wrap_question,.wrap_recommendation,.wrap_canvas-success,.wrap_canvas-example,.wrap_canvas-experience,.wrap_canvas-notice))` | Meldungen und unterstützte WRAP-Hinweise |
| Farben | `[data-canvas-page-content] .card` | Karten |
| Farben | `[data-canvas-page-content] :is(.border,.border-top,.border-end,.border-bottom,.border-start):not(.card)` | Elemente mit Rahmenklassen außerhalb der Kartenregel |
| Typografie | `[data-canvas-form-content] form` | Formulare im Inhaltsbereich |
| Farben / Typografie | `[data-canvas-form-content] :is(input,textarea,select)` | Eingabefelder und Auswahllisten. Die Konfiguration unterscheidet nach Feldtyp. |
| Farben | `html[data-bs-theme="light"], html[data-bs-theme="dark"]` | Aktiver heller oder dunkler Farbmodus. Vor einen Zielselektor setzen. |

### Kopierbare CSS-Beispiele

Füge die Beispiele einzeln am Ende von conf/userstyle.css im Testwiki ein und lade die betroffene Seite neu. Wenn eine bestehende Regel dieselbe Eigenschaft mit höherer Priorität setzt, passe diese Regel an.

#### Abstand über Tabellen

Auf einer Wiki-Seite mit Tabelle prüfen, ob der Abstand oberhalb der Tabelle zunimmt.

```css
[data-canvas-page-content] table.inline {
    margin-block-start: 1.5rem;
}
```

#### Festbreitenschrift im Hellmodus

Auf einer Wiki-Seite mit dem Beispiel ''(PDF, 20 KB)'' prüfen, ob die Dateigröße die Farbe des umgebenden Textes übernimmt.

```css
html[data-bs-theme="light"] [data-canvas-page-content] code:not(pre *) {
    color: inherit;
}
```

#### Wiki-Titel hervorheben

Bei eingeblendetem Wiki-Titel prüfen, ob die Buchstaben im Kopfbereich etwas weiter auseinanderstehen.

```css
[data-canvas-header-title] {
    letter-spacing: 0.04em;
}
```

## Vollständiger Einstellungsnachschlag

Die folgenden Tabellen enthalten alle 792 gespeicherten Template-Einstellungen des geprüften Pakets. Der Schlüssel dient der Zuordnung zu einer Sicherung oder DokuWiki-Konfiguration. Der Standardwert gilt für eine frische Konfiguration. „Leer“ bezeichnet einen leeren Paketstandard. Je nach Einstellung kann das eine Vererbung, einen leeren Text oder eine noch nicht gewählte Ressource bedeuten. Ein Gedankenstrich in der letzten Spalte bedeutet, dass der Eintrag keine fest hinterlegte Auswahlliste oder Zahlenbreite in den Metadaten hat. Zusätzliche Regeln und Anzeigeoptionen können sich aus dem jeweiligen Formular ergeben.

Die Tabellen gruppieren die Schlüssel nach ihrem Anwendungsbereich. Einzelne gespeicherte Werte werden von einem gemeinsamen Bedienfeld verwaltet, beispielsweise die Reihenfolge von Widgets oder die Kennung eines aktiven Profils. Mit der Dokumentsuche lässt sich ein bestimmter Schlüssel direkt finden.

### Allgemein – Einstellungen

| Schlüssel | Bedeutung | Paketstandard | Auswahl oder Bereich |
| --- | --- | --- | --- |
| `copyright` | Eigener Copyright-Text für den Druck | Leer | — |
| `file_link_show_format` | Dateiformat bei lokalen Dateiverweisen anzeigen | Aus | Ein / Aus |
| `file_link_show_size` | Dateigröße bei lokalen Dateiverweisen anzeigen | Aus | Ein / Aus |
| `page_info_editor` | Letzter Bearbeiter | Ein | Ein / Aus |
| `page_info_modified` | Letzte Bearbeitung | Ein | Ein / Aus |
| `page_info_name` | Seitenname | Ein | Ein / Aus |
| `print_copyright_position` | Position des Copyright-Hinweises | `header` | `header` / `after` |
| `print_date_position` | Position des Änderungsdatums | `header` | `header` / `after` |
| `print_show_date` | Änderungsdatum im Druck | Ein | Ein / Aus |
| `print_show_logo` | Logo im Druck | Ein | Ein / Aus |
| `print_show_source` | Quell-URL im Druck | Ein | Ein / Aus |
| `print_source_position` | Position der Quell-URL | `header` | `header` / `after` |
| `widget_templates` | Eigene Widget-Vorlagen | Leere Liste | — |
| `widgets` | Zentrale Widget-Instanzen | Leere Liste | — |

### Layout – Einstellungen

| Schlüssel | Bedeutung | Paketstandard | Auswahl oder Bereich |
| --- | --- | --- | --- |
| `media_logo` | Medien-ID des über den Medien-Manager ausgewählten Logos. | Leer | Verwaltet über das zugehörige Bedienfeld |
| `page_areas` | Sichtbarkeit und Inhaltselemente der Seitenbereiche (JSON) | Leer | Verwaltet über das zugehörige Bedienfeld |
| `header_show_signed_in_user` | Anmeldenamen im Kopfbereich anzeigen | Ein | Ein / Aus |
| `content_align_desktop` | Inhaltsbereich auf dem Desktop ausrichten | `center` | Links / Mittig / Rechts |
| `content_align_mobile` | Inhaltsbereich auf Smartphones ausrichten | `center` | Links / Mittig / Rechts |
| `content_align_tablet` | Inhaltsbereich auf Tablets ausrichten | `center` | Links / Mittig / Rechts |
| `content_full_width` | Vollständige verfügbare Inhaltsbreite verwenden | Aus | Ein / Aus |
| `content_margin_x_desktop` | Horizontaler Außenabstand des Inhalts auf dem Desktop (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `content_margin_x_mobile` | Horizontaler Außenabstand des Inhalts auf Smartphones (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `content_margin_x_tablet` | Horizontaler Außenabstand des Inhalts auf Tablets (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `content_margin_y_desktop` | Vertikaler Außenabstand des Inhalts auf dem Desktop (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `content_margin_y_mobile` | Vertikaler Außenabstand des Inhalts auf Smartphones (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `content_margin_y_tablet` | Vertikaler Außenabstand des Inhalts auf Tablets (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `content_max_width` | Maximale Inhaltsbreite (320–2560 px) | `1200` | 320–2560 |
| `content_padding_x_desktop` | Horizontaler Innenabstand des Inhalts auf dem Desktop (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `content_padding_x_mobile` | Horizontaler Innenabstand des Inhalts auf Smartphones (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `content_padding_x_tablet` | Horizontaler Innenabstand des Inhalts auf Tablets (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `content_padding_y_desktop` | Vertikaler Innenabstand des Inhalts auf dem Desktop (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `content_padding_y_mobile` | Vertikaler Innenabstand des Inhalts auf Smartphones (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `content_padding_y_tablet` | Vertikaler Innenabstand des Inhalts auf Tablets (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `content_width_desktop` | Inhaltsbreite auf dem Desktop (inherit, full oder 320–2560 Pixel) | `inherit` | — |
| `content_width_mobile` | Inhaltsbreite auf Smartphones (inherit, full oder 320–2560 Pixel) | `inherit` | — |
| `content_width_tablet` | Inhaltsbreite auf Tablets (inherit, full oder 320–2560 Pixel) | `inherit` | — |
| `design_logo` | Kennung des verwalteten Logos. Wird über die Logoauswahl gesetzt. | Leer | Verwaltet über das zugehörige Bedienfeld |
| `footer_margin_x_desktop` | Horizontaler Außenabstand des Fußbereichs auf dem Desktop (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `footer_margin_x_mobile` | Horizontaler Außenabstand des Fußbereichs auf Smartphones (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `footer_margin_x_tablet` | Horizontaler Außenabstand des Fußbereichs auf Tablets (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `footer_margin_y_desktop` | Vertikaler Außenabstand des Fußbereichs auf dem Desktop (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `footer_margin_y_mobile` | Vertikaler Außenabstand des Fußbereichs auf Smartphones (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `footer_margin_y_tablet` | Vertikaler Außenabstand des Fußbereichs auf Tablets (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `footer_padding_x_desktop` | Horizontaler Innenabstand im Fußbereich auf dem Desktop (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `footer_padding_x_mobile` | Horizontaler Innenabstand im Fußbereich auf Smartphones (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `footer_padding_x_tablet` | Horizontaler Innenabstand im Fußbereich auf Tablets (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `footer_padding_y_desktop` | Vertikaler Innenabstand im Fußbereich auf dem Desktop (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `footer_padding_y_mobile` | Vertikaler Innenabstand im Fußbereich auf Smartphones (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `footer_padding_y_tablet` | Vertikaler Innenabstand im Fußbereich auf Tablets (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `header_margin_x_desktop` | Horizontaler Außenabstand des Kopfbereichs auf dem Desktop (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `header_margin_x_mobile` | Horizontaler Außenabstand des Kopfbereichs auf Smartphones (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `header_margin_x_tablet` | Horizontaler Außenabstand des Kopfbereichs auf Tablets (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `header_margin_y_desktop` | Vertikaler Außenabstand des Kopfbereichs auf dem Desktop (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `header_margin_y_mobile` | Vertikaler Außenabstand des Kopfbereichs auf Smartphones (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `header_margin_y_tablet` | Vertikaler Außenabstand des Kopfbereichs auf Tablets (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `header_padding_x_desktop` | Horizontaler Innenabstand im Kopfbereich auf dem Desktop (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `header_padding_x_mobile` | Horizontaler Innenabstand im Kopfbereich auf Smartphones (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `header_padding_x_tablet` | Horizontaler Innenabstand im Kopfbereich auf Tablets (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `header_padding_y_desktop` | Vertikaler Innenabstand der Kopfzeile auf dem Desktop (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `header_padding_y_mobile` | Vertikaler Innenabstand der Kopfzeile auf Smartphones (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `header_padding_y_tablet` | Vertikaler Innenabstand der Kopfzeile auf Tablets (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `heading_margin_after_h1` | Abstand unterhalb (rem) H1 | Leer | — |
| `heading_margin_after_h2` | Abstand unterhalb (rem) H2 | Leer | — |
| `heading_margin_after_h3` | Abstand unterhalb (rem) H3 | Leer | — |
| `heading_margin_after_h4` | Abstand unterhalb (rem) H4 | Leer | — |
| `heading_margin_after_h5` | Abstand unterhalb (rem) H5 | Leer | — |
| `heading_margin_after_h6` | Abstand unterhalb (rem) H6 | Leer | — |
| `heading_margin_before_h1` | Abstand oberhalb (rem) H1 | Leer | — |
| `heading_margin_before_h2` | Abstand oberhalb (rem) H2 | Leer | — |
| `heading_margin_before_h3` | Abstand oberhalb (rem) H3 | Leer | — |
| `heading_margin_before_h4` | Abstand oberhalb (rem) H4 | Leer | — |
| `heading_margin_before_h5` | Abstand oberhalb (rem) H5 | Leer | — |
| `heading_margin_before_h6` | Abstand oberhalb (rem) H6 | Leer | — |
| `info_margin_x_desktop` | Horizontaler Außenabstand der Infoleiste auf dem Desktop (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `info_margin_x_mobile` | Horizontaler Außenabstand der Infoleiste auf Smartphones (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `info_margin_x_tablet` | Horizontaler Außenabstand der Infoleiste auf Tablets (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `info_margin_y_desktop` | Vertikaler Außenabstand der Infoleiste auf dem Desktop (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `info_margin_y_mobile` | Vertikaler Außenabstand der Infoleiste auf Smartphones (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `info_margin_y_tablet` | Vertikaler Außenabstand der Infoleiste auf Tablets (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `info_padding_x_desktop` | Horizontaler Innenabstand der Infoleiste auf dem Desktop (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `info_padding_x_mobile` | Horizontaler Innenabstand der Infoleiste auf Smartphones (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `info_padding_x_tablet` | Horizontaler Innenabstand der Infoleiste auf Tablets (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `info_padding_y_desktop` | Vertikaler Innenabstand der Infoleiste auf dem Desktop (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `info_padding_y_mobile` | Vertikaler Innenabstand der Infoleiste auf Smartphones (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `info_padding_y_tablet` | Vertikaler Innenabstand der Infoleiste auf Tablets (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `layout_breakpoint_desktop` | Desktop ab dieser Fensterbreite (320–2560 Pixel, größer als der Tablet-Wert) | `992` | — |
| `layout_breakpoint_tablet` | Tablet ab dieser Fensterbreite (320–2560 Pixel, kleiner als der Desktop-Wert) | `768` | — |
| `layout_max_width` | Maximale Gesamtbreite des Layouts (0 oder 320–2560 Pixel) | `0` | — |
| `layout_variant_desktop` | Layoutvarianten (desktop) | `standard` | `standard` / `sidebar-left` / `sidebar-right` / `without-footer` |
| `layout_variant_mobile` | Layoutvarianten (mobile) | `standard` | `standard` / `sidebar-left` / `sidebar-right` / `without-footer` |
| `layout_variant_tablet` | Layoutvarianten (tablet) | `standard` | `standard` / `sidebar-left` / `sidebar-right` / `without-footer` |
| `layout_width_desktop` | Gesamtbreite auf dem Desktop (inherit, full oder 320–2560 Pixel) | `inherit` | — |
| `layout_width_mobile` | Gesamtbreite auf Smartphones (inherit, full oder 320–2560 Pixel) | `inherit` | — |
| `layout_width_tablet` | Gesamtbreite auf Tablets (inherit, full oder 320–2560 Pixel) | `inherit` | — |
| `sidebar_margin_x_desktop` | Horizontaler Außenabstand der Seitenleiste auf dem Desktop (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `sidebar_margin_x_mobile` | Horizontaler Außenabstand der Seitenleiste auf Smartphones (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `sidebar_margin_x_tablet` | Horizontaler Außenabstand der Seitenleiste auf Tablets (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `sidebar_margin_y_desktop` | Vertikaler Außenabstand der Seitenleiste auf dem Desktop (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `sidebar_margin_y_mobile` | Vertikaler Außenabstand der Seitenleiste auf Smartphones (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `sidebar_margin_y_tablet` | Vertikaler Außenabstand der Seitenleiste auf Tablets (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `sidebar_padding_x_desktop` | Horizontaler Innenabstand der Seitenleiste auf dem Desktop (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `sidebar_padding_x_mobile` | Horizontaler Innenabstand der Seitenleiste auf Smartphones (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `sidebar_padding_x_tablet` | Horizontaler Innenabstand der Seitenleiste auf Tablets (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `sidebar_padding_y_desktop` | Vertikaler Innenabstand der Seitenleiste auf dem Desktop (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `sidebar_padding_y_mobile` | Vertikaler Innenabstand der Seitenleiste auf Smartphones (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |
| `sidebar_padding_y_tablet` | Vertikaler Innenabstand der Seitenleiste auf Tablets (inherit oder Bootstrap-Stufe 0–5) | `inherit` | — |

### Farben – Einstellungen

| Schlüssel | Bedeutung | Paketstandard | Auswahl oder Bereich |
| --- | --- | --- | --- |
| `color_palette_library` | Eigene Farbpaletten (JSON) | Leere Liste | Verwaltet über das zugehörige Bedienfeld |
| `color_headnav_light_background` | Hintergrundfarbe (Kopfnavigation, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_headnav_light_text` | Textfarbe (Kopfnavigation, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_headnav_light_border` | Rahmenfarbe (Kopfnavigation, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_headnav_light_link` | Linkfarbe (Kopfnavigation, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_headnav_light_hover` | Hover-Farbe (Kopfnavigation, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_headnav_dark_background` | Hintergrundfarbe (Kopfnavigation, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_headnav_dark_text` | Textfarbe (Kopfnavigation, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_headnav_dark_border` | Rahmenfarbe (Kopfnavigation, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_headnav_dark_link` | Linkfarbe (Kopfnavigation, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_headnav_dark_hover` | Hover-Farbe (Kopfnavigation, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_info_light_background` | Hintergrundfarbe (Infobereich, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_info_light_text` | Textfarbe (Infobereich, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_info_light_border` | Rahmenfarbe (Infobereich, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_info_light_link` | Linkfarbe (Infobereich, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_info_light_hover` | Hover-Farbe (Infobereich, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_info_dark_background` | Hintergrundfarbe (Infobereich, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_info_dark_text` | Textfarbe (Infobereich, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_info_dark_border` | Rahmenfarbe (Infobereich, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_info_dark_link` | Linkfarbe (Infobereich, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_info_dark_hover` | Hover-Farbe (Infobereich, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_base_dark_background` | Hintergrundfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_base_dark_border` | Rahmenfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_base_dark_primary` | Primärfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_base_dark_secondary` | Sekundärfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_base_dark_text` | Textfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_base_light_background` | Hintergrundfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_base_light_border` | Rahmenfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_base_light_primary` | Primärfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_base_light_secondary` | Sekundärfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_base_light_text` | Textfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_content_dark_background` | Hintergrundfarbe (Inhaltsbereich, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_content_dark_border` | Rahmenfarbe (Inhaltsbereich, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_content_dark_hover` | Hover-Farbe (Inhaltsbereich, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_content_dark_link` | Linkfarbe (Inhaltsbereich, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_content_dark_text` | Textfarbe (Inhaltsbereich, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_content_light_background` | Hintergrundfarbe (Inhaltsbereich, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_content_light_border` | Rahmenfarbe (Inhaltsbereich, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_content_light_hover` | Hover-Farbe (Inhaltsbereich, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_content_light_link` | Linkfarbe (Inhaltsbereich, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_content_light_text` | Textfarbe (Inhaltsbereich, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_primary_dark_active_background` | Primäre Schaltflächen (Aktivierung, Hintergrundfarbe, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_primary_dark_active_text` | Primäre Schaltflächen (Aktivierung, Textfarbe, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_primary_dark_focus_background` | Primäre Schaltflächen (Tastaturfokus, Hintergrundfarbe, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_primary_dark_focus_text` | Primäre Schaltflächen (Tastaturfokus, Textfarbe, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_primary_dark_hover_background` | Primäre Schaltflächen (Mauszeiger, Hintergrundfarbe, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_primary_dark_hover_text` | Primäre Schaltflächen (Mauszeiger, Textfarbe, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_primary_dark_normal_background` | Primäre Schaltflächen (Normal, Hintergrundfarbe, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_primary_dark_normal_text` | Primäre Schaltflächen (Normal, Textfarbe, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_primary_light_active_background` | Primäre Schaltflächen (Aktivierung, Hintergrundfarbe, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_primary_light_active_text` | Primäre Schaltflächen (Aktivierung, Textfarbe, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_primary_light_focus_background` | Primäre Schaltflächen (Tastaturfokus, Hintergrundfarbe, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_primary_light_focus_text` | Primäre Schaltflächen (Tastaturfokus, Textfarbe, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_primary_light_hover_background` | Primäre Schaltflächen (Mauszeiger, Hintergrundfarbe, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_primary_light_hover_text` | Primäre Schaltflächen (Mauszeiger, Textfarbe, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_primary_light_normal_background` | Primäre Schaltflächen (Normal, Hintergrundfarbe, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_primary_light_normal_text` | Primäre Schaltflächen (Normal, Textfarbe, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_secondary_dark_active_background` | Sekundäre Schaltflächen (Aktivierung, Hintergrundfarbe, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_secondary_dark_active_text` | Sekundäre Schaltflächen (Aktivierung, Textfarbe, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_secondary_dark_focus_background` | Sekundäre Schaltflächen (Tastaturfokus, Hintergrundfarbe, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_secondary_dark_focus_text` | Sekundäre Schaltflächen (Tastaturfokus, Textfarbe, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_secondary_dark_hover_background` | Sekundäre Schaltflächen (Mauszeiger, Hintergrundfarbe, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_secondary_dark_hover_text` | Sekundäre Schaltflächen (Mauszeiger, Textfarbe, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_secondary_dark_normal_background` | Sekundäre Schaltflächen (Normal, Hintergrundfarbe, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_secondary_dark_normal_text` | Sekundäre Schaltflächen (Normal, Textfarbe, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_secondary_light_active_background` | Sekundäre Schaltflächen (Aktivierung, Hintergrundfarbe, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_secondary_light_active_text` | Sekundäre Schaltflächen (Aktivierung, Textfarbe, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_secondary_light_focus_background` | Sekundäre Schaltflächen (Tastaturfokus, Hintergrundfarbe, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_secondary_light_focus_text` | Sekundäre Schaltflächen (Tastaturfokus, Textfarbe, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_secondary_light_hover_background` | Sekundäre Schaltflächen (Mauszeiger, Hintergrundfarbe, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_secondary_light_hover_text` | Sekundäre Schaltflächen (Mauszeiger, Textfarbe, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_secondary_light_normal_background` | Sekundäre Schaltflächen (Normal, Hintergrundfarbe, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_button_secondary_light_normal_text` | Sekundäre Schaltflächen (Normal, Textfarbe, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_caption_dark_background` | Beschriftungen – Hintergrundfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_caption_dark_text` | Beschriftungen – Textfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_caption_light_background` | Beschriftungen – Hintergrundfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_caption_light_text` | Beschriftungen – Textfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_card_dark_background` | Karten – Hintergrundfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_card_dark_border` | Karten – Rahmenfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_card_dark_text` | Karten – Textfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_card_light_background` | Karten – Hintergrundfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_card_light_border` | Karten – Rahmenfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_card_light_text` | Karten – Textfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_code_dark_background` | Quellcode – Hintergrundfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_code_dark_border` | Quellcode – Rahmenfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_code_dark_text` | Quellcode – Textfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_code_light_background` | Quellcode – Hintergrundfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_code_light_border` | Quellcode – Rahmenfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_code_light_text` | Quellcode – Textfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_console_output_dark_background` | Konsolenausgabe – Hintergrundfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_console_output_dark_border` | Konsolenausgabe – Rahmenfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_console_output_dark_text` | Konsolenausgabe – Textfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_console_output_light_background` | Konsolenausgabe – Hintergrundfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_console_output_light_border` | Konsolenausgabe – Rahmenfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_console_output_light_text` | Konsolenausgabe – Textfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_frame_dark_border` | Rahmen – Rahmenfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_frame_light_border` | Rahmen – Rahmenfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_heading_dark_h1` | Überschrift H1 (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_heading_dark_h2` | Überschrift H2 (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_heading_dark_h3` | Überschrift H3 (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_heading_dark_h4` | Überschrift H4 (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_heading_dark_h5` | Überschrift H5 (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_heading_dark_h6` | Überschrift H6 (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_heading_light_h1` | Überschrift H1 (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_heading_light_h2` | Überschrift H2 (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_heading_light_h3` | Überschrift H3 (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_heading_light_h4` | Überschrift H4 (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_heading_light_h5` | Überschrift H5 (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_heading_light_h6` | Überschrift H6 (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_input_dark_background` | Eingabefelder – Hintergrundfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_input_dark_border` | Eingabefelder – Rahmenfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_input_dark_focus_border` | Eingabefelder – Fokusrahmen (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_input_dark_hover_border` | Eingabefelder – Rahmen bei Mauszeiger (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_input_dark_placeholder` | Eingabefelder – Platzhalterfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_input_dark_text` | Eingabefelder – Textfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_input_light_background` | Eingabefelder – Hintergrundfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_input_light_border` | Eingabefelder – Rahmenfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_input_light_focus_border` | Eingabefelder – Fokusrahmen (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_input_light_hover_border` | Eingabefelder – Rahmen bei Mauszeiger (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_input_light_placeholder` | Eingabefelder – Platzhalterfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_input_light_text` | Eingabefelder – Textfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_links_dark_active` | Inhaltslinks (Aktivierung, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_links_dark_focus` | Inhaltslinks (Tastaturfokus, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_links_dark_hover` | Inhaltslinks (Mauszeiger, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_links_dark_link` | Inhaltslinks (Normal, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_links_light_active` | Inhaltslinks (Aktivierung, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_links_light_focus` | Inhaltslinks (Tastaturfokus, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_links_light_hover` | Inhaltslinks (Mauszeiger, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_links_light_link` | Inhaltslinks (Normal, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_list_dark_marker` | Listen – Farbe der Aufzählungszeichen (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_list_dark_text` | Listen – Textfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_list_light_marker` | Listen – Farbe der Aufzählungszeichen (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_list_light_text` | Listen – Textfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_quote_dark_background` | Zitate – Hintergrundfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_quote_dark_border` | Zitate – Randfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_quote_dark_text` | Zitate – Textfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_quote_light_background` | Zitate – Hintergrundfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_quote_light_border` | Zitate – Randfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_quote_light_text` | Zitate – Textfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_table_dark_border` | Rahmenfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_table_dark_header_background` | Kopfzelle – Hintergrundfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_table_dark_header_text` | Kopfzelle – Textfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_table_dark_highlight_background` | Hervorgehobene Zeile – Hintergrundfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_table_dark_highlight_text` | Hervorgehobene Zeile – Textfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_table_dark_row_background` | Datenzelle – Hintergrundfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_table_dark_row_text` | Datenzelle – Textfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_table_dark_stripe_background` | Wechselnde Zeile – Hintergrundfarbe (Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_table_light_border` | Rahmenfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_table_light_header_background` | Kopfzelle – Hintergrundfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_table_light_header_text` | Kopfzelle – Textfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_table_light_highlight_background` | Hervorgehobene Zeile – Hintergrundfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_table_light_highlight_text` | Hervorgehobene Zeile – Textfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_table_light_row_background` | Datenzelle – Hintergrundfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_table_light_row_text` | Datenzelle – Textfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_element_table_light_stripe_background` | Wechselnde Zeile – Hintergrundfarbe (Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_footer_dark_background` | Hintergrundfarbe (Fußbereich, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_footer_dark_border` | Rahmenfarbe (Fußbereich, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_footer_dark_hover` | Hover-Farbe (Fußbereich, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_footer_dark_link` | Linkfarbe (Fußbereich, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_footer_dark_text` | Textfarbe (Fußbereich, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_footer_light_background` | Hintergrundfarbe (Fußbereich, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_footer_light_border` | Rahmenfarbe (Fußbereich, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_footer_light_hover` | Hover-Farbe (Fußbereich, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_footer_light_link` | Linkfarbe (Fußbereich, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_footer_light_text` | Textfarbe (Fußbereich, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_header_dark_background` | Hintergrundfarbe (Kopfbereich, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_header_dark_border` | Rahmenfarbe (Kopfbereich, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_header_dark_hover` | Hover-Farbe (Kopfbereich, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_header_dark_link` | Linkfarbe (Kopfbereich, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_header_dark_text` | Textfarbe (Kopfbereich, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_header_light_background` | Hintergrundfarbe (Kopfbereich, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_header_light_border` | Rahmenfarbe (Kopfbereich, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_header_light_hover` | Hover-Farbe (Kopfbereich, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_header_light_link` | Linkfarbe (Kopfbereich, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_header_light_text` | Textfarbe (Kopfbereich, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_mode_allow_user` | Persönlichen Farbmodus erlauben | Ein | Ein / Aus |
| `color_mode_default` | Standardfarbmodus des Wikis (light, dark oder auto) | `auto` | `light` / `dark` / `auto` |
| `color_mode_enabled_auto` | Automatischen Farbmodus aktivieren | Ein | Ein / Aus |
| `color_mode_enabled_dark` | Dunklen Farbmodus aktivieren | Ein | Ein / Aus |
| `color_mode_enabled_light` | Hellen Farbmodus aktivieren | Ein | Ein / Aus |
| `color_mode_show_switch` | Farbmodus-Umschalter anzeigen | Ein | Ein / Aus |
| `color_navigation_dark_background` | Hintergrundfarbe (Navigation, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_navigation_dark_border` | Rahmenfarbe (Navigation, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_navigation_dark_hover` | Hover-Farbe (Navigation, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_navigation_dark_link` | Linkfarbe (Navigation, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_navigation_dark_text` | Textfarbe (Navigation, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_navigation_light_background` | Hintergrundfarbe (Navigation, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_navigation_light_border` | Rahmenfarbe (Navigation, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_navigation_light_hover` | Hover-Farbe (Navigation, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_navigation_light_link` | Linkfarbe (Navigation, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_navigation_light_text` | Textfarbe (Navigation, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_sidebar_dark_background` | Hintergrundfarbe (Seitenleiste, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_sidebar_dark_border` | Rahmenfarbe (Seitenleiste, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_sidebar_dark_hover` | Hover-Farbe (Seitenleiste, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_sidebar_dark_link` | Linkfarbe (Seitenleiste, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_sidebar_dark_text` | Textfarbe (Seitenleiste, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_sidebar_light_background` | Hintergrundfarbe (Seitenleiste, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_sidebar_light_border` | Rahmenfarbe (Seitenleiste, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_sidebar_light_hover` | Hover-Farbe (Seitenleiste, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_sidebar_light_link` | Linkfarbe (Seitenleiste, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_sidebar_light_text` | Textfarbe (Seitenleiste, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_danger_dark_background` | Hintergrundfarbe (Fehler, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_danger_dark_border` | Rahmenfarbe (Fehler, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_danger_dark_icon` | Symbolfarbe (Fehler, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_danger_dark_text` | Textfarbe (Fehler, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_danger_light_background` | Hintergrundfarbe (Fehler, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_danger_light_border` | Rahmenfarbe (Fehler, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_danger_light_icon` | Symbolfarbe (Fehler, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_danger_light_text` | Textfarbe (Fehler, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_info_dark_background` | Hintergrundfarbe (Information, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_info_dark_border` | Rahmenfarbe (Information, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_info_dark_icon` | Symbolfarbe (Information, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_info_dark_text` | Textfarbe (Information, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_info_light_background` | Hintergrundfarbe (Information, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_info_light_border` | Rahmenfarbe (Information, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_info_light_icon` | Symbolfarbe (Information, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_info_light_text` | Textfarbe (Information, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_success_dark_background` | Hintergrundfarbe (Erfolg, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_success_dark_border` | Rahmenfarbe (Erfolg, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_success_dark_icon` | Symbolfarbe (Erfolg, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_success_dark_text` | Textfarbe (Erfolg, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_success_light_background` | Hintergrundfarbe (Erfolg, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_success_light_border` | Rahmenfarbe (Erfolg, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_success_light_icon` | Symbolfarbe (Erfolg, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_success_light_text` | Textfarbe (Erfolg, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_warning_dark_background` | Hintergrundfarbe (Warnung, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_warning_dark_border` | Rahmenfarbe (Warnung, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_warning_dark_icon` | Symbolfarbe (Warnung, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_warning_dark_text` | Textfarbe (Warnung, Dunkel, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_warning_light_background` | Hintergrundfarbe (Warnung, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_warning_light_border` | Rahmenfarbe (Warnung, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_warning_light_icon` | Symbolfarbe (Warnung, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |
| `color_signal_warning_light_text` | Textfarbe (Warnung, Hell, #RRGGBB) | Leer | Hexfarbe (#RRGGBB), ggf. leer |

### Typografie – Einstellungen

| Schlüssel | Bedeutung | Paketstandard | Auswahl oder Bereich |
| --- | --- | --- | --- |
| `headnav_font_family` | Schriftfamilie der Kopfnavigation | Leer | — |
| `headnav_font_size` | Schriftgröße der Kopfnavigation (rem) | Leer | — |
| `headnav_font_weight` | Schriftgewicht der Kopfnavigation | Leer | Leer / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `headnav_font_style` | Schriftstil der Kopfnavigation | Leer | Leer / `normal` / `italic` |
| `headnav_font_line_height` | Zeilenhöhe der Kopfnavigation (Faktor) | Leer | — |
| `headnav_font_letter_spacing` | Zeichenabstand der Kopfnavigation (em) | Leer | — |
| `headnav_font_align` | Ausrichtung der Kopfnavigation | Leer | Leer / `start` / `center` / `end` / `justify` |
| `headnav_font_transform` | Schreibweise der Kopfnavigation | Leer | Leer / `none` / `uppercase` / `lowercase` / `capitalize` |
| `info_font_family` | Schriftfamilie des Infobereichs | Leer | — |
| `info_font_size` | Schriftgröße des Infobereichs (rem) | Leer | — |
| `info_font_weight` | Schriftgewicht des Infobereichs | Leer | Leer / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `info_font_style` | Schriftstil des Infobereichs | Leer | Leer / `normal` / `italic` |
| `info_font_line_height` | Zeilenhöhe des Infobereichs (Faktor) | Leer | — |
| `info_font_letter_spacing` | Zeichenabstand des Infobereichs (em) | Leer | — |
| `info_font_align` | Ausrichtung des Infobereichs | Leer | Leer / `start` / `center` / `end` / `justify` |
| `info_font_transform` | Schreibweise des Infobereichs | Leer | Leer / `none` / `uppercase` / `lowercase` / `capitalize` |
| `breadcrumb_font_align` | Ausrichtung des Breadcrumbs | Leer | `` / `start` / `center` / `end` / `justify` |
| `breadcrumb_font_family` | Schriftfamilie des Breadcrumbs | Leer | — |
| `breadcrumb_font_letter_spacing` | Zeichenabstand des Breadcrumbs (em) | Leer | — |
| `breadcrumb_font_line_height` | Zeilenhöhe des Breadcrumbs (Faktor) | Leer | — |
| `breadcrumb_font_size` | Schriftgröße des Breadcrumbs (rem) | Leer | — |
| `breadcrumb_font_style` | Schriftstil des Breadcrumbs | Leer | `` / `normal` / `italic` |
| `breadcrumb_font_transform` | Schreibweise des Breadcrumbs | Leer | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `breadcrumb_font_weight` | Schriftgewicht des Breadcrumbs | Leer | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `button_font_family` | Schaltflächen – Schriftfamilie | Leer | — |
| `button_font_letter_spacing` | Schaltflächen – Zeichenabstand (em) | Leer | — |
| `button_font_line_height` | Schaltflächen – Zeilenhöhe (Faktor) | Leer | — |
| `button_font_size` | Schaltflächen – Schriftgröße (rem) | Leer | — |
| `button_font_style` | Schaltflächen – Schriftstil | Leer | `` / `normal` / `italic` |
| `button_font_transform` | Schaltflächen – Schreibweise | Leer | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `button_font_weight` | Schaltflächen – Schriftgewicht | Leer | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `caption_font_align` | Bildunterschrift · Ausrichtung | Leer | `` / `start` / `center` / `end` / `justify` |
| `caption_font_family` | Bildunterschrift · Schriftfamilie | Leer | — |
| `caption_font_letter_spacing` | Bildunterschrift · Zeichenabstand (em) | Leer | — |
| `caption_font_line_height` | Bildunterschrift · Zeilenhöhe (Faktor) | Leer | — |
| `caption_font_size` | Bildunterschrift · Schriftgröße (rem) | Leer | — |
| `caption_font_style` | Bildunterschrift · Schriftstil | Leer | `` / `normal` / `italic` |
| `caption_font_transform` | Bildunterschrift · Schreibweise | Leer | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `caption_font_weight` | Bildunterschrift · Schriftgewicht | Leer | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `code_font_family` | Code · Schriftfamilie | Leer | — |
| `code_font_letter_spacing` | Code · Zeichenabstand (em) | Leer | — |
| `code_font_line_height` | Code · Zeilenhöhe (Faktor) | Leer | — |
| `code_font_size` | Code · Schriftgröße (rem) | Leer | — |
| `code_font_style` | Code · Schriftstil | Leer | `` / `normal` / `italic` |
| `code_font_weight` | Code · Schriftgewicht | Leer | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `console_font_family` | Konsole · Schriftfamilie | Leer | — |
| `console_font_letter_spacing` | Konsole · Zeichenabstand (em) | Leer | — |
| `console_font_line_height` | Konsole · Zeilenhöhe (Faktor) | Leer | — |
| `console_font_size` | Konsole · Schriftgröße (rem) | Leer | — |
| `console_font_style` | Konsole · Schriftstil | Leer | `` / `normal` / `italic` |
| `console_font_weight` | Konsole · Schriftgewicht | Leer | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `content_font_align` | Inhalt – Textausrichtung | Leer | `` / `start` / `center` / `end` / `justify` |
| `content_font_family` | Inhalt – Schriftfamilie | Leer | — |
| `content_font_letter_spacing` | Inhalt – Zeichenabstand (em) | Leer | — |
| `content_font_line_height` | Inhalt – Zeilenhöhe (Faktor) | Leer | — |
| `content_font_size` | Inhalt – Schriftgröße (rem) | Leer | — |
| `content_font_style` | Inhalt – Schriftstil | Leer | `` / `normal` / `italic` |
| `content_font_transform` | Inhalt – Schreibweise | Leer | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `content_font_weight` | Inhalt – Schriftgewicht | Leer | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `field_font_align` | Eingabefeld · Ausrichtung | Leer | `` / `start` / `center` / `end` / `justify` |
| `field_font_family` | Eingabefeld · Schriftfamilie | Leer | — |
| `field_font_letter_spacing` | Eingabefeld · Zeichenabstand (em) | Leer | — |
| `field_font_line_height` | Eingabefeld · Zeilenhöhe (Faktor) | Leer | — |
| `field_font_size` | Eingabefeld · Schriftgröße (rem) | Leer | — |
| `field_font_style` | Eingabefeld · Schriftstil | Leer | `` / `normal` / `italic` |
| `field_font_weight` | Eingabefeld · Schriftgewicht | Leer | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `font_fallback` | Ausweichschrift | `automatic` | Automatisch / Systemschrift / Serifenlos (Arial) / Serifenschrift (Georgia) / Festbreitenschrift |
| `font_family` | Grundschrift des Templates | `bootstrap` | — |
| `font_letter_spacing` | Zeichenabstand (em) | `0` | — |
| `font_letter_spacing_desktop` | Zeichenabstand · Desktop (em) | Leer | — |
| `font_letter_spacing_mobile` | Zeichenabstand · Smartphone (em) | Leer | — |
| `font_letter_spacing_tablet` | Zeichenabstand · Tablet (em) | Leer | — |
| `font_line_height` | Zeilenhöhe (Faktor) | `1.5` | — |
| `font_line_height_desktop` | Zeilenhöhe Desktop (Faktor) | Leer | — |
| `font_line_height_mobile` | Zeilenhöhe Smartphone (Faktor) | Leer | — |
| `font_line_height_tablet` | Zeilenhöhe Tablet (Faktor) | Leer | — |
| `font_paragraph_spacing` | Absatzabstand (rem) | `1` | — |
| `font_paragraph_spacing_desktop` | Absatzabstand · Desktop (rem) | Leer | — |
| `font_paragraph_spacing_mobile` | Absatzabstand · Smartphone (rem) | Leer | — |
| `font_paragraph_spacing_tablet` | Absatzabstand · Tablet (rem) | Leer | — |
| `font_size` | Grundschriftgröße auf breiten Bildschirmen (rem) | `1` | — |
| `font_size_desktop` | Schriftgröße Desktop (rem) | Leer | — |
| `font_size_mobile` | Schriftgröße Smartphone (rem) | Leer | — |
| `font_size_tablet` | Schriftgröße Tablet (rem) | Leer | — |
| `font_text_align` | Textausrichtung | `start` | Am Zeilenanfang / Zentriert / Am Zeilenende / Blocksatz |
| `font_weight` | Schriftgewicht | `400` | — |
| `font_word_spacing` | Wortabstand (em) | `0` | — |
| `font_word_spacing_desktop` | Wortabstand · Desktop (em) | Leer | — |
| `font_word_spacing_mobile` | Wortabstand · Smartphone (em) | Leer | — |
| `font_word_spacing_tablet` | Wortabstand · Tablet (em) | Leer | — |
| `footer_font_align` | Fußbereich – Textausrichtung | Leer | `` / `start` / `center` / `end` / `justify` |
| `footer_font_family` | Fußbereich – Schriftfamilie | Leer | — |
| `footer_font_letter_spacing` | Fußbereich – Zeichenabstand (em) | Leer | — |
| `footer_font_line_height` | Fußbereich – Zeilenhöhe (Faktor) | Leer | — |
| `footer_font_size` | Fußbereich – Schriftgröße (rem) | Leer | — |
| `footer_font_style` | Fußbereich – Schriftstil | Leer | `` / `normal` / `italic` |
| `footer_font_transform` | Fußbereich – Schreibweise | Leer | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `footer_font_weight` | Fußbereich – Schriftgewicht | Leer | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `form_font_align` | Formular · Ausrichtung | Leer | `` / `start` / `center` / `end` / `justify` |
| `form_font_family` | Formular · Schriftfamilie | Leer | — |
| `form_font_letter_spacing` | Formular · Zeichenabstand (em) | Leer | — |
| `form_font_line_height` | Formular · Zeilenhöhe (Faktor) | Leer | — |
| `form_font_size` | Formular · Schriftgröße (rem) | Leer | — |
| `form_font_style` | Formular · Schriftstil | Leer | `` / `normal` / `italic` |
| `form_font_transform` | Formular · Schreibweise | Leer | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `form_font_weight` | Formular · Schriftgewicht | Leer | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `header_tagline_align` | Ausrichtung des Slogans | Leer | `` / `start` / `center` / `end` / `justify` |
| `header_tagline_family` | Schriftfamilie des Slogans | Leer | — |
| `header_tagline_letter_spacing` | Zeichenabstand des Slogans (em) | Leer | — |
| `header_tagline_line_height` | Zeilenhöhe des Slogans (Faktor) | Leer | — |
| `header_tagline_size` | Slogangröße (rem) | Leer | — |
| `header_tagline_style` | Schriftstil des Slogans | Leer | `` / `normal` / `italic` |
| `header_tagline_transform` | Schreibweise des Slogans | Leer | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `header_tagline_weight` | Schriftgewicht des Slogans | Leer | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `header_title_align` | Ausrichtung des Titels | Leer | `` / `start` / `center` / `end` / `justify` |
| `header_title_family` | Schriftfamilie des Titels | Leer | — |
| `header_title_letter_spacing` | Zeichenabstand des Titels (em) | Leer | — |
| `header_title_line_height` | Zeilenhöhe des Titels (Faktor) | Leer | — |
| `header_title_size` | Titelgröße (rem) | Leer | — |
| `header_title_style` | Schriftstil des Titels | Leer | `` / `normal` / `italic` |
| `header_title_transform` | Schreibweise des Titels | Leer | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `header_title_weight` | Schriftgewicht des Titels | Leer | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `heading_align_h1` | Textausrichtung H1 | Leer | `` / `start` / `center` / `end` / `justify` |
| `heading_align_h2` | Textausrichtung H2 | Leer | `` / `start` / `center` / `end` / `justify` |
| `heading_align_h3` | Textausrichtung H3 | Leer | `` / `start` / `center` / `end` / `justify` |
| `heading_align_h4` | Textausrichtung H4 | Leer | `` / `start` / `center` / `end` / `justify` |
| `heading_align_h5` | Textausrichtung H5 | Leer | `` / `start` / `center` / `end` / `justify` |
| `heading_align_h6` | Textausrichtung H6 | Leer | `` / `start` / `center` / `end` / `justify` |
| `heading_divider_h1` | Untere Trennlinie H1 | Leer | `` / `0` / `1px solid currentColor` |
| `heading_divider_h2` | Untere Trennlinie H2 | Leer | `` / `0` / `1px solid currentColor` |
| `heading_divider_h3` | Untere Trennlinie H3 | Leer | `` / `0` / `1px solid currentColor` |
| `heading_divider_h4` | Untere Trennlinie H4 | Leer | `` / `0` / `1px solid currentColor` |
| `heading_divider_h5` | Untere Trennlinie H5 | Leer | `` / `0` / `1px solid currentColor` |
| `heading_divider_h6` | Untere Trennlinie H6 | Leer | `` / `0` / `1px solid currentColor` |
| `heading_family_h1` | Schriftfamilie H1 | `serif` | — |
| `heading_family_h2` | Schriftfamilie H2 | `serif` | — |
| `heading_family_h3` | Schriftfamilie H3 | `serif` | — |
| `heading_family_h4` | Schriftfamilie H4 | `serif` | — |
| `heading_family_h5` | Schriftfamilie H5 | `serif` | — |
| `heading_family_h6` | Schriftfamilie H6 | `serif` | — |
| `heading_letter_spacing_h1` | Zeichenabstand (em) H1 | Leer | — |
| `heading_letter_spacing_h2` | Zeichenabstand (em) H2 | Leer | — |
| `heading_letter_spacing_h3` | Zeichenabstand (em) H3 | Leer | — |
| `heading_letter_spacing_h4` | Zeichenabstand (em) H4 | Leer | — |
| `heading_letter_spacing_h5` | Zeichenabstand (em) H5 | Leer | — |
| `heading_letter_spacing_h6` | Zeichenabstand (em) H6 | Leer | — |
| `heading_line_height_h1` | Zeilenhöhe (Faktor) H1 | Leer | — |
| `heading_line_height_h2` | Zeilenhöhe (Faktor) H2 | Leer | — |
| `heading_line_height_h3` | Zeilenhöhe (Faktor) H3 | Leer | — |
| `heading_line_height_h4` | Zeilenhöhe (Faktor) H4 | Leer | — |
| `heading_line_height_h5` | Zeilenhöhe (Faktor) H5 | Leer | — |
| `heading_line_height_h6` | Zeilenhöhe (Faktor) H6 | Leer | — |
| `heading_size_h1` | Schriftgröße H1 (rem) | Leer | — |
| `heading_size_h2` | Schriftgröße H2 (rem) | Leer | — |
| `heading_size_h3` | Schriftgröße H3 (rem) | Leer | — |
| `heading_size_h4` | Schriftgröße H4 (rem) | Leer | — |
| `heading_size_h5` | Schriftgröße H5 (rem) | Leer | — |
| `heading_size_h6` | Schriftgröße H6 (rem) | Leer | — |
| `heading_style_h1` | Schriftstil H1 | Leer | `` / `normal` / `italic` |
| `heading_style_h2` | Schriftstil H2 | Leer | `` / `normal` / `italic` |
| `heading_style_h3` | Schriftstil H3 | Leer | `` / `normal` / `italic` |
| `heading_style_h4` | Schriftstil H4 | Leer | `` / `normal` / `italic` |
| `heading_style_h5` | Schriftstil H5 | Leer | `` / `normal` / `italic` |
| `heading_style_h6` | Schriftstil H6 | Leer | `` / `normal` / `italic` |
| `heading_transform_h1` | Texttransformation H1 | Leer | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `heading_transform_h2` | Texttransformation H2 | Leer | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `heading_transform_h3` | Texttransformation H3 | Leer | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `heading_transform_h4` | Texttransformation H4 | Leer | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `heading_transform_h5` | Texttransformation H5 | Leer | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `heading_transform_h6` | Texttransformation H6 | Leer | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `heading_weight_h1` | Schriftgewicht H1 | Leer | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `heading_weight_h2` | Schriftgewicht H2 | Leer | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `heading_weight_h3` | Schriftgewicht H3 | Leer | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `heading_weight_h4` | Schriftgewicht H4 | Leer | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `heading_weight_h5` | Schriftgewicht H5 | Leer | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `heading_weight_h6` | Schriftgewicht H6 | Leer | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `link_font_family` | Inhaltslinks – Schriftfamilie | Leer | — |
| `link_font_letter_spacing` | Inhaltslinks – Zeichenabstand (em) | Leer | — |
| `link_font_line_height` | Inhaltslinks – Zeilenhöhe (Faktor) | Leer | — |
| `link_font_size` | Inhaltslinks – Schriftgröße (rem) | Leer | — |
| `link_font_style` | Inhaltslinks – Schriftstil | Leer | `` / `normal` / `italic` |
| `link_font_transform` | Inhaltslinks – Schreibweise | Leer | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `link_font_weight` | Inhaltslinks – Schriftgewicht | Leer | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `list_font_align` | Liste · Ausrichtung | Leer | `` / `start` / `center` / `end` / `justify` |
| `list_font_family` | Liste · Schriftfamilie | Leer | — |
| `list_font_letter_spacing` | Liste · Zeichenabstand (em) | Leer | — |
| `list_font_line_height` | Liste · Zeilenhöhe (Faktor) | Leer | — |
| `list_font_size` | Liste · Schriftgröße (rem) | Leer | — |
| `list_font_style` | Liste · Schriftstil | Leer | `` / `normal` / `italic` |
| `list_font_transform` | Liste · Schreibweise | Leer | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `list_font_weight` | Liste · Schriftgewicht | Leer | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `navigation_font_align` | Ausrichtung der Menülinks | Leer | `` / `start` / `center` / `end` / `justify` |
| `navigation_font_family` | Schriftfamilie der Menülinks | Leer | — |
| `navigation_font_letter_spacing` | Zeichenabstand der Menülinks (em) | Leer | — |
| `navigation_font_line_height` | Zeilenhöhe der Menülinks (Faktor) | Leer | — |
| `navigation_font_size` | Schriftgröße der Menülinks (rem) | Leer | — |
| `navigation_font_style` | Schriftstil der Menülinks | Leer | `` / `normal` / `italic` |
| `navigation_font_transform` | Schreibweise der Menülinks | Leer | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `navigation_font_weight` | Schriftgewicht der Menülinks | Leer | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `notice_font_align` | Hinweisbox · Ausrichtung | Leer | `` / `start` / `center` / `end` / `justify` |
| `notice_font_family` | Hinweisbox · Schriftfamilie | Leer | — |
| `notice_font_letter_spacing` | Hinweisbox · Zeichenabstand (em) | Leer | — |
| `notice_font_line_height` | Hinweisbox · Zeilenhöhe (Faktor) | Leer | — |
| `notice_font_size` | Hinweisbox · Schriftgröße (rem) | Leer | — |
| `notice_font_style` | Hinweisbox · Schriftstil | Leer | `` / `normal` / `italic` |
| `notice_font_transform` | Hinweisbox · Schreibweise | Leer | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `notice_font_weight` | Hinweisbox · Schriftgewicht | Leer | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `quote_font_align` | Zitat · Ausrichtung | Leer | `` / `start` / `center` / `end` / `justify` |
| `quote_font_family` | Zitat · Schriftfamilie | Leer | — |
| `quote_font_letter_spacing` | Zitat · Zeichenabstand (em) | Leer | — |
| `quote_font_line_height` | Zitat · Zeilenhöhe (Faktor) | Leer | — |
| `quote_font_size` | Zitat · Schriftgröße (rem) | Leer | — |
| `quote_font_style` | Zitat · Schriftstil | Leer | `` / `normal` / `italic` |
| `quote_font_transform` | Zitat · Schreibweise | Leer | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `quote_font_weight` | Zitat · Schriftgewicht | Leer | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `sidebar_font_align` | Seitenleiste – Textausrichtung | Leer | `` / `start` / `center` / `end` / `justify` |
| `sidebar_font_family` | Seitenleiste – Schriftfamilie | Leer | — |
| `sidebar_font_letter_spacing` | Seitenleiste – Zeichenabstand (em) | Leer | — |
| `sidebar_font_line_height` | Seitenleiste – Zeilenhöhe (Faktor) | Leer | — |
| `sidebar_font_size` | Seitenleiste – Schriftgröße (rem) | Leer | — |
| `sidebar_font_style` | Seitenleiste – Schriftstil | Leer | `` / `normal` / `italic` |
| `sidebar_font_transform` | Seitenleiste – Schreibweise | Leer | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `sidebar_font_weight` | Seitenleiste – Schriftgewicht | Leer | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `table_cell_font_align` | Tabellenzelle · Ausrichtung | Leer | `` / `start` / `center` / `end` / `justify` |
| `table_cell_font_family` | Tabellenzelle · Schriftfamilie | Leer | — |
| `table_cell_font_letter_spacing` | Tabellenzelle · Zeichenabstand (em) | Leer | — |
| `table_cell_font_line_height` | Tabellenzelle · Zeilenhöhe (Faktor) | Leer | — |
| `table_cell_font_size` | Tabellenzelle · Schriftgröße (rem) | Leer | — |
| `table_cell_font_style` | Tabellenzelle · Schriftstil | Leer | `` / `normal` / `italic` |
| `table_cell_font_transform` | Tabellenzelle · Schreibweise | Leer | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `table_cell_font_weight` | Tabellenzelle · Schriftgewicht | Leer | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |
| `table_heading_font_align` | Tabellenüberschrift · Ausrichtung | Leer | `` / `start` / `center` / `end` / `justify` |
| `table_heading_font_family` | Tabellenüberschrift · Schriftfamilie | Leer | — |
| `table_heading_font_letter_spacing` | Tabellenüberschrift · Zeichenabstand (em) | Leer | — |
| `table_heading_font_line_height` | Tabellenüberschrift · Zeilenhöhe (Faktor) | Leer | — |
| `table_heading_font_size` | Tabellenüberschrift · Schriftgröße (rem) | Leer | — |
| `table_heading_font_style` | Tabellenüberschrift · Schriftstil | Leer | `` / `normal` / `italic` |
| `table_heading_font_transform` | Tabellenüberschrift · Schreibweise | Leer | `` / `none` / `uppercase` / `lowercase` / `capitalize` |
| `table_heading_font_weight` | Tabellenüberschrift · Schriftgewicht | Leer | `` / `100` / `200` / `300` / `400` / `500` / `600` / `700` / `800` / `900` |

### Navigation – Einstellungen

| Schlüssel | Bedeutung | Paketstandard | Auswahl oder Bereich |
| --- | --- | --- | --- |
| `breadcrumb_compact` | Pfad und Seitenverlauf kompakt darstellen | Aus | Ein / Aus |
| `breadcrumb_history` | DokuWiki-Seitenverlauf anzeigen | Aus | Ein / Aus |
| `breadcrumb_home_display` | Startseite in Pfad und Seitenverlauf darstellen | `text` | Text / Symbol / Symbol und Text |
| `breadcrumb_path` | Hierarchischen Seitenpfad anzeigen | Ein | Ein / Aus |
| `breadcrumb_separator` | Trennzeichen in Pfad und Seitenverlauf | `slash` | Schrägstrich (/) / Winkelzeichen (›) / Punkt (·) |
| `breadcrumb_show_current` | Aktuelle Seite in Pfad und Seitenverlauf anzeigen | Ein | Ein / Aus |
| `breadcrumb_sticky` | Pfad und Seitenverlauf beim Scrollen fixieren | Ein | Ein / Aus |
| `breadcrumb_visible_desktop` | Pfad und Seitenverlauf auf dem Desktop anzeigen | Ein | Ein / Aus |
| `breadcrumb_visible_mobile` | Pfad und Seitenverlauf auf Smartphones anzeigen | Ein | Ein / Aus |
| `breadcrumb_visible_tablet` | Pfad und Seitenverlauf auf Tablets anzeigen | Ein | Ein / Aus |
| `navigation_menus` | Zentral verwaltete Navigationsmenüs | Leere Liste | — |
| `search_display` | Darstellung der Suche | `field` | Suchfeld / Suchsymbol |
| `search_max_suggestions` | Maximale Anzahl Live-Suchvorschläge (1–50) | `8` | 1–50 |
| `search_min_chars` | Mindestanzahl Zeichen für Live-Suchvorschläge (1–20) | `3` | 1–20 |
| `search_placeholder` | Platzhalter im Suchfeld (leer = DokuWiki-Standardtext) | Leer | — |
| `search_position` | Position der Suche | `header` | Kopfbereich / Seitenleiste |
| `search_suggestions` | Live-Suchvorschläge anzeigen | Ein | Ein / Aus |
| `search_visible_desktop` | Suche auf dem Desktop anzeigen | Ein | Ein / Aus |
| `search_visible_mobile` | Suche auf Smartphones anzeigen | Ein | Ein / Aus |
| `search_visible_tablet` | Suche auf Tablets anzeigen | Ein | Ein / Aus |
| `sitemap_excluded_namespaces` | Ausgeschlossene Namensräume der Übersicht (technische Namen, durch Kommas getrennt) | Leer | — |
| `sitemap_excluded_pages` | Ausgeschlossene Seiten der Übersicht (vollständige Seiten-IDs, durch Kommas getrennt) | Leer | — |
| `sitemap_hide_empty` | Namensräume ohne sichtbare Seiten in der Sitemap ausblenden | Aus | Ein / Aus |
| `sitemap_icons` | Ordner- und Seitensymbole in der Sitemap anzeigen | Aus | Ein / Aus |
| `sitemap_labels` | Beschriftung in der Sitemap | `native` | DokuWiki-Standard / Seitentitel / Technische Namen |
| `sitemap_max_depth` | Maximale Namensraumtiefe der Übersicht (0 = unbegrenzt) | `0` | — |
| `sitemap_remember_branches` | Geöffnete Sitemap-Zweige im Browser speichern | Aus | Ein / Aus |
| `sitemap_sort` | Sortierung in der Sitemap | `id` | Nach technischen Namen / Nach Seitentiteln |
| `toc_content_sticky` | Inhaltsverzeichnis oberhalb des Inhalts beim Scrollen fixieren | Aus | Ein / Aus |
| `toc_enabled` | Inhaltsverzeichnis auf Wiki-Seiten anzeigen | Ein | Ein / Aus |
| `toc_highlight_active` | Aktuellen Abschnitt im Inhaltsverzeichnis hervorheben | Ein | Ein / Aus |
| `toc_overlay_state` | Anfangszustand des Inhaltsverzeichnis-Overlays | `closed` | Geschlossen / Geöffnet / Letzten Zustand wiederherstellen |
| `toc_position` | Position des Inhaltsverzeichnisses | `overlay` | Overlay unterhalb des Infobereichs / Oberhalb des Seiteninhalts / Seitenleiste |
| `toc_position_desktop` | Position des Inhaltsverzeichnisses (Desktop) | `inherit` | Allgemeine Position übernehmen / Overlay unterhalb des Infobereichs / Oberhalb des Seiteninhalts / Seitenleiste |
| `toc_position_mobile` | Position des Inhaltsverzeichnisses (Smartphone) | `inherit` | Allgemeine Position übernehmen / Overlay unterhalb des Infobereichs / Oberhalb des Seiteninhalts / Seitenleiste |
| `toc_position_tablet` | Position des Inhaltsverzeichnisses (Tablet) | `inherit` | Allgemeine Position übernehmen / Overlay unterhalb des Infobereichs / Oberhalb des Seiteninhalts / Seitenleiste |
| `toc_smooth_scroll` | Bei Sprüngen aus dem Inhaltsverzeichnis sanft scrollen | Aus | Ein / Aus |
| `toc_visible_desktop` | Inhaltsverzeichnis auf dem Desktop anzeigen | Ein | Ein / Aus |
| `toc_visible_mobile` | Inhaltsverzeichnis auf Smartphones anzeigen | Ein | Ein / Aus |
| `toc_visible_tablet` | Inhaltsverzeichnis auf Tablets anzeigen | Ein | Ein / Aus |
| `tools_custom_groups` | Eigene Werkzeuggruppen (z. B. organisation=Organisation \| pflege=Pflege) | Leer | — |
| `tools_disabled_items` | Einzelne Werkzeuge der Seitenleiste ausblenden (DokuWiki-Typen durch Kommas trennen, z. B. recent, revs) | Leer | — |
| `tools_display` | Darstellung der Werkzeuge in der Seitenleiste | `text` | Text / Symbol / Symbol und Text |
| `tools_group_assignments` | Werkzeuge eigenen Gruppen zuordnen (z. B. recent=organisation \| revs=pflege) | Leer | — |
| `tools_group_labels` | Überschriften der Standard-Werkzeuggruppen (site_tools, page_tools, user_tools) | Leer | — |
| `tools_group_order` | Reihenfolge der Werkzeuggruppen (site_tools, page_tools, user_tools) | Leer | — |
| `tools_item_icons` | Werkzeugsymbole (z. B. recent=document; Auswahl: calendar, folder, document, history, link, arrow, settings) | Leer | — |
| `tools_item_labels` | Eigene Werkzeugbeschriftungen (z. B. recent=Änderungen \| revs=Versionen) | Leer | — |
| `tools_item_order` | Reihenfolge der Werkzeuge innerhalb ihrer Gruppen (DokuWiki-Typen durch Kommas trennen) | Leer | — |
| `tools_page_enabled` | Seiten-Werkzeuge in der Seitenleiste anzeigen | Ein | Ein / Aus |
| `tools_site_enabled` | Webseiten-Werkzeuge in der Seitenleiste anzeigen | Ein | Ein / Aus |
| `tools_user_enabled` | Benutzer-Werkzeuge in der Seitenleiste anzeigen | Ein | Ein / Aus |
| `tools_visible_desktop` | Werkzeuggruppen auf dem Desktop anzeigen | Ein | Ein / Aus |
| `tools_visible_mobile` | Werkzeuggruppen auf Smartphones anzeigen | Ein | Ein / Aus |
| `tools_visible_tablet` | Werkzeuggruppen auf Tablets anzeigen | Ein | Ein / Aus |

### Seitenleiste – Einstellungen

| Schlüssel | Bedeutung | Paketstandard | Auswahl oder Bereich |
| --- | --- | --- | --- |
| `sidebar_allow_resize` | Manuelle Breitenänderung der ausgeklappten Seitenleiste erlauben | Aus | Ein / Aus |
| `sidebar_allow_toggle` | Ein- und Ausklappen der Seitenleiste auf Tablet und Desktop erlauben | Ein | Ein / Aus |
| `sidebar_animation_ms` | Animation zur kompakten Seitenleiste in Millisekunden (0 = aus) | `0` | — |
| `sidebar_assigned_module_collapsible` | Ausklappbarkeit zugewiesener Seitenleistenmodule | `{}` | — |
| `sidebar_assigned_module_devices` | Gerätefilter für zugewiesene Seitenleistenmodule | `{}` | — |
| `sidebar_assigned_module_hide_groups` | Gruppenregeln für zugewiesene Seitenleistenmodule | `{}` | — |
| `sidebar_assigned_module_hide_namespaces` | Namensraumregeln für zugewiesene Seitenleistenmodule | `{}` | — |
| `sidebar_assigned_module_hide_pages` | Seitenregeln für zugewiesene Seitenleistenmodule | `{}` | — |
| `sidebar_assigned_module_icon` | Symbole für zugewiesene Seitenleistenmodule | `{}` | — |
| `sidebar_assigned_module_spacing` | Abstände für zugewiesene Seitenleistenmodule | `{}` | — |
| `sidebar_assigned_module_title` | Überschriften für zugewiesene Seitenleistenmodule | `{}` | — |
| `sidebar_collapsed_display` | Eingeklappte Seitenleiste auf Tablet und Desktop | `compact` | Kompakte Symbolleiste / Vollständig ausgeblendet |
| `sidebar_enabled` | Seitenleiste aktivieren | Ein | Ein / Aus |
| `sidebar_hidden_modules` | Ausgeblendete Seitenleistenmodule (toc, sitemap, wiki_page, tools) | Leer | — |
| `sidebar_hide_groups` | Seitenleiste für diese Benutzergruppen ausblenden (durch Kommas getrennt) | Leer | — |
| `sidebar_hide_namespaces` | Seitenleiste in diesen Namensräumen ausblenden (durch Kommas getrennt) | Leer | — |
| `sidebar_hide_pages` | Seitenleiste auf diesen Seiten ausblenden (Seiten-IDs, durch Kommas getrennt) | Leer | — |
| `sidebar_initial_desktop` | Anfangszustand der Seitenleiste auf dem Desktop | `expanded` | Kompakt / Ausgeklappt |
| `sidebar_initial_tablet` | Anfangszustand der Seitenleiste auf Tablets | `compact` | Kompakt / Ausgeklappt |
| `sidebar_mode_desktop` | Seitenleiste auf dem Desktop | `inherit` | Bisheriges Verhalten übernehmen / Ausgeklappt / Kompakte Symbolleiste / Offcanvas / Vollständig ausgeblendet |
| `sidebar_mode_mobile` | Seitenleiste auf Smartphones | `inherit` | Bisheriges Verhalten übernehmen / Ausgeklappt / Kompakte Symbolleiste / Offcanvas / Vollständig ausgeblendet |
| `sidebar_mode_tablet` | Seitenleiste auf Tablets | `inherit` | Bisheriges Verhalten übernehmen / Ausgeklappt / Kompakte Symbolleiste / Offcanvas / Vollständig ausgeblendet |
| `sidebar_module_collapsible_toc` | Inhaltsverzeichnis ausklappbar | Aus | Ein / Aus |
| `sidebar_module_collapsible_tools` | Werkzeuggruppen ausklappbar | Aus | Ein / Aus |
| `sidebar_module_collapsible_wiki_page` | Eingebundene Wiki-Seite ausklappbar | Aus | Ein / Aus |
| `sidebar_module_dividers` | Seitenleistenmodule mit Trennlinie (toc, sitemap, wiki_page, tools) | Leer | — |
| `sidebar_module_hide_groups_sitemap` | Übersicht – Für Benutzergruppen (durch Kommas getrennt) | Leer | — |
| `sidebar_module_hide_groups_toc` | Inhaltsverzeichnis – Für Benutzergruppen (durch Kommas getrennt) | Leer | — |
| `sidebar_module_hide_groups_tools` | Werkzeuggruppen – Für Benutzergruppen (durch Kommas getrennt) | Leer | — |
| `sidebar_module_hide_groups_wiki_page` | Eingebundene Wiki-Seite – Für Benutzergruppen (durch Kommas getrennt) | Leer | — |
| `sidebar_module_hide_namespaces_sitemap` | Übersicht – In Namensräumen (durch Kommas getrennt) | Leer | — |
| `sidebar_module_hide_namespaces_toc` | Inhaltsverzeichnis – In Namensräumen (durch Kommas getrennt) | Leer | — |
| `sidebar_module_hide_namespaces_tools` | Werkzeuggruppen – In Namensräumen (durch Kommas getrennt) | Leer | — |
| `sidebar_module_hide_namespaces_wiki_page` | Eingebundene Wiki-Seite – In Namensräumen (durch Kommas getrennt) | Leer | — |
| `sidebar_module_hide_pages_sitemap` | Übersicht – Auf Seiten (durch Kommas getrennt) | Leer | — |
| `sidebar_module_hide_pages_toc` | Inhaltsverzeichnis – Auf Seiten (durch Kommas getrennt) | Leer | — |
| `sidebar_module_hide_pages_tools` | Werkzeuggruppen – Auf Seiten (durch Kommas getrennt) | Leer | — |
| `sidebar_module_hide_pages_wiki_page` | Eingebundene Wiki-Seite – Auf Seiten (durch Kommas getrennt) | Leer | — |
| `sidebar_module_icon_sitemap` | Symbol für Übersicht | `default` | `default` / `document` / `tree` / `folder` / `settings` |
| `sidebar_module_icon_toc` | Symbol für Inhaltsverzeichnis | `default` | `default` / `document` / `tree` / `folder` / `settings` |
| `sidebar_module_icon_tools` | Symbol für Werkzeuggruppen | `default` | `default` / `document` / `tree` / `folder` / `settings` |
| `sidebar_module_icon_wiki_page` | Symbol für eingebundene Wiki-Seite | `default` | `default` / `document` / `tree` / `folder` / `settings` |
| `sidebar_module_order` | Reihenfolge der Seitenleistenmodule (toc, sitemap, wiki_page, tools) | Leer | — |
| `sidebar_module_sitemap_visible_desktop` | Übersicht – Auf Desktop | Ein | Ein / Aus |
| `sidebar_module_sitemap_visible_mobile` | Übersicht – Auf Smartphone | Ein | Ein / Aus |
| `sidebar_module_sitemap_visible_tablet` | Übersicht – Auf Tablet | Ein | Ein / Aus |
| `sidebar_module_spacing_sitemap` | Zusätzlicher Abstand vor Übersicht (0 / 0.25 / 0.5 / 1 / 1.5 rem) | `0` | `0` / `1` / `2` / `3` / `4` |
| `sidebar_module_spacing_toc` | Zusätzlicher Abstand vor Inhaltsverzeichnis (0 / 0.25 / 0.5 / 1 / 1.5 rem) | `0` | `0` / `1` / `2` / `3` / `4` |
| `sidebar_module_spacing_tools` | Zusätzlicher Abstand vor Werkzeuggruppen (0 / 0.25 / 0.5 / 1 / 1.5 rem) | `0` | `0` / `1` / `2` / `3` / `4` |
| `sidebar_module_spacing_wiki_page` | Zusätzlicher Abstand vor eingebundene Wiki-Seite (0 / 0.25 / 0.5 / 1 / 1.5 rem) | `0` | `0` / `1` / `2` / `3` / `4` |
| `sidebar_module_title_sitemap` | Überschrift für Übersicht | Leer | — |
| `sidebar_module_title_toc` | Überschrift für Inhaltsverzeichnis | Leer | — |
| `sidebar_module_title_tools` | Überschrift für Werkzeuggruppen | Leer | — |
| `sidebar_module_title_wiki_page` | Überschrift für eingebundene Wiki-Seite | Leer | — |
| `sidebar_module_toc_visible_desktop` | Inhaltsverzeichnis – Auf Desktop | Ein | Ein / Aus |
| `sidebar_module_toc_visible_mobile` | Inhaltsverzeichnis – Auf Smartphone | Ein | Ein / Aus |
| `sidebar_module_toc_visible_tablet` | Inhaltsverzeichnis – Auf Tablet | Ein | Ein / Aus |
| `sidebar_module_tools_visible_desktop` | Werkzeuggruppen – Auf Desktop | Ein | Ein / Aus |
| `sidebar_module_tools_visible_mobile` | Werkzeuggruppen – Auf Smartphone | Ein | Ein / Aus |
| `sidebar_module_tools_visible_tablet` | Werkzeuggruppen – Auf Tablet | Ein | Ein / Aus |
| `sidebar_module_wiki_page_visible_desktop` | Eingebundene Wiki-Seite – Auf Desktop | Ein | Ein / Aus |
| `sidebar_module_wiki_page_visible_mobile` | Eingebundene Wiki-Seite – Auf Smartphone | Ein | Ein / Aus |
| `sidebar_module_wiki_page_visible_tablet` | Eingebundene Wiki-Seite – Auf Tablet | Ein | Ein / Aus |
| `sidebar_offcanvas_close_link` | Offcanvas nach Linkauswahl schließen | Ein | Ein / Aus |
| `sidebar_offcanvas_close_outside` | Offcanvas beim Klick außerhalb schließen | Ein | Ein / Aus |
| `sidebar_offcanvas_effect` | Offcanvas beim Öffnen | `overlay` | Inhalt überlagern / Inhalt verschieben |
| `sidebar_position` | Position der Seitenleiste | `left` | Links / Rechts |
| `sidebar_remember_state` | Persönlichen Seitenleisten-Zustand auf Tablet und Desktop speichern | Ein | Ein / Aus |
| `sidebar_scroll_fit_height` | Fixierte Seitenleiste an die verfügbare Fensterhöhe anpassen | Ein | Ein / Aus |
| `sidebar_scroll_keep_search` | Suchfeld der Seitenleiste beim Scrollen sichtbar halten | Aus | Ein / Aus |
| `sidebar_scroll_keep_toggle` | Seitenleisten-Schaltfläche beim Scrollen sichtbar halten | Ein | Ein / Aus |
| `sidebar_scroll_mode` | Scrollverhalten der Seitenleiste auf Desktop und Tablet | `fixed` | Fixiert mit eigenem Scrollbereich / Mit dem Seiteninhalt scrollen |
| `sidebar_scroll_mode_desktop` | Scrollmodus auf dem Desktop | `inherit` | Gemeinsamen Scrollmodus übernehmen / Fixiert mit eigenem Scrollbereich / Mit dem Seiteninhalt scrollen |
| `sidebar_scroll_mode_tablet` | Scrollmodus auf Tablets | `inherit` | Gemeinsamen Scrollmodus übernehmen / Fixiert mit eigenem Scrollbereich / Mit dem Seiteninhalt scrollen |
| `sidebar_toggle_display` | Darstellung der Seitenleisten-Schaltfläche | `text` | Text / Symbol / Symbol und Text |
| `sidebar_toggle_position` | Position der Seitenleisten-Schaltfläche in der Infoleiste | `default` | Standard / Anfang / Ende |
| `sidebar_toggle_tooltip` | Tooltip an der Seitenleisten-Schaltfläche anzeigen | Aus | Ein / Aus |
| `sidebar_width_collapsed` | Breite der kompakten Seitenleiste (48–160 px) | `48` | 48–160 |
| `sidebar_width_collapsed_max` | Höchstbreite kompakt in Pixeln | `160` | 48–160 |
| `sidebar_width_collapsed_min` | Mindestbreite kompakt in Pixeln | `48` | 48–160 |
| `sidebar_width_expanded` | Breite der ausgeklappten Seitenleiste (180–480 px) | `280` | 180–480 |
| `sidebar_width_expanded_max` | Höchstbreite ausgeklappt in Pixeln | `480` | 180–480 |
| `sidebar_width_expanded_min` | Mindestbreite ausgeklappt in Pixeln | `180` | 180–480 |

### Fußbereich – Einstellungen

| Schlüssel | Bedeutung | Paketstandard | Auswahl oder Bereich |
| --- | --- | --- | --- |
| `footer_columns` | Spaltenkonfiguration der Fußzeile (JSON) | Leer | Verwaltet über das zugehörige Bedienfeld |
| `footer_area_align_desktop` | Bereichsausrichtung (desktop) | `auto` | `auto` / `start` / `center` / `end` |
| `footer_area_align_mobile` | Bereichsausrichtung (mobile) | `auto` | `auto` / `start` / `center` / `end` |
| `footer_area_align_tablet` | Bereichsausrichtung (tablet) | `auto` | `auto` / `start` / `center` / `end` |
| `footer_area_info` | Wiki-Titel und Seiteninformationen | Ein | Ein / Aus |
| `footer_area_info_desktop` | Wiki-Titel und Seiteninformationen (desktop) | `1` | `1` / `0` |
| `footer_area_info_mobile` | Wiki-Titel und Seiteninformationen (mobile) | `1` | `1` / `0` |
| `footer_area_info_tablet` | Wiki-Titel und Seiteninformationen (tablet) | `1` | `1` / `0` |
| `footer_area_navigation` | Fußnavigation | Ein | Ein / Aus |
| `footer_area_navigation_desktop` | Fußnavigation (desktop) | `1` | `1` / `0` |
| `footer_area_navigation_mobile` | Fußnavigation (mobile) | `1` | `1` / `0` |
| `footer_area_navigation_tablet` | Fußnavigation (tablet) | `1` | `1` / `0` |
| `footer_area_order` | Reihenfolge der Bereiche | `info-navigation-widgets` | `info-navigation-widgets` / `info-widgets-navigation` / `navigation-info-widgets` / `navigation-widgets-info` / `widgets-info-navigation` / `widgets-navigation-info` |
| `footer_area_order_desktop` | Bereichsreihenfolge (desktop) | `inherit` | `inherit` / `info-navigation-widgets` / `info-widgets-navigation` / `navigation-info-widgets` / `navigation-widgets-info` / `widgets-info-navigation` / `widgets-navigation-info` |
| `footer_area_order_mobile` | Bereichsreihenfolge (mobile) | `inherit` | `inherit` / `info-navigation-widgets` / `info-widgets-navigation` / `navigation-info-widgets` / `navigation-widgets-info` / `widgets-info-navigation` / `widgets-navigation-info` |
| `footer_area_order_tablet` | Bereichsreihenfolge (tablet) | `inherit` | `inherit` / `info-navigation-widgets` / `info-widgets-navigation` / `navigation-info-widgets` / `navigation-widgets-info` / `widgets-info-navigation` / `widgets-navigation-info` |
| `footer_area_rows_desktop` | Zeilenaufbau (desktop) | `inherit` | `inherit` / `stacked` / `single` / `columns-2` / `columns-3` |
| `footer_area_rows_mobile` | Zeilenaufbau (mobile) | `inherit` | `inherit` / `stacked` / `single` / `columns-2` / `columns-3` |
| `footer_area_rows_tablet` | Zeilenaufbau (tablet) | `inherit` | `inherit` / `stacked` / `single` / `columns-2` / `columns-3` |
| `footer_area_widgets` | Widgets | Ein | Ein / Aus |
| `footer_area_widgets_desktop` | Widgets (desktop) | `1` | `1` / `0` |
| `footer_area_widgets_mobile` | Widgets (mobile) | `1` | `1` / `0` |
| `footer_area_widgets_tablet` | Widgets (tablet) | `1` | `1` / `0` |
| `footer_copyright_enabled` | Copyright im Fußbereich anzeigen | Aus | Ein / Aus |
| `footer_copyright_start_year` | Startjahr | Leer | — |
| `footer_copyright_text` | Copyright-Text | Leer | — |
| `footer_copyright_url` | Copyright-Link (optional, HTTP oder HTTPS) | Leer | — |
| `footer_copyright_year_mode` | Jahresangabe | `none` | `none` / `current` / `range` |
| `footer_enabled` | Fußbereich anzeigen | Ein | Ein / Aus |
| `footer_hide_groups` | Fußbereich für diese Benutzergruppen ausblenden (durch Kommas getrennt) | Leer | — |
| `footer_hide_namespaces` | Fußbereich in diesen Namensräumen ausblenden (durch Kommas getrennt) | Leer | — |
| `footer_hide_pages` | Fußbereich auf diesen Seiten ausblenden (Seiten-IDs, durch Kommas getrennt) | Leer | — |
| `footer_info_align_desktop` | Ausrichtung der Seiteninformationen (desktop) | `start` | `start` / `center` / `end` |
| `footer_info_align_mobile` | Ausrichtung der Seiteninformationen (mobile) | `start` | `start` / `center` / `end` |
| `footer_info_align_tablet` | Ausrichtung der Seiteninformationen (tablet) | `start` | `start` / `center` / `end` |
| `footer_info_layout_desktop` | Anordnung der Seiteninformationen (desktop) | `horizontal` | `horizontal` / `vertical` / `columns` |
| `footer_info_layout_mobile` | Anordnung der Seiteninformationen (mobile) | `horizontal` | `horizontal` / `vertical` / `columns` |
| `footer_info_layout_tablet` | Anordnung der Seiteninformationen (tablet) | `horizontal` | `horizontal` / `vertical` / `columns` |
| `footer_info_mode_desktop` | Anzeige der Seiteninformationen (desktop) | `text` | `text` / `icons` / `both` |
| `footer_info_mode_mobile` | Anzeige der Seiteninformationen (mobile) | `text` | `text` / `icons` / `both` |
| `footer_info_mode_tablet` | Anzeige der Seiteninformationen (tablet) | `text` | `text` / `icons` / `both` |
| `footer_info_order` | Reihenfolge der Seiteninformationen | `name-modified-editor` | `name-modified-editor` / `name-editor-modified` / `modified-name-editor` / `modified-editor-name` / `editor-name-modified` / `editor-modified-name` |
| `footer_info_separator` | Trennzeichen | `dot` | `dot` / `bar` / `dash` / `none` |
| `footer_mode` | Position des Fußbereichs | `sticky` | `sticky` / `normal` |
| `footer_navigation_align_desktop` | Ausrichtung (Desktop) | `start` | `start` / `center` / `end` |
| `footer_navigation_align_mobile` | Ausrichtung (Smartphone) | `start` | `start` / `center` / `end` |
| `footer_navigation_align_tablet` | Ausrichtung (Tablet) | `start` | `start` / `center` / `end` |
| `footer_navigation_collapsible_mobile` | Navigationsgruppen auf Smartphones ausklappbar | Aus | Ein / Aus |
| `footer_navigation_headings` | Gruppenüberschriften anzeigen | Ein | Ein / Aus |
| `footer_navigation_icons` | Link-Symbole anzeigen | Ein | Ein / Aus |
| `footer_navigation_layout_desktop` | Anordnung (Desktop) | `vertical` | `vertical` / `horizontal` / `columns` |
| `footer_navigation_layout_mobile` | Anordnung (Smartphone) | `vertical` | `vertical` / `horizontal` / `columns` |
| `footer_navigation_layout_tablet` | Anordnung (Tablet) | `vertical` | `vertical` / `horizontal` / `columns` |
| `footer_navigation_limit` | Maximale Anzahl von Navigationsgruppen (0 = unbegrenzt) | `0` | — |
| `footer_navigation_order` | Reihenfolge der Navigationsgruppen | Leer | — |
| `footer_notice_align_desktop` | Ausrichtung (desktop) | `start` | `start` / `center` / `end` |
| `footer_notice_align_mobile` | Ausrichtung (mobile) | `start` | `start` / `center` / `end` |
| `footer_notice_align_tablet` | Ausrichtung (tablet) | `start` | `start` / `center` / `end` |
| `footer_notice_layout_desktop` | Zeilenaufbau (desktop) | `stacked` | `stacked` / `inline` |
| `footer_notice_layout_mobile` | Zeilenaufbau (mobile) | `stacked` | `stacked` / `inline` |
| `footer_notice_layout_tablet` | Zeilenaufbau (tablet) | `stacked` | `stacked` / `inline` |
| `footer_notice_order_desktop` | Reihenfolge (desktop) | `copyright-tagline` | `copyright-tagline` / `tagline-copyright` |
| `footer_notice_order_mobile` | Reihenfolge (mobile) | `copyright-tagline` | `copyright-tagline` / `tagline-copyright` |
| `footer_notice_order_tablet` | Reihenfolge (tablet) | `copyright-tagline` | `copyright-tagline` / `tagline-copyright` |
| `footer_rows` | Zeilenaufbau | `stacked` | `stacked` / `single` |
| `footer_tagline_enabled` | Slogan im Fußbereich anzeigen | Aus | Ein / Aus |
| `footer_tagline_url` | Slogan-Link (optional, HTTP oder HTTPS) | Leer | — |
| `footer_visible_desktop` | Fußbereich auf Desktops anzeigen | Ein | Ein / Aus |
| `footer_visible_mobile` | Fußbereich auf Smartphones anzeigen | Ein | Ein / Aus |
| `footer_visible_tablet` | Fußbereich auf Tablets anzeigen | Ein | Ein / Aus |
| `footer_widget_layout` | Widget-Anordnung | `vertical` | `vertical` / `horizontal` / `columns` |
| `footer_widget_order` | Reihenfolge der Fuß-Widgets | Leere Liste | — |

### Designprofile – Einstellungen

| Schlüssel | Bedeutung | Paketstandard | Auswahl oder Bereich |
| --- | --- | --- | --- |
| `active_design_profile` | Kennung des global aktiven Designprofils. Wird bei der Aktivierung gesetzt. | Leer | Verwaltet über das zugehörige Bedienfeld |

### Sicherung – Einstellungen

| Schlüssel | Bedeutung | Paketstandard | Auswahl oder Bereich |
| --- | --- | --- | --- |
| `backup_automatic_limit` | Höchstzahl der löschbaren automatischen Sicherungen. | `10` | Verwaltet über das zugehörige Bedienfeld |
| `backup_before_save` | Automatische Sicherung vor dem Speichern geänderter Einstellungen. | `0` | Verwaltet über das zugehörige Bedienfeld |
