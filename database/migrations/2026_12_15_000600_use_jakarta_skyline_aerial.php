<?php

use App\Models\Media;
use App\Support\PageCache;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** Replace the street-level Thamrin photo with the Thamrin–Sudirman aerial skyline, wherever it is used. */
    public function up(): void
    {
        $old = 'images/photos/jakarta-thamrin.jpg';
        $new = 'images/photos/jakarta-skyline.jpg';
        $oldJson = str_replace('/', '\\/', $old);
        $newJson = str_replace('/', '\\/', $new);

        foreach (['pages' => ['blocks', 'og_image'], 'posts' => ['image', 'body'], 'companies' => ['cover', 'gallery'], 'settings' => ['value']] as $table => $columns) {
            foreach ($columns as $column) {
                foreach (DB::table($table)->where($column, 'like', '%jakarta-thamrin.jpg%')->get(['id', $column]) as $row) {
                    DB::table($table)->where('id', $row->id)->update([
                        $column => str_replace([$oldJson, $old], [$newJson, $new], $row->{$column}),
                    ]);
                }
            }
        }

        Media::where('path', $old)->delete();
        if (! Media::where('path', $new)->exists() && is_file(public_path($new))) {
            (new Media(['path' => $new, 'name' => 'jakarta-skyline.jpg', 'folder' => 'photos', 'alt' => 'Aerial view of the Thamrin–Sudirman skyline in central Jakarta, with Wisma 46 at the centre', 'caption' => 'Photo: Airlangga Jati, Unsplash']))->fillFileDetails()->save();
        }

        Cache::forget('cms.settings');
        PageCache::flush();
    }

    public function down(): void
    {
    }
};
