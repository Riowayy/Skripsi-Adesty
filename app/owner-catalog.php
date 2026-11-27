<?php

declare(strict_types=1);

require_once __DIR__ . '/catalog-photos.php';

function catalogText(string $key, int $max, bool $required = true): string
{
    $value = $_POST[$key] ?? ($required ? null : '');
    if (!is_string($value) || !mb_check_encoding($value, 'UTF-8')
        || mb_strlen($value = trim($value)) > $max || ($required && $value === '')) {
        throw new InvalidArgumentException('Lengkapi kolom wajib sesuai batas panjangnya.');
    }
    return $value;
}

function catalogNumber(mixed $value, int $minimum, int $maximum): int
{
    $number = is_string($value) ? filter_var($value, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => $minimum, 'max_range' => $maximum],
    ]) : false;
    if ($number === false) {
        throw new InvalidArgumentException('ID atau jumlah tidak valid.');
    }
    return $number;
}

function catalogFlag(string $key): int
{
    $value = $_POST[$key] ?? '0';
    if ($value !== '0' && $value !== '1') {
        throw new InvalidArgumentException('Pilihan produk tidak valid.');
    }
    return (int) $value;
}

function saveCategory(PDO $pdo, string $action): string
{
    if ($action === 'category_create') {
        $pdo->prepare('INSERT INTO product_categories (name) VALUES (?)')->execute([catalogText('name', 120)]);
        return 'Kategori ditambahkan.';
    }
    $id = catalogNumber($_POST['id'] ?? null, 1, PHP_INT_MAX);
    if ($action === 'category_delete') {
        $stmt = $pdo->prepare('DELETE FROM product_categories WHERE id = ?');
        $stmt->execute([$id]);
        if ($stmt->rowCount() === 0) {
            throw new InvalidArgumentException('Kategori tidak ditemukan.');
        }
        return 'Kategori dihapus.';
    }
    $stmt = $pdo->prepare('UPDATE product_categories SET name = ? WHERE id = ?');
    $stmt->execute([catalogText('name', 120), $id]);
    if ($stmt->rowCount() === 0) {
        $exists = $pdo->prepare('SELECT id FROM product_categories WHERE id = ?');
        $exists->execute([$id]);
        if ($exists->fetchColumn() === false) {
            throw new InvalidArgumentException('Kategori tidak ditemukan.');
        }
    }
    return 'Kategori diperbarui.';
}

function saveProduct(PDO $pdo): string
{
    $price = $_POST['price'] ?? null;
    if (!is_string($price) || !preg_match('/\A\d{1,12}(?:\.\d{1,2})?\z/', $price)) {
        throw new InvalidArgumentException('Harga harus bernilai 0 atau lebih, dengan maksimal 12 digit dan 2 desimal.');
    }
    $id = ($_POST['id'] ?? '') === '' ? null : catalogNumber($_POST['id'], 1, PHP_INT_MAX);
    $data = [
        catalogNumber($_POST['category'] ?? null, 1, PHP_INT_MAX), catalogText('name', 160),
        catalogText('description', 2000, false),
        catalogText('unit', 20), $price, catalogFlag('is_daily_sale'),
        catalogFlag('is_orderable'), catalogFlag('is_active'),
    ];
    $photo = storeProductImage($_FILES['photo'] ?? null);
    $oldPhoto = null;

    try {
        $pdo->beginTransaction();
        if ($id === null) {
            $pdo->prepare('INSERT INTO products (category_id, name, description, unit, price, is_daily_sale, is_orderable, is_active, image_path)
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)')->execute([...$data, $photo]);
        } else {
            $lock = $pdo->prepare('SELECT image_path FROM products WHERE id = ? FOR UPDATE');
            $lock->execute([$id]);
            $product = $lock->fetch();
            if (!$product) {
                throw new InvalidArgumentException('Produk tidak ditemukan.');
            }
            $oldPhoto = $product['image_path'];
            $pdo->prepare('UPDATE products SET category_id = ?, name = ?, description = ?, unit = ?, price = ?,
                           is_daily_sale = ?, is_orderable = ?, is_active = ?, image_path = ? WHERE id = ?')
                ->execute([...$data, $photo ?? $oldPhoto, $id]);
        }
        $pdo->commit();
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        removeProductImage($photo);
        throw $error;
    }

    if ($photo !== null) {
        removeProductImage($oldPhoto);
    }
    return $id === null ? 'Produk ditambahkan.' : 'Produk diperbarui.';
}

function removeProductImage(?string $name): void
{
    $file = productImageFile($name);
    if ($file !== null && is_file($file) && !@unlink($file)) {
        error_log('[Berkat Ikhtiar] Foto produk tidak dapat dibersihkan.');
    }
}

function deactivateProduct(PDO $pdo): string
{
    $id = catalogNumber($_POST['id'] ?? null, 1, PHP_INT_MAX);
    $stmt = $pdo->prepare('UPDATE products SET is_active = 0 WHERE id = ? AND is_active = 1');
    $stmt->execute([$id]);
    if ($stmt->rowCount() === 0) {
        throw new InvalidArgumentException('Produk tidak ditemukan atau sudah nonaktif.');
    }
    return 'Produk dinonaktifkan.';
}

function saveDailyStock(PDO $pdo, int $actor): string
{
    $productId = catalogNumber($_POST['id'] ?? null, 1, PHP_INT_MAX);
    $quantity = catalogNumber($_POST['quantity'] ?? null, 0, 4294967295);
    $date = $_POST['stock_date'] ?? null;
    if (!isStockDate($date)) {
        throw new InvalidArgumentException('Tanggal stok tidak valid.');
    }
    $reason = catalogText('reason', 255);
    $expected = ($_POST['expected_quantity'] ?? '') === '' ? null : catalogNumber($_POST['expected_quantity'], 0, 4294967295);

    $pdo->beginTransaction();
    try {
        $product = $pdo->prepare('SELECT id FROM products WHERE id = ? AND is_active = 1 AND is_daily_sale = 1 FOR UPDATE');
        $product->execute([$productId]);
        if ($product->fetchColumn() === false) {
            throw new InvalidArgumentException('Stok hanya dapat diatur untuk produk Penjualan yang aktif.');
        }

        $query = $pdo->prepare('SELECT id, quantity_remaining FROM daily_product_stocks WHERE product_id = ? AND stock_date = ? FOR UPDATE');
        $query->execute([$productId, $date]);
        $stock = $query->fetch();
        $previous = $stock ? (int) $stock['quantity_remaining'] : null;
        if ($quantity !== $previous) {
            if ($previous !== $expected) {
                throw new InvalidArgumentException('Stok sudah berubah. Muat ulang halaman sebelum memperbaruinya.');
            }
            if ($stock) {
                $stockId = $stock['id'];
                $pdo->prepare('UPDATE daily_product_stocks SET quantity_remaining = ? WHERE id = ?')->execute([$quantity, $stockId]);
            } else {
                $pdo->prepare('INSERT INTO daily_product_stocks (product_id, stock_date, quantity_initial, quantity_remaining)
                               VALUES (?, ?, ?, ?)')->execute([$productId, $date, $quantity, $quantity]);
                $stockId = $pdo->lastInsertId();
            }
            $pdo->prepare('INSERT INTO stock_adjustment_logs (stock_id, actor_user_id, previous_quantity, new_quantity, reason)
                           VALUES (?, ?, ?, ?, ?)')->execute([$stockId, $actor, $previous, $quantity, $reason]);
        }
        $pdo->commit();
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
    return 'Stok harian tersimpan.';
}

function processCatalogRequest(int $actor, string $date): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return;
    }
    if (!hasValidCsrfToken($_POST['csrf_token'] ?? null)) {
        rejectAuthRequest(403, 'Permintaan tidak valid.');
    }
    $action = $_POST['action'] ?? '';
    $pdo = database();
    try {
        $message = match ($action) {
            'category_create', 'category_update', 'category_delete' => saveCategory($pdo, $action),
            'product_save' => saveProduct($pdo),
            'product_deactivate' => deactivateProduct($pdo),
            'stock_save' => saveDailyStock($pdo, $actor),
            default => throw new InvalidArgumentException('Aksi tidak dikenal.'),
        };
        $_SESSION['catalog_flash'] = ['success', $message];
    } catch (InvalidArgumentException $error) {
        $_SESSION['catalog_flash'] = ['error', $error->getMessage()];
    } catch (PDOException $error) {
        $message = match ($error->errorInfo[1] ?? null) {
            1062 => 'Nama kategori sudah digunakan.',
            1451 => 'Kategori masih dipakai produk. Pindahkan produknya terlebih dahulu.',
            1452 => 'Kategori atau produk yang dipilih tidak tersedia.',
            default => throw $error,
        };
        $_SESSION['catalog_flash'] = ['error', $message];
    }
    redirectTo('kelola_produk.php?' . http_build_query(['tanggal' => $date]));
}
