<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\TopMenuItem;
use Illuminate\Database\Seeder;

class TopMenuItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Önce mevcut menü öğelerini temizle
        TopMenuItem::truncate();

        // Kategorileri al (üst kategoriler)
        $categories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->limit(8)
            ->get();

        // Eğer kategori yoksa örnek kategoriler oluştur
        if ($categories->isEmpty()) {
            $this->createSampleCategories();
            $categories = Category::whereNull('parent_id')
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->limit(8)
                ->get();
        }

        // Bootstrap Icons listesi
        $icons = [
            'bi-phone',
            'bi-laptop',
            'bi-house-door',
            'bi-cart',
            'bi-book',
            'bi-bag',
            'bi-star',
            'bi-heart',
            'bi-box',
            'bi-trophy',
        ];

        // Üst menü öğelerini oluştur
        foreach ($categories as $index => $category) {
            TopMenuItem::create([
                'category_id' => $category->id,
                'title' => $category->name,
                'icon' => $icons[$index % count($icons)],
                'badge_text' => $index === 0 ? 'Yeni' : ($index === 1 ? 'İndirim' : null),
                'badge_color' => $index === 0 ? '#10B981' : ($index === 1 ? '#EF4444' : null),
                'sort_order' => $index,
                'is_active' => true,
            ]);
        }

        $this->command->info('Top menu items created successfully!');
    }

    /**
     * Örnek kategoriler oluştur
     */
    private function createSampleCategories(): void
    {
        $sampleCategories = [
            ['name' => 'Elektronik', 'slug' => 'elektronik', 'sort_order' => 1],
            ['name' => 'Bilgisayar', 'slug' => 'bilgisayar', 'sort_order' => 2],
            ['name' => 'Ev & Yaşam', 'slug' => 'ev-yasam', 'sort_order' => 3],
            ['name' => 'Moda', 'slug' => 'moda', 'sort_order' => 4],
            ['name' => 'Kitap', 'slug' => 'kitap', 'sort_order' => 5],
            ['name' => 'Spor', 'slug' => 'spor', 'sort_order' => 6],
            ['name' => 'Kozmetik', 'slug' => 'kozmetik', 'sort_order' => 7],
            ['name' => 'Oyuncak', 'slug' => 'oyuncak', 'sort_order' => 8],
        ];

        foreach ($sampleCategories as $categoryData) {
            Category::create([
                'name' => $categoryData['name'],
                'slug' => $categoryData['slug'],
                'description' => $categoryData['name'] . ' kategorisi',
                'sort_order' => $categoryData['sort_order'],
                'is_active' => true,
                'is_featured' => true,
            ]);
        }

        $this->command->info('Sample categories created!');
    }
}

