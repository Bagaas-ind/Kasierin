<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#10294b">
    <title>Pertumbuhan Toko · Kasierin Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root{color-scheme:light;--ink:#17263d;--muted:#74839a;--line:#e8edf5;--blue:#4778e8;--bg:#f4f7fc}
        *{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--ink);font:14px Inter,system-ui,-apple-system,"Segoe UI",sans-serif}
        .top{background:linear-gradient(110deg,#10294b,#1b477b);color:#fff;padding:22px max(24px,calc((100% - 1160px)/2));display:flex;align-items:center;justify-content:space-between;gap:20px}
        .brand{font-size:20px;font-weight:800;letter-spacing:-.8px}.brand span{color:#91b7ff}.badge-platform{font-size:10px;letter-spacing:1.3px;font-weight:800;color:#c7d9f5;background:#ffffff14;border:1px solid #ffffff24;border-radius:99px;padding:7px 10px}
        .wrap{max-width:1160px;margin:34px auto;padding:0 24px}.eyebrow{color:#4778e8;font-size:10px;letter-spacing:1.5px;font-weight:800}.heading{display:flex;justify-content:space-between;align-items:end;gap:20px;margin-bottom:24px}.heading h1{font-size:clamp(25px,4vw,34px);font-weight:800;letter-spacing:-1.2px;margin:7px 0}.heading p{color:var(--muted);margin:0}
        .cards{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-bottom:24px}.card-stat,.table-card{background:#fff;border:1px solid var(--line);border-radius:16px;box-shadow:0 8px 28px rgba(24,47,83,.045)}
        .card-stat{padding:21px}.stat-head{display:flex;justify-content:space-between;align-items:center;color:var(--muted);font-weight:600}.stat-icon{width:38px;height:38px;border-radius:11px;display:grid;place-items:center;background:#edf3ff;color:var(--blue);font-size:17px}.stat-number{font-size:34px;line-height:1.2;font-weight:800;letter-spacing:-1.2px;margin:15px 0 4px}.stat-caption{font-size:12px;color:var(--muted)}
        .table-card{overflow:hidden}.table-title{padding:20px 22px;border-bottom:1px solid var(--line);display:flex;justify-content:space-between;align-items:center;gap:16px}.table-title h2{font-size:16px;font-weight:800;margin:0}.table-title p{font-size:12px;color:var(--muted);margin:5px 0 0}.table{margin:0}.table thead th{font-size:10px;letter-spacing:.8px;color:#8794a8;background:#f9fbfe;padding:13px 22px;border-bottom:1px solid var(--line);white-space:nowrap}.table tbody td{padding:15px 22px;vertical-align:middle;border-color:#eff2f7}.store-name{font-weight:700;color:var(--ink)}.owner-email{font-size:12px;color:var(--muted)}.date{white-space:nowrap;color:#52627a;font-size:12px}.store-avatar{width:34px;height:34px;border-radius:10px;background:#edf3ff;color:#386bd0;display:grid;place-items:center;font-weight:800}.empty{padding:48px 20px;text-align:center;color:var(--muted)}.empty i{font-size:28px;color:#9eb5dc}.pagination{padding:16px 20px;margin:0;border-top:1px solid var(--line)}
        @media(max-width:700px){.top{padding:18px 20px}.wrap{margin:25px auto;padding:0 16px}.heading{align-items:start;flex-direction:column}.cards{grid-template-columns:1fr;gap:11px}.card-stat{padding:17px}.stat-number{font-size:29px}.table-title{padding:17px}.table thead th,.table tbody td{padding:12px 14px}.hide-mobile{display:none}}
    </style>
</head>
<body>
<header class="top"><div class="brand">kasierin<span>.</span></div><div class="d-flex align-items-center gap-3"><span class="badge-platform"><i class="bi bi-shield-lock me-1"></i> FOUNDER</span><form method="POST" action="{{ route('platform.logout') }}">@csrf<button class="btn btn-sm btn-outline-light" type="submit"><i class="bi bi-box-arrow-right me-1"></i>Keluar</button></form></div></header>
<main class="wrap">
    <section class="heading">
        <div><div class="eyebrow">PLATFORM OVERVIEW</div><h1>Pertumbuhan Toko</h1><p>Pantau setiap toko yang berhasil mendaftar ke Kasierin.</p></div>
        <div class="text-secondary small"><i class="bi bi-arrow-repeat me-1"></i> Data diperbarui saat halaman dibuka</div>
    </section>
    <section class="cards" aria-label="Statistik pendaftaran toko">
        <article class="card-stat"><div class="stat-head"><span>Total toko terdaftar</span><span class="stat-icon"><i class="bi bi-shop"></i></span></div><div class="stat-number">{{ number_format($totalStores) }}</div><div class="stat-caption">Seluruh toko hasil registrasi akun</div></article>
        <article class="card-stat"><div class="stat-head"><span>Pendaftaran hari ini</span><span class="stat-icon"><i class="bi bi-calendar-check"></i></span></div><div class="stat-number">{{ number_format($storesToday) }}</div><div class="stat-caption">Toko baru sejak pukul 00.00</div></article>
        <article class="card-stat"><div class="stat-head"><span>Pendaftaran bulan ini</span><span class="stat-icon"><i class="bi bi-graph-up-arrow"></i></span></div><div class="stat-number">{{ number_format($storesThisMonth) }}</div><div class="stat-caption">{{ now()->translatedFormat('F Y') }}</div></article>
    </section>
    <section class="table-card">
        <div class="table-title"><div><h2>Daftar toko terdaftar</h2><p>Nama toko, pemilik, email, dan waktu pendaftaran.</p></div><span class="badge text-bg-light border">{{ $stores->total() }} toko</span></div>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>TOKO</th><th>PEMILIK</th><th>EMAIL PEMILIK</th><th>TERDAFTAR</th></tr></thead>
                <tbody>
                @forelse($stores as $store)
                    @php($owner = $store->users->first())
                    <tr>
                        <td><div class="d-flex align-items-center gap-3"><span class="store-avatar">{{ mb_strtoupper(mb_substr($store->name,0,1)) }}</span><span class="store-name">{{ $store->name }}</span></div></td>
                        <td>{{ $owner?->name ?? '—' }}</td>
                        <td class="owner-email">{{ $owner?->email ?? '—' }}</td>
                        <td class="date">{{ $store->created_at?->timezone(config('app.timezone'))->format('d M Y, H:i') ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4"><div class="empty"><i class="bi bi-shop-window d-block mb-2"></i><strong>Belum ada toko yang mendaftar</strong><div class="small mt-1">Toko baru akan muncul di sini setelah registrasi berhasil.</div></div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($stores->hasPages())<div class="pagination">{{ $stores->links() }}</div>@endif
    </section>
    <p class="small text-secondary mt-3"><i class="bi bi-lock me-1"></i> Halaman privat. Hanya sesi Founder yang berhasil diautentikasi melalui kredensial server yang dapat mengakses data ini.</p>
</main>
</body>
</html>
