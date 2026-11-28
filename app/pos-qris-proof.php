<?php

declare(strict_types=1);

const QRIS_PROOF_MAX_BYTES = 5 * 1024 * 1024;
const QRIS_PROOF_MAX_BASE64 = 6_990_508;
const QRIS_PROOF_EXTENSIONS = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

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
    if (strlen($bytes) > QRIS_PROOF_MAX_BYTES) {
        throw new DomainException('Ukuran foto bukti maksimal 5 MB.', 422);
    }
    $mime = $matches[1];
    $complete = match ($mime) {
        'image/jpeg' => str_ends_with($bytes, "\xFF\xD9"),
        'image/png' => str_ends_with($bytes, "\0\0\0\0IEND\xAE\x42\x60\x82"),
        'image/webp' => strlen($bytes) >= 12 && unpack('V', $bytes, 4)[1] === strlen($bytes) - 8,
    };
    $dimensions = @getimagesizefromstring($bytes);
    if (!$complete || !$dimensions || $dimensions['mime'] !== $mime || (new finfo(FILEINFO_MIME_TYPE))->buffer($bytes) !== $mime) {
        throw new DomainException('Isi foto bukti tidak valid. Ambil ulang dari kamera.', 422);
    }
    [$width, $height] = $dimensions;
    if ($width < 1 || $height < 1 || $width > 4096 || $height > 4096 || $width * $height > 12_000_000) {
        throw new DomainException('Dimensi foto bukti melebihi batas. Ambil ulang dari kamera.', 422);
    }
    if (!function_exists('imagecreatefromstring')) {
        throw new RuntimeException('Ekstensi GD belum tersedia.');
    }
    if (@imagecreatefromstring($bytes) === false) {
        throw new DomainException('Isi foto bukti tidak valid. Ambil ulang dari kamera.', 422);
    }
    return ['bytes' => $bytes, 'mime' => $mime, 'hash' => hash('sha256', $bytes)];
}

function qrisProofDirectory(bool $create = false): ?string
{
    $path = dirname(__DIR__, 3) . '/berkat-ikhtiar/qris-payment-proofs';
    if ($create && !is_dir($path) && !@mkdir($path, 0700, true) && !is_dir($path)) {
        throw new RuntimeException('Direktori bukti QRIS tidak tersedia.');
    }
    $directory = realpath($path);
    if ($directory === false || !is_dir($directory)) {
        return null;
    }
    $root = realpath(($_SERVER['DOCUMENT_ROOT'] ?? '') ?: dirname(__DIR__));
    $normalize = static fn (string $value): string => strtolower(str_replace('\\', '/', rtrim($value, '/\\'))) . '/';
    if ($root === false || str_starts_with($normalize($directory), $normalize($root))) {
        throw new RuntimeException('Bukti QRIS harus disimpan di luar document root.');
    }
    return $directory;
}

function writeQrisProofFile(array $proof): string
{
    $directory = qrisProofDirectory(create: true);
    if ($directory === null) {
        throw new RuntimeException('Direktori bukti QRIS tidak tersedia.');
    }
    $path = $directory . DIRECTORY_SEPARATOR . bin2hex(random_bytes(16)) . '.' . QRIS_PROOF_EXTENSIONS[$proof['mime']];
    $file = @fopen($path, 'xb');
    if ($file === false) {
        throw new RuntimeException('Foto bukti QRIS tidak dapat disimpan.');
    }
    $written = @fwrite($file, $proof['bytes']) === strlen($proof['bytes']) && @fflush($file);
    $closed = @fclose($file);
    if (!$written || !$closed) {
        removeQrisProofFile($path);
        throw new RuntimeException('Foto bukti QRIS tidak dapat disimpan.');
    }
    @chmod($path, 0600);
    return $path;
}

function removeQrisProofFile(string $path): void
{
    if (!@unlink($path)) {
        error_log('[Berkat Ikhtiar] Berkas bukti QRIS gagal dibersihkan.');
    }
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
