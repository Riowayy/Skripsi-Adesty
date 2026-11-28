const rows = Array.from(document.querySelectorAll('.product-row'), row => ({
  row, product: JSON.parse(row.dataset.product),
}));
const search = document.getElementById('product-search');
const category = document.getElementById('category-filter');
const offer = document.getElementById('type-filter');
const empty = document.getElementById('empty-state');
const count = document.getElementById('table-count-label');

function filterProducts() {
  const term = search.value.trim().toLocaleLowerCase('id-ID');
  let visible = 0;
  for (const { row, product } of rows) {
    const matches = product.name.toLocaleLowerCase('id-ID').includes(term)
      && (category.value === 'all' || category.value === String(product.category))
      && (offer.value === 'all' || (offer.value === 'penjualan' ? product.daily : product.orderable));
    row.hidden = !matches;
    if (matches) visible++;
  }
  empty.classList.toggle('hidden', visible !== 0);
  empty.classList.toggle('flex', visible === 0);
  count.textContent = `Menampilkan ${visible} dari ${rows.length} produk`;
}

search.addEventListener('input', filterProducts);
category.addEventListener('change', filterProducts);
offer.addEventListener('change', filterProducts);
filterProducts();

const modal = document.getElementById('product-modal');
const panel = document.getElementById('modal-panel');
const backdrop = document.getElementById('modal-backdrop');
const form = document.getElementById('product-form');
const initialStockField = document.getElementById('initial-stock-field');
const preview = document.getElementById('form-preview-img');
const photoLabel = document.getElementById('form-photo-label');
const photoInput = document.getElementById('form-photo');
let previewObjectUrl = '';
let existingPhoto = '';

function showPhoto(url, label) {
  preview.classList.toggle('hidden', !url);
  if (url) preview.src = url;
  else preview.removeAttribute('src');
  photoLabel.textContent = label;
}

function clearPreview() {
  if (previewObjectUrl) URL.revokeObjectURL(previewObjectUrl);
  previewObjectUrl = '';
}

function openProduct(product) {
  form.reset();
  clearPreview();
  const editing = Boolean(product);
  form.elements.id.value = product?.id ?? '';
  form.elements.name.value = product?.name ?? '';
  form.elements.category.value = product ? product.category : form.elements.category.options[0]?.value ?? '';
  form.elements.price.value = product?.price ?? '';
  window.moneyInput.format(form.elements.price, true);
  initialStockField.hidden = editing;
  form.elements.initial_quantity.value = '';
  form.elements.initial_quantity.disabled = editing;
  form.elements.description.value = product?.description ?? '';
  form.elements.is_daily_sale.checked = product?.daily ?? false;
  form.elements.is_orderable.checked = product?.orderable ?? false;
  form.elements.is_active.checked = product?.active ?? true;
  existingPhoto = product?.photo ?? '';
  showPhoto(existingPhoto, existingPhoto ? 'Foto produk saat ini' : 'Belum ada foto');
  document.getElementById('modal-title').textContent = editing ? 'Edit Produk' : 'Tambah Produk Baru';
  document.getElementById('modal-icon').textContent = editing ? 'edit' : 'add_circle';
  document.getElementById('btn-submit-text').textContent = editing ? 'Simpan Perubahan' : 'Simpan Produk';
  modal.classList.remove('hidden');
  modal.classList.add('flex');
  backdrop.classList.remove('opacity-0');
  panel.classList.remove('opacity-0', 'scale-95');
  form.elements.name.focus();
}

function closeProduct() {
  modal.classList.add('hidden');
  modal.classList.remove('flex');
  backdrop.classList.add('opacity-0');
  panel.classList.add('opacity-0', 'scale-95');
  clearPreview();
}

document.getElementById('btn-open-add').addEventListener('click', () => openProduct(null));
for (const id of ['btn-close-modal', 'btn-cancel-modal', 'modal-backdrop']) {
  document.getElementById(id).addEventListener('click', closeProduct);
}
modal.addEventListener('keydown', event => {
  if (event.key === 'Escape') closeProduct();
});
photoInput.addEventListener('change', () => {
  clearPreview();
  const file = photoInput.files[0];
  if (file) previewObjectUrl = URL.createObjectURL(file);
  showPhoto(previewObjectUrl || existingPhoto, file?.name ?? (existingPhoto ? 'Foto produk saat ini' : 'Belum ada foto'));
});

document.getElementById('stock-date-filter').addEventListener('change', () => {
  document.getElementById('stock-date-form').requestSubmit();
});

const stockModal = document.getElementById('stock-modal');
const stockForm = document.getElementById('stock-form');
document.getElementById('stock-cancel').addEventListener('click', () => stockModal.close());

for (const { row, product } of rows) {
  row.querySelector('.btn-edit-product').addEventListener('click', () => openProduct(product));
  row.querySelector('.btn-stock-product')?.addEventListener('click', () => {
    stockForm.reset();
    stockForm.elements.id.value = product.id;
    stockForm.elements.expected_quantity.value = product.quantity ?? '';
    stockForm.elements.quantity.value = product.quantity ?? '';
    document.getElementById('stock-product').textContent = product.name;
    stockModal.showModal();
  });
  row.querySelector('.confirm-deactivate')?.addEventListener('submit', event => {
    if (!window.confirm(`Nonaktifkan ${product.name}?`)) event.preventDefault();
  });
}
