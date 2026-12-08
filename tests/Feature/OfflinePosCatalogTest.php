<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OfflinePosCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_offline_catalog_only_returns_active_products_from_authenticated_store(): void
    {
        $storeA = Store::create(['name' => 'Toko A', 'slug' => 'offline-a', 'is_active' => true]);
        $storeB = Store::create(['name' => 'Toko B', 'slug' => 'offline-b', 'is_active' => true]);
        $owner = User::create([
            'store_id' => $storeA->id,
            'name' => 'Owner A',
            'email' => 'offline-owner@example.test',
            'password' => bcrypt('password'),
            'role' => 'owner',
            'is_active' => true,
        ]);

        $owner->forceFill(['pos_pin' => bcrypt('123456')])->save();

        Product::create(['store_id' => $storeA->id, 'sku' => 'A-001', 'name' => 'Produk A', 'unit' => 'pcs', 'selling_price' => 5000, 'stock' => 4, 'minimum_stock' => 1, 'is_active' => true]);
        Product::create(['store_id' => $storeA->id, 'sku' => 'A-002', 'name' => 'Nonaktif', 'unit' => 'pcs', 'selling_price' => 6000, 'stock' => 4, 'minimum_stock' => 1, 'is_active' => false]);
        Product::create(['store_id' => $storeB->id, 'sku' => 'B-001', 'name' => 'Produk B Rahasia', 'unit' => 'pcs', 'selling_price' => 7000, 'stock' => 4, 'minimum_stock' => 1, 'is_active' => true]);

        $response = $this->actingAs($owner)->withSession([
            'pos_pin_verified_user_id' => $owner->id,
            'pos_pin_verified_at' => now()->timestamp,
        ])->getJson(route('pos.offline-catalog'));

        $response->assertOk()
            ->assertJsonPath('store_id', $storeA->id)
            ->assertJsonCount(1, 'products')
            ->assertJsonPath('products.0.name', 'Produk A')
            ->assertJsonMissing(['name' => 'Produk B Rahasia'])
            ->assertJsonMissing(['name' => 'Nonaktif']);
    }
}
