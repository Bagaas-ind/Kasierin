<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StoreModuleController extends Controller
{
    public function show(string $module)
    {
        $storeId = request()->user()->store_id;
        abort_unless($storeId, 403, 'Akun belum terhubung ke toko.');
        abort_unless(in_array($module, ['transactions','inventory','reports','customers','suppliers','settings'], true), 404);
        if (in_array($module, ['inventory', 'reports', 'customers', 'suppliers'], true)) {
            abort_unless(request()->user()?->hasRole(['owner', 'admin']), 403, 'Kamu tidak memiliki akses ke modul ini.');
        }

        $data = match ($module) {
            'transactions' => ['rows' => DB::table('sales')->where('store_id', $storeId)
                ->when(!request()->user()->hasRole(['owner', 'admin']), fn ($query) => $query->where('cashier_id', request()->user()->id))
                ->latest('sold_at')->paginate(25)],
            'inventory' => [
                'rows' => DB::table('products')->where('store_id', $storeId)->orderBy('name')->paginate(30),
                'lowStock' => DB::table('products')->where('store_id', $storeId)->where('is_active',true)->whereColumn('stock','<=','minimum_stock')->count(),
                'movements' => DB::table('stock_movements')->where('stock_movements.store_id', $storeId)->join('products', function ($join) use ($storeId) { $join->on('products.id','=','stock_movements.product_id')->where('products.store_id', $storeId); })->select('stock_movements.*','products.name as product_name')->latest('stock_movements.created_at')->limit(15)->get(),
            ],
            'reports' => [
                'salesTotal' => DB::table('sales')->where('store_id', $storeId)->where('status','completed')->sum('total'),
                'transactionCount' => DB::table('sales')->where('store_id', $storeId)->where('status','completed')->count(),
                'itemsSold' => DB::table('sale_items')->join('sales','sales.id','=','sale_items.sale_id')->where('sales.store_id', $storeId)->where('sales.status','completed')->sum('sale_items.quantity'),
                'bestSellers' => DB::table('sale_items')->join('sales','sales.id','=','sale_items.sale_id')->where('sales.store_id', $storeId)->where('sales.status','completed')->select('product_name',DB::raw('SUM(quantity) as qty'),DB::raw('SUM(line_total) as revenue'))->groupBy('product_name')->orderByDesc('qty')->limit(10)->get(),
                'daily' => DB::table('sales')->where('store_id', $storeId)->selectRaw('DATE(sold_at) as day, SUM(total) as revenue, COUNT(*) as count')->where('status','completed')->where('sold_at','>=',now()->subDays(6)->startOfDay())->groupByRaw('DATE(sold_at)')->orderBy('day')->get(),
            ],
            'customers' => ['rows' => DB::table('customers')->where('store_id', $storeId)->latest()->paginate(25)],
            'suppliers' => ['rows' => DB::table('suppliers')->where('store_id', $storeId)->latest()->paginate(25)],
            'settings' => request()->user()->hasRole('owner')
                ? ['teamMembers' => User::where('store_id', $storeId)->orderBy('role')->orderBy('name')->get()]\n                : [],
        };
        return view('modules.show', ['module'=>$module, ...$data]);
    }

    public function exportReport()
    {
        $storeId = request()->user()->store_id;
        abort_unless($storeId, 403, 'Akun belum terhubung ke toko.');
        $rows = DB::table('sales')->where('store_id', $storeId)
            ->where('status', 'completed')
            ->orderBy('sold_at')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Penjualan');

        $headers = ['Invoice', 'Pelanggan', 'Metode Pembayaran', 'Subtotal', 'Diskon', 'Total', 'Dibayar', 'Kembalian', 'Waktu'];
        $sheet->fromArray($headers, null, 'A1');

        $rowNumber = 2;
        foreach ($rows as $sale) {
            $sheet->fromArray([
                $sale->invoice_number,
                $sale->customer_name ?: 'Pelanggan umum',
                $sale->payment_method,
                (float) $sale->subtotal,
                (float) $sale->discount,
                (float) $sale->total,
                (float) $sale->paid_amount,
                (float) $sale->change_amount,
                Date::PHPToExcel(\Carbon\Carbon::parse($sale->sold_at)),
            ], null, 'A' . $rowNumber);
            $rowNumber++;
        }

        $lastRow = max(1, $rowNumber - 1);
        $sheet->getStyle('A1:I1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '263449']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(26);
        $sheet->freezePane('A2');
        $sheet->setAutoFilter('A1:I' . $lastRow);

        foreach (['A' => 22, 'B' => 24, 'C' => 22, 'D' => 16, 'E' => 16, 'F' => 16, 'G' => 16, 'H' => 16, 'I' => 22] as $column => $width) {
            $sheet->getColumnDimension($column)->setWidth($width);
        }

        if ($lastRow >= 2) {
            $sheet->getStyle('D2:H' . $lastRow)->getNumberFormat()->setFormatCode('"Rp" #,##0');
            $sheet->getStyle('I2:I' . $lastRow)->getNumberFormat()->setFormatCode('dd/mm/yyyy hh:mm');
            $sheet->getStyle('A1:I' . $lastRow)->getBorders()->getBottom()->setBorderStyle(Border::BORDER_HAIR);
        }

        $filename = 'kasierin-laporan-penjualan-' . now()->format('Ymd-His') . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
            $spreadsheet->disconnectWorksheets();
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0, no-cache, must-revalidate',
        ]);
    }

    public function save(Request $request, string $module)
    {
        $storeId = $request->user()->store_id;
        abort_unless($storeId, 403, 'Akun belum terhubung ke toko.');
        abort_unless(in_array($module, ['inventory','customers','suppliers','settings'], true), 404);

        if (in_array($module, ['inventory', 'customers', 'suppliers'], true)) {
            abort_unless($request->user()?->hasRole(['owner', 'admin']), 403, 'Kamu tidak memiliki akses untuk mengubah modul ini.');
        }
        if ($module === 'customers') {
            $data=$request->validate(['name'=>'required|string|max:150','phone'=>'nullable|string|max:30','notes'=>'nullable|string']);
            DB::table('customers')->insert([...$data,'store_id'=>$storeId,'created_at'=>now(),'updated_at'=>now()]);
            return back()->with('success','Pelanggan berhasil ditambahkan.');
        }
        if ($module === 'suppliers') {
            $data=$request->validate(['name'=>'required|string|max:150','phone'=>'nullable|string|max:30','email'=>'nullable|email|max:255','address'=>'nullable|string']);
            DB::table('suppliers')->insert([...$data,'store_id'=>$storeId,'created_at'=>now(),'updated_at'=>now()]);
            return back()->with('success','Supplier berhasil ditambahkan.');
        }
        if ($module === 'inventory') {
            $data=$request->validate(['product_id'=>['required', Rule::exists('products','id')->where('store_id',$storeId)],'type'=>['required',Rule::in(['in','out'])],'quantity'=>'required|integer|min:1|max:100000','notes'=>'nullable|string|max:500']);
            DB::transaction(function () use ($data, $storeId) {
                $product=DB::table('products')->where('store_id',$storeId)->where('id',$data['product_id'])->lockForUpdate()->first();
                $before=(int)$product->stock;
                $after=$data['type']==='in' ? $before+(int)$data['quantity'] : $before-(int)$data['quantity'];
                if($after<0) throw ValidationException::withMessages(['quantity'=>'Stok tidak mencukupi.']);
                DB::table('products')->where('store_id',$storeId)->where('id',$product->id)->update(['stock'=>$after,'updated_at'=>now()]);
                DB::table('stock_movements')->insert(['store_id'=>$storeId,'product_id'=>$product->id,'type'=>$data['type'],'quantity'=>(int)$data['quantity'],'stock_before'=>$before,'stock_after'=>$after,'reference'=>'MANUAL','notes'=>$data['notes']??null,'created_at'=>now(),'updated_at'=>now()]);
            });
            return back()->with('success','Stok berhasil diperbarui dan riwayatnya dicatat.');
        }
        $data=$request->validate(['name'=>'required|string|max:255','email'=>['required','email','max:255',Rule::unique('users','email')->ignore($request->user()->id)]]);
        $request->user()->update($data);
        return back()->with('success','Profil akun berhasil diperbarui.');
    }
}
