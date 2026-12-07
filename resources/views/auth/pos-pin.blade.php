@extends('layouts.app')
@section('title', 'Verifikasi PIN Kasir')
@section('content')
<div class="row justify-content-center pt-4">
    <div class="col-md-6 col-lg-5">
        <div class="card p-4 p-md-5 text-center">
            <div class="mx-auto mb-3 rounded-4 d-grid place-items-center" style="width:58px;height:58px;background:#edf3ff;color:#4778e8;font-size:25px">
                <i class="bi bi-shield-lock"></i>
            </div>
            <h1 class="h3 mb-2">Verifikasi PIN Kasir</h1>
            <p class="text-secondary mb-4">Masukkan PIN 6 digit untuk melanjutkan ke halaman transaksi.</p>
            <form method="POST" action="{{ route('pos-pin.verify') }}">
                @csrf
                <input name="pin" type="password" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" minlength="6" autocomplete="one-time-code" class="form-control text-center fs-3 fw-bold mb-3" placeholder="••••••" aria-label="PIN Kasir" required autofocus>
                <button class="btn btn-primary w-100 py-2">Buka Kasir</button>
            </form>
            <a href="{{ route('modules.show', 'settings') }}" class="btn btn-link mt-3 text-decoration-none">Kembali ke pengaturan</a>
        </div>
    </div>
</div>
@endsection
