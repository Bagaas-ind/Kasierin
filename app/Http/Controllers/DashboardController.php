<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = request()->user();
        $storeId = $user->store_id;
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

        $weeklyRows = DB::table('sales')->selectRaw('DATE(sold_at) as day, SUM(total) as revenue')
            ->where('store_id', $storeId)->where('status', 'completed')
            ->where('sold_at', '>=', now()->subDays(6)->startOfDay())
            ->groupByRaw('DATE(sold_at)')->orderBy('day')->get()->keyBy('day');

        $weekly = collect(range(6, 0))->map(function (int $daysAgo) use ($weeklyRows) {
            $date = now()->subDays($daysAgo)->toDateString();
            return [
                'date' => $date,
                'label' => now()->subDays($daysAgo)->locale('id')->translatedFormat('D'),
                'revenue' => (float) ($weeklyRows->get($date)->revenue ?? 0),
            ];
        });
        $weeklyTotal = (float) $weekly->sum('revenue');
        $maxDailyRevenue = max(1, (float) $weekly->max('revenue'));

        $payments = DB::table('sales')->select('payment_method', DB::raw('COUNT(*) as count'))
            ->where('store_id', $storeId)->where('status', 'completed')
            ->where('sold_at', '>=', $today)->groupBy('payment_method')->get();
        $paymentTotal = (int) $payments->sum('count');
        $paymentBreakdown = $payments->map(function ($payment) use ($paymentTotal) {
            $payment->percentage = $paymentTotal > 0 ? (int) round($payment->count / $paymentTotal * 100) : 0;
            return $payment;
        });

        $recentSales = DB::table('sales')->where('store_id', $storeId)
            ->where('status', 'completed')->latest('sold_at')->limit(6)->get();
        $storeName = $user->store?->name ?? 'Toko Anda';

        return view('dashboard', compact(
            'salesToday', 'transactionsToday', 'itemsToday', 'lowStock',
            'weekly', 'weeklyTotal', 'maxDailyRevenue', 'paymentBreakdown',
            'paymentTotal', 'recentSales', 'storeName'
        ));
    }
}
