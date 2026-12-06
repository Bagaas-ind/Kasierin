<?php

namespace Database\\Seeders;

use App\\Models\\User;
use Illuminate\\Database\\Seeder;
use Illuminate\\Support\\Facades\\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun demo untuk instalasi lokal. Ganti password sebelum aplikasi dipakai sungguhan.
        foreach ([
            ['name' => 'Owner Kasierin', 'email' => 'owner@kasierin.test', 'role' => 'owner'],
            ['name' => 'Admin Toko', 'email' => 'admin@kasierin.test', 'role' => 'admin'],
            ['name' => 'Kasir Toko', 'email' => 'kasir@kasierin.test', 'role' => 'kasir'],
        ] as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [...$account, 'password' => Hash::make('password'), 'is_active' => true]
            );
        }
    }
}
