(function initProductManagement() {
  const searchInput = document.getElementById('product-search');
  const categorySelect = document.getElementById('category-filter');
  const typeSelect = document.getElementById('type-filter');
  const productRows = document.querySelectorAll('.product-row');
  const emptyState = document.getElementById('empty-state');
  const tableCountLabel = document.getElementById('table-count-label');

  // Modal elements
  const modal = document.getElementById('product-modal');
  const backdrop = document.getElementById('modal-backdrop');
  const panel = document.getElementById('modal-panel');
  const btnOpenAdd = document.getElementById('btn-open-add');
  const btnCloseModal = document.getElementById('btn-close-modal');
  const btnCancelModal = document.getElementById('btn-cancel-modal');
  const productForm = document.getElementById('product-form');
  const modalTitle = document.getElementById('modal-title');
  const modalSkuSubtitle = document.getElementById('modal-sku-subtitle');
  const modalIcon = document.getElementById('modal-icon');
  const btnSubmitText = document.getElementById('btn-submit-text');

  // Form inputs
  const formName = document.getElementById('form-name');
  const formCategory = document.getElementById('form-category');
  const formPrice = document.getElementById('form-price');
  const formStock = document.getElementById('form-stock');
  const radioPenjualan = document.getElementById('radio-penjualan');
  const radioPesanan = document.getElementById('radio-pesanan');
  const stockContainer = document.getElementById('stock-container');
  const btnQtyMinus = document.getElementById('btn-qty-minus');
  const btnQtyPlus = document.getElementById('btn-qty-plus');

  // Toast
  const toast = document.getElementById('toast');
  const toastTitle = document.getElementById('toast-title');
  const toastMsg = document.getElementById('toast-msg');

  function showToast(title, msg) {
    toastTitle.textContent = title;
    toastMsg.textContent = msg;
    toast.classList.remove('translate-y-12', 'opacity-0', 'pointer-events-none');
    setTimeout(() => {
      toast.classList.add('translate-y-12', 'opacity-0', 'pointer-events-none');
    }, 3200);
  }

  // Filtering logic
  function filterProducts() {
    const searchTerm = searchInput.value.toLowerCase().trim();
    const selectedCategory = categorySelect.value;
    const selectedType = typeSelect.value;
    let visibleCount = 0;

    productRows.forEach(row => {
      const name = row.getAttribute('data-name').toLowerCase();
      const type = row.getAttribute('data-type');
      const cat = row.getAttribute('data-category');

      const matchSearch = name.includes(searchTerm);
      const matchCategory = (selectedCategory === 'all') || (cat === selectedCategory);
      const matchType = (selectedType === 'all') || (type === selectedType);

      if (matchSearch && matchCategory && matchType) {
        row.classList.remove('hidden');
        visibleCount++;
      } else {
        row.classList.add('hidden');
      }
    });

    if (tableCountLabel) {
      tableCountLabel.textContent = `Menampilkan ${visibleCount} dari ${productRows.length} produk`;
    }

    if (visibleCount === 0) {
      emptyState.classList.remove('hidden');
      emptyState.classList.add('flex');
    } else {
      emptyState.classList.add('hidden');
      emptyState.classList.remove('flex');
    }
  }

  if (searchInput) searchInput.addEventListener('input', filterProducts);
  if (categorySelect) categorySelect.addEventListener('change', filterProducts);
  if (typeSelect) typeSelect.addEventListener('change', filterProducts);

  // Centered Modal Open / Close
  function openModal(mode = 'add', rowData = null) {
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    setTimeout(() => {
      backdrop.classList.remove('opacity-0');
      panel.classList.remove('opacity-0', 'scale-95');
      panel.classList.add('opacity-100', 'scale-100');
    }, 10);

    if (mode === 'add') {
      modalTitle.textContent = 'Tambah Produk Baru';
      modalSkuSubtitle.textContent = 'Lengkapi informasi produk di bawah ini';
      modalIcon.textContent = 'add_circle';
      btnSubmitText.textContent = 'Simpan Produk';
      productForm.reset();
      formStock.value = '10';
      radioPenjualan.checked = true;
      updateStockFieldVisibility();
    } else if (mode === 'edit' && rowData) {
      modalTitle.textContent = 'Edit Produk';
      modalSkuSubtitle.textContent = `Perbarui data untuk ${rowData.name}`;
      modalIcon.textContent = 'edit';
      btnSubmitText.textContent = 'Simpan Perubahan';

      formName.value = rowData.name;
      formCategory.value = rowData.category;
      formPrice.value = rowData.price;
      formStock.value = rowData.stock;

      if (rowData.type === 'pesanan') {
        radioPesanan.checked = true;
      } else {
        radioPenjualan.checked = true;
      }
      updateStockFieldVisibility();
    }
  }

  function closeModal() {
    panel.classList.remove('opacity-100', 'scale-100');
    panel.classList.add('opacity-0', 'scale-95');
    backdrop.classList.add('opacity-0');
    setTimeout(() => {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }, 200);
  }

  if (btnOpenAdd) btnOpenAdd.addEventListener('click', () => openModal('add'));
  if (btnCloseModal) btnCloseModal.addEventListener('click', closeModal);
  if (btnCancelModal) btnCancelModal.addEventListener('click', closeModal);
  if (backdrop) backdrop.addEventListener('click', closeModal);

  // Edit Buttons inside table rows
  document.querySelectorAll('.btn-edit-product').forEach(btn => {
    btn.addEventListener('click', (e) => {
      const row = e.target.closest('.product-row');
      if (!row) return;
      const rowData = {
        id: row.getAttribute('data-id'),
        name: row.getAttribute('data-name'),
        category: row.getAttribute('data-category'),
        price: row.getAttribute('data-price'),
        stock: row.getAttribute('data-stock'),
        type: row.getAttribute('data-type')
      };
      openModal('edit', rowData);
    });
  });

  // Delete Buttons inside table rows
  document.querySelectorAll('.btn-delete-product').forEach(btn => {
    btn.addEventListener('click', (e) => {
      const row = e.target.closest('.product-row');
      if (!row) return;
      const name = row.getAttribute('data-name');
      showToast('Produk Dihapus', `${name} telah dihapus dari daftar demo.`);
    });
  });

  // Show/hide stock field based on Tipe Produk
  function updateStockFieldVisibility() {
    if (radioPesanan.checked) {
      stockContainer.classList.add('hidden');
      formStock.required = false;
    } else {
      stockContainer.classList.remove('hidden');
      formStock.required = true;
      if (formStock.value === '0' || formStock.value === '') formStock.value = '10';
    }
  }

  radioPenjualan.addEventListener('change', updateStockFieldVisibility);
  radioPesanan.addEventListener('change', updateStockFieldVisibility);

  // Stepper buttons
  if (btnQtyMinus) {
    btnQtyMinus.addEventListener('click', () => {
      let val = parseInt(formStock.value, 10) || 0;
      if (val > 0) formStock.value = val - 1;
    });
  }

  if (btnQtyPlus) {
    btnQtyPlus.addEventListener('click', () => {
      let val = parseInt(formStock.value, 10) || 0;
      formStock.value = val + 1;
    });
  }

  // Submit handler
  if (productForm) {
    productForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const productName = formName.value;
      closeModal();
      showToast('Berhasil Disimpan', `Data produk ${productName} telah diperbarui.`);
    });
  }
})();
