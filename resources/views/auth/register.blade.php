<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}"><meta name="theme-color" content="#10294b">
<title>Daftar Toko · Kasierin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
*{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;padding:24px;background:#f3f6fa;color:#19283d;font:14px system-ui,sans-serif}.card{width:min(540px,100%);padding:34px;border:1px solid #e5eaf1;border-radius:18px;box-shadow:0 20px 65px #1a35501a;background:#fff}.brand{font-size:27px;font-weight:850;letter-spacing:-1.5px;color:#10294b}.brand span{color:#4778e8}.muted{color:#8390a2}.form-label{font-size:12px;font-weight:700;color:#344258}.form-control{min-height:46px;border-color:#dfe5ed;border-radius:9px}.btn-primary{min-height:47px;background:#326bd1;border-color:#326bd1;border-radius:9px;font-weight:700}.btn-primary:hover{background:#285bb8;border-color:#285bb8}.error-box{padding:11px 13px;border:1px solid #f5d4d2;border-radius:8px;background:#fff6f5;color:#b54740;font-size:12px}@media(max-width:480px){body{padding:12px}.card{padding:24px 20px}}
</style>
</head>
<body>
<section class="card">
<a class="brand text-decoration-none" href="{{ route('login') }}">kasierin<span>.</span></a>
<div class="small fw-bold text-primary mt-4" style="letter-spacing:1.4px">MULAI KELOLA TOKO</div>
<h1 class="h3 fw-bold mt-2 mb-2">Buat akun Owner</h1>
<p class="muted mb-4">Daftarkan toko dan buat akun pemilik untuk mulai menggunakan Kasierin.</p>
@if($errors->any())<div class="error-box mb-3" role="alert">{{ $errors->first() }}</div>@endif
@if((config('google.client_id') && config('google.client_secret')))<a href="{{ route('google.redirect') }}" class="btn btn-outline-secondary w-100 mb-3 py-2 fw-semibold"><strong class="me-2" style="color:#4285f4">G</strong> Daftar dengan Google</a><div class="text-center small text-secondary mb-3">atau isi formulir di bawah</div>@endif
<form method="POST" action="{{ route('register.store') }}">
@csrf
<div class="mb-3"><label class="form-label" for="store_name">Nama toko</label><input class="form-control" id="store_name" name="store_name" value="{{ old('store_name') }}" maxlength="150" required autofocus placeholder="Contoh: Toko Berkah"></div>
<div class="mb-3"><label class="form-label" for="name">Nama pemilik</label><input class="form-control" id="name" name="name" value="{{ old('name') }}" maxlength="150" required placeholder="Nama lengkap"></div>
<div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" maxlength="255" autocomplete="email" required placeholder="nama@email.com"></div>
<div class="mb-3"><label class="form-label" for="phone">Nomor WhatsApp (opsional)</label><input class="form-control" id="phone" name="phone" value="{{ old('phone') }}" maxlength="30" placeholder="08xxxxxxxxxx"></div>
<div class="mb-3"><label class="form-label" for="password">Password</label><input class="form-control" id="password" type="password" name="password" minlength="8" autocomplete="new-password" required placeholder="Minimal 8 karakter, huruf dan angka"></div>
<div class="mb-4"><label class="form-label" for="password_confirmation">Ulangi password</label><input class="form-control" id="password_confirmation" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" required></div>
<button class="btn btn-primary w-100" type="submit">Buat toko dan akun Owner <i class="bi bi-arrow-right"></i></button>
</form>
<p class="text-center muted small mt-4 mb-0">Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Masuk</a></p>
</section>
</body>
</html>
