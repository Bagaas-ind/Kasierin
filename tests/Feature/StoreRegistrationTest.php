<?php

namespace Tests\Feature;

use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_new_owner_can_register_a_separate_store(): void
    {
        $response = $this->post('/register', [
            'store_name' => 'Toko Contoh',
            'name' => 'Pemilik Contoh',
            'email' => 'owner@example.test',
            'phone' => '08123456789',
            'password' => 'Kasierin123',
            'password_confirmation' => 'Kasierin123',
        ]);

        $owner = User::withoutGlobalScopes()->where('email', 'owner@example.test')->first();

        $response->assertRedirect(route('dashboard'));
        $this->assertNotNull($owner);
        $this->assertAuthenticatedAs($owner);
        $this->assertSame('owner', $owner->role);
        $this->assertDatabaseHas('stores', [
            'id' => $owner->store_id,
            'name' => 'Toko Contoh',
            'phone' => '08123456789',
        ]);
    }

    public function test_registration_rejects_duplicate_email_and_weak_password(): void
    {
        $store = Store::create(['name' => 'Toko Lama', 'slug' => 'toko-lama']);
        User::create([
            'store_id' => $store->id,
            'name' => 'Pemilik Lama',
            'email' => 'same@example.test',
            'password' => 'Password123',
            'role' => 'owner',
            'is_active' => true,
        ]);

        $this->from('/register')->post('/register', [
            'store_name' => 'Toko Baru',
            'name' => 'Pemilik Baru',
            'email' => 'same@example.test',
            'password' => 'weak',
            'password_confirmation' => 'weak',
        ])->assertRedirect('/register')->assertSessionHasErrors(['email', 'password']);
    }
}
