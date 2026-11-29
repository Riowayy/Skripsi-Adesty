<?php
require __DIR__ . '/../app/bootstrap.php';
requireRole('owner');
require __DIR__ . '/../app/sales-report.php';
requireSalesReadMethod();

$pdo = database();
[$where, $args] = salesPredicate(salesFilters([]));
$sales = salesSummary($pdo, $where, $args);
$counts = ownerOrderStatusCounts($pdo);
$segments = [
    'submitted' => ['Menunggu', 'Perlu ditinjau petugas', '#D97706', 'text-amber-700 bg-amber-50 border-amber-200/60'],
    'processing' => ['Diproses', 'Sedang dalam dapur', '#237B55', 'text-emerald-800 bg-emerald-50 border-emerald-200/60'],
    'ready' => ['Selesai', 'Siap untuk diambil', '#38A169', 'text-green-700 bg-green-50 border-green-200/60'],
    'handed_over' => ['Diambil', 'Sudah serah terima', '#0B3D2B', 'text-teal-900 bg-teal-50 border-teal-200/60'],
];
$totalOrders = array_sum($counts);
?>
<!DOCTYPE html><html lang="id"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Dashboard Pemilik V2.0 - Toko Berkat Ikhtiar</title>
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              primary: '#184C3A',
              hover: '#12392C',
              light: '#EAF3EF',
              border: '#E4E5DF',
              bg: '#FCFBF7',
              surface: '#FFFFFF',
              secondary: '#F4F0E8',
              text: '#25302B',
              muted: '#607267',
              amber: '#C47A35',
              'amber-light': '#FDF4EB',
              sage: '#2E7D5B',
              'sage-light': '#EBF6F1',
              slate: '#5A7165',
              'slate-light': '#EDF2F0'
            }
          },
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
          }
        }
      }
    }
  </script>

<link rel="stylesheet" href="../assets/css/pages/owner-dashboard.css">
<link rel="stylesheet" href="../assets/css/components/owner-sidebar.css">
<script src="../assets/js/components/owner-sidebar.js"></script>

</head>
<body class="bg-brand-bg text-brand-text font-sans antialiased h-screen overflow-hidden flex">
<!-- COLLAPSIBLE LEFT SIDEBAR (Default Expanded: 240px, Collapsed: 72px) -->

<?php
$activePage = 'dashboard';
require __DIR__ . '/partials/sidebar.php';
?>

<!-- MAIN WRAPPER: HEADER + DASHBOARD CONTENT -->
<div class="flex-1 flex flex-col h-full min-w-0 overflow-hidden">
<!-- COMPACT TOP HEADER (Height: 62px) -->
<header class="h-[62px] px-6 bg-brand-surface border-b border-brand-border flex items-center justify-between shrink-0">
<div>
<h1 class="text-[18px] font-bold text-brand-text tracking-tight leading-tight">Dashboard Pemilik</h1>
<p class="text-[12px] text-brand-muted">Ringkasan penjualan dan pengelolaan pesanan</p>
</div>
<div class="flex items-center gap-3">

<div class="h-5 w-[1px] bg-brand-border"></div>
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-lg bg-brand-light flex items-center justify-center text-brand-primary font-medium text-[13px]">
<span class="material-symbols-outlined text-[18px]">admin_panel_settings</span>
</div>
<span class="text-[13px] font-semibold text-brand-text hidden sm:inline">Pemilik</span>
</div>
</div>
</header>
<!-- SCROLLABLE DASHBOARD VIEWPORT -->
<main class="flex-1 overflow-y-auto p-6 space-y-5">
<!-- 1. EMPAT SUMMARY CARDS SEJAJAR (1 BARIS) -->
<section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
<!-- Kartu 1: Penjualan Tercatat -->
<div class="bg-brand-surface p-4 rounded-xl border border-brand-border flex flex-col justify-between h-[106px] hover:border-brand-primary/30 transition-all shadow-sm">
<div class="flex items-start justify-between">
<span class="text-[12px] font-semibold text-brand-muted uppercase tracking-wider">Penjualan Tercatat</span>
<div class="w-8 h-8 rounded-lg bg-brand-light text-brand-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[18px]">payments</span>
</div>
</div>
<div>
<div class="text-[24px] font-bold text-brand-text tracking-tight leading-none mb-1" id="dashboard-sales-total"><?= rupiah($sales['total']) ?></div>
<p class="text-[11px] text-brand-muted flex items-center gap-1">
<span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Hari ini (WITA)
            </p>
</div>
</div>
<!-- Kartu 2: Transaksi Hari Ini -->
<div class="bg-brand-surface p-4 rounded-xl border border-brand-border flex flex-col justify-between h-[106px] hover:border-brand-primary/30 transition-all shadow-sm">
<div class="flex items-start justify-between">
<span class="text-[12px] font-semibold text-brand-muted uppercase tracking-wider">Transaksi Hari Ini</span>
<div class="w-8 h-8 rounded-lg bg-brand-light text-brand-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[18px]">receipt_long</span>
</div>
</div>
<div>
<div class="text-[24px] font-bold text-brand-text tracking-tight leading-none mb-1">
              <span id="dashboard-sales-count"><?= (int) $sales['count'] ?></span> <span class="text-[13px] font-medium text-brand-muted">transaksi</span>
</div>
<p class="text-[11px] text-brand-muted flex items-center gap-1">
<span class="w-1.5 h-1.5 rounded-full bg-brand-muted"></span> POS dan pembayaran pesanan
            </p>
</div>
</div>
<!-- Kartu 3: Menunggu Konfirmasi -->
<div class="bg-brand-surface p-4 rounded-xl border border-brand-border flex flex-col justify-between h-[106px] hover:border-brand-amber/40 transition-all shadow-sm">
<div class="flex items-start justify-between">
<span class="text-[12px] font-semibold text-brand-muted uppercase tracking-wider">Menunggu Konfirmasi</span>
<div class="w-8 h-8 rounded-lg bg-brand-amber-light text-brand-amber flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[18px]">pending_actions</span>
</div>
</div>
<div>
<div class="text-[24px] font-bold text-brand-amber tracking-tight leading-none mb-1">
              <span id="dashboard-orders-submitted"><?= (int) ($counts['submitted'] ?? 0) ?></span> <span class="text-[13px] font-medium text-brand-muted">pesanan</span>
</div>
<p class="text-[11px] text-brand-amber font-medium flex items-center gap-1">
<span class="w-1.5 h-1.5 rounded-full bg-brand-amber"></span> Perlu ditinjau
            </p>
</div>
</div>
<!-- Kartu 4: Pesanan Diproses -->
<div class="bg-brand-surface p-4 rounded-xl border border-brand-border flex flex-col justify-between h-[106px] hover:border-brand-primary/30 transition-all shadow-sm">
<div class="flex items-start justify-between">
<span class="text-[12px] font-semibold text-brand-muted uppercase tracking-wider">Pesanan Diproses</span>
<div class="w-8 h-8 rounded-lg bg-brand-light text-brand-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[18px]">bakery_dining</span>
</div>
</div>
<div>
<div class="text-[24px] font-bold text-brand-text tracking-tight leading-none mb-1">
              <span id="dashboard-orders-processing"><?= (int) ($counts['processing'] ?? 0) ?></span> <span class="text-[13px] font-medium text-brand-muted">pesanan</span>
</div>
<p class="text-[11px] text-brand-muted flex items-center gap-1">
<span class="w-1.5 h-1.5 rounded-full bg-brand-primary"></span> Persiapan dapur
            </p>
</div>
</div>
</section>
<!-- Status pesanan -->
<section class="w-full">
  <div class="bg-brand-surface rounded-xl border border-brand-border p-6 shadow-sm flex flex-col gap-6">
    <!-- Header Kartu -->
    <div class="flex items-center justify-between pb-4 border-b border-brand-border/60">
      <div>
        <h2 class="text-[18px] font-bold text-brand-text tracking-tight">Status Pesanan</h2>
        <p class="text-[13px] text-brand-muted mt-0.5">Distribusi keseluruhan pesanan di toko</p>
      </div>
      <span class="text-[13px] px-3 py-1 rounded-full bg-brand-light text-brand-primary font-bold border border-brand-primary/15"><?= (int) $totalOrders ?> Total</span>
    </div>

    <!-- Layout Horizontal 3 Kolom -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center py-2">
      <!-- KIRI: Donut Chart Besar (lg:col-span-4) -->
      <div class="lg:col-span-4 flex items-center justify-center">
        <div class="relative w-56 h-56 flex items-center justify-center shrink-0">
          <svg class="w-full h-full -rotate-90" viewBox="0 0 100 100" role="group" aria-label="Diagram status pesanan" data-order-donut>
            <!-- Background Track -->
            <circle cx="50" cy="50" fill="none" r="38" stroke="#F4F0E8" stroke-width="12" aria-hidden="true"></circle>
            <?php $offset = 0; ?>
            <?php foreach ($segments as $state => [$label, , $color]): ?>
            <?php
            $count = (int) ($counts[$state] ?? 0);
            if ($count === 0) {
                continue;
            }
            $share = 100 * $count / $totalOrders;
            ?>
            <circle cx="50" cy="50" r="38" pathLength="100" fill="none" stroke="<?= escapeHtml($color) ?>"
                class="focus:outline-none focus-visible:[stroke-width:14]"
                role="img" tabindex="0" aria-label="<?= escapeHtml($label) ?> · <?= $count ?> pesanan" data-donut-segment
                stroke-dasharray="<?= number_format($share, 6, '.', '') ?> 100"
                stroke-dashoffset="<?= number_format(-$offset, 6, '.', '') ?>" stroke-width="12"></circle>
            <?php $offset += $share; ?>
            <?php endforeach; ?>
          </svg>
          <!-- Donut Center Information -->
          <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none text-center">
            <span class="text-[36px] font-bold text-brand-text leading-none tracking-tight" id="dashboard-orders-total"><?= (int) $totalOrders ?></span>
            <span class="text-[12px] text-brand-muted font-medium mt-1">Total Pesanan</span>
          </div>
          <div class="pointer-events-none absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 z-10 whitespace-nowrap rounded-md bg-brand-text px-2.5 py-1 text-[12px] font-medium text-white shadow-md"
               data-donut-tooltip aria-hidden="true" hidden></div>
        </div>
      </div>

      <!-- TENGAH: Legenda Status Rapi (lg:col-span-5) -->
      <div class="lg:col-span-5 flex flex-col gap-3.5 justify-center pr-2">
        <?php foreach ($segments as $state => [$label, $description, $color, $badge]): ?>
        <?php $count = (int) ($counts[$state] ?? 0); ?>
        <div class="p-3 rounded-xl bg-brand-bg border border-brand-border/60 flex items-center justify-between shadow-xs" data-order-status="<?= escapeHtml($state) ?>">
          <div class="flex items-center gap-3">
            <span class="w-3.5 h-3.5 rounded-full shrink-0" style="background-color: <?= escapeHtml($color) ?>"></span>
            <div>
              <p class="text-[13px] font-semibold text-brand-text leading-tight"><?= escapeHtml($label) ?></p>
              <span class="text-[11px] text-brand-muted"><?= escapeHtml($description) ?></span>
            </div>
          </div>
          <div class="flex items-center gap-2">
            <span class="text-[14px] font-bold text-brand-text" data-status-count><?= $count ?></span>
            <span class="px-2 py-0.5 rounded text-[11px] font-semibold border <?= escapeHtml($badge) ?>">
                <?= $totalOrders > 0 ? number_format(100 * $count / $totalOrders, 1, ',', '.') : '0' ?>%
            </span>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="lg:col-span-3 lg:border-l lg:border-brand-border/60 lg:pl-8">
        <a href="kelola_pesanan.php" class="inline-flex items-center justify-center gap-2 w-full px-5 py-3 rounded-[12px] bg-[#184C3A] hover:bg-[#12392C] text-white font-semibold text-[13px] shadow-sm transition-all duration-150">
          <span>Kelola Pesanan</span>
          <span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_forward</span>
        </a>
      </div>
    </div>
  </div>
</section>
</main>
</div>
<script>
  const donut = document.querySelector('[data-order-donut]');
  const donutTooltip = document.querySelector('[data-donut-tooltip]');
  let hoveredSegment = null;

  function updateDonutTooltip(focused = document.activeElement) {
    const segment = focused?.matches('[data-donut-segment]:focus-visible') ? focused : hoveredSegment;
    donutTooltip.hidden = segment === null;
    donutTooltip.textContent = segment?.getAttribute('aria-label') ?? '';
  }

  donut.querySelectorAll('[data-donut-segment]').forEach(segment => {
    segment.addEventListener('pointerenter', () => {
      hoveredSegment = segment;
      updateDonutTooltip();
    });
    segment.addEventListener('pointerleave', () => {
      hoveredSegment = null;
      updateDonutTooltip();
    });
  });
  donut.addEventListener('focusin', event => updateDonutTooltip(event.target));
  donut.addEventListener('focusout', event => updateDonutTooltip(event.relatedTarget));
</script>
</body></html>
