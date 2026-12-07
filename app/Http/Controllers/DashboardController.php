<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $storeId = request()->user()->store_id;
        abort_unless($storeId, 403, 'Akun belum terhubung ke toko.');

        $today = now()->startOfDay();
        $sales = DB::table('sales')->where('store_id', $storeId);
        $salesToday = (clone $sales)->where('status', 'completed')->where('sold_at', '>=', $today)->sum('total');
        $transactionsToday = (clone $sales)->where('status', 'completed')->where('sold_at', '>=', $today)->count();
        $itemsToday = DB::table('sale_items')->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->where('sales.store_id', $storeId)->where('sales.status', 'completed')
            ->where('sales.sold_at', '>=', $today)->sum('sale_items.quantity');
        $lowStock = DB::table('products')->where('store_id', $storeId)->where('is_active', true)
            ->whereColumn('stock', '<=', 'minimum_stock')->count();
        $weekly = DB::table('sales')->selectRaw('DATE(sold_at) as day, SUM(total) as revenue')
            ->where('store_id', $storeId)->where('status', 'completed')
            ->where('sold_at', '>=', now()->subDays(6)->startOfDay())
            ->groupByRaw('DATE(sold_at)')->orderBy('day')->get();
        $weeklyTotal = (float) $weekly->sum('revenue');
        $payments = DB::table('sales')->select('payment_method', DB::raw('COUNT(*) as count'))
            ->where('store_id', $storeId)->where('status', 'completed')
            ->where('sold_at', '>=', $today)->groupBy('payment_method')->get();
        $recentSales = DB::table('sales')->where('store_id', $storeId)
            ->where('status', 'completed')->latest('sold_at')->limit(6)->get();

        return view('dashboard', compact('salesToday', 'transactionsToday', 'itemsToday', 'lowStock', 'weekly', 'weeklyTotal', 'payments', 'recentSales'));
    }
}
