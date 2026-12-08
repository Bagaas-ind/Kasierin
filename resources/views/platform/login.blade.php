<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow"><meta name="theme-color" content="#10294b">
<title>Founder Login · Kasierin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
:root{color-scheme:light;--navy:#10294b;--blue:#4778e8;--muted:#718096}
*{box-sizing:border-box}body{min-height:100vh;margin:0;display:grid;place-items:center;padding:22px;background:linear-gradient(135deg,#eaf1fc,#f7f9fd 55%,#e8effa);font:14px Inter,system-ui,sans-serif;color:#17263d}
.panel{width:min(100%,430px);padding:36px;background:#fff;border:1px solid #e1e9f4;border-radius:20px;box-shadow:0 24px 70px #10294b18}
.brand{font-size:23px;font-weight:850;letter-spacing:-1px;color:var(--navy)}.brand span{color:var(--blue)}
.eyebrow{margin-top:28px;color:var(--blue);font-size:10px;font-weight:800;letter-spacing:1.7px}
h1{margin:8px 0;font-size:27px;font-weight:800;letter-spacing:-1px}.intro{margin:0 0 24px;color:var(--muted);line-height:1.7;font-size:13px}
label{display:block;margin:16px 0 7px;font-size:12px;font-weight:700}.form-control{height:47px;border-color:#dce5f1;border-radius:9px}.form-control:focus{border-color:#6d96e4;box-shadow:0 0 0 3px #4778e81c}
.btn-primary{height:48px;margin-top:22px;border:0;border-radius:9px;background:#356ed8;font-weight:700}.btn-primary:hover{background:#285bb8}
.note{margin-top:20px;padding-top:16px;border-top:1px solid #edf1f6;color:#8996a8;font-size:11px;line-height:1.6}
</style></head>
<body><main class="panel">
<div class="brand">kasierin<span>.</span></div><div class="eyebrow">PRIVATE FOUNDER ACCESS</div>
<h1>Dashboard Founder</h1><p class="intro">Masuk untuk memantau pertumbuhan dan registrasi toko di platform Kasierin.</p>
@if($errors->any())<div class="alert alert-danger py-2 small" role="alert">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('platform.login.store') }}">@csrf
<label for="email">Email Founder</label><input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
<label for="password">Password Founder</label><input class="form-control" id="password" type="password" name="password" autocomplete="current-password" required>
<button class="btn btn-primary w-100" type="submit">Masuk ke Dashboard</button>
</form><div class="note">Akses privat khusus Founder. Akun ini tidak membuat toko dan tidak masuk dalam hitungan registrasi pelanggan.</div>
</main></body></html>
