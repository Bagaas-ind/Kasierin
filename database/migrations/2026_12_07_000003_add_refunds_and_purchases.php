<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('sales', function(Blueprint $t){$t->timestamp('refunded_at')->nullable()->index();$t->foreignId('refunded_by')->nullable()->constrained('users')->nullOnDelete();$t->text('refund_reason')->nullable();});
  Schema::create('purchases', function(Blueprint $t){$t->id();$t->string('reference',40)->unique();$t->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();$t->decimal('total',15,2)->default(0);$t->string('status',20)->default('received');$t->text('notes')->nullable();$t->timestamp('purchased_at')->index();$t->timestamps();});
  Schema::create('purchase_items', function(Blueprint $t){$t->id();$t->foreignId('purchase_id')->constrained()->cascadeOnDelete();$t->foreignId('product_id')->constrained()->restrictOnDelete();$t->unsignedInteger('quantity');$t->decimal('unit_cost',15,2);$t->decimal('line_total',15,2);$t->timestamps();});
 }
 public function down(): void {Schema::dropIfExists('purchase_items');Schema::dropIfExists('purchases');Schema::table('sales',function(Blueprint $t){$t->dropForeign(['refunded_by']);$t->dropColumn(['refunded_at','refunded_by','refund_reason']);});}
};