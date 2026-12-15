<?php

use App\Models\Page;
use App\Support\PageCache;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * About > Leadership: with one leader, the plural heading read oddly and the bio floated in empty space.
     * Gives the heading singular wording and adds three highlights. Only touches values still at their seeded defaults.
     */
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
            if (($block['data']['title'] ?? null) === 'The people behind the platform.' && count($block['data']['people'] ?? []) === 1) {
                $blocks[$i]['data']['title'] = 'Led by an operator.';
            }
            foreach ($block['data']['people'] ?? [] as $j => $person) {
                if (($person['name'] ?? null) === 'Indra Jaya' && empty($person['highlights'])) {
                    $blocks[$i]['data']['people'][$j]['highlights'] = [
                        ['value' => '2013', 'label' => 'Founded Krona'],
                        ['value' => 'Chair', 'label' => 'Impact ThinkLab'],
                        ['value' => '10+ years', 'label' => 'Building Indonesian companies'],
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
