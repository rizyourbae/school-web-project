<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

trait ClearsPublicCache
{
    public static function bootClearsPublicCache(): void
    {
        static::saved(function (Model $model): void {
            static::clearPublicCache($model);
        });

        static::deleted(function (Model $model): void {
            static::clearPublicCache($model);
        });
    }

    protected static function clearPublicCache(Model $model): void
    {
        foreach (static::publicCacheKeys($model) as $key) {
            Cache::forget($key);
        }
    }

    /**
     * @return array<int, string>
     */
    protected static function publicCacheKeys(Model $model): array
    {
        return property_exists(static::class, 'cacheKeys')
            ? static::$cacheKeys
            : [];
    }
}
