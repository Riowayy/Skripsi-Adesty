<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';

const ORDER_EMAIL_PAYMENT_NOTICE = '<!-- order-payment-notice -->';

function renderOrderEmail(string $title, string $intro, array $details, array $items, array $actions = [], bool $paymentNotice = false): array
{
    $text = [$title, '', $intro, ''];
    foreach ($details as $label => $value) {
        $text[] = "$label: $value";
    }
    array_push($text, '', 'Rincian kue:');
    foreach ($items as $item) {
        $text[] = '- ' . $item['name'] . ' — ' . $item['quantity'] . ' ' . $item['unit'];
    }
    foreach ($actions as $label => $url) {
        $text[] = "$label: $url";
    }

    ob_start();
    ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escapeHtml($title) ?></title>
</head>
<body style="margin:0;padding:0;background:#F4F0E8;color:#25302B;font-family:Arial,Helvetica,sans-serif;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" bgcolor="#F4F0E8" style="width:100%;background:#F4F0E8;">
        <tr><td align="center" style="padding:24px 12px;">
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFFFFF" style="width:100%;max-width:600px;background:#FFFFFF;border-radius:12px;">
                <tr><td bgcolor="#184C3A" style="padding:20px 24px;border-radius:12px 12px 0 0;color:#FFFFFF;font-size:17px;font-weight:700;line-height:24px;">
                    Toko Berkat Ikhtiar
                </td></tr>
                <tr><td style="padding:24px 24px 16px;">
                    <h1 style="margin:0 0 8px;color:#184C3A;font-size:25px;line-height:32px;"><?= escapeHtml($title) ?></h1>
                    <p style="margin:0;font-size:15px;line-height:23px;"><?= escapeHtml($intro) ?></p>
                </td></tr>
                <tr><td style="padding:0 24px 16px;">
                    <table width="100%" cellspacing="0" cellpadding="0" bgcolor="#FAF7F0" style="width:100%;table-layout:fixed;background:#FAF7F0;border-radius:8px;">
                        <?php foreach ($details as $label => $value): ?>
                        <tr>
                            <th scope="row" width="40%" align="left" valign="top" style="padding:8px 8px 8px 12px;color:#47554E;font-size:13px;line-height:19px;overflow-wrap:anywhere;"><?= escapeHtml($label) ?></th>
                            <td valign="top" style="padding:8px 12px 8px 0;font-size:14px;line-height:20px;overflow-wrap:anywhere;word-break:break-word;"><?= escapeHtml($value) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </td></tr>
                <tr><td style="padding:0 24px 16px;">
                    <h2 style="margin:0 0 6px;color:#184C3A;font-size:16px;line-height:22px;">Rincian kue</h2>
                    <table width="100%" cellspacing="0" cellpadding="0" style="width:100%;table-layout:fixed;">
                        <tr>
                            <th scope="col" align="left" style="padding:8px 8px 8px 0;color:#47554E;font-size:13px;">Nama kue</th>
                            <th scope="col" width="30%" align="right" style="padding:8px 0;color:#47554E;font-size:13px;">Jumlah</th>
                        </tr>
                        <?php foreach ($items as $item): ?>
                        <tr>
                            <td valign="top" style="padding:8px 8px 8px 0;border-top:1px solid #E6EAE6;font-size:14px;line-height:20px;overflow-wrap:anywhere;word-break:break-word;"><?= escapeHtml($item['name']) ?></td>
                            <td align="right" valign="top" style="padding:8px 0;border-top:1px solid #E6EAE6;font-size:14px;line-height:20px;overflow-wrap:anywhere;word-break:break-word;"><?= escapeHtml($item['quantity'] . ' ' . $item['unit']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </td></tr>
                <?php if ($paymentNotice): ?>
                <?= ORDER_EMAIL_PAYMENT_NOTICE ?>
                <?php endif; ?>
                <?php foreach ($actions as $label => $url): ?>
                <tr><td style="padding:0 24px 12px;">
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                        <tr><td align="center" bgcolor="#184C3A" style="background:#184C3A;border-radius:8px;">
                            <a href="<?= escapeHtml($url) ?>" style="display:block;padding:13px 12px;color:#FFFFFF;font-size:14px;font-weight:700;line-height:20px;text-decoration:none;"><?= escapeHtml($label) ?></a>
                        </td></tr>
                    </table>
                </td></tr>
                <?php endforeach; ?>
                <tr><td style="padding:16px 24px 22px;border-top:1px solid #E6EAE6;color:#47554E;font-size:12px;line-height:18px;">
                    Pesan otomatis dari Toko Berkat Ikhtiar.
                </td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
    <?php
    $text[] = '';
    $text[] = 'Pesan otomatis dari Toko Berkat Ikhtiar.';
    return [trim(ob_get_clean()), implode("\n", $text)];
}

function orderEmailPaymentHtml(string $body, string $note): string
{
    $safeNote = escapeHtml($note);
    if (!str_contains($body, ORDER_EMAIL_PAYMENT_NOTICE)) {
        return $body . '<p>' . $safeNote . '</p>';
    }

    $notice = '<tr><td style="padding:0 24px 16px;"><p style="margin:0;padding:12px;background:#E8F0EC;'
        . 'border-radius:8px;color:#184C3A;font-size:14px;line-height:21px;">' . $safeNote . '</p></td></tr>';
    return str_replace(ORDER_EMAIL_PAYMENT_NOTICE, $notice, $body);
}
