<?php

namespace App\Providers;

use App\Support\Site;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        View::composer(['layouts.*', 'pages.*', 'blocks.*', 'components.*', 'errors.*'], function ($view) {
            $view->with('site', Site::data());
        });
    }
}
