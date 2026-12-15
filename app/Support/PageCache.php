<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

/**
 * Full-page cache for visitors. Any content or settings change bumps the
 * version, which invalidates every cached page at once.
 */
class PageCache
{
    public static function version(): int
    {
        return (int) Cache::get('pagecache.version', 1);
    }

    public static function flush(): void
    {
        Cache::forever('pagecache.version', static::version() + 1);
    }

    public static function key(string $url): string
    {
        return 'page:'.static::version().':'.sha1($url);
    }
}
