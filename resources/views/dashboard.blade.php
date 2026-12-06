<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f6f8fb">
    <title>Kasierin — Ringkasan Toko</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="app-shell" id="app">
    <aside class="sidebar" id="sidebar">
        <a class="brand" href="#"><span class="brand-mark"><i class="bi bi-shop-window"></i></span><span>kasierin<span class="brand-dot">.</span><small>STORE MANAGEMENT</small></span></a>
        <div class="store-switch"><span class="store-avatar">S</span><span class="store-copy"><strong>Sejahtera Mart</strong><small>Toko utama</small></span><i class="bi bi-chevron-expand"></i></div>
        <div class="nav-label">MENU UTAMA</div>
        <nav class="side-nav" aria-label="Navigasi utama">
            <a class="nav-item" href="{{ route('pos.index') }}"><i class="bi bi-calculator"></i><span>Kasir / POS</span></a>
            <a class="nav-item active" href="#overview"><i class="bi bi-grid-1x2"></i><span>Ringkasan</span></a>
            <a class="nav-item" href="{{ route('modules.show', 'transactions') }}"><i class="bi bi-receipt"></i><span>Transaksi</span><b class="nav-count">4</b></a>
            @if(auth()->user()->hasRole(['owner','admin']))<a class="nav-item" href="{{ route('products.index') }}"><i class="bi bi-box-seam"></i><span>Produk</span></a>@endif
            <a class="nav-item" href="{{ route('modules.show', 'inventory') }}"><i class="bi bi-boxes"></i><span>Inventori</span></a>
            <a class="nav-item" href="{{ route('modules.show', 'reports') }}"><i class="bi bi-bar-chart"></i><span>Laporan</span></a>
        </nav>
        <div class="nav-label nav-label-spaced">PENGELOLAAN</div>
        <nav class="side-nav">
            <a class="nav-item" href="{{ route('modules.show', 'customers') }}"><i class="bi bi-people"></i><span>Pelanggan</span></a>
            <a class="nav-item" href="{{ route('modules.show', 'suppliers') }}"><i class="bi bi-truck"></i><span>Supplier</span></a>
            <a class="nav-item" href="{{ route('modules.show', 'settings') }}"><i class="bi bi-gear"></i><span>Pengaturan</span></a>
        </nav>
        <div class="sidebar-bottom"><div class="help-card"><span class="help-icon"><i class="bi bi-headset"></i></span><strong>Butuh bantuan?</strong><p>Pusat bantuan Kasierin siap membantu.</p><a href="mailto:support@kasierin.id">Hubungi kami <i class="bi bi-arrow-up-right"></i></a></div><div class="profile"><span class="profile-avatar">{{ strtoupper(substr(auth()->user()->name,0,2)) }}</span><span><strong>{{ auth()->user()->name }}</strong><small>{{ \App\Models\User::ROLES[auth()->user()->role] ?? 'Pengguna' }}</small></span><form method="POST" action="{{ route('logout') }}" class="logout-form" onsubmit="return confirm('Yakin ingin keluar dari Kasierin?')">@csrf<button class="logout-button" type="submit"><i class="bi bi-box-arrow-right"></i><span>Keluar</span></button></form></div></div>
    </aside>

    <main class="main-area" id="overview">
        <header class="topbar"><button class="icon-button mobile-menu" id="menuToggle" aria-label="Buka menu"><i class="bi bi-list"></i></button><div class="breadcrumb">Halaman <i class="bi bi-chevron-right"></i> <strong>Ringkasan</strong></div><div class="top-actions"><span class="date-label"><i class="bi bi-calendar3"></i><span id="todayLabel">Hari ini</span></span><button class="icon-button notification-button" type="button" aria-label="Notifikasi"><i class="bi bi-bell"></i><span></span></button><button class="theme-toggle" id="themeToggle" type="button" aria-label="Ganti tema"><i class="bi bi-moon"></i></button></div></header>
        <div class="content">
            <section class="welcome-row"><div><div class="eyebrow"><span class="live-dot"></span> TOKO BERJALAN NORMAL</div><h1>Selamat datang, {{ auth()->user()->name }} <span>✦</span></h1><p>Ini yang sedang terjadi di tokomu hari ini.</p></div><a class="primary-button" href="{{ route('pos.index') }}"><i class="bi bi-plus-lg"></i> Buat transaksi</a></section>

            <section class="stats-grid" aria-label="Ringkasan performa">
                <article class="stat-card"><div class="stat-top"><span>Penjualan hari ini</span><span class="stat-icon blue"><i class="bi bi-wallet2"></i></span></div><div class="stat-value" id="salesValue">Rp {{ number_format($salesToday,0,',','.') }}</div><div class="stat-foot"><span class="trend positive"><i class="bi bi-arrow-up-right"></i> 12,8%</span><span>vs. kemarin</span></div><div class="mini-bars" aria-hidden="true"><i style="height:30%"></i><i style="height:48%"></i><i style="height:38%"></i><i style="height:68%"></i><i style="height:53%"></i><i style="height:80%"></i><i style="height:100%"></i></div></article>
                <article class="stat-card"><div class="stat-top"><span>Total transaksi</span><span class="stat-icon violet"><i class="bi bi-receipt-cutoff"></i></span></div><div class="stat-value" id="transactionValue">{{ number_format($transactionsToday) }}</div><div class="stat-foot"><span class="trend positive"><i class="bi bi-arrow-up-right"></i> 8,2%</span><span>vs. kemarin</span></div><div class="stat-note"><span class="tiny-dot violet-dot"></span> Rata-rata 1 transaksi / 12 menit</div></article>
                <article class="stat-card"><div class="stat-top"><span>Produk terjual</span><span class="stat-icon orange"><i class="bi bi-bag-check"></i></span></div><div class="stat-value">{{ number_format($itemsToday) }} <small>item</small></div><div class="stat-foot"><span class="trend positive"><i class="bi bi-arrow-up-right"></i> 5,4%</span><span>vs. kemarin</span></div><div class="stat-note"><span class="tiny-dot orange-dot"></span> Dari 24 produk berbeda</div></article>
                <article class="stat-card"><div class="stat-top"><span>Stok menipis</span><span class="stat-icon red"><i class="bi bi-exclamation-triangle"></i></span></div><div class="stat-value">{{ number_format($lowStock) }} <small>produk</small></div><div class="stat-foot"><span class="trend warning">Perlu diperhatikan</span></div><a class="stat-link" href="{{ route('modules.show', 'inventory') }}">Lihat daftar stok <i class="bi bi-arrow-right"></i></a></article>
            </section>

            <section class="dashboard-grid">
                <article class="panel sales-panel" id="reports"><div class="panel-heading"><div><h2>Ikhtisar penjualan</h2><p>Pantau pemasukan tokomu secara berkala.</p></div><label class="select-wrap"><select id="periodSelect" aria-label="Periode grafik"><option value="week">7 hari terakhir</option><option value="month">30 hari terakhir</option></select><i class="bi bi-chevron-down"></i></label></div><div class="chart-summary"><strong id="chartTotal">Rp {{ number_format($weeklyTotal,0,',','.') }}</strong><span class="trend positive"><i class="bi bi-arrow-up-right"></i> 9,6%</span><small>dibanding periode sebelumnya</small></div><div class="chart-wrap"><div class="y-labels"><span>4 jt</span><span>3 jt</span><span>2 jt</span><span>1 jt</span><span>0</span></div><div class="chart-area"><div class="chart-grid"><i></i><i></i><i></i><i></i><i></i></div><svg id="salesChart" viewBox="0 0 700 190" preserveAspectRatio="none" role="img" aria-label="Grafik penjualan tujuh hari terakhir"><defs><linearGradient id="areaFill" x1="0" x2="0" y1="0" y2="1"><stop offset="0%" stop-color="#4778e8" stop-opacity=".2"/><stop offset="100%" stop-color="#4778e8" stop-opacity="0"/></linearGradient></defs><path id="chartArea" d="M0 140 C45 125 65 98 110 108 S180 145 220 93 S290 65 330 82 S400 110 440 62 S510 75 550 44 S630 55 700 18 L700 190 L0 190Z" fill="url(#areaFill)"/><path id="chartLine" d="M0 140 C45 125 65 98 110 108 S180 145 220 93 S290 65 330 82 S400 110 440 62 S510 75 550 44 S630 55 700 18" fill="none" stroke="#4778e8" stroke-width="3" stroke-linecap="round"/><circle cx="550" cy="44" r="5" fill="#fff" stroke="#4778e8" stroke-width="3"/></svg><div class="x-labels" id="chartLabels"><span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span></div></div></div></article>
                <article class="panel payment-panel"><div class="panel-heading"><div><h2>Metode pembayaran</h2><p>Komposisi transaksi hari ini.</p></div><button class="more-button" type="button" aria-label="Info pembayaran"><i class="bi bi-three-dots"></i></button></div><div class="payment-content"><div class="donut-wrap"><div class="donut"><div><strong>38</strong><small>Transaksi</small></div></div></div><div class="payment-legend"><div><i class="legend-dot cash"></i><span>Tunai</span><strong>52%</strong></div><div><i class="legend-dot qris"></i><span>QRIS</span><strong>32%</strong></div><div><i class="legend-dot transfer"></i><span>Transfer</span><strong>16%</strong></div></div></div></article>
            </section>

            <section class="panel activity-panel" id="transactions"><div class="panel-heading"><div><h2>Transaksi terbaru</h2><p>Aktivitas penjualan yang baru masuk.</p></div><a class="text-link" href="{{ route('modules.show', 'transactions') }}">Lihat semua <i class="bi bi-arrow-right"></i></a></div><div class="table-scroll"><table><thead><tr><th>ID TRANSAKSI</th><th>PELANGGAN</th><th>WAKTU</th><th>METODE</th><th>TOTAL</th><th>STATUS</th></tr></thead><tbody id="transactionRows">@forelse($recentSales as $sale)<tr><td><span class="transaction-id">{{ $sale->invoice_number }}</span></td><td><span class="customer-cell">{{ $sale->customer_name ?: 'Pelanggan umum' }}</span></td><td>{{ $sale->sold_at }}</td><td><span class="method-pill">{{ $sale->payment_method }}</span></td><td class="amount">Rp {{ number_format($sale->total,0,',','.') }}</td><td><span class="status success">Selesai</span></td></tr>@empty<tr><td colspan="6" class="text-center py-4 text-secondary">Belum ada transaksi.</td></tr>@endforelse</tbody></table></div></section>
            <section class="panel mt-3" id="inventory"><div class="panel-heading"><div><h2>Inventori & stok</h2><p>Pantau persediaan barang dan kebutuhan restock.</p></div><a class="text-link" href="{{ route('modules.show', 'inventory') }}">Kelola stok <i class="bi bi-arrow-right"></i></a></div><div class="py-4 text-center text-secondary small">Data stok akan ditampilkan dari katalog produk. Buka menu Produk untuk mengelola stok saat ini.</div></section>
<section class="panel mt-3" id="customers"><div class="panel-heading"><div><h2>Pelanggan</h2><p>Daftar pelanggan toko.</p></div></div><div class="py-4 text-center text-secondary small">Modul pelanggan belum tersedia. Bagian ini akan dihubungkan ke database pada tahap berikutnya.</div></section>
<section class="panel mt-3" id="suppliers"><div class="panel-heading"><div><h2>Supplier</h2><p>Kelola pemasok barang.</p></div></div><div class="py-4 text-center text-secondary small">Modul supplier belum tersedia. Tabel supplier sudah disiapkan di database.</div></section>
<section class="panel mt-3" id="settings"><div class="panel-heading"><div><h2>Pengaturan toko</h2><p>Pengaturan akun dan identitas toko.</p></div></div><div class="py-4 text-center text-secondary small">Pengaturan toko belum diaktifkan.</div></section>
<footer class="footer"><span>© 2026 Kasierin. Dibuat untuk usaha yang terus tumbuh.</span><span>Versi awal <b>0.1.0</b></span></footer>
        </div>
    </main>
</div>

<div class="modal-backdrop" id="saleModal" aria-hidden="true"><section class="sale-dialog" role="dialog" aria-modal="true" aria-labelledby="modalTitle"><div class="modal-head"><div><span class="eyebrow">TRANSAKSI BARU</span><h2 id="modalTitle">Catat penjualan</h2></div><button class="icon-button" id="closeModal" aria-label="Tutup"><i class="bi bi-x-lg"></i></button></div><form id="saleForm"><label for="saleCustomer">Nama pelanggan</label><input id="saleCustomer" type="text" placeholder="Contoh: Andi Rahman" required><label for="saleAmount">Total transaksi (Rp)</label><input id="saleAmount" type="number" min="1" step="1" placeholder="Contoh: 125000" required><label for="saleMethod">Metode pembayaran</label><select id="saleMethod"><option>Tunai</option><option>QRIS</option><option>Transfer</option><option>Debit</option></select><div class="modal-actions"><button class="secondary-button" type="button" id="cancelModal">Batal</button><button class="primary-button" type="submit">Simpan transaksi</button></div></form><p class="demo-notice"><i class="bi bi-info-circle"></i> Transaksi akan divalidasi dan disimpan ke database saat kamu menekan tombol simpan.</p></section></div>
<div class="toast" id="toast" role="status" aria-live="polite"></div>
</body>
</html>