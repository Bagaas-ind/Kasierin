<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantUniqueConstraintsTest extends TestCase
{
    use RefreshDatabase;

    public function test_different_stores_can_use_the_same_sku_barcode_and_category_name(): void
    {
        $storeA = Store::create(['name' => 'Toko A', 'slug' => 'unique-toko-a']);
        $storeB = Store::create(['name' => 'Toko B', 'slug' => 'unique-toko-b']);

        foreach ([$storeA, $storeB] as $store) {
            Category::create(['store_id' => $store->id, 'name' => 'Minuman']);
            Product::create([
                'store_id' => $store->id,
                'category_id' => Category::where('store_id', $store->id)->value('id'),
                'sku' => 'SKU-001',
                'barcode' => '899000000001',
                'name' => 'Air Mineral',
                'unit' => 'pcs',
                'cost_price' => 1000,
                'selling_price' => 2000,
                'stock' => 10,
                'minimum_stock' => 2,
                'is_active' => true,
            ]);
        }

        $this->assertSame(2, Product::withoutGlobalScopes()->where('sku', 'SKU-001')->count());
        $this->assertSame(2, Category::withoutGlobalScopes()->where('name', 'Minuman')->count());
    }
}
