<?php
$menuItems = [
    'beranda' => ['Beranda', 'dashboard_pelanggan.php'],
    'kue-hari-ini' => ['Kue Hari Ini', 'kue_harian.php'],
    'pesanan' => ['Pesanan', 'form_pesanan.php'],
];
$currentPage = $activePage ?? '';
$activeSection = $currentPage === 'katalog' ? 'beranda' : $currentPage;
$menuDisplay = $currentPage === 'kue-hari-ini' ? 'flex' : 'hidden md:flex';
?>
<nav aria-label="Navigasi pelanggan" class="bg-white/95 backdrop-blur-md px-6 py-2.5 rounded-full shadow-lg flex items-center justify-between border border-white/60 max-md:flex-wrap max-md:gap-y-2">
    <a href="dashboard_pelanggan.php" class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-full bg-emerald-50 flex items-center justify-center text-[#184C3A] border border-emerald-100 flex-shrink-0">
            <svg aria-hidden="true" class="w-6 h-6 text-emerald-800" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </div>
        <div>
            <h1 class="text-sm font-bold text-gray-900 leading-tight tracking-tight">Toko Berkat Ikhtiar</h1>
            <p class="text-[11px] font-medium text-gray-500">Kue Basah &amp; Pesanan</p>
        </div>
    </a>

    <div class="<?= $menuDisplay ?> items-center gap-1 max-md:order-last max-md:w-full max-md:flex-wrap max-md:justify-center">
        <?php foreach ($menuItems as $page => [$label, $href]): ?>
            <?php
            $isActive = $activeSection === $page;
            $stateClasses = $isActive
                ? 'bg-[#EBF7ED] text-[#184C3A] font-bold shadow-sm'
                : 'text-gray-700 hover:text-[#184C3A] font-semibold';
            ?>
            <a class="px-5 py-1.5 rounded-full text-xs tracking-wide transition-all max-md:px-2 <?= $stateClasses ?>"
               href="<?= $href ?>"<?php if ($isActive): ?> aria-current="<?= $page === $currentPage ? 'page' : 'location' ?>"<?php endif; ?>>
                <?= $label ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="flex items-center">
        <button type="button" aria-label="Cari Kue" class="w-9 h-9 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-600 flex items-center justify-center transition-colors">
            <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </button>
    </div>
</nav>
