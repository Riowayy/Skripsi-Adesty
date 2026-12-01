<?php

declare(strict_types=1);

const QRIS_PROOF_MAX_BYTES = 5 * 1024 * 1024;
const QRIS_PROOF_EXTENSIONS = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

function validateQrisProofImage(string $bytes, ?string $expectedMime = null, string $retryHint = ''): array
{
    if (strlen($bytes) > QRIS_PROOF_MAX_BYTES) {
        throw new DomainException('Ukuran foto bukti maksimal 5 MB.', 422);
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->buffer($bytes);
    if ($expectedMime !== null && $expectedMime !== $mime) {
        throw new DomainException('Isi foto bukti tidak valid.' . $retryHint, 422);
    }
    if (!isset(QRIS_PROOF_EXTENSIONS[$mime])) {
        throw new DomainException('Foto bukti harus berformat JPG, PNG, atau WebP.' . $retryHint, 422);
    }
    $complete = match ($mime) {
        'image/jpeg' => str_ends_with($bytes, "\xFF\xD9"),
        'image/png' => str_ends_with($bytes, "\0\0\0\0IEND\xAE\x42\x60\x82"),
        'image/webp' => strlen($bytes) >= 12 && unpack('V', $bytes, 4)[1] === strlen($bytes) - 8,
    };
    $dimensions = @getimagesizefromstring($bytes);
    if (!$complete || !$dimensions || $dimensions['mime'] !== $mime) {
        throw new DomainException('Isi foto bukti tidak valid.' . $retryHint, 422);
    }
    [$width, $height] = $dimensions;
    if ($width < 1 || $height < 1 || $width > 4096 || $height > 4096 || $width * $height > 12_000_000) {
        throw new DomainException('Dimensi foto bukti melebihi batas.' . $retryHint, 422);
    }
    if (!function_exists('imagecreatefromstring')) {
        throw new RuntimeException('Ekstensi GD belum tersedia.');
    }
    if (@imagecreatefromstring($bytes) === false) {
        throw new DomainException('Isi foto bukti tidak valid.' . $retryHint, 422);
    }
    return ['bytes' => $bytes, 'mime' => $mime, 'hash' => hash('sha256', $bytes)];
}

function qrisProofDirectory(bool $create = false, string $folder = 'qris-payment-proofs'): ?string
{
    $path = dirname(__DIR__, 3) . '/berkat-ikhtiar/' . $folder;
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

function writeQrisProofFile(array $proof, string $folder = 'qris-payment-proofs'): string
{
    $directory = qrisProofDirectory(create: true, folder: $folder);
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

function serveQrisProof(?array $proof, string $folder = 'qris-payment-proofs'): never
{
    $extension = QRIS_PROOF_EXTENSIONS[$proof['mime_type'] ?? ''] ?? null;
    if ($extension === null || !preg_match('/\A[a-f0-9]{32}\.' . $extension . '\z/', $proof['file_name'])) {
        rejectAuthRequest(404, 'Bukti QRIS tidak tersedia.');
    }
    $directory = qrisProofDirectory(folder: $folder);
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
    exit;
}
