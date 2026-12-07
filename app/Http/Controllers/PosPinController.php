<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PosPinController extends Controller
{
    public function showUnlock(Request $request): View|RedirectResponse
    {
        if (! $request->user()->pos_pin) {
            return redirect()->route('modules.show', 'settings')
                ->with('error', 'Buat PIN Kasir terlebih dahulu di Pengaturan akun.');
        }

        return view('auth.pos-pin');
    }

    public function unlock(Request $request): RedirectResponse
    {
        if (! $request->user()->pos_pin) {
            return redirect()->route('modules.show', 'settings')
                ->with('error', 'Buat PIN Kasir terlebih dahulu di Pengaturan akun.');
        }

        $data = $request->validate(['pin' => ['required', 'digits:6']]);
        $key = 'pos-pin:'.$request->user()->id.'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'pin' => 'Terlalu banyak percobaan. Coba lagi dalam '.RateLimiter::availableIn($key).' detik.',
            ]);
        }

        if (! Hash::check($data['pin'], $request->user()->pos_pin)) {
            RateLimiter::hit($key, 60);
            throw ValidationException::withMessages(['pin' => 'PIN Kasir tidak sesuai.']);
        }

        RateLimiter::clear($key);
        $request->session()->put([
            'pos_pin_verified_user_id' => $request->user()->id,
            'pos_pin_verified_at' => now()->timestamp,
        ]);

        return redirect()->intended(route('pos.index'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'pin' => ['required', 'digits:6', 'confirmed'],
            'current_password' => ['required', 'string'],
        ]);

        if (! Hash::check($data['current_password'], $request->user()->password)) {
            throw ValidationException::withMessages(['current_password' => 'Password akun tidak sesuai.']);
        }

        $request->user()->forceFill(['pos_pin' => Hash::make($data['pin'])])->save();
        $request->session()->forget(['pos_pin_verified_at', 'pos_pin_verified_user_id']);

        return redirect()->route('modules.show', 'settings')
            ->with('success', 'PIN Kasir berhasil disimpan. Gunakan PIN 6 digit untuk membuka POS.');
    }

    public function lock(Request $request): RedirectResponse
    {
        $request->session()->forget(['pos_pin_verified_at', 'pos_pin_verified_user_id']);

        return redirect()->route('pos-pin.unlock')->with('success', 'Sesi kasir berhasil dikunci.');
    }
}
