<?php
require __DIR__ . '/../app/bootstrap.php';
$actor = requireRole('cashier');
require __DIR__ . '/../app/order-queue.php';
$orders = loadOrderQueue('intraday', (int) $actor['id']);
$today = stockDateToday();
$counts = array_count_values(array_column($orders, 'status'));
$inProgress = ($counts['submitted'] ?? 0) + ($counts['processing'] ?? 0);
?>
<!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0, interactive-widget=resizes-content" name="viewport"/><meta content="web_standard" name="shell-type"/><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="../assets/css/pages/kasir-pesanan.css">
<link rel="stylesheet" href="../assets/css/components/kasir-layout.css?v=<?= filemtime(__DIR__ . '/../assets/css/components/kasir-layout.css') ?>">
<script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "on-secondary-container": "#733d00", "on-background": "#141e18", "on-primary-fixed-variant": "#1c4f3d", "on-primary-container": "#88bba4", "on-surface": "#141e18", "inverse-on-surface": "#e8f4ea", "surface-dim": "#d1ddd4", "primary-fixed-dim": "#9dd2ba", "primary-fixed": "#b8eed5", "outline-variant": "#c0c9c2", "secondary-fixed-dim": "#ffb77b", "surface-container": "#e5f1e7", "surface-bright": "#f1fcf3", "surface-container-high": "#e0ebe2", "error": "#ba1a1a", "on-primary": "#ffffff", "on-primary-fixed": "#002116", "surface-container-highest": "#dae5dc", "on-error": "#ffffff", "secondary": "#8e4e08", "on-tertiary-container": "#b5b0a5", "tertiary": "#2f2d25", "primary": "#003525", "on-secondary": "#ffffff", "surface-variant": "#dae5dc", "surface-container-low": "#ebf7ed", "inverse-primary": "#9dd2ba", "outline": "#707974", "error-container": "#ffdad6", "tertiary-fixed": "#e8e2d6", "background": "#f1fcf3", "surface-container-lowest": "#ffffff", "on-tertiary-fixed-variant": "#49473e", "on-secondary-fixed-variant": "#6d3a00", "primary-container": "#184c3a", "inverse-surface": "#29332c", "tertiary-container": "#46433b", "tertiary-fixed-dim": "#cbc6bb", "on-surface-variant": "#404944", "secondary-fixed": "#ffdcc2", "surface": "#f1fcf3", "secondary-container": "#fca95f", "on-error-container": "#93000a", "surface-tint": "#366854", "on-tertiary": "#ffffff", "on-tertiary-fixed": "#1d1c14", "on-secondary-fixed": "#2e1500" }, "borderRadius": { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" }, "spacing": { "space-md": "1rem", "gutter-md": "1.25rem", "space-sm": "0.5rem", "space-xl": "2rem", "space-xs": "0.25rem", "space-lg": "1.5rem", "gutter-lg": "1.5rem", "margin-lg": "2rem", "margin-md": "1.5rem", "margin": "1rem", "gutter": "1rem" }, "fontFamily": { "title-md": [ "Plus Jakarta Sans" ], "label-lg": [ "Plus Jakarta Sans" ], "headline-lg": [ "Plus Jakarta Sans" ], "headline-md": [ "Plus Jakarta Sans" ], "body-lg": [ "Plus Jakarta Sans" ], "body-sm": [ "Plus Jakarta Sans" ], "headline-sm": [ "Plus Jakarta Sans" ], "label-md": [ "Plus Jakarta Sans" ], "display-lg": [ "Plus Jakarta Sans" ], "metric-num": [ "Plus Jakarta Sans" ], "label-sm": [ "Plus Jakarta Sans" ], "body-md": [ "Plus Jakarta Sans" ], "headline-lg-mobile": [ "Plus Jakarta Sans" ], "display-lg-mobile": [ "Plus Jakarta Sans" ] }, "fontSize": { "title-md": [ "16px", { "lineHeight": "24px", "letterSpacing": "0em", "fontWeight": "600" } ], "label-lg": [ "14px", { "lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "600" } ], "headline-lg": [ "32px", { "lineHeight": "40px", "letterSpacing": "-0.015em", "fontWeight": "600" } ], "headline-md": [ "22px", { "lineHeight": "30px", "letterSpacing": "-0.01em", "fontWeight": "600" } ], "body-lg": [ "16px", { "lineHeight": "26px", "letterSpacing": "0em", "fontWeight": "400" } ], "body-sm": [ "12px", { "lineHeight": "18px", "letterSpacing": "0.01em", "fontWeight": "400" } ], "headline-sm": [ "18px", { "lineHeight": "26px", "letterSpacing": "-0.005em", "fontWeight": "600" } ], "label-md": [ "12px", { "lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "600" } ], "display-lg": [ "40px", { "lineHeight": "48px", "letterSpacing": "-0.02em", "fontWeight": "700" } ], "metric-num": [ "28px", { "lineHeight": "34px", "letterSpacing": "-0.02em", "fontWeight": "700" } ], "label-sm": [ "10px", { "lineHeight": "14px", "letterSpacing": "0.04em", "fontWeight": "700" } ], "body-md": [ "14px", { "lineHeight": "22px", "letterSpacing": "0em", "fontWeight": "400" } ], "headline-lg-mobile": [ "24px", { "lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "600" } ], "display-lg-mobile": [ "30px", { "lineHeight": "38px", "letterSpacing": "-0.02em", "fontWeight": "700" } ] } } } };</script>
<title>Pesanan Hari Ini | Toko Berkat Ikhtiar</title>
</head><body class="kasir-page bg-surface-container-lowest font-body-md text-on-surface antialiased"><header class="kasir-header fixed top-0 left-0 right-0 w-full z-50 bg-surface-container-lowest border-b border-outline-variant/30 shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-16 w-full px-gutter-lg flex items-center justify-between"><div class="flex items-center gap-space-md"><div class="w-10 h-10 rounded-lg bg-surface-container-low flex items-center justify-center text-primary-container"><span class="material-symbols-outlined text-2xl">storefront</span></div><div class="flex flex-col"><span class="font-title-md text-title-md text-on-surface leading-tight">Toko Berkat Ikhtiar</span><span class="font-body-sm text-body-sm text-on-surface-variant">Kasir — Pesanan Hari Ini</span></div></div><div class="flex items-center gap-space-lg"><div class="hidden sm:flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md bg-surface-container-low px-space-md py-space-xs rounded-lg"><span class="material-symbols-outlined text-[16px]">schedule</span><span><?= date('H.i') ?> WITA &middot; <?= date('d/m/Y') ?></span></div><div class="flex items-center gap-space-sm pl-space-sm"><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div><span class="font-label-lg text-label-lg text-on-surface hidden md:inline-block">Kasir Operasional</span></div>
<?php require __DIR__ . '/../app/logout-form.php'; ?></div></div></header><main class="kasir-main w-full pt-16 pb-28 bg-[#FCFBF7] min-h-screen"><div class="flex flex-col w-full">
<div class="kasir-orders-content w-full max-w-[1380px] mx-auto px-margin-lg py-space-xl flex flex-col gap-space-xl">
<!-- 1. Header Section -->
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
<div class="flex flex-col gap-space-xs">
<div class="flex items-center gap-space-sm flex-wrap">
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Pesanan Hari Ini</h1>
<span class="inline-flex items-center px-space-sm py-0.5 rounded-full bg-surface-container-low text-primary-container font-label-md text-label-md">
            Intraday
          </span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant">
          Pesanan hari ini dan pesanan intraday dari tanggal sebelumnya yang masih perlu ditangani.
        </p>
</div>
<div class="flex items-center gap-space-sm self-start md:self-auto bg-surface-container-lowest px-space-md py-space-sm rounded-xl shadow-sm">
<span class="material-symbols-outlined text-primary-container text-[20px]">timelapse</span>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Jendela Pengambilan</span>
<span class="font-label-lg text-label-lg text-on-surface font-semibold">07.00 – 13.00 WITA</span>
</div>
</div>
</div>
<!-- 2. 4 Horizontal Summary Cards -->
<div class="kasir-orders-summary grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
<!-- Total Pesanan -->
<div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm flex flex-col justify-between gap-space-md">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface-variant">Total Antrean</span>
<div class="w-10 h-10 rounded-xl bg-surface-container-low flex items-center justify-center text-primary-container">
<span class="material-symbols-outlined text-[22px]">receipt_long</span>
</div>
</div>
<div>
<div class="font-metric-num text-metric-num text-on-surface leading-none"><?= count($orders) ?> <span class="font-title-md text-title-md font-normal text-on-surface-variant">pesanan</span></div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-space-xs">Hari ini dan pesanan tertunda</p>
</div>
</div>
<!-- Menunggu Pemeriksaan -->
<div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm flex flex-col justify-between gap-space-md">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface-variant">Menunggu / Diproses</span>
<div class="w-10 h-10 rounded-xl bg-secondary-fixed/40 flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[22px]">hourglass_top</span>
</div>
</div>
<div>
<div class="font-metric-num text-metric-num text-secondary leading-none"><?= $inProgress ?> <span class="font-title-md text-title-md font-normal text-on-surface-variant">pesanan</span></div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-space-xs">Perlu diperiksa kasir</p>
</div>
</div>
<!-- Siap Diambil -->
<div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm flex flex-col justify-between gap-space-md">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface-variant">Siap Diserahkan</span>
<div class="w-10 h-10 rounded-xl bg-primary-fixed/50 flex items-center justify-center text-primary-container">
<span class="material-symbols-outlined text-[22px]">inventory_2</span>
</div>
</div>
<div>
<div class="font-metric-num text-metric-num text-primary-container leading-none"><?= $counts['ready'] ?? 0 ?> <span class="font-title-md text-title-md font-normal text-on-surface-variant">pesanan</span></div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-space-xs">Menunggu serah terima</p>
</div>
</div>
<!-- Selesai Diambil -->
<div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm flex flex-col justify-between gap-space-md">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface-variant">Selesai Diserahkan</span>
<div class="w-10 h-10 rounded-xl bg-surface-container-high flex items-center justify-center text-on-surface-variant">
<span class="material-symbols-outlined text-[22px]">check_circle</span>
</div>
</div>
<div>
<div class="font-metric-num text-metric-num text-on-surface leading-none"><?= $counts['handed_over'] ?? 0 ?> <span class="font-title-md text-title-md font-normal text-on-surface-variant">pesanan</span></div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-space-xs">Telah tuntas diserahkan</p>
</div>
</div>
</div>
<!-- 3. Search & Filter Bar -->
<div class="kasir-orders-filter bg-surface-container-lowest p-space-md rounded-2xl shadow-sm flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-space-md">
<!-- Search Field -->
<div class="relative w-full lg:w-[380px]">
<span class="material-symbols-outlined absolute left-space-md top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">search</span>
<input class="w-full h-11 pl-11 pr-space-md bg-surface-container-low rounded-xl font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant/70 focus:outline-none focus:bg-surface-container-lowest transition-colors" id="order-search" data-queue-search aria-label="Cari pengajuan" placeholder="Cari nomor pesanan atau nama pemesan..." type="text"/>
</div>
<!-- Quick Filter Chips & Date Picker Badge -->
<div class="flex flex-wrap items-center gap-space-sm justify-between lg:justify-end">
<div class="inline-flex p-1 bg-surface-container-low rounded-xl overflow-x-auto">
<button data-queue-tab class="status-tab-btn px-space-md py-1.5 rounded-lg font-label-md text-label-md text-on-primary bg-primary-container shadow-xs transition-all" data-filter="all" aria-pressed="true">Semua (<?= count($orders) ?>)</button>
<button data-queue-tab class="status-tab-btn px-space-md py-1.5 rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-all" data-filter="waiting" aria-pressed="false">Menunggu / Diproses (<?= $inProgress ?>)</button>
<button data-queue-tab class="status-tab-btn px-space-md py-1.5 rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-all" data-filter="ready" aria-pressed="false">Siap (<?= $counts['ready'] ?? 0 ?>)</button>
<button data-queue-tab class="status-tab-btn px-space-md py-1.5 rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-all" data-filter="done" aria-pressed="false">Selesai (<?= $counts['handed_over'] ?? 0 ?>)</button>
</div>
<div class="flex items-center gap-space-xs bg-surface-container-low px-space-md py-2 rounded-xl text-on-surface font-label-md text-label-md shadow-2xs">
<span class="material-symbols-outlined text-[18px] text-primary-container">calendar_today</span>
<span>Hari Ini &middot; <?= date('d/m/Y') ?> WITA</span>
<span class="material-symbols-outlined text-[16px] text-on-surface-variant">expand_more</span>
</div>
</div>
</div>
<!-- 4. Main Order Table -->
<div class="bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden flex flex-col">
<div class="overflow-x-auto">
<table class="kasir-orders-table w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low text-on-surface-variant font-label-md text-label-md">
<th class="py-space-md px-space-lg font-semibold tracking-wide">No. Pesanan</th>
<th class="py-space-md px-space-md font-semibold tracking-wide">Nama Pemesan</th>
<th class="py-space-md px-space-md font-semibold tracking-wide">Produk &amp; Jumlah</th>
<th class="py-space-md px-space-md font-semibold tracking-wide">Waktu Penerimaan</th>
<th class="py-space-md px-space-md font-semibold tracking-wide">Status</th>
<th class="py-space-md px-space-lg text-right font-semibold tracking-wide">Aksi</th>
</tr>
</thead>
<tbody class="font-body-md text-body-md text-on-surface" id="orders-table-body">
<?php foreach ($orders as $order):
    $scheduled = orderLocalTime($order['scheduled_at']);
    $scheduleFormat = $scheduled->format('Y-m-d') < $today ? 'd/m/Y H.i' : 'H.i';
?>
<tr class="order-row transition-colors hover:bg-surface-container-low/50" data-status="<?= match ($order['status']) { 'ready' => 'ready', 'handed_over' => 'done', default => 'waiting' } ?>"
    data-search="<?= escapeHtml($order['order_no'] . ' ' . $order['customer_name']) ?>">
<td class="py-space-lg px-space-lg"><span class="font-title-md text-title-md text-primary-container font-semibold"><?= escapeHtml($order['order_no']) ?></span>
<span class="block font-body-sm text-body-sm text-on-surface-variant mt-0.5"><?= orderLocalTime($order['order_placed_at'])->format('H.i') ?> WITA</span></td>
<td class="py-space-lg px-space-md font-title-md text-title-md"><?= escapeHtml($order['customer_name']) ?></td>
<td class="py-space-lg px-space-md">
<?php foreach ($order['items'] as $item): ?>
<div><?= escapeHtml($item['name']) ?> <span class="font-semibold text-primary-container">(<?= escapeHtml($item['quantity']) ?>)</span></div>
<?php endforeach; ?>
</td>
<td class="py-space-lg px-space-md"><div class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-lg bg-surface-container font-title-md text-title-md">
<span aria-hidden="true" class="material-symbols-outlined text-[16px] text-primary-container">schedule</span>
<?= $scheduled->format($scheduleFormat) ?> WITA</div></td>
<td class="py-space-lg px-space-md"><span class="inline-flex items-center gap-1.5 px-space-md py-1 rounded-full bg-secondary-fixed/50 text-on-secondary-container font-label-md text-label-md">
<span class="w-2 h-2 rounded-full bg-secondary"></span><?= escapeHtml(orderStatusLabel($order['status'], 'intraday', $order['fulfillment_method'])) ?></span>
<span class="block mt-1 text-xs text-on-surface-variant">Pembayaran: <?= escapeHtml(orderPaymentStatusLabel($order['payment_sale'])) ?></span></td>
<td class="py-space-lg px-space-lg text-right"><button type="button" class="inline-flex items-center justify-center gap-space-xs px-space-md py-2 rounded-xl bg-surface-container-low text-primary-container hover:bg-primary-container hover:text-on-primary transition-all font-label-lg text-label-lg"
    data-order-detail="<?= escapeHtml($order['order_no']) ?>"><span aria-hidden="true" class="material-symbols-outlined text-[18px]">visibility</span>Lihat</button></td>
</tr>
<?php endforeach; ?>
<tr data-queue-empty <?= $orders ? 'hidden' : '' ?>><td colspan="6" class="p-6 text-center text-sm">Belum ada pengajuan yang cocok.</td></tr>
</tbody>
</table>
</div>
<p class="p-space-lg font-body-sm text-body-sm text-on-surface-variant"><span data-queue-count><?= count($orders) ?></span> pesanan dalam antrean</p>
<p role="alert" data-queue-error hidden class="p-space-lg text-red-700"></p>
</div>
</div>
<!-- 6. Interactive Modal Pop-Up (Detail Pesanan) -->
<div class="fixed inset-0 hidden items-center justify-center p-space-md bg-inverse-surface/40 backdrop-blur-xs transition-opacity duration-200" id="order-modal" data-queue-modal data-csrf="<?= escapeHtml(csrfToken()) ?>" role="dialog" aria-modal="true" aria-label="Detail pengajuan">
<div class="bg-surface-container-lowest w-full max-w-2xl rounded-2xl shadow-xl overflow-hidden flex flex-col max-h-[90vh] animate-in fade-in zoom-in-95 duration-150">
<!-- Modal Header -->
<div class="p-space-lg bg-surface-container-low flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<h2 class="font-headline-sm text-headline-sm text-on-surface">Detail Pesanan</h2>
<span class="inline-flex items-center px-space-sm py-0.5 rounded-full bg-surface-container-lowest text-primary-container font-label-sm text-label-sm uppercase tracking-wide">
            Intraday
          </span>
</div>
<button class="w-9 h-9 rounded-xl flex items-center justify-center text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors" data-close-order-detail type="button" aria-label="Tutup detail">
<span aria-hidden="true" class="material-symbols-outlined text-[22px]">close</span>
</button>
</div>
<!-- Modal Body (Scrollable) -->
<div class="kasir-order-detail-body p-space-lg overflow-y-auto flex flex-col gap-space-lg">
<!-- Order Meta Banner -->
<div class="bg-surface-container-lowest p-space-md rounded-xl bg-gradient-to-r from-surface-container-low to-surface-container flex flex-col sm:flex-row sm:items-center justify-between gap-space-md">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase">Nomor Identifikasi</span>
<span class="font-headline-md text-headline-md text-primary-container font-bold" id="modal-order-id" data-order-field="number"></span>
</div>
<div class="flex flex-wrap gap-space-lg text-left sm:text-right">
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase block">Waktu Pengajuan</span>
<span class="font-label-lg text-label-lg text-on-surface" id="modal-order-timestamp" data-order-field="placed"></span>
</div>
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase block">Jadwal Penerimaan</span>
<span class="font-label-lg text-label-lg text-secondary font-bold" id="modal-order-pickup" data-order-field="time"></span>
</div>
</div>
</div>
<!-- Status & Delivery Method Row -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div class="p-space-md rounded-xl bg-surface-container-low flex items-center justify-between">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase">Status Pemesanan</span>
<span class="inline-flex items-center gap-1.5 mt-1 font-label-lg text-label-lg font-semibold text-secondary" id="modal-order-status">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
                <span data-order-field="status"></span>
              </span>
</div>
<span class="material-symbols-outlined text-secondary text-[26px]">hourglass_top</span>
</div>
<div class="p-space-md rounded-xl bg-surface-container-low flex items-center justify-between">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase">Metode Penerimaan</span>
<span class="font-label-lg text-label-lg text-on-surface font-semibold mt-1" data-order-field="fulfillment"></span>
</div>
<span class="material-symbols-outlined text-primary-container text-[26px]">storefront</span>
</div>
</div>
<!-- Customer Profile Info -->
<div class="flex flex-col gap-space-sm p-space-md rounded-xl bg-surface-container-low">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wide">Informasi Pemesan</span>

</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm mt-1">
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Nama Lengkap</span>
<span class="font-title-md text-title-md text-on-surface" id="modal-order-customer" data-order-field="name"></span>
</div>
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Geotag</span>
<span class="font-title-md text-title-md text-on-surface" id="modal-order-coordinates" data-order-field="coordinates"></span>
<?php require __DIR__ . '/../app/order-map-link.php'; ?>
</div>
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Alamat Email</span>
<span class="font-body-md text-body-md text-on-surface" id="modal-order-email" data-order-field="email"></span>
</div>
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Alamat Lengkap</span>
<span class="font-body-md text-body-md text-on-surface" id="modal-order-address" data-order-field="address"></span>
</div>
</div>
</div>
<!-- Ordered Items Table -->
<div class="flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wide">Rincian Produk Dipesan</span>
<div class="bg-surface-container-low rounded-xl overflow-hidden">
<div class="p-space-md flex flex-col gap-space-sm" data-order-items></div>
<template data-order-item-template><div class="flex items-center justify-between pb-space-sm border-b border-outline-variant/30">
<div class="flex flex-col"><span class="font-title-md text-title-md text-on-surface" data-item-name></span>
<span class="font-body-sm text-body-sm text-on-surface-variant" data-item-detail></span></div>
<span class="font-label-lg text-label-lg text-on-surface font-semibold" data-item-subtotal></span>
</div></template>
<div class="p-space-md bg-surface-container flex items-center justify-between">
<span class="font-title-md text-title-md text-on-surface font-semibold">Total Estimasi</span>
<span class="font-headline-sm text-headline-sm text-primary-container font-bold" id="modal-order-total" data-order-field="total"></span>
</div>
</div>
</div>
<!-- Notes & Payment Method -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase">Catatan Pelanggan</span>
<p class="font-body-md text-body-md text-on-surface italic" id="modal-order-notes" data-order-field="notes"></p>
</div>
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase">Metode Pembayaran</span>
<div class="flex items-center gap-space-xs mt-1">
<span class="material-symbols-outlined text-primary-container text-[20px]">payments</span>
<span class="font-title-md text-title-md text-on-surface" id="modal-order-payment" data-order-field="payment"></span>
</div>
<?php require __DIR__ . '/../app/order-payment-fields.php'; ?>
</div>
</div>
</div>
<p data-order-field="schedule_note" class="px-space-lg text-sm text-secondary"></p>
<p data-order-action-error role="alert" hidden class="px-space-lg text-sm text-red-700"></p>
<!-- Modal Footer -->
<div class="p-space-md bg-surface-container-low flex items-center justify-end gap-space-sm">
<button class="px-space-xl h-11 rounded-xl bg-primary-container text-on-primary font-label-lg text-label-lg hover:opacity-95 transition-opacity" data-close-order-detail>
          Tutup
        </button>
<button class="px-space-xl h-11 rounded-xl bg-primary-container text-on-primary font-label-lg text-label-lg hover:opacity-95" data-order-action type="button" hidden></button>
</div>
</div>
</div>
<!-- Interactive JavaScript logic -->
<script src="../assets/js/pages/order-queue.js?v=<?= filemtime(__DIR__ . '/../assets/js/pages/order-queue.js') ?>"></script>
</div></main>
<?php
$activePage = 'pesanan';
require __DIR__ . '/partials/navbar.php';
?>
</body>
</html>
