<?php
$items = [
    'penjualan' => ['bt_input_penjualan.php', 'Penjualan', 'shopping_cart'],
    'pesanan' => ['pesanan_harian.php', 'Pesanan', 'receipt_long'],
];
?>
<nav aria-label="Navigasi kasir" class="fixed bottom-0 left-0 right-0 z-50 flex justify-center pb-4 pt-2 pointer-events-none px-4">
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
