<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class StockManagementTest extends TestCase
{
    use RefreshDatabase;

    private function owner(): User
    {
        return User::create([
            'name' => 'Owner Stok',
            'email' => 'owner-stock@example.com',
            'password' => bcrypt('password'),
            'role' => 'owner',
            'is_active' => true,
        ]);
    }

    private function product(): Product
    {
        return Product::create([
            'sku' => 'STOCK-001',
            'name' => 'Produk Stok',
            'unit' => 'pcs',
            'cost_price' => 5000,
            'selling_price' => 10000,
            'stock' => 5,
            'minimum_stock' => 1,
            'is_active' => true,
        ]);
    }

    public function test_supplier_purchase_increases_stock_and_updates_cost(): void
    {
        $owner = $this->owner();
        $product = $this->product();

        $this->actingAs($owner)->post(route('purchases.store'), [
            'product_id' => $product->id,
            'quantity' => 7,
            'unit_cost' => 6000,
            'notes' => 'Restock test',
        ])->assertRedirect();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 12,
            'cost_price' => 6000,
        ]);

        $this->assertDatabaseHas('purchase_items', [
            'product_id' => $product->id,
            'quantity' => 7,
            'unit_cost' => 6000,
        ]);

        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => 'purchase',
            'quantity' => 7,
            'stock_before' => 5,
            'stock_after' => 12,
        ]);
    }

    public function test_manual_stock_out_cannot_make_stock_negative(): void
    {
        $owner = $this->owner();
        $product = $this->product();

        $this->actingAs($owner)->post(route('modules.save', 'inventory'), [
            'product_id' => $product->id,
            'type' => 'out',
            'quantity' => 6,
            'notes' => 'Invalid stock out',
        ])->assertSessionHasErrors('quantity');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 5,
        ]);

        $this->assertDatabaseMissing('stock_movements', [
            'product_id' => $product->id,
            'type' => 'out',
        ]);
    }

    public function test_cashier_cannot_create_supplier_purchase(): void
    {
        $cashier = User::create([
            'name' => 'Kasir Stok',
            'email' => 'cashier-stock@example.com',
            'password' => bcrypt('password'),
            'role' => 'kasir',
            'is_active' => true,
        ]);
        $product = $this->product();

        $this->actingAs($cashier)->post(route('purchases.store'), [
            'product_id' => $product->id,
            'quantity' => 2,
            'unit_cost' => 5000,
        ])->assertForbidden();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 5,
        ]);
    }
}
