<?php
require __DIR__ . '/../app/bootstrap.php';
require __DIR__ . '/../app/pos.php';
require_once __DIR__ . '/../app/catalog-photos.php';

$cashier = requireRole('cashier');
$pdo = database();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hasValidCsrfToken($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) {
        rejectAuthRequest(403, 'Token keamanan tidak valid.');
    }
    session_write_close();
    header('Content-Type: application/json; charset=utf-8');
    try {
        $contentType = strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '', 2)[0]));
        if ($contentType !== 'application/json') {
            throw new DomainException('Kirim transaksi POS dengan format JSON.', 415);
        }
        $limit = QRIS_PROOF_MAX_BASE64 + 16384;
        if ((int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > $limit) {
            throw new DomainException('Ukuran data transaksi atau foto melebihi batas.', 413);
        }
        $raw = file_get_contents('php://input', false, null, 0, $limit + 1);
        if ($raw !== false && strlen($raw) > $limit) {
            throw new DomainException('Ukuran data transaksi atau foto melebihi batas.', 413);
        }
        $data = $raw === false ? null : json_decode($raw, true, 8);
        if (!is_array($data)) {
            throw new DomainException('Data transaksi tidak valid.', 422);
        }
        $response = posSaveSale($pdo, posDraft($data), (int) $cashier['id']);
    } catch (PosSaleNotSaved $error) {
        http_response_code($error->getCode());
        $response = ['outcome' => 'not_saved', 'error' => $error->getMessage()];
    } catch (DomainException $error) {
        http_response_code($error->getCode());
        $response = ['error' => $error->getMessage()];
    } catch (Throwable $error) {
        error_log('[Berkat Ikhtiar] ' . get_class($error) . ' saat menyimpan penjualan.');
        http_response_code(503);
        $response = ['error' => 'Penyimpanan belum dapat dipastikan. Coba lagi dengan transaksi yang sama.'];
    }
    echo json_encode($response, JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
    exit;
}
if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD'], true)) {
    header('Allow: GET, HEAD, POST');
    rejectAuthRequest(405, 'Metode permintaan tidak didukung.');
}

$date = stockDateToday();
$products = posProducts($pdo, $date);
$sales = posSalesToday($pdo, $date);
$qrisProofs = posQrisProofNumbers($pdo, $sales, (int) $cashier['id']);
?>
<!DOCTYPE html><html lang="id"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0, interactive-widget=resizes-content" name="viewport">
<title>Kasir Penjualan Harian — Toko Berkat Ikhtiar</title>
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: '#184C3A',
            'brand-dark': '#0f3327',
            'brand-light': '#e8f2ed',
            amber: '#C47A35',
            'bg-page': '#FCFBF7',
            'border-base': '#E4E5DF',
            'text-main': '#1C201D',
            'text-muted': '#5D6660',
            'text-subtle': '#87918A'
          },
          fontFamily: {
            sans: ['Plus Jakarta Sans', 'Inter', 'sans-serif'],
          }
        }
      }
    }
  </script>
<link rel="stylesheet" href="../assets/css/pages/kasir-penjualan.css?v=<?= filemtime(__DIR__ . '/../assets/css/pages/kasir-penjualan.css') ?>">
<link rel="stylesheet" href="../assets/css/components/kasir-layout.css?v=<?= filemtime(__DIR__ . '/../assets/css/components/kasir-layout.css') ?>">
</head>
<body class="kasir-page min-h-screen antialiased flex flex-col items-center">
<!-- TOP COMPACT HEADER (64px) -->
<header class="kasir-header w-full bg-white border-b border-[#E4E5DF] sticky top-0 z-30 shadow-[0_1px_3px_rgba(0,0,0,0.03)]">
<div class="max-w-[1440px] h-16 mx-auto px-6 flex items-center justify-between">
<!-- Kiri: Logo SVG clean & Nama Toko -->
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-lg bg-[#184C3A] text-white flex items-center justify-center shadow-sm">
<svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
<path d="M12 3L2 8.5V11H22V8.5L12 3ZM4 19.5V12.5H6.5V19.5H4ZM8.5 19.5V12.5H11V19.5H8.5ZM13 19.5V12.5H15.5V19.5H13ZM17.5 19.5V12.5H20V19.5H17.5ZM2 21.5H22V20H2V21.5Z"></path>
</svg>
</div>
<div class="flex flex-col">
<span class="text-base font-bold text-[#184C3A] leading-tight tracking-tight">Toko Berkat Ikhtiar</span>
<span class="text-xs text-[#5D6660] font-medium leading-tight">Kasir — Penjualan Harian</span>
</div>
</div>
<!-- Kasir Operasional -->
<div class="flex items-center gap-3">

<div class="h-4 w-px bg-[#E4E5DF]"></div>
<div class="flex items-center gap-2 text-[#1C201D] text-xs font-semibold">
<span class="material-symbols-outlined text-[18px] text-[#184C3A]">storefront</span>
<span>Kasir Operasional</span>
</div>
<?php require __DIR__ . '/../app/logout-form.php'; ?>
</div>
</div>
</header>
<!-- MAIN CONTAINER (1440px max width) -->
<main class="kasir-main w-full max-w-[1440px] px-6 py-6 flex flex-col gap-6 flex-1 pb-28">
<!-- MAIN WORKSPACE: 2-COLUMN (65% : 35%) -->
<div class="kasir-pos-workspace grid grid-cols-12 gap-6 items-start">
<!-- KOLOM KIRI: KATALOG PRODUK (~65%) -->
<section class="col-span-12 lg:col-span-7 xl:col-span-8 flex flex-col gap-4">
<!-- Header Katalog & Filter Pencarian -->
<div class="kasir-pos-search bg-white p-5 rounded-xl border border-[#E4E5DF] shadow-[0_1px_2px_rgba(0,0,0,0.02)] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
<div>
<h1 class="text-lg font-bold text-[#184C3A] leading-snug">Pilih Produk</h1>
<p class="text-sm text-[#5D6660]">Pilih kue yang dibeli pelanggan.</p>
</div>
<!-- Input Pencarian -->
<div class="relative w-full sm:w-72">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#87918A] text-[19px]">search</span>
<input class="w-full pl-9 pr-3 py-2 bg-[#FCFBF7] border border-[#E4E5DF] rounded-lg text-sm text-[#1C201D] placeholder:text-[#87918A] focus:outline-none focus:border-[#184C3A] focus:ring-1 focus:ring-[#184C3A] transition-all" id="searchProduct" aria-label="Cari nama kue" placeholder="Cari nama kue..." type="text">
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4" id="productGrid">
<?php foreach ($products as $product): ?>
<?php $photo = productPhotoUrl($product); ?>
<div class="product-card bg-white p-3.5 rounded-xl border border-[#E4E5DF] shadow-[0_1px_2px_rgba(0,0,0,0.02)] flex flex-col justify-between hover:border-[#184C3A]/50 transition-all"
     data-id="<?= (int) $product['id'] ?>" data-name="<?= escapeHtml($product['name']) ?>"
     data-price="<?= posCents($product['price']) ?>" data-unit="<?= escapeHtml($product['unit']) ?>"
     data-stock="<?= (int) $product['quantity_remaining'] ?>">
<div>
<div class="kasir-pos-photo relative w-full aspect-[4/3] rounded-lg overflow-hidden bg-[#F1EFE9] mb-3">
<?php if ($photo !== ''): ?>
<img alt="<?= escapeHtml($product['name']) ?>" class="w-full h-full object-cover" src="../pelanggan/<?= escapeHtml($photo) ?>">
<?php else: ?>
<span class="absolute inset-0 grid place-items-center text-xs text-[#5D6660]">Foto belum tersedia</span>
<?php endif; ?>
<span class="absolute top-2 right-2 bg-white/95 backdrop-blur-xs text-[#184C3A] font-semibold text-[11px] px-2 py-0.5 rounded border border-[#E4E5DF] shadow-xs">
    Stok: <?= (int) $product['quantity_remaining'] ?> <?= escapeHtml($product['unit']) ?>
</span>
</div>
<h3 class="text-[15px] font-semibold text-[#1C201D] line-clamp-1 mb-1"><?= escapeHtml($product['name']) ?></h3>
</div>
<div class="flex items-center justify-between pt-2 border-t border-[#F1EFE9] mt-2">
<span class="text-[17px] font-bold text-[#184C3A]"><?= rupiah($product['price']) ?></span>
<button class="px-3.5 py-1.5 bg-[#184C3A] hover:bg-[#0f3327] text-white rounded-[9px] text-xs font-semibold tracking-wide flex items-center gap-1 active:scale-95 transition-all" data-add type="button" aria-label="Tambah <?= escapeHtml($product['name']) ?>">
<span aria-hidden="true" class="material-symbols-outlined text-[15px]">add</span>
<span>Tambah</span>
</button>
</div>
</div>
<?php endforeach; ?>
<p class="col-span-full rounded-xl border border-[#E4E5DF] bg-white p-5 text-sm text-[#5D6660]" id="noProducts" <?= $products ? 'hidden' : '' ?>><?= $products ? 'Produk tidak ditemukan.' : 'Belum ada produk dengan stok tersedia hari ini.' ?></p>
</div>
</section>
<!-- KOLOM KANAN: PANEL TRANSAKSI (~35%) -->
<aside class="col-span-12 lg:col-span-5 xl:col-span-4 sticky top-24">
<form class="bg-white rounded-xl border border-[#E4E5DF] p-5 shadow-[0_1px_4px_rgba(0,0,0,0.03)] flex flex-col gap-4" id="posForm"
      data-csrf="<?= escapeHtml(csrfToken()) ?>" data-cashier="<?= (int) $cashier['id'] ?>" data-date="<?= escapeHtml($date) ?>" data-key="<?= bin2hex(random_bytes(32)) ?>" novalidate>
<fieldset class="flex min-w-0 flex-col gap-4" id="posControls">
<!-- Header Panel Transaksi -->
<div class="flex items-center justify-between pb-3 border-b border-[#E4E5DF]">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[#184C3A] text-[20px]">shopping_cart</span>
<h2 class="text-base font-bold text-[#1C201D]">Transaksi Saat Ini</h2>
</div>
<button class="text-xs text-[#87918A] hover:text-red-600 transition-colors font-medium flex items-center gap-1" id="clearCart" type="button">
<span class="material-symbols-outlined text-[14px]">delete_sweep</span>
<span>Kosongkan</span>
</button>
</div>
<!-- Daftar Produk Terpilih (Keranjang) -->
<div class="flex flex-col gap-2.5 max-h-[260px] overflow-y-auto pr-0.5" id="cartItemList">
<p class="p-2.5 text-xs text-[#5D6660]" id="emptyCart">Keranjang masih kosong.</p>
</div>
<p class="text-xs text-red-700" id="cartQuantityError" role="status" hidden></p>
<template id="cartItemTemplate">
<div class="p-2.5 bg-[#FCFBF7] rounded-lg border border-[#E4E5DF] flex flex-col gap-1.5">
<div class="flex items-center justify-between">
<span class="text-[13px] font-semibold text-[#1C201D] truncate pr-2" data-name></span>
<button type="button" data-remove class="text-[#87918A] hover:text-red-600 transition-colors p-0.5">
<span aria-hidden="true" class="material-symbols-outlined text-[16px]">delete</span>
</button>
</div>
<div class="text-[11px] text-[#5D6660]" data-unit-price></div>
<div class="flex items-center justify-between pt-1">
<div class="flex items-center border border-[#E4E5DF] rounded bg-white overflow-hidden">
<button type="button" data-decrease class="w-6 h-6 flex items-center justify-center hover:bg-[#F1EFE9] text-[#1C201D] transition-colors text-xs font-bold leading-none">&minus;</button>
<input class="h-6 w-24 border-0 bg-transparent px-1 py-0 text-center text-xs font-semibold text-[#1C201D] focus:ring-inset focus:ring-[#184C3A] invalid:text-red-700" data-quantity type="number" inputmode="numeric" min="1" step="1" required aria-describedby="cartQuantityError">
<button type="button" data-increase class="w-6 h-6 flex items-center justify-center hover:bg-[#F1EFE9] text-[#1C201D] transition-colors text-xs font-bold leading-none">+</button>
</div>
<span class="text-xs font-bold text-[#184C3A]" data-subtotal></span>
</div>
</div>
</template>
<!-- Ringkasan Total -->
<div class="pt-3 border-t border-[#E4E5DF] flex flex-col gap-1.5">
<div class="flex items-center justify-between text-xs text-[#5D6660]">
<span>Jumlah Produk</span>
<span class="font-semibold text-[#1C201D]" id="summaryTotalQty">0</span>
</div>
<div class="flex items-baseline justify-between mt-1">
<span class="text-sm font-semibold text-[#1C201D]">Total Pembayaran</span>
<span class="text-[28px] font-bold text-[#184C3A] leading-none" id="summaryTotalPrice">Rp0</span>
</div>
</div>
<!-- Metode Pembayaran -->
<div class="pt-3 border-t border-[#E4E5DF] flex flex-col gap-3">
<label class="text-xs font-semibold text-[#5D6660] uppercase tracking-wider">Metode Pembayaran</label>
<div class="grid grid-cols-2 gap-2">
<button class="py-2 px-3 rounded-lg border text-xs font-semibold flex items-center justify-center gap-1.5 transition-all bg-[#184C3A] border-[#184C3A] text-white shadow-xs" id="btnPayCash" aria-pressed="true" type="button">
<span class="material-symbols-outlined text-[16px]">payments</span>
<span>Tunai</span>
</button>
<button class="py-2 px-3 rounded-lg border text-xs font-semibold flex items-center justify-center gap-1.5 transition-all bg-[#FCFBF7] border-[#E4E5DF] text-[#5D6660] hover:text-[#1C201D]" id="btnPayQris" aria-pressed="false" type="button">
<span class="material-symbols-outlined text-[16px]">qr_code_2</span>
<span>QRIS Statis</span>
</button>
</div>
<!-- Area Khusus QRIS Statis (Ditampilkan jika QRIS aktif) -->
<div class="hidden p-3 bg-[#FCFBF7] border border-[#E4E5DF] rounded-lg flex flex-col items-center text-center gap-2" id="qrisSection">
<button class="group w-full max-w-[240px] overflow-hidden rounded-lg border border-[#E4E5DF] bg-white text-[#184C3A] transition-colors hover:border-[#184C3A] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#184C3A]" id="qrisPreview" type="button" aria-label="Perbesar QRIS resmi toko">
<img class="h-40 w-full object-contain p-2" src="../assets/img/qris.jpeg" alt="QRIS resmi Toko Berkat Ikhtiar">
<span class="block pb-2 text-[11px] font-semibold">Tekan untuk perbesar</span>
</button>
<p class="text-[11px] text-[#5D6660] leading-snug">Gunakan QRIS resmi yang tersedia di toko dan periksa nominal yang diterima.</p>
<section class="w-full border-t border-[#E4E5DF] pt-3 text-left" aria-labelledby="qrisCameraTitle">
<h3 id="qrisCameraTitle" class="text-xs font-bold text-[#1C201D]">Foto Bukti Pembayaran</h3>
<p class="mt-1 text-xs text-[#5D6660]">Ambil foto bukti dari kamera untuk menyimpan transaksi QRIS.</p>
<div class="mt-2 flex flex-wrap items-center gap-2">
<img id="qrisCameraPhoto" class="h-16 w-24 rounded-lg border border-[#E4E5DF] bg-white object-contain" alt="Foto bukti QRIS yang dipilih" hidden>
<button id="qrisCameraStart" class="rounded-lg border border-[#184C3A] px-3 py-2 text-xs font-semibold text-[#184C3A]" type="button">Ambil Foto</button>
</div>
</section>
<label class="flex items-center gap-2 text-left text-xs font-semibold text-[#1C201D]">
<input class="rounded border-[#E4E5DF] text-[#184C3A] focus:ring-[#184C3A]" id="qrisConfirmed" type="checkbox">
Saya sudah memeriksa dan menerima pembayaran QRIS.
</label>
</div>
<dialog class="m-0 h-dvh w-screen max-h-none max-w-none border-0 bg-transparent p-0 text-white backdrop:bg-black/90" id="qrisDialog" aria-label="QRIS resmi Toko Berkat Ikhtiar">
<div class="relative flex h-full w-full items-center justify-center bg-black/90 p-4">
<button class="absolute right-4 top-4 z-10 flex h-11 w-11 items-center justify-center rounded-full bg-white/15 text-white transition-colors hover:bg-white/25 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white" id="qrisClose" type="button" aria-label="Tutup QRIS">
<span aria-hidden="true" class="material-symbols-outlined">close</span>
</button>
<img class="max-h-[88vh] max-w-[92vw] rounded-lg bg-white object-contain shadow-2xl" src="../assets/img/qris.jpeg" alt="QRIS resmi Toko Berkat Ikhtiar untuk dipindai">
</div>
</dialog>
<!-- Formulir Pembayaran (Uang Pembeli & Kembalian) -->
<div class="flex flex-col gap-2">
<label class="text-xs font-semibold text-[#1C201D]" for="buyerCashInput" id="cashInputLabel">Uang Pembeli (Rp)</label>
<div class="relative">
<span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-bold text-[#5D6660]">Rp</span>
<input class="w-full pl-9 pr-3 py-2 bg-[#FCFBF7] border border-[#E4E5DF] rounded-lg text-sm font-bold text-[#1C201D] focus:outline-none focus:border-[#184C3A] focus:ring-1 focus:ring-[#184C3A] transition-all" id="buyerCashInput" maxlength="18" type="text" inputmode="decimal" data-money-input>
</div>
<!-- Baris Kembalian -->
<div class="p-2.5 bg-[#FCFBF7] border border-[#E4E5DF] rounded-lg flex flex-col gap-0.5 mt-1">
<div class="flex items-center justify-between text-xs">
<span class="font-medium text-[#5D6660]" id="changeLabel">Kembalian:</span>
<span class="font-bold text-sm text-[#C47A35]" id="displayChange">Rp0</span>
</div>
<span class="text-[11px] text-[#184C3A] font-medium" id="changeNote" aria-live="polite"></span>
</div>
</div>
</div>
</fieldset>
<p class="hidden px-3 py-2 rounded-lg border border-[#E4E5DF] bg-[#FCFBF7] text-xs" role="status" id="posNotice"></p>
<a class="hidden text-xs font-semibold text-[#184C3A] underline" id="posReload" href="bt_input_penjualan.php">Muat ulang penjualan</a>
<!-- Tombol Aksi Utama -->
<button class="w-full py-3 bg-[#184C3A] hover:bg-[#0f3327] text-white rounded-xl text-sm font-bold flex items-center justify-center gap-2 shadow-sm active:scale-[0.99] disabled:opacity-50 transition-all" id="saveTransaction" type="submit" disabled>
<span class="material-symbols-outlined text-[18px]">check_circle</span>
<span id="saveLabel">Simpan Transaksi</span>
</button>
</form>
</aside>
</div>
<!-- TRANSAKSI HARI INI (RINGKASAN TABEL RIWAYAT DI BAWAH) -->
<section class="w-full bg-white rounded-xl border border-[#E4E5DF] p-5 shadow-[0_1px_2px_rgba(0,0,0,0.02)] mt-2">
<div class="flex items-center justify-between pb-3 mb-3 border-b border-[#E4E5DF]">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[#184C3A] text-[20px]">receipt_long</span>
<h2 class="text-base font-bold text-[#1C201D]">Transaksi Hari Ini</h2>
</div>
<span class="text-xs text-[#5D6660] font-medium">Waktu WITA</span>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left text-xs text-[#1C201D]">
<thead>
<tr class="border-b border-[#E4E5DF] text-[#5D6660] uppercase tracking-wider text-[11px] font-semibold">
<th class="py-2.5 px-3">No. Transaksi</th>
<th class="py-2.5 px-3">Waktu</th>
<th class="py-2.5 px-3">Jumlah Produk</th>
<th class="py-2.5 px-3">Metode</th>
<th class="py-2.5 px-3 text-right">Total</th>
<th class="py-2.5 px-3 text-center">Status</th>
</tr>
</thead>
<tbody class="divide-y divide-[#F1EFE9]" id="todayTrxBody">
<?php foreach ($sales as $sale): ?>
<?php
$time = (new DateTimeImmutable($sale['sold_at'], new DateTimeZone('UTC')))
    ->setTimezone(new DateTimeZone('Asia/Makassar'));
?>
<tr class="hover:bg-[#FCFBF7] transition-colors">
<td class="py-2.5 px-3 font-semibold text-[#184C3A]">#<?= escapeHtml($sale['transaction_no']) ?>
<?php if (isset($qrisProofs[$sale['transaction_no']])): ?>
<a class="block mt-1 text-[11px] underline" href="bukti-qris.php?nomor=<?= rawurlencode($sale['transaction_no']) ?>" target="_blank" rel="noopener noreferrer">Lihat bukti QRIS</a>
<?php endif; ?>
</td>
<td class="py-2.5 px-3 text-[#5D6660]"><?= $time->format('H.i') ?> WITA</td>
<td class="py-2.5 px-3"><?= (int) $sale['quantity'] ?></td>
<td class="py-2.5 px-3"><span class="px-2 py-0.5 rounded bg-[#F1EFE9] text-[#1C201D] font-medium"><?= $sale['payment_method'] === 'cash' ? 'Tunai' : 'QRIS' ?></span></td>
<td class="py-2.5 px-3 text-right font-bold text-[#1C201D]"><?= rupiah($sale['total']) ?></td>
<td class="py-2.5 px-3 text-center"><span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-semibold border border-emerald-200">Selesai</span></td>
</tr>
<?php endforeach; ?>
<?php if (!$sales): ?>
<tr><td colspan="6" class="py-4 px-3 text-center text-[#5D6660]">Belum ada transaksi hari ini.</td></tr>
<?php endif; ?>
</tbody>
</table>
</div>
</section>
</main>
<dialog class="qris-camera-dialog" id="qrisCameraDialog" aria-label="Kamera bukti pembayaran QRIS">
<div class="qris-camera-stage" id="qrisCameraStage">
<video id="qrisCameraVideo" autoplay muted playsinline aria-label="Pratinjau kamera" hidden></video>
<img id="qrisCameraReview" alt="Hasil jepretan bukti pembayaran QRIS" hidden>
<div class="qris-camera-header">
<button class="qris-camera-button" id="qrisCameraCancel" type="button" autofocus>Batal</button>
<div class="qris-camera-guidance">
<p id="qrisCameraStatus" role="status"></p>
<p class="qris-camera-orientation-hint">Putar HP ke posisi vertikal untuk mengambil foto</p>
</div>
</div>
<div class="qris-camera-actions">
<button class="qris-camera-shutter" id="qrisCameraCapture" type="button" aria-label="Jepret" hidden disabled></button>
<button class="qris-camera-button" id="qrisCameraRetry" type="button" hidden>Coba Lagi</button>
<button class="qris-camera-button" id="qrisCameraRetake" type="button" hidden>Foto Ulang</button>
<button class="qris-camera-button qris-camera-use" id="qrisCameraUse" type="button" hidden>Gunakan Foto</button>
</div>
</div>
</dialog>
<!-- LOGIC SCRIPT -->
<script src="../assets/js/components/money-input.js?v=<?= filemtime(__DIR__ . '/../assets/js/components/money-input.js') ?>"></script>
<script src="../assets/js/components/pos-qris-camera.js?v=<?= filemtime(__DIR__ . '/../assets/js/components/pos-qris-camera.js') ?>"></script>
<script src="../assets/js/pages/kasir-penjualan.js?v=<?= filemtime(__DIR__ . '/../assets/js/pages/kasir-penjualan.js') ?>"></script>

<?php
$activePage = 'penjualan';
require __DIR__ . '/partials/navbar.php';
?>
</body>
</html>
