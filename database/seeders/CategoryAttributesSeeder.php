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

        // Önce mevcut kategori özelliklerini temizle (products_db)
        \DB::connection('products_db')->statement('SET FOREIGN_KEY_CHECKS=0;');
        \DB::connection('products_db')->table('category_attributes')->truncate();
        \DB::connection('products_db')->statement('SET FOREIGN_KEY_CHECKS=1;');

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
                    'marketplace' => $attribute['marketplace'] ?? 'all',
                    'label' => $attribute['name'],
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
                        'marketplace' => $attribute['marketplace'] ?? 'all',
                        'label' => $attribute['name'],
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
                            'marketplace' => $attribute['marketplace'] ?? 'all',
                            'label' => $attribute['name'],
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
                ['name' => 'Cinsiyet', 'type' => 'select', 'options' => ['Kadın'], 'sort_order' => 1],
                ['name' => 'Yaş Grubu', 'type' => 'select', 'options' => ['18-25', '26-35', '36-45', '46-55', '55+'], 'sort_order' => 2],
                ['name' => 'Marka', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 3],
                ['name' => 'Model', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 4],
            ],
            'Erkek' => [
                ['name' => 'Cinsiyet', 'type' => 'select', 'options' => ['Erkek'], 'sort_order' => 1],
                ['name' => 'Yaş Grubu', 'type' => 'select', 'options' => ['18-25', '26-35', '36-45', '46-55', '55+'], 'sort_order' => 2],
                ['name' => 'Marka', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 3],
                ['name' => 'Model', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 4],
            ],
            'Anne & Çocuk' => [
                ['name' => 'Yaş Grubu', 'type' => 'select', 'options' => ['0-6 Ay', '6-12 Ay', '12-18 Ay', '18-24 Ay', '2-3 Yaş', '3-4 Yaş', '4-5 Yaş', '5-6 Yaş'], 'sort_order' => 1],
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
                ['name' => 'Beden', 'type' => 'select', 'options' => ['35', '36', '37', '38', '39', '40', '41', '42', '43', '44', '45'], 'is_variant' => true, 'sort_order' => 1],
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
                ['name' => 'Beden', 'type' => 'select', 'options' => ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'], 'is_variant' => true, 'sort_order' => 1],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Pembe', 'Mor'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Pamuk', 'Polyester', 'Viskon', 'Modal', 'Bambu', 'İpek', 'Yün'], 'sort_order' => 3],
                ['name' => 'Kesim', 'type' => 'select', 'options' => ['Slim Fit', 'Regular Fit', 'Oversize', 'Dar Kesim', 'Geniş Kesim'], 'sort_order' => 4],
                ['name' => 'Yıkama Talimatı', 'type' => 'text', 'sort_order' => 5],
            ],
            'Ayakkabı' => [
                ['name' => 'Beden', 'type' => 'select', 'options' => ['35', '36', '37', '38', '39', '40', '41', '42', '43', '44', '45', '46', '47'], 'is_variant' => true, 'sort_order' => 1],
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
                ['name' => 'Beden', 'type' => 'select', 'options' => ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'], 'is_variant' => true, 'sort_order' => 1],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Pembe'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Pamuk', 'Polyester', 'Viskon', 'Modal', 'Bambu', 'İpek'], 'sort_order' => 3],
                ['name' => 'Destek Seviyesi', 'type' => 'select', 'options' => ['Hafif', 'Orta', 'Güçlü', 'Çok Güçlü'], 'sort_order' => 4],
                ['name' => 'Yıkama Talimatı', 'type' => 'text', 'sort_order' => 5],
            ],
            'Bebek Giyim' => [
                ['name' => 'Yaş Grubu', 'type' => 'select', 'options' => ['0-6 Ay', '6-12 Ay', '12-18 Ay', '18-24 Ay'], 'sort_order' => 1],
                ['name' => 'Cinsiyet', 'type' => 'select', 'options' => ['Kız', 'Erkek', 'Unisex'], 'sort_order' => 2],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Pembe', 'Mavi', 'Sarı', 'Yeşil', 'Beyaz', 'Kırmızı', 'Mor'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['%100 Pamuk', 'Organik Pamuk', 'Bambu', 'Modal'], 'sort_order' => 4],
                ['name' => 'Güvenlik Sertifikası', 'type' => 'select', 'options' => ['CE', 'EN71', 'ASTM'], 'sort_order' => 5],
            ],
            'Çocuk Giyim' => [
                ['name' => 'Yaş Grubu', 'type' => 'select', 'options' => ['2-3 Yaş', '3-4 Yaş', '4-5 Yaş', '5-6 Yaş', '6-8 Yaş', '8-10 Yaş'], 'sort_order' => 1],
                ['name' => 'Cinsiyet', 'type' => 'select', 'options' => ['Kız', 'Erkek', 'Unisex'], 'sort_order' => 2],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Pembe', 'Mavi', 'Sarı', 'Yeşil', 'Beyaz', 'Kırmızı', 'Mor', 'Turuncu'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['%100 Pamuk', 'Organik Pamuk', 'Bambu', 'Modal'], 'sort_order' => 4],
                ['name' => 'Güvenlik Sertifikası', 'type' => 'select', 'options' => ['CE', 'EN71', 'ASTM'], 'sort_order' => 5],
            ],
            'Bebek Bakım' => [
                ['name' => 'Yaş Grubu', 'type' => 'select', 'options' => ['0-6 Ay', '6-12 Ay', '12-18 Ay', '18-24 Ay'], 'sort_order' => 1],
                ['name' => 'Hacim', 'type' => 'text', 'unit' => 'ml', 'sort_order' => 2],
                ['name' => 'Organik', 'type' => 'boolean', 'sort_order' => 3],
                ['name' => 'Hipoalerjenik', 'type' => 'boolean', 'sort_order' => 4],
                ['name' => 'Parfümsüz', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'pH Değeri', 'type' => 'number', 'sort_order' => 6],
            ],
            'Bebek Beslenme' => [
                ['name' => 'Yaş Grubu', 'type' => 'select', 'options' => ['0-6 Ay', '6-12 Ay', '12-18 Ay', '18-24 Ay'], 'sort_order' => 1],
                ['name' => 'Hacim', 'type' => 'text', 'unit' => 'ml', 'sort_order' => 2],
                ['name' => 'Organik', 'type' => 'boolean', 'sort_order' => 3],
                ['name' => 'Hipoalerjenik', 'type' => 'boolean', 'sort_order' => 4],
                ['name' => 'Glutensiz', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Laktoz İçermez', 'type' => 'boolean', 'sort_order' => 6],
            ],
            'Oyuncak' => [
                ['name' => 'Yaş Grubu', 'type' => 'select', 'options' => ['0-6 Ay', '6-12 Ay', '12-18 Ay', '18-24 Ay', '2-3 Yaş', '3-4 Yaş', '4-5 Yaş', '5-6 Yaş'], 'sort_order' => 1],
                ['name' => 'Cinsiyet', 'type' => 'select', 'options' => ['Kız', 'Erkek', 'Unisex'], 'sort_order' => 2],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Plastik', 'Ahşap', 'Metal', 'Kumaş', 'Pelüş'], 'sort_order' => 3],
                ['name' => 'Güvenlik Sertifikası', 'type' => 'select', 'options' => ['CE', 'EN71', 'ASTM'], 'sort_order' => 4],
                ['name' => 'Eğitici', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Bateri Gerekli', 'type' => 'boolean', 'sort_order' => 6],
            ],
            'Bebek Odası' => [
                ['name' => 'Yaş Grubu', 'type' => 'select', 'options' => ['0-6 Ay', '6-12 Ay', '12-18 Ay', '18-24 Ay', '2-3 Yaş', '3-4 Yaş'], 'sort_order' => 1],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Ahşap', 'Plastik', 'Metal', 'Kumaş'], 'sort_order' => 2],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Beyaz', 'Açık Mavi', 'Açık Pembe', 'Krem', 'Açık Yeşil', 'Açık Sarı'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Boyut', 'type' => 'text', 'unit' => 'cm', 'sort_order' => 4],
                ['name' => 'Güvenlik Sertifikası', 'type' => 'select', 'options' => ['CE', 'EN71', 'ASTM'], 'sort_order' => 5],
                ['name' => 'Montaj Gerekli', 'type' => 'boolean', 'sort_order' => 6],
            ],
            'Oturma Grubu' => [
                ['name' => 'Kişi Sayısı', 'type' => 'select', 'options' => ['1', '2', '3', '4', '5', '6', '7', '8'], 'sort_order' => 1],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Deri', 'Kumaş', 'Süet', 'Ahşap', 'Metal'], 'sort_order' => 2],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Boyut', 'type' => 'text', 'unit' => 'cm', 'sort_order' => 4],
                ['name' => 'Montaj Gerekli', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Garanti Süresi', 'type' => 'select', 'options' => ['1 Yıl', '2 Yıl', '3 Yıl', '5 Yıl'], 'sort_order' => 6],
            ],
            'Yatak Odası' => [
                ['name' => 'Kişi Sayısı', 'type' => 'select', 'options' => ['Tek Kişilik', 'Çift Kişilik', 'Çift Kişilik Geniş', 'Kral Yatak'], 'sort_order' => 1],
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
                ['name' => 'Ağırlık/Hacim', 'type' => 'text', 'unit' => 'g/ml', 'sort_order' => 1],
                ['name' => 'Son Kullanma Tarihi', 'type' => 'text', 'sort_order' => 2],
                ['name' => 'Organik', 'type' => 'boolean', 'sort_order' => 3],
                ['name' => 'Glutensiz', 'type' => 'boolean', 'sort_order' => 4],
                ['name' => 'Laktoz İçermez', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Hipoalerjenik', 'type' => 'boolean', 'sort_order' => 6],
                ['name' => 'Saklama Koşulları', 'type' => 'text', 'sort_order' => 7],
            ],
            'İçecek' => [
                ['name' => 'Hacim', 'type' => 'text', 'unit' => 'ml', 'sort_order' => 1],
                ['name' => 'Son Kullanma Tarihi', 'type' => 'text', 'sort_order' => 2],
                ['name' => 'Organik', 'type' => 'boolean', 'sort_order' => 3],
                ['name' => 'Şekersiz', 'type' => 'boolean', 'sort_order' => 4],
                ['name' => 'Kafeinsiz', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Doğal', 'type' => 'boolean', 'sort_order' => 6],
                ['name' => 'Saklama Koşulları', 'type' => 'text', 'sort_order' => 7],
            ],
            'Temizlik' => [
                ['name' => 'Hacim', 'type' => 'text', 'unit' => 'ml', 'sort_order' => 1],
                ['name' => 'Organik', 'type' => 'boolean', 'sort_order' => 2],
                ['name' => 'Hipoalerjenik', 'type' => 'boolean', 'sort_order' => 3],
                ['name' => 'Parfümsüz', 'type' => 'boolean', 'sort_order' => 4],
                ['name' => 'Çevre Dostu', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Konsantre', 'type' => 'boolean', 'sort_order' => 6],
                ['name' => 'Kullanım Alanı', 'type' => 'text', 'sort_order' => 7],
            ],
            'Kişisel Bakım' => [
                ['name' => 'Hacim', 'type' => 'text', 'unit' => 'ml', 'sort_order' => 1],
                ['name' => 'Cilt Tipi', 'type' => 'select', 'options' => ['Normal', 'Karma', 'Yağlı', 'Kuru', 'Hassas'], 'sort_order' => 2],
                ['name' => 'Organik', 'type' => 'boolean', 'sort_order' => 3],
                ['name' => 'Hipoalerjenik', 'type' => 'boolean', 'sort_order' => 4],
                ['name' => 'Parfümsüz', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'pH Dengesi', 'type' => 'number', 'sort_order' => 6],
                ['name' => 'Yaş Grubu', 'type' => 'select', 'options' => ['18-25', '26-35', '36-45', '46-55', '55+'], 'sort_order' => 7],
            ],
            'Bebek & Çocuk' => [
                ['name' => 'Yaş Grubu', 'type' => 'select', 'options' => ['0-6 Ay', '6-12 Ay', '12-18 Ay', '18-24 Ay', '2-3 Yaş', '3-4 Yaş'], 'sort_order' => 1],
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
                ['name' => 'Cilt Tipi', 'type' => 'select', 'options' => ['Normal', 'Karma', 'Yağlı', 'Kuru', 'Hassas'], 'sort_order' => 1],
                ['name' => 'Hacim', 'type' => 'text', 'unit' => 'ml', 'sort_order' => 2],
                ['name' => 'SPF Faktörü', 'type' => 'number', 'unit' => 'SPF', 'sort_order' => 3],
                ['name' => 'Organik', 'type' => 'boolean', 'sort_order' => 4],
                ['name' => 'Hipoalerjenik', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Parfümsüz', 'type' => 'boolean', 'sort_order' => 6],
                ['name' => 'Anti-aging', 'type' => 'boolean', 'sort_order' => 7],
            ],
            'Saç Bakımı' => [
                ['name' => 'Saç Tipi', 'type' => 'select', 'options' => ['Normal', 'Yağlı', 'Kuru', 'Karma', 'Hassas', 'Boyalı'], 'sort_order' => 1],
                ['name' => 'Hacim', 'type' => 'text', 'unit' => 'ml', 'sort_order' => 2],
                ['name' => 'Organik', 'type' => 'boolean', 'sort_order' => 3],
                ['name' => 'Hipoalerjenik', 'type' => 'boolean', 'sort_order' => 4],
                ['name' => 'Parfümsüz', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'SLS İçermez', 'type' => 'boolean', 'sort_order' => 6],
                ['name' => 'pH Dengesi', 'type' => 'number', 'sort_order' => 7],
            ],
            'Parfüm' => [
                ['name' => 'Cinsiyet', 'type' => 'select', 'options' => ['Kadın', 'Erkek', 'Unisex'], 'sort_order' => 1],
                ['name' => 'Hacim', 'type' => 'text', 'unit' => 'ml', 'sort_order' => 2],
                ['name' => 'Konsantrasyon', 'type' => 'select', 'options' => ['EDT', 'EDP', 'Parfüm', 'Extrait'], 'sort_order' => 3],
                ['name' => 'Organik', 'type' => 'boolean', 'sort_order' => 4],
                ['name' => 'Doğal', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Kalıcılık', 'type' => 'select', 'options' => ['Hafif', 'Orta', 'Güçlü', 'Çok Güçlü'], 'sort_order' => 6],
                ['name' => 'Yaş Grubu', 'type' => 'select', 'options' => ['18-25', '26-35', '36-45', '46-55', '55+'], 'sort_order' => 7],
            ],
            'Spor Giyim' => [
                ['name' => 'Beden', 'type' => 'select', 'options' => ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'], 'is_variant' => true, 'sort_order' => 1],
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
                ['name' => 'Beden', 'type' => 'select', 'options' => ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'], 'is_variant' => true, 'sort_order' => 1],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Gri'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Pamuk', 'Polyester', 'Naylon', 'Spandex'], 'sort_order' => 3],
                ['name' => 'Spor Türü', 'type' => 'select', 'options' => ['Futbol', 'Basketbol', 'Voleybol', 'Tenis', 'Badminton'], 'sort_order' => 4],
                ['name' => 'Su Geçirmez', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Nefes Alabilir', 'type' => 'boolean', 'sort_order' => 6],
            ],
            'Su Sporları' => [
                ['name' => 'Beden', 'type' => 'select', 'options' => ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'], 'is_variant' => true, 'sort_order' => 1],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Gri'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Neopren', 'Pamuk', 'Polyester', 'Naylon'], 'sort_order' => 3],
                ['name' => 'Spor Türü', 'type' => 'select', 'options' => ['Yüzme', 'Dalış', 'Sörf', 'Kano', 'Kürek'], 'sort_order' => 4],
                ['name' => 'Su Geçirmez', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'UV Korumalı', 'type' => 'boolean', 'sort_order' => 6],
                ['name' => 'Hızlı Kuruyan', 'type' => 'boolean', 'sort_order' => 7],
            ],
            'Kitap' => [
                ['name' => 'Dil', 'type' => 'select', 'options' => ['Türkçe', 'İngilizce', 'Fransızca', 'Almanca', 'İspanyolca'], 'sort_order' => 1],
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
                ['name' => 'Dil', 'type' => 'select', 'options' => ['Türkçe', 'İngilizce', 'Fransızca', 'Almanca', 'İspanyolca'], 'sort_order' => 1],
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
        // Her alt kategori için özel özellikler
        $attributes = [
            // BİLGİSAYAR KATEGORİLERİ
            'Dizüstü Bilgisayar' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Apple', 'Asus', 'Dell', 'HP', 'Lenovo', 'MSI', 'Acer', 'Huawei', 'Microsoft'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'İşlemci', 'type' => 'select', 'options' => ['Intel Core i3', 'Intel Core i5', 'Intel Core i7', 'Intel Core i9', 'AMD Ryzen 3', 'AMD Ryzen 5', 'AMD Ryzen 7', 'AMD Ryzen 9', 'Apple M1', 'Apple M2'], 'sort_order' => 2],
                ['name' => 'RAM', 'type' => 'select', 'options' => ['4GB', '8GB', '16GB', '32GB', '64GB'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Depolama', 'type' => 'select', 'options' => ['128GB SSD', '256GB SSD', '512GB SSD', '1TB SSD', '2TB SSD', '512GB HDD', '1TB HDD', '2TB HDD'], 'is_variant' => true, 'sort_order' => 4],
                ['name' => 'Ekran Boyutu', 'type' => 'select', 'options' => ['11 inç', '13 inç', '14 inç', '15 inç', '17 inç'], 'sort_order' => 5],
                ['name' => 'İşletim Sistemi', 'type' => 'select', 'options' => ['Windows 11', 'Windows 10', 'macOS', 'Linux', 'DOS'], 'sort_order' => 6],
                ['name' => 'Grafik Kartı', 'type' => 'select', 'options' => ['Entegre', 'NVIDIA GTX 1650', 'NVIDIA GTX 1660', 'NVIDIA RTX 3050', 'NVIDIA RTX 3060', 'NVIDIA RTX 3070', 'NVIDIA RTX 4060', 'AMD Radeon RX 6600'], 'sort_order' => 7],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Gümüş', 'Gri', 'Beyaz'], 'is_variant' => true, 'sort_order' => 8],
                ['name' => 'Garanti Süresi', 'type' => 'select', 'options' => ['1 Yıl', '2 Yıl', '3 Yıl'], 'sort_order' => 9],
            ],
            'Masaüstü Bilgisayar' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Asus', 'Dell', 'HP', 'Lenovo', 'MSI', 'Acer', 'Monster'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'İşlemci', 'type' => 'select', 'options' => ['Intel Core i3', 'Intel Core i5', 'Intel Core i7', 'Intel Core i9', 'AMD Ryzen 3', 'AMD Ryzen 5', 'AMD Ryzen 7', 'AMD Ryzen 9'], 'sort_order' => 2],
                ['name' => 'RAM', 'type' => 'select', 'options' => ['8GB', '16GB', '32GB', '64GB', '128GB'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Depolama', 'type' => 'select', 'options' => ['256GB SSD', '512GB SSD', '1TB SSD', '2TB SSD', '1TB HDD', '2TB HDD', '4TB HDD'], 'sort_order' => 4],
                ['name' => 'İşletim Sistemi', 'type' => 'select', 'options' => ['Windows 11', 'Windows 10', 'Linux', 'DOS'], 'sort_order' => 5],
                ['name' => 'Grafik Kartı', 'type' => 'select', 'options' => ['Entegre', 'NVIDIA GTX 1650', 'NVIDIA RTX 3060', 'NVIDIA RTX 3070', 'NVIDIA RTX 3080', 'NVIDIA RTX 4060', 'NVIDIA RTX 4070', 'AMD Radeon RX 6700'], 'sort_order' => 6],
                ['name' => 'Kasa Tipi', 'type' => 'select', 'options' => ['Mini Tower', 'Mid Tower', 'Full Tower'], 'sort_order' => 7],
                ['name' => 'Garanti Süresi', 'type' => 'select', 'options' => ['1 Yıl', '2 Yıl', '3 Yıl'], 'sort_order' => 8],
            ],
            // TELEFON KATEGORİLERİ
            'Cep Telefonu' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Apple', 'Samsung', 'Xiaomi', 'Oppo', 'Vivo', 'Realme', 'OnePlus', 'Google', 'Huawei'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Model', 'type' => 'text', 'sort_order' => 2],
                ['name' => 'RAM', 'type' => 'select', 'options' => ['2GB', '3GB', '4GB', '6GB', '8GB', '12GB', '16GB'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Dahili Hafıza', 'type' => 'select', 'options' => ['32GB', '64GB', '128GB', '256GB', '512GB', '1TB'], 'is_variant' => true, 'sort_order' => 4],
                ['name' => 'Ekran Boyutu', 'type' => 'select', 'options' => ['5.5 inç', '6.0 inç', '6.1 inç', '6.4 inç', '6.5 inç', '6.7 inç', '6.8 inç'], 'sort_order' => 5],
                ['name' => 'Kamera', 'type' => 'select', 'options' => ['12 MP', '48 MP', '50 MP', '64 MP', '108 MP', '200 MP'], 'sort_order' => 6],
                ['name' => 'Batarya', 'type' => 'select', 'options' => ['3000 mAh', '4000 mAh', '5000 mAh', '6000 mAh'], 'sort_order' => 7],
                ['name' => '5G Desteği', 'type' => 'boolean', 'sort_order' => 8],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Mavi', 'Mor', 'Yeşil', 'Pembe', 'Altın'], 'is_variant' => true, 'sort_order' => 9],
                ['name' => 'Garanti Süresi', 'type' => 'select', 'options' => ['1 Yıl', '2 Yıl'], 'sort_order' => 10],
            ],
            // MODEM KATEGORİLERİ
            '4G Modem & Router' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['TP-Link', 'Huawei', 'ZTE', 'D-Link', 'Asus', 'Netgear'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Model', 'type' => 'text', 'sort_order' => 2],
                ['name' => 'Bağlantı Tipi', 'type' => 'select', 'options' => ['4G LTE', '4.5G'], 'sort_order' => 3],
                ['name' => 'Maksimum Hız', 'type' => 'select', 'options' => ['150 Mbps', '300 Mbps', '600 Mbps', '1 Gbps'], 'sort_order' => 4],
                ['name' => 'Wifi Standardı', 'type' => 'select', 'options' => ['802.11n', '802.11ac', '802.11ax (WiFi 6)'], 'sort_order' => 5],
                ['name' => 'LAN Port Sayısı', 'type' => 'select', 'options' => ['0', '1', '2', '4'], 'sort_order' => 6],
                ['name' => 'Maksimum Cihaz Sayısı', 'type' => 'select', 'options' => ['10', '32', '64', '128'], 'sort_order' => 7],
                ['name' => 'Batarya', 'type' => 'select', 'options' => ['Yok', '2000 mAh', '3000 mAh', '5000 mAh'], 'sort_order' => 8],
                ['name' => 'Garanti Süresi', 'type' => 'select', 'options' => ['1 Yıl', '2 Yıl'], 'sort_order' => 9],
            ],
            '4G Taşınabilir Modem' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Huawei', 'ZTE', 'TP-Link', 'D-Link', 'Alcatel'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Model', 'type' => 'text', 'sort_order' => 2],
                ['name' => 'Maksimum Hız', 'type' => 'select', 'options' => ['150 Mbps', '300 Mbps', '600 Mbps'], 'sort_order' => 3],
                ['name' => 'Batarya Kapasitesi', 'type' => 'select', 'options' => ['2000 mAh', '3000 mAh', '4000 mAh', '5000 mAh'], 'sort_order' => 4],
                ['name' => 'Wifi Standardı', 'type' => 'select', 'options' => ['802.11n', '802.11ac'], 'sort_order' => 5],
                ['name' => 'Maksimum Cihaz Sayısı', 'type' => 'select', 'options' => ['5', '10', '15', '32'], 'sort_order' => 6],
                ['name' => 'Ekran', 'type' => 'boolean', 'sort_order' => 7],
                ['name' => 'Garanti Süresi', 'type' => 'select', 'options' => ['1 Yıl', '2 Yıl'], 'sort_order' => 8],
            ],
            'ADSL Modem' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['TP-Link', 'D-Link', 'Asus', 'Netgear', 'ZyXEL'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Model', 'type' => 'text', 'sort_order' => 2],
                ['name' => 'ADSL Standardı', 'type' => 'select', 'options' => ['ADSL2+', 'VDSL', 'VDSL2'], 'sort_order' => 3],
                ['name' => 'Wifi Standardı', 'type' => 'select', 'options' => ['802.11n', '802.11ac', '802.11ax (WiFi 6)'], 'sort_order' => 4],
                ['name' => 'LAN Port Sayısı', 'type' => 'select', 'options' => ['2', '4', '8'], 'sort_order' => 5],
                ['name' => 'USB Port', 'type' => 'boolean', 'sort_order' => 6],
                ['name' => 'VoIP Desteği', 'type' => 'boolean', 'sort_order' => 7],
                ['name' => 'Garanti Süresi', 'type' => 'select', 'options' => ['1 Yıl', '2 Yıl'], 'sort_order' => 8],
            ],
            'Access Point' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['TP-Link', 'Ubiquiti', 'D-Link', 'Asus', 'Cisco'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Model', 'type' => 'text', 'sort_order' => 2],
                ['name' => 'Wifi Standardı', 'type' => 'select', 'options' => ['802.11n', '802.11ac', '802.11ax (WiFi 6)'], 'sort_order' => 3],
                ['name' => 'Maksimum Hız', 'type' => 'select', 'options' => ['300 Mbps', '600 Mbps', '1200 Mbps', '1750 Mbps'], 'sort_order' => 4],
                ['name' => 'PoE Desteği', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Çalışma Modu', 'type' => 'select', 'options' => ['Access Point', 'Repeater', 'Bridge'], 'sort_order' => 6],
                ['name' => 'Dış Mekan Kullanımı', 'type' => 'boolean', 'sort_order' => 7],
                ['name' => 'Garanti Süresi', 'type' => 'select', 'options' => ['1 Yıl', '2 Yıl', '3 Yıl'], 'sort_order' => 8],
            ],
            // BEBEK BİSİKLETİ KATEGORİLERİ
            '3 Tekerlekli Bebek Bisikleti' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Mavi', 'Babyhope', 'Kraft', 'Pilsan', 'Yuki Baby'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Yaş Grubu', 'type' => 'select', 'options' => ['1-2 Yaş', '2-3 Yaş', '3-4 Yaş'], 'sort_order' => 2],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Kırmızı', 'Mavi', 'Pembe', 'Yeşil', 'Sarı'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Plastik', 'Metal', 'Karma'], 'sort_order' => 4],
                ['name' => 'Ebeveyn Kolu', 'type' => 'boolean', 'sort_order' => 5],
                ['name' => 'Gölgelik', 'type' => 'boolean', 'sort_order' => 6],
                ['name' => 'Müzik Sistemi', 'type' => 'boolean', 'sort_order' => 7],
                ['name' => 'Maksimum Ağırlık', 'type' => 'select', 'options' => ['15 kg', '20 kg', '25 kg'], 'sort_order' => 8],
                ['name' => 'Güvenlik Sertifikası', 'type' => 'select', 'options' => ['CE', 'EN71'], 'sort_order' => 9],
            ],
            // TV KATEGORİLERİ
            'LED TV' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Samsung', 'LG', 'Sony', 'Vestel', 'Arçelik', 'TCL', 'Philips'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Ekran Boyutu', 'type' => 'select', 'options' => ['32 inç', '40 inç', '43 inç', '50 inç', '55 inç', '65 inç', '75 inç', '85 inç'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Çözünürlük', 'type' => 'select', 'options' => ['HD Ready (720p)', 'Full HD (1080p)', '4K UHD', '8K UHD'], 'sort_order' => 3],
                ['name' => 'HDR Desteği', 'type' => 'select', 'options' => ['Yok', 'HDR10', 'HDR10+', 'Dolby Vision'], 'sort_order' => 4],
                ['name' => 'Yenileme Hızı', 'type' => 'select', 'options' => ['50 Hz', '60 Hz', '100 Hz', '120 Hz'], 'sort_order' => 5],
                ['name' => 'Akıllı TV', 'type' => 'boolean', 'sort_order' => 6],
                ['name' => 'İşletim Sistemi', 'type' => 'select', 'options' => ['Android TV', 'webOS', 'Tizen', 'Vidaa'], 'sort_order' => 7],
                ['name' => 'HDMI Port Sayısı', 'type' => 'select', 'options' => ['2', '3', '4'], 'sort_order' => 8],
                ['name' => 'Enerji Sınıfı', 'type' => 'select', 'options' => ['A++', 'A+', 'A', 'B'], 'sort_order' => 9],
                ['name' => 'Garanti Süresi', 'type' => 'select', 'options' => ['2 Yıl', '3 Yıl'], 'sort_order' => 10],
            ],
            // KLİMA KATEGORİLERİ
            'Split Klima' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Daikin', 'Mitsubishi', 'LG', 'Samsung', 'Arçelik', 'Vestel', 'Bosch'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'BTU', 'type' => 'select', 'options' => ['9000 BTU', '12000 BTU', '18000 BTU', '24000 BTU'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Enerji Sınıfı', 'type' => 'select', 'options' => ['A+++', 'A++', 'A+', 'A'], 'sort_order' => 3],
                ['name' => 'İnverter', 'type' => 'boolean', 'sort_order' => 4],
                ['name' => 'Gaz Tipi', 'type' => 'select', 'options' => ['R32', 'R410A'], 'sort_order' => 5],
                ['name' => 'Wifi Kontrolü', 'type' => 'boolean', 'sort_order' => 6],
                ['name' => 'Filtre Tipi', 'type' => 'select', 'options' => ['Standart', 'PM 2.5', 'HEPA', 'Plazma'], 'sort_order' => 7],
                ['name' => 'Gürültü Seviyesi', 'type' => 'select', 'options' => ['20-30 dB', '30-40 dB', '40-50 dB'], 'sort_order' => 8],
                ['name' => 'Garanti Süresi', 'type' => 'select', 'options' => ['2 Yıl', '3 Yıl', '5 Yıl'], 'sort_order' => 9],
            ],

            // GİYİM KATEGORİLERİ
            'Erkek Tişört' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Adidas', 'Nike', 'Puma', 'LC Waikiki', 'Koton', 'Defacto', 'Mavi'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Beden', 'type' => 'select', 'options' => ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Beyaz', 'Siyah', 'Gri', 'Lacivert', 'Mavi', 'Kırmızı', 'Yeşil'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Kumaş', 'type' => 'select', 'options' => ['%100 Pamuk', '%95 Pamuk %5 Elastan', 'Polyester Karışımlı'], 'sort_order' => 4],
                ['name' => 'Yaka Tipi', 'type' => 'select', 'options' => ['Bisiklet Yaka', 'V Yaka', 'Polo Yaka'], 'sort_order' => 5],
            ],
            'Kadın Elbise' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Zara', 'H&M', 'Mango', 'Koton', 'Defacto', 'LC Waikiki'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Beden', 'type' => 'select', 'options' => ['34', '36', '38', '40', '42', '44', '46'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Kırmızı', 'Lacivert', 'Yeşil', 'Pembe', 'Bej'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Kumaş', 'type' => 'select', 'options' => ['Pamuklu', 'Viskon', 'Şifon', 'Polyester'], 'sort_order' => 4],
                ['name' => 'Boy', 'type' => 'select', 'options' => ['Mini', 'Midi', 'Maxi'], 'sort_order' => 5],
            ],
            'Erkek Pantolon' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Levis', 'Wrangler', 'Mavi', 'Koton', 'Defacto', 'LC Waikiki'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Beden', 'type' => 'select', 'options' => ['28', '30', '32', '34', '36', '38', '40'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Lacivert', 'Gri', 'Bej', 'Haki'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Tip', 'type' => 'select', 'options' => ['Jean', 'Keten', 'Kumaş'], 'sort_order' => 4],
                ['name' => 'Kesim', 'type' => 'select', 'options' => ['Slim Fit', 'Regular Fit', 'Straight', 'Comfort'], 'sort_order' => 5],
            ],
            'Kadın Pantolon' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Zara', 'Mavi', 'Koton', 'Defacto', 'LC Waikiki'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Beden', 'type' => 'select', 'options' => ['34', '36', '38', '40', '42', '44', '46'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Lacivert', 'Gri', 'Beyaz', 'Bej'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Kesim', 'type' => 'select', 'options' => ['Skinny', 'Slim Fit', 'Mom Fit', 'Boyfriend', 'Wide Leg'], 'sort_order' => 4],
            ],

            // AYAKKABI KATEGORİLERİ
            'Erkek Spor Ayakkabı' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Nike', 'Adidas', 'Puma', 'New Balance', 'Reebok', 'Skechers'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Numara', 'type' => 'select', 'options' => ['39', '40', '41', '42', '43', '44', '45', '46'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Gri', 'Lacivert', 'Kırmızı'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Deri', 'Sentetik', 'Tekstil', 'Mesh'], 'sort_order' => 4],
            ],
            'Kadın Bot' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['FLO', 'Polaris', 'Hotiç', 'Zara', 'Aldo'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Numara', 'type' => 'select', 'options' => ['35', '36', '37', '38', '39', '40'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Kahverengi', 'Bej', 'Bordo'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Topuk Yüksekliği', 'type' => 'select', 'options' => ['Düz', '1-3 cm', '3-5 cm', '5-7 cm', '7+ cm'], 'sort_order' => 4],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Deri', 'Süet', 'Sentetik'], 'sort_order' => 5],
            ],
            'Kadın Spor Ayakkabı' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Nike', 'Adidas', 'Puma', 'Skechers', 'New Balance'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Numara', 'type' => 'select', 'options' => ['35', '36', '37', '38', '39', '40'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Beyaz', 'Siyah', 'Gri', 'Pembe', 'Mor'], 'is_variant' => true, 'sort_order' => 3],
            ],

            // TELEFON AKSESUAR
            'Telefon Kılıfı' => [
                ['name' => 'Marka Uyumu', 'type' => 'select', 'options' => ['iPhone 15', 'iPhone 14', 'iPhone 13', 'Samsung Galaxy S24', 'Samsung Galaxy S23', 'Xiaomi', 'Huawei'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Şeffaf', 'Mavi', 'Pembe', 'Kırmızı', 'Beyaz'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Silikon', 'TPU', 'Deri', 'Plastik'], 'sort_order' => 3],
                ['name' => 'Özellikler', 'type' => 'multiselect', 'options' => ['Şarj Kablosuz', 'Kart Yuvası', 'Standlı', 'Anti-Şok'], 'sort_order' => 4],
            ],
            'Telefon Ekran Koruyucu' => [
                ['name' => 'Marka Uyumu', 'type' => 'select', 'options' => ['iPhone 15', 'iPhone 14', 'Samsung Galaxy S24', 'Samsung Galaxy S23', 'Xiaomi', 'Huawei'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Temperli Cam', 'Hidrojel', 'Nano'], 'sort_order' => 2],
                ['name' => 'Özellikler', 'type' => 'multiselect', 'options' => ['Anti-Glare', 'Privacy', 'Tam Kaplama', 'Kırılmaz'], 'sort_order' => 3],
            ],

            // KAMERA
            'DSLR Fotoğraf Makinesi' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Canon', 'Nikon', 'Sony', 'Fujifilm', 'Pentax'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Megapiksel', 'type' => 'select', 'options' => ['16 MP', '20 MP', '24 MP', '32 MP', '45 MP'], 'sort_order' => 2],
                ['name' => 'Sensör Boyutu', 'type' => 'select', 'options' => ['APS-C', 'Full Frame'], 'sort_order' => 3],
                ['name' => 'Video Çözünürlük', 'type' => 'select', 'options' => ['Full HD', '4K', '8K'], 'sort_order' => 4],
                ['name' => 'Durum', 'type' => 'select', 'options' => ['Sıfır', 'İkinci El'], 'sort_order' => 5],
            ],

            // EV DEKORASYOEv
            'Koltuk Takımı' => [
                ['name' => 'Tip', 'type' => 'select', 'options' => ['3+2+1', '3+2', 'Köşe Koltuk', 'L Koltuk'], 'sort_order' => 1],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Gri', 'Bej', 'Kahverengi', 'Lacivert', 'Yeşil'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Kumaş', 'Deri', 'Suni Deri'], 'sort_order' => 3],
                ['name' => 'Özellikler', 'type' => 'multiselect', 'options' => ['Yataklı', 'Sandıklı', 'Çekyat'], 'sort_order' => 4],
            ],

            // OYUN
            'PlayStation 5' => [
                ['name' => 'Model', 'type' => 'select', 'options' => ['Standard Edition', 'Digital Edition'], 'is_variant' => true, 'sort_order' => 1],
                ['name' => 'Depolama', 'type' => 'select', 'options' => ['825 GB'], 'sort_order' => 2],
                ['name' => 'Paket İçeriği', 'type' => 'multiselect', 'options' => ['1 Kol', '2 Kol', 'Oyun Dahil'], 'sort_order' => 3],
                ['name' => 'Durum', 'type' => 'select', 'options' => ['Sıfır', 'İkinci El'], 'sort_order' => 4],
            ],
            'Xbox Series X' => [
                ['name' => 'Model', 'type' => 'select', 'options' => ['Series X', 'Series S'], 'is_variant' => true, 'sort_order' => 1],
                ['name' => 'Depolama', 'type' => 'select', 'options' => ['512 GB', '1 TB'], 'sort_order' => 2],
                ['name' => 'Paket İçeriği', 'type' => 'multiselect', 'options' => ['1 Kol', '2 Kol', 'Game Pass'], 'sort_order' => 3],
                ['name' => 'Durum', 'type' => 'select', 'options' => ['Sıfır', 'İkinci El'], 'sort_order' => 4],
            ],

            // MUTFAK
            'Kahve Makinesi' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Nespresso', 'Dolce Gusto', 'Philips', 'Arzum', 'Karaca'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Tip', 'type' => 'select', 'options' => ['Kapsüllü', 'Filtre', 'Türk Kahvesi', 'Espresso'], 'sort_order' => 2],
                ['name' => 'Kapasite', 'type' => 'select', 'options' => ['1-2 fincan', '4-6 fincan', '8-10 fincan'], 'sort_order' => 3],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Kırmızı', 'Gümüş'], 'is_variant' => true, 'sort_order' => 4],
            ],
            'Blender' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Philips', 'Arzum', 'Fakir', 'Bosch', 'Tefal'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Tip', 'type' => 'select', 'options' => ['Sürahi Blender', 'El Blenderi', 'Smoothie Blender'], 'sort_order' => 2],
                ['name' => 'Güç', 'type' => 'select', 'options' => ['300W', '500W', '800W', '1000W', '1200W'], 'sort_order' => 3],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Beyaz', 'Siyah', 'Kırmızı', 'Gümüş'], 'is_variant' => true, 'sort_order' => 4],
            ],

            // KİŞİSEL BAKIM
            'Saç Kurutma Makinesi' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Philips', 'Remington', 'Braun', 'Dyson', 'Arzum'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Güç', 'type' => 'select', 'options' => ['1200W', '1600W', '2000W', '2200W'], 'sort_order' => 2],
                ['name' => 'Özellikler', 'type' => 'multiselect', 'options' => ['İyonik', 'Seramik Kaplama', 'Soğuk Hava', 'Katlanabilir'], 'sort_order' => 3],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Pembe', 'Mor'], 'is_variant' => true, 'sort_order' => 4],
            ],
            'Saç Düzleştirici' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Philips', 'Remington', 'Braun', 'GHD', 'BaByliss'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Plaka Malzemesi', 'type' => 'select', 'options' => ['Seramik', 'Titanyum', 'Turmalin'], 'sort_order' => 2],
                ['name' => 'Sıcaklık Kontrolü', 'type' => 'select', 'options' => ['Dijital', 'Ayarlanabilir', 'Sabit'], 'sort_order' => 3],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Pembe'], 'is_variant' => true, 'sort_order' => 4],
            ],

            // SPOR
            'Yoga Matı' => [
                ['name' => 'Kalınlık', 'type' => 'select', 'options' => ['4 mm', '6 mm', '8 mm', '10 mm'], 'is_variant' => true, 'sort_order' => 1],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Mor', 'Mavi', 'Pembe', 'Siyah', 'Yeşil'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['PVC', 'TPE', 'NBR', 'Doğal Kauçuk'], 'sort_order' => 3],
                ['name' => 'Özellikler', 'type' => 'multiselect', 'options' => ['Çantalı', 'Çift Taraflı', 'Kaymaz Yüzey'], 'sort_order' => 4],
            ],
            'Koşu Bandı' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['ProForm', 'NordicTrack', 'Sole', 'Tempo'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Motor Gücü', 'type' => 'select', 'options' => ['1.5 HP', '2 HP', '2.5 HP', '3 HP'], 'sort_order' => 2],
                ['name' => 'Maksimum Hız', 'type' => 'select', 'options' => ['12 km/h', '16 km/h', '20 km/h'], 'sort_order' => 3],
                ['name' => 'Özellikler', 'type' => 'multiselect', 'options' => ['Eğim Ayarı', 'Bluetooth', 'Katlanabilir'], 'sort_order' => 4],
            ],

            // OTOMOTİV
            'Oto Koltuk Kılıfı' => [
                ['name' => 'Araç Tipi', 'type' => 'select', 'options' => ['Sedan', 'Hatchback', 'SUV', 'MPV'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Gri', 'Bej', 'Kırmızı'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Deri', 'Suni Deri', 'Kumaş'], 'sort_order' => 3],
                ['name' => 'Özellikler', 'type' => 'multiselect', 'options' => ['Havalandırmalı', 'Kışlık', 'Evrensel'], 'sort_order' => 4],
            ],

            // KIRTASİYE
            'Ofis Koltuğu' => [
                ['name' => 'Tip', 'type' => 'select', 'options' => ['Yönetici', 'Çalışma', 'Toplantı', 'Oyuncu'], 'sort_order' => 1],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Gri', 'Beyaz', 'Mavi', 'Kırmızı'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Deri', 'Mesh', 'Kumaş'], 'sort_order' => 3],
                ['name' => 'Özellikler', 'type' => 'multiselect', 'options' => ['Yükseklik Ayarlı', 'Kol Dayama', 'Bel Desteği', 'Boyun Desteği'], 'sort_order' => 4],
            ],

            // BEYAZ EŞYA
            'Çamaşır Makinesi' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Bosch', 'Siemens', 'Arçelik', 'Beko', 'LG', 'Samsung'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Kapasite', 'type' => 'select', 'options' => ['7 kg', '8 kg', '9 kg', '10 kg', '11 kg'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Enerji Sınıfı', 'type' => 'select', 'options' => ['A+++', 'A++', 'A+', 'A'], 'sort_order' => 3],
                ['name' => 'Devir', 'type' => 'select', 'options' => ['1000 Devir', '1200 Devir', '1400 Devir', '1600 Devir'], 'sort_order' => 4],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Beyaz', 'Gri', 'Siyah'], 'is_variant' => true, 'sort_order' => 5],
            ],
            'Buzdolabı' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Bosch', 'Siemens', 'Arçelik', 'Beko', 'LG', 'Samsung'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Tip', 'type' => 'select', 'options' => ['No Frost', 'Statik', 'Multi Door'], 'sort_order' => 2],
                ['name' => 'Kapasite', 'type' => 'select', 'options' => ['300 L', '400 L', '500 L', '600 L'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Enerji Sınıfı', 'type' => 'select', 'options' => ['A+++', 'A++', 'A+'], 'sort_order' => 4],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Beyaz', 'Gri', 'Siyah', 'İnox'], 'is_variant' => true, 'sort_order' => 5],
            ],

            // TABLET
            'Tablet' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Apple', 'Samsung', 'Huawei', 'Lenovo', 'Xiaomi'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Ekran Boyutu', 'type' => 'select', 'options' => ['7 inç', '8 inç', '10 inç', '11 inç', '12.9 inç'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Depolama', 'type' => 'select', 'options' => ['32 GB', '64 GB', '128 GB', '256 GB', '512 GB'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'RAM', 'type' => 'select', 'options' => ['2 GB', '4 GB', '6 GB', '8 GB'], 'sort_order' => 4],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Gümüş', 'Gri', 'Altın'], 'is_variant' => true, 'sort_order' => 5],
            ],

            // SAAT
            'Akıllı Saat' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Apple', 'Samsung', 'Huawei', 'Xiaomi', 'Garmin'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Ekran Boyutu', 'type' => 'select', 'options' => ['40mm', '41mm', '42mm', '44mm', '45mm', '46mm'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Gümüş', 'Altın', 'Gri'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Özellikler', 'type' => 'multiselect', 'options' => ['GPS', 'Cellular', 'Su Geçirmez', 'Nabız Ölçer'], 'sort_order' => 4],
            ],

            // ELEKTRONİK ÜRÜNLER - GENİŞ KAPSAMLı
            'Monitör' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Samsung', 'LG', 'Dell', 'Asus', 'HP', 'BenQ', 'AOC'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Ekran Boyutu', 'type' => 'select', 'options' => ['21.5 inç', '24 inç', '27 inç', '32 inç', '34 inç'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Çözünürlük', 'type' => 'select', 'options' => ['Full HD', '2K', '4K'], 'sort_order' => 3],
                ['name' => 'Panel Tipi', 'type' => 'select', 'options' => ['IPS', 'VA', 'TN'], 'sort_order' => 4],
                ['name' => 'Yenileme Hızı', 'type' => 'select', 'options' => ['60 Hz', '75 Hz', '144 Hz', '165 Hz', '240 Hz'], 'sort_order' => 5],
            ],
            'Kulaklık' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Apple', 'Samsung', 'Sony', 'JBL', 'Bose', 'Beats'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Tip', 'type' => 'select', 'options' => ['Kulak İçi', 'Kulak Üstü', 'Kulakiçi TWS'], 'sort_order' => 2],
                ['name' => 'Bağlantı', 'type' => 'select', 'options' => ['Bluetooth', 'Kablolu', 'Kablosuz 2.4GHz'], 'sort_order' => 3],
                ['name' => 'Özellikler', 'type' => 'multiselect', 'options' => ['ANC', 'Su Geçirmez', 'Mikrofon', 'Gürültü Önleme'], 'sort_order' => 4],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Gri', 'Mavi'], 'is_variant' => true, 'sort_order' => 5],
            ],
            'Klavye' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Logitech', 'Razer', 'Corsair', 'SteelSeries', 'HyperX'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Bağlantı', 'type' => 'select', 'options' => ['Kablolu', 'Bluetooth', 'RF 2.4GHz'], 'sort_order' => 2],
                ['name' => 'Switch Tipi', 'type' => 'select', 'options' => ['Mekanik', 'Membran', 'Optik'], 'sort_order' => 3],
                ['name' => 'RGB Aydınlatma', 'type' => 'boolean', 'sort_order' => 4],
                ['name' => 'Dil', 'type' => 'select', 'options' => ['Q Türkçe', 'F Türkçe', 'İngilizce'], 'sort_order' => 5],
            ],
            'Mouse' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Logitech', 'Razer', 'Corsair', 'SteelSeries'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Bağlantı', 'type' => 'select', 'options' => ['Kablolu', 'Bluetooth', 'RF 2.4GHz'], 'sort_order' => 2],
                ['name' => 'DPI', 'type' => 'select', 'options' => ['1600', '3200', '6400', '12000', '16000'], 'sort_order' => 3],
                ['name' => 'Tip', 'type' => 'select', 'options' => ['Oyuncu', 'Ofis', 'Ergonomik'], 'sort_order' => 4],
            ],
            'Powerbank' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Anker', 'Xiaomi', 'Samsung', 'Baseus'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Kapasite', 'type' => 'select', 'options' => ['5000 mAh', '10000 mAh', '20000 mAh', '30000 mAh'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Hızlı Şarj', 'type' => 'select', 'options' => ['Yok', 'Quick Charge', 'Power Delivery'], 'sort_order' => 3],
                ['name' => 'Port Sayısı', 'type' => 'select', 'options' => ['1', '2', '3', '4'], 'sort_order' => 4],
            ],

            // GİYİM - DETAYLI
            'Erkek Gömlek' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Mavi', 'Koton', 'Defacto', 'LC Waikiki'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Beden', 'type' => 'select', 'options' => ['S', 'M', 'L', 'XL', 'XXL'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Beyaz', 'Mavi', 'Siyah', 'Lacivert'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Yaka', 'type' => 'select', 'options' => ['Klasik', 'İtalyan', 'Düğmeli'], 'sort_order' => 4],
                ['name' => 'Kol', 'type' => 'select', 'options' => ['Uzun Kol', 'Kısa Kol'], 'sort_order' => 5],
            ],
            'Kadın Bluz' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Zara', 'H&M', 'Koton', 'Defacto'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Beden', 'type' => 'select', 'options' => ['34', '36', '38', '40', '42'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Beyaz', 'Siyah', 'Kırmızı', 'Pembe'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Kol', 'type' => 'select', 'options' => ['Kolsuz', 'Kısa Kol', 'Uzun Kol'], 'sort_order' => 4],
            ],
            'Erkek Ceket' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Nike', 'Adidas', 'The North Face', 'Columbia'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Beden', 'type' => 'select', 'options' => ['S', 'M', 'L', 'XL', 'XXL'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Lacivert', 'Haki', 'Gri'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Tip', 'type' => 'select', 'options' => ['Yağmurluk', 'Rüzgarlık', 'Mont', 'Kaban'], 'sort_order' => 4],
            ],
            'Kadın Ayakkabı' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['FLO', 'Polaris', 'Hotiç', 'Zara'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Numara', 'type' => 'select', 'options' => ['35', '36', '37', '38', '39', '40'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Kahverengi', 'Bej'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Topuk', 'type' => 'select', 'options' => ['Düz', 'Alçak', 'Orta', 'Yüksek'], 'sort_order' => 4],
            ],

            // EV & YAŞAM
            'Halı' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Karaca Home', 'English Home', 'Taç'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Boyut', 'type' => 'select', 'options' => ['80x150', '120x180', '160x230', '200x290'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Bej', 'Gri', 'Kahverengi', 'Beyaz'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Malzeme', 'type' => 'select', 'options' => ['Yün', 'Polyester', 'Viskon'], 'sort_order' => 4],
            ],
            'Yatak' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Yataş', 'Bellona', 'İstikbal', 'Enza'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Boyut', 'type' => 'select', 'options' => ['90x190', '120x200', '140x200', '160x200', '180x200'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Tip', 'type' => 'select', 'options' => ['Yaylı', 'Visco', 'Ortopedik', 'Hybrid'], 'sort_order' => 3],
                ['name' => 'Sertlik', 'type' => 'select', 'options' => ['Yumuşak', 'Orta', 'Sert'], 'sort_order' => 4],
            ],
            'Perde' => [
                ['name' => 'Tip', 'type' => 'select', 'options' => ['Fon Perde', 'Tül', 'Blackout', 'Zebra'], 'sort_order' => 1],
                ['name' => 'En', 'type' => 'select', 'options' => ['150 cm', '200 cm', '300 cm', '400 cm'], 'is_variant' => true, 'sort_order' => 2],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Beyaz', 'Bej', 'Gri', 'Lacivert'], 'is_variant' => true, 'sort_order' => 3],
            ],

            // SPOR & OUTDOOR - DETAYLI
            'Fitness Bandı' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Xiaomi', 'Huawei', 'Samsung', 'Fitbit'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Ekran', 'type' => 'select', 'options' => ['OLED', 'LCD', 'AMOLED'], 'sort_order' => 2],
                ['name' => 'Su Geçirmez', 'type' => 'boolean', 'sort_order' => 3],
                ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Mavi', 'Pembe'], 'is_variant' => true, 'sort_order' => 4],
            ],
            'Bisiklet' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Bianchi', 'Salcano', 'Carraro', 'Kron'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Tip', 'type' => 'select', 'options' => ['Şehir', 'Dağ', 'Yol', 'Elektrikli'], 'sort_order' => 2],
                ['name' => 'Jant Boyutu', 'type' => 'select', 'options' => ['26 inç', '27.5 inç', '28 inç', '29 inç'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Vites Sayısı', 'type' => 'select', 'options' => ['Vitessiz', '7 Vites', '21 Vites', '24 Vites'], 'sort_order' => 4],
            ],

            // KOZMETİK & KİŞİSEL BAKIM - DETAYLI
            'Parfüm' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['Dior', 'Chanel', 'Armani', 'Calvin Klein'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Cinsiyet', 'type' => 'select', 'options' => ['Kadın', 'Erkek', 'Unisex'], 'sort_order' => 2],
                ['name' => 'Hacim', 'type' => 'select', 'options' => ['30 ml', '50 ml', '75 ml', '100 ml'], 'is_variant' => true, 'sort_order' => 3],
                ['name' => 'Notalar', 'type' => 'select', 'options' => ['Çiçeksi', 'Odunsu', 'Taze', 'Doğu'], 'sort_order' => 4],
            ],
            'Makyaj Ürünü' => [
                ['name' => 'Marka', 'type' => 'select', 'options' => ['MAC', 'Maybelline', 'L\'Oreal', 'NYX'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Tip', 'type' => 'select', 'options' => ['Fondöten', 'Ruj', 'Maskara', 'Allık'], 'sort_order' => 2],
                ['name' => 'Ton', 'type' => 'select', 'options' => ['Açık', 'Orta', 'Koyu'], 'sort_order' => 3],
            ],

            // KİTAP & HOBİ
            'Roman' => [
                ['name' => 'Yazar', 'type' => 'text', 'sort_order' => 1],
                ['name' => 'Yayınevi', 'type' => 'select', 'options' => ['İş Bankası', 'Can', 'Doğan Kitap', 'Yapı Kredi'], 'sort_order' => 2],
                ['name' => 'Sayfa', 'type' => 'number', 'sort_order' => 3],
                ['name' => 'Dil', 'type' => 'select', 'options' => ['Türkçe', 'İngilizce'], 'sort_order' => 4],
            ],
            'Oyun Konsolu Oyunu' => [
                ['name' => 'Platform', 'type' => 'select', 'options' => ['PlayStation 5', 'PlayStation 4', 'Xbox Series X', 'Xbox One', 'Nintendo Switch'], 'is_filterable' => true, 'sort_order' => 1],
                ['name' => 'Tür', 'type' => 'select', 'options' => ['Aksiyon', 'RPG', 'Spor', 'Yarış', 'FPS'], 'sort_order' => 2],
                ['name' => 'Yaş Sınırı', 'type' => 'select', 'options' => ['3+', '7+', '12+', '16+', '18+'], 'sort_order' => 3],
            ],
        ];

        // Eğer spesifik özellik varsa onu döndür
        if (isset($attributes[$subSubCategoryName])) {
            return $attributes[$subSubCategoryName];
        }

        // Slug veya isimden akıllıca tahmin et
        $lower = strtolower($subSubCategorySlug);
        
        // Elektronik ürünler
        if (str_contains($lower, 'telefon') || str_contains($lower, 'smartphone')) {
            return $attributes['Cep Telefonu'];
        }
        if (str_contains($lower, 'tablet')) {
            return $attributes['Tablet'];
        }
        if (str_contains($lower, 'laptop') || str_contains($lower, 'notebook') || str_contains($lower, 'dizustu')) {
            return $attributes['Dizüstü Bilgisayar'];
        }
        if (str_contains($lower, 'monitor')) {
            return $attributes['Monitör'];
        }
        if (str_contains($lower, 'kulaklik') || str_contains($lower, 'headphone')) {
            return $attributes['Kulaklık'];
        }
        if (str_contains($lower, 'klavye') || str_contains($lower, 'keyboard')) {
            return $attributes['Klavye'];
        }
        if (str_contains($lower, 'mouse') || str_contains($lower, 'fare')) {
            return $attributes['Mouse'];
        }
        if (str_contains($lower, 'tv') || str_contains($lower, 'televizyon')) {
            return $attributes['LED TV'];
        }
        
        // Giyim
        if (str_contains($lower, 'tisort') || str_contains($lower, 't-shirt')) {
            return $attributes['Erkek Tişört'];
        }
        if (str_contains($lower, 'pantolon') || str_contains($lower, 'jean')) {
            return $attributes['Erkek Pantolon'];
        }
        if (str_contains($lower, 'gomlek') || str_contains($lower, 'shirt')) {
            return $attributes['Erkek Gömlek'];
        }
        if (str_contains($lower, 'elbise') || str_contains($lower, 'dress')) {
            return $attributes['Kadın Elbise'];
        }
        if (str_contains($lower, 'ayakkabi') || str_contains($lower, 'shoe')) {
            return $attributes['Erkek Spor Ayakkabı'];
        }
        
        // Beyaz eşya
        if (str_contains($lower, 'camasir') || str_contains($lower, 'washing')) {
            return $attributes['Çamaşır Makinesi'];
        }
        if (str_contains($lower, 'buzdolabi') || str_contains($lower, 'fridge')) {
            return $attributes['Buzdolabı'];
        }
        if (str_contains($lower, 'klima') || str_contains($lower, 'air-condition')) {
            return $attributes['Split Klima'];
        }
        
        // Genel kategoriler için temel özellikler
        return [
            ['name' => 'Marka', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 1],
            ['name' => 'Model', 'type' => 'text', 'is_filterable' => true, 'sort_order' => 2],
            ['name' => 'Renk', 'type' => 'color', 'options' => ['Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı'], 'is_variant' => true, 'sort_order' => 3],
            ['name' => 'Boyut', 'type' => 'text', 'unit' => 'cm', 'sort_order' => 4],
            ['name' => 'Malzeme', 'type' => 'text', 'sort_order' => 5],
        ];
    }
}
