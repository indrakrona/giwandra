<?php

namespace App\Filament\Resources\Media\Pages;

use App\Filament\Resources\Media\MediaResource;
use App\Models\Media;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListMedia extends ListRecords
{
    protected static string $resource = MediaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('upload')
                ->label('Upload files')
                ->icon('heroicon-o-arrow-up-tray')
                ->schema([
                    FileUpload::make('files')->label('Files')->multiple()->disk('public')->directory('uploads')
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml', 'application/pdf', 'video/mp4'])
                        ->maxSize(20480)->maxFiles(30)->required()->panelLayout('grid'),
                    TextInput::make('folder')->default('uploads')->datalist(['brand', 'photos', 'portfolio', 'logos', 'team', 'uploads']),
                ])
                ->action(function (array $data) {
                    foreach ($data['files'] as $path) {
                        (new Media(['path' => $path, 'name' => basename($path), 'folder' => $data['folder'] ?: 'uploads']))->fillFileDetails()->save();
                    }
                    Notification::make()->title(count($data['files']).' file(s) added to the library')->success()->send();
                }),
        ];
    }
}
