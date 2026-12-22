<?php

namespace App\Models;

use App\Support\PageCache;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $guarded = [];

    protected $casts = ['blocks' => 'array', 'is_published' => 'boolean', 'show_in_nav' => 'boolean', 'show_in_footer' => 'boolean', 'noindex' => 'boolean'];

    protected static function booted(): void
    {
        static::saved(fn () => PageCache::flush());
        static::deleted(fn () => PageCache::flush());
    }

    public function url(): string
    {
        return $this->slug === 'home' ? url('/') : url($this->slug);
    }
}
