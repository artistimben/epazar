<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CheckProductCategories extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'products:check-categories';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Üst kategorilerdeki ürünleri kontrol et ve raporla';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Üst kategorilerdeki ürünler kontrol ediliyor...');
        $this->newLine();
        
        // Üst kategorilerdeki ürünleri bul
        $productsInParentCategories = DB::table('products as p')
            ->join('categories as c', 'p.category_id', '=', 'c.id')
            ->join('categories as children', 'c.id', '=', 'children.parent_id')
            ->select('p.id', 'p.name as product_name', 'c.id as category_id', 'c.name as category_name')
            ->distinct()
            ->get();
        
        if ($productsInParentCategories->isEmpty()) {
            $this->info('✓ Tüm ürünler zaten en alt kategorilerde!');
            return 0;
        }
        
        $this->warn('Üst kategorilerde ' . $productsInParentCategories->count() . ' ürün bulundu:');
        $this->newLine();
        
        // Kategori bazında grupla
        $grouped = $productsInParentCategories->groupBy('category_id');
        
        foreach ($grouped as $categoryId => $products) {
            $category = $products->first();
            $this->line("Kategori: {$category->category_name} (ID: {$categoryId})");
            
            // Alt kategorileri göster
            $children = DB::table('categories')
                ->where('parent_id', $categoryId)
                ->pluck('name');
            
            $this->line("  Alt kategoriler: " . $children->implode(', '));
            $this->line("  Ürün sayısı: " . $products->count());
            
            // İlk 5 ürünü göster
            $this->line("  Örnek ürünler:");
            foreach ($products->take(5) as $product) {
                $this->line("    - {$product->product_name} (ID: {$product->id})");
            }
            
            if ($products->count() > 5) {
                $this->line("    ... ve " . ($products->count() - 5) . " ürün daha");
            }
            
            $this->newLine();
        }
        
        $this->newLine();
        $this->warn('⚠ Bu ürünlerin kategorilerini manuel olarak düzenlemeniz gerekiyor.');
        $this->info('💡 Admin panelden her ürünü düzenleyip doğru alt kategoriyi seçin.');
        
        return 0;
    }
}

