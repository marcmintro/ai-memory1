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
