<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101d32"><title>Founder Control Center · Kasierin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root{--bg:#f4f6fa;--panel:#fff;--ink:#18263b;--muted:#77859a;--line:#e8edf4;--navy:#101d32;--blue:#4778e8;--green:#16876b}
        *{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--ink);font:14px Inter,system-ui,-apple-system,"Segoe UI",sans-serif}
        .top{background:var(--navy);color:#fff;padding:17px max(22px,calc((100% - 1280px)/2));display:flex;align-items:center;justify-content:space-between;gap:16px}.brand{font-size:21px;font-weight:850;letter-spacing:-.9px}.brand span{color:#8fb3ff}.platform-pill{font-size:10px;letter-spacing:1.2px;font-weight:800;color:#cbd9f1;background:#ffffff12;border:1px solid #ffffff20;border-radius:99px;padding:7px 11px}
        .wrap{max-width:1280px;margin:30px auto;padding:0 22px}.intro{display:flex;justify-content:space-between;align-items:end;gap:20px;margin-bottom:23px}.eyebrow{font-size:10px;font-weight:850;letter-spacing:1.6px;color:var(--blue)}h1{font-size:clamp(25px,4vw,34px);font-weight:850;letter-spacing:-1.2px;margin:7px 0}.intro p{margin:0;color:var(--muted)}.refresh{font-size:12px;color:var(--muted);white-space:nowrap}
        .section-label{font-size:11px;letter-spacing:1.2px;font-weight:850;color:#75839a;margin:27px 0 12px}.grid{display:grid;gap:14px}.stats{grid-template-columns:repeat(4,minmax(0,1fr))}.stat,.panel{background:var(--panel);border:1px solid var(--line);border-radius:15px;box-shadow:0 7px 24px #20365308}.stat{padding:18px}.stat-top{display:flex;justify-content:space-between;align-items:center;color:var(--muted);font-size:12px;font-weight:650}.icon{width:36px;height:36px;border-radius:11px;display:grid;place-items:center;background:#edf3ff;color:var(--blue);font-size:16px}.num{font-size:29px;font-weight:850;letter-spacing:-1px;margin:13px 0 3px;line-height:1.15}.hint{font-size:11px;color:var(--muted)}.green{color:var(--green)}.blue{color:var(--blue)}
        .split{grid-template-columns:1.25fr 1fr}.panel{padding:20px}.panel-head{display:flex;justify-content:space-between;align-items:start;gap:12px;margin-bottom:18px}.panel h2{font-size:15px;font-weight:800;margin:0}.panel-sub{font-size:11px;color:var(--muted);margin-top:5px}.chart{height:145px;display:flex;align-items:end;gap:12px;padding:5px 2px 0}.bar-col{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:end;height:100%;gap:7px;min-width:0}.bar{width:min(34px,75%);min-height:3px;border-radius:7px 7px 2px 2px;background:linear-gradient(180deg,#6f98f2,#4778e8)}.bar.sales{background:linear-gradient(180deg,#42b99b,#16876b)}.bar-value{font-size:9px;color:var(--muted);white-space:nowrap}.bar-label{font-size:10px;color:var(--muted)}
        .mini-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}.mini{padding:13px;border:1px solid var(--line);border-radius:12px}.mini span{display:block;color:var(--muted);font-size:11px}.mini strong{display:block;font-size:21px;margin-top:5px}.status-track{height:7px;background:#edf1f6;border-radius:99px;overflow:hidden;margin-top:13px}.status-track span{display:block;height:100%;background:var(--green);border-radius:99px}
        .table-panel{padding:0;overflow:hidden}.table-head{padding:18px 20px;border-bottom:1px solid var(--line);display:flex;justify-content:space-between;align-items:center;gap:12px}.table-head h2{font-size:15px;font-weight:800;margin:0}.table-head p{font-size:11px;color:var(--muted);margin:5px 0 0}.table{margin:0}.table thead th{font-size:9px;letter-spacing:.8px;color:#8995a7;background:#fafbfd;padding:12px 18px;white-space:nowrap;border-bottom:1px solid var(--line)}.table tbody td{padding:13px 18px;border-color:#eff2f6;vertical-align:middle;font-size:12px}.store-name{font-weight:750}.subtext{font-size:10px;color:var(--muted);margin-top:3px}.avatar{width:32px;height:32px;border-radius:10px;background:#edf3ff;color:#386bd0;display:grid;place-items:center;font-weight:800}.money{font-weight:750;white-space:nowrap}.muted{color:var(--muted)}.badge-soft{background:#edf7f3;color:#16876b;border-radius:99px;padding:5px 8px;font-size:10px;font-weight:750}.empty{padding:30px;text-align:center;color:var(--muted)}.pagination{padding:14px 18px;border-top:1px solid var(--line);margin:0}
        .footer{font-size:11px;color:var(--muted);margin:17px 0 30px}.footer i{color:var(--green)}
        @media(max-width:900px){.stats{grid-template-columns:repeat(2,minmax(0,1fr))}.split{grid-template-columns:1fr}}@media(max-width:560px){.top{padding:15px 16px}.wrap{padding:0 14px;margin:23px auto}.intro{align-items:start;flex-direction:column}.refresh{white-space:normal}.stats{gap:9px}.stat{padding:14px}.num{font-size:25px}.stat-top{font-size:11px}.icon{width:31px;height:31px}.panel{padding:15px}.table-head{padding:15px}.table thead th,.table tbody td{padding:11px 12px}.hide-mobile{display:none}.bar-value{font-size:8px}}
    </style>
</head>
<body>
<header class="top"><div class="brand">kasierin<span>.</span></div><div class="d-flex align-items-center gap-3"><span class="platform-pill"><i class="bi bi-shield-lock me-1"></i> FOUNDER</span><form method="POST" action="{{ route('platform.logout') }}">@csrf<button class="btn btn-sm btn-outline-light" type="submit"><i class="bi bi-box-arrow-right me-1"></i>Keluar</button></form></div></header>
<main class="wrap">
    <section class="intro"><div><div class="eyebrow">PLATFORM CONTROL CENTER</div><h1>Ringkasan Kasierin</h1><p>Pantau pertumbuhan, aktivitas transaksi, dan kondisi seluruh toko.</p></div><div class="refresh"><i class="bi bi-arrow-clockwise me-1"></i> Data langsung dari database · {{ now()->translatedFormat('d F Y, H:i') }}</div></section>

    <div class="section-label">PERTUMBUHAN PLATFORM</div>
    <section class="grid stats">
        <article class="stat"><div class="stat-top">Total toko terdaftar <span class="icon"><i class="bi bi-shop"></i></span></div><div class="num">{{ number_format($totalStores) }}</div><div class="hint">Seluruh toko hasil registrasi</div></article>
        <article class="stat"><div class="stat-top">Pendaftaran hari ini <span class="icon"><i class="bi bi-calendar2-check"></i></span></div><div class="num">{{ number_format($storesToday) }}</div><div class="hint">Toko baru sejak pukul 00.00</div></article>
        <article class="stat"><div class="stat-top">Pendaftaran bulan ini <span class="icon"><i class="bi bi-graph-up-arrow"></i></span></div><div class="num">{{ number_format($storesThisMonth) }}</div><div class="hint">{{ now()->translatedFormat('F Y') }}</div></article>
        <article class="stat"><div class="stat-top">Akun terdaftar <span class="icon"><i class="bi bi-people"></i></span></div><div class="num">{{ number_format($totalUsers) }}</div><div class="hint">{{ number_format($activeUsers) }} akun aktif</div></article>
    </section>

    <div class="section-label">AKTIVITAS BISNIS</div>
    <section class="grid stats">
        <article class="stat"><div class="stat-top">Total transaksi berhasil <span class="icon"><i class="bi bi-receipt"></i></span></div><div class="num">{{ number_format($totalTransactions) }}</div><div class="hint">{{ number_format($salesToday) }} transaksi hari ini</div></article>
        <article class="stat"><div class="stat-top">Omzet hari ini <span class="icon"><i class="bi bi-wallet2"></i></span></div><div class="num" style="font-size:23px">Rp{{ number_format($revenueToday,0,',','.') }}</div><div class="hint">Transaksi selesai, tidak termasuk refund</div></article>
        <article class="stat"><div class="stat-top">Omzet bulan ini <span class="icon"><i class="bi bi-cash-stack"></i></span></div><div class="num" style="font-size:23px">Rp{{ number_format($revenueThisMonth,0,',','.') }}</div><div class="hint">{{ number_format($salesThisMonth) }} transaksi bulan ini</div></article>
        <article class="stat"><div class="stat-top">Omzet sepanjang waktu <span class="icon"><i class="bi bi-bar-chart-line"></i></span></div><div class="num" style="font-size:23px">Rp{{ number_format($revenueAllTime,0,',','.') }}</div><div class="hint">Akumulasi seluruh toko</div></article>
    </section>

    <div class="section-label">ANALISIS & KESEHATAN TOKO</div>
    <section class="grid split">
        <article class="panel"><div class="panel-head"><div><h2>Pendaftaran toko</h2><div class="panel-sub">Perkembangan enam bulan terakhir</div></div><span class="badge-soft">Registrasi</span></div>
            <div class="chart">@foreach($monthlyRegistrations as $month)<div class="bar-col"><span class="bar-value">{{ $month['count'] }}</span><div class="bar" style="height:{{ max(4,($month['count']/$maxRegistrations)*100) }}%"></div><span class="bar-label">{{ $month['label'] }}</span></div>@endforeach</div>
        </article>
        <article class="panel"><div class="panel-head"><div><h2>Status & inventaris</h2><div class="panel-sub">Ringkasan data tenant saat ini</div></div><i class="bi bi-activity blue fs-5"></i></div>
            <div class="mini-grid"><div class="mini"><span>Toko aktif</span><strong class="green">{{ number_format($activeStores) }}</strong></div><div class="mini"><span>Toko nonaktif</span><strong>{{ number_format($inactiveStores) }}</strong></div><div class="mini"><span>Produk terdaftar</span><strong>{{ number_format($totalProducts) }}</strong></div><div class="mini"><span>Stok perlu dicek</span><strong>{{ number_format($lowStockProducts) }}</strong></div></div>
            <div class="d-flex justify-content-between mt-3 small"><span class="muted">Proporsi toko aktif</span><strong>{{ $totalStores ? number_format(($activeStores/$totalStores)*100,1) : '0.0' }}%</strong></div><div class="status-track"><span style="width:{{ $totalStores ? ($activeStores/$totalStores)*100 : 0 }}%"></span></div>
            <div class="d-flex justify-content-between mt-3 small"><span class="muted">Pemilik toko</span><strong>{{ number_format($ownerCount) }}</strong></div><div class="d-flex justify-content-between mt-2 small"><span class="muted">Admin & kasir</span><strong>{{ number_format($staffCount) }}</strong></div>
        </article>
    </section>
    <section class="grid split mt-3">
        <article class="panel"><div class="panel-head"><div><h2>Tren omzet</h2><div class="panel-sub">Omzet bulanan enam bulan terakhir</div></div><span class="badge-soft">IDR</span></div>
            <div class="chart">@foreach($monthlySales as $month)<div class="bar-col"><span class="bar-value">{{ $month['total'] >= 1000000 ? number_format($month['total']/1000000,1).' jt' : number_format($month['total']/1000,0).' rb' }}</span><div class="bar sales" style="height:{{ max(4,($month['total']/$maxMonthlySales)*100) }}%"></div><span class="bar-label">{{ $month['label'] }}</span></div>@endforeach</div>
        </article>
        <article class="panel"><div class="panel-head"><div><h2>Ringkasan akun</h2><div class="panel-sub">Akun pengguna yang terhubung ke toko</div></div><i class="bi bi-person-check blue fs-5"></i></div>
            <div class="mini-grid"><div class="mini"><span>Total akun</span><strong>{{ number_format($totalUsers) }}</strong></div><div class="mini"><span>Akun aktif</span><strong class="green">{{ number_format($activeUsers) }}</strong></div><div class="mini"><span>Owner</span><strong>{{ number_format($ownerCount) }}</strong></div><div class="mini"><span>Admin & kasir</span><strong>{{ number_format($staffCount) }}</strong></div></div>
        </article>
    </section>

    <div class="section-label">DATA OPERASIONAL</div>
    <section class="panel table-panel mb-3"><div class="table-head"><div><h2>Pendaftaran toko terbaru</h2><p>Daftar tenant dan pemilik yang berhasil membuat akun.</p></div><span class="badge text-bg-light border">{{ $stores->total() }} toko</span></div>
        <div class="table-responsive"><table class="table align-middle"><thead><tr><th>TOKO</th><th>PEMILIK</th><th class="hide-mobile">EMAIL</th><th>STATUS</th><th>TERDAFTAR</th></tr></thead><tbody>
        @forelse($stores as $store)@php($owner=$store->users->first())<tr><td><div class="d-flex align-items-center gap-2"><span class="avatar">{{ mb_strtoupper(mb_substr($store->name,0,1)) }}</span><span class="store-name">{{ $store->name }}</span></div></td><td>{{ $owner?->name ?? '—' }}</td><td class="muted hide-mobile">{{ $owner?->email ?? '—' }}</td><td>@if($store->is_active)<span class="badge-soft">Aktif</span>@else<span class="badge text-bg-secondary">Nonaktif</span>@endif</td><td class="muted text-nowrap">{{ $store->created_at?->format('d M Y, H:i') ?? '—' }}</td></tr>
        @empty<tr><td colspan="5"><div class="empty">Belum ada toko yang mendaftar.</div></td></tr>@endforelse
        </tbody></table></div>@if($stores->hasPages())<div class="pagination">{{ $stores->links() }}</div>@endif
    </section>
    <section class="panel table-panel"><div class="table-head"><div><h2>Transaksi terbaru</h2><p>Transaksi selesai dari seluruh toko, tidak termasuk transaksi refund.</p></div><span class="badge text-bg-light border">8 terbaru</span></div>
        <div class="table-responsive"><table class="table align-middle"><thead><tr><th>INVOICE</th><th>TOKO</th><th class="hide-mobile">KASIR</th><th>METODE</th><th>TOTAL</th><th>WAKTU</th></tr></thead><tbody>
        @forelse($recentSales as $sale)<tr><td class="store-name">{{ $sale->invoice_number }}</td><td>{{ $sale->store_name }}</td><td class="muted hide-mobile">{{ $sale->cashier_name ?? '—' }}</td><td>{{ strtoupper($sale->payment_method) }}</td><td class="money">Rp{{ number_format($sale->total,0,',','.') }}</td><td class="muted text-nowrap">{{ \Illuminate\Support\Carbon::parse($sale->sold_at)->format('d M, H:i') }}</td></tr>
        @empty<tr><td colspan="6"><div class="empty">Belum ada transaksi selesai yang tercatat.</div></td></tr>@endforelse
        </tbody></table></div>
    </section>
    <p class="footer"><i class="bi bi-shield-lock me-1"></i> Area privat Founder. Statistik lintas toko hanya tersedia melalui sesi Founder yang diautentikasi. Angka transaksi menghitung status selesai dan mengecualikan transaksi yang telah direfund.</p>
</main>
</body></html>
