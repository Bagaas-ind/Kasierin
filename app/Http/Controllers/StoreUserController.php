<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StoreUserController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $storeId = $request->user()->store_id;
        abort_unless($storeId, 403, 'Akun belum terhubung ke toko.');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'kasir'])],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        User::create([
            'store_id' => $storeId,
            'name' => $data['name'],
            'email' => strtolower($data['email']),
            'role' => $data['role'],
            'password' => $data['password'],
            'is_active' => true,
        ]);

        return back()->with('success', 'Akun tim berhasil dibuat.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        abort_unless((int) $user->store_id === (int) $request->user()->store_id, 404);
        abort_unless(in_array($user->role, ['admin', 'kasir'], true), 403);
        abort_if((int) $user->id === (int) $request->user()->id, 422, 'Owner tidak dapat menonaktifkan akunnya sendiri.');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(['admin', 'kasir'])],
            'is_active' => ['required', 'boolean'],
        ]);

        $user->update($data);

        return back()->with('success', 'Data akun tim berhasil diperbarui.');
    }
}
