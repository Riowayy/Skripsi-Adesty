<?php
require __DIR__ . '/../app/bootstrap.php';
requireRole('owner');
?>
<!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_dashboard" name="shell-type"/><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,600;0,700;1,400;1,600;1,700&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="../assets/css/pages/owner-tables.css">
<link rel="stylesheet" href="../assets/css/components/owner-sidebar.css">
<script src="../assets/js/components/owner-sidebar.js" defer></script>
<script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "on-primary-fixed-variant": "#1c4f3d", "on-surface": "#141e18", "secondary-container": "#fca95f", "surface-variant": "#dae5dc", "on-tertiary-fixed": "#1d1c14", "primary-fixed-dim": "#9dd2ba", "on-primary-fixed": "#002116", "on-secondary-container": "#733d00", "inverse-surface": "#29332c", "on-error": "#ffffff", "secondary": "#8e4e08", "outline": "#707974", "outline-variant": "#c0c9c2", "surface-container-low": "#ebf7ed", "on-primary": "#ffffff", "on-secondary": "#ffffff", "on-primary-container": "#88bba4", "primary-fixed": "#b8eed5", "surface": "#f1fcf3", "on-tertiary-container": "#b5b0a5", "inverse-primary": "#9dd2ba", "secondary-fixed": "#ffdcc2", "error-container": "#ffdad6", "surface-bright": "#f1fcf3", "tertiary-fixed-dim": "#cbc6bb", "inverse-on-surface": "#e8f4ea", "surface-container-lowest": "#ffffff", "on-secondary-fixed": "#2e1500", "on-tertiary": "#ffffff", "on-error-container": "#93000a", "on-secondary-fixed-variant": "#6d3a00", "on-tertiary-fixed-variant": "#49473e", "surface-container-high": "#e0ebe2", "secondary-fixed-dim": "#ffb77b", "surface-tint": "#366854", "error": "#ba1a1a", "tertiary-fixed": "#e8e2d6", "surface-container": "#e5f1e7", "surface-dim": "#d1ddd4", "background": "#f1fcf3", "tertiary": "#2f2d25", "tertiary-container": "#46433b", "on-background": "#141e18", "primary-container": "#184c3a", "surface-container-highest": "#dae5dc", "on-surface-variant": "#404944", "primary": "#003525" }, "borderRadius": { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" }, "spacing": { "space-xs": "0.25rem", "gutter-md": "1.25rem", "space-xl": "2rem", "margin-md": "1.5rem", "margin": "1rem", "gutter": "1rem", "margin-lg": "2rem", "gutter-lg": "1.5rem", "space-sm": "0.5rem", "space-lg": "1.5rem", "space-md": "1rem" }, "fontFamily": { "metric-num": [ "Plus Jakarta Sans" ], "headline-lg": [ "Plus Jakarta Sans" ], "label-lg": [ "Plus Jakarta Sans" ], "title-md": [ "Plus Jakarta Sans" ], "body-md": [ "Plus Jakarta Sans" ], "body-lg": [ "Plus Jakarta Sans" ], "display-lg": [ "Plus Jakarta Sans" ], "label-md": [ "Plus Jakarta Sans" ], "headline-lg-mobile": [ "Plus Jakarta Sans" ], "headline-sm": [ "Plus Jakarta Sans" ], "label-sm": [ "Plus Jakarta Sans" ], "display-lg-mobile": [ "Plus Jakarta Sans" ], "headline-md": [ "Plus Jakarta Sans" ], "body-sm": [ "Plus Jakarta Sans" ] }, "fontSize": { "metric-num": [ "28px", { "lineHeight": "34px", "letterSpacing": "-0.02em", "fontWeight": "700" } ], "headline-lg": [ "32px", { "lineHeight": "40px", "letterSpacing": "-0.015em", "fontWeight": "600" } ], "label-lg": [ "14px", { "lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "600" } ], "title-md": [ "16px", { "lineHeight": "24px", "letterSpacing": "0em", "fontWeight": "600" } ], "body-md": [ "14px", { "lineHeight": "22px", "letterSpacing": "0em", "fontWeight": "400" } ], "body-lg": [ "16px", { "lineHeight": "26px", "letterSpacing": "0em", "fontWeight": "400" } ], "display-lg": [ "40px", { "lineHeight": "48px", "letterSpacing": "-0.02em", "fontWeight": "700" } ], "label-md": [ "12px", { "lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "600" } ], "headline-lg-mobile": [ "24px", { "lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "600" } ], "headline-sm": [ "18px", { "lineHeight": "26px", "letterSpacing": "-0.005em", "fontWeight": "600" } ], "label-sm": [ "10px", { "lineHeight": "14px", "letterSpacing": "0.04em", "fontWeight": "700" } ], "display-lg-mobile": [ "30px", { "lineHeight": "38px", "letterSpacing": "-0.02em", "fontWeight": "700" } ], "headline-md": [ "22px", { "lineHeight": "30px", "letterSpacing": "-0.01em", "fontWeight": "600" } ], "body-sm": [ "12px", { "lineHeight": "18px", "letterSpacing": "0.01em", "fontWeight": "400" } ] } } } };</script>
<title>Riwayat Pesanan | Toko Berkat Ikhtiar</title>
</head><body class="owner-layout-fixed bg-surface font-body-md text-on-surface antialiased">
<?php
$activePage = 'riwayat';
require __DIR__ . '/partials/sidebar.php';
?>
<div class="owner-sidebar-offset"><header class="fixed top-0 owner-sidebar-header right-0 h-16 bg-surface/80 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between px-gutter-lg"><div class="flex items-center gap-space-sm"><span class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant">Sistem Manajemen Toko</span></div><div class="flex items-center gap-space-md"><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div></div></header><main class="w-full pt-16 px-gutter-lg bg-surface min-h-screen"><div class="flex flex-col w-full pb-margin-lg">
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
        Lihat riwayat pesanan terjadwal yang telah diserahkan kepada pelanggan secara tepat waktu.
      </p>
</div>
<!-- Right Header Quick Controls -->
<div class="flex items-center gap-space-sm">
<button class="h-11 px-space-md rounded-xl bg-surface-container-lowest text-primary-container font-label-lg text-label-lg shadow-sm hover:bg-surface-container transition-all flex items-center gap-space-xs" data-print-history type="button">
<span class="material-symbols-outlined text-[18px]">receipt_long</span>
<span>Cetak Rekap</span>
</button>
<button class="h-11 px-space-md rounded-xl bg-primary-container text-on-primary font-label-lg text-label-lg shadow-sm hover:opacity-95 transition-all flex items-center gap-space-xs" data-export-history type="button">
<span class="material-symbols-outlined text-[18px]">file_download</span>
<span>Ekspor Excel</span>
</button>
</div>
</div>
<!-- SUMMARY STATS (3 Minimal Clean Cards) -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-md mb-space-lg">
<!-- Card 1 -->
<div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex items-start justify-between">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant">Total Pesanan Diambil</span>
<div class="flex items-baseline gap-space-xs mt-space-xs">
<span class="font-metric-num text-metric-num text-on-surface">142</span>
<span class="font-title-md text-title-md text-on-surface-variant">Pesanan</span>
</div>
<div class="flex items-center gap-1.5 mt-space-sm font-label-sm text-label-sm text-primary-container font-semibold">
<span class="material-symbols-outlined text-[16px]">trending_up</span>
<span>+12 pesanan dari bulan lalu</span>
</div>
</div>
<div class="w-12 h-12 rounded-xl bg-primary-fixed text-on-primary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[24px] history-summary-icon">inventory</span>
</div>
</div>
<!-- Card 2 -->
<div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex items-start justify-between">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant">Nilai Pesanan Selesai</span>
<div class="flex items-baseline gap-space-xs mt-space-xs">
<span class="font-metric-num text-metric-num text-on-surface">Rp 6.850.000</span>
</div>
<div class="flex items-center gap-1.5 mt-space-sm font-label-sm text-label-sm text-on-surface-variant">
<span class="material-symbols-outlined text-[16px] text-secondary">verified</span>
<span>100% lunas terselesaikan</span>
</div>
</div>
<div class="w-12 h-12 rounded-xl bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[24px] history-summary-icon">payments</span>
</div>
</div>
<!-- Card 3 -->
<div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex items-start justify-between">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant">Rata-rata Ketepatan Waktu</span>
<div class="flex items-baseline gap-space-xs mt-space-xs">
<span class="font-metric-num text-metric-num text-primary-container">100%</span>
</div>
<div class="flex items-center gap-1.5 mt-space-sm font-label-sm text-label-sm text-on-surface-variant">
<span class="material-symbols-outlined text-[16px] text-primary-container">schedule</span>
<span>Semua diambil tepat jadwal</span>
</div>
</div>
<div class="w-12 h-12 rounded-xl bg-primary-fixed text-on-primary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[24px] history-summary-icon">check_circle</span>
</div>
</div>
</div>
<!-- FILTER & SEARCH PANEL -->
<div class="p-space-md rounded-xl bg-surface-container-lowest shadow-sm mb-space-md">
<div class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-space-md">
<!-- Search Field -->
<div class="relative flex-1">
<span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">search</span>
<input class="w-full h-11 pl-11 pr-4 bg-surface-container-low text-on-surface placeholder:text-on-surface-variant rounded-xl font-body-md text-body-md focus:outline-none focus:bg-surface-container-lowest focus:shadow-[0_0_0_2px_#184C3A] transition-all" id="tableSearchInput" placeholder="Cari nomor pesanan atau nama pemesan..." type="text"/>
</div>
<!-- Date Dropdown Filter & Reset -->
<div class="flex items-center gap-space-sm shrink-0">
<div class="relative">
<div class="h-11 px-3.5 rounded-xl bg-surface-container-low text-on-surface flex items-center gap-2 cursor-pointer">
<span class="material-symbols-outlined text-[18px] text-on-surface-variant">calendar_month</span>
<select class="bg-transparent font-label-lg text-label-lg text-on-surface focus:outline-none cursor-pointer pr-4" id="dateRangeFilter">
<option value="all">Semua Tanggal (Bulan Ini: Nov 2026)</option>
<option value="26">26 November 2026</option>
<option value="25">25 November 2026</option>
<option value="24">24 November 2026</option>
</select>
</div>
</div>
<button class="h-11 px-space-md rounded-xl bg-surface-container text-on-surface-variant hover:text-on-surface font-label-lg text-label-lg transition-colors flex items-center gap-1.5" data-reset-history-filters type="button">
<span class="material-symbols-outlined text-[18px]">restart_alt</span>
<span>Reset</span>
</button>
</div>
</div>
</div>
<!-- TABLE CONTAINER (Modern Clean Table) -->
<div class="w-full bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden flex flex-col">
<div class="overflow-x-auto w-full">
<table class="w-full text-left" id="orderHistoryTable">
<thead class="bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider">
<tr>
<th class="py-3.5 px-space-md">Nomor Pesanan</th>
<th class="py-3.5 px-space-md">Nama Pemesan</th>
<th class="py-3.5 px-space-md">Rincian Produk</th>
<th class="py-3.5 px-space-md">Jadwal Pengambilan</th>
<th class="py-3.5 px-space-md text-center">Status</th>
<th class="py-3.5 px-space-md text-right">Aksi</th>
</tr>
</thead>
<tbody class="divide-y-0" id="orderTableBody">
<!-- Row 1 -->
<tr class="hover:bg-surface-container-low transition-colors group cursor-pointer" data-detail-id="PSN-0008">
<td class="py-4 px-space-md align-middle">
<span class="font-metric-num text-[14px] text-primary-container font-bold tracking-tight">PSN-0008</span>
</td>
<td class="py-4 px-space-md align-middle">
<div class="flex flex-col min-w-0">
<span class="font-title-md text-title-md text-on-surface font-semibold truncate">Ibu Dewi Anggraini</span>
<span class="font-body-sm text-body-sm text-on-surface-variant tracking-normal">0812-9988-1122</span>
</div>
</td>
<td class="py-4 px-space-md align-middle">
<div class="flex items-center gap-2">
<span class="inline-block w-2 h-2 rounded-full bg-primary shrink-0"></span>
<span class="font-body-md text-body-md text-on-surface">Kue Putu Ayu — <strong class="font-semibold text-primary-container">60 pcs</strong></span>
</div>
</td>
<td class="py-4 px-space-md align-middle">
<div class="flex flex-col">
<span class="font-body-md text-body-md text-on-surface font-medium">26 Nov 2026</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">10.00 WITA</span>
</div>
</td>
<td class="py-4 px-space-md align-middle text-center">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm uppercase tracking-wider font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-primary-container"></span>
                Diambil
              </span>
</td>
<td class="py-4 px-space-md align-middle text-right">
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-surface-container text-primary-container hover:bg-primary-container hover:text-on-primary font-label-sm text-label-sm font-semibold transition-all shadow-xs" type="button">
<span>Detail</span>
<span class="material-symbols-outlined text-[16px]">visibility</span>
</button>
</td>
</tr>
<!-- Row 2 -->
<tr class="hover:bg-surface-container-low transition-colors group cursor-pointer bg-surface-container-lowest" data-detail-id="PSN-0007">
<td class="py-4 px-space-md align-middle">
<span class="font-metric-num text-[14px] text-primary-container font-bold tracking-tight">PSN-0007</span>
</td>
<td class="py-4 px-space-md align-middle">
<div class="flex flex-col min-w-0">
<span class="font-title-md text-title-md text-on-surface font-semibold truncate">Bapak Rudi Hartono</span>
<span class="font-body-sm text-body-sm text-on-surface-variant tracking-normal">0852-3344-5566</span>
</div>
</td>
<td class="py-4 px-space-md align-middle">
<div class="flex items-center gap-2">
<span class="inline-block w-2 h-2 rounded-full bg-primary shrink-0"></span>
<span class="font-body-md text-body-md text-on-surface">Risoles Ragout (40), Pastel Sayur (20)</span>
</div>
</td>
<td class="py-4 px-space-md align-middle">
<div class="flex flex-col">
<span class="font-body-md text-body-md text-on-surface font-medium">26 Nov 2026</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">09.30 WITA</span>
</div>
</td>
<td class="py-4 px-space-md align-middle text-center">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm uppercase tracking-wider font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-primary-container"></span>
                Diambil
              </span>
</td>
<td class="py-4 px-space-md align-middle text-right">
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-surface-container text-primary-container hover:bg-primary-container hover:text-on-primary font-label-sm text-label-sm font-semibold transition-all shadow-xs" type="button">
<span>Detail</span>
<span class="material-symbols-outlined text-[16px]">visibility</span>
</button>
</td>
</tr>
<!-- Row 3 -->
<tr class="hover:bg-surface-container-low transition-colors group cursor-pointer" data-detail-id="PSN-0005">
<td class="py-4 px-space-md align-middle">
<span class="font-metric-num text-[14px] text-primary-container font-bold tracking-tight">PSN-0005</span>
</td>
<td class="py-4 px-space-md align-middle">
<div class="flex flex-col min-w-0">
<span class="font-title-md text-title-md text-on-surface font-semibold truncate">Ibu Hj. Siti Rahmah</span>
<span class="font-body-sm text-body-sm text-on-surface-variant tracking-normal">0813-7711-2299</span>
</div>
</td>
<td class="py-4 px-space-md align-middle">
<div class="flex items-center gap-2">
<span class="inline-block w-2 h-2 rounded-full bg-primary shrink-0"></span>
<span class="font-body-md text-body-md text-on-surface">Bolu Gulung Pandan Keju — <strong class="font-semibold text-primary-container">3 loyang</strong></span>
</div>
</td>
<td class="py-4 px-space-md align-middle">
<div class="flex flex-col">
<span class="font-body-md text-body-md text-on-surface font-medium">25 Nov 2026</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">14.00 WITA</span>
</div>
</td>
<td class="py-4 px-space-md align-middle text-center">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm uppercase tracking-wider font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-primary-container"></span>
                Diambil
              </span>
</td>
<td class="py-4 px-space-md align-middle text-right">
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-surface-container text-primary-container hover:bg-primary-container hover:text-on-primary font-label-sm text-label-sm font-semibold transition-all shadow-xs" type="button">
<span>Detail</span>
<span class="material-symbols-outlined text-[16px]">visibility</span>
</button>
</td>
</tr>
<!-- Row 4 -->
<tr class="hover:bg-surface-container-low transition-colors group cursor-pointer bg-surface-container-lowest" data-detail-id="PSN-0004">
<td class="py-4 px-space-md align-middle">
<span class="font-metric-num text-[14px] text-primary-container font-bold tracking-tight">PSN-0004</span>
</td>
<td class="py-4 px-space-md align-middle">
<div class="flex flex-col min-w-0">
<span class="font-title-md text-title-md text-on-surface font-semibold truncate">Bapak Gunawan Pratama</span>
<span class="font-body-sm text-body-sm text-on-surface-variant tracking-normal">0821-4455-6677</span>
</div>
</td>
<td class="py-4 px-space-md align-middle">
<div class="flex items-center gap-2">
<span class="inline-block w-2 h-2 rounded-full bg-primary shrink-0"></span>
<span class="font-body-md text-body-md text-on-surface">Nona Manis (50), Kue Sus Vla (30)</span>
</div>
</td>
<td class="py-4 px-space-md align-middle">
<div class="flex flex-col">
<span class="font-body-md text-body-md text-on-surface font-medium">25 Nov 2026</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">11.00 WITA</span>
</div>
</td>
<td class="py-4 px-space-md align-middle text-center">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm uppercase tracking-wider font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-primary-container"></span>
                Diambil
              </span>
</td>
<td class="py-4 px-space-md align-middle text-right">
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-surface-container text-primary-container hover:bg-primary-container hover:text-on-primary font-label-sm text-label-sm font-semibold transition-all shadow-xs" type="button">
<span>Detail</span>
<span class="material-symbols-outlined text-[16px]">visibility</span>
</button>
</td>
</tr>
<!-- Row 5 -->
<tr class="hover:bg-surface-container-low transition-colors group cursor-pointer" data-detail-id="PSN-0002">
<td class="py-4 px-space-md align-middle">
<span class="font-metric-num text-[14px] text-primary-container font-bold tracking-tight">PSN-0002</span>
</td>
<td class="py-4 px-space-md align-middle">
<div class="flex flex-col min-w-0">
<span class="font-title-md text-title-md text-on-surface font-semibold truncate">Ibu Ratna Kusuma</span>
<span class="font-body-sm text-body-sm text-on-surface-variant tracking-normal">0819-2233-8899</span>
</div>
</td>
<td class="py-4 px-space-md align-middle">
<div class="flex items-center gap-2">
<span class="inline-block w-2 h-2 rounded-full bg-primary shrink-0"></span>
<span class="font-body-md text-body-md text-on-surface">Pastel Sayur Telur — <strong class="font-semibold text-primary-container">50 pcs</strong></span>
</div>
</td>
<td class="py-4 px-space-md align-middle">
<div class="flex flex-col">
<span class="font-body-md text-body-md text-on-surface font-medium">24 Nov 2026</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">08.30 WITA</span>
</div>
</td>
<td class="py-4 px-space-md align-middle text-center">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm uppercase tracking-wider font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-primary-container"></span>
                Diambil
              </span>
</td>
<td class="py-4 px-space-md align-middle text-right">
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-surface-container text-primary-container hover:bg-primary-container hover:text-on-primary font-label-sm text-label-sm font-semibold transition-all shadow-xs" type="button">
<span>Detail</span>
<span class="material-symbols-outlined text-[16px]">visibility</span>
</button>
</td>
</tr>
<!-- Row 6 -->
<tr class="hover:bg-surface-container-low transition-colors group cursor-pointer bg-surface-container-lowest" data-detail-id="PSN-0001">
<td class="py-4 px-space-md align-middle">
<span class="font-metric-num text-[14px] text-primary-container font-bold tracking-tight">PSN-0001</span>
</td>
<td class="py-4 px-space-md align-middle">
<div class="flex flex-col min-w-0">
<span class="font-title-md text-title-md text-on-surface font-semibold truncate">Bapak Ir. Bambang</span>
<span class="font-body-sm text-body-sm text-on-surface-variant tracking-normal">0811-9090-3344</span>
</div>
</td>
<td class="py-4 px-space-md align-middle">
<div class="flex items-center gap-2">
<span class="inline-block w-2 h-2 rounded-full bg-primary shrink-0"></span>
<span class="font-body-md text-body-md text-on-surface">Lemper Ayam (40), Risoles (40)</span>
</div>
</td>
<td class="py-4 px-space-md align-middle">
<div class="flex flex-col">
<span class="font-body-md text-body-md text-on-surface font-medium">24 Nov 2026</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">10.00 WITA</span>
</div>
</td>
<td class="py-4 px-space-md align-middle text-center">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm uppercase tracking-wider font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-primary-container"></span>
                Diambil
              </span>
</td>
<td class="py-4 px-space-md align-middle text-right">
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-surface-container text-primary-container hover:bg-primary-container hover:text-on-primary font-label-sm text-label-sm font-semibold transition-all shadow-xs" type="button">
<span>Detail</span>
<span class="material-symbols-outlined text-[16px]">visibility</span>
</button>
</td>
</tr>
</tbody>
</table>
</div>
<!-- TABLE FOOTER & PAGINATION -->
<div class="p-space-md bg-surface-container-low flex flex-col sm:flex-row items-center justify-between gap-space-sm">
<div class="flex items-center gap-2 font-body-sm text-body-sm text-on-surface-variant">
<span class="w-2 h-2 rounded-full bg-primary-container"></span>
<span>Menampilkan <strong>6</strong> dari <strong>142</strong> pesanan dalam riwayat • Data tersinkronisasi otomatis</span>
</div>
<div class="flex items-center gap-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant mr-2">Halaman 1 dari 24</span>
<button class="w-9 h-9 rounded-lg bg-surface-container-lowest text-on-surface-variant/40 flex items-center justify-center cursor-not-allowed" disabled="" type="button">
<span class="material-symbols-outlined text-[18px]">chevron_left</span>
</button>
<button class="w-9 h-9 rounded-lg bg-primary-container text-on-primary flex items-center justify-center font-label-sm text-label-sm font-bold shadow-xs" type="button">
          1
        </button>
<button class="w-9 h-9 rounded-lg bg-surface-container-lowest text-on-surface hover:bg-surface-container flex items-center justify-center font-label-sm text-label-sm transition-colors" type="button">
          2
        </button>
<button class="w-9 h-9 rounded-lg bg-surface-container-lowest text-on-surface hover:bg-surface-container flex items-center justify-center font-label-sm text-label-sm transition-colors" type="button">
          3
        </button>
<span class="px-1 text-on-surface-variant">...</span>
<button class="w-9 h-9 rounded-lg bg-surface-container-lowest text-on-surface hover:bg-surface-container flex items-center justify-center font-label-sm text-label-sm transition-colors" type="button">
          24
        </button>
<button class="w-9 h-9 rounded-lg bg-surface-container-lowest text-on-surface hover:bg-surface-container flex items-center justify-center transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">chevron_right</span>
</button>
</div>
</div>
</div>
<!-- INTERACTIVE MODAL DETAIL RIWAYAT PESANAN -->
<div class="fixed inset-0 z-50 bg-inverse-surface/40 backdrop-blur-sm hidden flex items-center justify-center p-space-md transition-opacity" id="historyModalOverlay">
<div class="bg-surface-container-lowest rounded-2xl shadow-xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden animate-[scale_0.2s_ease-out]">
<!-- Header Modal -->
<div class="p-space-lg bg-surface-container-low flex items-center justify-between shrink-0">
<div class="flex items-center gap-space-sm min-w-0">
<div class="w-10 h-10 rounded-xl bg-primary-fixed text-primary-container flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">task_alt</span>
</div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-2">
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold truncate" id="modalOrderCode">Detail Riwayat Pesanan - #PSN-0008</h2>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant">Transaksi selesai &amp; serah terima sukses</span>
</div>
</div>
<div class="flex items-center gap-space-sm shrink-0">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-container text-on-primary font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-primary-fixed"></span>
            Diambil (Selesai)
          </span>
<button class="w-8 h-8 rounded-full bg-surface-container text-on-surface-variant hover:text-on-surface flex items-center justify-center transition-colors" data-close-history-detail type="button">
<span class="material-symbols-outlined text-[18px]">close</span>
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
<span class="font-title-md text-title-md text-on-surface font-semibold" id="modalCustomerName">Ibu Dewi Anggraini</span>
</div>
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Nomor WhatsApp</span>
<span class="font-body-md text-body-md text-on-surface font-medium" id="modalCustomerPhone">0812-9988-1122</span>
</div>
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Email</span>
<span class="font-body-md text-body-md text-on-surface" id="modalCustomerEmail">dewi.anggraini@gmail.com</span>
</div>
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Alamat Pelanggan</span>
<span class="font-body-sm text-body-sm text-on-surface" id="modalCustomerAddress">Jl. A. Yani KM 2.5, Paringin Selatan, Balangan</span>
</div>
</div>
</div>
<!-- Kolom 2: Jadwal & Lokasi Pengambilan -->
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-primary font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">event_available</span>
              Jadwal &amp; Pengambilan
            </span>
<div class="mt-1 space-y-2">
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Waktu Penyerahan</span>
<span class="font-title-md text-title-md text-on-surface font-semibold" id="modalPickupTime">Kamis, 26 Nov 2026 — 10.00 WITA</span>
</div>
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Metode Pengambilan</span>
<span class="font-body-md text-body-md text-on-surface font-medium flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary-container">store</span>
                  Diambil Langsung di Toko
                </span>
</div>
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Catatan Pelanggan</span>
<p class="font-body-sm text-body-sm text-on-surface bg-surface-container-lowest p-2.5 rounded-lg italic" id="modalCustomerNotes">
                  "Mohon dikemas dalam 2 kotak bertutup transparan untuk acara arisan keluarga."
                </p>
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
<tbody class="divide-y-0 text-on-surface font-body-sm text-body-sm" id="modalItemTable">
<tr class="bg-surface-container-lowest">
<td class="py-3 px-3">
<div class="flex flex-col">
<span class="font-semibold text-on-surface">Kue Putu Ayu</span>
<span class="text-on-surface-variant font-body-sm text-[11px]">Varian pandan kelapa kukus khas</span>
</div>
</td>
<td class="py-3 px-3 text-center font-medium">60 pcs</td>
<td class="py-3 px-3 text-right">Rp 3.000</td>
<td class="py-3 px-3 text-right font-semibold text-on-surface">Rp 180.000</td>
</tr>
</tbody>
</table>
<!-- Summary Billing -->
<div class="p-space-md bg-surface-container flex flex-col gap-1">
<div class="flex items-center justify-between font-body-sm text-body-sm text-on-surface-variant">
<span>Metode Pembayaran</span>
<span class="font-medium text-on-surface flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary-container">paid</span>
                  Tunai (Lunas saat penyerahan)
                </span>
</div>
<div class="flex items-center justify-between pt-2">
<span class="font-title-md text-title-md text-on-surface font-bold">Total Pembayaran</span>
<span class="font-metric-num text-[20px] text-primary-container font-bold" id="modalTotalAmount">Rp 180.000</span>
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
              Pesanan ini telah diserahkan kepada pemesan dan tercatat sebagai riwayat transaksi pesanan selesai. Data ini dikunci dan tidak dapat diubah kembali.
            </p>
</div>
</div>
</div>
<!-- Footer Modal: STRICTLY ONLY ONE BUTTON ("Tutup") -->
<div class="p-space-md bg-surface-container-low flex items-center justify-end shrink-0">
<button class="h-11 px-space-xl rounded-xl bg-surface-container text-on-surface font-label-lg text-label-lg hover:bg-surface-container-high transition-colors flex items-center justify-center gap-1.5" data-close-history-detail type="button">
<span>Tutup</span>
</button>
</div>
</div>
</div>
<!-- Interactive JavaScript logic -->
<script src="../assets/js/pages/owner-riwayat.js"></script>
</div></main></div></body></html>