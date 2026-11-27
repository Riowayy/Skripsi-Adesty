    // State Awal Keranjang Sesuai Prompt (Putu Ayu 3 pcs, Risoles 1 pcs -> Total Rp13.000)
    let cart = {
      p1: { name: 'Putu Ayu', price: 3000, qty: 3, maxStock: 12 },
      p2: { name: 'Risoles', price: 4000, qty: 1, maxStock: 16 }
    };
    let currentPaymentMethod = 'cash';

    function formatRupiah(num) {
      return 'Rp' + Number(num).toLocaleString('id-ID');
    }

    function renderCart() {
      const container = document.getElementById('cartItemList');
      container.innerHTML = '';
      
      const keys = Object.keys(cart);
      let totalQty = 0;
      let totalPrice = 0;

      if (keys.length === 0) {
        container.innerHTML = `
          <div class="py-6 text-center text-[#87918A]">
            <span class="material-symbols-outlined text-[28px] mb-1">remove_shopping_cart</span>
            <p class="text-xs">Keranjang masih kosong.</p>
          </div>
        `;
      } else {
        keys.forEach(id => {
          const item = cart[id];
          const subtotal = item.price * item.qty;
          totalQty += item.qty;
          totalPrice += subtotal;

          // Struktur Item Keranjang Konsisten & Rapi
          const itemEl = document.createElement('div');
          itemEl.className = "p-2.5 bg-[#FCFBF7] rounded-lg border border-[#E4E5DF] flex flex-col gap-1.5";
          itemEl.innerHTML = `
            <!-- Baris 1: Nama Produk & Ikon Hapus -->
            <div class="flex items-center justify-between">
              <span class="text-[13px] font-semibold text-[#1C201D] truncate pr-2">${item.name}</span>
              <button type="button" onclick="removeItem('${id}')" class="text-[#87918A] hover:text-red-600 transition-colors p-0.5">
                <span class="material-symbols-outlined text-[16px]">delete</span>
              </button>
            </div>
            <!-- Baris 2: Harga Satuan -->
            <div class="text-[11px] text-[#5D6660]">
              ${formatRupiah(item.price)} / pcs
            </div>
            <!-- Baris 3: Stepper [-] qty [+] & Subtotal -->
            <div class="flex items-center justify-between pt-1">
              <div class="flex items-center border border-[#E4E5DF] rounded bg-white overflow-hidden">
                <button type="button" onclick="updateQty('${id}', -1)" class="w-6 h-6 flex items-center justify-center hover:bg-[#F1EFE9] text-[#1C201D] transition-colors text-xs font-bold leading-none">−</button>
                <span class="w-7 text-center text-xs font-semibold text-[#1C201D]">${item.qty}</span>
                <button type="button" onclick="updateQty('${id}', 1)" class="w-6 h-6 flex items-center justify-center hover:bg-[#F1EFE9] text-[#1C201D] transition-colors text-xs font-bold leading-none">+</button>
              </div>
              <span class="text-xs font-bold text-[#184C3A]">${formatRupiah(subtotal)}</span>
            </div>
          `;
          container.appendChild(itemEl);
        });
      }

      document.getElementById('summaryTotalQty').textContent = `${totalQty} pcs`;
      document.getElementById('summaryTotalPrice').textContent = formatRupiah(totalPrice);

      calculateChange();
    }

    function addToCart(id, name, price, maxStock) {
      if (cart[id]) {
        if (cart[id].qty < maxStock) {
          cart[id].qty += 1;
        } else {
          alert('Batas stok tersedia telah tercapai.');
          return;
        }
      } else {
        cart[id] = { name, price, qty: 1, maxStock };
      }
      renderCart();
    }

    function updateQty(id, delta) {
      if (!cart[id]) return;
      const nextQty = cart[id].qty + delta;
      if (nextQty <= 0) {
        delete cart[id];
      } else if (nextQty <= cart[id].maxStock) {
        cart[id].qty = nextQty;
      } else {
        alert('Jumlah melebihi stok yang tersedia.');
      }
      renderCart();
    }

    function removeItem(id) {
      delete cart[id];
      renderCart();
    }

    function clearCart() {
      cart = {};
      renderCart();
    }

    function getCartTotal() {
      let sum = 0;
      for (const k in cart) {
        sum += cart[k].price * cart[k].qty;
      }
      return sum;
    }

    function calculateChange() {
      const total = getCartTotal();
      const inputVal = Number(document.getElementById('buyerCashInput').value) || 0;
      const changeEl = document.getElementById('displayChange');
      const noteEl = document.getElementById('changeNote');

      const diff = inputVal - total;

      if (total === 0) {
        changeEl.textContent = formatRupiah(0);
        changeEl.className = "font-bold text-sm text-[#5D6660]";
        noteEl.textContent = "Belum ada produk dipilih.";
        noteEl.className = "text-[11px] text-[#5D6660]";
        return;
      }

      if (diff >= 0) {
        changeEl.textContent = formatRupiah(diff);
        changeEl.className = "font-bold text-sm text-[#C47A35]";
        noteEl.textContent = "Uang pembayaran mencukupi.";
        noteEl.className = "text-[11px] text-[#184C3A] font-medium";
      } else {
        changeEl.textContent = 'Kurang ' + formatRupiah(Math.abs(diff));
        changeEl.className = "font-bold text-sm text-red-600";
        noteEl.textContent = "Uang belum cukup untuk menyelesaikan transaksi.";
        noteEl.className = "text-[11px] text-red-600 font-medium";
      }
    }

    function setQuickCash(val) {
      if (val === 'exact') {
        document.getElementById('buyerCashInput').value = getCartTotal();
      } else {
        document.getElementById('buyerCashInput').value = val;
      }
      calculateChange();
    }

    function setPaymentMethod(method) {
      currentPaymentMethod = method;
      const btnCash = document.getElementById('btnPayCash');
      const btnQris = document.getElementById('btnPayQris');
      const qrisSection = document.getElementById('qrisSection');

      if (method === 'cash') {
        btnCash.className = "py-2 px-3 rounded-lg border text-xs font-semibold flex items-center justify-center gap-1.5 transition-all bg-[#184C3A] border-[#184C3A] text-white shadow-xs";
        btnQris.className = "py-2 px-3 rounded-lg border text-xs font-semibold flex items-center justify-center gap-1.5 transition-all bg-[#FCFBF7] border-[#E4E5DF] text-[#5D6660] hover:text-[#1C201D]";
        qrisSection.classList.add('hidden');
      } else {
        btnQris.className = "py-2 px-3 rounded-lg border text-xs font-semibold flex items-center justify-center gap-1.5 transition-all bg-[#184C3A] border-[#184C3A] text-white shadow-xs";
        btnCash.className = "py-2 px-3 rounded-lg border text-xs font-semibold flex items-center justify-center gap-1.5 transition-all bg-[#FCFBF7] border-[#E4E5DF] text-[#5D6660] hover:text-[#1C201D]";
        qrisSection.classList.remove('hidden');
      }
      calculateChange();
    }

    function filterProducts() {
      const keyword = document.getElementById('searchProduct').value.toLowerCase().trim();
      const cards = document.querySelectorAll('.product-card');
      cards.forEach(card => {
        const name = card.getAttribute('data-name');
        if (name.includes(keyword)) {
          card.style.display = 'flex';
        } else {
          card.style.display = 'none';
        }
      });
    }

    let trxCounter = 3;
    function saveTransaction() {
      const total = getCartTotal();
      if (total <= 0) {
        alert('Pilih minimal satu produk sebelum menyimpan transaksi.');
        return;
      }

      const inputVal = Number(document.getElementById('buyerCashInput').value) || 0;
      if (inputVal < total) {
        alert('Uang pembeli belum mencukupi total belanja.');
        return;
      }

      let totalPcs = 0;
      for (const k in cart) totalPcs += cart[k].qty;

      // Catat ke tabel riwayat bawah secara rapi
      const timeStr = new Intl.DateTimeFormat('id-ID', {
        timeZone: 'Asia/Makassar',
        hour: '2-digit',
        minute: '2-digit',
        hourCycle: 'h23'
      }).format(new Date()) + ' WITA';
      const codeStr = '#TRX-00' + trxCounter++;

      const tbody = document.getElementById('todayTrxBody');
      const tr = document.createElement('tr');
      tr.className = "hover:bg-[#FCFBF7] transition-colors";
      tr.innerHTML = `
        <td class="py-2.5 px-3 font-semibold text-[#184C3A]">${codeStr}</td>
        <td class="py-2.5 px-3 text-[#5D6660]">${timeStr}</td>
        <td class="py-2.5 px-3">${totalPcs} pcs</td>
        <td class="py-2.5 px-3"><span class="px-2 py-0.5 rounded bg-[#F1EFE9] text-[#1C201D] font-medium">${currentPaymentMethod === 'cash' ? 'Tunai' : 'QRIS'}</span></td>
        <td class="py-2.5 px-3 text-right font-bold text-[#1C201D]">${formatRupiah(total)}</td>
        <td class="py-2.5 px-3 text-center"><span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-semibold border border-emerald-200">Selesai</span></td>
      `;
      tbody.prepend(tr);

      alert(`Transaksi ${codeStr} berhasil disimpan.`);
      clearCart();
    }

    // Inisialisasi Tampilan Awal
    window.addEventListener('DOMContentLoaded', () => {
      renderCart();
    });
