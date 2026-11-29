<?php

declare(strict_types=1);

require_once __DIR__ . '/database.php';

function googleSheetsConfig(): ?array
{
    $config = berkatConfig()['google_sheets'] ?? null;
    if (!is_array($config)) {
        return null;
    }
    $endpoint = $config['web_app_url'] ?? null;
    $spreadsheet = $config['spreadsheet_url'] ?? null;
    $token = $config['SYNC_TOKEN'] ?? null;
    if (!is_string($endpoint) || !preg_match('~\Ahttps://script\.google\.com/macros/s/[\w-]+/exec\z~', $endpoint)
        || !is_string($spreadsheet)
        || !preg_match('~\Ahttps://docs\.google\.com/spreadsheets/d/[\w-]+(?:[/?#][^\s\x00-\x1f\x7f]*)?\z~', $spreadsheet)
        || !is_string($token) || trim($token) === '') {
        return null;
    }
    return $config;
}

function queueGoogleSheetsSale(PDO $pdo, string $saleId): void
{
    $pdo->prepare('INSERT INTO google_sheets_sync_outbox (sales_transaction_id, next_attempt_at)
        VALUES (?, UTC_TIMESTAMP())')->execute([$saleId]);
}

function googleSheetsSale(PDO $pdo, string $saleId): ?array
{
    $query = $pdo->prepare("SELECT s.transaction_no, s.sold_at, s.order_id, o.order_no, s.payment_method, s.total
        FROM sales_transactions s LEFT JOIN orders o ON o.id = s.order_id
        WHERE s.id = ? AND s.status = 'completed'");
    $query->execute([$saleId]);
    $sale = $query->fetch();
    if (!$sale) {
        return null;
    }

    $query = $pdo->prepare('SELECT id, product_name_snapshot AS name, quantity, unit_snapshot AS unit, unit_price, subtotal
        FROM sales_transaction_items WHERE sales_transaction_id = ? ORDER BY id');
    $query->execute([$saleId]);
    $items = $query->fetchAll();
    foreach ($items as &$item) {
        $item['id'] = (int) $item['id'];
        $item['quantity'] = (int) $item['quantity'];
    }
    unset($item);
    $wita = (new DateTimeImmutable($sale['sold_at'], new DateTimeZone('UTC')))
        ->setTimezone(new DateTimeZone('Asia/Makassar'));

    return [
        'transaction_no' => $sale['transaction_no'],
        'date_wita' => $wita->format('Y-m-d'),
        'time_wita' => $wita->format('H:i:s'),
        'source' => $sale['order_id'] === null ? 'POS Langsung' : 'Pesanan',
        'order_no' => $sale['order_no'],
        'payment_method' => $sale['payment_method'],
        'total' => $sale['total'],
        'items' => $items,
    ];
}

function postGoogleSheetsSale(array $config, array $sale): ?string
{
    $body = json_encode(['token' => $config['SYNC_TOKEN'], 'event' => 'sale_completed', 'sale' => $sale], JSON_THROW_ON_ERROR);
    $deadline = hrtime(true) + 5_000_000_000;
    $request = static function (string $url, ?string $body) use ($deadline): array {
        $remaining = max(1, (int) (($deadline - hrtime(true)) / 1_000_000));
        $curl = curl_init($url);
        $protocol = defined('CURLOPT_PROTOCOLS_STR') ? [CURLOPT_PROTOCOLS_STR => 'HTTPS'] : [CURLOPT_PROTOCOLS => CURLPROTO_HTTPS];
        curl_setopt_array($curl, $protocol + [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT_MS => min(1500, $remaining),
            CURLOPT_TIMEOUT_MS => $remaining,
            CURLOPT_HTTPHEADER => ['Accept: application/json'],
        ]);
        if ($body !== null) {
            curl_setopt_array($curl, [
                CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Accept: application/json'],
                CURLOPT_POSTFIELDS => $body,
            ]);
        }
        $response = curl_exec($curl);
        return [$response, curl_getinfo($curl, CURLINFO_RESPONSE_CODE), curl_getinfo($curl, CURLINFO_REDIRECT_URL)];
    };

    [$response, $status, $redirect] = $request($config['web_app_url'], $body);
    if ($response !== false && in_array($status, [302, 303], true)) {
        // ContentService serves the result at a one-time URL. Retrieve it without forwarding the POST body.
        if (!is_string($redirect) || !preg_match('~\Ahttps://script\.googleusercontent\.com/[^\s\x00-\x1f\x7f]*\z~', $redirect)) {
            return 'redirect_rejected';
        }
        [$response, $status] = $request($redirect, null);
    }
    if ($response === false) {
        return 'network_error';
    }
    if ($status < 200 || $status >= 300) {
        return 'http_error';
    }
    $result = json_decode($response, true, 8);
    if (!is_array($result) || !is_bool($result['ok'] ?? null)) {
        return 'invalid_response';
    }
    return $result['ok'] ? null : 'remote_rejected';
}

function syncGoogleSheetsSale(PDO $pdo, string $saleId): ?bool
{
    if ($pdo->inTransaction()) {
        return null;
    }
    try {
        $config = googleSheetsConfig();
        if ($config === null) {
            return null;
        }

        $query = $pdo->prepare("SELECT attempts FROM google_sheets_sync_outbox
            WHERE sales_transaction_id = ? AND status IN ('pending', 'failed') AND next_attempt_at <= UTC_TIMESTAMP()");
        $query->execute([$saleId]);
        $previous = $query->fetchColumn();
        if ($previous === false) {
            return null;
        }

        // Compare-and-swap keeps concurrent senders apart. A crash leaves the row retryable after one minute.
        $attempt = (int) $previous + 1;
        $claim = $pdo->prepare("UPDATE google_sheets_sync_outbox
            SET attempts = ?, last_attempt_at = UTC_TIMESTAMP(), next_attempt_at = UTC_TIMESTAMP() + INTERVAL 1 MINUTE
            WHERE sales_transaction_id = ? AND attempts = ? AND status IN ('pending', 'failed')
                AND next_attempt_at <= UTC_TIMESTAMP()");
        $claim->execute([$attempt, $saleId, $previous]);
        if ($claim->rowCount() !== 1) {
            return null;
        }

        try {
            $sale = googleSheetsSale($pdo, $saleId);
            $error = match (true) {
                $sale === null || !$sale['items'] => 'invalid_sale',
                !extension_loaded('curl') => 'curl_unavailable',
                default => postGoogleSheetsSale($config, $sale),
            };
        } catch (Throwable) {
            $error = 'sync_error';
        }
        $pdo->prepare('UPDATE google_sheets_sync_outbox SET status = ?, last_error = ?
            WHERE sales_transaction_id = ? AND attempts = ?')
            ->execute([$error === null ? 'sent' : 'failed', $error, $saleId, $attempt]);
        return $error === null;
    } catch (Throwable) {
        error_log('[Berkat Ikhtiar] Gagal memperbarui outbox Google Sheets.');
        return false;
    }
}
