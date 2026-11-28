<?php
require __DIR__ . '/../app/bootstrap.php';
$owner = requireRole('owner');
require __DIR__ . '/../app/owner-catalog.php';

if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD', 'POST'], true)) {
    header('Allow: GET, HEAD, POST');
    rejectAuthRequest(405, 'Metode tidak diizinkan.');
}
if (isset($_GET['foto']) && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    streamProductImage($_GET['foto'], true);
}
if (isset($_GET['stock_product']) && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $date = $_GET['tanggal'] ?? null;
    if (!isStockDate($date)) {
        rejectAuthRequest(400, 'Tanggal stok WITA tidak valid.');
    }
    try {
        $productId = catalogNumber($_GET['stock_product'], 1, PHP_INT_MAX);
    } catch (InvalidArgumentException $error) {
        rejectAuthRequest(400, $error->getMessage());
    }
    session_write_close();
    $stock = productDailyStock(database(), $productId, $date);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['quantity' => $stock === null ? null : (int) $stock['quantity_remaining']], JSON_THROW_ON_ERROR);
    exit;
}
$stockDate = isStockDate($_GET['tanggal'] ?? null) ? $_GET['tanggal'] : stockDateToday();
processCatalogRequest((int) $owner['id'], $stockDate);
$categories = catalogCategories();
$products = ownerCatalog($stockDate);
$catalogToken = csrfToken();
$flash = $_SESSION['catalog_flash'] ?? null;
unset($_SESSION['catalog_flash']);
?>
<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta content="width=device-width, initial-scale=1.0" name="viewport"><meta content="web_dashboard" name="shell-type"><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/pages/owner-tables.css">
<link rel="stylesheet" href="../assets/css/components/owner-sidebar.css">
<script src="../assets/js/components/owner-sidebar.js"></script>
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
<span class="font-metric-num text-metric-num text-primary font-bold leading-none"><?= count($products) ?></span>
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
<span class="font-metric-num text-metric-num text-primary font-bold leading-none"><?= count(array_filter($products, static fn ($p) => $p['is_active'] && $p['is_daily_sale'])) ?></span>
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
<span class="font-metric-num text-metric-num text-secondary font-bold leading-none"><?= count(array_filter($products, static fn ($p) => $p['is_active'] && $p['is_orderable'])) ?></span>
<span class="font-label-md text-label-md text-on-surface-variant font-medium">Produk</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-1.5 truncate">Dapat dipesan</span>
</div>
<div class="w-12 h-12 rounded-xl bg-secondary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-secondary text-[26px]">cake</span>
</div>
</div>
</div>
<?php if ($flash): ?>
<div class="my-space-sm rounded-lg px-4 py-3 <?= $flash[0] === 'error' ? 'bg-error-container text-on-error-container' : 'bg-surface-container text-primary' ?>" role="<?= $flash[0] === 'error' ? 'alert' : 'status' ?>"><?= escapeHtml($flash[1]) ?></div>
<?php endif; ?>
<?php require __DIR__ . '/partials/catalog-categories.php'; ?>
<form method="get" id="stock-date-form" class="flex flex-wrap items-end gap-2 my-space-sm">
  <label class="grid gap-1 text-sm">Tanggal stok (WITA)
    <input class="rounded-lg bg-surface-container border-0" id="stock-date-filter" type="date" name="tanggal" value="<?= escapeHtml($stockDate) ?>" required>
  </label>
</form>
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
<?php foreach ($categories as $category): ?>
<option value="<?= (int) $category['id'] ?>"><?= escapeHtml($category['name']) ?></option>
<?php endforeach; ?>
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
<?php foreach ($products as $product): ?>
<?php require __DIR__ . '/partials/catalog-row.php'; ?>
<?php endforeach; ?>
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
<span class="font-label-sm text-label-sm text-outline uppercase tracking-wider" id="table-count-label">Menampilkan <?= count($products) ?> dari <?= count($products) ?> produk</span>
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
<form class="flex-1 overflow-y-auto p-6 flex flex-col gap-5" id="product-form" method="post" enctype="multipart/form-data">
<input type="hidden" name="csrf_token" value="<?= escapeHtml($catalogToken) ?>">
<input type="hidden" name="action" value="product_save">
<input type="hidden" name="id">
<input type="hidden" name="create_request_key" value="<?= bin2hex(random_bytes(32)) ?>">
<!-- 1. Nama Produk -->
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface font-bold" for="form-name">
              Nama Produk <span class="text-error">*</span>
</label>
<input class="h-11 px-3.5 rounded-lg bg-surface-container border-0 text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary transition-all" id="form-name" name="name" maxlength="160" placeholder="Contoh: Putu Ayu" required="" type="text">
</div>
<!-- 2. Kategori & Harga (2 kolom sejajar untuk efisiensi ruang) -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface font-bold" for="form-category">
                Kategori Produk <span class="text-error">*</span>
</label>
<div class="relative">
<select class="w-full h-11 appearance-none px-3.5 pr-9 rounded-lg bg-surface-container border-0 text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary transition-all cursor-pointer" id="form-category" name="category">
<?php foreach ($categories as $category): ?>
<option value="<?= (int) $category['id'] ?>"><?= escapeHtml($category['name']) ?></option>
<?php endforeach; ?>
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
<input class="w-full h-11 pl-11 pr-3.5 rounded-lg bg-surface-container border-0 text-on-surface font-title-md text-title-md font-bold focus:outline-none focus:ring-2 focus:ring-primary transition-all" id="form-price" name="price" placeholder="3.000" maxlength="18" inputmode="decimal" data-money-input required type="text">
</div>
</div>
</div>
<!-- 3. Tipe Produk (Penjualan / Pesanan) -->
<div class="flex flex-col gap-2">
<label class="font-label-md text-label-md text-on-surface font-bold">
              Tipe Produk
</label>
<div class="grid grid-cols-2 gap-3">
<label class="relative flex items-center gap-3 p-3.5 rounded-xl bg-surface-container cursor-pointer select-none has-[:checked]:bg-primary-fixed-dim/60 has-[:checked]:ring-2 has-[:checked]:ring-primary transition-all">
<input class="sr-only" id="offer-sale" name="is_daily_sale" type="checkbox" value="1">
<span class="w-8 h-8 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary shrink-0">
<span class="material-symbols-outlined text-[18px]">point_of_sale</span>
</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">Penjualan</span>
<span class="font-body-sm text-[11px] text-on-surface-variant leading-tight">Stok tersedia langsung</span>
</div>
</label>
<label class="relative flex items-center gap-3 p-3.5 rounded-xl bg-surface-container cursor-pointer select-none has-[:checked]:bg-secondary-fixed has-[:checked]:ring-2 has-[:checked]:ring-secondary transition-all">
<input class="sr-only" id="offer-order" name="is_orderable" type="checkbox" value="1">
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
<div class="grid gap-3">
  <label class="grid gap-1.5 text-sm font-semibold" id="initial-stock-field" for="initial-quantity">
    Jumlah
    <span class="flex h-11 items-center rounded-lg bg-surface-container focus-within:ring-2 focus-within:ring-primary">
      <input class="h-full min-w-0 flex-1 rounded-lg bg-transparent px-3.5 text-on-surface focus:outline-none" id="initial-quantity" name="initial_quantity" type="number" min="0" max="<?= STOCK_MAX_QUANTITY ?>" step="1" required>
      <span class="border-l border-outline-variant px-3.5 text-sm font-medium text-on-surface-variant">pcs</span>
    </span>
  </label>
  <fieldset id="edit-stock-field" hidden disabled>
    <input type="hidden" name="expected_quantity">
    <div class="grid gap-3">
      <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
        <label class="grid gap-1.5 text-sm font-semibold">
          Tanggal stok (WITA)
          <input class="h-11 rounded-lg bg-surface-container border-0 focus:ring-primary text-sm" name="stock_date" type="date" min="1000-01-01" max="9999-12-31" value="<?= escapeHtml($stockDate) ?>" required>
        </label>
        <label class="grid gap-1.5 text-sm font-semibold">
          Jumlah Stok Tersisa
          <input class="h-11 rounded-lg bg-surface-container border-0 focus:ring-primary text-sm" name="stock_quantity" type="number" min="0" max="<?= STOCK_MAX_QUANTITY ?>" step="1" aria-describedby="stock-status">
        </label>
      </div>
      <p class="text-sm text-on-surface-variant" id="stock-status" role="status" hidden></p>
      <label class="text-sm font-semibold" id="stock-reason-field" hidden>
        Alasan pencatatan atau koreksi
        <input class="mt-1.5 w-full rounded-lg bg-surface-container border-0 focus:ring-primary" name="stock_reason" maxlength="255" disabled>
      </label>
    </div>
  </fieldset>
  <label class="grid gap-1 text-sm font-semibold">Deskripsi
    <textarea class="rounded-lg bg-surface-container border-0" name="description" maxlength="2000" rows="2"></textarea>
  </label>
  <label class="inline-flex items-center gap-2 text-sm font-semibold">
    <input class="rounded text-primary" type="checkbox" name="is_active" value="1" checked> Produk aktif
  </label>
</div>
<!-- 5. Foto Produk -->
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface font-bold">
              Foto Produk
            </label>
<div class="flex items-center justify-between gap-3 p-3 rounded-xl bg-surface-container/70 border border-dashed border-outline-variant">
<div class="flex items-center gap-3 min-w-0">
<img class="hidden w-12 h-12 rounded-lg object-cover bg-surface-container-low shrink-0" id="form-preview-img" alt="">
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md text-on-surface font-semibold truncate" id="form-photo-label">Belum ada foto</span>
<span class="font-body-sm text-[11px] text-on-surface-variant">JPG, PNG atau WebP, maksimal 2 MB</span>
</div>
</div>
<label class="px-3 py-1.5 rounded-lg bg-surface-container-lowest text-primary text-xs font-bold shadow-sm cursor-pointer">
  Ganti Foto
  <input class="sr-only" id="form-photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp">
</label>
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
</div>
<script src="../assets/js/components/money-input.js"></script>
<script src="../assets/js/pages/owner-produk.js"></script></main></div>




</body></html>
