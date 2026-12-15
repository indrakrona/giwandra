<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /** Laptop fit: home portfolio preview in one row of four, About values in one row of five. */
    public function up(): void
    {
        $home = Page::where('slug', 'home')->first();
        if (! $home) {
            return;
        }
        $blocks = $home->blocks ?? [];
        foreach ($blocks as $i => $block) {
            if (($block['type'] ?? null) === 'portfolio_grid' && (int) ($block['data']['limit'] ?? 0) === 6) {
                $blocks[$i]['data']['limit'] = 4;
            }
        }
        $home->blocks = $blocks;
        $home->save();

        // About page: the five values in one row.
        $about = Page::where('slug', 'about')->first();
        if ($about) {
            $blocks = $about->blocks ?? [];
            foreach ($blocks as $i => $block) {
                if (($block['type'] ?? null) === 'features' && count($block['data']['items'] ?? []) === 5 && (int) ($block['data']['columns'] ?? 3) === 3) {
                    $blocks[$i]['data']['columns'] = 5;
                }
            }
            $about->blocks = $blocks;
            $about->save();
        }
    }

    public function down(): void
    {
    }
};
