<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/**
 * The Giwandra CMS at /admin, styled with the Giwandra design system:
 * navy as the primary colour, gold as the accent, Space Grotesk and Inter.
 */
class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->passwordReset()
            ->profile()
            ->brandName('Giwandra Capital')
            ->brandLogo(fn () => view('cms.brand'))
            ->brandLogoHeight('2.25rem')
            ->favicon(asset('favicon.svg'))
            ->colors([
                // Exact Giwandra scales (Filament's generator would lighten the navy).
                'primary' => [50 => '#F2F4F8', 100 => '#E3E8F0', 200 => '#C5CEDD', 300 => '#9AA8C0', 400 => '#6B7E9E', 500 => '#3E5578', 600 => '#0E2240', 700 => '#0B1B34', 800 => '#091629', 900 => '#07111F', 950 => '#040A13'],
                'warning' => [50 => '#FBF8F2', 100 => '#F5EEDF', 200 => '#EADEC9', 300 => '#D4BD92', 400 => '#C6A56B', 500 => '#B8914A', 600 => '#9C7A3C', 700 => '#7A5E2B', 800 => '#5E4821', 900 => '#433318', 950 => '#2A200F'],
                'gray' => Color::Slate,
                'info' => Color::hex('#3E4E66'),
            ])
            ->font('Inter', provider: \Filament\FontProviders\GoogleFontProvider::class)
            ->sidebarCollapsibleOnDesktop()
            ->maxContentWidth('full')
            ->navigationGroups(['Website', 'Inbox', 'Settings'])
            ->navigationItems([
                NavigationItem::make('View website')->url('/', shouldOpenInNewTab: true)->icon('heroicon-o-globe-alt')->sort(99),
            ])
            ->renderHook(PanelsRenderHook::HEAD_END, fn () => view('cms.admin-head'))
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([Dashboard::class])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([Authenticate::class]);
    }
}
