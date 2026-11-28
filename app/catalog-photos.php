<?php

declare(strict_types=1);

require_once __DIR__ . '/catalog.php';

const PRODUCT_IMAGE_TYPES = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];

function productImageDirectory(): string
{
    return dirname(__DIR__, 3) . '/berkat-ikhtiar/product-images';
}

function storeProductImage(?array $upload): ?string
{
    if ($upload === null || ($upload['error'] ?? null) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $file = $upload['tmp_name'] ?? null;
    if (($upload['error'] ?? null) !== UPLOAD_ERR_OK || !is_string($file) || !is_uploaded_file($file)
        || ($upload['size'] ?? 0) < 1 || $upload['size'] > 2 * 1024 * 1024) {
        throw new InvalidArgumentException('Pilih foto maksimum 2 MB.');
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file);
    $extension = array_search($mime, PRODUCT_IMAGE_TYPES, true);
    $image = @getimagesize($file);
    if ($extension === false || !$image || $image['mime'] !== $mime
        || $image[0] > 4096 || $image[1] > 4096) {
        throw new InvalidArgumentException('Foto harus berupa JPG, PNG, atau WebP dengan ukuran maksimal 4096 × 4096 piksel.');
    }

    $directory = productImageDirectory();
    if (!is_dir($directory) && !@mkdir($directory, 0700) && !is_dir($directory)) {
        throw new RuntimeException('Direktori foto belum tersedia.');
    }
    $name = bin2hex(random_bytes(16)) . '.' . $extension;
    if (!move_uploaded_file($file, $directory . '/' . $name)) {
        throw new RuntimeException('Foto tidak dapat disimpan.');
    }
    return $name;
}

function productImageFile(?string $name): ?string
{
    return $name !== null && preg_match('/\A[a-f0-9]{32}\.(?:jpg|png|webp)\z/', $name) === 1
        ? productImageDirectory() . '/' . $name
        : null;
}

function productPhotoUrl(array $product, bool $owner = false): string
{
    $file = productImageFile($product['image_path']);
    if ($file === null || !is_file($file) || !is_readable($file)) {
        return '';
    }
    return ($owner ? 'kelola_produk.php?foto=' : 'foto-produk.php?id=') . (int) $product['id'];
}

function streamProductImage(mixed $id, bool $owner = false): never
{
    $number = is_string($id) ? filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) : false;
    $name = null;
    if ($number !== false) {
        $stmt = database()->prepare('SELECT image_path FROM products WHERE id = ?' . ($owner ? '' : ' AND is_active = 1 AND (is_orderable = 1 OR is_daily_sale = 1)'));
        $stmt->execute([$number]);
        $name = $stmt->fetchColumn() ?: null;
    }
    $file = productImageFile($name);
    if ($file === null || !is_file($file) || !is_readable($file)) {
        http_response_code(404);
        exit;
    }
    header('X-Content-Type-Options: nosniff');
    header('Content-Type: ' . PRODUCT_IMAGE_TYPES[pathinfo($file, PATHINFO_EXTENSION)]);
    header('Cache-Control: no-store');
    if ($_SERVER['REQUEST_METHOD'] !== 'HEAD') {
        readfile($file);
    }
    exit;
}
