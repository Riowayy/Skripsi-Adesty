<?php
require __DIR__ . '/../app/bootstrap.php';
requireRole('owner');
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
<script src="../assets/js/components/owner-sidebar.js" defer></script>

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
<button class="status-pill active rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 flex items-center gap-2 bg-[#184C3A] text-white shadow-sm shadow-[#184C3A]/20 px-5 py-2.5" data-order-status="all" type="button">
<span>Semua Pesanan</span>
<span class="px-2 py-0.5 rounded-full text-xs bg-white/20 text-white font-bold">10</span>
</button>
<!-- Menunggu Konfirmasi -->
<button class="status-pill rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 flex items-center gap-2 bg-white text-[#C47A35] border border-[#E4E5DF] hover:border-[#C47A35]/40 hover:bg-[#FEF7EE] px-5 py-2.5" data-order-status="Menunggu Konfirmasi" type="button">
<span class="w-2 h-2 rounded-full bg-[#C47A35]"></span>
<span>Menunggu Konfirmasi</span>
<span class="px-2 py-0.5 rounded-full text-xs bg-[#FEF7EE] text-[#C47A35] font-bold border border-[#F5E2C8]">3</span>
</button>
<!-- Diproses -->
<button class="status-pill rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 flex items-center gap-2 bg-white text-[#184C3A] border border-[#E4E5DF] hover:border-[#184C3A]/40 hover:bg-[#EBF5F0] px-5 py-2.5" data-order-status="Diproses" type="button">
<span class="w-2 h-2 rounded-full bg-[#184C3A]"></span>
<span>Diproses</span>
<span class="px-2 py-0.5 rounded-full text-xs bg-[#EBF5F0] text-[#184C3A] font-bold border border-[#CDE5D9]">4</span>
</button>
<!-- Selesai -->
<button class="status-pill rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 flex items-center gap-2 bg-white text-[#2B6E4F] border border-[#E4E5DF] hover:border-[#2B6E4F]/40 hover:bg-[#E8F5EE] px-5 py-2.5" data-order-status="Selesai" type="button">
<span class="w-2 h-2 rounded-full bg-[#2B6E4F]"></span>
<span>Selesai</span>
<span class="px-2 py-0.5 rounded-full text-xs bg-[#E8F5EE] text-[#2B6E4F] font-bold border border-[#C6E6D5]">2</span>
</button>
<!-- Diambil -->
<button class="status-pill rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 flex items-center gap-2 bg-white text-[#4B5563] border border-[#E4E5DF] hover:border-gray-400 hover:bg-gray-50 px-5 py-2.5" data-order-status="Diambil" type="button">
<span class="w-2 h-2 rounded-full bg-gray-400"></span>
<span>Diambil</span>
<span class="px-2 py-0.5 rounded-full text-xs bg-gray-100 text-[#4B5563] font-bold border border-gray-200">1</span>
</button>
</section>
<!-- TOOLBAR PENCARIAN & FILTER (Clean, Modern, Single Chevron) -->
<section class="bg-white p-3.5 sm:p-4 rounded-2xl border border-[#E4E5DF] shadow-[0_2px_8px_rgba(0,0,0,0.02)] flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
<!-- Search Input with minimal icon -->
<div class="relative flex-1">
<div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
<span class="material-symbols-outlined text-[20px]">search</span>
</div>
<input class="w-full pl-10 pr-4 py-2.5 bg-[#FCFBF7] border border-[#E4E5DF] rounded-xl text-sm text-[#25302B] placeholder:text-gray-400 focus:outline-none focus:border-[#184C3A] focus:ring-1 focus:ring-[#184C3A] transition-all" id="searchInput" placeholder="Cari nomor pesanan atau nama pemesan..." type="text">
</div>
<!-- Filter Dropdowns -->
<div class="flex flex-wrap sm:flex-nowrap items-center gap-3">
<!-- Dropdown Status (Single Elegant Chevron) -->
<div class="relative min-w-[170px] w-full sm:w-auto">
<select class="w-full appearance-none bg-[#FCFBF7] border border-[#E4E5DF] text-[#25302B] text-sm font-medium py-2.5 pl-3.5 pr-9 rounded-xl focus:outline-none focus:border-[#184C3A] focus:ring-1 focus:ring-[#184C3A] cursor-pointer" id="statusFilter">
<option value="all">Semua Status</option>
<option value="Menunggu Konfirmasi">Menunggu Konfirmasi</option>
<option value="Diproses">Diproses</option>
<option value="Selesai">Selesai</option>
<option value="Diambil">Diambil</option>
</select>
<span class="material-symbols-outlined pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[18px] text-gray-500">
              expand_more
            </span>
</div>
<!-- Dropdown Urutan -->
<div class="relative min-w-[185px] w-full sm:w-auto">
<select class="w-full appearance-none bg-[#FCFBF7] border border-[#E4E5DF] text-[#25302B] text-sm font-medium py-2.5 pl-3.5 pr-9 rounded-xl focus:outline-none focus:border-[#184C3A] focus:ring-1 focus:ring-[#184C3A] cursor-pointer" id="sortFilter">
<option value="asc">Jadwal Terdekat</option>
<option value="desc">Jadwal Terjauh</option>
</select>
<span class="material-symbols-outlined pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[18px] text-gray-500">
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
<th class="py-3.5 px-4">Jadwal Pengambilan</th>
<th class="py-3.5 px-4">Status</th>
<th class="py-3.5 px-6 text-right">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-[#E4E5DF] text-sm text-[#25302B]" id="tableBody">
<!-- Row 1: PSN-001 (Bapak Hendra) -->
<tr class="order-row transition-colors hover:bg-[#F9F8F5]" data-customer="Bapak Hendra" data-id="PSN-001" data-phone="0813-8822-1920" data-status="Diproses">
<td class="py-4 px-6 font-bold text-[#184C3A] tracking-tight">
                  PSN-001
                </td>
<td class="py-4 px-4">
<div class="flex flex-col">
<span class="font-semibold text-[#25302B]">Bapak Hendra</span>
<span class="text-xs text-[#6B7280]">0813-8822-1920</span>
</div>
</td>
<td class="py-4 px-4">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-[#184C3A]">bakery_dining</span>
<span class="font-medium text-[#25302B]">Putu Ayu <span class="text-[#6B7280]">—</span> <strong class="text-[#184C3A]">30 pcs</strong></span>
</div>
</td>
<td class="py-4 px-4">
<div class="flex items-baseline gap-1">
<span class="font-semibold text-[#25302B]">27 Nov 2026,</span>
<span class="text-xs text-[#6B7280] font-medium">09.00 WITA</span>
</div>
</td>
<td class="py-4 px-4">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-[#EBF5F0] text-[#184C3A] border border-[#CDE5D9]">
<span class="w-1.5 h-1.5 rounded-full bg-[#184C3A]"></span>
                    Diproses
                  </span>
</td>
<td class="py-4 px-6 text-right">
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#E4E5DF] bg-white text-[#184C3A] hover:bg-[#184C3A] hover:text-white hover:border-[#184C3A] text-xs font-semibold shadow-2xs transition-all duration-150" data-detail-id="PSN-001" type="button">
<span>Detail</span>
<span class="material-symbols-outlined text-[15px]">visibility</span>
</button>
</td>
</tr>
<!-- Row 2: PSN-002 (Ibu Ratna) -->
<tr class="order-row transition-colors hover:bg-[#F9F8F5]" data-customer="Ibu Ratna" data-id="PSN-002" data-phone="0812-4455-8812" data-status="Selesai">
<td class="py-4 px-6 font-bold text-[#184C3A] tracking-tight">
                  PSN-002
                </td>
<td class="py-4 px-4">
<div class="flex flex-col">
<span class="font-semibold text-[#25302B]">Ibu Ratna</span>
<span class="text-xs text-[#6B7280]">0812-4455-8812</span>
</div>
</td>
<td class="py-4 px-4">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-[#2B6E4F]">fastfood</span>
<span class="font-medium text-[#25302B]">Risoles Ragout <span class="text-[#6B7280]">—</span> <strong class="text-[#2B6E4F]">40 pcs</strong></span>
</div>
</td>
<td class="py-4 px-4">
<div class="flex items-baseline gap-1">
<span class="font-semibold text-[#25302B]">27 Nov 2026,</span>
<span class="text-xs text-[#6B7280] font-medium">11.00 WITA</span>
</div>
</td>
<td class="py-4 px-4">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-[#E8F5EE] text-[#2B6E4F] border border-[#C6E6D5]">
<span class="w-1.5 h-1.5 rounded-full bg-[#2B6E4F]"></span>
                    Selesai
                  </span>
</td>
<td class="py-4 px-6 text-right">
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#E4E5DF] bg-white text-[#184C3A] hover:bg-[#184C3A] hover:text-white hover:border-[#184C3A] text-xs font-semibold shadow-2xs transition-all duration-150" data-detail-id="PSN-002" type="button">
<span>Detail</span>
<span class="material-symbols-outlined text-[15px]">visibility</span>
</button>
</td>
</tr>
<!-- Row 3: PSN-003 (Bapak Dimas) -->
<tr class="order-row transition-colors hover:bg-[#F9F8F5]" data-customer="Bapak Dimas" data-id="PSN-003" data-phone="0852-7711-2349" data-status="Diproses">
<td class="py-4 px-6 font-bold text-[#184C3A] tracking-tight">
                  PSN-003
                </td>
<td class="py-4 px-4">
<div class="flex flex-col">
<span class="font-semibold text-[#25302B]">Bapak Dimas</span>
<span class="text-xs text-[#6B7280]">0852-7711-2349</span>
</div>
</td>
<td class="py-4 px-4">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-[#184C3A]">bakery_dining</span>
<span class="font-medium text-[#25302B]">Pastel Sayur Telur <span class="text-[#6B7280]">—</span> <strong class="text-[#184C3A]">25 pcs</strong></span>
</div>
</td>
<td class="py-4 px-4">
<div class="flex items-baseline gap-1">
<span class="font-semibold text-[#25302B]">28 Nov 2026,</span>
<span class="text-xs text-[#6B7280] font-medium">08.00 WITA</span>
</div>
</td>
<td class="py-4 px-4">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-[#EBF5F0] text-[#184C3A] border border-[#CDE5D9]">
<span class="w-1.5 h-1.5 rounded-full bg-[#184C3A]"></span>
                    Diproses
                  </span>
</td>
<td class="py-4 px-6 text-right">
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#E4E5DF] bg-white text-[#184C3A] hover:bg-[#184C3A] hover:text-white hover:border-[#184C3A] text-xs font-semibold shadow-2xs transition-all duration-150" data-detail-id="PSN-003" type="button">
<span>Detail</span>
<span class="material-symbols-outlined text-[15px]">visibility</span>
</button>
</td>
</tr>
<!-- Row 4: PSN-004 (Ibu Maya) -->
<tr class="order-row transition-colors hover:bg-[#F9F8F5] bg-[#FEFDF9]" data-customer="Ibu Maya" data-id="PSN-004" data-phone="0819-3321-9080" data-status="Menunggu Konfirmasi">
<td class="py-4 px-6 font-bold text-[#184C3A] tracking-tight">
                  PSN-004
                </td>
<td class="py-4 px-4">
<div class="flex flex-col">
<span class="font-semibold text-[#25302B]">Ibu Maya</span>
<span class="text-xs text-[#6B7280]">0819-3321-9080</span>
</div>
</td>
<td class="py-4 px-4">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-[#C47A35]">cake</span>
<span class="font-medium text-[#25302B]">Bolu Gulung <span class="text-[#6B7280]">—</span> <strong class="text-[#C47A35]">2 loyang</strong></span>
</div>
</td>
<td class="py-4 px-4">
<div class="flex items-baseline gap-1.5">
<span class="font-semibold text-[#25302B]">28 Nov 2026, 10.00 WITA</span>
<span class="text-[11px] font-bold text-[#C47A35] bg-[#FEF7EE] px-1.5 py-0.5 rounded border border-[#F5E2C8] uppercase tracking-wider">(Diajukan)</span>
</div>
</td>
<td class="py-4 px-4">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-[#FEF7EE] text-[#C47A35] border border-[#F5E2C8]">
<span class="w-1.5 h-1.5 rounded-full bg-[#C47A35]"></span>
                    Menunggu Konfirmasi
                  </span>
</td>
<td class="py-4 px-6 text-right">
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#E4E5DF] bg-white text-[#184C3A] hover:bg-[#184C3A] hover:text-white hover:border-[#184C3A] text-xs font-semibold shadow-2xs transition-all duration-150" data-detail-id="PSN-004" type="button">
<span>Detail</span>
<span class="material-symbols-outlined text-[15px]">visibility</span>
</button>
</td>
</tr>
<!-- Row 5: PSN-005 (Ibu Sarah) -->
<tr class="order-row transition-colors hover:bg-[#F9F8F5] bg-[#FEFDF9]" data-customer="Ibu Sarah" data-id="PSN-005" data-phone="0821-6677-1288" data-status="Menunggu Konfirmasi">
<td class="py-4 px-6 font-bold text-[#184C3A] tracking-tight">
                  PSN-005
                </td>
<td class="py-4 px-4">
<div class="flex flex-col">
<span class="font-semibold text-[#25302B]">Ibu Sarah</span>
<span class="text-xs text-[#6B7280]">0821-6677-1288</span>
</div>
</td>
<td class="py-4 px-4">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-[#C47A35]">bakery_dining</span>
<span class="font-medium text-[#25302B]">Kue Sus Vla <span class="text-[#6B7280]">—</span> <strong class="text-[#C47A35]">50 pcs</strong></span>
</div>
</td>
<td class="py-4 px-4">
<div class="flex items-baseline gap-1.5">
<span class="font-semibold text-[#25302B]">29 Nov 2026, 10.00 WITA</span>
<span class="text-[11px] font-bold text-[#C47A35] bg-[#FEF7EE] px-1.5 py-0.5 rounded border border-[#F5E2C8] uppercase tracking-wider">(Diajukan)</span>
</div>
</td>
<td class="py-4 px-4">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-[#FEF7EE] text-[#C47A35] border border-[#F5E2C8]">
<span class="w-1.5 h-1.5 rounded-full bg-[#C47A35]"></span>
                    Menunggu Konfirmasi
                  </span>
</td>
<td class="py-4 px-6 text-right">
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#E4E5DF] bg-white text-[#184C3A] hover:bg-[#184C3A] hover:text-white hover:border-[#184C3A] text-xs font-semibold shadow-2xs transition-all duration-150" data-detail-id="PSN-005" type="button">
<span>Detail</span>
<span class="material-symbols-outlined text-[15px]">visibility</span>
</button>
</td>
</tr>
<!-- Row 6: PSN-006 (Bapak Farhan) -->
<tr class="order-row transition-colors hover:bg-[#F9F8F5] bg-[#FEFDF9]" data-customer="Bapak Farhan" data-id="PSN-006" data-phone="0813-9090-4411" data-status="Menunggu Konfirmasi">
<td class="py-4 px-6 font-bold text-[#184C3A] tracking-tight">
                  PSN-006
                </td>
<td class="py-4 px-4">
<div class="flex flex-col">
<span class="font-semibold text-[#25302B]">Bapak Farhan</span>
<span class="text-xs text-[#6B7280]">0813-9090-4411</span>
</div>
</td>
<td class="py-4 px-4">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-[#C47A35]">cake</span>
<span class="font-medium text-[#25302B]">Bolu Gulung <span class="text-[#6B7280]">—</span> <strong class="text-[#C47A35]">1 loyang</strong></span>
</div>
</td>
<td class="py-4 px-4">
<div class="flex items-baseline gap-1.5">
<span class="font-semibold text-[#25302B]">29 Nov 2026, 11.00 WITA</span>
<span class="text-[11px] font-bold text-[#C47A35] bg-[#FEF7EE] px-1.5 py-0.5 rounded border border-[#F5E2C8] uppercase tracking-wider">(Diajukan)</span>
</div>
</td>
<td class="py-4 px-4">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-[#FEF7EE] text-[#C47A35] border border-[#F5E2C8]">
<span class="w-1.5 h-1.5 rounded-full bg-[#C47A35]"></span>
                    Menunggu Konfirmasi
                  </span>
</td>
<td class="py-4 px-6 text-right">
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#E4E5DF] bg-white text-[#184C3A] hover:bg-[#184C3A] hover:text-white hover:border-[#184C3A] text-xs font-semibold shadow-2xs transition-all duration-150" data-detail-id="PSN-006" type="button">
<span>Detail</span>
<span class="material-symbols-outlined text-[15px]">visibility</span>
</button>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Table Footer Info -->
<div class="px-6 py-3.5 bg-[#FAF9F5] border-t border-[#E4E5DF] flex flex-col sm:flex-row items-center justify-between text-xs text-[#6B7280] gap-2">
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px] text-[#184C3A]">info</span>
<span>Menampilkan 6 pesanan aktif dari total 10 antrean • Jadwal acuan zona WITA (GMT+8)</span>
</div>
<span class="font-medium text-[#184C3A]">Pembaruan otomatis tiap 2 menit</span>
</div>
</section>
</main>
</div>
<!-- ======================================================== -->
<!-- MODAL DETAIL PESANAN (Terbuka Secara Default: PSN-001)  -->
<!-- ======================================================== -->
<div class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 bg-[#0F3327]/60 backdrop-blur-sm transition-opacity duration-200 hidden opacity-0 pointer-events-none" id="orderModal">
<div class="bg-white w-full max-w-[680px] rounded-2xl shadow-2xl border border-[#E4E5DF] overflow-hidden flex flex-col max-h-[92vh] transform transition-all duration-200" id="modalContainer">
<!-- MODAL HEADER -->
<div class="px-6 py-4.5 bg-[#FAF9F5] border-b border-[#E4E5DF] flex items-center justify-between">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-xl bg-[#184C3A] text-white flex items-center justify-center shadow-sm">
<span class="material-symbols-outlined text-[20px]">receipt_long</span>
</div>
<div>
<div class="flex items-center gap-2">
<span class="font-bold text-sm bg-white px-2 py-0.5 rounded border border-[#E4E5DF] text-[#184C3A]" id="modalOrderId">PSN-001</span>
<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#EBF5F0] text-[#184C3A] border border-[#CDE5D9]" id="modalStatusBadge"><span class="w-1.5 h-1.5 rounded-full bg-[#184C3A]"></span> Diproses</span>
</div>
<h2 class="text-base font-bold text-[#184C3A] mt-0.5">Detail Pesanan</h2>
<p class="text-xs text-[#6B7280]" id="modalSubtitle">Dibuat pada 25 Nov 2026 • Metode: Ambil di Toko</p>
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
<span class="font-bold text-sm text-[#25302B]" id="modalCustomerName">Bapak Hendra</span>
</div>
<div>
<span class="text-xs text-[#6B7280] block">Kontak WhatsApp</span>
<a class="inline-flex items-center gap-1.5 font-semibold text-[#184C3A] hover:underline text-sm" href="#">
<span class="material-symbols-outlined text-[16px] text-[#184C3A]">call</span>
<span id="modalCustomerPhone">0813-8822-1920</span>
</a>
</div>
</div>
<!-- Alamat Lengkap & Tombol Gmaps -->
<div class="pt-2 border-t border-[#E4E5DF]/60">
<span class="text-xs text-[#6B7280] block mb-1">Alamat Pelanggan</span>
<p class="text-xs text-[#25302B] leading-relaxed" id="modalCustomerAddress">Jl. Ahmad Yani No. 25, Kelurahan Batu Piring, Kecamatan Paringin Selatan, Kabupaten Balangan, Kalimantan Selatan</p>
<div class="mt-2.5">
<a class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#E4E5DF] bg-white hover:bg-[#F4F0E8] text-[#184C3A] text-xs font-semibold shadow-2xs transition-colors" href="https://maps.google.com" target="_blank">
<span class="material-symbols-outlined text-[16px] text-[#C47A35]">pin_drop</span>
<span>Lihat di Gmaps</span>
</a>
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
<span class="text-[11px] text-[#6B7280]">Item Siap Produksi</span>
</div>
<!-- Item List mini -->
<div class="space-y-2.5 pt-1">
<div class="flex items-center justify-between p-2.5 rounded-xl bg-[#FAF9F5] border border-[#E4E5DF]">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-lg bg-[#EBF5F0] border border-[#CDE5D9] flex items-center justify-center text-[#184C3A] shrink-0 font-bold">
<span class="material-symbols-outlined text-[20px]">bakery_dining</span>
</div>
<div>
<h4 class="font-bold text-sm text-[#25302B]" id="modalItemTitle">Putu Ayu Tradisional</h4>
<span class="text-xs text-[#6B7280]" id="modalItemQty">30 pcs • Rp1.500 / pcs</span>
</div>
</div>
<div class="text-right">
<span class="font-bold text-sm text-[#184C3A]" id="modalItemSubtotal">Rp45.000</span>
</div>
</div>
<!-- Total Bar -->
<div class="flex items-center justify-between px-3 py-2.5 rounded-xl bg-[#F4F0E8] border border-[#E4E5DF]">
<span class="font-semibold text-xs uppercase tracking-wide text-[#25302B]">Total Estimasi Pesanan</span>
<span class="font-extrabold text-base text-[#184C3A]" id="modalTotalAmount">Rp45.000</span>
</div>
</div>
</div>
<!-- SECTION C: JADWAL PENGAMBILAN -->
<div class="bg-[#FCFBF7] p-4 rounded-xl border border-[#E4E5DF] space-y-2.5">
<div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#184C3A] border-b border-[#E4E5DF] pb-2">
<span class="material-symbols-outlined text-[18px]">calendar_month</span>
<span>Jadwal Pengambilan</span>
</div>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
<div>
<span class="text-xs text-[#6B7280] block">Tanggal</span>
<span class="font-bold text-xs sm:text-sm text-[#25302B]" id="modalDate">Jumat, 27 November 2026</span>
</div>
<div>
<span class="text-xs text-[#6B7280] block">Waktu Pengambilan</span>
<span class="font-bold text-xs sm:text-sm text-[#184C3A]" id="modalTime">09.00 WITA</span>
</div>
<div>
<span class="text-xs text-[#6B7280] block">Metode Penyerahan</span>
<span class="font-semibold text-xs sm:text-sm text-[#25302B]" id="modalMethod">Ambil di Toko (Etalase)</span>
</div>
</div>
</div>
<!-- SECTION D: CATATAN PELANGGAN -->
<div class="bg-[#FFFDF5] p-3.5 rounded-xl border border-[#F4E3BA] flex items-start gap-2.5">
<span class="material-symbols-outlined text-[#C47A35] text-[20px] shrink-0 mt-0.5">format_quote</span>
<div class="flex-1">
<span class="text-[11px] font-bold uppercase tracking-wider text-[#C47A35] block">Catatan Khusus Pelanggan</span>
<p class="text-xs text-[#42382D] italic mt-0.5 leading-relaxed" id="modalCustomerNotes">"Warna pandan alami, parutan kelapa dipisah dalam wadah tertutup."</p>
</div>
</div>
</div>
<!-- MODAL FOOTER (Status & Actions) -->
<div class="px-6 py-4 bg-[#FAF9F5] border-t border-[#E4E5DF] flex items-center justify-between gap-3">
<!-- Tombol Tutup Sekunder -->
<button class="px-4 py-2 rounded-xl border border-[#E4E5DF] bg-white hover:bg-gray-100 text-[#4B5563] text-xs font-semibold transition-colors" data-close-order-detail type="button">
          Tutup
        </button>
<!-- Dynamic Action Button -->
<div class="flex items-center gap-2">
<button class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#184C3A] hover:bg-[#0F3327] text-white text-xs sm:text-sm font-bold shadow-md shadow-[#184C3A]/20 transition-all" id="modalActionBtn" type="button"><span class="material-symbols-outlined text-[18px]">check_circle</span><span id="modalActionText">Tandai Selesai</span></button>
</div>
</div>
</div>
</div>
<!-- TOAST NOTIFICATION -->
<div class="fixed bottom-6 right-6 z-50 bg-[#184C3A] text-white px-5 py-3.5 rounded-xl shadow-xl flex items-center gap-3 transform translate-y-24 opacity-0 transition-all duration-300 pointer-events-none" id="toastNotification">
<span class="material-symbols-outlined text-[#E0EEE5] text-[22px]">check_circle</span>
<div>
<h5 class="text-xs sm:text-sm font-bold" id="toastTitle">Status Pesanan Diperbarui</h5>
<p class="text-[11px] text-[#E0EEE5]" id="toastMessage">Perubahan status berhasil disimpan ke sistem.</p>
</div>
</div>
<!-- SCRIPT LOGIC -->
<script src="../assets/js/pages/owner-pesanan.js"></script>




</body></html>