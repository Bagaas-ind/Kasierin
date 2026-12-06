<?php
namespace App\Http\Controllers;
use App\Models\Sale;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
class SaleController extends Controller {
 public function store(Request $request): JsonResponse {
  $data=$request->validate(['customer'=>['required','string','max:150'],'amount'=>['required','integer','min:1','max:999999999999'],'method'=>['required',Rule::in(['Tunai','QRIS','Transfer','Debit'])],'paid_amount'=>['nullable','integer','min:0']]);
  $total=(int)$data['amount']; $paid=(int)($data['paid_amount']??$total);
  if($paid<$total) return response()->json(['message'=>'Nominal pembayaran kurang dari total transaksi.'],422);
  $sale=DB::transaction(function() use($data,$total,$paid){
   $now=now(); $invoice='KSR-'.$now->format('ymdHis').'-'.strtoupper(bin2hex(random_bytes(2)));
   return Sale::create(['invoice_number'=>$invoice,'customer_name'=>trim($data['customer']),'subtotal'=>$total,'discount'=>0,'total'=>$total,'payment_method'=>$data['method'],'paid_amount'=>$paid,'change_amount'=>max(0,$paid-$total),'status'=>'completed','sold_at'=>$now]);
  });
  return response()->json(['message'=>'Transaksi berhasil disimpan.','sale'=>['id'=>$sale->id,'invoice_number'=>$sale->invoice_number,'customer_name'=>$sale->customer_name,'total'=>(int)$sale->total,'payment_method'=>$sale->payment_method,'sold_at'=>$sale->sold_at->format('H:i'),'status'=>$sale->status]],201);
 }
}