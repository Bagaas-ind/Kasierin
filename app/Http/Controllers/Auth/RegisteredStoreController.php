<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisteredStoreController extends Controller
{
    public function create(): View
    {
        abort_unless(config('kasierin.registration_enabled'), 404);

        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(config('kasierin.registration_enabled'), 404);

        $data = $request->validate([
            'store_name' => ['required', 'string', 'max:150'],
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $owner = DB::transaction(function () use ($data) {
            $store = Store::create([
                'name' => $data['store_name'],
                'slug' => Str::slug($data['store_name']).'-'.Str::lower(Str::random(6)),
                'phone' => $data['phone'] ?? null,
                'is_active' => true,
            ]);

            return User::create([
                'store_id' => $store->id,
                'name' => $data['name'],
                'email' => strtolower($data['email']),
                'password' => $data['password'],
                'role' => 'owner',
                'is_active' => true,
            ]);
        });

        Auth::login($owner);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Toko berhasil dibuat. Selamat menggunakan Kasierin!');
    }
}
