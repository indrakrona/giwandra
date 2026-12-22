<?php

use App\Models\Company;
use App\Models\Media;
use App\Models\Page;
use App\Support\PageCache;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /** Add diPantau (dipantau.com) to the portfolio, its media to the library and its row to the Approach platform table. */
    public function up(): void
    {
        if (! Company::query()->exists()) {
            return; // fresh install: the seeder adds it with everything else
        }
        $c = collect(require database_path('seeders/content/portfolio.php'))->firstWhere('slug', 'dipantau');
        if ($c && ! Company::where('slug', 'dipantau')->exists()) {
            Company::create([
                'name' => $c['name'],
                'slug' => $c['slug'],
                'sector' => $c['sector'],
                'founded' => $c['founded'],
                'legal_name' => $c['legal_name'],
                'address' => $c['address'],
                'website_url' => $c['url'],
                'summary' => $c['summary'],
                'body' => implode("\n\n", $c['body']),
                'role' => $c['role'],
                'logo' => $c['logo'],
                'logo_text' => null,
                'cover' => $c['cover'],
                'cover_position' => 'center',
                'gallery' => $c['gallery'],
                'sort_order' => (int) Company::max('sort_order') + 1,
                'is_published' => true,
            ]);
        }

        $files = [
            'images/covers/dipantau.jpg' => 'diPantau cover: pulse line and uptime bars on dark navy',
            'images/logos/dipantau-white.svg' => 'diPantau logo, white version',
            'images/logos/dipantau-color.svg' => 'diPantau logo, colour version',
            'images/portfolio/dipantau-landing.jpg' => 'diPantau.com home page',
            'images/portfolio/dipantau-status-card.jpg' => 'diPantau live status card with an outage alert',
            'images/portfolio/dipantau-features.jpg' => 'diPantau features: uptime, alerts, SSL and defacement checks',
            'images/portfolio/dipantau-brand.jpg' => 'diPantau brand image with its pulse-line supergraphic',
        ];
        foreach ($files as $path => $alt) {
            if (! Media::where('path', $path)->exists() && is_file(public_path($path))) {
                (new Media([
                    'path' => $path,
                    'name' => basename($path),
                    'folder' => explode('/', $path)[1],
                    'alt' => $alt,
                ]))->fillFileDetails()->save();
            }
        }

        $approach = Page::where('slug', 'approach')->first();
        if ($approach) {
            $blocks = $approach->blocks ?? [];
            foreach ($blocks as $i => $block) {
                if (($block['type'] ?? null) === 'split_list' && ($block['data']['style'] ?? null) === 'table'
                    && ! collect($block['data']['items'] ?? [])->contains(fn ($r) => ($r['title'] ?? '') === 'diPantau')) {
                    $blocks[$i]['data']['items'][] = ['title' => 'diPantau', 'text' => 'Website uptime monitoring and outage alerts'];
                }
            }
            $approach->blocks = $blocks;
            $approach->save();
        }

        PageCache::flush();
    }

    public function down(): void
    {
    }
};
