<?php

namespace App\View\Composers;

use App\Models\Category;
use App\Models\TopMenuItem;
use Illuminate\View\View;
use Illuminate\Support\Facades\Cache;

class CategoryMenuComposer
{
    /**
     * Bind data to the view.
     */
    public function compose(View $view): void
    {
        // Cache kategorileri 1 saat boyunca
        $mainCategories = Cache::remember('main_categories', 3600, function () {
            return Category::whereNull('parent_id')
                ->with(['children' => function ($query) {
                    $query->where('is_active', 1)
                          ->orderBy('sort_order', 'asc')
                          ->orderBy('name', 'asc');
                }])
                ->where('is_active', 1)
                ->orderBy('sort_order', 'asc')
                ->orderBy('name', 'asc')
                ->get();
        });
        
        // Cache üst menü öğelerini 1 saat boyunca
        $topMenuItems = Cache::remember('top_menu_items', 3600, function () {
            return TopMenuItem::with(['category' => function ($query) {
                    $query->with([
                        'children' => function ($q) {
                            $q->where('is_active', 1)
                              ->orderBy('sort_order', 'asc')
                              ->orderBy('name', 'asc');
                        }
                    ]);
                }])
                ->where('is_active', 1)
                ->orderBy('sort_order', 'asc')
                ->get();
        });
        
        $view->with([
            'mainCategories' => $mainCategories,
            'topMenuItems' => $topMenuItems,
        ]);
    }
}

