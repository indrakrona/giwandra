<?php

use App\Models\Page;
use App\Support\PageCache;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * One-person companies: a page outside the main menu (linked from the footer) and a "On our radar"
     * spotlight on the home page, before Insights. Adds pages.show_in_footer for footer-only links.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('pages', 'show_in_footer')) {
            Schema::table('pages', fn (Blueprint $t) => $t->boolean('show_in_footer')->default(false)->after('show_in_nav'));
        }

        if (! Page::query()->exists()) {
            return; // fresh install: the seeder adds the page and the home section
        }

        $opc = require database_path('seeders/content/opc.php');

        if (! Page::where('slug', 'one-person-companies')->exists()) {
            Page::create([
                'slug' => 'one-person-companies',
                'title' => $opc['title'],
                'nav_order' => 10,
                'show_in_nav' => false,
                'show_in_footer' => true,
                'seo_title' => $opc['seo_title'],
                'seo_description' => $opc['seo_description'],
                'blocks' => $opc['blocks'],
            ]);
        }

        $home = Page::where('slug', 'home')->first();
        if ($home && ! collect($home->blocks ?? [])->contains(fn ($b) => ($b['type'] ?? null) === 'spotlight')) {
            $blocks = $home->blocks ?? [];
            $at = collect($blocks)->search(fn ($b) => ($b['type'] ?? null) === 'insights_grid');
            array_splice($blocks, $at === false ? max(count($blocks) - 1, 0) : $at, 0, [$opc['home']]);
            $home->blocks = $blocks;
            $home->save();
        }

        PageCache::flush();
    }

    public function down(): void
    {
    }
};
