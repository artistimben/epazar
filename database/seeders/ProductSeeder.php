<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Vendor;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // TechStore Pro - Elektronik Ürünleri
        $techStore = Vendor::where('business_name', 'TechStore Pro')->first();
        $electronics = Category::where('slug', 'elektronik')->first();
        
        $techProducts = [
            [
                'name' => 'iPhone 15 Pro Max 256GB',
                'slug' => 'iphone-15-pro-max-256gb',
                'short_description' => 'Apple iPhone 15 Pro Max 256GB Titanium, en yeni A17 Pro çip ile güçlendirilmiş.',
                'long_description' => 'Apple iPhone 15 Pro Max 256GB Titanium modeli, A17 Pro çip ile donatılmış, 48MP ana kamera, 5x optik zoom, ProRAW ve ProRes video kayıt özellikleri sunar. 6.7 inç Super Retina XDR ekran, Ceramic Shield koruması ve IP68 su geçirmezlik standardı.',
                'price' => 89999,
                'compare_price' => 99999,
                'sku' => 'IPH15PM-256-TI',
                'stock_quantity' => 25,
                'rating' => 4.9,
                'views_count' => 1250,
                'sales_count' => 89,
                'is_featured' => true,
                'main_image' => 'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?w=600&h=600&fit=crop',
                'vendor_id' => $techStore->id,
                'category_id' => $electronics->id,
                'specifications' => json_encode([
                    'Marka' => 'Apple',
                    'Model' => 'iPhone 15 Pro Max',
                    'Depolama' => '256GB',
                    'Renk' => 'Titanium',
                    'Ekran' => '6.7 inç Super Retina XDR',
                    'Kamera' => '48MP Ana + 12MP Ultra Geniş + 12MP Telefoto',
                    'İşlemci' => 'A17 Pro',
                    'Batarya' => '4422 mAh',
                    'Su Geçirmezlik' => 'IP68'
                ])
            ],
            [
                'name' => 'Samsung Galaxy S24 Ultra 512GB',
                'slug' => 'samsung-galaxy-s24-ultra-512gb',
                'short_description' => 'Samsung Galaxy S24 Ultra 512GB, S Pen ile birlikte gelen premium Android telefon.',
                'long_description' => 'Samsung Galaxy S24 Ultra 512GB, 200MP ana kamera, 10x optik zoom, S Pen desteği, 6.8 inç Dynamic AMOLED 2X ekran, Snapdragon 8 Gen 3 işlemci ve 5000mAh batarya ile gelir.',
                'price' => 79999,
                'compare_price' => 89999,
                'sku' => 'SGS24U-512-BK',
                'stock_quantity' => 18,
                'rating' => 4.8,
                'views_count' => 980,
                'sales_count' => 67,
                'is_featured' => true,
                'main_image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=600&h=600&fit=crop',
                'vendor_id' => $techStore->id,
                'category_id' => $electronics->id,
                'specifications' => json_encode([
                    'Marka' => 'Samsung',
                    'Model' => 'Galaxy S24 Ultra',
                    'Depolama' => '512GB',
                    'Renk' => 'Siyah',
                    'Ekran' => '6.8 inç Dynamic AMOLED 2X',
                    'Kamera' => '200MP Ana + 12MP Ultra Geniş + 10MP Telefoto + 10MP Periskop',
                    'İşlemci' => 'Snapdragon 8 Gen 3',
                    'Batarya' => '5000 mAh',
                    'S Pen' => 'Dahil'
                ])
            ],
            [
                'name' => 'MacBook Pro 14" M3 Pro',
                'slug' => 'macbook-pro-14-m3-pro',
                'short_description' => 'Apple MacBook Pro 14" M3 Pro çip, 18GB RAM, 512GB SSD.',
                'long_description' => 'Apple MacBook Pro 14" M3 Pro çip ile donatılmış, 18GB birleşik bellek, 512GB SSD depolama, Liquid Retina XDR ekran, 22 saat batarya ömrü ve profesyonel performans.',
                'price' => 129999,
                'compare_price' => 139999,
                'sku' => 'MBP14-M3P-512',
                'stock_quantity' => 12,
                'rating' => 4.9,
                'views_count' => 756,
                'sales_count' => 34,
                'is_featured' => true,
                'main_image' => 'https://images.unsplash.com/photo-1541807084-5c52b6b3adef?w=600&h=600&fit=crop',
                'vendor_id' => $techStore->id,
                'category_id' => $electronics->id,
                'specifications' => json_encode([
                    'Marka' => 'Apple',
                    'Model' => 'MacBook Pro 14"',
                    'İşlemci' => 'M3 Pro',
                    'RAM' => '18GB',
                    'Depolama' => '512GB SSD',
                    'Ekran' => '14.2 inç Liquid Retina XDR',
                    'Grafik' => 'M3 Pro GPU',
                    'Batarya' => '22 saat',
                    'Ağırlık' => '1.6 kg'
                ])
            ],
            [
                'name' => 'Dell XPS 13 Plus',
                'slug' => 'dell-xps-13-plus',
                'short_description' => 'Dell XPS 13 Plus, Intel i7-1360P, 16GB RAM, 512GB SSD.',
                'long_description' => 'Dell XPS 13 Plus, Intel Core i7-1360P işlemci, 16GB LPDDR5 RAM, 512GB PCIe SSD, 13.4 inç 3.5K OLED ekran, Windows 11 Pro ile gelir.',
                'price' => 45999,
                'compare_price' => 49999,
                'sku' => 'DXPS13P-I7-512',
                'stock_quantity' => 20,
                'rating' => 4.7,
                'views_count' => 634,
                'sales_count' => 45,
                'is_featured' => false,
                'main_image' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=600&h=600&fit=crop',
                'vendor_id' => $techStore->id,
                'category_id' => $electronics->id,
                'specifications' => json_encode([
                    'Marka' => 'Dell',
                    'Model' => 'XPS 13 Plus',
                    'İşlemci' => 'Intel Core i7-1360P',
                    'RAM' => '16GB LPDDR5',
                    'Depolama' => '512GB PCIe SSD',
                    'Ekran' => '13.4 inç 3.5K OLED',
                    'İşletim Sistemi' => 'Windows 11 Pro',
                    'Ağırlık' => '1.26 kg',
                    'Batarya' => '55Wh'
                ])
            ],
            [
                'name' => 'Sony WH-1000XM5 Kulaklık',
                'slug' => 'sony-wh-1000xm5-kulaklik',
                'short_description' => 'Sony WH-1000XM5, aktif gürültü engelleme özellikli premium kulaklık.',
                'long_description' => 'Sony WH-1000XM5, 30 saat batarya ömrü, aktif gürültü engelleme, LDAC codec desteği, 30mm sürücü birimleri ve konforlu tasarım.',
                'price' => 12999,
                'compare_price' => 14999,
                'sku' => 'SWH1000XM5-BK',
                'stock_quantity' => 35,
                'rating' => 4.8,
                'views_count' => 892,
                'sales_count' => 123,
                'is_featured' => true,
                'main_image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600&h=600&fit=crop',
                'vendor_id' => $techStore->id,
                'category_id' => $electronics->id,
                'specifications' => json_encode([
                    'Marka' => 'Sony',
                    'Model' => 'WH-1000XM5',
                    'Tip' => 'Over-ear',
                    'Gürültü Engelleme' => 'Aktif',
                    'Batarya' => '30 saat',
                    'Şarj' => 'USB-C',
                    'Bluetooth' => '5.2',
                    'Codec' => 'LDAC, AAC, SBC',
                    'Ağırlık' => '250g'
                ])
            ],
            [
                'name' => 'Samsung 55" QLED 4K TV',
                'slug' => 'samsung-55-qled-4k-tv',
                'short_description' => 'Samsung 55" QLED 4K Smart TV, HDR10+ desteği ile.',
                'long_description' => 'Samsung 55" QLED 4K Smart TV, Quantum Dot teknolojisi, HDR10+ desteği, Tizen işletim sistemi, 4 HDMI portu ve akıllı TV özellikleri.',
                'price' => 35999,
                'compare_price' => 39999,
                'sku' => 'STV55Q-4K-SM',
                'stock_quantity' => 15,
                'rating' => 4.6,
                'views_count' => 567,
                'sales_count' => 78,
                'is_featured' => false,
                'main_image' => 'https://images.unsplash.com/photo-1593359677879-a4bb92f829d1?w=600&h=600&fit=crop',
                'vendor_id' => $techStore->id,
                'category_id' => $electronics->id,
                'specifications' => json_encode([
                    'Marka' => 'Samsung',
                    'Model' => '55" QLED 4K',
                    'Ekran Boyutu' => '55 inç',
                    'Çözünürlük' => '4K UHD (3840x2160)',
                    'Teknoloji' => 'QLED',
                    'HDR' => 'HDR10+',
                    'İşletim Sistemi' => 'Tizen',
                    'HDMI' => '4 Port',
                    'USB' => '2 Port'
                ])
            ],
            [
                'name' => 'Canon EOS R6 Mark II',
                'slug' => 'canon-eos-r6-mark-ii',
                'short_description' => 'Canon EOS R6 Mark II, 24.2MP full-frame mirrorless kamera.',
                'long_description' => 'Canon EOS R6 Mark II, 24.2MP full-frame CMOS sensör, 4K 60p video kayıt, 12 fps sürekli çekim, 5 eksenli görüntü sabitleme ve RF mount.',
                'price' => 89999,
                'compare_price' => 99999,
                'sku' => 'CER6M2-BODY',
                'stock_quantity' => 8,
                'rating' => 4.9,
                'views_count' => 445,
                'sales_count' => 23,
                'is_featured' => true,
                'main_image' => 'https://images.unsplash.com/photo-1502920917128-1aa500764cbd?w=600&h=600&fit=crop',
                'vendor_id' => $techStore->id,
                'category_id' => $electronics->id,
                'specifications' => json_encode([
                    'Marka' => 'Canon',
                    'Model' => 'EOS R6 Mark II',
                    'Sensör' => '24.2MP Full-Frame CMOS',
                    'Video' => '4K 60p',
                    'Çekim Hızı' => '12 fps',
                    'ISO' => '100-102400',
                    'Görüntü Sabitleme' => '5 Eksenli',
                    'Mount' => 'RF',
                    'Ekran' => '3.0 inç Dokunmatik'
                ])
            ],
            [
                'name' => 'PlayStation 5 Console',
                'slug' => 'playstation-5-console',
                'short_description' => 'Sony PlayStation 5, 825GB SSD ile gelen yeni nesil oyun konsolu.',
                'long_description' => 'Sony PlayStation 5, 825GB SSD depolama, 4K UHD Blu-ray sürücü, DualSense kablosuz kontrolcü, 3D ses teknolojisi ve hızlı yükleme süreleri.',
                'price' => 19999,
                'compare_price' => 22999,
                'sku' => 'PS5-CONSOLE-825',
                'stock_quantity' => 30,
                'rating' => 4.8,
                'views_count' => 1567,
                'sales_count' => 234,
                'is_featured' => true,
                'main_image' => 'https://images.unsplash.com/photo-1606813907291-d86efa9b94db?w=600&h=600&fit=crop',
                'vendor_id' => $techStore->id,
                'category_id' => $electronics->id,
                'specifications' => json_encode([
                    'Marka' => 'Sony',
                    'Model' => 'PlayStation 5',
                    'Depolama' => '825GB SSD',
                    'Çözünürlük' => '4K',
                    'Sürücü' => '4K UHD Blu-ray',
                    'Kontrolcü' => 'DualSense',
                    'Ses' => '3D Ses Teknolojisi',
                    'Ağ' => 'Wi-Fi 6, Ethernet',
                    'USB' => 'USB-A, USB-C'
                ])
            ],
            [
                'name' => 'iPad Pro 12.9" M2',
                'slug' => 'ipad-pro-12-9-m2',
                'short_description' => 'Apple iPad Pro 12.9" M2 çip, 256GB WiFi + Cellular.',
                'long_description' => 'Apple iPad Pro 12.9" M2 çip ile donatılmış, 256GB depolama, WiFi + Cellular, Liquid Retina XDR ekran, Apple Pencil 2 desteği ve Magic Keyboard uyumlu.',
                'price' => 45999,
                'compare_price' => 49999,
                'sku' => 'IPADP12-M2-256-C',
                'stock_quantity' => 22,
                'rating' => 4.9,
                'views_count' => 678,
                'sales_count' => 89,
                'is_featured' => true,
                'main_image' => 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=600&h=600&fit=crop',
                'vendor_id' => $techStore->id,
                'category_id' => $electronics->id,
                'specifications' => json_encode([
                    'Marka' => 'Apple',
                    'Model' => 'iPad Pro 12.9"',
                    'İşlemci' => 'M2',
                    'Depolama' => '256GB',
                    'Bağlantı' => 'WiFi + Cellular',
                    'Ekran' => '12.9 inç Liquid Retina XDR',
                    'Apple Pencil' => '2. Nesil Desteği',
                    'Kamera' => '12MP Geniş + 10MP Ultra Geniş',
                    'Batarya' => '40.88 Wh'
                ])
            ],
            [
                'name' => 'AirPods Pro 2. Nesil',
                'slug' => 'airpods-pro-2-nesil',
                'short_description' => 'Apple AirPods Pro 2. Nesil, aktif gürültü engelleme ve şeffaf mod.',
                'long_description' => 'Apple AirPods Pro 2. Nesil, H2 çip, aktif gürültü engelleme, şeffaf mod, 6 saat dinleme süresi, kablosuz şarj kutusu ve IPX4 su geçirmezlik.',
                'price' => 8999,
                'compare_price' => 9999,
                'sku' => 'APP2-WHT',
                'stock_quantity' => 50,
                'rating' => 4.8,
                'views_count' => 1234,
                'sales_count' => 345,
                'is_featured' => true,
                'main_image' => 'https://images.unsplash.com/photo-1572569511254-d8f925fe2cbb?w=600&h=600&fit=crop',
                'vendor_id' => $techStore->id,
                'category_id' => $electronics->id,
                'specifications' => json_encode([
                    'Marka' => 'Apple',
                    'Model' => 'AirPods Pro 2. Nesil',
                    'Çip' => 'H2',
                    'Gürültü Engelleme' => 'Aktif',
                    'Dinleme Süresi' => '6 saat',
                    'Şarj Kutusu' => 'Kablosuz',
                    'Su Geçirmezlik' => 'IPX4',
                    'Spatial Audio' => 'Desteği',
                    'Renk' => 'Beyaz'
                ])
            ]
        ];

        foreach ($techProducts as $productData) {
            Product::create($productData);
        }

        // Fashion World - Moda Ürünleri
        $fashionWorld = Vendor::where('business_name', 'Fashion World')->first();
        $fashion = Category::where('slug', 'moda')->first();
        
        $fashionProducts = [
            [
                'name' => 'Zara Kadın Kış Mont',
                'slug' => 'zara-kadin-kis-mont',
                'short_description' => 'Zara kadın kış mont, su geçirmez kumaş, şık tasarım.',
                'long_description' => 'Zara kadın kış mont, su geçirmez kumaş, iç astar, fermuarlı cep, bel kemeri ve şık tasarım. Soğuk havalarda ideal koruma sağlar.',
                'price' => 1299,
                'compare_price' => 1599,
                'sku' => 'ZARA-MONT-K-W',
                'stock_quantity' => 45,
                'rating' => 4.5,
                'views_count' => 567,
                'sales_count' => 89,
                'is_featured' => true,
                'main_image' => 'https://images.unsplash.com/photo-1551698618-1dfe5d97d256?w=600&h=600&fit=crop',
                'vendor_id' => $fashionWorld->id,
                'category_id' => $fashion->id,
                'specifications' => json_encode([
                    'Marka' => 'Zara',
                    'Kategori' => 'Kadın Mont',
                    'Mevsim' => 'Kış',
                    'Kumaş' => 'Su Geçirmez',
                    'Renk' => 'Siyah',
                    'Beden' => 'S, M, L, XL',
                    'Özellik' => 'İç Astar, Fermuarlı Cep',
                    'Stil' => 'Casual'
                ])
            ],
            [
                'name' => 'H&M Erkek Gömlek',
                'slug' => 'hm-erkek-gomlek',
                'short_description' => 'H&M erkek gömlek, pamuklu kumaş, klasik kesim.',
                'long_description' => 'H&M erkek gömlek, %100 pamuklu kumaş, klasik kesim, düğmeli yakalı, uzun kollu ve günlük kullanım için ideal.',
                'price' => 299,
                'compare_price' => 399,
                'sku' => 'HM-GOMLEK-E-B',
                'stock_quantity' => 80,
                'rating' => 4.3,
                'views_count' => 445,
                'sales_count' => 156,
                'is_featured' => false,
                'main_image' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=600&h=600&fit=crop',
                'vendor_id' => $fashionWorld->id,
                'category_id' => $fashion->id,
                'specifications' => json_encode([
                    'Marka' => 'H&M',
                    'Kategori' => 'Erkek Gömlek',
                    'Kumaş' => '%100 Pamuk',
                    'Renk' => 'Beyaz',
                    'Beden' => 'S, M, L, XL, XXL',
                    'Yaka' => 'Düğmeli',
                    'Kol' => 'Uzun',
                    'Stil' => 'Klasik'
                ])
            ],
            [
                'name' => 'Nike Air Max 270 Erkek',
                'slug' => 'nike-air-max-270-erkek',
                'short_description' => 'Nike Air Max 270 erkek spor ayakkabı, maksimum konfor.',
                'long_description' => 'Nike Air Max 270 erkek spor ayakkabı, Air Max teknolojisi, nefes alabilir üst kısım, dayanıklı taban ve maksimum konfor sağlar.',
                'price' => 2499,
                'compare_price' => 2999,
                'sku' => 'NIKE-AM270-E-BK',
                'stock_quantity' => 60,
                'rating' => 4.7,
                'views_count' => 789,
                'sales_count' => 234,
                'is_featured' => true,
                'main_image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&h=600&fit=crop',
                'vendor_id' => $fashionWorld->id,
                'category_id' => $fashion->id,
                'specifications' => json_encode([
                    'Marka' => 'Nike',
                    'Model' => 'Air Max 270',
                    'Kategori' => 'Erkek Spor Ayakkabı',
                    'Teknoloji' => 'Air Max',
                    'Renk' => 'Siyah/Beyaz',
                    'Beden' => '40-46',
                    'Özellik' => 'Nefes Alabilir',
                    'Kullanım' => 'Günlük, Spor'
                ])
            ],
            [
                'name' => 'Adidas Kadın Eşofman Takımı',
                'slug' => 'adidas-kadin-esofman-takimi',
                'short_description' => 'Adidas kadın eşofman takımı, pamuklu kumaş, rahat kesim.',
                'long_description' => 'Adidas kadın eşofman takımı, %80 pamuk %20 polyester kumaş, rahat kesim, elastik bel, fermuarlı cep ve spor aktiviteleri için ideal.',
                'price' => 899,
                'compare_price' => 1199,
                'sku' => 'ADIDAS-ESOF-K-PK',
                'stock_quantity' => 35,
                'rating' => 4.6,
                'views_count' => 456,
                'sales_count' => 78,
                'is_featured' => false,
                'main_image' => 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?w=600&h=600&fit=crop',
                'vendor_id' => $fashionWorld->id,
                'category_id' => $fashion->id,
                'specifications' => json_encode([
                    'Marka' => 'Adidas',
                    'Kategori' => 'Kadın Eşofman',
                    'Kumaş' => '%80 Pamuk, %20 Polyester',
                    'Renk' => 'Pembe',
                    'Beden' => 'XS, S, M, L, XL',
                    'Özellik' => 'Elastik Bel, Fermuarlı Cep',
                    'Kullanım' => 'Spor, Günlük',
                    'Set' => 'Üst + Alt'
                ])
            ],
            [
                'name' => 'Levi\'s 501 Erkek Jean',
                'slug' => 'levis-501-erkek-jean',
                'short_description' => 'Levi\'s 501 erkek jean, klasik kesim, dayanıklı kumaş.',
                'long_description' => 'Levi\'s 501 erkek jean, %100 pamuklu denim kumaş, klasik kesim, düğmeli bel, 5 cep ve zamansız tasarım.',
                'price' => 799,
                'compare_price' => 999,
                'sku' => 'LEVIS-501-E-BL',
                'stock_quantity' => 70,
                'rating' => 4.8,
                'views_count' => 634,
                'sales_count' => 189,
                'is_featured' => true,
                'main_image' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=600&h=600&fit=crop',
                'vendor_id' => $fashionWorld->id,
                'category_id' => $fashion->id,
                'specifications' => json_encode([
                    'Marka' => 'Levi\'s',
                    'Model' => '501',
                    'Kategori' => 'Erkek Jean',
                    'Kumaş' => '%100 Pamuklu Denim',
                    'Renk' => 'Mavi',
                    'Beden' => '28-38',
                    'Kesim' => 'Klasik',
                    'Özellik' => 'Düğmeli Bel, 5 Cep'
                ])
            ],
            [
                'name' => 'Mango Kadın Elbise',
                'slug' => 'mango-kadin-elbise',
                'short_description' => 'Mango kadın elbise, şık tasarım, günlük kullanım.',
                'long_description' => 'Mango kadın elbise, viskon kumaş, şık tasarım, V yakalı, kısa kol ve günlük kullanım için ideal.',
                'price' => 599,
                'compare_price' => 799,
                'sku' => 'MANGO-ELB-K-BL',
                'stock_quantity' => 55,
                'rating' => 4.4,
                'views_count' => 378,
                'sales_count' => 123,
                'is_featured' => false,
                'main_image' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=600&h=600&fit=crop',
                'vendor_id' => $fashionWorld->id,
                'category_id' => $fashion->id,
                'specifications' => json_encode([
                    'Marka' => 'Mango',
                    'Kategori' => 'Kadın Elbise',
                    'Kumaş' => 'Viskon',
                    'Renk' => 'Mavi',
                    'Beden' => 'XS, S, M, L, XL',
                    'Yaka' => 'V Yakalı',
                    'Kol' => 'Kısa',
                    'Stil' => 'Günlük'
                ])
            ],
            [
                'name' => 'Puma Erkek Tişört',
                'slug' => 'puma-erkek-tisort',
                'short_description' => 'Puma erkek tişört, pamuklu kumaş, rahat kesim.',
                'long_description' => 'Puma erkek tişört, %100 pamuklu kumaş, rahat kesim, yuvarlak yakalı, kısa kol ve günlük kullanım için ideal.',
                'price' => 199,
                'compare_price' => 299,
                'sku' => 'PUMA-TIS-E-WH',
                'stock_quantity' => 100,
                'rating' => 4.2,
                'views_count' => 289,
                'sales_count' => 267,
                'is_featured' => false,
                'main_image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=600&h=600&fit=crop',
                'vendor_id' => $fashionWorld->id,
                'category_id' => $fashion->id,
                'specifications' => json_encode([
                    'Marka' => 'Puma',
                    'Kategori' => 'Erkek Tişört',
                    'Kumaş' => '%100 Pamuk',
                    'Renk' => 'Beyaz',
                    'Beden' => 'S, M, L, XL, XXL',
                    'Yaka' => 'Yuvarlak',
                    'Kol' => 'Kısa',
                    'Stil' => 'Casual'
                ])
            ],
            [
                'name' => 'Converse Chuck Taylor All Star',
                'slug' => 'converse-chuck-taylor-all-star',
                'short_description' => 'Converse Chuck Taylor All Star, klasik spor ayakkabı.',
                'long_description' => 'Converse Chuck Taylor All Star, klasik spor ayakkabı, kanvas üst kısım, kauçuk taban ve zamansız tasarım.',
                'price' => 899,
                'compare_price' => 1099,
                'sku' => 'CONV-CTAS-BL',
                'stock_quantity' => 85,
                'rating' => 4.6,
                'views_count' => 567,
                'sales_count' => 198,
                'is_featured' => true,
                'main_image' => 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=600&h=600&fit=crop',
                'vendor_id' => $fashionWorld->id,
                'category_id' => $fashion->id,
                'specifications' => json_encode([
                    'Marka' => 'Converse',
                    'Model' => 'Chuck Taylor All Star',
                    'Kategori' => 'Spor Ayakkabı',
                    'Üst' => 'Kanvas',
                    'Taban' => 'Kauçuk',
                    'Renk' => 'Beyaz',
                    'Beden' => '36-45',
                    'Stil' => 'Klasik'
                ])
            ],
            [
                'name' => 'Tommy Hilfiger Erkek Polo',
                'slug' => 'tommy-hilfiger-erkek-polo',
                'short_description' => 'Tommy Hilfiger erkek polo, pamuklu kumaş, şık tasarım.',
                'long_description' => 'Tommy Hilfiger erkek polo, %100 pamuklu pique kumaş, şık tasarım, düğmeli yakalı, kısa kol ve klasik stil.',
                'price' => 1299,
                'compare_price' => 1599,
                'sku' => 'TH-POLO-E-NV',
                'stock_quantity' => 40,
                'rating' => 4.7,
                'views_count' => 445,
                'sales_count' => 89,
                'is_featured' => true,
                'main_image' => 'https://images.unsplash.com/photo-1586790170083-2f9ceadc732d?w=600&h=600&fit=crop',
                'vendor_id' => $fashionWorld->id,
                'category_id' => $fashion->id,
                'specifications' => json_encode([
                    'Marka' => 'Tommy Hilfiger',
                    'Kategori' => 'Erkek Polo',
                    'Kumaş' => '%100 Pamuklu Pique',
                    'Renk' => 'Lacivert',
                    'Beden' => 'S, M, L, XL, XXL',
                    'Yaka' => 'Düğmeli',
                    'Kol' => 'Kısa',
                    'Stil' => 'Klasik'
                ])
            ],
            [
                'name' => 'Vans Old Skool Spor Ayakkabı',
                'slug' => 'vans-old-skool-spor-ayakkabi',
                'short_description' => 'Vans Old Skool spor ayakkabı, klasik skateboard ayakkabısı.',
                'long_description' => 'Vans Old Skool spor ayakkabı, kanvas ve deri üst kısım, waffle taban, klasik skateboard ayakkabısı tasarımı.',
                'price' => 1199,
                'compare_price' => 1399,
                'sku' => 'VANS-OS-BL',
                'stock_quantity' => 65,
                'rating' => 4.5,
                'views_count' => 523,
                'sales_count' => 156,
                'is_featured' => false,
                'main_image' => 'https://images.unsplash.com/photo-1551107696-a4b0c5a0d9a2?w=600&h=600&fit=crop',
                'vendor_id' => $fashionWorld->id,
                'category_id' => $fashion->id,
                'specifications' => json_encode([
                    'Marka' => 'Vans',
                    'Model' => 'Old Skool',
                    'Kategori' => 'Spor Ayakkabı',
                    'Üst' => 'Kanvas + Deri',
                    'Taban' => 'Waffle',
                    'Renk' => 'Siyah/Beyaz',
                    'Beden' => '36-45',
                    'Stil' => 'Skateboard'
                ])
            ]
        ];

        foreach ($fashionProducts as $productData) {
            Product::create($productData);
        }

        // Diğer satıcılar için de benzer şekilde ürünler eklenebilir...
        // Bu örnekte sadece ilk iki satıcı için detaylı ürün listesi gösterildi
    }
}
