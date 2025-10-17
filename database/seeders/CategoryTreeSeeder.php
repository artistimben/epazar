<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoryTreeSeeder extends Seeder
{
    public function run()
    {
        // Önce tüm kategorileri temizle
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Category::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // ============================================================================
        // 4 SEVİYELİ KATEGORİ AĞACI
        // ============================================================================

        // 1. SEVİYE - ANA KATEGORİLER
        $kadin = Category::create([
            'name' => 'Kadın',
            'slug' => 'kadin',
            'description' => 'Kadın giyim, ayakkabı ve aksesuar ürünleri',
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 1,
        ]);

        $erkek = Category::create([
            'name' => 'Erkek',
            'slug' => 'erkek',
            'description' => 'Erkek giyim, ayakkabı ve aksesuar ürünleri',
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 2,
        ]);

        $elektronik = Category::create([
            'name' => 'Elektronik',
            'slug' => 'elektronik',
            'description' => 'Elektronik ürünler ve teknoloji aksesuarları',
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 3,
        ]);

        $evMobilya = Category::create([
            'name' => 'Ev & Mobilya',
            'slug' => 'ev-mobilya',
            'description' => 'Ev dekorasyon ve mobilya ürünleri',
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 4,
        ]);

        $supermarket = Category::create([
            'name' => 'Süpermarket',
            'slug' => 'supermarket',
            'description' => 'Gıda ve günlük ihtiyaç ürünleri',
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 5,
        ]);

        // ============================================================================
        // KADIN KATEGORİSİ - 4 SEVİYE
        // ============================================================================

        // 2. SEVİYE - Kadın Giyim
        $kadinGiyim = Category::create([
            'name' => 'Giyim',
            'slug' => 'kadin-giyim',
            'parent_id' => $kadin->id,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        // 3. SEVİYE - Kadın Giyim Alt Kategorileri
        $kadinUstGiyim = Category::create([
            'name' => 'Üst Giyim',
            'slug' => 'kadin-ust-giyim',
            'parent_id' => $kadinGiyim->id,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $kadinAltGiyim = Category::create([
            'name' => 'Alt Giyim',
            'slug' => 'kadin-alt-giyim',
            'parent_id' => $kadinGiyim->id,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $kadinDisGiyim = Category::create([
            'name' => 'Dış Giyim',
            'slug' => 'kadin-dis-giyim',
            'parent_id' => $kadinGiyim->id,
            'is_active' => true,
            'sort_order' => 3,
        ]);

        // 4. SEVİYE - Üst Giyim Alt Kategorileri
        $kadinUstGiyimItems = [
            ['name' => 'Bluz', 'slug' => 'kadin-bluz'],
            ['name' => 'Gömlek', 'slug' => 'kadin-gomlek'],
            ['name' => 'T-shirt', 'slug' => 'kadin-t-shirt'],
            ['name' => 'Kazak', 'slug' => 'kadin-kazak'],
            ['name' => 'Hırka', 'slug' => 'kadin-hirka'],
        ];
        foreach ($kadinUstGiyimItems as $index => $item) {
            Category::create([
                'name' => $item['name'],
                'slug' => $item['slug'],
                'parent_id' => $kadinUstGiyim->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // 4. SEVİYE - Alt Giyim Alt Kategorileri
        $kadinAltGiyimItems = [
            ['name' => 'Pantolon', 'slug' => 'kadin-pantolon'],
            ['name' => 'Jean', 'slug' => 'kadin-jean'],
            ['name' => 'Etek', 'slug' => 'kadin-etek'],
            ['name' => 'Şort', 'slug' => 'kadin-short'],
            ['name' => 'Tayt', 'slug' => 'kadin-tayt'],
        ];
        foreach ($kadinAltGiyimItems as $index => $item) {
            Category::create([
                'name' => $item['name'],
                'slug' => $item['slug'],
                'parent_id' => $kadinAltGiyim->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // 4. SEVİYE - Dış Giyim Alt Kategorileri
        $kadinDisGiyimItems = [
            ['name' => 'Ceket', 'slug' => 'kadin-ceket'],
            ['name' => 'Mont', 'slug' => 'kadin-mont'],
            ['name' => 'Elbise', 'slug' => 'kadin-elbise'],
            ['name' => 'Trençkot', 'slug' => 'kadin-trenckot'],
        ];
        foreach ($kadinDisGiyimItems as $index => $item) {
            Category::create([
                'name' => $item['name'],
                'slug' => $item['slug'],
                'parent_id' => $kadinDisGiyim->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // 2. SEVİYE - Kadın Ayakkabı
        $kadinAyakkabi = Category::create([
            'name' => 'Ayakkabı',
            'slug' => 'kadin-ayakkabi',
            'parent_id' => $kadin->id,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        // 3. SEVİYE - Kadın Ayakkabı Alt Kategorileri
        $kadinGunlukAyakkabi = Category::create([
            'name' => 'Günlük Ayakkabı',
            'slug' => 'kadin-gunluk-ayakkabi',
            'parent_id' => $kadinAyakkabi->id,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $kadinSporAyakkabi = Category::create([
            'name' => 'Spor Ayakkabı',
            'slug' => 'kadin-spor-ayakkabi',
            'parent_id' => $kadinAyakkabi->id,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        // 4. SEVİYE - Günlük Ayakkabı Alt Kategorileri
        $kadinGunlukAyakkabiItems = [
            ['name' => 'Topuklu Ayakkabı', 'slug' => 'kadin-topuklu-ayakkabi'],
            ['name' => 'Düz Ayakkabı', 'slug' => 'kadin-duz-ayakkabi'],
            ['name' => 'Loafer', 'slug' => 'kadin-loafer'],
            ['name' => 'Sandalet', 'slug' => 'kadin-sandalet'],
        ];
        foreach ($kadinGunlukAyakkabiItems as $index => $item) {
            Category::create([
                'name' => $item['name'],
                'slug' => $item['slug'],
                'parent_id' => $kadinGunlukAyakkabi->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // 4. SEVİYE - Spor Ayakkabı Alt Kategorileri
        $kadinSporAyakkabiItems = [
            ['name' => 'Koşu Ayakkabısı', 'slug' => 'kadin-kosu-ayakkabisi'],
            ['name' => 'Fitness Ayakkabısı', 'slug' => 'kadin-fitness-ayakkabisi'],
            ['name' => 'Yürüyüş Ayakkabısı', 'slug' => 'kadin-yuruyus-ayakkabisi'],
        ];
        foreach ($kadinSporAyakkabiItems as $index => $item) {
            Category::create([
                'name' => $item['name'],
                'slug' => $item['slug'],
                'parent_id' => $kadinSporAyakkabi->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // ============================================================================
        // ELEKTRONİK KATEGORİSİ - 4 SEVİYE
        // ============================================================================

        // 2. SEVİYE - Cep Telefonu
        $cepTelefonu = Category::create([
            'name' => 'Cep Telefonu',
            'slug' => 'cep-telefonu',
            'parent_id' => $elektronik->id,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        // 3. SEVİYE - Telefon Türleri
        $akilliTelefon = Category::create([
            'name' => 'Akıllı Telefon',
            'slug' => 'akilli-telefon',
            'parent_id' => $cepTelefonu->id,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $telefonAksesuar = Category::create([
            'name' => 'Telefon Aksesuarları',
            'slug' => 'telefon-aksesuarlari',
            'parent_id' => $cepTelefonu->id,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        // 4. SEVİYE - Akıllı Telefon Markaları
        $akilliTelefonMarkalari = [
            ['name' => 'iPhone', 'slug' => 'iphone'],
            ['name' => 'Samsung Galaxy', 'slug' => 'samsung-galaxy'],
            ['name' => 'Huawei', 'slug' => 'huawei'],
            ['name' => 'Xiaomi', 'slug' => 'xiaomi'],
            ['name' => 'Oppo', 'slug' => 'oppo'],
        ];
        foreach ($akilliTelefonMarkalari as $index => $item) {
            Category::create([
                'name' => $item['name'],
                'slug' => $item['slug'],
                'parent_id' => $akilliTelefon->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // 4. SEVİYE - Telefon Aksesuarları
        $telefonAksesuarItems = [
            ['name' => 'Telefon Kılıfı', 'slug' => 'telefon-kilifi'],
            ['name' => 'Ekran Koruyucu', 'slug' => 'ekran-koruyucu'],
            ['name' => 'Şarj Cihazı', 'slug' => 'sarj-cihazi'],
            ['name' => 'Powerbank', 'slug' => 'powerbank'],
            ['name' => 'Kulaklık', 'slug' => 'kulaklik'],
        ];
        foreach ($telefonAksesuarItems as $index => $item) {
            Category::create([
                'name' => $item['name'],
                'slug' => $item['slug'],
                'parent_id' => $telefonAksesuar->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // 2. SEVİYE - Bilgisayar
        $bilgisayar = Category::create([
            'name' => 'Bilgisayar',
            'slug' => 'bilgisayar',
            'parent_id' => $elektronik->id,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        // 3. SEVİYE - Bilgisayar Türleri
        $laptop = Category::create([
            'name' => 'Laptop',
            'slug' => 'laptop',
            'parent_id' => $bilgisayar->id,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $masaustu = Category::create([
            'name' => 'Masaüstü',
            'slug' => 'masaustu',
            'parent_id' => $bilgisayar->id,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        // 4. SEVİYE - Laptop Markaları
        $laptopMarkalari = [
            ['name' => 'Apple MacBook', 'slug' => 'apple-macbook'],
            ['name' => 'Dell', 'slug' => 'dell-laptop'],
            ['name' => 'HP', 'slug' => 'hp-laptop'],
            ['name' => 'Lenovo', 'slug' => 'lenovo-laptop'],
            ['name' => 'Asus', 'slug' => 'asus-laptop'],
        ];
        foreach ($laptopMarkalari as $index => $item) {
            Category::create([
                'name' => $item['name'],
                'slug' => $item['slug'],
                'parent_id' => $laptop->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // 4. SEVİYE - Masaüstü Bileşenleri
        $masaustuBilesenleri = [
            ['name' => 'Anakart', 'slug' => 'anakart'],
            ['name' => 'İşlemci (CPU)', 'slug' => 'islemci-cpu'],
            ['name' => 'Ekran Kartı (GPU)', 'slug' => 'ekran-karti-gpu'],
            ['name' => 'RAM', 'slug' => 'ram'],
            ['name' => 'SSD', 'slug' => 'ssd'],
        ];
        foreach ($masaustuBilesenleri as $index => $item) {
            Category::create([
                'name' => $item['name'],
                'slug' => $item['slug'],
                'parent_id' => $masaustu->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // ============================================================================
        // EV & MOBİLYA KATEGORİSİ - 4 SEVİYE
        // ============================================================================

        // 2. SEVİYE - Oturma Grubu
        $oturmaGrubu = Category::create([
            'name' => 'Oturma Grubu',
            'slug' => 'oturma-grubu',
            'parent_id' => $evMobilya->id,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        // 3. SEVİYE - Oturma Grubu Alt Kategorileri
        $koltuk = Category::create([
            'name' => 'Koltuk',
            'slug' => 'koltuk',
            'parent_id' => $oturmaGrubu->id,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $kanepe = Category::create([
            'name' => 'Kanepe',
            'slug' => 'kanepe',
            'parent_id' => $oturmaGrubu->id,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        // 4. SEVİYE - Koltuk Türleri
        $koltukTurleri = [
            ['name' => 'Tekli Koltuk', 'slug' => 'tekli-koltuk'],
            ['name' => 'İkili Koltuk', 'slug' => 'ikili-koltuk'],
            ['name' => 'Üçlü Koltuk', 'slug' => 'uclu-koltuk'],
            ['name' => 'Köşe Koltuk', 'slug' => 'kose-koltuk'],
        ];
        foreach ($koltukTurleri as $index => $item) {
            Category::create([
                'name' => $item['name'],
                'slug' => $item['slug'],
                'parent_id' => $koltuk->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // 4. SEVİYE - Kanepe Türleri
        $kanepeTurleri = [
            ['name' => 'L Koltuk', 'slug' => 'l-koltuk'],
            ['name' => 'U Koltuk', 'slug' => 'u-koltuk'],
            ['name' => 'Modüler Koltuk', 'slug' => 'moduler-koltuk'],
            ['name' => 'Yataklı Koltuk', 'slug' => 'yatakli-koltuk'],
        ];
        foreach ($kanepeTurleri as $index => $item) {
            Category::create([
                'name' => $item['name'],
                'slug' => $item['slug'],
                'parent_id' => $kanepe->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // ============================================================================
        // SÜPERMARKET KATEGORİSİ - 4 SEVİYE
        // ============================================================================

        // 2. SEVİYE - Gıda
        $gida = Category::create([
            'name' => 'Gıda',
            'slug' => 'gida',
            'parent_id' => $supermarket->id,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        // 3. SEVİYE - Gıda Alt Kategorileri
        $etTavuk = Category::create([
            'name' => 'Et & Tavuk',
            'slug' => 'et-tavuk',
            'parent_id' => $gida->id,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $sutUrunleri = Category::create([
            'name' => 'Süt & Süt Ürünleri',
            'slug' => 'sut-sut-urunleri',
            'parent_id' => $gida->id,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        // 4. SEVİYE - Et & Tavuk Alt Kategorileri
        $etTavukItems = [
            ['name' => 'Kırmızı Et', 'slug' => 'kirmizi-et'],
            ['name' => 'Beyaz Et', 'slug' => 'beyaz-et'],
            ['name' => 'Şarküteri', 'slug' => 'sarkuteri'],
            ['name' => 'Hazır Et Ürünleri', 'slug' => 'hazir-et-urunleri'],
        ];
        foreach ($etTavukItems as $index => $item) {
            Category::create([
                'name' => $item['name'],
                'slug' => $item['slug'],
                'parent_id' => $etTavuk->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // 4. SEVİYE - Süt & Süt Ürünleri Alt Kategorileri
        $sutUrunleriItems = [
            ['name' => 'Süt', 'slug' => 'sut'],
            ['name' => 'Peynir', 'slug' => 'peynir'],
            ['name' => 'Yoğurt', 'slug' => 'yogurt'],
            ['name' => 'Tereyağı', 'slug' => 'tereyagi'],
            ['name' => 'Krema', 'slug' => 'krema'],
        ];
        foreach ($sutUrunleriItems as $index => $item) {
            Category::create([
                'name' => $item['name'],
                'slug' => $item['slug'],
                'parent_id' => $sutUrunleri->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        $this->command->info('✅ 4 seviyeli kategori ağacı başarıyla oluşturuldu!');
        $totalCategories = Category::count();
        $mainCategories = Category::whereNull('parent_id')->count();
        $level2Categories = Category::whereNotNull('parent_id')->whereIn('parent_id', Category::whereNull('parent_id')->pluck('id'))->count();
        $level3Categories = Category::whereNotNull('parent_id')->whereIn('parent_id', Category::whereNotNull('parent_id')->whereIn('parent_id', Category::whereNull('parent_id')->pluck('id'))->pluck('id'))->count();
        $level4Categories = Category::whereNotNull('parent_id')->whereIn('parent_id', Category::whereNotNull('parent_id')->whereIn('parent_id', Category::whereNotNull('parent_id')->whereIn('parent_id', Category::whereNull('parent_id')->pluck('id'))->pluck('id'))->pluck('id'))->count();
        
        $this->command->info("📊 Kategori İstatistikleri:");
        $this->command->info("   1. Seviye (Ana): {$mainCategories}");
        $this->command->info("   2. Seviye: {$level2Categories}");
        $this->command->info("   3. Seviye: {$level3Categories}");
        $this->command->info("   4. Seviye: {$level4Categories}");
        $this->command->info("   Toplam: {$totalCategories} kategori");
    }
}
