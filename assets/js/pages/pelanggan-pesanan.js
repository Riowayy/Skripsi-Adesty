document.addEventListener('DOMContentLoaded', () => {
  // Stepper Logic
  const qtyValEl = document.getElementById('qty-val');
  const btnMinus = document.getElementById('btn-minus');
  const btnPlus = document.getElementById('btn-plus');
  let currentQty = 1;

  btnMinus.addEventListener('click', () => {
    if (currentQty > 1) {
      currentQty--;
      qtyValEl.textContent = currentQty;
    }
  });

  btnPlus.addEventListener('click', () => {
    currentQty++;
    qtyValEl.textContent = currentQty;
  });

  // Cart State Management
  const selectKue = document.getElementById('select-kue');
  const btnTambahKue = document.getElementById('btn-tambah-kue');
  const emptyStateView = document.getElementById('empty-state-view');
  const summaryItemsList = document.getElementById('summary-items-list');
  const grandTotalEl = document.getElementById('grand-total');

  let cart = [];

  function updateSummaryUI() {
    if (cart.length === 0) {
      emptyStateView.classList.remove('hidden');
      summaryItemsList.classList.add('hidden');
      summaryItemsList.innerHTML = '';
      grandTotalEl.textContent = 'Rp0';
      return;
    }

    emptyStateView.classList.add('hidden');
    summaryItemsList.classList.remove('hidden');
    summaryItemsList.innerHTML = '';

    let total = 0;
    cart.forEach((item, index) => {
      const itemSubtotal = item.price * item.quantity;
      total += itemSubtotal;

      const row = document.createElement('div');
      row.className = 'py-2 flex items-center justify-between text-xs text-gray-700';
      row.innerHTML = `
        <div>
          <div class="font-bold text-[#184c3a]">${item.name}</div>
          <div class="text-[11px] text-gray-500">${item.quantity} x Rp${item.price.toLocaleString('id-ID')}</div>
        </div>
        <div class="flex items-center gap-2">
          <span class="font-bold text-gray-800">Rp${itemSubtotal.toLocaleString('id-ID')}</span>
          <button type="button" data-index="${index}" class="text-red-400 hover:text-red-600 font-bold ml-1 delete-item-btn" title="Hapus item">&times;</button>
        </div>
      `;
      summaryItemsList.appendChild(row);
    });

    grandTotalEl.textContent = 'Rp' + total.toLocaleString('id-ID');

    // Bind delete buttons
    document.querySelectorAll('.delete-item-btn').forEach(btn => {
      btn.addEventListener('click', (e) => {
        const idx = parseInt(e.currentTarget.getAttribute('data-index'), 10);
        cart.splice(idx, 1);
        updateSummaryUI();
      });
    });
  }

  btnTambahKue.addEventListener('click', () => {
    const selectedOption = selectKue.options[selectKue.selectedIndex];
    const cakeName = selectedOption.value;
    const price = parseInt(selectedOption.getAttribute('data-price') || '0', 10);

    if (!cakeName || price === 0) {
      alert('Silakan pilih salah satu kue terlebih dahulu.');
      selectKue.focus();
      return;
    }

    const existingItemIndex = cart.findIndex(item => item.name === cakeName);
    if (existingItemIndex > -1) {
      cart[existingItemIndex].quantity += currentQty;
    } else {
      cart.push({
        name: cakeName,
        price: price,
        quantity: currentQty
      });
    }

    // Reset inputs after adding
    currentQty = 1;
    qtyValEl.textContent = '1';
    selectKue.selectedIndex = 0;

    updateSummaryUI();
  });

  // Submit Button Mock Feedback
  const btnAjukan = document.getElementById('btn-ajukan-pesanan');
  btnAjukan.addEventListener('click', () => {
    const nama = document.getElementById('nama_pemesan').value.trim();
    if (!nama) {
      alert('Mohon lengkapi Nama Pemesan sebelum mengajukan.');
      return;
    }
    if (cart.length === 0) {
      alert('Silakan tambahkan minimal satu kue ke ringkasan pesanan.');
      return;
    }
    alert('Terima kasih ' + nama + '! Pesanan Anda berhasil diajukan dan sedang kami proses.');
  });
});
