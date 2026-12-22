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

Das Kontaktformular braucht einen Webspace **mit PHP** (z. B. IONOS, Strato, all-inkl). Dort den kompletten Ordner hochladen und in `kontakt.php` die Absenderadresse (`ABSENDER`) auf eine Adresse der eigenen Domain setzen.

GitHub Pages führt kein PHP aus. Dort läuft die Seite, das Formular aber nicht, solange es nicht auf einen Formular-Dienst umgestellt wird.

## Vor dem Livegang

- [ ] Datenschutzerklärung in `datenschutz.html` einfügen
- [ ] Absenderadresse in `kontakt.php` anlegen und Testanfrage schicken
- [ ] Domain `muaythai-sugrib.de` auf den neuen Webspace umstellen
