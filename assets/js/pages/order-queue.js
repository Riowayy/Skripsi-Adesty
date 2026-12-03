document.addEventListener('DOMContentLoaded', () => {
    const query = selector => document.querySelector(selector);
    const rows = [...document.querySelectorAll('.order-row')];
    const tabs = [...document.querySelectorAll('[data-queue-tab]')];
    const search = query('[data-queue-search]');
    const statusSelect = query('[data-queue-status]');
    const sort = query('[data-queue-sort]');
    const date = query('[data-queue-date]');
    const historyForm = query('[data-history-filter]');
    const historyTabs = [...document.querySelectorAll('[data-history-kind]')];
    const historyExport = query('[data-history-export]');
    const historyCount = query('#history-total-count');
    const historyEstimate = query('#history-total-estimate');
    const historyLastHandover = query('#history-last-handover');
    const modal = query('[data-queue-modal]');
    const error = query('[data-queue-error]');
    const closeButtons = [...modal.querySelectorAll('[data-close-order-detail]')];
    const action = modal.querySelector('[data-order-action]');
    const pay = modal.querySelector('[data-confirm-payment]');
    const viewProof = modal.querySelector('[data-view-payment-proof]');
    const viewInvoice = modal.querySelector('[data-view-invoice]');
    const proofViewer = modal.querySelector('[data-payment-proof-viewer]');
    const proofImage = proofViewer?.querySelector('img');
    const proofMessage = proofViewer?.querySelector('[data-proof-message]');
    const proofScroll = proofViewer?.querySelector('[data-proof-scroll]');
    const proofFrame = proofViewer?.querySelector('[data-proof-frame]');
    const proofZoomOutput = proofViewer?.querySelector('[data-proof-zoom]');
    const proofZoomOut = proofViewer?.querySelector('[data-proof-zoom-out]');
    const proofZoomIn = proofViewer?.querySelector('[data-proof-zoom-in]');
    const mapLink = modal.querySelector('[data-order-map-link]');
    const actionError = modal.querySelector('[data-order-action-error]');
    const moneyFormatter = new Intl.NumberFormat('id-ID');
    let status = 'all';
    let openedBy = null;
    let detailRequest;
    let order;
    let saving = false;
    let proofZoom = 100;

    function formatRupiah(cents) {
        const whole = cents / 100n;
        const fraction = cents % 100n;
        return 'Rp' + moneyFormatter.format(whole) + (fraction === 0n ? '' : ',' + String(fraction).padStart(2, '0'));
    }

    function historyFilters() {
        return {bulan: date.value || date.dataset.currentMonth, cari: search.value.trim()};
    }

    function filter() {
        const term = search.value.trim().toLowerCase();
        const visibleRows = rows.filter(row => {
            row.hidden = !row.dataset.search.toLowerCase().includes(term)
                || (status !== 'all' && row.dataset.status !== status)
                || (date?.value && row.dataset.date.slice(0, 7) !== date.value);
            return !row.hidden;
        });
        const count = visibleRows.length;
        query('[data-queue-empty]').hidden = count > 0;
        query('[data-queue-count]').textContent = count;

        if (historyCount && historyEstimate && historyLastHandover) {
            const total = visibleRows.reduce((sum, row) => sum + BigInt(row.dataset.totalCents), 0n);
            const latestDate = visibleRows[0]?.dataset.date;
            historyCount.textContent = count;
            historyEstimate.textContent = formatRupiah(total);
            historyLastHandover.textContent = latestDate ? latestDate.split('-').reverse().join('/') : '—';
            const filters = historyFilters();
            historyExport.href = 'export-riwayat.php?' + new URLSearchParams(filters);
            for (const tab of historyTabs) {
                const url = new URL(tab.href);
                url.searchParams.set('cari', filters.cari);
                tab.href = url;
            }
        }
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
    date?.addEventListener('change', () => {
        if (historyForm) {
            date.value ||= date.dataset.currentMonth;
            historyForm.requestSubmit();
        } else {
            filter();
        }
    });
    statusSelect?.addEventListener('change', () => selectStatus(statusSelect.value));
    tabs.forEach(button => button.addEventListener('click', () => selectStatus(button.dataset.filter ?? button.dataset.orderStatus)));
    sort?.addEventListener('change', () => {
        const empty = query('[data-queue-empty]');
        const sign = sort.value === 'asc' ? 1 : -1;
        rows.sort((a, b) => sign * a.dataset.schedule.localeCompare(b.dataset.schedule));
        empty.before(...rows);
    });
    selectStatus('all');

    async function openDetail(button, showProof = false) {
        detailRequest?.abort();
        const request = new AbortController();
        detailRequest = request;
        button.disabled = true;
        error.hidden = true;
        try {
            const url = new URL(location.pathname, location.origin);
            if (historyForm) {
                url.search = new URLSearchParams({jenis: historyForm.elements.jenis.value, ...historyFilters()});
            }
            url.searchParams.set('detail', button.dataset.orderDetail);
            const response = await fetch(url, {signal: request.signal});
            if (!response.ok || !response.headers.get('content-type')?.includes('application/json')) {
                throw new Error('Pengajuan tidak dapat dimuat.');
            }
            const data = await response.json();
            order = data;
            if (action) {
                action.hidden = !order.next;
                action.disabled = false;
                action.textContent = order.next?.[1] ?? '';
                actionError.hidden = true;
            }
            if (pay) {
                pay.hidden = !order.can_confirm_payment;
                pay.disabled = false;
            }
            if (viewProof) {
                viewProof.hidden = !order.payment_proof;
            }
            if (data.has_invoice) {
                url.searchParams.delete('detail');
                url.searchParams.set('invoice', data.number);
                viewInvoice.href = url;
            } else {
                viewInvoice.removeAttribute('href');
            }
            viewInvoice.hidden = !data.has_invoice;
            for (const field of modal.querySelectorAll('[data-order-field]')) {
                field.textContent = data[field.dataset.orderField];
            }
            if (data.directions_url) {
                mapLink.href = data.directions_url;
            } else {
                mapLink.removeAttribute('href');
            }
            mapLink.hidden = !data.directions_url;
            const list = modal.querySelector('[data-order-items]');
            const template = modal.querySelector('[data-order-item-template]');
            list.replaceChildren();
            for (const item of data.items) {
                const row = template.content.firstElementChild.cloneNode(true);
                row.querySelector('[data-item-name]').textContent = item.name;
                const detail = row.querySelector('[data-item-detail]');
                if (detail) {
                    detail.textContent = item.quantity + ' × ' + item.price;
                } else {
                    row.querySelector('[data-item-quantity]').textContent = item.quantity;
                    row.querySelector('[data-item-price]').textContent = item.price;
                }
                row.querySelector('[data-item-subtotal]').textContent = item.subtotal;
                list.append(row);
            }
            openedBy = button;
            modal.classList.remove('hidden', 'opacity-0', 'pointer-events-none');
            modal.classList.add('flex');
            closeButtons[0].focus();
            if (showProof && order.payment_proof) {
                openProof();
            } else if (showProof) {
                closeDetail();
                error.textContent = 'Bukti pembayaran tidak tersedia di antrean ini.';
                error.hidden = false;
            }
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
        if (saving) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        openedBy?.focus();
        openedBy = null;
    }
    async function saveAction(button, fields) {
        const form = new URLSearchParams({
            csrf_token: modal.dataset.csrf,
            order_no: order.number,
            ...fields,
        });
        const label = button.textContent;
        const buttons = [action, pay].filter(item => item && !item.disabled);
        saving = true;
        buttons.forEach(item => { item.disabled = true; });
        button.textContent = 'Menyimpan…';
        actionError.hidden = true;
        let conflict = false;
        try {
            const response = await fetch(location.pathname, {method: 'POST', body: form});
            const data = response.headers.get('content-type')?.includes('application/json') ? await response.json() : {};
            if (response.ok && data.ok) {
                location.reload();
                return;
            }
            conflict = response.status === 409;
            actionError.textContent = data.error ?? 'Perubahan belum dapat disimpan. Muat ulang daftar lalu coba lagi.';
        } catch {
            actionError.textContent = 'Hasil penyimpanan belum diketahui. Muat ulang daftar untuk memeriksa hasil.';
        }
        saving = false;
        buttons.forEach(item => { item.disabled = conflict && item === button; });
        button.textContent = label;
        actionError.hidden = false;
    }
    action?.addEventListener('click', () => {
        if (saving || !order?.next) return;
        const [next] = order.next;
        if (next === 'handed_over' && !window.confirm('Sudahkah pesanan ini diserahkan kepada pelanggan?')) return;
        saveAction(action, {
            action: 'change_status',
            from_status: order.state,
            to_status: next,
            handover_confirmed: next === 'handed_over' ? '1' : '0',
        });
    });
    function setProofZoom(next) {
        const ratio = next / proofZoom;
        const centerX = proofScroll.scrollLeft + proofScroll.clientWidth / 2;
        const centerY = proofScroll.scrollTop + proofScroll.clientHeight / 2;
        proofZoom = next;
        proofFrame.style.width = next + '%';
        proofFrame.style.height = next + '%';
        proofZoomOutput.value = next + '%';
        proofScroll.scrollTo(centerX * ratio - proofScroll.clientWidth / 2,
            centerY * ratio - proofScroll.clientHeight / 2);
        proofZoomOut.disabled = proofImage.hidden || next === 100;
        proofZoomIn.disabled = proofImage.hidden || next === 300;
    }

    function openProof() {
        if (!order?.payment_proof || proofViewer.open) return;
        const url = new URL(location.pathname, location.origin);
        url.searchParams.set('proof', order.number);
        proofImage.hidden = true;
        proofFrame.hidden = true;
        proofMessage.textContent = 'Memuat bukti pembayaran…';
        proofMessage.hidden = false;
        proofViewer.showModal();
        setProofZoom(100);
        proofScroll.scrollTo(0, 0);
        proofImage.src = url;
    }

    viewProof?.addEventListener('click', openProof);
    proofViewer?.querySelector('[data-close-payment-proof]').addEventListener('click', () => proofViewer.close());
    proofViewer?.addEventListener('close', () => {
        proofImage.removeAttribute('src');
        viewProof.focus();
    });
    proofZoomOut?.addEventListener('click', () => setProofZoom(proofZoom - 50));
    proofZoomIn?.addEventListener('click', () => setProofZoom(proofZoom + 50));
    proofImage?.addEventListener('load', () => {
        if (!proofViewer.open) return;
        proofImage.hidden = false;
        proofFrame.hidden = false;
        proofMessage.hidden = true;
        setProofZoom(100);
    });
    proofImage?.addEventListener('error', () => {
        if (proofViewer.open) proofMessage.textContent = 'Bukti pembayaran tidak dapat dimuat.';
    });
    pay?.addEventListener('click', () => {
        if (saving || !order?.can_confirm_payment) return;
        if (!window.confirm(`Konfirmasi pembayaran penuh ${order.total} lewat ${order.payment} sudah diterima?`)) return;
        saveAction(pay, {action: 'confirm_payment', payment_confirmed: '1'});
    });
    const detailButtons = [...document.querySelectorAll('[data-order-detail]')];
    detailButtons.forEach(button => button.addEventListener('click', () => openDetail(button)));
    const proofOrder = new URLSearchParams(location.search).get('view_proof');
    if (viewProof && proofOrder) {
        const button = detailButtons.find(item => item.dataset.orderDetail === proofOrder);
        if (button) {
            openDetail(button, true);
        } else {
            error.textContent = 'Bukti pembayaran tidak tersedia di antrean ini.';
            error.hidden = false;
        }
    }
    closeButtons.forEach(button => button.addEventListener('click', closeDetail));
    modal.addEventListener('click', event => {
        if (event.target === modal) closeDetail();
    });
    document.addEventListener('keydown', event => {
        if (!openedBy || proofViewer?.open) return;
        if (event.key === 'Escape') closeDetail();
        if (event.key !== 'Tab') return;
        const focusable = [...modal.querySelectorAll('button:not([hidden]):not(:disabled), a[href]:not([hidden])')]
            .filter(element => !element.closest('dialog'));
        const first = focusable[0];
        const last = focusable.at(-1);
        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    });
});
