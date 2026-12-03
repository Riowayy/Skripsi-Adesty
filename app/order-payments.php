<?php

declare(strict_types=1);

require_once __DIR__ . '/google-sheets-sync.php';
require_once __DIR__ . '/transaction-numbers.php';
require_once __DIR__ . '/email-outbox.php';

function canConfirmOrderPayment(array $order): bool
{
    return in_array($order['fulfillment_method'], ORDER_FULFILLMENT_METHODS, true)
        && in_array($order['status'], ['submitted', 'processing', 'ready', 'handed_over'], true);
}

function orderPaymentStatusLabel(?string $saleNumber): string
{
    return $saleNumber === null ? 'Belum dikonfirmasi' : 'Terkonfirmasi';
}

function confirmOrderPayment(string $kind, int $actor, array $input): void
{
    $number = $input['order_no'] ?? null;
    if (!validOrderNumber($number) || ($input['payment_confirmed'] ?? null) !== '1') {
        throw new DomainException('Konfirmasi bahwa pembayaran penuh sudah diterima.', 422);
    }

    $pdo = database();
    $pdo->beginTransaction();
    try {
        $order = lockQueuedOrder($pdo, $kind, $number);
        $sale = $pdo->prepare('SELECT status FROM sales_transactions WHERE order_id = ?');
        $sale->execute([$order['id']]);
        $saved = $sale->fetchColumn();
        if ($saved === 'completed') {
            $pdo->commit();
            return;
        }
        if ($saved !== false || !canConfirmOrderPayment($order)) {
            throw new DomainException('Pembayaran belum dapat dikonfirmasi untuk pesanan ini.', 409);
        }

        $items = $pdo->prepare('SELECT COUNT(*) AS item_count, SUM(unit_price * quantity) AS total
            FROM order_items WHERE order_id = ?');
        $items->execute([$order['id']]);
        $summary = $items->fetch();
        $total = $summary['total'];
        if ($total === null || moneyCents($total) === null || $total !== $order['estimated_total']) {
            throw new DomainException('Total rincian pesanan tidak cocok. Periksa data sebelum mencatat pembayaran.', 409);
        }
        $method = $order['payment_method'];
        $cash = $method === 'cash';
        $now = new DateTimeImmutable('now', new DateTimeZone('UTC'));
        $transactionNo = allocateDailyNumber($pdo, $kind === 'intraday' ? 'TRX-H' : 'TRX-T', $now);
        $insert = $pdo->prepare("INSERT INTO sales_transactions
            (transaction_no, cashier_id, order_id, payment_method, total, amount_received, change_amount, sold_at, status, idempotency_key)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'completed', ?)");
        $insert->execute([
            $transactionNo, $actor, $order['id'], $method, $total,
            $cash ? $total : null, $cash ? '0.00' : null, $now->format('Y-m-d H:i:s'), 'order-payment:' . $order['id'],
        ]);
        $copy = $pdo->prepare('INSERT INTO sales_transaction_items
            (sales_transaction_id, product_id, product_name_snapshot, unit_snapshot, unit_price, quantity, subtotal)
            SELECT ?, product_id, product_name_snapshot, unit_snapshot, unit_price, quantity, subtotal
            FROM order_items WHERE order_id = ? ORDER BY id');
        $saleId = $pdo->lastInsertId();
        $copy->execute([$saleId, $order['id']]);
        if ($copy->rowCount() !== (int) $summary['item_count']) {
            throw new RuntimeException('Jumlah rincian penjualan tidak cocok.');
        }
        queueGoogleSheetsSale($pdo, $saleId);
        $emailId = queueOrderInvoiceEmail($pdo, $order['id']);
        $pdo->commit();
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
    syncGoogleSheetsSale($pdo, $saleId);
    if ($emailId !== null) {
        syncOrderEmail($pdo, $emailId);
    }
}
