<?php

require __DIR__ . '/../app/public-catalog.php';

if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD'], true)) {
    header('Allow: GET, HEAD');
    http_response_code(405);
    exit;
}
streamProductImage($_GET['id'] ?? null);
