<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}"><meta name="theme-color" content="#10294b">
<title>Daftar Toko · Kasierin</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
*{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;padding:25px;background:radial-gradient(circle at 10% 10%,#e2ebfb 0,transparent 30%),#f3f6fb;color:#19283d;font:14px 'DM Sans',sans-serif}
.register-shell{width:min(100%,570px);padding:36px 42px;background:#fff;border:1px solid #e4eaf3;border-radius:21px;box-shadow:0 25px 80px #142b4e18}
.brand{display:inline-block;color:#10294b;text-decoration:none;font:800 28px 'Plus Jakarta Sans',sans-serif;letter-spacing:-1.5px}.brand span{color:#4778e8}.caption{display:block;margin-top:4px;color:#9aa8bb;font-size:9px;font-weight:700;letter-spacing:2px}
.eyebrow{margin-top:29px;color:#4778d5;font-size:10px;font-weight:800;letter-spacing:1.7px}.register-shell h1{margin:9px 0 7px;color:#1a2a40;font:800 28px 'Plus Jakarta Sans',sans-serif;letter-spacing:-1px}.intro{margin:0 0 22px;color:#8794a7;font-size:12px;line-height:1.7}
.google-button{width:100%;min-height:48px;display:flex;align-items:center;justify-content:center;gap:10px;border:1px solid #dce4ef;border-radius:9px;background:#fff;color:#26374e;text-decoration:none;font-size:12px;font-weight:700;transition:.18s}.google-button:hover{border-color:#a9c1e9;background:#f8faff;color:#1c3760}.google-g{font:700 19px Arial,sans-serif;color:#4285f4}.google-disabled{color:#7d899a;background:#f8fafd;border-style:dashed;cursor:not-allowed}.google-note{margin:7px 0 0;color:#a0aaba;font-size:10px;text-align:center;line-height:1.5}
.divider{display:flex;align-items:center;gap:12px;margin:20px 0;color:#9aa6b6;font-size:9px;font-weight:700;letter-spacing:1px}.divider:before,.divider:after{content:"";height:1px;flex:1;background:#e9edf3}
.form-label{font-size:11px;font-weight:700;color:#344258;margin-bottom:7px}.form-control{min-height:45px;border-color:#dfe5ed;border-radius:9px;font-size:12px;padding:10px 12px}.form-control:focus{border-color:#6d96e4;box-shadow:0 0 0 3px #4778e81c}.btn-primary{min-height:47px;background:#356ed8;border-color:#356ed8;border-radius:9px;font-size:12px;font-weight:700;box-shadow:0 7px 17px #356ed829}.btn-primary:hover{background:#285bb8;border-color:#285bb8}.error-box{padding:11px 13px;border:1px solid #f2d2d0;border-radius:9px;background:#fff6f5;color:#b54740;font-size:11px}
.footer-link{margin-top:21px;text-align:center;color:#8794a7;font-size:11px}.footer-link a{color:#356ed8;font-weight:700;text-decoration:none}
@media(max-width:520px){body{padding:12px}.register-shell{padding:27px 22px;border-radius:17px}.register-shell h1{font-size:25px}.eyebrow{margin-top:23px}}
</style></head><body>
<section class="register-shell">
<a class="brand" href="{{ route('login') }}">kasierin<span>.</span></a><span class="caption">STORE MANAGEMENT</span>
<div class="eyebrow">MULAI BERSAMA KASIERIN</div><h1>Buat akun Owner</h1><p class="intro">Daftarkan toko dan siapkan workspace untuk mengelola operasional usahamu.</p>
@if($errors->any())<div class="error-box mb-3" role="alert">{{ $errors->first() }}</div>@endif
@if(config('google.client_id') && config('google.client_secret'))
<a href="{{ route('google.redirect') }}" class="google-button"><span class="google-g">G</span> Daftar dengan Google</a>
@else
<div class="google-button google-disabled" aria-disabled="true"><span class="google-g">G</span> Daftar dengan Google</div><p class="google-note">Pendaftaran Google belum diaktifkan oleh administrator.</p>
@endif
<div class="divider">ATAU DAFTAR DENGAN EMAIL</div>
<form method="POST" action="{{ route('register.store') }}">@csrf
<div class="mb-3"><label class="form-label" for="store_name">Nama toko</label><input class="form-control" id="store_name" name="store_name" value="{{ old('store_name') }}" maxlength="150" required autofocus placeholder="Contoh: Toko Berkah"></div>
<div class="mb-3"><label class="form-label" for="name">Nama pemilik</label><input class="form-control" id="name" name="name" value="{{ old('name') }}" maxlength="150" required placeholder="Nama lengkap"></div>
<div class="mb-3"><label class="form-label" for="email">Alamat email</label><input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" maxlength="255" autocomplete="email" required placeholder="nama@email.com"></div>
<div class="mb-3"><label class="form-label" for="phone">Nomor WhatsApp <span class="text-secondary fw-normal">(opsional)</span></label><input class="form-control" id="phone" name="phone" value="{{ old('phone') }}" maxlength="30" placeholder="08xxxxxxxxxx"></div>
<div class="mb-3"><label class="form-label" for="password">Password</label><input class="form-control" id="password" type="password" name="password" minlength="8" autocomplete="new-password" required placeholder="Minimal 8 karakter"></div>
<div class="mb-4"><label class="form-label" for="password_confirmation">Ulangi password</label><input class="form-control" id="password_confirmation" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" required placeholder="Masukkan ulang password"></div>
<button class="btn btn-primary w-100" type="submit">Buat toko dan akun Owner <i class="bi bi-arrow-right ms-1"></i></button>
</form>
<div class="footer-link">Sudah punya akun? <a href="{{ route('login') }}">Masuk ke Kasierin</a></div>
</section></body></html>