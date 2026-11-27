// Mock Data Orders Detail
const ordersData = {
  'PSN-001': {
    id: 'PSN-001',
    customer: 'Bapak Hendra',
    phone: '0813-8822-1920',
    address: 'Jl. Ahmad Yani No. 25, Kelurahan Batu Piring, Kecamatan Paringin Selatan, Kabupaten Balangan, Kalimantan Selatan',
    itemTitle: 'Putu Ayu Tradisional',
    itemQty: '30 pcs • Rp1.500 / pcs',
    itemSubtotal: 'Rp45.000',
    total: 'Rp45.000',
    date: 'Jumat, 27 November 2026',
    time: '09.00 WITA',
    method: 'Ambil di Toko (Etalase)',
    notes: 'Warna pandan alami, parutan kelapa dipisah dalam wadah tertutup.',
    status: 'Diproses',
    created: '25 Nov 2026'
  },
  'PSN-002': {
    id: 'PSN-002',
    customer: 'Ibu Ratna',
    phone: '0812-4455-8812',
    address: 'Komplek Permata Indah Blok B-4, Paringin Kota, Balangan, Kalsel',
    itemTitle: 'Risoles Ragout Ayam Wortel',
    itemQty: '40 pcs • Rp3.000 / pcs',
    itemSubtotal: 'Rp120.000',
    total: 'Rp120.000',
    date: 'Jumat, 27 November 2026',
    time: '11.00 WITA',
    method: 'Ambil di Toko (Etalase)',
    notes: 'Saus cabai botol kecil disertakan 2 botol.',
    status: 'Selesai',
    created: '25 Nov 2026'
  },
  'PSN-003': {
    id: 'PSN-003',
    customer: 'Bapak Dimas',
    phone: '0852-7711-2349',
    address: 'Jl. Garuda RT 03 No. 12, Halong, Balangan, Kalsel',
    itemTitle: 'Pastel Sayur Telur Gurih',
    itemQty: '25 pcs • Rp3.000 / pcs',
    itemSubtotal: 'Rp75.000',
    total: 'Rp75.000',
    date: 'Sabtu, 28 November 2026',
    time: '08.00 WITA',
    method: 'Ambil di Toko (Etalase)',
    notes: 'Goreng renyah, serahkan dalam kardus berlubang sirkulasi.',
    status: 'Diproses',
    created: '26 Nov 2026'
  },
  'PSN-004': {
    id: 'PSN-004',
    customer: 'Ibu Maya',
    phone: '0819-3321-9080',
    address: 'Jl. Perintis Kemerdekaan No. 8, Batu Mandi, Balangan, Kalsel',
    itemTitle: 'Bolu Gulung Mocca Keju',
    itemQty: '2 loyang • Rp65.000 / loyang',
    itemSubtotal: 'Rp130.000',
    total: 'Rp130.000',
    date: 'Sabtu, 28 November 2026',
    time: '10.00 WITA (Diajukan)',
    method: 'Ambil di Toko (Etalase)',
    notes: 'Mohon dipotong jadi 24 slice per loyang, box tertutup rapat.',
    status: 'Menunggu Konfirmasi',
    created: '27 Nov 2026'
  },
  'PSN-005': {
    id: 'PSN-005',
    customer: 'Ibu Sarah',
    phone: '0821-6677-1288',
    address: 'Jl. Trans Kalimantan Km 2.5, Juai, Balangan, Kalsel',
    itemTitle: 'Kue Sus Vla Vanilla Creamy',
    itemQty: '50 pcs • Rp3.500 / pcs',
    itemSubtotal: 'Rp175.000',
    total: 'Rp175.000',
    date: 'Minggu, 29 November 2026',
    time: '10.00 WITA (Diajukan)',
    method: 'Ambil di Toko (Etalase)',
    notes: 'Isian vla jangan terlalu manis, kondisi dingin saat diambil.',
    status: 'Menunggu Konfirmasi',
    created: '27 Nov 2026'
  },
  'PSN-006': {
    id: 'PSN-006',
    customer: 'Bapak Farhan',
    phone: '0813-9090-4411',
    address: 'Jl. Simpang Empat Lampihong No. 19, Balangan, Kalsel',
    itemTitle: 'Bolu Gulung Pandan Suji',
    itemQty: '1 loyang • Rp65.000 / loyang',
    itemSubtotal: 'Rp65.000',
    total: 'Rp65.000',
    date: 'Minggu, 29 November 2026',
    time: '11.00 WITA (Diajukan)',
    method: 'Ambil di Toko (Etalase)',
    notes: 'Packing kardus satu loyang utuh pita rapi.',
    status: 'Menunggu Konfirmasi',
    created: '27 Nov 2026'
  }
};

let currentModalId = 'PSN-001';

function openOrderDetail(id) {
  const data = ordersData[id];
  if (!data) return;
  currentModalId = id;

  document.getElementById('modalOrderId').textContent = data.id;
  document.getElementById('modalCustomerName').textContent = data.customer;
  document.getElementById('modalCustomerPhone').textContent = data.phone;
  document.getElementById('modalCustomerAddress').textContent = data.address;
  document.getElementById('modalItemTitle').textContent = data.itemTitle;
  document.getElementById('modalItemQty').textContent = data.itemQty;
  document.getElementById('modalItemSubtotal').textContent = data.itemSubtotal;
  document.getElementById('modalTotalAmount').textContent = data.total;
  document.getElementById('modalDate').textContent = data.date;
  document.getElementById('modalTime').textContent = data.time;
  document.getElementById('modalMethod').textContent = data.method;
  document.getElementById('modalCustomerNotes').textContent = `"${data.notes}"`;
  document.getElementById('modalSubtitle').textContent = `Dibuat pada ${data.created} • Metode: Ambil di Toko`;

  // Badge & Action Config
  const badge = document.getElementById('modalStatusBadge');
  const actionBtn = document.getElementById('modalActionBtn');
  const actionText = document.getElementById('modalActionText');

  if (data.status === 'Menunggu Konfirmasi') {
    badge.className = 'inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#FEF7EE] text-[#C47A35] border border-[#F5E2C8]';
    badge.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-[#C47A35]"></span> Menunggu Konfirmasi';
    actionBtn.className = 'inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#C47A35] hover:bg-[#A86426] text-white text-xs sm:text-sm font-bold shadow-md shadow-[#C47A35]/20 transition-all';
    actionBtn.innerHTML = '<span class="material-symbols-outlined text-[18px]">done_all</span><span id="modalActionText">Konfirmasi & Proses</span>';
  } else if (data.status === 'Diproses') {
    badge.className = 'inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#EBF5F0] text-[#184C3A] border border-[#CDE5D9]';
    badge.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-[#184C3A]"></span> Diproses';
    actionBtn.className = 'inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#184C3A] hover:bg-[#0F3327] text-white text-xs sm:text-sm font-bold shadow-md shadow-[#184C3A]/20 transition-all';
    actionBtn.innerHTML = '<span class="material-symbols-outlined text-[18px]">check_circle</span><span id="modalActionText">Tandai Selesai</span>';
  } else if (data.status === 'Selesai') {
    badge.className = 'inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#E8F5EE] text-[#2B6E4F] border border-[#C6E6D5]';
    badge.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-[#2B6E4F]"></span> Selesai';
    actionBtn.className = 'inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#2B6E4F] hover:bg-[#1E523A] text-white text-xs sm:text-sm font-bold shadow-md transition-all';
    actionBtn.innerHTML = '<span class="material-symbols-outlined text-[18px]">inventory</span><span id="modalActionText">Tandai Diambil</span>';
  } else {
    badge.className = 'inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-[#4B5563] border border-gray-200';
    badge.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span> Diambil';
    actionBtn.className = 'hidden';
  }

  // Show Modal
  const modal = document.getElementById('orderModal');
  modal.classList.remove('hidden', 'opacity-0', 'pointer-events-none');
}

function closeModal() {
  const modal = document.getElementById('orderModal');
  modal.classList.add('hidden', 'opacity-0', 'pointer-events-none');
}

function handleModalAction() {
  const data = ordersData[currentModalId];
  if (!data) return;

  let nextStatus = '';
  if (data.status === 'Menunggu Konfirmasi') {
    nextStatus = 'Diproses';
  } else if (data.status === 'Diproses') {
    nextStatus = 'Selesai';
  } else if (data.status === 'Selesai') {
    nextStatus = 'Diambil';
  }

  data.status = nextStatus;
  showToast('Status Pesanan Diperbarui', `Pesanan ${currentModalId} sekarang berstatus "${nextStatus}".`);

  // Update table row
  const targetRow = document.querySelector(`.order-row[data-id="${currentModalId}"]`);
  if (targetRow) {
    targetRow.setAttribute('data-status', nextStatus);
    const statusTd = targetRow.querySelector('td:nth-child(5)');
    if (nextStatus === 'Diproses') {
      statusTd.innerHTML = `
        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-[#EBF5F0] text-[#184C3A] border border-[#CDE5D9]">
          <span class="w-1.5 h-1.5 rounded-full bg-[#184C3A]"></span>
          Diproses
        </span>`;
    } else if (nextStatus === 'Selesai') {
      statusTd.innerHTML = `
        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-[#E8F5EE] text-[#2B6E4F] border border-[#C6E6D5]">
          <span class="w-1.5 h-1.5 rounded-full bg-[#2B6E4F]"></span>
          Selesai
        </span>`;
    } else if (nextStatus === 'Diambil') {
      statusTd.innerHTML = `
        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-[#4B5563] border border-gray-200">
          <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
          Diambil
        </span>`;
    }
  }

  closeModal();
}

function showToast(title, msg) {
  const toast = document.getElementById('toastNotification');
  document.getElementById('toastTitle').textContent = title;
  document.getElementById('toastMessage').textContent = msg;

  toast.classList.remove('translate-y-24', 'opacity-0');
  toast.classList.add('translate-y-0', 'opacity-100');

  setTimeout(() => {
    toast.classList.remove('translate-y-0', 'opacity-100');
    toast.classList.add('translate-y-24', 'opacity-0');
  }, 3500);
}

// Filter Logic
function filterByPill(status, el) {
  document.querySelectorAll('.status-pill').forEach(pill => {
    pill.classList.remove('bg-[#184C3A]', 'text-white', 'shadow-sm', 'shadow-[#184C3A]/20');
    pill.classList.add('bg-white', 'border-[#E4E5DF]');
  });

  el.classList.add('bg-[#184C3A]', 'text-white', 'shadow-sm', 'shadow-[#184C3A]/20');
  el.classList.remove('bg-white');

  document.getElementById('statusFilter').value = status;
  applyFilters();
}

function applyFilters() {
  const q = document.getElementById('searchInput').value.toLowerCase();
  const status = document.getElementById('statusFilter').value;
  const rows = document.querySelectorAll('.order-row');

  rows.forEach(row => {
    const id = row.getAttribute('data-id').toLowerCase();
    const cust = row.getAttribute('data-customer').toLowerCase();
    const rowStatus = row.getAttribute('data-status');

    const matchSearch = id.includes(q) || cust.includes(q);
    const matchStatus = (status === 'all') || (rowStatus === status);

    if (matchSearch && matchStatus) {
      row.style.display = '';
    } else {
      row.style.display = 'none';
    }
  });
}

document.getElementById('searchInput').addEventListener('input', applyFilters);
document.getElementById('statusFilter').addEventListener('change', function() {
  applyFilters();
});

// Sorting
document.getElementById('sortFilter').addEventListener('change', function() {
  const tbody = document.getElementById('tableBody');
  const rows = Array.from(document.querySelectorAll('.order-row'));
  const isAsc = this.value === 'asc';

  rows.sort((a, b) => {
    const idA = a.getAttribute('data-id');
    const idB = b.getAttribute('data-id');
    return isAsc ? idA.localeCompare(idB) : idB.localeCompare(idA);
  });

  rows.forEach(r => tbody.appendChild(r));
});

// Close modal on click outside
document.getElementById('orderModal').addEventListener('click', function(e) {
  if (e.target === this) closeModal();
});

// Initial default call: ensure modal opens on page load for PSN-001
window.addEventListener('DOMContentLoaded', () => {
  openOrderDetail('PSN-001');
});

document.querySelectorAll('[data-order-status]').forEach(button => {
  button.addEventListener('click', () => filterByPill(button.dataset.orderStatus, button));
});

document.querySelectorAll('[data-detail-id]').forEach(button => {
  button.addEventListener('click', () => openOrderDetail(button.dataset.detailId));
});

document.querySelectorAll('[data-close-order-detail]').forEach(button => {
  button.addEventListener('click', closeModal);
});

document.getElementById('modalActionBtn').addEventListener('click', handleModalAction);
