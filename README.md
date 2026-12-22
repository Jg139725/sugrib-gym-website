# Sugrib Gym – Webseite

Neue Webseite für das **Muay Thai Sugrib Gym Allgäu** in Kaufbeuren (Headcoach Markus Lang).

Eine statische One-Page-Seite (HTML, CSS, JavaScript) ohne Build-Schritt, dazu ein kleines PHP-Skript für das Kontaktformular.

## Inhalt

| Datei | Zweck |
|---|---|
| `index.html` | Startseite: Kurse, Kursplan, Kids, Headcoach, Preise, Videos, Kontakt |
| `impressum.html` | Impressum |
| `datenschutz.html` | Datenschutzerklärung (**noch Platzhalter**, vor dem Livegang ausfüllen) |
| `kontakt.php` | Kontaktformular-Handler: verschickt Anfragen per E-Mail |
| `img/` | Fotos, Logo, Formulare |
| `LIESMICH.txt` | Kurzanleitung zum Hochladen und Einrichten |

## Lokal ansehen

```bash
php -S localhost:8000
```

Dann <http://localhost:8000> öffnen. Ohne PHP lässt sich `index.html` auch direkt im Browser öffnen, dann sendet nur das Kontaktformular nicht.

## Veröffentlichen

### GitHub Pages (aktuell)

Die Seite ist für GitHub Pages vorbereitet: **Settings → Pages → Source: „Deploy from a branch“, Branch `main`, Ordner `/ (root)`**. Danach ist sie unter <https://jg139725.github.io/sugrib-gym-website/> erreichbar.

Das Kontaktformular läuft dort über [FormSubmit](https://formsubmit.co), weil Pages kein PHP ausführt. Die **erste** Anfrage schickt eine Bestätigungs-Mail an `sugribgym@yahoo.de`. Dort einmal auf „Activate Form“ klicken, danach kommen alle Anfragen an.

### Eigener Webspace mit PHP

Wer später auf einen Webspace mit PHP umzieht (z. B. IONOS, Strato, all-inkl): In `index.html` `FORM_ENDPOINT` auf `'kontakt.php'` setzen und in `kontakt.php` die Absenderadresse (`ABSENDER`) auf eine Adresse der eigenen Domain setzen. Dann läuft das Formular ohne Drittanbieter.

## Vor dem Livegang

- [ ] Datenschutzerklärung in `datenschutz.html` einfügen
- [ ] GitHub Pages einschalten (siehe oben)
- [ ] Testanfrage schicken und FormSubmit per Mail aktivieren
- [ ] Optional: Domain `muaythai-sugrib.de` auf GitHub Pages oder den neuen Webspace umstellen
