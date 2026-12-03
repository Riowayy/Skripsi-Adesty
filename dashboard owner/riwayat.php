<?php
require __DIR__ . '/../app/bootstrap.php';
requireRole('owner');
require __DIR__ . '/../app/order-queue.php';
$kinds = ['scheduled' => 'Pesanan Terjadwal', 'intraday' => 'Pesanan Harian (Kasir)'];
$kind = $_GET['jenis'] ?? 'scheduled';
if (!is_string($kind) || !isset($kinds[$kind])) {
    rejectAuthRequest(400, 'Jenis riwayat tidak valid.');
}
[$month, $search, $currentMonth] = orderHistoryFilters($_GET);
$orders = loadOrderQueue($kind, history: true, historyMonth: $month, historySearch: $search);
$visible = array_filter($orders, static fn (array $order): bool => orderHistoryMatches($order, $search));
$total = 0;
foreach ($visible as $order) {
    $total += moneyCents($order['estimated_total']);
}
$latest = $visible ? orderLocalTime(reset($visible)['handed_at'])->format('d/m/Y') : '—';
$filterQuery = ['bulan' => $month, 'cari' => $search];
$tabQuery = ($_GET['bulan'] ?? '') === '' ? ['cari' => $search] : $filterQuery;
?>
<!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_dashboard" name="shell-type"/><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,600;0,700;1,400;1,600;1,700&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="../assets/css/pages/owner-tables.css">
<link rel="stylesheet" href="../assets/css/components/owner-sidebar.css?v=<?= filemtime(__DIR__ . '/../assets/css/components/owner-sidebar.css') ?>">
<script src="../assets/js/components/owner-sidebar.js?v=<?= filemtime(__DIR__ . '/../assets/js/components/owner-sidebar.js') ?>"></script>
<script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "on-primary-fixed-variant": "#1c4f3d", "on-surface": "#141e18", "secondary-container": "#fca95f", "surface-variant": "#dae5dc", "on-tertiary-fixed": "#1d1c14", "primary-fixed-dim": "#9dd2ba", "on-primary-fixed": "#002116", "on-secondary-container": "#733d00", "inverse-surface": "#29332c", "on-error": "#ffffff", "secondary": "#8e4e08", "outline": "#707974", "outline-variant": "#c0c9c2", "surface-container-low": "#ebf7ed", "on-primary": "#ffffff", "on-secondary": "#ffffff", "on-primary-container": "#88bba4", "primary-fixed": "#b8eed5", "surface": "#f1fcf3", "on-tertiary-container": "#b5b0a5", "inverse-primary": "#9dd2ba", "secondary-fixed": "#ffdcc2", "error-container": "#ffdad6", "surface-bright": "#f1fcf3", "tertiary-fixed-dim": "#cbc6bb", "inverse-on-surface": "#e8f4ea", "surface-container-lowest": "#ffffff", "on-secondary-fixed": "#2e1500", "on-tertiary": "#ffffff", "on-error-container": "#93000a", "on-secondary-fixed-variant": "#6d3a00", "on-tertiary-fixed-variant": "#49473e", "surface-container-high": "#e0ebe2", "secondary-fixed-dim": "#ffb77b", "surface-tint": "#366854", "error": "#ba1a1a", "tertiary-fixed": "#e8e2d6", "surface-container": "#e5f1e7", "surface-dim": "#d1ddd4", "background": "#f1fcf3", "tertiary": "#2f2d25", "tertiary-container": "#46433b", "on-background": "#141e18", "primary-container": "#184c3a", "surface-container-highest": "#dae5dc", "on-surface-variant": "#404944", "primary": "#003525" }, "borderRadius": { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" }, "spacing": { "space-xs": "0.25rem", "gutter-md": "1.25rem", "space-xl": "2rem", "margin-md": "1.5rem", "margin": "1rem", "gutter": "1rem", "margin-lg": "2rem", "gutter-lg": "1.5rem", "space-sm": "0.5rem", "space-lg": "1.5rem", "space-md": "1rem" }, "fontFamily": { "metric-num": [ "Plus Jakarta Sans" ], "headline-lg": [ "Plus Jakarta Sans" ], "label-lg": [ "Plus Jakarta Sans" ], "title-md": [ "Plus Jakarta Sans" ], "body-md": [ "Plus Jakarta Sans" ], "body-lg": [ "Plus Jakarta Sans" ], "display-lg": [ "Plus Jakarta Sans" ], "label-md": [ "Plus Jakarta Sans" ], "headline-lg-mobile": [ "Plus Jakarta Sans" ], "headline-sm": [ "Plus Jakarta Sans" ], "label-sm": [ "Plus Jakarta Sans" ], "display-lg-mobile": [ "Plus Jakarta Sans" ], "headline-md": [ "Plus Jakarta Sans" ], "body-sm": [ "Plus Jakarta Sans" ] }, "fontSize": { "metric-num": [ "28px", { "lineHeight": "34px", "letterSpacing": "-0.02em", "fontWeight": "700" } ], "headline-lg": [ "32px", { "lineHeight": "40px", "letterSpacing": "-0.015em", "fontWeight": "600" } ], "label-lg": [ "14px", { "lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "600" } ], "title-md": [ "16px", { "lineHeight": "24px", "letterSpacing": "0em", "fontWeight": "600" } ], "body-md": [ "14px", { "lineHeight": "22px", "letterSpacing": "0em", "fontWeight": "400" } ], "body-lg": [ "16px", { "lineHeight": "26px", "letterSpacing": "0em", "fontWeight": "400" } ], "display-lg": [ "40px", { "lineHeight": "48px", "letterSpacing": "-0.02em", "fontWeight": "700" } ], "label-md": [ "12px", { "lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "600" } ], "headline-lg-mobile": [ "24px", { "lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "600" } ], "headline-sm": [ "18px", { "lineHeight": "26px", "letterSpacing": "-0.005em", "fontWeight": "600" } ], "label-sm": [ "10px", { "lineHeight": "14px", "letterSpacing": "0.04em", "fontWeight": "700" } ], "display-lg-mobile": [ "30px", { "lineHeight": "38px", "letterSpacing": "-0.02em", "fontWeight": "700" } ], "headline-md": [ "22px", { "lineHeight": "30px", "letterSpacing": "-0.01em", "fontWeight": "600" } ], "body-sm": [ "12px", { "lineHeight": "18px", "letterSpacing": "0.01em", "fontWeight": "400" } ] } } } };</script>
<title>Riwayat Pesanan | Toko Berkat Ikhtiar</title>
</head><body class="owner-layout-fixed bg-surface font-body-md text-on-surface antialiased">
<?php
$activePage = 'riwayat';
require __DIR__ . '/partials/sidebar.php';
?>
<div class="owner-page-shell owner-sidebar-offset"><header class="owner-header-row fixed top-0 owner-sidebar-header right-0 h-16 bg-surface/80 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between px-gutter-lg"><div class="flex items-center gap-space-sm"><span class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant">Sistem Manajemen Toko</span></div><div class="owner-header-profile flex items-center gap-space-md"><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div></div><?php ownerMobileMenuButton(); ?></header><main class="owner-page-content w-full pt-16 px-gutter-lg bg-surface min-h-screen"><div class="flex flex-col w-full pb-margin-lg">
<!-- PAGE HEADER & INTRO -->
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md mb-space-lg">
<div class="flex flex-col gap-space-xs">
<div class="flex items-center gap-space-sm">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-secondary font-bold">V1.0 • Arsip Selesai</span>
<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm">
<span class="w-1.5 h-1.5 rounded-full bg-primary-container"></span>
          WITA (GMT+8)
        </span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface font-bold tracking-tight">Riwayat Pesanan</h1>
<p class="font-body-md text-body-md text-on-surface-variant max-w-2xl">
        Lihat pesanan terjadwal dan harian yang telah diserahkan kepada pelanggan.
      </p>
</div>
<div class="flex items-center gap-space-sm">
<a class="h-11 px-space-md rounded-xl bg-primary-container text-on-primary font-label-lg text-label-lg shadow-sm hover:opacity-95 transition-all flex items-center gap-space-xs" href="export-riwayat.php?<?= escapeHtml(http_build_query($filterQuery)) ?>" data-history-export>
<span class="material-symbols-outlined text-[18px]">file_download</span>
<span>Ekspor Excel</span>
</a>
</div>
</div>
<nav class="flex flex-wrap gap-space-sm mb-space-lg" aria-label="Jenis riwayat pesanan">
<?php foreach ($kinds as $tab => $label): ?>
<a class="inline-flex min-h-11 items-center rounded-xl px-space-md font-semibold <?= $tab === $kind ? 'bg-primary-container text-on-primary' : 'bg-surface-container-lowest text-primary-container hover:bg-surface-container-high' ?>"
    data-history-kind="<?= $tab ?>" href="riwayat.php?<?= escapeHtml(http_build_query(['jenis' => $tab] + $tabQuery)) ?>" <?= $tab === $kind ? 'aria-current="page"' : '' ?>><?= escapeHtml($label) ?></a>
<?php endforeach; ?>
</nav>
<!-- SUMMARY STATS (3 Minimal Clean Cards) -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-md mb-space-lg">
<div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex items-start justify-between">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant">Total Pesanan Diserahkan</span>
<div class="flex items-baseline gap-space-xs mt-space-xs">
<span class="font-metric-num text-metric-num text-on-surface" id="history-total-count"><?= count($visible) ?></span>
<span class="font-title-md text-title-md text-on-surface-variant">Pesanan</span>
</div>
<div class="flex items-center gap-1.5 mt-space-sm font-label-sm text-label-sm text-primary-container font-semibold">
<span class="material-symbols-outlined text-[16px]">trending_up</span>
<span>Penyerahan tercatat</span>
</div>
</div>
<div class="w-12 h-12 rounded-xl bg-primary-fixed text-on-primary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[24px] history-summary-icon">inventory</span>
</div>
</div>
<div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex items-start justify-between">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant">Estimasi Pesanan Diserahkan</span>
<div class="flex items-baseline gap-space-xs mt-space-xs">
<span class="font-metric-num text-metric-num text-on-surface" id="history-total-estimate"><?= rupiah(decimalMoney($total)) ?></span>
</div>
<div class="flex items-center gap-1.5 mt-space-sm font-label-sm text-label-sm text-on-surface-variant">
<span class="material-symbols-outlined text-[16px] text-secondary">verified</span>
<span>Estimasi saat pengajuan</span>
</div>
</div>
<div class="w-12 h-12 rounded-xl bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[24px] history-summary-icon">payments</span>
</div>
</div>
<div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex items-start justify-between">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant">Penyerahan Terakhir</span>
<div class="flex items-baseline gap-space-xs mt-space-xs">
<span class="font-metric-num text-metric-num text-primary-container" id="history-last-handover"><?= $latest ?></span>
</div>
<div class="flex items-center gap-1.5 mt-space-sm font-label-sm text-label-sm text-on-surface-variant">
<span class="material-symbols-outlined text-[16px] text-primary-container">schedule</span>
<span>Tanggal WITA</span>
</div>
</div>
<div class="w-12 h-12 rounded-xl bg-primary-fixed text-on-primary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[24px] history-summary-icon">check_circle</span>
</div>
</div>
</div>
<!-- FILTER & SEARCH PANEL -->
<form class="p-space-md rounded-xl bg-surface-container-lowest shadow-sm mb-space-md" method="get" action="riwayat.php" data-history-filter>
<input type="hidden" name="jenis" value="<?= $kind ?>">
<div class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-space-md">
<div class="relative flex-1">
<span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">search</span>
<input class="w-full h-11 pl-11 pr-4 bg-surface-container-low text-on-surface placeholder:text-on-surface-variant rounded-xl font-body-md text-body-md focus:outline-none focus:bg-surface-container-lowest focus:shadow-[0_0_0_2px_#184C3A] transition-all" id="tableSearchInput" name="cari" value="<?= escapeHtml($search) ?>" maxlength="120" data-queue-search aria-label="Cari riwayat" placeholder="Cari nomor pesanan atau nama pemesan..." type="text"/>
</div>
<div class="flex flex-wrap items-center gap-space-sm shrink-0">
<input class="h-11 w-48 max-w-full px-3.5 rounded-xl bg-surface-container-low text-on-surface font-label-lg text-label-lg focus:outline-none focus:ring-2 focus:ring-primary cursor-pointer" id="dateRangeFilter" name="bulan" value="<?= $month ?>" data-current-month="<?= $currentMonth ?>" data-queue-date aria-label="Filter bulan penyerahan" type="month">
<a class="h-11 px-space-md rounded-xl bg-surface-container text-on-surface-variant hover:text-on-surface font-label-lg text-label-lg transition-colors flex items-center gap-1.5" href="riwayat.php?jenis=<?= $kind ?>">
<span class="material-symbols-outlined text-[18px]">restart_alt</span>
<span>Reset</span>
</a>
</div>
</div>
</form>
<div class="w-full bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden flex flex-col">
<div class="overflow-x-auto w-full">
<table class="w-full text-left" id="orderHistoryTable">
<thead class="bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider">
<tr>
<th class="py-3.5 px-space-md">Nomor Pesanan</th>
<th class="py-3.5 px-space-md">Nama Pemesan</th>
<th class="py-3.5 px-space-md">Rincian Produk</th>
<th class="py-3.5 px-space-md">Waktu Penyerahan</th>
<th class="py-3.5 px-space-md text-center">Status</th>
<th class="py-3.5 px-space-md text-right">Aksi</th>
</tr>
</thead>
<tbody class="divide-y-0" id="orderTableBody">
<?php foreach ($orders as $index => $order): ?>
<?php $handedAt = orderLocalTime($order['handed_at']); ?>
<tr class="order-row hover:bg-surface-container-low transition-colors group"
    data-search="<?= escapeHtml($order['order_no'] . ' ' . $order['customer_name']) ?>" data-date="<?= $handedAt->format('Y-m-d') ?>" data-total-cents="<?= moneyCents($order['estimated_total']) ?>" <?= isset($visible[$index]) ? '' : 'hidden' ?>>
<td class="py-4 px-space-md font-metric-num text-primary-container font-bold"><?= escapeHtml($order['order_no']) ?></td>
<td class="py-4 px-space-md font-semibold"><?= escapeHtml($order['customer_name']) ?></td>
<td class="py-4 px-space-md">
<?php foreach ($order['items'] as $item): ?>
<div class="font-body-md text-body-md"><?= escapeHtml($item['name']) ?> &middot; <strong class="text-primary-container"><?= escapeHtml($item['quantity']) ?></strong></div>
<?php endforeach; ?>
</td>
<td class="py-4 px-space-md"><?= $handedAt->format('d/m/Y H.i') ?> WITA</td>
<td class="py-4 px-space-md text-center">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-primary-container"></span><?= escapeHtml(orderStatusLabel($order['status'], $kind, $order['fulfillment_method'])) ?></span>
<span class="block mt-1 text-xs text-on-surface-variant">Pembayaran: <?= escapeHtml(orderPaymentStatusLabel($order['payment_sale'])) ?></span>
</td>
<td class="py-4 px-space-md text-right"><button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-surface-container text-primary-container hover:bg-primary-container hover:text-on-primary font-label-sm text-label-sm font-semibold"
    type="button" data-order-detail="<?= escapeHtml($order['order_no']) ?>">Detail <span aria-hidden="true" class="material-symbols-outlined text-[16px]">visibility</span></button></td>
</tr>
<?php endforeach; ?>
<tr data-queue-empty <?= $visible ? 'hidden' : '' ?>><td colspan="6" class="p-6 text-center text-sm">Tidak ada pesanan yang cocok pada bulan ini.</td></tr>
</tbody>
</table>
</div>
<div class="p-space-md bg-surface-container-low font-body-sm text-body-sm text-on-surface-variant">
<span data-queue-count><?= count($visible) ?></span> pesanan telah diserahkan
<p role="alert" data-queue-error hidden class="text-red-700"></p>
</div>
</div>
<!-- INTERACTIVE MODAL DETAIL RIWAYAT PESANAN -->
<div class="fixed inset-0 z-50 bg-inverse-surface/40 backdrop-blur-sm hidden flex items-center justify-center p-space-md transition-opacity" id="historyModalOverlay" data-queue-modal role="dialog" aria-modal="true" aria-label="Detail riwayat pesanan">
<div class="bg-surface-container-lowest rounded-2xl shadow-xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden animate-[scale_0.2s_ease-out]">
<!-- Header Modal -->
<div class="p-space-lg bg-surface-container-low flex items-center justify-between shrink-0">
<div class="flex items-center gap-space-sm min-w-0">
<div class="w-10 h-10 rounded-xl bg-primary-fixed text-primary-container flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">task_alt</span>
</div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-2">
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold truncate" id="modalOrderCode" data-order-field="number"></h2>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant">Serah terima tercatat</span>
</div>
</div>
<div class="flex items-center gap-space-sm shrink-0">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-container text-on-primary font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-primary-fixed"></span>
            <span data-order-field="status"></span>
          </span>
<button class="w-8 h-8 rounded-full bg-surface-container text-on-surface-variant hover:text-on-surface flex items-center justify-center transition-colors" data-close-order-detail type="button" aria-label="Tutup detail">
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">close</span>
</button>
</div>
</div>
<!-- Konten Modal (Read-Only 2 Kolom) -->
<div class="p-space-lg overflow-y-auto space-y-space-lg flex-1">
<!-- Grid Informasi Pemesan & Pengambilan -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
<!-- Kolom 1: Data Pemesan -->
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-secondary font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">person</span>
              Informasi Pemesan
            </span>
<div class="mt-1 space-y-2">
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Nama Pemesan</span>
<span class="font-title-md text-title-md text-on-surface font-semibold" id="modalCustomerName" data-order-field="name"></span>
</div>
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Geotag</span>
<span class="font-body-md text-body-md text-on-surface font-medium" id="modalCustomerCoordinates" data-order-field="coordinates"></span>
<?php require __DIR__ . '/../app/order-map-link.php'; ?>
</div>
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Email</span>
<span class="font-body-md text-body-md text-on-surface" id="modalCustomerEmail" data-order-field="email"></span>
</div>
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Nomor Telepon</span>
<span class="font-body-md text-body-md text-on-surface" data-order-field="phone"></span>
</div>
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Alamat Pelanggan</span>
<span class="font-body-sm text-body-sm text-on-surface" id="modalCustomerAddress" data-order-field="address"></span>
</div>
</div>
</div>
<!-- Kolom 2: Jadwal & Lokasi Pengambilan -->
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-primary font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">event_available</span>
              Jadwal &amp; Penerimaan
            </span>
<div class="mt-1 space-y-2">
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Waktu Penyerahan</span>
<span class="font-title-md text-title-md text-on-surface font-semibold" id="modalPickupTime" data-order-field="handed_at"></span>
</div>
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Metode Penerimaan</span>
<span class="font-body-md text-body-md text-on-surface font-medium flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary-container">store</span>
                  <span data-order-field="fulfillment"></span>
                </span>
</div>
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Catatan Pelanggan</span>
<p class="font-body-sm text-body-sm text-on-surface bg-surface-container-lowest p-2.5 rounded-lg italic" id="modalCustomerNotes" data-order-field="notes"></p>
</div>
</div>
</div>
</div>
<!-- Rincian Produk & Biaya -->
<div class="flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant font-bold">Rincian Produk &amp; Biaya</span>
<div class="rounded-xl overflow-hidden bg-surface-container-low">
<table class="w-full text-left">
<thead class="bg-surface-container text-on-surface-variant font-label-sm text-label-sm">
<tr>
<th class="py-2.5 px-3">Item Pesanan</th>
<th class="py-2.5 px-3 text-center">Jumlah</th>
<th class="py-2.5 px-3 text-right">Harga Satuan</th>
<th class="py-2.5 px-3 text-right">Subtotal</th>
</tr>
</thead>
<tbody class="divide-y-0 text-on-surface font-body-sm text-body-sm" data-order-items></tbody>
</table>
<template data-order-item-template>
<tr class="bg-surface-container-lowest">
<td class="py-3 px-3 font-semibold" data-item-name></td>
<td class="py-3 px-3 text-center font-medium" data-item-quantity></td>
<td class="py-3 px-3 text-right" data-item-price></td>
<td class="py-3 px-3 text-right font-semibold" data-item-subtotal></td>
</tr>
</template>
<!-- Summary Billing -->
<div class="p-space-md bg-surface-container flex flex-col gap-1">
<div class="flex items-center justify-between font-body-sm text-body-sm text-on-surface-variant">
<span>Metode Pembayaran</span>
<span class="font-medium text-on-surface flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary-container">paid</span>
                  <span data-order-field="payment"></span>
                </span>
</div>
<?php require __DIR__ . '/../app/order-payment-fields.php'; ?>
<div class="flex items-center justify-between pt-2">
<span class="font-title-md text-title-md text-on-surface font-bold">Total Estimasi</span>
<span class="font-metric-num text-[20px] text-primary-container font-bold" id="modalTotalAmount" data-order-field="total"></span>
</div>
</div>
</div>
</div>
<!-- Penegasan Sistem (Read-Only Alert) -->
<div class="p-3.5 rounded-xl bg-primary-fixed/50 flex items-start gap-3">
<span class="material-symbols-outlined text-[20px] text-primary-container shrink-0 mt-0.5 history-summary-icon">check_circle</span>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm font-bold text-on-primary-fixed">Status Final: Riwayat Diarsipkan</span>
<p class="font-body-sm text-body-sm text-on-primary-fixed-variant leading-relaxed">
              Penyerahan pesanan kepada pemesan sudah tercatat. Detail ini tersedia untuk dilihat kembali.
            </p>
</div>
</div>
</div>
<!-- Footer Modal: STRICTLY ONLY ONE BUTTON ("Tutup") -->
<div class="p-space-md bg-surface-container-low flex items-center justify-end shrink-0">
<button class="h-11 px-space-xl rounded-xl bg-surface-container text-on-surface font-label-lg text-label-lg hover:bg-surface-container-high transition-colors flex items-center justify-center gap-1.5" data-close-order-detail type="button">
<span>Tutup</span>
</button>
</div>
</div>
</div>
<script src="../assets/js/pages/order-queue.js?v=<?= filemtime(__DIR__ . '/../assets/js/pages/order-queue.js') ?>"></script>
</div></main></div></body></html>
