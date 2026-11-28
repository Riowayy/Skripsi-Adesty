<!DOCTYPE html><html lang="id"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Toko Berkat Ikhtiar - Kue Basah &amp; Pesanan</title>
<!-- Tailwind CSS CDN with Forms & Container Queries -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<!-- Google Fonts: Inter & Cormorant Garamond -->
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600&amp;display=swap" rel="stylesheet">
<!-- Tailwind Configuration -->
<script data-purpose="tailwind-config">
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              DEFAULT: '#184C3A',
              dark: '#12392c',
              light: '#246b52',
              cream: '#FBF9F4',
              softgreen: '#E8F5E9',
              accent: '#34A853'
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
<!-- Custom Styles for Precise Aesthetics -->
<link rel="stylesheet" href="../assets/css/pages/pelanggan-beranda.css">
<?php require __DIR__ . '/partials/customer-motion-assets.php'; ?>
</head>
<body class="min-h-screen bg-[#FDFEFE] flex flex-col items-center">
<!-- BEGIN: MainContainer -->
<div class="w-full max-w-[1440px] relative overflow-hidden bg-white shadow-xl min-h-screen flex flex-col">
<!-- BEGIN: HeroAndHeaderWrapper -->
<div class="relative w-full pb-20">
<!-- Ambient Visual Background: Kue Tampah Tradisional & Nature Overlay -->
<div class="absolute inset-0 z-0 h-[560px] overflow-hidden">
<!-- Background Image representation matching reference closely -->
<img data-customer-parallax alt="Aneka Kue Tradisional Toko Berkat Ikhtiar" class="w-full h-full object-cover object-center filter brightness-[0.82] contrast-[1.08] scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBW72UgABdTEqR4fcNa5-_Do9N3l_hosJBX5mhGzaGLGd0o1xefZ8mwKRW8YN2Qwqfz1H3L2k9Z-Oh3iMcXDXfxiv7qOTMNQjG9DrI-p4yusKWkP2_98cJL1Q3GagZn4Xfr7pBEvePpzegQfxK8fxe-vFQq-Iyo0SiRONX5rEiN6spNSutLwEhvbIuaPHrEkW5NYjgWLW-QNU0xzp29h5lutlaVnBSG48sbs9UHZYf7">
<!-- Atmospheric Vignette Gradient Layer -->
<div class="absolute inset-0 bg-gradient-to-b from-black/40 via-emerald-950/30 to-[#FDFEFE]"></div>
</div>
<!-- BEGIN: NavigationBar -->
<header class="relative z-30 pt-6 px-8 max-w-6xl mx-auto" data-purpose="site-navigation">
<?php
$activePage = 'beranda';
require __DIR__ . '/partials/navbar.php';
?>
</header>
<!-- END: NavigationBar -->
<!-- BEGIN: HeroContent -->
<section class="relative z-20 pt-14 pb-16 text-center px-4 max-w-4xl mx-auto" data-purpose="hero-section">
<!-- Decorative Overline Subheading -->
<div class="inline-flex items-center justify-center gap-2 mb-2 text-white/90 text-[11px] font-semibold tracking-[0.25em] uppercase">
<span class="w-8 h-[1px] bg-white/70"></span>
          KUE BASAH &amp; PESANAN
          <span class="w-8 h-[1px] bg-white/70"></span>
</div>
<!-- Hero Title -->
<h2 class="text-4xl md:text-5xl lg:text-[54px] font-serif font-bold text-white tracking-normal drop-shadow-md mb-3 leading-tight">
          Toko Berkat Ikhtiar
        </h2>
<!-- Hero Supporting Description -->
<p class="text-sm md:text-base text-emerald-50/95 max-w-xl mx-auto font-normal leading-relaxed mb-7 drop-shadow-sm">
          Aneka kue rumahan yang lezat, segar, dan cocok untuk berbagai kebutuhan Anda.
        </p>
<!-- CTA Action Buttons -->
<div class="flex flex-wrap items-center justify-center gap-3.5">
<!-- CTA 1: Katalog -->
<a class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-brand hover:bg-brand-dark text-white text-xs font-semibold tracking-wide transition-all duration-200 shadow-lg hover:shadow-xl border border-emerald-700/60" href="#katalog">
<!-- Catalog icon -->
<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
            Lihat Katalog Kue
          </a>
<!-- CTA 2: Kue Hari Ini -->
<a class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-white hover:bg-gray-50 text-brand text-xs font-semibold tracking-wide transition-all duration-200 shadow-md hover:shadow-lg" href="kue_harian.php">
<!-- Calendar/Shop icon -->
<svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
            Kue Hari Ini
          </a>
</div>
</section>
<!-- END: HeroContent -->
</div>
<!-- END: HeroAndHeaderWrapper -->
<!-- BEGIN: OperatingHoursFloatingBar -->
<div class="relative z-30 -mt-16 px-4 w-full max-w-4xl mx-auto" data-purpose="operating-hours">
<div class="bg-white rounded-full py-3.5 px-6 md:px-8 border border-gray-100 shadow-floating flex flex-wrap items-center justify-between gap-4">
<!-- Left: Clock Icon with Sunburst Accent -->
<div class="flex items-center gap-3.5">
<div class="relative flex items-center justify-center">
<!-- Subtle Sun Rays decorative markers -->
<span class="absolute -left-2.5 -top-1 text-amber-400 font-bold text-xs select-none">
<svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
<path d="M12 2v3m0 14v3M4.22 4.22l2.12 2.12m11.32 11.32l2.12 2.12M2 12h3m14 0h3M4.22 19.78l2.12-2.12m11.32-11.32l2.12-2.12"></path>
</svg>
</span>
<!-- Circular green background for clock -->
<div class="w-12 h-12 rounded-full bg-[#EBF7ED] flex items-center justify-center text-emerald-800 border border-emerald-100">
<svg class="w-6 h-6 stroke-[2.2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
<circle cx="12" cy="12" r="10"></circle>
<path d="M12 6v6l4 2" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
</div>
</div>
<!-- Middle Details: Jam Operasional -->
<div>
<span class="block text-[11px] font-medium text-gray-500 uppercase tracking-wider leading-tight">Jam Operasional</span>
<span class="text-lg md:text-xl font-bold text-gray-900 tracking-tight">07.00 – 13.00 WITA</span>
</div>
</div>
<!-- Right: Status Badge -->
<div class="flex items-center">
<span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-[#EBF7ED] text-emerald-800 text-xs font-semibold border border-emerald-100/80">
<span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
            Jam operasional biasa
          </span>
</div>
</div>
</div>
<!-- END: OperatingHoursFloatingBar -->
<!-- BEGIN: MainContentSection -->
<main class="flex-grow pt-10 pb-12 px-6 md:px-12 max-w-7xl mx-auto w-full">
<!-- BEGIN: CatalogHeader -->
<section class="w-full bg-[#FCFBF7] border border-[#E6E7E2] rounded-2xl p-6 md:p-7 mb-10 shadow-sm relative overflow-hidden flex flex-col lg:flex-row items-center justify-between gap-6" data-purpose="about-store-banner"><div class="flex-1 flex flex-col justify-center z-10"><div class="flex items-center gap-2 mb-2"><span class="w-5 h-[2px] bg-[#184C3A] inline-block"></span><span class="text-xs font-bold text-[#184C3A] tracking-wider uppercase">TENTANG TOKO</span></div><h3 class="text-2xl md:text-3xl lg:text-4xl font-serif font-bold text-[#184C3A] leading-snug mb-3 tracking-tight">Aneka Kue untuk Hari-Hari dan Momen Anda</h3><p class="text-sm text-gray-700 leading-relaxed max-w-xl mb-6 font-normal">Selamat datang di Toko Berkat Ikhtiar. Kami menyediakan aneka kue dan jajanan pasar untuk penjualan harian serta menerima pesanan kue sesuai kebutuhan pelanggan. Melalui website ini, Anda dapat melihat pilihan kue, mengetahui ketersediaan hari ini, dan mengajukan pesanan dengan lebih mudah.</p><div class="flex flex-wrap items-center gap-2.5 sm:gap-3"><div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#EBF7ED] border border-emerald-200/60 text-[#184C3A] text-xs font-semibold shadow-sm"><svg class="w-4 h-4 text-emerald-700 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg><span>Kue Harian</span></div><div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#EBF7ED] border border-emerald-200/60 text-[#184C3A] text-xs font-semibold shadow-sm"><svg class="w-4 h-4 text-emerald-700 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg><span>Pilihan Katalog</span></div><div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#EBF7ED] border border-emerald-200/60 text-[#184C3A] text-xs font-semibold shadow-sm"><svg class="w-4 h-4 text-emerald-700 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg><span>Pengajuan Pesanan</span></div></div></div><div class="relative w-full lg:w-[480px] h-64 sm:h-72 rounded-2xl overflow-hidden flex-shrink-0 shadow-md border border-black/5 group"><img src="https://lh3.googleusercontent.com/aida-public/AB6AXuBuEGfyvklt91Oy_hG7EBIJZ5jGjgj36t0woY4q45S6k5diVLm5AiiaO2eO8JneZEaymtl7Ze1DvZqzXBxvdggW9MH4Nt8NGgOxBjaGA9uBDVnucjoHeJuEd30cnakP_l2ccK35ROZr5KFGAxdZB5w5as2ZPtBoJ6Zh3EcG5oRXY47tIgX2EPQs0XG-908nGI7laHKnzOBNQlPxurh4bg2o64krEqcq7A515CXboGlU" alt="Aneka Kue Tradisional Toko Berkat Ikhtiar di Tampah Bambu" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500 rounded-2xl"></div></section><div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4" id="katalog">
<div class="flex items-start gap-3">
<div class="w-9 h-9 rounded-full bg-emerald-100/80 text-emerald-800 flex items-center justify-center flex-shrink-0 mt-0.5">
<svg class="w-5 h-5 text-emerald-800" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
</div>
<div>
<h3 class="text-2xl font-bold text-gray-900 tracking-tight leading-none mb-1.5">Katalog Kue</h3>
<p class="text-xs md:text-sm text-gray-500 font-normal">
              Jelajahi pilihan kue yang dapat dibuat dan dipesan sesuai kebutuhan Anda.
            </p>
</div>
</div>
<a class="inline-flex items-center gap-1 text-xs md:text-sm font-bold text-brand hover:text-brand-dark transition-colors self-start md:self-auto" href="katalog.php">
          Lihat Semua Kue
          <svg class="w-4 h-4 ml-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
<path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
</a>
</div>
<!-- END: CatalogHeader -->
<!-- BEGIN: ProductGrid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10" data-purpose="product-list">
<!-- Product Card 1: Putu Ayu -->
<div class="bg-white rounded-2xl border border-gray-100 shadow-soft-card overflow-hidden flex flex-col transition-all duration-300 hover:-translate-y-1 hover:shadow-md">
<div class="relative h-44 w-full overflow-hidden bg-gray-50">
<!-- Badge Dapat Dipesan -->
<div class="absolute top-2.5 left-2.5 z-10 bg-white/90 backdrop-blur-sm text-gray-800 text-[10px] font-semibold px-2.5 py-1 rounded-full flex items-center gap-1 shadow-sm border border-black/5">
<svg class="w-3 h-3 text-emerald-800" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
              Dapat Dipesan
            </div>
<img alt="Kue Putu Ayu" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-300" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDATQoETWCfMr-3xKdZsXcQBE1U-z-zPkM5gPSoTLjBy1zRQsGJt7YKOgTANY9fiI0qURsmof9__hvdIKyC2QkEceb6MyFV64aF54mVYqhrwz0Yj3-A7qldr_WyhJdrJ9pHdQp1P73_aCH0XwP5gM8tAX_MSOgnMYoiXfqE6UpgiP72QwBBi00bMditcTpMoWVSD3zyVaYlMuWOWlPpMaYfk00hfnOt21GOzv5wQMKk">
</div>
<div class="p-4 flex flex-col flex-grow justify-between">
<div class="mb-3">
<h4 class="font-bold text-gray-900 text-sm mb-1">Putu Ayu</h4>
<div class="flex items-baseline gap-1">
<span class="text-sm font-extrabold text-brand">Rp3.000</span>
<span class="text-[11px] text-gray-400 font-medium">/pcs</span>
</div>
</div>
<button class="w-full py-2 bg-brand hover:bg-brand-dark text-white text-xs font-semibold rounded-lg flex items-center justify-center gap-1.5 transition-colors shadow-sm">
<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
              Pesan
            </button>
</div>
</div>
<!-- Product Card 2: Risoles -->
<div class="bg-white rounded-2xl border border-gray-100 shadow-soft-card overflow-hidden flex flex-col transition-all duration-300 hover:-translate-y-1 hover:shadow-md">
<div class="relative h-44 w-full overflow-hidden bg-gray-50">
<!-- Badge Dapat Dipesan -->
<div class="absolute top-2.5 left-2.5 z-10 bg-white/90 backdrop-blur-sm text-gray-800 text-[10px] font-semibold px-2.5 py-1 rounded-full flex items-center gap-1 shadow-sm border border-black/5">
<svg class="w-3 h-3 text-emerald-800" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
              Dapat Dipesan
            </div>
<img alt="Risoles" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-300" src="https://lh3.googleusercontent.com/aida-public/AB6AXuA-vkF-LONqYC_pxnxigW7EFJyqloX_0-dkNec7gYo8zVflf6RpMZoO2ueDys-sxlXPiweBsqkLsX9jtN6CfClXOm9D29cR3MGy8KZ1BHIPpcklcAzNUvg5HDiF9d4qs0USu0_P-cs8GbFdHJtPm8N_FqRY7qhVSXFSPQdYgEwN2r9tcZ7JwQIgvBRSU-e5O-EVU2vVuCxnHFIW2FRGXB-M4lHW0uXgwVx9ogPthA5r">
</div>
<div class="p-4 flex flex-col flex-grow justify-between">
<div class="mb-3">
<h4 class="font-bold text-gray-900 text-sm mb-1">Risoles</h4>
<div class="flex items-baseline gap-1">
<span class="text-sm font-extrabold text-brand">Rp4.000</span>
<span class="text-[11px] text-gray-400 font-medium">/pcs</span>
</div>
</div>
<button class="w-full py-2 bg-brand hover:bg-brand-dark text-white text-xs font-semibold rounded-lg flex items-center justify-center gap-1.5 transition-colors shadow-sm">
<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
              Pesan
            </button>
</div>
</div>
<!-- Product Card 3: Pastel -->
<div class="bg-white rounded-2xl border border-gray-100 shadow-soft-card overflow-hidden flex flex-col transition-all duration-300 hover:-translate-y-1 hover:shadow-md">
<div class="relative h-44 w-full overflow-hidden bg-gray-50">
<!-- Badge Dapat Dipesan -->
<div class="absolute top-2.5 left-2.5 z-10 bg-white/90 backdrop-blur-sm text-gray-800 text-[10px] font-semibold px-2.5 py-1 rounded-full flex items-center gap-1 shadow-sm border border-black/5">
<svg class="w-3 h-3 text-emerald-800" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
              Dapat Dipesan
            </div>
<img alt="Pastel" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-300" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAyk6r8xY9PpHf1UYa4aXkptv3iJxWgo54OxIwV6BgaHgdVclUzaVsL-BVdVrvBDQxqgQvi-a-adMamgN-jIawCaXBEasGuqKbZbVqpP7oCgdQu5owdDQmmOkBhppnEkAi_C-X6HgnE0qV49s4fUOuGbhCx8Xa9SMXDhs79Oj6Z0ThAK7OAECgn6zRaNFBc1BZsxpzeYnW60cFHYD9HWEXkqNJKpcolcGxxP7tSmKn30mxKPi75B2OJIA">
</div>
<div class="p-4 flex flex-col flex-grow justify-between">
<div class="mb-3">
<h4 class="font-bold text-gray-900 text-sm mb-1">Pastel</h4>
<div class="flex items-baseline gap-1">
<span class="text-sm font-extrabold text-brand">Rp3.500</span>
<span class="text-[11px] text-gray-400 font-medium">/pcs</span>
</div>
</div>
<button class="w-full py-2 bg-brand hover:bg-brand-dark text-white text-xs font-semibold rounded-lg flex items-center justify-center gap-1.5 transition-colors shadow-sm">
<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
              Pesan
            </button>
</div>
</div>
<!-- Product Card 4: Bolu Gulung -->
<div class="bg-white rounded-2xl border border-gray-100 shadow-soft-card overflow-hidden flex flex-col transition-all duration-300 hover:-translate-y-1 hover:shadow-md">
<div class="relative h-44 w-full overflow-hidden bg-gray-50">
<!-- Badge Dapat Dipesan -->
<div class="absolute top-2.5 left-2.5 z-10 bg-white/90 backdrop-blur-sm text-gray-800 text-[10px] font-semibold px-2.5 py-1 rounded-full flex items-center gap-1 shadow-sm border border-black/5">
<svg class="w-3 h-3 text-emerald-800" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
              Dapat Dipesan
            </div>
<img alt="Bolu Gulung Toko Berkat Ikhtiar" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-300" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAWyBMzCINe4vJx-2oI614Q45WQv0L3rO6O7soMZbwp6KOs8sLNUj8XNJj9-Yo0N5N6XWrFPwPE0eNzUTMmaI9-dbNYeOCDOOvWNkMe01BVH0Iw9Mo8e_DevFnPCHZAQA0uiwZkgrySCXPlanxCLW-pYNDrzVwEs0dALXm02IRG31EO0OuAN6U6ERGO-ixsCBaSpuvspCLCrfGDbJ1xHVGYDLSyZ0MGBG7UgvGq56DO">
</div>
<div class="p-4 flex flex-col flex-grow justify-between">
<div class="mb-3">
<h4 class="font-bold text-gray-900 text-sm mb-1">Bolu Gulung</h4>
<div class="flex items-baseline gap-1">
<span class="text-sm font-extrabold text-brand">Rp25.000</span>
<span class="text-[11px] text-gray-400 font-medium">/roll</span>
</div>
</div>
<button class="w-full py-2 bg-brand hover:bg-brand-dark text-white text-xs font-semibold rounded-lg flex items-center justify-center gap-1.5 transition-colors shadow-sm">
<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
              Pesan
            </button>
</div>
</div>
</div>
<!-- END: ProductGrid -->
<!-- BEGIN: StoreAddressSection -->
<section class="bg-[#FBFBFB] border border-gray-100/90 rounded-2xl p-6 md:p-8 mb-6 shadow-sm flex flex-col md:flex-row items-center justify-between gap-6" data-purpose="store-address">
<!-- Left: Address Details -->
<div class="flex items-start gap-4 max-w-xl">
<div class="w-10 h-10 rounded-full bg-[#EBF7ED] text-emerald-800 flex items-center justify-center flex-shrink-0 mt-0.5 border border-emerald-100">
<svg class="w-5 h-5 text-emerald-800" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" stroke-linecap="round" stroke-linejoin="round"></path>
<path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
</div>
<div>
<h4 class="text-base font-bold text-gray-900 mb-1">Alamat Toko</h4>
<p class="text-xs md:text-sm text-gray-600 leading-relaxed mb-3">
              Batu Piring, Kecamatan Paringin Selatan, Kabupaten Balangan, Kalimantan Selatan, Indonesia.
            </p>
<a class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-[#EBF7ED] hover:bg-emerald-100 text-brand text-xs font-semibold transition-colors border border-emerald-200/60" href="#">
<!-- Navigation Paper Airplane Icon -->
<svg class="w-3.5 h-3.5 transform -rotate-45" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
              Petunjuk Arah
            </a>
</div>
</div>
<!-- Right: Storefront Illustration Vector Badge -->
<div class="w-48 h-28 flex-shrink-0 flex items-center justify-center relative">
<!-- Stylized Bakery Building Graphic -->
<svg class="w-full h-full" fill="none" viewBox="0 0 200 120" xmlns="http://www.w3.org/2000/svg">
<!-- Decorative Leaves -->
<path d="M40 90C35 75 42 60 48 55C50 65 48 80 40 90Z" fill="#84CC16"></path>
<path d="M160 90C165 75 158 60 152 55C150 65 152 80 160 90Z" fill="#84CC16"></path>
<!-- Shop Body -->
<rect fill="#E2E8F0" height="55" rx="3" width="90" x="55" y="45"></rect>
<!-- Roof / Awning Striped -->
<path d="M48 45H152L146 25H54L48 45Z" fill="#184C3A"></path>
<path d="M54 25L48 45H62L66 25H54Z" fill="#FFFFFF" fill-opacity="0.9"></path>
<path d="M78 25L76 45H90L90 25H78Z" fill="#FFFFFF" fill-opacity="0.9"></path>
<path d="M102 25L104 45H118L114 25H102Z" fill="#FFFFFF" fill-opacity="0.9"></path>
<path d="M130 25L132 45H146L140 25H130Z" fill="#FFFFFF" fill-opacity="0.9"></path>
<!-- Door -->
<rect fill="#D97706" height="40" rx="1.5" width="22" x="105" y="60"></rect>
<circle cx="110" cy="80" fill="#FEF3C7" r="1.5"></circle>
<!-- Window with Glass reflections -->
<rect fill="#BAE6FD" height="24" rx="2" stroke="#94A3B8" stroke-width="1.5" width="26" x="67" y="60"></rect>
<line stroke="#94A3B8" stroke-width="1.5" x1="80" x2="80" y1="60" y2="84"></line>
<line stroke="#94A3B8" stroke-width="1.5" x1="67" x2="93" y1="72" y2="72"></line>
<!-- Ground Base Line -->
<rect fill="#CBD5E1" height="3" rx="1.5" width="116" x="42" y="99"></rect>
</svg>
</div>
</section>
<!-- END: StoreAddressSection -->
<!-- BEGIN: WhatsAppContactBanner -->
<section class="bg-brand rounded-2xl py-4 px-6 md:px-8 text-white shadow-md flex flex-col md:flex-row items-center justify-between gap-4" data-purpose="contact-banner">
<!-- Left Title and Icon -->
<div class="flex items-center gap-3">
<div class="w-9 h-9 rounded-xl bg-emerald-500/20 flex items-center justify-center text-emerald-300 border border-emerald-400/30">
<!-- WhatsApp Chat Bubble Icon -->
<svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
<path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2M12.05 3.67C14.25 3.67 16.31 4.53 17.87 6.09C19.42 7.65 20.28 9.72 20.28 11.92C20.28 16.46 16.58 20.15 12.04 20.15C10.56 20.15 9.11 19.76 7.85 19L7.55 18.83L4.43 19.65L5.26 16.61L5.06 16.29C4.24 15 3.8 13.47 3.8 11.91C3.81 7.37 7.5 3.67 12.05 3.67Z"></path>
</svg>
</div>
<h4 class="text-base font-bold tracking-tight">Kontak Kami</h4>
</div>
<!-- Middle Vertical Divider & Description -->
<div class="hidden md:flex items-center gap-6 flex-1 px-6">
<div class="w-[1px] h-8 bg-white/20"></div>
<p class="text-xs text-emerald-100 font-normal leading-relaxed">
            Hubungi kami untuk menanyakan ketersediaan, pemesanan, atau konsultasi kue.
          </p>
</div>
<!-- Mobile description fallback -->
<p class="md:hidden text-center text-xs text-emerald-100">
          Hubungi kami untuk menanyakan ketersediaan, pemesanan, atau konsultasi kue.
        </p>
<!-- Right: WhatsApp Action Button -->
<a class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white hover:bg-gray-100 text-brand text-xs font-bold transition-all shadow-md flex-shrink-0" href="https://wa.me/" rel="noopener noreferrer" target="_blank">
<!-- WhatsApp Icon -->
<svg class="w-4 h-4 fill-emerald-600" viewBox="0 0 24 24">
<path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2M12.05 3.67C14.25 3.67 16.31 4.53 17.87 6.09C19.42 7.65 20.28 9.72 20.28 11.92C20.28 16.46 16.58 20.15 12.04 20.15C10.56 20.15 9.11 19.76 7.85 19L7.55 18.83L4.43 19.65L5.26 16.61L5.06 16.29C4.24 15 3.8 13.47 3.8 11.91C3.81 7.37 7.5 3.67 12.05 3.67Z"></path>
</svg>
          Hubungi via WhatsApp
          <svg class="w-3.5 h-3.5 ml-0.5 text-brand" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
<path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
</a>
</section>
<!-- END: WhatsAppContactBanner -->
</main>
<!-- END: MainContentSection -->
</div>
<!-- END: MainContainer -->


</body></html>
