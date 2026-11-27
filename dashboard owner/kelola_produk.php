<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta content="width=device-width, initial-scale=1.0" name="viewport"><meta content="web_dashboard" name="shell-type"><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/pages/owner-tables.css">
<link rel="stylesheet" href="../assets/css/components/owner-sidebar.css">
<script src="../assets/js/components/owner-sidebar.js" defer></script>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script><script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{"colors":{"surface-variant":"#dae5dc","outline-variant":"#c0c9c2","surface-dim":"#d1ddd4","on-primary-fixed-variant":"#1c4f3d","tertiary-container":"#46433b","error-container":"#ffdad6","outline":"#707974","primary-container":"#184c3a","tertiary":"#2f2d25","primary":"#003525","inverse-surface":"#29332c","on-tertiary-fixed-variant":"#49473e","background":"#f1fcf3","surface-container-low":"#ebf7ed","surface-container-highest":"#dae5dc","on-surface":"#141e18","on-primary-container":"#88bba4","secondary-fixed-dim":"#ffb77b","error":"#ba1a1a","secondary":"#8e4e08","surface-bright":"#f1fcf3","on-secondary-container":"#733d00","surface":"#f1fcf3","on-tertiary":"#ffffff","inverse-primary":"#9dd2ba","surface-tint":"#366854","on-error-container":"#93000a","inverse-on-surface":"#e8f4ea","on-tertiary-fixed":"#1d1c14","on-background":"#141e18","on-secondary-fixed-variant":"#6d3a00","on-tertiary-container":"#b5b0a5","on-secondary":"#ffffff","surface-container-lowest":"#ffffff","on-surface-variant":"#404944","on-primary":"#ffffff","surface-container":"#e5f1e7","surface-container-high":"#e0ebe2","on-error":"#ffffff","primary-fixed-dim":"#9dd2ba","secondary-fixed":"#ffdcc2","tertiary-fixed":"#e8e2d6","primary-fixed":"#b8eed5","on-primary-fixed":"#002116","tertiary-fixed-dim":"#cbc6bb","on-secondary-fixed":"#2e1500","secondary-container":"#fca95f"},"borderRadius":{"DEFAULT":"0.25rem","lg":"0.5rem","xl":"0.75rem","full":"9999px"},"spacing":{"space-xs":"0.25rem","space-xl":"2rem","gutter":"1rem","margin":"1rem","space-md":"1rem","space-sm":"0.5rem","gutter-lg":"1.5rem","margin-lg":"2rem","margin-md":"1.5rem","gutter-md":"1.25rem","space-lg":"1.5rem"},"fontFamily":{"label-md":["Plus Jakarta Sans"],"headline-lg":["Plus Jakarta Sans"],"body-md":["Plus Jakarta Sans"],"metric-num":["Plus Jakarta Sans"],"body-sm":["Plus Jakarta Sans"],"headline-md":["Plus Jakarta Sans"],"headline-sm":["Plus Jakarta Sans"],"display-lg-mobile":["Plus Jakarta Sans"],"title-md":["Plus Jakarta Sans"],"body-lg":["Plus Jakarta Sans"],"display-lg":["Plus Jakarta Sans"],"label-sm":["Plus Jakarta Sans"],"headline-lg-mobile":["Plus Jakarta Sans"],"label-lg":["Plus Jakarta Sans"]},"fontSize":{"label-md":["12px",{"lineHeight":"16px","letterSpacing":"0.02em","fontWeight":"600"}],"headline-lg":["32px",{"lineHeight":"40px","letterSpacing":"-0.015em","fontWeight":"600"}],"body-md":["14px",{"lineHeight":"22px","letterSpacing":"0em","fontWeight":"400"}],"metric-num":["28px",{"lineHeight":"34px","letterSpacing":"-0.02em","fontWeight":"700"}],"body-sm":["12px",{"lineHeight":"18px","letterSpacing":"0.01em","fontWeight":"400"}],"headline-md":["22px",{"lineHeight":"30px","letterSpacing":"-0.01em","fontWeight":"600"}],"headline-sm":["18px",{"lineHeight":"26px","letterSpacing":"-0.005em","fontWeight":"600"}],"display-lg-mobile":["30px",{"lineHeight":"38px","letterSpacing":"-0.02em","fontWeight":"700"}],"title-md":["16px",{"lineHeight":"24px","letterSpacing":"0em","fontWeight":"600"}],"body-lg":["16px",{"lineHeight":"26px","letterSpacing":"0em","fontWeight":"400"}],"display-lg":["40px",{"lineHeight":"48px","letterSpacing":"-0.02em","fontWeight":"700"}],"label-sm":["10px",{"lineHeight":"14px","letterSpacing":"0.04em","fontWeight":"700"}],"headline-lg-mobile":["24px",{"lineHeight":"32px","letterSpacing":"-0.01em","fontWeight":"600"}],"label-lg":["14px",{"lineHeight":"20px","letterSpacing":"0.01em","fontWeight":"600"}]}}}}</script>
<title>Kelola Produk | Toko Berkat Ikhtiar</title>
</head><body class="owner-layout-fixed bg-surface font-body-md text-on-surface antialiased">
<?php
$activePage = 'kelola_produk';
require __DIR__ . '/partials/sidebar.php';
?>
<div class="owner-sidebar-offset flex flex-col min-h-screen transition-all duration-200 ease-in-out" id="main-wrapper"><header class="fixed top-0 right-0 owner-sidebar-header h-16 bg-surface/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 transition-all duration-200 ease-in-out" id="top-header"><div class="h-16 w-full px-space-lg flex items-center justify-between"><div class="flex flex-col justify-center leading-tight"><div class="font-title-md text-title-md text-on-surface">Toko Berkat Ikhtiar</div><div class="font-body-sm text-body-sm text-on-surface-variant">Sistem Manajemen Toko</div></div><div class="flex items-center gap-space-md"><div class="flex items-center gap-2.5 pl-space-sm border-l border-outline-variant/40"><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div><span class="font-label-md text-label-md text-on-surface font-semibold hidden sm:inline">Pemilik</span></div></div></div></header><main class="w-full pt-16 bg-surface px-space-lg flex-1"><div class="flex flex-col w-full pb-space-xl">
<!-- Header Halaman -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-space-sm py-space-md">
<div class="flex flex-col">
<h1 class="font-headline-lg text-headline-lg text-primary tracking-tight font-bold">Kelola Produk</h1>
<p class="font-body-md text-body-md text-on-surface-variant mt-0.5">Atur informasi, harga, dan data produk untuk penjualan maupun pesanan.</p>
</div>
</div>
<!-- 3 Kartu Ringkasan -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-md my-space-md">
<!-- Kartu 1: Total Produk -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center justify-between">
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md text-on-surface-variant uppercase">Total Produk</span>
<div class="flex items-baseline gap-2 mt-1">
<span class="font-metric-num text-metric-num text-primary font-bold leading-none">8</span>
<span class="font-label-md text-label-md text-on-surface-variant font-medium">Produk</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-1.5 truncate">Seluruh item terdaftar</span>
</div>
<div class="w-12 h-12 rounded-xl bg-surface-container flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-primary text-[26px]">inventory_2</span>
</div>
</div>
<!-- Kartu 2: Penjualan -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center justify-between">
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-2">
<span class="font-label-md text-label-md text-primary font-bold uppercase">Penjualan</span>
<span class="w-2 h-2 rounded-full bg-primary"></span>
</div>
<div class="flex items-baseline gap-2 mt-1">
<span class="font-metric-num text-metric-num text-primary font-bold leading-none">6</span>
<span class="font-label-md text-label-md text-on-surface-variant font-medium">Produk</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-1.5 truncate">Penjualan langsung</span>
</div>
<div class="w-12 h-12 rounded-xl bg-surface-container-low flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-primary text-[26px]">point_of_sale</span>
</div>
</div>
<!-- Kartu 3: Pesanan -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center justify-between">
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-2">
<span class="font-label-md text-label-md text-secondary font-bold uppercase">Pesanan</span>
<span class="w-2 h-2 rounded-full bg-secondary"></span>
</div>
<div class="flex items-baseline gap-2 mt-1">
<span class="font-metric-num text-metric-num text-secondary font-bold leading-none">2</span>
<span class="font-label-md text-label-md text-on-surface-variant font-medium">Produk</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-1.5 truncate">Khusus pesanan</span>
</div>
<div class="w-12 h-12 rounded-xl bg-secondary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-secondary text-[26px]">cake</span>
</div>
</div>
</div>
<!-- Toolbar Filter -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-space-sm my-space-sm">
<div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-space-sm flex-1 min-w-0">
<!-- Search Input -->
<div class="relative flex-1 min-w-[220px]">
<span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-outline text-[20px] pointer-events-none">search</span>
<input class="w-full h-11 pl-10 pr-4 rounded-lg bg-surface-container border-0 text-on-surface placeholder:text-outline font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary transition-all" id="product-search" placeholder="Cari nama produk..." type="text">
</div>
<!-- Dropdown 1: Kategori -->
<div class="relative shrink-0 min-w-[180px]">
<select class="w-full h-11 appearance-none px-3.5 pr-9 rounded-lg bg-surface-container border-0 text-on-surface font-label-md text-label-md focus:outline-none focus:ring-2 focus:ring-primary transition-all cursor-pointer" id="category-filter">
<option value="all">Semua Kategori</option>
<option value="kue-basah">Kue Basah</option>
<option value="gorengan">Gorengan</option>
<option value="bolu">Bolu &amp; Chiffon</option>
<option value="pastry">Pastry &amp; Sus</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline text-[18px] pointer-events-none">expand_more</span>
</div>
<!-- Dropdown 2: Tipe Produk -->
<div class="relative shrink-0 min-w-[160px]">
<select class="w-full h-11 appearance-none px-3.5 pr-9 rounded-lg bg-surface-container border-0 text-on-surface font-label-md text-label-md focus:outline-none focus:ring-2 focus:ring-primary transition-all cursor-pointer" id="type-filter">
<option value="all">Semua</option>
<option value="penjualan">Penjualan</option>
<option value="pesanan">Pesanan</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline text-[18px] pointer-events-none">expand_more</span>
</div>
</div>
<!-- Tombol Tambah Produk -->
<button class="h-11 px-space-md rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg flex items-center justify-center gap-1.5 shadow-sm active:scale-95 transition-all shrink-0 cursor-pointer" id="btn-open-add" type="button">
<span class="material-symbols-outlined text-[20px]">add</span>
<span>Tambah Produk</span>
</button>
</div>
<!-- Tabel Produk Utama (6 Kolom: Produk | Kategori | Harga | Tipe | Stok | Aksi) -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden my-space-sm">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse" id="products-table">
<thead>
<tr class="bg-surface-container text-on-surface-variant font-label-md text-label-md uppercase tracking-wider">
<th class="py-3.5 px-space-md font-bold" scope="col">Produk</th>
<th class="py-3.5 px-space-md font-bold" scope="col">Kategori</th>
<th class="py-3.5 px-space-md font-bold text-right" scope="col">Harga</th>
<th class="py-3.5 px-space-md font-bold" scope="col">Tipe</th>
<th class="py-3.5 px-space-md font-bold" scope="col">Stok</th>
<th class="py-3.5 px-space-md font-bold text-center" scope="col">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container text-on-surface font-body-md text-body-md">
<!-- Item 1: Putu Ayu -->
<tr class="product-row hover:bg-surface-container-low transition-colors" data-category="kue-basah" data-id="PRD-01" data-name="Putu Ayu" data-price="3000" data-stock="12" data-type="penjualan">
<td class="py-3.5 px-space-md">
<div class="flex items-center gap-3">
<img class="w-11 h-11 rounded-lg object-cover bg-surface-container shrink-0" data-alt="Traditional Indonesian steamed Putu Ayu pandan cake with grated white coconut topping on an artisanal ceramic saucer, natural warm bakery studio lighting." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDvtJzZ01A9LmRJBOjnZHUCTVj_9PyPIFtapXDNtOjNB2uzvS-vCQB3CBiXTS3eIoaRzuHgcHm5q9o3bxwFo1_fwuxEnOCjsy2YzaCuqDkT3GDmAguVeLdeLHvNF4vaMN8Of7XkM-7TZWpVvdQepGt1NUGC_Ph15o5AA_Xc8P2pOsAb9BXHDD4HBZClbkxJGyLnh7Q3FzAksYJMARVtEuPVfpSUK7Tkn-Cw-ArhU2aw">
<div class="flex flex-col min-w-0">
<span class="font-title-md text-title-md text-on-surface font-bold truncate">Putu Ayu</span>
<span class="font-label-sm text-label-sm text-on-surface-variant font-mono">SKU: BI-PA-001</span>
</div>
</div>
</td>
<td class="py-3.5 px-space-md">
<span class="inline-flex items-center px-2.5 py-1 rounded-md bg-surface-container text-on-surface-variant font-label-sm text-label-sm font-semibold">
                Kue Basah
              </span>
</td>
<td class="py-3.5 px-space-md text-right font-metric-num text-[16px] leading-tight font-bold text-primary tabular-nums">
              Rp3.000
            </td>
<td class="py-3.5 px-space-md">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container text-primary font-label-sm text-label-sm font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                Penjualan
              </span>
</td>
<td class="py-3.5 px-space-md">
<span class="font-title-md text-title-md font-bold text-on-surface tabular-nums">12 pcs</span>
</td>
<td class="py-3.5 px-space-md text-center">
<div class="inline-flex items-center gap-1.5">
<button class="btn-edit-product px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary font-label-md text-label-md font-bold transition-all cursor-pointer" type="button">
                  Edit
                </button>
<button class="btn-delete-product px-3 py-1.5 rounded-lg bg-surface-container hover:bg-error-container text-on-surface-variant hover:text-error font-label-md text-label-md font-semibold transition-all cursor-pointer" type="button">
                  Hapus
                </button>
</div>
</td>
</tr>
<!-- Item 2: Risoles -->
<tr class="product-row hover:bg-surface-container-low transition-colors" data-category="gorengan" data-id="PRD-02" data-name="Risoles Ragout Sayur" data-price="4000" data-stock="16" data-type="penjualan">
<td class="py-3.5 px-space-md">
<div class="flex items-center gap-3">
<img class="w-11 h-11 rounded-lg object-cover bg-surface-container shrink-0" data-alt="Golden crisp Indonesian Risoles with breadcrumb coating, freshly fried, stacked neatly on baking parchment paper, soft bakery kitchen ambient light." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDJDNx6P7wAwAGjgcbo-MDS7YvqljUPLo0TjjmJUleuKodZ9TpV0YnR5mcyKyc_WEJNSEJo5eX5wxu_hCLsy4vmvyZS4kQm-9j9Hms4_T-OHl5mQjxqltUsrXx8bWTAr7yDDz1wNYLuUWqwDSlS1yksNWH3dyT_g-q-vIVC7F76bOXs8kwazsDCqYzHv83TtGggbMQJkAAN9yTQ5ilmsZDTBPsxARnhGKAtqCU8yZ93">
<div class="flex flex-col min-w-0">
<span class="font-title-md text-title-md text-on-surface font-bold truncate">Risoles Ragout Sayur</span>
<span class="font-label-sm text-label-sm text-on-surface-variant font-mono">SKU: BI-RS-002</span>
</div>
</div>
</td>
<td class="py-3.5 px-space-md">
<span class="inline-flex items-center px-2.5 py-1 rounded-md bg-surface-container text-on-surface-variant font-label-sm text-label-sm font-semibold">
                Gorengan
              </span>
</td>
<td class="py-3.5 px-space-md text-right font-metric-num text-[16px] leading-tight font-bold text-primary tabular-nums">
              Rp4.000
            </td>
<td class="py-3.5 px-space-md">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container text-primary font-label-sm text-label-sm font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                Penjualan
              </span>
</td>
<td class="py-3.5 px-space-md">
<span class="font-title-md text-title-md font-bold text-on-surface tabular-nums">16 pcs</span>
</td>
<td class="py-3.5 px-space-md text-center">
<div class="inline-flex items-center gap-1.5">
<button class="btn-edit-product px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary font-label-md text-label-md font-bold transition-all cursor-pointer" type="button">
                  Edit
                </button>
<button class="btn-delete-product px-3 py-1.5 rounded-lg bg-surface-container hover:bg-error-container text-on-surface-variant hover:text-error font-label-md text-label-md font-semibold transition-all cursor-pointer" type="button">
                  Hapus
                </button>
</div>
</td>
</tr>
<!-- Item 3: Pastel -->
<tr class="product-row hover:bg-surface-container-low transition-colors" data-category="gorengan" data-id="PRD-03" data-name="Pastel Goreng Renyah" data-price="3500" data-stock="9" data-type="penjualan">
<td class="py-3.5 px-space-md">
<div class="flex items-center gap-3">
<img class="w-11 h-11 rounded-lg object-cover bg-surface-container shrink-0" data-alt="Flaky Indonesian fried pastel puff with crimped edge, rich golden brown pastry texture on light unbleached craft paper, rustic bakery counter." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAEbcF5Jx74xJb-6hA_lN_8_NHv1_tLzI5dba_PIiPqnRPRPX_HeWsZ9nElzDpyXRXphe0m_dNvEZM5xcupcX1FjVZXRPOYu2S8TQxIPLQR5Y1meCC6aavq92aNTFlAgG1I423VSTpB70CKyprmkZK12i3JNaSyIAnVYPlk4KgfkMGA4sj5S-1W4PPu_yPeXpIlBXZz3SzfMGOfE82Bg4PzOs9CBdKW1NKv2TlNyBW2">
<div class="flex flex-col min-w-0">
<span class="font-title-md text-title-md text-on-surface font-bold truncate">Pastel Goreng Renyah</span>
<span class="font-label-sm text-label-sm text-on-surface-variant font-mono">SKU: BI-PS-003</span>
</div>
</div>
</td>
<td class="py-3.5 px-space-md">
<span class="inline-flex items-center px-2.5 py-1 rounded-md bg-surface-container text-on-surface-variant font-label-sm text-label-sm font-semibold">
                Gorengan
              </span>
</td>
<td class="py-3.5 px-space-md text-right font-metric-num text-[16px] leading-tight font-bold text-primary tabular-nums">
              Rp3.500
            </td>
<td class="py-3.5 px-space-md">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container text-primary font-label-sm text-label-sm font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                Penjualan
              </span>
</td>
<td class="py-3.5 px-space-md">
<span class="font-title-md text-title-md font-bold text-on-surface tabular-nums">9 pcs</span>
</td>
<td class="py-3.5 px-space-md text-center">
<div class="inline-flex items-center gap-1.5">
<button class="btn-edit-product px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary font-label-md text-label-md font-bold transition-all cursor-pointer" type="button">
                  Edit
                </button>
<button class="btn-delete-product px-3 py-1.5 rounded-lg bg-surface-container hover:bg-error-container text-on-surface-variant hover:text-error font-label-md text-label-md font-semibold transition-all cursor-pointer" type="button">
                  Hapus
                </button>
</div>
</td>
</tr>
<!-- Item 4: Roti Goreng -->
<tr class="product-row hover:bg-surface-container-low transition-colors" data-category="gorengan" data-id="PRD-04" data-name="Roti Goreng Cokelat" data-price="4000" data-stock="14" data-type="penjualan">
<td class="py-3.5 px-space-md">
<div class="flex items-center gap-3">
<img class="w-11 h-11 rounded-lg object-cover bg-surface-container shrink-0" data-alt="Round Indonesian fried sweet bread coated in fine sesame seeds, stuffed with chocolate lava, artisan studio food photography warm tones." src="https://lh3.googleusercontent.com/aida-public/AB6AXuATNdR3NzXWC5kNNZAgcnDq9edxANqvS_0vVcUZ3--iiEWfad-OCFJJjsrmXHfwh_EPcoeOF_-wTwNaIO8issR7Mfltsl65Wv0VctTaFKVILlSWkwoiaDlYfjZL79-kfyKmgZqPgRiIwYMEj1WW3qj_hkdB6JL1xVgQZpoFQb4WmVDVuUAro_6uBSjgpc6gWf-yyfH-RORMcD5diI4BDvs41L0Y8bS47sIDLC3kMvnz">
<div class="flex flex-col min-w-0">
<span class="font-title-md text-title-md text-on-surface font-bold truncate">Roti Goreng Cokelat</span>
<span class="font-label-sm text-label-sm text-on-surface-variant font-mono">SKU: BI-RG-004</span>
</div>
</div>
</td>
<td class="py-3.5 px-space-md">
<span class="inline-flex items-center px-2.5 py-1 rounded-md bg-surface-container text-on-surface-variant font-label-sm text-label-sm font-semibold">
                Roti &amp; Pastry
              </span>
</td>
<td class="py-3.5 px-space-md text-right font-metric-num text-[16px] leading-tight font-bold text-primary tabular-nums">
              Rp4.000
            </td>
<td class="py-3.5 px-space-md">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container text-primary font-label-sm text-label-sm font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                Penjualan
              </span>
</td>
<td class="py-3.5 px-space-md">
<span class="font-title-md text-title-md font-bold text-on-surface tabular-nums">14 pcs</span>
</td>
<td class="py-3.5 px-space-md text-center">
<div class="inline-flex items-center gap-1.5">
<button class="btn-edit-product px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary font-label-md text-label-md font-bold transition-all cursor-pointer" type="button">
                  Edit
                </button>
<button class="btn-delete-product px-3 py-1.5 rounded-lg bg-surface-container hover:bg-error-container text-on-surface-variant hover:text-error font-label-md text-label-md font-semibold transition-all cursor-pointer" type="button">
                  Hapus
                </button>
</div>
</td>
</tr>
<!-- Item 5: Gabin Fla -->
<tr class="product-row hover:bg-surface-container-low transition-colors" data-category="kue-basah" data-id="PRD-05" data-name="Gabin Fla Susu" data-price="4000" data-stock="8" data-type="penjualan">
<td class="py-3.5 px-space-md">
<div class="flex items-center gap-3">
<img class="w-11 h-11 rounded-lg object-cover bg-surface-container shrink-0" data-alt="Crispy square Gabin biscuit sandwich filled with thick creamy golden vanilla custard, stacked cleanly on wooden cutting board." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDWunXbZrHOwZ-AzynhJcPVlRLUHukI9EI8irEIOk14pSo8rBo5vewQEkpufHXQpqBZzRM590XChlHD4gPQ3COjrLdwmSti2sSW8NOAMBJrNPzCmYBXM0jNMBAHfqA5dCYhNsZjrCK5ALW2d4nCKdENULTLxHmKyaDPcEfDBS7GfGFCncrLTM8RXRScJ8wxjjcTpMn2D5g9xqBceVImczw5hKCL46bJ8q7Qoi9np4sU">
<div class="flex flex-col min-w-0">
<span class="font-title-md text-title-md text-on-surface font-bold truncate">Gabin Fla Susu</span>
<span class="font-label-sm text-label-sm text-on-surface-variant font-mono">SKU: BI-GF-005</span>
</div>
</div>
</td>
<td class="py-3.5 px-space-md">
<span class="inline-flex items-center px-2.5 py-1 rounded-md bg-surface-container text-on-surface-variant font-label-sm text-label-sm font-semibold">
                Kue Basah
              </span>
</td>
<td class="py-3.5 px-space-md text-right font-metric-num text-[16px] leading-tight font-bold text-primary tabular-nums">
              Rp4.000
            </td>
<td class="py-3.5 px-space-md">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container text-primary font-label-sm text-label-sm font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                Penjualan
              </span>
</td>
<td class="py-3.5 px-space-md">
<span class="font-title-md text-title-md font-bold text-on-surface tabular-nums">8 pcs</span>
</td>
<td class="py-3.5 px-space-md text-center">
<div class="inline-flex items-center gap-1.5">
<button class="btn-edit-product px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary font-label-md text-label-md font-bold transition-all cursor-pointer" type="button">
                  Edit
                </button>
<button class="btn-delete-product px-3 py-1.5 rounded-lg bg-surface-container hover:bg-error-container text-on-surface-variant hover:text-error font-label-md text-label-md font-semibold transition-all cursor-pointer" type="button">
                  Hapus
                </button>
</div>
</td>
</tr>
<!-- Item 6: Nona Manis -->
<tr class="product-row hover:bg-surface-container-low transition-colors" data-category="kue-basah" data-id="PRD-06" data-name="Nona Manis Pandan" data-price="3000" data-stock="10" data-type="penjualan">
<td class="py-3.5 px-space-md">
<div class="flex items-center gap-3">
<img class="w-11 h-11 rounded-lg object-cover bg-surface-container shrink-0" data-alt="Traditional Indonesian Kue Nona Manis, soft green pandan steamed cake with glossy white coconut milk center, elegant presentation." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAZqBkN6e4bvl4rHh6DJkvuFToT5UyCrEz4wEQpCWISlCeiJf0oDuzAcu693zCpxCz75RpxjYr3t0yNgMvGPCxQtLGOwMJDReMo2Mb5TFJHRbXtG-T5qEwGSk1SKDjRun5ebbOT3r87A3FbynKvZY-TO0FR4jmA3gkqm1tre-KESHXO0F_YDW3bnrTvYlh7K5t8M4H-YT77VzK53bgyBIcmodc7SRZdBVjuxgCQ-iWU">
<div class="flex flex-col min-w-0">
<span class="font-title-md text-title-md text-on-surface font-bold truncate">Nona Manis Pandan</span>
<span class="font-label-sm text-label-sm text-on-surface-variant font-mono">SKU: BI-NM-006</span>
</div>
</div>
</td>
<td class="py-3.5 px-space-md">
<span class="inline-flex items-center px-2.5 py-1 rounded-md bg-surface-container text-on-surface-variant font-label-sm text-label-sm font-semibold">
                Kue Basah
              </span>
</td>
<td class="py-3.5 px-space-md text-right font-metric-num text-[16px] leading-tight font-bold text-primary tabular-nums">
              Rp3.000
            </td>
<td class="py-3.5 px-space-md">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container text-primary font-label-sm text-label-sm font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                Penjualan
              </span>
</td>
<td class="py-3.5 px-space-md">
<span class="font-title-md text-title-md font-bold text-on-surface tabular-nums">10 pcs</span>
</td>
<td class="py-3.5 px-space-md text-center">
<div class="inline-flex items-center gap-1.5">
<button class="btn-edit-product px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary font-label-md text-label-md font-bold transition-all cursor-pointer" type="button">
                  Edit
                </button>
<button class="btn-delete-product px-3 py-1.5 rounded-lg bg-surface-container hover:bg-error-container text-on-surface-variant hover:text-error font-label-md text-label-md font-semibold transition-all cursor-pointer" type="button">
                  Hapus
                </button>
</div>
</td>
</tr>
<!-- Item 7: Bolu Gulung (Pesanan) -->
<tr class="product-row hover:bg-surface-container-low transition-colors" data-category="bolu" data-id="PRD-07" data-name="Bolu Gulung Mocca Keju" data-price="65000" data-stock="0" data-type="pesanan">
<td class="py-3.5 px-space-md">
<div class="flex items-center gap-3">
<img class="w-11 h-11 rounded-lg object-cover bg-surface-container shrink-0" data-alt="Artisanal rolled swiss roll cake filled with mocha buttercream and generously covered in grated cheddar cheese, boutique bakery bakery presentation." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBEMqX2X1L-nVAD0ZDbf3wGdwzbWDWQbcJ6f-34xJKXqYglfepqc500PfvwcyCU4nAeKrZU8vKuGnNhnOGeyh0MU3ubHAflwuizSz_gtRykW5lrcf_Q3Q2wh5BbI6L-j4fLgogzlFlCtFwsFhrG9Q1uKsJFuir7AH6bTu5S4AkZxx60YHvk-CRdyDXzjqRA-FS8veH7A6pvM4e4Uq5xQ7b_CwfB8hrhK378vpGS6-7H">
<div class="flex flex-col min-w-0">
<span class="font-title-md text-title-md text-on-surface font-bold truncate">Bolu Gulung Mocca Keju</span>
<span class="font-label-sm text-label-sm text-on-surface-variant font-mono">SKU: BI-BG-007</span>
</div>
</div>
</td>
<td class="py-3.5 px-space-md">
<span class="inline-flex items-center px-2.5 py-1 rounded-md bg-surface-container text-on-surface-variant font-label-sm text-label-sm font-semibold">
                Bolu &amp; Chiffon
              </span>
</td>
<td class="py-3.5 px-space-md text-right font-metric-num text-[16px] leading-tight font-bold text-secondary tabular-nums">
              Rp65.000
            </td>
<td class="py-3.5 px-space-md">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed-variant font-label-sm text-label-sm font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                Pesanan
              </span>
</td>
<td class="py-3.5 px-space-md">
<span class="font-body-md text-body-md text-outline font-semibold">—</span>
</td>
<td class="py-3.5 px-space-md text-center">
<div class="inline-flex items-center gap-1.5">
<button class="btn-edit-product px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary font-label-md text-label-md font-bold transition-all cursor-pointer" type="button">
                  Edit
                </button>
<button class="btn-delete-product px-3 py-1.5 rounded-lg bg-surface-container hover:bg-error-container text-on-surface-variant hover:text-error font-label-md text-label-md font-semibold transition-all cursor-pointer" type="button">
                  Hapus
                </button>
</div>
</td>
</tr>
<!-- Item 8: Kue Sus Vla (Pesanan) -->
<tr class="product-row hover:bg-surface-container-low transition-colors" data-category="pastry" data-id="PRD-08" data-name="Kue Sus Vla Vanilla" data-price="8500" data-stock="0" data-type="pesanan">
<td class="py-3.5 px-space-md">
<div class="flex items-center gap-3">
<img class="w-11 h-11 rounded-lg object-cover bg-surface-container shrink-0" data-alt="Golden crisp choux pastry cream puff overflowing with rich, silky speckled Madagascar vanilla bean custard, delicate bakery craftsmanship." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCl6NS1XjK31YOX1_kewXgtJ3sPnaNYa_C6E59UlfAeWNLdq4hjv5ADVfFQRP-tzf5HYm19RZKeHQCHeUpzz_or93uerideSVIKOc5KEANuciAqKvRUJIx9spbFREfIg-vk7diCQ1tBZAB77ot5RzSfGIYm1L4jjHX8sbBzC3e0VcApZOo4QC1UPw90Zk75B23lSclh-eIfUAf9c-Ijg7Nj5x_hPJvI88AjRxwmhc7p">
<div class="flex flex-col min-w-0">
<span class="font-title-md text-title-md text-on-surface font-bold truncate">Kue Sus Vla Vanilla</span>
<span class="font-label-sm text-label-sm text-on-surface-variant font-mono">SKU: BI-KS-008</span>
</div>
</div>
</td>
<td class="py-3.5 px-space-md">
<span class="inline-flex items-center px-2.5 py-1 rounded-md bg-surface-container text-on-surface-variant font-label-sm text-label-sm font-semibold">
                Pastry &amp; Sus
              </span>
</td>
<td class="py-3.5 px-space-md text-right font-metric-num text-[16px] leading-tight font-bold text-secondary tabular-nums">
              Rp8.500
            </td>
<td class="py-3.5 px-space-md">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed-variant font-label-sm text-label-sm font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                Pesanan
              </span>
</td>
<td class="py-3.5 px-space-md">
<span class="font-body-md text-body-md text-outline font-semibold">—</span>
</td>
<td class="py-3.5 px-space-md text-center">
<div class="inline-flex items-center gap-1.5">
<button class="btn-edit-product px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary font-label-md text-label-md font-bold transition-all cursor-pointer" type="button">
                  Edit
                </button>
<button class="btn-delete-product px-3 py-1.5 rounded-lg bg-surface-container hover:bg-error-container text-on-surface-variant hover:text-error font-label-md text-label-md font-semibold transition-all cursor-pointer" type="button">
                  Hapus
                </button>
</div>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Empty Filter State (Hidden by default) -->
<div class="hidden py-12 px-space-lg flex-col items-center justify-center text-center" id="empty-state">
<div class="w-12 h-12 rounded-full bg-surface-container flex items-center justify-center mb-3">
<span class="material-symbols-outlined text-outline text-[24px]">search_off</span>
</div>
<span class="font-title-md text-title-md text-on-surface font-bold">Tidak ada produk yang cocok</span>
<p class="font-body-sm text-body-sm text-on-surface-variant max-w-sm mt-1">Coba gunakan kata kunci pencarian lain atau pilih kategori yang berbeda.</p>
</div>
<!-- Table Footer Note -->
<div class="px-space-md py-3 bg-surface-container flex items-center justify-between text-on-surface-variant">
<span class="font-body-sm text-body-sm">Daftar produk toko yang tersedia untuk penjualan dan pesanan.</span>
<span class="font-label-sm text-label-sm text-outline uppercase tracking-wider" id="table-count-label">Menampilkan 8 dari 8 produk</span>
</div>
</div>
<!-- MODAL TAMBAH / EDIT PRODUK (RATA TENGAH & MODERN) -->
<div aria-labelledby="modal-title" aria-modal="true" class="fixed inset-0 z-50 items-center justify-center p-4 hidden" id="product-modal" role="dialog">
<!-- Backdrop overlay -->
<div class="fixed inset-0 bg-tertiary/45 backdrop-blur-sm transition-opacity opacity-0" id="modal-backdrop"></div>
<!-- Centered Modal Panel -->
<div class="relative z-10 w-full max-w-[520px] bg-surface-container-lowest rounded-2xl shadow-2xl transform transition-all duration-200 flex flex-col max-h-[90vh] overflow-hidden opacity-0 scale-95" id="modal-panel">
<!-- Modal Header -->
<div class="px-6 py-5 border-b border-surface-container flex items-center justify-between shrink-0">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-xl bg-surface-container flex items-center justify-center text-primary shrink-0">
<span class="material-symbols-outlined text-[22px]" id="modal-icon">add_circle</span>
</div>
<div class="flex flex-col">
<h2 class="font-headline-sm text-headline-sm text-primary font-bold" id="modal-title">Tambah Produk Baru</h2>
<span class="font-body-sm text-body-sm text-on-surface-variant" id="modal-sku-subtitle">Lengkapi informasi produk di bawah ini</span>
</div>
</div>
<button class="w-9 h-9 rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-surface-container transition-colors cursor-pointer" id="btn-close-modal" type="button">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
</div>
<!-- Modal Body (Form Content) -->
<form class="flex-1 overflow-y-auto p-6 flex flex-col gap-5" id="product-form">
<!-- 1. Nama Produk -->
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface font-bold" for="form-name">
              Nama Produk <span class="text-error">*</span>
</label>
<input class="h-11 px-3.5 rounded-lg bg-surface-container border-0 text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary transition-all" id="form-name" name="name" placeholder="Contoh: Putu Ayu" required="" type="text">
</div>
<!-- 2. Kategori & Harga (2 kolom sejajar untuk efisiensi ruang) -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface font-bold" for="form-category">
                Kategori Produk <span class="text-error">*</span>
</label>
<div class="relative">
<select class="w-full h-11 appearance-none px-3.5 pr-9 rounded-lg bg-surface-container border-0 text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary transition-all cursor-pointer" id="form-category" name="category">
<option value="kue-basah">Kue Basah</option>
<option value="gorengan">Gorengan</option>
<option value="bolu">Bolu &amp; Chiffon</option>
<option value="pastry">Pastry &amp; Sus</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline text-[18px] pointer-events-none">expand_more</span>
</div>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface font-bold" for="form-price">
                Harga Satuan Jual (Rp) <span class="text-error">*</span>
</label>
<div class="relative">
<span class="absolute left-3.5 top-1/2 -translate-y-1/2 font-title-md text-title-md text-outline font-bold">Rp</span>
<input class="w-full h-11 pl-11 pr-3.5 rounded-lg bg-surface-container border-0 text-on-surface font-title-md text-title-md font-bold focus:outline-none focus:ring-2 focus:ring-primary transition-all" id="form-price" min="500" name="price" placeholder="3000" required="" step="500" type="number">
</div>
</div>
</div>
<!-- 3. Tipe Produk (Penjualan / Pesanan) -->
<div class="flex flex-col gap-2">
<label class="font-label-md text-label-md text-on-surface font-bold">
              Tipe Produk <span class="text-error">*</span>
</label>
<div class="grid grid-cols-2 gap-3">
<label class="relative flex items-center gap-3 p-3.5 rounded-xl bg-surface-container cursor-pointer select-none has-[:checked]:bg-primary-fixed-dim/60 has-[:checked]:ring-2 has-[:checked]:ring-primary transition-all">
<input checked="" class="sr-only" id="radio-penjualan" name="offer_type" type="radio" value="penjualan">
<span class="w-8 h-8 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary shrink-0">
<span class="material-symbols-outlined text-[18px]">point_of_sale</span>
</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">Penjualan</span>
<span class="font-body-sm text-[11px] text-on-surface-variant leading-tight">Stok tersedia langsung</span>
</div>
</label>
<label class="relative flex items-center gap-3 p-3.5 rounded-xl bg-surface-container cursor-pointer select-none has-[:checked]:bg-secondary-fixed has-[:checked]:ring-2 has-[:checked]:ring-secondary transition-all">
<input class="sr-only" id="radio-pesanan" name="offer_type" type="radio" value="pesanan">
<span class="w-8 h-8 rounded-lg bg-surface-container-lowest flex items-center justify-center text-secondary shrink-0">
<span class="material-symbols-outlined text-[18px]">cake</span>
</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">Pesanan</span>
<span class="font-body-sm text-[11px] text-on-surface-variant leading-tight">Dibuat sesuai pesanan</span>
</div>
</label>
</div>
</div>
<!-- 4. Jumlah Stok (Hanya tampil jika Tipe = Penjualan) -->
<div class="flex flex-col gap-1.5 transition-all" id="stock-container">
<label class="font-label-md text-label-md text-on-surface font-bold" for="form-stock">
              Jumlah Stok (Pcs) <span class="text-error">*</span>
</label>
<div class="flex items-center gap-2">
<button class="w-11 h-11 rounded-lg bg-surface-container text-on-surface flex items-center justify-center font-bold text-lg hover:bg-surface-container-high transition-colors active:scale-95 cursor-pointer" id="btn-qty-minus" type="button">-</button>
<input class="flex-1 h-11 text-center rounded-lg bg-surface-container border-0 text-on-surface font-title-md text-title-md font-bold focus:outline-none focus:ring-2 focus:ring-primary transition-all" id="form-stock" min="0" name="stock" type="number" value="10" required="">
<button class="w-11 h-11 rounded-lg bg-surface-container text-on-surface flex items-center justify-center font-bold text-lg hover:bg-surface-container-high transition-colors active:scale-95 cursor-pointer" id="btn-qty-plus" type="button">+</button>
</div>
</div>
<!-- 5. Foto Produk -->
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface font-bold">
              Foto Produk
            </label>
<div class="flex items-center justify-between gap-3 p-3 rounded-xl bg-surface-container/70 border border-dashed border-outline-variant">
<div class="flex items-center gap-3 min-w-0">
<img class="w-12 h-12 rounded-lg object-cover bg-surface-container-low shrink-0" data-alt="Square presentation photo thumbnail of artisanal Indonesian traditional snack for product management card." id="form-preview-img" src="https://lh3.googleusercontent.com/aida-public/AB6AXuA1rOC73Hgu2a8-xyw1Dhc3H2p4v3UCTgvCeZdCcIdJTs6HStKmfm9DLCSzmvmwADzirLpSMKkcRLOjojUQpwPHOJVS31KcV71tUKw2RnuyCtCGvYGGHv6r2Sif8-6DvCnkKqEvN3VmQbp1k93s5Y2Dr79DkKq9FOlfkqnD989P3Fn3fbnwQPB80AJ1KHmn4RBlkDGQ0nTXIIgRej66DeRj0aqUSDpFmEI3UslvGMVp">
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md text-on-surface font-semibold truncate">Foto Produk.jpg</span>
<span class="font-body-sm text-[11px] text-on-surface-variant">Format JPG/PNG, rasio 1:1</span>
</div>
</div>
<button class="px-3 py-1.5 rounded-lg bg-surface-container-lowest text-primary font-label-sm text-label-sm font-bold shadow-sm hover:bg-surface-container transition-all shrink-0 cursor-pointer" type="button">
                Ganti Foto
              </button>
</div>
</div>
<!-- Modal Footer -->
<div class="pt-4 border-t border-surface-container flex items-center justify-end gap-space-sm mt-1">
<button class="px-space-md h-11 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high font-label-lg text-label-lg font-semibold transition-colors cursor-pointer" id="btn-cancel-modal" type="button">
              Batal
            </button>
<button class="px-space-lg h-11 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg font-bold shadow-sm active:scale-95 transition-all flex items-center gap-2 cursor-pointer" id="btn-submit-modal" type="submit">
<span class="material-symbols-outlined text-[18px]">check</span>
<span id="btn-submit-text">Simpan Produk</span>
</button>
</div>
</form>
</div>
</div>
<!-- Toast Notification -->
<div class="fixed bottom-6 right-6 z-50 transform translate-y-12 opacity-0 pointer-events-none transition-all duration-300 flex items-center gap-3 px-space-md py-3 rounded-xl bg-primary text-on-primary shadow-xl" id="toast">
<span class="material-symbols-outlined text-primary-fixed text-[20px]">check_circle</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold" id="toast-title">Berhasil Disimpan</span>
<span class="font-body-sm text-[12px] text-surface-variant" id="toast-msg">Perubahan data produk telah disimpan.</span>
</div>
</div>
</div>
<script src="../assets/js/pages/owner-produk.js"></script></main></div>




</body></html>