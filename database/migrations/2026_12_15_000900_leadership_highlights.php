<?php

use App\Models\Page;
use App\Support\PageCache;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /** About > Leadership: Indra's three highlights, as supplied by him. */
    public function up(): void
    {
        $about = Page::where('slug', 'about')->first();
        if (! $about) {
            return;
        }
        $blocks = $about->blocks ?? [];
        foreach ($blocks as $i => $block) {
            if (($block['type'] ?? null) !== 'team') {
                continue;
            }
            foreach ($block['data']['people'] ?? [] as $j => $person) {
                if (($person['name'] ?? null) === 'Indra Jaya') {
                    $blocks[$i]['data']['people'][$j]['highlights'] = [
                        ['value' => '15+ Years', 'label' => 'Serial Entrepreneur'],
                        ['value' => 'Univ. Indonesia', 'label' => 'German Studies Graduate'],
                        ['value' => 'Kadin Indonesia', 'label' => 'Active Committee'],
                    ];
                }
            }
        }
        $about->blocks = $blocks;
        $about->save();
        PageCache::flush();
    }

    public function down(): void
    {
    }
};
