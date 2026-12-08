<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StoreRegistrationAnalyticsController extends Controller
{
    public function __invoke(): View
    {
        // Founder queries intentionally span tenants; no tenant account is attached to this session.
        $registeredStores = fn () => Store::query()
            ->where('slug', '!=', 'toko-utama-legacy')
            ->whereHas('users', fn ($query) => $query->withoutGlobalScope('store')->where('role', 'owner'));

        $totalStores = $registeredStores()->count();
        $storesToday = $registeredStores()->whereDate('stores.created_at', today())->count();
        $storesThisMonth = $registeredStores()->whereBetween('stores.created_at', [now()->startOfMonth(), now()->endOfMonth()])->count();
        $activeStores = $registeredStores()->where('is_active', true)->count();
        $inactiveStores = $registeredStores()->where('is_active', false)->count();

        $totalUsers = DB::table('users')->whereNotNull('store_id')->count();
        $activeUsers = DB::table('users')->whereNotNull('store_id')->where('is_active', true)->count();
        $ownerCount = DB::table('users')->whereNotNull('store_id')->where('role', 'owner')->count();
        $staffCount = DB::table('users')->whereNotNull('store_id')->whereIn('role', ['admin', 'kasir'])->count();

        $sales = DB::table('sales')->whereNotNull('store_id')->where('status', 'completed')->whereNull('refunded_at');
        $totalTransactions = (clone $sales)->count();
        $salesToday = (clone $sales)->whereDate('sold_at', today())->count();
        $salesThisMonth = (clone $sales)->whereBetween('sold_at', [now()->startOfMonth(), now()->endOfMonth()])->count();
        $revenueToday = (clone $sales)->whereDate('sold_at', today())->sum('total');
        $revenueThisMonth = (clone $sales)->whereBetween('sold_at', [now()->startOfMonth(), now()->endOfMonth()])->sum('total');
        $revenueAllTime = (clone $sales)->sum('total');

        $totalProducts = DB::table('products')->whereNotNull('store_id')->count();
        $lowStockProducts = DB::table('products')->whereNotNull('store_id')->where('is_active', true)->whereColumn('stock', '<=', 'minimum_stock')->count();

        $stores = $registeredStores()
            ->with(['users' => fn ($query) => $query->withoutGlobalScope('store')->where('role', 'owner')->select('id', 'store_id', 'name', 'email')])
            ->latest('stores.created_at')
            ->paginate(10)
            ->withQueryString();

        $recentSales = DB::table('sales')
            ->join('stores', 'stores.id', '=', 'sales.store_id')
            ->leftJoin('users', 'users.id', '=', 'sales.cashier_id')
            ->whereNotNull('sales.store_id')
            ->where('sales.status', 'completed')
            ->whereNull('sales.refunded_at')
            ->orderByDesc('sales.sold_at')
            ->limit(8)
            ->get(['sales.invoice_number', 'sales.total', 'sales.payment_method', 'sales.sold_at', 'stores.name as store_name', 'users.name as cashier_name']);

        $monthlyRegistrations = collect(range(5, 0))->map(function (int $offset) use ($registeredStores) {
            $month = now()->startOfMonth()->subMonths($offset);
            return [
                'label' => $month->translatedFormat('M'),
                'count' => $registeredStores()->whereBetween('stores.created_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])->count(),
            ];
        });
        $maxRegistrations = max(1, (int) $monthlyRegistrations->max('count'));

        $monthlySales = collect(range(5, 0))->map(function (int $offset) {
            $month = now()->startOfMonth()->subMonths($offset);
            return [
                'label' => $month->translatedFormat('M'),
                'total' => (float) DB::table('sales')->whereNotNull('store_id')->where('status', 'completed')
                    ->whereNull('refunded_at')->whereBetween('sold_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])->sum('total'),
            ];
        });
        $maxMonthlySales = max(1, (float) $monthlySales->max('total'));

        return view('platform.store-registrations', compact(
            'totalStores', 'storesToday', 'storesThisMonth', 'activeStores', 'inactiveStores',
            'totalUsers', 'activeUsers', 'ownerCount', 'staffCount',
            'totalTransactions', 'salesToday', 'salesThisMonth', 'revenueToday', 'revenueThisMonth',
            'revenueAllTime', 'totalProducts', 'lowStockProducts', 'stores', 'recentSales',
            'monthlyRegistrations', 'maxRegistrations', 'monthlySales', 'maxMonthlySales'
        ));
    }
}
