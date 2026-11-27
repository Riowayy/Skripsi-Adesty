<?php

declare(strict_types=1);

require_once __DIR__ . '/catalog.php';

function requireSalesReadMethod(): void
{
    if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD'], true)) {
        header('Allow: GET, HEAD');
        rejectAuthRequest(405, 'Halaman ini hanya dapat dibaca.');
    }
}

function salesFilters(array $query): array
{
    $today = stockDateToday();
    $period = $query['periode'] ?? 'today';
    $method = $query['metode'] ?? 'all';
    $page = $query['halaman'] ?? '1';
    $size = $query['baris'] ?? '10';
    if (!in_array($period, ['today', '7days', '30days', 'custom'], true)
        || !in_array($method, ['all', 'cash', 'qris'], true)
        || !is_string($page) || !preg_match('/\A[1-9][0-9]{0,8}\z/', $page)
        || !in_array($size, ['10', '25', '50'], true)) {
        throw new DomainException('Filter laporan tidak valid.');
    }
    $wita = new DateTimeZone('Asia/Makassar');
    if ($period === 'custom') {
        $start = $query['mulai'] ?? null;
        $end = $query['akhir'] ?? null;
        if (!isStockDate($start) || !isStockDate($end) || $start > $end) {
            throw new DomainException('Pilih rentang tanggal WITA yang valid. Tanggal akhir harus sama atau setelah tanggal mulai.');
        }
    } else {
        $days = match ($period) { '7days' => 6, '30days' => 29, default => 0 };
        $start = (new DateTimeImmutable($today, $wita))->modify("-$days days")->format('Y-m-d');
        $end = $today;
    }
    return ['periode' => $period, 'metode' => $method, 'mulai' => $start, 'akhir' => $end,
        'halaman' => (int) $page, 'baris' => (int) $size];
}

function salesPredicate(array $filters): array
{
    $wita = new DateTimeZone('Asia/Makassar');
    $utc = new DateTimeZone('UTC');
    $start = new DateTimeImmutable($filters['mulai'], $wita);
    $end = new DateTimeImmutable($filters['akhir'], $wita);
    $where = "s.status = 'completed' AND s.sold_at >= ? AND s.sold_at < ?";
    $args = [$start->setTimezone($utc)->format('Y-m-d H:i:s'),
        $end->modify('+1 day')->setTimezone($utc)->format('Y-m-d H:i:s')];
    if ($filters['metode'] !== 'all') {
        $where .= ' AND s.payment_method = ?';
        $args[] = $filters['metode'];
    }
    return [$where, $args];
}

function salesSummary(PDO $pdo, string $where, array $args): array
{
    $stmt = $pdo->prepare("SELECT COUNT(*) AS count, COALESCE(SUM(s.total), 0.00) AS total
        FROM sales_transactions s WHERE $where");
    $stmt->execute($args);
    return $stmt->fetch();
}

function salesItems(PDO $pdo, array $saleIds): array
{
    if (!$saleIds) {
        return [];
    }
    $placeholders = implode(', ', array_fill(0, count($saleIds), '?'));
    $stmt = $pdo->prepare("SELECT sales_transaction_id, product_name_snapshot, unit_snapshot, quantity, unit_price, subtotal
        FROM sales_transaction_items WHERE sales_transaction_id IN ($placeholders) ORDER BY id");
    $stmt->execute($saleIds);
    $items = [];
    foreach ($stmt as $item) {
        $items[$item['sales_transaction_id']][] = $item;
    }
    return $items;
}

function salesReport(PDO $pdo, array $filters): array
{
    [$where, $args] = salesPredicate($filters);
    $pdo->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ');
    $pdo->beginTransaction();
    try {
        $summary = salesSummary($pdo, $where, $args);
        $size = $filters['baris'];
        $pages = max(1, intdiv((int) $summary['count'] + $size - 1, $size));
        $page = min($filters['halaman'], $pages);
        $offset = ($page - 1) * $size;
        $list = $pdo->prepare("SELECT s.id, s.transaction_no, s.sold_at, s.total, s.payment_method, s.order_id
            FROM sales_transactions s WHERE $where ORDER BY s.sold_at DESC, s.id DESC LIMIT $size OFFSET $offset");
        $list->execute($args);
        $rows = $list->fetchAll();
        $items = salesItems($pdo, array_column($rows, 'id'));

        $top = $pdo->prepare("SELECT label.product_name_snapshot AS name, totals.unit, totals.quantity
            FROM (
                SELECT i.unit_snapshot AS unit, SUM(i.quantity) AS quantity, MAX(i.id) AS label_id
                FROM sales_transaction_items i JOIN sales_transactions s ON s.id = i.sales_transaction_id
                WHERE $where
                GROUP BY i.product_id, i.unit_snapshot, CASE WHEN i.product_id IS NULL THEN i.product_name_snapshot END
            ) totals JOIN sales_transaction_items label ON label.id = totals.label_id
            ORDER BY totals.quantity DESC, label.product_name_snapshot, totals.unit, label.id LIMIT 5");
        $top->execute($args);
        $products = $top->fetchAll();
        $pdo->commit();

        return compact('summary', 'rows', 'items', 'products', 'page', 'pages', 'offset');
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
}

function salesPaymentLabel(string $method): string
{
    return $method === 'cash' ? 'Tunai' : 'QRIS';
}

function salesTimeLabel(string $utc): string
{
    return (new DateTimeImmutable($utc, new DateTimeZone('UTC')))
        ->setTimezone(new DateTimeZone('Asia/Makassar'))->format('d/m/Y H.i') . ' WITA';
}

function sendSaleDetail(PDO $pdo, mixed $number): never
{
    if (!is_string($number) || !preg_match('/\A[A-Za-z0-9_-]{1,40}\z/', $number)) {
        rejectAuthRequest(404, 'Transaksi tidak ditemukan.');
    }
    $stmt = $pdo->prepare("SELECT s.id, s.transaction_no, s.sold_at, s.payment_method, s.total, o.order_no
        FROM sales_transactions s LEFT JOIN orders o ON o.id = s.order_id
        WHERE s.transaction_no = ? AND s.status = 'completed'");
    $stmt->execute([$number]);
    $sale = $stmt->fetch();
    if (!$sale) {
        rejectAuthRequest(404, 'Transaksi tidak ditemukan.');
    }
    $items = [];
    foreach (salesItems($pdo, [$sale['id']])[$sale['id']] ?? [] as $item) {
        $items[] = ['name' => $item['product_name_snapshot'],
            'quantity' => $item['quantity'] . ' ' . $item['unit_snapshot'],
            'price' => rupiah($item['unit_price']), 'subtotal' => rupiah($item['subtotal'])];
    }
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'number' => $sale['transaction_no'],
        'time' => salesTimeLabel($sale['sold_at']),
        'payment' => salesPaymentLabel($sale['payment_method']),
        'source' => $sale['order_no'] === null ? 'POS Langsung' : 'Pesanan ' . $sale['order_no'],
        'total' => rupiah($sale['total']),
        'items' => $items,
    ], JSON_THROW_ON_ERROR);
    exit;
}

function ownerOrderStatusCounts(PDO $pdo): array
{
    return $pdo->query("SELECT status, COUNT(*) FROM orders
        WHERE status IN ('submitted', 'processing', 'ready', 'handed_over') GROUP BY status")
        ->fetchAll(PDO::FETCH_KEY_PAIR);
}
