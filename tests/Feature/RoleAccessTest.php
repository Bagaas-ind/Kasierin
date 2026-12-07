<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    private function loginWithPosPin(User $user): static
    {
        $user->forceFill(['pos_pin' => Hash::make('123456')])->save();

        return $this->withSession([
            'pos_pin_verified_user_id' => $user->id,
            'pos_pin_verified_at' => now()->timestamp,
        ])->actingAs($user);
    }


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

    public function test_cashier_only_sees_their_own_transaction_history(): void
    {
        $owner = User::create([
            'name' => 'Owner History',
            'email' => 'owner-history@example.com',
            'password' => bcrypt('password'),
            'role' => 'owner',
            'is_active' => true,
        ]);
        $cashier = User::create([
            'name' => 'Cashier History',
            'email' => 'cashier-history@example.com',
            'password' => bcrypt('password'),
            'role' => 'kasir',
            'is_active' => true,
        ]);
        $product = Product::create([
            'sku' => 'HISTORY-001',
            'name' => 'Produk Riwayat',
            'unit' => 'pcs',
            'cost_price' => 3000,
            'selling_price' => 8000,
            'stock' => 5,
            'minimum_stock' => 1,
            'is_active' => true,
        ]);

        $this->loginWithPosPin($owner)->postJson(route('sales.store'), [
            'payment_method' => 'Tunai',
            'paid_amount' => 8000,
            'customer_name' => 'Pelanggan Owner Rahasia',
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ])->assertCreated();
        $ownerInvoice = Sale::latest('id')->firstOrFail()->invoice_number;

        $this->loginWithPosPin($cashier)->postJson(route('sales.store'), [
            'payment_method' => 'Tunai',
            'paid_amount' => 8000,
            'customer_name' => 'Pelanggan Kasir',
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ])->assertCreated();
        $cashierInvoice = Sale::latest('id')->firstOrFail()->invoice_number;

        $this->get(route('modules.show', 'transactions'))
            ->assertOk()
            ->assertSee($cashierInvoice)
            ->assertDontSee($ownerInvoice)
            ->assertDontSee('Pelanggan Owner Rahasia');
    }

    public function test_guest_is_redirected_to_login_before_accessing_pos(): void
    {
        $this->get(route('pos.index'))->assertRedirect(route('login'));
    }
}
