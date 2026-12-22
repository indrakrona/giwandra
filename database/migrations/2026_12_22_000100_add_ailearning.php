<?php

use App\Models\Company;
use App\Models\Media;
use App\Models\Page;
use App\Support\PageCache;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /** Add ailearning (ailearning.impact.id, by Impact ThinkLab) to the portfolio, its media to the library and its row to the Approach platform table. */
    public function up(): void
    {
        if (! Company::query()->exists()) {
            return; // fresh install: the seeder adds it with everything else
        }
        $c = collect(require database_path('seeders/content/portfolio.php'))->firstWhere('slug', 'ailearning');
        if ($c && ! Company::where('slug', 'ailearning')->exists()) {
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
            'images/covers/ai-learning.jpg' => 'ailearning cover: AILIS radar chart on midnight blue',
            'images/logos/ailearning-white.svg' => 'ailearning by Impact ThinkLab logo, white version',
            'images/logos/ailearning-color.svg' => 'ailearning by Impact ThinkLab logo, colour version',
            'images/portfolio/ai-learning-ailis.jpg' => 'AILIS AI Literacy Score radar chart with six abilities',
            'images/portfolio/ai-learning-tracks.jpg' => 'ailearning tracks for students, teachers and schools',
            'images/portfolio/ai-learning-zydoo-cards.jpg' => 'Participants holding ZYDOO design-thinking cards at the AI Executive Forum',
            'images/portfolio/ai-learning-zydoo-table.jpg' => 'A ZYDOO table discussion at the AI Executive Forum',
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
                    && ! collect($block['data']['items'] ?? [])->contains(fn ($r) => ($r['title'] ?? '') === 'ailearning')) {
                    $blocks[$i]['data']['items'][] = ['title' => 'ailearning', 'text' => 'AI literacy for students, teachers and schools'];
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
