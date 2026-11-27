<?php

declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    rejectAuthRequest(405, 'Metode tidak diizinkan.');
}
requireRole();
if (!hasValidCsrfToken($_POST['csrf_token'] ?? null)) {
    rejectAuthRequest(403, 'Permintaan tidak valid.');
}

endAuthSession();
redirectTo('login.php');
