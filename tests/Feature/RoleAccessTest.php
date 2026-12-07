<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_cashier_cannot_access_management_pages_or_report_export(): void
    {
        $cashier = User::create([
            'name' => 'Kasir Role Test',
            'email' => 'cashier-role@example.com',
            'password' => bcrypt('password'),
            'role' => 'kasir',
            'is_active' => true,
        ]);

        $this->actingAs($cashier)
            ->get(route('products.index'))
            ->assertForbidden();

        $this->get(route('modules.show', 'inventory'))->assertForbidden();
        $this->get(route('modules.show', 'reports'))->assertForbidden();
        $this->get(route('modules.show', 'customers'))->assertForbidden();
        $this->get(route('modules.show', 'suppliers'))->assertForbidden();
        $this->get(route('reports.export'))->assertForbidden();
    }

    public function test_owner_can_access_management_pages_and_reports(): void
    {
        $owner = User::create([
            'name' => 'Owner Role Test',
            'email' => 'owner-role@example.com',
            'password' => bcrypt('password'),
            'role' => 'owner',
            'is_active' => true,
        ]);

        $this->actingAs($owner)
            ->get(route('products.index'))
            ->assertOk();

        $this->get(route('modules.show', 'inventory'))->assertOk();
        $this->get(route('modules.show', 'reports'))->assertOk();
        $this->get(route('reports.export'))->assertOk();
    }

    public function test_guest_is_redirected_to_login_before_accessing_pos(): void
    {
        $this->get(route('pos.index'))->assertRedirect(route('login'));
    }
}
