<?php

namespace Tests\Feature;

use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlatformStoreRegistrationAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'kasierin.founder_email' => 'founder@example.test',
            'kasierin.founder_password' => 'founder-secret-for-tests',
        ]);
    }

    public function test_founder_can_login_without_a_database_user_or_store_and_view_analytics(): void
    {
        $store = Store::create(['name' => 'Toko Saudara', 'slug' => 'toko-saudara']);
        User::create([
            'store_id' => $store->id,
            'name' => 'Pemilik Saudara',
            'email' => 'saudara@example.test',
            'password' => 'Password123',
            'role' => 'owner',
            'is_active' => true,
        ]);

        // The application seeds a legacy store during database setup.
        // Compare before and after login so the Founder must not create another store.
        $storeCountBeforeLogin = Store::count();

        $this->post(route('platform.login.store'), [
            'email' => 'founder@example.test',
            'password' => 'founder-secret-for-tests',
        ])->assertRedirect(route('platform.store-registrations'));

        $this->get(route('platform.store-registrations'))
            ->assertOk()
            ->assertSee('Total toko terdaftar')
            ->assertSee('Toko Saudara')
            ->assertSee('saudara@example.test');

        $this->assertDatabaseCount('stores', $storeCountBeforeLogin);
        $this->assertDatabaseMissing('users', ['email' => 'founder@example.test']);
    }

    public function test_invalid_founder_credentials_are_rejected(): void
    {
        $this->from(route('platform.login'))
            ->post(route('platform.login.store'), [
                'email' => 'founder@example.test',
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('platform.login'))
            ->assertSessionHasErrors('email');
    }

    public function test_store_owner_cannot_access_founder_analytics_without_founder_session(): void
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
            ->assertRedirect(route('platform.login'));
    }

    public function test_guests_are_redirected_to_founder_login(): void
    {
        $this->get(route('platform.store-registrations'))
            ->assertRedirect(route('platform.login'));
    }

    public function test_founder_can_logout(): void
    {
        $this->withSession(['kasierin_founder_authenticated' => true])
            ->post(route('platform.logout'))
            ->assertRedirect(route('platform.login'))
            ->assertSessionMissing('kasierin_founder_authenticated');
    }
}
