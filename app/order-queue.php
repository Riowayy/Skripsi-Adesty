<?php

declare(strict_types=1);

require_once __DIR__ . '/catalog.php';

function orderLocalTime(string $utc): DateTimeImmutable
{
    return (new DateTimeImmutable($utc, new DateTimeZone('UTC')))->setTimezone(new DateTimeZone('Asia/Makassar'));
}

function orderQueue(string $kind, ?string $number = null): array
{
    $query = 'SELECT o.id, o.order_no, o.customer_name, o.order_placed_at, o.scheduled_at, i.product_name_snapshot,
            i.unit_snapshot, i.quantity, i.unit_price, i.subtotal';
    if ($number !== null) {
        $query .= ', o.customer_email, o.address, o.latitude, o.longitude, o.notes,
            o.payment_method, o.fulfillment_method, o.estimated_total';
    }
    $query .= " FROM orders o JOIN order_items i ON i.order_id = o.id
        WHERE o.order_kind = ? AND o.status = 'submitted'";
    $args = [$kind];
    if ($kind === 'intraday') {
        $start = new DateTimeImmutable('today', new DateTimeZone('Asia/Makassar'));
        $utc = new DateTimeZone('UTC');
        $query .= ' AND o.scheduled_at >= ? AND o.scheduled_at < ?';
        $args[] = $start->setTimezone($utc)->format('Y-m-d H:i:s');
        $args[] = $start->modify('+1 day')->setTimezone($utc)->format('Y-m-d H:i:s');
    }
    if ($number !== null) {
        $query .= ' AND o.order_no = ?';
        $args[] = $number;
    }
    $stmt = database()->prepare($query . ' ORDER BY o.scheduled_at, o.id, i.id');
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

function loadOrderQueue(string $kind): array
{
    if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD'], true)) {
        header('Allow: GET, HEAD');
        rejectAuthRequest(405, 'Daftar pengajuan hanya dapat dibaca.');
    }
    if (!isset($_GET['detail'])) {
        return orderQueue($kind);
    }
    $number = $_GET['detail'];
    $order = is_string($number) && preg_match('/\APSN-\d{8}-[A-F0-9]{16}\z/', $number)
        ? (orderQueue($kind, $number)[0] ?? null)
        : null;
    if ($order === null) {
        rejectAuthRequest(404, 'Pengajuan tidak ditemukan.');
    }
    $placed = orderLocalTime($order['order_placed_at']);
    $scheduled = orderLocalTime($order['scheduled_at']);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'number' => $order['order_no'],
        'placed' => $placed->format('d/m/Y H.i') . ' WITA',
        'date' => $scheduled->format('d/m/Y'),
        'time' => $scheduled->format('H.i') . ' WITA',
        'name' => $order['customer_name'],
        'email' => $order['customer_email'],
        'address' => $order['address'],
        'coordinates' => $order['latitude'] === null ? 'Belum dipilih' : $order['latitude'] . ', ' . $order['longitude'],
        'total' => rupiah($order['estimated_total']),
        'notes' => $order['notes'] ?? 'Tidak ada catatan.',
        'payment' => $order['payment_method'] === 'cash' ? 'Tunai' : 'QRIS',
        'fulfillment' => $order['fulfillment_method'] === 'pickup' ? 'Diambil di Toko' : $order['fulfillment_method'],
        'schedule_note' => $scheduled->format('H:i') < '07:00' || $scheduled->format('H:i') > '13:00'
            ? 'Di luar jam operasional biasa. Jadwal perlu diperiksa.'
            : '',
        'items' => $order['items'],
    ], JSON_THROW_ON_ERROR);
    exit;
}
