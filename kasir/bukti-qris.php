<?php

declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';
require __DIR__ . '/../app/pos-qris-proof.php';

$user = requireRole();
if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD'], true)) {
    header('Allow: GET, HEAD');
    rejectAuthRequest(405, 'Metode permintaan tidak didukung.');
}
$number = $_GET['nomor'] ?? null;
if (!is_string($number) || !preg_match('/\ATRX-\d{8}-[A-F0-9]{16}\z/', $number)) {
    rejectAuthRequest(404, 'Bukti QRIS tidak tersedia.');
}
session_write_close();
$pdo = database();
$sql = "SELECT p.file_name, p.mime_type FROM qris_payment_proofs p
        JOIN sales_transactions t ON t.id = p.sales_transaction_id
        WHERE t.transaction_no = ? AND t.order_id IS NULL AND t.payment_method = 'qris' AND t.status = 'completed'";
$args = [$number];
if ($user['role'] === 'cashier') {
    $sql .= ' AND p.cashier_id = ? AND t.cashier_id = p.cashier_id';
    $args[] = (int) $user['id'];
}
$stmt = $pdo->prepare($sql);
$stmt->execute($args);
$proof = $stmt->fetch();
$extension = QRIS_PROOF_EXTENSIONS[$proof['mime_type'] ?? ''] ?? null;
if ($extension === null || !preg_match('/\A[a-f0-9]{32}\.' . $extension . '\z/', $proof['file_name'])) {
    rejectAuthRequest(404, 'Bukti QRIS tidak tersedia.');
}
$directory = qrisProofDirectory();
$path = $directory === null ? false : realpath($directory . DIRECTORY_SEPARATOR . $proof['file_name']);
$file = $path !== false && dirname($path) === $directory && is_file($path) ? @fopen($path, 'rb') : false;
if ($file === false) {
    rejectAuthRequest(404, 'Bukti QRIS tidak tersedia.');
}
header('Content-Type: ' . $proof['mime_type']);
header('Content-Disposition: inline; filename="bukti-qris.' . $extension . '"');
header('Cache-Control: private, no-store');
header('X-Content-Type-Options: nosniff');
header('Cross-Origin-Resource-Policy: same-origin');
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    fpassthru($file);
}
fclose($file);
