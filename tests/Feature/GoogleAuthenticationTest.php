<?php

namespace Tests\Feature;

use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GoogleAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'google.client_id' => 'kasierin-test-client',
            'google.client_secret' => 'kasierin-test-secret',
            'kasierin.registration_enabled' => true,
        ]);
    }

    private function fakeGoogleIdentity(array $overrides = []): void
    {
        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response(['id_token' => 'verified-test-token'], 200),
            'https://oauth2.googleapis.com/tokeninfo*' => Http::response(array_merge([
                'aud' => 'kasierin-test-client',
                'email' => 'new-owner@example.test',
                'email_verified' => true,
                'sub' => 'google-sub-123',
                'nonce' => 'test-oauth-nonce',
                'name' => 'Google Owner',
            ], $overrides), 200),
        ]);
    }

    public function test_google_registration_creates_owner_and_new_store_after_store_details_are_submitted(): void
    {
        $this->fakeGoogleIdentity();

        $this->withSession(['google_oauth_state' => 'valid-state', 'google_oauth_nonce' => 'test-oauth-nonce'])
            ->get('/auth/google/callback?code=oauth-code&state=valid-state')
            ->assertRedirect(route('google.store.create'));

        $this->post('/register/google/store', [
            'store_name' => 'Toko Google Baru',
            'phone' => '08123456789',
        ])->assertRedirect(route('dashboard'));

        $owner = User::withoutGlobalScopes()->where('email', 'new-owner@example.test')->first();
        $this->assertNotNull($owner);
        $this->assertSame('owner', $owner->role);
        $this->assertSame('google-sub-123', $owner->google_id);
        $this->assertNotNull($owner->email_verified_at);
        $this->assertAuthenticatedAs($owner);
        $this->assertDatabaseHas('stores', [
            'id' => $owner->store_id,
            'name' => 'Toko Google Baru',
            'phone' => '08123456789',
        ]);
    }

    public function test_google_sign_in_links_a_verified_existing_email_without_creating_another_store(): void
    {
        $store = Store::create(['name' => 'Toko Existing', 'slug' => 'toko-existing', 'is_active' => true]);
        $owner = User::create([
            'store_id' => $store->id,
            'name' => 'Existing Owner',
            'email' => 'new-owner@example.test',
            'password' => 'Password123',
            'role' => 'owner',
            'is_active' => true,
        ]);
        $this->fakeGoogleIdentity();

        $this->withSession(['google_oauth_state' => 'valid-state', 'google_oauth_nonce' => 'test-oauth-nonce'])
            ->get('/auth/google/callback?code=oauth-code&state=valid-state')
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($owner);
        $this->assertSame('google-sub-123', $owner->fresh()->google_id);
        $this->assertDatabaseCount('stores', 2); // One legacy store is seeded by the tenant migration.
    }

    public function test_google_callback_rejects_invalid_state_and_unverified_email(): void
    {
        $this->withSession(['google_oauth_state' => 'expected-state', 'google_oauth_nonce' => 'test-oauth-nonce'])
            ->get('/auth/google/callback?code=oauth-code&state=wrong-state')
            ->assertStatus(419);

        $this->fakeGoogleIdentity(['email_verified' => false]);
        $this->withSession(['google_oauth_state' => 'valid-state'])
            ->get('/auth/google/callback?code=oauth-code&state=valid-state')
            ->assertUnauthorized();
    }
}
