<?php

namespace App\Filament\Widgets;

use App\Models\PageView;
use Filament\Widgets\ChartWidget;

class ViewsChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected ?string $heading = 'Page views per day';

    protected ?string $maxHeight = '260px';

    public ?string $filter = '30';

    protected function getFilters(): ?array
    {
        return ['7' => 'Last 7 days', '30' => 'Last 30 days', '90' => 'Last 90 days'];
    }

    protected function getData(): array
    {
        $days = (int) $this->filter;
        $rows = PageView::where('created_at', '>=', now()->subDays($days - 1)->startOfDay())
            ->get(['created_at', 'visitor'])
            ->groupBy(fn ($v) => $v->created_at->format('Y-m-d'));
        $labels = $views = $visitors = [];
        for ($d = $days - 1; $d >= 0; $d--) {
            $date = now()->subDays($d);
            $key = $date->format('Y-m-d');
            $labels[] = $date->format('j M');
            $views[] = isset($rows[$key]) ? $rows[$key]->count() : 0;
            $visitors[] = isset($rows[$key]) ? $rows[$key]->pluck('visitor')->unique()->count() : 0;
        }

        return [
            'datasets' => [
                ['label' => 'Page views', 'data' => $views, 'borderColor' => '#0E2240', 'backgroundColor' => 'rgba(14,34,64,0.08)', 'fill' => true, 'tension' => 0.3],
                ['label' => 'Visitors', 'data' => $visitors, 'borderColor' => '#B8914A', 'backgroundColor' => 'transparent', 'tension' => 0.3],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
