<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DownloadCategoryImages extends Command
{
    protected $signature = 'categories:download-images 
                            {--limit=50 : Kaç kategori işlenecek}
                            {--offset=0 : Nereden başlanacak}
                            {--test : Test modu (gerçekten indirmez)}';
    
    protected $description = 'Kategorilere Unsplash\'tan otomatik resim indir';

    private $downloaded = 0;
    private $failed = 0;
    private $skipped = 0;

    public function handle()
    {
        $limit = (int) $this->option('limit');
        $offset = (int) $this->option('offset');
        $isTest = $this->option('test');
        
        $this->info("🖼️  Kategori Resim İndirme Başlatıldı!");
        $this->info("📊 Limit: {$limit} | Offset: {$offset}" . ($isTest ? " | TEST MODU" : ""));
        $this->newLine();
        
        // Resimsiz kategorileri çek
        $categories = DB::connection('products_db')->table('categories')
            ->select('id', 'name', 'parent_id')
            ->where(function($q) {
                $q->whereNull('image')->orWhere('image', '');
            })
            ->offset($offset)
            ->limit($limit)
            ->get();
            
        $total = $categories->count();
        
        if ($total === 0) {
            $this->warn('⚠️  İşlenecek kategori bulunamadı!');
            return 0;
        }
        
        $this->info("✅ {$total} kategori bulundu, indirme başlıyor...");
        $this->newLine();
        
        $bar = $this->output->createProgressBar($total);
        $bar->start();
        
        foreach ($categories as $category) {
            try {
                if ($isTest) {
                    $this->skipped++;
                    $bar->advance();
                    continue;
                }
                
                $this->downloadImage($category);
                $this->downloaded++;
                
                // API rate limit için kısa bekleme
                usleep(500000); // 0.5 saniye
                
            } catch (\Exception $e) {
                $this->failed++;
                $this->error("\n❌ Hata ({$category->name}): " . $e->getMessage());
            }
            
            $bar->advance();
        }
        
        $bar->finish();
        $this->newLine(2);
        
        // Özet
        $this->table(
            ['Durum', 'Adet'],
            [
                ['✅ İndirilen', $this->downloaded],
                ['❌ Hatalı', $this->failed],
                ['⏭️  Atlanan', $this->skipped],
                ['📊 Toplam', $total],
            ]
        );
        
        $this->newLine();
        
        if (!$isTest) {
            $remaining = DB::connection('products_db')->table('categories')
                ->where(function($q) {
                    $q->whereNull('image')->orWhere('image', '');
                })
                ->count();
                
            if ($remaining > 0) {
                $this->info("💡 Kalan resimsiz kategori: {$remaining}");
                $this->info("🔄 Devam etmek için: php artisan categories:download-images --offset=" . ($offset + $limit));
            } else {
                $this->info("🎉 Tüm kategorilere resim eklendi!");
            }
        }
        
        return 0;
    }
    
    private function downloadImage($category)
    {
        // Kategori için benzersiz renk oluştur
        $color1 = substr(md5($category->name), 0, 6);
        $color2 = substr(md5($category->name . 'dark'), 0, 6);
        
        // Picsum Photos API kullan (rastgele ama kaliteli resimler)
        // Seed kullanarak her zaman aynı resmi al
        $seed = abs(crc32($category->name));
        $imageUrl = "https://picsum.photos/seed/{$seed}/800/600";
        
        // Resmi indir
        $ch = curl_init($imageUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
        
        $imageContent = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($imageContent === false || $httpCode !== 200) {
            // Eğer indirme başarısız olursa, gradient placeholder oluştur
            $this->createGradientPlaceholder($category, $color1, $color2);
            return;
        }
        
        // Dosya adı oluştur
        $filename = 'category_' . $category->id . '_' . Str::slug($category->name) . '.jpg';
        $path = 'categories/' . $filename;
        
        // Storage'a kaydet
        Storage::disk('public')->put($path, $imageContent);
        
        // Database'i güncelle
        DB::connection('products_db')->table('categories')
            ->where('id', $category->id)
            ->update([
                'image' => $filename,
                'updated_at' => now()
            ]);
    }
    
    private function createGradientPlaceholder($category, $color1, $color2)
    {
        // SVG gradient placeholder oluştur
        $name = htmlspecialchars($category->name);
        $initials = $this->getInitials($name);
        
        $svg = <<<SVG
<svg width="800" height="600" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <linearGradient id="grad{$category->id}" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" style="stop-color:#{$color1};stop-opacity:1" />
      <stop offset="100%" style="stop-color:#{$color2};stop-opacity:1" />
    </linearGradient>
  </defs>
  <rect width="800" height="600" fill="url(#grad{$category->id})"/>
  <text x="50%" y="50%" font-family="Arial, sans-serif" font-size="120" font-weight="bold" 
        fill="white" text-anchor="middle" dominant-baseline="middle" opacity="0.9">
    {$initials}
  </text>
  <text x="50%" y="65%" font-family="Arial, sans-serif" font-size="32" 
        fill="white" text-anchor="middle" dominant-baseline="middle" opacity="0.8">
    {$name}
  </text>
</svg>
SVG;
        
        // Dosya adı oluştur
        $filename = 'category_' . $category->id . '_' . Str::slug($category->name) . '.svg';
        $path = 'categories/' . $filename;
        
        // Storage'a kaydet
        Storage::disk('public')->put($path, $svg);
        
        // Database'i güncelle
        DB::connection('products_db')->table('categories')
            ->where('id', $category->id)
            ->update([
                'image' => $filename,
                'updated_at' => now()
            ]);
    }
    
    private function getInitials($name)
    {
        $words = explode(' ', $name);
        if (count($words) >= 2) {
            return mb_strtoupper(mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1));
        }
        return mb_strtoupper(mb_substr($name, 0, 2));
    }
    
    private function prepareSearchTerm($categoryName)
    {
        // Türkçe karakterleri İngilizce karşılıklarına çevir
        $tr = ['ş', 'Ş', 'ı', 'İ', 'ğ', 'Ğ', 'ü', 'Ü', 'ö', 'Ö', 'ç', 'Ç'];
        $en = ['s', 'S', 'i', 'I', 'g', 'G', 'u', 'U', 'o', 'O', 'c', 'C'];
        $term = str_replace($tr, $en, $categoryName);
        
        // Özel kategori eşleştirmeleri
        $mappings = [
            'Aksesuar' => 'accessories',
            'Giyim' => 'clothing',
            'Ayakkabı' => 'shoes',
            'Çanta' => 'bag',
            'Saat' => 'watch',
            'Elektronik' => 'electronics',
            'Telefon' => 'phone',
            'Bilgisayar' => 'computer',
            'Tablet' => 'tablet',
            'Kulaklık' => 'headphones',
            'Kamera' => 'camera',
            'Oyun' => 'gaming',
            'Ev' => 'home',
            'Mutfak' => 'kitchen',
            'Banyo' => 'bathroom',
            'Mobilya' => 'furniture',
            'Dekorasyon' => 'decoration',
            'Aydınlatma' => 'lighting',
            'Bahçe' => 'garden',
            'Spor' => 'sports',
            'Fitness' => 'fitness',
            'Outdoor' => 'outdoor',
            'Kitap' => 'book',
            'Oyuncak' => 'toy',
            'Bebek' => 'baby',
            'Anne' => 'mother',
            'Kozmetik' => 'cosmetics',
            'Parfüm' => 'perfume',
            'Makyaj' => 'makeup',
            'Cilt Bakım' => 'skincare',
            'Saç Bakım' => 'haircare',
            'Otomobil' => 'car',
            'Motosiklet' => 'motorcycle',
            'Bisiklet' => 'bicycle',
            'Takı' => 'jewelry',
            'Sağlık' => 'health',
            'Vitamin' => 'vitamin',
            'Gözlük' => 'glasses',
            'Kemer' => 'belt',
            'Çorap' => 'socks',
            'İç Giyim' => 'underwear',
            'Mayo' => 'swimwear',
            'Elbise' => 'dress',
            'Gömlek' => 'shirt',
            'Tişört' => 't-shirt',
            'Pantolon' => 'pants',
            'Etek' => 'skirt',
            'Ceket' => 'jacket',
            'Mont' => 'coat',
            'Kaban' => 'overcoat',
            'Triko' => 'knitwear',
            'Kazak' => 'sweater',
        ];
        
        // Önce tam eşleşme ara
        foreach ($mappings as $tr => $eng) {
            if (stripos($categoryName, $tr) !== false) {
                return $eng;
            }
        }
        
        // Eğer eşleşme yoksa temizlenmiş terimi kullan
        return strtolower($term);
    }
}

