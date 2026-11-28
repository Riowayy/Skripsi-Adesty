<?php
$photo = productPhotoUrl($product, true);
$labels = array_filter([$product['is_daily_sale'] ? 'Penjualan' : '', $product['is_orderable'] ? 'Pesanan' : '']);
$details = [
    'id' => $product['id'], 'name' => $product['name'], 'category' => $product['category_id'],
    'price' => $product['price'], 'unit' => $product['unit'], 'description' => $product['description'],
    'daily' => (bool) $product['is_daily_sale'], 'orderable' => (bool) $product['is_orderable'],
    'active' => (bool) $product['is_active'],
    'quantity' => $product['quantity_remaining'],
    'photo' => $photo,
];
?>
<tr class="product-row hover:bg-surface-container-low transition-colors" data-product="<?= escapeHtml(json_encode($details, JSON_THROW_ON_ERROR)) ?>">
  <td class="py-3.5 px-space-md">
    <div class="flex items-center gap-3">
      <?php if ($photo !== ''): ?>
        <img class="w-11 h-11 rounded-lg object-cover bg-surface-container shrink-0" src="<?= escapeHtml($photo) ?>" alt="">
      <?php else: ?>
        <span class="material-symbols-outlined w-11 h-11 rounded-lg bg-surface-container text-outline text-[20px] grid place-items-center shrink-0" aria-hidden="true">image</span>
      <?php endif; ?>
      <div class="flex flex-col min-w-0">
        <span class="font-title-md text-title-md text-on-surface font-bold truncate"><?= escapeHtml($product['name']) ?></span>
        <?php if (!$product['is_active']): ?><span class="text-xs text-on-surface-variant">Nonaktif</span><?php endif; ?>
      </div>
    </div>
  </td>
  <td class="py-3.5 px-space-md"><span class="inline-flex px-2.5 py-1 rounded-md bg-surface-container text-on-surface-variant text-xs font-semibold"><?= escapeHtml($product['category']) ?></span></td>
  <td class="py-3.5 px-space-md text-right font-metric-num text-[16px] font-bold text-primary tabular-nums"><?= rupiah($product['price']) ?></td>
  <td class="py-3.5 px-space-md">
    <span class="inline-flex px-2.5 py-1 rounded-full bg-surface-container text-primary text-xs font-bold"><?= $labels ? implode(' &middot; ', $labels) : 'Belum ditawarkan' ?></span>
  </td>
  <td class="py-3.5 px-space-md">
    <span class="font-title-md text-title-md font-bold text-on-surface tabular-nums"><?= $product['quantity_remaining'] === null ? '—' : (int) $product['quantity_remaining'] . ' ' . escapeHtml($product['unit']) ?></span>
    <?php if ($product['is_active'] && $product['is_daily_sale']): ?>
      <button class="btn-stock-product block text-xs font-semibold text-primary hover:underline" type="button">Atur Stok</button>
    <?php endif; ?>
  </td>
  <td class="py-3.5 px-space-md text-center">
    <div class="inline-flex items-center gap-1.5">
      <button class="btn-edit-product px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary text-xs font-bold" type="button">Edit</button>
      <?php if ($product['is_active']): ?>
        <form method="post" class="confirm-deactivate">
          <input type="hidden" name="csrf_token" value="<?= escapeHtml($catalogToken) ?>">
          <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
          <button class="px-3 py-1.5 rounded-lg bg-surface-container hover:bg-error-container text-on-surface-variant hover:text-error text-xs font-semibold" type="submit" name="action" value="product_deactivate">Nonaktifkan</button>
        </form>
      <?php endif; ?>
    </div>
  </td>
</tr>
