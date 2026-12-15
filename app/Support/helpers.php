<?php

use App\Models\Media;

if (! function_exists('media_url')) {
    /** Public URL for a media path (bundled image, upload or full URL). */
    function media_url(?string $path): ?string
    {
        return Media::urlFor($path);
    }
}
