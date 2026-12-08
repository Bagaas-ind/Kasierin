<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}"><meta name="theme-color" content="#f6f8fb">
<title>Ringkasan {{ $storeName }} · Kasierin</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
@vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>
<div class="app-shell" id="app">
<aside class="sidebar" id="sidebar">
<a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark"><i class="bi bi-shop-window"></i></span><span>kasierin<span class="brand-dot">.</span><small>STORE MANAGEMENT</small></span></a>
<div class="store-switch"><span class="store-avatar">{{ strtoupper(substr($storeName,0,1)) }}</span><span class="store-copy"><strong>{{ $storeName }}</strong><small>Workspace toko</small></span><i class="bi bi-chevron-expand"></i></div>
<div class="nav-label">MENU UTAMA</div>
<nav class="side-nav" aria-label="Navigasi utama">
<a class="nav-item" href="{{ route('pos.index') }}"><i class="bi bi-calculator"></i><span>Kasir / POS</span></a>
<a class="nav-item active" href="{{ route('dashboard') }}"><i class="bi bi-grid-1x2"></i><span>Ringkasan</span></a>
<a class="nav-item" href="{{ route('modules.show','transactions') }}"><i class="bi bi-receipt"></i><span>Transaksi</span></a>
@if(auth()->user()->hasRole(['owner','admin']))<a class="nav-item" href="{{ route('products.index') }}"><i class="bi bi-box-seam"></i><span>Produk</span></a><a class="nav-item" href="{{ route('purchases.index') }}"><i class="bi bi-truck"></i><span>Pembelian</span></a>@endif
@if(auth()->user()->hasRole(['owner','admin']))
<a class="nav-item" href="{{ route('modules.show','inventory') }}"><i class="bi bi-boxes"></i><span>Inventori</span></a>
<a class="nav-item" href="{{ route('modules.show','reports') }}"><i class="bi bi-bar-chart"></i><span>Laporan</span></a>
@endif
</nav>
<div class="nav-label nav-label-spaced">PENGELOLAAN</div>
<nav class="side-nav">@if(auth()->user()->hasRole(['owner','admin']))<a class="nav-item" href="{{ route('modules.show','customers') }}"><i class="bi bi-people"></i><span>Pelanggan</span></a><a class="nav-item" href="{{ route('modules.show','suppliers') }}"><i class="bi bi-truck"></i><span>Supplier</span></a>@endif<a class="nav-item" href="{{ route('modules.show','settings') }}"><i class="bi bi-gear"></i><span>Pengaturan</span></a></nav>
<div class="sidebar-bottom"><div class="help-card"><span class="help-icon"><i class="bi bi-headset"></i></span><strong>Butuh bantuan?</strong><p>Pusat bantuan Kasierin siap membantu.</p><a href="mailto:support@kasierin.id">Hubungi kami <i class="bi bi-arrow-up-right"></i></a></div>
<div class="profile"><span class="profile-avatar">{{ strtoupper(substr(auth()->user()->name,0,2)) }}</span><span><strong>{{ auth()->user()->name }}</strong><small>{{ \App\Models\User::ROLES[auth()->user()->role] ?? 'Pengguna' }}</small></span><form method="POST" action="{{ route('logout') }}" class="logout-form">@csrf<button class="logout-button" type="submit"><i class="bi bi-box-arrow-right"></i><span>Keluar</span></button></form></div></div>
</aside>
<main class="main-area" id="overview">
<header class="topbar"><button class="icon-button mobile-menu" id="menuToggle" aria-label="Buka menu"><i class="bi bi-list"></i></button><div class="breadcrumb">Workspace <i class="bi bi-chevron-right"></i> <strong>Ringkasan</strong></div><div class="top-actions"><span class="date-label"><i class="bi bi-calendar3"></i><span id="todayLabel">Hari ini</span></span><button class="theme-toggle" id="themeToggle" type="button" aria-label="Ganti tema"><i class="bi bi-moon"></i></button></div></header>
<div class="content">
<section class="welcome-row"><div><div class="eyebrow"><span class="live-dot"></span> RINGKASAN TOKO</div><h1>Selamat datang, {{ auth()->user()->name }}</h1><p>Berikut performa operasional {{ $storeName }} hari ini.</p></div><a class="primary-button" href="{{ route('pos.index') }}"><i class="bi bi-plus-lg"></i> Buat transaksi</a></section>
<section class="stats-grid" aria-label="Ringkasan performa">
<article class="stat-card"><div class="stat-top"><span>Penjualan hari ini</span><span class="stat-icon blue"><i class="bi bi-wallet2"></i></span></div><div class="stat-value">Rp {{ number_format($salesToday,0,',','.') }}</div><div class="stat-foot">Transaksi selesai hari ini</div></article>
<article class="stat-card"><div class="stat-top"><span>Total transaksi</span><span class="stat-icon violet"><i class="bi bi-receipt-cutoff"></i></span></div><div class="stat-value">{{ number_format($transactionsToday) }}</div><div class="stat-note"><span class="tiny-dot violet-dot"></span> Transaksi berstatus selesai</div></article>
<article class="stat-card"><div class="stat-top"><span>Produk terjual</span><span class="stat-icon orange"><i class="bi bi-bag-check"></i></span></div><div class="stat-value">{{ number_format($itemsToday) }} <small>item</small></div><div class="stat-note"><span class="tiny-dot orange-dot"></span> Jumlah item pada transaksi selesai</div></article>
<article class="stat-card"><div class="stat-top"><span>Stok menipis</span><span class="stat-icon red"><i class="bi bi-exclamation-triangle"></i></span></div><div class="stat-value">{{ number_format($lowStock) }} <small>produk</small></div><a class="stat-link" href="{{ route('modules.show','inventory') }}">Periksa inventori <i class="bi bi-arrow-right"></i></a></article>
</section>
<section class="dashboard-grid">
<article class="panel sales-panel"><div class="panel-heading"><div><h2>Penjualan 7 hari terakhir</h2><p>Rekap pendapatan harian dari transaksi selesai.</p></div></div><div class="chart-summary"><strong>Rp {{ number_format($weeklyTotal,0,',','.') }}</strong><small>Total 7 hari</small></div>
<div class="weekly-bars" role="img" aria-label="Grafik penjualan tujuh hari terakhir">
@foreach($weekly as $day)<div class="weekly-bar-item"><div class="weekly-bar-track" title="{{ $day['date'] }} · Rp {{ number_format($day['revenue'],0,',','.') }}"><span style="height:{{ max(3,(int) round($day['revenue'] / $maxDailyRevenue * 100)) }}%"></span></div><small>{{ $day['label'] }}</small></div>@endforeach
</div></article>
<article class="panel payment-panel"><div class="panel-heading"><div><h2>Metode pembayaran</h2><p>Komposisi transaksi hari ini.</p></div></div><div class="payment-content"><div class="donut-wrap"><div class="donut donut-neutral"><div><strong>{{ number_format($paymentTotal) }}</strong><small>Transaksi</small></div></div></div><div class="payment-legend">@forelse($paymentBreakdown as $payment)<div><i class="legend-dot cash"></i><span>{{ strtoupper($payment->payment_method) }}</span><strong>{{ $payment->percentage }}%</strong></div>@empty<div class="small text-secondary">Belum ada pembayaran hari ini.</div>@endforelse</div></div></article>
</section>
<section class="panel activity-panel"><div class="panel-heading"><div><h2>Transaksi terbaru</h2><p>Enam transaksi terakhir dari toko ini.</p></div><a class="text-link" href="{{ route('modules.show','transactions') }}">Lihat semua <i class="bi bi-arrow-right"></i></a></div><div class="table-scroll"><table><thead><tr><th>ID TRANSAKSI</th><th>PELANGGAN</th><th>WAKTU</th><th>METODE</th><th>TOTAL</th><th>STATUS</th></tr></thead><tbody>@forelse($recentSales as $sale)<tr><td><span class="transaction-id">{{ $sale->invoice_number }}</span></td><td><span class="customer-cell">{{ $sale->customer_name ?: 'Pelanggan umum' }}</span></td><td>{{ \Illuminate\Support\Carbon::parse($sale->sold_at)->format('d/m/Y H:i') }}</td><td><span class="method-pill">{{ strtoupper($sale->payment_method) }}</span></td><td class="amount">Rp {{ number_format($sale->total,0,',','.') }}</td><td><span class="status success">Selesai</span></td></tr>@empty<tr><td colspan="6" class="text-center py-4 text-secondary">Belum ada transaksi. Mulai catat penjualan melalui POS.</td></tr>@endforelse</tbody></table></div></section>
<footer class="footer"><span>© {{ date('Y') }} Kasierin. Dibuat untuk usaha yang terus tumbuh.</span><span>v1.0.0 stable</span></footer>
</div></main></div>
</body></html>
