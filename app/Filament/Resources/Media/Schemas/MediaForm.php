<?php

namespace App\Filament\Resources\Media\Schemas;

use App\Models\Media;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Image;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MediaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Section::make()->schema([
                FileUpload::make('path')->label('File')->disk('public')->directory('uploads')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml', 'application/pdf', 'video/mp4'])
                    ->maxSize(20480)->imageEditor()->required()->visibleOn('create'),
                Image::make(fn (?Media $record) => $record?->url() ?? '', fn (?Media $record) => $record?->alt ?? '')
                    ->imageHeight('14rem')->visibleOn('edit'),
                Grid::make(2)->schema([
                    TextInput::make('name')->label('Name')->visibleOn('edit'),
                    TextInput::make('folder')->datalist(['brand', 'photos', 'portfolio', 'logos', 'team', 'uploads']),
                    TextInput::make('alt')->label('Alt text')->helperText('Describe the image for screen readers and search engines.')->maxLength(200),
                    TextInput::make('caption')->maxLength(200),
                ]),
            ]),
        ]);
    }
}
