<?php

namespace App\Filament\Widgets;

use App\Models\PageView;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class TopPages extends TableWidget
{
    protected static ?int $sort = 3;

    protected static ?string $heading = 'Top pages (30 days)';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => PageView::query()
                ->selectRaw('MIN(id) as id, path, COUNT(*) as views, COUNT(DISTINCT visitor) as visitors')
                ->where('created_at', '>=', now()->subDays(30))
                ->groupBy('path'))
            ->defaultSort('views', 'desc')
            ->paginated([10])
            ->columns([
                TextColumn::make('path')->label('Page'),
                TextColumn::make('views')->numeric()->sortable()->alignEnd(),
                TextColumn::make('visitors')->numeric()->alignEnd(),
            ]);
    }
}
