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
.password-wrap{position:relative}.password-wrap .form-control{padding-right:52px}.password-toggle{position:absolute;top:50%;right:8px;transform:translateY(-50%);display:grid;place-items:center;width:36px;height:36px;padding:0;border:0;border-radius:7px;background:transparent;color:#718096}.password-toggle:hover{background:#f0f4fa;color:var(--navy)}.password-toggle:focus-visible{outline:2px solid var(--blue);outline-offset:2px}.password-toggle svg{width:19px;height:19px}
.btn-primary{height:48px;margin-top:22px;border:0;border-radius:9px;background:#356ed8;font-weight:700}.btn-primary:hover{background:#285bb8}
.note{margin-top:20px;padding-top:16px;border-top:1px solid #edf1f6;color:#8996a8;font-size:11px;line-height:1.6}
</style></head>
<body><main class="panel">
<div class="brand">kasierin<span>.</span></div><div class="eyebrow">PRIVATE FOUNDER ACCESS</div>
<h1>Dashboard Founder</h1><p class="intro">Masuk untuk memantau pertumbuhan dan registrasi toko di platform Kasierin.</p>
@if($errors->any())<div class="alert alert-danger py-2 small" role="alert">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('platform.login.store') }}">@csrf
<label for="email">Email Founder</label><input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
<label for="password">Password Founder</label>
<div class="password-wrap">
<input class="form-control" id="password" type="password" name="password" autocomplete="current-password" required>
<button class="password-toggle" type="button" id="togglePassword" aria-label="Tampilkan password" aria-pressed="false" aria-controls="password" title="Tampilkan password">
<svg id="eyeIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
</button>
</div>
<button class="btn btn-primary w-100" type="submit">Masuk ke Dashboard</button>
</form><div class="note">Akses privat khusus Founder. Akun ini tidak membuat toko dan tidak masuk dalam hitungan registrasi pelanggan.</div>
</main>
<script>
(() => {
  const input = document.getElementById('password');
  const toggle = document.getElementById('togglePassword');
  const icon = document.getElementById('eyeIcon');
  if (!input || !toggle || !icon) return;
  toggle.addEventListener('click', () => {
    const isVisible = input.type === 'password';
    input.type = isVisible ? 'text' : 'password';
    toggle.setAttribute('aria-label', isVisible ? 'Sembunyikan password' : 'Tampilkan password');
    toggle.setAttribute('title', isVisible ? 'Sembunyikan password' : 'Tampilkan password');
    toggle.setAttribute('aria-pressed', String(isVisible));
    icon.innerHTML = isVisible
      ? '<path d="M3 3l18 18"/><path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a15.7 15.7 0 0 1-3 3.8"/><path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.1 0 2.1-.2 3-.5"/>'
      : '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>';
  });
})();
</script>
</body></html>
