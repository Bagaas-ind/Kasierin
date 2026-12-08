<?php
namespace Tests\Feature;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
class SaleFlowTest extends TestCase {
 use RefreshDatabase;

    private function loginWithPosPin(User $user): static
    {
        $user->forceFill(['pos_pin' => Hash::make('123456')])->save();

        return $this->withSession([
            'pos_pin_verified_user_id' => $user->id,
            'pos_pin_verified_at' => now()->timestamp,
        ])->actingAs($user);
    }

 public function test_cash_sale_reduces_stock_and_creates_sale(): void {
  $user=User::create(['name'=>'Kasir Test','email'=>'test@example.com','password'=>bcrypt('password'),'role'=>'kasir','is_active'=>true]);
  $product=Product::create(['sku'=>'TEST-001','name'=>'Produk Test','unit'=>'pcs','cost_price'=>5000,'selling_price'=>10000,'stock'=>5,'minimum_stock'=>1,'is_active'=>true]);
  $response=$this->loginWithPosPin($user)->postJson(route('sales.store'),['payment_method'=>'Tunai','paid_amount'=>20000,'discount'=>0,'customer_name'=>'Pembeli Test','customer_phone'=>'081234567890','items'=>[['product_id'=>$product->id,'quantity'=>2]]]);
  $response->assertCreated()->assertJsonPath('sale.total',20000)->assertJsonStructure(['sale'=>['receipt_url']]);
  $this->assertDatabaseHas('sales',['status'=>'completed','total'=>20000,'cashier_id'=>$user->id,'customer_phone'=>'081234567890']);
  $this->assertDatabaseHas('products',['id'=>$product->id,'stock'=>3]);
  $this->assertDatabaseHas('stock_movements',['product_id'=>$product->id,'type'=>'sale','quantity'=>-2]);
 }
 public function test_refund_restores_stock(): void {
  $user=User::create(['name'=>'Owner Test','email'=>'owner@example.com','password'=>bcrypt('password'),'role'=>'owner','is_active'=>true]);
  $product=Product::create(['sku'=>'TEST-002','name'=>'Produk Refund','unit'=>'pcs','cost_price'=>5000,'selling_price'=>10000,'stock'=>5,'minimum_stock'=>1,'is_active'=>true]);
  $this->loginWithPosPin($user)->postJson(route('sales.store'),['payment_method'=>'Tunai','paid_amount'=>10000,'items'=>[['product_id'=>$product->id,'quantity'=>1]]])->assertCreated();
  $sale=Sale::latest('id')->first();
  $this->actingAs($user)->post(route('sales.refund',$sale),['reason'=>'Test refund'])->assertRedirect();
  $this->assertDatabaseHas('sales',['id'=>$sale->id,'status'=>'refunded']);
  $this->assertDatabaseHas('products',['id'=>$product->id,'stock'=>5]);
 }
 public function test_receipt_page_displays_sale_and_print_action(): void {
  $user=User::create(['name'=>'Kasir Struk','email'=>'receipt@example.com','password'=>bcrypt('password'),'role'=>'kasir','is_active'=>true]);
  $product=Product::create(['sku'=>'TEST-003','name'=>'Kopi Susu','unit'=>'cup','cost_price'=>5000,'selling_price'=>15000,'stock'=>4,'minimum_stock'=>1,'is_active'=>true]);
  $this->loginWithPosPin($user)->postJson(route('sales.store'),['payment_method'=>'Tunai','paid_amount'=>20000,'items'=>[['product_id'=>$product->id,'quantity'=>1]]])->assertCreated();
  $sale=Sale::latest('id')->firstOrFail();
  $this->get(route('sales.receipt',$sale))->assertOk()->assertSee('Kopi Susu')->assertSee($sale->invoice_number)->assertSee('Cetak Struk');
 }
 public function test_refunded_sale_cannot_be_refunded_twice(): void {
  $owner=User::create(['name'=>'Owner Refund','email'=>'owner-twice@example.com','password'=>bcrypt('password'),'role'=>'owner','is_active'=>true]);
  $product=Product::create(['sku'=>'TEST-004','name'=>'Produk Sekali Refund','unit'=>'pcs','cost_price'=>4000,'selling_price'=>9000,'stock'=>3,'minimum_stock'=>1,'is_active'=>true]);
  $this->loginWithPosPin($owner)->postJson(route('sales.store'),['payment_method'=>'Tunai','paid_amount'=>9000,'items'=>[['product_id'=>$product->id,'quantity'=>1]]])->assertCreated();
  $sale=Sale::latest('id')->firstOrFail();
  $this->post(route('sales.refund',$sale),['reason'=>'Refund pertama'])->assertRedirect();
  $this->post(route('sales.refund',$sale),['reason'=>'Refund kedua'])->assertSessionHasErrors('refund');
  $this->assertDatabaseHas('products',['id'=>$product->id,'stock'=>3]);
  $this->assertDatabaseCount('stock_movements',2);
 }

 public function test_cashier_cannot_view_another_cashiers_receipt(): void {
  $owner=User::create(['name'=>'Owner Create','email'=>'owner-create@example.com','password'=>bcrypt('password'),'role'=>'owner','is_active'=>true]);
  $cashier=User::create(['name'=>'Cashier Other','email'=>'cashier-other@example.com','password'=>bcrypt('password'),'role'=>'kasir','is_active'=>true]);
  $product=Product::create(['sku'=>'TEST-005','name'=>'Produk Privat','unit'=>'pcs','cost_price'=>3000,'selling_price'=>8000,'stock'=>2,'minimum_stock'=>1,'is_active'=>true]);
  $this->loginWithPosPin($owner)->postJson(route('sales.store'),['payment_method'=>'Tunai','paid_amount'=>8000,'items'=>[['product_id'=>$product->id,'quantity'=>1]]])->assertCreated();
  $sale=Sale::latest('id')->firstOrFail();
  $this->actingAs($cashier)->get(route('sales.receipt',$sale))->assertForbidden();
 }


 public function test_retried_sale_with_same_client_request_id_is_processed_only_once(): void {
  $user=User::create(['name'=>'Kasir Idempotency','email'=>'idempotency@example.com','password'=>bcrypt('password'),'role'=>'kasir','is_active'=>true]);
  $product=Product::create(['sku'=>'IDEMP-001','name'=>'Produk Idempotent','unit'=>'pcs','cost_price'=>3000,'selling_price'=>9000,'stock'=>5,'minimum_stock'=>1,'is_active'=>true]);
  $payload=[
   'client_request_id'=>'8b7f1df2-0c8e-4a57-8c51-71a5c3b0d220',
   'payment_method'=>'Tunai','paid_amount'=>18000,'discount'=>0,
   'items'=>[['product_id'=>$product->id,'quantity'=>2]],
  ];

  $this->loginWithPosPin($user)->postJson(route('sales.store'),$payload)
   ->assertCreated()->assertJsonPath('sale.total',18000);
  $firstInvoice=\App\Models\Sale::query()->value('invoice_number');

  $this->postJson(route('sales.store'),$payload)
   ->assertOk()->assertJsonPath('sale.invoice_number',$firstInvoice);

  $this->assertDatabaseCount('sales',1);
  $this->assertDatabaseHas('products',['id'=>$product->id,'stock'=>3]);
  $this->assertDatabaseCount('stock_movements',1);
 }


 public function test_cashier_cannot_sell_a_product_from_another_store(): void {
  $storeA=\App\Models\Store::create(['name'=>'Store A','slug'=>'store-a','is_active'=>true]);
  $storeB=\App\Models\Store::create(['name'=>'Store B','slug'=>'store-b','is_active'=>true]);
  $cashier=User::create(['store_id'=>$storeA->id,'name'=>'Cashier A','email'=>'cashier-a@example.com','password'=>bcrypt('password'),'role'=>'kasir','is_active'=>true]);
  $foreignProduct=Product::create(['store_id'=>$storeB->id,'sku'=>'FOREIGN-001','name'=>'Produk Toko B','unit'=>'pcs','cost_price'=>1000,'selling_price'=>5000,'stock'=>4,'minimum_stock'=>1,'is_active'=>true]);

  $this->loginWithPosPin($cashier)->postJson(route('sales.store'),[
   'payment_method'=>'Tunai','paid_amount'=>5000,
   'items'=>[['product_id'=>$foreignProduct->id,'quantity'=>1]],
  ])->assertUnprocessable();

  $this->assertDatabaseCount('sales',0);
  $this->assertDatabaseHas('products',['id'=>$foreignProduct->id,'stock'=>4]);
 }

}
