<?php

namespace Tests\Feature;

use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreTeamManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_create_an_admin_for_their_store(): void
    {
        $store = Store::create(['name' => 'Toko Owner', 'slug' => 'toko-owner-team']);
        $owner = User::create([
            'store_id' => $store->id, 'name' => 'Owner', 'email' => 'owner-team@example.test',
            'password' => 'Password123', 'role' => 'owner', 'is_active' => true,
        ]);

        $this->actingAs($owner)->post('/team', [
            'name' => 'Admin Baru', 'email' => 'admin-team@example.test',
            'role' => 'admin', 'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'store_id' => $store->id, 'email' => 'admin-team@example.test', 'role' => 'admin',
        ]);
    }


    public function test_owner_settings_page_renders_team_management(): void
    {
        $store = Store::create(['name' => 'Toko Pengaturan', 'slug' => 'toko-pengaturan-team']);
        $owner = User::create([
            'store_id' => $store->id, 'name' => 'Owner Pengaturan', 'email' => 'owner-settings@example.test',
            'password' => 'Password123', 'role' => 'owner', 'is_active' => true,
        ]);

        $this->actingAs($owner)->get('/modul/settings')
            ->assertOk()
            ->assertSee('Manajemen tim')
            ->assertSee('Buat akun Admin dan Kasir');
    }

    public function test_cashier_cannot_create_staff_accounts(): void
    {
        $store = Store::create(['name' => 'Toko Kasir', 'slug' => 'toko-kasir-team']);
        $cashier = User::create([
            'store_id' => $store->id, 'name' => 'Kasir', 'email' => 'cashier-team@example.test',
            'password' => 'Password123', 'role' => 'kasir', 'is_active' => true,
        ]);

        $this->actingAs($cashier)->post('/team', [
            'name' => 'Admin Ilegal', 'email' => 'illegal-team@example.test',
            'role' => 'admin', 'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ])->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'illegal-team@example.test']);
    }
}
