<?php

declare(strict_types=1);

ini_set('display_errors', '0');
date_default_timezone_set('Asia/Makassar');

set_exception_handler(static function (Throwable $error): void {
    error_log('[Berkat Ikhtiar] ' . get_class($error) . ' saat menangani permintaan.');
    http_response_code($error instanceof RuntimeException ? 503 : 500);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Layanan sedang tidak tersedia. Silakan coba lagi.';
});

require_once __DIR__ . '/auth.php';
startAuthSession();
