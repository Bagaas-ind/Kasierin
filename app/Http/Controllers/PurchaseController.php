<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PurchaseController extends Controller
{
    public function index()
    {
        $storeId = request()->user()->store_id;
        $purchases = DB::table('purchases')->where('purchases.store_id', $storeId)
            ->leftJoin('suppliers', function ($join) use ($storeId) {
                $join->on('suppliers.id', '=', 'purchases.supplier_id')->where('suppliers.store_id', $storeId);
            })->select('purchases.*', 'suppliers.name as supplier_name')
            ->latest('purchased_at')->paginate(20);
        $suppliers = DB::table('suppliers')->where('store_id', $storeId)->orderBy('name')->get();
        $products = DB::table('products')->where('store_id', $storeId)->where('is_active', true)->orderBy('name')->get();

        return view('purchases.index', compact('purchases', 'suppliers', 'products'));
    }

    public function store(Request $request)
    {
        $storeId = $request->user()->store_id;
        $data = $request->validate([
            'supplier_id' => ['nullable', Rule::exists('suppliers', 'id')->where('store_id', $storeId)],
            'product_id' => ['required', Rule::exists('products', 'id')->where('store_id', $storeId)],
            'quantity' => ['required', 'integer', 'min:1', 'max:100000'],
            'unit_cost' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($data, $storeId) {
            $now = now();
            $product = DB::table('products')->where('store_id', $storeId)
                ->where('id', $data['product_id'])->lockForUpdate()->first();
            abort_unless($product, 404);
            $before = (int) $product->stock;
            $qty = (int) $data['quantity'];
            $after = $before + $qty;
            $ref = 'PO-'.now()->format('ymdHis').'-'.strtoupper(Str::random(4));
            $total = $qty * (float) $data['unit_cost'];
            $purchase = DB::table('purchases')->insertGetId([
                'store_id' => $storeId, 'reference' => $ref, 'supplier_id' => $data['supplier_id'] ?? null,
                'total' => $total, 'status' => 'received', 'notes' => $data['notes'] ?? null,
                'purchased_at' => $now, 'created_at' => $now, 'updated_at' => $now,
            ]);
            DB::table('purchase_items')->insert([
                'store_id' => $storeId, 'purchase_id' => $purchase, 'product_id' => $product->id,
                'quantity' => $qty, 'unit_cost' => $data['unit_cost'], 'line_total' => $total,
                'created_at' => $now, 'updated_at' => $now,
            ]);
            DB::table('products')->where('store_id', $storeId)->where('id', $product->id)
                ->update(['stock' => $after, 'cost_price' => $data['unit_cost'], 'updated_at' => $now]);
            DB::table('stock_movements')->insert([
                'store_id' => $storeId, 'product_id' => $product->id, 'type' => 'purchase',
                'quantity' => $qty, 'stock_before' => $before, 'stock_after' => $after,
                'reference' => $ref, 'notes' => 'Pembelian supplier', 'created_at' => $now, 'updated_at' => $now,
            ]);
        });

        return back()->with('success', 'Pembelian supplier berhasil dicatat dan stok diperbarui.');
    }
}
