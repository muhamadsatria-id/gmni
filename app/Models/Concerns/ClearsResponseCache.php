<?php

namespace App\Models\Concerns;

use Spatie\ResponseCache\Facades\ResponseCache;
use Throwable;

trait ClearsResponseCache
{
    public static function bootClearsResponseCache(): void
    {
        $clear = static function (): void {
            if (! config('responsecache.enabled', true)) {
                return;
            }

            try {
                ResponseCache::clear();
            } catch (Throwable) {
                // Cache invalidation should never block CRUD operations.
            }
        };

        static::saved($clear);
        static::deleted($clear);

        if (method_exists(static::class, 'restored')) {
            static::restored($clear);
        }

        if (method_exists(static::class, 'forceDeleted')) {
            static::forceDeleted($clear);
        }
    }
}
