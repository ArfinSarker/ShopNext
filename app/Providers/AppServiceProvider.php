<?php

namespace App\Providers;

use App\Models\PlatformSetting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        Paginator::defaultView('partials.pagination');

        $shared = false;
        View::composer('*', function ($view) use (&$shared) {
            if (!$shared) {
                $shared = true;
                View::share('siteSettings', PlatformSetting::getAllKeyed());
            }
        });
    }
}
