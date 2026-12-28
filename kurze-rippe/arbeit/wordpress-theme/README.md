# WordPress-Theme „Kurze Rippe“ v1.0.0 (28.12.2026)

Gebaut aus `../website-entwurf/blau.html` (Entwurf v1.3, Variante Blau).

- Klassisches PHP-Theme, keine Abhängigkeit von Fit Coach. Alte Unterseiten
  (Impressum, Datenschutz, Kurspläne, FAQ …) laufen über `page.php` weiter,
  Plugin-Shortcodes funktionieren weiter.
- Inhalte der Startseite stehen serverseitig im HTML (wichtig für Google und
  KI-Suche): Kurse, Kursplan beider Standorte, Trainer, FAQ, Frauen-Abschnitt.
  Pflege in `kurze-rippe/inc/content.php`.
- Kontakt und Preise im Customizer: Design → Customizer → „Kurze Rippe:
  Kontakt & Preise“ (für die neuen Tarife ab 01.01. nur dort ändern).
- Schema.org: SportsClub + zwei SportsActivityLocation (Adresse,
  Öffnungszeiten aus dem Kursplan) + FAQPage.
- Echte H1 „Boxclub in Köln“, der große Schriftzug ist Gestaltung.
- Schriften (Big Shoulders, Inter Tight) und GSAP 3.12.5 liegen lokal im Theme,
  keine Google-Fonts- oder CDN-Aufrufe (DSGVO).
- Bilder vorerst die Platzhalter aus dem Entwurf (von kurze-rippe.de).

Paket bauen: `cd arbeit/wordpress-theme && zip -qr -9 kurze-rippe-theme.zip kurze-rippe`

Testen ohne Livegang: Theme hochladen (nicht aktivieren), dann
`/wp-admin/customize.php?theme=kurze-rippe` öffnen (Live-Vorschau nur für Admins).

Offen: Weiterleitungen alter Adressen (`/boxen/` → `/#probetraining` usw.),
handgeschriebene llms.txt, Bilder-Neuproduktion, Lukas-Foto, Fatih-Text.

## v1.0.2 (28.12.2026, Marcs Feedback zur Vorschau)

- Hero: Bild sofort sichtbar, „Kurze Rippe“ fällt beim Laden ein; beim Scrollen nur der Wechsel zu „Kult Box Club aus Köln“ (kein Bild-Wipe mehr).
- Werte-Zeile „Fitness · Technik · …“ bleibt auf dem Handy in einer Zeile.
- Kurskarten: Tag („Neu hier?“, „Alle Level“ …) steht unter dem Kurstitel.
- Standorte heißen „Boxclub Barbarossaplatz“ (Weyerstr. 57) und „Boxclub Ebertplatz“ (Maybachstr. 171) in Kursplan-Tabs, Kurskarten und Standortkarten. Schema-Namen bleiben offiziell (city / city-nord).
- Flow-Buttons: Füllung fließt beim Hover von der Eintrittsstelle der Maus ein.
- Blaue Striche vor den Abschnitts-Labels entfernt, Trennlinien bei „Trag den Club“ und „Boxen für Frauen“ entfernt.
- WhatsApp-Knopf rutscht auf dem Handy nur dann hoch, wenn die Probetraining-Leiste sichtbar ist.
- Änderungen direkt auf dem Server per Theme-Editor-AJAX eingespielt, Inhalt per SHA-256 gegen den Repo-Stand geprüft.

## v1.0.3 (28.12.2026, Kursplan-Filter)

- Unter der Standortwahl („Wann du kommst“) gibt es jetzt Filter-Chips: Alle, Anfänger, Alle Level, Advanced & Sparring, Kids. Es werden nur die passenden Zeiten und Tage gezeigt.
- Gibt es am gewählten Standort nichts Passendes (z. B. Kids am Ebertplatz), erscheint ein Hinweis mit Link zum anderen Standort.
- Die alte Farblegende unter dem Plan ist weg, „Stand: …“ bleibt.
