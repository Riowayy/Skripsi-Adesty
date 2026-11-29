(() => {
    const find = (id) => document.getElementById(id);
    const form = find('posForm');
    const save = find('saveTransaction');
    const cashInput = find('buyerCashInput');
    const confirmed = find('qrisConfirmed');
    const cartList = find('cartItemList');
    const emptyCart = find('emptyCart');
    const cartQuantityError = find('cartQuantityError');
    const cards = [...document.querySelectorAll('.product-card')];
    const cart = new Map();
    const storageKey = 'berkat-pos:' + location.pathname;
    const money = new Intl.NumberFormat('id-ID');
    const cashButton = find('btnPayCash');
    const qrisButton = find('btnPayQris');
    const qrisDialog = find('qrisDialog');
    const activeClasses = ['bg-[#184C3A]', 'border-[#184C3A]', 'text-white', 'shadow-xs'];
    const inactiveClasses = ['bg-[#FCFBF7]', 'border-[#E4E5DF]', 'text-[#5D6660]', 'hover:text-[#1C201D]'];
    const maxCents = 99999999999999n;
    const stored = readState();
    const legacyQrisDraft = stored?.pending?.method === 'qris' && !stored.pending.qris_proof;
    let pending = legacyQrisDraft ? null : stored?.pending ?? null;
    const draftKey = pending?.key ?? stored?.draftKey ?? form.dataset.key;
    let method = 'cash';
    let total = 0n;
    let saving = false;
    const camera = createPosQrisCamera(updatePayment);

    function readState() {
        try {
            const state = JSON.parse(sessionStorage.getItem(storageKey));
            const sameCashier = state?.cashier && state.cashier === form.dataset.cashier;
            return sameCashier || state?.session === form.dataset.csrf ? state : null;
        } catch {
            return null;
        }
    }

    function storeState(state) {
        try {
            if (state) {
                sessionStorage.setItem(storageKey, JSON.stringify({cashier: form.dataset.cashier, session: form.dataset.csrf, ...state}));
            } else {
                sessionStorage.removeItem(storageKey);
            }
            return true;
        } catch {
            return false;
        }
    }

    function decimal(cents) {
        return (cents / 100n) + '.' + String(cents % 100n).padStart(2, '0');
    }

    function rupiah(cents) {
        const [whole, fraction] = decimal(cents).split('.');
        return 'Rp' + money.format(BigInt(whole)) + (fraction === '00' ? '' : ',' + fraction);
    }

    function readCash() {
        const amount = window.moneyInput.parse(cashInput.value);
        const parts = /^(\d{1,12})(?:\.(\d{1,2}))?$/.exec(amount || '');
        return parts ? BigInt(parts[1]) * 100n + BigInt((parts[2] || '').padEnd(2, '0')) : null;
    }

    function notice(message, reload = false) {
        const status = find('posNotice');
        status.textContent = message;
        status.classList.toggle('hidden', message === '');
        find('posReload').classList.toggle('hidden', !reload);
    }

    function updatePayment() {
        const invalidQuantity = cartList.querySelector('[data-quantity]:invalid');
        cartQuantityError.hidden = invalidQuantity === null;
        cartQuantityError.textContent = invalidQuantity
            ? 'Masukkan jumlah bulat antara 1 dan ' + money.format(Number(invalidQuantity.max)) + ' sesuai stok.'
            : '';
        const isCash = method === 'cash';
        const received = isCash ? readCash() : null;
        const sufficient = received !== null && received >= total;
        const cashEntered = cashInput.value !== '';
        const invalidCash = isCash && cart.size > 0 && cashEntered && received === null;
        const underpaid = isCash && cart.size > 0 && received !== null && received < total;
        const note = find('changeNote');
        find('changeLabel').textContent = underpaid ? 'Kekurangan:' : 'Kembalian:';
        find('displayChange').textContent = isCash
            ? rupiah(underpaid ? total - received : sufficient ? received - total : 0n)
            : '—';
        if (!isCash) {
            cashInput.value = cart.size > 0 ? decimal(total) : '';
            window.moneyInput.format(cashInput, true);
        }
        note.textContent = !isCash || !cart.size || !cashEntered ? ''
            : invalidCash ? 'Masukkan nominal pembayaran yang valid.'
            : underpaid ? 'Uang pembeli belum mencukupi.'
            : 'Uang pembayaran mencukupi.';
        note.classList.toggle('text-red-600', invalidCash || underpaid);
        note.classList.toggle('text-[#184C3A]', !invalidCash && !underpaid);
        cashInput.setAttribute('aria-invalid', String(invalidCash || underpaid));
        find('posControls').disabled = !!pending || saving;
        save.disabled = saving || (!pending &&
            (!cart.size || invalidQuantity || total > maxCents || (isCash ? !sufficient : !confirmed.checked || !camera.photo)));
        find('saveLabel').textContent = saving ? 'Menyimpan transaksi…' : pending ? 'Periksa transaksi yang sama' : 'Simpan Transaksi';
        for (const card of cards) {
            card.querySelector('[data-add]').disabled = !!pending || (cart.get(card.dataset.id)?.quantity || 0) >= Number(card.dataset.stock);
        }
    }

    function cartItemFromCard(card, quantity) {
        const {id, name, unit, price, stock} = card.dataset;
        return {id, name, unit, price: BigInt(price), stock: Number(stock), quantity};
    }

    function renderCart() {
        cartList.replaceChildren();
        emptyCart.hidden = cart.size > 0;
        cartList.append(emptyCart);
        for (const item of cart.values()) {
            const row = find('cartItemTemplate').content.firstElementChild.cloneNode(true);
            row.dataset.id = item.id;
            row.querySelector('[data-name]').textContent = item.name;
            row.querySelector('[data-unit-price]').textContent = rupiah(item.price) + ' / ' + item.unit;
            const input = row.querySelector('[data-quantity]');
            input.value = item.quantity;
            input.max = item.stock;
            input.setAttribute('aria-label', 'Jumlah ' + item.name);
            row.querySelector('[data-remove]').setAttribute('aria-label', 'Hapus ' + item.name);
            row.querySelector('[data-decrease]').setAttribute('aria-label', 'Kurangi ' + item.name);
            row.querySelector('[data-increase]').setAttribute('aria-label', 'Tambah jumlah ' + item.name);
            cartList.append(row);
        }
        updateCartTotals();
    }

    function updateCartTotals() {
        let quantity = 0;
        total = 0n;
        for (const row of cartList.querySelectorAll('[data-id]')) {
            const item = cart.get(row.dataset.id);
            const subtotal = item.price * BigInt(item.quantity);
            quantity += item.quantity;
            total += subtotal;
            row.querySelector('[data-subtotal]').textContent = rupiah(subtotal);
            row.querySelector('[data-increase]').disabled = item.quantity >= item.stock;
        }
        find('summaryTotalQty').textContent = money.format(quantity);
        find('summaryTotalPrice').textContent = rupiah(total);
        confirmed.checked = false;
        camera.reset();
    }

    function setMethod(next) {
        if (next === method) return;
        method = next;
        confirmed.checked = false;
        cashInput.value = '';
        cashInput.readOnly = method === 'qris';
        find('cashInputLabel').textContent = method === 'cash' ? 'Uang Pembeli (Rp)' : 'Nominal QRIS (Rp)';
        find('qrisSection').classList.toggle('hidden', method !== 'qris');
        for (const [button, name] of [[cashButton, 'cash'], [qrisButton, 'qris']]) {
            const active = name === method;
            button.classList.remove(...(active ? inactiveClasses : activeClasses));
            button.classList.add(...(active ? activeClasses : inactiveClasses));
            button.setAttribute('aria-pressed', String(active));
        }
        camera.reset();
    }

    find('searchProduct').addEventListener('input', (event) => {
        const query = event.target.value.trim().toLowerCase();
        let visible = 0;
        for (const card of cards) {
            const matches = card.dataset.name.toLowerCase().includes(query);
            card.classList.toggle('hidden', !matches);
            visible += Number(matches);
        }
        find('noProducts').hidden = visible !== 0;
    });
    find('productGrid').addEventListener('click', (event) => {
        const button = event.target.closest('[data-add]');
        if (!button || pending) return;
        const card = button.closest('.product-card');
        const {id} = card.dataset;
        const item = cart.get(id) ?? cartItemFromCard(card, 0);
        if (item.quantity >= item.stock || (!cart.has(id) && cart.size >= 100)) return;
        item.quantity++;
        cart.set(id, item);
        renderCart();
    });
    cartList.addEventListener('click', (event) => {
        const button = event.target.closest('button');
        if (!button || pending) return;
        const item = cart.get(button.closest('[data-id]').dataset.id);
        if (button.hasAttribute('data-increase') && item.quantity < item.stock) item.quantity++;
        if (button.hasAttribute('data-decrease')) item.quantity--;
        if (button.hasAttribute('data-remove') || item.quantity === 0) cart.delete(item.id);
        renderCart();
    });
    cartList.addEventListener('input', event => {
        const input = event.target;
        if (!input.matches('[data-quantity]') || pending) return;
        const item = cart.get(input.closest('[data-id]').dataset.id);
        if (!input.validity.valid || item.quantity === input.valueAsNumber) {
            updatePayment();
            return;
        }
        item.quantity = input.valueAsNumber;
        updateCartTotals();
    });
    cartList.addEventListener('keydown', event => {
        if (event.key === 'Enter' && event.target.matches('[data-quantity]')) event.preventDefault();
    });
    find('clearCart').addEventListener('click', () => {
        cart.clear();
        cashInput.value = '';
        renderCart();
    });
    cashButton.addEventListener('click', () => setMethod('cash'));
    qrisButton.addEventListener('click', () => setMethod('qris'));
    find('qrisPreview').addEventListener('click', () => qrisDialog.showModal());
    find('qrisClose').addEventListener('click', () => qrisDialog.close());
    cashInput.addEventListener('input', updatePayment);
    confirmed.addEventListener('change', updatePayment);

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (save.disabled) return;
        const draft = pending ?? {
            key: draftKey,
            date: form.dataset.date,
            method,
            items: [...cart.values()].map(({id, quantity}) => ({id, quantity})),
            quoted_total: decimal(total),
            received: method === 'cash' ? decimal(readCash()) : null,
            qris_confirmed: confirmed.checked,
            ...(method === 'qris' ? {qris_proof: {capture: 'camera', image: camera.photo}} : {}),
        };
        if (!pending && !storeState({pending: draft})) {
            notice('Draf transaksi tidak dapat disimpan di tab ini. Coba lagi setelah penyimpanan browser tersedia.');
            return;
        }
        pending = draft;
        saving = true;
        notice('');
        updatePayment();

        try {
            const response = await fetch(location.pathname, {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'X-CSRF-Token': form.dataset.csrf},
                body: JSON.stringify(pending),
            });
            if (response.status === 401 || response.status === 403) {
                notice('Sesi tidak dapat digunakan. Buka kembali halaman penjualan untuk memeriksa daftar transaksi.', true);
                return;
            }
            const result = await response.json();
            if (response.ok && result.number) {
                camera.reset();
                const change = result.change === null ? '' : ' Kembalian ' + rupiah(BigInt(result.change.replace('.', ''))) + '.';
                const message = 'Transaksi ' + result.number + ' tersimpan.' + change;
                storeState({message});
                notice(message);
                location.reload();
            } else if (result.outcome === 'not_saved') {
                // Keep this key for edits so an earlier request with a lost response cannot create a second sale.
                if (!storeState({draftKey})) {
                    notice(result.error + ' Keranjang terkunci karena draf tidak dapat diperbarui di tab ini.');
                    return;
                }
                pending = null;
                if (cart.size === 0) {
                    const quantities = new Map(draft.items.map(({id, quantity}) => [id, quantity]));
                    setMethod(draft.method);
                    for (const card of cards) {
                        const {id} = card.dataset;
                        if (quantities.has(id)) {
                            cart.set(id, cartItemFromCard(card, quantities.get(id)));
                        }
                    }
                    if (method === 'cash') {
                        cashInput.value = draft.received ?? '';
                        window.moneyInput.format(cashInput, true);
                    }
                    renderCart();
                }
                confirmed.checked = false;
                notice(result.error, response.status === 409);
            } else {
                const detail = result.error ? ' ' + result.error : '';
                notice('Hasil pemeriksaan belum pasti.' + detail + ' Gunakan kembali tombol Periksa transaksi yang sama.');
            }
        } catch {
            notice('Status penyimpanan belum diketahui. Periksa transaksi yang sama.');
        } finally {
            saving = false;
            updatePayment();
        }
    });
    renderCart();
    if (stored?.message) {
        notice(stored.message);
        storeState(null);
    } else if (pending) {
        notice('Ada penyimpanan yang perlu diperiksa. Gunakan tombol di bawah untuk transaksi yang sama.');
    } else if (legacyQrisDraft) {
        storeState(null);
        notice('Draf QRIS lama belum memiliki bukti foto. Periksa daftar transaksi sebelum membuat transaksi baru.');
    }
})();
