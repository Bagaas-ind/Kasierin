<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add the tenant ownership foundation without dropping or recreating
     * any existing Kasierin data. Existing records are assigned to one
     * legacy store so the current installation remains intact.
     */
    public function up(): void
    {
        Schema::create('stores', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('slug', 180)->unique();
            $table->string('phone', 30)->nullable();
            $table->string('address')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        $legacyStoreId = DB::table('stores')->insertGetId([
            'name' => 'Toko Utama',
            'slug' => 'toko-utama-legacy',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $tables = [
            'users',
            'categories',
            'customers',
            'suppliers',
            'products',
            'sales',
            'sale_items',
            'stock_movements',
            'purchases',
            'purchase_items',
        ];

        foreach ($tables as $tableName) {
            if (! Schema::hasTable($tableName) || Schema::hasColumn($tableName, 'store_id')) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) {
                $table->foreignId('store_id')->nullable()->constrained('stores')->nullOnDelete();
                $table->index('store_id');
            });

            DB::table($tableName)->whereNull('store_id')->update(['store_id' => $legacyStoreId]);
        }

        // The original installation's users become members of the legacy store.
        // Keep their existing role and credentials unchanged.
    }

    public function down(): void
    {
        foreach ([
            'purchase_items',
            'stock_movements',
            'sale_items',
            'purchases',
            'sales',
            'products',
            'suppliers',
            'customers',
            'categories',
            'users',
        ] as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'store_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropConstrainedForeignId('store_id');
                });
            }
        }

        Schema::dropIfExists('stores');
    }
};
