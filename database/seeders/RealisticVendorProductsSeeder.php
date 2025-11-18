<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vendor;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;

class RealisticVendorProductsSeeder extends Seeder
{
    private $realisticProducts = [
        // Elektronik Ürünleri
        [
            'name' => 'Samsung Galaxy S24 Ultra 256GB',
            'description' => 'En son teknoloji ile donatılmış Samsung Galaxy S24 Ultra, 200MP kamera, Snapdragon 8 Gen 3 işlemci ve 5000mAh batarya ile günlük kullanımınızda size eşlik ediyor. 6.8 inç Dynamic AMOLED ekran, HDR10+ desteği.',
            'price' => 45999.00,
            'compare_price' => 52999.00,
            'category_name' => 'Cep Telefonu',
            'image' => 'https://images.unsplash.com/photo-1610945415295-d9bbf067e59c?w=800&h=800&fit=crop',
            'sku_prefix' => 'SMSG-S24U',
        ],
        [
            'name' => 'Apple iPhone 15 Pro Max 512GB',
            'description' => 'iPhone 15 Pro Max ile profesyonel deneyim. A17 Pro chip, titanyum çerçeve, ProMotion teknolojisi ve gelişmiş kamera sistemi. Space Black renk seçeneği.',
            'price' => 68999.00,
            'compare_price' => 74999.00,
            'category_name' => 'Cep Telefonu',
            'image' => 'https://images.unsplash.com/photo-1695048133142-1a20484d2569?w=800&h=800&fit=crop',
            'sku_prefix' => 'APPL-IP15PM',
        ],
        [
            'name' => 'Sony WH-1000XM5 Kablosuz Kulaklık',
            'description' => 'Endüstri lideri gürültü engelleme teknolojisi. 30 saat batarya ömrü, premium ses kalitesi, çoklu cihaz bağlantısı. Siyah renk, taşıma çantası dahil.',
            'price' => 12999.00,
            'compare_price' => 14999.00,
            'category_name' => 'Kulaklık',
            'image' => 'https://images.unsplash.com/photo-1546435770-a3e426bf472b?w=800&h=800&fit=crop',
            'sku_prefix' => 'SONY-WH1000',
        ],
        [
            'name' => 'Apple MacBook Air M3 13" 256GB',
            'description' => 'M3 çip ile güçlendirilmiş MacBook Air. 13.6 inç Liquid Retina ekran, 18 saate kadar batarya ömrü, sessiz tasarım. Gece Yarısı renk seçeneği.',
            'price' => 42999.00,
            'compare_price' => 47999.00,
            'category_name' => 'Laptop',
            'image' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=800&h=800&fit=crop',
            'sku_prefix' => 'APPL-MBA-M3',
        ],
        [
            'name' => 'Samsung 65" QLED 4K Smart TV',
            'description' => 'Quantum Dot teknolojisi ile canlı renkler. 4K çözünürlük, HDR10+ desteği, Tizen işletim sistemi, ses asistanı entegrasyonu. 120Hz yenileme hızı.',
            'price' => 32999.00,
            'compare_price' => 38999.00,
            'category_name' => 'Televizyon',
            'image' => 'https://images.unsplash.com/photo-1593359677879-a4bb92f829d1?w=800&h=800&fit=crop',
            'sku_prefix' => 'SMSG-TV65Q',
        ],
        
        // Giyim Ürünleri
        [
            'name' => 'Nike Air Max 270 Erkek Spor Ayakkabı',
            'description' => 'Maksimum konfor ve stil. Air Max 270 yastıklama teknolojisi, hafif mesh kumaş, günlük kulanım için ideal. Siyah/Beyaz renk kombinasyonu.',
            'price' => 3499.00,
            'compare_price' => 4299.00,
            'category_name' => 'Ayakkabı',
            'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=800&h=800&fit=crop',
            'sku_prefix' => 'NIKE-AM270',
        ],
        [
            'name' => 'Adidas Originals Trefoil Hoodie',
            'description' => 'Klasik Adidas stili. %100 pamuk, rahat kesim, kanguru cep, içi şardonlu. Siyah renk, vintage Trefoil logosu.',
            'price' => 1899.00,
            'compare_price' => 2499.00,
            'category_name' => 'Sweatshirt',
            'image' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=800&h=800&fit=crop',
            'sku_prefix' => 'ADID-HOOD',
        ],
        [
            'name' => 'Levi\'s 501 Original Fit Jean Pantolon',
            'description' => 'İkonik 501 kesimi. Original fit, button fly, shrink-to-fit denim. Koyu mavi yıkama, zamansız tasarım.',
            'price' => 2299.00,
            'compare_price' => 2899.00,
            'category_name' => 'Pantolon',
            'image' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=800&h=800&fit=crop',
            'sku_prefix' => 'LEVI-501',
        ],
        
        // Ev & Yaşam
        [
            'name' => 'Tefal Actifry Genius XL Fritöz',
            'description' => '1.7 kg kapasiteli havasız fritöz. %99 daha az yağ kullanımı, 9 otomatik program, dijital ekran, zamanlayıcı fonksiyonu.',
            'price' => 4999.00,
            'compare_price' => 6499.00,
            'category_name' => 'Küçük Ev Aletleri',
            'image' => 'https://images.unsplash.com/photo-1585515320310-259814833e62?w=800&h=800&fit=crop',
            'sku_prefix' => 'TEFL-ACTFRY',
        ],
        [
            'name' => 'Dyson V15 Detect Kablosuz Süpürge',
            'description' => 'Lazer teknolojisi ile görünmez tozları bile tespit eder. 60 dakika çalışma süresi, LCD ekran, 5 kademeli filtrasyon sistemi.',
            'price' => 24999.00,
            'compare_price' => 29999.00,
            'category_name' => 'Elektrikli Süpürge',
            'image' => 'https://images.unsplash.com/photo-1558317374-067fb5f30001?w=800&h=800&fit=crop',
            'sku_prefix' => 'DYSN-V15',
        ],
    ];

    public function run()
    {
        $this->command->info('Gerçekçi ürünler ekleniyor...');
        
        $vendors = Vendor::with('user')->get();
        
        if ($vendors->isEmpty()) {
            $this->command->error('Hiç satıcı bulunamadı!');
            return;
        }

        $this->command->info("Toplam {$vendors->count()} satıcıya ürün eklenecek.");

        foreach ($vendors as $vendor) {
            $this->command->info("Satıcı: {$vendor->user->name} için ürünler ekleniyor...");
            
            // Her satıcı için 10 ürün ekle
            for ($i = 0; $i < 10; $i++) {
                $productData = $this->realisticProducts[$i % count($this->realisticProducts)];
                
                // Kategori bul veya oluştur
                $category = Category::where('name', 'like', '%' . $productData['category_name'] . '%')
                    ->orWhere('name', 'LIKE', '%Elektronik%')
                    ->orWhere('name', 'LIKE', '%Telefon%')
                    ->orWhere('name', 'LIKE', '%Bilgisayar%')
                    ->first();
                
                if (!$category) {
                    $category = Category::first(); // Fallback olarak ilk kategoriyi al
                }

                // Ürün oluştur
                $product = Product::create([
                    'vendor_id' => $vendor->id,
                    'category_id' => $category->id,
                    'name' => $productData['name'] . ' - ' . $vendor->company_name,
                    'slug' => Str::slug($productData['name'] . ' ' . $vendor->company_name . ' ' . uniqid()),
                    'description' => $productData['description'],
                    'short_description' => Str::limit($productData['description'], 150),
                    'sku' => $productData['sku_prefix'] . '-' . strtoupper(Str::random(6)),
                    'barcode' => '869' . rand(1000000000, 9999999999),
                    'price' => $productData['price'],
                    'compare_price' => $productData['compare_price'],
                    'cost_price' => round($productData['price'] * 0.7, 2),
                    'vat_rate' => 20,
                    'currency' => 'TRY',
                    'stock_quantity' => rand(10, 100),
                    'min_stock_level' => 5,
                    'stock_status' => 'in_stock',
                    'track_quantity' => true,
                    'allow_backorder' => false,
                    'weight' => rand(100, 5000) / 100,
                    'length' => rand(10, 60),
                    'width' => rand(10, 50),
                    'height' => rand(5, 40),
                    'main_image' => $productData['image'],
                    'gallery' => [$productData['image']],
                    'is_active' => true,
                    'is_featured' => rand(0, 1) == 1,
                    'is_digital' => false,
                    'requires_shipping' => true,
                    'meta_title' => $productData['name'],
                    'meta_description' => Str::limit($productData['description'], 160),
                    'rating' => rand(40, 50) / 10, // 4.0 - 5.0 arası
                    'review_count' => rand(10, 500),
                    'view_count' => rand(100, 5000),
                    'sale_count' => rand(5, 200),
                    'admin_approved' => true,
                    'admin_approved_at' => now(),
                    'published_at' => now(),
                ]);

                $this->command->info("  ✓ {$product->name}");
            }
        }

        $this->command->info('✅ Tüm gerçekçi ürünler başarıyla eklendi!');
    }
}

