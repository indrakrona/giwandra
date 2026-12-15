<?php

namespace App\Filament\Resources\Media\Pages;

use App\Filament\Resources\Media\MediaResource;
use App\Models\Media;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateMedia extends CreateRecord
{
    protected static string $resource = MediaResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $media = new Media($data + ['name' => basename($data['path'])]);
        $media->folder = $media->folder ?: 'uploads';
        $media->fillFileDetails()->save();

        return $media;
    }
}
