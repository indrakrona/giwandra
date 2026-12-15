<?php

namespace App\Filament\Widgets;

use App\Models\ContactMessage;
use App\Models\PageView;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AnalyticsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $heading = 'Website visits';

    protected ?string $description = 'Built-in analytics. No cookies, no personal data, last 30 days.';

    protected function getStats(): array
    {
        $since = now()->subDays(30);
        $prev = now()->subDays(60);
        $views = PageView::where('created_at', '>=', $since)->count();
        $viewsPrev = PageView::whereBetween('created_at', [$prev, $since])->count();
        $visitors = PageView::where('created_at', '>=', $since)->distinct('visitor')->count('visitor');
        $today = PageView::where('created_at', '>=', now()->startOfDay())->count();

        $daily = collect(range(13, 0))->map(fn ($d) => PageView::whereBetween('created_at', [now()->subDays($d)->startOfDay(), now()->subDays($d)->endOfDay()])->count())->all();

        $change = $viewsPrev ? round(($views - $viewsPrev) / $viewsPrev * 100) : null;

        return [
            Stat::make('Page views', number_format($views))
                ->description($change === null ? 'First 30 days' : ($change >= 0 ? "+{$change}% vs previous 30 days" : "{$change}% vs previous 30 days"))
                ->descriptionIcon($change !== null && $change < 0 ? 'heroicon-m-arrow-trending-down' : 'heroicon-m-arrow-trending-up')
                ->chart($daily)->color('primary'),
            Stat::make('Visitors', number_format($visitors))->description('Unique per day, anonymised'),
            Stat::make('Today', number_format($today))->description('Page views since midnight'),
            Stat::make('New messages', ContactMessage::whereNull('read_at')->count())->description('From the contact form')->url(route('filament.admin.resources.contact-messages.index')),
        ];
    }
}
