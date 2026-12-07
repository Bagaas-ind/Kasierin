<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StoreModuleController extends Controller
{
    public function show(string $module)
    {
        abort_unless(in_array($module, ['transactions','inventory','reports','customers','suppliers','settings'], true), 404);
        if (in_array($module, ['inventory', 'reports', 'customers', 'suppliers'], true)) {
            abort_unless(request()->user()?->hasRole(['owner', 'admin']), 403, 'Kamu tidak memiliki akses ke modul ini.');
        }

        $data = match ($module) {
            'transactions' => ['rows' => DB::table('sales')
                ->when(!request()->user()->hasRole(['owner', 'admin']), fn ($query) => $query->where('cashier_id', request()->user()->id))
                ->latest('sold_at')->paginate(25)],
            'inventory' => [
                'rows' => DB::table('products')->orderBy('name')->paginate(30),
                'lowStock' => DB::table('products')->where('is_active',true)->whereColumn('stock','<=','minimum_stock')->count(),
                'movements' => DB::table('stock_movements')->join('products','products.id','=','stock_movements.product_id')->select('stock_movements.*','products.name as product_name')->latest('stock_movements.created_at')->limit(15)->get(),
            ],
            'reports' => [
                'salesTotal' => DB::table('sales')->where('status','completed')->sum('total'),
                'transactionCount' => DB::table('sales')->where('status','completed')->count(),
                'itemsSold' => DB::table('sale_items')->join('sales','sales.id','=','sale_items.sale_id')->where('sales.status','completed')->sum('sale_items.quantity'),
                'bestSellers' => DB::table('sale_items')->join('sales','sales.id','=','sale_items.sale_id')->where('sales.status','completed')->select('product_name',DB::raw('SUM(quantity) as qty'),DB::raw('SUM(line_total) as revenue'))->groupBy('product_name')->orderByDesc('qty')->limit(10)->get(),
                'daily' => DB::table('sales')->selectRaw('DATE(sold_at) as day, SUM(total) as revenue, COUNT(*) as count')->where('status','completed')->where('sold_at','>=',now()->subDays(6)->startOfDay())->groupByRaw('DATE(sold_at)')->orderBy('day')->get(),
            ],
            'customers' => ['rows' => DB::table('customers')->latest()->paginate(25)],
            'suppliers' => ['rows' => DB::table('suppliers')->latest()->paginate(25)],
            'settings' => [],
        };
        return view('modules.show', ['module'=>$module, ...$data]);
    }

    public function exportReport()
    {
        $rows = DB::table('sales')->where('status','completed')->orderBy('sold_at')->get();
        return response()->streamDownload(function() use ($rows) {
            $out=fopen('php://output','w');
            fputcsv($out,['Invoice','Pelanggan','Metode','Subtotal','Diskon','Total','Dibayar','Kembalian','Waktu']);
            foreach($rows as $r) fputcsv($out,[$r->invoice_number,$r->customer_name,$r->payment_method,$r->subtotal,$r->discount,$r->total,$r->paid_amount,$r->change_amount,$r->sold_at]);
            fclose($out);
        },'kasierin-laporan-penjualan-'.now()->format('Ymd-His').'.csv',['Content-Type'=>'text/csv; charset=UTF-8']);
    }

    public function save(Request $request, string $module)
    {
        abort_unless(in_array($module, ['inventory','customers','suppliers','settings'], true), 404);

        if (in_array($module, ['inventory', 'customers', 'suppliers'], true)) {
            abort_unless($request->user()?->hasRole(['owner', 'admin']), 403, 'Kamu tidak memiliki akses untuk mengubah modul ini.');
        }
        if ($module === 'customers') {
            $data=$request->validate(['name'=>'required|string|max:150','phone'=>'nullable|string|max:30','notes'=>'nullable|string']);
            DB::table('customers')->insert([...$data,'created_at'=>now(),'updated_at'=>now()]);
            return back()->with('success','Pelanggan berhasil ditambahkan.');
        }
        if ($module === 'suppliers') {
            $data=$request->validate(['name'=>'required|string|max:150','phone'=>'nullable|string|max:30','email'=>'nullable|email|max:255','address'=>'nullable|string']);
            DB::table('suppliers')->insert([...$data,'created_at'=>now(),'updated_at'=>now()]);
            return back()->with('success','Supplier berhasil ditambahkan.');
        }
        if ($module === 'inventory') {
            $data=$request->validate(['product_id'=>'required|exists:products,id','type'=>['required',Rule::in(['in','out'])],'quantity'=>'required|integer|min:1|max:100000','notes'=>'nullable|string|max:500']);
            DB::transaction(function () use ($data) {
                $product=DB::table('products')->where('id',$data['product_id'])->lockForUpdate()->first();
                $before=(int)$product->stock;
                $after=$data['type']==='in' ? $before+(int)$data['quantity'] : $before-(int)$data['quantity'];
                if($after<0) throw ValidationException::withMessages(['quantity'=>'Stok tidak mencukupi.']);
                DB::table('products')->where('id',$product->id)->update(['stock'=>$after,'updated_at'=>now()]);
                DB::table('stock_movements')->insert(['product_id'=>$product->id,'type'=>$data['type'],'quantity'=>(int)$data['quantity'],'stock_before'=>$before,'stock_after'=>$after,'reference'=>'MANUAL','notes'=>$data['notes']??null,'created_at'=>now(),'updated_at'=>now()]);
            });
            return back()->with('success','Stok berhasil diperbarui dan riwayatnya dicatat.');
        }
        $data=$request->validate(['name'=>'required|string|max:255','email'=>['required','email','max:255',Rule::unique('users','email')->ignore($request->user()->id)]]);
        $request->user()->update($data);
        return back()->with('success','Profil akun berhasil diperbarui.');
    }
}
