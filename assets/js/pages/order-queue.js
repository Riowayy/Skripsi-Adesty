document.addEventListener('DOMContentLoaded', () => {
    const query = selector => document.querySelector(selector);
    const rows = [...document.querySelectorAll('.order-row')];
    const tabs = [...document.querySelectorAll('[data-queue-tab]')];
    const search = query('[data-queue-search]');
    const statusSelect = query('[data-queue-status]');
    const sort = query('[data-queue-sort]');
    const modal = query('[data-queue-modal]');
    const error = query('[data-queue-error]');
    const closeButtons = [...modal.querySelectorAll('[data-close-order-detail]')];
    let status = 'all';
    let openedBy = null;
    let detailRequest;

    function filter() {
        const term = search.value.trim().toLowerCase();
        let count = 0;
        for (const row of rows) {
            row.hidden = !row.dataset.search.toLowerCase().includes(term)
                || (status !== 'all' && row.dataset.status !== status);
            if (!row.hidden) count++;
        }
        query('[data-queue-empty]').hidden = count > 0;
        query('[data-queue-count]').textContent = count;
    }

    function selectStatus(next) {
        status = next;
        if (statusSelect) statusSelect.value = status;
        for (const button of tabs) {
            const selected = (button.dataset.filter ?? button.dataset.orderStatus) === status;
            const active = statusSelect
                ? ['bg-[#184C3A]', 'text-white', 'shadow-sm']
                : ['bg-primary-container', 'text-on-primary', 'shadow-xs'];
            const inactive = statusSelect ? ['bg-white'] : ['text-on-surface-variant'];
            button.classList.remove(...(selected ? inactive : active));
            button.classList.add(...(selected ? active : inactive));
            button.setAttribute('aria-pressed', String(selected));
        }
        filter();
    }

    search.addEventListener('input', filter);
    statusSelect?.addEventListener('change', () => selectStatus(statusSelect.value));
    tabs.forEach(button => button.addEventListener('click', () => selectStatus(button.dataset.filter ?? button.dataset.orderStatus)));
    sort?.addEventListener('change', () => {
        const empty = query('[data-queue-empty]');
        const sign = sort.value === 'asc' ? 1 : -1;
        rows.sort((a, b) => sign * a.dataset.schedule.localeCompare(b.dataset.schedule));
        empty.before(...rows);
    });
    selectStatus('all');

    async function openDetail(button) {
        detailRequest?.abort();
        const request = new AbortController();
        detailRequest = request;
        button.disabled = true;
        error.hidden = true;
        try {
            const url = new URL(location.pathname, location.origin);
            url.searchParams.set('detail', button.dataset.orderDetail);
            const response = await fetch(url, {signal: request.signal});
            if (!response.ok || !response.headers.get('content-type')?.includes('application/json')) {
                throw new Error('Pengajuan tidak dapat dimuat.');
            }
            const data = await response.json();
            for (const field of modal.querySelectorAll('[data-order-field]')) {
                field.textContent = data[field.dataset.orderField];
            }
            const list = modal.querySelector('[data-order-items]');
            const template = modal.querySelector('[data-order-item-template]');
            list.replaceChildren();
            for (const item of data.items) {
                const row = template.content.firstElementChild.cloneNode(true);
                row.querySelector('[data-item-name]').textContent = item.name;
                row.querySelector('[data-item-detail]').textContent = item.quantity + ' × ' + item.price;
                row.querySelector('[data-item-subtotal]').textContent = item.subtotal;
                list.append(row);
            }
            openedBy = button;
            modal.classList.remove('hidden', 'opacity-0', 'pointer-events-none');
            modal.classList.add('flex');
            closeButtons[0].focus();
        } catch (failure) {
            if (failure.name !== 'AbortError') {
                error.textContent = 'Detail pengajuan belum dapat dimuat. Muat ulang daftar lalu coba lagi.';
                error.hidden = false;
            }
        } finally {
            button.disabled = false;
        }
    }

    function closeDetail() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        openedBy?.focus();
        openedBy = null;
    }
    document.querySelectorAll('[data-order-detail]').forEach(button => button.addEventListener('click', () => openDetail(button)));
    closeButtons.forEach(button => button.addEventListener('click', closeDetail));
    modal.addEventListener('click', event => {
        if (event.target === modal) closeDetail();
    });
    document.addEventListener('keydown', event => {
        if (!openedBy) return;
        if (event.key === 'Escape') closeDetail();
        if (event.key !== 'Tab') return;
        const first = closeButtons[0];
        const last = closeButtons.at(-1);
        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    });
});
