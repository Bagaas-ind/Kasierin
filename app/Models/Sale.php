<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Sale extends Model {
 protected $fillable=['invoice_number','customer_id','cashier_id','customer_name','customer_phone','subtotal','discount','total','payment_method','paid_amount','change_amount','status','sold_at','refunded_at','refunded_by','refund_reason'];
 protected function casts(): array {return ['sold_at'=>'datetime','refunded_at'=>'datetime'];}
 public function items(): HasMany {return $this->hasMany(SaleItem::class);}
}