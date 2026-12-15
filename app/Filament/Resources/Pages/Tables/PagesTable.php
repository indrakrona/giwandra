<?php

namespace App\Filament\Resources\Pages\Tables;

use App\Models\Page;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ReplicateAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('nav_order')
            ->columns([
                TextColumn::make('title')->searchable()->weight('medium')->description(fn (Page $r) => '/'.($r->slug === 'home' ? '' : $r->slug)),
                TextColumn::make('blocks')->label('Sections')->state(fn (Page $r) => count($r->blocks ?? [])),
                IconColumn::make('is_published')->label('Published')->boolean(),
                IconColumn::make('show_in_nav')->label('In menu')->boolean(),
                TextColumn::make('updated_at')->label('Updated')->since()->sortable(),
            ])
            ->recordActions([
                Action::make('view')->label('View')->icon('heroicon-o-arrow-top-right-on-square')->url(fn (Page $r) => $r->url())->openUrlInNewTab(),
                EditAction::make(),
                ReplicateAction::make()->label('Duplicate')
                    ->mutateRecordDataUsing(function (array $data): array {
                        $data['title'] .= ' (copy)';
                        $data['slug'] .= '-copy-'.substr(uniqid(), -4);
                        $data['is_published'] = false;

                        return $data;
                    }),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
