<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#10294b">
    <title>Masuk ke Kasierin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root{font-family:'DM Sans',sans-serif;color:#17263b;background:#f2f5f9;font-synthesis:none;text-rendering:optimizeLegibility}
        *{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;padding:34px;background:radial-gradient(ellipse at 10% 10%,#e7eef9 0,transparent 35%),#f3f6fa}
        .auth-shell{width:min(1120px,100%);min-height:690px;display:grid;grid-template-columns:1.03fr .97fr;background:#fff;border:1px solid #e7ebf1;border-radius:22px;overflow:hidden;box-shadow:0 30px 90px rgba(24,42,70,.10)}
        .brand-side{position:relative;overflow:hidden;display:flex;flex-direction:column;justify-content:space-between;padding:54px 56px;color:#fff;background:#10294b}
        .brand-side:before{content:"";position:absolute;inset:0;background:linear-gradient(135deg,rgba(46,94,158,.38),transparent 54%),radial-gradient(circle at 82% 22%,rgba(79,133,205,.32),transparent 31%)}
        .brand-side:after{content:"";position:absolute;inset:0;opacity:.10;background-image:linear-gradient(rgba(255,255,255,.28) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.28) 1px,transparent 1px);background-size:48px 48px;mask-image:linear-gradient(135deg,#000,transparent 75%)}
        .brand-head,.brand-message,.brand-footer{position:relative;z-index:1}
        .wordmark{display:inline-flex;align-items:baseline;color:#fff;text-decoration:none;font:800 29px 'Plus Jakarta Sans',sans-serif;letter-spacing:-1.5px}.wordmark span{color:#91b9f4}.wordmark small{display:block;margin-top:4px;font:700 9px 'DM Sans',sans-serif;letter-spacing:2.4px;color:#a9bdd8}
        .brand-message{max-width:440px;margin-top:35px}.brand-kicker{display:flex;align-items:center;gap:9px;color:#b7c9e1;font-size:10px;letter-spacing:1.7px;font-weight:700}.brand-kicker:before{content:"";width:22px;height:1px;background:#83a9df}
        .brand-message h1{margin:23px 0 15px;font:800 clamp(34px,4vw,47px)/1.14 'Plus Jakarta Sans',sans-serif;letter-spacing:-2px}.brand-message p{max-width:365px;margin:0;color:#bdcce0;font-size:14px;line-height:1.85}
        .feature-row{display:flex;gap:9px;flex-wrap:wrap;margin-top:34px}.feature-chip{display:inline-flex;align-items:center;gap:7px;padding:9px 11px;border:1px solid rgba(204,222,246,.18);border-radius:8px;color:#d3e0f1;font-size:10px;background:rgba(255,255,255,.045)}.feature-chip i{color:#8fb8f2}
        .brand-footer{display:flex;align-items:center;justify-content:space-between;gap:12px;color:#8fa6c5;font-size:10px}.brand-footer .status{display:flex;align-items:center;gap:7px}.brand-footer .status:before{content:"";width:6px;height:6px;border-radius:50%;background:#69c49a;box-shadow:0 0 0 4px rgba(105,196,154,.12)}
        .form-side{display:flex;align-items:center;justify-content:center;padding:60px 64px}.form-inner{width:min(100%,390px)}.form-brand{display:none}.eyebrow{color:#4778d5;font-size:10px;font-weight:800;letter-spacing:1.8px}.form-inner h2{margin:11px 0 7px;font:800 29px 'Plus Jakarta Sans',sans-serif;letter-spacing:-1.1px;color:#19283d}.intro{margin:0 0 34px;color:#8995a6;font-size:13px;line-height:1.7}
        .field{margin-top:20px}.field label{display:block;margin:0 0 8px;color:#344258;font-size:11px;font-weight:700}.input-wrap{position:relative}.input-wrap input{width:100%;height:50px;padding:0 15px;border:1px solid #dfe5ed;border-radius:9px;background:#fff;color:#25344a;font:13px 'DM Sans',sans-serif;outline:none;transition:border-color .18s,box-shadow .18s}.input-wrap input::placeholder{color:#a8b1bf}.input-wrap input:focus{border-color:#5d8ee5;box-shadow:0 0 0 3px rgba(71,120,232,.12)}.input-wrap.password input{padding-right:49px}.toggle-password{position:absolute;right:7px;top:7px;width:36px;height:36px;border:0;border-radius:7px;background:transparent;color:#8290a3;cursor:pointer}.toggle-password:hover{background:#f1f5fb;color:#376fda}
        .remember-row{display:flex;align-items:center;gap:8px;margin-top:17px;color:#8490a1;font-size:11px}.remember-row input{width:15px;height:15px;margin:0;accent-color:#376fda}.submit-button{width:100%;height:50px;margin-top:25px;border:0;border-radius:9px;background:#326bd1;color:#fff;font:700 12px 'DM Sans',sans-serif;cursor:pointer;transition:background .18s,transform .18s;display:flex;align-items:center;justify-content:center;gap:10px}.submit-button:hover{background:#285bb8;transform:translateY(-1px)}.submit-button:focus-visible,.toggle-password:focus-visible{outline:3px solid #9bbaf0;outline-offset:2px}
        .secure-note{display:flex;align-items:flex-start;gap:9px;margin-top:24px;padding-top:18px;border-top:1px solid #edf0f4;color:#96a1af;font-size:10px;line-height:1.6}.secure-note i{color:#5b88d8;font-size:14px}.error-box{padding:11px 13px;border:1px solid #f5d4d2;border-radius:8px;background:#fff6f5;color:#b54740;font-size:11px;line-height:1.5}
        @media(max-width:780px){body{padding:16px}.auth-shell{grid-template-columns:1fr;min-height:0;max-width:510px;border-radius:17px}.brand-side{padding:27px 29px 25px;min-height:215px}.wordmark{font-size:25px}.brand-message{margin-top:28px}.brand-message h1{font-size:27px;letter-spacing:-1px;margin:12px 0 7px}.brand-message p{font-size:11px;line-height:1.6}.brand-kicker{font-size:8px}.feature-row{display:none}.brand-footer{margin-top:22px;font-size:9px}.form-side{padding:35px 29px 39px}.form-inner h2{font-size:25px}.intro{margin-bottom:24px}}
        @media(max-width:390px){body{padding:9px}.brand-side{padding:23px}.form-side{padding:30px 22px}.brand-message h1{font-size:24px}}
        @media(prefers-reduced-motion:reduce){*,*:before,*:after{transition:none!important}}
    </style>
</head>
<body>
<div class="auth-shell">
    <section class="brand-side">
        <div class="brand-head"><a class="wordmark" href="{{ route('login') }}">kasierin<span>.</span></a><small>STORE MANAGEMENT</small></div>
        <div class="brand-message">
            <div class="brand-kicker">SISTEM OPERASIONAL TOKO</div>
            <h1>Bisnis tertata.<br>Keputusan lebih jelas.</h1>
            <p>Kelola transaksi harian, pantau persediaan, dan lihat perkembangan toko melalui satu sistem yang praktis.</p>
            <div class="feature-row"><span class="feature-chip"><i class="bi bi-receipt"></i> Penjualan</span><span class="feature-chip"><i class="bi bi-box-seam"></i> Persediaan</span><span class="feature-chip"><i class="bi bi-graph-up"></i> Laporan</span></div>
        </div>
        <div class="brand-footer"><span>© {{ date('Y') }} Kasierin</span><span class="status">Workspace UMKM</span></div>
    </section>
    <section class="form-side">
        <div class="form-inner">
            <div class="eyebrow">SELAMAT DATANG KEMBALI</div>
            <h2>Masuk ke akunmu</h2>
            <p class="intro">Masuk untuk melanjutkan pengelolaan toko.</p>
            @if($errors->any())<div class="error-box mb-3" role="alert"><i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}</div>@endif
            @if((config('google.client_id') && config('google.client_secret')))
            <a class="submit-button text-decoration-none" style="margin-top:0;background:#fff;color:#26354b;border:1px solid #dfe5ed" href="{{ route('google.redirect') }}"><strong style="font-size:17px;color:#4285f4">G</strong> Lanjutkan dengan Google</a>
            <div class="d-flex align-items-center gap-3 my-3" style="color:#a0aaba;font-size:10px"><span class="flex-grow-1 border-top"></span> ATAU MASUK DENGAN EMAIL <span class="flex-grow-1 border-top"></span></div>
            @endif
            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="field"><label for="email">Email</label><div class="input-wrap"><input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@toko.com" autocomplete="username" required autofocus></div></div>
                <div class="field"><label for="password">Password</label><div class="input-wrap password"><input id="password" type="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required><button class="toggle-password" type="button" id="togglePassword" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button></div></div>
                <label class="remember-row"><input type="checkbox" name="remember" id="remember"><span>Ingat saya di perangkat ini</span></label>
                <button class="submit-button" type="submit">Masuk ke Kasierin <i class="bi bi-arrow-right"></i></button>
                @if(config('kasierin.registration_enabled'))<div class="text-center mt-3 small" style="color:#8995a6">Belum punya akun toko? <a href="{{ route('register') }}" class="fw-bold text-decoration-none">Daftar sebagai Owner</a></div>@endif
                <div class="secure-note"><i class="bi bi-shield-check"></i><span>Akses akun dilindungi autentikasi. Data operasional tersimpan pada database aplikasi.</span></div>
            </form>
        </div>
    </section>
</div>
<script>
document.getElementById('togglePassword')?.addEventListener('click',function(){const field=document.getElementById('password');const show=field.type==='password';field.type=show?'text':'password';this.innerHTML=show?'<i class="bi bi-eye-slash"></i>':'<i class="bi bi-eye"></i>';this.setAttribute('aria-label',show?'Sembunyikan password':'Tampilkan password');});
</script>
</body>
</html>
