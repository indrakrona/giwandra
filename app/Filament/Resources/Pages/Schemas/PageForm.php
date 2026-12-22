<?php

namespace App\Filament\Resources\Pages\Schemas;

use App\Cms\Blocks;
use App\Cms\SeoFields;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Section::make()->schema([
                Grid::make(2)->schema([
                    TextInput::make('title')->required()->maxLength(120)->live(onBlur: true)
                        ->afterStateUpdated(fn (Set $set, ?string $state, string $operation) => $operation === 'create' ? $set('slug', Str::slug((string) $state)) : null),
                    TextInput::make('slug')->label('Web address')->prefix(url('/').'/')->required()->unique(ignoreRecord: true)
                        ->helperText('Use "home" for the home page.')->alphaDash(),
                ]),
                Grid::make(4)->schema([
                    Toggle::make('is_published')->label('Published')->default(true),
                    Toggle::make('show_in_nav')->label('Show in main menu'),
                    Toggle::make('show_in_footer')->label('Link in footer only')->helperText('For pages outside the main menu'),
                    TextInput::make('nav_order')->label('Menu order')->numeric()->default(0),
                ]),
            ]),
            Blocks::builder(),
            SeoFields::section(),
        ]);
    }
}
