document.addEventListener('DOMContentLoaded', () => {
    const find = id => document.getElementById(id);
    const form = find('order-form');
    const select = find('select-kue');
    const summary = find('summary-items-list');
    const empty = find('empty-state-view');
    const hiddenItems = find('order-items');
    const quantityInput = find('qty-val');
    const minus = find('btn-minus');
    const plus = find('btn-plus');
    const error = find('order-error');
    const submit = find('btn-ajukan-pesanan');
    const products = new Map([...select.options].filter(option => option.value).map(option => [
        option.value, {name: option.dataset.name, price: BigInt(option.dataset.price)},
    ]));
    const cart = new Map();
    const maxQty = Number(quantityInput.max);
    const maxItems = Number(form.dataset.maxItems);
    const number = new Intl.NumberFormat('id-ID');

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
        quantityInput.value = next;
        updateQuantityButtons();
    }

    function updateQuantityButtons() {
        minus.disabled = quantityInput.valueAsNumber === 1;
        plus.disabled = quantityInput.valueAsNumber === maxQty;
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

    for (const [button, step] of [[minus, -1], [plus, 1]]) {
        button.addEventListener('click', () => {
            const current = Math.trunc(quantityInput.valueAsNumber || 1);
            setQuantity(Math.max(1, Math.min(maxQty, current + step)));
        });
    }
    quantityInput.addEventListener('input', updateQuantityButtons);
    const addItem = find('btn-tambah-kue');
    quantityInput.addEventListener('keydown', event => {
        if (event.key !== 'Enter') return;
        event.preventDefault();
        addItem.click();
    });
    addItem.addEventListener('click', () => {
        const id = select.value;
        if (!products.has(id)) {
            showError('Pilih kue yang akan dipesan.');
            select.focus();
            return;
        }
        const quantity = quantityInput.valueAsNumber;
        if (!Number.isInteger(quantity) || quantity < 1 || quantity > maxQty) {
            showError('Masukkan jumlah kue antara 1 dan ' + number.format(maxQty) + '.');
            quantityInput.focus();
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
