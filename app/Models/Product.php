<?php
namespace App\Models;
use App\Models\Concerns\BelongsToStore;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Product extends Model {
 use BelongsToStore;
 protected $fillable=['store_id','category_id','sku','barcode','name','unit','cost_price','selling_price','stock','minimum_stock','is_active'];
 protected function casts(): array { return ['cost_price'=>'decimal:2','selling_price'=>'decimal:2','is_active'=>'boolean']; }
 public function category(): BelongsTo { return $this->belongsTo(Category::class); }
}
