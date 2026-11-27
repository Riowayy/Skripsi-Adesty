<!DOCTYPE html><html lang="id"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Kue Hari Ini V4.0 — Toko Berkat Ikhtiar</title>
<!-- Google Fonts: Playfair Display & Plus Jakarta Sans -->
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
<!-- Tailwind CSS v3 with forms and container queries -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              dark: '#184C3A',
              forest: '#0B3D2B',
              text: '#25302B',
              border: '#E4E5DF',
              cream: '#F4F0E8',
              accent: '#C47A35',
              softGreen: '#E2F3E7',
              mint: '#4ADE80'
            }
          },
          fontFamily: {
            serif: ['"Playfair Display"', 'Georgia', 'serif'],
            sans: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif']
          }
        }
      }
    }
  </script>
<link rel="stylesheet" href="../assets/css/pages/pelanggan-kue-harian.css">
</head>
<body class="min-h-screen bg-[#FCFBF7]">
<!-- BEGIN: MainContainer -->
<div class="max-w-[1440px] mx-auto px-10 pt-6 pb-16">
<!-- BEGIN: TopNavbar -->
<!-- Floating pill rounded navbar -->
<header class="w-full mb-6">
<?php
$activePage = 'kue-hari-ini';
require __DIR__ . '/partials/navbar.php';
?>
</header>
<!-- END: TopNavbar -->
<!-- BEGIN: HeroBanner -->
<!-- Panoramic container with left content & right authentic food photography -->
<section class="relative w-full h-[220px] rounded-2xl overflow-hidden mb-7 bg-[#0B3D2B] shadow-sm"><!-- Background Image Container -->
<div class="absolute inset-0 w-full h-full overflow-hidden pointer-events-none">
  <img alt="Aneka Kue Tradisional Jajanan Pasar di Atas Tampah Bambu" class="w-full h-full object-cover object-right" src="https://lh3.googleusercontent.com/aida/ALJJyrAvPofCYzcZI8deIkx2yXZyTE7sFBpkfReM-jnSEVL_Zl866VsGttiOwTaU9d4DIfSJxTT8LSi53y6xMaPfe2ltYe_H4w6OTRr3k76uQ4hNvjV_b2jcMrY8xoQ_I_lJJ_Ktvn1ozJ0DIGxt9jy786NhLxgqMV8hjxt4mbR9ZZmWpzdwmfJF_DqjKnQO_EyNEi9N1rDkBXlkMZ8gZvsu8K6F-6ZRf5xOitjzsBX8xNtY">
</div>
<!-- Horizontal Gradient Overlay: Solid forest green on left blending smoothly into transparent on right -->
<div class="absolute inset-0 pointer-events-none hero-gradient-overlay"></div>
<!-- Hero Text Content -->
<div class="relative z-10 h-full flex flex-col justify-center px-10 text-white max-w-xl">
  <!-- Breadcrumb Navigation -->
  
  <!-- Hero Title with Mint Accent Line -->
  <div class="flex items-center space-x-3.5 mb-1.5">
    <div class="w-1.5 h-9 bg-brand-mint rounded-full flex-shrink-0"></div>
    <h2 class="font-serif text-[42px] leading-tight font-bold tracking-tight text-white drop-shadow-sm">
      Kue Hari Ini
    </h2>
  </div>
  <!-- Hero Subtitle -->
  <p class="text-[14px] text-[#E0ECE6] font-normal leading-relaxed pl-5">
    Daftar kue yang tersedia dan dapat dipesan hari ini.
  </p>
</div></section>
<!-- END: HeroBanner -->
<!-- BEGIN: SearchAndInfoToolbar -->
<!-- Action and availability status row -->
<section class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-7 px-1">
<!-- Search Input Box -->
<div class="relative w-full max-w-md">
<span class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-[#7A8B83]">
<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
<path d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
</span>
<input class="w-full pl-11 pr-5 py-2.5 bg-[#F6F7F5] border border-brand-border/70 rounded-full text-sm placeholder-[#7E8F87] focus:outline-none focus:ring-2 focus:ring-brand-dark/20 focus:border-brand-dark bg-opacity-70 transition-all text-brand-text" placeholder="Cari nama kue hari ini..." type="text">
</div>
<!-- Availability & Stock Disclaimer -->
<div class="flex items-center space-x-4 text-sm">
<!-- Count badge with icon -->
<div class="flex items-center space-x-2 text-brand-text font-bold">
<svg class="w-4 h-4 text-brand-dark" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span>8 Kue Tersedia</span>
</div>
<span class="text-brand-border font-light select-none">|</span>
<!-- Info Notice -->
<div class="flex items-center space-x-1.5 text-[#657770]">
<svg class="w-4 h-4 text-[#8C9E96]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<circle cx="12" cy="12" r="9"></circle>
<path d="M12 8v4m0 4h.01" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span class="text-[13px] font-normal">Stok dapat berubah sewaktu-waktu.</span>
</div>
</div>
</section>
<!-- END: SearchAndInfoToolbar -->
<!-- BEGIN: ProductCatalogGrid -->
<!-- 4 Columns x 2 Rows = 8 Product Cards Grid -->
<main class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" data-purpose="product-catalog-grid">
<!-- Card 1: Putu Ayu -->
<article class="bg-white rounded-2xl border border-brand-border/70 p-3.5 shadow-[0_2px_10px_rgba(0,0,0,0.03)] hover:shadow-md transition-shadow flex flex-col justify-between">
<div>
<!-- Thumbnail Container with Status Pill -->
<div class="relative w-full aspect-[16/10.5] rounded-xl overflow-hidden mb-3.5 bg-neutral-100">
<img alt="Kue Putu Ayu Hijau Pandan Kukus dengan Parutan Kelapa Gurih" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC27wcaGeoNuOnMpDRUKbQWNUqU_cckPRZfDO_7bW4yn7H3g3oZ29TyPCBPI64NIrtQ82ITwvsGcpbfIJGVWk6AUxiugum0Bmkenkh2_eUP3RPQetubVbPacTGp6x8QH2bKq_8W-Ql3PhbkFBL1BWcf3IhngtyUYWOm-_-RaUsQk1tgI0hOqXTZA9xAkqHDbFQD9PDsVnN0kAjsGht1HVm67zf8wawPZ9ncQKdXtW4s">
<div class="absolute top-2.5 left-2.5 bg-white/95 backdrop-blur-sm px-2.5 py-1 rounded-full flex items-center space-x-1.5 shadow-sm">
<svg class="w-3.5 h-3.5 text-emerald-600 font-bold" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
<path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span class="text-[11px] font-semibold text-brand-dark">Tersedia</span>
</div>
</div>
<h3 class="font-bold text-[16px] text-brand-text tracking-tight mb-1.5">Putu Ayu</h3>
</div>
<div class="mt-2">
<!-- Price & Stock Row -->
<div class="flex items-center justify-between text-xs mb-3.5">
<div>
<span class="text-[16px] font-bold text-brand-dark">Rp3.000</span>
<span class="text-[#788880] text-[13px]">/pcs</span>
</div>
<div class="flex items-center space-x-1 text-[#657770]">
<svg class="w-3.5 h-3.5 text-[#889B92]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span class="font-medium text-[12px]">Stok: 40 pcs</span>
</div>
</div>
<!-- Order Button -->
<button class="w-full bg-brand-dark hover:bg-brand-forest text-white py-2.5 rounded-[10px] font-semibold text-xs flex items-center justify-center space-x-2 transition-colors shadow-sm" type="button">
<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span>Pesan</span>
</button>
</div>
</article>
<!-- Card 2: Risoles -->
<article class="bg-white rounded-2xl border border-brand-border/70 p-3.5 shadow-[0_2px_10px_rgba(0,0,0,0.03)] hover:shadow-md transition-shadow flex flex-col justify-between">
<div>
<!-- Thumbnail Container with Status Pill -->
<div class="relative w-full aspect-[16/10.5] rounded-xl overflow-hidden mb-3.5 bg-neutral-100">
<img alt="Risoles Goreng Keemasan Renyah Gurih" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBer0cGGORM6YfcxcIMYbhDe7BJM4FMBUXt9U0AIKZRNiNnST5aSdMRIEETD4YLh7uZtmsgbMvsIZqUwOloEukAp0peLGG6SdxYTTeeibOpb2V6lKniwybsE4XK5B9Nnca8dJfV_JLRTLJfuSn70We1GvSeRpy7UGEvWvo9ggM1BKi6zdMGzdgzeTzGtakEvSluweo4yQCQfmgOzHKhjLRxtHPFeiERSTKCJKinwg5f">
<div class="absolute top-2.5 left-2.5 bg-white/95 backdrop-blur-sm px-2.5 py-1 rounded-full flex items-center space-x-1.5 shadow-sm">
<svg class="w-3.5 h-3.5 text-emerald-600 font-bold" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
<path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span class="text-[11px] font-semibold text-brand-dark">Tersedia</span>
</div>
</div>
<h3 class="font-bold text-[16px] text-brand-text tracking-tight mb-1.5">Risoles</h3>
</div>
<div class="mt-2">
<!-- Price & Stock Row -->
<div class="flex items-center justify-between text-xs mb-3.5">
<div>
<span class="text-[16px] font-bold text-brand-dark">Rp4.000</span>
<span class="text-[#788880] text-[13px]">/pcs</span>
</div>
<div class="flex items-center space-x-1 text-[#657770]">
<svg class="w-3.5 h-3.5 text-[#889B92]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span class="font-medium text-[12px]">Stok: 25 pcs</span>
</div>
</div>
<!-- Order Button -->
<button class="w-full bg-brand-dark hover:bg-brand-forest text-white py-2.5 rounded-[10px] font-semibold text-xs flex items-center justify-center space-x-2 transition-colors shadow-sm" type="button">
<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span>Pesan</span>
</button>
</div>
</article>
<!-- Card 3: Pastel -->
<article class="bg-white rounded-2xl border border-brand-border/70 p-3.5 shadow-[0_2px_10px_rgba(0,0,0,0.03)] hover:shadow-md transition-shadow flex flex-col justify-between">
<div>
<!-- Thumbnail Container with Status Pill -->
<div class="relative w-full aspect-[16/10.5] rounded-xl overflow-hidden mb-3.5 bg-neutral-100">
<img alt="Pastel Goreng Renyah Gurih Isi Sayur &amp; Ayam" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBLmujNjmvfgsyR0TkAxBPJgUoAURvqEdui16zyRjxO6w1KTk3muKBvQU08QJwyXsuJ9w0e3oMaVdRRx9ygqu6mK2l-4XxW6K3D9J0MBanBbXNK3NObghY3tdYMR4ldSavsIve2ilNeI_0zUWvGQ2r7T5zacVZSeoTc1rQL66yQTsTeD-bRN86fz_7ZkNCGEoM4ujfZ7Lce2HKfh8SPcr8dNbKan-0GKO0r_kv51gPq">
<div class="absolute top-2.5 left-2.5 bg-white/95 backdrop-blur-sm px-2.5 py-1 rounded-full flex items-center space-x-1.5 shadow-sm">
<svg class="w-3.5 h-3.5 text-emerald-600 font-bold" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
<path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span class="text-[11px] font-semibold text-brand-dark">Tersedia</span>
</div>
</div>
<h3 class="font-bold text-[16px] text-brand-text tracking-tight mb-1.5">Pastel</h3>
</div>
<div class="mt-2">
<!-- Price & Stock Row -->
<div class="flex items-center justify-between text-xs mb-3.5">
<div>
<span class="text-[16px] font-bold text-brand-dark">Rp3.500</span>
<span class="text-[#788880] text-[13px]">/pcs</span>
</div>
<div class="flex items-center space-x-1 text-[#657770]">
<svg class="w-3.5 h-3.5 text-[#889B92]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span class="font-medium text-[12px]">Stok: 30 pcs</span>
</div>
</div>
<!-- Order Button -->
<button class="w-full bg-brand-dark hover:bg-brand-forest text-white py-2.5 rounded-[10px] font-semibold text-xs flex items-center justify-center space-x-2 transition-colors shadow-sm" type="button">
<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span>Pesan</span>
</button>
</div>
</article>
<!-- Card 4: Bolu Gulung -->
<article class="bg-white rounded-2xl border border-brand-border/70 p-3.5 shadow-[0_2px_10px_rgba(0,0,0,0.03)] hover:shadow-md transition-shadow flex flex-col justify-between">
<div>
<!-- Thumbnail Container with Status Pill -->
<div class="relative w-full aspect-[16/10.5] rounded-xl overflow-hidden mb-3.5 bg-neutral-100">
<img alt="Bolu Gulung Lembut Selai Nanas Manis" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDAWt614_O9Whgtfd_fZ1OP_BCI9S6x1YxB1pOGWr5d0_oNtTR-p9HSVu42JTJEEqjXAQIeDRQz3-tIlEPjlVGpTl15l-gjqITVPJtGZUDLd1KrfEd6qEvGolMylHG42VrnhlZfoVJgaFGx6TfYMyGa2_csiQ9rn0roLRjsns6kStbFSznI4m9z8l1I1b6IfN6h0P_TPLS2MoDlTDQDJx1GaxB64lYFoYOqQNpa4h6f">
<div class="absolute top-2.5 left-2.5 bg-white/95 backdrop-blur-sm px-2.5 py-1 rounded-full flex items-center space-x-1.5 shadow-sm">
<svg class="w-3.5 h-3.5 text-emerald-600 font-bold" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
<path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span class="text-[11px] font-semibold text-brand-dark">Tersedia</span>
</div>
</div>
<h3 class="font-bold text-[16px] text-brand-text tracking-tight mb-1.5">Bolu Gulung</h3>
</div>
<div class="mt-2">
<!-- Price & Stock Row -->
<div class="flex items-center justify-between text-xs mb-3.5">
<div>
<span class="text-[16px] font-bold text-brand-dark">Rp25.000</span>
<span class="text-[#788880] text-[13px]">/roll</span>
</div>
<div class="flex items-center space-x-1 text-[#657770]">
<svg class="w-3.5 h-3.5 text-[#889B92]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span class="font-medium text-[12px]">Stok: 6 roll</span>
</div>
</div>
<!-- Order Button -->
<button class="w-full bg-brand-dark hover:bg-brand-forest text-white py-2.5 rounded-[10px] font-semibold text-xs flex items-center justify-center space-x-2 transition-colors shadow-sm" type="button">
<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span>Pesan</span>
</button>
</div>
</article>
<!-- Card 5: Onde-Onde -->
<article class="bg-white rounded-2xl border border-brand-border/70 p-3.5 shadow-[0_2px_10px_rgba(0,0,0,0.03)] hover:shadow-md transition-shadow flex flex-col justify-between">
<div>
<!-- Thumbnail Container with Status Pill -->
<div class="relative w-full aspect-[16/10.5] rounded-xl overflow-hidden mb-3.5 bg-neutral-100">
<img alt="Onde-Onde Goreng Wijen Hangat Isi Kacang Hijau" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBSBquvh4XSkRvTJlCXh8m_nWAHq71N1jlI7h0SHuq94LW8vQ10_yOqxREOgE-VmIq9qiDEOjQwlTqLalP9RyNSVyVvztpQgzXU4BTHUYrOLeT70jOAUwlXZOQMt8KRekG5VGsNLAO-1RftzI0W1AT5SDE7L6GrIQMkidgmwS5-uuzGYvBHAjsyfUY-jocRuPUOuFj4gpNMHtYmS7p9oDbBQd4E3t4-H4V4AzeU3eg4">
<div class="absolute top-2.5 left-2.5 bg-white/95 backdrop-blur-sm px-2.5 py-1 rounded-full flex items-center space-x-1.5 shadow-sm">
<svg class="w-3.5 h-3.5 text-emerald-600 font-bold" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
<path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span class="text-[11px] font-semibold text-brand-dark">Tersedia</span>
</div>
</div>
<h3 class="font-bold text-[16px] text-brand-text tracking-tight mb-1.5">Onde-Onde</h3>
</div>
<div class="mt-2">
<!-- Price & Stock Row -->
<div class="flex items-center justify-between text-xs mb-3.5">
<div>
<span class="text-[16px] font-bold text-brand-dark">Rp3.500</span>
<span class="text-[#788880] text-[13px]">/pcs</span>
</div>
<div class="flex items-center space-x-1 text-[#657770]">
<svg class="w-3.5 h-3.5 text-[#889B92]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span class="font-medium text-[12px]">Stok: 20 pcs</span>
</div>
</div>
<!-- Order Button -->
<button class="w-full bg-brand-dark hover:bg-brand-forest text-white py-2.5 rounded-[10px] font-semibold text-xs flex items-center justify-center space-x-2 transition-colors shadow-sm" type="button">
<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span>Pesan</span>
</button>
</div>
</article>
<!-- Card 6: Kue Lapis -->
<article class="bg-white rounded-2xl border border-brand-border/70 p-3.5 shadow-[0_2px_10px_rgba(0,0,0,0.03)] hover:shadow-md transition-shadow flex flex-col justify-between">
<div>
<!-- Thumbnail Container with Status Pill -->
<div class="relative w-full aspect-[16/10.5] rounded-xl overflow-hidden mb-3.5 bg-neutral-100">
<img alt="Kue Lapis Hijau Legit Kenyal Manis" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCrsc7727VV8kEN6gD8aWjhfBD8_cj0R9iRFJy1nFkdkphSdVwnsRS7EIK5wRa5CWHBoK3_IA1wPp7LsX7EBsLJiFPLvYe8NxYcj_FwVadLNKb_WLyBRZOHQ6Srd2f9w7oIQNu6beUjYPH-U2tqpDz7I-6JobHkEo4FqaE-ZpR6aq8OxX_hSRNOGOjgH7-CeEFwCp7aHOrJEP77nMeRxEPn7GZAJXCjrk5_opGEQ4Rj">
<div class="absolute top-2.5 left-2.5 bg-white/95 backdrop-blur-sm px-2.5 py-1 rounded-full flex items-center space-x-1.5 shadow-sm">
<svg class="w-3.5 h-3.5 text-emerald-600 font-bold" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
<path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span class="text-[11px] font-semibold text-brand-dark">Tersedia</span>
</div>
</div>
<h3 class="font-bold text-[16px] text-brand-text tracking-tight mb-1.5">Kue Lapis</h3>
</div>
<div class="mt-2">
<!-- Price & Stock Row -->
<div class="flex items-center justify-between text-xs mb-3.5">
<div>
<span class="text-[16px] font-bold text-brand-dark">Rp3.000</span>
<span class="text-[#788880] text-[13px]">/pcs</span>
</div>
<div class="flex items-center space-x-1 text-[#657770]">
<svg class="w-3.5 h-3.5 text-[#889B92]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span class="font-medium text-[12px]">Stok: 15 pcs</span>
</div>
</div>
<!-- Order Button -->
<button class="w-full bg-brand-dark hover:bg-brand-forest text-white py-2.5 rounded-[10px] font-semibold text-xs flex items-center justify-center space-x-2 transition-colors shadow-sm" type="button">
<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span>Pesan</span>
</button>
</div>
</article>
<!-- Card 7: Nona Manis -->
<article class="bg-white rounded-2xl border border-brand-border/70 p-3.5 shadow-[0_2px_10px_rgba(0,0,0,0.03)] hover:shadow-md transition-shadow flex flex-col justify-between">
<div>
<!-- Thumbnail Container with Status Pill -->
<div class="relative w-full aspect-[16/10.5] rounded-xl overflow-hidden mb-3.5 bg-neutral-100">
<img alt="Kue Nona Manis" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDjmJbkZpWuFQBytL84hUdpD4KgJOgHA9KzQrbJeSR0_rFcKrB6-OXnGFb5LUbmidsJhttiJD5M-Obf7p1OzhTHFtuJn-ol6EJ9HjLBE8imqH4QEedmJGH1NKdEnJBdE2gxNFcdAQI0OilreC06YjvjrI-z9dX_glLv5Rtv_AurotJd4NZVMBCbunWRLCFw9mtKHcjROxw1LhA_S3tJ8t8Tpfa6WgA3OC3loN5Zejom">
<div class="absolute top-2.5 left-2.5 bg-white/95 backdrop-blur-sm px-2.5 py-1 rounded-full flex items-center space-x-1.5 shadow-sm">
<svg class="w-3.5 h-3.5 text-emerald-600 font-bold" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
<path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span class="text-[11px] font-semibold text-brand-dark">Tersedia</span>
</div>
</div>
<h3 class="font-bold text-[16px] text-brand-text tracking-tight mb-1.5">Nona Manis</h3>
</div>
<div class="mt-2">
<!-- Price & Stock Row -->
<div class="flex items-center justify-between text-xs mb-3.5">
<div>
<span class="text-[16px] font-bold text-brand-dark">Rp3.000</span>
<span class="text-[#788880] text-[13px]">/pcs</span>
</div>
<div class="flex items-center space-x-1 text-[#657770]">
<svg class="w-3.5 h-3.5 text-[#889B92]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span class="font-medium text-[12px]">Stok: 20 pcs</span>
</div>
</div>
<!-- Order Button -->
<button class="w-full bg-brand-dark hover:bg-brand-forest text-white py-2.5 rounded-[10px] font-semibold text-xs flex items-center justify-center space-x-2 transition-colors shadow-sm" type="button">
<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span>Pesan</span>
</button>
</div>
</article>
<!-- Card 8: Bolu Kukus -->
<article class="bg-white rounded-2xl border border-brand-border/70 p-3.5 shadow-[0_2px_10px_rgba(0,0,0,0.03)] hover:shadow-md transition-shadow flex flex-col justify-between">
<div>
<!-- Thumbnail Container with Status Pill -->
<div class="relative w-full aspect-[16/10.5] rounded-xl overflow-hidden mb-3.5 bg-neutral-100">
<img alt="Bolu Kukus Mekar Warna-Warni Merah Muda Lembut" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC4QqhbbqEo3otNuj9nbAosJTH4GBETQq6GGy4xXz9JqmwFIOBS1mfotRn4lfANOGmlMu8i9OUpr7gO_eYuEpCp7qAJfOMZn7HGVIk1LoqUzQnb3RedILgcp9x6SIltl8ux5f_jmNjwMl3HdRzNM7x5nVV2Luh5WG5wyMcoDX7PoxD0XVJ6405lhvsCMmHAvNWpSSKT3eFJKRB66AnN32___Os7TnbgRrnnLYXzOiNW">
<div class="absolute top-2.5 left-2.5 bg-white/95 backdrop-blur-sm px-2.5 py-1 rounded-full flex items-center space-x-1.5 shadow-sm">
<svg class="w-3.5 h-3.5 text-emerald-600 font-bold" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
<path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span class="text-[11px] font-semibold text-brand-dark">Tersedia</span>
</div>
</div>
<h3 class="font-bold text-[16px] text-brand-text tracking-tight mb-1.5">Bolu Kukus</h3>
</div>
<div class="mt-2">
<!-- Price & Stock Row -->
<div class="flex items-center justify-between text-xs mb-3.5">
<div>
<span class="text-[16px] font-bold text-brand-dark">Rp3.000</span>
<span class="text-[#788880] text-[13px]">/pcs</span>
</div>
<div class="flex items-center space-x-1 text-[#657770]">
<svg class="w-3.5 h-3.5 text-[#889B92]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span class="font-medium text-[12px]">Stok: 30 pcs</span>
</div>
</div>
<!-- Order Button -->
<button class="w-full bg-brand-dark hover:bg-brand-forest text-white py-2.5 rounded-[10px] font-semibold text-xs flex items-center justify-center space-x-2 transition-colors shadow-sm" type="button">
<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span>Pesan</span>
</button>
</div>
</article>
</main>
<!-- END: ProductCatalogGrid -->
</div>
<!-- END: MainContainer -->




</body></html>