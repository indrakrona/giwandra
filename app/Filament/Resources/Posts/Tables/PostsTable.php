<?php

namespace App\Filament\Resources\Posts\Tables;

use App\Models\Media;
use App\Models\Post;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                ImageColumn::make('image')->label('')->state(fn (Post $r) => Media::urlFor($r->image))->imageHeight(40)->imageWidth(60),
                TextColumn::make('title')->searchable()->weight('medium')->wrap(),
                TextColumn::make('category')->badge()->color('gray'),
                TextColumn::make('published_at')->label('Date')->date('j M Y')->sortable(),
                IconColumn::make('is_published')->label('Published')->boolean(),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
