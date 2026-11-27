<!DOCTYPE html><html lang="id"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Toko Berkat Ikhtiar - Lihat Semua Kue</title>
<!-- Google Fonts: Plus Jakarta Sans & Playfair Display -->
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
<!-- Lucide Icons -->
<script src="https://unpkg.com/lucide@latest"></script>
<!-- Tailwind CSS v3 -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              pine: '#144133',
              dark: '#0f3328',
              accent: '#C47A35',
              bg: '#F8F9F7',
              border: '#E3E6DF',
              text: '#1C2924',
              muted: '#62706A'
            }
          },
          fontFamily: {
            sans: ['Plus Jakarta Sans', 'sans-serif'],
            serif: ['Playfair Display', 'serif']
          }
        }
      }
    }
  </script>
<link rel="stylesheet" href="../assets/css/pages/pelanggan-katalog.css">
</head>
<body class="min-h-screen flex flex-col justify-between selection:bg-[#144133] selection:text-white pb-10">
<!-- BEGIN: MainHeader -->
<header class="w-full pt-4 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto" data-purpose="site-navigation-bar">
<?php
$activePage = 'katalog';
require __DIR__ . '/partials/navbar.php';
?>
</header>
<!-- END: MainHeader -->
<!-- Main Content Layout Container -->
<main class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-5 space-y-6">
<!-- BEGIN: HeroSection -->
<section class="relative w-full rounded-3xl overflow-hidden shadow-sm bg-[#144133] min-h-[190px] md:min-h-[220px] flex items-center border border-emerald-950/20" data-purpose="hero-banner">
<!-- Background Platter Graphic / Cover Representation -->
<div class="absolute inset-0 z-0">
<img alt="Kue Tradisional Platter" class="w-full h-full object-cover object-right md:object-center opacity-85" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAxG2A9Gq3S60iVCYPMV7fy1IHDJJQ1fxHUm7YAMIzwRj9DT_bvVLhhwMSMa8Xlx0nOAxCCRodpNvm_DVd2UWU0xbekt76Qvp46GhoNrRSr3_XWWJ8dpllIq5YylupvNMnJmsAXFrSngXDZmtG5W4LavFXJO_jndLT291ZI0JHZKa9dM5jB-_FWHUbw9X2yHPrxHQaANbsSDbD1tLeQsVcQDK48Z4y3sJVOpvnoxwbG">
<div class="absolute inset-0 bg-gradient-to-r from-[#144133] via-[#144133]/90 to-transparent w-full md:w-3/4"></div>
</div>
<div class="relative z-10 p-6 md:p-10 max-w-2xl text-white">
<!-- Breadcrumbs -->
<nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs md:text-sm text-emerald-100/90 mb-3">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="home" class="lucide lucide-home w-3.5 h-3.5 text-emerald-300"><path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"></path><path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path></svg>
<a class="hover:text-white transition-colors" href="dashboard_pelanggan.php">Beranda</a>
<span class="text-emerald-400/60 font-light">&gt;</span>
<span class="text-white font-medium">Lihat Semua Kue</span>
</nav>
<!-- Banner Title with Vertical Accent Indicator -->
<div class="flex items-center gap-3.5 mb-2.5">
<span class="w-1.5 h-8 md:h-10 bg-[#C47A35] rounded-full inline-block shadow-sm"></span>
<h1 class="font-serif text-3xl sm:text-4xl md:text-5xl font-semibold tracking-tight text-white leading-none">
            Lihat Semua Kue
          </h1>
</div>
<!-- Subtitle Description -->
<p class="text-emerald-50/95 text-sm md:text-base font-normal max-w-lg leading-relaxed pl-5">
          Jelajahi seluruh pilihan kue yang dapat dibuat dan dipesan sesuai kebutuhan Anda.
        </p>
</div>
</section>
<!-- END: HeroSection -->
<!-- BEGIN: FilterAndSearchSection -->
<section class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-3 pt-1" data-purpose="search-and-filters">
<!-- Search Input Field -->
<div class="relative w-full lg:w-72 flex-shrink-0">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="search" class="lucide lucide-search absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-[#62706A]"><path d="m21 21-4.34-4.34"></path><circle cx="11" cy="11" r="8"></circle></svg>
<input class="w-full bg-[#EDEDEA] hover:bg-[#EAEAE6] focus:bg-white text-sm text-[#1C2924] placeholder-[#62706A]/80 pl-10 pr-4 py-2.5 rounded-full border border-transparent focus:border-[#144133]/20 focus:ring-0 transition-all outline-none" placeholder="Cari nama kue..." type="text">
</div>
<!-- Filter Categories Bar -->
<div class="flex items-center gap-2 overflow-x-auto pb-1 lg:pb-0 custom-scrollbar text-xs font-semibold">
<!-- Active Filter: Semua Kue -->
<button class="flex items-center gap-2 px-4 py-2.5 rounded-full bg-[#184C3A] text-white shadow-sm flex-shrink-0 hover:bg-[#0f3328] transition-colors" type="button">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="layout-grid" class="lucide lucide-layout-grid w-3.5 h-3.5"><rect width="7" height="7" x="3" y="3" rx="1"></rect><rect width="7" height="7" x="14" y="3" rx="1"></rect><rect width="7" height="7" x="14" y="14" rx="1"></rect><rect width="7" height="7" x="3" y="14" rx="1"></rect></svg>
<span>Semua Kue</span>
</button>
<!-- Filter: Kue Basah -->
<button class="flex items-center gap-2 px-4 py-2.5 rounded-full bg-white border border-[#E3E6DF] text-[#1C2924] hover:border-[#144133] hover:text-[#144133] transition-all flex-shrink-0 shadow-sm" type="button">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="calendar" class="lucide lucide-calendar w-3.5 h-3.5 text-[#62706A]"><path d="M8 2v4"></path><path d="M16 2v4"></path><rect width="18" height="18" x="3" y="4" rx="2"></rect><path d="M3 10h18"></path></svg>
<span>Kue Basah</span>
</button>
<!-- Filter: Kue Goreng -->
<button class="flex items-center gap-2 px-4 py-2.5 rounded-full bg-white border border-[#E3E6DF] text-[#1C2924] hover:border-[#144133] hover:text-[#144133] transition-all flex-shrink-0 shadow-sm" type="button">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="utensils" class="lucide lucide-utensils w-3.5 h-3.5 text-[#62706A]"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"></path><path d="M7 2v20"></path><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"></path></svg>
<span>Kue Goreng</span>
</button>
<!-- Filter: Kue Tradisional -->
<button class="flex items-center gap-2 px-4 py-2.5 rounded-full bg-white border border-[#E3E6DF] text-[#1C2924] hover:border-[#144133] hover:text-[#144133] transition-all flex-shrink-0 shadow-sm" type="button">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="leaf" class="lucide lucide-leaf w-3.5 h-3.5 text-[#62706A]"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path></svg>
<span>Kue Tradisional</span>
</button>
<!-- Filter: Kue Lainnya -->
<button class="flex items-center gap-2 px-4 py-2.5 rounded-full bg-white border border-[#E3E6DF] text-[#1C2924] hover:border-[#144133] hover:text-[#144133] transition-all flex-shrink-0 shadow-sm" type="button">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="layers" class="lucide lucide-layers w-3.5 h-3.5 text-[#62706A]"><path d="M12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83z"></path><path d="M2 12a1 1 0 0 0 .58.91l8.6 3.91a2 2 0 0 0 1.65 0l8.58-3.9A1 1 0 0 0 22 12"></path><path d="M2 17a1 1 0 0 0 .58.91l8.6 3.91a2 2 0 0 0 1.65 0l8.58-3.9A1 1 0 0 0 22 17"></path></svg>
<span>Kue Lainnya</span>
</button>
</div>
</section>
<!-- END: FilterAndSearchSection -->
<!-- BEGIN: CatalogMetaBar -->
<section class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2 text-sm text-[#62706A] border-b border-[#E3E6DF] pb-3" data-purpose="results-meta">
<!-- Left: Total Counter & Description -->
<div class="flex items-center gap-2.5">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="grid" class="lucide lucide-grid w-4 h-4 text-[#144133]"><rect width="18" height="18" x="3" y="3" rx="2"></rect><path d="M3 9h18"></path><path d="M3 15h18"></path><path d="M9 3v18"></path><path d="M15 3v18"></path></svg>
<span class="font-bold text-[#1C2924]">12 Produk</span>
<span class="text-[#E3E6DF] font-light">|</span>
<span class="text-xs sm:text-sm text-[#62706A]">Menampilkan seluruh pilihan kue yang dapat dipesan.</span>
</div>
<!-- Right: Sorting Dropdown -->
<div class="flex items-center self-end sm:self-auto gap-1 text-xs sm:text-sm">
<button class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-white border border-[#E3E6DF] hover:border-[#144133] text-[#1C2924] transition-colors" type="button">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-up-down" class="lucide lucide-arrow-up-down w-3.5 h-3.5 text-[#62706A]"><path d="m21 16-4 4-4-4"></path><path d="M17 20V4"></path><path d="m3 8 4-4 4 4"></path><path d="M7 4v16"></path></svg>
<span>Urutkan: <strong class="font-semibold text-[#144133]">Terpopuler</strong></span>
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="chevron-down" class="lucide lucide-chevron-down w-3.5 h-3.5 text-[#62706A]"><path d="m6 9 6 6 6-6"></path></svg>
</button>
</div>
</section>
<!-- END: CatalogMetaBar -->
<!-- BEGIN: ProductGrid -->
<section class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5" data-purpose="product-catalog-grid">
<!-- Card 1: Putu Ayu -->
<article class="bg-white rounded-2xl border border-[#E3E6DF] overflow-hidden shadow-sm hover:shadow-md transition-all duration-200 flex flex-col group">
<div class="relative w-full aspect-[16/10] overflow-hidden bg-emerald-50">
<img alt="Putu Ayu" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAXuMEWBOBm5B30XirA_hNl4zxNU-HtKxjSjvl-hhVsuipEZ4tTk1t3un5cyhGnJpDlPB-xa9JHm-GVeZqY2POzS23JQ2s-mAfcnsbfVqqd5-f8-S0b2YM92thLRvbRpduVTJC8de2a61_yYdt1MfAZn5oWnXXQBgm08YmlmoI9wsq79Q5Cti3J9cg_b0X1BGf5uhLACnHeool23nsERLFPd_3Y-qpyCjyrVOOv7i_G">
<span class="absolute top-2.5 left-2.5 bg-white/95 backdrop-blur-sm px-2.5 py-1 rounded-full text-[11px] font-semibold text-[#1C2924] flex items-center gap-1.5 shadow-sm border border-black/5">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="shopping-bag" class="lucide lucide-shopping-bag w-3 h-3 text-[#144133]"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg> Dapat Dipesan
          </span>
</div>
<div class="p-4 flex flex-col flex-1 justify-between gap-3">
<div>
<h3 class="font-bold text-base text-[#1C2924] group-hover:text-[#144133] transition-colors">Putu Ayu</h3>
<div class="mt-0.5">
<span class="text-[#144133] font-extrabold text-sm sm:text-base">Rp3.000</span>
<span class="text-xs text-[#62706A] font-normal">/pcs</span>
</div>
<p class="mt-1.5 text-xs text-[#62706A] leading-relaxed line-clamp-2">
              Kue tradisional lembut dengan aroma pandan dan taburan kelapa.
            </p>
</div>
<button class="w-full mt-1 bg-[#144133] hover:bg-[#0f3328] text-white text-xs font-semibold py-2.5 px-3 rounded-lg flex items-center justify-center gap-2 transition-colors active:scale-[0.98]" type="button">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="shopping-bag" class="lucide lucide-shopping-bag w-3.5 h-3.5"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg>
<span>Pesan</span>
</button>
</div>
</article>
<!-- Card 2: Risoles -->
<article class="bg-white rounded-2xl border border-[#E3E6DF] overflow-hidden shadow-sm hover:shadow-md transition-all duration-200 flex flex-col group">
<div class="relative w-full aspect-[16/10] overflow-hidden bg-amber-50">
<img alt="Risoles" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC6y9rASM_QZITORz2SIG-Xaa-2ME3UC4pooMByaGJmVzKIxAVZZFJ_pLUATYKGD8LOt-K5eMij0sfkynWzDVDZmciMkf7z38BiCXnE5jLK8McBdAKHSUEDEmgZZLIr7bVis-Pcp6bq-KlhJA2tg5FRq5YyI4tjvRkG-NjI3vKgDxAtCZJE0L2qKMeYM_3A6RGsgylX3tboWrZMXv1EzD5cNN_rdH-_EdtpVhYqD-6s">
<span class="absolute top-2.5 left-2.5 bg-white/95 backdrop-blur-sm px-2.5 py-1 rounded-full text-[11px] font-semibold text-[#1C2924] flex items-center gap-1.5 shadow-sm border border-black/5">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="shopping-bag" class="lucide lucide-shopping-bag w-3 h-3 text-[#144133]"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg> Dapat Dipesan
          </span>
</div>
<div class="p-4 flex flex-col flex-1 justify-between gap-3">
<div>
<h3 class="font-bold text-base text-[#1C2924] group-hover:text-[#144133] transition-colors">Risoles</h3>
<div class="mt-0.5">
<span class="text-[#144133] font-extrabold text-sm sm:text-base">Rp4.000</span>
<span class="text-xs text-[#62706A] font-normal">/pcs</span>
</div>
<p class="mt-1.5 text-xs text-[#62706A] leading-relaxed line-clamp-2">
              Kue goreng renyah dengan isian ragout sayuran yang lezat.
            </p>
</div>
<button class="w-full mt-1 bg-[#144133] hover:bg-[#0f3328] text-white text-xs font-semibold py-2.5 px-3 rounded-lg flex items-center justify-center gap-2 transition-colors active:scale-[0.98]" type="button">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="shopping-bag" class="lucide lucide-shopping-bag w-3.5 h-3.5"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg>
<span>Pesan</span>
</button>
</div>
</article>
<!-- Card 3: Pastel -->
<article class="bg-white rounded-2xl border border-[#E3E6DF] overflow-hidden shadow-sm hover:shadow-md transition-all duration-200 flex flex-col group">
<div class="relative w-full aspect-[16/10] overflow-hidden bg-amber-50">
<img alt="Pastel" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCTO_-jUYvrIRMXYpFMDSkElCjldfkbluFXQF2Hyfr_B8BKi_EvM8eWTKCoJxIg1wq_aBVLwCt9qcNIRlRMD2D8TGKVjUmdshMykQ_tMmVYnCsIIG7SMB8SuPPUA2PnfVqOjm4gt0ofSr3K1Bjq0VEBSP222RpuFO6zfaS0MugSqFbpr7mBr9AgQJM96weIBYcGKMyJ1suhngmyTaznLovmHKKLxah_Tt4bMrgtZOj1">
<span class="absolute top-2.5 left-2.5 bg-white/95 backdrop-blur-sm px-2.5 py-1 rounded-full text-[11px] font-semibold text-[#1C2924] flex items-center gap-1.5 shadow-sm border border-black/5">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="shopping-bag" class="lucide lucide-shopping-bag w-3 h-3 text-[#144133]"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg> Dapat Dipesan
          </span>
</div>
<div class="p-4 flex flex-col flex-1 justify-between gap-3">
<div>
<h3 class="font-bold text-base text-[#1C2924] group-hover:text-[#144133] transition-colors">Pastel</h3>
<div class="mt-0.5">
<span class="text-[#144133] font-extrabold text-sm sm:text-base">Rp3.500</span>
<span class="text-xs text-[#62706A] font-normal">/pcs</span>
</div>
<p class="mt-1.5 text-xs text-[#62706A] leading-relaxed line-clamp-2">
              Kue gurih dengan isian bihun, wortel, dan telur.
            </p>
</div>
<button class="w-full mt-1 bg-[#144133] hover:bg-[#0f3328] text-white text-xs font-semibold py-2.5 px-3 rounded-lg flex items-center justify-center gap-2 transition-colors active:scale-[0.98]" type="button">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="shopping-bag" class="lucide lucide-shopping-bag w-3.5 h-3.5"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg>
<span>Pesan</span>
</button>
</div>
</article>
<!-- Card 4: Bolu Gulung -->
<article class="bg-white rounded-2xl border border-[#E3E6DF] overflow-hidden shadow-sm hover:shadow-md transition-all duration-200 flex flex-col group">
<div class="relative w-full aspect-[16/10] overflow-hidden bg-yellow-50">
<img alt="Bolu Gulung" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDVvdkxLoEcs5jReFllBnZUh4dvf0L3ZohlZi4BbUaFcPXnfER5uGUXhcgn0nBIe-Mn_VdT2evDmHM889N5H01RLRhCvig2GWlT8aCVo0wk_M1jHe6PtQ3Qz3CPSqivvOmCeIeGxWLvzLh7nYTnuIovaBfxgc_k5Vuy0ScnMJtbJCfFA9q7iiBebY71AoNLvLmnHLQlFFY219G_6MMb_8Z-wFdD-gXB_Rqi9tUW1VHb">
<span class="absolute top-2.5 left-2.5 bg-white/95 backdrop-blur-sm px-2.5 py-1 rounded-full text-[11px] font-semibold text-[#1C2924] flex items-center gap-1.5 shadow-sm border border-black/5">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="shopping-bag" class="lucide lucide-shopping-bag w-3 h-3 text-[#144133]"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg> Dapat Dipesan
          </span>
</div>
<div class="p-4 flex flex-col flex-1 justify-between gap-3">
<div>
<h3 class="font-bold text-base text-[#1C2924] group-hover:text-[#144133] transition-colors">Bolu Gulung</h3>
<div class="mt-0.5">
<span class="text-[#144133] font-extrabold text-sm sm:text-base">Rp25.000</span>
<span class="text-xs text-[#62706A] font-normal">/roll</span>
</div>
<p class="mt-1.5 text-xs text-[#62706A] leading-relaxed line-clamp-2">
              Bolu lembut dengan isian selai manis yang nikmat.
            </p>
</div>
<button class="w-full mt-1 bg-[#144133] hover:bg-[#0f3328] text-white text-xs font-semibold py-2.5 px-3 rounded-lg flex items-center justify-center gap-2 transition-colors active:scale-[0.98]" type="button">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="shopping-bag" class="lucide lucide-shopping-bag w-3.5 h-3.5"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg>
<span>Pesan</span>
</button>
</div>
</article>
<!-- Card 5: Roti Goreng -->
<article class="bg-white rounded-2xl border border-[#E3E6DF] overflow-hidden shadow-sm hover:shadow-md transition-all duration-200 flex flex-col group">
<div class="relative w-full aspect-[16/10] overflow-hidden bg-amber-50">
<img alt="Roti Goreng" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAC18udB1wqlSpCrnMWbp1G71Tae_XChxdgT6kmdB4YqtwyVbtBBGtcGSOGVubMfk8YmayU3PAf-D63nidAlS2JuJySvNsge2sJIqJybthwjVHXev1CInDK-u2DrcAdvY7I_ko0AQ6T9bUolY77Suagqg5YNenUYZmQS4e_MWe5I9weCHeFq3O3QYrK9k1SegSJ0_kr50K6DqkN7tEQFLAP63v-Wkcw_kvlCG9Xy3Vv">
<span class="absolute top-2.5 left-2.5 bg-white/95 backdrop-blur-sm px-2.5 py-1 rounded-full text-[11px] font-semibold text-[#1C2924] flex items-center gap-1.5 shadow-sm border border-black/5">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="shopping-bag" class="lucide lucide-shopping-bag w-3 h-3 text-[#144133]"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg> Dapat Dipesan
          </span>
</div>
<div class="p-4 flex flex-col flex-1 justify-between gap-3">
<div>
<h3 class="font-bold text-base text-[#1C2924] group-hover:text-[#144133] transition-colors">Roti Goreng</h3>
<div class="mt-0.5">
<span class="text-[#144133] font-extrabold text-sm sm:text-base">Rp4.000</span>
<span class="text-xs text-[#62706A] font-normal">/pcs</span>
</div>
<p class="mt-1.5 text-xs text-[#62706A] leading-relaxed line-clamp-2">
              Roti lembut berbalut tepung panir dengan isian manis.
            </p>
</div>
<button class="w-full mt-1 bg-[#144133] hover:bg-[#0f3328] text-white text-xs font-semibold py-2.5 px-3 rounded-lg flex items-center justify-center gap-2 transition-colors active:scale-[0.98]" type="button">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="shopping-bag" class="lucide lucide-shopping-bag w-3.5 h-3.5"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg>
<span>Pesan</span>
</button>
</div>
</article>
<!-- Card 6: Gabin Fla -->
<article class="bg-white rounded-2xl border border-[#E3E6DF] overflow-hidden shadow-sm hover:shadow-md transition-all duration-200 flex flex-col group">
<div class="relative w-full aspect-[16/10] overflow-hidden bg-yellow-50">
<img alt="Gabin Fla" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAj79dyZt61ZcD36HSaPn92PkJyK4EXiwGWRtT7FPzjW5Txl18fhDQL1oXKhZQp91kPAskQ6eWhWAfxvhfcmGp2Nm15h0APdze_08G37jzIEm2RG8C2gEXT7zhifgjvLAoSUljhUAd7_6Z3D5cboXx__9fBAbb8Dq2X3HxBGKWRv11suPsdb5ARf3-9vkrp6fkJvWKcbCM0_3sqcK8Yzp_lklFGesy4Lxuh4cpQjE6H">
<span class="absolute top-2.5 left-2.5 bg-white/95 backdrop-blur-sm px-2.5 py-1 rounded-full text-[11px] font-semibold text-[#1C2924] flex items-center gap-1.5 shadow-sm border border-black/5">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="shopping-bag" class="lucide lucide-shopping-bag w-3 h-3 text-[#144133]"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg> Dapat Dipesan
          </span>
</div>
<div class="p-4 flex flex-col flex-1 justify-between gap-3">
<div>
<h3 class="font-bold text-base text-[#1C2924] group-hover:text-[#144133] transition-colors">Gabin Fla</h3>
<div class="mt-0.5">
<span class="text-[#144133] font-extrabold text-sm sm:text-base">Rp4.000</span>
<span class="text-xs text-[#62706A] font-normal">/pcs</span>
</div>
<p class="mt-1.5 text-xs text-[#62706A] leading-relaxed line-clamp-2">
              Biskuit gabin renyah dengan isian fla susu yang lembut.
            </p>
</div>
<button class="w-full mt-1 bg-[#144133] hover:bg-[#0f3328] text-white text-xs font-semibold py-2.5 px-3 rounded-lg flex items-center justify-center gap-2 transition-colors active:scale-[0.98]" type="button">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="shopping-bag" class="lucide lucide-shopping-bag w-3.5 h-3.5"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg>
<span>Pesan</span>
</button>
</div>
</article>
<!-- Card 7: Nona Manis -->
<article class="bg-white rounded-2xl border border-[#E3E6DF] overflow-hidden shadow-sm hover:shadow-md transition-all duration-200 flex flex-col group">
<div class="relative w-full aspect-[16/10] overflow-hidden bg-emerald-50">
<img alt="Nona Manis" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCdXhznKiAPFZ-GwQYyfg46cqJ8bCWbYJn73Eit5W5dHjlnXJRK-Z2V_P6ncxjLfl8_F5zk2bh-mqWJUeeN7GRtz0pIFuoU6rfqb2rYnEYNzP40qaX6VppFQxqdekdCvpmlKydx0kWfMMNmMVSq_LMcJZT7GJk91EeZ3mMe0xhT9sRxUi26PvGupzT2_-BaiWJmXYD_6Ffu2WZJD_os69CpFftYLmCeSDSa-2HIlqCZ">
<span class="absolute top-2.5 left-2.5 bg-white/95 backdrop-blur-sm px-2.5 py-1 rounded-full text-[11px] font-semibold text-[#1C2924] flex items-center gap-1.5 shadow-sm border border-black/5">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="shopping-bag" class="lucide lucide-shopping-bag w-3 h-3 text-[#144133]"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg> Dapat Dipesan
          </span>
</div>
<div class="p-4 flex flex-col flex-1 justify-between gap-3">
<div>
<h3 class="font-bold text-base text-[#1C2924] group-hover:text-[#144133] transition-colors">Nona Manis</h3>
<div class="mt-0.5">
<span class="text-[#144133] font-extrabold text-sm sm:text-base">Rp3.000</span>
<span class="text-xs text-[#62706A] font-normal">/pcs</span>
</div>
<p class="mt-1.5 text-xs text-[#62706A] leading-relaxed line-clamp-2">
              Kue lembut dengan perpaduan santan dan aroma pandan.
            </p>
</div>
<button class="w-full mt-1 bg-[#144133] hover:bg-[#0f3328] text-white text-xs font-semibold py-2.5 px-3 rounded-lg flex items-center justify-center gap-2 transition-colors active:scale-[0.98]" type="button">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="shopping-bag" class="lucide lucide-shopping-bag w-3.5 h-3.5"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg>
<span>Pesan</span>
</button>
</div>
</article>
<!-- Card 8: Bolu Kukus -->
<article class="bg-white rounded-2xl border border-[#E3E6DF] overflow-hidden shadow-sm hover:shadow-md transition-all duration-200 flex flex-col group">
<div class="relative w-full aspect-[16/10] overflow-hidden bg-pink-50">
<img alt="Bolu Kukus" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD46Y17yaSrEBiKKgZm9U4zKonaV4lryX9qx807Aan5Ou_6OnXgTOBRErlbdJ40m6kD4409sqtbskkFjboZeys1nWSnF8m9o6vHB9bu3dYYD1kNGe-18WPaAu7UgpFL_LA-R_PPn-bq5kkKOzjNoOPtNGRBDg4aqho0rxWySdEh3Ed1CX54EgEMqfGrLndY728eFPHC8FMph1MygkEqBzQCvJCjcaECgdNpEn2b3O-_">
<span class="absolute top-2.5 left-2.5 bg-white/95 backdrop-blur-sm px-2.5 py-1 rounded-full text-[11px] font-semibold text-[#1C2924] flex items-center gap-1.5 shadow-sm border border-black/5">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="shopping-bag" class="lucide lucide-shopping-bag w-3 h-3 text-[#144133]"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg> Dapat Dipesan
          </span>
</div>
<div class="p-4 flex flex-col flex-1 justify-between gap-3">
<div>
<h3 class="font-bold text-base text-[#1C2924] group-hover:text-[#144133] transition-colors">Bolu Kukus</h3>
<div class="mt-0.5">
<span class="text-[#144133] font-extrabold text-sm sm:text-base">Rp3.000</span>
<span class="text-xs text-[#62706A] font-normal">/pcs</span>
</div>
<p class="mt-1.5 text-xs text-[#62706A] leading-relaxed line-clamp-2">
              Bolu kukus lembut dengan warna menarik dan rasa manis.
            </p>
</div>
<button class="w-full mt-1 bg-[#144133] hover:bg-[#0f3328] text-white text-xs font-semibold py-2.5 px-3 rounded-lg flex items-center justify-center gap-2 transition-colors active:scale-[0.98]" type="button">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="shopping-bag" class="lucide lucide-shopping-bag w-3.5 h-3.5"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg>
<span>Pesan</span>
</button>
</div>
</article>
<!-- Card 9: Onde-Onde -->
<article class="bg-white rounded-2xl border border-[#E3E6DF] overflow-hidden shadow-sm hover:shadow-md transition-all duration-200 flex flex-col group">
<div class="relative w-full aspect-[16/10] overflow-hidden bg-amber-50">
<img alt="Onde-Onde" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAwJ5yEkiHfVueQuULm1S2ML3AHhIBm8K_mBcDPd7djBxuRH04iN9wG-dMGDFUivd4vVivo8cUwgRwZ9qzKGJxnccVs2Z901EFSYEfZrXruOedhjNNnEWQx90Jxy5RdfRpB6xs5Gej8aRgF5uTxhLgSUIF4S5KLXKjWNXwiyZtQPQ84Dbe2F5wctVlUpMPNFx4TteC_5RrWlymdpaBy_U6F2hETFAzqVOdmUX55aHXS">
<span class="absolute top-2.5 left-2.5 bg-white/95 backdrop-blur-sm px-2.5 py-1 rounded-full text-[11px] font-semibold text-[#1C2924] flex items-center gap-1.5 shadow-sm border border-black/5">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="shopping-bag" class="lucide lucide-shopping-bag w-3 h-3 text-[#144133]"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg> Dapat Dipesan
          </span>
</div>
<div class="p-4 flex flex-col flex-1 justify-between gap-3">
<div>
<h3 class="font-bold text-base text-[#1C2924] group-hover:text-[#144133] transition-colors">Onde-Onde</h3>
<div class="mt-0.5">
<span class="text-[#144133] font-extrabold text-sm sm:text-base">Rp3.500</span>
<span class="text-xs text-[#62706A] font-normal">/pcs</span>
</div>
<p class="mt-1.5 text-xs text-[#62706A] leading-relaxed line-clamp-2">
              Kue kenyal dengan isian kacang hijau manis dan taburan wijen.
            </p>
</div>
<button class="w-full mt-1 bg-[#144133] hover:bg-[#0f3328] text-white text-xs font-semibold py-2.5 px-3 rounded-lg flex items-center justify-center gap-2 transition-colors active:scale-[0.98]" type="button">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="shopping-bag" class="lucide lucide-shopping-bag w-3.5 h-3.5"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg>
<span>Pesan</span>
</button>
</div>
</article>
<!-- Card 10: Kue Lapis -->
<article class="bg-white rounded-2xl border border-[#E3E6DF] overflow-hidden shadow-sm hover:shadow-md transition-all duration-200 flex flex-col group">
<div class="relative w-full aspect-[16/10] overflow-hidden bg-emerald-50">
<img alt="Kue Lapis" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDGX8CE8U8aek0BfcNxsKmvnRlI3OU_4b04r8s-zh0rBPA38bP4H-J6qaBp9090xNxdSu6HYs4hH0aIW6k7WMwrMts2y_5KafQMoxmfWZGcJUKG_t5C-PS8VvWocNnsyt2EBtm7Q4bgVgACEPcC_NuiqK6Zm2vVSoRazBKH9LhCUKodfxvcXfYS6AvD5LiaJCzu-naSleXT-j6Icim_EFre3AcxNbcWP2_PNHh6bKUu">
<span class="absolute top-2.5 left-2.5 bg-white/95 backdrop-blur-sm px-2.5 py-1 rounded-full text-[11px] font-semibold text-[#1C2924] flex items-center gap-1.5 shadow-sm border border-black/5">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="shopping-bag" class="lucide lucide-shopping-bag w-3 h-3 text-[#144133]"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg> Dapat Dipesan
          </span>
</div>
<div class="p-4 flex flex-col flex-1 justify-between gap-3">
<div>
<h3 class="font-bold text-base text-[#1C2924] group-hover:text-[#144133] transition-colors">Kue Lapis</h3>
<div class="mt-0.5">
<span class="text-[#144133] font-extrabold text-sm sm:text-base">Rp3.000</span>
<span class="text-xs text-[#62706A] font-normal">/pcs</span>
</div>
<p class="mt-1.5 text-xs text-[#62706A] leading-relaxed line-clamp-2">
              Kue tradisional dengan tekstur lembut dan rasa manis legit.
            </p>
</div>
<button class="w-full mt-1 bg-[#144133] hover:bg-[#0f3328] text-white text-xs font-semibold py-2.5 px-3 rounded-lg flex items-center justify-center gap-2 transition-colors active:scale-[0.98]" type="button">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="shopping-bag" class="lucide lucide-shopping-bag w-3.5 h-3.5"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg>
<span>Pesan</span>
</button>
</div>
</article>
<!-- Card 11: Bolu Pisang -->
<article class="bg-white rounded-2xl border border-[#E3E6DF] overflow-hidden shadow-sm hover:shadow-md transition-all duration-200 flex flex-col group">
<div class="relative w-full aspect-[16/10] overflow-hidden bg-amber-50">
<img alt="Bolu Pisang" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD7TbUNkAH7GOrdwXS-51VIF8WMTpdfxbG2zEBdcw_eyUFIFfHoE8__tFtJsrH8t_T2P6NCepqO9IWVnIQA09Kvn8QFsN2SdwN0bF4b89fVml-g8i0OSUoHHiRLAZi9RERrnbUUN0DKjYmiw8fQygoIcOzIy9OAqUoJCmlLBfvb9DmESUosFvfExEXupEQXD8vvoPuLMb4l_D_UPbZzLruTa4UK-DeWPy-OghDwx_Ll">
<span class="absolute top-2.5 left-2.5 bg-white/95 backdrop-blur-sm px-2.5 py-1 rounded-full text-[11px] font-semibold text-[#1C2924] flex items-center gap-1.5 shadow-sm border border-black/5">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="shopping-bag" class="lucide lucide-shopping-bag w-3 h-3 text-[#144133]"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg> Dapat Dipesan
          </span>
</div>
<div class="p-4 flex flex-col flex-1 justify-between gap-3">
<div>
<h3 class="font-bold text-base text-[#1C2924] group-hover:text-[#144133] transition-colors">Bolu Pisang</h3>
<div class="mt-0.5">
<span class="text-[#144133] font-extrabold text-sm sm:text-base">Rp4.000</span>
<span class="text-xs text-[#62706A] font-normal">/pcs</span>
</div>
<p class="mt-1.5 text-xs text-[#62706A] leading-relaxed line-clamp-2">
              Bolu lembut dengan aroma dan rasa pisang yang khas.
            </p>
</div>
<button class="w-full mt-1 bg-[#144133] hover:bg-[#0f3328] text-white text-xs font-semibold py-2.5 px-3 rounded-lg flex items-center justify-center gap-2 transition-colors active:scale-[0.98]" type="button">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="shopping-bag" class="lucide lucide-shopping-bag w-3.5 h-3.5"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg>
<span>Pesan</span>
</button>
</div>
</article>
<!-- Card 12: Klepon -->
<article class="bg-white rounded-2xl border border-[#E3E6DF] overflow-hidden shadow-sm hover:shadow-md transition-all duration-200 flex flex-col group">
<div class="relative w-full aspect-[16/10] overflow-hidden bg-emerald-50">
<img alt="Klepon" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBXL01u2xRAaasUOlK-KJi6wvaqtuSAY_jSOqPoOAnimp5kkmiprJxFmrXxAE9kZhN0XDjI5w1MxXwMi2yxDZ00YGwEZ5nFZUICmNf-dr9eG4BI-aemFTcLxYNLw1GsCMm7xWm3ZhEZBZuctCebQI5JLMNYORwXpUtpj5ajJjQLTQ9eEwsEfhxLIIEMmeo3_ZLacu2-erO-b4Pzf7ECiW3Jc3pIPydC3kEpGCRbTQts">
<span class="absolute top-2.5 left-2.5 bg-white/95 backdrop-blur-sm px-2.5 py-1 rounded-full text-[11px] font-semibold text-[#1C2924] flex items-center gap-1.5 shadow-sm border border-black/5">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="shopping-bag" class="lucide lucide-shopping-bag w-3 h-3 text-[#144133]"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg> Dapat Dipesan
          </span>
</div>
<div class="p-4 flex flex-col flex-1 justify-between gap-3">
<div>
<h3 class="font-bold text-base text-[#1C2924] group-hover:text-[#144133] transition-colors">Klepon</h3>
<div class="mt-0.5">
<span class="text-[#144133] font-extrabold text-sm sm:text-base">Rp3.000</span>
<span class="text-xs text-[#62706A] font-normal">/pcs</span>
</div>
<p class="mt-1.5 text-xs text-[#62706A] leading-relaxed line-clamp-2">
              Kue tradisional kenyal dengan isian gula merah dan taburan kelapa.
            </p>
</div>
<button class="w-full mt-1 bg-[#144133] hover:bg-[#0f3328] text-white text-xs font-semibold py-2.5 px-3 rounded-lg flex items-center justify-center gap-2 transition-colors active:scale-[0.98]" type="button">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="shopping-bag" class="lucide lucide-shopping-bag w-3.5 h-3.5"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg>
<span>Pesan</span>
</button>
</div>
</article>
</section>
<!-- END: ProductGrid -->
<!-- BEGIN: PaginationBar -->
<section class="flex items-center justify-center gap-2 pt-6 pb-2" data-purpose="pagination-controls">
<!-- First Page -->
<button aria-label="Halaman Pertama" class="w-9 h-9 rounded-full bg-white border border-[#E3E6DF] text-[#62706A] hover:border-[#144133] hover:text-[#144133] flex items-center justify-center transition-colors shadow-sm" type="button">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="chevrons-left" class="lucide lucide-chevrons-left w-4 h-4"><path d="m11 17-5-5 5-5"></path><path d="m18 17-5-5 5-5"></path></svg>
</button>
<!-- Previous Page -->
<button aria-label="Halaman Sebelumnya" class="w-9 h-9 rounded-full bg-white border border-[#E3E6DF] text-[#62706A] hover:border-[#144133] hover:text-[#144133] flex items-center justify-center transition-colors shadow-sm" type="button">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="chevron-left" class="lucide lucide-chevron-left w-4 h-4"><path d="m15 18-6-6 6-6"></path></svg>
</button>
<!-- Page 1 (Active) -->
<button aria-current="page" class="w-9 h-9 rounded-full bg-[#184C3A] text-white font-bold text-sm flex items-center justify-center shadow-sm" type="button">
        1
      </button>
<!-- Page 2 -->
<button class="w-9 h-9 rounded-full bg-white border border-[#E3E6DF] text-[#1C2924] hover:border-[#144133] hover:text-[#144133] font-semibold text-sm flex items-center justify-center transition-colors shadow-sm" type="button">
        2
      </button>
<!-- Page 3 -->
<button class="w-9 h-9 rounded-full bg-white border border-[#E3E6DF] text-[#1C2924] hover:border-[#144133] hover:text-[#144133] font-semibold text-sm flex items-center justify-center transition-colors shadow-sm" type="button">
        3
      </button>
<!-- Next Page -->
<button aria-label="Halaman Selanjutnya" class="w-9 h-9 rounded-full bg-white border border-[#E3E6DF] text-[#62706A] hover:border-[#144133] hover:text-[#144133] flex items-center justify-center transition-colors shadow-sm" type="button">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="chevron-right" class="lucide lucide-chevron-right w-4 h-4"><path d="m9 18 6-6-6-6"></path></svg>
</button>
<!-- Last Page -->
<button aria-label="Halaman Terakhir" class="w-9 h-9 rounded-full bg-white border border-[#E3E6DF] text-[#62706A] hover:border-[#144133] hover:text-[#144133] flex items-center justify-center transition-colors shadow-sm" type="button">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="chevrons-right" class="lucide lucide-chevrons-right w-4 h-4"><path d="m6 17 5-5-5-5"></path><path d="m13 17 5-5-5-5"></path></svg>
</button>
</section>
<!-- END: PaginationBar -->
<!-- BEGIN: ContactFooterBanner -->
<section class="bg-[#184C3A] text-white rounded-2xl md:rounded-3xl p-4 sm:p-5 md:px-8 md:py-5 flex flex-col md:flex-row items-center justify-between gap-4 shadow-sm" data-purpose="whatsapp-contact-cta">
<!-- Left: WhatsApp & Title Container -->
<div class="flex items-center gap-3.5 w-full md:w-auto">
<div class="w-10 h-10 rounded-full bg-emerald-800/60 border border-emerald-700/60 flex items-center justify-center text-white flex-shrink-0">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="message-circle" class="lucide lucide-message-circle w-5 h-5"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"></path></svg>
</div>
<span class="font-bold text-base md:text-lg whitespace-nowrap">Kontak Kami</span>
</div>
<!-- Center Divider & Description (Desktop) -->
<div class="hidden md:flex items-center gap-4 flex-1 border-l border-emerald-800/80 pl-6 ml-2">
<p class="text-xs lg:text-sm text-emerald-100/90 font-light">
          Hubungi kami untuk menanyakan ketersediaan, pemesanan, atau konsultasi kue.
        </p>
</div>
<!-- Mobile Description -->
<p class="block md:hidden text-xs text-center text-emerald-100/90 font-light">
        Hubungi kami untuk menanyakan ketersediaan, pemesanan, atau konsultasi kue.
      </p>
<!-- Right: WhatsApp Action Button -->
<a class="w-full md:w-auto px-6 py-2.5 bg-white text-[#184C3A] hover:bg-emerald-50 rounded-full font-bold text-xs sm:text-sm flex items-center justify-center gap-2.5 shadow-sm transition-all hover:scale-[1.02] active:scale-[0.98] flex-shrink-0" href="https://wa.me/" rel="noopener noreferrer" target="_blank">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="message-circle" class="lucide lucide-message-circle w-4 h-4 text-[#25D366]"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"></path></svg>
<span>Hubungi via WhatsApp</span>
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-right" class="lucide lucide-arrow-right w-4 h-4 ml-0.5"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
</a>
</section>
<!-- END: ContactFooterBanner -->
</main>
<!-- BEGIN: IconInitializerScript -->
<script src="../assets/js/pages/pelanggan-katalog.js"></script>
<!-- END: IconInitializerScript -->




</body></html>