<?php

declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

require_once __DIR__ . '/database.php';

function mailSmtpConfig(): ?array
{
    try {
        $mail = berkatConfig()['mail'] ?? null;
    } catch (Throwable) {
        return null;
    }
    if (!is_array($mail)) {
        return null;
    }
    foreach (['host', 'username', 'password', 'from_email', 'from_name'] as $key) {
        if (!is_string($mail[$key] ?? null) || trim($mail[$key]) === '') {
            return null;
        }
    }
    $port = filter_var($mail['port'] ?? null, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 65535],
    ]);
    if ($port === false
        || !filter_var($mail['host'], FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)
        || !filter_var($mail['from_email'], FILTER_VALIDATE_EMAIL)
        || !in_array($mail['encryption'] ?? null, ['tls', 'ssl'], true)) {
        return null;
    }
    $mail['port'] = $port;
    return $mail;
}

/** @param array{filename: string, bytes: string}|null $pdf */
function sendBerkatEmail(string $recipient, string $subject, string $html, string $plainText, ?array $pdf = null): bool
{
    $config = mailSmtpConfig();
    $autoload = dirname(__DIR__) . '/vendor/autoload.php';
    if ($config === null || !filter_var($recipient, FILTER_VALIDATE_EMAIL)
        || !extension_loaded('openssl') || !is_readable($autoload)) {
        return false;
    }

    try {
        require_once $autoload;
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->SMTPDebug = SMTP::DEBUG_OFF;
        $mail->SMTPAuth = true;
        $mail->SMTPSecure = $config['encryption'] === 'tls' ? PHPMailer::ENCRYPTION_STARTTLS : PHPMailer::ENCRYPTION_SMTPS;
        $mail->Host = $config['host'];
        $mail->Port = $config['port'];
        $mail->Username = $config['username'];
        $mail->Password = $config['password'];
        $mail->Timeout = 10;
        $mail->CharSet = PHPMailer::CHARSET_UTF8;
        $mail->setFrom($config['from_email'], $config['from_name']);
        $mail->addAddress($recipient);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $html;
        $mail->AltBody = $plainText;
        if ($pdf !== null) {
            $mail->addStringAttachment($pdf['bytes'], $pdf['filename'], PHPMailer::ENCODING_BASE64, 'application/pdf');
        }
        return $mail->send();
    } catch (Throwable) {
        // SMTP exceptions can contain server replies and private addresses.
        return false;
    }
}
