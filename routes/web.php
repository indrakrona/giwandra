<?php

use App\Http\Controllers\SeoController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots']);
Route::get('/llms.txt', [SeoController::class, 'llms']);

Route::middleware(['site.track', 'site.cache'])->controller(SiteController::class)->group(function () {
    Route::get('/', 'page')->name('home');
    Route::get('/portfolio/{slug}', 'company')->name('portfolio.show');
    Route::get('/insights/{slug}', 'insight')->name('insights.show');
    // Named routes kept for links in templates; all are CMS pages.
    Route::get('/portfolio', fn () => app(SiteController::class)->page('portfolio'))->name('portfolio.index');
    Route::get('/insights', fn () => app(SiteController::class)->page('insights'))->name('insights.index');
    Route::get('/contact', fn () => app(SiteController::class)->page('contact'))->name('contact');
    Route::get('/{slug}', 'page')->where('slug', '^(?!admin|livewire|storage|filament)[a-z0-9\-]+$')->name('page');
});

Route::post('/contact', [SiteController::class, 'sendContact'])->middleware('throttle:5,1')->name('contact.send');
