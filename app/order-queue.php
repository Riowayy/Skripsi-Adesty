<?php

declare(strict_types=1);

require_once __DIR__ . '/orders.php';
require_once __DIR__ . '/order-payments.php';

const ORDER_TRANSITIONS = [
    'submitted' => ['processing', 'Konfirmasi & Proses'],
    'processing' => ['ready', 'Tandai Siap Diambil'],
    'ready' => ['handed_over', 'Konfirmasi Penyerahan'],
];

function orderStatusLabel(string $status, string $kind, string $fulfillment = 'pickup'): string
{
    return match ($status) {
        'submitted' => 'Menunggu Pemeriksaan',
        'processing' => 'Diproses',
        'ready' => $fulfillment === 'delivery' ? 'Siap Diantar' : ($kind === 'intraday' ? 'Siap Diambil' : 'Selesai'),
        'handed_over' => $fulfillment === 'delivery' ? 'Sudah Diantar' : ($kind === 'intraday' ? 'Selesai Diambil' : 'Diambil'),
    };
}

function orderLocalTime(string $utc): DateTimeImmutable
{
    return (new DateTimeImmutable($utc, new DateTimeZone('UTC')))->setTimezone(new DateTimeZone('Asia/Makassar'));
}

function orderQueueScope(string $kind, bool $visibleOnly = false): array
{
    $where = 'o.order_kind = ?';
    $args = [$kind];
    $handedOver = "o.fulfillment_method IN ('pickup', 'delivery') AND p.id IS NULL";
    if ($kind === 'intraday') {
        $start = new DateTimeImmutable('today', new DateTimeZone('Asia/Makassar'));
        $utc = new DateTimeZone('UTC');
        $where .= ' AND o.scheduled_at < ?';
        $args[] = $start->modify('+1 day')->setTimezone($utc)->format('Y-m-d H:i:s');
        if ($visibleOnly) {
            $handedOver = "o.scheduled_at >= ? OR ($handedOver)";
            $args[] = $start->setTimezone($utc)->format('Y-m-d H:i:s');
        }
    }
    if ($visibleOnly) {
        $where .= " AND (o.status IN ('submitted', 'processing', 'ready')
            OR (o.status = 'handed_over' AND ($handedOver)))";
    }
    return [$where, $args];
}

function orderHistoryFilters(array $input): array
{
    $currentMonth = substr(stockDateToday(), 0, 7);
    $month = $input['bulan'] ?? '';
    $search = $input['cari'] ?? '';
    if (!is_string($month) || ($month !== '' && !preg_match('/\A\d{4}-(0[1-9]|1[0-2])\z/', $month))
        || !is_string($search)) {
        rejectAuthRequest(400, 'Filter riwayat tidak valid.');
    }
    return [$month === '' ? $currentMonth : $month, trim(mb_substr($search, 0, 120)), $currentMonth];
}

function orderHistoryMatches(array $order, string $search): bool
{
    return $search === '' || str_contains(mb_strtolower($order['order_no'] . ' ' . $order['customer_name']), mb_strtolower($search));
}

function orderQueue(string $kind, ?string $number = null, bool $history = false, ?string $historyMonth = null): array
{
    $query = 'SELECT o.id, o.order_no, o.customer_name, o.order_placed_at, o.scheduled_at, o.status, i.product_name_snapshot,
            o.fulfillment_method, i.unit_snapshot, i.quantity, i.unit_price, i.subtotal, p.transaction_no AS payment_sale';
    if ($number !== null) {
        $query .= ', o.customer_email, o.customer_phone, o.address, o.latitude, o.longitude, o.notes,
            o.payment_method, o.payment_timing, o.estimated_total, p.sold_at AS paid_at';
    }
    $from = " FROM orders o JOIN order_items i ON i.order_id = o.id
        LEFT JOIN sales_transactions p ON p.order_id = o.id AND p.status = 'completed'";
    [$where, $args] = $history ? ['o.order_kind = ?', [$kind]] : orderQueueScope($kind, visibleOnly: true);
    if ($history) {
        $query .= ', h.handed_at';
        if ($number === null) {
            $query .= ', o.estimated_total';
        }
        $from .= " JOIN (SELECT order_id, MAX(created_at) AS handed_at FROM order_status_logs
            WHERE to_status = 'handed_over' GROUP BY order_id) h ON h.order_id = o.id";
        $where .= " AND o.status = 'handed_over'";
        if ($historyMonth !== null) {
            $start = new DateTimeImmutable($historyMonth . '-01', new DateTimeZone('Asia/Makassar'));
            $utc = new DateTimeZone('UTC');
            $where .= ' AND h.handed_at >= ? AND h.handed_at < ?';
            $args[] = $start->setTimezone($utc)->format('Y-m-d H:i:s');
            $args[] = $start->modify('+1 month')->setTimezone($utc)->format('Y-m-d H:i:s');
        }
    }
    if ($number !== null) {
        $where .= ' AND o.order_no = ?';
        $args[] = $number;
    }
    $sort = $history ? 'h.handed_at DESC, o.id DESC, i.id' : 'o.scheduled_at, o.id, i.id';
    $stmt = database()->prepare($query . $from . ' WHERE ' . $where . ' ORDER BY ' . $sort);
    $stmt->execute($args);
    $orders = [];
    foreach ($stmt as $row) {
        $id = $row['id'];
        $item = [
            'name' => $row['product_name_snapshot'],
            'quantity' => (int) $row['quantity'] . ' ' . $row['unit_snapshot'],
            'price' => rupiah($row['unit_price']),
            'subtotal' => rupiah($row['subtotal']),
        ];
        if (!isset($orders[$id])) {
            $orders[$id] = array_diff_key($row, array_flip(['product_name_snapshot', 'unit_snapshot', 'quantity', 'unit_price', 'subtotal']));
            $orders[$id]['items'] = [];
        }
        $orders[$id]['items'][] = $item;
    }
    return array_values($orders);
}

function changeOrderStatus(string $kind, int $actor, array $input): void
{
    $number = $input['order_no'] ?? null;
    $from = $input['from_status'] ?? null;
    $to = $input['to_status'] ?? null;
    if (!validOrderNumber($number) || !is_string($from) || !isset(ORDER_TRANSITIONS[$from])
        || $to !== ORDER_TRANSITIONS[$from][0]) {
        throw new DomainException('Peralihan status tidak sah.', 422);
    }
    if ($to === 'handed_over' && ($input['handover_confirmed'] ?? null) !== '1') {
        throw new DomainException('Konfirmasi bahwa pesanan sudah diserahkan kepada pelanggan.', 422);
    }
    $pdo = database();
    $pdo->beginTransaction();
    try {
        $order = lockQueuedOrder($pdo, $kind, $number);
        if (!in_array($order['fulfillment_method'], ORDER_FULFILLMENT_METHODS, true)) {
            throw new DomainException('Metode penerimaan pesanan tidak didukung.', 422);
        }
        if ($order['status'] !== $from) {
            throw new DomainException('Status sudah berubah. Tutup detail dan buka kembali daftar.', 409);
        }
        if ($kind === 'intraday' && $from === 'submitted' && $to === 'processing') {
            deductIntradayOrderStock($pdo, (int) $order['id'], orderLocalTime($order['scheduled_at']), $actor, $number);
        }
        $update = $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?');
        $update->execute([$to, $order['id']]);
        $log = $pdo->prepare('INSERT INTO order_status_logs
            (order_id, actor_user_id, from_status, to_status, reason) VALUES (?, ?, ?, ?, ?)');
        $log->execute([$order['id'], $actor, $from, $to,
            $to === 'handed_over' ? 'Penyerahan kepada pelanggan dikonfirmasi.' : null]);
        $emailId = null;
        if ($from === 'processing' && $to === 'ready' && (berkatConfig()['mail']['order_notifications_enabled'] ?? false) === true) {
            $title = $order['fulfillment_method'] === 'delivery' ? 'Siap Diantar' : 'Siap Diambil';
            $items = $pdo->prepare('SELECT product_name_snapshot AS name, unit_snapshot AS unit, quantity
                FROM order_items WHERE order_id = ? ORDER BY id');
            $items->execute([$order['id']]);
            $details = orderEmailDetails($order + ['order_no' => $number], orderLocalTime($order['scheduled_at']));
            [$html, $text] = renderOrderEmail("Pesanan $title", "Pesanan Anda sudah $title sesuai jadwal di bawah ini.",
                $details, $items->fetchAll(), paymentNotice: true);
            $emailId = queueOrderEmail($pdo, $order['id'], 'customer_order_ready', $order['customer_email'],
                "$title — $number", $html, $text);
        }
        $pdo->commit();
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
    if ($emailId !== null) {
        syncOrderEmail($pdo, $emailId);
    }
}

function deductIntradayOrderStock(PDO $pdo, int $orderId, DateTimeImmutable $scheduled, int $actor, string $number): void
{
    $items = $pdo->prepare('SELECT product_id, SUM(quantity) AS quantity,
        MIN(product_name_snapshot) AS name, MIN(unit_snapshot) AS unit
        FROM order_items WHERE order_id = ? GROUP BY product_id ORDER BY product_id');
    $items->execute([$orderId]);
    $product = $pdo->prepare('SELECT is_daily_sale FROM products WHERE id = ? FOR UPDATE');
    $decrement = $pdo->prepare('UPDATE daily_product_stocks SET quantity_remaining = quantity_remaining - ?
        WHERE id = ? AND quantity_remaining >= ?');
    $stockDate = $scheduled->format('Y-m-d');
    $reason = 'Konfirmasi pesanan intraday ' . $number . '.';

    // Match POS by locking each product before its stock, in ascending product ID order.
    foreach ($items->fetchAll() as $item) {
        $productId = (int) $item['product_id'];
        $product->execute([$productId]);
        $daily = $product->fetchColumn();
        if ($daily === false) {
            throw new DomainException('Produk ' . $item['name'] . ' tidak ditemukan. Pesanan belum dapat diproses.', 409);
        }
        if (!(int) $daily) {
            continue;
        }
        $stock = productDailyStock($pdo, $productId, $stockDate, lock: true);
        if ($stock === null) {
            throw new DomainException('Stok ' . $item['name'] . ' untuk jadwal ' . $scheduled->format('d/m/Y')
                . ' WITA belum tercatat. Pesanan belum dapat diproses.', 409);
        }
        $quantity = (int) $item['quantity'];
        $previous = (int) $stock['quantity_remaining'];
        if ($previous < $quantity) {
            throw new DomainException('Stok ' . $item['name'] . ' tidak mencukupi. Tersedia ' . $previous . ' ' . $item['unit']
                . ', sedangkan pesanan membutuhkan ' . $quantity . ' ' . $item['unit'] . '. Pesanan belum dapat diproses.', 409);
        }
        $decrement->execute([$quantity, $stock['id'], $quantity]);
        if ($decrement->rowCount() !== 1) {
            throw new DomainException('Stok ' . $item['name'] . ' berubah. Pesanan belum dapat diproses.', 409);
        }
        recordStockAdjustment($pdo, $stock['id'], $actor, $previous, $previous - $quantity, $reason);
    }
}

function lockQueuedOrder(PDO $pdo, string $kind, string $number): array
{
    // Keep completed orders available to the payment retry even after their row leaves the queue.
    [$where, $args] = orderQueueScope($kind);
    $select = $pdo->prepare("SELECT o.id, o.status, o.scheduled_at, o.fulfillment_method, o.payment_method, o.payment_timing,
            o.estimated_total, o.customer_name, o.customer_email
        FROM orders o WHERE o.order_no = ? AND $where FOR UPDATE");
    $select->execute([$number, ...$args]);
    $order = $select->fetch();
    if (!$order) {
        throw new DomainException('Pesanan tidak ditemukan di antrean ini.', 404);
    }
    return $order;
}

function serveQueuedOrderProof(string $kind, mixed $number): never
{
    if (!validOrderNumber($number)) {
        rejectAuthRequest(404, 'Bukti QRIS tidak tersedia.');
    }
    session_write_close();
    [$where, $args] = orderQueueScope($kind, visibleOnly: true);
    try {
        $stmt = database()->prepare("SELECT proof.file_name, proof.mime_type
            FROM orders o JOIN order_payment_proofs proof ON proof.order_id = o.id
            LEFT JOIN sales_transactions p ON p.order_id = o.id AND p.status = 'completed'
            WHERE o.order_no = ? AND o.payment_method = 'qris' AND o.payment_timing = 'submission' AND $where");
        $stmt->execute([$number, ...$args]);
        $proof = $stmt->fetch() ?: null;
    } catch (PDOException $error) {
        if ((int) ($error->errorInfo[1] ?? 0) !== 1146) {
            throw $error;
        }
        $proof = null;
    }
    serveQrisProof($proof, ORDER_PROOF_FOLDER);
}

function loadOrderQueue(
    string $kind,
    ?int $actor = null,
    bool $history = false,
    ?string $historyMonth = null,
    string $historySearch = ''
): array
{
    $method = $_SERVER['REQUEST_METHOD'];
    if ($method === 'POST' && $actor !== null) {
        if (!hasValidCsrfToken($_POST['csrf_token'] ?? null)) {
            rejectAuthRequest(403, 'Token keamanan tidak valid.');
        }
        session_write_close();
        header('Content-Type: application/json; charset=utf-8');
        try {
            match ($_POST['action'] ?? 'change_status') {
                'change_status' => changeOrderStatus($kind, $actor, $_POST),
                'confirm_payment' => confirmOrderPayment($kind, $actor, $_POST),
                default => throw new DomainException('Aksi pesanan tidak dikenal.', 422),
            };
            echo '{"ok":true}';
        } catch (DomainException $error) {
            http_response_code($error->getCode());
            echo json_encode(['error' => $error->getMessage()], JSON_THROW_ON_ERROR);
        }
        exit;
    }
    if (!in_array($method, ['GET', 'HEAD'], true)) {
        header('Allow: GET, HEAD' . ($actor !== null ? ', POST' : ''));
        rejectAuthRequest(405, 'Metode tidak didukung.');
    }
    if ($actor !== null && isset($_GET['proof'])) {
        serveQueuedOrderProof($kind, $_GET['proof']);
    }
    $invoiceRequested = isset($_GET['invoice']);
    if ($invoiceRequested) {
        header('Cache-Control: private, no-store, max-age=0');
    }
    if (!$invoiceRequested && !isset($_GET['detail'])) {
        return orderQueue($kind, null, $history, $historyMonth);
    }
    $number = $invoiceRequested ? $_GET['invoice'] : $_GET['detail'];
    $order = validOrderNumber($number) ? (orderQueue($kind, $number, $history, $historyMonth)[0] ?? null) : null;
    if ($order === null || ($history && !orderHistoryMatches($order, $historySearch))) {
        rejectAuthRequest(404, 'Pengajuan tidak ditemukan.');
    }
    if ($invoiceRequested) {
        serveOrderInvoice(paidOrderInvoice(database(), $order['id']), ($_GET['download'] ?? '') === '1');
    }
    $placed = orderLocalTime($order['order_placed_at']);
    $scheduled = orderLocalTime($order['scheduled_at']);
    $fulfillment = $order['fulfillment_method'];
    $next = $actor !== null && in_array($fulfillment, ORDER_FULFILLMENT_METHODS, true)
        ? (ORDER_TRANSITIONS[$order['status']] ?? null) : null;
    if ($fulfillment === 'delivery' && $order['status'] === 'processing' && $next !== null) {
        $next[1] = 'Tandai Siap Diantar';
    }
    $hasCoordinates = isset($order['latitude'], $order['longitude']);
    $hasProof = $actor !== null && requiresOrderPaymentProof($order)
        && orderPaymentProofHash(database(), $order['id']) !== null;
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'number' => $order['order_no'],
        'status' => orderStatusLabel($order['status'], $kind, $fulfillment),
        'state' => $order['status'],
        'next' => $next,
        'placed' => $placed->format('d/m/Y H.i') . ' WITA',
        'date' => $scheduled->format('d/m/Y'),
        'time' => $scheduled->format('H.i') . ' WITA',
        'handed_at' => isset($order['handed_at']) ? orderLocalTime($order['handed_at'])->format('d/m/Y H.i') . ' WITA' : '',
        'name' => $order['customer_name'],
        'email' => $order['customer_email'],
        'phone' => $order['customer_phone'] ?? 'Belum tercatat',
        'address' => $order['address'],
        'coordinates' => $hasCoordinates ? $order['latitude'] . ', ' . $order['longitude'] : 'Belum dipilih',
        'directions_url' => $hasCoordinates ? 'https://www.google.com/maps/dir/?' . http_build_query([
            'api' => 1,
            'destination' => $order['latitude'] . ',' . $order['longitude'],
            'dir_action' => 'navigate',
        ]) : null,
        'total' => rupiah($order['estimated_total']),
        'notes' => $order['notes'] ?? 'Tidak ada catatan.',
        'payment' => $order['payment_method'] === 'cash' ? 'Tunai' : 'QRIS',
        'payment_timing' => orderPaymentTimingLabel($order['payment_timing'], $fulfillment),
        'payment_status' => orderPaymentStatusLabel($order['payment_sale']),
        'has_invoice' => $order['payment_sale'] !== null && validTransactionNumber($order['payment_sale']),
        'payment_proof' => $hasProof,
        'payment_proof_status' => $hasProof && $order['payment_sale'] === null ? 'Bukti dikirim — Menunggu pemeriksaan' : '',
        'payment_receipt' => $order['payment_sale'] === null ? '' : $order['payment_sale'] . ' · '
            . orderLocalTime($order['paid_at'])->format('d/m/Y H.i') . ' WITA',
        'can_confirm_payment' => $actor !== null && $order['payment_sale'] === null && canConfirmOrderPayment($order),
        'fulfillment' => match ($fulfillment) {
            'pickup' => 'Diambil di Toko',
            'delivery' => 'Diantar ke Alamat',
            default => $fulfillment,
        },
        'schedule_note' => $scheduled->format('H:i') < '07:00' || $scheduled->format('H:i') > '13:00'
            ? 'Di luar jam operasional biasa. Jadwal perlu diperiksa.'
            : '',
        'items' => $order['items'],
    ], JSON_THROW_ON_ERROR);
    exit;
}
