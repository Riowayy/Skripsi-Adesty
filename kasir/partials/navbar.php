<?php
$items = [
    'penjualan' => ['bt_input_penjualan.php', 'Penjualan', 'shopping_cart'],
    'pesanan' => ['pesanan_harian.php', 'Pesanan', 'receipt_long'],
];
?>
<nav aria-label="Navigasi kasir" class="kasir-nav fixed bottom-0 left-0 right-0 z-50 flex justify-center pb-4 pt-2 pointer-events-none px-4">
    <div class="pointer-events-auto bg-[#184C3A] text-white shadow-2xl rounded-2xl p-1.5 flex items-center gap-2 border border-[#235845]/50 backdrop-blur-md">
        <?php foreach ($items as $page => [$href, $label, $icon]): ?>
            <?php
            $isActive = ($activePage ?? '') === $page;
            $stateClasses = $isActive
                ? 'bg-[#F4F0E8] text-[#184C3A] font-semibold shadow-sm'
                : 'text-white/90 hover:text-white hover:bg-[#235845] font-medium';
            ?>
            <a href="<?= $href ?>"<?php if ($isActive): ?> aria-current="page"<?php endif; ?>
               class="text-sm rounded-xl px-5 py-2.5 flex items-center gap-2.5 transition-all <?= $stateClasses ?>">
                <span aria-hidden="true" class="material-symbols-outlined text-[20px]"><?= $icon ?></span>
                <span><?= $label ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</nav>
<section class="kasir-rotate" aria-labelledby="kasir-rotate-title">
    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="3" y="3" width="8" height="12" rx="2"/>
        <path d="M6 12h2m5-9a8 8 0 0 1 7 7m-3-2 3 2 1-3"/>
        <rect x="9" y="15" width="12" height="6" rx="2"/>
        <path d="M18 17v2"/>
    </svg>
    <h1 id="kasir-rotate-title">Putar Perangkat Anda</h1>
    <p>Untuk menggunakan halaman Kasir, putar HP ke posisi horizontal.</p>
</section>
