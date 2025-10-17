<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class TrendyolFullCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->command->info('🚀 Trendyol kategorileri yükleniyor...');
        
        // Mevcut kategorileri temizle
        $this->command->info('📦 Mevcut kategoriler temizleniyor...');
        Category::query()->delete();
        
        // JSON dosyasını oku
        $jsonPath = base_path('trendyol_full_categories.json');
        
        if (!file_exists($jsonPath)) {
            $this->command->error('❌ JSON dosyası bulunamadı: ' . $jsonPath);
            return;
        }
        
        $json = json_decode(file_get_contents($jsonPath), true);
        
        if (!isset($json['categories']) || !is_array($json['categories'])) {
            $this->command->error('❌ JSON formatı hatalı!');
            return;
        }
        
        $categories = $json['categories'];
        $this->command->info('📊 Toplam kategori sayısı: ' . count($categories));
        
        // Kategorileri parent_id'ye göre grupla
        $categoriesByParentId = [];
        foreach ($categories as $cat) {
            $parentId = empty($cat['parent_id']) ? null : $cat['parent_id'];
            if (!isset($categoriesByParentId[$parentId])) {
                $categoriesByParentId[$parentId] = [];
            }
            $categoriesByParentId[$parentId][] = $cat;
        }
        
        $this->command->info('🌳 Ana kategori sayısı: ' . count($categoriesByParentId[null] ?? []));
        
        // ID eşleştirmesi için map
        $idMap = [];
        
        // Kategorileri hiyerarşik olarak ekle
        $this->insertCategoriesRecursive($categoriesByParentId, null, null, 1, $idMap);
        
        $this->command->info('✅ Tüm kategoriler başarıyla yüklendi!');
        $this->command->info('📈 Toplam eklenen: ' . Category::count() . ' kategori');
    }
    
    /**
     * Kategorileri recursive olarak ekle
     *
     * @param array $categoriesByParentId
     * @param int|null $parentId Trendyol parent ID
     * @param int|null $newParentId Yeni database parent ID
     * @param int $level
     * @param array $idMap
     * @return void
     */
    private function insertCategoriesRecursive($categoriesByParentId, $parentId, $newParentId, $level, &$idMap)
    {
        if (!isset($categoriesByParentId[$parentId])) {
            return;
        }
        
        $categories = $categoriesByParentId[$parentId];
        $bar = $this->command->getOutput()->createProgressBar(count($categories));
        $bar->setFormat(' %current%/%max% [%bar%] %percent:3s%% - %message%');
        
        foreach ($categories as $cat) {
            $bar->setMessage('Level ' . $level . ': ' . ($cat['name'] ?? 'Unknown'));
            
            try {
                // Slug oluştur
                $slug = !empty($cat['path']) ? Str::slug($cat['path']) : Str::slug($cat['name']);
                
                // Kategoriyi veritabanına ekle
                $newCategory = Category::create([
                    'name' => $cat['name'],
                    'slug' => $slug,
                    'parent_id' => $newParentId,
                    'description' => $cat['path'] ?? null,
                    'is_active' => true,
                    'sort_order' => $cat['id'] ?? 0,
                ]);
                
                // ID eşleştirmesini kaydet
                $idMap[$cat['id']] = $newCategory->id;
                
                // Alt kategorileri ekle (eğer varsa)
                if (isset($cat['has_subcategories']) && $cat['has_subcategories'] == 1) {
                    $this->insertCategoriesRecursive(
                        $categoriesByParentId,
                        $cat['id'],
                        $newCategory->id,
                        $level + 1,
                        $idMap
                    );
                }
                
            } catch (\Exception $e) {
                $this->command->warn('⚠️ Hata: ' . $cat['name'] . ' - ' . $e->getMessage());
            }
            
            $bar->advance();
        }
        
        $bar->finish();
        $this->command->newLine();
    }
}

