# RoWa Canvas – Benutzerhandbuch

Für Leserinnen, Leser und die Redaktion eines DokuWikis mit aktiviertem RoWa Canvas.

Die Beispiele in Textblöcken sind DokuWiki-Quelltext. Kopiere sie in den Wiki-Editor und ersetze die Beispielseiten, Medien und Widget-IDs durch vorhandene Ziele. DokuWiki-Syntax funktioniert mit dem Template, Canvas-Tags und Galerie-Makros benötigen zusätzlich RoWa Canvas Admin. Beispiele mit `<WRAP>` setzen das WRAP-Plugin voraus.

## Das Wiki benutzen

| Funktion | Praktisches Beispiel |
| --- | --- |
| Wiki-Titel und Logo | Verwende die verlinkte Wiki-Identität im Kopf als Einstieg zur Startseite. Welche Wortmarke, welches Logo oder welche Tagline dabei sichtbar sind, hängt von der Einrichtung ab. |
| Hauptmenüs, Seitenleiste und Fußnavigation | Öffne das Menü „Service“ und darin „Geräteverwaltung“. In einer kompakten Seitenleiste helfen Symbole und ihre Beschriftungen. Auf einem Smartphone öffnest du die Navigation über die Schaltfläche für die Seitenleiste, sofern dieser Modus eingerichtet ist. |
| Suche und Live-Vorschläge | Gib „Geräte“ ein. Wenn Vorschläge eingeschaltet sind, wähle einen Treffer aus. Mit Enter kannst du auch die vollständige Trefferliste öffnen. |
| Sitemap | Klappe in der Sitemap den Zweig „Service“ auf. Öffne von dort „Geräteverwaltung“. Bei aktivierter Speicherung kann derselbe Zweig beim nächsten Besuch wieder offen sein. |
| Brotkrumen und Inhaltsverzeichnis | Folge von einer Anleitung aus einem Link im Brotkrumenpfad zur übergeordneten Seite. Springe im Inhaltsverzeichnis dagegen zu „Rückgabe“ auf der aktuellen Seite. |
| Wiki-, Seiten- und Benutzerwerkzeuge | Rufe je nach Freigabe etwa die Übersicht, die Seitenbearbeitung oder dein Konto auf. In einem Wiki mit ACL sieht ein Gast nur die für ihn zugänglichen Aktionen und Inhalte. |
| Seite bearbeiten | Öffne die Seitenbearbeitung oder die Bearbeitungsschaltfläche eines Abschnitts, wenn sie verfügbar ist. Prüfe die Änderung in der DokuWiki-Vorschau, bevor du speicherst. |
| Seiteninformationen | Lies bei entsprechender Konfiguration im Fußbereich den Seitennamen, das Änderungsdatum oder die letzte Bearbeiterangabe ab. |
| Tastaturbedienung | Nutze beim Aufruf einer Seite den Sprunglink zum Inhalt. Gehe mit Tab durch Links und Schaltflächen. Ein sichtbarer Fokus zeigt, welches Element als Nächstes ausgelöst wird. |
| Hell und Dunkel | Schalte bei sichtbarem Farbumschalter nach Bedarf um. Prüfe etwa eine lange Anleitung bei heller Umgebung im Modus Hell und am Abend im Modus Dunkel. |

## Im Wiki navigieren

Je nach Einrichtung findest du Suche, Menüs und Wiki-Werkzeuge im Kopf, in der Seitenleiste oder im Fußbereich. Auf einem schmalen Bildschirm können Teile der Navigation über eine Schaltfläche geöffnet werden. Welche Bearbeitungswerkzeuge du siehst, richtet sich nach der Seite und deinen DokuWiki-Rechten.

**Beispiel.** Suche nach „Checkliste“. Öffne einen Treffer und orientiere dich über den Brotkrumenpfad und das Inhaltsverzeichnis, sofern sie eingeblendet sind. Öffne anschließend dieselbe Seite auf dem Smartphone und rufe dort die Navigation auf.

## Darstellung auf dem Bildschirm und im Druck

Wenn die Administration den Farbumschalter aktiviert hat, kannst du zwischen den angebotenen Farbmodi wechseln. Bilder und Tabellen passen sich dem verfügbaren Platz an. Für größere Bilder kann je nach Einbindung eine größere Ansicht oder ein Link zum Original angeboten werden.

Für einen Ausdruck die Druckfunktion des Browsers öffnen. Prüfe in der Vorschau Überschriften, Tabellen und Seitenumbrüche. Wenn dein Browser „Als PDF speichern“ anbietet, kannst du die Druckansicht dort als PDF ausgeben.

## Eine Seite mit Inhaltsverzeichnis vorbereiten

Strukturiere längere Wiki-Seiten mit Überschriften. Ob ein Inhaltsverzeichnis angezeigt wird, hängt von den DokuWiki- und Template-Einstellungen sowie von der Gliederung ab.

```text
====== Geräteübergabe ======

Diese Seite beschreibt die Ausgabe eines Geräts.

===== Vorbereitung =====

  * Inventarnummer prüfen
  * Zubehör bereitlegen

===== Übergabe =====

  - Gerät vorführen
  - Empfang dokumentieren

===== Rückgabe =====

Termin und Aufbewahrungsort festhalten.
```

## Ein Bild mit Beschreibung einfügen

Lade eine Datei wie `beispiele:arbeitsplatz.png` im Medienmanager hoch. Der Text hinter dem senkrechten Strich beschreibt den Bildinhalt, damit die Information auch ohne sichtbares Bild verständlich ist.

```text
{{:beispiele:arbeitsplatz.png?nolink|Arbeitsplatz mit Monitor, Dockingstation und Tastatur}}
```

## Eine einfache Tabelle schreiben

Kopfzeilen verwendet DokuWiki für Spaltenüberschriften. Halte Tabellen auf schmalen Bildschirmen lesbar, indem du kurze Spaltenüberschriften wählst und lange Erläuterungen unter die Tabelle setzt.

```text
^ Aufgabe ^ Zuständig ^ Status ^
| Zubehör prüfen | Technik | Erledigt |
| Termin bestätigen | Service | Offen |
```

Breite Tabellen erhalten bei Bedarf einen eigenen horizontalen Scrollbereich. Beispiel für eine Tabelle, die Besucher nach Datum sortieren und nach Namen filtern können. Dazu sind WRAP und für die optionale Beschriftung RoWa Canvas Admin erforderlich.

```text
<WRAP canvas-table-sort canvas-table-filter>
<canvascaption>Ausgabe von Leihgeräten</canvascaption>
^ Gerät ^ Bestand ^ Datum ^
| Notebook | 2 | 2026-01-07 |
| Headset | 10 | 2026-01-09 |
</WRAP>
```

Klicke auf „Datum“, um die Reihenfolge zu ändern, und tippe „Headset“ in das Suchfeld. Für die Sortierung eignet sich eine einzelne Kopfzeile mit gleich vielen Zellen je Zeile. Der Filter gilt für die aktuelle Browseransicht. Im Druck werden auch ausgefilterte Zeilen ausgegeben.

## Texte, Hinweise und Anleitungen gliedern

Nutze Absätze und sprechende Überschriften für die Struktur. Fett eignet sich für eine wichtige Handlung, Inline-Code für kurze Dateinamen oder Parameter.

```text
**Wichtig:** Vor der Übergabe die Inventarnummer prüfen.

Die Checkliste steht in ''checkliste.txt''.

> „Rückgabe bis Freitag“ ist auf dem Übergabebeleg vermerkt.

----

<WRAP tip>
**Tipp**

Prüfe Zubehör und Gerät gemeinsam am Ausgabeschalter.
</WRAP>

<WRAP canvas-success>
**Erledigt**

Gerät und Zubehör wurden vollständig erfasst.
</WRAP>
```

Verwende `info` für Hintergrundwissen, `tip` für eine Empfehlung, `important` für einen wichtigen Hinweis und `alert` für eine Warnung oder einen Fehler. `canvas-example`, `canvas-experience` und `canvas-notice` eignen sich für Beispiele, persönliche Erfahrungen und eigene Hinweistypen. Eine sichtbare Überschrift macht die Art eines Hinweises auch ohne Farbe eindeutig.

Kurze Anleitungen lassen sich als native nummerierte Liste schreiben. Für aufwendigere Schritte mit Absätzen und Bildern verwenden Redaktionen Canvas-Schrittlisten.

```text
<canvassteps>
<canvasstep>
**Gerät identifizieren**

Inventarnummer am Gehäuse suchen.
</canvasstep>
<canvasstep>
**Ausgabe dokumentieren**

Nummer und Datum auf dem Übergabebeleg festhalten.
</canvasstep>
</canvassteps>
```

## Seitenübersichten und wiederverwendbare Inhalte

Verlinkte Themenblöcke lassen sich als kurze Wiki-Übersicht anlegen. Ein sprechender Linktext hilft auch dann, wenn Bilder ausgeblendet sind.

```text
====== Service-Übersicht ======

===== Geräte =====

[[service:geraete:uebersicht|Geräteverwaltung öffnen]]

Ausgabe, Rückgabe und Zubehör.

===== Hilfe =====

[[service:hilfe|Hilfe zur Geräteausgabe]]
```

Wenn das Include-Plugin installiert ist, kann eine häufig verwendete Wiki-Seite per `{{page>service:kontakt}}` eingebunden werden. Für Inhalte, die im Kopf, in der Seitenleiste oder im Fuß erscheinen sollen, kann die Administration außerdem Widgets einsetzen. Beispiel ist ein wiederverwendbarer Servicekontakt oder eine Linkliste zu häufig genutzten Formularen.

## Bilder, Galerie und Vorher-Nachher-Vergleich

Bei normalen Wiki-Bildern legst du mit der DokuWiki-Mediensyntax Ziel, Größe und Alternativtext fest. Ein Bild-Widget kann zusätzlich einen sichtbaren Titel, eine Beschriftung und eine Quellenangabe tragen.

```text
{{:beispiele:arbeitsplatz.png?400|Arbeitsplatz mit Monitor und Dockingstation}}
```

Für eine vergrößerbare Einzelansicht, Galerie oder Gegenüberstellung zuerst veröffentlichte Bild-Widgets einrichten lassen. Der Widget-Editor zeigt die Syntax für das jeweilige Bild. Die Kennungen in diesen Beispielen dienen als Platzhalter.

```text
{{canvasgallery>aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa}}
{{canvasgallery>aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa,bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb}}
{{canvascompare>aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa,bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb}}
```

Öffne in der Galerie ein Bild. Im Bilddialog kannst du mit den Schaltflächen oder Pfeiltasten weiterblättern. Escape schließt den Dialog und führt zum Bildlink zurück. Der Vergleich bezeichnet das erste Bild als **Vorher** und das zweite als **Nachher**. Sichtbarkeit und Medienrechte können einzelne Bilder ausblenden.

## Links, Dateiverweise und Medien

```text
[[service:kontakt|Serviceteam kontaktieren]]
[[https://example.org/handbuch|Externes Handbuch]]
{{:beispiele:abholschein.pdf|Abholschein herunterladen}}

{{:beispiele:geraet-erstellen.mp4|Video zur Einrichtung}}
{{:beispiele:kurzhinweis.mp3|Kurzhinweis als Audio}}
```

Interne Links führen zu Wiki-Seiten. Fehlende Seiten werden gestrichelt unterstrichen. Externe HTTP- und HTTPS-Links tragen ein Symbol. Das Öffnungsziel hängt bei Wiki-Links auch von der DokuWiki-Konfiguration ab. Für lesbare lokale Dateien kann die Administration Dateiformat und Größe anzeigen lassen, etwa „Abholschein herunterladen (PDF, 20 KB)“.

Lokale Audio- und Videodateien werden abhängig von Medienformat und Browser mit einem Wiedergabeelement dargestellt. Ergänze für wichtige Audioinhalte eine Textfassung. Bei einem externen Video zeigt Canvas zunächst einen Platzhalter. Erst wenn der Besucher den Inhalt lädt, wird der externe Anbieter kontaktiert.

```text
<canvasvideo>https://vimeo.com/76979871|Beispielvideo zur Bedienung</canvasvideo>
```

In der regulären Wiki-Ansicht bietet Canvas diese Ladebestätigung auch für externe Bilder sowie entsprechend eingebundene externe Audio- und Videodateien an. Beispiel für ein Bild von einem anderen Server:

```text
{{https://example.org/bilder/arbeitsplatz.png?nolink|Arbeitsplatz beim externen Anbieter}}
```

Ersetze die Beispieladresse durch die tatsächliche Mediendatei. Im Platzhalter lässt sich der Anbieter prüfen und der Abruf bei Bedarf abbrechen.

## Quellcode, Konsolenbefehl und Download

DokuWiki unterstützt Sprachangaben für Syntaxhervorhebung. Mit einem Dateinamen im `<file>`-Tag erscheint ein Downloadlink. Zeilennummern können gezielt pro Block eingeschaltet werden.

```text
<file php beispiel.php [enable_line_numbers=true start_line_numbers_at=7]>
echo "Test erfolgreich";
</file>

<WRAP canvas-console-command>
<code bash>
echo "Test erfolgreich"
</code>
</WRAP>

<WRAP canvas-console-output>
<code>
Test erfolgreich
</code>
</WRAP>
```

Der Sprachname kann oberhalb eines Codeblocks erscheinen. Der native Kopierknopf ist abhängig vom Browser und vom sicheren Kontext. Lange Zeilen lassen sich im Block horizontal verschieben. Befehl und Ausgabe bleiben getrennt, sodass Leser den ausführbaren Teil leicht erkennen.

## Ausdruck und HTML-Ausgabe prüfen

Öffne eine Anleitung mit nummerierten Schritten, einem Bild und einer Tabelle. Vergleiche die Browseransicht mit der Druckvorschau. Abhängig von der Konfiguration können im Ausdruck Logo, Änderungsdatum, Quell-URL und Copyright-Hinweis stehen. Die Platzierung kann konfiguriert werden. Wenn DokuWiki seinen HTML-Export anbietet, enthält dieser die Wiki-Inhalte mit den für den Export unterstützten Elementen. Interaktive Bedienungen wie Tabellenfilter und Bilddialog gehören zur Browseransicht.

## Vor der Veröffentlichung einer Wiki-Seite

Prüfe die Seite bei schmaler und breiter Ansicht, mit Tastatur und in den angebotenen Farbmodi. Kontrolliere Links, Bildbeschreibungen, Quellenangaben und die Vorschau. Bei geschützten Inhalten kontrolliere die Anzeige mit einem berechtigten Konto und den Zugriff als Gast.

Canvas-Schrittlisten, Tabellenbeschriftungen, Galerien und weitere Elemente setzen das Admin-Plugin voraus. Weitere Beispiele stehen im Benutzerhandbuch im Paket RoWa Canvas Admin.
