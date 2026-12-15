<?php

namespace App\Support;

use App\Models\Company;
use App\Models\Post;

/** Turns models into the arrays the card components draw. */
class Cards
{
    public static function company(Company $c): array
    {
        return [
            'slug' => $c->slug,
            'name' => $c->name,
            'sector' => $c->sector,
            'summary' => $c->summary,
            'logo' => $c->logo,
            'logo_text' => $c->logo_text,
            'cover' => $c->cover,
            'cover_position' => $c->cover_position ?: 'center',
        ];
    }

    public static function post(Post $p): array
    {
        return [
            'slug' => $p->slug,
            'title' => $p->title,
            'category' => $p->category,
            'excerpt' => $p->excerpt,
            'image' => $p->image,
            'date' => optional($p->published_at)->toDateString() ?? $p->created_at->toDateString(),
        ];
    }
}
