// 2. Bar Chart Data & Logic
const chartData = {
  '7d': [
    { label: '21 Nov', val: 115000, display: 'Rp115.000', heightPercent: 57.5 },
    { label: '22 Nov', val: 130000, display: 'Rp130.000', heightPercent: 65 },
    { label: '23 Nov', val: 95000,  display: 'Rp95.000',  heightPercent: 47.5 },
    { label: '24 Nov', val: 150000, display: 'Rp150.000', heightPercent: 75 },
    { label: '25 Nov', val: 120000, display: 'Rp120.000', heightPercent: 60 },
    { label: '26 Nov', val: 165000, display: 'Rp165.000', heightPercent: 82.5 },
    { label: '27 Nov (Hari ini)', shortLabel: 'Hari ini', val: 142000, display: 'Rp142.000', heightPercent: 71, isToday: true }
  ],
  '30d': [
    { label: 'Pekan 1', val: 780000, display: 'Rp780.000', heightPercent: 55 },
    { label: 'Pekan 2', val: 920000, display: 'Rp920.000', heightPercent: 68 },
    { label: 'Pekan 3', val: 1150000, display: 'Rp1.150.000', heightPercent: 85 },
    { label: 'Pekan 4 (Berjalan)', val: 860000, display: 'Rp860.000', heightPercent: 64, isToday: true }
  ]
};

let currentPeriod = '7d';
const barsContainer = document.getElementById('bars-container');
const tooltip = document.getElementById('chart-tooltip');
const tooltipDate = document.getElementById('tooltip-date');
const tooltipVal = document.getElementById('tooltip-val');
const summaryInfo = document.getElementById('chart-summary-info');

function renderBars() {
  barsContainer.innerHTML = '';
  const data = chartData[currentPeriod];

  data.forEach((item, index) => {
    const col = document.createElement('div');
    col.className = 'flex-1 h-full flex flex-col items-center justify-end group cursor-pointer';

    // Label format
    const labelText = item.shortLabel || item.label;

    col.innerHTML = `
      <div class="relative w-full flex justify-center items-end h-[130px]">
        <div
          class="w-full max-w-[28px] rounded-t-md transition-all duration-300 ${item.isToday ? 'bg-brand-primary' : 'bg-brand-primary/80 group-hover:bg-brand-primary'}"
          style="height: ${item.heightPercent}%;"
        ></div>
      </div>
      <span class="text-[10px] text-brand-muted mt-2 truncate w-full text-center ${item.isToday ? 'font-bold text-brand-primary' : ''}">
        ${labelText}
      </span>
    `;

    // Tooltip listeners
    col.addEventListener('mouseenter', (e) => {
      tooltipDate.innerText = item.label;
      tooltipVal.innerText = item.display;
      tooltip.style.left = `${col.offsetLeft + col.offsetWidth / 2}px`;
      tooltip.classList.remove('opacity-0');
    });

    col.addEventListener('mouseleave', () => {
      tooltip.classList.add('opacity-0');
    });

    barsContainer.appendChild(col);
  });
}

function switchChartPeriod(period) {
  currentPeriod = period;
  const tab7d = document.getElementById('tab-7d');
  const tab30d = document.getElementById('tab-30d');

  if (period === '7d') {
    tab7d.className = 'px-2.5 py-1 rounded-md bg-brand-surface text-brand-primary shadow-xs transition-all';
    tab30d.className = 'px-2.5 py-1 rounded-md text-brand-muted hover:text-brand-text transition-all';
    summaryInfo.innerHTML = 'Rata-rata: <strong class="text-brand-text">Rp131.000</strong> / hari';
  } else {
    tab30d.className = 'px-2.5 py-1 rounded-md bg-brand-surface text-brand-primary shadow-xs transition-all';
    tab7d.className = 'px-2.5 py-1 rounded-md text-brand-muted hover:text-brand-text transition-all';
    summaryInfo.innerHTML = 'Total 30 Hari: <strong class="text-brand-text">Rp3.710.000</strong>';
  }

  renderBars();
}

if (barsContainer) {
  renderBars();
}

// 3. Interactive Donut Hover
const centerNum = document.getElementById('donut-center-num');
const centerLabel = document.getElementById('donut-center-label');

function highlightDonut(label, count, pct, color) {
  centerNum.innerText = count.split(' ')[0];
  centerNum.style.color = color;
  centerLabel.innerText = label;
}

function resetDonut() {
  centerNum.innerText = '10';
  centerNum.style.color = '#25302B';
  centerLabel.innerText = 'Total Pesanan';
}

function focusSegment(index) {
  const segs = [
    { label: 'Menunggu', count: '3 pesanan', pct: '30%', color: '#C47A35' },
    { label: 'Diproses', count: '4 pesanan', pct: '40%', color: '#184C3A' },
    { label: 'Selesai', count: '2 pesanan', pct: '20%', color: '#2E7D5B' },
    { label: 'Diambil', count: '1 pesanan', pct: '10%', color: '#5A7165' }
  ];
  const target = segs[index - 1];
  highlightDonut(target.label, target.count, target.pct, target.color);
}

// 4. Modal Logic
function openModal(id, product, schedule, status) {
  document.getElementById('modal-id').innerText = id;
  document.getElementById('modal-product').innerText = product;
  document.getElementById('modal-schedule').innerText = schedule;
  document.getElementById('modal-status').innerText = status;
  document.getElementById('simple-modal').classList.remove('hidden');
}

function closeModal() {
  document.getElementById('simple-modal').classList.add('hidden');
}

document.querySelectorAll('[data-close-dashboard-detail]').forEach(button => {
  button.addEventListener('click', closeModal);
});
