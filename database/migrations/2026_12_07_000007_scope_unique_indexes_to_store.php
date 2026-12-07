<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropUnique('categories_name_unique');
            $table->unique(['store_id', 'name'], 'categories_store_name_unique');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique('products_sku_unique');
            $table->dropUnique('products_barcode_unique');
            $table->unique(['store_id', 'sku'], 'products_store_sku_unique');
            $table->unique(['store_id', 'barcode'], 'products_store_barcode_unique');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique('products_store_sku_unique');
            $table->dropUnique('products_store_barcode_unique');
            $table->unique('sku', 'products_sku_unique');
            $table->unique('barcode', 'products_barcode_unique');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropUnique('categories_store_name_unique');
            $table->unique('name', 'categories_name_unique');
        });
    }
};
