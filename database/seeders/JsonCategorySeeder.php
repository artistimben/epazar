<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class JsonCategorySeeder extends Seeder
{
    public function run()
    {
        // Önce tüm kategorileri temizle
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Category::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // JSON dosyasını oku
        $jsonPath = base_path('kategoriler.json');
        if (!File::exists($jsonPath)) {
            $this->command->error('kategoriler.json dosyası bulunamadı!');
            return;
        }

        $jsonContent = File::get($jsonPath);
        $categories = json_decode($jsonContent, true);

        if (!$categories) {
            $this->command->error('JSON dosyası parse edilemedi!');
            return;
        }

        $this->command->info('📁 JSON kategorileri yükleniyor...');
        
        $totalCreated = 0;
        $level1Count = 0;
        $level2Count = 0;
        $level3Count = 0;
        $level4Count = 0;

        foreach ($categories as $level1Name => $level1Data) {
            // 1. Seviye - Ana Kategori
            $level1Category = Category::create([
                'name' => $level1Name,
                'slug' => Str::slug($level1Name),
                'description' => $this->getCategoryDescription($level1Name),
                'is_active' => true,
                'is_featured' => true,
                'sort_order' => $level1Count + 1,
            ]);
            $level1Count++;
            $totalCreated++;

            foreach ($level1Data as $level2Name => $level2Data) {
                // 2. Seviye - Alt Kategori
                $level2Category = Category::create([
                    'name' => $level2Name,
                    'slug' => Str::slug($level1Name . '-' . $level2Name),
                    'parent_id' => $level1Category->id,
                    'is_active' => true,
                    'sort_order' => $level2Count + 1,
                ]);
                $level2Count++;
                $totalCreated++;

                // 3. Seviye kontrolü
                if (is_array($level2Data) && !empty($level2Data)) {
                    // İlk elemanın array olup olmadığını kontrol et
                    $firstValue = reset($level2Data);
                    $firstKey = key($level2Data);
                    
                    // Eğer ilk değer array ise, bu 3. seviye var demektir (Elektronik gibi)
                    if (is_array($firstValue)) {
                        foreach ($level2Data as $level3Name => $level3Data) {
                            $level3Category = Category::create([
                                'name' => $level3Name,
                                'slug' => Str::slug($level1Name . '-' . $level2Name . '-' . $level3Name),
                                'parent_id' => $level2Category->id,
                                'is_active' => true,
                                'sort_order' => $level3Count + 1,
                            ]);
                            $level3Count++;
                            $totalCreated++;

                            // 4. Seviye - En detaylı kategoriler
                            if (is_array($level3Data) && !empty($level3Data)) {
                                foreach ($level3Data as $index => $level4Name) {
                                    $level4Category = Category::create([
                                        'name' => $level4Name,
                                        'slug' => Str::slug($level1Name . '-' . $level2Name . '-' . $level3Name . '-' . $level4Name),
                                        'parent_id' => $level3Category->id,
                                        'is_active' => true,
                                        'sort_order' => $index + 1,
                                    ]);
                                    $level4Count++;
                                    $totalCreated++;
                                }
                            }
                        }
                    } else {
                        // Diğer kategorilerde direkt 3. seviye (string array)
                        foreach ($level2Data as $index => $level3Name) {
                            $level3Category = Category::create([
                                'name' => $level3Name,
                                'slug' => Str::slug($level1Name . '-' . $level2Name . '-' . $level3Name),
                                'parent_id' => $level2Category->id,
                                'is_active' => true,
                                'sort_order' => $index + 1,
                            ]);
                            $level3Count++;
                            $totalCreated++;
                        }
                    }
                }
            }
        }

        $this->command->info('✅ JSON kategorileri başarıyla yüklendi!');
        $this->command->info("📊 Kategori İstatistikleri:");
        $this->command->info("   1. Seviye (Ana): {$level1Count}");
        $this->command->info("   2. Seviye: {$level2Count}");
        $this->command->info("   3. Seviye: {$level3Count}");
        $this->command->info("   4. Seviye: {$level4Count}");
        $this->command->info("   Toplam: {$totalCreated} kategori");
    }

    private function getCategoryDescription($categoryName)
    {
        $descriptions = [
            'Kadın' => 'Kadın giyim, ayakkabı ve aksesuar ürünleri',
            'Erkek' => 'Erkek giyim, ayakkabı ve aksesuar ürünleri',
            'Anne & Çocuk' => 'Bebek ve çocuk ürünleri',
            'Ev & Mobilya' => 'Ev dekorasyon ve mobilya ürünleri',
            'Süpermarket' => 'Gıda ve günlük ihtiyaç ürünleri',
            'Kozmetik' => 'Makyaj, cilt bakımı ve kişisel bakım ürünleri',
            'Ayakkabı & Çanta' => 'Kadın, erkek ve çocuk ayakkabı ve çanta',
            'Spor & Outdoor' => 'Spor giyim, fitness ve outdoor ürünleri',
            'Kitap & Kırtasiye & Hobi' => 'Kitap, kırtasiye ve hobi ürünleri',
            'Elektronik' => 'Elektronik ürünler ve teknoloji aksesuarları',
        ];

        return $descriptions[$categoryName] ?? $categoryName . ' kategorisi';
    }
}
