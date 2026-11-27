const orderDataMap = {
  'PSN-014': {
    id: 'PSN-014',
    timestamp: 'Hari ini, 07.15 WITA',
    pickup: '08.00 WITA',
    status: 'Menunggu Disiapkan',
    statusColor: 'text-secondary',
    statusDot: 'bg-secondary',
    customer: 'Rani Anindita',
    phone: '0812-3344-5566',
    email: 'rani.anindita@email.com',
    address: 'Jl. Melati No. 14, Paringin Selatan',
    payment: 'Tunai (Saat Pengambilan)',
    notes: 'Mohon dikemas dalam kotak terpisah per 10 pcs, terima kasih.',
    total: 'Rp100.000',
    items: [
      { name: 'Putu Ayu', detail: '20 pcs × Rp3.000', price: 'Rp60.000' },
      { name: 'Risoles', detail: '10 pcs × Rp4.000', price: 'Rp40.000' }
    ]
  },
  'PSN-015': {
    id: 'PSN-015',
    timestamp: 'Hari ini, 07.45 WITA',
    pickup: '09.00 WITA',
    status: 'Menunggu Disiapkan',
    statusColor: 'text-secondary',
    statusDot: 'bg-secondary',
    customer: 'Budi Santoso',
    phone: '0852-7788-9900',
    email: 'budi.santoso@email.com',
    address: 'Jl. Ahmad Yani No. 88, Paringin Kota',
    payment: 'QRIS Statis Toko',
    notes: 'Pastel digoreng agak garing sedikit.',
    total: 'Rp87.500',
    items: [
      { name: 'Pastel', detail: '25 pcs × Rp3.500', price: 'Rp87.500' }
    ]
  },
  'PSN-016': {
    id: 'PSN-016',
    timestamp: 'Hari ini, 08.10 WITA',
    pickup: '10.00 WITA',
    status: 'Siap Diambil',
    statusColor: 'text-primary-container',
    statusDot: 'bg-primary-container',
    customer: 'Siti Rahma',
    phone: '0813-1122-3344',
    email: 'siti.rahma@email.com',
    address: 'Komplek Perumahan Indah Blok C-02',
    payment: 'QRIS Statis (Lunas)',
    notes: 'Bolu gulung sudah dimasukkan ke kotak hantaran pita emas.',
    total: 'Rp65.000',
    items: [
      { name: 'Bolu Gulung Pandan Keju', detail: '1 loyang', price: 'Rp65.000' }
    ]
  },
  'PSN-017': {
    id: 'PSN-017',
    timestamp: 'Hari ini, 08.40 WITA',
    pickup: '11.00 WITA',
    status: 'Siap Diambil',
    statusColor: 'text-primary-container',
    statusDot: 'bg-primary-container',
    customer: 'Andi Pratama',
    phone: '0821-4455-6677',
    email: 'andi.pratama@email.com',
    address: 'Jl. Merdeka No. 45, RT 03',
    payment: 'Tunai (Saat Pengambilan)',
    notes: 'Sediakan kantong plastik besar.',
    total: 'Rp80.000',
    items: [
      { name: 'Putu Ayu', detail: '15 pcs × Rp3.000', price: 'Rp45.000' },
      { name: 'Pastel', detail: '10 pcs × Rp3.500', price: 'Rp35.000' }
    ]
  },
  'PSN-018': {
    id: 'PSN-018',
    timestamp: 'Hari ini, 09.15 WITA',
    pickup: '12.00 WITA',
    status: 'Siap Diambil',
    statusColor: 'text-primary-container',
    statusDot: 'bg-primary-container',
    customer: 'Dewi Lestari',
    phone: '0819-2233-4455',
    email: 'dewi.lestari@email.com',
    address: 'Jl. Pahlawan Gg. 2 No. 12',
    payment: 'QRIS Statis (Lunas)',
    notes: 'Nona Manis tolong disusun rapi di wadah mika.',
    total: 'Rp70.000',
    items: [
      { name: 'Nona Manis', detail: '20 pcs × Rp3.500', price: 'Rp70.000' }
    ]
  },
  'PSN-019': {
    id: 'PSN-019',
    timestamp: 'Hari ini, 09.50 WITA',
    pickup: '12.30 WITA',
    status: 'Selesai Diambil',
    statusColor: 'text-on-surface-variant',
    statusDot: 'bg-outline',
    customer: 'Fajar Hidayat',
    phone: '0878-5566-7788',
    email: 'fajar.hidayat@email.com',
    address: 'Jl. Veteran No. 23',
    payment: 'Tunai (Lunas Terverifikasi)',
    notes: 'Sudah diserahkan kepada kurir pribadi keluarga pukul 12.25 WITA.',
    total: 'Rp80.000',
    items: [
      { name: 'Risoles Daging Sayur', detail: '20 pcs × Rp4.000', price: 'Rp80.000' }
    ]
  }
};

function openOrderDetail(orderId) {
  const data = orderDataMap[orderId] || orderDataMap['PSN-014'];
  document.getElementById('modal-order-id').innerText = data.id;
  document.getElementById('modal-order-timestamp').innerText = data.timestamp;
  document.getElementById('modal-order-pickup').innerText = data.pickup;

  const statusEl = document.getElementById('modal-order-status');
  statusEl.className = 'inline-flex items-center gap-1.5 mt-1 font-label-lg text-label-lg font-semibold ' + data.statusColor;
  statusEl.innerHTML = `<span class="w-2 h-2 rounded-full ${data.statusDot}"></span>${data.status}`;

  document.getElementById('modal-order-customer').innerText = data.customer;
  document.getElementById('modal-order-phone').innerText = data.phone;
  document.getElementById('modal-order-email').innerText = data.email;
  document.getElementById('modal-order-address').innerText = data.address;
  document.getElementById('modal-order-payment').innerText = data.payment;
  document.getElementById('modal-order-notes').innerText = '“' + data.notes + '”';
  document.getElementById('modal-order-total').innerText = data.total;

  const itemsContainer = document.getElementById('modal-order-items');
  itemsContainer.innerHTML = data.items.map((item, idx) => `
    <div class="flex items-center justify-between ${idx < data.items.length - 1 ? 'pb-space-sm border-b border-outline-variant/30' : ''}">
      <div class="flex flex-col">
        <span class="font-title-md text-title-md text-on-surface">${item.name}</span>
        <span class="font-body-sm text-body-sm text-on-surface-variant">${item.detail}</span>
      </div>
      <span class="font-label-lg text-label-lg text-on-surface font-semibold">${item.price}</span>
    </div>
  `).join('');

  const modal = document.getElementById('order-modal');
  modal.classList.remove('hidden');
  modal.classList.add('flex');
}

function closeOrderDetail() {
  const modal = document.getElementById('order-modal');
  modal.classList.add('hidden');
  modal.classList.remove('flex');
}

// Interactive Search & Status Filtering
document.addEventListener('DOMContentLoaded', () => {
  const searchInput = document.getElementById('order-search');
  const filterButtons = document.querySelectorAll('.status-tab-btn');
  const rows = document.querySelectorAll('.order-row');
  let currentFilter = 'all';

  function applyFilters() {
    const query = (searchInput.value || '').toLowerCase().trim();
    rows.forEach(row => {
      const rowStatus = row.getAttribute('data-status');
      const rowSearch = row.getAttribute('data-search').toLowerCase();

      const matchesStatus = (currentFilter === 'all') || (rowStatus === currentFilter);
      const matchesQuery = !query || rowSearch.includes(query);

      if (matchesStatus && matchesQuery) {
        row.style.display = '';
      } else {
        row.style.display = 'none';
      }
    });
  }

  if (searchInput) {
    searchInput.addEventListener('input', applyFilters);
  }

  filterButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      filterButtons.forEach(b => {
        b.classList.remove('bg-primary-container', 'text-on-primary', 'shadow-xs');
        b.classList.add('text-on-surface-variant');
      });
      btn.classList.add('bg-primary-container', 'text-on-primary', 'shadow-xs');
      btn.classList.remove('text-on-surface-variant');
      currentFilter = btn.getAttribute('data-filter');
      applyFilters();
    });
  });

  document.querySelectorAll('[data-order-id]').forEach(button => {
    button.addEventListener('click', () => openOrderDetail(button.dataset.orderId));
  });

  document.querySelectorAll('[data-close-order-detail]').forEach(button => {
    button.addEventListener('click', closeOrderDetail);
  });

  // Close modal on backdrop click
  const modal = document.getElementById('order-modal');
  if (modal) {
    modal.addEventListener('click', (e) => {
      if (e.target === modal) {
        closeOrderDetail();
      }
    });
  }
});
