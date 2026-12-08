<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class FounderSessionController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('kasierin_founder_authenticated', false)) {
            return redirect()->route('platform.store-registrations');
        }

        return view('platform.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:254'],
            'password' => ['required', 'string', 'max:1024'],
        ]);

        $key = 'platform-founder:'.strtolower($credentials['email']).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'email' => 'Terlalu banyak percobaan. Coba lagi beberapa menit.',
            ]);
        }

        $configuredEmail = mb_strtolower(trim((string) config('kasierin.founder_email')));
        $configuredPassword = (string) config('kasierin.founder_password');

        $valid = $configuredEmail !== ''
            && $configuredPassword !== ''
            && hash_equals($configuredEmail, mb_strtolower(trim($credentials['email'])))
            && hash_equals($configuredPassword, $credentials['password']);

        if (! $valid) {
            RateLimiter::hit($key, 300);
            throw ValidationException::withMessages([
                'email' => 'Email atau password Founder tidak sesuai.',
            ]);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        $request->session()->put('kasierin_founder_authenticated', true);

        return redirect()->intended(route('platform.store-registrations'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->session()->forget('kasierin_founder_authenticated');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('platform.login');
    }
}
