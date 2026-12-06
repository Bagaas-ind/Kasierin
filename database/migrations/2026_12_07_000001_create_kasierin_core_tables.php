<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('categories', function(Blueprint $t){$t->id();$t->string('name',100)->unique();$t->string('description')->nullable();$t->timestamps();});
  Schema::create('customers', function(Blueprint $t){$t->id();$t->string('name',150);$t->string('phone',30)->nullable()->index();$t->text('notes')->nullable();$t->timestamps();});
  Schema::create('suppliers', function(Blueprint $t){$t->id();$t->string('name',150);$t->string('phone',30)->nullable();$t->string('email')->nullable();$t->text('address')->nullable();$t->timestamps();});
  Schema::create('products', function(Blueprint $t){$t->id();$t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();$t->string('sku',60)->unique();$t->string('barcode',100)->nullable()->unique();$t->string('name',180);$t->string('unit',30)->default('pcs');$t->decimal('cost_price',15,2)->default(0);$t->decimal('selling_price',15,2);$t->unsignedInteger('stock')->default(0);$t->unsignedInteger('minimum_stock')->default(0);$t->boolean('is_active')->default(true)->index();$t->timestamps();$t->index(['name','sku']);});
  Schema::create('sales', function(Blueprint $t){$t->id();$t->string('invoice_number',40)->unique();$t->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();$t->string('customer_name',150)->nullable();$t->decimal('subtotal',15,2);$t->decimal('discount',15,2)->default(0);$t->decimal('total',15,2);$t->string('payment_method',30);$t->decimal('paid_amount',15,2);$t->decimal('change_amount',15,2)->default(0);$t->string('status',20)->default('completed')->index();$t->timestamp('sold_at')->index();$t->timestamps();});
  Schema::create('sale_items', function(Blueprint $t){$t->id();$t->foreignId('sale_id')->constrained()->cascadeOnDelete();$t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();$t->string('product_name',180);$t->unsignedInteger('quantity');$t->decimal('unit_price',15,2);$t->decimal('cost_price',15,2)->default(0);$t->decimal('line_total',15,2);$t->timestamps();});
  Schema::create('stock_movements', function(Blueprint $t){$t->id();$t->foreignId('product_id')->constrained()->cascadeOnDelete();$t->string('type',20);$t->integer('quantity');$t->unsignedInteger('stock_before');$t->unsignedInteger('stock_after');$t->string('reference')->nullable();$t->text('notes')->nullable();$t->timestamps();$t->index(['product_id','created_at']);});
 }
 public function down(): void {foreach(['stock_movements','sale_items','sales','products','suppliers','customers','categories'] as $table) Schema::dropIfExists($table);}
};