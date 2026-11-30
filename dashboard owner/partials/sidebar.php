<?php
function ownerMobileMenuButton(): void
{
    ?>
    <button class="owner-mobile-menu-button" id="owner-menu-open" type="button" aria-controls="sidebar" aria-expanded="false" aria-label="Buka menu pemilik">
      <span class="owner-menu-icon" aria-hidden="true"></span>
    </button>
    <?php
}

$items = [
    'dashboard' => ['Dashboard', 'dashboard'],
    'kelola_produk' => ['Kelola Produk', 'inventory_2'],
    'kelola_pesanan' => ['Kelola Pesanan', 'assignment'],
    'riwayat' => ['Riwayat Pesanan', 'history'],
    'laporan' => ['Laporan Penjualan', 'analytics'],
];
$tooltipClasses = 'tooltip-label fixed left-16 ml-3 px-2.5 py-1 bg-[#25302B] text-white text-[12px] rounded-md font-medium shadow-md opacity-0 invisible -translate-x-2 transition-all duration-150 z-50 pointer-events-none whitespace-nowrap';
?>
<aside class="shrink-0 bg-[#184C3A] border-r border-[#12392C] h-full flex flex-col justify-between transition-all duration-300 ease-in-out z-30 select-none" id="sidebar" aria-label="Menu Pemilik"><!-- Sidebar Top Area -->
<div class="flex flex-col">
  <!-- Header Brand & Collapse Toggle -->
  <div class="owner-sidebar-heading h-16 px-4 border-b border-white/10 flex items-center justify-between">
    <div class="flex items-center gap-2.5 overflow-hidden">
      <div class="owner-sidebar-brand-symbol w-9 h-9 rounded-xl bg-white/15 text-[#F4F0E8] flex items-center justify-center shrink-0 shadow-sm border border-white/10">
        <span class="material-symbols-outlined text-[20px]">storefront</span>
      </div>
      <div class="sidebar-text truncate">
        <span class="font-semibold text-[14px] leading-tight block text-white">Toko Berkat Ikhtiar</span>
        <span class="text-[11px] text-[#E0EEE5] font-medium">Sistem Toko</span>
      </div>
    </div>
    <!-- Toggle Button -->
    <button class="w-8 h-8 rounded-lg bg-white/10 hover:bg-[#285E49] text-[#E0EEE5] hover:text-white flex items-center justify-center transition-colors shrink-0" id="sidebar-toggle" type="button" aria-controls="sidebar" aria-expanded="true" aria-label="Perkecil Menu" title="Perkecil Menu">
      <span class="material-symbols-outlined text-[20px]" id="toggle-icon" aria-hidden="true">menu_open</span>
    </button>
    <button class="owner-mobile-menu-button" id="owner-menu-close" type="button" aria-label="Tutup menu pemilik">
      <span class="owner-menu-icon" aria-hidden="true"></span>
    </button>
  </div>
  <!-- Navigation Links -->
  <nav aria-label="Navigasi pemilik" class="p-3 space-y-1">
    <?php foreach ($items as $page => [$label, $icon]): ?>
      <?php
      $isActive = ($activePage ?? '') === $page;
      $stateClasses = $isActive
          ? 'bg-[#F4F0E8] text-[#184C3A] font-semibold shadow-sm'
          : 'text-[#E0EEE5] hover:text-white hover:bg-[#285E49] font-medium';
      ?>
      <div class="relative has-tooltip">
        <a class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] text-[13px] transition-colors <?= $stateClasses ?>"
           href="<?= $page ?>.php" aria-label="<?= $label ?>"<?php if ($isActive): ?> aria-current="page"<?php endif; ?>>
          <span aria-hidden="true" class="material-symbols-outlined text-[20px] shrink-0"><?= $icon ?></span>
          <span class="sidebar-text truncate"><?= $label ?></span>
        </a>
        <div aria-hidden="true" class="<?= $tooltipClasses ?>"><?= $label ?></div>
      </div>
    <?php endforeach; ?>
  </nav>
</div>
<!-- Sidebar Footer / Role Identity -->
<div class="p-3 border-t border-white/10">
  <div class="p-2.5 rounded-xl bg-white/10 flex items-center gap-3 relative has-tooltip">
    <div class="w-9 h-9 rounded-full bg-[#285E49] text-white flex items-center justify-center font-bold text-xs shrink-0 ring-2 ring-white/20 shadow-sm">
      BI
    </div>
    <div class="sidebar-text min-w-0 flex-1">
      <div class="flex items-center justify-between">
        <p class="owner-sidebar-profile-name text-[13px] font-semibold text-white truncate leading-none">Pemilik Toko</p>
        <span class="w-2 h-2 rounded-full bg-emerald-400 shrink-0" title="Aktif"></span>
      </div>
      <div class="text-[11px] text-[#E0EEE5] mt-1">
        <span>Akses Pemilik</span>
      </div>
    </div>
    <div aria-hidden="true" class="<?= $tooltipClasses ?>">
      Pemilik Toko (Online)
    </div>
  </div>
  <div class="mt-2 relative has-tooltip">
    <?php require __DIR__ . '/../../app/logout-form.php'; ?>
    <div aria-hidden="true" class="<?= $tooltipClasses ?>">Keluar</div>
  </div>
</div></aside>
<div class="owner-menu-backdrop" id="owner-menu-backdrop" aria-hidden="true"></div>
