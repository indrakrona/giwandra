<?php

use App\Models\Company;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /** Give Hextoria its logo and branded cover, unless an editor has already set them. */
    public function up(): void
    {
        $hextoria = Company::where('slug', 'hextoria')->first();
        if (! $hextoria) {
            return;
        }
        $changes = [];
        if (! $hextoria->logo) {
            $changes['logo'] = 'images/logos/hextoria-white.svg';
            $changes['logo_text'] = null;
        }
        if (! $hextoria->cover) {
            $changes['cover'] = 'images/covers/hextoria.jpg';
            $changes['cover_position'] = 'center';
        }
        if ($changes) {
            $hextoria->update($changes);
        }
    }

    public function down(): void
    {
    }
};
