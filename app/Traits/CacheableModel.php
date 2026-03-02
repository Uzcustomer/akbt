<?php

namespace App\Traits;

use Illuminate\Support\Facades\Cache;

trait CacheableModel
{
    /**
     * Get cache key for the model
     */
    public static function cacheKey(): string
    {
        return 'cache:' . static::class;
    }

    /**
     * Get cached data
     */
    public static function getCache($callback = null)
    {
        return Cache::rememberForever(static::cacheKey(), function () use ($callback) {
            if ($callback) {
                $current_user = auth()->user(); // ✅ user ni olish
                return $callback($current_user); // ✅ argument bilan chaqirish
            }

            return static::all();
        });
    }

    /**
     * Clear model cache
     */
    public static function clearCache()
    {
        Cache::forget(static::cacheKey());
    }

    /**
     * Boot trait to automatically clear cache on save/delete
     */
    protected static function bootCacheableModel()
    {
        static::saved(function ($model) {
            $model::clearCache();
        });

        static::deleted(function ($model) {
            $model::clearCache();
        });
    }
}
