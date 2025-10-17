<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class ExtendedCategorySeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🚀 Genişletilmiş kategori seeder başlatılıyor...');

        // Mevcut kategorileri al
        $existingCategories = Category::all();
        $categoryCount = $existingCategories->count();

        // Her ana kategori için daha detaylı alt kategoriler ekle
        $mainCategories = Category::whereNull('parent_id')->get();

        foreach ($mainCategories as $mainCategory) {
            $this->addDetailedSubcategories($mainCategory, $categoryCount);
        }

        $finalCount = Category::count();
        $addedCount = $finalCount - $categoryCount;

        $this->command->info("✅ Genişletilmiş kategori seeder tamamlandı!");
        $this->command->info("📊 Eklenen: {$addedCount} kategori, Toplam: {$finalCount} kategori");
    }

    private function addDetailedSubcategories($mainCategory, &$categoryCount)
    {
        $subcategories = $mainCategory->children;

        foreach ($subcategories as $subCategory) {
            // Her alt kategori için daha detaylı alt kategoriler ekle
            $this->addThirdLevelCategories($subCategory, $categoryCount);
        }
    }

    private function addThirdLevelCategories($subCategory, &$categoryCount)
    {
        $thirdLevelItems = $this->getThirdLevelItems($subCategory->name);
        
        foreach ($thirdLevelItems as $item) {
            $baseSlug = Str::slug($subCategory->slug . '-' . $item);
            $slug = $baseSlug;
            $counter = 1;
            
            // Unique slug kontrolü
            while (Category::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }
            
            Category::create([
                'name' => $item,
                'slug' => $slug,
                'parent_id' => $subCategory->id,
                'is_active' => true,
                'sort_order' => $counter,
            ]);
            $categoryCount++;
        }
    }

    private function getThirdLevelItems($subCategoryName)
    {
        $items = [
            'Giyim' => [
                'Kısa Kollu', 'Uzun Kollu', 'Yarım Kollu', 'Kolsuz', 'V Yaka', 'Yuvarlak Yaka', 'Polo Yaka',
                'Yaka Detaylı', 'Düğmeli', 'Çıtçıtlı', 'Fermuarlı', 'Önü Açık', 'Önü Kapalı', 'Slim Fit',
                'Regular Fit', 'Oversize', 'Dar Kesim', 'Geniş Kesim', 'Bel Detaylı', 'Bel Düz', 'Yüksek Bel',
                'Düşük Bel', 'Normal Bel', 'Kemerli', 'Kemersiz', 'Cep Detaylı', 'Cepsiz', 'Yan Cep',
                'Arka Cep', 'Ön Cep', 'Diz Detaylı', 'Diz Düz', 'Yırtık', 'Yırtıksız', 'Yıpranmış',
                'Yıpranmamış', 'Vintage', 'Modern', 'Klasik', 'Trend', 'Retro', 'Minimalist', 'Şık'
            ],
            'Ayakkabı' => [
                'Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Pembe',
                'Mor', 'Turuncu', 'Lacivert', 'Bej', 'Krem', 'Füme', 'Bordo', 'Haki', 'Turkuaz',
                'Altın', 'Gümüş', 'Bronz', 'Gümüş', 'Mat', 'Parlak', 'Saten', 'Deri', 'Süet',
                'Kumaş', 'Plastik', 'Kauçuk', 'Kösele', 'Sentetik', 'Doğal', 'Yapay', 'Organik'
            ],
            'Çanta' => [
                'Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Pembe',
                'Mor', 'Turuncu', 'Lacivert', 'Bej', 'Krem', 'Füme', 'Bordo', 'Haki', 'Turkuaz',
                'Deri', 'Süet', 'Kumaş', 'Plastik', 'Kauçuk', 'Sentetik', 'Doğal', 'Yapay', 'Organik',
                'Küçük', 'Orta', 'Büyük', 'Ekstra Büyük', 'Mini', 'Midi', 'Maxi', 'Oversize'
            ],
            'Aksesuar' => [
                'Altın', 'Gümüş', 'Bronz', 'Gümüş', 'Mat', 'Parlak', 'Saten', 'Deri', 'Süet',
                'Kumaş', 'Plastik', 'Kauçuk', 'Sentetik', 'Doğal', 'Yapay', 'Organik', 'Küçük',
                'Orta', 'Büyük', 'Ekstra Büyük', 'Mini', 'Midi', 'Maxi', 'Oversize', 'Siyah',
                'Beyaz', 'Kahverengi', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Pembe'
            ],
            'Mücevher' => [
                'Altın', 'Gümüş', 'Bronz', 'Gümüş', 'Mat', 'Parlak', 'Saten', 'Deri', 'Süet',
                'Kumaş', 'Plastik', 'Kauçuk', 'Sentetik', 'Doğal', 'Yapay', 'Organik', 'Küçük',
                'Orta', 'Büyük', 'Ekstra Büyük', 'Mini', 'Midi', 'Maxi', 'Oversize', 'Siyah',
                'Beyaz', 'Kahverengi', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Pembe',
                'Elmas', 'Pırlanta', 'Yakut', 'Zümrüt', 'Safir', 'İnci', 'Opal', 'Ametist'
            ],
            'İç Giyim' => [
                'Pamuk', 'Polyester', 'Viskon', 'Modal', 'Bambu', 'İpek', 'Yün', 'Akrilik',
                'Naylon', 'Elastan', 'Lycra', 'Spandex', 'Küçük', 'Orta', 'Büyük', 'Ekstra Büyük',
                'S', 'M', 'L', 'XL', 'XXL', 'XXXL', 'Siyah', 'Beyaz', 'Kahverengi', 'Gri',
                'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Pembe', 'Mor', 'Turuncu', 'Lacivert'
            ],
            'Bebek Giyim' => [
                '0-3 Ay', '3-6 Ay', '6-9 Ay', '9-12 Ay', '12-18 Ay', '18-24 Ay', '2-3 Yaş',
                '3-4 Yaş', '4-5 Yaş', '5-6 Yaş', 'Pamuk', 'Polyester', 'Viskon', 'Modal',
                'Bambu', 'İpek', 'Yün', 'Akrilik', 'Naylon', 'Elastan', 'Lycra', 'Spandex',
                'Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı'
            ],
            'Çocuk Giyim' => [
                '4-5 Yaş', '5-6 Yaş', '6-7 Yaş', '7-8 Yaş', '8-9 Yaş', '9-10 Yaş', '10-11 Yaş',
                '11-12 Yaş', '12-13 Yaş', '13-14 Yaş', '14-15 Yaş', '15-16 Yaş', 'Pamuk', 'Polyester',
                'Viskon', 'Modal', 'Bambu', 'İpek', 'Yün', 'Akrilik', 'Naylon', 'Elastan', 'Lycra'
            ],
            'Bebek Bakım' => [
                '0-6 Ay', '6-12 Ay', '12-18 Ay', '18-24 Ay', '2-3 Yaş', '3-4 Yaş', '4-5 Yaş',
                '5-6 Yaş', 'Doğal', 'Organik', 'Hipoalerjenik', 'Parfümsüz', 'Parfümlü', 'Kokulu',
                'Kokusuz', 'Hassas Cilt', 'Normal Cilt', 'Karma Cilt', 'Yağlı Cilt', 'Kuru Cilt'
            ],
            'Bebek Beslenme' => [
                '0-6 Ay', '6-12 Ay', '12-18 Ay', '18-24 Ay', '2-3 Yaş', '3-4 Yaş', '4-5 Yaş',
                '5-6 Yaş', 'Doğal', 'Organik', 'Hipoalerjenik', 'Parfümsüz', 'Parfümlü', 'Kokulu',
                'Kokusuz', 'Hassas Cilt', 'Normal Cilt', 'Karma Cilt', 'Yağlı Cilt', 'Kuru Cilt'
            ],
            'Oyuncak' => [
                '0-6 Ay', '6-12 Ay', '12-18 Ay', '18-24 Ay', '2-3 Yaş', '3-4 Yaş', '4-5 Yaş',
                '5-6 Yaş', '6-8 Yaş', '8-10 Yaş', '10-12 Yaş', '12+ Yaş', 'Eğitici', 'Eğlenceli',
                'Yaratıcı', 'Yapıcı', 'Geliştirici', 'Öğretici', 'Eğitici', 'Eğlenceli', 'Yaratıcı'
            ],
            'Bebek Odası' => [
                '0-6 Ay', '6-12 Ay', '12-18 Ay', '18-24 Ay', '2-3 Yaş', '3-4 Yaş', '4-5 Yaş',
                '5-6 Yaş', 'Ahşap', 'Plastik', 'Metal', 'Kumaş', 'Deri', 'Süet', 'Sentetik',
                'Doğal', 'Yapay', 'Organik', 'Küçük', 'Orta', 'Büyük', 'Ekstra Büyük'
            ],
            'Oturma Grubu' => [
                '2 Kişilik', '3 Kişilik', '4 Kişilik', '5 Kişilik', '6 Kişilik', '7 Kişilik',
                '8 Kişilik', '9 Kişilik', '10 Kişilik', 'Ahşap', 'Plastik', 'Metal', 'Kumaş',
                'Deri', 'Süet', 'Sentetik', 'Doğal', 'Yapay', 'Organik', 'Küçük', 'Orta', 'Büyük'
            ],
            'Yatak Odası' => [
                'Tek Kişilik', 'Çift Kişilik', 'Çift Kişilik Geniş', 'Kral Yatak', 'Kraliçe Yatak',
                'Ahşap', 'Plastik', 'Metal', 'Kumaş', 'Deri', 'Süet', 'Sentetik', 'Doğal', 'Yapay'
            ],
            'Mutfak' => [
                '2 Kişilik', '4 Kişilik', '6 Kişilik', '8 Kişilik', '10 Kişilik', '12 Kişilik',
                'Ahşap', 'Plastik', 'Metal', 'Kumaş', 'Deri', 'Süet', 'Sentetik', 'Doğal', 'Yapay'
            ],
            'Banyo' => [
                'Küçük', 'Orta', 'Büyük', 'Ekstra Büyük', 'Ahşap', 'Plastik', 'Metal', 'Kumaş',
                'Deri', 'Süet', 'Sentetik', 'Doğal', 'Yapay', 'Organik', 'Küçük', 'Orta', 'Büyük'
            ],
            'Dekorasyon' => [
                'Küçük', 'Orta', 'Büyük', 'Ekstra Büyük', 'Ahşap', 'Plastik', 'Metal', 'Kumaş',
                'Deri', 'Süet', 'Sentetik', 'Doğal', 'Yapay', 'Organik', 'Küçük', 'Orta', 'Büyük'
            ],
            'Bahçe' => [
                'Küçük', 'Orta', 'Büyük', 'Ekstra Büyük', 'Ahşap', 'Plastik', 'Metal', 'Kumaş',
                'Deri', 'Süet', 'Sentetik', 'Doğal', 'Yapay', 'Organik', 'Küçük', 'Orta', 'Büyük'
            ],
            'Gıda' => [
                'Doğal', 'Organik', 'Hipoalerjenik', 'Parfümsüz', 'Parfümlü', 'Kokulu', 'Kokusuz',
                'Hassas Cilt', 'Normal Cilt', 'Karma Cilt', 'Yağlı Cilt', 'Kuru Cilt', 'Küçük',
                'Orta', 'Büyük', 'Ekstra Büyük', 'Mini', 'Midi', 'Maxi', 'Oversize'
            ],
            'İçecek' => [
                'Doğal', 'Organik', 'Hipoalerjenik', 'Parfümsüz', 'Parfümlü', 'Kokulu', 'Kokusuz',
                'Hassas Cilt', 'Normal Cilt', 'Karma Cilt', 'Yağlı Cilt', 'Kuru Cilt', 'Küçük',
                'Orta', 'Büyük', 'Ekstra Büyük', 'Mini', 'Midi', 'Maxi', 'Oversize'
            ],
            'Temizlik' => [
                'Doğal', 'Organik', 'Hipoalerjenik', 'Parfümsüz', 'Parfümlü', 'Kokulu', 'Kokusuz',
                'Hassas Cilt', 'Normal Cilt', 'Karma Cilt', 'Yağlı Cilt', 'Kuru Cilt', 'Küçük',
                'Orta', 'Büyük', 'Ekstra Büyük', 'Mini', 'Midi', 'Maxi', 'Oversize'
            ],
            'Kişisel Bakım' => [
                'Doğal', 'Organik', 'Hipoalerjenik', 'Parfümsüz', 'Parfümlü', 'Kokulu', 'Kokusuz',
                'Hassas Cilt', 'Normal Cilt', 'Karma Cilt', 'Yağlı Cilt', 'Kuru Cilt', 'Küçük',
                'Orta', 'Büyük', 'Ekstra Büyük', 'Mini', 'Midi', 'Maxi', 'Oversize'
            ],
            'Bebek & Çocuk' => [
                '0-6 Ay', '6-12 Ay', '12-18 Ay', '18-24 Ay', '2-3 Yaş', '3-4 Yaş', '4-5 Yaş',
                '5-6 Yaş', 'Doğal', 'Organik', 'Hipoalerjenik', 'Parfümsüz', 'Parfümlü', 'Kokulu'
            ],
            'Ev & Yaşam' => [
                'Küçük', 'Orta', 'Büyük', 'Ekstra Büyük', 'Ahşap', 'Plastik', 'Metal', 'Kumaş',
                'Deri', 'Süet', 'Sentetik', 'Doğal', 'Yapay', 'Organik', 'Küçük', 'Orta', 'Büyük'
            ],
            'Makyaj' => [
                'Doğal', 'Organik', 'Hipoalerjenik', 'Parfümsüz', 'Parfümlü', 'Kokulu', 'Kokusuz',
                'Hassas Cilt', 'Normal Cilt', 'Karma Cilt', 'Yağlı Cilt', 'Kuru Cilt', 'Küçük',
                'Orta', 'Büyük', 'Ekstra Büyük', 'Mini', 'Midi', 'Maxi', 'Oversize'
            ],
            'Cilt Bakımı' => [
                'Doğal', 'Organik', 'Hipoalerjenik', 'Parfümsüz', 'Parfümlü', 'Kokulu', 'Kokusuz',
                'Hassas Cilt', 'Normal Cilt', 'Karma Cilt', 'Yağlı Cilt', 'Kuru Cilt', 'Küçük',
                'Orta', 'Büyük', 'Ekstra Büyük', 'Mini', 'Midi', 'Maxi', 'Oversize'
            ],
            'Saç Bakımı' => [
                'Doğal', 'Organik', 'Hipoalerjenik', 'Parfümsüz', 'Parfümlü', 'Kokulu', 'Kokusuz',
                'Hassas Cilt', 'Normal Cilt', 'Karma Cilt', 'Yağlı Cilt', 'Kuru Cilt', 'Küçük',
                'Orta', 'Büyük', 'Ekstra Büyük', 'Mini', 'Midi', 'Maxi', 'Oversize'
            ],
            'Parfüm' => [
                'Doğal', 'Organik', 'Hipoalerjenik', 'Parfümsüz', 'Parfümlü', 'Kokulu', 'Kokusuz',
                'Hassas Cilt', 'Normal Cilt', 'Karma Cilt', 'Yağlı Cilt', 'Kuru Cilt', 'Küçük',
                'Orta', 'Büyük', 'Ekstra Büyük', 'Mini', 'Midi', 'Maxi', 'Oversize'
            ],
            'Spor Giyim' => [
                'Küçük', 'Orta', 'Büyük', 'Ekstra Büyük', 'XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL',
                'Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Pembe',
                'Mor', 'Turuncu', 'Lacivert', 'Bej', 'Krem', 'Füme', 'Bordo', 'Haki', 'Turkuaz'
            ],
            'Fitness' => [
                'Küçük', 'Orta', 'Büyük', 'Ekstra Büyük', 'XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL',
                'Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Pembe',
                'Mor', 'Turuncu', 'Lacivert', 'Bej', 'Krem', 'Füme', 'Bordo', 'Haki', 'Turkuaz'
            ],
            'Outdoor' => [
                'Küçük', 'Orta', 'Büyük', 'Ekstra Büyük', 'XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL',
                'Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Pembe',
                'Mor', 'Turuncu', 'Lacivert', 'Bej', 'Krem', 'Füme', 'Bordo', 'Haki', 'Turkuaz'
            ],
            'Takım Sporları' => [
                'Küçük', 'Orta', 'Büyük', 'Ekstra Büyük', 'XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL',
                'Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Pembe',
                'Mor', 'Turuncu', 'Lacivert', 'Bej', 'Krem', 'Füme', 'Bordo', 'Haki', 'Turkuaz'
            ],
            'Su Sporları' => [
                'Küçük', 'Orta', 'Büyük', 'Ekstra Büyük', 'XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL',
                'Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Pembe',
                'Mor', 'Turuncu', 'Lacivert', 'Bej', 'Krem', 'Füme', 'Bordo', 'Haki', 'Turkuaz'
            ],
            'Kitap' => [
                'Türkçe', 'İngilizce', 'Fransızca', 'Almanca', 'İspanyolca', 'İtalyanca', 'Rusça',
                'Arapça', 'Çince', 'Japonca', 'Korece', 'Küçük', 'Orta', 'Büyük', 'Ekstra Büyük',
                'Mini', 'Midi', 'Maxi', 'Oversize', 'Ciltsiz', 'Ciltli', 'Spiral', 'Dikişli'
            ],
            'Kırtasiye' => [
                'Küçük', 'Orta', 'Büyük', 'Ekstra Büyük', 'Mini', 'Midi', 'Maxi', 'Oversize',
                'Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Pembe',
                'Mor', 'Turuncu', 'Lacivert', 'Bej', 'Krem', 'Füme', 'Bordo', 'Haki', 'Turkuaz'
            ],
            'Ofis Malzemeleri' => [
                'Küçük', 'Orta', 'Büyük', 'Ekstra Büyük', 'Mini', 'Midi', 'Maxi', 'Oversize',
                'Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Pembe',
                'Mor', 'Turuncu', 'Lacivert', 'Bej', 'Krem', 'Füme', 'Bordo', 'Haki', 'Turkuaz'
            ],
            'Hobi' => [
                'Küçük', 'Orta', 'Büyük', 'Ekstra Büyük', 'Mini', 'Midi', 'Maxi', 'Oversize',
                'Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Pembe',
                'Mor', 'Turuncu', 'Lacivert', 'Bej', 'Krem', 'Füme', 'Bordo', 'Haki', 'Turkuaz'
            ],
            'Eğitim' => [
                'Küçük', 'Orta', 'Büyük', 'Ekstra Büyük', 'Mini', 'Midi', 'Maxi', 'Oversize',
                'Türkçe', 'İngilizce', 'Fransızca', 'Almanca', 'İspanyolca', 'İtalyanca', 'Rusça',
                'Arapça', 'Çince', 'Japonca', 'Korece', 'Ciltsiz', 'Ciltli', 'Spiral', 'Dikişli'
            ],
            'Cep Telefonu & Aksesuarları' => [
                'iPhone', 'Samsung', 'Huawei', 'Xiaomi', 'Oppo', 'Vivo', 'OnePlus', 'Google',
                'Sony', 'LG', 'Nokia', 'Motorola', 'HTC', 'BlackBerry', 'Küçük', 'Orta', 'Büyük',
                'Ekstra Büyük', 'Mini', 'Midi', 'Maxi', 'Oversize', 'Siyah', 'Beyaz', 'Kahverengi'
            ],
            'Bilgisayar & Tablet' => [
                'Windows', 'macOS', 'Linux', 'Chrome OS', 'Android', 'iOS', 'Küçük', 'Orta', 'Büyük',
                'Ekstra Büyük', 'Mini', 'Midi', 'Maxi', 'Oversize', 'Siyah', 'Beyaz', 'Kahverengi',
                'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Pembe', 'Mor', 'Turuncu', 'Lacivert'
            ],
            'TV, Görüntü & Ses Sistemleri' => [
                '32 İnç', '40 İnç', '43 İnç', '50 İnç', '55 İnç', '60 İnç', '65 İnç', '70 İnç',
                '75 İnç', '80 İnç', '85 İnç', '90 İnç', '95 İnç', '100 İnç', 'Küçük', 'Orta', 'Büyük'
            ],
            'Beyaz Eşya & Elektrikli Ev Aletleri' => [
                'Küçük', 'Orta', 'Büyük', 'Ekstra Büyük', 'Mini', 'Midi', 'Maxi', 'Oversize',
                'Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Pembe',
                'Mor', 'Turuncu', 'Lacivert', 'Bej', 'Krem', 'Füme', 'Bordo', 'Haki', 'Turkuaz'
            ],
            'Oyun & Konsol' => [
                'PlayStation 4', 'PlayStation 5', 'Xbox One', 'Xbox Series X', 'Xbox Series S',
                'Nintendo Switch', 'Nintendo 3DS', 'Nintendo 2DS', 'Küçük', 'Orta', 'Büyük',
                'Ekstra Büyük', 'Mini', 'Midi', 'Maxi', 'Oversize', 'Siyah', 'Beyaz', 'Kahverengi'
            ],
            'Fotoğraf & Kamera' => [
                'DSLR', 'Aynasız', 'Kompakt', 'Aksiyon', 'Drone', 'Küçük', 'Orta', 'Büyük',
                'Ekstra Büyük', 'Mini', 'Midi', 'Maxi', 'Oversize', 'Siyah', 'Beyaz', 'Kahverengi',
                'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Pembe', 'Mor', 'Turuncu', 'Lacivert'
            ]
        ];

        return $items[$subCategoryName] ?? [];
    }
}
