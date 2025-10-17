<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run()
    {
        // Önce tüm kategorileri temizle
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Category::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // ============================================================================
        // 1. KADIN KATEGORİSİ
        // ============================================================================
        $kadin = Category::create([
            'name' => 'Kadın',
            'slug' => 'kadin',
            'description' => 'Kadın giyim, ayakkabı ve aksesuar ürünleri',
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 1,
        ]);

        // Kadın Giyim
        $kadinGiyim = Category::create([
            'name' => 'Giyim',
            'slug' => 'kadin-giyim',
            'parent_id' => $kadin->id,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $kadinGiyimItems = ['Elbise', 'Bluz', 'Gömlek', 'T-shirt', 'Pantolon', 'Jean', 'Etek', 'Şort', 'Ceket', 'Mont', 'Kazak', 'Hırka', 'Sweatshirt', 'Kapri', 'Tayt'];
        foreach ($kadinGiyimItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => 'kadin-' . Str::slug($item),
                'parent_id' => $kadinGiyim->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Kadın Ayakkabı
        $kadinAyakkabi = Category::create([
            'name' => 'Ayakkabı',
            'slug' => 'kadin-ayakkabi',
            'parent_id' => $kadin->id,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $kadinAyakkabiItems = ['Spor Ayakkabı', 'Topuklu Ayakkabı', 'Düz Ayakkabı', 'Bot', 'Çizme', 'Sandalet', 'Terlik', 'Loafer'];
        foreach ($kadinAyakkabiItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => 'kadin-' . Str::slug($item),
                'parent_id' => $kadinAyakkabi->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Kadın Çanta
        $kadinCanta = Category::create([
            'name' => 'Çanta',
            'slug' => 'kadin-canta',
            'parent_id' => $kadin->id,
            'is_active' => true,
            'sort_order' => 3,
        ]);

        $kadinCantaItems = ['El Çantası', 'Omuz Çantası', 'Sırt Çantası', 'Cüzdan', 'Küçük Çanta', 'Valiz', 'Bavul'];
        foreach ($kadinCantaItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => 'kadin-' . Str::slug($item),
                'parent_id' => $kadinCanta->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Kadın Aksesuar
        $kadinAksesuar = Category::create([
            'name' => 'Aksesuar',
            'slug' => 'kadin-aksesuar',
            'parent_id' => $kadin->id,
            'is_active' => true,
            'sort_order' => 4,
        ]);

        $kadinAksesuarItems = ['Saat', 'Gözlük', 'Takı', 'Kemer', 'Şapka', 'Şal', 'Eşarp'];
        foreach ($kadinAksesuarItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => 'kadin-' . Str::slug($item),
                'parent_id' => $kadinAksesuar->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Kadın İç Giyim
        $kadinIcGiyim = Category::create([
            'name' => 'İç Giyim',
            'slug' => 'kadin-ic-giyim',
            'parent_id' => $kadin->id,
            'is_active' => true,
            'sort_order' => 5,
        ]);

        $kadinIcGiyimItems = ['Sütyen', 'İç Çamaşırı', 'Pijama', 'Gecelik', 'Korse'];
        foreach ($kadinIcGiyimItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => 'kadin-' . Str::slug($item),
                'parent_id' => $kadinIcGiyim->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Kadın Mücevher
        $kadinMucevher = Category::create([
            'name' => 'Mücevher',
            'slug' => 'kadin-mucevher',
            'parent_id' => $kadin->id,
            'is_active' => true,
            'sort_order' => 6,
        ]);

        $kadinMucevherItems = ['Yüzük', 'Kolye', 'Küpe', 'Bilezik', 'Broş'];
        foreach ($kadinMucevherItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $kadinMucevher->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // ============================================================================
        // 2. ERKEK KATEGORİSİ
        // ============================================================================
        $erkek = Category::create([
            'name' => 'Erkek',
            'slug' => 'erkek',
            'description' => 'Erkek giyim, ayakkabı ve aksesuar ürünleri',
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 2,
        ]);

        // Erkek Giyim
        $erkekGiyim = Category::create([
            'name' => 'Giyim',
            'slug' => 'erkek-giyim',
            'parent_id' => $erkek->id,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $erkekGiyimItems = ['Gömlek', 'T-shirt', 'Polo', 'Pantolon', 'Jean', 'Şort', 'Ceket', 'Mont', 'Kazak', 'Hırka', 'Sweatshirt', 'Takım Elbise', 'Blazer'];
        foreach ($erkekGiyimItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => 'erkek-' . Str::slug($item),
                'parent_id' => $erkekGiyim->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Erkek Ayakkabı
        $erkekAyakkabi = Category::create([
            'name' => 'Ayakkabı',
            'slug' => 'erkek-ayakkabi',
            'parent_id' => $erkek->id,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $erkekAyakkabiItems = ['Spor Ayakkabı', 'Klasik Ayakkabı', 'Bot', 'Çizme', 'Sandalet', 'Terlik', 'Loafer'];
        foreach ($erkekAyakkabiItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => 'erkek-' . Str::slug($item),
                'parent_id' => $erkekAyakkabi->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Erkek Aksesuar
        $erkekAksesuar = Category::create([
            'name' => 'Aksesuar',
            'slug' => 'erkek-aksesuar',
            'parent_id' => $erkek->id,
            'is_active' => true,
            'sort_order' => 3,
        ]);

        $erkekAksesuarItems = ['Saat', 'Gözlük', 'Kemer', 'Şapka', 'Kravat', 'Papyon', 'Çorap'];
        foreach ($erkekAksesuarItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => 'erkek-' . Str::slug($item),
                'parent_id' => $erkekAksesuar->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Erkek İç Giyim
        $erkekIcGiyim = Category::create([
            'name' => 'İç Giyim',
            'slug' => 'erkek-ic-giyim',
            'parent_id' => $erkek->id,
            'is_active' => true,
            'sort_order' => 4,
        ]);

        $erkekIcGiyimItems = ['İç Çamaşırı', 'Pijama', 'Atlet', 'Boxer'];
        foreach ($erkekIcGiyimItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => 'erkek-' . Str::slug($item),
                'parent_id' => $erkekIcGiyim->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // ============================================================================
        // 3. ANNE & ÇOCUK KATEGORİSİ
        // ============================================================================
        $anneCocuk = Category::create([
            'name' => 'Anne & Çocuk',
            'slug' => 'anne-cocuk',
            'description' => 'Bebek ve çocuk ürünleri',
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 3,
        ]);

        // Bebek Giyim
        $bebekGiyim = Category::create([
            'name' => 'Bebek Giyim',
            'slug' => 'bebek-giyim',
            'parent_id' => $anneCocuk->id,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $bebekGiyimItems = ['Bebek Tulumu', 'Bebek Body', 'Bebek Pantolonu', 'Bebek Elbisesi', 'Bebek Kazak', 'Bebek Mont'];
        foreach ($bebekGiyimItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $bebekGiyim->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Çocuk Giyim
        $cocukGiyim = Category::create([
            'name' => 'Çocuk Giyim',
            'slug' => 'cocuk-giyim',
            'parent_id' => $anneCocuk->id,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $cocukGiyimItems = ['Çocuk T-shirt', 'Çocuk Pantolon', 'Çocuk Elbise', 'Çocuk Mont', 'Çocuk Kazak'];
        foreach ($cocukGiyimItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $cocukGiyim->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Bebek Bakım
        $bebekBakim = Category::create([
            'name' => 'Bebek Bakım',
            'slug' => 'bebek-bakim',
            'parent_id' => $anneCocuk->id,
            'is_active' => true,
            'sort_order' => 3,
        ]);

        $bebekBakimItems = ['Bebek Bezi', 'Bebek Şampuanı', 'Bebek Kremi', 'Bebek Pudrası', 'Bebek Losyonu'];
        foreach ($bebekBakimItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $bebekBakim->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Bebek Beslenme
        $bebekBeslenme = Category::create([
            'name' => 'Bebek Beslenme',
            'slug' => 'bebek-beslenme',
            'parent_id' => $anneCocuk->id,
            'is_active' => true,
            'sort_order' => 4,
        ]);

        $bebekBeslenmeItems = ['Biberon', 'Emzik', 'Bebek Maması', 'Bebek Çayı', 'Bebek Bisküvisi'];
        foreach ($bebekBeslenmeItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $bebekBeslenme->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Oyuncak
        $oyuncak = Category::create([
            'name' => 'Oyuncak',
            'slug' => 'oyuncak',
            'parent_id' => $anneCocuk->id,
            'is_active' => true,
            'sort_order' => 5,
        ]);

        $oyuncakItems = ['Bebek Oyuncakları', 'Eğitici Oyuncaklar', 'Peluş Oyuncaklar', 'Araç Oyuncakları', 'Puzzle'];
        foreach ($oyuncakItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $oyuncak->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Bebek Odası
        $bebekOdasi = Category::create([
            'name' => 'Bebek Odası',
            'slug' => 'bebek-odasi',
            'parent_id' => $anneCocuk->id,
            'is_active' => true,
            'sort_order' => 6,
        ]);

        $bebekOdasiItems = ['Bebek Beşiği', 'Bebek Yatağı', 'Bebek Arabası', 'Bebek Koltuğu', 'Bebek Odası Dekorasyonu'];
        foreach ($bebekOdasiItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $bebekOdasi->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // ============================================================================
        // 4. EV & MOBİLYA KATEGORİSİ
        // ============================================================================
        $evMobilya = Category::create([
            'name' => 'Ev & Mobilya',
            'slug' => 'ev-mobilya',
            'description' => 'Ev dekorasyon ve mobilya ürünleri',
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 4,
        ]);

        // Oturma Grubu
        $oturmaGrubu = Category::create([
            'name' => 'Oturma Grubu',
            'slug' => 'oturma-grubu',
            'parent_id' => $evMobilya->id,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $oturmaGrubuItems = ['Koltuk Takımı', 'Kanepe', 'Koltuk', 'Sandalyeler', 'Masa', 'Sehpa'];
        foreach ($oturmaGrubuItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $oturmaGrubu->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Yatak Odası
        $yatakOdasi = Category::create([
            'name' => 'Yatak Odası',
            'slug' => 'yatak-odasi',
            'parent_id' => $evMobilya->id,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $yatakOdasiItems = ['Yatak', 'Yatak Odası Takımı', 'Gardırop', 'Komodin', 'Makyaj Masası'];
        foreach ($yatakOdasiItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $yatakOdasi->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Mutfak
        $mutfak = Category::create([
            'name' => 'Mutfak',
            'slug' => 'mutfak',
            'parent_id' => $evMobilya->id,
            'is_active' => true,
            'sort_order' => 3,
        ]);

        $mutfakItems = ['Mutfak Dolabı', 'Mutfak Masası', 'Mutfak Sandalyesi', 'Tezgah', 'Bulaşık Makinesi'];
        foreach ($mutfakItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => 'mutfak-' . Str::slug($item),
                'parent_id' => $mutfak->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Banyo
        $banyo = Category::create([
            'name' => 'Banyo',
            'slug' => 'banyo',
            'parent_id' => $evMobilya->id,
            'is_active' => true,
            'sort_order' => 4,
        ]);

        $banyoItems = ['Banyo Dolabı', 'Lavabo', 'Klozet', 'Banyo Aynası', 'Banyo Aksesuarları'];
        foreach ($banyoItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $banyo->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Dekorasyon
        $dekorasyon = Category::create([
            'name' => 'Dekorasyon',
            'slug' => 'dekorasyon',
            'parent_id' => $evMobilya->id,
            'is_active' => true,
            'sort_order' => 5,
        ]);

        $dekorasyonItems = ['Tablo', 'Vazo', 'Mum', 'Halı', 'Perde', 'Ayna'];
        foreach ($dekorasyonItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $dekorasyon->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Bahçe
        $bahce = Category::create([
            'name' => 'Bahçe',
            'slug' => 'bahce',
            'parent_id' => $evMobilya->id,
            'is_active' => true,
            'sort_order' => 6,
        ]);

        $bahceItems = ['Bahçe Mobilyası', 'Bahçe Dekorasyonu', 'Bahçe Aletleri', 'Saksı', 'Bahçe Işıkları'];
        foreach ($bahceItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $bahce->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // ============================================================================
        // 5. SÜPERMARKET KATEGORİSİ
        // ============================================================================
        $supermarket = Category::create([
            'name' => 'Süpermarket',
            'slug' => 'supermarket',
            'description' => 'Gıda ve günlük ihtiyaç ürünleri',
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 5,
        ]);

        // Gıda
        $gida = Category::create([
            'name' => 'Gıda',
            'slug' => 'gida',
            'parent_id' => $supermarket->id,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $gidaItems = ['Et & Tavuk', 'Balık', 'Süt & Süt Ürünleri', 'Ekmek & Pastane', 'Meyve & Sebze', 'Konserve', 'Dondurulmuş Gıda'];
        foreach ($gidaItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $gida->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // İçecek
        $icecek = Category::create([
            'name' => 'İçecek',
            'slug' => 'icecek',
            'parent_id' => $supermarket->id,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $icecekItems = ['Su', 'Gazlı İçecek', 'Meyve Suyu', 'Çay', 'Kahve', 'Alkollü İçecek'];
        foreach ($icecekItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $icecek->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Temizlik
        $temizlik = Category::create([
            'name' => 'Temizlik',
            'slug' => 'temizlik',
            'parent_id' => $supermarket->id,
            'is_active' => true,
            'sort_order' => 3,
        ]);

        $temizlikItems = ['Çamaşır Deterjanı', 'Bulaşık Deterjanı', 'Yüzey Temizleyici', 'Tuvalet Temizleyici', 'Sprey'];
        foreach ($temizlikItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $temizlik->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Kişisel Bakım (Süpermarket)
        $kisiselBakimSuper = Category::create([
            'name' => 'Kişisel Bakım',
            'slug' => 'supermarket-kisisel-bakim',
            'parent_id' => $supermarket->id,
            'is_active' => true,
            'sort_order' => 4,
        ]);

        $kisiselBakimSuperItems = ['Şampuan', 'Sabun', 'Diş Macunu', 'Deodorant', 'Krem'];
        foreach ($kisiselBakimSuperItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => 'super-' . Str::slug($item),
                'parent_id' => $kisiselBakimSuper->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Bebek & Çocuk (Süpermarket)
        $bebekCocukSuper = Category::create([
            'name' => 'Bebek & Çocuk',
            'slug' => 'supermarket-bebek-cocuk',
            'parent_id' => $supermarket->id,
            'is_active' => true,
            'sort_order' => 5,
        ]);

        $bebekCocukSuperItems = ['Bebek Bezi', 'Bebek Maması', 'Çocuk Şampuanı', 'Bebek Kremi'];
        foreach ($bebekCocukSuperItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => 'super-' . Str::slug($item),
                'parent_id' => $bebekCocukSuper->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Ev & Yaşam (Süpermarket)
        $evYasamSuper = Category::create([
            'name' => 'Ev & Yaşam',
            'slug' => 'supermarket-ev-yasam',
            'parent_id' => $supermarket->id,
            'is_active' => true,
            'sort_order' => 6,
        ]);

        $evYasamSuperItems = ['Tuvalet Kağıdı', 'Kağıt Havlu', 'Çöp Torbası', 'Bulaşık Süngeri'];
        foreach ($evYasamSuperItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $evYasamSuper->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // ============================================================================
        // 6. KOZMETİK KATEGORİSİ
        // ============================================================================
        $kozmetik = Category::create([
            'name' => 'Kozmetik',
            'slug' => 'kozmetik',
            'description' => 'Makyaj, cilt bakımı ve kişisel bakım ürünleri',
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 6,
        ]);

        // Makyaj
        $makyaj = Category::create([
            'name' => 'Makyaj',
            'slug' => 'makyaj',
            'parent_id' => $kozmetik->id,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $makyajItems = ['Fondöten', 'Ruj', 'Göz Kalemi', 'Maskara', 'Allık', 'Far', 'Oje'];
        foreach ($makyajItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $makyaj->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Cilt Bakımı
        $ciltBakim = Category::create([
            'name' => 'Cilt Bakımı',
            'slug' => 'cilt-bakim',
            'parent_id' => $kozmetik->id,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $ciltBakimItems = ['Nemlendirici', 'Temizleyici', 'Tonik', 'Serum', 'Güneş Kremi', 'Anti-aging'];
        foreach ($ciltBakimItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $ciltBakim->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Saç Bakımı
        $sacBakim = Category::create([
            'name' => 'Saç Bakımı',
            'slug' => 'sac-bakim',
            'parent_id' => $kozmetik->id,
            'is_active' => true,
            'sort_order' => 3,
        ]);

        $sacBakimItems = ['Şampuan', 'Saç Kremi', 'Saç Boyası', 'Saç Spreyi', 'Saç Maskesi'];
        foreach ($sacBakimItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => 'sac-' . Str::slug($item),
                'parent_id' => $sacBakim->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Parfüm
        $parfum = Category::create([
            'name' => 'Parfüm',
            'slug' => 'parfum',
            'parent_id' => $kozmetik->id,
            'is_active' => true,
            'sort_order' => 4,
        ]);

        $parfumItems = ['Kadın Parfümü', 'Erkek Parfümü', 'Unisex Parfüm', 'Deodorant', 'Vücut Spreyi'];
        foreach ($parfumItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $parfum->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Kişisel Bakım (Kozmetik)
        $kisiselBakimKozmetik = Category::create([
            'name' => 'Kişisel Bakım',
            'slug' => 'kozmetik-kisisel-bakim',
            'parent_id' => $kozmetik->id,
            'is_active' => true,
            'sort_order' => 5,
        ]);

        $kisiselBakimKozmetikItems = ['Epilasyon', 'Tıraş', 'Manikür', 'Pedikür', 'Vücut Bakımı'];
        foreach ($kisiselBakimKozmetikItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $kisiselBakimKozmetik->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // ============================================================================
        // 7. AYAKKABI & ÇANTA KATEGORİSİ
        // ============================================================================
        $ayakkabiCanta = Category::create([
            'name' => 'Ayakkabı & Çanta',
            'slug' => 'ayakkabi-canta',
            'description' => 'Kadın, erkek ve çocuk ayakkabı ve çanta',
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 7,
        ]);

        // Kadın Ayakkabı (Ana Kategori)
        $kadinAyakkabiAna = Category::create([
            'name' => 'Kadın Ayakkabı',
            'slug' => 'ayakkabi-kadin',
            'parent_id' => $ayakkabiCanta->id,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $kadinAyakkabiAnaItems = ['Topuklu Ayakkabı', 'Düz Ayakkabı', 'Spor Ayakkabı', 'Bot', 'Çizme', 'Sandalet', 'Terlik'];
        foreach ($kadinAyakkabiAnaItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => 'ayakkabi-kadin-' . Str::slug($item),
                'parent_id' => $kadinAyakkabiAna->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Erkek Ayakkabı (Ana Kategori)
        $erkekAyakkabiAna = Category::create([
            'name' => 'Erkek Ayakkabı',
            'slug' => 'ayakkabi-erkek',
            'parent_id' => $ayakkabiCanta->id,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $erkekAyakkabiAnaItems = ['Klasik Ayakkabı', 'Spor Ayakkabı', 'Bot', 'Çizme', 'Sandalet', 'Terlik'];
        foreach ($erkekAyakkabiAnaItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => 'ayakkabi-erkek-' . Str::slug($item),
                'parent_id' => $erkekAyakkabiAna->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Çocuk Ayakkabı (Ana Kategori)
        $cocukAyakkabiAna = Category::create([
            'name' => 'Çocuk Ayakkabı',
            'slug' => 'ayakkabi-cocuk',
            'parent_id' => $ayakkabiCanta->id,
            'is_active' => true,
            'sort_order' => 3,
        ]);

        $cocukAyakkabiAnaItems = ['Bebek Ayakkabı', 'Çocuk Spor Ayakkabı', 'Çocuk Bot', 'Çocuk Sandalet'];
        foreach ($cocukAyakkabiAnaItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $cocukAyakkabiAna->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Çanta (Ana Kategori)
        $cantaAna = Category::create([
            'name' => 'Çanta',
            'slug' => 'canta-ana',
            'parent_id' => $ayakkabiCanta->id,
            'is_active' => true,
            'sort_order' => 4,
        ]);

        $cantaAnaItems = ['El Çantası', 'Omuz Çantası', 'Sırt Çantası', 'Cüzdan', 'Valiz', 'Bavul'];
        foreach ($cantaAnaItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => 'canta-' . Str::slug($item),
                'parent_id' => $cantaAna->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Aksesuar (Ana Kategori)
        $aksesuarAna = Category::create([
            'name' => 'Aksesuar',
            'slug' => 'aksesuar-ana',
            'parent_id' => $ayakkabiCanta->id,
            'is_active' => true,
            'sort_order' => 5,
        ]);

        $aksesuarAnaItems = ['Kemer', 'Şapka', 'Gözlük', 'Saat', 'Takı'];
        foreach ($aksesuarAnaItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => 'aksesuar-' . Str::slug($item),
                'parent_id' => $aksesuarAna->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // ============================================================================
        // 8. SPOR & OUTDOOR KATEGORİSİ
        // ============================================================================
        $sporOutdoor = Category::create([
            'name' => 'Spor & Outdoor',
            'slug' => 'spor-outdoor',
            'description' => 'Spor giyim, fitness ve outdoor ürünleri',
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 8,
        ]);

        // Spor Giyim
        $sporGiyim = Category::create([
            'name' => 'Spor Giyim',
            'slug' => 'spor-giyim',
            'parent_id' => $sporOutdoor->id,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $sporGiyimItems = ['Spor T-shirt', 'Spor Şort', 'Spor Pantolon', 'Spor Ayakkabı', 'Spor Çorap', 'Spor Atlet'];
        foreach ($sporGiyimItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $sporGiyim->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Fitness
        $fitness = Category::create([
            'name' => 'Fitness',
            'slug' => 'fitness',
            'parent_id' => $sporOutdoor->id,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $fitnessItems = ['Dambıl', 'Halter', 'Koşu Bandı', 'Bisiklet', 'Yoga Matı', 'Fitness Topu'];
        foreach ($fitnessItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $fitness->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Outdoor
        $outdoor = Category::create([
            'name' => 'Outdoor',
            'slug' => 'outdoor',
            'parent_id' => $sporOutdoor->id,
            'is_active' => true,
            'sort_order' => 3,
        ]);

        $outdoorItems = ['Çadır', 'Uyku Tulumu', 'Sırt Çantası', 'Kamp Malzemeleri', 'Dağcılık', 'Balıkçılık'];
        foreach ($outdoorItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => 'outdoor-' . Str::slug($item),
                'parent_id' => $outdoor->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Takım Sporları
        $takimSporlari = Category::create([
            'name' => 'Takım Sporları',
            'slug' => 'takim-sporlari',
            'parent_id' => $sporOutdoor->id,
            'is_active' => true,
            'sort_order' => 4,
        ]);

        $takimSporlariItems = ['Futbol', 'Basketbol', 'Voleybol', 'Tenis', 'Badminton', 'Masa Tenisi'];
        foreach ($takimSporlariItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $takimSporlari->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Su Sporları
        $suSporlari = Category::create([
            'name' => 'Su Sporları',
            'slug' => 'su-sporlari',
            'parent_id' => $sporOutdoor->id,
            'is_active' => true,
            'sort_order' => 5,
        ]);

        $suSporlariItems = ['Yüzme', 'Dalış', 'Sörf', 'Kano', 'Kürek'];
        foreach ($suSporlariItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $suSporlari->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // ============================================================================
        // 9. KİTAP & KIRTASİYE & HOBİ KATEGORİSİ
        // ============================================================================
        $kitapKirtasiye = Category::create([
            'name' => 'Kitap & Kırtasiye & Hobi',
            'slug' => 'kitap-kirtasiye-hobi',
            'description' => 'Kitap, kırtasiye ve hobi ürünleri',
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 9,
        ]);

        // Kitap
        $kitap = Category::create([
            'name' => 'Kitap',
            'slug' => 'kitap',
            'parent_id' => $kitapKirtasiye->id,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $kitapItems = ['Roman', 'Hikaye', 'Şiir', 'Bilim Kurgu', 'Tarih', 'Biyografi', 'Çocuk Kitabı'];
        foreach ($kitapItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $kitap->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Kırtasiye
        $kirtasiye = Category::create([
            'name' => 'Kırtasiye',
            'slug' => 'kirtasiye',
            'parent_id' => $kitapKirtasiye->id,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $kirtasiyeItems = ['Kalem', 'Defter', 'Silgi', 'Cetvel', 'Makas', 'Yapıştırıcı', 'Zımba'];
        foreach ($kirtasiyeItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $kirtasiye->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Ofis Malzemeleri
        $ofisMalzemeleri = Category::create([
            'name' => 'Ofis Malzemeleri',
            'slug' => 'ofis-malzemeleri',
            'parent_id' => $kitapKirtasiye->id,
            'is_active' => true,
            'sort_order' => 3,
        ]);

        $ofisMalzemeleriItems = ['Dosya', 'Klasör', 'Zımba', 'Delgeç', 'Hesap Makinesi', 'Telefon'];
        foreach ($ofisMalzemeleriItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => 'ofis-' . Str::slug($item),
                'parent_id' => $ofisMalzemeleri->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Hobi
        $hobi = Category::create([
            'name' => 'Hobi',
            'slug' => 'hobi',
            'parent_id' => $kitapKirtasiye->id,
            'is_active' => true,
            'sort_order' => 4,
        ]);

        $hobiItems = ['Model Yapımı', 'El Sanatları', 'Resim', 'Müzik', 'Bahçıvanlık', 'Koleksiyon'];
        foreach ($hobiItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $hobi->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Eğitim
        $egitim = Category::create([
            'name' => 'Eğitim',
            'slug' => 'egitim',
            'parent_id' => $kitapKirtasiye->id,
            'is_active' => true,
            'sort_order' => 5,
        ]);

        $egitimItems = ['Ders Kitabı', 'Sözlük', 'Atlas', 'Ansiklopedi', 'Test Kitabı'];
        foreach ($egitimItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $egitim->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // ============================================================================
        // 10. ELEKTRONİK KATEGORİSİ (Detaylı)
        // ============================================================================
        $elektronik = Category::create([
            'name' => 'Elektronik',
            'slug' => 'elektronik',
            'description' => 'Elektronik ürünler ve teknoloji aksesuarları',
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 10,
        ]);

        // Cep Telefonu & Aksesuarları
        $phoneCategory = Category::create([
            'name' => 'Cep Telefonu & Aksesuarları',
            'slug' => 'cep-telefonu-aksesuarlari',
            'description' => 'Akıllı telefonlar ve aksesuarları',
            'parent_id' => $elektronik->id,
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 1,
        ]);

        $phones = Category::create([
            'name' => 'Cep Telefonu',
            'slug' => 'cep-telefonu',
            'parent_id' => $phoneCategory->id,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $phoneSubcategories = ['Akıllı Telefon', 'Tuşlu Telefon', 'Yenilenmiş Telefon'];
        foreach ($phoneSubcategories as $index => $subcategory) {
            Category::create([
                'name' => $subcategory,
                'slug' => Str::slug($subcategory),
                'parent_id' => $phones->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        $phoneAccessories = Category::create([
            'name' => 'Aksesuarlar',
            'slug' => 'telefon-aksesuarlari',
            'parent_id' => $phoneCategory->id,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $phoneAccessoryItems = [
            'Telefon Kılıfı', 'Ekran Koruyucu', 'Şarj Cihazı', 'Kablosuz Şarj',
            'Powerbank', 'Araç İçi Telefon Tutucu', 'Kulaklık (Kablolu & Kablosuz)', 'Bluetooth Hoparlör'
        ];
        foreach ($phoneAccessoryItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => 'telefon-' . Str::slug($item),
                'parent_id' => $phoneAccessories->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Bilgisayar & Tablet
        $computerCategory = Category::create([
            'name' => 'Bilgisayar & Tablet',
            'slug' => 'bilgisayar-tablet',
            'description' => 'Bilgisayarlar, tabletler ve bileşenleri',
            'parent_id' => $elektronik->id,
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 2,
        ]);

        $computers = Category::create([
            'name' => 'Bilgisayarlar',
            'slug' => 'bilgisayarlar',
            'parent_id' => $computerCategory->id,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $computerTypes = ['Laptop', 'Masaüstü', 'Tablet', 'Monitör'];
        foreach ($computerTypes as $index => $type) {
            Category::create([
                'name' => $type,
                'slug' => Str::slug($type),
                'parent_id' => $computers->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        $components = Category::create([
            'name' => 'Bilgisayar Bileşenleri',
            'slug' => 'bilgisayar-bilesenleri',
            'parent_id' => $computerCategory->id,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $componentItems = [
            'Anakart', 'İşlemci (CPU)', 'Ekran Kartı (GPU)', 'RAM',
            'SSD & HDD', 'Güç Kaynağı (PSU)', 'Kasa', 'Soğutucu & Fan'
        ];
        foreach ($componentItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $components->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        $peripherals = Category::create([
            'name' => 'Çevre Birimleri',
            'slug' => 'cevre-birimleri',
            'parent_id' => $computerCategory->id,
            'is_active' => true,
            'sort_order' => 3,
        ]);

        $peripheralItems = [
            'Klavye', 'Mouse', 'Webcam', 'Hoparlör',
            'Kulaklık & Mikrofon', 'Yazıcı & Tarayıcı', 'Harici HDD & SSD'
        ];
        foreach ($peripheralItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $peripherals->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        $computerAccessories = Category::create([
            'name' => 'Aksesuarlar',
            'slug' => 'bilgisayar-aksesuarlari',
            'parent_id' => $computerCategory->id,
            'is_active' => true,
            'sort_order' => 4,
        ]);

        $computerAccessoryItems = ['Laptop Çantası', 'Soğutucu Stand', 'USB Bellek', 'Bellek Kartı'];
        foreach ($computerAccessoryItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $computerAccessories->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // TV, Görüntü & Ses Sistemleri
        $tvCategory = Category::create([
            'name' => 'TV, Görüntü & Ses Sistemleri',
            'slug' => 'tv-goruntu-ses-sistemleri',
            'parent_id' => $elektronik->id,
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 3,
        ]);

        $television = Category::create([
            'name' => 'Televizyon',
            'slug' => 'televizyon',
            'parent_id' => $tvCategory->id,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $tvTypes = ['LED TV', 'OLED TV', 'QLED TV', 'Akıllı TV'];
        foreach ($tvTypes as $index => $type) {
            Category::create([
                'name' => $type,
                'slug' => Str::slug($type),
                'parent_id' => $television->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        Category::create([
            'name' => 'Projeksiyon',
            'slug' => 'projeksiyon',
            'parent_id' => $tvCategory->id,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        Category::create([
            'name' => 'Uydu Alıcı',
            'slug' => 'uydu-alici',
            'parent_id' => $tvCategory->id,
            'is_active' => true,
            'sort_order' => 3,
        ]);

        $soundSystems = Category::create([
            'name' => 'Ses Sistemleri',
            'slug' => 'ses-sistemleri',
            'parent_id' => $tvCategory->id,
            'is_active' => true,
            'sort_order' => 4,
        ]);

        $soundItems = ['Soundbar', 'Ev Sinema Sistemi', 'Bluetooth Hoparlör', 'Kulaklık', 'Mikrofon', 'Amfi'];
        foreach ($soundItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $soundSystems->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Beyaz Eşya & Elektrikli Ev Aletleri
        $applianceCategory = Category::create([
            'name' => 'Beyaz Eşya & Elektrikli Ev Aletleri',
            'slug' => 'beyaz-esya-elektrikli-ev-aletleri',
            'parent_id' => $elektronik->id,
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 4,
        ]);

        $majorAppliances = Category::create([
            'name' => 'Büyük Beyaz Eşya',
            'slug' => 'buyuk-beyaz-esya',
            'parent_id' => $applianceCategory->id,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $majorApplianceItems = [
            'Buzdolabı', 'Çamaşır Makinesi', 'Kurutma Makinesi',
            'Bulaşık Makinesi', 'Fırın', 'Ankastre Set'
        ];
        foreach ($majorApplianceItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $majorAppliances->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        $smallAppliances = Category::create([
            'name' => 'Küçük Ev Aletleri',
            'slug' => 'kucuk-ev-aletleri',
            'parent_id' => $applianceCategory->id,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $smallApplianceItems = [
            'Süpürge (Dikey, Robot, Toz Torbalı/Torbasız)', 'Mikser & Blender',
            'Kahve Makinesi', 'Su Isıtıcı (Kettle)', 'Ütü',
            'Saç Kurutma Makinesi', 'Tıraş Makinesi'
        ];
        foreach ($smallApplianceItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $smallAppliances->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Oyun & Konsol
        $gamingCategory = Category::create([
            'name' => 'Oyun & Konsol',
            'slug' => 'oyun-konsol',
            'parent_id' => $elektronik->id,
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 5,
        ]);

        $consoles = Category::create([
            'name' => 'Oyun Konsolları',
            'slug' => 'oyun-konsollari',
            'parent_id' => $gamingCategory->id,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $consoleTypes = ['PlayStation', 'Xbox', 'Nintendo'];
        foreach ($consoleTypes as $index => $type) {
            Category::create([
                'name' => $type,
                'slug' => Str::slug($type),
                'parent_id' => $consoles->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        Category::create([
            'name' => 'Konsol Oyunları',
            'slug' => 'konsol-oyunlari',
            'parent_id' => $gamingCategory->id,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $consoleAccessories = Category::create([
            'name' => 'Konsol Aksesuarları',
            'slug' => 'konsol-aksesuarlari',
            'parent_id' => $gamingCategory->id,
            'is_active' => true,
            'sort_order' => 3,
        ]);

        $consoleAccessoryItems = ['Gamepad', 'Joystick', 'VR Gözlük'];
        foreach ($consoleAccessoryItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $consoleAccessories->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        Category::create([
            'name' => 'Gaming Bilgisayar',
            'slug' => 'gaming-bilgisayar',
            'parent_id' => $gamingCategory->id,
            'is_active' => true,
            'sort_order' => 4,
        ]);

        Category::create([
            'name' => 'Gaming Laptop',
            'slug' => 'gaming-laptop',
            'parent_id' => $gamingCategory->id,
            'is_active' => true,
            'sort_order' => 5,
        ]);

        $gamingEquipment = Category::create([
            'name' => 'Gaming Ekipmanları',
            'slug' => 'gaming-ekipmanlari',
            'parent_id' => $gamingCategory->id,
            'is_active' => true,
            'sort_order' => 6,
        ]);

        $gamingEquipmentItems = ['Oyuncu Mouse', 'Oyuncu Klavye', 'Gaming Kulaklık', 'Oyuncu Koltuğu', 'Mouse Pad'];
        foreach ($gamingEquipmentItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $gamingEquipment->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Fotoğraf & Kamera
        $cameraCategory = Category::create([
            'name' => 'Fotoğraf & Kamera',
            'slug' => 'fotograf-kamera',
            'parent_id' => $elektronik->id,
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 6,
        ]);

        $cameras = Category::create([
            'name' => 'Kameralar',
            'slug' => 'kameralar',
            'parent_id' => $cameraCategory->id,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $cameraTypes = [
            'Dijital Fotoğraf Makinesi', 'DSLR Fotoğraf Makinesi',
            'Aynasız (Mirrorless) Kamera', 'Aksiyon Kamerası', 'Drone'
        ];
        foreach ($cameraTypes as $index => $type) {
            Category::create([
                'name' => $type,
                'slug' => Str::slug($type),
                'parent_id' => $cameras->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        $lenses = Category::create([
            'name' => 'Lensler',
            'slug' => 'lensler',
            'parent_id' => $cameraCategory->id,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $lensTypes = ['Standart Lens', 'Telefoto Lens', 'Geniş Açı Lens', 'Makro Lens'];
        foreach ($lensTypes as $index => $type) {
            Category::create([
                'name' => $type,
                'slug' => Str::slug($type),
                'parent_id' => $lenses->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        $cameraAccessories = Category::create([
            'name' => 'Aksesuarlar',
            'slug' => 'kamera-aksesuarlari',
            'parent_id' => $cameraCategory->id,
            'is_active' => true,
            'sort_order' => 3,
        ]);

        $cameraAccessoryItems = ['Tripod', 'Hafıza Kartı', 'Kamera Çantası', 'Filtre'];
        foreach ($cameraAccessoryItems as $index => $item) {
            Category::create([
                'name' => $item,
                'slug' => Str::slug($item),
                'parent_id' => $cameraAccessories->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        $this->command->info('✅ Tüm kategoriler başarıyla oluşturuldu!');
        $totalCategories = Category::count();
        $mainCategories = Category::whereNull('parent_id')->count();
        $this->command->info("📊 Toplam: {$totalCategories} kategori ({$mainCategories} ana kategori)");
    }
}