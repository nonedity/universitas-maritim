<?php

namespace App\Providers;

use App\Support\SampleData;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.public', function (ViewInstance $view): void {
            $view->with('siteLinks', SampleData::siteLinks());
        });
    }
}
