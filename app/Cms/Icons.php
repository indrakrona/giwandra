<?php

namespace App\Cms;

class Icons
{
    /** The 28 Giwandra brand icons, for icon pickers. */
    public static function options(): array
    {
        $out = [];
        foreach (glob(public_path('images/icons/*.svg')) as $file) {
            $name = basename($file, '.svg');
            $out[$name] = ucfirst(str_replace('-', ' ', $name));
        }
        ksort($out);

        return $out;
    }
}
