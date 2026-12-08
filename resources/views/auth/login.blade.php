<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}"><meta name="theme-color" content="#10294b"><meta name="robots" content="noindex, nofollow">
<title>Masuk · Kasierin</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
:root{font-family:'DM Sans',sans-serif;color:#182338;background:#f3f6fb;font-synthesis:none;text-rendering:optimizeLegibility}
*{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;padding:28px;background:radial-gradient(circle at 12% 12%,#e2ebfb 0,transparent 30%),radial-gradient(circle at 90% 90%,#e9effa 0,transparent 28%),#f4f7fb}
.auth-shell{width:min(1000px,100%);min-height:620px;display:grid;grid-template-columns:1.02fr .98fr;background:#fff;border:1px solid #e4eaf3;border-radius:24px;overflow:hidden;box-shadow:0 28px 90px rgba(20,43,78,.12)}
.brand-side{position:relative;overflow:hidden;display:flex;flex-direction:column;justify-content:space-between;padding:52px 54px;color:#fff;background:linear-gradient(145deg,#10294b 0%,#173d70 58%,#24559a 100%)}
.brand-side:before{content:"";position:absolute;width:480px;height:480px;border:1px solid #ffffff17;border-radius:50%;right:-220px;top:-170px;box-shadow:0 0 0 45px #ffffff08,0 0 0 95px #ffffff05}
.brand-side:after{content:"";position:absolute;inset:0;opacity:.09;background-image:linear-gradient(#fff 1px,transparent 1px),linear-gradient(90deg,#fff 1px,transparent 1px);background-size:46px 46px;mask-image:linear-gradient(135deg,#000,transparent 75%)}
.brand-head,.brand-message,.brand-footer{position:relative;z-index:1}
.wordmark{display:inline-block;color:#fff;text-decoration:none;font:800 30px 'Plus Jakarta Sans',sans-serif;letter-spacing:-1.7px}.wordmark span{color:#91b9f4}.brand-caption{display:block;margin-top:5px;color:#a9bfdc;font-size:9px;font-weight:700;letter-spacing:2.5px}
.brand-message{max-width:430px;margin:48px 0}.kicker{display:flex;align-items:center;gap:9px;color:#b8cce8;font-size:10px;font-weight:700;letter-spacing:1.8px}.kicker:before{content:"";width:24px;height:2px;border-radius:3px;background:#7eaaed}
.brand-message h1{margin:22px 0 15px;font:800 clamp(34px,4vw,48px)/1.13 'Plus Jakarta Sans',sans-serif;letter-spacing:-2px}.brand-message p{max-width:365px;margin:0;color:#c3d2e6;font-size:14px;line-height:1.85}
.feature-list{display:grid;gap:12px;margin-top:34px}.feature{display:flex;align-items:center;gap:12px;color:#e0eafa;font-size:12px}.feature-icon{width:34px;height:34px;display:grid;place-items:center;border:1px solid #ffffff20;border-radius:10px;background:#ffffff0c;color:#9fc2fa;font-size:15px}
.brand-footer{display:flex;justify-content:space-between;gap:10px;color:#9db2cf;font-size:10px}.online{display:flex;align-items:center;gap:7px}.online:before{content:"";width:7px;height:7px;border-radius:50%;background:#63d6a1;box-shadow:0 0 0 4px #63d6a122}
.form-side{display:flex;align-items:center;justify-content:center;padding:56px 64px}.form-inner{width:min(100%,390px)}.eyebrow{color:#4778d5;font-size:10px;font-weight:800;letter-spacing:1.8px}.form-inner h2{margin:10px 0 7px;color:#1a2a40;font:800 30px 'Plus Jakarta Sans',sans-serif;letter-spacing:-1.2px}.intro{margin:0 0 27px;color:#8794a7;font-size:13px;line-height:1.7}
.error-box{padding:11px 13px;border:1px solid #f2d2d0;border-radius:9px;background:#fff6f5;color:#b54740;font-size:11px;line-height:1.5}
.field{margin-top:17px}.field label{display:block;margin:0 0 8px;color:#344258;font-size:11px;font-weight:700}.input-wrap{position:relative}.input-wrap input{width:100%;height:49px;padding:0 14px;border:1px solid #dfe6ef;border-radius:9px;background:#fff;color:#25344a;font:13px 'DM Sans',sans-serif;outline:none;transition:border-color .18s,box-shadow .18s}.input-wrap input::placeholder{color:#a8b2c0}.input-wrap input:focus{border-color:#6d96e4;box-shadow:0 0 0 3px #4778e81c}.input-wrap.password input{padding-right:48px}.toggle-password{position:absolute;right:7px;top:6px;width:36px;height:36px;border:0;border-radius:7px;background:transparent;color:#8290a3;cursor:pointer}
.remember-row{display:flex;align-items:center;gap:8px;margin-top:15px;color:#8490a1;font-size:11px}.remember-row input{width:15px;height:15px;margin:0;accent-color:#356ed8}
.submit-button{width:100%;height:49px;margin-top:22px;border:0;border-radius:9px;background:linear-gradient(110deg,#356ed8,#477fe7);color:#fff;font:700 12px 'DM Sans',sans-serif;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:10px;box-shadow:0 7px 17px #356ed829;transition:.18s}.submit-button:hover{background:#285bb8;transform:translateY(-1px)}
.register-link{margin-top:22px;text-align:center;color:#8794a7;font-size:11px}.register-link a{color:#356ed8;font-weight:700;text-decoration:none}.secure-note{display:flex;align-items:flex-start;gap:8px;margin-top:23px;padding-top:17px;border-top:1px solid #edf0f4;color:#9aa5b3;font-size:10px;line-height:1.6}.secure-note i{color:#5b88d8;font-size:14px}
@media(max-width:800px){body{padding:14px}.auth-shell{grid-template-columns:1fr;max-width:510px;min-height:0;border-radius:18px}.brand-side{padding:25px 28px 21px}.wordmark{font-size:25px}.brand-message{margin:26px 0 22px}.brand-message h1{font-size:27px;letter-spacing:-1px;margin:12px 0 7px}.brand-message p{font-size:11px;line-height:1.6}.feature-list{display:none}.brand-footer{font-size:9px}.form-side{padding:34px 28px 37px}.form-inner h2{font-size:26px}.intro{margin-bottom:22px}}
@media(max-width:390px){body{padding:8px}.brand-side{padding:22px}.form-side{padding:29px 21px}.brand-message h1{font-size:24px}}
@media(prefers-reduced-motion:reduce){*,*:before,*:after{transition:none!important}}

/* Mobile and desktop auth surfaces: one calm, consistent blue system */
body{background:linear-gradient(135deg,#eaf1fc 0%,#f3f6fb 48%,#e8effa 100%)}
.auth-shell{border-color:#dce6f3;box-shadow:0 28px 80px rgba(16,41,75,.14)}
.brand-side{background:linear-gradient(145deg,#10294b 0%,#173d70 58%,#24559a 100%)}
.form-side{background:#f8faff}
.form-inner h2{color:#172b46}
.input-wrap input{background:#fff;border-color:#d9e3f0}
.submit-button{background:linear-gradient(110deg,#356ed8,#477fe7)}
@media(max-width:800px){.form-side{background:#f4f7fc;border-top:1px solid #dce6f3}.auth-shell{background:#f4f7fc}.brand-side{border-bottom:4px solid #477fe7}}
</style>
</head>
<body>
<div class="auth-shell">
<section class="brand-side">
<div class="brand-head"><a class="wordmark" href="{{ route('login') }}">kasierin<span>.</span></a><span class="brand-caption">STORE MANAGEMENT</span></div>
<div class="brand-message">
<div class="kicker">OPERASIONAL TOKO DALAM SATU TEMPAT</div>
<h1>Kelola toko.<br>Lebih tenang.</h1>
<p>Mulai dari transaksi kasir hingga laporan dan persediaan, semua kebutuhan operasional tokomu tersusun dalam satu workspace.</p>
<div class="feature-list"><div class="feature"><span class="feature-icon"><i class="bi bi-calculator"></i></span> Kasir dan transaksi harian</div><div class="feature"><span class="feature-icon"><i class="bi bi-box-seam"></i></span> Produk dan kontrol persediaan</div><div class="feature"><span class="feature-icon"><i class="bi bi-graph-up-arrow"></i></span> Ringkasan dan laporan usaha</div></div>
</div>
<div class="brand-footer"><span>© {{ date('Y') }} Kasierin</span><span class="online">Workspace UMKM</span></div>
</section>
<section class="form-side"><div class="form-inner">
<div class="eyebrow">AKUN KASIERIN</div><h2>Selamat datang kembali</h2><p class="intro">Masuk untuk melanjutkan aktivitas dan mengelola tokomu.</p>
@if($errors->any())<div class="error-box mb-3" role="alert"><i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('login.store') }}">@csrf
<div class="field"><label for="email">Alamat email</label><div class="input-wrap"><input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@toko.com" autocomplete="username" required autofocus></div></div>
<div class="field"><label for="password">Password</label><div class="input-wrap password"><input id="password" type="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required><button class="toggle-password" type="button" id="togglePassword" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button></div></div>
<label class="remember-row"><input type="checkbox" name="remember" id="remember"><span>Ingat saya di perangkat ini</span></label>
<button class="submit-button" type="submit">Masuk ke Kasierin <i class="bi bi-arrow-right"></i></button>
</form>
@if(config('kasierin.registration_enabled'))<div class="register-link">Belum punya akun toko? <a href="{{ route('register') }}">Daftar sebagai Owner</a></div>@endif
<div class="secure-note"><i class="bi bi-shield-lock"></i><span>Akses akun dilindungi autentikasi. Jangan bagikan password kepada siapa pun.</span></div>
</div></section>
</div>
<script>document.getElementById('togglePassword')?.addEventListener('click',function(){const field=document.getElementById('password');const show=field.type==='password';field.type=show?'text':'password';this.innerHTML=show?'<i class="bi bi-eye-slash"></i>':'<i class="bi bi-eye"></i>';this.setAttribute('aria-label',show?'Sembunyikan password':'Tampilkan password');});</script>
</body></html>