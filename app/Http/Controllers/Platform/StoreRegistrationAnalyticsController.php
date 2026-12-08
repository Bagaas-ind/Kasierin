<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoreRegistrationAnalyticsController extends Controller
{
    public function __invoke(Request $request): View
    {
        $superAdminEmail = mb_strtolower(trim((string) config('kasierin.superadmin_email')));
        $authenticatedEmail = mb_strtolower(trim((string) $request->user()->email));

        abort_unless(
            $superAdminEmail !== '' && hash_equals($superAdminEmail, $authenticatedEmail),
            404
        );

        // Platform analytics must see all tenants, bypassing the authenticated
        // platform owner's normal tenant scope only for these guarded queries.
        $registeredStores = fn () => Store::query()
            ->where('slug', '!=', 'toko-utama-legacy')
            ->whereHas('users', fn ($query) => $query
                ->withoutGlobalScope('store')
                ->where('role', 'owner')
                ->where('email', '!=', $superAdminEmail));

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
