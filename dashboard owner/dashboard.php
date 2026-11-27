<?php
require __DIR__ . '/../app/bootstrap.php';
requireRole('owner');
?>
<!DOCTYPE html><html lang="id"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Dashboard Pemilik V2.0 - Toko Berkat Ikhtiar</title>
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              primary: '#184C3A',
              hover: '#12392C',
              light: '#EAF3EF',
              border: '#E4E5DF',
              bg: '#FCFBF7',
              surface: '#FFFFFF',
              secondary: '#F4F0E8',
              text: '#25302B',
              muted: '#607267',
              amber: '#C47A35',
              'amber-light': '#FDF4EB',
              sage: '#2E7D5B',
              'sage-light': '#EBF6F1',
              slate: '#5A7165',
              'slate-light': '#EDF2F0'
            }
          },
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
          }
        }
      }
    }
  </script>

<link rel="stylesheet" href="../assets/css/pages/owner-dashboard.css">
<link rel="stylesheet" href="../assets/css/components/owner-sidebar.css">
<script src="../assets/js/components/owner-sidebar.js" defer></script>

</head>
<body class="bg-brand-bg text-brand-text font-sans antialiased h-screen overflow-hidden flex">
<!-- COLLAPSIBLE LEFT SIDEBAR (Default Expanded: 240px, Collapsed: 72px) -->

<?php
$activePage = 'dashboard';
require __DIR__ . '/partials/sidebar.php';
?>

<!-- MAIN WRAPPER: HEADER + DASHBOARD CONTENT -->
<div class="flex-1 flex flex-col h-full min-w-0 overflow-hidden">
<!-- COMPACT TOP HEADER (Height: 62px) -->
<header class="h-[62px] px-6 bg-brand-surface border-b border-brand-border flex items-center justify-between shrink-0">
<div>
<h1 class="text-[18px] font-bold text-brand-text tracking-tight leading-tight">Dashboard Pemilik</h1>
<p class="text-[12px] text-brand-muted">Ringkasan penjualan dan pengelolaan pesanan</p>
</div>
<div class="flex items-center gap-3">

<div class="h-5 w-[1px] bg-brand-border"></div>
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-lg bg-brand-light flex items-center justify-center text-brand-primary font-medium text-[13px]">
<span class="material-symbols-outlined text-[18px]">admin_panel_settings</span>
</div>
<span class="text-[13px] font-semibold text-brand-text hidden sm:inline">Pemilik</span>
</div>
</div>
</header>
<!-- SCROLLABLE DASHBOARD VIEWPORT -->
<main class="flex-1 overflow-y-auto p-6 space-y-5">
<!-- 1. EMPAT SUMMARY CARDS SEJAJAR (1 BARIS) -->
<section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
<!-- Kartu 1: Penjualan Tercatat -->
<div class="bg-brand-surface p-4 rounded-xl border border-brand-border flex flex-col justify-between h-[106px] hover:border-brand-primary/30 transition-all shadow-sm">
<div class="flex items-start justify-between">
<span class="text-[12px] font-semibold text-brand-muted uppercase tracking-wider">Penjualan Tercatat</span>
<div class="w-8 h-8 rounded-lg bg-brand-light text-brand-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[18px]">payments</span>
</div>
</div>
<div>
<div class="text-[24px] font-bold text-brand-text tracking-tight leading-none mb-1">Rp142.000</div>
<p class="text-[11px] text-brand-muted flex items-center gap-1">
<span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Transaksi hari ini
            </p>
</div>
</div>
<!-- Kartu 2: Transaksi Hari Ini -->
<div class="bg-brand-surface p-4 rounded-xl border border-brand-border flex flex-col justify-between h-[106px] hover:border-brand-primary/30 transition-all shadow-sm">
<div class="flex items-start justify-between">
<span class="text-[12px] font-semibold text-brand-muted uppercase tracking-wider">Transaksi Hari Ini</span>
<div class="w-8 h-8 rounded-lg bg-brand-light text-brand-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[18px]">receipt_long</span>
</div>
</div>
<div>
<div class="text-[24px] font-bold text-brand-text tracking-tight leading-none mb-1">
              8 <span class="text-[13px] font-medium text-brand-muted">transaksi</span>
</div>
<p class="text-[11px] text-brand-muted flex items-center gap-1">
<span class="w-1.5 h-1.5 rounded-full bg-brand-muted"></span> Tercatat di kasir
            </p>
</div>
</div>
<!-- Kartu 3: Menunggu Konfirmasi -->
<div class="bg-brand-surface p-4 rounded-xl border border-brand-border flex flex-col justify-between h-[106px] hover:border-brand-amber/40 transition-all shadow-sm">
<div class="flex items-start justify-between">
<span class="text-[12px] font-semibold text-brand-muted uppercase tracking-wider">Menunggu Konfirmasi</span>
<div class="w-8 h-8 rounded-lg bg-brand-amber-light text-brand-amber flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[18px]">pending_actions</span>
</div>
</div>
<div>
<div class="text-[24px] font-bold text-brand-amber tracking-tight leading-none mb-1">
              3 <span class="text-[13px] font-medium text-brand-muted">pesanan</span>
</div>
<p class="text-[11px] text-brand-amber font-medium flex items-center gap-1">
<span class="w-1.5 h-1.5 rounded-full bg-brand-amber"></span> Perlu ditinjau
            </p>
</div>
</div>
<!-- Kartu 4: Pesanan Diproses -->
<div class="bg-brand-surface p-4 rounded-xl border border-brand-border flex flex-col justify-between h-[106px] hover:border-brand-primary/30 transition-all shadow-sm">
<div class="flex items-start justify-between">
<span class="text-[12px] font-semibold text-brand-muted uppercase tracking-wider">Pesanan Diproses</span>
<div class="w-8 h-8 rounded-lg bg-brand-light text-brand-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[18px]">bakery_dining</span>
</div>
</div>
<div>
<div class="text-[24px] font-bold text-brand-text tracking-tight leading-none mb-1">
              4 <span class="text-[13px] font-medium text-brand-muted">pesanan</span>
</div>
<p class="text-[11px] text-brand-muted flex items-center gap-1">
<span class="w-1.5 h-1.5 rounded-full bg-brand-primary"></span> Persiapan dapur
            </p>
</div>
</div>
</section>
<!-- 2. DUA INTERACTIVE CHARTS BERDAMPINGAN -->
<section class="w-full">
  <div class="bg-brand-surface rounded-xl border border-brand-border p-6 shadow-sm flex flex-col gap-6">
    <!-- Header Kartu -->
    <div class="flex items-center justify-between pb-4 border-b border-brand-border/60">
      <div>
        <h2 class="text-[18px] font-bold text-brand-text tracking-tight">Status Pesanan</h2>
        <p class="text-[13px] text-brand-muted mt-0.5">Distribusi keseluruhan pesanan di toko</p>
      </div>
      <span class="text-[13px] px-3 py-1 rounded-full bg-brand-light text-brand-primary font-bold border border-brand-primary/15">10 Total</span>
    </div>

    <!-- Layout Horizontal 3 Kolom -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center py-2">
      <!-- KIRI: Donut Chart Besar (lg:col-span-4) -->
      <div class="lg:col-span-4 flex items-center justify-center">
        <div class="relative w-56 h-56 flex items-center justify-center shrink-0">
          <svg class="w-full h-full -rotate-90" viewBox="0 0 100 100">
            <!-- Background Track -->
            <circle cx="50" cy="50" fill="none" r="38" stroke="#F4F0E8" stroke-width="12"></circle>
            <!-- Segmen 1: Menunggu Konfirmasi (30% -> dash: 71.63, offset: 0) #D97706 -->
            <circle cx="50" cy="50" fill="none" r="38" stroke="#D97706" stroke-dasharray="71.63 238.76" stroke-dashoffset="0" stroke-width="12" class="transition-all duration-300 hover:opacity-90"></circle>
            <!-- Segmen 2: Diproses (40% -> dash: 95.50, offset: -71.63) #237B55 -->
            <circle cx="50" cy="50" fill="none" r="38" stroke="#237B55" stroke-dasharray="95.50 238.76" stroke-dashoffset="-71.63" stroke-width="12" class="transition-all duration-300 hover:opacity-90"></circle>
            <!-- Segmen 3: Selesai (20% -> dash: 47.75, offset: -167.13) #38A169 -->
            <circle cx="50" cy="50" fill="none" r="38" stroke="#38A169" stroke-dasharray="47.75 238.76" stroke-dashoffset="-167.13" stroke-width="12" class="transition-all duration-300 hover:opacity-90"></circle>
            <!-- Segmen 4: Diambil (10% -> dash: 23.88, offset: -214.88) #0B3D2B -->
            <circle cx="50" cy="50" fill="none" r="38" stroke="#0B3D2B" stroke-dasharray="23.88 238.76" stroke-dashoffset="-214.88" stroke-width="12" class="transition-all duration-300 hover:opacity-90"></circle>
          </svg>
          <!-- Donut Center Information -->
          <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none text-center">
            <span class="text-[36px] font-bold text-brand-text leading-none tracking-tight">10</span>
            <span class="text-[12px] text-brand-muted font-medium mt-1">Total Pesanan</span>
          </div>
        </div>
      </div>

      <!-- TENGAH: Legenda Status Rapi (lg:col-span-5) -->
      <div class="lg:col-span-5 flex flex-col gap-3.5 justify-center pr-2">
        <!-- Status 1: Menunggu -->
        <div class="p-3 rounded-xl bg-brand-bg border border-brand-border/60 flex items-center justify-between shadow-xs">
          <div class="flex items-center gap-3">
            <span class="w-3.5 h-3.5 rounded-full shrink-0 bg-[#D97706]"></span>
            <div>
              <p class="text-[13px] font-semibold text-brand-text leading-tight">Menunggu</p>
              <span class="text-[11px] text-brand-muted">Perlu ditinjau pemilik</span>
            </div>
          </div>
          <div class="flex items-center gap-2">
            <span class="text-[14px] font-bold text-brand-text">3</span>
            <span class="px-2 py-0.5 rounded text-[11px] font-semibold text-amber-700 bg-amber-50 border border-amber-200/60">30%</span>
          </div>
        </div>

        <!-- Status 2: Diproses -->
        <div class="p-3 rounded-xl bg-brand-bg border border-brand-border/60 flex items-center justify-between shadow-xs">
          <div class="flex items-center gap-3">
            <span class="w-3.5 h-3.5 rounded-full shrink-0 bg-[#237B55]"></span>
            <div>
              <p class="text-[13px] font-semibold text-brand-text leading-tight">Diproses</p>
              <span class="text-[11px] text-brand-muted">Sedang dalam dapur</span>
            </div>
          </div>
          <div class="flex items-center gap-2">
            <span class="text-[14px] font-bold text-brand-text">4</span>
            <span class="px-2 py-0.5 rounded text-[11px] font-semibold text-emerald-800 bg-emerald-50 border border-emerald-200/60">40%</span>
          </div>
        </div>

        <!-- Status 3: Selesai -->
        <div class="p-3 rounded-xl bg-brand-bg border border-brand-border/60 flex items-center justify-between shadow-xs">
          <div class="flex items-center gap-3">
            <span class="w-3.5 h-3.5 rounded-full shrink-0 bg-[#38A169]"></span>
            <div>
              <p class="text-[13px] font-semibold text-brand-text leading-tight">Selesai</p>
              <span class="text-[11px] text-brand-muted">Siap untuk diambil</span>
            </div>
          </div>
          <div class="flex items-center gap-2">
            <span class="text-[14px] font-bold text-brand-text">2</span>
            <span class="px-2 py-0.5 rounded text-[11px] font-semibold text-green-700 bg-green-50 border border-green-200/60">20%</span>
          </div>
        </div>

        <!-- Status 4: Diambil -->
        <div class="p-3 rounded-xl bg-brand-bg border border-brand-border/60 flex items-center justify-between shadow-xs">
          <div class="flex items-center gap-3">
            <span class="w-3.5 h-3.5 rounded-full shrink-0 bg-[#0B3D2B]"></span>
            <div>
              <p class="text-[13px] font-semibold text-brand-text leading-tight">Diambil</p>
              <span class="text-[11px] text-brand-muted">Sudah serah terima</span>
            </div>
          </div>
          <div class="flex items-center gap-2">
            <span class="text-[14px] font-bold text-brand-text">1</span>
            <span class="px-2 py-0.5 rounded text-[11px] font-semibold text-teal-900 bg-teal-50 border border-teal-200/60">10%</span>
          </div>
        </div>
      </div>

      <!-- KANAN: Callout Prioritas & Aksi (lg:col-span-3) -->
      <div class="lg:col-span-3 flex flex-col justify-between h-full lg:border-l lg:border-brand-border/60 lg:pl-8 py-2">
        <div class="space-y-3">
          <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 border border-amber-200/80 text-[#D97706] text-[12px] font-semibold">
            <span class="material-symbols-outlined text-[16px]">priority_high</span>
            Prioritas Tindakan
          </div>
          <div>
            <h3 class="text-[16px] font-bold text-brand-text leading-snug">Prioritas: 3 pesanan menunggu</h3>
            <p class="text-[12px] text-brand-muted mt-1.5 leading-relaxed">Terdapat pesanan masuk yang memerlukan konfirmasi segera agar jadwal produksi dapur dapat berjalan tepat waktu.</p>
          </div>
        </div>

        <div class="pt-6">
          <a href="kelola_pesanan.php" class="inline-flex items-center justify-center gap-2 w-full px-5 py-3 rounded-[12px] bg-[#184C3A] hover:bg-[#12392C] text-white font-semibold text-[13px] shadow-sm transition-all duration-150">
            <span>Kelola Pesanan</span>
            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
          </a>
          <p class="text-[11px] text-brand-muted text-center mt-2.5 flex items-center justify-center gap-1">
            <span class="material-symbols-outlined text-[14px] text-emerald-600">verified</span>
            Sinkronisasi data otomatis
          </p>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- 3. BAGIAN BAWAH: JADWAL PENGAMBILAN TERDEKAT & PERLU KONFIRMASI -->

</main>
</div>
<!-- SIMPLE DETAIL MODAL (Interactive for "Lihat" button) -->
<div class="fixed inset-0 bg-black/40 backdrop-blur-xs z-50 flex items-center justify-center p-4 hidden" id="simple-modal">
<div class="bg-brand-surface w-full max-w-sm rounded-xl border border-brand-border p-5 shadow-xl animate-in fade-in zoom-in-95 duration-150">
<div class="flex items-center justify-between pb-3 border-b border-brand-border">
<div>
<span class="text-[10px] font-bold text-brand-muted uppercase">Detail Pesanan</span>
<h3 class="text-[16px] font-bold text-brand-primary leading-tight" id="modal-id">PSN-001</h3>
</div>
<button class="w-7 h-7 rounded-lg hover:bg-brand-secondary text-brand-muted flex items-center justify-center" data-close-dashboard-detail>
<span class="material-symbols-outlined text-[18px]">close</span>
</button>
</div>
<div class="py-4 space-y-2 text-[12px]">
<div class="flex justify-between py-1 border-b border-brand-border/40">
<span class="text-brand-muted">Produk:</span>
<span class="font-semibold text-brand-text" id="modal-product">Putu Ayu (30 pcs)</span>
</div>
<div class="flex justify-between py-1 border-b border-brand-border/40">
<span class="text-brand-muted">Jadwal:</span>
<span class="font-semibold text-brand-text" id="modal-schedule">27 Nov 2026, 09.00 WITA</span>
</div>
<div class="flex justify-between py-1">
<span class="text-brand-muted">Status:</span>
<span class="font-bold text-brand-amber" id="modal-status">Diproses</span>
</div>
</div>
<div class="flex justify-end gap-2 pt-2">
<button class="px-3.5 py-1.5 rounded-lg bg-brand-secondary text-brand-text text-[12px] font-semibold hover:bg-brand-border transition-colors" data-close-dashboard-detail>
          Tutup
        </button>
</div>
</div>
</div>
<!-- JAVASCRIPT LOGIC -->
<script src="../assets/js/pages/owner-dashboard.js"></script>




</body></html>