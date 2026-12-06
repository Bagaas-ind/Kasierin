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
document.getElementById('newSale')?.addEventListener('click', openModal);
document.getElementById('closeModal').addEventListener('click', closeModal);
document.getElementById('cancelModal').addEventListener('click', closeModal);
modal.addEventListener('click', (event) => { if (event.target === modal) closeModal(); });
document.addEventListener('keydown', (event) => { if (event.key === 'Escape') closeModal(); });

document.getElementById('saleForm').addEventListener('submit', async (event) => {
    event.preventDefault();
    const form = event.currentTarget;
    const submit = form.querySelector('button[type="submit"]');
    const customer = document.getElementById('saleCustomer').value.trim();
    const amount = Number(document.getElementById('saleAmount').value);
    const method = document.getElementById('saleMethod').value;
    if (!customer || !Number.isSafeInteger(amount) || amount < 1) return showToast('Periksa nama pelanggan dan nominal transaksi.');
    submit.disabled = true;
    submit.textContent = 'Menyimpan...';
    try {
        const response = await fetch('/sales', {
            method: 'POST',
            headers: {'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},
            body: JSON.stringify({customer, amount, method})
        });
        const payload = await response.json();
        if (!response.ok) throw new Error(payload.message || 'Transaksi gagal disimpan.');
        const sale = payload.sale;
        const row = document.createElement('tr');
        const values = [sale.invoice_number, sale.customer_name, sale.sold_at, sale.payment_method,
            new Intl.NumberFormat('id-ID',{style:'currency',currency:'IDR',maximumFractionDigits:0}).format(sale.total), 'Tersimpan'];
        values.forEach((value,index) => {
            const cell=document.createElement('td'); const span=document.createElement('span');
            span.textContent=value;
            if(index===0) span.className='transaction-id';
            if(index===1) span.className='customer-cell';
            if(index===3) span.className='method-pill';
            if(index===4) span.className='amount';
            if(index===5) span.className='status success';
            cell.append(span); row.append(cell);
        });
        document.getElementById('transactionRows').prepend(row);
        closeModal(); form.reset();
        showToast('Transaksi berhasil disimpan ke database.');
    } catch(error) { showToast(error.message || 'Tidak dapat menyimpan transaksi.'); }
    finally { submit.disabled=false; submit.textContent='Simpan transaksi'; }
});

// Theme is shared by the dashboard and every internal page.
const THEME_KEY = 'kasierin-theme';
const applyTheme = (theme) => {
    const dark = theme === 'dark';
    document.body.classList.toggle('dark', dark);
    document.documentElement.dataset.theme = dark ? 'dark' : 'light';
    const icon = document.querySelector('#themeToggle i');
    if (icon) icon.className = dark ? 'bi bi-sun' : 'bi bi-moon';
};
applyTheme(localStorage.getItem(THEME_KEY) || 'light');
document.getElementById('themeToggle')?.addEventListener('click', () => {
    const next = document.body.classList.contains('dark') ? 'light' : 'dark';
    localStorage.setItem(THEME_KEY, next);
    applyTheme(next);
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
