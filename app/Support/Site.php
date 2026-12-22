<?php

namespace App\Support;

use App\Models\Company;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

/** Site-wide data for every view: settings, navigation and footer links. */
class Site
{
    public static function data(): array
    {
        return Cache::remember('site.data.'.PageCache::version(), 3600, function () {
            $s = Setting::all_();

            return [
                'name' => $s['site_name'] ?? 'Giwandra Capital',
                'tagline' => $s['tagline'] ?? '',
                'description' => $s['footer_text'] ?? '',
                'seo_description' => $s['seo_description'] ?? '',
                'title_suffix' => $s['seo_title_suffix'] ?? ' | Giwandra Capital',
                'og_image' => $s['og_image'] ?? null,
                'email' => $s['email'] ?? '',
                'phone' => $s['phone'] ?? '',
                'legal_name' => $s['legal_name'] ?? '',
                'address' => $s['address'] ?? '',
                'linkedin' => $s['linkedin'] ?? '',
                'instagram' => $s['instagram'] ?? '',
                'nav' => Page::where('is_published', true)->where('show_in_nav', true)->orderBy('nav_order')->get(['title', 'slug'])
                    ->map(fn ($p) => ['label' => $p->title, 'url' => url($p->slug), 'slug' => $p->slug])->all(),
                'footer_pages' => Page::where('is_published', true)->where('show_in_nav', false)->where('show_in_footer', true)->orderBy('nav_order')->get(['title', 'slug'])
                    ->map(fn ($p) => ['label' => $p->title, 'url' => url($p->slug), 'slug' => $p->slug])->all(),
                'companies' => Company::published()->get(['name', 'slug', 'sector'])->reject(fn ($c) => $c->isPlaceholder())
                    ->map(fn ($c) => ['name' => $c->name, 'url' => route('portfolio.show', $c->slug)])->values()->all(),
                'settings' => $s,
            ];
        });
    }
}
