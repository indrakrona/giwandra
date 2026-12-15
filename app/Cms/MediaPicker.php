<?php

namespace App\Cms;

use App\Models\Media;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

/** A select field that picks from the media library, with "upload new" built in. */
class MediaPicker
{
    public static function make(string $name, string $label = 'Image'): Select
    {
        return Select::make($name)
            ->label($label)
            ->options(fn () => Media::pickerOptions())
            ->allowHtml()
            ->searchable()
            ->native(false)
            ->createOptionForm([
                FileUpload::make('file')->label('Upload')->disk('public')->directory('uploads')->image()
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml', 'image/gif'])
                    ->maxSize(8192)->required(),
                TextInput::make('alt')->label('Alt text (describe the image)')->maxLength(200),
            ])
            ->createOptionUsing(function (array $data): string {
                $media = new Media(['path' => $data['file'], 'name' => basename($data['file']), 'folder' => 'uploads', 'alt' => $data['alt'] ?? null]);
                $media->fillFileDetails()->save();

                return $media->path;
            });
    }
}
