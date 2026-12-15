<?php

namespace App\Models;

use App\Support\PageCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $guarded = [];

    protected $casts = ['value' => 'array'];

    /** All settings as a flat array, cached until a setting changes. */
    public static function all_(): array
    {
        return Cache::rememberForever('cms.settings', fn () => static::query()->pluck('value', 'key')->map(fn ($v) => $v['v'] ?? null)->all());
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $v = static::all_()[$key] ?? null;

        return ($v === null || $v === '') ? $default : $v;
    }

    public static function put(array $values): void
    {
        foreach ($values as $key => $value) {
            static::query()->updateOrCreate(['key' => $key], ['value' => ['v' => $value]]);
        }
        Cache::forget('cms.settings');
        PageCache::flush();
    }
}
