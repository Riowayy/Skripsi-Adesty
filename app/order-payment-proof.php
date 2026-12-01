<?php

declare(strict_types=1);

require_once __DIR__ . '/qris-proof-image.php';

const ORDER_PROOF_FOLDER = 'order-payment-proofs';
const ORDER_PROOF_QUEUE_PATHS = [
    'owner' => 'dashboard%20owner/kelola_pesanan.php',
    'cashier' => 'kasir/pesanan_harian.php',
];

function validOrderNumber(mixed $number): bool
{
    return is_string($number) && preg_match('/\APSN-\d{8}-[A-F0-9]{16}\z/', $number) === 1;
}

function requiresOrderPaymentProof(array $order): bool
{
    return $order['payment_method'] === 'qris' && $order['payment_timing'] === 'submission';
}

function orderPaymentProofUpload(array $files, array $order): ?array
{
    if (array_diff_key($files, ['payment_proof' => true])) {
        throw new DomainException('Unggah hanya satu foto bukti pembayaran.', 422);
    }
    $file = $files['payment_proof'] ?? null;
    if ($file === null || ($file['error'] ?? null) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (!requiresOrderPaymentProof($order)) {
        throw new DomainException('Bukti pembayaran hanya untuk QRIS saat pengajuan.', 422);
    }
    $error = $file['error'] ?? null;
    if (in_array($error, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
        throw new DomainException('Ukuran foto bukti maksimal 5 MB.', 422);
    }
    $tmp = $file['tmp_name'] ?? null;
    if ($error !== UPLOAD_ERR_OK || !is_string($tmp) || !is_uploaded_file($tmp)) {
        throw new DomainException('Foto bukti gagal diunggah. Pilih satu gambar lalu coba lagi.', 422);
    }
    $bytes = @file_get_contents($tmp, length: QRIS_PROOF_MAX_BYTES + 1);
    if ($bytes === false || $bytes === '') {
        throw new DomainException('Foto bukti tidak dapat dibaca. Pilih gambar lain.', 422);
    }
    return validateQrisProofImage($bytes);
}

function orderPaymentProofHash(PDO $pdo, int|string $orderId): ?string
{
    try {
        $stmt = $pdo->prepare('SELECT content_sha256 FROM order_payment_proofs WHERE order_id = ?');
        $stmt->execute([$orderId]);
        $hash = $stmt->fetchColumn();
        return $hash === false ? null : $hash;
    } catch (PDOException $error) {
        if ((int) ($error->errorInfo[1] ?? 0) === 1146) {
            return null;
        }
        throw $error;
    }
}
