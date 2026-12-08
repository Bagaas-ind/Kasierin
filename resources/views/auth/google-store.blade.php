<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#10294b"><title>Buat toko · Kasierin</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;padding:22px;background:radial-gradient(circle at 10% 5%,#e3edff,transparent 35%),#f4f7fb;color:#19283d;font:14px 'DM Sans',sans-serif}.card{width:min(480px,100%);padding:clamp(24px,6vw,42px);background:#fff;border:1px solid #e5eaf1;border-radius:20px;box-shadow:0 24px 70px #18365a14}.brand{font:800 27px 'Plus Jakarta Sans';letter-spacing:-1.4px;color:#10294b;text-decoration:none}.brand span{color:#4778e8}.eyebrow{margin-top:32px;color:#4778d5;font-size:10px;font-weight:800;letter-spacing:1.8px}.card h1{margin:10px 0;font:800 27px 'Plus Jakarta Sans';letter-spacing:-1px}.muted{color:#8491a3;line-height:1.7}.account{padding:13px 15px;margin:22px 0;background:#f5f8fd;border:1px solid #e7edf6;border-radius:11px;overflow-wrap:anywhere}.account strong,.account small{display:block}.account small{margin-top:3px;color:#8491a3}.label{display:block;margin:17px 0 7px;font-size:12px;font-weight:700}.input{width:100%;height:49px;padding:0 14px;border:1px solid #dfe6ef;border-radius:9px;font:14px inherit;outline:none}.input:focus{border-color:#4778e8;box-shadow:0 0 0 3px #4778e81c}.button{width:100%;height:50px;margin-top:22px;border:0;border-radius:9px;background:#326bd1;color:#fff;font-weight:700}.error{color:#b54740;font-size:12px}
</style></head><body><main class="card">
<a class="brand" href="{{ route('login') }}">kasierin<span>.</span></a>
<div class="eyebrow">SATU LANGKAH LAGI</div><h1>Buat toko pertamamu</h1>
<p class="muted">Akun Google berhasil diverifikasi. Isi nama toko untuk membuat workspace Owner baru.</p>
<div class="account"><strong>{{ $googleName }}</strong><small>{{ $googleEmail }} · Terverifikasi Google</small></div>
@if($errors->any())<p class="error" role="alert">{{ $errors->first() }}</p>@endif
<form method="POST" action="{{ route('google.store') }}">@csrf
<label class="label" for="store_name">Nama toko</label><input class="input" id="store_name" name="store_name" maxlength="150" value="{{ old('store_name') }}" placeholder="Contoh: Sejahtera Mart" required autofocus>
<label class="label" for="phone">Nomor WhatsApp (opsional)</label><input class="input" id="phone" name="phone" maxlength="30" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
<button class="button" type="submit">Buat toko dan lanjutkan →</button></form>
</main></body></html>
