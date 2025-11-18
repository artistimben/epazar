<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PopulateLeafCategoryAttributes extends Command
{
    protected $signature = 'categories:populate-attributes {--force : Mevcut özellikleri sil}';
    protected $description = 'Tüm leaf kategorilere kategori-spesifik özellikleri ekle';

    private $stats = [
        'total_categories' => 0,
        'deleted_attributes' => 0,
        'added_attributes' => 0,
        'category_details' => []
    ];

    public function handle()
    {
        $this->info('🔍 Leaf kategoriler taranıyor...');
        $this->newLine();

        // Leaf kategorileri getir
        $leafCategories = DB::table('categories as c')
            ->leftJoin('categories as children', 'c.id', '=', 'children.parent_id')
            ->whereNull('children.id')
            ->orderBy('c.name')
            ->get(['c.id', 'c.name', 'c.parent_id']);

        $this->stats['total_categories'] = $leafCategories->count();
        $this->info("✓ {$this->stats['total_categories']} leaf kategori bulundu.");
        $this->newLine();

        if ($this->option('force')) {
            $this->warn('⚠ Mevcut özellikler siliniyor...');
            $deleted = DB::connection('products_db')
                ->table('category_attributes')
                ->whereIn('category_id', $leafCategories->pluck('id'))
                ->delete();
            $this->stats['deleted_attributes'] = $deleted;
            $this->info("✓ {$deleted} özellik silindi.");
            $this->newLine();
        }

        // Progress bar
        $bar = $this->output->createProgressBar($this->stats['total_categories']);
        $bar->start();

        foreach ($leafCategories as $category) {
            $attributes = $this->getAttributeTemplate($category->name);
            $added = 0;

            foreach ($attributes as $attribute) {
                $attribute['category_id'] = $category->id;
                $attribute['marketplace'] = 'all';
                $attribute['created_at'] = now();
                $attribute['updated_at'] = now();

                DB::connection('products_db')
                    ->table('category_attributes')
                    ->insert($attribute);
                
                $added++;
                $this->stats['added_attributes']++;
            }

            $this->stats['category_details'][$category->name] = $added;
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        // Rapor
        $this->info('✅ İşlem tamamlandı!');
        $this->newLine();
        $this->table(
            ['Metrik', 'Değer'],
            [
                ['Toplam Leaf Kategori', $this->stats['total_categories']],
                ['Silinen Özellik', $this->stats['deleted_attributes']],
                ['Eklenen Özellik', $this->stats['added_attributes']],
                ['Ortalama Özellik/Kategori', round($this->stats['added_attributes'] / $this->stats['total_categories'], 1)]
            ]
        );

        $this->newLine();
        $this->info('📊 Kategori Detayları:');
        foreach ($this->stats['category_details'] as $categoryName => $count) {
            $this->line("  • {$categoryName}: {$count} özellik");
        }

        return 0;
    }

    private function getAttributeTemplate(string $categoryName): array
    {
        $slug = Str::slug($categoryName);
        $sortOrder = 0;

        // Helper function
        $makeAttr = function($name, $type, $required = true, $options = null, $unit = null) use (&$sortOrder) {
            $sortOrder += 10;
            return [
                'name' => $name,
                'slug' => Str::slug($name),
                'type' => $type,
                'options' => $options,
                'unit' => $unit,
                'is_required' => $required,
                'is_variant' => in_array($name, ['Renk', 'Beden', 'Boyut', 'Kapasite']),
                'is_filterable' => true,
                'is_searchable' => true,
                'sort_order' => $sortOrder,
                'is_active' => true,
            ];
        };

        // Telefon Kategorileri
        if (in_array($categoryName, ['Akıllı Telefon', 'Yenilenmiş Telefon'])) {
            return [
                $makeAttr('Marka', 'select', true, json_encode(['Apple', 'Samsung', 'Xiaomi', 'Oppo', 'Realme', 'Huawei', 'OnePlus', 'Google', 'Asus', 'Sony'])),
                $makeAttr('Model', 'text', true),
                $makeAttr('İşlemci', 'text', true),
                $makeAttr('RAM', 'select', true, json_encode(['4 GB', '6 GB', '8 GB', '12 GB', '16 GB', '18 GB'])),
                $makeAttr('Dahili Depolama', 'select', true, json_encode(['64 GB', '128 GB', '256 GB', '512 GB', '1 TB'])),
                $makeAttr('Ekran Boyutu', 'select', true, json_encode(['5.5"', '6.0"', '6.1"', '6.4"', '6.5"', '6.7"', '6.8"'])),
                $makeAttr('Ekran Çözünürlüğü', 'select', false, json_encode(['720x1600 (HD+)', '1080x2400 (Full HD+)', '1440x3200 (2K+)', '1284x2778 (Super Retina)'])),
                $makeAttr('Arka Kamera', 'text', true),
                $makeAttr('Ön Kamera', 'text', true),
                $makeAttr('Batarya Kapasitesi', 'number', true, null, 'mAh'),
                $makeAttr('İşletim Sistemi', 'select', true, json_encode(['Android 12', 'Android 13', 'Android 14', 'iOS 16', 'iOS 17', 'iOS 18'])),
                $makeAttr('5G Desteği', 'select', false, json_encode(['Var', 'Yok'])),
                $makeAttr('Renk', 'color', true),
                $makeAttr('Garanti Süresi', 'select', true, json_encode(['2 Yıl', '1 Yıl', '6 Ay'])),
            ];
        }

        if ($categoryName === 'Tuşlu Telefon') {
            return [
                $makeAttr('Marka', 'select', true, json_encode(['Nokia', 'Samsung', 'Alcatel', 'Maxcom', 'TTfone'])),
                $makeAttr('Model', 'text', true),
                $makeAttr('Ekran Boyutu', 'select', false, json_encode(['1.8"', '2.0"', '2.4"', '2.8"'])),
                $makeAttr('Kamera', 'select', false, json_encode(['Var', 'Yok'])),
                $makeAttr('Bluetooth', 'select', false, json_encode(['Var', 'Yok'])),
                $makeAttr('Renk', 'color', true),
                $makeAttr('Garanti Süresi', 'select', true, json_encode(['2 Yıl', '1 Yıl'])),
            ];
        }

        // Bilgisayar Kategorileri
        if ($categoryName === 'Laptop') {
            return [
                $makeAttr('Marka', 'select', true, json_encode(['Apple', 'Asus', 'Lenovo', 'HP', 'Dell', 'MSI', 'Acer', 'Casper', 'Monster', 'Huawei'])),
                $makeAttr('Model', 'text', true),
                $makeAttr('İşlemci', 'select', true, json_encode(['Intel Core i3', 'Intel Core i5', 'Intel Core i7', 'Intel Core i9', 'AMD Ryzen 3', 'AMD Ryzen 5', 'AMD Ryzen 7', 'AMD Ryzen 9', 'Apple M1', 'Apple M2', 'Apple M3'])),
                $makeAttr('İşlemci Nesli', 'text', false),
                $makeAttr('RAM', 'select', true, json_encode(['4 GB', '8 GB', '16 GB', '32 GB', '64 GB'])),
                $makeAttr('Depolama Tipi', 'select', true, json_encode(['SSD', 'HDD', 'SSD + HDD'])),
                $makeAttr('Depolama Kapasitesi', 'select', true, json_encode(['256 GB', '512 GB', '1 TB', '2 TB'])),
                $makeAttr('Ekran Boyutu', 'select', true, json_encode(['13.3"', '14"', '15.6"', '16"', '17.3"'])),
                $makeAttr('Ekran Çözünürlüğü', 'select', false, json_encode(['1366x768 (HD)', '1920x1080 (Full HD)', '2560x1440 (2K)', '3840x2160 (4K)'])),
                $makeAttr('Ekran Kartı', 'text', true),
                $makeAttr('İşletim Sistemi', 'select', true, json_encode(['Windows 11', 'Windows 10', 'macOS', 'FreeDOS'])),
                $makeAttr('Batarya Ömrü', 'number', false, null, 'saat'),
                $makeAttr('Ağırlık', 'number', false, null, 'kg'),
                $makeAttr('Renk', 'color', true),
                $makeAttr('Garanti Süresi', 'select', true, json_encode(['2 Yıl', '1 Yıl'])),
            ];
        }

        if ($categoryName === 'Masaüstü') {
            return [
                $makeAttr('Marka', 'select', true, json_encode(['HP', 'Dell', 'Lenovo', 'Asus', 'Acer', 'Casper', 'Apple', 'Custom Build'])),
                $makeAttr('İşlemci', 'select', true, json_encode(['Intel Core i3', 'Intel Core i5', 'Intel Core i7', 'Intel Core i9', 'AMD Ryzen 3', 'AMD Ryzen 5', 'AMD Ryzen 7', 'AMD Ryzen 9'])),
                $makeAttr('İşlemci Nesli', 'text', false),
                $makeAttr('RAM', 'select', true, json_encode(['8 GB', '16 GB', '32 GB', '64 GB', '128 GB'])),
                $makeAttr('Depolama Tipi', 'select', true, json_encode(['SSD', 'HDD', 'SSD + HDD'])),
                $makeAttr('Depolama Kapasitesi', 'select', true, json_encode(['256 GB', '512 GB', '1 TB', '2 TB', '4 TB'])),
                $makeAttr('Ekran Kartı', 'text', true),
                $makeAttr('İşletim Sistemi', 'select', true, json_encode(['Windows 11', 'Windows 10', 'macOS', 'Linux', 'FreeDOS'])),
                $makeAttr('Kasa Tipi', 'select', false, json_encode(['Tower', 'Mini Tower', 'All-in-One'])),
                $makeAttr('Garanti Süresi', 'select', true, json_encode(['2 Yıl', '1 Yıl'])),
            ];
        }

        if ($categoryName === 'Tablet') {
            return [
                $makeAttr('Marka', 'select', true, json_encode(['Apple', 'Samsung', 'Lenovo', 'Huawei', 'Xiaomi', 'Amazon'])),
                $makeAttr('Model', 'text', true),
                $makeAttr('İşlemci', 'text', true),
                $makeAttr('RAM', 'select', true, json_encode(['2 GB', '3 GB', '4 GB', '6 GB', '8 GB', '16 GB'])),
                $makeAttr('Dahili Depolama', 'select', true, json_encode(['32 GB', '64 GB', '128 GB', '256 GB', '512 GB', '1 TB'])),
                $makeAttr('Ekran Boyutu', 'select', true, json_encode(['7"', '8"', '10.1"', '10.9"', '11"', '12.9"'])),
                $makeAttr('Ekran Çözünürlüğü', 'select', false, json_encode(['1280x800', '1920x1200', '2048x1536', '2388x1668'])),
                $makeAttr('İşletim Sistemi', 'select', true, json_encode(['iPadOS', 'Android', 'HarmonyOS'])),
                $makeAttr('Kamera', 'text', false),
                $makeAttr('Batarya Kapasitesi', 'number', false, null, 'mAh'),
                $makeAttr('Renk', 'color', true),
                $makeAttr('Garanti Süresi', 'select', true, json_encode(['2 Yıl', '1 Yıl'])),
            ];
        }

        // Bilgisayar Bileşenleri
        if ($categoryName === 'İşlemci (CPU)') {
            return [
                $makeAttr('Marka', 'select', true, json_encode(['Intel', 'AMD'])),
                $makeAttr('Model', 'text', true),
                $makeAttr('Soket Tipi', 'select', true, json_encode(['LGA1700', 'LGA1200', 'AM5', 'AM4'])),
                $makeAttr('Çekirdek Sayısı', 'select', true, json_encode(['4', '6', '8', '10', '12', '16', '24', '32'])),
                $makeAttr('Thread Sayısı', 'select', true, json_encode(['8', '12', '16', '20', '24', '32', '48', '64'])),
                $makeAttr('Temel Frekans', 'number', true, null, 'GHz'),
                $makeAttr('Turbo Frekans', 'number', false, null, 'GHz'),
                $makeAttr('Önbellek', 'number', false, null, 'MB'),
                $makeAttr('TDP', 'number', true, null, 'W'),
                $makeAttr('Entegre GPU', 'select', false, json_encode(['Var', 'Yok'])),
                $makeAttr('Garanti Süresi', 'select', true, json_encode(['3 Yıl', '2 Yıl', '1 Yıl'])),
            ];
        }

        if ($categoryName === 'Anakart') {
            return [
                $makeAttr('Marka', 'select', true, json_encode(['Asus', 'MSI', 'Gigabyte', 'ASRock', 'EVGA'])),
                $makeAttr('Model', 'text', true),
                $makeAttr('Soket Tipi', 'select', true, json_encode(['LGA1700', 'LGA1200', 'AM5', 'AM4'])),
                $makeAttr('Chipset', 'select', true, json_encode(['Intel Z790', 'Intel B760', 'AMD X670E', 'AMD B650'])),
                $makeAttr('RAM Tipi', 'select', true, json_encode(['DDR5', 'DDR4'])),
                $makeAttr('Maksimum RAM', 'select', true, json_encode(['64 GB', '128 GB', '192 GB'])),
                $makeAttr('RAM Slot Sayısı', 'select', true, json_encode(['2', '4'])),
                $makeAttr('Form Factor', 'select', true, json_encode(['ATX', 'Micro-ATX', 'Mini-ITX', 'E-ATX'])),
                $makeAttr('PCIe x16 Slot', 'select', true, json_encode(['1', '2', '3'])),
                $makeAttr('M.2 Slot', 'select', false, json_encode(['1', '2', '3', '4'])),
                $makeAttr('RGB', 'select', false, json_encode(['Var', 'Yok'])),
                $makeAttr('Garanti Süresi', 'select', true, json_encode(['3 Yıl', '2 Yıl'])),
            ];
        }

        if ($categoryName === 'RAM') {
            return [
                $makeAttr('Marka', 'select', true, json_encode(['Corsair', 'Kingston', 'G.Skill', 'Crucial', 'Samsung', 'Patriot'])),
                $makeAttr('Kapasite', 'select', true, json_encode(['8 GB', '16 GB', '32 GB', '64 GB'])),
                $makeAttr('Frekans', 'select', true, json_encode(['2666 MHz', '3200 MHz', '3600 MHz', '4800 MHz', '5200 MHz', '6000 MHz'])),
                $makeAttr('Tip', 'select', true, json_encode(['DDR4', 'DDR5'])),
                $makeAttr('CAS Latency', 'select', false, json_encode(['CL14', 'CL16', 'CL18', 'CL30', 'CL36', 'CL40'])),
                $makeAttr('Kit', 'select', true, json_encode(['1x8 GB', '2x8 GB', '2x16 GB', '4x8 GB', '2x32 GB'])),
                $makeAttr('RGB', 'select', false, json_encode(['Var', 'Yok'])),
                $makeAttr('Garanti Süresi', 'select', true, json_encode(['Ömür Boyu', '10 Yıl', '5 Yıl'])),
            ];
        }

        if ($categoryName === 'Ekran Kartı (GPU)') {
            return [
                $makeAttr('Marka', 'select', true, json_encode(['Nvidia', 'AMD'])),
                $makeAttr('GPU Üreticisi', 'select', true, json_encode(['Asus', 'MSI', 'Gigabyte', 'EVGA', 'Zotac', 'Sapphire', 'XFX'])),
                $makeAttr('Model', 'text', true),
                $makeAttr('Bellek', 'select', true, json_encode(['4 GB', '6 GB', '8 GB', '12 GB', '16 GB', '24 GB'])),
                $makeAttr('Bellek Tipi', 'select', true, json_encode(['GDDR6', 'GDDR6X'])),
                $makeAttr('CUDA Core / Stream Processor', 'number', false),
                $makeAttr('Boost Clock', 'number', false, null, 'MHz'),
                $makeAttr('Güç Tüketimi', 'number', true, null, 'W'),
                $makeAttr('Önerilen PSU', 'number', true, null, 'W'),
                $makeAttr('Soğutma', 'select', false, json_encode(['1 Fan', '2 Fan', '3 Fan', 'Sıvı Soğutma'])),
                $makeAttr('RGB', 'select', false, json_encode(['Var', 'Yok'])),
                $makeAttr('Garanti Süresi', 'select', true, json_encode(['3 Yıl', '2 Yıl'])),
            ];
        }

        if ($categoryName === 'SSD & HDD') {
            return [
                $makeAttr('Marka', 'select', true, json_encode(['Samsung', 'Western Digital', 'Seagate', 'Crucial', 'Kingston', 'Corsair'])),
                $makeAttr('Kapasite', 'select', true, json_encode(['256 GB', '512 GB', '1 TB', '2 TB', '4 TB', '8 TB'])),
                $makeAttr('Tip', 'select', true, json_encode(['SSD (NVMe)', 'SSD (SATA)', 'HDD'])),
                $makeAttr('Form Factor', 'select', true, json_encode(['M.2 2280', 'M.2 2242', '2.5"', '3.5"'])),
                $makeAttr('Arayüz', 'select', true, json_encode(['PCIe 4.0', 'PCIe 3.0', 'SATA III'])),
                $makeAttr('Okuma Hızı', 'number', false, null, 'MB/s'),
                $makeAttr('Yazma Hızı', 'number', false, null, 'MB/s'),
                $makeAttr('TBW', 'number', false, null, 'TB'),
                $makeAttr('Garanti Süresi', 'select', true, json_encode(['5 Yıl', '3 Yıl', '2 Yıl'])),
            ];
        }

        if ($categoryName === 'Güç Kaynağı (PSU)') {
            return [
                $makeAttr('Marka', 'select', true, json_encode(['Corsair', 'Seasonic', 'EVGA', 'Cooler Master', 'Thermaltake', 'Be Quiet'])),
                $makeAttr('Güç', 'select', true, json_encode(['450W', '550W', '650W', '750W', '850W', '1000W', '1200W'])),
                $makeAttr('Sertifika', 'select', true, json_encode(['80+ Bronze', '80+ Silver', '80+ Gold', '80+ Platinum', '80+ Titanium'])),
                $makeAttr('Modülerlik', 'select', true, json_encode(['Modüler', 'Yarı Modüler', 'Non-Modüler'])),
                $makeAttr('Fan Boyutu', 'select', false, json_encode(['120mm', '135mm', '140mm'])),
                $makeAttr('RGB', 'select', false, json_encode(['Var', 'Yok'])),
                $makeAttr('Garanti Süresi', 'select', true, json_encode(['10 Yıl', '7 Yıl', '5 Yıl', '3 Yıl'])),
            ];
        }

        if ($categoryName === 'Kasa') {
            return [
                $makeAttr('Marka', 'select', true, json_encode(['Corsair', 'NZXT', 'Cooler Master', 'Lian Li', 'Fractal Design', 'Thermaltake'])),
                $makeAttr('Model', 'text', true),
                $makeAttr('Form Factor', 'select', true, json_encode(['Full Tower', 'Mid Tower', 'Mini Tower', 'Mini-ITX'])),
                $makeAttr('Ön Fan Desteği', 'select', false, json_encode(['3x120mm', '2x140mm', '3x140mm'])),
                $makeAttr('Üst Fan Desteği', 'select', false, json_encode(['2x120mm', '2x140mm', '3x140mm'])),
                $makeAttr('Dahili Fan', 'select', false, json_encode(['Yok', '1x120mm', '2x120mm', '3x120mm', '4x120mm'])),
                $makeAttr('RGB Fan', 'select', false, json_encode(['Var', 'Yok'])),
                $makeAttr('Yan Panel', 'select', false, json_encode(['Temperli Cam', 'Akrilik', 'Kapalı'])),
                $makeAttr('USB-C Port', 'select', false, json_encode(['Var', 'Yok'])),
                $makeAttr('Renk', 'color', true),
            ];
        }

        // Aksesuarlar - Telefon
        if ($categoryName === 'Telefon Kılıfı') {
            return [
                $makeAttr('Marka', 'select', true, json_encode(['Apple', 'Samsung', 'Spigen', 'Otterbox', 'UAG', 'Ringke', 'Generic'])),
                $makeAttr('Uyumlu Telefon', 'text', true),
                $makeAttr('Materyal', 'select', true, json_encode(['Silikon', 'TPU', 'Polikarbon', 'Deri', 'Hibrit'])),
                $makeAttr('Renk', 'color', true),
                $makeAttr('Şeffaflık', 'select', false, json_encode(['Şeffaf', 'Mat', 'Opak'])),
                $makeAttr('Özellik', 'select', false, json_encode(['Darbeye Dayanıklı', 'İnce Tasarım', 'MagSafe Uyumlu', 'Kart Yuvası'])),
            ];
        }

        if ($categoryName === 'Ekran Koruyucu') {
            return [
                $makeAttr('Uyumlu Telefon', 'text', true),
                $makeAttr('Materyal', 'select', true, json_encode(['Temperli Cam', 'Nano Cam', 'Plastik Film', 'Hidrojel'])),
                $makeAttr('Kalınlık', 'select', false, json_encode(['0.15mm', '0.2mm', '0.3mm', '0.4mm'])),
                $makeAttr('Adet', 'select', true, json_encode(['1 Adet', '2 Adet', '3 Adet', '5 Adet'])),
                $makeAttr('Özellik', 'select', false, json_encode(['Tam Kaplama', 'Gizlilik Filtresi', 'Mavi Işık Filtresi', 'Mat'])),
            ];
        }

        if ($categoryName === 'Şarj Cihazı') {
            return [
                $makeAttr('Marka', 'select', true, json_encode(['Apple', 'Samsung', 'Anker', 'Belkin', 'Baseus', 'Ugreen'])),
                $makeAttr('Güç', 'select', true, json_encode(['5W', '10W', '18W', '20W', '25W', '30W', '45W', '65W', '100W'])),
                $makeAttr('Port Sayısı', 'select', true, json_encode(['1 Port', '2 Port', '3 Port', '4 Port'])),
                $makeAttr('Port Tipi', 'select', true, json_encode(['USB-A', 'USB-C', 'USB-A + USB-C'])),
                $makeAttr('Hızlı Şarj', 'select', true, json_encode(['PD (Power Delivery)', 'QC 3.0', 'QC 4.0', 'PPS', 'GaN'])),
                $makeAttr('Kablo Dahil', 'select', false, json_encode(['Evet', 'Hayır'])),
                $makeAttr('Renk', 'color', false),
            ];
        }

        if ($categoryName === 'Powerbank') {
            return [
                $makeAttr('Marka', 'select', true, json_encode(['Anker', 'Xiaomi', 'Samsung', 'Baseus', 'Romoss', 'Aukey'])),
                $makeAttr('Kapasite', 'select', true, json_encode(['5000 mAh', '10000 mAh', '20000 mAh', '30000 mAh', '50000 mAh'])),
                $makeAttr('Çıkış Gücü', 'select', true, json_encode(['10W', '18W', '20W', '22.5W', '30W', '45W', '65W'])),
                $makeAttr('Port Sayısı', 'select', true, json_encode(['1 Port', '2 Port', '3 Port', '4 Port'])),
                $makeAttr('Port Tipi', 'select', true, json_encode(['USB-A', 'USB-C', 'Mikro USB', 'Lightning', 'Mix'])),
                $makeAttr('Hızlı Şarj', 'select', false, json_encode(['PD', 'QC 3.0', 'QC 4.0', 'Yok'])),
                $makeAttr('Kablosuz Şarj', 'select', false, json_encode(['Var', 'Yok'])),
                $makeAttr('Ağırlık', 'number', false, null, 'gram'),
                $makeAttr('Renk', 'color', true),
            ];
        }

        if ($categoryName === 'Kablosuz Şarj') {
            return [
                $makeAttr('Marka', 'select', true, json_encode(['Apple', 'Samsung', 'Anker', 'Belkin', 'Mophie', 'Baseus'])),
                $makeAttr('Güç', 'select', true, json_encode(['5W', '7.5W', '10W', '15W'])),
                $makeAttr('Tip', 'select', true, json_encode(['Pad', 'Stand', '3-in-1', 'MagSafe'])),
                $makeAttr('Uyumlu Cihazlar', 'text', false),
                $makeAttr('Hızlı Şarj', 'select', false, json_encode(['Var', 'Yok'])),
                $makeAttr('Adaptör Dahil', 'select', false, json_encode(['Evet', 'Hayır'])),
                $makeAttr('Renk', 'color', true),
            ];
        }

        if ($categoryName === 'Araç İçi Telefon Tutucu') {
            return [
                $makeAttr('Marka', 'select', true, json_encode(['Baseus', 'Ugreen', 'Anker', 'iOttie', 'Spigen', 'Generic'])),
                $makeAttr('Montaj Tipi', 'select', true, json_encode(['Torpido', 'Cam', 'Havalandırma', 'Mıknatıslı'])),
                $makeAttr('Uyumlu Ekran Boyutu', 'select', true, json_encode(['4-6"', '4-7"', '4-8"'])),
                $makeAttr('Kablosuz Şarj', 'select', false, json_encode(['Var', 'Yok'])),
                $makeAttr('Otomatik Kenetlenme', 'select', false, json_encode(['Var', 'Yok'])),
                $makeAttr('Renk', 'color', false),
            ];
        }

        if ($categoryName === 'Kulaklık (Kablolu & Kablosuz)') {
            return [
                $makeAttr('Marka', 'select', true, json_encode(['Apple', 'Samsung', 'Sony', 'Bose', 'JBL', 'Anker', 'Xiaomi', 'Huawei'])),
                $makeAttr('Model', 'text', true),
                $makeAttr('Tip', 'select', true, json_encode(['Kulak İçi (TWS)', 'Kulak Üstü', 'Kablolu'])),
                $makeAttr('Bağlantı', 'select', true, json_encode(['Bluetooth', '3.5mm Jack', 'USB-C', 'Lightning'])),
                $makeAttr('Bluetooth Versiyon', 'select', false, json_encode(['5.0', '5.1', '5.2', '5.3'])),
                $makeAttr('Aktif Gürültü Önleme (ANC)', 'select', false, json_encode(['Var', 'Yok'])),
                $makeAttr('Batarya Ömrü', 'number', false, null, 'saat'),
                $makeAttr('Su Geçirmezlik', 'select', false, json_encode(['IPX4', 'IPX5', 'IPX7', 'Yok'])),
                $makeAttr('Renk', 'color', true),
            ];
        }

        // Çevre Birimleri
        if ($categoryName === 'Klavye') {
            return [
                $makeAttr('Marka', 'select', true, json_encode(['Logitech', 'Razer', 'Corsair', 'SteelSeries', 'HyperX', 'Keychron', 'Asus'])),
                $makeAttr('Model', 'text', true),
                $makeAttr('Bağlantı', 'select', true, json_encode(['Kablolu (USB)', 'Kablosuz (2.4GHz)', 'Bluetooth', 'Multi-Device'])),
                $makeAttr('Switch Tipi', 'select', true, json_encode(['Cherry MX Red', 'Cherry MX Blue', 'Cherry MX Brown', 'Optik', 'Membran'])),
                $makeAttr('Layout', 'select', true, json_encode(['Full Size (100%)', 'TKL (80%)', '75%', '65%', '60%'])),
                $makeAttr('RGB Aydınlatma', 'select', false, json_encode(['RGB', 'Tek Renk', 'Yok'])),
                $makeAttr('Kullanım Amacı', 'select', true, json_encode(['Oyuncu', 'Ofis', 'Programlama'])),
                $makeAttr('Renk', 'color', true),
            ];
        }

        if ($categoryName === 'Mouse') {
            return [
                $makeAttr('Marka', 'select', true, json_encode(['Logitech', 'Razer', 'Corsair', 'SteelSeries', 'HyperX', 'Asus', 'Glorious'])),
                $makeAttr('Model', 'text', true),
                $makeAttr('Bağlantı', 'select', true, json_encode(['Kablolu (USB)', 'Kablosuz (2.4GHz)', 'Bluetooth', 'Multi-Device'])),
                $makeAttr('DPI', 'select', true, json_encode(['800-3200', '800-6400', '800-12000', '800-16000', '800-25600'])),
                $makeAttr('Sensör Tipi', 'select', false, json_encode(['Optik', 'Lazer'])),
                $makeAttr('Buton Sayısı', 'select', true, json_encode(['3', '5', '6', '7+'])),
                $makeAttr('RGB Aydınlatma', 'select', false, json_encode(['RGB', 'Tek Renk', 'Yok'])),
                $makeAttr('Kullanım Amacı', 'select', true, json_encode(['Oyuncu', 'Ofis', 'Ergonomik'])),
                $makeAttr('Ağırlık', 'number', false, null, 'gram'),
            ];
        }

        if ($categoryName === 'Webcam') {
            return [
                $makeAttr('Marka', 'select', true, json_encode(['Logitech', 'Razer', 'Microsoft', 'Ausdom', 'Creative'])),
                $makeAttr('Çözünürlük', 'select', true, json_encode(['720p (HD)', '1080p (Full HD)', '1440p (2K)', '2160p (4K)'])),
                $makeAttr('FPS', 'select', true, json_encode(['30 fps', '60 fps', '90 fps'])),
                $makeAttr('Görüş Açısı', 'select', false, json_encode(['65°', '78°', '90°', '120°'])),
                $makeAttr('Mikrofon', 'select', true, json_encode(['Stereo', 'Mono', 'Yok'])),
                $makeAttr('Otofokus', 'select', false, json_encode(['Var', 'Yok'])),
                $makeAttr('Bağlantı', 'select', true, json_encode(['USB-A', 'USB-C'])),
            ];
        }

        if ($categoryName === 'Hoparlör') {
            return [
                $makeAttr('Marka', 'select', true, json_encode(['JBL', 'Sony', 'Bose', 'Anker', 'Marshall', 'Ultimate Ears', 'Harman Kardon'])),
                $makeAttr('Model', 'text', true),
                $makeAttr('Güç', 'number', true, null, 'Watt'),
                $makeAttr('Bağlantı', 'select', true, json_encode(['Bluetooth', 'WiFi', 'Aux', 'Mix'])),
                $makeAttr('Bluetooth Versiyon', 'select', false, json_encode(['5.0', '5.1', '5.3'])),
                $makeAttr('Batarya Ömrü', 'number', false, null, 'saat'),
                $makeAttr('Su Geçirmezlik', 'select', false, json_encode(['IPX4', 'IPX5', 'IPX7', 'Yok'])),
                $makeAttr('Stereo Pairing', 'select', false, json_encode(['Var', 'Yok'])),
                $makeAttr('Renk', 'color', true),
            ];
        }

        if ($categoryName === 'Yazıcı & Tarayıcı') {
            return [
                $makeAttr('Marka', 'select', true, json_encode(['HP', 'Canon', 'Epson', 'Brother', 'Samsung', 'Xerox'])),
                $makeAttr('Model', 'text', true),
                $makeAttr('Tip', 'select', true, json_encode(['Lazer', 'Mürekkep Püskürtmeli', 'Tank Sistem'])),
                $makeAttr('Renkli/Siyah-Beyaz', 'select', true, json_encode(['Renkli', 'Siyah-Beyaz'])),
                $makeAttr('Fonksiyon', 'select', true, json_encode(['Sadece Yazıcı', 'Çok Fonksiyonlu (Yazıcı+Tarayıcı+Fotokopi)'])),
                $makeAttr('Tarama Çözünürlüğü', 'select', false, json_encode(['600 DPI', '1200 DPI', '2400 DPI', '4800 DPI'])),
                $makeAttr('WiFi', 'select', true, json_encode(['Var', 'Yok'])),
                $makeAttr('Otomatik Çift Taraflı Yazdırma', 'select', false, json_encode(['Var', 'Yok'])),
            ];
        }

        // Bilgisayar Bileşenleri / Diğer
        if ($categoryName === 'Bilgisayar Bileşenleri') {
            return [
                $makeAttr('Marka', 'text', true),
                $makeAttr('Model', 'text', true),
                $makeAttr('Tip', 'text', true),
                $makeAttr('Uyumluluk', 'text', false),
                $makeAttr('Garanti Süresi', 'select', true, json_encode(['3 Yıl', '2 Yıl', '1 Yıl'])),
            ];
        }

        if ($categoryName === 'Bilgisayarlar') {
            return [
                $makeAttr('Marka', 'text', true),
                $makeAttr('Model', 'text', true),
                $makeAttr('İşlemci', 'text', true),
                $makeAttr('RAM', 'text', true),
                $makeAttr('Depolama', 'text', true),
                $makeAttr('Garanti Süresi', 'select', true, json_encode(['2 Yıl', '1 Yıl'])),
            ];
        }

        if ($categoryName === 'Çevre Birimleri') {
            return [
                $makeAttr('Marka', 'text', true),
                $makeAttr('Model', 'text', true),
                $makeAttr('Tip', 'text', true),
                $makeAttr('Bağlantı', 'select', false, json_encode(['USB', 'Bluetooth', 'WiFi', 'Kablolu'])),
            ];
        }

        if ($categoryName === 'USB Bellek') {
            return [
                $makeAttr('Marka', 'select', true, json_encode(['SanDisk', 'Kingston', 'Samsung', 'Transcend', 'Corsair'])),
                $makeAttr('Kapasite', 'select', true, json_encode(['16 GB', '32 GB', '64 GB', '128 GB', '256 GB', '512 GB', '1 TB'])),
                $makeAttr('USB Versiyon', 'select', true, json_encode(['USB 2.0', 'USB 3.0', 'USB 3.1', 'USB 3.2', 'USB-C'])),
                $makeAttr('Okuma Hızı', 'number', false, null, 'MB/s'),
                $makeAttr('Yazma Hızı', 'number', false, null, 'MB/s'),
                $makeAttr('Renk', 'color', false),
            ];
        }

        if ($categoryName === 'Bellek Kartı') {
            return [
                $makeAttr('Marka', 'select', true, json_encode(['SanDisk', 'Samsung', 'Kingston', 'Lexar', 'Transcend'])),
                $makeAttr('Kapasite', 'select', true, json_encode(['32 GB', '64 GB', '128 GB', '256 GB', '512 GB', '1 TB'])),
                $makeAttr('Tip', 'select', true, json_encode(['microSD', 'SD', 'microSDXC', 'SDXC'])),
                $makeAttr('Hız Sınıfı', 'select', true, json_encode(['Class 10', 'U1', 'U3', 'V30', 'V60', 'V90'])),
                $makeAttr('Okuma Hızı', 'number', false, null, 'MB/s'),
                $makeAttr('Yazma Hızı', 'number', false, null, 'MB/s'),
                $makeAttr('Adaptör Dahil', 'select', false, json_encode(['Evet', 'Hayır'])),
            ];
        }

        if ($categoryName === 'Laptop Çantası') {
            return [
                $makeAttr('Marka', 'select', true, json_encode(['Targus', 'Case Logic', 'Samsonite', 'HP', 'Dell', 'Asus'])),
                $makeAttr('Uyumlu Ekran Boyutu', 'select', true, json_encode(['13"', '14"', '15.6"', '16"', '17.3"'])),
                $makeAttr('Tip', 'select', true, json_encode(['Çanta', 'Sırt Çantası', 'Kılıf', 'Sleeve'])),
                $makeAttr('Materyal', 'select', false, json_encode(['Polyester', 'Naylon', 'Deri', 'Neopren'])),
                $makeAttr('Bölme Sayısı', 'select', false, json_encode(['1', '2', '3', '4+'])),
                $makeAttr('Su Geçirmez', 'select', false, json_encode(['Evet', 'Hayır'])),
                $makeAttr('Renk', 'color', true),
            ];
        }

        if ($categoryName === 'Soğutucu Stand') {
            return [
                $makeAttr('Marka', 'select', true, json_encode(['Cooler Master', 'Thermaltake', 'Deepcool', 'Targus', 'Zalman'])),
                $makeAttr('Uyumlu Ekran Boyutu', 'select', true, json_encode(['12-15.6"', '12-17"', '15.6-17.3"'])),
                $makeAttr('Fan Sayısı', 'select', true, json_encode(['1 Fan', '2 Fan', '3 Fan', '4 Fan', '5 Fan', '6 Fan'])),
                $makeAttr('Fan Boyutu', 'select', false, json_encode(['120mm', '140mm', 'Mix'])),
                $makeAttr('USB Port', 'select', false, json_encode(['Var', 'Yok'])),
                $makeAttr('Yükseklik Ayarı', 'select', false, json_encode(['Var', 'Yok'])),
                $makeAttr('LED Aydınlatma', 'select', false, json_encode(['RGB', 'Tek Renk', 'Yok'])),
            ];
        }

        if ($categoryName === 'Aksesuarlar') {
            return [
                $makeAttr('Marka', 'text', true),
                $makeAttr('Model', 'text', true),
                $makeAttr('Tip', 'text', true),
                $makeAttr('Uyumluluk', 'text', false),
                $makeAttr('Renk', 'color', false),
            ];
        }

        if ($categoryName === 'Kulaklık & Mikrofon') {
            return [
                $makeAttr('Marka', 'select', true, json_encode(['Logitech', 'Razer', 'HyperX', 'SteelSeries', 'Corsair', 'Blue', 'Rode'])),
                $makeAttr('Model', 'text', true),
                $makeAttr('Tip', 'select', true, json_encode(['Kulaklık', 'Mikrofon', 'Headset (Kulaklık+Mikrofon)'])),
                $makeAttr('Bağlantı', 'select', true, json_encode(['USB', '3.5mm Jack', 'Kablosuz', 'XLR'])),
                $makeAttr('Özellik', 'select', false, json_encode(['Gürültü Önleme', '7.1 Surround', 'RGB', 'Katlanabilir'])),
                $makeAttr('Renk', 'color', false),
            ];
        }

        // Fallback - Genel özellikler
        return [
            $makeAttr('Marka', 'text', true),
            $makeAttr('Model', 'text', true),
            $makeAttr('Renk', 'color', false),
        ];
    }
}

