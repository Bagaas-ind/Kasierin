<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GoogleAuthController extends Controller
{
    public function redirect(Request $request): RedirectResponse
    {
        abort_unless(config('google.client_id') && config('google.client_secret'), 503, 'Login Google belum dikonfigurasi oleh administrator.');
        $state = Str::random(64);
        $nonce = Str::random(64);
        $request->session()->put(['google_oauth_state' => $state, 'google_oauth_nonce' => $nonce]);

        $query = http_build_query([
            'client_id' => config('google.client_id'),
            'redirect_uri' => route('google.callback'),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'nonce' => $nonce,
            'prompt' => 'select_account',
        ]);

        return redirect('https://accounts.google.com/o/oauth2/v2/auth?'.$query);
    }

    public function callback(Request $request): RedirectResponse
    {
        $expected = (string) $request->session()->pull('google_oauth_state');
        $expectedNonce = (string) $request->session()->pull('google_oauth_nonce');
        abort_unless($expected !== '' && hash_equals($expected, (string) $request->query('state')), 419, 'Sesi Google tidak valid. Silakan coba lagi.');
        if ($request->filled('error') || ! $request->filled('code')) {
            return redirect()->route('login')->withErrors(['email' => 'Proses masuk Google dibatalkan.']);
        }

        $token = Http::asForm()->acceptJson()->post('https://oauth2.googleapis.com/token', [
            'code' => $request->query('code'),
            'client_id' => config('google.client_id'),
            'client_secret' => config('google.client_secret'),
            'redirect_uri' => route('google.callback'),
            'grant_type' => 'authorization_code',
        ]);

        abort_unless($token->successful() && $token->json('id_token'), 401, 'Google tidak dapat memverifikasi sesi ini.');
        $identity = Http::acceptJson()->get('https://oauth2.googleapis.com/tokeninfo', [
            'id_token' => $token->json('id_token'),
        ]);
        abort_unless(
            $identity->successful()
            && hash_equals((string) config('google.client_id'), (string) $identity->json('aud'))
            && $expectedNonce !== '' && hash_equals($expectedNonce, (string) $identity->json('nonce'))
            && filter_var($identity->json('email'), FILTER_VALIDATE_EMAIL)
            && filter_var($identity->json('email_verified'), FILTER_VALIDATE_BOOLEAN),
            401,
            'Email Google belum terverifikasi atau identitas tidak valid.'
        );

        $googleId = (string) $identity->json('sub');
        $email = strtolower((string) $identity->json('email'));
        $user = User::where('google_id', $googleId)->orWhere('email', $email)->first();

        if ($user) {
            abort_if($user->google_id && ! hash_equals((string) $user->google_id, $googleId), 409, 'Email ini sudah terhubung ke akun Google lain.');
            abort_unless($user->store_id && $user->is_active && $user->store?->is_active, 403, 'Akun tidak aktif atau belum terhubung ke toko.');
            if (! $user->google_id) {
                $user->forceFill(['google_id' => $googleId, 'email_verified_at' => $user->email_verified_at ?? now()])->save();
            }
            Auth::login($user);
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        abort_unless(config('kasierin.registration_enabled'), 403, 'Pendaftaran toko sedang ditutup.');
        $request->session()->put('google_pending_owner', [
            'google_id' => $googleId,
            'email' => $email,
            'name' => mb_substr((string) $identity->json('name', 'Pemilik Toko'), 0, 150),
        ]);

        return redirect()->route('google.store.create');
    }

    public function createStore(Request $request): View|RedirectResponse
    {
        $pending = $request->session()->get('google_pending_owner');
        abort_unless($pending && config('kasierin.registration_enabled'), 403);
        return view('auth.google-store', ['googleName' => $pending['name'], 'googleEmail' => $pending['email']]);
    }

    public function store(Request $request): RedirectResponse
    {
        $pending = $request->session()->get('google_pending_owner');
        abort_unless($pending && config('kasierin.registration_enabled'), 403);
        $data = $request->validate([
            'store_name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $owner = DB::transaction(function () use ($pending, $data) {
            $store = Store::create([
                'name' => $data['store_name'],
                'slug' => Str::slug($data['store_name']).'-'.Str::lower(Str::random(6)),
                'phone' => $data['phone'] ?? null,
                'is_active' => true,
            ]);

            return User::create([
                'store_id' => $store->id,
                'name' => $pending['name'],
                'email' => $pending['email'],
                'google_id' => $pending['google_id'],
                'email_verified_at' => now(),
                'password' => Str::random(64),
                'role' => 'owner',
                'is_active' => true,
            ]);
        });

        $request->session()->forget('google_pending_owner');
        Auth::login($owner);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Toko dan akun Owner berhasil dibuat melalui Google.');
    }
}
