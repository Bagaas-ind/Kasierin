<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PosPinTest extends TestCase
{
    use RefreshDatabase;

    public function test_pos_requires_a_pin_to_be_configured(): void
    {
        $user = User::create([
            'name' => 'Kasir PIN',
            'email' => 'pin-empty@example.com',
            'password' => bcrypt('password'),
            'role' => 'kasir',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->get(route('pos.index'))
            ->assertRedirect(route('modules.show', 'settings'));
    }

    public function test_correct_pin_unlocks_pos_and_wrong_pin_is_rejected(): void
    {
        $user = User::create([
            'name' => 'Kasir PIN',
            'email' => 'pin-set@example.com',
            'password' => bcrypt('password'),
            'role' => 'kasir',
            'is_active' => true,
        ]);
        $user->forceFill(['pos_pin' => Hash::make('123456')])->save();

        $this->actingAs($user)
            ->post(route('pos-pin.verify'), ['pin' => '000000'])
            ->assertSessionHasErrors('pin');

        $this->post(route('pos-pin.verify'), ['pin' => '123456'])
            ->assertRedirect(route('pos.index'));

        $this->get(route('pos.index'))->assertOk();
    }

    public function test_pin_update_requires_account_password_and_saves_hash(): void
    {
        $user = User::create([
            'name' => 'Owner PIN',
            'email' => 'pin-owner@example.com',
            'password' => bcrypt('password'),
            'role' => 'owner',
            'is_active' => true,
        ]);

        $this->actingAs($user)->post(route('pos-pin.update'), [
            'pin' => '654321',
            'pin_confirmation' => '654321',
            'current_password' => 'wrong-password',
        ])->assertSessionHasErrors('current_password');

        $this->post(route('pos-pin.update'), [
            'pin' => '654321',
            'pin_confirmation' => '654321',
            'current_password' => 'password',
        ])->assertRedirect(route('modules.show', 'settings'));

        $user->refresh();
        $this->assertNotSame('654321', $user->pos_pin);
        $this->assertTrue(Hash::check('654321', $user->pos_pin));
    }
}
