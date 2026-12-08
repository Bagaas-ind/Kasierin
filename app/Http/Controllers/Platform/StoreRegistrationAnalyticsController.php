<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\View\View;

class StoreRegistrationAnalyticsController extends Controller
{
    public function __invoke(): View
    {
        // Access is enforced by EnsureFounderSession before this controller runs.
        // The founder has no tenant account, so platform queries intentionally span all stores.
        $registeredStores = fn () => Store::query()
            ->where('slug', '!=', 'toko-utama-legacy')
            ->whereHas('users', fn ($query) => $query
                ->withoutGlobalScope('store')
                ->where('role', 'owner'));

        $totalStores = $registeredStores()->count();
        $storesToday = $registeredStores()
            ->whereDate('created_at', today())
            ->count();
        $storesThisMonth = $registeredStores()
            ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->count();

        $stores = $registeredStores()
            ->with(['users' => fn ($query) => $query
                ->withoutGlobalScope('store')
                ->where('role', 'owner')
                ->select('id', 'store_id', 'name', 'email')])
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('platform.store-registrations', compact(
            'totalStores',
            'storesToday',
            'storesThisMonth',
            'stores'
        ));
    }
}
