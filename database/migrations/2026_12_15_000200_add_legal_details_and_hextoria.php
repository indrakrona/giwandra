<?php

use App\Models\Company;
use App\Models\Page;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $t) {
            $t->string('legal_name')->nullable()->after('founded');
            $t->text('address')->nullable()->after('legal_name');
        });

        // Fill in Hextoria where it is still the placeholder entry (never overwrites CMS edits).
        $hextoria = Company::where('slug', 'hextoria')->first();
        if ($hextoria && str_starts_with((string) $hextoria->sector, '[')) {
            $hextoria->update(self::hextoria());
        }

        // Add Hextoria to the "Giwandra platform" table on the Approach page if it is missing.
        $approach = Page::where('slug', 'approach')->first();
        if ($approach) {
            $blocks = $approach->blocks ?? [];
            foreach ($blocks as $i => $block) {
                if (($block['type'] ?? null) === 'split_list' && ($block['data']['style'] ?? null) === 'table'
                    && ! collect($block['data']['items'] ?? [])->contains(fn ($r) => ($r['title'] ?? '') === 'Hextoria')) {
                    $blocks[$i]['data']['items'][] = ['title' => 'Hextoria', 'text' => 'Events, brand activations and blockchain development'];
                }
            }
            $approach->blocks = $blocks;
            $approach->save();
        }
    }

    public static function hextoria(): array
    {
        return [
            'sector' => 'Events and activation',
            'website_url' => 'https://hextoria.com',
            'legal_name' => 'PT Hextoria Dimensi Aset',
            'address' => "Treasury Tower, 31st Floor\nSCBD, Jakarta, Indonesia",
            'summary' => 'An event organiser and brand activation company, with a growing practice in blockchain consulting and development.',
            'body' => "Hextoria plans and produces events and brand activations, from the first concept and stage production to the experiences that put brands in front of the people they want to reach.\n\nAlongside its events work, Hextoria advises companies on blockchain and builds blockchain-based products, helping organisations see where the technology fits and turning it into working solutions.",
            'role' => 'Events and activation capability for the group and its clients, plus blockchain advisory and development.',
            'logo_text' => 'HEXTORIA',
        ];
    }

    public function down(): void
    {
        Schema::table('companies', fn (Blueprint $t) => $t->dropColumn(['legal_name', 'address']));
    }
};
