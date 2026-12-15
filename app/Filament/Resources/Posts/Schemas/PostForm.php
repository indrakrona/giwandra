<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Cms\MediaPicker;
use App\Cms\SeoFields;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Section::make()->schema([
                Grid::make(2)->schema([
                    TextInput::make('title')->required()->live(onBlur: true)
                        ->afterStateUpdated(fn (Set $set, ?string $state, string $operation) => $operation === 'create' ? $set('slug', Str::slug((string) $state)) : null),
                    TextInput::make('slug')->prefix(url('/insights').'/')->required()->unique(ignoreRecord: true)->alphaDash(),
                    TextInput::make('category')->datalist(['Perspective', 'Technology', 'Approach', 'Portfolio news', 'Sustainability']),
                    TextInput::make('author')->default('Giwandra Capital'),
                    DateTimePicker::make('published_at')->label('Publish date')->default(now())->native(false),
                    Toggle::make('is_published')->label('Published')->default(true)->inline(false),
                ]),
                Textarea::make('excerpt')->rows(2)->helperText('One sentence shown on cards and in search.'),
                MediaPicker::make('image', 'Cover image'),
                RichEditor::make('body')->toolbarButtons([
                    ['bold', 'italic', 'link'], ['h2', 'h3'], ['bulletList', 'orderedList', 'blockquote'], ['attachFiles'], ['undo', 'redo'],
                ])->fileAttachmentsDisk('public')->fileAttachmentsDirectory('uploads')->columnSpanFull(),
            ]),
            SeoFields::section(false, false),
        ]);
    }
}
