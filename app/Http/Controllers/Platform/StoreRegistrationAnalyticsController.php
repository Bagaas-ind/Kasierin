<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StoreRegistrationAnalyticsController extends Controller
{
    public function __invoke(): View
    {
        // Founder queries intentionally span tenants; the legacy seed store is not a customer.
        $tenantStoreIds = DB::table('stores')->where('slug', '!=', 'toko-utama-legacy')->select('id');
        $registeredStores = fn () => Store::query()
            ->where('slug', '!=', 'toko-utama-legacy')
            ->whereHas('users', fn ($query) => $query->withoutGlobalScope('store')->where('role', 'owner'));

        $totalStores = $registeredStores()->count();
        $storesToday = $registeredStores()->whereDate('stores.created_at', today())->count();
        $storesThisMonth = $registeredStores()->whereBetween('stores.created_at', [now()->startOfMonth(), now()->endOfMonth()])->count();
        $activeStores = $registeredStores()->where('is_active', true)->count();
        $inactiveStores = $registeredStores()->where('is_active', false)->count();

        $users = fn () => DB::table('users')->whereIn('store_id', $tenantStoreIds);
        $totalUsers = $users()->count();
        $activeUsers = $users()->where('is_active', true)->count();
        $ownerCount = $users()->where('role', 'owner')->count();
        $staffCount = $users()->whereIn('role', ['admin', 'kasir'])->count();

        $sales = fn () => DB::table('sales')->whereIn('store_id', $tenantStoreIds)->where('status', 'completed')->whereNull('refunded_at');
        $totalTransactions = $sales()->count();
        $salesToday = $sales()->whereDate('sold_at', today())->count();
        $salesThisMonth = $sales()->whereBetween('sold_at', [now()->startOfMonth(), now()->endOfMonth()])->count();
        $revenueToday = $sales()->whereDate('sold_at', today())->sum('total');
        $revenueThisMonth = $sales()->whereBetween('sold_at', [now()->startOfMonth(), now()->endOfMonth()])->sum('total');
        $revenueAllTime = $sales()->sum('total');

        $products = fn () => DB::table('products')->whereIn('store_id', $tenantStoreIds);
        $totalProducts = $products()->count();
        $lowStockProducts = $products()->where('is_active', true)->whereColumn('stock', '<=', 'minimum_stock')->count();

        $stores = $registeredStores()
            ->with(['users' => fn ($query) => $query->withoutGlobalScope('store')->where('role', 'owner')->select('id', 'store_id', 'name', 'email')])
            ->latest('stores.created_at')->paginate(10)->withQueryString();

        $recentSales = DB::table('sales')
            ->join('stores', 'stores.id', '=', 'sales.store_id')
            ->leftJoin('users', 'users.id', '=', 'sales.cashier_id')
            ->whereIn('sales.store_id', $tenantStoreIds)
            ->where('sales.status', 'completed')->whereNull('sales.refunded_at')
            ->orderByDesc('sales.sold_at')->limit(8)
            ->get(['sales.invoice_number', 'sales.total', 'sales.payment_method', 'sales.sold_at', 'stores.name as store_name', 'users.name as cashier_name']);

        $monthlyRegistrations = collect(range(5, 0))->map(function (int $offset) use ($registeredStores) {
            $month = now()->startOfMonth()->subMonths($offset);
            return ['label' => $month->translatedFormat('M'), 'count' => $registeredStores()->whereBetween('stores.created_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])->count()];
        });
        $maxRegistrations = max(1, (int) $monthlyRegistrations->max('count'));

        $monthlySales = collect(range(5, 0))->map(function (int $offset) use ($sales) {
            $month = now()->startOfMonth()->subMonths($offset);
            return ['label' => $month->translatedFormat('M'), 'total' => (float) $sales()->whereBetween('sold_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])->sum('total')];
        });
        $maxMonthlySales = max(1, (float) $monthlySales->max('total'));

        return view('platform.store-registrations', compact(
            'totalStores', 'storesToday', 'storesThisMonth', 'activeStores', 'inactiveStores',
            'totalUsers', 'activeUsers', 'ownerCount', 'staffCount', 'totalTransactions',
            'salesToday', 'salesThisMonth', 'revenueToday', 'revenueThisMonth', 'revenueAllTime',
            'totalProducts', 'lowStockProducts', 'stores', 'recentSales', 'monthlyRegistrations',
            'maxRegistrations', 'monthlySales', 'maxMonthlySales'
        ));
    }
}
