<?php
require __DIR__ . '/../app/bootstrap.php';
require __DIR__ . '/../app/orders.php';

$method = $_SERVER['REQUEST_METHOD'];
if (!in_array($method, ['GET', 'HEAD', 'POST'], true)) {
    header('Allow: GET, HEAD, POST');
    rejectAuthRequest(405, 'Metode permintaan tidak didukung.');
}
if ($method !== 'POST' && isset($_GET['products'])) {
    session_write_close();
    $date = $_GET['products'];
    $today = stockDateToday();
    header('Content-Type: application/json; charset=utf-8');
    if (!isStockDate($date) || $date < $today) {
        http_response_code(422);
        echo json_encode(['today' => $today, 'error' => 'Pilih tanggal hari ini atau setelahnya (WITA).'], JSON_THROW_ON_ERROR);
        exit;
    }
    echo json_encode(['today' => $today, 'products' => orderCatalog($date, $today)], JSON_THROW_ON_ERROR);
    exit;
}
$csrf = csrfToken();
$errorMessage = null;
$receipt = null;
$input = [];
if ($method === 'POST') {
    $postLimit = ini_parse_quantity(ini_get('post_max_size'));
    if ($postLimit > 0 && $_POST === [] && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > $postLimit) {
        rejectAuthRequest(413, 'Permintaan terlalu besar. Foto bukti maksimal 5 MB.');
    }
    if (!hasValidCsrfToken($_POST['csrf_token'] ?? null)) {
        rejectAuthRequest(403, 'Token keamanan tidak valid.');
    }
    $input = $_POST;
    try {
        $_SESSION['order_receipt'] = saveOrder(database(), orderDraft($input, $csrf, $_FILES));
        redirectTo('form_pesanan.php?submitted=1');
    } catch (DomainException $error) {
        http_response_code($error->getCode());
        if ($error->getCode() === 429) {
            header('Retry-After: 900');
        }
        $errorMessage = $error->getMessage();
    } catch (Throwable $error) {
        error_log('[Berkat Ikhtiar] ' . get_class($error) . ' saat menyimpan pengajuan.');
        http_response_code(503);
        $errorMessage = 'Status pengajuan belum dapat dipastikan. Coba kirim ulang dari formulir ini.';
    }
} elseif (isset($_GET['submitted']) && $method === 'GET') {
    $receipt = $_SESSION['order_receipt'] ?? null;
    unset($_SESSION['order_receipt']);
}
$value = static fn(string $key, int $max): string => is_string($input[$key] ?? null)
    ? escapeHtml(mb_substr($input[$key], 0, $max))
    : '';
$key = $input['draft'] ?? null;
$draftKey = is_string($key) && preg_match('/\A[0-9a-f]{64}\z/', $key) ? $key : bin2hex(random_bytes(32));
?>
<!DOCTYPE html><html lang="id"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Toko Berkat Ikhtiar - Buat Pesanan Kue</title>
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              dark: '#0b3d2b',
              primary: '#184c3a',
              accent: '#34d399',
              lightGreen: '#ebf7ed',
              mint: '#e8f5ec',
              border: '#dce5de',
              textDark: '#1e2d27',
              muted: '#65776d'
            }
          },
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
            serif: ['"Playfair Display"', 'serif'],
          }
        }
      }
    }
  </script>
<link rel="stylesheet" href="../assets/css/pages/pelanggan-pesanan.css">
<?php require __DIR__ . '/partials/customer-motion-assets.php'; ?>
</head>
<body class="min-h-screen text-[#1e2d27] bg-[#f7f9f7] antialiased pb-16">
<header class="w-full pt-4 px-4 sm:px-8 max-w-7xl mx-auto" data-purpose="top-navigation-wrapper">
<?php
$activePage = 'pesanan';
require __DIR__ . '/partials/navbar.php';
?>
</header>
<section class="max-w-7xl mx-auto px-4 sm:px-8 mt-4" data-purpose="hero-banner">
<div class="bg-[#0B3D2B] rounded-3xl min-h-[220px] sm:min-h-[240px] p-6 sm:p-10 flex flex-col justify-center text-white relative shadow-sm overflow-hidden">
<?php
$heroImage = 'hero-buat-pesanan-gorengan.webp';
require __DIR__ . '/partials/hero-kue.php';
?>
<div class="relative z-10 max-w-xl"><div class="flex items-start gap-4"><div class="w-1.5 h-12 bg-[#4ade80] rounded-full mt-1 shrink-0"></div><div><h2 class="text-2xl sm:text-4xl lg:text-[42px] font-hero font-bold tracking-tight text-white leading-tight">Buat Pesanan Kue</h2><p class="mt-2 text-xs sm:text-sm text-green-50/90 leading-relaxed font-normal">Lengkapi data pemesan, pilih kue, tentukan jumlah dan jadwal penerimaan, lalu ajukan pesanan Anda.</p></div></div></div></div>
</section>
<main class="max-w-7xl mx-auto px-4 sm:px-8 mt-6">
<form method="post" enctype="multipart/form-data" action="form_pesanan.php" id="order-form" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start" data-max-items="<?= ORDER_MAX_ITEMS ?>">
<input type="hidden" name="csrf_token" value="<?= escapeHtml($csrf) ?>">
<input type="hidden" name="draft" value="<?= escapeHtml($draftKey) ?>">
<input type="hidden" name="items" id="order-items" value="<?= $value('items', 8192) ?>">
<?php if ($receipt): ?>
<p role="status" class="lg:col-span-12 rounded-xl border border-[#d8e2dc] bg-[#ebf7ed] px-4 py-3 text-sm text-[#184c3a]">
    Pengajuan <strong><?= escapeHtml($receipt['number']) ?></strong> sudah diterima untuk diperiksa oleh toko. Estimasi total <?= rupiah($receipt['total']) ?>. Jadwal dan pembayaran menunggu pemeriksaan.
</p>
<?php endif; ?>
<section class="lg:col-span-8 space-y-4" data-purpose="order-form-container">
<article class="bg-white rounded-2xl p-5 sm:p-6 border border-[#e5ebe7] shadow-sm">
<div class="flex items-center gap-2.5 mb-4 text-[#184c3a]">
<svg class="w-5 h-5 text-[#184c3a]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
<path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<h3 class="text-base sm:text-lg font-bold text-[#184c3a]">Informasi Pemesan</h3>
</div>
<div class="space-y-4">
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<div class="md:col-span-2">
<label class="block text-xs font-bold text-gray-700 mb-1.5" for="nama_pemesan">
                  Nama Pemesan <span class="text-red-500">*</span>
</label>
<div class="relative">
<span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-gray-400">
<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
</span>
<input class="custom-input w-full rounded-xl pl-10 pr-3.5 py-2.5 text-xs sm:text-sm text-gray-700 placeholder-gray-400" id="nama_pemesan" name="nama_pemesan" maxlength="120" value="<?= $value('nama_pemesan', 120) ?>" placeholder="Masukkan nama lengkap" required="" type="text">
</div>
</div>
<div>
<label class="block text-xs font-bold text-gray-700 mb-1.5" for="email_pemesan">
                  Email <span class="text-red-500">*</span>
</label>
<div class="relative">
<span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-gray-400">
<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
</span>
<input class="custom-input w-full rounded-xl pl-10 pr-3.5 py-2.5 text-xs sm:text-sm text-gray-700 placeholder-gray-400" id="email_pemesan" name="email_pemesan" maxlength="254" value="<?= $value('email_pemesan', 254) ?>" placeholder="Masukkan alamat email" required="" type="email">
</div>
</div>
<div>
<label class="block text-xs font-bold text-gray-700 mb-1.5" for="telepon_pemesan">
                Nomor Telepon <span class="text-red-500">*</span>
</label>
<div class="relative">
<span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-gray-400" aria-hidden="true">
<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M22 16.9v3a2 2 0 0 1-2.2 2 18 18 0 0 1-7.9-2.8 18 18 0 0 1-5.5-5.5 18 18 0 0 1-2.8-7.9A2 2 0 0 1 5.6 3h3a2 2 0 0 1 2 1.7l.5 2.8a2 2 0 0 1-.5 2.1L9.3 11a14 14 0 0 0 3.7 3.7l1.4-1.3a2 2 0 0 1 2.1-.5l2.8.5a2 2 0 0 1 2 2z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
</span>
<input class="custom-input w-full rounded-xl pl-10 pr-3.5 py-2.5 text-xs sm:text-sm text-gray-700 placeholder-gray-400" id="telepon_pemesan" name="telepon_pemesan" maxlength="<?= ORDER_PHONE_INPUT_MAX ?>" value="<?= $value('telepon_pemesan', ORDER_PHONE_INPUT_MAX) ?>" placeholder="Masukkan nomor telepon" autocomplete="tel" required type="tel">
</div>
</div>
</div>
<div>
<label class="block text-xs font-bold text-gray-700 mb-1.5" for="alamat_lengkap">
                Alamat Lengkap <span class="text-red-500">*</span>
</label>
<div class="relative">
<span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-gray-400">
<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" stroke-linecap="round" stroke-linejoin="round"></path>
<path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
</span>
<input class="custom-input w-full rounded-xl pl-10 pr-3.5 py-2.5 text-xs sm:text-sm text-gray-700 placeholder-gray-400" id="alamat_lengkap" name="alamat_lengkap" maxlength="1000" value="<?= $value('alamat_lengkap', 1000) ?>" placeholder="Masukkan alamat lengkap (jalan, nomor, kelurahan, kecamatan)" required="" type="text">
</div>
</div>
<div>
<label class="block text-xs font-bold text-gray-700 mb-1.5" for="geotag_input">
                Titik Lokasi (Geotag) <span class="text-red-500">*</span>
</label>
<div class="flex items-center overflow-hidden rounded-xl border border-[#d8e2dc] bg-white focus-within:ring-2 focus-within:ring-[#184c3a]/20 focus-within:border-[#184c3a]">
<div class="pl-3.5 text-gray-400">
<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<circle cx="12" cy="12" r="3"></circle>
<path d="M12 2v3m0 14v3m10-10h-3M5 12H2" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
</div>
<input class="w-full border-0 py-2.5 px-3 text-xs sm:text-sm text-gray-700 placeholder-gray-400 focus:ring-0" id="geotag_input" name="geotag" maxlength="32" value="<?= $value('geotag', 32) ?>" placeholder="Pilih titik atau isi lintang, bujur" required type="text">
<button id="toggle-map" aria-label="Buka peta" aria-controls="map-picker" aria-expanded="false" class="bg-[#f0f6f2] hover:bg-[#e1ece4] text-[#184c3a] px-3.5 py-2.5 border-l border-[#d8e2dc] flex items-center justify-center transition-colors" type="button">
<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"></polygon>
<line x1="8" x2="8" y1="2" y2="18"></line>
<line x1="16" x2="16" y1="6" y2="22"></line>
</svg>
</button>
</div>
<button id="use-device-location" class="mt-2 inline-flex items-center gap-1.5 rounded-lg bg-[#eef6f0] px-3 py-2 text-xs font-semibold text-[#184c3a] hover:bg-[#e1ece4] disabled:opacity-60" type="button" aria-describedby="geotag-status">
<svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="7"/><path d="M12 2v3m0 14v3M2 12h3m14 0h3"/><circle cx="12" cy="12" r="2"/></svg>
Gunakan Lokasi Saya
</button>
<p id="geotag-status" class="mt-1 text-xs text-gray-600" role="status"></p>
<div id="map-picker" class="hidden mt-2">
<p id="map-notice" class="text-xs mb-2 text-gray-600" role="status">Klik titik pada peta, atau isi koordinat secara manual.</p>
<div class="relative isolate">
<div id="order-map" class="relative isolate h-64 rounded-xl overflow-hidden"></div>
<button id="center-device-location" class="absolute bottom-8 right-3 z-10 h-11 w-11 items-center justify-center rounded-lg border border-gray-200 bg-white text-[#184c3a] shadow-md hover:bg-[#eef6f0] disabled:opacity-60" type="button" title="Pusatkan peta ke lokasi saya" aria-label="Pusatkan peta ke lokasi saya" aria-describedby="map-location-status" hidden>
<svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="7"/><path d="M12 2v3m0 14v3M2 12h3m14 0h3"/><circle cx="12" cy="12" r="2"/></svg>
</button>
</div>
<p id="map-location-status" class="mt-1 text-xs text-gray-600" role="status"></p>
</div>
</div>
</div>
</article>
<article class="bg-white rounded-2xl p-5 sm:p-6 border border-[#e5ebe7] shadow-sm">
<div class="flex items-center gap-2.5 mb-4 text-[#184c3a]">
<svg class="w-5 h-5 text-[#184c3a]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
<rect height="18" rx="2" ry="2" width="18" x="3" y="4"></rect>
<line x1="16" x2="16" y1="2" y2="6"></line>
<line x1="8" x2="8" y1="2" y2="6"></line>
<line x1="3" x2="21" y1="10" y2="10"></line>
</svg>
<h3 class="text-base sm:text-lg font-bold text-[#184c3a]">Jadwal &amp; Penerimaan</h3>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<div>
<label class="block text-xs font-bold text-gray-700 mb-1.5" for="jadwal-tanggal">
                Jadwal Pesanan <span class="text-red-500">*</span>
</label>
<div class="relative">
<span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-gray-400">
<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<rect height="18" rx="2" ry="2" width="18" x="3" y="4"></rect>
<line x1="16" x2="16" y1="2" y2="6"></line>
<line x1="8" x2="8" y1="2" y2="6"></line>
</svg>
</span>
<input class="custom-input w-full rounded-xl pl-10 pr-3.5 py-2.5 text-xs sm:text-sm text-gray-700" id="jadwal-tanggal" name="jadwal_tanggal" min="<?= escapeHtml(stockDateToday()) ?>" value="<?= $value('jadwal_tanggal', 10) ?>" required type="date">
</div>
<label class="block text-xs font-bold text-gray-700 mt-3 mb-1.5" for="jadwal-jam">Jam Pesanan (WITA) <span class="text-red-500">*</span></label>
<input class="custom-input w-full rounded-xl px-3.5 py-2.5 text-xs sm:text-sm text-gray-700" id="jadwal-jam" name="jadwal_jam" value="<?= $value('jadwal_jam', 5) ?>" required type="time">
<p id="schedule-note" class="hidden mt-2 text-xs text-[#8e531e]">Jadwal ini di luar jam operasional biasa 07.00 sampai 13.00 WITA dan perlu diperiksa toko.</p>
</div>
<div>
<span class="block text-xs font-bold text-gray-700 mb-1.5">
                Metode Penerimaan <span class="text-red-500">*</span>
</span>
<div class="grid grid-cols-2 gap-2">
<label class="order-choice flex items-center gap-2 p-2.5 border rounded-xl cursor-pointer text-xs font-medium text-gray-700 border-gray-200 hover:bg-gray-50 transition-all">
<input <?= ($input['metode_pengambilan'] ?? '') !== 'delivery' ? 'checked' : '' ?> class="text-[#184c3a] focus:ring-[#184c3a]" name="metode_pengambilan" type="radio" value="pickup">
<svg class="w-4 h-4 shrink-0 text-[#184c3a]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span class="truncate">Diambil di Toko</span>
</label>
<label class="order-choice flex items-center gap-2 p-2.5 border rounded-xl cursor-pointer text-xs font-medium text-gray-700 border-gray-200 hover:bg-gray-50 transition-all">
<input <?= ($input['metode_pengambilan'] ?? '') === 'delivery' ? 'checked' : '' ?> class="text-[#184c3a] focus:ring-[#184c3a]" name="metode_pengambilan" type="radio" value="delivery" aria-describedby="delivery-note">
<svg class="w-4 h-4 shrink-0 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<rect height="13" width="15" x="1" y="3"></rect>
<polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
<circle cx="5.5" cy="18.5" r="2.5"></circle>
<circle cx="18.5" cy="18.5" r="2.5"></circle>
</svg>
<span class="truncate">Diantar ke Alamat</span>
</label>
</div>
<p id="delivery-note" class="mt-2 text-xs text-gray-600" <?= ($input['metode_pengambilan'] ?? '') === 'delivery' ? '' : 'hidden' ?>>Gunakan alamat dan titik tujuan pengantaran. Toko akan memeriksa jadwal sebelum mengonfirmasi pesanan.</p>
</div>
</div>
</article>
<article class="bg-white rounded-2xl p-5 sm:p-6 border border-[#e5ebe7] shadow-sm">
<div class="flex items-center gap-2.5 mb-4 text-[#184c3a]">
<svg class="w-5 h-5 text-[#184c3a]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
<path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<h3 class="text-base sm:text-lg font-bold text-[#184c3a]">Rincian Pesanan</h3>
</div>
<div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
<div class="sm:col-span-6">
<label class="block text-xs font-bold text-gray-700 mb-1.5" for="select-kue">
                Pesanan Kue <span class="text-red-500">*</span>
</label>
<div class="relative">
<select class="custom-input w-full rounded-xl py-2.5 pl-3.5 pr-9 text-xs sm:text-sm text-gray-700" id="select-kue" aria-describedby="order-products-status" disabled>
<option value="">Pilih tanggal pesanan terlebih dahulu</option>
</select>
<span id="selected-cake-name" class="pointer-events-none absolute inset-y-px left-px right-8 items-center rounded-l-[11px] bg-white pl-3.5 text-xs sm:text-sm text-gray-700 [&:not([hidden])]:flex" aria-hidden="true" hidden><span class="truncate"></span></span>
</div>
</div>
<div class="sm:col-span-3">
<label class="block text-xs font-bold text-gray-700 mb-1.5" for="qty-val">
                Jumlah <span class="text-red-500">*</span>
</label>
<div class="flex items-center justify-between border border-[#d8e2dc] rounded-xl bg-white px-2 py-1">
<button aria-label="Kurangi jumlah" class="w-8 h-8 rounded-lg flex items-center justify-center text-[#184c3a] bg-[#eef6f0] hover:bg-[#dbeee0] font-bold text-base transition-colors" id="btn-minus" type="button">
                  −
                </button>
<input class="min-w-0 flex-1 rounded-md border-0 bg-transparent px-1 py-1 text-center text-sm font-semibold text-gray-800 focus:ring-[#184c3a] [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none" id="qty-val" aria-describedby="order-quantity-status" type="number" inputmode="numeric" min="1" max="<?= ORDER_MAX_QUANTITY ?>" step="1" value="1">
<button aria-label="Tambah jumlah" class="w-8 h-8 rounded-lg flex items-center justify-center text-[#184c3a] bg-[#eef6f0] hover:bg-[#dbeee0] font-bold text-base transition-colors" id="btn-plus" type="button">
                  +
                </button>
</div>
</div>
<div class="sm:col-span-3">
<button class="w-full flex items-center justify-center gap-1.5 py-2.5 px-3 border border-[#2d7d5d] text-[#184c3a] font-semibold text-xs sm:text-sm rounded-full bg-[#f4fbf6] hover:bg-[#e7f5ec] transition-all disabled:opacity-50" id="btn-tambah-kue" type="button" disabled>
<span class="text-base font-bold leading-none">+</span>
<span>Tambah Kue</span>
</button>
</div>
</div>
<p id="order-products-status" class="mt-3 text-xs text-gray-600" role="status">Pilih tanggal pesanan terlebih dahulu untuk melihat kue yang tersedia.</p>
<button id="retry-order-products" class="mt-1 text-xs font-semibold text-[#184c3a] underline" type="button" hidden>Coba perbarui daftar kue</button>
<p id="order-quantity-status" class="mt-2 text-xs" role="status" hidden></p>
</article>
<article class="bg-white rounded-2xl p-5 sm:p-6 border border-[#e5ebe7] shadow-sm">
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
<div>
<div class="flex items-center gap-2 mb-2 text-gray-700">
<svg class="w-4 h-4 text-[#184c3a]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<label class="text-xs font-bold text-gray-700" for="catatan_pesanan">Catatan Pesanan</label>
</div>
<textarea class="custom-input w-full rounded-xl py-2 px-3 text-xs sm:text-sm text-gray-700 placeholder-gray-400 resize-none" id="catatan_pesanan" name="catatan_pesanan" maxlength="1000" placeholder="Tulis catatan untuk pesanan Anda (opsional)" rows="2"><?= $value('catatan_pesanan', 1000) ?></textarea>
</div>
<div>
<span class="block text-xs font-bold text-gray-700 mb-2">
                Metode Pembayaran <span class="text-red-500">*</span>
</span>
<div class="grid grid-cols-2 gap-2">
<label class="order-choice flex items-center gap-2 p-2.5 border rounded-xl cursor-pointer text-xs font-medium text-gray-700 border-gray-200 hover:bg-gray-50 transition-all">
<input <?= ($input['metode_pembayaran'] ?? 'cash') !== 'qris' ? 'checked' : '' ?> class="text-[#184c3a] focus:ring-[#184c3a]" name="metode_pembayaran" type="radio" value="cash">
<svg class="w-4 h-4 shrink-0 text-[#184c3a]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<rect height="14" rx="2" width="20" x="2" y="5"></rect>
<line x1="2" x2="22" y1="10" y2="10"></line>
</svg>
<span class="truncate">Tunai (Cash)</span>
</label>
<label class="order-choice flex items-center gap-2 p-2.5 border rounded-xl cursor-pointer text-xs font-medium text-gray-700 border-gray-200 hover:bg-gray-50 transition-all">
<input class="text-[#184c3a] focus:ring-[#184c3a]" name="metode_pembayaran" type="radio" value="qris" <?= ($input['metode_pembayaran'] ?? null) === 'qris' ? 'checked' : '' ?>>
<svg class="w-4 h-4 shrink-0 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<rect height="7" width="7" x="3" y="3"></rect>
<rect height="7" width="7" x="14" y="3"></rect>
<rect height="7" width="7" x="3" y="14"></rect>
<rect height="3" width="3" x="14" y="14"></rect>
<line x1="20" x2="20" y1="14" y2="17"></line>
<line x1="17" x2="20" y1="20" y2="20"></line>
</svg>
<span class="truncate">QRIS</span>
</label>
</div>
<fieldset class="mt-4">
<legend class="text-xs font-bold text-gray-700 mb-2">Waktu Pembayaran <span class="text-red-500">*</span></legend>
<div class="grid grid-cols-2 gap-2">
<label class="order-choice flex items-center gap-2 p-2.5 border rounded-xl cursor-pointer text-xs text-gray-700 border-gray-200">
<input class="text-[#184c3a] focus:ring-[#184c3a]" name="waktu_pembayaran" type="radio" value="submission"
    <?= ($input['waktu_pembayaran'] ?? null) === 'submission' ? 'checked' : '' ?> required>
Saat Pengajuan
</label>
<label class="order-choice flex items-center gap-2 p-2.5 border rounded-xl cursor-pointer text-xs text-gray-700 border-gray-200">
<input class="text-[#184c3a] focus:ring-[#184c3a]" name="waktu_pembayaran" type="radio" value="pickup"
    <?= ($input['waktu_pembayaran'] ?? 'pickup') !== 'submission' ? 'checked' : '' ?>>
<span id="payment-receipt-label">Saat Pengambilan</span>
</label>
</div>
<p class="mt-2 text-xs text-gray-600">Gunakan sarana pembayaran resmi toko. Petugas akan memeriksa pembayaran Anda secara manual.</p>
</fieldset>
<div id="customer-qris-panel"
     class="hidden mt-3 p-4 rounded-xl border border-green-200 bg-green-50 text-center">

    <p class="text-sm font-bold text-green-900 mb-3">
        Pembayaran QRIS Toko Berkat Ikhtiar
    </p>

    <img src="../assets/img/qris.jpeg"
         alt="QRIS resmi Toko Berkat Ikhtiar"
         class="w-52 max-w-full mx-auto rounded-lg">

    <a href="../assets/img/qris.jpeg"
       target="_blank"
       rel="noopener noreferrer"
       class="inline-block mt-3 text-sm font-semibold text-green-800 underline">
        Perbesar QRIS
    </a>

    <p class="text-xs text-gray-600 mt-3">
        Pembayaran akan diperiksa secara manual oleh petugas toko.
        Memilih QRIS tidak berarti pembayaran sudah dikonfirmasi.
    </p>
    <div class="mt-4 border-t border-green-200 pt-3 text-left">
        <label class="block text-xs font-bold text-green-900" for="customer-payment-proof">Bukti pembayaran QRIS <span aria-hidden="true">*</span></label>
        <p id="customer-proof-hint" class="mt-1 text-xs text-gray-600">Satu gambar JPG, PNG, atau WebP, maksimal 5 MB.</p>
        <input class="mt-2 block w-full min-w-0 text-xs text-gray-700 file:mr-2 file:rounded-lg file:border-0 file:bg-white file:px-3 file:py-2 file:text-[#184c3a]"
            id="customer-payment-proof" name="payment_proof" type="file" accept="image/jpeg,image/png,image/webp"
            aria-describedby="customer-proof-hint customer-proof-error" data-max-bytes="<?= QRIS_PROOF_MAX_BYTES ?>" disabled>
        <p class="mt-2 text-xs text-red-700" id="customer-proof-error" role="alert" hidden></p>
        <div class="mt-3" id="customer-proof-preview" hidden>
            <img alt="Pratinjau bukti pembayaran QRIS" class="max-h-48 max-w-full rounded-lg border border-green-200 object-contain">
            <button class="mt-2 min-h-11 rounded-lg px-2 text-xs font-semibold text-red-700 underline" id="customer-proof-remove" type="button">Hapus foto</button>
        </div>
    </div>
</div>
<p id="customer-cash-submission" class="hidden mt-3 rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs text-amber-900" role="alert">
    Silakan datang ke Toko Berkat Ikhtiar untuk melakukan pembayaran tunai. Pesanan dinyatakan lunas setelah pembayaran dikonfirmasi petugas.
</p>

<p id="customer-qris-pickup"
   class="hidden mt-3 text-xs text-gray-600">
    Pembayaran QRIS dilakukan di toko saat pengambilan pesanan.
</p>
</div>
</div>
</article>
</section>
<aside class="lg:col-span-4" data-purpose="order-summary-sidebar">
<div class="bg-white rounded-2xl shadow-sm border border-[#e5ebe7] overflow-hidden sticky top-6">
<div class="bg-[#184c3a] px-5 py-4 text-white flex items-center gap-2.5">
<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
<path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<h3 class="font-bold text-base tracking-wide">Ringkasan Pesanan</h3>
</div>
<div class="p-6">
<div class="hidden mb-4 divide-y divide-gray-100" id="summary-items-list"></div>
<div class="flex flex-col items-center justify-center text-center py-6" id="empty-state-view">
<div class="w-20 h-20 rounded-full bg-[#e8f5ec] flex items-center justify-center text-[#184c3a] mb-4">
<svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
<path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-linecap="round" stroke-linejoin="round"></path>
<line x1="9" x2="9" y1="13" y2="17"></line>
<line x1="12" x2="12" y1="13" y2="17"></line>
<line x1="15" x2="15" y1="13" y2="17"></line>
</svg>
</div>
<h4 class="font-bold text-gray-800 text-base mb-1">Belum ada pesanan</h4>
<p class="text-xs text-gray-500 max-w-[220px]">
                Tambahkan kue yang ingin dipesan pada formulir di samping.
              </p>
</div>
<hr class="border-gray-100 my-4">
<div class="bg-[#ebf7ed] rounded-xl px-4 py-3 flex items-center justify-between mb-4">
<span class="font-bold text-xs sm:text-sm text-[#184c3a]">Estimasi Total</span>
<span class="font-bold text-base sm:text-lg text-[#184c3a]" id="grand-total">Rp0</span>
</div>
<p id="order-error" role="alert" class="<?= $errorMessage === null ? 'hidden ' : '' ?>mb-3 text-xs text-red-700" tabindex="-1"><?= escapeHtml($errorMessage ?? '') ?></p>
<template id="summary-item-template">
<div class="py-2 text-xs text-gray-700">
    <div class="flex items-center justify-between gap-2">
        <div class="min-w-0 break-words">
            <div class="font-bold text-[#184c3a]" data-name></div>
            <div class="text-[11px] text-gray-500" data-unit-price></div>
        </div>
        <div class="flex shrink-0 items-center gap-1">
            <span class="font-bold text-gray-800" data-subtotal></span>
            <button type="button" class="h-11 w-11 rounded-lg text-lg font-bold text-red-600 hover:bg-red-50 hover:text-red-800" data-remove>&times;</button>
        </div>
    </div>
    <div class="flex w-fit items-center gap-2 rounded-xl border border-[#e5ebe7] bg-[#f8faf8] p-1">
        <button type="button" class="h-11 w-11 rounded-lg bg-[#eef6f0] text-base font-bold text-[#184c3a] hover:bg-[#dbeee0] disabled:opacity-50" data-quantity-step="-1">−</button>
        <span class="min-w-8 text-center font-semibold tabular-nums" data-quantity></span>
        <button type="button" class="h-11 w-11 rounded-lg bg-[#eef6f0] text-base font-bold text-[#184c3a] hover:bg-[#dbeee0] disabled:opacity-50" data-quantity-step="1">+</button>
    </div>
    <p class="mt-1 text-red-700" data-stock-warning hidden></p>
</div>
</template>
<button class="w-full bg-[#184c3a] hover:bg-[#0b3d2b] active:scale-[0.99] text-white font-bold py-3 px-4 rounded-xl shadow transition flex items-center justify-center gap-2 text-sm sm:text-base disabled:opacity-50" id="btn-ajukan-pesanan" type="submit" disabled>
<svg class="w-4 h-4 transform rotate-45 mb-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
<line x1="22" x2="11" y1="2" y2="13"></line>
<polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
</svg>
<span>Pesan Sekarang</span>
</button>
<div class="mt-4 bg-[#f8faf8] border border-gray-100 rounded-xl p-3 flex items-start gap-2 text-gray-500 text-xs">
<svg class="w-4 h-4 text-gray-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<circle cx="12" cy="12" r="10"></circle>
<line x1="12" x2="12" y1="16" y2="12"></line>
<line x1="12" x2="12.01" y1="8" y2="8"></line>
</svg>
<p class="leading-relaxed">
                Setelah dikirim, pesanan Anda akan diperiksa dan dikonfirmasi oleh pihak toko.
              </p>
</div>
</div>
</div>
</aside>
</form>
</main>
<script src="../assets/js/pages/pelanggan-pesanan.js?v=<?= filemtime(__DIR__ . '/../assets/js/pages/pelanggan-pesanan.js') ?>"></script>
</body></html>
