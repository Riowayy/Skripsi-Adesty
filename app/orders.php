<?php

declare(strict_types=1);

require_once __DIR__ . '/catalog.php';
require_once __DIR__ . '/email-outbox.php';

const ORDER_FULFILLMENT_METHODS = ['pickup', 'delivery'];

const ORDER_MAX_QUANTITY = 10000;
const ORDER_MAX_ITEMS = 100;

function orderText(array $input, string $field, int $max, string $label, bool $required = true): string
{
    $value = $input[$field] ?? '';
    $text = is_string($value) ? trim($value) : '';
    if (!is_string($value) || ($required && $text === '') || preg_match('/\A[^\x00]{0,' . $max . '}\z/us', $text) !== 1) {
        throw new DomainException($label . ' tidak valid (maksimal ' . $max . ' karakter).', 422);
    }
    return $text;
}

function orderCoordinates(string $value): array
{
    if (!preg_match('/\A(-?\d{1,3}(?:\.\d{1,7})?)\s*,\s*(-?\d{1,3}(?:\.\d{1,7})?)\z/', $value, $parts)
        || abs((float) $parts[1]) > 90 || abs((float) $parts[2]) > 180) {
        throw new DomainException('Geotag tidak valid. Pilih titik pada peta atau isi lintang, bujur.', 422);
    }
    return [number_format((float) $parts[1], 7, '.', ''), number_format((float) $parts[2], 7, '.', '')];
}

function orderQuantities(string $serialized): array
{
    $items = json_decode($serialized, true, 5);
    if (!is_array($items) || !array_is_list($items) || !$items || count($items) > ORDER_MAX_ITEMS) {
        throw new DomainException('Tambahkan minimal satu jenis kue ke ringkasan pesanan.', 422);
    }
    $quantities = [];
    foreach ($items as $item) {
        $id = $item['id'] ?? null;
        $qty = $item['quantity'] ?? null;
        if (!is_string($id) || !preg_match('/\A[1-9][0-9]{0,18}\z/', $id) || (string) (int) $id !== $id
            || !is_int($qty) || $qty < 1 || $qty > ORDER_MAX_QUANTITY || isset($quantities[$id])) {
            throw new DomainException('Produk atau jumlah kue tidak valid.', 422);
        }
        $quantities[$id] = $qty;
    }
    ksort($quantities);
    return $quantities;
}

function orderDraft(array $input, string $sessionToken): array
{
    $key = $input['draft'] ?? null;
    if (!is_string($key) || !preg_match('/\A[0-9a-f]{64}\z/', $key)) {
        throw new DomainException('Form pesanan sudah tidak valid. Muat ulang halaman.', 422);
    }
    $fulfillment = $input['metode_pengambilan'] ?? null;
    if (!in_array($fulfillment, ORDER_FULFILLMENT_METHODS, true)) {
        throw new DomainException('Pilih metode penerimaan pesanan yang valid.', 422);
    }
    $payment = $input['metode_pembayaran'] ?? null;
    if (!in_array($payment, ['cash', 'qris'], true)) {
        throw new DomainException('Pilih metode pembayaran Tunai atau QRIS.', 422);
    }
    $timing = $input['waktu_pembayaran'] ?? null;
    if (!in_array($timing, ['submission', 'pickup'], true)) {
        throw new DomainException('Pilih waktu pembayaran saat pengajuan atau saat pengambilan.', 422);
    }
    $email = orderText($input, 'email_pemesan', 254, 'Email');
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        throw new DomainException('Masukkan alamat email yang valid.', 422);
    }
    $date = $input['jadwal_tanggal'] ?? null;
    $time = $input['jadwal_jam'] ?? null;
    if (!isStockDate($date) || !is_string($time) || !preg_match('/\A(?:[01][0-9]|2[0-3]):[0-5][0-9]\z/', $time)) {
        throw new DomainException('Pilih tanggal dan jam pesanan yang valid dalam WITA.', 422);
    }
    $scheduled = new DateTimeImmutable("$date $time", new DateTimeZone('Asia/Makassar'));
    [$latitude, $longitude] = orderCoordinates(orderText($input, 'geotag', 32, 'Geotag'));
    $notes = orderText($input, 'catatan_pesanan', 1000, 'Catatan', false);
    $fields = [
        'customer_name' => orderText($input, 'nama_pemesan', 120, 'Nama pemesan'),
        'customer_email' => $email,
        'address' => orderText($input, 'alamat_lengkap', 1000, 'Alamat lengkap'),
        'latitude' => $latitude,
        'longitude' => $longitude,
        'scheduled_at' => $scheduled->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s'),
        'fulfillment_method' => $fulfillment,
        'payment_method' => $payment,
        'payment_timing' => $timing,
        'notes' => $notes === '' ? null : $notes,
    ];
    $serialized = $input['items'] ?? null;
    return [
        'key' => hash_hmac('sha256', $key, $sessionToken),
        'fields' => $fields,
        'scheduled' => $scheduled,
        'quantities' => orderQuantities(is_string($serialized) && strlen($serialized) <= 8192 ? $serialized : ''),
    ];
}

function existingOrder(PDO $pdo, array $draft): ?array
{
    $stmt = $pdo->prepare('SELECT id, order_no, estimated_total, customer_name, customer_email, address,
        latitude, longitude, scheduled_at, fulfillment_method, payment_method, payment_timing, notes
        FROM orders WHERE idempotency_key = ?');
    $stmt->execute([$draft['key']]);
    $order = $stmt->fetch();
    if (!$order) {
        return null;
    }
    $items = $pdo->prepare('SELECT product_id, quantity FROM order_items WHERE order_id = ? ORDER BY product_id');
    $items->execute([$order['id']]);
    if (array_intersect_key($order, $draft['fields']) !== $draft['fields']
        || array_map('intval', $items->fetchAll(PDO::FETCH_KEY_PAIR)) !== $draft['quantities']) {
        throw new DomainException('Form ini sudah dipakai untuk pengajuan lain. Buka formulir baru.', 409);
    }
    return ['number' => $order['order_no'], 'total' => $order['estimated_total']];
}

function orderPaymentTimingLabel(?string $timing, string $fulfillment = 'pickup'): string
{
    return match ($timing) {
        'submission' => 'Saat Pengajuan',
        'pickup' => $fulfillment === 'delivery' ? 'Saat Diterima' : 'Saat Pengambilan',
        default => 'Belum tercatat',
    };
}

function orderEmailDetails(array $order, DateTimeImmutable $schedule): array
{
    $fulfillment = $order['fulfillment_method'];
    return [
        'Nomor pesanan' => $order['order_no'],
        'Nama pelanggan' => $order['customer_name'],
        'Jadwal' => $schedule->format('d/m/Y H.i') . ' WITA',
        'Metode penerimaan' => $fulfillment === 'delivery' ? 'Diantar ke Alamat' : 'Diambil di Toko',
        'Metode pembayaran' => $order['payment_method'] === 'qris' ? 'QRIS' : 'Tunai',
        'Waktu pembayaran' => orderPaymentTimingLabel($order['payment_timing'], $fulfillment),
        'Estimasi total' => rupiah($order['estimated_total']),
    ];
}

function staffOrderEmailActions(string $kind, array $order, mixed $publicUrl): array
{
    $actions = [];
    if (is_string($publicUrl) && filter_var($publicUrl = trim($publicUrl), FILTER_VALIDATE_URL)) {
        $parts = parse_url($publicUrl);
        $host = strtolower(rtrim($parts['host'] ?? '', '.'));
        if (strtolower($parts['scheme'] ?? '') === 'https'
            && preg_match('/\.[a-z][a-z0-9-]*\z/', $host)
            && !preg_match('/\.(?:localhost|local|internal|lan|test|invalid|example|onion)\z/', $host)
            && !isset($parts['user']) && !isset($parts['pass']) && !isset($parts['query']) && !isset($parts['fragment'])) {
            $route = $kind === 'intraday' ? 'kasir/pesanan_harian.php' : 'dashboard%20owner/kelola_pesanan.php';
            $actions['Buka Aplikasi'] = rtrim($publicUrl, '/') . '/' . $route;
        }
    }

    try {
        [$latitude, $longitude] = orderCoordinates(($order['latitude'] ?? '') . ',' . ($order['longitude'] ?? ''));
        $actions['Lihat Google Maps'] = 'https://www.google.com/maps/dir/?' . http_build_query([
            'api' => 1,
            'destination' => "$latitude,$longitude",
            'dir_action' => 'navigate',
        ]);
    } catch (DomainException) {
        // A missing or invalid geotag has no usable destination.
    }

    return $actions;
}

function queueNewOrderEmails(
    PDO $pdo,
    string $orderId,
    string $kind,
    string $number,
    array $draft,
    array $items,
    string $estimatedTotal
): array {
    $config = berkatConfig();
    $mail = $config['mail'] ?? [];
    if (($mail['order_notifications_enabled'] ?? false) !== true) {
        return [];
    }

    $fields = $draft['fields'];
    $details = orderEmailDetails($fields + ['order_no' => $number, 'estimated_total' => $estimatedTotal], $draft['scheduled']);
    $items = array_map(static fn (array $item): array => [
        'name' => $item[1], 'unit' => $item[2], 'quantity' => $item[4],
    ], $items);

    $ids = [];
    $staff = $kind === 'intraday' ? 'cashier' : 'owner';
    $recipient = $mail[$staff . '_email'] ?? null;
    if (is_string($recipient) && strlen(trim($recipient)) <= 254 && filter_var(trim($recipient), FILTER_VALIDATE_EMAIL)) {
        $title = $kind === 'intraday' ? 'Pesanan intraday baru' : 'Pesanan terjadwal baru';
        [$html, $text] = renderOrderEmail($title, 'Pesanan baru menunggu pemeriksaan toko.', $details, $items,
            staffOrderEmailActions($kind, $fields, $config['public_app_url'] ?? null));
        $ids[] = queueOrderEmail($pdo, $orderId, $staff . '_new_order', $recipient, 'Pesanan baru ' . $number,
            $html, $text);
    } else {
        error_log('[Berkat Ikhtiar] Alamat penerima notifikasi petugas belum valid.');
    }

    [$html, $text] = renderOrderEmail('Pengajuan diterima',
        'Terima kasih atas pengajuan pesanan Anda. Pesanan masih menunggu pemeriksaan toko.', $details, $items);
    $ids[] = queueOrderEmail($pdo, $orderId, 'customer_order_received', $fields['customer_email'],
        'Pengajuan diterima ' . $number, $html, $text);
    return $ids;
}

function saveOrder(PDO $pdo, array $draft): array
{
    $existing = existingOrder($pdo, $draft);
    if ($existing !== null) {
        return $existing;
    }
    if (!consumeRequestAttempt('public-order:', 12, 15)) {
        throw new DomainException('Terlalu banyak pengajuan. Coba lagi dalam 15 menit.', 429);
    }

    $scheduled = $draft['scheduled'];
    $date = $scheduled->format('Y-m-d');
    $today = stockDateToday();
    $intraday = $date === $today;
    $pdo->beginTransaction();
    try {
        $products = $pdo->prepare('SELECT name, unit, price, is_daily_sale, is_orderable FROM products
            WHERE id = ? AND is_active = 1 LOCK IN SHARE MODE');
        $stock = $intraday ? $pdo->prepare('SELECT quantity_remaining FROM daily_product_stocks
            WHERE product_id = ? AND stock_date = ? LOCK IN SHARE MODE') : null;
        $items = [];
        $total = 0;
        // Match the product-first, ascending ID lock order used by POS and stock updates.
        foreach ($draft['quantities'] as $id => $quantity) {
            $products->execute([$id]);
            $product = $products->fetch();
            if (!$product || (!$product['is_orderable'] && !$product['is_daily_sale'])) {
                throw new DomainException('Ada kue yang sudah tidak tersedia untuk dipesan. Periksa ringkasan pesanan.', 409);
            }
            if (!$intraday && !$product['is_orderable']) {
                throw new DomainException($product['name'] . ' hanya tersedia untuk pemesanan hari ini.', 409);
            }
            if ($stock !== null && $product['is_daily_sale']) {
                $stock->execute([$id, $today]);
                $remaining = (int) $stock->fetchColumn();
                if ($quantity > $remaining) {
                    throw new DomainException('Stok ' . $product['name'] . ' tidak mencukupi. Tersedia '
                        . $remaining . ' ' . $product['unit'] . '. Silakan kurangi jumlah pesanan.', 409);
                }
            }
            $price = moneyCents($product['price']);
            if ($price === null || $price > intdiv(MONEY_MAX_CENTS - $total, $quantity)) {
                throw new DomainException('Estimasi total melebihi batas pengajuan.', 422);
            }
            $subtotal = $price * $quantity;
            $total += $subtotal;
            $items[] = [$id, $product['name'], $product['unit'], $product['price'], $quantity, decimalMoney($subtotal)];
        }
        $now = new DateTimeImmutable('now', new DateTimeZone('Asia/Makassar'));
        if ($scheduled < $now) {
            throw new DomainException('Jadwal pesanan tidak boleh sudah lewat (WITA).', 422);
        }
        if ($intraday !== ($date === $now->format('Y-m-d'))) {
            throw new DomainException('Tanggal WITA sudah berganti. Periksa kembali jadwal dan stok pesanan.', 409);
        }
        $kind = $intraday ? 'intraday' : 'scheduled';
        $number = 'PSN-' . $now->format('Ymd') . '-' . strtoupper(bin2hex(random_bytes(8)));
        $header = $pdo->prepare("INSERT INTO orders (customer_name, customer_email, address, latitude, longitude,
            scheduled_at, fulfillment_method, payment_method, payment_timing, notes, order_no, order_placed_at, order_kind,
            estimated_total, idempotency_key, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'submitted')");
        $estimatedTotal = decimalMoney($total);
        $header->execute([...array_values($draft['fields']), $number,
            $now->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s'), $kind, $estimatedTotal, $draft['key']]);
        $id = $pdo->lastInsertId();
        $item = $pdo->prepare('INSERT INTO order_items
            (order_id, product_id, product_name_snapshot, unit_snapshot, unit_price, quantity, subtotal) VALUES (?, ?, ?, ?, ?, ?, ?)');
        foreach ($items as $values) {
            $item->execute([$id, ...$values]);
        }
        $log = $pdo->prepare("INSERT INTO order_status_logs (order_id, to_status) VALUES (?, 'submitted')");
        $log->execute([$id]);
        $emailIds = queueNewOrderEmails($pdo, $id, $kind, $number, $draft, $items, $estimatedTotal);
        $pdo->commit();
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($error instanceof DomainException
            || ($error instanceof PDOException && (int) ($error->errorInfo[1] ?? 0) === 1062)) {
            $existing = existingOrder($pdo, $draft);
            if ($existing !== null) {
                return $existing;
            }
        }
        throw $error;
    }

    foreach ($emailIds as $emailId) {
        syncOrderEmail($pdo, $emailId);
    }
    return ['number' => $number, 'total' => $estimatedTotal];
}
