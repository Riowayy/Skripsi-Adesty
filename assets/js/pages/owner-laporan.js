document.addEventListener('DOMContentLoaded', () => {
    const find = id => document.getElementById(id);
    const form = find('report-filters');
    const period = find('filter-periode');
    const payment = find('filter-metode');
    const dateRange = find('custom-date-container');
    const modal = find('modal-backdrop');
    const error = find('transaction-error');
    const closeButtons = [...modal.querySelectorAll('[data-close-transaction-detail]')];
    let openedBy;
    let request;

    function toggleDates() {
        const custom = period.value === 'custom';
        dateRange.classList.toggle('hidden', !custom);
        dateRange.classList.toggle('flex', custom);
        dateRange.querySelectorAll('input').forEach(input => {
            input.disabled = !custom;
            input.required = custom;
        });
    }
    function applyPreset() {
        if (period.value !== 'custom') form.requestSubmit();
    }

    period.addEventListener('change', () => {
        toggleDates();
        applyPreset();
    });
    payment.addEventListener('change', applyPreset);
    find('rows-per-page-select').addEventListener('change', () => form.requestSubmit());
    toggleDates();

    function closeDetail() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        openedBy?.focus();
        openedBy = null;
    }

    async function openDetail(button) {
        request?.abort();
        request = new AbortController();
        button.disabled = true;
        error.hidden = true;
        try {
            const url = new URL(location.pathname, location.origin);
            url.searchParams.set('detail', button.dataset.detailId);
            const response = await fetch(url, {signal: request.signal});
            if (!response.ok || !response.headers.get('Content-Type')?.includes('application/json')) {
                throw new Error('Detail tidak tersedia.');
            }
            const sale = await response.json();
            find('modal-trx-id').textContent = sale.number;
            find('modal-trx-time').textContent = sale.time;
            find('modal-source').textContent = sale.source;
            find('modal-payment-method').textContent = sale.payment;
            find('modal-total').textContent = sale.total;

            const items = find('modal-items-list');
            const template = find('transaction-item');
            items.replaceChildren();
            if (!sale.items.length) items.textContent = 'Rincian item belum tersedia.';
            for (const item of sale.items) {
                const row = template.content.firstElementChild.cloneNode(true);
                row.querySelector('[data-item-name]').textContent = item.name;
                row.querySelector('[data-item-detail]').textContent = item.quantity + ' × ' + item.price;
                row.querySelector('[data-item-subtotal]').textContent = item.subtotal;
                items.append(row);
            }
            openedBy = button;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            closeButtons[0].focus();
        } catch (failure) {
            if (failure.name !== 'AbortError') {
                error.textContent = 'Detail transaksi belum dapat dimuat. Coba kembali.';
                error.hidden = false;
            }
        } finally {
            button.disabled = false;
        }
    }

    document.querySelectorAll('[data-detail-id]').forEach(button => {
        button.addEventListener('click', () => openDetail(button));
    });
    closeButtons.forEach(button => button.addEventListener('click', closeDetail));
    modal.addEventListener('click', event => {
        if (event.target === modal) closeDetail();
    });
    document.addEventListener('keydown', event => {
        if (!openedBy) return;
        if (event.key === 'Escape') closeDetail();
        if (event.key !== 'Tab') return;
        const [first, last] = closeButtons;
        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    });
});
