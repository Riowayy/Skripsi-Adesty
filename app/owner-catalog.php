<?php

declare(strict_types=1);

require_once __DIR__ . '/catalog-photos.php';
require_once __DIR__ . '/transaction-numbers.php';

const STOCK_MAX_QUANTITY = 4294967295;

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

function productCreateRequestExists(PDO $pdo, string $key): bool
{
    $query = $pdo->prepare('SELECT id FROM products WHERE create_request_key = ?');
    $query->execute([$key]);
    return $query->fetchColumn() !== false;
}

function saveProduct(PDO $pdo, int $actor): string
{
    foreach (['stock_quantity', 'quantity_remaining'] as $field) {
        if (array_key_exists($field, $_POST)) {
            throw new InvalidArgumentException('Stok tersisa dihitung otomatis. Muat ulang formulir dan isi Jumlah.');
        }
    }
    $id = ($_POST['id'] ?? '') === '' ? null : catalogNumber($_POST['id'], 1, PHP_INT_MAX);
    $requestKey = null;
    $alreadySaved = 'Produk dari formulir ini sudah tersimpan.';
    if ($id === null) {
        $requestKey = $_POST['create_request_key'] ?? null;
        if (!is_string($requestKey) || preg_match('/\A[0-9a-f]{64}\z/', $requestKey) !== 1) {
            throw new InvalidArgumentException('Form tambah produk tidak valid. Muat ulang halaman.');
        }
        if (productCreateRequestExists($pdo, $requestKey)) {
            return $alreadySaved;
        }
    }
    $priceInput = $_POST['price'] ?? null;
    $priceCents = is_string($priceInput) ? moneyCents($priceInput) : null;
    if ($priceCents === null) {
        throw new InvalidArgumentException('Harga harus bernilai 0 atau lebih, dengan maksimal 12 digit dan 2 desimal.');
    }
    $price = decimalMoney($priceCents);
    $categoryId = catalogNumber($_POST['category'] ?? null, 1, PHP_INT_MAX);
    $name = catalogText('name', 160);
    $description = catalogText('description', 2000, false);
    $isDailySale = catalogFlag('is_daily_sale');
    $isOrderable = catalogFlag('is_orderable');
    $isActive = catalogFlag('is_active');
    $initialQuantity = $id === null
        ? catalogNumber($_POST['initial_quantity'] ?? null, 0, STOCK_MAX_QUANTITY)
        : null;
    $createDate = $id === null ? ($_POST['stock_date'] ?? stockDateToday()) : null;
    if ($id === null && !isStockDate($createDate)) {
        throw new InvalidArgumentException('Tanggal stok WITA tidak valid.');
    }
    $photo = storeProductImage($_FILES['photo'] ?? null);
    $oldPhoto = null;

    try {
        $pdo->beginTransaction();
        if ($id === null) {
            $pdo->prepare('INSERT INTO products (category_id, name, description, unit, price, is_daily_sale, is_orderable, is_active, image_path, create_request_key)
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)')->execute([
                $categoryId, $name, $description, 'pcs', $price,
                $isDailySale, $isOrderable, $isActive, $photo, $requestKey,
            ]);
            writeDailyStock($pdo, (int) $pdo->lastInsertId(), $createDate, $initialQuantity, $actor, 'Stok awal saat produk dibuat.');
        } else {
            // Match POS: lock the product before its daily stock.
            $lock = $pdo->prepare('SELECT image_path FROM products WHERE id = ? FOR UPDATE');
            $lock->execute([$id]);
            $product = $lock->fetch();
            if (!$product) {
                throw new InvalidArgumentException('Produk tidak ditemukan.');
            }
            $oldPhoto = $product['image_path'];
            $pdo->prepare('UPDATE products SET category_id = ?, name = ?, description = ?, price = ?,
                           is_daily_sale = ?, is_orderable = ?, is_active = ?, image_path = ? WHERE id = ?')
                ->execute([
                    $categoryId, $name, $description, $price, $isDailySale,
                    $isOrderable, $isActive, $photo ?? $oldPhoto, $id,
                ]);
            updateProductStock($pdo, $id, $actor, $isDailySale && $isActive);
        }
        $pdo->commit();
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        removeProductImage($photo);
        if ($requestKey !== null && $error instanceof PDOException
            && (int) ($error->errorInfo[1] ?? 0) === 1062 && productCreateRequestExists($pdo, $requestKey)) {
            return $alreadySaved;
        }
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

function writeDailyStock(PDO $pdo, int $productId, string $date, int $quantity, int $actor, string $reason, ?array $stock = null, int $used = 0): void
{
    $remaining = $quantity - $used;
    if ($stock === null) {
        $pdo->prepare('INSERT INTO daily_product_stocks (product_id, stock_date, quantity_initial, quantity_remaining)
                       VALUES (?, ?, ?, ?)')->execute([$productId, $date, $quantity, $remaining]);
        $stockId = $pdo->lastInsertId();
    } else {
        $stockId = $stock['id'];
        $pdo->prepare('UPDATE daily_product_stocks SET quantity_initial = ?, quantity_remaining = ? WHERE id = ?')
            ->execute([$quantity, $remaining, $stockId]);
    }
    $previous = $stock === null ? null : (int) $stock['quantity_remaining'];
    recordStockAdjustment($pdo, $stockId, $actor, $previous, $remaining, $reason);
}

function usedDailyStock(PDO $pdo, int $productId, string $date, int|string|null $stockId): int
{
    $start = new DateTimeImmutable($date, new DateTimeZone('Asia/Makassar'));
    $utc = new DateTimeZone('UTC');
    // Intraday allocation is recorded separately from payment and uses the stock row for the original WITA date.
    try {
        $query = $pdo->prepare("SELECT
            COALESCE((SELECT SUM(i.quantity)
                FROM sales_transaction_items i JOIN sales_transactions t ON t.id = i.sales_transaction_id
                WHERE i.product_id = ? AND t.sold_at >= ? AND t.sold_at < ?
                    AND t.status = 'completed' AND t.order_id IS NULL), 0)
            + COALESCE((SELECT SUM(previous_quantity - new_quantity)
                FROM stock_adjustment_logs
                WHERE stock_id = ? AND reason REGEXP ?
                    AND previous_quantity > new_quantity), 0)");
        $query->execute([
            $productId,
            $start->setTimezone($utc)->format('Y-m-d H:i:s'),
            $start->modify('+1 day')->setTimezone($utc)->format('Y-m-d H:i:s'),
            $stockId,
            '^Konfirmasi pesanan intraday ' . INTRADAY_ORDER_NUMBER_PATTERN . '[.]$',
        ]);
    } catch (PDOException $error) {
        if (in_array((int) ($error->errorInfo[1] ?? 0), [1142, 1143], true)) {
            throw new InvalidArgumentException('Izin baca riwayat stok belum tersedia. Hubungi pengelola database.', 0, $error);
        }
        throw $error;
    }
    return (int) $query->fetchColumn();
}

function updateProductStock(PDO $pdo, int $productId, int $actor, bool $eligible): void
{
    $date = $_POST['stock_date'] ?? null;
    $quantityInput = $_POST['initial_quantity'] ?? null;
    $expectedInput = $_POST['expected_initial_quantity'] ?? null;
    if ($quantityInput === null && $expectedInput === null) {
        return;
    }
    if (!isStockDate($date)) {
        throw new InvalidArgumentException('Tanggal stok WITA tidak valid.');
    }
    $expected = $expectedInput === '' ? null : catalogNumber($expectedInput, 0, STOCK_MAX_QUANTITY);
    $quantity = $quantityInput === '' && $expected === null
        ? null
        : catalogNumber($quantityInput, 0, STOCK_MAX_QUANTITY);
    if ($quantity === $expected) {
        return;
    }
    if (!$eligible) {
        throw new InvalidArgumentException('Stok hanya dapat diatur untuk produk Penjualan yang aktif.');
    }
    $stock = productDailyStock($pdo, $productId, $date, lock: true);
    $previous = $stock === null ? null : (int) $stock['quantity_initial'];
    if ($previous !== $expected) {
        throw new InvalidArgumentException('Jumlah sudah diubah. Periksa data terbaru sebelum menyimpan lagi.');
    }
    $used = usedDailyStock($pdo, $productId, $date, $stock['id'] ?? null);
    if ($quantity < $used) {
        throw new InvalidArgumentException("Jumlah tidak boleh kurang dari stok yang sudah digunakan ($used pcs).");
    }
    $reason = $previous === null ? 'Jumlah stok harian dicatat.' : "Jumlah stok tercatat diubah dari $previous menjadi $quantity pcs.";
    writeDailyStock($pdo, $productId, $date, $quantity, $actor, $reason, $stock, $used);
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
            'product_save' => saveProduct($pdo, $actor),
            'product_deactivate' => deactivateProduct($pdo),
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
    if ($action === 'product_save' && isStockDate($_POST['stock_date'] ?? null)) {
        $date = $_POST['stock_date'];
    }
    redirectTo('kelola_produk.php?' . http_build_query(['tanggal' => $date]));
}
