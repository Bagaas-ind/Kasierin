<?php

namespace App\\Models\\Concerns;

use App\\Models\\Store;
use Illuminate\\Database\\Eloquent\\Builder;
use Illuminate\\Support\\Facades\\Auth;

trait BelongsToStore
{
    protected static function bootBelongsToStore(): void
    {
        static::addGlobalScope('store', function (Builder $builder): void {
            // Do not resolve Auth::user() while the User model itself is being
            // loaded from the session; that would recursively query User forever.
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

            // A new User may be created before a session user exists (public
            // registration). Never trigger session-user resolution from here.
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
