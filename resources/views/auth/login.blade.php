<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk · Kasierin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        *{box-sizing:border-box}body{min-height:100vh;margin:0;background:radial-gradient(circle at 12% 12%,#dce8ff 0,transparent 28%),radial-gradient(circle at 90% 85%,#e4edff 0,transparent 28%),#f4f7fc;color:#17243a;font:14px system-ui,sans-serif;display:grid;place-items:center;padding:24px}
        .login-shell{width:min(1040px,100%);min-height:610px;background:#fff;border:1px solid #e8edf5;border-radius:24px;overflow:hidden;display:grid;grid-template-columns:1.02fr .98fr;box-shadow:0 28px 90px #253c641c}
        .brand-panel{background:radial-gradient(circle at 85% 15%,#5b8de8 0,transparent 28%),linear-gradient(145deg,#142d58,#2456a7 65%,#3269c3);position:relative;color:#fff;padding:56px 48px;display:flex;flex-direction:column;justify-content:space-between}
        .brand{font-size:30px;font-weight:850;letter-spacing:-1.5px}.brand span{color:#9fc0ff}.brand small{display:block;font-size:10px;letter-spacing:2.5px;font-weight:600;opacity:.7}
        .brand-copy{position:relative;z-index:1}.brand-copy h1{font-size:39px;line-height:1.2;font-weight:800;letter-spacing:-1px}.brand-copy p{color:#d5e3ff;line-height:1.8;max-width:330px}
        .brand-foot{font-size:12px;color:#c2d6fb}.form-panel{padding:64px 62px;display:flex;flex-direction:column;justify-content:center}
        .eyebrow{font-size:10px;letter-spacing:2px;color:#527fe0;font-weight:800}.form-panel h2{font-size:27px;font-weight:800;letter-spacing:-.7px;margin:10px 0 7px}.muted{color:#8995a8}
        .form-label{font-weight:650;margin:23px 0 8px}.form-control{height:51px;border-radius:10px;border-color:#dfe6f0;padding:12px 14px}.form-control:focus{border-color:#5485ed;box-shadow:0 0 0 3px #5485ed20}
        .btn-login{height:51px;border:0;border-radius:10px;background:#376fda;color:white;font-weight:750;margin-top:25px}.btn-login:hover{background:#285dc0;color:white}
        .error-box{background:#fff1f1;color:#b42318;border:1px solid #ffd7d7;padding:11px 13px;border-radius:9px}
        .password-wrap{position:relative}.password-wrap .form-control{padding-right:48px}.password-toggle{position:absolute;right:8px;top:7px;width:36px;height:36px;border:0;border-radius:8px;background:transparent;color:#8390a4}.password-toggle:hover{background:#f1f5fc;color:#376fda}.secure-note{display:flex;align-items:center;gap:8px;color:#8a96a8;font-size:11px;margin-top:22px}.secure-note i{color:#4a83df;font-size:14px}@media(max-width:700px){.login-shell{grid-template-columns:1fr;min-height:0}.brand-panel{padding:28px 28px 34px;min-height:205px}.brand-copy h1{font-size:24px;margin-top:26px}.brand-copy p,.brand-foot{display:none}.form-panel{padding:34px 28px 42px}}
    </style>
</head>
<body>
<div class="login-shell">
    <section class="brand-panel">
        <a class="brand text-white text-decoration-none" href="#">kasierin<span>.</span><small>STORE MANAGEMENT</small></a>
        <div class="brand-copy"><div class="eyebrow text-white-50 mb-3">KENDALI TOKO DALAM SATU TEMPAT</div><h1>Kelola toko,<br>lebih mudah.</h1><p>Catat penjualan, pantau stok, dan pahami perkembangan usaha dari satu dashboard.</p></div>
        <div class="brand-foot">© {{ date('Y') }} Kasierin · Dibuat untuk UMKM Indonesia</div>
    </section>
    <section class="form-panel">
        <div class="eyebrow">SELAMAT DATANG KEMBALI</div><h2>Masuk ke akunmu</h2><p class="muted mb-4">Gunakan akun toko untuk melanjutkan.</p>
        @if($errors->any())<div class="error-box mb-3"><i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <label class="form-label" for="email">Email</label><input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@toko.com" autocomplete="username" required autofocus>
            <label class="form-label" for="password">Password</label><div class="password-wrap"><input class="form-control" id="password" type="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required><button class="password-toggle" type="button" id="togglePassword" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button></div>
            <div class="d-flex align-items-center mt-3"><input class="form-check-input me-2" type="checkbox" name="remember" id="remember"><label class="muted" for="remember">Ingat saya</label></div>
            <button class="btn btn-login w-100" type="submit">Masuk ke Kasierin <i class="bi bi-arrow-right ms-1"></i></button><div class="secure-note"><i class="bi bi-shield-lock"></i> Login aman · Data toko tersimpan di database milikmu</div>
        </form>
    </section>
</div>
<script>
document.getElementById('togglePassword')?.addEventListener('click', function () {
 const input=document.getElementById('password'); const visible=input.type==='password';
 input.type=visible?'text':'password'; this.innerHTML=visible?'<i class="bi bi-eye-slash"></i>':'<i class="bi bi-eye"></i>';
 this.setAttribute('aria-label',visible?'Sembunyikan password':'Tampilkan password');
});
</script></body></html>
