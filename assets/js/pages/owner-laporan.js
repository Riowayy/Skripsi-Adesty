const transactionDatabase = {
  "TRX-008": {
    time: "26 Nov 2026, 12.30 WITA",
    method: "QRIS",
    items: [
      { name: "Bolu Gulung Pandan", qty: 1, price: "Rp14.500", subtotal: "Rp14.500" },
      { name: "Pastel Goreng Renyah", qty: 2, price: "Rp3.500", subtotal: "Rp7.000" },
    ],
    total: "Rp21.500",
  },
  "TRX-007": {
    time: "26 Nov 2026, 11.12 WITA",
    method: "Tunai",
    items: [
      { name: "Nona Manis", qty: 2, price: "Rp3.000", subtotal: "Rp6.000" },
      { name: "Risoles", qty: 3, price: "Rp4.000", subtotal: "Rp12.000" },
    ],
    total: "Rp18.000",
  },
  "TRX-006": {
    time: "26 Nov 2026, 10.10 WITA",
    method: "QRIS",
    items: [
      { name: "Risoles", qty: 4, price: "Rp4.000", subtotal: "Rp16.000" },
      { name: "Putu Ayu", qty: 3, price: "Rp3.000", subtotal: "Rp9.000" },
    ],
    total: "Rp25.000",
  },
  "TRX-005": {
    time: "26 Nov 2026, 09.05 WITA",
    method: "Tunai",
    items: [
      { name: "Gabin Fla", qty: 2, price: "Rp3.000", subtotal: "Rp6.000" },
      { name: "Pastel", qty: 2, price: "Rp3.500", subtotal: "Rp7.000" },
      { name: "Putu Ayu", qty: 1, price: "Rp3.000", subtotal: "Rp3.000" },
    ],
    total: "Rp16.000",
  },
  "TRX-004": {
    time: "26 Nov 2026, 08.39 WITA",
    method: "QRIS",
    items: [
      { name: "Putu Ayu", qty: 4, price: "Rp3.000", subtotal: "Rp12.000" },
    ],
    total: "Rp12.000",
  },
  "TRX-003": {
    time: "26 Nov 2026, 08.15 WITA",
    method: "Tunai",
    items: [
      { name: "Risoles", qty: 4, price: "Rp4.000", subtotal: "Rp16.000" },
      { name: "Nona Manis", qty: 2, price: "Rp3.000", subtotal: "Rp6.000" },
    ],
    total: "Rp22.000",
  },
  "TRX-002": {
    time: "26 Nov 2026, 07.46 WITA",
    method: "QRIS",
    items: [
      { name: "Pastel", qty: 3, price: "Rp3.500", subtotal: "Rp10.500" },
      { name: "Gabin Fla", qty: 1, price: "Rp3.000", subtotal: "Rp3.000" },
      { name: "Putu Ayu", qty: 1, price: "Rp4.000", subtotal: "Rp4.000" },
    ],
    total: "Rp17.500",
  },
  "TRX-001": {
    time: "26 Nov 2026, 07.20 WITA",
    method: "Tunai",
    items: [
      { name: "Putu Ayu", qty: 2, price: "Rp3.000", subtotal: "Rp6.000" },
      { name: "Nona Manis", qty: 1, price: "Rp2.000", subtotal: "Rp2.000" },
      { name: "Pastel", qty: 1, price: "Rp2.000", subtotal: "Rp2.000" },
    ],
    total: "Rp10.000",
  },
};

function openDetailModal(trxId) {
  const data = transactionDatabase[trxId];
  if (!data) return;

  document.getElementById("modal-trx-id").innerText = trxId;
  document.getElementById("modal-trx-time").innerText = data.time;
  document.getElementById("modal-payment-method").innerText = data.method;
  document.getElementById("modal-total").innerText = data.total;

  const itemsContainer = document.getElementById("modal-items-list");
  itemsContainer.innerHTML = "";
  data.items.forEach((item) => {
    const row = document.createElement("div");
    row.className = "py-3 flex items-center justify-between gap-4";
    row.innerHTML = `
      <div>
        <p class="text-[14px] font-semibold text-text-main">${item.name}</p>
        <p class="text-[12px] text-text-muted">${item.qty} pcs &times; ${item.price}</p>
      </div>
      <span class="text-[14px] font-bold text-text-main tabular-nums">${item.subtotal}</span>
    `;
    itemsContainer.appendChild(row);
  });

  const modal = document.getElementById("modal-backdrop");
  modal.classList.remove("hidden");
  modal.classList.add("flex");
}

function closeDetailModal() {
  const modal = document.getElementById("modal-backdrop");
  modal.classList.add("hidden");
  modal.classList.remove("flex");
}

function toggleCustomDate(val) {
  const container = document.getElementById("custom-date-container");
  if (val === "custom") {
    container.classList.remove("hidden");
    container.classList.add("flex");
  } else {
    container.classList.add("hidden");
    container.classList.remove("flex");
  }
}

function filterTransactions() {
  const method = document.getElementById("filter-metode").value;
  const rows = document.querySelectorAll("#transaction-table-body tr");
  rows.forEach((row) => {
    if (method === "all" || row.getAttribute("data-method") === method) {
      row.classList.remove("hidden");
    } else {
      row.classList.add("hidden");
    }
  });
}

window.addEventListener("keydown", (e) => {
  if (e.key === "Escape") closeDetailModal();
});

document.getElementById("modal-backdrop").addEventListener("click", (e) => {
  if (e.target === e.currentTarget) closeDetailModal();
});

document.querySelectorAll('[data-detail-id]').forEach(button => {
  button.addEventListener('click', () => openDetailModal(button.dataset.detailId));
});

document.querySelectorAll('[data-close-transaction-detail]').forEach(button => {
  button.addEventListener('click', closeDetailModal);
});

document.getElementById('filter-periode').addEventListener('change', event => toggleCustomDate(event.currentTarget.value));
document.getElementById('filter-metode').addEventListener('change', filterTransactions);
