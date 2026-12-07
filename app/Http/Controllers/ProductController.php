<?php
namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class ProductController extends Controller {
 public function index(Request $request) {
  $products=Product::with('category')->when($request->filled('q'),fn($q)=>$q->where(fn($w)=>$w->where('name','like','%'.$request->q.'%')->orWhere('sku','like','%'.$request->q.'%')->orWhere('barcode','like','%'.$request->q.'%')))->latest()->paginate(15)->withQueryString();
  return view('products.index',compact('products'));
 }
 public function create(){ $categories=Category::orderBy('name')->get(); return view('products.form',compact('categories')); }
 public function store(Request $request){ Product::create($this->validated($request)); return redirect()->route('products.index')->with('success','Produk berhasil ditambahkan.'); }
 public function edit(Product $product){ $categories=Category::orderBy('name')->get(); return view('products.form',compact('product','categories')); }
 public function update(Request $request,Product $product){ $product->update($this->validated($request,$product)); return redirect()->route('products.index')->with('success','Produk berhasil diperbarui.'); }
 public function destroy(Product $product){ if($product->stock < 0) return back()->with('error','Stok produk tidak valid.'); $product->update(['is_active'=>false]); return back()->with('success','Produk dinonaktifkan.'); }
 private function validated(Request $r,?Product $p=null):array {
  return $r->validate(['name'=>'required|string|max:180','sku'=>['required','string','max:60',Rule::unique('products','sku')->where('store_id', $r->user()->store_id)->ignore($p?->id)],'barcode'=>['nullable','string','max:100',Rule::unique('products','barcode')->where('store_id', $r->user()->store_id)->ignore($p?->id)],'category_id'=>['nullable', Rule::exists('categories','id')->where('store_id', $r->user()->store_id)],'unit'=>'required|string|max:30','cost_price'=>'required|numeric|min:0','selling_price'=>'required|numeric|min:1','stock'=>[$p?'sometimes':'required','integer','min:0'],'minimum_stock'=>'required|integer|min:0','is_active'=>'nullable|boolean']);
 }
}