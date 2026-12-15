<?php

namespace App\Cms;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;

class SeoFields
{
    public static function section(bool $withImage = true, bool $withNoindex = true): Section
    {
        return Section::make('Search and sharing')
            ->description('How this appears on Google, in AI answers and when shared on LinkedIn or WhatsApp. Leave empty to use the title and summary.')
            ->icon('heroicon-o-magnifying-glass')
            ->collapsible()
            ->collapsed()
            ->schema(array_values(array_filter([
                TextInput::make('seo_title')->label('Search title')->maxLength(70)->helperText('Up to about 60 characters.'),
                Textarea::make('seo_description')->label('Search description')->rows(2)->maxLength(320)->helperText('One or two plain sentences, about 150 characters.'),
                $withImage ? MediaPicker::make('og_image', 'Share image (1200 × 630)') : null,
                $withNoindex ? Toggle::make('noindex')->label('Hide from search engines') : null,
            ])));
    }
}
