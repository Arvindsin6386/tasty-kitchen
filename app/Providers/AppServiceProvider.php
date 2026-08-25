<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\URL;
use App\View\Composers\HeaderComposer;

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
        // Forces Laravel to generate https:// links when in
        // production. Needed because Render (and similar hosts)
        // terminate SSL before the request reaches the app, so
        // Laravel would otherwise think the connection is HTTP.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Injects notification data into the navbar
        // (admin/components/navbar.blade.php) on every page.
        View::composer('admin.components.navbar', HeaderComposer::class);
    }
}