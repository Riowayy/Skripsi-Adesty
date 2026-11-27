<details class="my-space-sm bg-surface-container-lowest rounded-xl shadow-sm p-space-md">
  <summary class="cursor-pointer text-primary font-semibold">Kelola Kategori</summary>
  <form method="post" class="flex flex-wrap items-end gap-2 mt-3">
    <input type="hidden" name="csrf_token" value="<?= escapeHtml($catalogToken) ?>">
    <label class="flex flex-col gap-1 text-sm">
      <span>Kategori baru</span>
      <input class="rounded-lg bg-surface-container border-0" name="name" maxlength="120" required>
    </label>
    <button class="rounded-lg bg-primary text-on-primary px-3 py-2" type="submit" name="action" value="category_create">Tambah Kategori</button>
  </form>
  <div class="mt-4 space-y-2">
    <?php foreach ($categories as $category): ?>
      <form method="post" class="flex flex-wrap items-center gap-2 catalog-category" aria-label="Kategori <?= escapeHtml($category['name']) ?>">
        <input type="hidden" name="csrf_token" value="<?= escapeHtml($catalogToken) ?>">
        <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">
        <input class="rounded-lg bg-surface-container border-0" aria-label="Nama kategori" name="name" value="<?= escapeHtml($category['name']) ?>" maxlength="120" required>
        <button class="rounded-lg bg-surface-container text-primary px-3 py-2 text-sm" type="submit" name="action" value="category_update">Simpan</button>
        <button class="rounded-lg bg-surface-container text-error px-3 py-2 text-sm" type="submit" name="action" value="category_delete" formnovalidate>Hapus</button>
      </form>
    <?php endforeach; ?>
  </div>
</details>
