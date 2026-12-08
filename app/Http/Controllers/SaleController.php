<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\QueryException;

class SaleController extends Controller
{
    public function receipt(Sale $sale)
    {
        abort_unless(
            request()->user()->hasRole(['owner', 'admin']) || (int) $sale->cashier_id === (int) request()->user()->id,
            403,
            'Kamu tidak memiliki akses ke struk transaksi ini.'
        );

        $sale->load('items');

        return view('sales.receipt', compact('sale'));
    }

    public function refund(Request $request, Sale $sale)
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:500']]);

        DB::transaction(function () use ($sale, $data, $request) {
            // Lock the sale row so two concurrent refund requests cannot restore stock twice.
            $lockedSale = Sale::whereKey($sale->id)->lockForUpdate()->firstOrFail();

            if ($lockedSale->status !== 'completed') {
                throw ValidationException::withMessages([
                    'refund' => 'Transaksi ini sudah tidak dapat direfund.',
                ]);
            }

            $lockedSale->load('items');

            foreach ($lockedSale->items as $item) {
                if (!$item->product_id) {
                    continue;
                }

                $product = Product::whereKey($item->product_id)->lockForUpdate()->first();

                if (!$product) {
                    continue;
                }

                $before = (int) $product->stock;
                $after = $before + (int) $item->quantity;

                $product->update(['stock' => $after]);

                DB::table('stock_movements')->insert([
                    'store_id' => $request->user()->store_id,
                    'product_id' => $product->id,
                    'type' => 'refund',
                    'quantity' => (int) $item->quantity,
                    'stock_before' => $before,
                    'stock_after' => $after,
                    'reference' => $lockedSale->invoice_number,
                    'notes' => 'Refund: '.$data['reason'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $lockedSale->update([
                'status' => 'refunded',
                'refunded_at' => now(),
                'refunded_by' => $request->user()->id,
                'refund_reason' => $data['reason'],
            ]);
        });

        return back()->with('success', 'Transaksi berhasil direfund dan stok dikembalikan.');
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'customer_name' => ['nullable','string','max:150'],
            'customer_phone' => ['nullable','string','max:30'],
            'payment_method' => ['required', Rule::in(['Tunai','QRIS','Transfer','Debit'])],
            'paid_amount' => ['required','integer','min:0','max:999999999999'],
            'client_request_id' => ['nullable', 'uuid'],
            'discount' => ['nullable','integer','min:0','max:999999999999'],
            'items' => ['required','array','min:1','max:100'],
            'items.*.product_id' => ['required','integer','distinct', Rule::exists('products', 'id')->where('store_id', $request->user()->store_id)],
            'items.*.quantity' => ['required','integer','min:1','max:100000'],
        ]);

        $storeId = (int) $request->user()->store_id;
        abort_unless($storeId > 0, 403, 'Akun belum terhubung ke toko.');

        if (! empty($data['client_request_id'])) {
            $existing = Sale::where('store_id', $storeId)
                ->where('client_request_id', $data['client_request_id'])
                ->with('items')->first();

            if ($existing) {
                abort_if((int) $existing->cashier_id !== (int) $request->user()->id, 409, 'ID transaksi ini sudah digunakan oleh kasir lain.');
                return $this->saleResponse($existing, false);
            }
        }

        try {
            $sale = DB::transaction(function () use ($data, $storeId) {
            if (! empty($data['client_request_id'])) {
                $existing = Sale::where('store_id', $storeId)
                    ->where('client_request_id', $data['client_request_id'])
                    ->lockForUpdate()->with('items')->first();

                if ($existing) {
                    abort_if((int) $existing->cashier_id !== (int) request()->user()->id, 409, 'ID transaksi ini sudah digunakan oleh kasir lain.');
                    return $existing;
                }
            }
            $lines = [];
            $subtotal = 0;
            $items = $data['items'];
            usort($items, fn (array $left, array $right) => $left['product_id'] <=> $right['product_id']);
            foreach ($items as $item) {
                $product = Product::whereKey($item['product_id'])->lockForUpdate()->firstOrFail();
                if (!$product->is_active) {
                    throw ValidationException::withMessages(['items' => "Produk {$product->name} sudah tidak aktif."]);
                }
                $qty = (int) $item['quantity'];
                if ($product->stock < $qty) {
                    throw ValidationException::withMessages(['items' => "Stok {$product->name} tidak mencukupi. Tersedia {$product->stock}."]);
                }
                $price = (int) round((float) $product->selling_price);
                $lineTotal = $price * $qty;
                $subtotal += $lineTotal;
                $lines[] = ['product'=>$product,'quantity'=>$qty,'price'=>$price,'line_total'=>$lineTotal,'before'=>(int)$product->stock];
            }

            $discount = min((int)($data['discount'] ?? 0), $subtotal);
            $total = $subtotal - $discount;
            $paid = (int) $data['paid_amount'];
            if ($paid < $total) {
                throw ValidationException::withMessages(['paid_amount' => 'Uang yang diterima belum mencukupi total transaksi.']);
            }

            $now = now();
            $sale = Sale::create([
                'store_id' => $storeId,
                'client_request_id' => $data['client_request_id'] ?? null,
                'invoice_number' => 'KSR-'.$now->format('ymdHis').'-'.strtoupper(bin2hex(random_bytes(3))),
                'cashier_id' => request()->user()->id,
                'customer_name' => ($data['customer_name'] ?? null) ?: 'Pelanggan umum',
                'customer_phone' => ($data['customer_phone'] ?? null) ?: null,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
                'payment_method' => $data['payment_method'],
                'paid_amount' => $paid,
                'change_amount' => $paid - $total,
                'status' => 'completed',
                'sold_at' => $now,
            ]);

            foreach ($lines as $line) {
                $product = $line['product'];
                $after = $line['before'] - $line['quantity'];
                $sale->items()->create([
                    'store_id' => request()->user()->store_id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $line['quantity'],
                    'unit_price' => $line['price'],
                    'cost_price' => $product->cost_price,
                    'line_total' => $line['line_total'],
                ]);
                $product->update(['stock' => $after]);
                DB::table('stock_movements')->insert([
                    'store_id'=>request()->user()->store_id,'product_id'=>$product->id,'type'=>'sale','quantity'=>-$line['quantity'],
                    'stock_before'=>$line['before'],'stock_after'=>$after,
                    'reference'=>$sale->invoice_number,'notes'=>'Penjualan POS',
                    'created_at'=>$now,'updated_at'=>$now,
                ]);
            }
            return $sale->load('items');
            });
        } catch (QueryException $exception) {
            // A concurrent retry may win the unique (store_id, client_request_id) race.
            if (empty($data['client_request_id'])) {
                throw $exception;
            }

            $sale = Sale::where('store_id', $storeId)
                ->where('client_request_id', $data['client_request_id'])
                ->with('items')->first();

            if (! $sale) {
                throw $exception;
            }
            abort_if((int) $sale->cashier_id !== (int) $request->user()->id, 409, 'ID transaksi ini sudah digunakan oleh kasir lain.');

            return $this->saleResponse($sale, false);
        }

        return $this->saleResponse($sale, true);
    }

    private function saleResponse(Sale $sale, bool $created): JsonResponse
    {
        return response()->json([
            'message' => $created ? 'Transaksi berhasil disimpan.' : 'Transaksi ini sudah pernah diterima.',
            'sale' => [
                'id'=>$sale->id,'invoice_number'=>$sale->invoice_number,'receipt_url'=>route('sales.receipt',$sale),
                'customer_name'=>$sale->customer_name,'subtotal'=>(int)$sale->subtotal,
                'discount'=>(int)$sale->discount,'total'=>(int)$sale->total,
                'payment_method'=>$sale->payment_method,'paid_amount'=>(int)$sale->paid_amount,
                'change_amount'=>(int)$sale->change_amount,'sold_at'=>$sale->sold_at->format('d/m/Y H:i'),
                'items'=>$sale->items,
            ],
        ], $created ? 201 : 200);
    }
}
