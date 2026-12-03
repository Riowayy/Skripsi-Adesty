<?php

declare(strict_types=1);

require_once __DIR__ . '/catalog.php';
require_once __DIR__ . '/transaction-numbers.php';

const ORDER_INVOICE_EMAIL = 'customer_order_invoice';

function paidOrderInvoice(PDO $pdo, int|string $orderId): ?array
{
    // Order identity and schedule are set on submission. Item and payment values come from the sale snapshot.
    $header = $pdo->prepare("SELECT s.id AS sale_id, s.transaction_no, s.payment_method, s.sold_at, s.total,
        o.order_no, o.customer_name, o.customer_email, o.order_kind, o.fulfillment_method, o.order_placed_at, o.scheduled_at
        FROM sales_transactions s JOIN orders o ON o.id = s.order_id
        WHERE s.order_id = ? AND s.status = 'completed'");
    $header->execute([$orderId]);
    $invoice = $header->fetch(PDO::FETCH_ASSOC);
    if (!$invoice || !validTransactionNumber($invoice['transaction_no'])) {
        return null;
    }

    $items = $pdo->prepare('SELECT product_name_snapshot AS name, unit_snapshot AS unit, quantity, unit_price, subtotal
        FROM sales_transaction_items WHERE sales_transaction_id = ? ORDER BY id');
    $items->execute([$invoice['sale_id']]);
    $invoice['items'] = $items->fetchAll(PDO::FETCH_ASSOC);
    return $invoice['items'] ? $invoice : null;
}

function invoiceWitaDate(string $utc, bool $withTime = false): string
{
    $date = (new DateTimeImmutable($utc, new DateTimeZone('UTC')))->setTimezone(new DateTimeZone('Asia/Makassar'));
    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $label = $date->format('d') . ' ' . $months[(int) $date->format('n') - 1] . ' ' . $date->format('Y');
    return $withTime ? $label . ', ' . $date->format('H.i') . ' WITA' : $label;
}

/** @return array{filename: string, bytes: string} */
function orderInvoicePdf(array $invoice): array
{
    $autoload = dirname(__DIR__) . '/vendor/autoload.php';
    if (!is_readable($autoload)) {
        throw new RuntimeException('Dependensi PDF belum tersedia.');
    }
    require_once $autoload;

    $pdf = new Dompdf\Dompdf([
        'isRemoteEnabled' => false,
        'isPhpEnabled' => false,
        'isJavascriptEnabled' => false,
        'defaultFont' => 'DejaVu Sans',
    ]);
    $pdf->setPaper('A4', 'portrait');

    ob_start();
    try {
        require __DIR__ . '/order-invoice-template.php';
        $html = ob_get_contents();
    } finally {
        ob_end_clean();
    }
    $pdf->loadHtml($html, 'UTF-8');
    $pdf->render();
    $canvas = $pdf->getCanvas();
    $canvas->page_text($canvas->get_width() - 72, $canvas->get_height() - 23,
        '{PAGE_NUM}/{PAGE_COUNT}', $pdf->getFontMetrics()->getFont('DejaVu Sans', 'bold'), 8, [0.32, 0.39, 0.35]);
    return ['filename' => 'Invoice-' . $invoice['transaction_no'] . '.pdf', 'bytes' => $pdf->output()];
}

function serveOrderInvoice(?array $invoice, bool $download): never
{
    if ($invoice === null) {
        rejectAuthRequest(404, 'Invoice pesanan tidak tersedia.');
    }
    session_write_close();
    $document = orderInvoicePdf($invoice);
    header('Content-Type: application/pdf');
    header('X-Content-Type-Options: nosniff');
    header('Content-Disposition: ' . ($download ? 'attachment' : 'inline') . '; filename="' . $document['filename'] . '"');
    header('Content-Length: ' . strlen($document['bytes']));
    if ($_SERVER['REQUEST_METHOD'] !== 'HEAD') {
        echo $document['bytes'];
    }
    exit;
}
