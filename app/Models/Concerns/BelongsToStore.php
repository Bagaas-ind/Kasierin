<?php

namespace App\Models\Concerns;

use App\Models\Store;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait BelongsToStore
{
    protected static function bootBelongsToStore(): void
    {
        static::addGlobalScope('store', function (Builder $builder): void {
            // Avoid resolving the session user recursively while User is loading.
            if (! Auth::hasUser()) {
                return;
            }

            $storeId = Auth::user()?->store_id;

            if ($storeId) {
                $builder->where($builder->getModel()->qualifyColumn('store_id'), $storeId);
            }
        });

        static::creating(function ($model): void {
            if ($model->store_id) {
                return;
            }

            // Public registration can create a user before any session user exists.
            $storeId = Auth::hasUser()
                ? Auth::user()?->store_id
                : null;

            $storeId ??= Store::query()
                ->where('slug', 'toko-utama-legacy')
                ->value('id');

            if ($storeId) {
                $model->store_id = $storeId;
            }
        });
    }
}
