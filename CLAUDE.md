# Webseite wz3d.de (WZ3D, Christian Weitz)

Mit Christian auf Deutsch sprechen, kurz, ohne Fachwörter. Mach so viel wie möglich selbst.

## Zuerst immer fragen
Zu Beginn **jeder** Sitzung, bevor du etwas änderst:
1. Sieh selbst nach, was sich geändert hat, und vergleiche es mit `STAND.md`:
   - Google Play: https://play.google.com/store/apps/developer?id=WZ3D (neue Apps, neue Namen, entfernte Apps)
   - App Store: Suche nach „WZ3D“ (ist eine App dazugekommen, die auf der Seite noch „Bald im App Store“ hat?)
   - Instagram: gibt es @wz3d.gaming schon?
   Was du nicht abrufen kannst, sag kurz dazu.
2. Frag Christian dann in einer kurzen Liste:
   - **Apps:** Gibt es eine neue App oder ein neues Spiel? Ist etwas neu im App Store oder bei Google Play? Hat sich ein Name, ein Symbol oder eine Beschreibung geändert?
   - **Prints:** Gibt es neue 3D-Drucke, Fotos oder Angebote? Soll etwas weg?
   - **Sonst:** Neues auf Instagram, neue Kontaktdaten, etwas fürs Impressum?
   Schreib dazu, was du selbst gefunden hast, und schlag vor, was auf die Seite sollte.
3. Erst nach seiner Antwort ändern. Danach `STAND.md` anpassen.

## Aufbau
- `quelle/` ist die Vorlage: `bauen.py` (alle Texte und Links), `stil.css`, `img/`. Nur hier ändern.
- `python3 quelle/bauen.py` schreibt die fertigen Seiten in den Hauptordner. Hochladen auf `main` stellt sie nach etwa einer Minute online.
- `python3 quelle/ansehen.py` macht Bilder in drei Breiten und prüft Verweise. Vor jedem Hochladen laufen lassen und die Bilder ansehen.
- Seiten: `/` (Logo, Gaming, Prints), `/gaming/`, `/prints/` (Shop zum Anfragen), dasselbe unter `/en/`, Impressum, Datenschutz.
- Shop: Artikel stehen in `quelle/waren.json` (Bild `quelle/img/w-<kürzel>.webp`, 1200 x 750, kleines Logo unten rechts), Farben in `quelle/farben.json`, Anfragefenster in `quelle/anfrage.js`. Die Anfrage geht an https://wz3d-gaming.de/anfrage/ (Strato, Vorlage `quelle/server/anfrage.php`) und kommt per E-Mail an. Nichts davon wird gespeichert.
- Neue App: Eintrag in `SPIELE` in `bauen.py`, dazu `img/<kürzel>.webp` (1600 x 1000) und `img/icon-<kürzel>.webp` (256 x 256). App im App Store freigegeben: dort die Apple-Nummer bei `apple=` eintragen.
- Nach einer Freigabe Texte auf Deutsch **und** Englisch anpassen.

## Regeln
- Schwarz und modern, Logo gut sichtbar, aber nicht riesig (Wunsch von Christian, etwa 440 Pixel breit), kein Werbespruch unter dem Logo. Spielbilder haben den kantigen weißen Rahmen.
- Das WZ3D-Logo darf nie abgeschnitten sein und steht in einem Bild höchstens einmal.
- Nur Apps mit Store-Link zeigen, die wirklich veröffentlicht sind. Keine erfundenen Bewertungen, Zahlen oder Angebote, keine fremden Logos oder Figuren.
- Shop: nur Anfragen, keine Preise, kein Kauf über die Seite. Nur eigene Modelle und Schriften mit freier Lizenz. Keine Namen von Kunden. Teelichter nur für LED.
- Prints: Das Bild auf der Startseite zeigt eine eigene Konstruktion (kein Slicer, Wunsch von Christian) und echte Drucke, darunter die Pokale der Tanzfabrik (Christian ist dort Sponsor und hat es so gewünscht). Auf Fotos keine fremden Personen und keine Namen von Kindern zeigen. Vereinswappen nur, wenn Christian die Erlaubnis dafür hat.
- Keine Cookies, keine Auswertung, keine Schriften oder Bilder von fremden Servern. Kommt so etwas dazu, zuerst Datenschutz anpassen und Christian fragen. Ein Verkauf über die Seite braucht weitere Pflichtangaben, vorher ansprechen.
- Dieses Projekt ist **öffentlich**: nie Passwörter, Kundendaten oder interne Notizen hier ablegen.
- An den Strato-Einstellungen von wz3d.de nichts ändern, daran hängt auch die E-Mail.

## Seiten mit Anmeldung
- Claude bedient Seiten mit Anmeldung im eingebauten Browser der Claude-App auf Christians Laptop. Er meldet sich dort selbst an.
- Hat die Sitzung keine Browser-Werkzeuge (meist bei „Cloud“), keinen Umweg bauen: kurz sagen, dass dafür eine Sitzung mit „Lokal“ am Laptop nötig ist, und mit dem Rest weitermachen.
- Änderungen am Ende immer auf `main` zusammenführen, erst dann ist die Webseite aktuell.

## Selbstständig arbeiten (Wunsch von Christian, 01.01.2027)
- Arbeite selbstständig und erledige alles, was ohne ihn geht, in einem Zug. Triff kleine Entscheidungen selbst und sag am Ende kurz, was du gemacht hast.
- Frag vorher nur: wenn etwas in einem Store eingereicht wird, etwas Geld oder kostenpflichtige Minuten kostet, etwas endgültig gelöscht wird, etwas in seinem Namen verschickt wird oder wenn eine feste Regel oben eine Frage verlangt.
- Passwörter, Codes und Zahlungen gibt nur er selbst ein.
- Fehlt dir der Browser für Apple, Google, AdMob, Codemagic oder Strato, sag in einem Satz, was dort zu tun ist. Christian gibt das im Chat „Catch Miu“ (normaler Claude-Chat, nicht Code) weiter, dort wird es erledigt. Mit dem Rest weitermachen.
