<?php

namespace Tests\\Feature;

use App\\Models\\Store;
use App\\Models\\User;
use Illuminate\\Foundation\\Testing\\RefreshDatabase;
use Tests\\TestCase;

class PlatformStoreRegistrationAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['kasierin.superadmin_email' => 'platform@example.test']);
    }

    public function test_platform_owner_can_view_store_registration_counts_and_owners(): void
    {
        $platformStore = Store::create(['name' => 'Platform', 'slug' => 'platform']);
        $platformOwner = User::create([
            'store_id' => $platformStore->id,
            'name' => 'Platform Owner',
            'email' => 'platform@example.test',
            'password' => 'Password123',
            'role' => 'owner',
            'is_active' => true,
        ]);

        $store = Store::create(['name' => 'Toko Saudara', 'slug' => 'toko-saudara']);
        User::create([
            'store_id' => $store->id,
            'name' => 'Pemilik Saudara',
            'email' => 'saudara@example.test',
            'password' => 'Password123',
            'role' => 'owner',
            'is_active' => true,
        ]);

        Store::create(['name' => 'Toko Utama', 'slug' => 'toko-utama-legacy']);

        $this->actingAs($platformOwner)
            ->get(route('platform.store-registrations'))
            ->assertOk()
            ->assertSee('Total toko terdaftar')
            ->assertSee('1')
            ->assertSee('Toko Saudara')
            ->assertSee('saudara@example.test')
            ->assertDontSee('toko-utama-legacy');
    }

    public function test_regular_store_owner_cannot_view_platform_registration_analytics(): void
    {
        $store = Store::create(['name' => 'Toko Biasa', 'slug' => 'toko-biasa']);
        $owner = User::create([
            'store_id' => $store->id,
            'name' => 'Pemilik Biasa',
            'email' => 'owner@example.test',
            'password' => 'Password123',
            'role' => 'owner',
            'is_active' => true,
        ]);

        $this->actingAs($owner)
            ->get(route('platform.store-registrations'))
            ->assertNotFound();
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('platform.store-registrations'))
            ->assertRedirect(route('login'));
    }
}
