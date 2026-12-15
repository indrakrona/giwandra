<?php

use App\Models\Media;
use App\Models\Page;
use App\Models\Post;
use App\Support\PageCache;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * UI audit:
     * - the "Indonesia's next economy" article gets its own photo instead of repeating the home hero
     * - Approach: the process steps move off navy so they no longer merge with the navy call-to-action below
     */
    public function up(): void
    {
        $street = 'images/photos/jakarta-thamrin-street.jpg';
        if (is_file(public_path($street)) && ! Media::where('path', $street)->exists()) {
            (new Media(['path' => $street, 'name' => 'jakarta-thamrin-street.jpg', 'folder' => 'photos', 'alt' => 'Jalan M.H. Thamrin and the Selamat Datang Monument at Bundaran HI, Jakarta', 'caption' => 'Photo: Rendy Novantino, Unsplash']))->fillFileDetails()->save();
        }
        Post::where('slug', 'indonesias-next-economy')->where('image', 'images/photos/jakarta-skyline.jpg')->update(['image' => $street]);

        $approach = Page::where('slug', 'approach')->first();
        if ($approach) {
            $blocks = $approach->blocks ?? [];
            foreach ($blocks as $i => $block) {
                if (($block['type'] ?? null) === 'steps' && ($block['data']['background'] ?? null) === 'navy') {
                    $blocks[$i]['data']['background'] = 'raised';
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
