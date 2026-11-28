<?php
require __DIR__ . '/../app/public-catalog.php';

$search = publicSearch();
$products = publicCatalog(true, $search);
$allToday = $search === '' ? $products : publicCatalog(true, '');
$available = count(array_filter($allToday, static fn ($product) => (int) $product['quantity_remaining'] > 0));
$totalQuantity = array_sum(array_column($allToday, 'quantity_remaining'));
?>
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
<?php require __DIR__ . '/partials/customer-motion-assets.php'; ?>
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
<section class="relative w-full h-[220px] rounded-2xl overflow-hidden mb-7 bg-[#0B3D2B] shadow-sm" data-purpose="hero-banner"><!-- Background Image Container -->
<div class="absolute inset-0 w-full h-full overflow-hidden pointer-events-none">
  <img data-customer-parallax alt="Aneka Kue Tradisional Jajanan Pasar di Atas Tampah Bambu" class="w-full h-full object-cover object-right" src="https://lh3.googleusercontent.com/aida/ALJJyrAvPofCYzcZI8deIkx2yXZyTE7sFBpkfReM-jnSEVL_Zl866VsGttiOwTaU9d4DIfSJxTT8LSi53y6xMaPfe2ltYe_H4w6OTRr3k76uQ4hNvjV_b2jcMrY8xoQ_I_lJJ_Ktvn1ozJ0DIGxt4mbR9ZZmWpzdwmfJF_DqjKnQO_EyNEi9N1rDkBXlkMZ8gZvsu8K6F-6ZRf5xOitjzsBX8xNtY">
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
<form method="get" class="relative w-full max-w-md">
<span class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-[#7A8B83]">
<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
<path d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
</span>
<input class="w-full pl-11 pr-5 py-2.5 bg-[#F6F7F5] border border-brand-border/70 rounded-full text-sm placeholder-[#7E8F87] focus:outline-none focus:ring-2 focus:ring-brand-dark/20 focus:border-brand-dark bg-opacity-70 transition-all text-brand-text" placeholder="Cari nama kue hari ini..." aria-label="Cari nama kue hari ini" name="q" maxlength="160" value="<?= escapeHtml($search) ?>" type="search">
</form>
<!-- Availability & Stock Disclaimer -->
<div class="flex items-center space-x-4 text-sm">
<!-- Count badge with icon -->
<div class="flex items-center space-x-2 text-brand-text font-bold">
<svg class="w-4 h-4 text-brand-dark" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span><?= $available ?> Jenis Tersedia</span>
</div>
<span class="text-brand-border font-light select-none">|</span>
<!-- Info Notice -->
<div class="flex items-center space-x-1.5 text-[#657770]">
<svg class="w-4 h-4 text-[#8C9E96]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<circle cx="12" cy="12" r="9"></circle>
<path d="M12 8v4m0 4h.01" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span class="text-[13px] font-normal">Total stok tercatat: <?= $totalQuantity ?></span>
</div>
</div>
</section>
<!-- END: SearchAndInfoToolbar -->
<!-- BEGIN: ProductCatalogGrid -->
<!-- 4 Columns x 2 Rows = 8 Product Cards Grid -->
<main class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" data-purpose="product-catalog-grid">
<?php if (!$products): ?>
<p class="col-span-full py-10 text-center text-sm">Belum ada stok harian tercatat yang cocok.</p>
<?php endif; ?>
<?php foreach ($products as $product): ?>
<article class="bg-white rounded-2xl border border-brand-border/70 p-3.5 shadow-[0_2px_10px_rgba(0,0,0,0.03)] hover:shadow-md transition-shadow flex flex-col justify-between">
<div>
<!-- Thumbnail Container with Status Pill -->
<div class="relative w-full aspect-[16/10.5] rounded-xl overflow-hidden mb-3.5 bg-neutral-100">
<?php if ($photo = productPhotoUrl($product)): ?>
<img class="w-full h-full object-cover" src="<?= escapeHtml($photo) ?>" alt="<?= escapeHtml($product['name']) ?>">
<?php else: ?>
<div class="grid h-full place-items-center text-xs text-gray-500">Foto belum tersedia</div>
<?php endif; ?>
<div class="absolute top-2.5 left-2.5 bg-white/95 backdrop-blur-sm px-2.5 py-1 rounded-full flex items-center space-x-1.5 shadow-sm">
<svg class="w-3.5 h-3.5 text-emerald-600 font-bold" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
<path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span class="text-[11px] font-semibold text-brand-dark"><?= (int) $product['quantity_remaining'] > 0 ? 'Tersedia' : 'Habis' ?></span>
</div>
</div>
<h3 class="font-bold text-[16px] text-brand-text tracking-tight mb-1.5"><?= escapeHtml($product['name']) ?></h3>
</div>
<div class="mt-2">
<!-- Price & Stock Row -->
<div class="flex items-center justify-between text-xs mb-3.5">
<div>
<span class="text-[16px] font-bold text-brand-dark"><?= rupiah($product['price']) ?></span>
<span class="text-[#788880] text-[13px]">/<?= escapeHtml($product['unit']) ?></span>
</div>
<div class="flex items-center space-x-1 text-[#657770]">
<svg class="w-3.5 h-3.5 text-[#889B92]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span class="font-medium text-[12px]">Stok: <?= (int) $product['quantity_remaining'] ?> <?= escapeHtml($product['unit']) ?></span>
</div>
</div>
<!-- Order Button -->
<?php if ($product['is_orderable']): ?>
<a href="form_pesanan.php" class="w-full bg-brand-dark hover:bg-brand-forest text-white py-2.5 rounded-[10px] font-semibold text-xs flex items-center justify-center space-x-2 transition-colors shadow-sm">
<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span>Pesan</span>
</a>
<?php else: ?>
<button class="w-full bg-brand-dark hover:bg-brand-forest text-white py-2.5 rounded-[10px] font-semibold text-xs flex items-center justify-center space-x-2 transition-colors shadow-sm disabled:opacity-60" type="button" disabled>
<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
<path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span>Pesan</span>
</button>
<?php endif; ?>
</div>
</article>
<?php endforeach; ?>
</main>
<!-- END: ProductCatalogGrid -->
</div>
<!-- END: MainContainer -->




</body></html>
