<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_store_cannot_query_another_stores_products_categories_or_users(): void
    {
        $storeA = Store::create(['name' => 'Toko A', 'slug' => 'toko-a', 'is_active' => true]);
        $storeB = Store::create(['name' => 'Toko B', 'slug' => 'toko-b', 'is_active' => true]);

        $ownerA = User::create([
            'store_id' => $storeA->id, 'name' => 'Owner A', 'email' => 'owner-a@example.test',
            'password' => bcrypt('password'), 'role' => 'owner', 'is_active' => true,
        ]);
        $ownerB = User::create([
            'store_id' => $storeB->id, 'name' => 'Owner B', 'email' => 'owner-b@example.test',
            'password' => bcrypt('password'), 'role' => 'owner', 'is_active' => true,
        ]);

        Category::create(['store_id' => $storeA->id, 'name' => 'Kategori A']);
        Category::create(['store_id' => $storeB->id, 'name' => 'Kategori B']);
        Product::create(['store_id' => $storeA->id, 'sku' => 'A-001', 'name' => 'Produk A', 'unit' => 'pcs', 'cost_price' => 1, 'selling_price' => 2, 'stock' => 5, 'minimum_stock' => 1, 'is_active' => true]);
        Product::create(['store_id' => $storeB->id, 'sku' => 'B-001', 'name' => 'Produk B', 'unit' => 'pcs', 'cost_price' => 1, 'selling_price' => 2, 'stock' => 5, 'minimum_stock' => 1, 'is_active' => true]);

        $this->actingAs($ownerA);

        $this->assertSame(['Produk A'], Product::query()->pluck('name')->all());
        $this->assertSame(['Kategori A'], Category::query()->pluck('name')->all());
        $this->assertSame([$ownerA->id], User::query()->pluck('id')->all());
        $this->assertFalse(Product::query()->where('sku', 'B-001')->exists());
        $this->assertFalse(User::query()->whereKey($ownerB->id)->exists());
    }

    public function test_new_product_inherits_authenticated_store_id(): void
    {
        $store = Store::create(['name' => 'Toko Pemilik', 'slug' => 'toko-pemilik', 'is_active' => true]);
        $owner = User::create([
            'store_id' => $store->id, 'name' => 'Pemilik', 'email' => 'pemilik@example.test',
            'password' => bcrypt('password'), 'role' => 'owner', 'is_active' => true,
        ]);

        $this->actingAs($owner);
        $product = Product::create([
            'sku' => 'AUTO-001', 'name' => 'Produk Otomatis', 'unit' => 'pcs',
            'cost_price' => 1000, 'selling_price' => 2000, 'stock' => 1,
            'minimum_stock' => 0, 'is_active' => true,
        ]);

        $this->assertSame($store->id, $product->store_id);
    }
}
