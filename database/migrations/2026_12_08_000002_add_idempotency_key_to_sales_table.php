<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->uuid('client_request_id')->nullable();
            $table->unique(['store_id', 'client_request_id'], 'sales_store_client_request_unique');
        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropUnique('sales_store_client_request_unique');
            $table->dropColumn('client_request_id');
        });
    }
};
