<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}

require_once __DIR__ . '/../app/google-sheets-sync.php';

try {
    if (googleSheetsConfig() === null || !extension_loaded('curl')) {
        fwrite(STDERR, "Konfigurasi Google Sheets atau ekstensi cURL belum tersedia.\n");
        exit(1);
    }
    $pdo = database();
    $due = $pdo->query("SELECT sales_transaction_id FROM google_sheets_sync_outbox
        WHERE status IN ('pending', 'failed') AND next_attempt_at <= UTC_TIMESTAMP()
        ORDER BY next_attempt_at, sales_transaction_id LIMIT 10")->fetchAll(PDO::FETCH_COLUMN);
    $sent = 0;
    $failed = 0;
    foreach ($due as $id) {
        $result = syncGoogleSheetsSale($pdo, (string) $id);
        $sent += (int) ($result === true);
        $failed += (int) ($result === false);
    }
    echo "Terkirim $sent. Gagal $failed.\n";
    exit($failed > 0 ? 1 : 0);
} catch (Throwable) {
    fwrite(STDERR, "Sinkronisasi tidak dapat dijalankan. Periksa konfigurasi dan migrasi 006.\n");
    exit(1);
}
