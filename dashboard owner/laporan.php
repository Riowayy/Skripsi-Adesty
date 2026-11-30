<?php
require __DIR__ . '/../app/bootstrap.php';
requireRole('owner');
require __DIR__ . '/../app/sales-report.php';
require_once __DIR__ . '/../app/google-sheets-sync.php';
requireSalesReadMethod();

$pdo = database();
if (isset($_GET['detail'])) {
    sendSaleDetail($pdo, $_GET['detail']);
}

$filterError = null;
try {
    $filters = salesFilters($_GET);
    $report = salesReport($pdo, $filters);
} catch (DomainException $error) {
    http_response_code(422);
    $filterError = $error->getMessage();
    $filters = salesFilters([]);
    $report = ['summary' => ['total' => '0.00', 'count' => 0], 'rows' => [],
        'items' => [], 'products' => [], 'page' => 1, 'pages' => 1, 'offset' => 0];
}
$transactionCount = (int) $report['summary']['count'];
$currentReportPage = $report['page'];
$pages = $report['pages'];
$spreadsheetUrl = googleSheetsConfig()['spreadsheet_url'] ?? null;
$pageUrl = static fn(int $number): string => escapeHtml('laporan.php?' . http_build_query(
    array_replace($filters, ['halaman' => $number])
));
?>
<!DOCTYPE html><html lang="id"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<meta content="web_dashboard" name="shell-type">
<title>Laporan Penjualan — Toko Berkat Ikhtiar</title>
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            primary: "#184C3A",
            "primary-hover": "#123A2C",
            background: "#FCFBF7",
            secondary: "#F4F0E8",
            "text-main": "#25302B",
            "text-muted": "#64706A",
            accent: "#C47A35",
            border: "#E4E5DF",
            surface: "#FFFFFF",
          },
          fontFamily: {
            sans: ["Plus Jakarta Sans", "Inter", "sans-serif"],
          },
        },
      },
    };
  </script>

<link rel="stylesheet" href="../assets/css/pages/owner-laporan.css">
<link rel="stylesheet" href="../assets/css/components/owner-sidebar.css?v=<?= filemtime(__DIR__ . '/../assets/css/components/owner-sidebar.css') ?>">
<script src="../assets/js/components/owner-sidebar.js?v=<?= filemtime(__DIR__ . '/../assets/js/components/owner-sidebar.js') ?>"></script>

</head>
<body class="owner-layout-fixed bg-background text-text-main min-h-screen antialiased selection:bg-primary selection:text-white">

<?php
$activePage = 'laporan';
require __DIR__ . '/partials/sidebar.php';
?>

<div class="owner-page-shell owner-sidebar-offset flex-1 min-h-screen flex flex-col transition-all duration-300" id="main-wrapper">
<!-- HEADER HALAMAN -->
<header class="sticky top-0 z-30 bg-background/90 backdrop-blur-md border-b border-border">
<div class="owner-header-row max-w-[1280px] mx-auto px-8 py-5 flex items-center justify-between gap-4">
<div>
<h1 class="text-[24px] font-bold text-text-main tracking-tight leading-tight">Laporan Penjualan</h1>
<p class="text-[14px] text-text-muted mt-0.5">Lihat transaksi dan total penjualan yang telah dicatat dalam sistem.</p>
</div>
<div class="owner-header-profile flex items-center gap-4 shrink-0">
<!-- Identitas Pemilik -->
<div class="flex items-center gap-2.5 pl-4 border-l border-border">
<div class="w-9 h-9 rounded-full bg-primary text-white flex items-center justify-center">
<span class="material-symbols-outlined text-[18px]">person</span>
</div>
<span class="text-[14px] font-semibold text-text-main">Pemilik</span>
</div>
</div>
<?php ownerMobileMenuButton(); ?>
</div>
</header>
<main class="owner-page-content flex-1 w-full max-w-[1280px] mx-auto px-8 py-6 space-y-6">
<!-- RINGKASAN UTAMA (2 Kartu) -->
<section class="grid grid-cols-1 md:grid-cols-2 gap-5">
<div class="bg-surface border border-border rounded-[12px] px-6 py-5 flex items-center justify-between gap-4">
<div>
<p class="text-[12px] font-semibold uppercase tracking-wider text-text-muted">Total Penjualan Tercatat</p>
<p class="text-[30px] font-extrabold text-primary tracking-tight mt-1 leading-none" id="report-total"><?= rupiah($report['summary']['total']) ?></p>
<p class="text-[13px] text-text-muted mt-2">Berdasarkan transaksi pada periode terpilih</p>
</div>
<div class="w-12 h-12 rounded-xl bg-secondary flex items-center justify-center text-primary shrink-0">
<span class="material-symbols-outlined text-[24px]">account_balance_wallet</span>
</div>
</div>
<div class="bg-surface border border-border rounded-[12px] px-6 py-5 flex items-center justify-between gap-4">
<div>
<p class="text-[12px] font-semibold uppercase tracking-wider text-text-muted">Jumlah Transaksi</p>
<p class="text-[30px] font-extrabold text-text-main tracking-tight mt-1 leading-none"><span id="report-count"><?= $transactionCount ?></span> transaksi</p>
<p class="text-[13px] text-text-muted mt-2">Transaksi berhasil dicatat</p>
</div>
<div class="w-12 h-12 rounded-xl bg-secondary flex items-center justify-center text-accent shrink-0">
<span class="material-symbols-outlined text-[24px]">receipt_long</span>
</div>
</div>
</section>
<!-- DIAGRAM PENDUKUNG (Horizontal Bar Chart) -->
<section class="bg-surface border border-border rounded-[12px] p-6">
<div class="flex items-center justify-between mb-5">
<h2 class="text-[16px] font-bold text-text-main tracking-tight">Produk Terjual Terbanyak</h2>
<span class="text-[12px] font-medium text-text-muted">Berdasarkan jumlah unit terjual</span>
</div>
<div class="space-y-3.5">
<?php $barColors = ['bg-primary', 'bg-primary/85', 'bg-primary/70', 'bg-accent/85', 'bg-accent/65']; ?>
<?php foreach ($report['products'] as $index => $product): ?>
<?php $width = number_format(100 * $product['quantity'] / $report['products'][0]['quantity'], 2, '.', ''); ?>
<div class="grid grid-cols-12 items-center gap-4" data-top-product>
<span class="col-span-3 sm:col-span-2 text-[14px] font-medium text-text-main truncate" title="<?= escapeHtml($product['name']) ?>" data-product-name><?= escapeHtml($product['name']) ?></span>
<div class="col-span-7 sm:col-span-8 h-3 bg-secondary rounded-full overflow-hidden" aria-hidden="true">
<div class="h-full <?= $barColors[$index] ?> rounded-full" style="width: <?= $width ?>%"></div>
</div>
<span class="col-span-2 text-right text-[13px] font-bold text-text-main tabular-nums" data-product-quantity><?= (int) $product['quantity'] ?> <?= escapeHtml($product['unit']) ?></span>
</div>
<?php endforeach; ?>
<?php if (!$report['products']): ?>
<p class="text-sm text-text-muted">Belum ada produk terjual pada periode ini.</p>
<?php endif; ?>
</div>
</section>
<!-- FILTER LAPORAN -->
<form method="get" action="laporan.php" id="report-filters" class="bg-surface border border-border rounded-[12px] p-4 flex flex-col gap-3">
<div class="flex flex-wrap items-center gap-3">
<div class="relative flex items-center bg-background border border-border rounded-lg px-3 py-2">
<span class="material-symbols-outlined text-[18px] text-primary mr-2">date_range</span>
<select class="bg-transparent border-0 text-[13px] font-semibold text-text-main py-0 pl-0 pr-6 focus:ring-0 cursor-pointer appearance-none" id="filter-periode" name="periode" aria-label="Periode penjualan">
<option value="today" <?= $filters['periode'] === 'today' ? 'selected' : '' ?>>Hari Ini</option>
<option value="7days" <?= $filters['periode'] === '7days' ? 'selected' : '' ?>>7 Hari Terakhir</option>
<option value="30days" <?= $filters['periode'] === '30days' ? 'selected' : '' ?>>30 Hari Terakhir</option>
<option value="custom" <?= $filters['periode'] === 'custom' ? 'selected' : '' ?>>Rentang Tanggal</option>
</select>
<span class="material-symbols-outlined text-[18px] text-text-muted pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2">expand_more</span></div>
<div class="relative flex items-center bg-background border border-border rounded-lg px-3 py-2">
<span class="material-symbols-outlined text-[18px] text-accent mr-2">payments</span>
<select class="bg-transparent border-0 text-[13px] font-semibold text-text-main py-0 pl-0 pr-6 focus:ring-0 cursor-pointer appearance-none" id="filter-metode" name="metode" aria-label="Metode pembayaran">
<option value="all" <?= $filters['metode'] === 'all' ? 'selected' : '' ?>>Semua Pembayaran</option>
<option value="cash" <?= $filters['metode'] === 'cash' ? 'selected' : '' ?>>Tunai</option>
<option value="qris" <?= $filters['metode'] === 'qris' ? 'selected' : '' ?>>QRIS</option>
</select>
<span class="material-symbols-outlined text-[18px] text-text-muted pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2">expand_more</span></div>
</div>
<?php if ($filterError !== null): ?>
<p class="text-sm text-red-700" role="alert"><?= escapeHtml($filterError) ?></p>
<?php endif; ?>
<div class="<?= $filters['periode'] === 'custom' ? 'flex' : 'hidden' ?> pt-3 border-t border-border flex-wrap items-center gap-3" id="custom-date-container">
<div class="flex items-center gap-2">
<label class="text-[12px] font-semibold text-text-muted" for="date-start">Tanggal Mulai:</label>
<input class="bg-background border border-border rounded-lg px-3 py-1.5 text-[13px] text-text-main focus:ring-1 focus:ring-primary focus:border-primary" id="date-start" name="mulai" type="date" value="<?= escapeHtml($filters['mulai']) ?>">
</div>
<div class="flex items-center gap-2">
<label class="text-[12px] font-semibold text-text-muted" for="date-end">Tanggal Akhir:</label>
<input class="bg-background border border-border rounded-lg px-3 py-1.5 text-[13px] text-text-main focus:ring-1 focus:ring-primary focus:border-primary" id="date-end" name="akhir" type="date" value="<?= escapeHtml($filters['akhir']) ?>">
</div>
</div>
<div class="flex items-center justify-between gap-3">
<span class="text-xs text-text-muted">Periode WITA</span>
<button type="submit" class="px-3.5 py-1.5 rounded-lg bg-primary hover:bg-primary-hover text-white text-[13px] font-semibold">Terapkan</button>
</div>
</form>
<!-- TABEL DAFTAR TRANSAKSI -->
<section class="bg-surface border border-border rounded-[12px] overflow-hidden">
<div class="px-6 py-4 border-b border-border flex items-center justify-between gap-4">
  <h2 class="text-[16px] font-bold text-text-main tracking-tight">Daftar Transaksi</h2>
  <?php if ($spreadsheetUrl !== null): ?>
  <a href="<?= escapeHtml($spreadsheetUrl) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 h-10 px-4 rounded-lg bg-primary hover:bg-primary-hover text-white text-[14px] font-semibold transition-colors shadow-sm">
  <?php else: ?>
  <button type="button" class="inline-flex items-center gap-2 h-10 px-4 rounded-lg bg-primary text-white text-[14px] font-semibold shadow-sm opacity-50 cursor-not-allowed" disabled title="Integrasi Spreadsheet belum dikonfigurasi" aria-label="Lihat Spreadsheet">
  <?php endif; ?>
    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">table_chart</span>
    <span>Lihat Spreadsheet</span>
    <span class="material-symbols-outlined text-[16px] text-white/80" aria-hidden="true">open_in_new</span>
  <?php if ($spreadsheetUrl !== null): ?>
  </a>
  <?php else: ?>
  </button>
  <?php endif; ?>
</div>
<div class="w-full overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-secondary/60 border-b border-border text-[11px] font-bold uppercase tracking-wider text-text-muted">
<th class="py-3.5 px-6">Nomor Transaksi</th>
<th class="py-3.5 px-4">Tanggal &amp; Waktu</th>
<th class="py-3.5 px-4">Produk</th>
<th class="py-3.5 px-4 text-center">Metode Pembayaran</th>
<th class="py-3.5 px-4 text-right">Total</th>
<th class="py-3.5 px-6 text-center">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-border text-[14px]" id="transaction-table-body">
<?php foreach ($report['rows'] as $sale): ?>
<?php $names = array_unique(array_column($report['items'][$sale['id']] ?? [], 'product_name_snapshot')); ?>
<tr class="hover:bg-secondary/30 transition-colors">
<td class="py-3.5 px-6 font-semibold text-primary">
<?= escapeHtml($sale['transaction_no']) ?>
<span class="block text-[11px] font-normal text-text-muted"><?= $sale['order_id'] === null ? 'POS Langsung' : 'Pesanan' ?></span>
</td>
<td class="py-3.5 px-4 text-text-muted text-[13px] whitespace-nowrap"><?= escapeHtml(salesTimeLabel($sale['sold_at'])) ?></td>
<td class="py-3.5 px-4 text-text-main"><?= $names ? escapeHtml(implode(', ', $names)) : '&mdash;' ?></td>
<td class="py-3.5 px-4 text-center">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[12px] font-semibold <?= $sale['payment_method'] === 'cash' ? 'bg-primary/10 text-primary' : 'bg-secondary text-accent' ?>">
<?= escapeHtml(salesPaymentLabel($sale['payment_method'])) ?></span>
</td>
<td class="py-3.5 px-4 text-right font-bold text-text-main tabular-nums"><?= rupiah($sale['total']) ?></td>
<td class="py-3.5 px-6 text-center">
<button class="px-3 py-1.5 rounded-lg border border-border bg-background hover:bg-primary hover:text-white text-[12px] font-semibold" data-detail-id="<?= escapeHtml($sale['transaction_no']) ?>" type="button">Detail</button>
</td>
</tr>
<?php endforeach; ?>
<?php if (!$report['rows']): ?>
<tr><td colspan="6" class="py-6 px-6 text-center text-text-muted"><?= $filterError !== null ? 'Perbaiki filter untuk menampilkan hasil.' : 'Belum ada transaksi pada periode ini.' ?></td></tr>
<?php endif; ?>
</tbody>
</table>
</div>
<div class="px-6 py-4 border-t border-border bg-background/60 flex flex-wrap items-center justify-between gap-4">
<div class="flex flex-wrap items-center gap-4 text-[13px] text-text-muted">
<?php if ($transactionCount > 0): ?>
<span>Menampilkan <?= $report['offset'] + 1 ?>&ndash;<?= $report['offset'] + count($report['rows']) ?> dari <?= $transactionCount ?> transaksi</span>
<?php endif; ?>
<label class="flex items-center gap-2">Baris per halaman
<select class="bg-surface border border-border rounded-lg px-2 py-1" id="rows-per-page-select" name="baris" form="report-filters">
<?php foreach ([10, 25, 50] as $size): ?>
<option value="<?= $size ?>" <?= $filters['baris'] === $size ? 'selected' : '' ?>><?= $size ?></option>
<?php endforeach; ?>
</select></label>
</div>
<?php if ($pages > 1): ?>
<nav class="flex items-center gap-2 text-[13px] text-text-muted" aria-label="Halaman transaksi">
<?php if ($currentReportPage > 1): ?>
<a class="w-8 h-8 rounded-lg border border-border grid place-items-center hover:bg-secondary" href="<?= $pageUrl($currentReportPage - 1) ?>" aria-label="Halaman Sebelumnya"><span class="material-symbols-outlined" aria-hidden="true">chevron_left</span></a>
<?php endif; ?>
<span aria-current="page">Halaman <?= $currentReportPage ?> dari <?= $pages ?></span>
<?php if ($currentReportPage < $pages): ?>
<a class="w-8 h-8 rounded-lg border border-border grid place-items-center hover:bg-secondary" href="<?= $pageUrl($currentReportPage + 1) ?>" aria-label="Halaman Selanjutnya"><span class="material-symbols-outlined" aria-hidden="true">chevron_right</span></a>
<?php endif; ?>
</nav>
<?php endif; ?>
<p class="text-sm text-red-700" id="transaction-error" hidden role="alert"></p>
</div>
</section>
</main>
</div>
<!-- MODAL DETAIL TRANSAKSI -->
<div class="fixed inset-0 z-50 items-center justify-center bg-black/45 backdrop-blur-xs p-4 hidden" id="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="modal-heading">
<div class="w-full max-w-[520px] max-h-[90vh] flex flex-col bg-surface rounded-2xl shadow-xl border border-border overflow-hidden">
<!-- Header Modal -->
<div class="px-6 py-5 border-b border-border flex items-start justify-between gap-4">
<div>
<div class="flex items-center gap-2.5">
<h3 id="modal-heading" class="text-[18px] font-bold text-text-main">Detail Transaksi</h3>
<span class="px-2.5 py-0.5 rounded-md text-[12px] font-bold bg-primary text-white" id="modal-trx-id"></span>
</div>
<p class="text-[13px] text-text-muted mt-1" id="modal-trx-time"></p>
<p class="text-[13px] text-text-muted" id="modal-source"></p>
</div>
<button aria-label="Tutup" class="w-8 h-8 rounded-lg flex items-center justify-center text-text-muted hover:text-text-main hover:bg-secondary transition-colors" data-close-transaction-detail type="button">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
</div>
<!-- Body Modal -->
<div class="p-6 space-y-5 overflow-y-auto">
<!-- Metode Pembayaran -->
<div class="flex items-center justify-between px-4 py-3 rounded-xl bg-background border border-border">
<span class="text-[13px] font-medium text-text-muted">Metode Pembayaran</span>
<span class="text-[14px] font-bold text-text-main" id="modal-payment-method"></span>
</div>
<!-- Daftar Item Terjual -->
<div>
<p class="text-[12px] font-bold uppercase tracking-wider text-text-muted mb-2.5">Daftar Item Terjual</p>
<div class="divide-y divide-border border border-border rounded-xl bg-background/60 px-4" id="modal-items-list"></div>
<template id="transaction-item">
<div class="py-3 flex items-center justify-between gap-4">
    <div><p class="text-[14px] font-semibold text-text-main" data-item-name></p>
    <p class="text-[12px] text-text-muted" data-item-detail></p></div>
    <span class="text-[14px] font-bold text-text-main tabular-nums" data-item-subtotal></span>
</div>
</template>
</div>
<!-- Total Pembayaran -->
<div class="flex items-center justify-between pt-2 border-t border-border">
<span class="text-[15px] font-bold text-text-main">Total Pembayaran</span>
<span class="text-[22px] font-extrabold text-primary tabular-nums" id="modal-total"></span>
</div>
</div>
<!-- Footer Modal -->
<div class="px-6 py-4 bg-background border-t border-border flex justify-end">
<button class="px-5 py-2.5 rounded-lg bg-primary hover:bg-primary-hover text-white text-[14px] font-semibold transition-colors" data-close-transaction-detail type="button">
          Tutup
        </button>
</div>
</div>
</div>
<script src="../assets/js/pages/owner-laporan.js?v=<?= filemtime(__DIR__ . '/../assets/js/pages/owner-laporan.js') ?>"></script>




</body></html>
