document.addEventListener('DOMContentLoaded', () => {
    const find = id => document.getElementById(id);
    const form = find('order-form');
    const select = find('select-kue');
    const summary = find('summary-items-list');
    const empty = find('empty-state-view');
    const hiddenItems = find('order-items');
    const error = find('order-error');
    const submit = find('btn-ajukan-pesanan');
    const products = new Map([...select.options].filter(option => option.value).map(option => [
        option.value, {name: option.dataset.name, price: BigInt(option.dataset.price)},
    ]));
    const cart = new Map();
    const maxQty = Number(form.dataset.maxQuantity);
    const maxItems = Number(form.dataset.maxItems);
    const number = new Intl.NumberFormat('id-ID');
    let quantity = 1;

    function formatMoney(cents) {
        const fraction = cents % 100n;
        return 'Rp' + number.format(cents / 100n) + (fraction ? ',' + String(fraction).padStart(2, '0') : '');
    }

    function showError(message) {
        error.textContent = message;
        error.classList.toggle('hidden', message === '');
        if (message) error.focus();
    }

    function renderSummary() {
        let total = 0n;
        summary.replaceChildren();
        for (const [id, count] of cart) {
            const product = products.get(id);
            const subtotal = product.price * BigInt(count);
            total += subtotal;
            const row = find('summary-item-template').content.firstElementChild.cloneNode(true);
            row.querySelector('[data-name]').textContent = product.name;
            row.querySelector('[data-quantity]').textContent = count + ' × ' + formatMoney(product.price);
            row.querySelector('[data-subtotal]').textContent = formatMoney(subtotal);
            const remove = row.querySelector('[data-remove]');
            remove.dataset.remove = id;
            remove.setAttribute('aria-label', 'Hapus ' + product.name);
            summary.append(row);
        }
        empty.classList.toggle('hidden', cart.size > 0);
        summary.classList.toggle('hidden', cart.size === 0);
        find('grand-total').textContent = formatMoney(total);
        hiddenItems.value = JSON.stringify([...cart].map(([id, quantity]) => ({id, quantity})));
    }

    function setQuantity(next) {
        quantity = next;
        find('qty-val').textContent = quantity;
        find('btn-minus').disabled = quantity === 1;
        find('btn-plus').disabled = quantity === maxQty;
    }

    try {
        for (const {id, quantity} of JSON.parse(hiddenItems.value || '[]')) {
            if (products.has(id) && Number.isInteger(quantity) && quantity > 0 && quantity <= maxQty && cart.size < maxItems) {
                cart.set(id, quantity);
            }
        }
    } catch {
        cart.clear();
    }

    find('btn-minus').addEventListener('click', () => setQuantity(Math.max(1, quantity - 1)));
    find('btn-plus').addEventListener('click', () => setQuantity(Math.min(maxQty, quantity + 1)));
    find('btn-tambah-kue').addEventListener('click', () => {
        const id = select.value;
        if (!products.has(id)) {
            showError('Pilih kue yang akan dipesan.');
            select.focus();
            return;
        }
        const count = (cart.get(id) || 0) + quantity;
        if (count > maxQty || (!cart.has(id) && cart.size >= maxItems)) {
            showError('Jumlah kue atau jenis kue melebihi batas pengajuan.');
            return;
        }
        cart.set(id, count);
        select.selectedIndex = 0;
        setQuantity(1);
        showError('');
        renderSummary();
    });
    summary.addEventListener('click', event => {
        const button = event.target.closest('[data-remove]');
        if (button) {
            cart.delete(button.dataset.remove);
            renderSummary();
        }
    });

    const schedule = find('jadwal-jam');
    const updateSchedule = () => find('schedule-note').classList.toggle('hidden',
        schedule.value === '' || (schedule.value >= '07:00' && schedule.value <= '13:00'));
    schedule.addEventListener('input', updateSchedule);
    updateSchedule();

    form.addEventListener('submit', event => {
        if (!cart.size) {
            event.preventDefault();
            showError('Tambahkan minimal satu jenis kue ke ringkasan pesanan.');
            return;
        }
        submit.disabled = true;
        submit.lastElementChild.textContent = 'Mengirim pengajuan…';
    });
    window.addEventListener('pageshow', () => {
        submit.disabled = false;
        submit.lastElementChild.textContent = 'Pesan Sekarang';
    });
    setQuantity(1);
    renderSummary();
    if (!error.classList.contains('hidden')) error.focus();

    const toggle = find('toggle-map');
    const picker = find('map-picker');
    const geotag = find('geotag_input');
    let map;
    let loading = false;
    toggle.addEventListener('click', () => {
        const visible = picker.classList.toggle('hidden') === false;
        toggle.setAttribute('aria-expanded', String(visible));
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
            let marker;
            map.on('click', ({latlng}) => {
                if (marker) marker.setLatLng(latlng);
                else marker = L.circleMarker(latlng, {radius: 7, color: '#184c3a'}).addTo(map);
                geotag.value = latlng.lat.toFixed(7) + ', ' + latlng.wrap().lng.toFixed(7);
            });
        });
        document.head.append(css, script);
    });
});
