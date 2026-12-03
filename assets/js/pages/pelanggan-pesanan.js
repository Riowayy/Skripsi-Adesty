document.addEventListener('DOMContentLoaded', () => {
    const find = id => document.getElementById(id);
    const form = find('order-form');
    const date = find('jadwal-tanggal');
    const select = find('select-kue');
    const selectedCakeName = find('selected-cake-name');
    const summary = find('summary-items-list');
    const empty = find('empty-state-view');
    const hiddenItems = find('order-items');
    const quantityInput = find('qty-val');
    const minus = find('btn-minus');
    const plus = find('btn-plus');
    const addItem = find('btn-tambah-kue');
    const error = find('order-error');
    const productsStatus = find('order-products-status');
    const quantityStatus = find('order-quantity-status');
    const retryProducts = find('retry-order-products');
    const submit = find('btn-ajukan-pesanan');
    const knownProducts = new Map();
    const cart = new Map();
    const maxQty = Number(quantityInput.max);
    const maxItems = Number(form.dataset.maxItems);
    const number = new Intl.NumberFormat('id-ID');
    const refreshFailure = 'Daftar kue dan stok gagal diperbarui. Periksa koneksi lalu coba lagi.';
    let offers = new Map();
    let loadedDate = '';
    let catalogSignature = '';
    let catalogError = '';
    let request;
    let quantityTimer;
    let cartHasIssue = false;
    let sending = false;

    function formatMoney(cents) {
        const fraction = cents % 100n;
        return 'Rp' + number.format(cents / 100n) + (fraction ? ',' + String(fraction).padStart(2, '0') : '');
    }

    function showError(message) {
        error.textContent = message;
        error.classList.toggle('hidden', message === '');
        if (message) error.focus();
    }

    function usesDailyStock(product) {
        return date.value === date.min && product.daily;
    }

    function stockLabel(product) {
        if (product.stock === null) return 'Stok belum tercatat';
        if (product.stock === 0) return 'Habis';
        return 'Sisa ' + number.format(product.stock) + ' ' + product.unit;
    }

    function stockIssue(product, count) {
        if (!usesDailyStock(product)) return '';
        if (product.stock === null) return 'Stok ' + product.name + ' belum tercatat untuk hari ini.';
        if (count <= product.stock) return '';
        return 'Stok ' + product.name + ' tidak mencukupi. Tersedia '
            + number.format(product.stock) + ' ' + product.unit + '. Silakan kurangi jumlah pesanan.';
    }

    function cartIssue(id, count) {
        if (loadedDate !== date.value || !loadedDate) return '';
        const product = offers.get(id);
        if (product) return stockIssue(product, count);
        const previous = knownProducts.get(id);
        if (previous?.daily && !previous.orderable && date.value > date.min) {
            return previous.name + ' hanya tersedia untuk pemesanan hari ini. Hapus atau ganti produk tersebut.';
        }
        return (previous?.name ?? 'Kue ini') + ' tidak tersedia pada tanggal ini. Hapus atau ganti produk tersebut.';
    }

    function canIncreaseCartQuantity(id, count) {
        return count < maxQty && loadedDate && loadedDate === date.value && !catalogError
            && !cartIssue(id, count + 1);
    }

    function renderSummary() {
        let total = 0n;
        let complete = true;
        cartHasIssue = false;
        summary.replaceChildren();
        for (const [id, count] of cart) {
            const product = knownProducts.get(id);
            const subtotal = product ? product.price * BigInt(count) : null;
            if (subtotal === null) complete = false;
            else total += subtotal;
            const issue = cartIssue(id, count);
            cartHasIssue ||= issue !== '';
            const row = find('summary-item-template').content.firstElementChild.cloneNode(true);
            const name = product?.name ?? 'Kue #' + id;
            row.dataset.cartItem = id;
            row.querySelector('[data-name]').textContent = name;
            row.querySelector('[data-unit-price]').textContent = product ? formatMoney(product.price) + '/' + product.unit : '';
            row.querySelector('[data-quantity]').textContent = count;
            row.querySelector('[data-subtotal]').textContent = subtotal === null ? '—' : formatMoney(subtotal);
            const decrease = row.querySelector('[data-quantity-step="-1"]');
            decrease.disabled = count <= 1;
            decrease.setAttribute('aria-label', 'Kurangi jumlah ' + name);
            row.querySelector('[data-quantity-step="1"]').setAttribute('aria-label', 'Tambah jumlah ' + name);
            const warning = row.querySelector('[data-stock-warning]');
            warning.textContent = issue;
            warning.hidden = !issue;
            const remove = row.querySelector('[data-remove]');
            remove.setAttribute('aria-label', 'Hapus ' + name);
            summary.append(row);
        }
        empty.classList.toggle('hidden', cart.size > 0);
        summary.classList.toggle('hidden', cart.size === 0);
        find('grand-total').textContent = complete ? formatMoney(total) : '—';
        hiddenItems.value = JSON.stringify([...cart].map(([id, quantity]) => ({id, quantity})));
        updateControls();
    }

    function renderOptions() {
        const selected = select.value;
        const placeholder = date.value ? 'Pilih kue...' : 'Pilih tanggal pesanan terlebih dahulu';
        select.replaceChildren(new Option(placeholder, ''));
        for (const product of offers.values()) {
            const stock = usesDailyStock(product);
            if (stock && product.stock === null) continue;
            let description = date.value === date.min ? 'Dibuat Sesuai Pesanan' : '';
            if (stock) {
                description = product.stock === 0
                    ? 'Dijual Hari Ini — Habis'
                    : number.format(product.stock) + ' ' + product.unit;
            }
            const price = formatMoney(product.price) + '/' + product.unit;
            const label = [product.name, description, price].filter(Boolean).join(' · ');
            const option = new Option(label, product.id);
            option.disabled = stock && product.stock === 0;
            select.add(option);
            if (product.id === selected) option.selected = true;
        }
    }

    function selectionIssue(product, quantity) {
        if (!Number.isInteger(quantity) || quantity < 1 || quantity > maxQty) {
            return 'Masukkan jumlah kue antara 1 dan ' + number.format(maxQty) + '.';
        }
        const count = (cart.get(product.id) || 0) + quantity;
        if (count > maxQty || (!cart.has(product.id) && cart.size >= maxItems)) {
            return 'Jumlah kue atau jenis kue melebihi batas pengajuan.';
        }
        return stockIssue(product, count);
    }

    function updateControls() {
        const ready = !!loadedDate && loadedDate === date.value && !catalogError;
        const available = Array.from(select.options).some(option => option.value && !option.disabled);
        const noDailyStock = ready && date.value === date.min && !available;
        const dailyStockMessage = 'Stok kue hari ini belum tersedia';
        if (ready && !available) {
            select.options[0].text = noDailyStock ? dailyStockMessage : 'Tidak ada kue tersedia';
            select.selectedIndex = 0;
        }
        const selected = offers.get(select.value);
        selectedCakeName.firstElementChild.textContent = selected?.name ?? '';
        selectedCakeName.hidden = !selected;
        const product = ready ? selected : null;
        const quantity = quantityInput.valueAsNumber;
        const issue = product ? selectionIssue(product, quantity) : '';
        const stock = product && usesDailyStock(product) ? stockLabel(product) + '.' : '';
        quantityStatus.textContent = issue || stock;
        quantityStatus.hidden = !quantityStatus.textContent;
        quantityStatus.classList.toggle('text-red-700', !!issue);
        quantityStatus.classList.toggle('text-gray-600', !issue);
        quantityInput.setAttribute('aria-invalid', String(!!issue));
        select.disabled = !ready || !available;
        minus.disabled = quantity === 1;
        plus.disabled = quantity === maxQty;
        addItem.disabled = !available || !product || !!issue || !!request;
        submit.disabled = sending || !ready || !!request || cartHasIssue || !cart.size;
        for (const button of summary.querySelectorAll('[data-quantity-step="1"]')) {
            const id = button.closest('[data-cart-item]').dataset.cartItem;
            button.disabled = !canIncreaseCartQuantity(id, cart.get(id));
        }

        const message = catalogError || (!date.value ? 'Pilih tanggal pesanan terlebih dahulu untuk melihat kue yang tersedia.'
            : !ready ? 'Memuat pilihan kue…'
            : noDailyStock ? dailyStockMessage
            : !available ? 'Tidak ada kue yang dapat dipesan pada tanggal ini.' : '');
        productsStatus.textContent = message;
        productsStatus.hidden = !message;
        productsStatus.classList.toggle('text-red-700', !!catalogError);
        retryProducts.hidden = catalogError !== refreshFailure;
    }

    async function readProducts(activeRequest) {
        const timeout = window.setTimeout(() => activeRequest.controller.abort(), 8000);
        try {
            const url = new URL(form.action);
            url.searchParams.set('products', activeRequest.date);
            const response = await fetch(url, {cache: 'no-store', signal: activeRequest.controller.signal});
            const data = await response.json();
            if (request !== activeRequest) return false;
            if (data.today) date.min = data.today;
            if (!response.ok) {
                catalogError = response.status === 422 ? data.error : refreshFailure;
                return false;
            }
            const signature = JSON.stringify(data.products);
            if (signature !== catalogSignature || loadedDate !== activeRequest.date) {
                catalogSignature = signature;
                loadedDate = activeRequest.date;
                offers = new Map(data.products.map(product => {
                    const item = {...product, price: BigInt(product.price)};
                    knownProducts.set(item.id, item);
                    return [item.id, item];
                }));
                renderOptions();
                renderSummary();
            }
            return true;
        } catch {
            if (request === activeRequest) catalogError = refreshFailure;
            return false;
        } finally {
            window.clearTimeout(timeout);
            if (request === activeRequest) {
                request = null;
                updateControls();
            }
        }
    }

    function refreshProducts() {
        window.clearTimeout(quantityTimer);
        if (request?.date === date.value) return request.promise;
        request?.controller.abort();
        request = null;
        catalogError = '';
        if (loadedDate !== date.value) {
            loadedDate = '';
            offers.clear();
            renderOptions();
            renderSummary();
        }
        if (!date.value || date.value < date.min) {
            if (date.value) catalogError = 'Pilih tanggal hari ini atau setelahnya (WITA).';
            updateControls();
            return Promise.resolve(false);
        }
        request = {date: date.value, controller: new AbortController()};
        request.promise = readProducts(request);
        updateControls();
        return request.promise;
    }

    function quantityChanged() {
        updateControls();
        window.clearTimeout(quantityTimer);
        quantityTimer = window.setTimeout(refreshProducts, 250);
    }

    try {
        for (const {id, quantity} of JSON.parse(hiddenItems.value || '[]')) {
            if (typeof id === 'string' && /^[1-9]\d{0,18}$/.test(id)
                && Number.isInteger(quantity) && quantity > 0 && quantity <= maxQty && cart.size < maxItems) {
                cart.set(id, quantity);
            }
        }
    } catch {
        cart.clear();
    }

    for (const [button, step] of [[minus, -1], [plus, 1]]) {
        button.addEventListener('click', () => {
            const current = Math.trunc(quantityInput.valueAsNumber || 1);
            quantityInput.value = Math.max(1, Math.min(maxQty, current + step));
            quantityChanged();
        });
    }
    quantityInput.addEventListener('input', quantityChanged);
    quantityInput.addEventListener('focus', () => {
        if (quantityInput.value !== '1') return;
        quantityInput.value = '';
        updateControls();
    });
    quantityInput.addEventListener('blur', () => {
        if (quantityInput.value !== '') return;
        quantityInput.value = '1';
        updateControls();
    });
    quantityInput.addEventListener('keydown', event => {
        if (event.key !== 'Enter') return;
        event.preventDefault();
        addItem.click();
    });
    addItem.addEventListener('click', async () => {
        const id = select.value;
        const quantity = quantityInput.valueAsNumber;
        const selectedDate = date.value;
        if (!await refreshProducts() || selectedDate !== date.value || quantity !== quantityInput.valueAsNumber) return;
        const product = offers.get(id);
        if (!product) {
            showError('Kue yang dipilih sudah tidak tersedia pada tanggal ini.');
            return;
        }
        if (select.value !== id || selectionIssue(product, quantity)) return;
        cart.set(id, (cart.get(id) || 0) + quantity);
        select.selectedIndex = 0;
        quantityInput.value = '1';
        showError('');
        renderSummary();
    });
    summary.addEventListener('click', async event => {
        const button = event.target.closest('[data-remove], [data-quantity-step]');
        if (!button || button.disabled) return;
        const id = button.closest('[data-cart-item]').dataset.cartItem;
        if (button.hasAttribute('data-remove')) {
            cart.delete(id);
            showError('');
            renderSummary();
            return;
        }
        const step = Number(button.dataset.quantityStep);
        const count = cart.get(id);
        if (step === 1) {
            const selectedDate = date.value;
            if (!await refreshProducts() || date.value !== selectedDate || cart.get(id) !== count
                || !canIncreaseCartQuantity(id, count)) return;
        }
        if (count <= 1 && step === -1) return;
        cart.set(id, count + step);
        showError('');
        renderSummary();
        const row = summary.querySelector('[data-cart-item="' + id + '"]');
        (row.querySelector('[data-quantity-step="' + step + '"]:enabled')
            ?? row.querySelector('button:enabled')).focus({preventScroll: true});
    });

    date.addEventListener('change', refreshProducts);
    select.addEventListener('change', () => {
        updateControls();
        refreshProducts();
    });
    retryProducts.addEventListener('click', refreshProducts);
    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) refreshProducts();
    });
    window.setInterval(() => {
        if (!document.hidden && date.value === date.min) refreshProducts();
    }, 30000);

    const schedule = find('jadwal-jam');
    const updateSchedule = () => find('schedule-note').classList.toggle('hidden',
        schedule.value === '' || (schedule.value >= '07:00' && schedule.value <= '13:00'));
    schedule.addEventListener('input', updateSchedule);
    updateSchedule();

    form.addEventListener('submit', event => {
        if (submit.disabled) {
            event.preventDefault();
            return;
        }
        sending = true;
        updateControls();
        submit.lastElementChild.textContent = 'Mengirim pengajuan…';
    });
    window.addEventListener('pageshow', () => {
        sending = false;
        submit.lastElementChild.textContent = 'Pesan Sekarang';
        refreshProducts();
    });
    renderSummary();
    if (date.value) refreshProducts();
    if (!error.classList.contains('hidden')) error.focus();

    const toggle = find('toggle-map');
    const picker = find('map-picker');
    const geotag = find('geotag_input');
    const useLocation = find('use-device-location');
    const centerLocation = find('center-device-location');
    const locationButtons = [useLocation, centerLocation];
    const locationStatus = [find('geotag-status'), find('map-location-status')];
    let map;
    let marker;
    let loading = false;
    let locationRevision = 0;

    function showLocation(message) {
        locationStatus.forEach(element => { element.textContent = message; });
    }

    function showMapPoint(latitude, longitude, center = false) {
        if (!map) return;
        const point = [latitude, longitude];
        if (marker) marker.setLatLng(point);
        else marker = L.circleMarker(point, {radius: 7, color: '#184c3a'}).addTo(map);
        if (center) map.setView(point, 16);
    }

    function syncMapPoint() {
        const parts = geotag.value.trim().match(/^(-?\d{1,3}(?:\.\d{1,7})?)\s*,\s*(-?\d{1,3}(?:\.\d{1,7})?)$/);
        if (!parts) return;
        const latitude = Number(parts[1]);
        const longitude = Number(parts[2]);
        if (Math.abs(latitude) <= 90 && Math.abs(longitude) <= 180) {
            showMapPoint(latitude, longitude, true);
        }
    }

    function setLocation(latitude, longitude, center = false) {
        locationRevision++;
        geotag.value = latitude.toFixed(7) + ', ' + longitude.toFixed(7);
        showMapPoint(latitude, longitude, center);
    }

    geotag.addEventListener('input', () => {
        locationRevision++;
        showLocation('');
    });
    geotag.addEventListener('change', syncMapPoint);

    function useDeviceLocation() {
        if (!window.isSecureContext || !navigator.geolocation) {
            showLocation('Lokasi perangkat memerlukan HTTPS dan browser yang mendukung. Pilih titik di peta atau isi koordinat.');
            return;
        }
        const revision = ++locationRevision;
        locationButtons.forEach(button => { button.disabled = true; });
        showLocation('Mencari lokasi perangkat…');
        function finish() {
            locationButtons.forEach(button => { button.disabled = false; });
            return revision === locationRevision;
        }
        navigator.geolocation.getCurrentPosition(({coords}) => {
            if (!finish()) return;
            setLocation(coords.latitude, coords.longitude, true);
            showLocation('Lokasi perangkat sudah diisi. Periksa apakah titiknya sesuai dengan alamat.');
        }, ({code}) => {
            if (!finish()) return;
            showLocation(code === 1
                ? 'Izin lokasi ditolak. Izinkan di pengaturan browser atau pilih titik di peta.'
                : 'Lokasi belum ditemukan. Coba lagi atau pilih titik di peta.');
        }, {enableHighAccuracy: true, timeout: 12000});
    }
    locationButtons.forEach(button => button.addEventListener('click', useDeviceLocation));

    toggle.addEventListener('click', () => {
        const visible = picker.classList.toggle('hidden') === false;
        toggle.setAttribute('aria-expanded', String(visible));
        toggle.setAttribute('aria-label', visible ? 'Tutup peta' : 'Buka peta');
        if (!visible) return;
        if (map) {
            map.invalidateSize();
            return;
        }
        if (loading) return;
        loading = true;
        const css = document.createElement('link');
        css.rel = 'stylesheet';
        css.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
        css.integrity = 'sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=';
        css.crossOrigin = 'anonymous';
        const script = document.createElement('script');
        script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
        script.integrity = 'sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=';
        script.crossOrigin = 'anonymous';
        script.addEventListener('error', () => {
            loading = false;
            css.remove();
            script.remove();
            find('map-notice').textContent = 'Peta belum dapat dimuat. Isi koordinat secara manual.';
        });
        script.addEventListener('load', () => {
            map = L.map('order-map').setView([-2.5, 118], 5);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            }).on('tileerror', () => {
                find('map-notice').textContent = 'Sebagian peta belum dapat dimuat. Koordinat juga dapat diisi secara manual.';
            }).addTo(map);
            map.on('click', ({latlng}) => {
                setLocation(latlng.lat, latlng.wrap().lng);
                showLocation('');
            });
            centerLocation.hidden = false;
            centerLocation.classList.add('flex');
            syncMapPoint();
        });
        document.head.append(css, script);
    });
});

(() => {
    const find = id => document.getElementById(id);
    const form = find('order-form');
    const qrisPanel = find('customer-qris-panel');
    const pickupNote = find('customer-qris-pickup');
    const cashNote = find('customer-cash-submission');
    const deliveryNote = find('delivery-note');
    const receiptLabel = find('payment-receipt-label');
    const proof = find('customer-payment-proof');
    const proofError = find('customer-proof-error');
    const preview = find('customer-proof-preview');
    const image = preview.querySelector('img');
    let previewUrl;

    function setProofError(message) {
        proof.setCustomValidity(message);
        proofError.textContent = message;
        proofError.hidden = !message;
    }

    function updateProofPreview() {
        if (previewUrl) URL.revokeObjectURL(previewUrl);
        previewUrl = undefined;
        image.removeAttribute('src');
        const file = proof.files[0];
        const message = file && (file.size === 0 || file.size > Number(proof.dataset.maxBytes)
            ? 'Pilih gambar yang tidak kosong dan berukuran maksimal 5 MB.'
            : file.type && !proof.accept.split(',').includes(file.type)
                ? 'Pilih gambar JPG, PNG, atau WebP.' : '');
        setProofError(message || '');
        preview.hidden = !file;
        image.hidden = !file || !!message;
        if (file && !message) {
            previewUrl = URL.createObjectURL(file);
            image.src = previewUrl;
        }
    }

    function clearProof() {
        proof.value = '';
        updateProofPreview();
    }

    function updateQrisDisplay() {
        const delivery = form.elements.metode_pengambilan.value === 'delivery';
        const isQris = form.elements.metode_pembayaran.value === 'qris';
        const timing = form.elements.waktu_pembayaran.value;
        deliveryNote.hidden = !delivery;
        receiptLabel.textContent = delivery ? 'Saat Diterima' : 'Saat Pengambilan';
        pickupNote.textContent = delivery
            ? 'Pembayaran QRIS dilakukan saat pesanan diterima.'
            : 'Pembayaran QRIS dilakukan di toko saat pengambilan pesanan.';
        const needsProof = isQris && timing === 'submission';
        qrisPanel.classList.toggle('hidden', !needsProof);
        proof.disabled = !needsProof;
        proof.required = needsProof;
        if (!needsProof && proof.files.length) clearProof();
        cashNote.classList.toggle('hidden', isQris || timing !== 'submission');
        pickupNote.classList.toggle('hidden', !(isQris && timing === 'pickup'));
    }

    image.addEventListener('error', () => {
        if (!previewUrl) return;
        image.hidden = true;
        setProofError('Gambar tidak dapat dibuka. Pilih gambar lain.');
    });
    proof.addEventListener('change', updateProofPreview);
    find('customer-proof-remove').addEventListener('click', () => {
        clearProof();
        proof.focus();
    });
    form.querySelectorAll(
        'input[name="metode_pembayaran"], input[name="waktu_pembayaran"], input[name="metode_pengambilan"]'
    ).forEach(input => input.addEventListener('change', updateQrisDisplay));
    updateQrisDisplay();
})();
