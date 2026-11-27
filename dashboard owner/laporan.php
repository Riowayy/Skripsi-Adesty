<?php
require __DIR__ . '/../app/bootstrap.php';
requireRole('owner');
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
<link rel="stylesheet" href="../assets/css/components/owner-sidebar.css">
<script src="../assets/js/components/owner-sidebar.js" defer></script>

</head>
<body class="owner-layout-fixed bg-background text-text-main min-h-screen antialiased selection:bg-primary selection:text-white">
<!-- SIDEBAR KIRI (Fixed, 240px expanded / 72px collapsed) -->

<?php
$activePage = 'laporan';
require __DIR__ . '/partials/sidebar.php';
?>

<!-- MAIN WRAPPER -->
<div class="owner-sidebar-offset flex-1 min-h-screen flex flex-col transition-all duration-300" id="main-wrapper">
<!-- HEADER HALAMAN -->
<header class="sticky top-0 z-30 bg-background/90 backdrop-blur-md border-b border-border">
<div class="max-w-[1280px] mx-auto px-8 py-5 flex items-center justify-between gap-4">
<div>
<h1 class="text-[24px] font-bold text-text-main tracking-tight leading-tight">Laporan Penjualan</h1>
<p class="text-[14px] text-text-muted mt-0.5">Lihat transaksi dan total penjualan yang telah dicatat dalam sistem.</p>
</div>
<div class="flex items-center gap-4 shrink-0">
<!-- Badge Mode Demo -->
<div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-secondary border border-border text-[12px] font-semibold text-accent">
<span class="w-2 h-2 rounded-full bg-accent"></span>

</div>
<!-- Identitas Pemilik -->
<div class="flex items-center gap-2.5 pl-4 border-l border-border">
<div class="w-9 h-9 rounded-full bg-primary text-white flex items-center justify-center">
<span class="material-symbols-outlined text-[18px]">person</span>
</div>
<span class="text-[14px] font-semibold text-text-main">Pemilik</span>
</div>
</div>
</div>
</header>
<!-- CONTENT BODY -->
<main class="flex-1 w-full max-w-[1280px] mx-auto px-8 py-6 space-y-6">
<!-- RINGKASAN UTAMA (2 Kartu) -->
<section class="grid grid-cols-1 md:grid-cols-2 gap-5">
<!-- Kartu 1 -->
<div class="bg-surface border border-border rounded-[12px] px-6 py-5 flex items-center justify-between gap-4">
<div>
<p class="text-[12px] font-semibold uppercase tracking-wider text-text-muted">Total Penjualan Tercatat</p>
<p class="text-[30px] font-extrabold text-primary tracking-tight mt-1 leading-none">Rp142.000</p>
<p class="text-[13px] text-text-muted mt-2">Berdasarkan transaksi pada periode terpilih</p>
</div>
<div class="w-12 h-12 rounded-xl bg-secondary flex items-center justify-center text-primary shrink-0">
<span class="material-symbols-outlined text-[24px]">account_balance_wallet</span>
</div>
</div>
<!-- Kartu 2 -->
<div class="bg-surface border border-border rounded-[12px] px-6 py-5 flex items-center justify-between gap-4">
<div>
<p class="text-[12px] font-semibold uppercase tracking-wider text-text-muted">Jumlah Transaksi</p>
<p class="text-[30px] font-extrabold text-text-main tracking-tight mt-1 leading-none">8 transaksi</p>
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
<!-- Risoles — 24 pcs -->
<div class="grid grid-cols-12 items-center gap-4">
<span class="col-span-3 sm:col-span-2 text-[14px] font-medium text-text-main truncate">Risoles</span>
<div class="col-span-7 sm:col-span-8 h-3 bg-secondary rounded-full overflow-hidden">
<div class="h-full bg-primary rounded-full w-[100%]"></div>
</div>
<span class="col-span-2 text-right text-[13px] font-bold text-text-main tabular-nums">24 pcs</span>
</div>
<!-- Putu Ayu — 18 pcs -->
<div class="grid grid-cols-12 items-center gap-4">
<span class="col-span-3 sm:col-span-2 text-[14px] font-medium text-text-main truncate">Putu Ayu</span>
<div class="col-span-7 sm:col-span-8 h-3 bg-secondary rounded-full overflow-hidden">
<div class="h-full bg-primary/85 rounded-full w-[75%]"></div>
</div>
<span class="col-span-2 text-right text-[13px] font-bold text-text-main tabular-nums">18 pcs</span>
</div>
<!-- Pastel — 12 pcs -->
<div class="grid grid-cols-12 items-center gap-4">
<span class="col-span-3 sm:col-span-2 text-[14px] font-medium text-text-main truncate">Pastel</span>
<div class="col-span-7 sm:col-span-8 h-3 bg-secondary rounded-full overflow-hidden">
<div class="h-full bg-primary/70 rounded-full w-[50%]"></div>
</div>
<span class="col-span-2 text-right text-[13px] font-bold text-text-main tabular-nums">12 pcs</span>
</div>
<!-- Nona Manis — 10 pcs -->
<div class="grid grid-cols-12 items-center gap-4">
<span class="col-span-3 sm:col-span-2 text-[14px] font-medium text-text-main truncate">Nona Manis</span>
<div class="col-span-7 sm:col-span-8 h-3 bg-secondary rounded-full overflow-hidden">
<div class="h-full bg-accent/85 rounded-full w-[41.67%]"></div>
</div>
<span class="col-span-2 text-right text-[13px] font-bold text-text-main tabular-nums">10 pcs</span>
</div>
<!-- Gabin Fla — 8 pcs -->
<div class="grid grid-cols-12 items-center gap-4">
<span class="col-span-3 sm:col-span-2 text-[14px] font-medium text-text-main truncate">Gabin Fla</span>
<div class="col-span-7 sm:col-span-8 h-3 bg-secondary rounded-full overflow-hidden">
<div class="h-full bg-accent/65 rounded-full w-[33.33%]"></div>
</div>
<span class="col-span-2 text-right text-[13px] font-bold text-text-main tabular-nums">8 pcs</span>
</div>
</div>
</section>
<!-- FILTER LAPORAN -->
<section class="bg-surface border border-border rounded-[12px] p-4 flex flex-col gap-3">
<div class="flex flex-wrap items-center gap-3">
<!-- Dropdown Periode -->
<div class="relative flex items-center bg-background border border-border rounded-lg px-3 py-2">
<span class="material-symbols-outlined text-[18px] text-primary mr-2">date_range</span>
<select class="bg-transparent border-0 text-[13px] font-semibold text-text-main py-0 pl-0 pr-6 focus:ring-0 cursor-pointer appearance-none" id="filter-periode">
<option selected="" value="today">Hari Ini</option>
<option value="7days">7 Hari Terakhir</option>
<option value="30days">30 Hari Terakhir</option>
<option value="custom">Rentang Tanggal</option>
</select>
<span class="material-symbols-outlined text-[18px] text-text-muted pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2">expand_more</span></div>
<!-- Dropdown Metode Pembayaran -->
<div class="relative flex items-center bg-background border border-border rounded-lg px-3 py-2">
<span class="material-symbols-outlined text-[18px] text-accent mr-2">payments</span>
<select class="bg-transparent border-0 text-[13px] font-semibold text-text-main py-0 pl-0 pr-6 focus:ring-0 cursor-pointer appearance-none" id="filter-metode">
<option selected="" value="all">Semua Pembayaran</option>
<option value="Tunai">Tunai</option>
<option value="QRIS">QRIS</option>
</select>
<span class="material-symbols-outlined text-[18px] text-text-muted pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2">expand_more</span></div>
</div>
<!-- Rentang Tanggal (Tampil jika Rentang Tanggal dipilih) -->
<div class="hidden pt-3 border-t border-border flex-wrap items-center gap-3" id="custom-date-container">
<div class="flex items-center gap-2">
<label class="text-[12px] font-semibold text-text-muted" for="date-start">Tanggal Mulai:</label>
<input class="bg-background border border-border rounded-lg px-3 py-1.5 text-[13px] text-text-main focus:ring-1 focus:ring-primary focus:border-primary" id="date-start" type="date" value="2026-11-26">
</div>
<div class="flex items-center gap-2">
<label class="text-[12px] font-semibold text-text-muted" for="date-end">Tanggal Akhir:</label>
<input class="bg-background border border-border rounded-lg px-3 py-1.5 text-[13px] text-text-main focus:ring-1 focus:ring-primary focus:border-primary" id="date-end" type="date" value="2026-11-26">
</div>
</div>
</section>
<!-- TABEL DAFTAR TRANSAKSI -->
<section class="bg-surface border border-border rounded-[12px] overflow-hidden">
<div class="px-6 py-4 border-b border-border flex items-center justify-between gap-4">
  <h2 class="text-[16px] font-bold text-text-main tracking-tight">Daftar Transaksi</h2>
  <button type="button" class="inline-flex items-center gap-2 h-10 px-4 rounded-lg bg-primary hover:bg-primary-hover text-white text-[14px] font-semibold transition-colors shadow-sm cursor-pointer" aria-label="Lihat Spreadsheet">
    <span class="material-symbols-outlined text-[18px]">table_chart</span>
    <span>Lihat Spreadsheet</span>
    <span class="material-symbols-outlined text-[16px] text-white/80">open_in_new</span>
  </button>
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
<tr class="hover:bg-secondary/30 transition-colors" data-method="QRIS">
<td class="py-3.5 px-6 font-semibold text-primary">TRX-008</td>
<td class="py-3.5 px-4 text-text-muted text-[13px] whitespace-nowrap">26 Nov 2026, 12.30 WITA</td>
<td class="py-3.5 px-4 text-text-main">Bolu Gulung Pandan, Pastel Goreng Renyah</td>
<td class="py-3.5 px-4 text-center">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[12px] font-semibold bg-secondary text-primary">QRIS</span>
</td>
<td class="py-3.5 px-4 text-right font-bold text-text-main tabular-nums">Rp21.500</td>
<td class="py-3.5 px-6 text-center">
<button class="px-3 py-1.5 rounded-lg border border-border bg-background hover:bg-primary hover:text-white hover:border-primary text-[12px] font-semibold text-text-main transition-colors" data-detail-id="TRX-008" type="button">
                    Detail
                  </button>
</td>
</tr>
<tr class="hover:bg-secondary/30 transition-colors" data-method="Tunai">
<td class="py-3.5 px-6 font-semibold text-primary">TRX-007</td>
<td class="py-3.5 px-4 text-text-muted text-[13px] whitespace-nowrap">26 Nov 2026, 11.12 WITA</td>
<td class="py-3.5 px-4 text-text-main">Nona Manis, Risoles</td>
<td class="py-3.5 px-4 text-center">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[12px] font-semibold bg-primary/10 text-primary">Tunai</span>
</td>
<td class="py-3.5 px-4 text-right font-bold text-text-main tabular-nums">Rp18.000</td>
<td class="py-3.5 px-6 text-center">
<button class="px-3 py-1.5 rounded-lg border border-border bg-background hover:bg-primary hover:text-white hover:border-primary text-[12px] font-semibold text-text-main transition-colors" data-detail-id="TRX-007" type="button">
                    Detail
                  </button>
</td>
</tr>
<tr class="hover:bg-secondary/30 transition-colors" data-method="QRIS">
<td class="py-3.5 px-6 font-semibold text-primary">TRX-006</td>
<td class="py-3.5 px-4 text-text-muted text-[13px] whitespace-nowrap">26 Nov 2026, 10.10 WITA</td>
<td class="py-3.5 px-4 text-text-main">Risoles, Putu Ayu</td>
<td class="py-3.5 px-4 text-center">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[12px] font-semibold bg-secondary text-primary">QRIS</span>
</td>
<td class="py-3.5 px-4 text-right font-bold text-text-main tabular-nums">Rp25.000</td>
<td class="py-3.5 px-6 text-center">
<button class="px-3 py-1.5 rounded-lg border border-border bg-background hover:bg-primary hover:text-white hover:border-primary text-[12px] font-semibold text-text-main transition-colors" data-detail-id="TRX-006" type="button">
                    Detail
                  </button>
</td>
</tr>
<tr class="hover:bg-secondary/30 transition-colors" data-method="Tunai">
<td class="py-3.5 px-6 font-semibold text-primary">TRX-005</td>
<td class="py-3.5 px-4 text-text-muted text-[13px] whitespace-nowrap">26 Nov 2026, 09.05 WITA</td>
<td class="py-3.5 px-4 text-text-main">Gabin Fla, Pastel, Putu Ayu</td>
<td class="py-3.5 px-4 text-center">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[12px] font-semibold bg-primary/10 text-primary">Tunai</span>
</td>
<td class="py-3.5 px-4 text-right font-bold text-text-main tabular-nums">Rp16.000</td>
<td class="py-3.5 px-6 text-center">
<button class="px-3 py-1.5 rounded-lg border border-border bg-background hover:bg-primary hover:text-white hover:border-primary text-[12px] font-semibold text-text-main transition-colors" data-detail-id="TRX-005" type="button">
                    Detail
                  </button>
</td>
</tr>
<tr class="hover:bg-secondary/30 transition-colors" data-method="QRIS">
<td class="py-3.5 px-6 font-semibold text-primary">TRX-004</td>
<td class="py-3.5 px-4 text-text-muted text-[13px] whitespace-nowrap">26 Nov 2026, 08.39 WITA</td>
<td class="py-3.5 px-4 text-text-main">Putu Ayu</td>
<td class="py-3.5 px-4 text-center">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[12px] font-semibold bg-secondary text-primary">QRIS</span>
</td>
<td class="py-3.5 px-4 text-right font-bold text-text-main tabular-nums">Rp12.000</td>
<td class="py-3.5 px-6 text-center">
<button class="px-3 py-1.5 rounded-lg border border-border bg-background hover:bg-primary hover:text-white hover:border-primary text-[12px] font-semibold text-text-main transition-colors" data-detail-id="TRX-004" type="button">
                    Detail
                  </button>
</td>
</tr>
<tr class="hover:bg-secondary/30 transition-colors" data-method="Tunai">
<td class="py-3.5 px-6 font-semibold text-primary">TRX-003</td>
<td class="py-3.5 px-4 text-text-muted text-[13px] whitespace-nowrap">26 Nov 2026, 08.15 WITA</td>
<td class="py-3.5 px-4 text-text-main">Risoles, Nona Manis</td>
<td class="py-3.5 px-4 text-center">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[12px] font-semibold bg-primary/10 text-primary">Tunai</span>
</td>
<td class="py-3.5 px-4 text-right font-bold text-text-main tabular-nums">Rp22.000</td>
<td class="py-3.5 px-6 text-center">
<button class="px-3 py-1.5 rounded-lg border border-border bg-background hover:bg-primary hover:text-white hover:border-primary text-[12px] font-semibold text-text-main transition-colors" data-detail-id="TRX-003" type="button">
                    Detail
                  </button>
</td>
</tr>
<tr class="hover:bg-secondary/30 transition-colors" data-method="QRIS">
<td class="py-3.5 px-6 font-semibold text-primary">TRX-002</td>
<td class="py-3.5 px-4 text-text-muted text-[13px] whitespace-nowrap">26 Nov 2026, 07.46 WITA</td>
<td class="py-3.5 px-4 text-text-main">Pastel, Gabin Fla, Putu Ayu</td>
<td class="py-3.5 px-4 text-center">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[12px] font-semibold bg-secondary text-primary">QRIS</span>
</td>
<td class="py-3.5 px-4 text-right font-bold text-text-main tabular-nums">Rp17.500</td>
<td class="py-3.5 px-6 text-center">
<button class="px-3 py-1.5 rounded-lg border border-border bg-background hover:bg-primary hover:text-white hover:border-primary text-[12px] font-semibold text-text-main transition-colors" data-detail-id="TRX-002" type="button">
                    Detail
                  </button>
</td>
</tr>
<tr class="hover:bg-secondary/30 transition-colors" data-method="Tunai">
<td class="py-3.5 px-6 font-semibold text-primary">TRX-001</td>
<td class="py-3.5 px-4 text-text-muted text-[13px] whitespace-nowrap">26 Nov 2026, 07.20 WITA</td>
<td class="py-3.5 px-4 text-text-main">Putu Ayu, Nona Manis, Pastel</td>
<td class="py-3.5 px-4 text-center">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[12px] font-semibold bg-primary/10 text-primary">Tunai</span>
</td>
<td class="py-3.5 px-4 text-right font-bold text-text-main tabular-nums">Rp10.000</td>
<td class="py-3.5 px-6 text-center">
<button class="px-3 py-1.5 rounded-lg border border-border bg-background hover:bg-primary hover:text-white hover:border-primary text-[12px] font-semibold text-text-main transition-colors" data-detail-id="TRX-001" type="button">
                    Detail
                  </button>
</td>
</tr>
</tbody>
</table>
</div>
<div class="px-6 py-4 border-t border-border bg-background/60 flex flex-wrap items-center justify-between gap-4"><div class="flex flex-wrap items-center gap-4 text-[13px] text-text-muted"><span class="font-medium">Menampilkan <span class="font-bold text-text-main">1–10</span> dari <span class="font-bold text-text-main">38</span> transaksi</span><div class="flex items-center gap-2 pl-4 border-l border-border"><label for="rows-per-page-select" class="text-[12px] font-medium text-text-muted">Baris per halaman:</label><div class="relative inline-flex items-center"><select id="rows-per-page-select" class="appearance-none bg-surface border border-border rounded-lg pl-3 pr-7 py-1 text-[12px] font-semibold text-text-main focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary cursor-pointer"><option value="10" selected="">10</option><option value="15">15</option><option value="20">20</option><option value="50">50</option></select><span class="material-symbols-outlined text-[16px] text-text-muted pointer-events-none absolute right-1.5 top-1/2 -translate-y-1/2">expand_more</span></div></div></div><nav aria-label="Navigasi Halaman" class="flex items-center gap-1"><button aria-label="Halaman Sebelumnya" class="w-8 h-8 rounded-lg border border-border bg-surface text-text-muted hover:text-text-main hover:bg-secondary flex items-center justify-center transition-colors disabled:opacity-50 cursor-pointer" type="button"><span class="material-symbols-outlined text-[18px]">chevron_left</span></button><button aria-current="page" class="w-8 h-8 rounded-lg bg-primary text-white font-bold text-[13px] flex items-center justify-center shadow-sm cursor-pointer" type="button">1</button><button class="w-8 h-8 rounded-lg border border-border bg-surface hover:bg-secondary hover:text-text-main text-text-muted font-medium text-[13px] flex items-center justify-center transition-colors cursor-pointer" type="button">2</button><button class="w-8 h-8 rounded-lg border border-border bg-surface hover:bg-secondary hover:text-text-main text-text-muted font-medium text-[13px] flex items-center justify-center transition-colors cursor-pointer" type="button">3</button><button class="w-8 h-8 rounded-lg border border-border bg-surface hover:bg-secondary hover:text-text-main text-text-muted font-medium text-[13px] flex items-center justify-center transition-colors cursor-pointer" type="button">4</button><button aria-label="Halaman Selanjutnya" class="w-8 h-8 rounded-lg border border-border bg-surface text-text-muted hover:text-text-main hover:bg-secondary flex items-center justify-center transition-colors cursor-pointer" type="button"><span class="material-symbols-outlined text-[18px]">chevron_right</span></button></nav></div></section>
</main>
</div>
<!-- MODAL DETAIL TRANSAKSI -->
<div class="fixed inset-0 z-50 items-center justify-center bg-black/45 backdrop-blur-xs p-4 hidden" id="modal-backdrop">
<div class="w-full max-w-[520px] bg-surface rounded-2xl shadow-xl border border-border overflow-hidden">
<!-- Header Modal -->
<div class="px-6 py-5 border-b border-border flex items-start justify-between gap-4">
<div>
<div class="flex items-center gap-2.5">
<h3 class="text-[18px] font-bold text-text-main">Detail Transaksi</h3>
<span class="px-2.5 py-0.5 rounded-md text-[12px] font-bold bg-primary text-white" id="modal-trx-id">TRX-008</span>
</div>
<p class="text-[13px] text-text-muted mt-1" id="modal-trx-time">26 Nov 2026, 12.30 WITA</p>
</div>
<button aria-label="Tutup" class="w-8 h-8 rounded-lg flex items-center justify-center text-text-muted hover:text-text-main hover:bg-secondary transition-colors" data-close-transaction-detail type="button">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
</div>
<!-- Body Modal -->
<div class="p-6 space-y-5">
<!-- Metode Pembayaran -->
<div class="flex items-center justify-between px-4 py-3 rounded-xl bg-background border border-border">
<span class="text-[13px] font-medium text-text-muted">Metode Pembayaran</span>
<span class="text-[14px] font-bold text-text-main" id="modal-payment-method">QRIS</span>
</div>
<!-- Daftar Item Terjual -->
<div>
<p class="text-[12px] font-bold uppercase tracking-wider text-text-muted mb-2.5">Daftar Item Terjual</p>
<div class="divide-y divide-border border border-border rounded-xl bg-background/60 px-4" id="modal-items-list"><div class="py-3 flex items-center justify-between gap-4">
          <div>
            <p class="text-[14px] font-semibold text-text-main">Bolu Gulung Pandan</p>
            <p class="text-[12px] text-text-muted">1 pcs × Rp14.500</p>
          </div>
          <span class="text-[14px] font-bold text-text-main tabular-nums">Rp14.500</span>
        </div><div class="py-3 flex items-center justify-between gap-4">
          <div>
            <p class="text-[14px] font-semibold text-text-main">Pastel Goreng Renyah</p>
            <p class="text-[12px] text-text-muted">2 pcs × Rp3.500</p>
          </div>
          <span class="text-[14px] font-bold text-text-main tabular-nums">Rp7.000</span>
        </div></div>
</div>
<!-- Total Pembayaran -->
<div class="flex items-center justify-between pt-2 border-t border-border">
<span class="text-[15px] font-bold text-text-main">Total Pembayaran</span>
<span class="text-[22px] font-extrabold text-primary tabular-nums" id="modal-total">Rp21.500</span>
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
<script src="../assets/js/pages/owner-laporan.js"></script>




</body></html>