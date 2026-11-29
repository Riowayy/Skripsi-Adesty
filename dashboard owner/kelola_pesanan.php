<?php
require __DIR__ . '/../app/bootstrap.php';
$actor = requireRole('owner');
require __DIR__ . '/../app/order-queue.php';
$orders = loadOrderQueue('scheduled', (int) $actor['id']);
$counts = array_count_values(array_column($orders, 'status'));
?>
<!DOCTYPE html><html lang="id"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<meta content="web_dashboard" name="shell-type">
<title>Kelola Pesanan — Toko Berkat Ikhtiar</title>
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/pages/owner-pesanan.css">
<link rel="stylesheet" href="../assets/css/components/owner-sidebar.css">
<script src="../assets/js/components/owner-sidebar.js"></script>

<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            brand: {
              DEFAULT: "#184C3A",
              dark: "#0F3327",
              light: "#285E49",
              surface: "#FCFBF7",
              subtle: "#F4F0E8",
              border: "#E4E5DF",
              text: "#25302B",
              muted: "#6B7280",
              accent: "#C47A35",
              accentBg: "#FDF4EA"
            },
            status: {
              pending: "#C47A35",
              pendingBg: "#FEF7EE",
              process: "#184C3A",
              processBg: "#EBF5F0",
              ready: "#2B6E4F",
              readyBg: "#E8F5EE",
              completed: "#4B5563",
              completedBg: "#F3F4F6"
            }
          }
        }
      }
    }
  </script>
</head>
<body class="owner-layout-fixed bg-[#FCFBF7] text-[#25302B] min-h-screen flex selection:bg-[#184C3A] selection:text-white">
<!-- SIDEBAR (Fixed, w-60 / 240px expanded) -->

<?php
$activePage = 'kelola_pesanan';
require __DIR__ . '/partials/sidebar.php';
?>

<!-- MAIN WRAPPER (Offset left 240px) -->
<div class="owner-sidebar-offset flex-1 min-h-screen flex flex-col transition-all duration-300" id="main-wrapper">
<!-- HEADER HALAMAN (Sticky, Glassmorphism) -->
<header class="sticky top-0 z-30 bg-[#FCFBF7]/90 backdrop-blur-md border-b border-[#E4E5DF]">
<div class="h-20 px-8 flex items-center justify-between">
<div>
<h1 class="text-2xl font-bold tracking-tight text-[#184C3A]">Kelola Pesanan</h1>
<p class="text-xs sm:text-sm text-[#6B7280] font-normal mt-0.5">Pantau pesanan pelanggan dan proses pengerjaannya.</p>
</div>
<div class="flex items-center gap-4">
<!-- Badge Mode Demo -->
<div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FDF4EA] text-[#C47A35] border border-[#F1DFC7] text-xs font-semibold tracking-wide uppercase">
<span class="w-1.5 h-1.5 rounded-full bg-[#C47A35]"></span>

</div>
<!-- Avatar User Profile -->
<div class="flex items-center gap-2.5 pl-3 border-l border-[#E4E5DF]">
<div class="w-9 h-9 rounded-full bg-[#184C3A] text-white flex items-center justify-center shadow-sm">
<span class="material-symbols-outlined text-[18px]">person</span>
</div>
<div class="hidden md:flex flex-col">
<span class="text-xs font-bold text-[#25302B]">Pemilik</span>
<span class="text-[10px] text-[#6B7280]">Admin Utama</span>
</div>
</div>
</div>
</div>
</header>
<!-- CONTENT BODY -->
<main class="flex-1 px-8 py-6 max-w-[1400px] w-full mx-auto space-y-6">
<!-- QUICK STATUS PILLS / RINGKASAN STATUS MODERN -->
<section class="flex flex-wrap items-center gap-2.5" id="statusPills">
<!-- Semua -->
<button class="status-pill active rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 flex items-center gap-2 bg-[#184C3A] text-white shadow-sm shadow-[#184C3A]/20 px-5 py-2.5" data-queue-tab data-order-status="all" type="button">
<span>Semua Pesanan</span>
<span class="px-2 py-0.5 rounded-full text-xs bg-white/20 text-white font-bold"><?= count($orders) ?></span>
</button>
<!-- Menunggu Pemeriksaan -->
<button class="status-pill rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 flex items-center gap-2 bg-white text-[#C47A35] border border-[#E4E5DF] hover:border-[#C47A35]/40 hover:bg-[#FEF7EE] px-5 py-2.5" data-queue-tab data-order-status="submitted" type="button">
<span class="w-2 h-2 rounded-full bg-[#C47A35]"></span>
<span>Menunggu Pemeriksaan</span>
<span class="px-2 py-0.5 rounded-full text-xs bg-[#FEF7EE] text-[#C47A35] font-bold border border-[#F5E2C8]"><?= $counts['submitted'] ?? 0 ?></span>
</button>
<!-- Diproses -->
<button class="status-pill rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 flex items-center gap-2 bg-white text-[#184C3A] border border-[#E4E5DF] hover:border-[#184C3A]/40 hover:bg-[#EBF5F0] px-5 py-2.5" data-queue-tab data-order-status="processing" type="button">
<span class="w-2 h-2 rounded-full bg-[#184C3A]"></span>
<span>Diproses</span>
<span class="px-2 py-0.5 rounded-full text-xs bg-[#EBF5F0] text-[#184C3A] font-bold border border-[#CDE5D9]"><?= $counts['processing'] ?? 0 ?></span>
</button>
<!-- Selesai -->
<button class="status-pill rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 flex items-center gap-2 bg-white text-[#2B6E4F] border border-[#E4E5DF] hover:border-[#2B6E4F]/40 hover:bg-[#E8F5EE] px-5 py-2.5" data-queue-tab data-order-status="ready" type="button">
<span class="w-2 h-2 rounded-full bg-[#2B6E4F]"></span>
<span>Selesai</span>
<span class="px-2 py-0.5 rounded-full text-xs bg-[#E8F5EE] text-[#2B6E4F] font-bold border border-[#C6E6D5]"><?= $counts['ready'] ?? 0 ?></span>
</button>
<a href="riwayat.php" class="rounded-xl text-xs sm:text-sm font-semibold flex items-center gap-2 bg-white text-[#4B5563] border border-[#E4E5DF] hover:bg-gray-50 px-5 py-2.5">
<span class="w-2 h-2 rounded-full bg-gray-400"></span>Diserahkan
</a>
</section>
<!-- TOOLBAR PENCARIAN & FILTER (Clean, Modern, Single Chevron) -->
<section class="bg-white p-3.5 sm:p-4 rounded-2xl border border-[#E4E5DF] shadow-[0_2px_8px_rgba(0,0,0,0.02)] flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
<!-- Search Input with minimal icon -->
<div class="relative flex-1">
<div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
<span class="material-symbols-outlined text-[20px]">search</span>
</div>
<input class="w-full pl-10 pr-4 py-2.5 bg-[#FCFBF7] border border-[#E4E5DF] rounded-xl text-sm text-[#25302B] placeholder:text-gray-400 focus:outline-none focus:border-[#184C3A] focus:ring-1 focus:ring-[#184C3A] transition-all" id="searchInput" data-queue-search aria-label="Cari pengajuan" placeholder="Cari nomor pesanan atau nama pemesan..." type="text">
</div>
<!-- Filter Dropdowns -->
<div class="flex flex-wrap sm:flex-nowrap items-center gap-3">
<!-- Dropdown Status (Single Elegant Chevron) -->
<div class="relative min-w-[170px] w-full sm:w-auto">
<select class="w-full appearance-none bg-none bg-[#FCFBF7] border border-[#E4E5DF] text-[#25302B] text-sm font-medium py-2.5 pl-3.5 pr-9 rounded-xl focus:outline-none focus:border-[#184C3A] focus:ring-1 focus:ring-[#184C3A] cursor-pointer" id="statusFilter" data-queue-status aria-label="Filter status">
<option value="all">Semua Status</option>
<option value="submitted">Menunggu Pemeriksaan</option>
<option value="processing">Diproses</option>
<option value="ready">Selesai</option>
</select>
<span aria-hidden="true" class="material-symbols-outlined pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[18px] text-gray-500">
              expand_more
            </span>
</div>
<!-- Dropdown Urutan -->
<div class="relative min-w-[185px] w-full sm:w-auto">
<select class="w-full appearance-none bg-none bg-[#FCFBF7] border border-[#E4E5DF] text-[#25302B] text-sm font-medium py-2.5 pl-3.5 pr-9 rounded-xl focus:outline-none focus:border-[#184C3A] focus:ring-1 focus:ring-[#184C3A] cursor-pointer" id="sortFilter" data-queue-sort aria-label="Urutkan jadwal">
<option value="asc">Jadwal Terdekat</option>
<option value="desc">Jadwal Terjauh</option>
</select>
<span aria-hidden="true" class="material-symbols-outlined pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[18px] text-gray-500">
              swap_vert
            </span>
</div>
</div>
</section>
<!-- DAFTAR PESANAN (Tabel Modern & Bersih, Card Pembungkus Ber-border Tipis) -->
<section class="bg-white rounded-2xl border border-[#E4E5DF] shadow-[0_4px_16px_rgba(0,0,0,0.03)] overflow-hidden flex flex-col">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse" id="ordersTable">
<thead>
<tr class="bg-[#F8F7F2] text-[#6B7280] text-xs font-semibold uppercase tracking-wider border-b border-[#E4E5DF]">
<th class="py-3.5 px-6">Nomor Pesanan</th>
<th class="py-3.5 px-4">Nama Pemesan</th>
<th class="py-3.5 px-4">Produk Singkat</th>
<th class="py-3.5 px-4">Jadwal Penerimaan</th>
<th class="py-3.5 px-4">Status</th>
<th class="py-3.5 px-6 text-right">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-[#E4E5DF] text-sm text-[#25302B]" id="tableBody">
<?php foreach ($orders as $order): ?>
<tr class="order-row transition-colors hover:bg-[#F9F8F5]" data-search="<?= escapeHtml($order['order_no'] . ' ' . $order['customer_name']) ?>"
    data-status="<?= escapeHtml($order['status']) ?>" data-schedule="<?= escapeHtml($order['scheduled_at']) ?>">
<td class="py-4 px-6 font-bold text-[#184C3A] tracking-tight"><?= escapeHtml($order['order_no']) ?></td>
<td class="py-4 px-4 font-semibold"><?= escapeHtml($order['customer_name']) ?></td>
<td class="py-4 px-4">
<?php foreach ($order['items'] as $item): ?>
<div class="flex items-center gap-2"><span aria-hidden="true" class="material-symbols-outlined text-[18px] text-[#184C3A]">bakery_dining</span>
<span><?= escapeHtml($item['name']) ?> &middot; <strong class="text-[#184C3A]"><?= escapeHtml($item['quantity']) ?></strong></span></div>
<?php endforeach; ?>
</td>
<td class="py-4 px-4 font-semibold"><?= orderLocalTime($order['scheduled_at'])->format('d/m/Y H.i') ?> WITA</td>
<td class="py-4 px-4"><span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-[#FEF7EE] text-[#8e531e] border border-[#F5E2C8]">
<span class="w-1.5 h-1.5 rounded-full bg-[#C47A35]"></span><?= escapeHtml(orderStatusLabel($order['status'], 'scheduled', $order['fulfillment_method'])) ?></span>
<span class="block mt-1 text-xs text-[#6B7280]">Pembayaran: <?= escapeHtml(orderPaymentStatusLabel($order['payment_sale'])) ?></span></td>
<td class="py-4 px-6 text-right"><button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#E4E5DF] bg-white text-[#184C3A] hover:bg-[#184C3A] hover:text-white text-xs font-semibold"
    data-order-detail="<?= escapeHtml($order['order_no']) ?>" type="button">Detail <span aria-hidden="true" class="material-symbols-outlined text-[15px]">visibility</span></button></td>
</tr>
<?php endforeach; ?>
<tr data-queue-empty <?= $orders ? 'hidden' : '' ?>><td colspan="6" class="p-6 text-center text-sm">Belum ada pengajuan yang cocok.</td></tr>
</tbody>
</table>
</div>
<!-- Table Footer Info -->
<div class="px-6 py-3.5 bg-[#FAF9F5] border-t border-[#E4E5DF] flex flex-col sm:flex-row items-center justify-between text-xs text-[#6B7280] gap-2">
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px] text-[#184C3A]">info</span>
<span><span data-queue-count><?= count($orders) ?></span> pengajuan terjadwal &middot; WITA</span>
</div>
<p data-queue-error role="alert" hidden class="text-red-700"></p>
</div>
</section>
</main>
</div>
<!-- ======================================================== -->
<!-- MODAL DETAIL PESANAN (Baca saja)  -->
<!-- ======================================================== -->
<div class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 bg-[#0F3327]/60 backdrop-blur-sm transition-opacity duration-200 hidden opacity-0 pointer-events-none" id="orderModal" data-queue-modal data-csrf="<?= escapeHtml(csrfToken()) ?>" role="dialog" aria-modal="true" aria-label="Detail pengajuan">
<div class="bg-white w-full max-w-[680px] rounded-2xl shadow-2xl border border-[#E4E5DF] overflow-hidden flex flex-col max-h-[92vh] transform transition-all duration-200" id="modalContainer">
<!-- MODAL HEADER -->
<div class="px-6 py-4 bg-[#FAF9F5] border-b border-[#E4E5DF] flex items-center justify-between">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-xl bg-[#184C3A] text-white flex items-center justify-center shadow-sm">
<span class="material-symbols-outlined text-[20px]">receipt_long</span>
</div>
<div>
<div class="flex items-center gap-2">
<span class="font-bold text-sm bg-white px-2 py-0.5 rounded border border-[#E4E5DF] text-[#184C3A]" id="modalOrderId" data-order-field="number"></span>
<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#EBF5F0] text-[#184C3A] border border-[#CDE5D9]" id="modalStatusBadge"><span class="w-1.5 h-1.5 rounded-full bg-[#C47A35]"></span> <span data-order-field="status"></span></span>
</div>
<h2 class="text-base font-bold text-[#184C3A] mt-0.5">Detail Pesanan</h2>
<p class="text-xs text-[#6B7280]" id="modalSubtitle" data-order-field="placed"></p>
</div>
</div>
<!-- Tombol Tutup (X) -->
<button aria-label="Tutup Dialog" class="w-8 h-8 rounded-full bg-white hover:bg-gray-100 text-gray-500 hover:text-gray-800 border border-[#E4E5DF] flex items-center justify-center transition-colors" data-close-order-detail type="button">
<span class="material-symbols-outlined text-[18px]">close</span>
</button>
</div>
<!-- MODAL BODY (Scrollable Card Content) -->
<div class="p-6 overflow-y-auto space-y-4 text-sm text-[#25302B]">
<!-- SECTION A: INFORMASI PEMESAN -->
<div class="bg-[#FCFBF7] p-4 rounded-xl border border-[#E4E5DF] space-y-3">
<div class="flex items-center justify-between border-b border-[#E4E5DF] pb-2">
<div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#184C3A]">
<span class="material-symbols-outlined text-[18px]">person</span>
<span>Informasi Pemesan</span>
</div>
<span class="text-[11px] text-[#6B7280] font-medium">Data Pelanggan</span>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
<div>
<span class="text-xs text-[#6B7280] block">Nama Pemesan</span>
<span class="font-bold text-sm text-[#25302B]" id="modalCustomerName" data-order-field="name"></span>
</div>
<div>
<span class="text-xs text-[#6B7280] block">Email</span>
<span class="font-semibold break-all" data-order-field="email"></span>
</div>
</div>
<!-- Alamat Lengkap & Tombol Gmaps -->
<div class="pt-2 border-t border-[#E4E5DF]/60">
<span class="text-xs text-[#6B7280] block mb-1">Alamat Pelanggan</span>
<p class="text-xs text-[#25302B] leading-relaxed" id="modalCustomerAddress" data-order-field="address"></p>
<div class="mt-2.5">
<span class="text-xs text-[#6B7280]">Geotag</span> <span class="text-xs" data-order-field="coordinates"></span>
<?php require __DIR__ . '/../app/order-map-link.php'; ?>
</div>
</div>
</div>
<!-- SECTION B: RINCIAN PRODUK PESANAN -->
<div class="bg-white p-4 rounded-xl border border-[#E4E5DF] space-y-3">
<div class="flex items-center justify-between border-b border-[#E4E5DF] pb-2">
<div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#184C3A]">
<span class="material-symbols-outlined text-[18px]">shopping_bag</span>
<span>Rincian Produk</span>
</div>
<span class="text-[11px] text-[#6B7280]">Item Pengajuan</span>
</div>
<!-- Item List mini -->
<div class="space-y-2.5 pt-1">
<div class="space-y-2.5" data-order-items></div>
<template data-order-item-template><div class="flex items-center justify-between p-2.5 rounded-xl bg-[#FAF9F5] border border-[#E4E5DF]">
<div class="flex items-center gap-3"><div class="w-10 h-10 rounded-lg bg-[#EBF5F0] border border-[#CDE5D9] flex items-center justify-center text-[#184C3A] shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-[20px]">bakery_dining</span></div>
<div><h4 class="font-bold text-sm text-[#25302B]" data-item-name></h4><span class="text-xs text-[#6B7280]" data-item-detail></span></div></div>
<span class="font-bold text-sm text-[#184C3A]" data-item-subtotal></span>
</div></template>
<!-- Total Bar -->
<div class="flex items-center justify-between px-3 py-2.5 rounded-xl bg-[#F4F0E8] border border-[#E4E5DF]">
<span class="font-semibold text-xs uppercase tracking-wide text-[#25302B]">Total Estimasi Pesanan</span>
<span class="font-extrabold text-base text-[#184C3A]" id="modalTotalAmount" data-order-field="total"></span>
</div>
</div>
</div>
<!-- SECTION C: JADWAL PENGAMBILAN -->
<div class="bg-[#FCFBF7] p-4 rounded-xl border border-[#E4E5DF] space-y-2.5">
<div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#184C3A] border-b border-[#E4E5DF] pb-2">
<span class="material-symbols-outlined text-[18px]">calendar_month</span>
<span>Jadwal Penerimaan</span>
</div>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
<div>
<span class="text-xs text-[#6B7280] block">Tanggal</span>
<span class="font-bold text-xs sm:text-sm text-[#25302B]" id="modalDate" data-order-field="date"></span>
</div>
<div>
<span class="text-xs text-[#6B7280] block">Waktu Penerimaan</span>
<span class="font-bold text-xs sm:text-sm text-[#184C3A]" id="modalTime" data-order-field="time"></span>
</div>
<div>
<span class="text-xs text-[#6B7280] block">Metode Penyerahan</span>
<span class="font-semibold text-xs sm:text-sm text-[#25302B]" id="modalMethod" data-order-field="fulfillment"></span>
</div>
</div>
</div>
<p data-order-field="schedule_note" class="text-xs text-[#8e531e]"></p>
<p class="text-xs"><span class="font-bold">Metode Pembayaran</span> <span data-order-field="payment"></span></p>
<?php require __DIR__ . '/../app/order-payment-fields.php'; ?>
<!-- SECTION D: CATATAN PELANGGAN -->
<div class="bg-[#FFFDF5] p-3.5 rounded-xl border border-[#F4E3BA] flex items-start gap-2.5">
<span class="material-symbols-outlined text-[#C47A35] text-[20px] shrink-0 mt-0.5">format_quote</span>
<div class="flex-1">
<span class="text-[11px] font-bold uppercase tracking-wider text-[#C47A35] block">Catatan Khusus Pelanggan</span>
<p class="text-xs text-[#42382D] italic mt-0.5 leading-relaxed" id="modalCustomerNotes" data-order-field="notes"></p>
</div>
</div>
</div>
<p data-order-action-error role="alert" hidden class="px-6 py-2 text-sm text-red-700"></p>
<!-- MODAL FOOTER (Status & Actions) -->
<div class="px-6 py-4 bg-[#FAF9F5] border-t border-[#E4E5DF] flex items-center justify-between gap-3">
<!-- Tombol Tutup Sekunder -->
<button class="px-4 py-2 rounded-xl border border-[#E4E5DF] bg-white hover:bg-gray-100 text-[#4B5563] text-xs font-semibold transition-colors" data-close-order-detail type="button">
          Tutup
        </button>
<button class="px-5 py-2.5 rounded-xl bg-[#184C3A] hover:bg-[#0F3327] text-white text-xs sm:text-sm font-bold shadow-md" data-order-action type="button" hidden></button>
</div>
</div>
</div>
<script src="../assets/js/pages/order-queue.js?v=<?= filemtime(__DIR__ . '/../assets/js/pages/order-queue.js') ?>"></script>




</body></html>
