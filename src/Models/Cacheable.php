<?php

namespace CasaPublicadoraBrasileira\PortalUtils\Models;

use Closure;
use Illuminate\Database\Eloquent\ModelNotFoundException;

trait Cacheable
{
    public static function cached(int|string $key, ?Closure $findModel = null): ?static
    {
        $findModel ??= fn () => static::find($key);
        $attributes = cache()->tags([static::CACHE_KEY])->remember(
            self::cacheKeyOf($key),
            now()->addDays(static::cacheDays()),
            fn () => $findModel()?->getAttributes()
        );

        return $attributes ? (new static())->setRawAttributes($attributes, true) : null;
    }

    public static function cachedOrFail(int|string $key, ?Closure $findModel = null): static
    {
        return static::cached($key, $findModel) ?? throw (new ModelNotFoundException())->setModel(static::class, [$key]);
    }

    public static function clearCached(int|string|null $key = null)
    {
        $cache = cache()->tags([static::CACHE_KEY]);

        if ($key) {
            $cache->forget(self::cacheKeyOf($key));

            return;
        }

        $cache->flush();
    }

    protected static function cacheDays(): int
    {
        return 7;
    }

    private static function cacheKeyOf(int|string $key): string
    {
        return strtolower(static::CACHE_KEY) . "_{$key}";
    }
}
