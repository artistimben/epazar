<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Category;
use App\Models\Vendor;
use Illuminate\Support\Str;

class RealisticProductSeeder extends Seeder
{
    /**
     * Gerçekçi ürün verileri - Her satıcı için özelleştirilmiş
     */
    private $productTemplates = [
        // Apple Store Türkiye
        1 => [
            ['name' => 'iPhone 15 Pro Max', 'category' => 'Cep Telefonu', 'price' => 54999, 'description' => 'Titanyum tasarım, A17 Pro çip, ProMotion teknolojisi, 6.7 inç Super Retina XDR ekran', 'variants' => ['Renk' => ['Doğal Titanyum', 'Mavi Titanyum', 'Beyaz Titanyum', 'Siyah Titanyum'], 'Kapasite' => ['256GB', '512GB', '1TB']], 'images' => ['https://via.placeholder.com/800x800/000000/FFFFFF?text=iPhone+15+Pro+Max']],
            ['name' => 'MacBook Pro 16"', 'category' => 'Dizüstü Bilgisayar', 'price' => 89999, 'description' => 'M3 Pro çip, 16GB RAM, 512GB SSD, 16.2 inç Liquid Retina XDR ekran', 'variants' => ['Renk' => ['Uzay Grisi', 'Gümüş'], 'RAM' => ['16GB', '32GB', '64GB']], 'images' => ['https://via.placeholder.com/800x800/708090/FFFFFF?text=MacBook+Pro+16']],
            ['name' => 'iPad Pro 12.9"', 'category' => 'Tablet', 'price' => 42999, 'description' => 'M2 çip, 12.9 inç Liquid Retina XDR ekran, Face ID, Apple Pencil desteği', 'variants' => ['Kapasite' => ['128GB', '256GB', '512GB', '1TB'], 'Bağlantı' => ['Wi-Fi', 'Wi-Fi + Cellular']], 'images' => ['https://via.placeholder.com/800x800/333333/FFFFFF?text=iPad+Pro+12.9']],
            ['name' => 'Apple Watch Series 9', 'category' => 'Akıllı Saat', 'price' => 15999, 'description' => 'S9 SiP çip, Always-On Retina ekran, Gelişmiş sağlık özellikleri, Su geçirmez', 'variants' => ['Kasa' => ['41mm', '45mm'], 'Renk' => ['Gece Yarısı', 'Yıldız Işığı', 'Kırmızı'], 'Kayış' => ['Spor', 'Solo Loop', 'Milanese']], 'images' => ['https://via.placeholder.com/800x800/000000/FFFFFF?text=Apple+Watch+S9']],
            ['name' => 'AirPods Pro 2', 'category' => 'Kulaklık', 'price' => 8999, 'description' => 'Aktif Gürültü Önleme, Uyarlamalı Ses, Kişiselleştirilmiş Mekansal Ses, USB-C şarj', 'variants' => ['Renk' => ['Beyaz']], 'images' => ['https://via.placeholder.com/800x800/FFFFFF/000000?text=AirPods+Pro+2']],
            ['name' => 'Magic Keyboard', 'category' => 'Klavye & Mouse', 'price' => 3999, 'description' => 'Türkçe Q klavye, Şarj edilebilir pil, Lightning bağlantı noktası', 'variants' => ['Dil' => ['Türkçe Q', 'İngilizce'], 'Renk' => ['Beyaz', 'Siyah']], 'images' => ['https://via.placeholder.com/800x800/FFFFFF/000000?text=Magic+Keyboard']],
            ['name' => 'HomePod mini', 'category' => 'Ses Sistemi', 'price' => 3499, 'description' => '360 derece ses, Siri ile çalışır, Akıllı ev kontrolü, Apple Music entegrasyonu', 'variants' => ['Renk' => ['Beyaz', 'Mavi', 'Turuncu', 'Sarı', 'Siyah']], 'images' => ['https://via.placeholder.com/800x800/1E90FF/FFFFFF?text=HomePod+mini']],
            ['name' => 'Apple TV 4K', 'category' => 'Medya Oynatıcı', 'price' => 6499, 'description' => 'A15 Bionic çip, 4K HDR, Dolby Vision, Dolby Atmos, Siri Remote dahil', 'variants' => ['Kapasite' => ['64GB Wi-Fi', '128GB Wi-Fi + Ethernet']], 'images' => ['https://via.placeholder.com/800x800/000000/FFFFFF?text=Apple+TV+4K']],
            ['name' => 'MagSafe Şarj Aleti', 'category' => 'Aksesuar', 'price' => 1599, 'description' => 'Kablosuz manyetik şarj, iPhone 12 ve üzeri ile uyumlu, 15W hızlı şarj', 'variants' => ['Renk' => ['Beyaz']], 'images' => ['https://via.placeholder.com/800x800/FFFFFF/000000?text=MagSafe']],
            ['name' => 'AirTag 4\'lü Paket', 'category' => 'Aksesuar', 'price' => 3999, 'description' => 'Eşyalarınızı bulun, Hassas Konum, Kayıp Modu, Değiştirilebilir pil', 'variants' => ['Paket' => ['4\'lü']], 'images' => ['https://via.placeholder.com/800x800/C0C0C0/000000?text=AirTag+4lu']],
        ],
        
        // Samsung Store
        2 => [
            ['name' => 'Samsung Galaxy S24 Ultra', 'category' => 'Cep Telefonu', 'price' => 49999, 'description' => 'Snapdragon 8 Gen 3, 200MP kamera, S Pen dahil, 6.8 inç Dynamic AMOLED 2X ekran', 'variants' => ['Renk' => ['Titanyum Gri', 'Titanyum Siyah', 'Titanyum Mor', 'Titanyum Sarı'], 'RAM' => ['12GB', '16GB']], 'images' => ['https://via.placeholder.com/800x800/708090/FFFFFF?text=Galaxy+S24+Ultra']],
            ['name' => 'Samsung Galaxy Tab S9 Ultra', 'category' => 'Tablet', 'price' => 38999, 'description' => 'Snapdragon 8 Gen 2, 14.6 inç Dynamic AMOLED 2X ekran, S Pen dahil, IP68', 'variants' => ['Kapasite' => ['256GB', '512GB', '1TB'], 'Renk' => ['Bej', 'Gri']], 'images' => ['https://via.placeholder.com/800x800/696969/FFFFFF?text=Tab+S9+Ultra']],
            ['name' => 'Samsung Galaxy Watch6 Classic', 'category' => 'Akıllı Saat', 'price' => 12999, 'description' => 'Exynos W930, Dönen çerçeve, Gelişmiş uyku takibi, 5ATM su geçirmez', 'variants' => ['Kasa' => ['43mm', '47mm'], 'Renk' => ['Siyah', 'Gümüş']], 'images' => ['https://via.placeholder.com/800x800/000000/FFFFFF?text=Watch6+Classic']],
            ['name' => 'Samsung Galaxy Buds2 Pro', 'category' => 'Kulaklık', 'price' => 6999, 'description' => 'ANC gürültü önleme, 360 Audio, IPX7 su geçirmez, 18 saat pil ömrü', 'variants' => ['Renk' => ['Grafit', 'Beyaz', 'Mor']], 'images' => ['https://via.placeholder.com/800x800/36454F/FFFFFF?text=Buds2+Pro']],
            ['name' => 'Samsung QLED 4K Smart TV 65"', 'category' => 'Televizyon', 'price' => 44999, 'description' => 'Quantum Dot teknolojisi, 4K upscaling, Tizen OS, Oyun modu', 'variants' => ['Boyut' => ['55"', '65"', '75"', '85"']], 'images' => ['https://via.placeholder.com/800x800/000000/FFFFFF?text=QLED+TV+65']],
            ['name' => 'Samsung Galaxy Book3 Pro', 'category' => 'Dizüstü Bilgisayar', 'price' => 42999, 'description' => 'Intel Core i7 13.nesil, 16GB RAM, 512GB SSD, 14 inç Dynamic AMOLED ekran', 'variants' => ['Renk' => ['Grafit', 'Bej'], 'İşlemci' => ['i5', 'i7']], 'images' => ['https://via.placeholder.com/800x800/36454F/FFFFFF?text=Book3+Pro']],
            ['name' => 'Samsung HW-Q990C Soundbar', 'category' => 'Ses Sistemi', 'price' => 29999, 'description' => '11.1.4 kanal, Dolby Atmos, DTS:X, Kablosuz subwoofer, Q-Symphony', 'variants' => ['Renk' => ['Siyah']], 'images' => ['https://via.placeholder.com/800x800/000000/FFFFFF?text=Soundbar+Q990C']],
            ['name' => 'Samsung Portable SSD T7 Shield', 'category' => 'Harici Disk', 'price' => 4999, 'description' => '2TB kapasite, 1050MB/s okuma hızı, IP65 su ve toz geçirmez, USB 3.2 Gen2', 'variants' => ['Kapasite' => ['1TB', '2TB', '4TB'], 'Renk' => ['Mavi', 'Bej', 'Siyah']], 'images' => ['https://via.placeholder.com/800x800/1E90FF/FFFFFF?text=SSD+T7+Shield']],
            ['name' => 'Samsung Smart Monitor M8', 'category' => 'Monitör', 'price' => 14999, 'description' => '32 inç 4K UHD, Smart TV özellikleri, SlimFit kamera dahil, Wireless DeX', 'variants' => ['Renk' => ['Beyaz', 'Pembe', 'Yeşil', 'Mavi']], 'images' => ['https://via.placeholder.com/800x800/FFFFFF/000000?text=Monitor+M8']],
            ['name' => 'Samsung Wireless Charger Trio', 'category' => 'Aksesuar', 'price' => 2499, 'description' => '3 cihazı aynı anda şarj edin, Telefon, saat ve kulaklık için, Hızlı şarj', 'variants' => ['Renk' => ['Siyah', 'Beyaz']], 'images' => ['https://via.placeholder.com/800x800/000000/FFFFFF?text=Charger+Trio']],
        ],
        
        // Nike Store
        3 => [
            ['name' => 'Nike Air Max 270', 'category' => 'Spor Ayakkabı', 'price' => 4999, 'description' => 'Max Air yastıklama, hafif mesh üst, günlük kulanım için ideal, rahat taban', 'variants' => ['Beden' => ['38', '39', '40', '41', '42', '43', '44', '45'], 'Renk' => ['Siyah-Beyaz', 'Lacivert', 'Gri']], 'images' => ['https://via.placeholder.com/800x800/000000/FFFFFF?text=Nike+Air+Max+270']],
            ['name' => 'Nike Dri-FIT Eşofman Üstü', 'category' => 'Erkek Spor Giyim', 'price' => 1899, 'description' => 'Nem emici teknoloji, fermuarlı cepler, rahat kesim, nefes alan kumaş', 'variants' => ['Beden' => ['S', 'M', 'L', 'XL', 'XXL'], 'Renk' => ['Siyah', 'Lacivert', 'Gri', 'Yeşil']], 'images' => ['https://via.placeholder.com/800x800/000000/FFFFFF?text=Nike+Esofman']],
            ['name' => 'Nike Pro Tayt', 'category' => 'Kadın Spor Giyim', 'price' => 1299, 'description' => 'Yüksek bel, esnek kumaş, antrenman için ideal, hızlı kuruyan', 'variants' => ['Beden' => ['XS', 'S', 'M', 'L', 'XL'], 'Renk' => ['Siyah', 'Gri', 'Pembe', 'Mor']], 'images' => ['https://via.placeholder.com/800x800/FF1493/FFFFFF?text=Nike+Pro+Tayt']],
            ['name' => 'Nike Brasilia Spor Çantası', 'category' => 'Çanta', 'price' => 899, 'description' => 'Büyük ana bölme, ayakkabı bölmesi, su geçirmez alt taban, ayarlanabilir askı', 'variants' => ['Boyut' => ['Small (41L)', 'Medium (60L)', 'Large (95L)'], 'Renk' => ['Siyah', 'Lacivert', 'Kırmızı']], 'images' => ['https://via.placeholder.com/800x800/000000/FFFFFF?text=Nike+Canta']],
            ['name' => 'Nike Mercurial Vapor 15', 'category' => 'Futbol Ayakkabısı', 'price' => 5999, 'description' => 'Krampon, sentetik deri, hafif yapı, hızlı ayak hareketleri için ideal', 'variants' => ['Beden' => ['38', '39', '40', '41', '42', '43', '44', '45'], 'Zemin' => ['FG (Çim)', 'AG (Suni Çim)']], 'images' => ['https://via.placeholder.com/800x800/00FF00/000000?text=Nike+Mercurial']],
            ['name' => 'Nike Legend Essential 3', 'category' => 'Antrenman Ayakkabısı', 'price' => 2799, 'description' => 'Çok yönlü kullanım, stabil taban, ağırlık çalışmaları için uygun, dayanıklı', 'variants' => ['Beden' => ['38', '39', '40', '41', '42', '43', '44'], 'Renk' => ['Siyah', 'Beyaz', 'Gri']], 'images' => ['https://via.placeholder.com/800x800/696969/FFFFFF?text=Nike+Legend']],
            ['name' => 'Nike Swoosh Spor Sütyeni', 'category' => 'Kadın Spor Giyim', 'price' => 799, 'description' => 'Orta destek, esnek kayışlar, Dri-FIT teknolojisi, rahat kumaş', 'variants' => ['Beden' => ['XS', 'S', 'M', 'L', 'XL'], 'Renk' => ['Siyah', 'Beyaz', 'Pembe', 'Mavi']], 'images' => ['https://via.placeholder.com/800x800/FF69B4/FFFFFF?text=Nike+Sports+Bra']],
            ['name' => 'Nike Academy Futbol Topu', 'category' => 'Spor Malzemeleri', 'price' => 499, 'description' => 'FIFA onaylı, makine dikişli, dayanıklı kauçuk mesane, mükemmel uçuş', 'variants' => ['Boyut' => ['3 Numara', '4 Numara', '5 Numara'], 'Renk' => ['Beyaz-Siyah', 'Turuncu', 'Sarı']], 'images' => ['https://via.placeholder.com/800x800/FFFFFF/000000?text=Nike+Football']],
            ['name' => 'Nike Heritage Sırt Çantası', 'category' => 'Çanta', 'price' => 699, 'description' => 'Klasik tasarım, laptop bölmesi, fermuarlı ön cep, dayanıklı polyester', 'variants' => ['Renk' => ['Siyah', 'Lacivert', 'Gri', 'Kırmızı']], 'images' => ['https://via.placeholder.com/800x800/DC143C/FFFFFF?text=Nike+Backpack']],
            ['name' => 'Nike Everyday Çorap Seti', 'category' => 'Aksesuar', 'price' => 299, 'description' => '3\'lü paket, yastıklı taban, nefes alan mesh, anti-bakteriyel', 'variants' => ['Beden' => ['34-38', '38-42', '42-46'], 'Renk' => ['Siyah', 'Beyaz', 'Gri']], 'images' => ['https://via.placeholder.com/800x800/FFFFFF/000000?text=Nike+Socks']],
        ],
        
        // Teknoloji Dünyası
        4 => [
            ['name' => 'Logitech MX Master 3S', 'category' => 'Klavye & Mouse', 'price' => 3499, 'description' => 'Kablosuz mouse, 8000 DPI, sessiz tıklama, ergonomik tasarım, çoklu cihaz bağlantısı', 'variants' => ['Renk' => ['Grafit', 'Gümüş', 'Beyaz']], 'images' => ['https://via.placeholder.com/800x800/708090/FFFFFF?text=Logitech+MX+Master+3S']],
            ['name' => 'SanDisk Extreme PRO SSD', 'category' => 'Harici Disk', 'price' => 5999, 'description' => '2TB taşınabilir SSD, 2000MB/s okuma hızı, IP55 su ve toz geçirmez', 'variants' => ['Kapasite' => ['500GB', '1TB', '2TB', '4TB']], 'images' => ['https://via.placeholder.com/800x800/FF6347/FFFFFF?text=SanDisk+Extreme+PRO']],
            ['name' => 'TP-Link Archer AX73', 'category' => 'Modem & Router', 'price' => 2999, 'description' => 'WiFi 6 router, 5400Mbps hız, 6 anten, OneMesh desteği, güvenli ağ', 'variants' => ['Model' => ['AX73', 'AX6000']], 'images' => ['https://via.placeholder.com/800x800/000000/FFFFFF?text=TP-Link+Router']],
            ['name' => 'Razer DeathAdder V3', 'category' => 'Oyuncu Mouse', 'price' => 2799, 'description' => 'Gaming mouse, 30000 DPI, optik sensör, 90 saat pil ömrü, RGB aydınlatma', 'variants' => ['Bağlantı' => ['Kablosuz', 'Kablolu']], 'images' => ['https://via.placeholder.com/800x800/00FF00/000000?text=Razer+DeathAdder']],
            ['name' => 'BenQ MOBIUZ EX2710S', 'category' => 'Monitör', 'price' => 12999, 'description' => '27 inç IPS, 165Hz, 1ms, HDR10, Oyun odaklı tasarım, hoparlör dahil', 'variants' => ['Boyut' => ['24"', '27"', '32"']], 'images' => ['https://via.placeholder.com/800x800/000000/FFFFFF?text=BenQ+Monitor']],
            ['name' => 'Corsair K70 RGB Mekanik Klavye', 'category' => 'Klavye & Mouse', 'price' => 4999, 'description' => 'Cherry MX Red switch, RGB aydınlatma, alüminyum kasa, medya tuşları', 'variants' => ['Switch' => ['Red', 'Brown', 'Blue'], 'Dil' => ['Türkçe Q', 'İngilizce']], 'images' => ['https://via.placeholder.com/800x800/333333/FFFFFF?text=Corsair+K70']],
            ['name' => 'Anker PowerCore 26800mAh', 'category' => 'Powerbank', 'price' => 1799, 'description' => 'Taşınabilir şarj cihazı, 3 USB çıkışı, hızlı şarj, LED gösterge', 'variants' => ['Kapasite' => ['20000mAh', '26800mAh']], 'images' => ['https://via.placeholder.com/800x800/0066CC/FFFFFF?text=Anker+PowerCore']],
            ['name' => 'Seagate BarraCuda 2TB HDD', 'category' => 'Harici Disk', 'price' => 2499, 'description' => '3.5 inç dahili disk, 7200 RPM, 256MB önbellek, SATA 6Gb/s', 'variants' => ['Kapasite' => ['1TB', '2TB', '4TB', '8TB']], 'images' => ['https://via.placeholder.com/800x800/008000/FFFFFF?text=Seagate+HDD']],
            ['name' => 'HyperX Cloud II Gaming Kulaklık', 'category' => 'Kulaklık', 'price' => 2299, 'description' => '7.1 surround ses, gürültü önleyici mikrofon, rahat kulak yastıkları', 'variants' => ['Renk' => ['Kırmızı', 'Gri', 'Pembe']], 'images' => ['https://via.placeholder.com/800x800/DC143C/FFFFFF?text=HyperX+Cloud+II']],
            ['name' => 'Xiaomi Mi Band 8', 'category' => 'Akıllı Saat', 'price' => 1499, 'description' => '1.62 inç AMOLED ekran, 16 gün pil ömrü, 150+ spor modu, su geçirmez', 'variants' => ['Renk' => ['Siyah', 'Altın', 'Gümüş']], 'images' => ['https://via.placeholder.com/800x800/FF6600/FFFFFF?text=Mi+Band+8']],
        ],
        
        // Moda & Stil
        5 => [
            ['name' => 'Deri Ceket Erkek', 'category' => 'Erkek Dış Giyim', 'price' => 3999, 'description' => 'Hakiki deri, fermuarlı cepler, slim fit kesim, astarlı', 'variants' => ['Beden' => ['S', 'M', 'L', 'XL', 'XXL'], 'Renk' => ['Siyah', 'Kahverengi', 'Lacivert']], 'images' => ['https://via.placeholder.com/800x800/333333/FFFFFF?text=Deri+Ceket']],
            ['name' => 'Kadın Trençkot', 'category' => 'Kadın Dış Giyim', 'price' => 2999, 'description' => 'Su geçirmez kumaş, kemerli model, klasik kesim, çift sıra düğme', 'variants' => ['Beden' => ['34', '36', '38', '40', '42'], 'Renk' => ['Bej', 'Siyah', 'Lacivert']], 'images' => ['https://via.placeholder.com/800x800/F5DEB3/000000?text=Trencot']],
            ['name' => 'Erkek Kot Pantolon', 'category' => 'Erkek Alt Giyim', 'price' => 899, 'description' => 'Slim fit jean, %98 pamuk %2 elastan, stonewashed görünüm', 'variants' => ['Beden' => ['28', '30', '32', '34', '36'], 'Renk' => ['Mavi', 'Siyah', 'Gri']], 'images' => ['https://via.placeholder.com/800x800/4169E1/FFFFFF?text=Kot+Pantolon']],
            ['name' => 'Kadın Elbise', 'category' => 'Kadın Giyim', 'price' => 1299, 'description' => 'Midi boy, büzgülü bel, viskon kumaş, şık tasarım', 'variants' => ['Beden' => ['XS', 'S', 'M', 'L', 'XL'], 'Renk' => ['Kırmızı', 'Siyah', 'Lacivert', 'Yeşil']], 'images' => ['https://via.placeholder.com/800x800/FF6347/FFFFFF?text=Elbise']],
            ['name' => 'Erkek Gömlek', 'category' => 'Erkek Üst Giyim', 'price' => 699, 'description' => 'Oxford pamuklu kumaş, klasik yaka, uzun kollu, ütü gerektirmez', 'variants' => ['Beden' => ['S', 'M', 'L', 'XL', 'XXL'], 'Renk' => ['Beyaz', 'Mavi', 'Pembe', 'Desenli']], 'images' => ['https://via.placeholder.com/800x800/ADD8E6/000000?text=Gomlek']],
            ['name' => 'Kadın Çanta', 'category' => 'Çanta', 'price' => 1599, 'description' => 'Suni deri, çok bölmeli, ayarlanabilir askı, günlük kullanım', 'variants' => ['Renk' => ['Siyah', 'Kahverengi', 'Kırmızı', 'Bej'], 'Model' => ['Küçük', 'Orta', 'Büyük']], 'images' => ['https://via.placeholder.com/800x800/8B4513/FFFFFF?text=Canta']],
            ['name' => 'Erkek Spor Ayakkabı', 'category' => 'Erkek Ayakkabı', 'price' => 1299, 'description' => 'Memory foam taban, nefes alan mesh, günlük kullanım için ideal', 'variants' => ['Beden' => ['39', '40', '41', '42', '43', '44', '45'], 'Renk' => ['Siyah', 'Beyaz', 'Gri']], 'images' => ['https://via.placeholder.com/800x800/000000/FFFFFF?text=Spor+Ayakkabi']],
            ['name' => 'Kadın Bot', 'category' => 'Kadın Ayakkabı', 'price' => 1899, 'description' => 'Diz üstü bot, süet görünümlü, fermuarlı, kalın taban', 'variants' => ['Beden' => ['36', '37', '38', '39', '40'], 'Renk' => ['Siyah', 'Kahverengi', 'Vizon']], 'images' => ['https://via.placeholder.com/800x800/2F4F4F/FFFFFF?text=Bot']],
            ['name' => 'Erkek Kemer', 'category' => 'Aksesuar', 'price' => 399, 'description' => 'Hakiki deri, metal tokalı, ayarlanabilir uzunluk', 'variants' => ['Renk' => ['Siyah', 'Kahverengi'], 'Uzunluk' => ['100cm', '110cm', '120cm']], 'images' => ['https://via.placeholder.com/800x800/654321/FFFFFF?text=Kemer']],
            ['name' => 'Kadın Şapka', 'category' => 'Aksesuar', 'price' => 299, 'description' => 'Fötr şapka, yün karışımlı, kurdele detaylı, şık tasarım', 'variants' => ['Renk' => ['Siyah', 'Bej', 'Kahverengi', 'Bordo'], 'Beden' => ['S/M', 'L/XL']], 'images' => ['https://via.placeholder.com/800x800/A0522D/FFFFFF?text=Sapka']],
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        echo "Gerçekçi ürünler oluşturuluyor..." . PHP_EOL . PHP_EOL;

        // Get all vendors
        $vendors = Vendor::all()->keyBy('id');
        
        if ($vendors->count() < 5) {
            echo "Yetersiz satıcı! En az 5 satıcı olmalı." . PHP_EOL;
            return;
        }

        $totalProducts = 0;

        // Her satıcı için ürün oluştur
        foreach ($this->productTemplates as $vendorId => $products) {
            if (!isset($vendors[$vendorId])) {
                echo "Satıcı bulunamadı: {$vendorId}" . PHP_EOL;
                continue;
            }

            $vendor = $vendors[$vendorId];
            echo "Satıcı: {$vendor->business_name} için ürünler oluşturuluyor..." . PHP_EOL;

            foreach ($products as $productData) {
                // Kategori bul veya oluştur
                $category = Category::where('name', 'LIKE', '%' . $productData['category'] . '%')->first();
                
                if (!$category) {
                    // Eğer kategori bulunamazsa, en yakın kategoriyi kullan
                    $category = Category::inRandomOrder()->first();
                }

                // Ürün oluştur
                $product = Product::create([
                    'vendor_id' => $vendor->id,
                    'category_id' => $category->id,
                    'name' => $productData['name'],
                    'slug' => Str::slug($productData['name']) . '-' . uniqid(),
                    'description' => $productData['description'],
                    'price' => $productData['price'],
                    'compare_price' => $productData['price'] * 1.3, // %30 indirim gösterimi
                    'stock_quantity' => rand(10, 100),
                    'sku' => 'SKU-' . strtoupper(Str::random(8)),
                    'main_image' => $productData['images'][0],
                    'gallery' => json_encode($productData['images']),
                    'is_active' => true,
                    'is_featured' => rand(0, 1) == 1,
                    'meta_title' => $productData['name'],
                    'meta_description' => substr($productData['description'], 0, 160),
                ]);

                // Varyantları oluştur
                $variantCombinations = $this->generateVariantCombinations($productData['variants']);
                
                foreach ($variantCombinations as $index => $combination) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'sku' => $product->sku . '-V' . ($index + 1),
                        'name' => $product->name . ' - ' . implode(', ', $combination),
                        'price' => $productData['price'] + ($index * 50), // Her varyant biraz daha pahalı
                        'compare_price' => ($productData['price'] + ($index * 50)) * 1.3,
                        'stock_quantity' => rand(5, 50),
                        'attributes' => json_encode($combination),
                        'images' => json_encode($productData['images']),
                        'is_active' => true,
                        'is_default' => $index === 0, // İlk varyant varsayılan
                    ]);
                }

                $totalProducts++;
                echo "  ✓ {$product->name} (" . count($variantCombinations) . " varyant)" . PHP_EOL;
            }

            echo PHP_EOL;
        }

        // Kalan satıcılar için de ürün oluştur (6-13)
        $this->createProductsForRemainingVendors($vendors);

        echo PHP_EOL . "Toplam {$totalProducts} ürün oluşturuldu!" . PHP_EOL;
    }

    /**
     * Varyant kombinasyonlarını oluştur
     */
    private function generateVariantCombinations(array $variants, int $maxCombinations = 6): array
    {
        if (empty($variants)) {
            return [[]];
        }

        $result = [[]];
        
        foreach ($variants as $attribute => $values) {
            $temp = [];
            foreach ($result as $combination) {
                // En fazla 3 değer al (çok fazla kombinasyon olmasın)
                $selectedValues = array_slice($values, 0, 3);
                foreach ($selectedValues as $value) {
                    $temp[] = array_merge($combination, [$attribute => $value]);
                }
            }
            $result = $temp;
            
            // Maksimum kombinasyon sayısını sınırla
            if (count($result) > $maxCombinations) {
                $result = array_slice($result, 0, $maxCombinations);
                break;
            }
        }
        
        return $result;
    }

    /**
     * Kalan satıcılar için ürün oluştur (6-13)
     */
    private function createProductsForRemainingVendors($vendors): void
    {
        $remainingVendorIds = [6, 7, 8, 9, 10, 11, 12, 13];
        
        $genericProducts = [
            ['name' => 'Ürün', 'category' => 'Genel', 'price' => 999, 'variants' => ['Renk' => ['Siyah', 'Beyaz'], 'Beden' => ['S', 'M', 'L']]],
        ];

        foreach ($remainingVendorIds as $vendorId) {
            if (!isset($vendors[$vendorId])) continue;

            $vendor = $vendors[$vendorId];
            echo "Satıcı: {$vendor->business_name} için ürünler oluşturuluyor..." . PHP_EOL;

            for ($i = 1; $i <= 10; $i++) {
                $category = Category::inRandomOrder()->first();
                
                $productName = $vendor->business_name . ' - ' . $category->name . ' Ürünü ' . $i;
                
                $imageUrl = 'https://via.placeholder.com/800x800/'. sprintf("%06x", rand(0, 16777215)) .'/FFFFFF?text=' . urlencode($productName);
                
                $product = Product::create([
                    'vendor_id' => $vendor->id,
                    'category_id' => $category->id,
                    'name' => $productName,
                    'slug' => Str::slug($productName) . '-' . uniqid(),
                    'description' => 'Kaliteli ve uygun fiyatlı ' . strtolower($category->name) . ' ürünü. ' . $vendor->business_name . ' güvencesiyle.',
                    'price' => rand(100, 5000),
                    'compare_price' => rand(120, 6000),
                    'stock_quantity' => rand(10, 100),
                    'sku' => 'SKU-' . strtoupper(Str::random(8)),
                    'main_image' => $imageUrl,
                    'gallery' => json_encode([$imageUrl]),
                    'is_active' => true,
                    'is_featured' => rand(0, 1) == 1,
                    'meta_title' => $productName,
                    'meta_description' => 'Kaliteli ' . strtolower($category->name) . ' ürünü',
                ]);

                // 2-3 varyant oluştur
                $colors = ['Siyah', 'Beyaz', 'Kırmızı', 'Mavi', 'Yeşil'];
                $sizes = ['S', 'M', 'L', 'XL'];
                
                for ($v = 0; $v < 3; $v++) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'sku' => $product->sku . '-V' . ($v + 1),
                        'name' => $product->name . ' - ' . $colors[$v] . ' / ' . $sizes[$v],
                        'price' => $product->price + ($v * 50),
                        'compare_price' => $product->compare_price + ($v * 50),
                        'stock_quantity' => rand(5, 50),
                        'attributes' => json_encode(['Renk' => $colors[$v], 'Beden' => $sizes[$v]]),
                        'images' => json_encode(['https://via.placeholder.com/800x800/'. sprintf("%06x", rand(0, 16777215)) .'/FFFFFF?text=' . urlencode($productName)]),
                        'is_active' => true,
                        'is_default' => $v === 0,
                    ]);
                }

                echo "  ✓ {$product->name}" . PHP_EOL;
            }

            echo PHP_EOL;
        }
    }
}

