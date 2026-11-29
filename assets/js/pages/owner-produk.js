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
const fields = form.elements;
const initialStockField = document.getElementById('initial-stock-field');
const editStockField = document.getElementById('edit-stock-field');
const stockDate = fields.stock_date;
const stockQuantity = fields.stock_quantity;
const expectedQuantity = fields.expected_quantity;
const stockStatus = document.getElementById('stock-status');
const stockReasonField = document.getElementById('stock-reason-field');
const stockReason = fields.stock_reason;
const saveProduct = document.getElementById('btn-submit-modal');
const preview = document.getElementById('form-preview-img');
const photoLabel = document.getElementById('form-photo-label');
const photoInput = document.getElementById('form-photo');
let previewObjectUrl = '';
let existingPhoto = '';
let stockRequest;
let stockReady = false;

function updateStockReason() {
  const changed = stockReady && stockQuantity.value !== '' && stockQuantity.value !== expectedQuantity.value;
  stockReasonField.hidden = !changed;
  stockReason.disabled = !changed;
  stockReason.required = changed;
}

function updateStockControls() {
  const enabled = fields.id.value !== '' && fields.is_daily_sale.checked && fields.is_active.checked;
  editStockField.hidden = !enabled;
  editStockField.disabled = !enabled;
  saveProduct.disabled = enabled && !stockReady;
}

function showStock(quantity, pendingMessage = '') {
  stockReady = pendingMessage === '';
  stockQuantity.value = quantity ?? '';
  expectedQuantity.value = stockQuantity.value;
  stockQuantity.disabled = !stockReady;
  stockQuantity.required = quantity !== null;
  stockReason.value = '';
  stockStatus.textContent = pendingMessage || (quantity === null ? 'Belum diatur pada tanggal ini.' : '');
  stockStatus.hidden = stockStatus.textContent === '';
  updateStockReason();
  updateStockControls();
}

async function loadStock() {
  stockRequest?.abort();
  if (!stockDate.validity.valid) {
    showStock(null, 'Pilih tanggal stok WITA yang valid.');
    return;
  }
  const request = new AbortController();
  stockRequest = request;
  showStock(null, 'Memuat stok…');
  const url = new URL(location.pathname, location.origin);
  url.searchParams.set('stock_product', fields.id.value);
  url.searchParams.set('tanggal', stockDate.value);
  try {
    const response = await fetch(url, {signal: request.signal});
    if (!response.ok) throw new Error();
    const {quantity} = await response.json();
    if (!request.signal.aborted) showStock(quantity);
  } catch {
    if (!request.signal.aborted) showStock(null, 'Stok gagal dimuat. Pilih ulang tanggal atau buka kembali Edit Produk.');
  }
}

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
  stockRequest?.abort();
  form.reset();
  clearPreview();
  const editing = Boolean(product);
  fields.id.value = product?.id ?? '';
  fields.name.value = product?.name ?? '';
  fields.category.value = product ? product.category : fields.category.options[0]?.value ?? '';
  fields.price.value = product?.price ?? '';
  window.moneyInput.format(fields.price, true);
  initialStockField.hidden = editing;
  fields.initial_quantity.disabled = editing;
  fields.description.value = product?.description ?? '';
  fields.is_daily_sale.checked = product?.daily ?? false;
  fields.is_orderable.checked = product?.orderable ?? false;
  fields.is_active.checked = product?.active ?? true;
  showStock(product?.quantity ?? null);
  existingPhoto = product?.photo ?? '';
  showPhoto(existingPhoto, existingPhoto ? 'Foto produk saat ini' : 'Belum ada foto');
  document.getElementById('modal-title').textContent = editing ? 'Edit Produk' : 'Tambah Produk Baru';
  document.getElementById('modal-icon').textContent = editing ? 'edit' : 'add_circle';
  document.getElementById('btn-submit-text').textContent = editing ? 'Simpan Perubahan' : 'Simpan Produk';
  modal.classList.remove('hidden');
  modal.classList.add('flex');
  backdrop.classList.remove('opacity-0');
  panel.classList.remove('opacity-0', 'scale-95');
  fields.name.focus();
}

function closeProduct() {
  stockRequest?.abort();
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

stockDate.addEventListener('change', loadStock);
stockQuantity.addEventListener('input', updateStockReason);
for (const field of [fields.is_daily_sale, fields.is_active]) {
  field.addEventListener('change', updateStockControls);
}

for (const { row, product } of rows) {
  row.querySelector('.btn-edit-product').addEventListener('click', () => openProduct(product));
  row.querySelector('.confirm-deactivate')?.addEventListener('submit', event => {
    if (!window.confirm(`Nonaktifkan ${product.name}?`)) event.preventDefault();
  });
}
