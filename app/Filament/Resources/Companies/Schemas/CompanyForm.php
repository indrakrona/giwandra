<?php

namespace App\Filament\Resources\Companies\Schemas;

use App\Cms\MediaPicker;
use App\Cms\SeoFields;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CompanyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Section::make('Company')->schema([
                Grid::make(2)->schema([
                    TextInput::make('name')->required()->live(onBlur: true)
                        ->afterStateUpdated(fn (Set $set, ?string $state, string $operation) => $operation === 'create' ? $set('slug', Str::slug((string) $state)) : null),
                    TextInput::make('slug')->prefix(url('/portfolio').'/')->required()->unique(ignoreRecord: true)->alphaDash(),
                    TextInput::make('sector')->datalist(['Creative and marketing', 'AI and technology', 'Consumer and commerce', 'Digital marketplaces', 'Media and community', 'Green economy']),
                    TextInput::make('founded')->maxLength(10),
                    TextInput::make('website_url')->label('Website')->url(),
                    Grid::make(2)->schema([
                        TextInput::make('sort_order')->label('Order')->numeric()->default(0),
                        Toggle::make('is_published')->label('Published')->default(true)->inline(false),
                    ]),
                ]),
                Textarea::make('summary')->rows(2)->helperText('One sentence, shown on cards.'),
                Textarea::make('body')->label('Description')->rows(6)->helperText('A blank line starts a new paragraph.'),
                Textarea::make('role')->label('Role in the Giwandra group')->rows(2),
            ]),
            Section::make('Legal entity')->description('Shown on the company page and in search results. Optional.')->collapsible()->schema([
                Grid::make(2)->schema([
                    TextInput::make('legal_name')->label('Legal name')->placeholder('PT …'),
                    Textarea::make('address')->label('Office address')->rows(2),
                ]),
            ]),
            Section::make('Logo and cover')->description('The logo sits on top of the cover photo on cards and the company page. Use a white logo.')->schema([
                Grid::make(2)->schema([
                    MediaPicker::make('logo', 'Logo (white, transparent)'),
                    TextInput::make('logo_text')->label('Or logo as text')->helperText('Only if there is no logo file.'),
                    MediaPicker::make('cover', 'Cover photo'),
                    Select::make('cover_position')->label('Cover focus')->options(['center' => 'Centre', 'center top' => 'Top', 'center bottom' => 'Bottom'])->default('center')->native(false),
                ]),
            ]),
            Section::make('Gallery')->collapsible()->schema([
                Repeater::make('gallery')->hiddenLabel()->schema([
                    MediaPicker::make('src', 'Image'),
                    TextInput::make('caption'),
                ])->columns(2)->reorderable()->addActionLabel('Add an image'),
            ]),
            SeoFields::section(false, false),
        ]);
    }
}
