<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\CategoryAttribute;
use Illuminate\Support\Str;

class CategoryAttributesSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🚀 Kategori özellikleri seeder başlatılıyor...');

        // Önce mevcut kategori özelliklerini temizle
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        CategoryAttribute::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $attributeCount = 0;
        $categories = Category::with('children.children')->get();

        foreach ($categories as $category) {
            $attributes = $this->getCategoryAttributes($category->name, $category->slug);
            
            foreach ($attributes as $attribute) {
                CategoryAttribute::create([
                    'category_id' => $category->id,
                    'name' => $attribute['name'],
                    'slug' => Str::slug($attribute['name']),
                    'type' => $attribute['type'],
                    'options' => $attribute['options'] ?? null,
                    'unit' => $attribute['unit'] ?? null,
                    'is_required' => $attribute['is_required'] ?? false,
                    'is_variant' => $attribute['is_variant'] ?? false,
                    'is_filterable' => $attribute['is_filterable'] ?? true,
                    'is_searchable' => $attribute['is_searchable'] ?? true,
                    'sort_order' => $attribute['sort_order'] ?? 0,
                    'is_active' => true,
                ]);
                $attributeCount++;
            }

            // Alt kategoriler için de özellikler ekle
            foreach ($category->children as $subCategory) {
                $subAttributes = $this->getSubCategoryAttributes($subCategory->name, $subCategory->slug);
                
                foreach ($subAttributes as $attribute) {
                    CategoryAttribute::create([
                        'category_id' => $subCategory->id,
                        'name' => $attribute['name'],
                        'slug' => Str::slug($attribute['name']),
                        'type' => $attribute['type'],
                        'options' => $attribute['options'] ?? null,
                        'unit' => $attribute['unit'] ?? null,
                        'is_required' => $attribute['is_required'] ?? false,
                        'is_variant' => $attribute['is_variant'] ?? false,
                        'is_filterable' => $attribute['is_filterable'] ?? true,
                        'is_searchable' => $attribute['is_searchable'] ?? true,
                        'sort_order' => $attribute['sort_order'] ?? 0,
                        'is_active' => true,
                    ]);
                    $attributeCount++;
                }

                // Alt-alt kategoriler için de özellikler ekle
                foreach ($subCategory->children as $subSubCategory) {
                    $subSubAttributes = $this->getSubSubCategoryAttributes($subSubCategory->name, $subSubCategory->slug);
                    
                    foreach ($subSubAttributes as $attribute) {
                        CategoryAttribute::create([
                            'category_id' => $subSubCategory->id,
                            'name' => $attribute['name'],
                            'slug' => Str::slug($attribute['name']),
                            'type' => $attribute['type'],
                            'options' => $attribute['options'] ?? null,
                            'unit' => $attribute['unit'] ?? null,
                            'is_required' => $attribute['is_required'] ?? false,
                            'is_variant' => $attribute['is_variant'] ?? false,
                            'is_filterable' => $attribute['is_filterable'] ?? true,
                            'is_searchable' => $attribute['is_searchable'] ?? true,
                            'sort_order' => $attribute['sort_order'] ?? 0,
                            'is_active' => true,
                        ]);
                        $attributeCount++;
                    }
                }
            }
        }

        $this->command->info("✅ Kategori özellikleri seeder tamamlandı!");
        $this->command->info("📊 Toplam: {$attributeCount} kategori özelliği eklendi");
    }

    private function getCategoryAttributes($categoryName, $categorySlug)
    {
        $attributes = [
            'Kadın' => [
                ['name' => 'Cinsiyet', 'type' => 'select', 'options' => ['Kadın'], 'is_required' => true, 'sort_order' => 1],
                ['name' => 'Yaş Grubu', 'type' => 'select', 'options' => ['18-25', '26-35', '36-45', '46-55', '55+'], 'sort_order' => 2],
                ['name' => 'Marka', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 3],
                ['name' => 'Model', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 4],
            ],
            'Erkek' => [
                ['name' => 'Cinsiyet', 'type' => 'select', 'options' => ['Erkek'], 'is_required' => true, 'sort_order' => 1],
                ['name' => 'Yaş Grubu', 'type' => 'select', 'options' => ['18-25', '26-35', '36-45', '46-55', '55+'], 'sort_order' => 2],
                ['name' => 'Marka', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 3],
                ['name' => 'Model', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 4],
            ],
            'Anne & Çocuk' => [
                ['name' => 'Yaş Grubu', 'type' => 'select', 'options' => ['0-6 Ay', '6-12 Ay', '12-18 Ay', '18-24 Ay', '2-3 Yaş', '3-4 Yaş', '4-5 Yaş', '5-6 Yaş'], 'is_required' => true, 'sort_order' => 1],
                ['name' => 'Cinsiyet', 'type' => 'select', 'options' => ['Kız', 'Erkek', 'Unisex'], 'sort_order' => 2],
                ['name' => 'Güvenlik Sertifikası', 'type' => 'select', 'options' => ['CE', 'EN71', 'ASTM', 'ISO'], 'sort_order' => 3],
                ['name' => 'Marka', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 4],
            ],
            'Ev & Mobilya' => [
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Ahşap', 'Metal', 'Plastik', 'Kumaş', 'Deri', 'Süet'], 'sort_order' => 1],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Boyut', 'type' => 'text', 'unit' => 'cm', 'sort_order' => 3],
                ['name' => 'Ağırlık', 'type' => 'number', 'unit' => 'kg', 'sort_order' => 4],
                ['name' => 'Marka', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 5],
            ],
            'Süpermarket' => [
                ['name' => 'Son Kullanma Tarihi', 'type' => 'text', 'sort_order' => 1],
                ['name' => 'Üretim Tarihi', 'type' => 'text', 'sort_order' => 2],
                ['name' => 'Ağırlık/Hacim', 'type' => 'text', 'unit' => 'g/ml', 'sort_order' => 3],
                ['name' => 'Marka', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 4],
                ['name' => 'Organik', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Glutensiz', 'type' => 'boolean', 'sort_order' => 6],
            ],
            'Kozmetik' => [
                ['name' => 'Cilt Tipi', 'type' => 'select', 'options' => ['Normal', 'Karma', 'Yağlı', 'Kuru', 'Hassas'], 'sort_order' => 1],
                ['name' => 'Renk Tonu', 'type' => 'select', 'options' => ['Açık', 'Orta', 'Koyu', 'Çok Koyu'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'SPF Faktörü', 'type' => 'number', 'unit' => 'SPF', 'sort_order' => 3],
                ['name' => 'Hacim', 'type' => 'text', 'unit' => 'ml', 'sort_order' => 4],
                ['name' => 'Marka', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 5],
                ['name' => 'Organik', 'type' => 'boolean', 'sort_order' => 6],
            ],
            'Ayakkabı & Çanta' => [
                ['name' => 'Beden', 'type' => 'select', 'options' => ['35', '36', '37', '38', '39', '40', '41', '42', '43', '44', '45'], 'is_variant' => true, 'is_required' => true, 'sort_order' => 1],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Deri', 'Süet', 'Kumaş', 'Plastik', 'Kauçuk'], 'sort_order' => 3],
                ['name' => 'Marka', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 4],
                ['name' => 'Topuk Yüksekliği', 'type' => 'number', 'unit' => 'cm', 'sort_order' => 5],
            ],
            'Spor & Outdoor' => [
                ['name' => 'Beden', 'type' => 'select', 'options' => ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'], 'is_variant' => true, 'sort_order' => 1],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Pamuk', 'Polyester', 'Naylon', 'Spandex', 'Neopren'], 'sort_order' => 3],
                ['name' => 'Marka', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 4],
                ['name' => 'Su Geçirmezlik', 'type' => 'boolean', 'sort_order' => 5],
            ],
            'Kitap & Kırtasiye & Hobi' => [
                ['name' => 'Dil', 'type' => 'select', 'options' => ['Türkçe', 'İngilizce', 'Fransızca', 'Almanca', 'İspanyolca'], 'sort_order' => 1],
                ['name' => 'Sayfa Sayısı', 'type' => 'number', 'unit' => 'sayfa', 'sort_order' => 2],
                ['name' => 'Boyut', 'type' => 'text', 'unit' => 'cm', 'sort_order' => 3],
                ['name' => 'Yayın Evi', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 4],
                ['name' => 'Yazar', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 5],
                ['name' => 'Basım Yılı', 'type' => 'number', 'sort_order' => 6],
            ],
            'Elektronik' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Apple', 'Samsung', 'Huawei', 'Xiaomi', 'Oppo', 'Vivo', 'OnePlus', 'Google', 'Sony', 'LG'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Model', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 2],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Garanti Süresi', 'type' => 'select', 'options' => ['1 Yıl', '2 Yıl', '3 Yıl', '5 Yıl'], 'sort_order' => 4],
                ['name' => 'Üretim Yılı', 'type' => 'number', 'sort_order' => 5],
                ['name' => 'Orjinal', 'type' => 'boolean', 'sort_order' => 6],
            ]
        ];

        return $attributes[$categoryName] ?? [];
    }

    private function getSubCategoryAttributes($subCategoryName, $subCategorySlug)
    {
        $attributes = [
            'Giyim' => [
                ['name' => 'Beden', 'type' => 'select', 'options' => ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'], 'is_variant' => true, 'is_required' => true, 'sort_order' => 1],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Pembe', 'Mor'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Pamuk', 'Polyester', 'Viskon', 'Modal', 'Bambu', 'İpek', 'Yün'], 'sort_order' => 3],
                ['name' => 'Kesim', 'type' => 'select', 'options' => ['Slim Fit', 'Regular Fit', 'Oversize', 'Dar Kesim', 'Geniş Kesim'], 'sort_order' => 4],
                ['name' => 'Yıkama Talimatı', 'type' => 'text', 'sort_order' => 5],
            ],
            'Ayakkabı' => [
                ['name' => 'Beden', 'type' => 'select', 'options' => ['35', '36', '37', '38', '39', '40', '41', '42', '43', '44', '45', '46', '47'], 'is_variant' => true, 'is_required' => true, 'sort_order' => 1],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Deri', 'Süet', 'Kumaş', 'Plastik', 'Kauçuk'], 'sort_order' => 3],
                ['name' => 'Topuk Yüksekliği', 'type' => 'number', 'unit' => 'cm', 'sort_order' => 4],
                ['name' => 'Taban Malzemesi', 'type' => 'select', 'options' => ['Kauçuk', 'Plastik', 'Ahşap', 'Metal'], 'sort_order' => 5],
            ],
            'Çanta' => [
                ['name' => 'Boyut', 'type' => 'select', 'options' => ['Mini', 'Küçük', 'Orta', 'Büyük', 'Ekstra Büyük'], 'is_variant' => true, 'sort_order' => 1],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Deri', 'Süet', 'Kumaş', 'Plastik', 'Naylon'], 'sort_order' => 3],
                ['name' => 'Kapasite', 'type' => 'text', 'unit' => 'L', 'sort_order' => 4],
                ['name' => 'Bölüm Sayısı', 'type' => 'number', 'sort_order' => 5],
            ],
            'Aksesuar' => [
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Altın', 'Gümüş'], 'is_variant' => true, 'sort_order' => 1],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Altın', 'Gümüş', 'Bronz', 'Çelik', 'Plastik', 'Ahşap'], 'sort_order' => 2],
                ['name' => 'Boyut', 'type' => 'text', 'unit' => 'cm', 'sort_order' => 3],
                ['name' => 'Ağırlık', 'type' => 'number', 'unit' => 'g', 'sort_order' => 4],
                ['name' => 'Su Geçirmezlik', 'type' => 'boolean', 'sort_order' => 5],
            ],
            'Mücevher' => [
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Altın', 'Gümüş', 'Bronz', 'Çelik', 'Siyah', 'Beyaz'], 'is_variant' => true, 'sort_order' => 1],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Altın', 'Gümüş', 'Platin', 'Bronz', 'Çelik'], 'sort_order' => 2],
                ['name' => 'Taş Türü', 'type' => 'select', 'options' => ['Elmas', 'Pırlanta', 'Yakut', 'Zümrüt', 'Safir', 'İnci'], 'sort_order' => 3],
                ['name' => 'Karart', 'type' => 'select', 'options' => ['8K', '10K', '14K', '18K', '22K', '24K'], 'sort_order' => 4],
                ['name' => 'Boyut', 'type' => 'text', 'unit' => 'mm', 'sort_order' => 5],
            ],
            'İç Giyim' => [
                ['name' => 'Beden', 'type' => 'select', 'options' => ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'], 'is_variant' => true, 'is_required' => true, 'sort_order' => 1],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Pembe'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Pamuk', 'Polyester', 'Viskon', 'Modal', 'Bambu', 'İpek'], 'sort_order' => 3],
                ['name' => 'Destek Seviyesi', 'type' => 'select', 'options' => ['Hafif', 'Orta', 'Güçlü', 'Çok Güçlü'], 'sort_order' => 4],
                ['name' => 'Yıkama Talimatı', 'type' => 'text', 'sort_order' => 5],
            ],
            'Bebek Giyim' => [
                ['name' => 'Yaş Grubu', 'type' => 'select', 'options' => ['0-6 Ay', '6-12 Ay', '12-18 Ay', '18-24 Ay'], 'is_required' => true, 'sort_order' => 1],
                ['name' => 'Cinsiyet', 'type' => 'select', 'options' => ['Kız', 'Erkek', 'Unisex'], 'sort_order' => 2],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Pembe', 'Mavi', 'Sarı', 'Yeşil', 'Beyaz', 'Kırmızı', 'Mor'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['%100 Pamuk', 'Organik Pamuk', 'Bambu', 'Modal'], 'sort_order' => 4],
                ['name' => 'Güvenlik Sertifikası', 'type' => 'select', 'options' => ['CE', 'EN71', 'ASTM'], 'sort_order' => 5],
            ],
            'Çocuk Giyim' => [
                ['name' => 'Yaş Grubu', 'type' => 'select', 'options' => ['2-3 Yaş', '3-4 Yaş', '4-5 Yaş', '5-6 Yaş', '6-8 Yaş', '8-10 Yaş'], 'is_required' => true, 'sort_order' => 1],
                ['name' => 'Cinsiyet', 'type' => 'select', 'options' => ['Kız', 'Erkek', 'Unisex'], 'sort_order' => 2],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Pembe', 'Mavi', 'Sarı', 'Yeşil', 'Beyaz', 'Kırmızı', 'Mor', 'Turuncu'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['%100 Pamuk', 'Organik Pamuk', 'Bambu', 'Modal'], 'sort_order' => 4],
                ['name' => 'Güvenlik Sertifikası', 'type' => 'select', 'options' => ['CE', 'EN71', 'ASTM'], 'sort_order' => 5],
            ],
            'Bebek Bakım' => [
                ['name' => 'Yaş Grubu', 'type' => 'select', 'options' => ['0-6 Ay', '6-12 Ay', '12-18 Ay', '18-24 Ay'], 'is_required' => true, 'sort_order' => 1],
                ['name' => 'Hacim', 'type' => 'text', 'unit' => 'ml', 'sort_order' => 2],
                ['name' => 'Organik', 'type' => 'boolean', 'sort_order' => 3],
                ['name' => 'Hipoalerjenik', 'type' => 'boolean', 'sort_order' => 4],
                ['name' => 'Parfümsüz', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'pH Değeri', 'type' => 'number', 'sort_order' => 6],
            ],
            'Bebek Beslenme' => [
                ['name' => 'Yaş Grubu', 'type' => 'select', 'options' => ['0-6 Ay', '6-12 Ay', '12-18 Ay', '18-24 Ay'], 'is_required' => true, 'sort_order' => 1],
                ['name' => 'Hacim', 'type' => 'text', 'unit' => 'ml', 'sort_order' => 2],
                ['name' => 'Organik', 'type' => 'boolean', 'sort_order' => 3],
                ['name' => 'Hipoalerjenik', 'type' => 'boolean', 'sort_order' => 4],
                ['name' => 'Glutensiz', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Laktoz İçermez', 'type' => 'boolean', 'sort_order' => 6],
            ],
            'Oyuncak' => [
                ['name' => 'Yaş Grubu', 'type' => 'select', 'options' => ['0-6 Ay', '6-12 Ay', '12-18 Ay', '18-24 Ay', '2-3 Yaş', '3-4 Yaş', '4-5 Yaş', '5-6 Yaş'], 'is_required' => true, 'sort_order' => 1],
                ['name' => 'Cinsiyet', 'type' => 'select', 'options' => ['Kız', 'Erkek', 'Unisex'], 'sort_order' => 2],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Plastik', 'Ahşap', 'Metal', 'Kumaş', 'Pelüş'], 'sort_order' => 3],
                ['name' => 'Güvenlik Sertifikası', 'type' => 'select', 'options' => ['CE', 'EN71', 'ASTM'], 'sort_order' => 4],
                ['name' => 'Eğitici', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Bateri Gerekli', 'type' => 'boolean', 'sort_order' => 6],
            ],
            'Bebek Odası' => [
                ['name' => 'Yaş Grubu', 'type' => 'select', 'options' => ['0-6 Ay', '6-12 Ay', '12-18 Ay', '18-24 Ay', '2-3 Yaş', '3-4 Yaş'], 'is_required' => true, 'sort_order' => 1],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Ahşap', 'Plastik', 'Metal', 'Kumaş'], 'sort_order' => 2],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Beyaz', 'Açık Mavi', 'Açık Pembe', 'Krem', 'Açık Yeşil', 'Açık Sarı'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Boyut', 'type' => 'text', 'unit' => 'cm', 'sort_order' => 4],
                ['name' => 'Güvenlik Sertifikası', 'type' => 'select', 'options' => ['CE', 'EN71', 'ASTM'], 'sort_order' => 5],
                ['name' => 'Montaj Gerekli', 'type' => 'boolean', 'sort_order' => 6],
            ],
            'Oturma Grubu' => [
                ['name' => 'Kişi Sayısı', 'type' => 'select', 'options' => ['1', '2', '3', '4', '5', '6', '7', '8'], 'is_required' => true, 'sort_order' => 1],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Deri', 'Kumaş', 'Süet', 'Ahşap', 'Metal'], 'sort_order' => 2],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Boyut', 'type' => 'text', 'unit' => 'cm', 'sort_order' => 4],
                ['name' => 'Montaj Gerekli', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Garanti Süresi', 'type' => 'select', 'options' => ['1 Yıl', '2 Yıl', '3 Yıl', '5 Yıl'], 'sort_order' => 6],
            ],
            'Yatak Odası' => [
                ['name' => 'Kişi Sayısı', 'type' => 'select', 'options' => ['Tek Kişilik', 'Çift Kişilik', 'Çift Kişilik Geniş', 'Kral Yatak'], 'is_required' => true, 'sort_order' => 1],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Ahşap', 'Metal', 'Plastik', 'Kumaş'], 'sort_order' => 2],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Beyaz', 'Kahverengi', 'Siyah', 'Gri', 'Krem', 'Açık Kahverengi'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Boyut', 'type' => 'text', 'unit' => 'cm', 'sort_order' => 4],
                ['name' => 'Montaj Gerekli', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Garanti Süresi', 'type' => 'select', 'options' => ['1 Yıl', '2 Yıl', '3 Yıl', '5 Yıl'], 'sort_order' => 6],
            ],
            'Mutfak' => [
                ['name' => 'Kişi Sayısı', 'type' => 'select', 'options' => ['2', '4', '6', '8', '10', '12'], 'sort_order' => 1],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Ahşap', 'Metal', 'Plastik', 'Cam', 'Seramik'], 'sort_order' => 2],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Beyaz', 'Kahverengi', 'Siyah', 'Gri', 'Krem', 'Açık Kahverengi'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Boyut', 'type' => 'text', 'unit' => 'cm', 'sort_order' => 4],
                ['name' => 'Montaj Gerekli', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Su Geçirmez', 'type' => 'boolean', 'sort_order' => 6],
            ],
            'Banyo' => [
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Seramik', 'Porselen', 'Cam', 'Plastik', 'Metal'], 'sort_order' => 1],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Beyaz', 'Krem', 'Açık Mavi', 'Açık Yeşil', 'Açık Pembe', 'Gri'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Boyut', 'type' => 'text', 'unit' => 'cm', 'sort_order' => 3],
                ['name' => 'Montaj Gerekli', 'type' => 'boolean', 'sort_order' => 4],
                ['name' => 'Su Geçirmez', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Garanti Süresi', 'type' => 'select', 'options' => ['1 Yıl', '2 Yıl', '3 Yıl', '5 Yıl'], 'sort_order' => 6],
            ],
            'Dekorasyon' => [
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Ahşap', 'Metal', 'Plastik', 'Cam', 'Seramik', 'Kumaş'], 'sort_order' => 1],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Beyaz', 'Siyah', 'Kahverengi', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Boyut', 'type' => 'text', 'unit' => 'cm', 'sort_order' => 3],
                ['name' => 'Montaj Gerekli', 'type' => 'boolean', 'sort_order' => 4],
                ['name' => 'Su Geçirmez', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Aşınmaya Dayanıklı', 'type' => 'boolean', 'sort_order' => 6],
            ],
            'Bahçe' => [
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Ahşap', 'Metal', 'Plastik', 'Rattan', 'Alüminyum'], 'sort_order' => 1],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Kahverengi', 'Siyah', 'Beyaz', 'Gri', 'Yeşil', 'Mavi'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Boyut', 'type' => 'text', 'unit' => 'cm', 'sort_order' => 3],
                ['name' => 'Montaj Gerekli', 'type' => 'boolean', 'sort_order' => 4],
                ['name' => 'Su Geçirmez', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'UV Korumalı', 'type' => 'boolean', 'sort_order' => 6],
            ],
            'Gıda' => [
                ['name' => 'Ağırlık/Hacim', 'type' => 'text', 'unit' => 'g/ml', 'is_required' => true, 'sort_order' => 1],
                ['name' => 'Son Kullanma Tarihi', 'type' => 'text', 'sort_order' => 2],
                ['name' => 'Organik', 'type' => 'boolean', 'sort_order' => 3],
                ['name' => 'Glutensiz', 'type' => 'boolean', 'sort_order' => 4],
                ['name' => 'Laktoz İçermez', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Hipoalerjenik', 'type' => 'boolean', 'sort_order' => 6],
                ['name' => 'Saklama Koşulları', 'type' => 'text', 'sort_order' => 7],
            ],
            'İçecek' => [
                ['name' => 'Hacim', 'type' => 'text', 'unit' => 'ml', 'is_required' => true, 'sort_order' => 1],
                ['name' => 'Son Kullanma Tarihi', 'type' => 'text', 'sort_order' => 2],
                ['name' => 'Organik', 'type' => 'boolean', 'sort_order' => 3],
                ['name' => 'Şekersiz', 'type' => 'boolean', 'sort_order' => 4],
                ['name' => 'Kafeinsiz', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Doğal', 'type' => 'boolean', 'sort_order' => 6],
                ['name' => 'Saklama Koşulları', 'type' => 'text', 'sort_order' => 7],
            ],
            'Temizlik' => [
                ['name' => 'Hacim', 'type' => 'text', 'unit' => 'ml', 'is_required' => true, 'sort_order' => 1],
                ['name' => 'Organik', 'type' => 'boolean', 'sort_order' => 2],
                ['name' => 'Hipoalerjenik', 'type' => 'boolean', 'sort_order' => 3],
                ['name' => 'Parfümsüz', 'type' => 'boolean', 'sort_order' => 4],
                ['name' => 'Çevre Dostu', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Konsantre', 'type' => 'boolean', 'sort_order' => 6],
                ['name' => 'Kullanım Alanı', 'type' => 'text', 'sort_order' => 7],
            ],
            'Kişisel Bakım' => [
                ['name' => 'Hacim', 'type' => 'text', 'unit' => 'ml', 'is_required' => true, 'sort_order' => 1],
                ['name' => 'Cilt Tipi', 'type' => 'select', 'options' => ['Normal', 'Karma', 'Yağlı', 'Kuru', 'Hassas'], 'sort_order' => 2],
                ['name' => 'Organik', 'type' => 'boolean', 'sort_order' => 3],
                ['name' => 'Hipoalerjenik', 'type' => 'boolean', 'sort_order' => 4],
                ['name' => 'Parfümsüz', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'pH Dengesi', 'type' => 'number', 'sort_order' => 6],
                ['name' => 'Yaş Grubu', 'type' => 'select', 'options' => ['18-25', '26-35', '36-45', '46-55', '55+'], 'sort_order' => 7],
            ],
            'Bebek & Çocuk' => [
                ['name' => 'Yaş Grubu', 'type' => 'select', 'options' => ['0-6 Ay', '6-12 Ay', '12-18 Ay', '18-24 Ay', '2-3 Yaş', '3-4 Yaş'], 'is_required' => true, 'sort_order' => 1],
                ['name' => 'Hacim', 'type' => 'text', 'unit' => 'ml', 'sort_order' => 2],
                ['name' => 'Organik', 'type' => 'boolean', 'sort_order' => 3],
                ['name' => 'Hipoalerjenik', 'type' => 'boolean', 'sort_order' => 4],
                ['name' => 'Parfümsüz', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Güvenlik Sertifikası', 'type' => 'select', 'options' => ['CE', 'EN71', 'ASTM'], 'sort_order' => 6],
            ],
            'Ev & Yaşam' => [
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Kağıt', 'Plastik', 'Kumaş', 'Metal', 'Ahşap'], 'sort_order' => 1],
                ['name' => 'Boyut', 'type' => 'text', 'unit' => 'cm', 'sort_order' => 2],
                ['name' => 'Organik', 'type' => 'boolean', 'sort_order' => 3],
                ['name' => 'Çevre Dostu', 'type' => 'boolean', 'sort_order' => 4],
                ['name' => 'Yeniden Kullanılabilir', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Su Geçirmez', 'type' => 'boolean', 'sort_order' => 6],
            ],
            'Makyaj' => [
                ['name' => 'Renk Tonu', 'type' => 'select', 'options' => ['Açık', 'Orta', 'Koyu', 'Çok Koyu'], 'is_variant' => true, 'sort_order' => 1],
                ['name' => 'Hacim', 'type' => 'text', 'unit' => 'ml/g', 'sort_order' => 2],
                ['name' => 'Cilt Tipi', 'type' => 'select', 'options' => ['Normal', 'Karma', 'Yağlı', 'Kuru', 'Hassas'], 'sort_order' => 3],
                ['name' => 'Organik', 'type' => 'boolean', 'sort_order' => 4],
                ['name' => 'Hipoalerjenik', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Su Geçirmez', 'type' => 'boolean', 'sort_order' => 6],
                ['name' => 'Uzun Süre Dayanıklı', 'type' => 'boolean', 'sort_order' => 7],
            ],
            'Cilt Bakımı' => [
                ['name' => 'Cilt Tipi', 'type' => 'select', 'options' => ['Normal', 'Karma', 'Yağlı', 'Kuru', 'Hassas'], 'is_required' => true, 'sort_order' => 1],
                ['name' => 'Hacim', 'type' => 'text', 'unit' => 'ml', 'sort_order' => 2],
                ['name' => 'SPF Faktörü', 'type' => 'number', 'unit' => 'SPF', 'sort_order' => 3],
                ['name' => 'Organik', 'type' => 'boolean', 'sort_order' => 4],
                ['name' => 'Hipoalerjenik', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Parfümsüz', 'type' => 'boolean', 'sort_order' => 6],
                ['name' => 'Anti-aging', 'type' => 'boolean', 'sort_order' => 7],
            ],
            'Saç Bakımı' => [
                ['name' => 'Saç Tipi', 'type' => 'select', 'options' => ['Normal', 'Yağlı', 'Kuru', 'Karma', 'Hassas', 'Boyalı'], 'is_required' => true, 'sort_order' => 1],
                ['name' => 'Hacim', 'type' => 'text', 'unit' => 'ml', 'sort_order' => 2],
                ['name' => 'Organik', 'type' => 'boolean', 'sort_order' => 3],
                ['name' => 'Hipoalerjenik', 'type' => 'boolean', 'sort_order' => 4],
                ['name' => 'Parfümsüz', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'SLS İçermez', 'type' => 'boolean', 'sort_order' => 6],
                ['name' => 'pH Dengesi', 'type' => 'number', 'sort_order' => 7],
            ],
            'Parfüm' => [
                ['name' => 'Cinsiyet', 'type' => 'select', 'options' => ['Kadın', 'Erkek', 'Unisex'], 'is_required' => true, 'sort_order' => 1],
                ['name' => 'Hacim', 'type' => 'text', 'unit' => 'ml', 'sort_order' => 2],
                ['name' => 'Konsantrasyon', 'type' => 'select', 'options' => ['EDT', 'EDP', 'Parfüm', 'Extrait'], 'sort_order' => 3],
                ['name' => 'Organik', 'type' => 'boolean', 'sort_order' => 4],
                ['name' => 'Doğal', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Kalıcılık', 'type' => 'select', 'options' => ['Hafif', 'Orta', 'Güçlü', 'Çok Güçlü'], 'sort_order' => 6],
                ['name' => 'Yaş Grubu', 'type' => 'select', 'options' => ['18-25', '26-35', '36-45', '46-55', '55+'], 'sort_order' => 7],
            ],
            'Spor Giyim' => [
                ['name' => 'Beden', 'type' => 'select', 'options' => ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'], 'is_variant' => true, 'is_required' => true, 'sort_order' => 1],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Gri'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Pamuk', 'Polyester', 'Naylon', 'Spandex', 'Neopren'], 'sort_order' => 3],
                ['name' => 'Spor Türü', 'type' => 'select', 'options' => ['Fitness', 'Koşu', 'Yüzme', 'Futbol', 'Basketbol', 'Tenis'], 'sort_order' => 4],
                ['name' => 'Su Geçirmezlik', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Nefes Alabilir', 'type' => 'boolean', 'sort_order' => 6],
                ['name' => 'UV Korumalı', 'type' => 'boolean', 'sort_order' => 7],
            ],
            'Fitness' => [
                ['name' => 'Ağırlık Kapasitesi', 'type' => 'number', 'unit' => 'kg', 'sort_order' => 1],
                ['name' => 'Boyut', 'type' => 'text', 'unit' => 'cm', 'sort_order' => 2],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Metal', 'Plastik', 'Ahşap', 'Kauçuk'], 'sort_order' => 3],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Gri'], 'is_variant' => true, 'sort_order' => 4],
                ['name' => 'Montaj Gerekli', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Garanti Süresi', 'type' => 'select', 'options' => ['1 Yıl', '2 Yıl', '3 Yıl', '5 Yıl'], 'sort_order' => 6],
            ],
            'Outdoor' => [
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Naylon', 'Polyester', 'Gore-Tex', 'Kumaş', 'Ahşap'], 'sort_order' => 1],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Yeşil', 'Mavi', 'Kırmızı'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Boyut', 'type' => 'text', 'unit' => 'cm', 'sort_order' => 3],
                ['name' => 'Ağırlık', 'type' => 'number', 'unit' => 'kg', 'sort_order' => 4],
                ['name' => 'Su Geçirmez', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'UV Korumalı', 'type' => 'boolean', 'sort_order' => 6],
                ['name' => 'Hava Geçirgen', 'type' => 'boolean', 'sort_order' => 7],
            ],
            'Takım Sporları' => [
                ['name' => 'Beden', 'type' => 'select', 'options' => ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'], 'is_variant' => true, 'is_required' => true, 'sort_order' => 1],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Gri'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Pamuk', 'Polyester', 'Naylon', 'Spandex'], 'sort_order' => 3],
                ['name' => 'Spor Türü', 'type' => 'select', 'options' => ['Futbol', 'Basketbol', 'Voleybol', 'Tenis', 'Badminton'], 'sort_order' => 4],
                ['name' => 'Su Geçirmez', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Nefes Alabilir', 'type' => 'boolean', 'sort_order' => 6],
            ],
            'Su Sporları' => [
                ['name' => 'Beden', 'type' => 'select', 'options' => ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'], 'is_variant' => true, 'is_required' => true, 'sort_order' => 1],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Gri'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Neopren', 'Pamuk', 'Polyester', 'Naylon'], 'sort_order' => 3],
                ['name' => 'Spor Türü', 'type' => 'select', 'options' => ['Yüzme', 'Dalış', 'Sörf', 'Kano', 'Kürek'], 'sort_order' => 4],
                ['name' => 'Su Geçirmez', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'UV Korumalı', 'type' => 'boolean', 'sort_order' => 6],
                ['name' => 'Hızlı Kuruyan', 'type' => 'boolean', 'sort_order' => 7],
            ],
            'Kitap' => [
                ['name' => 'Dil', 'type' => 'select', 'options' => ['Türkçe', 'İngilizce', 'Fransızca', 'Almanca', 'İspanyolca'], 'is_required' => true, 'sort_order' => 1],
                ['name' => 'Sayfa Sayısı', 'type' => 'number', 'unit' => 'sayfa', 'sort_order' => 2],
                ['name' => 'Boyut', 'type' => 'text', 'unit' => 'cm', 'sort_order' => 3],
                ['name' => 'Cilt Türü', 'type' => 'select', 'options' => ['Ciltsiz', 'Ciltli', 'Spiral', 'Dikişli'], 'sort_order' => 4],
                ['name' => 'Yayın Evi', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 5],
                ['name' => 'Yazar', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 6],
                ['name' => 'Basım Yılı', 'type' => 'number', 'sort_order' => 7],
                ['name' => 'ISBN', 'type' => 'text', 'sort_order' => 8],
            ],
            'Kırtasiye' => [
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Pembe', 'Mor'], 'is_variant' => true, 'sort_order' => 1],
                ['name' => 'Boyut', 'type' => 'text', 'unit' => 'cm', 'sort_order' => 2],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Plastik', 'Metal', 'Ahşap', 'Kauçuk', 'Kağıt'], 'sort_order' => 3],
                ['name' => 'Marka', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 4],
                ['name' => 'Çevre Dostu', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Yeniden Kullanılabilir', 'type' => 'boolean', 'sort_order' => 6],
            ],
            'Ofis Malzemeleri' => [
                ['name' => 'Boyut', 'type' => 'text', 'unit' => 'cm', 'sort_order' => 1],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Plastik', 'Metal', 'Ahşap', 'Kauçuk', 'Kağıt'], 'sort_order' => 2],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Gri'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Marka', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 4],
                ['name' => 'Çevre Dostu', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Garanti Süresi', 'type' => 'select', 'options' => ['1 Yıl', '2 Yıl', '3 Yıl'], 'sort_order' => 6],
            ],
            'Hobi' => [
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Ahşap', 'Metal', 'Plastik', 'Kumaş', 'Cam'], 'sort_order' => 1],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Ahşap Rengi', 'Siyah', 'Beyaz', 'Mavi', 'Kırmızı', 'Yeşil'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Boyut', 'type' => 'text', 'unit' => 'cm', 'sort_order' => 3],
                ['name' => 'Yaş Grubu', 'type' => 'select', 'options' => ['8+', '12+', '16+', '18+'], 'sort_order' => 4],
                ['name' => 'Montaj Gerekli', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Güvenlik Sertifikası', 'type' => 'select', 'options' => ['CE', 'EN71', 'ASTM'], 'sort_order' => 6],
            ],
            'Eğitim' => [
                ['name' => 'Dil', 'type' => 'select', 'options' => ['Türkçe', 'İngilizce', 'Fransızca', 'Almanca', 'İspanyolca'], 'is_required' => true, 'sort_order' => 1],
                ['name' => 'Sayfa Sayısı', 'type' => 'number', 'unit' => 'sayfa', 'sort_order' => 2],
                ['name' => 'Sınıf Seviyesi', 'type' => 'select', 'options' => ['1. Sınıf', '2. Sınıf', '3. Sınıf', '4. Sınıf', '5. Sınıf', '6. Sınıf', '7. Sınıf', '8. Sınıf', '9. Sınıf', '10. Sınıf', '11. Sınıf', '12. Sınıf'], 'sort_order' => 3],
                ['name' => 'Ders Türü', 'type' => 'select', 'options' => ['Matematik', 'Türkçe', 'İngilizce', 'Fen Bilimleri', 'Sosyal Bilimler'], 'sort_order' => 4],
                ['name' => 'Yayın Evi', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 5],
                ['name' => 'Basım Yılı', 'type' => 'number', 'sort_order' => 6],
            ],
            'Cep Telefonu & Aksesuarları' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Apple', 'Samsung', 'Huawei', 'Xiaomi', 'Oppo', 'Vivo', 'OnePlus', 'Google'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Model', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 2],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Gri', 'Altın'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Hafıza', 'type' => 'select', 'options' => ['32GB', '64GB', '128GB', '256GB', '512GB', '1TB'], 'sort_order' => 4],
                ['name' => 'RAM', 'type' => 'select', 'options' => ['2GB', '4GB', '6GB', '8GB', '12GB', '16GB'], 'sort_order' => 5],
                ['name' => 'Ekran Boyutu', 'type' => 'number', 'unit' => 'inç', 'sort_order' => 6],
                ['name' => 'Garanti Süresi', 'type' => 'select', 'options' => ['1 Yıl', '2 Yıl'], 'sort_order' => 7],
            ],
            'Bilgisayar & Tablet' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Apple', 'Samsung', 'Huawei', 'Xiaomi', 'Oppo', 'Vivo', 'OnePlus', 'Google', 'Sony', 'LG'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Model', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 2],
                ['name' => 'İşletim Sistemi', 'type' => 'select', 'options' => ['Windows', 'macOS', 'Linux', 'Chrome OS', 'Android', 'iOS'], 'sort_order' => 3],
                ['name' => 'Hafıza', 'type' => 'select', 'options' => ['128GB', '256GB', '512GB', '1TB', '2TB'], 'sort_order' => 4],
                ['name' => 'RAM', 'type' => 'select', 'options' => ['4GB', '8GB', '16GB', '32GB', '64GB'], 'sort_order' => 5],
                ['name' => 'Ekran Boyutu', 'type' => 'number', 'unit' => 'inç', 'sort_order' => 6],
                ['name' => 'Garanti Süresi', 'type' => 'select', 'options' => ['1 Yıl', '2 Yıl', '3 Yıl'], 'sort_order' => 7],
            ],
            'TV, Görüntü & Ses Sistemleri' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Samsung', 'LG', 'Sony', 'Panasonic', 'TCL', 'Philips'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Model', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 2],
                ['name' => 'Ekran Boyutu', 'type' => 'select', 'options' => ['32 İnç', '40 İnç', '43 İnç', '50 İnç', '55 İnç', '60 İnç', '65 İnç', '70 İnç', '75 İnç'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Çözünürlük', 'type' => 'select', 'options' => ['HD', 'Full HD', '4K UHD', '8K UHD'], 'sort_order' => 4],
                ['name' => 'Teknoloji', 'type' => 'select', 'options' => ['LED', 'OLED', 'QLED', 'LCD'], 'sort_order' => 5],
                ['name' => 'Akıllı TV', 'type' => 'boolean', 'sort_order' => 6],
                ['name' => 'Garanti Süresi', 'type' => 'select', 'options' => ['1 Yıl', '2 Yıl', '3 Yıl'], 'sort_order' => 7],
            ],
            'Beyaz Eşya & Elektrikli Ev Aletleri' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Samsung', 'LG', 'Bosch', 'Siemens', 'Arçelik', 'Beko', 'Vestel'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Model', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 2],
                ['name' => 'Enerji Sınıfı', 'type' => 'select', 'options' => ['A+++', 'A++', 'A+', 'A', 'B', 'C', 'D'], 'sort_order' => 3],
                ['name' => 'Kapasite', 'type' => 'text', 'unit' => 'kg/L', 'sort_order' => 4],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Beyaz', 'Siyah', 'Gri', 'Paslanmaz Çelik', 'Inox'], 'is_variant' => true, 'sort_order' => 5],
                ['name' => 'Akıllı Özellik', 'type' => 'boolean', 'sort_order' => 6],
                ['name' => 'Garanti Süresi', 'type' => 'select', 'options' => ['1 Yıl', '2 Yıl', '3 Yıl', '5 Yıl'], 'sort_order' => 7],
            ],
            'Oyun & Konsol' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['PlayStation', 'Xbox', 'Nintendo'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Model', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 2],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Hafıza', 'type' => 'select', 'options' => ['500GB', '1TB', '2TB', '4TB'], 'sort_order' => 4],
                ['name' => 'Yaş Grubu', 'type' => 'select', 'options' => ['3+', '7+', '12+', '16+', '18+'], 'sort_order' => 5],
                ['name' => 'Online Oyun', 'type' => 'boolean', 'sort_order' => 6],
                ['name' => 'Garanti Süresi', 'type' => 'select', 'options' => ['1 Yıl', '2 Yıl'], 'sort_order' => 7],
            ],
            'Fotoğraf & Kamera' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Canon', 'Nikon', 'Sony', 'Fujifilm', 'Olympus', 'Panasonic'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Model', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 2],
                ['name' => 'Kamera Türü', 'type' => 'select', 'options' => ['DSLR', 'Aynasız', 'Kompakt', 'Aksiyon', 'Drone'], 'sort_order' => 3],
                ['name' => 'Mega Piksel', 'type' => 'number', 'unit' => 'MP', 'sort_order' => 4],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Gri', 'Mavi', 'Kırmızı'], 'is_variant' => true, 'sort_order' => 5],
                ['name' => 'Zoom', 'type' => 'number', 'unit' => 'x', 'sort_order' => 6],
                ['name' => 'Garanti Süresi', 'type' => 'select', 'options' => ['1 Yıl', '2 Yıl'], 'sort_order' => 7],
            ]
        ];

        return $attributes[$subCategoryName] ?? [];
    }

    private function getSubSubCategoryAttributes($subSubCategoryName, $subSubCategorySlug)
    {
        // Alt-alt kategoriler için genel özellikler
        return [
            ['name' => 'Marka', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 1],
            ['name' => 'Model', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 2],
            ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı'], 'is_variant' => true, 'sort_order' => 3],
            ['name' => 'Boyut', 'type' => 'text', 'unit' => 'cm', 'sort_order' => 4],
            ['name' => 'Malzeme', 'type' => 'text', 'sort_order' => 5],
        ];
    }
}
