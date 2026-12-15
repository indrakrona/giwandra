<?php

namespace App\Models;

use App\Support\PageCache;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $guarded = [];

    protected $casts = ['gallery' => 'array', 'is_published' => 'boolean'];

    protected static function booted(): void
    {
        static::saved(fn () => PageCache::flush());
        static::deleted(fn () => PageCache::flush());
    }

    public function scopePublished($q)
    {
        return $q->where('is_published', true)->orderBy('sort_order')->orderBy('name');
    }

    /** Paragraphs of the body, for the company page. */
    public function paragraphs(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\n\s*\n/', strip_tags((string) $this->body)))));
    }

    public function isPlaceholder(): bool
    {
        return str_starts_with((string) $this->sector, '[');
    }
}
