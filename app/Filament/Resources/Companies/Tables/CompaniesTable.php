<?php

namespace App\Filament\Resources\Companies\Tables;

use App\Models\Company;
use App\Models\Media;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CompaniesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                ImageColumn::make('cover')->label('')->state(fn (Company $r) => Media::urlFor($r->cover))->imageHeight(40)->imageWidth(64),
                TextColumn::make('name')->searchable()->weight('medium')->description(fn (Company $r) => $r->summary ? \Illuminate\Support\Str::limit($r->summary, 70) : null),
                TextColumn::make('sector')->badge()->color('warning'),
                IconColumn::make('is_published')->label('Published')->boolean(),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
