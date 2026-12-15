<?php

namespace App\Filament\Widgets;

use App\Models\PageView;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class TopSources extends TableWidget
{
    protected static ?int $sort = 4;

    protected static ?string $heading = 'Where visitors come from';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => PageView::query()
                ->selectRaw("MIN(id) as id, COALESCE(utm_source, referrer_host, 'Direct') as source, COUNT(*) as views, SUM(CASE WHEN device = 'mobile' THEN 1 ELSE 0 END) as mobile")
                ->where('created_at', '>=', now()->subDays(30))
                ->groupBy('source'))
            ->defaultSort('views', 'desc')
            ->paginated([10])
            ->columns([
                TextColumn::make('source')->label('Source'),
                TextColumn::make('views')->numeric()->sortable()->alignEnd(),
                TextColumn::make('mobile')->label('On mobile')->numeric()->alignEnd(),
            ]);
    }
}
