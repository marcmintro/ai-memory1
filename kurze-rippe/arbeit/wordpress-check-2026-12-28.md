# WordPress-Check kurze-rippe.de (28.12.2026)

Geprüft von Claude im WordPress-Admin (Marcs Login, nur gelesen, nichts
geändert) und von außen über alle 76 Adressen der Sitemap.

## Technik und Wartung

| Thema | Befund | Dringlichkeit |
|---|---|---|
| WordPress | 6.8.13 installiert, 7.2 verfügbar. Automatisch kommen nur Sicherheitsupdates. | mittel |
| Plugins | 15 aktiv, **10 mit offenem Update**: ACF, Autoptimize, Black Studio TinyMCE, Click to Chat, Complianz, Media File Renamer, Shortcodes Ultimate, Team, Ultimate FAQ, UpdraftPlus. | hoch (Sicherheit) |
| Datensicherung | UpdraftPlus installiert, aber **keine geplante Sicherung** und kein externer Speicher eingerichtet. | hoch, vor allem vor dem Umbau |
| Theme | „Fit Coach“ (Kauf-Theme, Classic Editor). Twenty Twenty-Five liegt ungenutzt daneben (Update 1.3 → 1.5). | mit Umbau |
| Server | 1blu-Webhosting, Apache, PHP 8.3. HTTPS und Weiterleitung auf www funktionieren. | ok |
| Benutzer | Zwei Administratoren: Marc, rolf. | Prüfen, ob rolf noch aktiv sein soll |
| Altlasten | Plugins wie Black Studio TinyMCE, Advanced Excerpt, Shortcodes Ultimate werden mit einem neuen Theme vermutlich überflüssig. | mit Umbau |

## SEO

| Thema | Befund |
|---|---|
| Seitentitel | Überall „Seitenname - Boxen in Köln - Kurze Rippe der Boxclub für Amateure, Profis, Frauen“. Viel zu lang (wird in Google abgeschnitten) und verspricht „Frauenboxen“, das es nicht gibt. |
| Beschreibungen | Nur die Startseite hat eine eigene Beschreibung (mit Emoji und Telefonnummer). Alle anderen Seiten nutzen die automatische von Yoast. |
| Überschriften | Startseite hat **5 H1** (die Kurs-Kacheln), aber keine Hauptüberschrift mit „Boxen in Köln“. Trainerseiten haben gar keine H1, Kursplan-Tage und FAQ-Übersichten bis zu 13. |
| Dünne Seiten im Index | Rund **50 der 76 Sitemap-Adressen** sind Einzelseiten von Plugins: 25 Kursplan-Termine (`/timetable/event/boxtraining-alle-level-7/` usw.), 7 Wochentage, 13 einzelne FAQ-Antworten, 4 Slider-Folien. Fast ohne Inhalt, verwässern die Seite. Sollten auf noindex und aus der Sitemap. |
| Bilder | Startseite: 10 von 12 Bildern ohne Alt-Text, Kursplan-Tage ähnlich. Ein PNG auf der Startseite wiegt **2,1 MB**, Trainerfotos 370–580 KB. |
| Strukturierte Daten | Nur „WebPage/WebSite“. **Kein LocalBusiness/SportsActivityLocation** mit Adressen, Öffnungszeiten, Telefon für die zwei Standorte. Für „Boxen Köln“ ein wichtiger Hebel. |
| Lokale Suche | Zwei Standorte, aber keine eigenen Standortseiten. Empfehlung: je eine Seite „Boxen Köln Innenstadt (Weyerstr.)“ und „Boxen Köln Nord (Maybachstr.)“ und beide Google-Unternehmensprofile darauf verlinken. |
| Adressen | Slugs wie `/trainer-2/`, `/kursplan-2/`, `/projekte/` (für Gym-Miete), `/boxen/` (für Probetraining). Beim Umbau sprechend machen und alte Adressen per 301 umleiten. |
| Doppelte Inhalte | „Kursplan“ (`/kursplan-2/`) neben „Kursplan Weyerstr. 57“ und „Kursplan Maybachstr. 171“. |
| Veraltetes | „Newsletter“-Seite zuletzt 2024 geändert, Startseite 08/2025. |

## Inhalte (bekannt aus der Analyse vom 11.11., weiter offen)

- Startseite zu dünn, kein Hero-Bild, kein klarer Aufruf „Probetraining“.
- Widersprüche Kinderalter (6–12 vs. 7–12), „ab 16.09“, Footer „© 2020“.
- Tippfehler: „Trainigszeiten“, „unersätzlich“, „registiere“, „imWinter“.
- Fatih ohne Text/Foto, Lukas fehlt.
- Medien-Referenzen versteckt unter „Miete unser Gym“.
- Zweiter Standort heißt laut GF „Kurze Rippe Boxclub city-nord“, nicht mehr Worthoff Boxing.

## Schnelle Verbesserungen (ohne Umbau, je wenige Minuten)

1. Vollsicherung mit UpdraftPlus, dann Plugins aktualisieren.
2. Yoast: Titel-Schema kürzen auf „%%title%% | Kurze Rippe Boxclub Köln“,
   „Frauen“ raus.
3. Yoast: Inhaltstypen Timetable-Events/-Spalten, FAQ-Einzelseiten und Slider
   auf noindex und aus der Sitemap.
4. Eigene Beschreibungen für Startseite, Probetraining, Mitgliedschaft,
   Kurspläne, Trainerteam, Gym-Miete.
5. Alt-Texte für die Startseitenbilder, 2-MB-PNG verkleinern.
6. Tippfehler und veraltete Angaben korrigieren.

## Umbau

Grundlage: Website-Entwurf v1.3, blaue Variante (`arbeit/website-entwurf/blau.html`),
von Marc am 16.11. als Basis bestätigt. Neue Tarife ab 01.01. erst, wenn beschlossen.

## Umgesetzt am 28.12.2026 (Freigabe Marc: „ja“)

- Vollsicherung mit UpdraftPlus (Dateien + Datenbank, 14:15, als „manuell behalten“ markiert). Liegt nur auf dem 1blu-Server, kein externer Speicher.
- 10 Plugins aktualisiert, alle erfolgreich. Startseite, Kursplan, Trainer, FAQ, Mitgliedschaft laden danach normal.
- Website-Titel „Boxen in Köln - Kurze Rippe der Boxclub für Amateure, Profis, Frauen“ → „Kurze Rippe Boxclub Köln“, Untertitel „Boxclub Köln Fitnessboxen Frauenboxen“ → „Boxen in Köln für alle Level“. Seitentitel jetzt z. B. „Probetraining - Kurze Rippe Boxclub Köln“.
- Startseite: Titel „Boxen in Köln - Kurze Rippe Boxclub – gratis Probetraining“ + neue Beschreibung.
- Eigene Beschreibungen für Probetraining, Mitgliedschaft, beide Kurspläne, Trainerteam, Gym-Miete, Kontakt, FAQ (ohne Preise, wegen möglicher neuer Tarife ab 01.01.).
- Yoast: Veranstaltungen, Spalten, FAQ-Einzelseiten, Slider und deren Archive/Kategorien auf noindex, aus der Sitemap raus (Sitemap jetzt nur Seiten, Team, Kurse).

## Noch offen

- `header.php` von Fit Coach enthält fest eingebaut `robots index, follow`, `googlebot` und die alte Beschreibung mit Emoji und „Frauenboxen“. Dadurch stehen auf jeder Seite zwei Beschreibungen. Entfernen hat im Theme-Editor nicht gegriffen; erledigt sich mit dem neuen Theme oder per FTP/Child-Theme. noindex wirkt trotzdem, weil Google die strengere Angabe nimmt.
- WordPress-Kern 6.8.13 → 7.2: erst nach Test (Theme ist alt), nicht heute.
- Geplante automatische Sicherung + externer Speicher einrichten.
- Alt-Texte, 2-MB-PNG, Tippfehler, LocalBusiness-Schema.

## Frauen und KI-Sichtbarkeit (28.12., Marcs Wunsch)

- Frauen ehrlich statt als Kursversprechen: FAQ „Trainieren bei euch auch Frauen?“ wieder im Index, Titel „Boxen für Frauen in Köln - Kurze Rippe Boxclub“, eigene Beschreibung. Startseiten-Beschreibung nennt „Boxtraining für Frauen und Männer“. Im neuen Theme eigener Abschnitt „Boxen für Frauen“ (gemischte Gruppen, ehrlicher Hinweis zur Umkleide Weyerstr.).
- KI-Crawler (GPTBot, OAI-SearchBot, ChatGPT-User, PerplexityBot, ClaudeBot, Claude-SearchBot, Google-Extended, Bingbot) kommen alle durch, robots.txt sperrt nur Baidu.
- Yoast llms.txt eingeschaltet: https://www.kurze-rippe.de/llms.txt (Auto-Auswahl, Probetraining/Mitgliedschaft/Kurspläne fehlen noch → mit dem neuen Theme eine handgeschriebene Fassung).

### Plan KI-Sichtbarkeit (GEO)

1. Prompt-Audit: 15–20 Fragen („Boxclub Köln“, „Boxen für Anfänger Köln“, „Boxen Frauen Köln“, „Kinderboxen Köln“, „Boxring mieten Köln“ …) in ChatGPT, Perplexity, Gemini, Claude stellen; notieren, ob Kurze Rippe genannt wird und welche Quellen zitiert werden. Monatlich wiederholen. Keine erfundenen Prozentwerte.
2. Grundlage: Google-Unternehmensprofil für beide Standorte prüfen/anlegen, **Bing Places** (ChatGPT-Suche stützt sich stark auf Bing), Apple Maps. Überall gleicher Name, Adresse, Telefon.
3. Im neuen Theme: LocalBusiness/SportsActivityLocation-Schema für beide Standorte, FAQ-Schema, klare Frage-Überschriften mit direkter Antwort im ersten Satz, Kursplan als echter Text statt Plugin-Tabelle, Datum „zuletzt aktualisiert“.
4. Erwähnungen außerhalb der eigenen Seite: echte Google-Bewertungen von Mitgliedern erbitten (keine gekauften), Einträge in Köln-Listen („beste Boxclubs Köln“), YouTube-Videos mit „Boxen in Köln“ im Titel, Medienberichte (WDR Lokalzeit) verlinken. Reddit (r/koeln) nur authentisch, kein Astroturfing.
