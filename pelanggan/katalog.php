<?php
require __DIR__ . '/../app/public-catalog.php';

$search = publicSearch();
$categoryFilter = isset($_GET['kategori']) && is_string($_GET['kategori'])
    ? (filter_var($_GET['kategori'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null)
    : null;
$descending = ($_GET['urut'] ?? '') === 'za';
$categories = catalogCategories(true);
$results = publicCatalog(false, $search, $categoryFilter, $descending);
$pageCount = max(1, (int) ceil(count($results) / 12));
$page = min($pageCount, max(1, is_string($_GET['hal'] ?? null) ? (int) $_GET['hal'] : 1));
$products = array_slice($results, ($page - 1) * 12, 12);
$paginationUrl = static fn (int $number, bool $reverse): string => '?' . http_build_query([
    'q' => $search, 'kategori' => $categoryFilter, 'urut' => $reverse ? 'za' : 'az', 'hal' => $number,
]);
?>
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
<?php require __DIR__ . '/partials/customer-motion-assets.php'; ?>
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
<img data-customer-parallax alt="Kue Tradisional Platter" class="w-full h-full object-cover object-right md:object-center opacity-85" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAxG2A9Gq3S60iVCYPMV7fy1IHDJJQ1fxHUm7YAMIzwRj9DT_bvVLhhwMSMa8Xlx0nOAxCCRodpNvm_DVd2UWU0xbekt76Qvp46GhoNrRSr3_XWWJ8dpllIq5YylupvNMnJmsAXFrSngXDZmtG5W4LavFXJO_jndLT291ZI0JHZKa9dM5jB-_FWHUbw9X2yHPrxHQaANbsSDbD1tLeQsVcQDK48Z4y3sJVOpvnoxwbG">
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
<form method="get" class="relative w-full lg:w-72 flex-shrink-0">
<input type="hidden" name="kategori" value="<?= (int) $categoryFilter ?>">
<input type="hidden" name="urut" value="<?= $descending ? 'za' : 'az' ?>">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="search" class="lucide lucide-search absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-[#62706A]"><path d="m21 21-4.34-4.34"></path><circle cx="11" cy="11" r="8"></circle></svg>
<input class="w-full bg-[#EDEDEA] hover:bg-[#EAEAE6] focus:bg-white text-sm text-[#1C2924] placeholder-[#62706A]/80 pl-10 pr-4 py-2.5 rounded-full border border-transparent focus:border-[#144133]/20 focus:ring-0 transition-all outline-none" placeholder="Cari nama kue..." aria-label="Cari nama kue" name="q" maxlength="160" value="<?= escapeHtml($search) ?>" type="search">
</form>
<form method="get" class="relative w-full lg:w-64 flex-shrink-0" aria-label="Filter kategori">
<input type="hidden" name="q" value="<?= escapeHtml($search) ?>">
<input type="hidden" name="urut" value="<?= $descending ? 'za' : 'az' ?>">
<label class="sr-only" for="catalogCategory">Filter kategori kue</label>
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="list-filter" aria-hidden="true" class="lucide lucide-list-filter pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#62706A]"><path d="M3 6h18"></path><path d="M7 12h10"></path><path d="M10 18h4"></path></svg>
<select class="w-full appearance-none rounded-full border border-[#E3E6DF] bg-white py-2.5 pl-10 pr-10 text-sm font-semibold text-[#1C2924] shadow-sm transition-colors hover:border-[#144133] focus:border-[#144133] focus:outline-none focus:ring-2 focus:ring-[#144133]/15" id="catalogCategory" name="kategori" data-category-filter>
<option value="0" <?= $categoryFilter === null ? 'selected' : '' ?>>Semua Kue</option>
<?php foreach ($categories as $category): ?>
<option value="<?= (int) $category['id'] ?>" <?= $categoryFilter === (int) $category['id'] ? 'selected' : '' ?>><?= escapeHtml($category['name']) ?></option>
<?php endforeach; ?>
</select>
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="chevron-down" aria-hidden="true" class="lucide lucide-chevron-down pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#62706A]"><path d="m6 9 6 6 6-6"></path></svg>
</form>
</section>
<!-- END: FilterAndSearchSection -->
<!-- BEGIN: CatalogMetaBar -->
<section class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2 text-sm text-[#62706A] border-b border-[#E3E6DF] pb-3" data-purpose="results-meta">
<!-- Left: Total Counter & Description -->
<div class="flex items-center gap-2.5">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="grid" class="lucide lucide-grid w-4 h-4 text-[#144133]"><rect width="18" height="18" x="3" y="3" rx="2"></rect><path d="M3 9h18"></path><path d="M3 15h18"></path><path d="M9 3v18"></path><path d="M15 3v18"></path></svg>
<span class="font-bold text-[#1C2924]"><?= count($results) ?> Produk</span>
<span class="text-[#E3E6DF] font-light">|</span>
<span class="text-xs sm:text-sm text-[#62706A]">Menampilkan seluruh pilihan kue yang dapat dipesan.</span>
</div>
<!-- Right: Sorting Dropdown -->
<div class="flex items-center self-end sm:self-auto gap-1 text-xs sm:text-sm">
<a href="<?= escapeHtml($paginationUrl(1, !$descending)) ?>" class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-white border border-[#E3E6DF] hover:border-[#144133] text-[#1C2924] transition-colors">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-up-down" class="lucide lucide-arrow-up-down w-3.5 h-3.5 text-[#62706A]"><path d="m21 16-4 4-4-4"></path><path d="M17 20V4"></path><path d="m3 8 4-4 4 4"></path><path d="M7 4v16"></path></svg>
<span>Urutkan: <strong class="font-semibold text-[#144133]"><?= $descending ? 'Nama Z?A' : 'Nama A?Z' ?></strong></span>
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="chevron-down" class="lucide lucide-chevron-down w-3.5 h-3.5 text-[#62706A]"><path d="m6 9 6 6 6-6"></path></svg>
</a>
</div>
</section>
<!-- END: CatalogMetaBar -->
<!-- BEGIN: ProductGrid -->
<section class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5" data-purpose="product-catalog-grid">
<?php if (!$products): ?>
<p class="col-span-full py-10 text-center text-sm">Tidak ada produk pesanan yang cocok.</p>
<?php endif; ?>
<?php foreach ($products as $product): ?>
<article class="bg-white rounded-2xl border border-[#E3E6DF] overflow-hidden shadow-sm hover:shadow-md transition-all duration-200 flex flex-col group">
<div class="relative w-full aspect-[16/10] overflow-hidden bg-emerald-50">
<?php if ($photo = productPhotoUrl($product)): ?>
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" src="<?= escapeHtml($photo) ?>" alt="<?= escapeHtml($product['name']) ?>">
<?php else: ?>
<div class="grid h-full place-items-center text-xs text-gray-500">Foto belum tersedia</div>
<?php endif; ?>
<span class="absolute top-2.5 left-2.5 bg-white/95 backdrop-blur-sm px-2.5 py-1 rounded-full text-[11px] font-semibold text-[#1C2924] flex items-center gap-1.5 shadow-sm border border-black/5">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="shopping-bag" class="lucide lucide-shopping-bag w-3 h-3 text-[#144133]"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg> Dapat Dipesan
          </span>
</div>
<div class="p-4 flex flex-col flex-1 justify-between gap-3">
<div>
<h3 class="font-bold text-base text-[#1C2924] group-hover:text-[#144133] transition-colors"><?= escapeHtml($product['name']) ?></h3>
<div class="mt-0.5">
<span class="text-[#144133] font-extrabold text-sm sm:text-base"><?= rupiah($product['price']) ?></span>
<span class="text-xs text-[#62706A] font-normal">/<?= escapeHtml($product['unit']) ?></span>
</div>
<?php if ($product['description']): ?>
<p class="mt-1.5 text-xs text-[#62706A] leading-relaxed line-clamp-2"><?= escapeHtml($product['description']) ?></p>
<?php endif; ?>
</div>
<a href="form_pesanan.php" class="w-full mt-1 bg-[#144133] hover:bg-[#0f3328] text-white text-xs font-semibold py-2.5 px-3 rounded-lg flex items-center justify-center gap-2 transition-colors active:scale-[0.98]">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="shopping-bag" class="lucide lucide-shopping-bag w-3.5 h-3.5"><path d="M16 10a4 4 0 0 1-8 0"></path><path d="M3.103 6.034h17.794"></path><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"></path></svg>
<span>Pesan</span>
</a>
</div>
</article>
<?php endforeach; ?>
</section>
<!-- END: ProductGrid -->
<?php if ($pageCount > 1): ?>
<nav class="flex items-center justify-center gap-2 pt-2" aria-label="Halaman katalog">
  <?php if ($page > 1): ?><a class="rounded-full border border-[#E3E6DF] px-3 py-2 text-sm" href="<?= escapeHtml($paginationUrl($page - 1, $descending)) ?>">Sebelumnya</a><?php endif; ?>
  <span class="rounded-full bg-[#184C3A] px-4 py-2 text-sm font-bold text-white" aria-current="page"><?= $page ?> / <?= $pageCount ?></span>
  <?php if ($page < $pageCount): ?><a class="rounded-full border border-[#E3E6DF] px-3 py-2 text-sm" href="<?= escapeHtml($paginationUrl($page + 1, $descending)) ?>">Selanjutnya</a><?php endif; ?>
</nav>
<?php endif; ?>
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
