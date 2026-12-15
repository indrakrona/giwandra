<?php

namespace App\Filament\Resources\Media\Tables;

use App\Models\Media;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MediaTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->contentGrid(['md' => 3, 'xl' => 5])
            ->paginated([20, 40, 80])
            ->columns([
                Stack::make([
                    ImageColumn::make('path')->label('')->state(fn (Media $r) => $r->url())->imageHeight('9rem')->imageWidth('100%')->extraImgAttributes(['style' => 'object-fit:contain;border-radius:10px;background:#0E2240;padding:10px;width:100%']),
                    TextColumn::make('name')->searchable()->weight('medium')->limit(28),
                    TextColumn::make('details')->state(fn (Media $r) => trim(($r->width ? $r->width.'×'.$r->height.' · ' : '').($r->size ? number_format($r->size / 1024).' KB' : '')))->color('gray')->size('xs'),
                ])->space(2),
            ])
            ->filters([
                SelectFilter::make('folder')->options(fn () => Media::query()->whereNotNull('folder')->distinct()->pluck('folder', 'folder')->all()),
            ])
            ->recordActions([
                Action::make('copy')->label('Link')->icon('heroicon-o-link')->url(fn (Media $r) => $r->url())->openUrlInNewTab(),
                EditAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
