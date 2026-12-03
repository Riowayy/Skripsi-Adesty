<?php

declare(strict_types=1);

require_once __DIR__ . '/qris-proof-image.php';
require_once __DIR__ . '/transaction-numbers.php';

const QRIS_PROOF_MAX_BASE64 = 6_990_508;

function posQrisProof(mixed $input): array
{
    $image = is_array($input) && ($input['capture'] ?? null) === 'camera' ? ($input['image'] ?? null) : null;
    if (!is_string($image) || $image === '') {
        throw new DomainException('Ambil foto bukti pembayaran QRIS dari kamera.', 422);
    }
    [$prefix, $encoded] = array_pad(explode(',', $image, 2), 2, '');
    if (!preg_match('/\Adata:(image\/(?:jpeg|png|webp));base64\z/', $prefix, $matches)) {
        throw new DomainException('Foto bukti harus berformat JPG, PNG, atau WebP.', 422);
    }
    if (strlen($encoded) > QRIS_PROOF_MAX_BASE64) {
        throw new DomainException('Ukuran foto bukti maksimal 5 MB.', 422);
    }
    $bytes = base64_decode($encoded, true);
    if ($bytes === false || $bytes === '' || base64_encode($bytes) !== $encoded) {
        throw new DomainException('Foto bukti tidak valid. Ambil ulang dari kamera.', 422);
    }
    return validateQrisProofImage($bytes, $matches[1], ' Ambil ulang dari kamera.');
}

function posQrisProofNumbers(PDO $pdo, array $sales, int $cashier): array
{
    $numbers = [];
    foreach ($sales as $sale) {
        if ($sale['payment_method'] === 'qris' && (int) $sale['cashier_id'] === $cashier) {
            $numbers[] = $sale['transaction_no'];
        }
    }
    if (!$numbers) {
        return [];
    }
    $placeholders = implode(', ', array_fill(0, count($numbers), '?'));
    try {
        $stmt = $pdo->prepare("SELECT t.transaction_no FROM qris_payment_proofs p
            JOIN sales_transactions t ON t.id = p.sales_transaction_id
            WHERE p.cashier_id = ? AND t.transaction_no IN ($placeholders)");
        $stmt->execute([$cashier, ...$numbers]);
        return array_fill_keys($stmt->fetchAll(PDO::FETCH_COLUMN), true);
    } catch (PDOException $error) {
        // Cash and the legacy history remain usable before migration 005 is applied.
        if ((int) ($error->errorInfo[1] ?? 0) === 1146) {
            return [];
        }
        throw $error;
    }
}
