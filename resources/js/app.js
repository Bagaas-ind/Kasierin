const root = document.getElementById('app');
const menu = document.getElementById('sidebar');
const toggle = document.getElementById('menuToggle');
const modal = document.getElementById('saleModal');
const toast = document.getElementById('toast');

const showToast = (message) => {
    toast.textContent = message;
    toast.classList.add('show');
    window.clearTimeout(showToast.timer);
    showToast.timer = window.setTimeout(() => toast.classList.remove('show'), 2800);
};

const date = new Intl.DateTimeFormat('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
document.getElementById('todayLabel').textContent = date.format(new Date());

toggle?.addEventListener('click', () => menu.classList.toggle('open'));
document.querySelectorAll('.nav-item').forEach((item) => item.addEventListener('click', () => {
    document.querySelectorAll('.nav-item').forEach((link) => link.classList.remove('active'));
    item.classList.add('active');
    menu.classList.remove('open');
}));

const openModal = () => {
    modal.classList.add('open');
    modal.setAttribute('aria-hidden', 'false');
    document.getElementById('saleCustomer').focus();
};
const closeModal = () => {
    modal.classList.remove('open');
    modal.setAttribute('aria-hidden', 'true');
};
document.getElementById('newSale').addEventListener('click', openModal);
document.getElementById('closeModal').addEventListener('click', closeModal);
document.getElementById('cancelModal').addEventListener('click', closeModal);
modal.addEventListener('click', (event) => { if (event.target === modal) closeModal(); });
document.addEventListener('keydown', (event) => { if (event.key === 'Escape') closeModal(); });

document.getElementById('saleForm').addEventListener('submit', (event) => {
    event.preventDefault();
    const customer = document.getElementById('saleCustomer').value.trim();
    const amount = Number(document.getElementById('saleAmount').value);
    const method = document.getElementById('saleMethod').value;
    if (!customer || !Number.isSafeInteger(amount) || amount < 1) {
        showToast('Periksa nama pelanggan dan nominal transaksi.');
        return;
    }
    const rows = document.getElementById('transactionRows');
    const initials = customer.split(/\s+/).slice(0, 2).map((part) => part[0].toUpperCase()).join('');
    const now = new Date();
    const time = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
    const id = 'TRX-' + String(now.getFullYear()).slice(-2) + String(now.getMonth() + 1).padStart(2, '0') + String(now.getDate()).padStart(2, '0') + '-039';
    const row = document.createElement('tr');
    const cells = [
        ['span', 'transaction-id', id],
        ['span', 'customer-cell', initials + ' ' + customer],
        ['span', '', time],
        ['span', 'method-pill', method],
        ['span', 'amount', new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(amount)],
        ['span', 'status success', 'Pratinjau']
    ];
    cells.forEach(([tag, className, value], index) => {
        const cell = document.createElement('td');
        const span = document.createElement(tag);
        span.className = className;
        span.textContent = value;
        if (index === 1) {
            const avatar = document.createElement('span');
            avatar.className = 'customer-avatar a1';
            avatar.textContent = initials;
            span.prepend(avatar);
        }
        cell.append(span);
        row.append(cell);
    });
    rows.prepend(row);
    closeModal();
    event.target.reset();
    showToast('Transaksi ditambahkan ke pratinjau. Belum tersimpan ke database.');
});

document.getElementById('themeToggle').addEventListener('click', (event) => {
    document.body.classList.toggle('dark');
    const icon = event.currentTarget.querySelector('i');
    icon.className = document.body.classList.contains('dark') ? 'bi bi-sun' : 'bi bi-moon';
});

const charts = {
    week: {
        total: 'Rp 12.840.000',
        labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
        line: 'M0 140 C45 125 65 98 110 108 S180 145 220 93 S290 65 330 82 S400 110 440 62 S510 75 550 44 S630 55 700 18'
    },
    month: {
        total: 'Rp 48.275.000',
        labels: ['1–5', '6–10', '11–15', '16–20', '21–25', '26–30'],
        line: 'M0 125 C65 110 80 85 140 96 S210 115 280 75 S350 90 420 55 S500 65 560 32 S640 46 700 12'
    }
};
document.getElementById('periodSelect').addEventListener('change', (event) => {
    const chart = charts[event.target.value];
    document.getElementById('chartTotal').textContent = chart.total;
    document.getElementById('chartLabels').replaceChildren(...chart.labels.map((label) => {
        const span = document.createElement('span');
        span.textContent = label;
        return span;
    }));
    document.getElementById('chartLine').setAttribute('d', chart.line);
    document.getElementById('chartArea').setAttribute('d', chart.line + ' L700 190 L0 190Z');
});
