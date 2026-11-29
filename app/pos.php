<?php

declare(strict_types=1);

require_once __DIR__ . '/catalog.php';
require_once __DIR__ . '/pos-qris-proof.php';
require_once __DIR__ . '/google-sheets-sync.php';

final class PosSaleNotSaved extends RuntimeException
{
}

function posProducts(PDO $pdo, string $date): array
{
    $query = $pdo->prepare('SELECT p.id, p.name, p.unit, p.price, p.image_path, s.quantity_remaining
        FROM daily_product_stocks s JOIN products p ON p.id = s.product_id
        WHERE s.stock_date = ? AND s.quantity_remaining > 0 AND p.is_active = 1 AND p.is_daily_sale = 1
        ORDER BY p.name, p.id');
    $query->execute([$date]);
    return $query->fetchAll();
}

function posSalesToday(PDO $pdo, string $date): array
{
    $start = new DateTimeImmutable($date, new DateTimeZone('Asia/Makassar'));
    $utc = new DateTimeZone('UTC');
    $query = $pdo->prepare("SELECT t.transaction_no, t.cashier_id, t.payment_method, t.total, t.sold_at,
            (SELECT SUM(i.quantity) FROM sales_transaction_items i WHERE i.sales_transaction_id = t.id) AS quantity
        FROM sales_transactions t
        WHERE t.sold_at >= ? AND t.sold_at < ? AND t.status = 'completed' AND t.order_id IS NULL
        ORDER BY t.sold_at DESC, t.id DESC");
    $query->execute([
        $start->setTimezone($utc)->format('Y-m-d H:i:s'),
        $start->modify('+1 day')->setTimezone($utc)->format('Y-m-d H:i:s'),
    ]);
    return $query->fetchAll();
}

function posCents(mixed $amount): int
{
    $cents = is_string($amount) ? moneyCents($amount) : null;
    if ($cents === null) {
        throw new DomainException('Nominal pembayaran tidak valid.', 422);
    }
    return $cents;
}

function posDraft(array $data): array
{
    $key = $data['key'] ?? null;
    $date = $data['date'] ?? null;
    $method = $data['method'] ?? null;
    $lines = $data['items'] ?? null;
    if (!is_string($key) || !preg_match('/\A[0-9a-f]{64}\z/', $key) || !isStockDate($date)
        || !in_array($method, ['cash', 'qris'], true) || !is_array($lines) || !array_is_list($lines)
        || count($lines) < 1 || count($lines) > 100) {
        throw new DomainException('Data transaksi tidak valid. Periksa keranjang dan metode pembayaran.', 422);
    }
    if ($method === 'qris' && ($data['qris_confirmed'] ?? null) !== true) {
        throw new DomainException('Konfirmasi penerimaan QRIS setelah memeriksa pembayaran di toko.', 422);
    }
    if ($method === 'cash' && isset($data['qris_proof'])) {
        throw new DomainException('Bukti kamera hanya digunakan untuk transaksi QRIS.', 422);
    }
    $items = [];
    foreach ($lines as $line) {
        $id = $line['id'] ?? null;
        $quantity = $line['quantity'] ?? null;
        if (!is_string($id) || !preg_match('/\A[1-9][0-9]{0,18}\z/', $id) || (string) (int) $id !== $id
            || !is_int($quantity) || $quantity < 1 || $quantity > 4294967295 || isset($items[$id])) {
            throw new DomainException('Produk atau jumlah dalam keranjang tidak valid.', 422);
        }
        $items[$id] = $quantity;
    }
    ksort($items);

    return [
        'key' => $key,
        'date' => $date,
        'method' => $method,
        'items' => $items,
        'quoted_total' => posCents($data['quoted_total'] ?? null),
        'received' => $method === 'cash' ? posCents($data['received'] ?? null) : null,
        'proof' => $method === 'qris' ? posQrisProof($data['qris_proof'] ?? null) : null,
    ];
}

function posExistingSale(PDO $pdo, array $draft, int $cashier): ?array
{
    $query = $pdo->prepare('SELECT id, cashier_id, transaction_no, payment_method, sold_at, total,
        amount_received, change_amount FROM sales_transactions WHERE idempotency_key = ?');
    $query->execute([$draft['key']]);
    $sale = $query->fetch();
    if (!$sale) {
        return null;
    }
    $soldDate = (new DateTimeImmutable($sale['sold_at'], new DateTimeZone('UTC')))
        ->setTimezone(new DateTimeZone('Asia/Makassar'))->format('Y-m-d');
    if ((int) $sale['cashier_id'] !== $cashier || $soldDate !== $draft['date']
        || $sale['payment_method'] !== $draft['method'] || posCents($sale['total']) !== $draft['quoted_total']
        || ($sale['amount_received'] === null ? null : posCents($sale['amount_received'])) !== $draft['received']) {
        throw new DomainException('Kunci transaksi sudah digunakan untuk pembayaran lain.', 409);
    }
    $query = $pdo->prepare('SELECT product_id, quantity FROM sales_transaction_items WHERE sales_transaction_id = ?');
    $query->execute([$sale['id']]);
    $items = array_map('intval', $query->fetchAll(PDO::FETCH_KEY_PAIR));
    ksort($items);
    if ($items !== $draft['items']) {
        throw new DomainException('Kunci transaksi sudah digunakan untuk keranjang lain.', 409);
    }
    if ($draft['proof'] !== null) {
        $proof = $pdo->prepare('SELECT content_sha256 FROM qris_payment_proofs WHERE sales_transaction_id = ?');
        $proof->execute([$sale['id']]);
        if ($proof->fetchColumn() !== $draft['proof']['hash']) {
            throw new DomainException('Transaksi sudah tercatat dan bukti QRIS tidak cocok. Periksa daftar transaksi.', 409);
        }
    }
    return [
        'number' => $sale['transaction_no'],
        'total' => $sale['total'],
        'change' => $sale['change_amount'],
    ];
}

function posLockItems(PDO $pdo, array $draft): array
{
    $product = $pdo->prepare('SELECT name, unit, price FROM products
        WHERE id = ? AND is_active = 1 AND is_daily_sale = 1 FOR UPDATE');
    $stock = $pdo->prepare('SELECT id, quantity_remaining FROM daily_product_stocks
        WHERE product_id = ? AND stock_date = ? FOR UPDATE');
    $items = [];
    $total = 0;
    // Lock product before stock, in ascending product order, as in owner stock corrections.
    foreach ($draft['items'] as $id => $quantity) {
        $product->execute([$id]);
        $row = $product->fetch();
        if (!$row) {
            throw new DomainException('Produk sudah tidak tersedia untuk penjualan. Muat ulang halaman.', 409);
        }
        $stock->execute([$id, $draft['date']]);
        $available = $stock->fetch();
        if (!$available || (int) $available['quantity_remaining'] < $quantity) {
            throw new DomainException('Stok ' . $row['name'] . ' tidak cukup. Muat ulang halaman.', 409);
        }
        $price = posCents($row['price']);
        if ($price > intdiv(MONEY_MAX_CENTS - $total, $quantity)) {
            throw new DomainException('Total melebihi batas transaksi.', 422);
        }
        $subtotal = $price * $quantity;
        $total += $subtotal;
        $items[$id] = $row + ['stock_id' => $available['id'], 'quantity' => $quantity, 'subtotal' => decimalMoney($subtotal)];
    }
    return [$items, $total];
}

function posSaveSale(PDO $pdo, array $draft, int $cashier): array
{
    $existing = posExistingSale($pdo, $draft, $cashier);
    if ($existing !== null) {
        return $existing;
    }
    $proofPath = null;
    $writingOutbox = false;
    $committing = false;
    $pdo->beginTransaction();
    try {
        if ($draft['date'] !== stockDateToday()) {
            throw new DomainException('Tanggal penjualan sudah berganti. Muat ulang halaman.', 409);
        }
        [$items, $total] = posLockItems($pdo, $draft);
        if ($total !== $draft['quoted_total']) {
            throw new DomainException('Harga produk sudah berubah. Muat ulang halaman dan periksa total pembayaran.', 409);
        }
        $received = $draft['received'];
        if ($received !== null && $received < $total) {
            throw new DomainException('Uang pembeli kurang dari total pembayaran.', 422);
        }
        $change = $received === null ? null : decimalMoney($received - $total);
        $now = new DateTimeImmutable('now', new DateTimeZone('Asia/Makassar'));
        if ($draft['date'] !== $now->format('Y-m-d')) {
            throw new DomainException('Tanggal penjualan sudah berganti. Muat ulang halaman.', 409);
        }
        $number = 'TRX-' . $now->format('Ymd') . '-' . strtoupper(bin2hex(random_bytes(8)));
        $header = $pdo->prepare("INSERT INTO sales_transactions
            (transaction_no, cashier_id, payment_method, total, amount_received, change_amount, sold_at, status, idempotency_key)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'completed', ?)");
        $header->execute([
            $number, $cashier, $draft['method'], decimalMoney($total),
            $received === null ? null : decimalMoney($received), $change,
            $now->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s'), $draft['key'],
        ]);
        $saleId = $pdo->lastInsertId();
        $item = $pdo->prepare('INSERT INTO sales_transaction_items
            (sales_transaction_id, product_id, product_name_snapshot, unit_snapshot, unit_price, quantity, subtotal)
            VALUES (?, ?, ?, ?, ?, ?, ?)');
        $decrement = $pdo->prepare('UPDATE daily_product_stocks SET quantity_remaining = quantity_remaining - ?
            WHERE id = ? AND quantity_remaining >= ?');
        foreach ($items as $id => $line) {
            $item->execute([$saleId, $id, $line['name'], $line['unit'], $line['price'], $line['quantity'], $line['subtotal']]);
            $decrement->execute([$line['quantity'], $line['stock_id'], $line['quantity']]);
            if ($decrement->rowCount() !== 1) {
                throw new DomainException('Stok berubah. Muat ulang halaman sebelum mencoba lagi.', 409);
            }
        }
        if ($draft['proof'] !== null) {
            $proof = $draft['proof'];
            $proofPath = writeQrisProofFile($proof);
            $pdo->prepare('INSERT INTO qris_payment_proofs
                (sales_transaction_id, cashier_id, file_name, mime_type, content_sha256, created_at)
                VALUES (?, ?, ?, ?, ?, UTC_TIMESTAMP())')
                ->execute([$saleId, $cashier, basename($proofPath), $proof['mime'], $proof['hash']]);
        }
        $writingOutbox = true;
        queueGoogleSheetsSale($pdo, $saleId);
        $committing = true;
        $pdo->commit();
    } catch (Throwable $error) {
        $rolledBack = $pdo->inTransaction() && $pdo->rollBack();
        // If the commit outcome is unknown, keep the file in case the row was committed.
        if ($proofPath !== null && (!$committing || $rolledBack)) {
            removeQrisProofFile($proofPath);
        }
        $outboxError = $writingOutbox && !$committing && $error instanceof PDOException;
        if ($outboxError) {
            error_log('[Berkat Ikhtiar] POS outbox: gagal INSERT google_sheets_sync_outbox; kode MariaDB '
                . (int) ($error->errorInfo[1] ?? 0) . '.');
        }
        // Another request may have committed this key while this request waited for locks.
        if ($outboxError || $error instanceof DomainException
            || ($error instanceof PDOException && in_array((int) ($error->errorInfo[1] ?? 0), [1062, 1205, 1213], true))) {
            $existing = posExistingSale($pdo, $draft, $cashier);
            if ($existing !== null) {
                return $existing;
            }
        }
        if (!$committing && $rolledBack) {
            if ($outboxError) {
                throw new PosSaleNotSaved(
                    'Transaksi tidak tersimpan. Pencatatan sinkronisasi belum tersedia. Hubungi Pemilik sebelum mencoba lagi.',
                    503
                );
            }
            if ($error instanceof DomainException) {
                throw new PosSaleNotSaved($error->getMessage(), $error->getCode());
            }
        }
        throw $error;
    }
    syncGoogleSheetsSale($pdo, $saleId);
    return ['number' => $number, 'total' => decimalMoney($total), 'change' => $change];
}
