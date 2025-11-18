<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CheckCategoryImages extends Command
{
    protected $signature = 'categories:check-images';
    protected $description = 'Kategori resim durumunu kontrol et';

    public function handle()
    {
        $this->info('Kategori Resim Durumu Kontrol Ediliyor...');
        $this->newLine();
        
        $total = DB::connection('products_db')->table('categories')->count();
        $withImage = DB::connection('products_db')->table('categories')
            ->whereNotNull('image')
            ->where('image', '!=', '')
            ->count();
        $withoutImage = $total - $withImage;
        
        $this->table(
            ['Durum', 'Adet', 'Yüzde'],
            [
                ['Toplam Kategori', $total, '100%'],
                ['Resimli Kategori', $withImage, round(($withImage / $total) * 100, 2) . '%'],
                ['Resimsiz Kategori', $withoutImage, round(($withoutImage / $total) * 100, 2) . '%'],
            ]
        );
        
        $this->newLine();
        $this->info('İlk 10 Resimsiz Kategori:');
        $categories = DB::connection('products_db')->table('categories')
            ->select('id', 'name', 'parent_id')
            ->where(function($q) {
                $q->whereNull('image')->orWhere('image', '');
            })
            ->limit(10)
            ->get();
            
        foreach ($categories as $cat) {
            $this->line("ID: {$cat->id} | İsim: {$cat->name} | Parent: " . ($cat->parent_id ?? 'Ana Kategori'));
        }
        
        return 0;
    }
}

