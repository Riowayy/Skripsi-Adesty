<?php
require __DIR__ . '/../app/bootstrap.php';
requireRole('cashier');
?>
<!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_standard" name="shell-type"/><link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="../assets/css/pages/kasir-pesanan.css">
<script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "on-secondary-container": "#733d00", "on-background": "#141e18", "on-primary-fixed-variant": "#1c4f3d", "on-primary-container": "#88bba4", "on-surface": "#141e18", "inverse-on-surface": "#e8f4ea", "surface-dim": "#d1ddd4", "primary-fixed-dim": "#9dd2ba", "primary-fixed": "#b8eed5", "outline-variant": "#c0c9c2", "secondary-fixed-dim": "#ffb77b", "surface-container": "#e5f1e7", "surface-bright": "#f1fcf3", "surface-container-high": "#e0ebe2", "error": "#ba1a1a", "on-primary": "#ffffff", "on-primary-fixed": "#002116", "surface-container-highest": "#dae5dc", "on-error": "#ffffff", "secondary": "#8e4e08", "on-tertiary-container": "#b5b0a5", "tertiary": "#2f2d25", "primary": "#003525", "on-secondary": "#ffffff", "surface-variant": "#dae5dc", "surface-container-low": "#ebf7ed", "inverse-primary": "#9dd2ba", "outline": "#707974", "error-container": "#ffdad6", "tertiary-fixed": "#e8e2d6", "background": "#f1fcf3", "surface-container-lowest": "#ffffff", "on-tertiary-fixed-variant": "#49473e", "on-secondary-fixed-variant": "#6d3a00", "primary-container": "#184c3a", "inverse-surface": "#29332c", "tertiary-container": "#46433b", "tertiary-fixed-dim": "#cbc6bb", "on-surface-variant": "#404944", "secondary-fixed": "#ffdcc2", "surface": "#f1fcf3", "secondary-container": "#fca95f", "on-error-container": "#93000a", "surface-tint": "#366854", "on-tertiary": "#ffffff", "on-tertiary-fixed": "#1d1c14", "on-secondary-fixed": "#2e1500" }, "borderRadius": { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" }, "spacing": { "space-md": "1rem", "gutter-md": "1.25rem", "space-sm": "0.5rem", "space-xl": "2rem", "space-xs": "0.25rem", "space-lg": "1.5rem", "gutter-lg": "1.5rem", "margin-lg": "2rem", "margin-md": "1.5rem", "margin": "1rem", "gutter": "1rem" }, "fontFamily": { "title-md": [ "Plus Jakarta Sans" ], "label-lg": [ "Plus Jakarta Sans" ], "headline-lg": [ "Plus Jakarta Sans" ], "headline-md": [ "Plus Jakarta Sans" ], "body-lg": [ "Plus Jakarta Sans" ], "body-sm": [ "Plus Jakarta Sans" ], "headline-sm": [ "Plus Jakarta Sans" ], "label-md": [ "Plus Jakarta Sans" ], "display-lg": [ "Plus Jakarta Sans" ], "metric-num": [ "Plus Jakarta Sans" ], "label-sm": [ "Plus Jakarta Sans" ], "body-md": [ "Plus Jakarta Sans" ], "headline-lg-mobile": [ "Plus Jakarta Sans" ], "display-lg-mobile": [ "Plus Jakarta Sans" ] }, "fontSize": { "title-md": [ "16px", { "lineHeight": "24px", "letterSpacing": "0em", "fontWeight": "600" } ], "label-lg": [ "14px", { "lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "600" } ], "headline-lg": [ "32px", { "lineHeight": "40px", "letterSpacing": "-0.015em", "fontWeight": "600" } ], "headline-md": [ "22px", { "lineHeight": "30px", "letterSpacing": "-0.01em", "fontWeight": "600" } ], "body-lg": [ "16px", { "lineHeight": "26px", "letterSpacing": "0em", "fontWeight": "400" } ], "body-sm": [ "12px", { "lineHeight": "18px", "letterSpacing": "0.01em", "fontWeight": "400" } ], "headline-sm": [ "18px", { "lineHeight": "26px", "letterSpacing": "-0.005em", "fontWeight": "600" } ], "label-md": [ "12px", { "lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "600" } ], "display-lg": [ "40px", { "lineHeight": "48px", "letterSpacing": "-0.02em", "fontWeight": "700" } ], "metric-num": [ "28px", { "lineHeight": "34px", "letterSpacing": "-0.02em", "fontWeight": "700" } ], "label-sm": [ "10px", { "lineHeight": "14px", "letterSpacing": "0.04em", "fontWeight": "700" } ], "body-md": [ "14px", { "lineHeight": "22px", "letterSpacing": "0em", "fontWeight": "400" } ], "headline-lg-mobile": [ "24px", { "lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "600" } ], "display-lg-mobile": [ "30px", { "lineHeight": "38px", "letterSpacing": "-0.02em", "fontWeight": "700" } ] } } } };</script>
<title>Pesanan Hari Ini | Toko Berkat Ikhtiar</title>
</head><body class="bg-surface-container-lowest font-body-md text-on-surface antialiased"><header class="fixed top-0 left-0 right-0 w-full z-50 bg-surface-container-lowest border-b border-outline-variant/30 shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-16 w-full px-gutter-lg flex items-center justify-between"><div class="flex items-center gap-space-md"><div class="w-10 h-10 rounded-lg bg-surface-container-low flex items-center justify-center text-primary-container"><span class="material-symbols-outlined text-2xl">storefront</span></div><div class="flex flex-col"><span class="font-title-md text-title-md text-on-surface leading-tight">Toko Berkat Ikhtiar</span><span class="font-body-sm text-body-sm text-on-surface-variant">Kasir — Pesanan Hari Ini</span></div></div><div class="flex items-center gap-space-lg"><div class="hidden sm:flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md bg-surface-container-low px-space-md py-space-xs rounded-lg"><span class="material-symbols-outlined text-[16px]">schedule</span><span>14.32 WITA • 27 Nov 2026</span></div><div class="flex items-center gap-space-sm pl-space-sm"><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div><span class="font-label-lg text-label-lg text-on-surface hidden md:inline-block">Kasir Operasional</span></div>
<?php require __DIR__ . '/../app/logout-form.php'; ?></div></div></header><main class="w-full pt-16 pb-28 bg-[#FCFBF7] min-h-screen"><div class="flex flex-col w-full">
<div class="w-full max-w-[1380px] mx-auto px-margin-lg py-space-xl flex flex-col gap-space-xl">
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
          Daftar pesanan yang diajukan untuk dipenuhi pada hari yang sama.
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
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
<!-- Total Pesanan -->
<div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm flex flex-col justify-between gap-space-md">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface-variant">Total Pesanan Hari Ini</span>
<div class="w-10 h-10 rounded-xl bg-surface-container-low flex items-center justify-center text-primary-container">
<span class="material-symbols-outlined text-[22px]">receipt_long</span>
</div>
</div>
<div>
<div class="font-metric-num text-metric-num text-on-surface leading-none">6 <span class="font-title-md text-title-md font-normal text-on-surface-variant">pesanan</span></div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-space-xs">Diajukan hari ini</p>
</div>
</div>
<!-- Menunggu Disiapkan -->
<div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm flex flex-col justify-between gap-space-md">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface-variant">Menunggu Disiapkan</span>
<div class="w-10 h-10 rounded-xl bg-secondary-fixed/40 flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[22px]">hourglass_top</span>
</div>
</div>
<div>
<div class="font-metric-num text-metric-num text-secondary leading-none">2 <span class="font-title-md text-title-md font-normal text-on-surface-variant">pesanan</span></div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-space-xs">Perlu dipersiapkan dapur</p>
</div>
</div>
<!-- Siap Diambil -->
<div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm flex flex-col justify-between gap-space-md">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface-variant">Siap Diambil</span>
<div class="w-10 h-10 rounded-xl bg-primary-fixed/50 flex items-center justify-center text-primary-container">
<span class="material-symbols-outlined text-[22px]">inventory_2</span>
</div>
</div>
<div>
<div class="font-metric-num text-metric-num text-primary-container leading-none">3 <span class="font-title-md text-title-md font-normal text-on-surface-variant">pesanan</span></div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-space-xs">Menunggu kedatangan pelanggan</p>
</div>
</div>
<!-- Selesai Diambil -->
<div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm flex flex-col justify-between gap-space-md">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface-variant">Selesai Diambil</span>
<div class="w-10 h-10 rounded-xl bg-surface-container-high flex items-center justify-center text-on-surface-variant">
<span class="material-symbols-outlined text-[22px]">check_circle</span>
</div>
</div>
<div>
<div class="font-metric-num text-metric-num text-on-surface leading-none">1 <span class="font-title-md text-title-md font-normal text-on-surface-variant">pesanan</span></div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-space-xs">Telah tuntas diserahkan</p>
</div>
</div>
</div>
<!-- 3. Search & Filter Bar -->
<div class="bg-surface-container-lowest p-space-md rounded-2xl shadow-sm flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-space-md">
<!-- Search Field -->
<div class="relative w-full lg:w-[380px]">
<span class="material-symbols-outlined absolute left-space-md top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">search</span>
<input class="w-full h-11 pl-11 pr-space-md bg-surface-container-low rounded-xl font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant/70 focus:outline-none focus:bg-surface-container-lowest transition-colors" id="order-search" placeholder="Cari nomor pesanan atau nama pemesan..." type="text"/>
</div>
<!-- Quick Filter Chips & Date Picker Badge -->
<div class="flex flex-wrap items-center gap-space-sm justify-between lg:justify-end">
<div class="inline-flex p-1 bg-surface-container-low rounded-xl overflow-x-auto">
<button class="status-tab-btn active px-space-md py-1.5 rounded-lg font-label-md text-label-md text-on-primary bg-primary-container shadow-xs transition-all" data-filter="all">Semua (6)</button>
<button class="status-tab-btn px-space-md py-1.5 rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-all" data-filter="waiting">Menunggu (2)</button>
<button class="status-tab-btn px-space-md py-1.5 rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-all" data-filter="ready">Siap (3)</button>
<button class="status-tab-btn px-space-md py-1.5 rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-all" data-filter="done">Selesai (1)</button>
</div>
<div class="flex items-center gap-space-xs bg-surface-container-low px-space-md py-2 rounded-xl text-on-surface font-label-md text-label-md shadow-2xs">
<span class="material-symbols-outlined text-[18px] text-primary-container">calendar_today</span>
<span>Hari Ini — 27 November 2026</span>
<span class="material-symbols-outlined text-[16px] text-on-surface-variant">expand_more</span>
</div>
</div>
</div>
<!-- 4. Main Order Table -->
<div class="bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden flex flex-col">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low text-on-surface-variant font-label-md text-label-md">
<th class="py-space-md px-space-lg font-semibold tracking-wide">No. Pesanan</th>
<th class="py-space-md px-space-md font-semibold tracking-wide">Nama Pemesan</th>
<th class="py-space-md px-space-md font-semibold tracking-wide">Produk &amp; Jumlah</th>
<th class="py-space-md px-space-md font-semibold tracking-wide">Waktu Pengambilan</th>
<th class="py-space-md px-space-md font-semibold tracking-wide">Status</th>
<th class="py-space-md px-space-lg text-right font-semibold tracking-wide">Aksi</th>
</tr>
</thead>
<tbody class="font-body-md text-body-md text-on-surface" id="orders-table-body">
<!-- Row 1 -->
<tr class="order-row transition-colors hover:bg-surface-container-low/50" data-search="psn-014 rani anindita 0812-3344-5566 putu ayu risoles" data-status="waiting">
<td class="py-space-lg px-space-lg">
<span class="font-title-md text-title-md text-primary-container font-semibold">PSN-014</span>
<span class="block font-body-sm text-body-sm text-on-surface-variant mt-0.5">07.15 WITA</span>
</td>
<td class="py-space-lg px-space-md">
<div class="font-title-md text-title-md text-on-surface">Rani Anindita</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">0812-3344-5566</div>
</td>
<td class="py-space-lg px-space-md">
<div class="font-body-md text-body-md text-on-surface">Putu Ayu <span class="font-semibold text-primary-container">(20 pcs)</span></div>
<div class="font-body-sm text-body-sm text-on-surface-variant">Risoles <span class="font-semibold text-primary-container">(10 pcs)</span></div>
</td>
<td class="py-space-lg px-space-md">
<div class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-lg bg-surface-container font-title-md text-title-md text-on-surface">
<span class="material-symbols-outlined text-[16px] text-primary-container">schedule</span>
<span>08.00 WITA</span>
</div>
</td>
<td class="py-space-lg px-space-md">
<span class="inline-flex items-center gap-1.5 px-space-md py-1 rounded-full bg-secondary-fixed/50 text-on-secondary-container font-label-md text-label-md">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
                  Menunggu Disiapkan
                </span>
</td>
<td class="py-space-lg px-space-lg text-right">
<button class="inline-flex items-center justify-center gap-space-xs px-space-md py-2 rounded-xl bg-surface-container-low text-primary-container hover:bg-primary-container hover:text-on-primary transition-all font-label-lg text-label-lg" data-order-id="PSN-014">
<span class="material-symbols-outlined text-[18px]">visibility</span>
<span>Lihat</span>
</button>
</td>
</tr>
<!-- Row 2 -->
<tr class="order-row transition-colors hover:bg-surface-container-low/50" data-search="psn-015 budi santoso 0852-7788-9900 pastel" data-status="waiting">
<td class="py-space-lg px-space-lg">
<span class="font-title-md text-title-md text-primary-container font-semibold">PSN-015</span>
<span class="block font-body-sm text-body-sm text-on-surface-variant mt-0.5">07.45 WITA</span>
</td>
<td class="py-space-lg px-space-md">
<div class="font-title-md text-title-md text-on-surface">Budi Santoso</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">0852-7788-9900</div>
</td>
<td class="py-space-lg px-space-md">
<div class="font-body-md text-body-md text-on-surface">Pastel <span class="font-semibold text-primary-container">(25 pcs)</span></div>
</td>
<td class="py-space-lg px-space-md">
<div class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-lg bg-surface-container font-title-md text-title-md text-on-surface">
<span class="material-symbols-outlined text-[16px] text-primary-container">schedule</span>
<span>09.00 WITA</span>
</div>
</td>
<td class="py-space-lg px-space-md">
<span class="inline-flex items-center gap-1.5 px-space-md py-1 rounded-full bg-secondary-fixed/50 text-on-secondary-container font-label-md text-label-md">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
                  Menunggu Disiapkan
                </span>
</td>
<td class="py-space-lg px-space-lg text-right">
<button class="inline-flex items-center justify-center gap-space-xs px-space-md py-2 rounded-xl bg-surface-container-low text-primary-container hover:bg-primary-container hover:text-on-primary transition-all font-label-lg text-label-lg" data-order-id="PSN-015">
<span class="material-symbols-outlined text-[18px]">visibility</span>
<span>Lihat</span>
</button>
</td>
</tr>
<!-- Row 3 -->
<tr class="order-row transition-colors hover:bg-surface-container-low/50" data-search="psn-016 siti rahma 0813-1122-3344 bolu gulung" data-status="ready">
<td class="py-space-lg px-space-lg">
<span class="font-title-md text-title-md text-primary-container font-semibold">PSN-016</span>
<span class="block font-body-sm text-body-sm text-on-surface-variant mt-0.5">08.10 WITA</span>
</td>
<td class="py-space-lg px-space-md">
<div class="font-title-md text-title-md text-on-surface">Siti Rahma</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">0813-1122-3344</div>
</td>
<td class="py-space-lg px-space-md">
<div class="font-body-md text-body-md text-on-surface">Bolu Gulung <span class="font-semibold text-primary-container">(1 loyang)</span></div>
</td>
<td class="py-space-lg px-space-md">
<div class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-lg bg-surface-container font-title-md text-title-md text-on-surface">
<span class="material-symbols-outlined text-[16px] text-primary-container">schedule</span>
<span>10.00 WITA</span>
</div>
</td>
<td class="py-space-lg px-space-md">
<span class="inline-flex items-center gap-1.5 px-space-md py-1 rounded-full bg-primary-fixed/60 text-primary font-label-md text-label-md">
<span class="w-2 h-2 rounded-full bg-primary"></span>
                  Siap Diambil
                </span>
</td>
<td class="py-space-lg px-space-lg text-right">
<button class="inline-flex items-center justify-center gap-space-xs px-space-md py-2 rounded-xl bg-surface-container-low text-primary-container hover:bg-primary-container hover:text-on-primary transition-all font-label-lg text-label-lg" data-order-id="PSN-016">
<span class="material-symbols-outlined text-[18px]">visibility</span>
<span>Lihat</span>
</button>
</td>
</tr>
<!-- Row 4 -->
<tr class="order-row transition-colors hover:bg-surface-container-low/50" data-search="psn-017 andi pratama 0821-4455-6677 putu ayu pastel" data-status="ready">
<td class="py-space-lg px-space-lg">
<span class="font-title-md text-title-md text-primary-container font-semibold">PSN-017</span>
<span class="block font-body-sm text-body-sm text-on-surface-variant mt-0.5">08.40 WITA</span>
</td>
<td class="py-space-lg px-space-md">
<div class="font-title-md text-title-md text-on-surface">Andi Pratama</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">0821-4455-6677</div>
</td>
<td class="py-space-lg px-space-md">
<div class="font-body-md text-body-md text-on-surface">Putu Ayu <span class="font-semibold text-primary-container">(15 pcs)</span></div>
<div class="font-body-sm text-body-sm text-on-surface-variant">Pastel <span class="font-semibold text-primary-container">(10 pcs)</span></div>
</td>
<td class="py-space-lg px-space-md">
<div class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-lg bg-surface-container font-title-md text-title-md text-on-surface">
<span class="material-symbols-outlined text-[16px] text-primary-container">schedule</span>
<span>11.00 WITA</span>
</div>
</td>
<td class="py-space-lg px-space-md">
<span class="inline-flex items-center gap-1.5 px-space-md py-1 rounded-full bg-primary-fixed/60 text-primary font-label-md text-label-md">
<span class="w-2 h-2 rounded-full bg-primary"></span>
                  Siap Diambil
                </span>
</td>
<td class="py-space-lg px-space-lg text-right">
<button class="inline-flex items-center justify-center gap-space-xs px-space-md py-2 rounded-xl bg-surface-container-low text-primary-container hover:bg-primary-container hover:text-on-primary transition-all font-label-lg text-label-lg" data-order-id="PSN-017">
<span class="material-symbols-outlined text-[18px]">visibility</span>
<span>Lihat</span>
</button>
</td>
</tr>
<!-- Row 5 -->
<tr class="order-row transition-colors hover:bg-surface-container-low/50" data-search="psn-018 dewi lestari 0819-2233-4455 nona manis" data-status="ready">
<td class="py-space-lg px-space-lg">
<span class="font-title-md text-title-md text-primary-container font-semibold">PSN-018</span>
<span class="block font-body-sm text-body-sm text-on-surface-variant mt-0.5">09.15 WITA</span>
</td>
<td class="py-space-lg px-space-md">
<div class="font-title-md text-title-md text-on-surface">Dewi Lestari</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">0819-2233-4455</div>
</td>
<td class="py-space-lg px-space-md">
<div class="font-body-md text-body-md text-on-surface">Nona Manis <span class="font-semibold text-primary-container">(20 pcs)</span></div>
</td>
<td class="py-space-lg px-space-md">
<div class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-lg bg-surface-container font-title-md text-title-md text-on-surface">
<span class="material-symbols-outlined text-[16px] text-primary-container">schedule</span>
<span>12.00 WITA</span>
</div>
</td>
<td class="py-space-lg px-space-md">
<span class="inline-flex items-center gap-1.5 px-space-md py-1 rounded-full bg-primary-fixed/60 text-primary font-label-md text-label-md">
<span class="w-2 h-2 rounded-full bg-primary"></span>
                  Siap Diambil
                </span>
</td>
<td class="py-space-lg px-space-lg text-right">
<button class="inline-flex items-center justify-center gap-space-xs px-space-md py-2 rounded-xl bg-surface-container-low text-primary-container hover:bg-primary-container hover:text-on-primary transition-all font-label-lg text-label-lg" data-order-id="PSN-018">
<span class="material-symbols-outlined text-[18px]">visibility</span>
<span>Lihat</span>
</button>
</td>
</tr>
<!-- Row 6 -->
<tr class="order-row transition-colors hover:bg-surface-container-low/50" data-search="psn-019 fajar hidayat 0878-5566-7788 risoles" data-status="done">
<td class="py-space-lg px-space-lg">
<span class="font-title-md text-title-md text-primary-container font-semibold">PSN-019</span>
<span class="block font-body-sm text-body-sm text-on-surface-variant mt-0.5">09.50 WITA</span>
</td>
<td class="py-space-lg px-space-md">
<div class="font-title-md text-title-md text-on-surface">Fajar Hidayat</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">0878-5566-7788</div>
</td>
<td class="py-space-lg px-space-md">
<div class="font-body-md text-body-md text-on-surface">Risoles <span class="font-semibold text-primary-container">(20 pcs)</span></div>
</td>
<td class="py-space-lg px-space-md">
<div class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-lg bg-surface-container font-title-md text-title-md text-on-surface">
<span class="material-symbols-outlined text-[16px] text-primary-container">schedule</span>
<span>12.30 WITA</span>
</div>
</td>
<td class="py-space-lg px-space-md">
<span class="inline-flex items-center gap-1.5 px-space-md py-1 rounded-full bg-surface-container-high text-on-surface-variant font-label-md text-label-md">
<span class="w-2 h-2 rounded-full bg-outline"></span>
                  Selesai Diambil
                </span>
</td>
<td class="py-space-lg px-space-lg text-right">
<button class="inline-flex items-center justify-center gap-space-xs px-space-md py-2 rounded-xl bg-surface-container-low text-primary-container hover:bg-primary-container hover:text-on-primary transition-all font-label-lg text-label-lg" data-order-id="PSN-019">
<span class="material-symbols-outlined text-[18px]">visibility</span>
<span>Lihat</span>
</button>
</td>
</tr>
</tbody>
</table>
</div>
<!-- 5. Pagination Section -->
<div class="p-space-lg bg-surface-container-lowest flex flex-col sm:flex-row items-center justify-between gap-space-md">
<div class="font-body-sm text-body-sm text-on-surface-variant">
          Menampilkan <span class="font-semibold text-on-surface">1–6</span> dari <span class="font-semibold text-on-surface">6</span> pesanan hari ini
        </div>
<div class="flex items-center gap-space-xs">
<button class="h-9 px-space-md rounded-lg font-label-md text-label-md text-on-surface-variant/40 bg-surface-container-low cursor-not-allowed" disabled="">
            Sebelumnya
          </button>
<button class="h-9 w-9 rounded-lg font-label-md text-label-md text-on-primary bg-primary-container font-semibold shadow-xs">
            1
          </button>
<button class="h-9 px-space-md rounded-lg font-label-md text-label-md text-on-surface-variant/40 bg-surface-container-low cursor-not-allowed" disabled="">
            Selanjutnya
          </button>
</div>
</div>
</div>
</div>
<!-- 6. Interactive Modal Pop-Up (Detail Pesanan) -->
<div class="fixed inset-0 z-50 hidden items-center justify-center p-space-md bg-inverse-surface/40 backdrop-blur-xs transition-opacity duration-200" id="order-modal">
<div class="bg-surface-container-lowest w-full max-w-2xl rounded-2xl shadow-xl overflow-hidden flex flex-col max-h-[90vh] animate-in fade-in zoom-in-95 duration-150">
<!-- Modal Header -->
<div class="p-space-lg bg-surface-container-low flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<h2 class="font-headline-sm text-headline-sm text-on-surface">Detail Pesanan</h2>
<span class="inline-flex items-center px-space-sm py-0.5 rounded-full bg-surface-container-lowest text-primary-container font-label-sm text-label-sm uppercase tracking-wide">
            Intraday
          </span>
</div>
<button class="w-9 h-9 rounded-xl flex items-center justify-center text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors" data-close-order-detail>
<span class="material-symbols-outlined text-[22px]">close</span>
</button>
</div>
<!-- Modal Body (Scrollable) -->
<div class="p-space-lg overflow-y-auto flex flex-col gap-space-lg">
<!-- Order Meta Banner -->
<div class="bg-surface-container-lowest p-space-md rounded-xl bg-gradient-to-r from-surface-container-low to-surface-container flex flex-col sm:flex-row sm:items-center justify-between gap-space-md">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase">Nomor Identifikasi</span>
<span class="font-headline-md text-headline-md text-primary-container font-bold" id="modal-order-id">PSN-014</span>
</div>
<div class="flex flex-wrap gap-space-lg text-left sm:text-right">
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase block">Waktu Pengajuan</span>
<span class="font-label-lg text-label-lg text-on-surface" id="modal-order-timestamp">Hari ini, 07.15 WITA</span>
</div>
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase block">Jadwal Pengambilan</span>
<span class="font-label-lg text-label-lg text-secondary font-bold" id="modal-order-pickup">08.00 WITA</span>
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
                Menunggu Disiapkan
              </span>
</div>
<span class="material-symbols-outlined text-secondary text-[26px]">hourglass_top</span>
</div>
<div class="p-space-md rounded-xl bg-surface-container-low flex items-center justify-between">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase">Metode Penerimaan</span>
<span class="font-label-lg text-label-lg text-on-surface font-semibold mt-1">Diambil di Toko</span>
</div>
<span class="material-symbols-outlined text-primary-container text-[26px]">storefront</span>
</div>
</div>
<!-- Customer Profile Info -->
<div class="flex flex-col gap-space-sm p-space-md rounded-xl bg-surface-container-low">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wide">Informasi Pemesan</span>
<button class="inline-flex items-center gap-1 px-space-sm py-1 rounded-lg bg-surface-container-lowest text-primary-container hover:bg-primary-container hover:text-on-primary transition-all font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[14px]">location_on</span>
              Lihat Lokasi (Geotag)
            </button>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm mt-1">
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Nama Lengkap</span>
<span class="font-title-md text-title-md text-on-surface" id="modal-order-customer">Rani Anindita</span>
</div>
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">No. Telepon / WhatsApp</span>
<span class="font-title-md text-title-md text-on-surface" id="modal-order-phone">0812-3344-5566</span>
</div>
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Alamat Email</span>
<span class="font-body-md text-body-md text-on-surface" id="modal-order-email">rani.anindita@email.com</span>
</div>
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Alamat Lengkap</span>
<span class="font-body-md text-body-md text-on-surface" id="modal-order-address">Jl. Melati No. 14, Paringin Selatan</span>
</div>
</div>
</div>
<!-- Ordered Items Table -->
<div class="flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wide">Rincian Produk Dipesan</span>
<div class="bg-surface-container-low rounded-xl overflow-hidden">
<div class="p-space-md flex flex-col gap-space-sm" id="modal-order-items">
<div class="flex items-center justify-between pb-space-sm border-b border-outline-variant/30">
<div class="flex flex-col">
<span class="font-title-md text-title-md text-on-surface">Putu Ayu</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">20 pcs × Rp3.000</span>
</div>
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Rp60.000</span>
</div>
<div class="flex items-center justify-between">
<div class="flex flex-col">
<span class="font-title-md text-title-md text-on-surface">Risoles</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">10 pcs × Rp4.000</span>
</div>
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Rp40.000</span>
</div>
</div>
<div class="p-space-md bg-surface-container flex items-center justify-between">
<span class="font-title-md text-title-md text-on-surface font-semibold">Total Estimasi</span>
<span class="font-headline-sm text-headline-sm text-primary-container font-bold" id="modal-order-total">Rp100.000</span>
</div>
</div>
</div>
<!-- Notes & Payment Method -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase">Catatan Pelanggan</span>
<p class="font-body-md text-body-md text-on-surface italic" id="modal-order-notes">
              “Mohon dikemas dalam kotak terpisah per 10 pcs, terima kasih.”
            </p>
</div>
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase">Metode Pembayaran</span>
<div class="flex items-center gap-space-xs mt-1">
<span class="material-symbols-outlined text-primary-container text-[20px]">payments</span>
<span class="font-title-md text-title-md text-on-surface" id="modal-order-payment">Tunai (Saat Pengambilan)</span>
</div>
</div>
</div>
</div>
<!-- Modal Footer -->
<div class="p-space-md bg-surface-container-low flex items-center justify-end gap-space-sm">
<button class="px-space-xl h-11 rounded-xl bg-primary-container text-on-primary font-label-lg text-label-lg hover:opacity-95 transition-opacity" data-close-order-detail>
          Tutup
        </button>
</div>
</div>
</div>
<!-- Interactive JavaScript logic -->
<script src="../assets/js/pages/kasir-pesanan.js"></script>
</div></main>
<?php
$activePage = 'pesanan';
require __DIR__ . '/partials/navbar.php';
?>
</body>
</html>