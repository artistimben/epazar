<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use App\View\Composers\SiteSettingsComposer;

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
        // Set default string length for MySQL
        Schema::defaultStringLength(191);
        
        // Register view composers
        View::composer(['layouts.app', 'layouts.header', 'layouts.footer', 'welcome', 'products.show', 'products.index', 'categories.*', 'cart.*'], SiteSettingsComposer::class);
    }
}
