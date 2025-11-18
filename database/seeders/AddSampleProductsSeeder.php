<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vendor;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class AddSampleProductsSeeder extends Seeder
{
    /**
     * Satıcılara göre kategoriler ve ürünler
     */
    private $vendorProducts = [
        // Ali Özkan - Ev Dekorasyon
        'ali@evdekorasyon.com' => [
            ['name' => 'Modern Halı 200x300 cm', 'category' => 'Halı', 'price' => 2499, 'compare_price' => 3299],
            ['name' => 'Kanepe Takımı 3+2+1', 'category' => 'Koltuk Takımı', 'price' => 12999, 'compare_price' => 16999],
            ['name' => 'Yemek Masası 6 Kişilik', 'category' => 'Masa', 'price' => 4599, 'compare_price' => 5999],
            ['name' => 'Yatak Odası Takımı', 'category' => 'Yatak Odası', 'price' => 8999, 'compare_price' => 11999],
            ['name' => 'Aydınlatma Avizesi', 'category' => 'Aydınlatma', 'price' => 1899, 'compare_price' => 2499],
            ['name' => 'Perde Takımı 2 Pencere', 'category' => 'Perde', 'price' => 899, 'compare_price' => 1299],
            ['name' => 'Kitaplık 5 Bölmeli', 'category' => 'Kitaplık', 'price' => 2999, 'compare_price' => 3999],
            ['name' => 'TV Ünitesi 180 cm', 'category' => 'TV Ünitesi', 'price' => 3499, 'compare_price' => 4499],
            ['name' => 'Mutfak Dolabı Takımı', 'category' => 'Mutfak', 'price' => 15999, 'compare_price' => 19999],
            ['name' => 'Banyo Dolabı 80 cm', 'category' => 'Banyo', 'price' => 2299, 'compare_price' => 2999],
            ['name' => 'Bahçe Masa Takımı', 'category' => 'Bahçe', 'price' => 3999, 'compare_price' => 5299],
            ['name' => 'Dekoratif Vazo Seti', 'category' => 'Dekorasyon', 'price' => 499, 'compare_price' => 699],
            ['name' => 'Duvar Saati Klasik', 'category' => 'Dekorasyon', 'price' => 299, 'compare_price' => 449],
            ['name' => 'Yatak Odası Dolabı', 'category' => 'Yatak Odası', 'price' => 5999, 'compare_price' => 7999],
            ['name' => 'Çalışma Masası', 'category' => 'Masa', 'price' => 1999, 'compare_price' => 2699],
            ['name' => 'Koltuk Koltuklu', 'category' => 'Koltuk', 'price' => 3499, 'compare_price' => 4599],
            ['name' => 'Sehpa Seti', 'category' => 'Sehpa', 'price' => 1299, 'compare_price' => 1799],
            ['name' => 'Ayna Büyük Boy', 'category' => 'Ayna', 'price' => 899, 'compare_price' => 1299],
            ['name' => 'Halı Küçük 150x200', 'category' => 'Halı', 'price' => 1299, 'compare_price' => 1799],
            ['name' => 'Konsol Masası', 'category' => 'Masa', 'price' => 1499, 'compare_price' => 1999],
        ],
        
        // Aylin Kara - Bebek Merkezi
        'aylin@bebemerkezi.com' => [
            ['name' => 'Bebek Beşiği Ahşap', 'category' => 'Bebek Beşiği', 'price' => 2999, 'compare_price' => 3999],
            ['name' => 'Bebek Arabası 3ü1', 'category' => 'Bebek Arabası', 'price' => 5999, 'compare_price' => 7999],
            ['name' => 'Bebek Kıyafet Seti', 'category' => 'Bebek Kıyafeti', 'price' => 299, 'compare_price' => 449],
            ['name' => 'Bebek Oyuncağı Yumuşak', 'category' => 'Bebek Oyuncağı', 'price' => 199, 'compare_price' => 299],
            ['name' => 'Bebek Mama Sandalyesi', 'category' => 'Bebek Sandalyesi', 'price' => 1299, 'compare_price' => 1799],
            ['name' => 'Bebek Banyo Seti', 'category' => 'Bebek Bakımı', 'price' => 499, 'compare_price' => 699],
            ['name' => 'Bebek Yatağı 120x60', 'category' => 'Bebek Yatağı', 'price' => 1999, 'compare_price' => 2699],
            ['name' => 'Bebek Emzik Seti', 'category' => 'Bebek Bakımı', 'price' => 99, 'compare_price' => 149],
            ['name' => 'Bebek Biberon Seti', 'category' => 'Bebek Bakımı', 'price' => 299, 'compare_price' => 449],
            ['name' => 'Bebek Puseti', 'category' => 'Bebek Arabası', 'price' => 1999, 'compare_price' => 2699],
            ['name' => 'Bebek Oyuncak Küpü', 'category' => 'Bebek Oyuncağı', 'price' => 149, 'compare_price' => 219],
            ['name' => 'Bebek Battaniyesi', 'category' => 'Bebek Textili', 'price' => 399, 'compare_price' => 599],
            ['name' => 'Bebek Çarşaf Takımı', 'category' => 'Bebek Textili', 'price' => 299, 'compare_price' => 449],
            ['name' => 'Bebek Dolabı', 'category' => 'Bebek Mobilyası', 'price' => 2499, 'compare_price' => 3299],
            ['name' => 'Bebek Yürüteç', 'category' => 'Bebek Ekipmanı', 'price' => 899, 'compare_price' => 1299],
            ['name' => 'Bebek Telsiz Takip', 'category' => 'Bebek Ekipmanı', 'price' => 1299, 'compare_price' => 1799],
            ['name' => 'Bebek Şapka Seti', 'category' => 'Bebek Aksesuar', 'price' => 149, 'compare_price' => 219],
            ['name' => 'Bebek Çorap Seti', 'category' => 'Bebek Aksesuar', 'price' => 99, 'compare_price' => 149],
            ['name' => 'Bebek Oyun Parkı', 'category' => 'Bebek Ekipmanı', 'price' => 2499, 'compare_price' => 3299],
            ['name' => 'Bebek Bakım Çantası', 'category' => 'Bebek Aksesuar', 'price' => 399, 'compare_price' => 599],
        ],
        
        // Burak Arslan - Oyuncak Dünyası
        'burak@oyuncakdunyasi.com' => [
            ['name' => 'Lego Star Wars Seti', 'category' => 'Lego', 'price' => 1299, 'compare_price' => 1699],
            ['name' => 'Oyuncak Araba Koleksiyon', 'category' => 'Oyuncak Araba', 'price' => 499, 'compare_price' => 699],
            ['name' => 'Barbie Bebek Seti', 'category' => 'Bebek Oyuncak', 'price' => 599, 'compare_price' => 899],
            ['name' => 'Oyuncak Tren Seti', 'category' => 'Oyuncak Tren', 'price' => 899, 'compare_price' => 1299],
            ['name' => 'Puzzle 1000 Parça', 'category' => 'Puzzle', 'price' => 199, 'compare_price' => 299],
            ['name' => 'Oyuncak Robot', 'category' => 'Robot Oyuncak', 'price' => 1299, 'compare_price' => 1799],
            ['name' => 'Oyuncak Uçak', 'category' => 'Oyuncak Uçak', 'price' => 399, 'compare_price' => 599],
            ['name' => 'Oyuncak Kukla Tiyatrosu', 'category' => 'Kukla', 'price' => 299, 'compare_price' => 449],
            ['name' => 'Oyuncak Müzik Aleti', 'category' => 'Müzik Oyuncak', 'price' => 499, 'compare_price' => 699],
            ['name' => 'Oyuncak Blok Seti', 'category' => 'Blok Oyuncak', 'price' => 299, 'compare_price' => 449],
            ['name' => 'Oyuncak Top Seti', 'category' => 'Top Oyuncak', 'price' => 149, 'compare_price' => 219],
            ['name' => 'Oyuncak Telefon', 'category' => 'Oyuncak Elektronik', 'price' => 199, 'compare_price' => 299],
            ['name' => 'Oyuncak Bebek Evi', 'category' => 'Bebek Evi', 'price' => 1999, 'compare_price' => 2699],
            ['name' => 'Oyuncak Mutfak Seti', 'category' => 'Oyuncak Mutfak', 'price' => 899, 'compare_price' => 1299],
            ['name' => 'Oyuncak Doktor Seti', 'category' => 'Oyuncak Meslek', 'price' => 299, 'compare_price' => 449],
            ['name' => 'Oyuncak Spor Seti', 'category' => 'Spor Oyuncak', 'price' => 399, 'compare_price' => 599],
            ['name' => 'Oyuncak Tahta Seti', 'category' => 'Tahta Oyuncak', 'price' => 599, 'compare_price' => 899],
            ['name' => 'Oyuncak Bilim Seti', 'category' => 'Bilim Oyuncak', 'price' => 499, 'compare_price' => 699],
            ['name' => 'Oyuncak Eğitici Tablet', 'category' => 'Eğitici Oyuncak', 'price' => 999, 'compare_price' => 1399],
            ['name' => 'Oyuncak Yapboz', 'category' => 'Yapboz', 'price' => 149, 'compare_price' => 219],
        ],
        
        // Elif Güneş - Kozmetik Dünyası
        'elif@kozmetikdunyasi.com' => [
            ['name' => 'Cilt Bakım Seti', 'category' => 'Cilt Bakımı', 'price' => 899, 'compare_price' => 1299],
            ['name' => 'Makyaj Fırça Seti', 'category' => 'Makyaj Fırçası', 'price' => 499, 'compare_price' => 699],
            ['name' => 'Ruj Seti 12 Renk', 'category' => 'Ruj', 'price' => 299, 'compare_price' => 449],
            ['name' => 'Parfüm Kadın', 'category' => 'Parfüm', 'price' => 1299, 'compare_price' => 1799],
            ['name' => 'Güneş Kremi SPF50', 'category' => 'Güneş Koruma', 'price' => 199, 'compare_price' => 299],
            ['name' => 'Saç Bakım Şampuanı', 'category' => 'Saç Bakımı', 'price' => 149, 'compare_price' => 219],
            ['name' => 'Nemlendirici Krem', 'category' => 'Cilt Bakımı', 'price' => 249, 'compare_price' => 349],
            ['name' => 'Göz Makyaj Seti', 'category' => 'Göz Makyajı', 'price' => 399, 'compare_price' => 599],
            ['name' => 'Tırnak Oje Seti', 'category' => 'Tırnak Bakımı', 'price' => 199, 'compare_price' => 299],
            ['name' => 'Yüz Temizleme Seti', 'category' => 'Temizlik', 'price' => 349, 'compare_price' => 499],
            ['name' => 'Serum Vitamin C', 'category' => 'Serum', 'price' => 599, 'compare_price' => 899],
            ['name' => 'Maskara Seti', 'category' => 'Maskara', 'price' => 149, 'compare_price' => 219],
            ['name' => 'Fondöten Sıvı', 'category' => 'Fondöten', 'price' => 399, 'compare_price' => 599],
            ['name' => 'Allık Paleti', 'category' => 'Allık', 'price' => 299, 'compare_price' => 449],
            ['name' => 'Göz Kalemi Seti', 'category' => 'Göz Kalemi', 'price' => 199, 'compare_price' => 299],
            ['name' => 'Peeling Ürünü', 'category' => 'Cilt Bakımı', 'price' => 249, 'compare_price' => 349],
            ['name' => 'Tonik Yüz', 'category' => 'Tonik', 'price' => 199, 'compare_price' => 299],
            ['name' => 'Göz Kremi', 'category' => 'Göz Bakımı', 'price' => 349, 'compare_price' => 499],
            ['name' => 'Dudak Bakım Seti', 'category' => 'Dudak Bakımı', 'price' => 149, 'compare_price' => 219],
            ['name' => 'Makyaj Çantası', 'category' => 'Makyaj Aksesuar', 'price' => 299, 'compare_price' => 449],
        ],
        
        // Fatma Aydın - Kitap Dünyası
        'fatma@kitapdunyasi.com' => [
            ['name' => 'Roman Klasik Set', 'category' => 'Roman', 'price' => 299, 'compare_price' => 449],
            ['name' => 'Çocuk Hikaye Kitabı', 'category' => 'Çocuk Kitabı', 'price' => 49, 'compare_price' => 79],
            ['name' => 'Tarih Kitabı', 'category' => 'Tarih', 'price' => 199, 'compare_price' => 299],
            ['name' => 'Bilim Kurgu Roman', 'category' => 'Bilim Kurgu', 'price' => 149, 'compare_price' => 219],
            ['name' => 'Eğitim Kitabı', 'category' => 'Eğitim', 'price' => 249, 'compare_price' => 349],
            ['name' => 'Şiir Kitabı', 'category' => 'Şiir', 'price' => 99, 'compare_price' => 149],
            ['name' => 'Biyografi Kitabı', 'category' => 'Biyografi', 'price' => 179, 'compare_price' => 249],
            ['name' => 'Felsefe Kitabı', 'category' => 'Felsefe', 'price' => 199, 'compare_price' => 299],
            ['name' => 'Psikoloji Kitabı', 'category' => 'Psikoloji', 'price' => 219, 'compare_price' => 319],
            ['name' => 'Yemek Kitabı', 'category' => 'Yemek', 'price' => 149, 'compare_price' => 219],
            ['name' => 'Seyahat Kitabı', 'category' => 'Seyahat', 'price' => 179, 'compare_price' => 249],
            ['name' => 'Sanat Kitabı', 'category' => 'Sanat', 'price' => 299, 'compare_price' => 449],
            ['name' => 'Müzik Kitabı', 'category' => 'Müzik', 'price' => 199, 'compare_price' => 299],
            ['name' => 'Spor Kitabı', 'category' => 'Spor', 'price' => 149, 'compare_price' => 219],
            ['name' => 'Teknoloji Kitabı', 'category' => 'Teknoloji', 'price' => 219, 'compare_price' => 319],
            ['name' => 'Doğa Kitabı', 'category' => 'Doğa', 'price' => 179, 'compare_price' => 249],
            ['name' => 'Hukuk Kitabı', 'category' => 'Hukuk', 'price' => 249, 'compare_price' => 349],
            ['name' => 'Ekonomi Kitabı', 'category' => 'Ekonomi', 'price' => 199, 'compare_price' => 299],
            ['name' => 'Sağlık Kitabı', 'category' => 'Sağlık', 'price' => 179, 'compare_price' => 249],
            ['name' => 'Dil Öğrenme Kitabı', 'category' => 'Dil', 'price' => 149, 'compare_price' => 219],
        ],
        
        // Hasan Yurt - Spor 365
        'hasan@spor365.com' => [
            ['name' => 'Spor Ayakkabı Koşu', 'category' => 'Ayakkabı', 'price' => 1299, 'compare_price' => 1799],
            ['name' => 'Spor Kıyafet Takımı', 'category' => 'Spor Kıyafeti', 'price' => 499, 'compare_price' => 699],
            ['name' => 'Fitness Ağırlık Seti', 'category' => 'Fitness', 'price' => 1999, 'compare_price' => 2699],
            ['name' => 'Yoga Matı', 'category' => 'Yoga', 'price' => 299, 'compare_price' => 449],
            ['name' => 'Dumbbell Seti', 'category' => 'Fitness', 'price' => 899, 'compare_price' => 1299],
            ['name' => 'Spor Çantası', 'category' => 'Spor Aksesuar', 'price' => 399, 'compare_price' => 599],
            ['name' => 'Koşu Bandı', 'category' => 'Fitness', 'price' => 8999, 'compare_price' => 11999],
            ['name' => 'Bisiklet', 'category' => 'Bisiklet', 'price' => 2999, 'compare_price' => 3999],
            ['name' => 'Futbol Topu', 'category' => 'Futbol', 'price' => 199, 'compare_price' => 299],
            ['name' => 'Basketbol Topu', 'category' => 'Basketbol', 'price' => 249, 'compare_price' => 349],
            ['name' => 'Tenis Raketi', 'category' => 'Tenis', 'price' => 899, 'compare_price' => 1299],
            ['name' => 'Spor Saati', 'category' => 'Spor Saati', 'price' => 1999, 'compare_price' => 2699],
            ['name' => 'Spor İçeceği', 'category' => 'Spor Beslenme', 'price' => 49, 'compare_price' => 79],
            ['name' => 'Spor Şortu', 'category' => 'Spor Kıyafeti', 'price' => 199, 'compare_price' => 299],
            ['name' => 'Spor Tişörtü', 'category' => 'Spor Kıyafeti', 'price' => 149, 'compare_price' => 219],
            ['name' => 'Spor Şapkası', 'category' => 'Spor Aksesuar', 'price' => 99, 'compare_price' => 149],
            ['name' => 'Spor Terliği', 'category' => 'Ayakkabı', 'price' => 599, 'compare_price' => 899],
            ['name' => 'Spor Eldiveni', 'category' => 'Spor Aksesuar', 'price' => 149, 'compare_price' => 219],
            ['name' => 'Yüzme Gözlüğü', 'category' => 'Yüzme', 'price' => 199, 'compare_price' => 299],
            ['name' => 'Spor Çorabı', 'category' => 'Spor Aksesuar', 'price' => 49, 'compare_price' => 79],
        ],
        
        // Mehmet Kaya - Tekno Store
        'mehmet.kaya@teknostore.com' => [
            ['name' => 'Akıllı Telefon', 'category' => 'Cep Telefonu', 'price' => 15999, 'compare_price' => 19999],
            ['name' => 'Laptop 15.6"', 'category' => 'Laptop', 'price' => 12999, 'compare_price' => 16999],
            ['name' => 'Tablet 10"', 'category' => 'Tablet', 'price' => 4999, 'compare_price' => 6999],
            ['name' => 'Kulaklık Kablosuz', 'category' => 'Kulaklık', 'price' => 1999, 'compare_price' => 2699],
            ['name' => 'Akıllı Saat', 'category' => 'Akıllı Saat', 'price' => 2999, 'compare_price' => 3999],
            ['name' => 'Powerbank 20000mAh', 'category' => 'Powerbank', 'price' => 499, 'compare_price' => 699],
            ['name' => 'USB Kablo Seti', 'category' => 'Kablo', 'price' => 149, 'compare_price' => 219],
            ['name' => 'Telefon Kılıfı', 'category' => 'Telefon Aksesuar', 'price' => 199, 'compare_price' => 299],
            ['name' => 'Ekran Koruyucu', 'category' => 'Telefon Aksesuar', 'price' => 99, 'compare_price' => 149],
            ['name' => 'Kamera Aksiyon', 'category' => 'Kamera', 'price' => 2999, 'compare_price' => 3999],
            ['name' => 'Hoparlör Bluetooth', 'category' => 'Hoparlör', 'price' => 899, 'compare_price' => 1299],
            ['name' => 'Mouse Kablosuz', 'category' => 'Mouse', 'price' => 299, 'compare_price' => 449],
            ['name' => 'Klavye Mekanik', 'category' => 'Klavye', 'price' => 999, 'compare_price' => 1399],
            ['name' => 'Monitör 24"', 'category' => 'Monitör', 'price' => 2999, 'compare_price' => 3999],
            ['name' => 'Webcam HD', 'category' => 'Webcam', 'price' => 499, 'compare_price' => 699],
            ['name' => 'Hard Disk 1TB', 'category' => 'Hard Disk', 'price' => 1999, 'compare_price' => 2699],
            ['name' => 'SSD 512GB', 'category' => 'SSD', 'price' => 1299, 'compare_price' => 1799],
            ['name' => 'RAM 16GB', 'category' => 'RAM', 'price' => 899, 'compare_price' => 1299],
            ['name' => 'Router WiFi', 'category' => 'Router', 'price' => 699, 'compare_price' => 999],
            ['name' => 'Yazıcı Multifonksiyonel', 'category' => 'Yazıcı', 'price' => 2499, 'compare_price' => 3299],
        ],
        
        // Mustafa Şahin - Otomobil Dünyası
        'mustafa@otomobildunyasi.com' => [
            ['name' => 'Oto Lastik Seti', 'category' => 'Lastik', 'price' => 3999, 'compare_price' => 5299],
            ['name' => 'Oto Jant Seti', 'category' => 'Jant', 'price' => 5999, 'compare_price' => 7999],
            ['name' => 'Oto Akü', 'category' => 'Akü', 'price' => 1999, 'compare_price' => 2699],
            ['name' => 'Oto Boya', 'category' => 'Boya', 'price' => 299, 'compare_price' => 449],
            ['name' => 'Oto Filtre Seti', 'category' => 'Filtre', 'price' => 499, 'compare_price' => 699],
            ['name' => 'Oto Halı Takımı', 'category' => 'Oto Aksesuar', 'price' => 599, 'compare_price' => 899],
            ['name' => 'Oto Koltuk Kılıfı', 'category' => 'Oto Aksesuar', 'price' => 799, 'compare_price' => 1199],
            ['name' => 'Oto Direksiyon Kılıfı', 'category' => 'Oto Aksesuar', 'price' => 199, 'compare_price' => 299],
            ['name' => 'Oto Çocuk Koltuğu', 'category' => 'Oto Aksesuar', 'price' => 1999, 'compare_price' => 2699],
            ['name' => 'Oto Navigasyon', 'category' => 'Navigasyon', 'price' => 1499, 'compare_price' => 1999],
            ['name' => 'Oto Kamera', 'category' => 'Kamera', 'price' => 899, 'compare_price' => 1299],
            ['name' => 'Oto Park Sensörü', 'category' => 'Sensör', 'price' => 699, 'compare_price' => 999],
            ['name' => 'Oto Yağ Motor', 'category' => 'Yağ', 'price' => 299, 'compare_price' => 449],
            ['name' => 'Oto Fren Balata', 'category' => 'Fren', 'price' => 799, 'compare_price' => 1199],
            ['name' => 'Oto Ampul Seti', 'category' => 'Ampul', 'price' => 199, 'compare_price' => 299],
            ['name' => 'Oto Farlar', 'category' => 'Far', 'price' => 1499, 'compare_price' => 1999],
            ['name' => 'Oto Silecek Takımı', 'category' => 'Silecek', 'price' => 149, 'compare_price' => 219],
            ['name' => 'Oto Tampon', 'category' => 'Tampon', 'price' => 899, 'compare_price' => 1299],
            ['name' => 'Oto Kaporta Seti', 'category' => 'Kaporta', 'price' => 2999, 'compare_price' => 3999],
        ],
        
        // Selin Toprak - Pet Shop
        'selin@petshop.com' => [
            ['name' => 'Kedi Maması Premium', 'category' => 'Kedi Maması', 'price' => 299, 'compare_price' => 449],
            ['name' => 'Köpek Maması Premium', 'category' => 'Köpek Maması', 'price' => 399, 'compare_price' => 599],
            ['name' => 'Kedi Kumu', 'category' => 'Kedi Kumu', 'price' => 149, 'compare_price' => 219],
            ['name' => 'Kedi Oyuncak', 'category' => 'Kedi Oyuncak', 'price' => 99, 'compare_price' => 149],
            ['name' => 'Köpek Oyuncak', 'category' => 'Köpek Oyuncak', 'price' => 149, 'compare_price' => 219],
            ['name' => 'Kedi Tasma', 'category' => 'Tasma', 'price' => 199, 'compare_price' => 299],
            ['name' => 'Köpek Tasma', 'category' => 'Tasma', 'price' => 249, 'compare_price' => 349],
            ['name' => 'Kedi Yatağı', 'category' => 'Yatak', 'price' => 299, 'compare_price' => 449],
            ['name' => 'Köpek Yatağı', 'category' => 'Yatak', 'price' => 399, 'compare_price' => 599],
            ['name' => 'Kedi Taşıma Çantası', 'category' => 'Taşıma Çantası', 'price' => 499, 'compare_price' => 699],
            ['name' => 'Köpek Taşıma Çantası', 'category' => 'Taşıma Çantası', 'price' => 599, 'compare_price' => 899],
            ['name' => 'Kedi Tarak Seti', 'category' => 'Bakım', 'price' => 149, 'compare_price' => 219],
            ['name' => 'Köpek Fırça Seti', 'category' => 'Bakım', 'price' => 199, 'compare_price' => 299],
            ['name' => 'Kedi Mama Kabı', 'category' => 'Mama Kabı', 'price' => 99, 'compare_price' => 149],
            ['name' => 'Köpek Mama Kabı', 'category' => 'Mama Kabı', 'price' => 149, 'compare_price' => 219],
            ['name' => 'Kedi Vitamin Seti', 'category' => 'Vitamin', 'price' => 199, 'compare_price' => 299],
            ['name' => 'Köpek Vitamin Seti', 'category' => 'Vitamin', 'price' => 249, 'compare_price' => 349],
            ['name' => 'Kedi Tırmalama Tahtası', 'category' => 'Tırmalama', 'price' => 299, 'compare_price' => 449],
            ['name' => 'Köpek Eğitim Seti', 'category' => 'Eğitim', 'price' => 399, 'compare_price' => 599],
        ],
        
        // Zeynep Çelik - Moda Evi
        'zeynep@modaevi.com' => [
            ['name' => 'Kadın Elbise Yaz', 'category' => 'Elbise', 'price' => 599, 'compare_price' => 899],
            ['name' => 'Kadın Pantolon', 'category' => 'Pantolon', 'price' => 399, 'compare_price' => 599],
            ['name' => 'Kadın Gömlek', 'category' => 'Gömlek', 'price' => 299, 'compare_price' => 449],
            ['name' => 'Kadın Ceket', 'category' => 'Ceket', 'price' => 899, 'compare_price' => 1299],
            ['name' => 'Kadın Ayakkabı', 'category' => 'Ayakkabı', 'price' => 799, 'compare_price' => 1199],
            ['name' => 'Kadın Çanta', 'category' => 'Çanta', 'price' => 599, 'compare_price' => 899],
            ['name' => 'Kadın Takı Seti', 'category' => 'Takı', 'price' => 299, 'compare_price' => 449],
            ['name' => 'Kadın Şal', 'category' => 'Aksesuar', 'price' => 199, 'compare_price' => 299],
            ['name' => 'Kadın Şapka', 'category' => 'Şapka', 'price' => 149, 'compare_price' => 219],
            ['name' => 'Kadın Gözlük', 'category' => 'Gözlük', 'price' => 399, 'compare_price' => 599],
            ['name' => 'Kadın Mont', 'category' => 'Mont', 'price' => 1299, 'compare_price' => 1799],
            ['name' => 'Kadın Etek', 'category' => 'Etek', 'price' => 299, 'compare_price' => 449],
            ['name' => 'Kadın Sweatshirt', 'category' => 'Sweatshirt', 'price' => 399, 'compare_price' => 599],
            ['name' => 'Kadın Tişört', 'category' => 'Tişört', 'price' => 199, 'compare_price' => 299],
            ['name' => 'Kadın Şort', 'category' => 'Şort', 'price' => 249, 'compare_price' => 349],
            ['name' => 'Kadın Tayt', 'category' => 'Tayt', 'price' => 299, 'compare_price' => 449],
            ['name' => 'Kadın Yelek', 'category' => 'Yelek', 'price' => 399, 'compare_price' => 599],
            ['name' => 'Kadın Kemer', 'category' => 'Kemer', 'price' => 199, 'compare_price' => 299],
            ['name' => 'Kadın Çorap Seti', 'category' => 'Çorap', 'price' => 49, 'compare_price' => 79],
            ['name' => 'Kadın İç Giyim Seti', 'category' => 'İç Giyim', 'price' => 299, 'compare_price' => 449],
        ],
    ];

    public function run()
    {
        $this->command->info('Satıcılara örnek ürünler ekleniyor...');
        
        // Tüm satıcıları al
        $vendors = DB::connection('products_db')
            ->table('vendors')
            ->join('users_db.users', 'vendors.user_id', '=', 'users.id')
            ->select('vendors.id as vendor_id', 'vendors.business_name', 'users.email')
            ->get();
        
        if ($vendors->isEmpty()) {
            $this->command->error('Hiç satıcı bulunamadı!');
            return;
        }

        $this->command->info("Toplam {$vendors->count()} satıcı bulundu.");

        $totalProducts = 0;

        foreach ($vendors as $vendor) {
            $email = $vendor->email;
            $vendorId = $vendor->vendor_id;
            $businessName = $vendor->business_name;
            
            // Bu satıcı için ürün listesini al
            $products = $this->vendorProducts[$email] ?? null;
            
            if (!$products) {
                $this->command->warn("  ⚠ {$businessName} için ürün tanımı bulunamadı, atlanıyor...");
                continue;
            }

            $this->command->info("  📦 {$businessName} için ürünler ekleniyor...");
            
            foreach ($products as $productData) {
                try {
                    // Kategori bul
                    $category = $this->findCategory($productData['category']);
                    
                    if (!$category) {
                        $this->command->warn("    ⚠ Kategori bulunamadı: {$productData['category']}");
                        // İlk aktif kategoriyi al
                        $category = DB::connection('products_db')
                            ->table('categories')
                            ->where('is_active', 1)
                            ->first();
                    }
                    
                    if (!$category) {
                        $this->command->error("    ❌ Hiç aktif kategori bulunamadı!");
                        continue;
                    }
                    
                    // Ürün açıklaması oluştur
                    $description = $this->generateDescription($productData['name'], $productData['category']);
                    
                    // SKU oluştur
                    $sku = $this->generateSku($productData['name'], $vendorId);
                    
                    // Resim URL'i oluştur (placeholder, gerçekçi ürün resimleri için)
                    $imageUrl = $this->getImageUrl($productData['category'], $productData['name']);
                    
                    // Ürün oluştur
                    $product = DB::connection('products_db')->table('products')->insertGetId([
                        'vendor_id' => $vendorId,
                        'category_id' => $category->id,
                        'name' => $productData['name'],
                        'slug' => Str::slug($productData['name'] . ' ' . $vendorId . ' ' . time()) . '-' . rand(1000, 9999),
                        'description' => $description,
                        'short_description' => Str::limit($description, 150),
                        'sku' => $sku,
                        'barcode' => '869' . str_pad(rand(0, 9999999999), 10, '0', STR_PAD_LEFT),
                        'price' => $productData['price'],
                        'compare_price' => $productData['compare_price'],
                        'cost_price' => round($productData['price'] * 0.65, 2),
                        'vat_rate' => 20,
                        'currency' => 'TRY',
                        'stock_quantity' => rand(15, 150),
                        'min_stock_level' => 5,
                        'stock_status' => 'in_stock',
                        'track_quantity' => true,
                        'allow_backorder' => false,
                        'weight' => round(rand(100, 5000) / 100, 2),
                        'length' => round(rand(10, 60), 2),
                        'width' => round(rand(10, 50), 2),
                        'height' => round(rand(5, 40), 2),
                        'main_image' => $imageUrl,
                        'gallery' => json_encode([$imageUrl]),
                        'attributes' => json_encode([]),
                        'variants' => json_encode([]),
                        'is_active' => true,
                        'is_featured' => rand(0, 3) == 0, // %25 ihtimalle featured
                        'is_digital' => false,
                        'requires_shipping' => true,
                        'rating' => round(rand(35, 50) / 10, 1), // 3.5 - 5.0
                        'review_count' => rand(5, 300),
                        'view_count' => rand(50, 2000),
                        'sale_count' => rand(2, 150),
                        'admin_approved' => true,
                        'admin_approved_at' => now(),
                        'admin_rejected' => false,
                        'published_at' => now(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    
                    $totalProducts++;
                    $this->command->info("    ✓ {$productData['name']}");
                    
                } catch (\Exception $e) {
                    $this->command->error("    ❌ Hata: {$productData['name']} - {$e->getMessage()}");
                }
            }
        }

        $this->command->info("");
        $this->command->info("✅ Toplam {$totalProducts} ürün başarıyla eklendi!");
    }
    
    private function findCategory($categoryName)
    {
        // Kategori adına göre arama yap
        $category = DB::connection('products_db')
            ->table('categories')
            ->where('is_active', 1)
            ->where(function($query) use ($categoryName) {
                $query->where('name', 'like', "%{$categoryName}%")
                      ->orWhere('slug', 'like', "%" . Str::slug($categoryName) . "%");
            })
            ->first();
        
        return $category;
    }
    
    private function generateDescription($productName, $category)
    {
        $descriptions = [
            'Kaliteli malzemelerden üretilmiş, dayanıklı ve kullanışlı bir üründür.',
            'Modern tasarımı ile evinize şıklık katacak, fonksiyonel bir üründür.',
            'Yüksek kalite standartlarında üretilmiş, uzun ömürlü bir üründür.',
            'Kullanıcı dostu tasarımı ile günlük hayatınızı kolaylaştıracak bir üründür.',
            'Premium kalitede, detaylı işçilik ile üretilmiş özel bir üründür.',
            'Pratik kullanımı ve şık görünümü ile dikkat çeken bir üründür.',
            'Sağlam yapısı ve ergonomik tasarımı ile konforlu bir kullanım sunar.',
            'Çevre dostu malzemelerden üretilmiş, güvenli ve sağlıklı bir üründür.',
        ];
        
        $baseDesc = $descriptions[array_rand($descriptions)];
        
        return "{$productName} - {$category} kategorisinde yer alan bu ürün, {$baseDesc} Ürünümüz hakkında detaylı bilgi için bizimle iletişime geçebilirsiniz. Hızlı kargo ve güvenli ödeme seçenekleri ile kapınıza kadar geliyor.";
    }
    
    private function generateSku($productName, $vendorId)
    {
        $prefix = strtoupper(substr(preg_replace('/[^a-z0-9]/i', '', $productName), 0, 6));
        $vendorCode = strtoupper(substr($vendorId, 0, 3));
        $random = strtoupper(Str::random(4));
        
        return "{$prefix}-{$vendorCode}-{$random}";
    }
    
    private function getImageUrl($category, $productName)
    {
        // Unsplash API kullanarak gerçekçi ürün resimleri
        $categoryKeywords = [
            'Halı' => 'rug',
            'Koltuk' => 'sofa',
            'Masa' => 'table',
            'Yatak' => 'bed',
            'Aydınlatma' => 'lamp',
            'Perde' => 'curtain',
            'Kitaplık' => 'bookshelf',
            'TV' => 'tv',
            'Mutfak' => 'kitchen',
            'Banyo' => 'bathroom',
            'Bahçe' => 'garden',
            'Dekorasyon' => 'decoration',
            'Ayna' => 'mirror',
            'Sehpa' => 'coffee table',
            'Bebek' => 'baby',
            'Oyuncak' => 'toy',
            'Kozmetik' => 'cosmetics',
            'Cilt' => 'skincare',
            'Makyaj' => 'makeup',
            'Parfüm' => 'perfume',
            'Kitap' => 'book',
            'Spor' => 'sport',
            'Ayakkabı' => 'shoes',
            'Fitness' => 'fitness',
            'Telefon' => 'phone',
            'Laptop' => 'laptop',
            'Tablet' => 'tablet',
            'Kulaklık' => 'headphones',
            'Oto' => 'car',
            'Kedi' => 'cat',
            'Köpek' => 'dog',
            'Elbise' => 'dress',
            'Pantolon' => 'pants',
            'Gömlek' => 'shirt',
            'Ceket' => 'jacket',
        ];
        
        $keyword = $category;
        foreach ($categoryKeywords as $cat => $kw) {
            if (stripos($category, $cat) !== false) {
                $keyword = $kw;
                break;
            }
        }
        
        // Unsplash'tan rastgele ama uygun resim
        $unsplashId = rand(1, 1000);
        return "https://images.unsplash.com/photo-{$unsplashId}?w=800&h=800&fit=crop&auto=format";
    }
}



















