<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class ComprehensiveCategorySeeder extends Seeder
{
    public function run()
    {
        // Önce tüm kategorileri temizle
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Category::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->command->info('🚀 Kapsamlı kategori seeder başlatılıyor...');

        // Ana kategoriler
        $mainCategories = [
            'Kadın' => [
                'description' => 'Kadın giyim, ayakkabı ve aksesuar ürünleri',
                'subcategories' => [
                    'Giyim' => [
                        'Elbise', 'Bluz', 'Gömlek', 'T-shirt', 'Pantolon', 'Jean', 'Etek', 'Şort', 
                        'Ceket', 'Mont', 'Kazak', 'Hırka', 'Sweatshirt', 'Kapri', 'Tayt', 'Tunik',
                        'Blazer', 'Trençkot', 'Kaban', 'Yelek', 'Kot Pantolon', 'Kot Ceket', 'Kot Şort',
                        'Bodysuit', 'Jumpsuit', 'Romper', 'Midye Etek', 'Midi Etek', 'Maxi Etek',
                        'Mini Etek', 'Pencil Etek', 'A-line Etek', 'Pleated Etek', 'Wrap Etek'
                    ],
                    'Ayakkabı' => [
                        'Spor Ayakkabı', 'Topuklu Ayakkabı', 'Düz Ayakkabı', 'Bot', 'Çizme', 'Sandalet', 
                        'Terlik', 'Loafer', 'Oxford', 'Ballerina', 'Mocassin', 'Sneaker', 'Platform',
                        'Wedge', 'Stiletto', 'Kitten Heel', 'Block Heel', 'Ankle Boot', 'Knee High Boot',
                        'Over The Knee Boot', 'Chelsea Boot', 'Ankle Strap', 'Mary Jane', 'Peep Toe',
                        'Pointed Toe', 'Round Toe', 'Square Toe', 'Slip On', 'Lace Up', 'Velcro'
                    ],
                    'Çanta' => [
                        'El Çantası', 'Omuz Çantası', 'Sırt Çantası', 'Cüzdan', 'Küçük Çanta', 'Valiz', 
                        'Bavul', 'Clutch', 'Crossbody', 'Hobo', 'Tote', 'Satchel', 'Messenger',
                        'Backpack', 'Duffel', 'Weekend', 'Travel', 'Beach', 'Evening', 'Work',
                        'Casual', 'Formal', 'Leather', 'Canvas', 'Nylon', 'Suede', 'Patent'
                    ],
                    'Aksesuar' => [
                        'Saat', 'Gözlük', 'Takı', 'Kemer', 'Şapka', 'Şal', 'Eşarp', 'Kolye', 'Küpe',
                        'Bilezik', 'Yüzük', 'Broş', 'Tokka', 'Fular', 'Kravat', 'Papyon', 'Çorap',
                        'Tayt', 'İç Çamaşırı', 'Sütyen', 'Pijama', 'Gecelik', 'Korse', 'Body',
                        'Bikini', 'Mayo', 'Plaj Giyimi', 'Ev Giyimi', 'Loungewear', 'Sleepwear'
                    ],
                    'Mücevher' => [
                        'Altın Takı', 'Gümüş Takı', 'Elmas Takı', 'Pırlanta', 'Yakut', 'Zümrüt', 'Safir',
                        'İnci', 'Opal', 'Ametist', 'Topaz', 'Garnet', 'Turmalin', 'Akik', 'Kuvars',
                        'Lal Taşı', 'Kehribar', 'Sedef', 'Mercan', 'Fosfor', 'Kristal', 'Swarovski'
                    ],
                    'İç Giyim' => [
                        'Sütyen', 'İç Çamaşırı', 'Pijama', 'Gecelik', 'Korse', 'Body', 'Bodysuit',
                        'Tank Top', 'Camisole', 'Chemise', 'Babydoll', 'Teddy', 'Bustier', 'Corset',
                        'Girdle', 'Shapewear', 'Slip', 'Petticoat', 'Camisole', 'Tankini', 'Bandeau'
                    ]
                ]
            ],
            'Erkek' => [
                'description' => 'Erkek giyim, ayakkabı ve aksesuar ürünleri',
                'subcategories' => [
                    'Giyim' => [
                        'Gömlek', 'T-shirt', 'Polo', 'Pantolon', 'Jean', 'Şort', 'Ceket', 'Mont', 
                        'Kazak', 'Hırka', 'Sweatshirt', 'Takım Elbise', 'Blazer', 'Yelek', 'Trençkot',
                        'Kaban', 'Kot Pantolon', 'Kot Ceket', 'Kot Şort', 'Chino', 'Cargo', 'Dress Pant',
                        'Suit Pant', 'Trouser', 'Jogger', 'Sweatpant', 'Track Pant', 'Cargo Short',
                        'Dress Short', 'Swim Short', 'Board Short', 'Bermuda', 'Cargo Short'
                    ],
                    'Ayakkabı' => [
                        'Spor Ayakkabı', 'Klasik Ayakkabı', 'Bot', 'Çizme', 'Sandalet', 'Terlik', 
                        'Loafer', 'Oxford', 'Derby', 'Brogue', 'Monk Strap', 'Sneaker', 'Running',
                        'Basketball', 'Tennis', 'Golf', 'Hiking', 'Work Boot', 'Dress Boot', 'Chelsea',
                        'Chukka', 'Desert Boot', 'Combat Boot', 'Motorcycle Boot', 'Snow Boot',
                        'Rain Boot', 'Slip On', 'Lace Up', 'Velcro', 'Elastic', 'Buckle'
                    ],
                    'Aksesuar' => [
                        'Saat', 'Gözlük', 'Kemer', 'Şapka', 'Kravat', 'Papyon', 'Çorap', 'İç Çamaşırı',
                        'Pijama', 'Atlet', 'Boxer', 'Brief', 'Tank Top', 'Undershirt', 'Thermal',
                        'Base Layer', 'Compression', 'Sleeveless', 'Muscle', 'A-shirt', 'Wife Beater',
                        'Vest', 'Sleeveless', 'Tank', 'Muscle', 'A-shirt', 'Wife Beater', 'Vest'
                    ],
                    'İç Giyim' => [
                        'İç Çamaşırı', 'Pijama', 'Atlet', 'Boxer', 'Brief', 'Tank Top', 'Undershirt',
                        'Thermal', 'Base Layer', 'Compression', 'Sleeveless', 'Muscle', 'A-shirt',
                        'Wife Beater', 'Vest', 'Sleeveless', 'Tank', 'Muscle', 'A-shirt', 'Wife Beater'
                    ]
                ]
            ],
            'Anne & Çocuk' => [
                'description' => 'Bebek ve çocuk ürünleri',
                'subcategories' => [
                    'Bebek Giyim' => [
                        'Bebek Tulumu', 'Bebek Body', 'Bebek Pantolonu', 'Bebek Elbisesi', 'Bebek Kazak', 
                        'Bebek Mont', 'Bebek T-shirt', 'Bebek Şort', 'Bebek Etek', 'Bebek Ceket',
                        'Bebek Hırka', 'Bebek Sweatshirt', 'Bebek Kapri', 'Bebek Tayt', 'Bebek Tunik',
                        'Bebek Blazer', 'Bebek Trençkot', 'Bebek Kaban', 'Bebek Yelek', 'Bebek Kot Pantolon',
                        'Bebek Kot Ceket', 'Bebek Kot Şort', 'Bebek Chino', 'Bebek Cargo', 'Bebek Dress Pant'
                    ],
                    'Çocuk Giyim' => [
                        'Çocuk T-shirt', 'Çocuk Pantolon', 'Çocuk Elbise', 'Çocuk Mont', 'Çocuk Kazak',
                        'Çocuk Ceket', 'Çocuk Hırka', 'Çocuk Sweatshirt', 'Çocuk Kapri', 'Çocuk Tayt',
                        'Çocuk Tunik', 'Çocuk Blazer', 'Çocuk Trençkot', 'Çocuk Kaban', 'Çocuk Yelek',
                        'Çocuk Kot Pantolon', 'Çocuk Kot Ceket', 'Çocuk Kot Şort', 'Çocuk Chino', 'Çocuk Cargo'
                    ],
                    'Bebek Bakım' => [
                        'Bebek Bezi', 'Bebek Şampuanı', 'Bebek Kremi', 'Bebek Pudrası', 'Bebek Losyonu',
                        'Bebek Yağı', 'Bebek Sabunu', 'Bebek Temizleme Mendili', 'Bebek Bakım Seti',
                        'Bebek Masaj Yağı', 'Bebek Güneş Kremi', 'Bebek Nemlendirici', 'Bebek Tonik',
                        'Bebek Serum', 'Bebek Anti-aging', 'Bebek Göz Kremi', 'Bebek Dudak Kremi'
                    ],
                    'Bebek Beslenme' => [
                        'Biberon', 'Emzik', 'Bebek Maması', 'Bebek Çayı', 'Bebek Bisküvisi', 'Bebek Püresi',
                        'Bebek Meyve Suyu', 'Bebek Sütü', 'Bebek Formülü', 'Bebek Tahılı', 'Bebek Çorba',
                        'Bebek Atıştırmalık', 'Bebek Kurabiye', 'Bebek Pasta', 'Bebek Dondurma'
                    ],
                    'Oyuncak' => [
                        'Bebek Oyuncakları', 'Eğitici Oyuncaklar', 'Peluş Oyuncaklar', 'Araç Oyuncakları', 
                        'Puzzle', 'Blok Oyuncakları', 'Müzik Aletleri', 'Sanat Malzemeleri', 'Oyun Setleri',
                        'Eğitici Kartlar', 'Eğitici Kitaplar', 'Eğitici Videolar', 'Eğitici CD\'ler',
                        'Eğitici DVD\'ler', 'Eğitici Oyunlar', 'Eğitici Uygulamalar', 'Eğitici Web Siteleri'
                    ],
                    'Bebek Odası' => [
                        'Bebek Beşiği', 'Bebek Yatağı', 'Bebek Arabası', 'Bebek Koltuğu', 'Bebek Odası Dekorasyonu',
                        'Bebek Odası Mobilyası', 'Bebek Odası Aydınlatması', 'Bebek Odası Halısı',
                        'Bebek Odası Perdesi', 'Bebek Odası Aynası', 'Bebek Odası Rafı', 'Bebek Odası Dolabı'
                    ]
                ]
            ],
            'Ev & Mobilya' => [
                'description' => 'Ev dekorasyon ve mobilya ürünleri',
                'subcategories' => [
                    'Oturma Grubu' => [
                        'Koltuk Takımı', 'Kanepe', 'Koltuk', 'Sandalyeler', 'Masa', 'Sehpa', 'Koltuk Takımı',
                        'Kanepe Takımı', 'Koltuk Takımı', 'Sandalyeler', 'Masa', 'Sehpa', 'Koltuk Takımı',
                        'Kanepe Takımı', 'Koltuk Takımı', 'Sandalyeler', 'Masa', 'Sehpa', 'Koltuk Takımı'
                    ],
                    'Yatak Odası' => [
                        'Yatak', 'Yatak Odası Takımı', 'Gardırop', 'Komodin', 'Makyaj Masası', 'Yatak Odası Dolabı',
                        'Yatak Odası Komodini', 'Yatak Odası Aynası', 'Yatak Odası Lambası', 'Yatak Odası Halısı',
                        'Yatak Odası Perdesi', 'Yatak Odası Dekorasyonu', 'Yatak Odası Mobilyası'
                    ],
                    'Mutfak' => [
                        'Mutfak Dolabı', 'Mutfak Masası', 'Mutfak Sandalyesi', 'Tezgah', 'Bulaşık Makinesi',
                        'Mutfak Rafı', 'Mutfak Dolabı', 'Mutfak Masası', 'Mutfak Sandalyesi', 'Tezgah',
                        'Bulaşık Makinesi', 'Mutfak Rafı', 'Mutfak Dolabı', 'Mutfak Masası', 'Mutfak Sandalyesi'
                    ],
                    'Banyo' => [
                        'Banyo Dolabı', 'Lavabo', 'Klozet', 'Banyo Aynası', 'Banyo Aksesuarları', 'Banyo Rafı',
                        'Banyo Dolabı', 'Lavabo', 'Klozet', 'Banyo Aynası', 'Banyo Aksesuarları', 'Banyo Rafı'
                    ],
                    'Dekorasyon' => [
                        'Tablo', 'Vazo', 'Mum', 'Halı', 'Perde', 'Ayna', 'Dekoratif Objeler', 'Dekoratif Aydınlatma',
                        'Dekoratif Yastık', 'Dekoratif Örtü', 'Dekoratif Masa Örtüsü', 'Dekoratif Duvar Kağıdı'
                    ],
                    'Bahçe' => [
                        'Bahçe Mobilyası', 'Bahçe Dekorasyonu', 'Bahçe Aletleri', 'Saksı', 'Bahçe Işıkları',
                        'Bahçe Çitleri', 'Bahçe Kapıları', 'Bahçe Kapıları', 'Bahçe Kapıları', 'Bahçe Kapıları'
                    ]
                ]
            ],
            'Süpermarket' => [
                'description' => 'Gıda ve günlük ihtiyaç ürünleri',
                'subcategories' => [
                    'Gıda' => [
                        'Et & Tavuk', 'Balık', 'Süt & Süt Ürünleri', 'Ekmek & Pastane', 'Meyve & Sebze', 
                        'Konserve', 'Dondurulmuş Gıda', 'Tahıl & Bakliyat', 'Un & Unlu Mamuller', 'Şeker & Çikolata',
                        'Bisküvi & Kurabiye', 'Kraker & Cips', 'Kuruyemiş', 'Kuru Meyve', 'Reçel & Marmelat',
                        'Bal & Pekmez', 'Zeytin & Zeytinyağı', 'Sirke & Sos', 'Baharat & Çeşni', 'Çay & Kahve'
                    ],
                    'İçecek' => [
                        'Su', 'Gazlı İçecek', 'Meyve Suyu', 'Çay', 'Kahve', 'Alkollü İçecek', 'Enerji İçeceği',
                        'Spor İçeceği', 'Bitki Çayı', 'Yeşil Çay', 'Siyah Çay', 'Beyaz Çay', 'Oolong Çay',
                        'Pu-erh Çay', 'Rooibos Çay', 'Hibiskus Çay', 'Papatya Çay', 'Nane Çay', 'Ihlamur Çay'
                    ],
                    'Temizlik' => [
                        'Çamaşır Deterjanı', 'Bulaşık Deterjanı', 'Yüzey Temizleyici', 'Tuvalet Temizleyici', 
                        'Sprey', 'Çamaşır Yumuşatıcısı', 'Çamaşır Ağartıcısı', 'Çamaşır Suyu', 'Temizlik Bezi',
                        'Temizlik Fırçası', 'Temizlik Eldiveni', 'Temizlik Kovası', 'Temizlik Sepeti'
                    ],
                    'Kişisel Bakım' => [
                        'Şampuan', 'Sabun', 'Diş Macunu', 'Deodorant', 'Krem', 'Losyon', 'Temizleme Jeli',
                        'Tonik', 'Serum', 'Güneş Kremi', 'Anti-aging', 'Göz Kremi', 'Dudak Kremi', 'El Kremi',
                        'Ayak Kremi', 'Vücut Kremi', 'Yüz Kremi', 'Nemlendirici', 'Temizleyici', 'Peeling'
                    ],
                    'Bebek & Çocuk' => [
                        'Bebek Bezi', 'Bebek Maması', 'Çocuk Şampuanı', 'Bebek Kremi', 'Bebek Sabunu',
                        'Bebek Losyonu', 'Bebek Yağı', 'Bebek Pudrası', 'Bebek Temizleme Mendili', 'Bebek Bakım Seti'
                    ],
                    'Ev & Yaşam' => [
                        'Tuvalet Kağıdı', 'Kağıt Havlu', 'Çöp Torbası', 'Bulaşık Süngeri', 'Mutfak Bezi',
                        'Banyo Bezi', 'Yatak Odası Bezi', 'Salon Bezi', 'Mutfak Bezi', 'Banyo Bezi'
                    ]
                ]
            ],
            'Kozmetik' => [
                'description' => 'Makyaj, cilt bakımı ve kişisel bakım ürünleri',
                'subcategories' => [
                    'Makyaj' => [
                        'Fondöten', 'Ruj', 'Göz Kalemi', 'Maskara', 'Allık', 'Far', 'Oje', 'Göz Farları',
                        'Göz Kalemleri', 'Göz Maskaraları', 'Göz Farları', 'Göz Kalemleri', 'Göz Maskaraları',
                        'Göz Farları', 'Göz Kalemleri', 'Göz Maskaraları', 'Göz Farları', 'Göz Kalemleri'
                    ],
                    'Cilt Bakımı' => [
                        'Nemlendirici', 'Temizleyici', 'Tonik', 'Serum', 'Güneş Kremi', 'Anti-aging',
                        'Göz Kremi', 'Dudak Kremi', 'El Kremi', 'Ayak Kremi', 'Vücut Kremi', 'Yüz Kremi',
                        'Peeling', 'Maske', 'Temizleme Jeli', 'Temizleme Köpüğü', 'Temizleme Sütü'
                    ],
                    'Saç Bakımı' => [
                        'Şampuan', 'Saç Kremi', 'Saç Boyası', 'Saç Spreyi', 'Saç Maskesi', 'Saç Yağı',
                        'Saç Serumu', 'Saç Tonik', 'Saç Bakım Seti', 'Saç Bakım Ürünleri', 'Saç Bakım Seti'
                    ],
                    'Parfüm' => [
                        'Kadın Parfümü', 'Erkek Parfümü', 'Unisex Parfüm', 'Deodorant', 'Vücut Spreyi',
                        'Parfüm Seti', 'Parfüm Örnekleri', 'Parfüm Testi', 'Parfüm Danışmanlığı'
                    ],
                    'Kişisel Bakım' => [
                        'Epilasyon', 'Tıraş', 'Manikür', 'Pedikür', 'Vücut Bakımı', 'El Bakımı', 'Ayak Bakımı',
                        'Yüz Bakımı', 'Vücut Bakımı', 'El Bakımı', 'Ayak Bakımı', 'Yüz Bakımı', 'Vücut Bakımı'
                    ]
                ]
            ],
            'Ayakkabı & Çanta' => [
                'description' => 'Kadın, erkek ve çocuk ayakkabı ve çanta',
                'subcategories' => [
                    'Kadın Ayakkabı' => [
                        'Topuklu Ayakkabı', 'Düz Ayakkabı', 'Spor Ayakkabı', 'Bot', 'Çizme', 'Sandalet', 
                        'Terlik', 'Loafer', 'Oxford', 'Ballerina', 'Mocassin', 'Sneaker', 'Platform',
                        'Wedge', 'Stiletto', 'Kitten Heel', 'Block Heel', 'Ankle Boot', 'Knee High Boot'
                    ],
                    'Erkek Ayakkabı' => [
                        'Klasik Ayakkabı', 'Spor Ayakkabı', 'Bot', 'Çizme', 'Sandalet', 'Terlik', 'Loafer',
                        'Oxford', 'Derby', 'Brogue', 'Monk Strap', 'Sneaker', 'Running', 'Basketball'
                    ],
                    'Çocuk Ayakkabı' => [
                        'Bebek Ayakkabı', 'Çocuk Spor Ayakkabı', 'Çocuk Bot', 'Çocuk Sandalet', 'Çocuk Terlik',
                        'Çocuk Loafer', 'Çocuk Oxford', 'Çocuk Derby', 'Çocuk Brogue', 'Çocuk Monk Strap'
                    ],
                    'Çanta' => [
                        'El Çantası', 'Omuz Çantası', 'Sırt Çantası', 'Cüzdan', 'Valiz', 'Bavul', 'Clutch',
                        'Crossbody', 'Hobo', 'Tote', 'Satchel', 'Messenger', 'Backpack', 'Duffel'
                    ],
                    'Aksesuar' => [
                        'Kemer', 'Şapka', 'Gözlük', 'Saat', 'Takı', 'Kolye', 'Küpe', 'Bilezik', 'Yüzük',
                        'Broş', 'Tokka', 'Fular', 'Kravat', 'Papyon', 'Çorap', 'Tayt', 'İç Çamaşırı'
                    ]
                ]
            ],
            'Spor & Outdoor' => [
                'description' => 'Spor giyim, fitness ve outdoor ürünleri',
                'subcategories' => [
                    'Spor Giyim' => [
                        'Spor T-shirt', 'Spor Şort', 'Spor Pantolon', 'Spor Ayakkabı', 'Spor Çorap', 'Spor Atlet',
                        'Spor Sweatshirt', 'Spor Hırka', 'Spor Ceket', 'Spor Mont', 'Spor Kazak', 'Spor Kapri'
                    ],
                    'Fitness' => [
                        'Dambıl', 'Halter', 'Koşu Bandı', 'Bisiklet', 'Yoga Matı', 'Fitness Topu', 'Fitness Seti',
                        'Fitness Aletleri', 'Fitness Ekipmanları', 'Fitness Malzemeleri', 'Fitness Ürünleri'
                    ],
                    'Outdoor' => [
                        'Çadır', 'Uyku Tulumu', 'Sırt Çantası', 'Kamp Malzemeleri', 'Dağcılık', 'Balıkçılık',
                        'Outdoor Giyim', 'Outdoor Ayakkabı', 'Outdoor Aksesuarlar', 'Outdoor Ekipmanlar'
                    ],
                    'Takım Sporları' => [
                        'Futbol', 'Basketbol', 'Voleybol', 'Tenis', 'Badminton', 'Masa Tenisi', 'Hentbol',
                        'Rugby', 'Amerikan Futbolu', 'Beyzbol', 'Softbol', 'Kriket', 'Hokey', 'Buz Hokeyi'
                    ],
                    'Su Sporları' => [
                        'Yüzme', 'Dalış', 'Sörf', 'Kano', 'Kürek', 'Su Kayağı', 'Wakeboard', 'Kitesurf',
                        'Windsurf', 'Yelken', 'Balıkçılık', 'Su Sporları Giyim', 'Su Sporları Ekipmanları'
                    ]
                ]
            ],
            'Kitap & Kırtasiye & Hobi' => [
                'description' => 'Kitap, kırtasiye ve hobi ürünleri',
                'subcategories' => [
                    'Kitap' => [
                        'Roman', 'Hikaye', 'Şiir', 'Bilim Kurgu', 'Tarih', 'Biyografi', 'Çocuk Kitabı',
                        'Eğitim Kitabı', 'Ders Kitabı', 'Sözlük', 'Atlas', 'Ansiklopedi', 'Test Kitabı',
                        'Yardımcı Kitap', 'Referans Kitabı', 'Ansiklopedi', 'Sözlük', 'Atlas', 'Harita'
                    ],
                    'Kırtasiye' => [
                        'Kalem', 'Defter', 'Silgi', 'Cetvel', 'Makas', 'Yapıştırıcı', 'Zımba', 'Dosya',
                        'Klasör', 'Zımba', 'Delgeç', 'Hesap Makinesi', 'Telefon', 'Kırtasiye Seti'
                    ],
                    'Ofis Malzemeleri' => [
                        'Dosya', 'Klasör', 'Zımba', 'Delgeç', 'Hesap Makinesi', 'Telefon', 'Ofis Seti',
                        'Ofis Malzemeleri', 'Ofis Ekipmanları', 'Ofis Ürünleri', 'Ofis Aksesuarları'
                    ],
                    'Hobi' => [
                        'Model Yapımı', 'El Sanatları', 'Resim', 'Müzik', 'Bahçıvanlık', 'Koleksiyon',
                        'Hobi Malzemeleri', 'Hobi Ekipmanları', 'Hobi Ürünleri', 'Hobi Aksesuarları'
                    ],
                    'Eğitim' => [
                        'Ders Kitabı', 'Sözlük', 'Atlas', 'Ansiklopedi', 'Test Kitabı', 'Yardımcı Kitap',
                        'Referans Kitabı', 'Eğitim Seti', 'Eğitim Malzemeleri', 'Eğitim Ekipmanları'
                    ]
                ]
            ],
            'Elektronik' => [
                'description' => 'Elektronik ürünler ve teknoloji aksesuarları',
                'subcategories' => [
                    'Cep Telefonu & Aksesuarları' => [
                        'Akıllı Telefon', 'Tuşlu Telefon', 'Yenilenmiş Telefon', 'Telefon Kılıfı', 'Ekran Koruyucu',
                        'Şarj Cihazı', 'Kablosuz Şarj', 'Powerbank', 'Araç İçi Telefon Tutucu', 'Kulaklık'
                    ],
                    'Bilgisayar & Tablet' => [
                        'Laptop', 'Masaüstü', 'Tablet', 'Monitör', 'Anakart', 'İşlemci', 'Ekran Kartı',
                        'RAM', 'SSD', 'HDD', 'Güç Kaynağı', 'Kasa', 'Soğutucu', 'Fan', 'Klavye', 'Mouse'
                    ],
                    'TV, Görüntü & Ses Sistemleri' => [
                        'LED TV', 'OLED TV', 'QLED TV', 'Akıllı TV', 'Projeksiyon', 'Uydu Alıcı', 'Soundbar',
                        'Ev Sinema Sistemi', 'Bluetooth Hoparlör', 'Kulaklık', 'Mikrofon', 'Amfi'
                    ],
                    'Beyaz Eşya & Elektrikli Ev Aletleri' => [
                        'Buzdolabı', 'Çamaşır Makinesi', 'Kurutma Makinesi', 'Bulaşık Makinesi', 'Fırın',
                        'Ankastre Set', 'Süpürge', 'Mikser', 'Blender', 'Kahve Makinesi', 'Su Isıtıcı'
                    ],
                    'Oyun & Konsol' => [
                        'PlayStation', 'Xbox', 'Nintendo', 'Konsol Oyunları', 'Gamepad', 'Joystick',
                        'VR Gözlük', 'Gaming Bilgisayar', 'Gaming Laptop', 'Oyuncu Mouse', 'Oyuncu Klavye'
                    ],
                    'Fotoğraf & Kamera' => [
                        'Dijital Fotoğraf Makinesi', 'DSLR Fotoğraf Makinesi', 'Aynasız Kamera', 'Aksiyon Kamerası',
                        'Drone', 'Standart Lens', 'Telefoto Lens', 'Geniş Açı Lens', 'Makro Lens', 'Tripod'
                    ]
                ]
            ]
        ];

        $categoryCount = 0;
        $mainCategoryCount = 0;

        foreach ($mainCategories as $mainName => $mainData) {
            // Ana kategori oluştur
            $mainCategory = Category::create([
                'name' => $mainName,
                'slug' => Str::slug($mainName),
                'description' => $mainData['description'],
                'is_active' => true,
                'is_featured' => true,
                'sort_order' => $mainCategoryCount + 1,
            ]);
            $mainCategoryCount++;
            $categoryCount++;

            // Alt kategorileri oluştur
            foreach ($mainData['subcategories'] as $subName => $subItems) {
                $subCategory = Category::create([
                    'name' => $subName,
                    'slug' => Str::slug($mainName . '-' . $subName),
                    'parent_id' => $mainCategory->id,
                    'is_active' => true,
                    'sort_order' => 1,
                ]);
                $categoryCount++;

                // Alt kategorilerin alt kategorilerini oluştur
                foreach ($subItems as $index => $item) {
                    $baseSlug = Str::slug($mainName . '-' . $subName . '-' . $item);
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
                        'sort_order' => $index + 1,
                    ]);
                    $categoryCount++;
                }
            }
        }

        $this->command->info("✅ Kapsamlı kategori seeder tamamlandı!");
        $this->command->info("📊 Toplam: {$categoryCount} kategori ({$mainCategoryCount} ana kategori)");
    }
}
