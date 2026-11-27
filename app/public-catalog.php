<?php

declare(strict_types=1);

ini_set('display_errors', '0');

set_exception_handler(static function (Throwable $exception): void {
    error_log('[Berkat Ikhtiar] Katalog: ' . get_class($exception));
    http_response_code(503);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Katalog sedang tidak tersedia. Silakan coba lagi.';
});

require_once __DIR__ . '/catalog-photos.php';
