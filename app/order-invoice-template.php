<?php
$delivery = $invoice['fulfillment_method'] === 'delivery';
$method = $invoice['payment_method'] === 'qris' ? 'QRIS' : 'Tunai';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Invoice <?= escapeHtml($invoice['transaction_no']) ?></title>
    <style>
        @page { margin: 26pt 0 50pt; }
        @page :first { margin-top: 0; }
        body { margin: 0; color: #22352c; background: #fff; font-family: "DejaVu Sans", sans-serif; font-size: 10pt; line-height: 1.45; }
        h1, h2, p { margin: 0; }
        table { border-collapse: collapse; table-layout: fixed; width: 100%; }
        td, th { padding: 0; vertical-align: top; }
        .header { background: #184c3a; color: #fff; padding: 34pt 40pt 25pt; border-bottom: 5pt solid #e8dbbf; }
        .brand { font-size: 16pt; line-height: 1.2; font-weight: bold; }
        .brand-group { position: relative; padding-left: 60pt; min-height: 46pt; }
        .monogram { position: absolute; top: 0; left: 0; width: 46pt; padding: 9pt 0; line-height: 1.3; text-align: center; color: #184c3a; background: #fff; border-radius: 12pt; font-weight: bold; font-size: 21pt; }
        .brand-note { color: #e9f3ec; padding-top: 5pt; }
        .address { padding-top: 15pt; line-height: 1.65; }
        .invoice-title { text-align: right; width: 29%; }
        h1 { font-size: 21pt; line-height: 1.15; }
        .paid { display: inline-block; margin-top: 8pt; padding: 5pt 22pt; border-radius: 16pt; color: #184c3a; background: #e8f2ec; font-weight: bold; }
        main { margin: 0 40pt; padding-top: 24pt; }
        .label { color: #52635a; font-weight: bold; text-transform: uppercase; font-size: 8.4pt; }
        .customer { width: 53%; padding-right: 15pt; }
        .identity td { padding-bottom: 15pt; }
        .customer-name { font-size: 14pt; font-weight: bold; margin: 4pt 0 4pt; overflow-wrap: break-word; }
        .meta { color: #52635a; }
        .meta p { margin-bottom: 3pt; overflow-wrap: break-word; }
        .identity dt { color: #52635a; margin-top: 6pt; }
        .identity dd { margin: 0; font-size: 10pt; font-weight: bold; overflow-wrap: break-word; }
        .dates { border-top: 1pt solid #dce5de; margin-bottom: 19pt; }
        .dates td { padding: 11pt 6pt 0 0; }
        .dates strong { display: block; padding-top: 4pt; }
        .items { margin-top: 7pt; }
        .items thead { display: table-header-group; }
        .items th { padding: 8pt 10pt; color: #52635a; background: #f4f0e8; }
        .items td { padding: 10pt; border-bottom: 1pt solid #dce5de; overflow-wrap: break-word; }
        .items td:first-child, .items td:last-child { font-weight: bold; }
        .left { text-align: left; }
        .right { text-align: right; }
        .settlement { margin-top: 20pt; page-break-inside: avoid; }
        .settlement td { vertical-align: middle; }
        .verified { padding: 10pt 12pt; border-radius: 8pt; background: #e9f2ec; }
        .verified .label { color: #184c3a; padding-bottom: 4pt; }
        .total { padding: 12pt; background: #184c3a; color: #fff; border-radius: 8pt; }
        .total td { vertical-align: middle; font-weight: bold; font-size: 8.5pt; }
        .total .amount { font-size: 13pt; }
        .note { border-top: 1pt solid #dce5de; margin-top: 22pt; padding-top: 8pt; page-break-inside: avoid; }
        .note h2 { font-size: 10pt; padding-bottom: 3pt; }
        .footer { position: fixed; bottom: -50pt; left: 0; right: 0; padding: 14pt 40pt; color: #184c3a; background: #f4f0e8; font-size: 8.5pt; }
    </style>
</head>
<body>
<footer class="footer">Terima kasih telah mempercayakan pesanan Anda kepada Toko Berkat Ikhtiar.</footer>
<header class="header">
    <table>
        <tr>
            <td><div class="brand-group"><div class="monogram">BI</div><p class="brand">TOKO BERKAT IKHTIAR</p><p class="brand-note">Kue harian &amp; pesanan</p></div></td>
            <td class="invoice-title"><h1>INVOICE</h1><span class="paid">LUNAS</span></td>
        </tr>
    </table>
    <p class="address">Batu Piring, Paringin Selatan<br>Kabupaten Balangan, Kalimantan Selatan</p>
</header>
<main>
    <table class="identity">
        <tr>
            <td class="customer">
                <p class="label">Pelanggan</p>
                <p class="customer-name"><?= escapeHtml($invoice['customer_name']) ?></p>
                <div class="meta">
                    <p><?= escapeHtml($invoice['customer_email']) ?></p>
                    <p>Jenis: <?= $invoice['order_kind'] === 'intraday' ? 'Pesanan Harian' : 'Pesanan Terjadwal' ?></p>
                    <p>Penerimaan: <?= $delivery ? 'Diantar ke Alamat' : 'Diambil di Toko' ?></p>
                </div>
            </td>
            <td>
                <p class="label">Identitas Transaksi</p>
                <dl style="margin:0">
                    <dt>No. Transaksi</dt><dd><?= escapeHtml($invoice['transaction_no']) ?></dd>
                    <dt>No. Pesanan</dt><dd><?= escapeHtml($invoice['order_no']) ?></dd>
                </dl>
            </td>
        </tr>
    </table>
    <table class="dates">
        <tr>
            <td style="width:29%"><span class="label">Tanggal Pengajuan</span><strong><?= invoiceWitaDate($invoice['order_placed_at']) ?></strong></td>
            <td style="width:39%"><span class="label">Pembayaran Dikonfirmasi</span><strong><?= invoiceWitaDate($invoice['sold_at'], true) ?></strong></td>
            <td><span class="label"><?= $delivery ? 'Jadwal Pengantaran' : 'Jadwal Pengambilan' ?></span><strong><?= invoiceWitaDate($invoice['scheduled_at'], true) ?></strong></td>
        </tr>
    </table>
    <h2 class="label">Rincian Kue</h2>
    <table class="items">
        <thead>
            <tr class="label">
                <th class="left" style="width:42%">Produk</th><th class="right" style="width:15%">Jumlah</th>
                <th class="right" style="width:20%">Harga Satuan</th><th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($invoice['items'] as $item): ?>
            <tr>
                <td><?= escapeHtml($item['name']) ?></td>
                <td class="right"><?= escapeHtml((string) $item['quantity']) ?> <?= escapeHtml($item['unit']) ?></td>
                <td class="right"><?= rupiah($item['unit_price']) ?></td>
                <td class="right"><?= rupiah($item['subtotal']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <table class="settlement">
        <tr>
            <td style="width:46%">
                <div class="verified">
                    <p class="label">Pembayaran Terverifikasi</p>
                    <p>Metode: <?= $method ?></p>
                    <p><strong>Status: Lunas</strong></p>
                </div>
            </td>
            <td style="padding-left:14pt">
                <div class="total">
                    <table><tr><td style="width:36%">TOTAL DIBAYAR</td><td class="right amount"><?= rupiah($invoice['total']) ?></td></tr></table>
                </div>
            </td>
        </tr>
    </table>
    <section class="note">
        <h2>Catatan</h2>
        <p class="meta">Pembayaran telah dikonfirmasi secara manual oleh petugas toko. Jadwal dan status pengambilan atau pengantaran mengikuti informasi pesanan.</p>
    </section>
</main>
</body>
</html>
