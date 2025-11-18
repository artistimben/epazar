<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vendor;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class AddTwoProductsPerVendorSeeder extends Seeder
{
    private $realisticProducts = [
        // Elektronik
        [
            'name' => 'Samsung Galaxy S24 Ultra 256GB',
            'description' => 'En son teknoloji ile donatılmış Samsung Galaxy S24 Ultra, 200MP kamera, Snapdragon 8 Gen 3 işlemci ve 5000mAh batarya ile günlük kullanımınızda size eşlik ediyor. 6.8 inç Dynamic AMOLED ekran, HDR10+ desteği.',
            'short_description' => '200MP kamera, Snapdragon 8 Gen 3 işlemci, 5000mAh batarya',
            'price' => 45999.00,
            'compare_price' => 52999.00,
            'category_keywords' => ['Telefon', 'Cep Telefonu', 'Elektronik'],
            'sku_prefix' => 'SMSG-S24U',
            'weight' => 0.233,
            'stock' => 45,
        ],
        [
            'name' => 'Apple iPhone 15 Pro Max 512GB',
            'description' => 'iPhone 15 Pro Max ile profesyonel deneyim. A17 Pro chip, titanyum çerçeve, ProMotion teknolojisi ve gelişmiş kamera sistemi. Space Black renk seçeneği.',
            'short_description' => 'A17 Pro chip, titanyum çerçeve, ProMotion teknolojisi',
            'price' => 68999.00,
            'compare_price' => 74999.00,
            'category_keywords' => ['Telefon', 'Cep Telefonu', 'Elektronik'],
            'sku_prefix' => 'APPL-IP15PM',
            'weight' => 0.221,
            'stock' => 32,
        ],
        [
            'name' => 'Sony WH-1000XM5 Kablosuz Kulaklık',
            'description' => 'Endüstri lideri gürültü engelleme teknolojisi. 30 saat batarya ömrü, premium ses kalitesi, çoklu cihaz bağlantısı. Siyah renk, taşıma çantası dahil.',
            'short_description' => 'Gürültü engelleme, 30 saat batarya, premium ses kalitesi',
            'price' => 12999.00,
            'compare_price' => 14999.00,
            'category_keywords' => ['Kulaklık', 'Ses', 'Elektronik'],
            'sku_prefix' => 'SONY-WH1000',
            'weight' => 0.25,
            'stock' => 78,
        ],
        [
            'name' => 'Apple MacBook Air M3 13" 256GB',
            'description' => 'M3 çip ile güçlendirilmiş MacBook Air. 13.6 inç Liquid Retina ekran, 18 saate kadar batarya ömrü, sessiz tasarım. Gece Yarısı renk seçeneği.',
            'short_description' => 'M3 çip, 13.6 inç ekran, 18 saat batarya',
            'price' => 42999.00,
            'compare_price' => 47999.00,
            'category_keywords' => ['Laptop', 'Bilgisayar', 'Notebook'],
            'sku_prefix' => 'APPL-MBA-M3',
            'weight' => 1.24,
            'stock' => 25,
        ],
        [
            'name' => 'Samsung 65" QLED 4K Smart TV',
            'description' => 'Quantum Dot teknolojisi ile canlı renkler. 4K çözünürlük, HDR10+ desteği, Tizen işletim sistemi, ses asistanı entegrasyonu. 120Hz yenileme hızı.',
            'short_description' => '65 inç QLED, 4K çözünürlük, HDR10+ desteği',
            'price' => 32999.00,
            'compare_price' => 38999.00,
            'category_keywords' => ['Televizyon', 'TV', 'Elektronik'],
            'sku_prefix' => 'SMSG-TV65Q',
            'weight' => 28.5,
            'stock' => 12,
        ],
        
        // Giyim
        [
            'name' => 'Nike Air Max 270 Erkek Spor Ayakkabı',
            'description' => 'Maksimum konfor ve stil. Air Max 270 yastıklama teknolojisi, hafif mesh kumaş, günlük kullanım için ideal. Siyah/Beyaz renk kombinasyonu.',
            'short_description' => 'Air Max 270 yastıklama, hafif mesh kumaş',
            'price' => 3499.00,
            'compare_price' => 4299.00,
            'category_keywords' => ['Ayakkabı', 'Spor', 'Giyim'],
            'sku_prefix' => 'NIKE-AM270',
            'weight' => 0.35,
            'stock' => 120,
        ],
        [
            'name' => 'Adidas Originals Trefoil Hoodie',
            'description' => 'Klasik Adidas stili. %100 pamuk, rahat kesim, kanguru cep, içi şardonlu. Siyah renk, vintage Trefoil logosu.',
            'short_description' => '%100 pamuk, rahat kesim, vintage logo',
            'price' => 1899.00,
            'compare_price' => 2499.00,
            'category_keywords' => ['Sweatshirt', 'Hoodie', 'Giyim'],
            'sku_prefix' => 'ADID-HOOD',
            'weight' => 0.45,
            'stock' => 85,
        ],
        [
            'name' => 'Levi\'s 501 Original Fit Jean Pantolon',
            'description' => 'İkonik 501 kesimi. Original fit, button fly, shrink-to-fit denim. Koyu mavi yıkama, zamansız tasarım.',
            'short_description' => 'İkonik 501 kesimi, original fit, button fly',
            'price' => 2299.00,
            'compare_price' => 2899.00,
            'category_keywords' => ['Pantolon', 'Jean', 'Giyim'],
            'sku_prefix' => 'LEVI-501',
            'weight' => 0.6,
            'stock' => 95,
        ],
        
        // Ev & Yaşam
        [
            'name' => 'Tefal Actifry Genius XL Fritöz',
            'description' => '1.7 kg kapasiteli havasız fritöz. %99 daha az yağ kullanımı, 9 otomatik program, dijital ekran, zamanlayıcı fonksiyonu.',
            'short_description' => '1.7 kg kapasite, %99 daha az yağ, 9 program',
            'price' => 4999.00,
            'compare_price' => 6499.00,
            'category_keywords' => ['Fritöz', 'Mutfak', 'Ev Aletleri'],
            'sku_prefix' => 'TEFL-ACTFRY',
            'weight' => 4.2,
            'stock' => 35,
        ],
        [
            'name' => 'Dyson V15 Detect Kablosuz Süpürge',
            'description' => 'Lazer teknolojisi ile görünmez tozları bile tespit eder. 60 dakika çalışma süresi, LCD ekran, 5 kademeli filtrasyon sistemi.',
            'short_description' => 'Lazer teknolojisi, 60 dakika çalışma, LCD ekran',
            'price' => 24999.00,
            'compare_price' => 29999.00,
            'category_keywords' => ['Süpürge', 'Temizlik', 'Ev Aletleri'],
            'sku_prefix' => 'DYSN-V15',
            'weight' => 3.2,
            'stock' => 18,
        ],
        [
            'name' => 'Philips Airfryer XXL Hava Fritöz',
            'description' => 'XXL kapasiteli hava fritöz. 1.4 kg kapasite, Rapid Air teknolojisi, dijital dokunmatik ekran, 7 önceden ayarlanmış program.',
            'short_description' => 'XXL kapasite, Rapid Air teknolojisi, 7 program',
            'price' => 3999.00,
            'compare_price' => 5499.00,
            'category_keywords' => ['Fritöz', 'Mutfak', 'Ev Aletleri'],
            'sku_prefix' => 'PHIL-AFXXL',
            'weight' => 8.2,
            'stock' => 42,
        ],
        [
            'name' => 'Xiaomi Mi Robot Vacuum Mop Pro',
            'description' => 'Akıllı robot süpürge ve paspas. LIDAR navigasyon, 5200mAh batarya, 2500Pa emiş gücü, mobil uygulama kontrolü.',
            'short_description' => 'LIDAR navigasyon, 5200mAh batarya, 2500Pa emiş',
            'price' => 8999.00,
            'compare_price' => 11999.00,
            'category_keywords' => ['Süpürge', 'Robot', 'Temizlik'],
            'sku_prefix' => 'XIAO-ROBOT',
            'weight' => 3.8,
            'stock' => 28,
        ],
    ];

    public function run()
    {
        $this->command->info('Tüm satıcılara 2\'şer gerçekçi ürün ekleniyor...');
        
        $vendors = Vendor::all();
        
        if ($vendors->isEmpty()) {
            $this->command->error('Hiç satıcı bulunamadı!');
            return;
        }

        $this->command->info("Toplam {$vendors->count()} satıcıya ürün eklenecek.");

        $productIndex = 0;
        foreach ($vendors as $vendor) {
            $this->command->info("Satıcı: {$vendor->business_name} (ID: {$vendor->id}) için ürünler ekleniyor...");
            
            // Her satıcı için 2 farklı ürün ekle
            for ($i = 0; $i < 2; $i++) {
                $productData = $this->realisticProducts[$productIndex % count($this->realisticProducts)];
                $productIndex++;
                
                // Kategori bul
                $category = $this->findCategory($productData['category_keywords']);
                
                if (!$category) {
                    $this->command->warn("  ⚠ Kategori bulunamadı, ilk kategori kullanılıyor.");
                    $category = Category::where('is_active', true)->first();
                }
                
                if (!$category) {
                    $this->command->error("  ✗ Hiç kategori bulunamadı, ürün atlandı.");
                    continue;
                }

                // Benzersiz SKU oluştur
                $sku = $productData['sku_prefix'] . '-' . strtoupper(Str::random(6)) . '-' . substr($vendor->id, 0, 8);
                
                // Slug oluştur
                $baseSlug = Str::slug($productData['name']);
                $slug = $baseSlug . '-' . strtolower(Str::random(6)) . '-' . substr($vendor->id, 0, 8);
                
                // Ürün oluştur
                try {
                    $product = Product::create([
                        'vendor_id' => $vendor->id,
                        'category_id' => $category->id,
                        'name' => $productData['name'],
                        'slug' => $slug,
                        'description' => $productData['description'],
                        'short_description' => $productData['short_description'],
                        'sku' => $sku,
                        'barcode' => '869' . str_pad(rand(0, 9999999999), 10, '0', STR_PAD_LEFT),
                        'price' => $productData['price'],
                        'compare_price' => $productData['compare_price'],
                        'cost_price' => round($productData['price'] * 0.7, 2),
                        'vat_rate' => 20,
                        'currency' => 'TRY',
                        'stock_quantity' => $productData['stock'],
                        'min_stock_level' => 5,
                        'stock_status' => 'in_stock',
                        'track_quantity' => true,
                        'allow_backorder' => false,
                        'weight' => $productData['weight'],
                        'length' => rand(20, 60),
                        'width' => rand(15, 50),
                        'height' => rand(10, 40),
                        'main_image' => null,
                        'gallery' => null,
                        'is_active' => true,
                        'is_featured' => rand(0, 1) == 1,
                        'is_digital' => false,
                        'requires_shipping' => true,
                        'meta_title' => $productData['name'],
                        'meta_description' => Str::limit($productData['description'], 160),
                        'rating' => round(rand(40, 50) / 10, 1), // 4.0 - 5.0 arası
                        'review_count' => rand(10, 500),
                        'view_count' => rand(100, 5000),
                        'sale_count' => rand(5, 200),
                        'admin_approved' => true,
                        'admin_approved_at' => now(),
                        'published_at' => now(),
                    ]);

                    $this->command->info("  ✓ {$product->name} (SKU: {$product->sku})");
                } catch (\Exception $e) {
                    $this->command->error("  ✗ Ürün eklenirken hata: " . $e->getMessage());
                }
            }
        }

        $this->command->info('✅ Tüm satıcılara ürünler başarıyla eklendi!');
    }

    /**
     * Kategoriyi anahtar kelimelere göre bul
     */
    private function findCategory(array $keywords)
    {
        $categories = Category::where('is_active', true)->get();
        
        foreach ($keywords as $keyword) {
            $category = $categories->first(function ($cat) use ($keyword) {
                return stripos($cat->name, $keyword) !== false;
            });
            
            if ($category) {
                return $category;
            }
        }
        
        // Eşleşme bulunamazsa rastgele aktif kategori döndür
        return Category::where('is_active', true)->inRandomOrder()->first();
    }
}

