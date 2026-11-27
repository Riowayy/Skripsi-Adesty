// Data dummy repository for modal rendering
const historyData = {
  'PSN-0008': {
    code: 'PSN-0008',
    name: 'Ibu Dewi Anggraini',
    phone: '0812-9988-1122',
    email: 'dewi.anggraini@gmail.com',
    address: 'Jl. A. Yani KM 2.5, Paringin Selatan, Balangan',
    time: 'Kamis, 26 Nov 2026 — 10.00 WITA',
    notes: 'Mohon dikemas dalam 2 kotak bertutup transparan untuk acara arisan keluarga.',
    items: [
      { name: 'Kue Putu Ayu', desc: 'Pandan kelapa kukus khas', qty: '60 pcs', price: 'Rp 3.000', subtotal: 'Rp 180.000' }
    ],
    total: 'Rp 180.000'
  },
  'PSN-0007': {
    code: 'PSN-0007',
    name: 'Bapak Rudi Hartono',
    phone: '0852-3344-5566',
    email: 'rudi.hartono@outlook.com',
    address: 'Komplek Permata Hijau Blok C No. 4, Paringin',
    time: 'Kamis, 26 Nov 2026 — 09.30 WITA',
    notes: 'Pesanan untuk konsumsi rapat yayasan, pisahkan sambal sachet.',
    items: [
      { name: 'Risoles Ragout Ayam', desc: 'Kulit renyah isi ragout gurih', qty: '40 pcs', price: 'Rp 3.500', subtotal: 'Rp 140.000' },
      { name: 'Pastel Sayur', desc: 'Isian bihun & wortel telur', qty: '20 pcs', price: 'Rp 3.000', subtotal: 'Rp 60.000' }
    ],
    total: 'Rp 200.000'
  },
  'PSN-0005': {
    code: 'PSN-0005',
    name: 'Ibu Hj. Siti Rahmah',
    phone: '0813-7711-2299',
    email: 'siti.rahmah.hajjah@gmail.com',
    address: 'Jl. Garuda No. 12, Paringin Timur',
    time: 'Rabu, 25 Nov 2026 — 14.00 WITA',
    notes: 'Bolu gulung dipotong rapi per loyang menjadi 16 iris.',
    items: [
      { name: 'Bolu Gulung Pandan Keju', desc: 'Loyang standar 28cm full cheddar', qty: '3 loyang', price: 'Rp 75.000', subtotal: 'Rp 225.000' }
    ],
    total: 'Rp 225.000'
  },
  'PSN-0004': {
    code: 'PSN-0004',
    name: 'Bapak Gunawan Pratama',
    phone: '0821-4455-6677',
    email: 'gunawan.pratama@perusahaan.co.id',
    address: 'Jl. Pelajar Mandiri RT 03, Balangan',
    time: 'Rabu, 25 Nov 2026 — 11.00 WITA',
    notes: 'Semua kue menggunakan wadah mika tebal per 10 biji.',
    items: [
      { name: 'Nona Manis', desc: 'Kue lapis santan pandan', qty: '50 pcs', price: 'Rp 2.500', subtotal: 'Rp 125.000' },
      { name: 'Kue Sus Vla Vanila', desc: 'Vla susu manis lembut', qty: '30 pcs', price: 'Rp 3.500', subtotal: 'Rp 105.000' }
    ],
    total: 'Rp 230.000'
  },
  'PSN-0002': {
    code: 'PSN-0002',
    name: 'Ibu Ratna Kusuma',
    phone: '0819-2233-8899',
    email: 'ratna.kusuma@yahoo.com',
    address: 'Komp. Asri Indah No. 8B, Paringin',
    time: 'Selasa, 24 Nov 2026 — 08.30 WITA',
    notes: 'Diambil sebelum jam 09.00 untuk acara syukuran pagi.',
    items: [
      { name: 'Pastel Sayur Telur', desc: 'Isian padat sayur telur potongan', qty: '50 pcs', price: 'Rp 3.500', subtotal: 'Rp 175.000' }
    ],
    total: 'Rp 175.000'
  },
  'PSN-0001': {
    code: 'PSN-0001',
    name: 'Bapak Ir. Bambang',
    phone: '0811-9090-3344',
    email: 'bambang.engineer@kalsel.go.id',
    address: 'Kantor Bappeda Balangan, Komplek Perkantoran Pemkab',
    time: 'Selasa, 24 Nov 2026 — 10.00 WITA',
    notes: 'Faktur cetak rangkap 2 untuk arsip SPJ kantor.',
    items: [
      { name: 'Lemper Ayam Spesial', desc: 'Ketan pulen isi ayam suwir gurih', qty: '40 pcs', price: 'Rp 4.000', subtotal: 'Rp 160.000' },
      { name: 'Risoles Ragout', desc: 'Risoles lembut goreng tepung panir', qty: '40 pcs', price: 'Rp 3.500', subtotal: 'Rp 140.000' }
    ],
    total: 'Rp 300.000'
  }
};

function openDetailModal(code) {
  const data = historyData[code] || historyData['PSN-0008'];

  document.getElementById('modalOrderCode').innerText = 'Detail Riwayat Pesanan - #' + data.code;
  document.getElementById('modalCustomerName').innerText = data.name;
  document.getElementById('modalCustomerPhone').innerText = data.phone;
  document.getElementById('modalCustomerEmail').innerText = data.email;
  document.getElementById('modalCustomerAddress').innerText = data.address;
  document.getElementById('modalPickupTime').innerText = data.time;
  document.getElementById('modalCustomerNotes').innerText = '"' + data.notes + '"';
  document.getElementById('modalTotalAmount').innerText = data.total;

  // Render Item Table Rows
  const tbody = document.getElementById('modalItemTable');
  tbody.innerHTML = '';
  data.items.forEach(item => {
    const row = document.createElement('tr');
    row.className = 'bg-surface-container-lowest';
    row.innerHTML = `
      <td class="py-3 px-3">
        <div class="flex flex-col">
          <span class="font-semibold text-on-surface">${item.name}</span>
          <span class="text-on-surface-variant font-body-sm text-[11px]">${item.desc}</span>
        </div>
      </td>
      <td class="py-3 px-3 text-center font-medium">${item.qty}</td>
      <td class="py-3 px-3 text-right">${item.price}</td>
      <td class="py-3 px-3 text-right font-semibold text-on-surface">${item.subtotal}</td>
    `;
    tbody.appendChild(row);
  });

  const modal = document.getElementById('historyModalOverlay');
  modal.classList.remove('hidden');
  document.body.style.overflow = 'hidden';
}

function closeDetailModal() {
  const modal = document.getElementById('historyModalOverlay');
  modal.classList.add('hidden');
  document.body.style.overflow = '';
}

// Close on escape
window.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    closeDetailModal();
  }
});

// Close when clicking overlay backdrop outside dialog
document.getElementById('historyModalOverlay').addEventListener('click', function(e) {
  if (e.target === this) {
    closeDetailModal();
  }
});

// Live search filter in table
function filterTable() {
  const query = document.getElementById('tableSearchInput').value.toLowerCase();
  const rows = document.querySelectorAll('#orderTableBody tr');
  rows.forEach(row => {
    const text = row.innerText.toLowerCase();
    row.style.display = text.includes(query) ? '' : 'none';
  });
}

// Filter by Date
function filterDate(val) {
  const rows = document.querySelectorAll('#orderTableBody tr');
  rows.forEach(row => {
    if (val === 'all') {
      row.style.display = '';
    } else {
      const dateCell = row.children[3]?.innerText || '';
      if (dateCell.includes(val + ' Nov')) {
        row.style.display = '';
      } else {
        row.style.display = 'none';
      }
    }
  });
}

function resetFilters() {
  document.getElementById('tableSearchInput').value = '';
  document.getElementById('dateRangeFilter').value = 'all';
  filterDate('all');
}

function printSummary() {
  window.print();
}

function exportData() {
  alert("Mengekspor riwayat pesanan (142 entri) ke format Excel/CSV...");
}

document.getElementById('orderTableBody').addEventListener('click', event => {
  const row = event.target.closest('[data-detail-id]');
  if (row) openDetailModal(row.dataset.detailId);
});

document.querySelectorAll('[data-close-history-detail]').forEach(button => {
  button.addEventListener('click', closeDetailModal);
});

document.getElementById('tableSearchInput').addEventListener('keyup', filterTable);
document.getElementById('dateRangeFilter').addEventListener('change', event => filterDate(event.currentTarget.value));
document.querySelector('[data-print-history]').addEventListener('click', printSummary);
document.querySelector('[data-export-history]').addEventListener('click', exportData);
document.querySelector('[data-reset-history-filters]').addEventListener('click', resetFilters);
