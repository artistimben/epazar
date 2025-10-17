<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;

class PerformanceServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        // Database query optimization
        if (config('app.debug')) {
            DB::listen(function ($query) {
                if ($query->time > 1000) { // Log slow queries
                    \Log::warning('Slow query detected', [
                        'sql' => $query->sql,
                        'time' => $query->time,
                        'bindings' => $query->bindings,
                    ]);
                }
            });
        }
        
        // Cache frequently accessed data
        $this->cacheGlobalData();
    }
    
    private function cacheGlobalData()
    {
        // Cache categories for 1 hour
        View::composer('*', function ($view) {
            $view->with('cachedCategories', Cache::remember('categories_tree', 3600, function () {
                return \App\Models\Category::with('children')
                    ->whereNull('parent_id')
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->get();
            }));
        });
        
        // Cache site settings for 24 hours
        View::composer('*', function ($view) {
            $view->with('siteSettings', Cache::remember('site_settings', 86400, function () {
                return [
                    'site_name' => config('app.name'),
                    'site_url' => config('app.url'),
                    'currency' => 'TRY',
                    'currency_symbol' => '₺',
                ];
            }));
        });
    }
}
