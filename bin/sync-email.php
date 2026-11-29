<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}

require_once __DIR__ . '/../app/email-outbox.php';

try {
    if (!emailOutboxReady()) {
        fwrite(STDERR, "Siapkan konfigurasi SMTP, OpenSSL, dan dependency Composer.\n");
        exit(1);
    }
    $pdo = database();
    $sent = 0;
    $failed = 0;
    foreach (dueOrderEmailIds($pdo) as $id) {
        $result = syncOrderEmail($pdo, $id);
        $sent += (int) ($result === true);
        $failed += (int) ($result === false);
    }
    echo "Terkirim $sent. Gagal $failed.\n";
    exit($failed > 0 ? 1 : 0);
} catch (Throwable) {
    fwrite(STDERR, "Antrean email tidak dapat diproses. Periksa konfigurasi dan migrasi 007.\n");
    exit(1);
}
