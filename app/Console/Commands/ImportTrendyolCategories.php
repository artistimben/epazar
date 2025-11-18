<?php

namespace App\Console\Commands;

use App\Models\Category;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ImportTrendyolCategories extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'categories:import-trendyol {file} {--force : Onay istemeden kategorileri sil}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Trendyol kategorilerini JSON dosyasından içe aktarır (tüm seviyeler)';

    /**
     * Maksimum kategori seviyesi
     *
     * @var int
     */
    protected $maxLevel = 999; // Tüm seviyeleri import et

    /**
     * İşlenen kategori sayısı
     *
     * @var int
     */
    protected $importedCount = 0;

    /**
     * Atlanan kategori sayısı
     *
     * @var int
     */
    protected $skippedCount = 0;

    /**
     * Trendyol ID'sinden Laravel Category ID'sine mapping
     *
     * @var array
     */
    protected $idMapping = [];

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $filePath = $this->argument('file');

        // Dosya kontrolü
        if (!file_exists($filePath)) {
            $this->error("Dosya bulunamadı: {$filePath}");
            return 1;
        }

        $this->info('Kategori import işlemi başlatılıyor...');

        // Kullanıcıya onay sor (--force yoksa)
        if (!$this->option('force')) {
            if (!$this->confirm('Mevcut tüm kategoriler silinecek. Devam etmek istiyor musunuz?')) {
                $this->info('İşlem iptal edildi.');
                return 0;
            }
        }

        try {
            // Mevcut kategorileri sil
            $this->info('Mevcut kategoriler siliniyor...');
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            Category::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            $this->info('✓ Mevcut kategoriler silindi.');

            // JSON dosyasını oku
            $this->info('JSON dosyası okunuyor...');
            $jsonContent = file_get_contents($filePath);
            $data = json_decode($jsonContent, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                $this->error('JSON parse hatası: ' . json_last_error_msg());
                return 1;
            }

            // JSON yapısını kontrol et
            if (isset($data['categories']) && is_array($data['categories'])) {
                $categories = $data['categories'];
            } elseif (is_array($data)) {
                $categories = $data;
            } else {
                $this->error('JSON dosyası geçerli bir kategori listesi içermiyor.');
                return 1;
            }

            // Level 4'ten büyük kategorileri filtrele
            $filteredCategories = array_filter($categories, function($cat) {
                $level = $cat['level'] ?? 999;
                return $level <= $this->maxLevel;
            });

            // En yüksek level'i bul
            $maxLevelInData = 0;
            foreach ($categories as $cat) {
                $level = $cat['level'] ?? 0;
                if ($level > $maxLevelInData) {
                    $maxLevelInData = $level;
                }
            }

            $this->info('✓ JSON dosyası başarıyla okundu.');
            $this->info('  Toplam kategori: ' . count($categories));
            $this->info('  En yüksek seviye: Level ' . $maxLevelInData);
            $this->info('  Import edilecek: ' . count($filteredCategories));
            $this->info('  Atlanacak: ' . (count($categories) - count($filteredCategories)));

            // Kategorileri level'a göre sırala (parent'lar önce import edilmeli)
            usort($filteredCategories, function($a, $b) {
                return ($a['level'] ?? 0) <=> ($b['level'] ?? 0);
            });

            // Kategorileri import et
            $this->info('Kategoriler import ediliyor (Level 1-' . $maxLevelInData . ')...');
            
            $progressBar = $this->output->createProgressBar(count($filteredCategories));
            $progressBar->start();

            foreach ($filteredCategories as $categoryData) {
                $this->importCategory($categoryData);
                $progressBar->advance();
            }

            $progressBar->finish();
            $this->newLine(2);

            // Sonuçları göster
            $this->info('✓ Import işlemi tamamlandı!');
            
            // Level'lara göre istatistik
            $levelStats = [];
            for ($i = 1; $i <= $maxLevelInData; $i++) {
                $count = DB::table('categories')
                    ->join('categories as parent', 'categories.parent_id', '=', 'parent.id', 'left')
                    ->selectRaw('COUNT(*) as count')
                    ->where(function($q) use ($i) {
                        if ($i == 1) {
                            $q->whereNull('categories.parent_id');
                        }
                    })
                    ->count();
                
                if ($i == 1) {
                    $count = Category::whereNull('parent_id')->count();
                }
                
                $levelStats[] = ["Level $i", $count];
            }
            
            $this->table(
                ['Durum', 'Sayı'],
                array_merge([
                    ['İçe aktarılan', $this->importedCount],
                    ['Atlanan', count($categories) - count($filteredCategories)],
                    ['Toplam veritabanında', Category::count()],
                ], $levelStats)
            );

            return 0;

        } catch (\Exception $e) {
            $this->error('Hata oluştu: ' . $e->getMessage());
            $this->error('Stack trace: ' . $e->getTraceAsString());
            return 1;
        }
    }

    /**
     * Kategoriyi import eder
     *
     * @param array $categoryData
     * @return void
     */
    protected function importCategory(array $categoryData): void
    {
        // Kategori adını al
        $name = $categoryData['name'] ?? null;
        $trendyolId = $categoryData['id'] ?? null;
        $trendyolParentId = $categoryData['parent_id'] ?? null;
        
        if (!$name || !$trendyolId) {
            $this->warn('Kategori adı veya ID bulunamadı, atlanıyor.');
            $this->skippedCount++;
            return;
        }

        // Parent ID'yi mapping'den bul
        $parentId = null;
        if ($trendyolParentId && isset($this->idMapping[$trendyolParentId])) {
            $parentId = $this->idMapping[$trendyolParentId];
        }

        // Slug oluştur
        $slug = Str::slug($name);
        
        // Aynı slug'a sahip kategori varsa sayı ekle
        $originalSlug = $slug;
        $counter = 1;
        while (Category::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        // Kategoriyi oluştur
        $category = Category::create([
            'name' => $name,
            'slug' => $slug,
            'parent_id' => $parentId,
            'is_active' => true, // Aktif
            'sort_order' => 0,
        ]);

        // ID mapping'i kaydet
        $this->idMapping[$trendyolId] = $category->id;
        $this->importedCount++;
    }
}
