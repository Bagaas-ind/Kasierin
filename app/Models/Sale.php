<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Sale extends Model {
 protected $fillable=['invoice_number','customer_id','customer_name','subtotal','discount','total','payment_method','paid_amount','change_amount','status','sold_at'];
 protected function casts(): array {return ['sold_at'=>'datetime'];}
 public function items(): HasMany {return $this->hasMany(SaleItem::class);}
}