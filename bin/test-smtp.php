<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

ini_set('display_errors', '0');

if ($argc !== 2 || !filter_var($argv[1], FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Penggunaan: php bin/test-smtp.php <email-uji>\n");
    exit(2);
}

require_once __DIR__ . '/../app/mail.php';

if (mailSmtpConfig() === null) {
    fwrite(STDERR, "Konfigurasi SMTP belum lengkap atau tidak valid.\n");
    exit(1);
}

if (!sendBerkatEmail(
    $argv[1],
    'Uji SMTP Toko Berkat Ikhtiar',
    '<p>Ini adalah email uji SMTP Berkat Ikhtiar.</p>',
    'Ini adalah email uji SMTP Berkat Ikhtiar.'
)) {
    fwrite(STDERR, "Pengiriman gagal. Periksa instalasi Composer, OpenSSL, konfigurasi SMTP, dan koneksi jaringan.\n");
    exit(1);
}

fwrite(STDOUT, "Server SMTP menerima email uji. Periksa kotak masuk penerima.\n");
