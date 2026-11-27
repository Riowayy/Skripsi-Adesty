<dialog id="stock-modal" class="m-auto w-full max-w-md rounded-2xl bg-surface-container-lowest p-6 text-on-surface shadow-2xl backdrop:bg-black/50" aria-labelledby="stock-title">
  <h2 class="text-lg font-bold text-primary" id="stock-title">Atur Stok Harian</h2>
  <p class="mt-1 text-sm text-on-surface-variant" id="stock-product"></p>
  <form method="post" class="grid gap-3 mt-4" id="stock-form">
    <input type="hidden" name="csrf_token" value="<?= escapeHtml($catalogToken) ?>">
    <input type="hidden" name="action" value="stock_save">
    <input type="hidden" name="id">
    <input type="hidden" name="expected_quantity">
    <input type="hidden" name="stock_date" value="<?= escapeHtml($stockDate) ?>">
    <p class="text-sm">Tanggal stok <?= escapeHtml($stockDate) ?> (WITA)</p>
    <label class="grid gap-1">
      Jumlah stok tersisa
      <input class="rounded-lg bg-surface-container border-0" type="number" name="quantity" min="0" max="4294967295" required>
    </label>
    <label class="grid gap-1">
      Alasan pencatatan atau koreksi
      <input class="rounded-lg bg-surface-container border-0" name="reason" maxlength="255" required>
    </label>
    <div class="flex justify-end gap-2">
      <button class="px-3 py-2 rounded-lg bg-surface-container" type="button" id="stock-cancel">Batal</button>
      <button class="px-3 py-2 rounded-lg bg-primary text-on-primary" type="submit">Simpan Stok</button>
    </div>
  </form>
</dialog>
