<?php

declare(strict_types=1);

require_once __DIR__ . '/mail.php';
require_once __DIR__ . '/order-email-template.php';
require_once __DIR__ . '/order-invoice.php';

const EMAIL_OUTBOX_MAX_ATTEMPTS = 5;
const EMAIL_OUTBOX_RETRY_MINUTES = 5;

function queueOrderEmail(
    PDO $pdo,
    int|string $orderId,
    string $type,
    string $recipient,
    string $subject,
    string $html,
    string $plainText
): string {
    $recipient = trim($recipient);
    if (strlen($recipient) > 254 || !filter_var($recipient, FILTER_VALIDATE_EMAIL)
        || !preg_match('/\A[a-z][a-z0-9_]{0,47}\z/', $type)
        || trim($subject) === '' || mb_strlen($subject) > 255
        || trim($html) === '' || trim($plainText) === '') {
        throw new InvalidArgumentException('Data notifikasi email tidak valid.');
    }

    $insert = $pdo->prepare('INSERT INTO email_outbox
        (order_id, notification_type, recipient, subject, html_body, text_body, next_attempt_at)
        VALUES (?, ?, ?, ?, ?, ?, UTC_TIMESTAMP())
        ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)');
    $insert->execute([$orderId, $type, $recipient, $subject, $html, $plainText]);
    return $pdo->lastInsertId();
}

function emailOutboxReady(): bool
{
    return mailSmtpConfig() !== null
        && extension_loaded('openssl')
        && is_readable(dirname(__DIR__) . '/vendor/autoload.php');
}

function queueOrderInvoiceEmail(PDO $pdo, int|string $orderId): ?string
{
    $invoice = paidOrderInvoice($pdo, $orderId);
    if ($invoice === null) {
        throw new RuntimeException('Snapshot invoice untuk pembayaran tidak tersedia.');
    }
    $recipient = trim($invoice['customer_email']);
    if (strlen($recipient) > 254 || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
        return null;
    }
    $title = 'Terima Kasih, Pembayaran Anda Telah Dikonfirmasi';
    [$html, $text] = renderOrderEmail($title,
        'Halo ' . $invoice['customer_name'] . ', terima kasih telah memesan di Toko Berkat Ikhtiar. Invoice lunas terlampir.', [
            'Nomor pesanan' => $invoice['order_no'],
            'Nomor transaksi' => $invoice['transaction_no'],
            'Metode pembayaran' => $invoice['payment_method'] === 'qris' ? 'QRIS' : 'Tunai',
            'Total dibayar' => rupiah($invoice['total']),
        ], $invoice['items']);
    return queueOrderEmail($pdo, $orderId, ORDER_INVOICE_EMAIL, $recipient,
        $title . ' — ' . $invoice['order_no'], $html, $text);
}

function dueOrderEmailIds(PDO $pdo): array
{
    $due = $pdo->prepare("SELECT id FROM email_outbox
        WHERE status IN ('pending', 'failed') AND attempts < ? AND next_attempt_at <= UTC_TIMESTAMP()
        ORDER BY next_attempt_at, id LIMIT 10");
    $due->execute([EMAIL_OUTBOX_MAX_ATTEMPTS]);
    return $due->fetchAll(PDO::FETCH_COLUMN);
}

function syncOrderEmail(PDO $pdo, int|string $id): ?bool
{
    if ($pdo->inTransaction() || !emailOutboxReady()) {
        return null;
    }

    try {
        // The connection owns the lock across SMTP I/O without an open transaction.
        $lockKey = "SHA2(CONCAT(DATABASE(), ':email-outbox:', CAST(? AS UNSIGNED)), 256)";
        $lock = $pdo->prepare("SELECT GET_LOCK($lockKey, 0)");
        $lock->execute([$id]);
        if ((int) $lock->fetchColumn() !== 1) {
            return null;
        }

        try {
            // Persist the attempt and retry time before SMTP so a stopped process leaves recoverable state.
            $claim = $pdo->prepare("UPDATE email_outbox
                SET status = 'failed', attempts = attempts + 1, last_error = 'interrupted',
                    next_attempt_at = TIMESTAMPADD(MINUTE, ?, UTC_TIMESTAMP())
                WHERE id = ? AND status IN ('pending', 'failed') AND attempts < ?
                    AND next_attempt_at <= UTC_TIMESTAMP()");
            $claim->execute([EMAIL_OUTBOX_RETRY_MINUTES, $id, EMAIL_OUTBOX_MAX_ATTEMPTS]);
            if ($claim->rowCount() !== 1) {
                return null;
            }

            $message = $pdo->prepare('SELECT recipient, subject, html_body, text_body, notification_type, order_id
                FROM email_outbox WHERE id = ?');
            $message->execute([$id]);
            $email = $message->fetch(PDO::FETCH_ASSOC);
            // Read the payment again on each send so CLI retries use newly confirmed payments.
            if ($email['notification_type'] === 'customer_order_ready') {
                $payment = $pdo->prepare("SELECT o.payment_method, s.id AS confirmed_sale_id FROM orders o
                    LEFT JOIN sales_transactions s ON s.order_id = o.id AND s.status = 'completed' WHERE o.id = ?");
                $payment->execute([$email['order_id']]);
                $details = $payment->fetch(PDO::FETCH_ASSOC);
                $method = $details['payment_method'] === 'qris' ? 'QRIS' : 'Tunai';
                $note = $details['confirmed_sale_id'] !== null
                    ? 'Pembayaran telah dikonfirmasi oleh toko.'
                    : "Pembayaran belum dikonfirmasi. Jika belum membayar, silakan selesaikan pembayaran dengan metode $method sesuai kesepakatan.";
                $email['html_body'] = orderEmailPaymentHtml($email['html_body'], $note);
                $email['text_body'] .= "\n\n" . $note;
            }
            $attachment = null;
            $errorCode = 'smtp_failed';
            if ($email['notification_type'] === ORDER_INVOICE_EMAIL) {
                try {
                    $invoice = paidOrderInvoice($pdo, $email['order_id']);
                    if ($invoice === null || trim($invoice['customer_email']) !== $email['recipient']) {
                        throw new RuntimeException('Invoice tidak sesuai dengan penerima antrean.');
                    }
                    $attachment = orderInvoicePdf($invoice);
                } catch (Throwable) {
                    $errorCode = 'invoice_failed';
                }
            }
            $sent = $errorCode !== 'invoice_failed'
                && sendBerkatEmail($email['recipient'], $email['subject'], $email['html_body'], $email['text_body'], $attachment);

            $finish = $sent
                ? "UPDATE email_outbox SET status = 'sent', sent_at = UTC_TIMESTAMP(),
                        next_attempt_at = NULL, last_error = NULL WHERE id = ?"
                : "UPDATE email_outbox SET last_error = ?,
                        next_attempt_at = TIMESTAMPADD(MINUTE, ?, UTC_TIMESTAMP()) WHERE id = ?";
            $pdo->prepare($finish)->execute($sent ? [$id] : [$errorCode, EMAIL_OUTBOX_RETRY_MINUTES, $id]);
            return $sent;
        } finally {
            $pdo->prepare("DO RELEASE_LOCK($lockKey)")->execute([$id]);
        }
    } catch (Throwable) {
        error_log('[Berkat Ikhtiar] Gagal memperbarui outbox email.');
        return false;
    }
}
