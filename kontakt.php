<?php
/**
 * Kontaktformular-Handler für das Sugrib Gym.
 * Läuft auf jedem Webspace mit PHP (z. B. IONOS, Strato, all-inkl, Hetzner Webhosting).
 * Keine Datenbank, kein Drittanbieter: die Anfrage wird per E-Mail an EMPFAENGER geschickt.
 */

// ===== Einstellungen =====
const EMPFAENGER = 'sugribgym@yahoo.de';
// Absender MUSS eine Adresse der eigenen Domain sein, sonst landen Mails im Spam.
const ABSENDER   = 'kontakt@muaythai-sugrib.de';
const BETREFF_PREFIX = '[Webseite] ';
const MIN_SEKUNDEN = 3;        // schneller ausgefüllt = Bot
const MAX_PRO_STUNDE = 5;      // Anfragen pro IP und Stunde
// =========================

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

function antwort(int $code, bool $ok, string $msg): void {
    http_response_code($code);
    echo json_encode(['ok' => $ok, 'message' => $msg], JSON_UNESCAPED_UNICODE);
    exit;
}

function feld(string $name, int $max = 200): string {
    $v = trim((string)($_POST[$name] ?? ''));
    $v = str_replace(["\r", "\0"], '', $v);
    return mb_substr($v, 0, $max);
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    antwort(405, false, 'Nur POST erlaubt.');
}

// Spam-Schutz 1: Honeypot (für Menschen unsichtbares Feld)
if (feld('website') !== '') {
    antwort(200, true, 'Danke!'); // Bots bekommen „Erfolg“, es wird aber nichts gesendet
}

// Spam-Schutz 2: zu schnell ausgefüllt
$start = (int)($_POST['ts'] ?? 0);
if ($start <= 0 || (time() * 1000 - $start) < MIN_SEKUNDEN * 1000) {
    antwort(400, false, 'Bitte versuche es noch einmal.');
}

// Spam-Schutz 3: einfache Begrenzung pro IP (ohne IP zu speichern: nur Hash, 1 Stunde)
$ipHash = hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . date('YmdH') . __FILE__);
$rateFile = sys_get_temp_dir() . '/sugrib_rl_' . $ipHash;
$count = is_file($rateFile) ? (int)file_get_contents($rateFile) : 0;
if ($count >= MAX_PRO_STUNDE) {
    antwort(429, false, 'Zu viele Anfragen. Bitte ruf uns einfach an: 0171 281 37 60.');
}

$thema    = feld('thema', 40);
$name     = feld('name', 100);
$email    = feld('email', 150);
$telefon  = feld('telefon', 40);
$interesse= feld('interesse', 80);
$nachricht= trim(mb_substr(str_replace("\0", '', (string)($_POST['nachricht'] ?? '')), 0, 3000));
$einwilligung = ($_POST['datenschutz'] ?? '') === 'ja';

$erlaubteThemen = ['Probetraining', 'Kinderkurs', 'Personal Training', 'Thai Massage', 'Frage'];
if (!in_array($thema, $erlaubteThemen, true)) $thema = 'Frage';

if ($name === '') antwort(422, false, 'Bitte gib deinen Namen an.');
if ($email === '' && $telefon === '') antwort(422, false, 'Bitte gib eine E-Mail-Adresse oder Telefonnummer an.');
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) antwort(422, false, 'Die E-Mail-Adresse sieht nicht richtig aus.');
if ($telefon !== '' && !preg_match('/^[0-9 +()\/\-]{5,40}$/', $telefon)) antwort(422, false, 'Die Telefonnummer sieht nicht richtig aus.');
if (!$einwilligung) antwort(422, false, 'Bitte stimme der Datenschutzerklärung zu.');

$body = "Neue Anfrage über die Webseite\n"
      . "==============================\n\n"
      . "Thema:       $thema\n"
      . "Interesse:   $interesse\n"
      . "Name:        $name\n"
      . "E-Mail:      " . ($email ?: '-') . "\n"
      . "Telefon:     " . ($telefon ?: '-') . "\n\n"
      . "Nachricht:\n" . ($nachricht ?: '-') . "\n\n"
      . "--\nGesendet am " . date('d.m.Y \u\m H:i') . " Uhr. Die Person hat der Datenschutzerklärung zugestimmt.\n";

$betreff = '=?UTF-8?B?' . base64_encode(BETREFF_PREFIX . "$thema – $name") . '?=';
$headers = [
    'From: Sugrib Gym Webseite <' . ABSENDER . '>',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
    'MIME-Version: 1.0',
];
if ($email !== '') $headers[] = 'Reply-To: ' . $email; // bereits validiert, keine Zeilenumbrüche möglich

$ok = @mail(EMPFAENGER, $betreff, $body, implode("\r\n", $headers), '-f' . ABSENDER);
if (!$ok) {
    antwort(500, false, 'Senden fehlgeschlagen. Bitte ruf an (0171 281 37 60) oder schreib an sugribgym@yahoo.de.');
}

@file_put_contents($rateFile, (string)($count + 1));
antwort(200, true, 'Wir haben deine Nachricht erhalten und melden uns so schnell wie möglich bei dir.');
