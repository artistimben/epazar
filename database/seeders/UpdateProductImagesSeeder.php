<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UpdateProductImagesSeeder extends Seeder
{
    /**
     * Kategori bazlı gerçekçi resim URL'leri
     */
    private $categoryImages = [
        // Ev Dekorasyon
        'Halı' => 'https://images.unsplash.com/photo-1583847268964-b28dc8f51f92?w=800&h=800&fit=crop',
        'Koltuk' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=800&h=800&fit=crop',
        'Masa' => 'https://images.unsplash.com/photo-1532372320572-cda25653a26d?w=800&h=800&fit=crop',
        'Yatak' => 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&h=800&fit=crop',
        'Aydınlatma' => 'https://images.unsplash.com/photo-1513506003901-1e6a229e2d15?w=800&h=800&fit=crop',
        'Perde' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=800&h=800&fit=crop',
        'Kitaplık' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=800&h=800&fit=crop',
        'TV Ünitesi' => 'https://images.unsplash.com/photo-1593359677879-a4bb92f829d1?w=800&h=800&fit=crop',
        'Mutfak' => 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=800&h=800&fit=crop',
        'Banyo' => 'https://images.unsplash.com/photo-1620626011761-996317b8d101?w=800&h=800&fit=crop',
        'Bahçe' => 'https://images.unsplash.com/photo-1497250681960-ef046c8a5cf8?w=800&h=800&fit=crop',
        'Dekorasyon' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=800&h=800&fit=crop',
        'Ayna' => 'https://images.unsplash.com/photo-1567013127542-490d757e51dc?w=800&h=800&fit=crop',
        'Sehpa' => 'https://images.unsplash.com/photo-1532372320572-cda25653a26d?w=800&h=800&fit=crop',
        
        // Bebek
        'Bebek' => 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?w=800&h=800&fit=crop',
        'Bebek Beşiği' => 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?w=800&h=800&fit=crop',
        'Bebek Arabası' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=800&h=800&fit=crop',
        'Bebek Kıyafeti' => 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?w=800&h=800&fit=crop',
        'Bebek Oyuncağı' => 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?w=800&h=800&fit=crop',
        'Bebek Sandalyesi' => 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?w=800&h=800&fit=crop',
        'Bebek Bakımı' => 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?w=800&h=800&fit=crop',
        'Bebek Yatağı' => 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?w=800&h=800&fit=crop',
        'Bebek Textili' => 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?w=800&h=800&fit=crop',
        'Bebek Mobilyası' => 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?w=800&h=800&fit=crop',
        'Bebek Ekipmanı' => 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?w=800&h=800&fit=crop',
        'Bebek Aksesuar' => 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?w=800&h=800&fit=crop',
        
        // Oyuncak
        'Lego' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&h=800&fit=crop',
        'Oyuncak' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&h=800&fit=crop',
        'Oyuncak Araba' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&h=800&fit=crop',
        'Oyuncak Tren' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&h=800&fit=crop',
        'Puzzle' => 'https://images.unsplash.com/photo-1606092195730-5d7b9af1efc5?w=800&h=800&fit=crop',
        'Robot' => 'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=800&h=800&fit=crop',
        'Yapboz' => 'https://images.unsplash.com/photo-1606092195730-5d7b9af1efc5?w=800&h=800&fit=crop',
        
        // Kozmetik
        'Cilt Bakımı' => 'https://images.unsplash.com/photo-1556228720-db89ecee5c36?w=800&h=800&fit=crop',
        'Makyaj' => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?w=800&h=800&fit=crop',
        'Ruj' => 'https://images.unsplash.com/photo-1583241805007-728675d0f6e0?w=800&h=800&fit=crop',
        'Parfüm' => 'https://images.unsplash.com/photo-1541643600914-78b084683601?w=800&h=800&fit=crop',
        'Güneş Koruma' => 'https://images.unsplash.com/photo-1556228720-db89ecee5c36?w=800&h=800&fit=crop',
        'Saç Bakımı' => 'https://images.unsplash.com/photo-1556228720-db89ecee5c36?w=800&h=800&fit=crop',
        'Tırnak' => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?w=800&h=800&fit=crop',
        'Serum' => 'https://images.unsplash.com/photo-1556228720-db89ecee5c36?w=800&h=800&fit=crop',
        'Maskara' => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?w=800&h=800&fit=crop',
        'Fondöten' => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?w=800&h=800&fit=crop',
        'Allık' => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?w=800&h=800&fit=crop',
        'Göz' => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?w=800&h=800&fit=crop',
        'Tonik' => 'https://images.unsplash.com/photo-1556228720-db89ecee5c36?w=800&h=800&fit=crop',
        'Dudak' => 'https://images.unsplash.com/photo-1583241805007-728675d0f6e0?w=800&h=800&fit=crop',
        
        // Kitap
        'Roman' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=800&h=800&fit=crop',
        'Kitap' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=800&h=800&fit=crop',
        'Tarih' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=800&h=800&fit=crop',
        'Bilim Kurgu' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=800&h=800&fit=crop',
        'Eğitim' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=800&h=800&fit=crop',
        'Şiir' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=800&h=800&fit=crop',
        'Biyografi' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=800&h=800&fit=crop',
        'Felsefe' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=800&h=800&fit=crop',
        'Psikoloji' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=800&h=800&fit=crop',
        'Yemek' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=800&h=800&fit=crop',
        'Seyahat' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=800&h=800&fit=crop',
        'Sanat' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=800&h=800&fit=crop',
        'Müzik' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=800&h=800&fit=crop',
        'Spor' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=800&h=800&fit=crop',
        'Teknoloji' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=800&h=800&fit=crop',
        'Doğa' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=800&h=800&fit=crop',
        'Hukuk' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=800&h=800&fit=crop',
        'Ekonomi' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=800&h=800&fit=crop',
        'Sağlık' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=800&h=800&fit=crop',
        'Dil' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=800&h=800&fit=crop',
        
        // Spor
        'Ayakkabı' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=800&h=800&fit=crop',
        'Spor Kıyafeti' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=800&h=800&fit=crop',
        'Fitness' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=800&h=800&fit=crop',
        'Yoga' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=800&h=800&fit=crop',
        'Spor Aksesuar' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=800&h=800&fit=crop',
        'Bisiklet' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&h=800&fit=crop',
        'Futbol' => 'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?w=800&h=800&fit=crop',
        'Basketbol' => 'https://images.unsplash.com/photo-1546519638-70e1e0d28b46?w=800&h=800&fit=crop',
        'Tenis' => 'https://images.unsplash.com/photo-1622279457486-62dcc4a431d5?w=800&h=800&fit=crop',
        'Spor Saati' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800&h=800&fit=crop',
        'Spor Beslenme' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=800&h=800&fit=crop',
        'Yüzme' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=800&h=800&fit=crop',
        
        // Teknoloji
        'Telefon' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=800&h=800&fit=crop',
        'Cep Telefonu' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=800&h=800&fit=crop',
        'Laptop' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=800&h=800&fit=crop',
        'Tablet' => 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=800&h=800&fit=crop',
        'Kulaklık' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800&h=800&fit=crop',
        'Akıllı Saat' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800&h=800&fit=crop',
        'Powerbank' => 'https://images.unsplash.com/photo-1593359677879-a4bb92f829d1?w=800&h=800&fit=crop',
        'Kablo' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=800&h=800&fit=crop',
        'Telefon Aksesuar' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=800&h=800&fit=crop',
        'Kamera' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=800&h=800&fit=crop',
        'Hoparlör' => 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=800&h=800&fit=crop',
        'Mouse' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=800&h=800&fit=crop',
        'Klavye' => 'https://images.unsplash.com/photo-1587829741301-dc508b9a6a7b?w=800&h=800&fit=crop',
        'Monitör' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=800&h=800&fit=crop',
        'Webcam' => 'https://images.unsplash.com/photo-1587829741301-dc508b9a6a7b?w=800&h=800&fit=crop',
        'Hard Disk' => 'https://images.unsplash.com/photo-1587829741301-dc508b9a6a7b?w=800&h=800&fit=crop',
        'SSD' => 'https://images.unsplash.com/photo-1587829741301-dc508b9a6a7b?w=800&h=800&fit=crop',
        'RAM' => 'https://images.unsplash.com/photo-1587829741301-dc508b9a6a7b?w=800&h=800&fit=crop',
        'Router' => 'https://images.unsplash.com/photo-1587829741301-dc508b9a6a7b?w=800&h=800&fit=crop',
        'Yazıcı' => 'https://images.unsplash.com/photo-1587829741301-dc508b9a6a7b?w=800&h=800&fit=crop',
        
        // Otomobil
        'Oto' => 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=800&h=800&fit=crop',
        'Lastik' => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?w=800&h=800&fit=crop',
        'Jant' => 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=800&h=800&fit=crop',
        'Akü' => 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=800&h=800&fit=crop',
        'Boya' => 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=800&h=800&fit=crop',
        'Filtre' => 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=800&h=800&fit=crop',
        'Navigasyon' => 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=800&h=800&fit=crop',
        'Sensör' => 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=800&h=800&fit=crop',
        'Yağ' => 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=800&h=800&fit=crop',
        'Fren' => 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=800&h=800&fit=crop',
        'Ampul' => 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=800&h=800&fit=crop',
        'Far' => 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=800&h=800&fit=crop',
        'Silecek' => 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=800&h=800&fit=crop',
        'Tampon' => 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=800&h=800&fit=crop',
        'Kaporta' => 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=800&h=800&fit=crop',
        
        // Pet Shop
        'Kedi' => 'https://images.unsplash.com/photo-1574158622682-e40e69881006?w=800&h=800&fit=crop',
        'Köpek' => 'https://images.unsplash.com/photo-1552053831-71594a27632d?w=800&h=800&fit=crop',
        'Kedi Maması' => 'https://images.unsplash.com/photo-1574158622682-e40e69881006?w=800&h=800&fit=crop',
        'Köpek Maması' => 'https://images.unsplash.com/photo-1552053831-71594a27632d?w=800&h=800&fit=crop',
        'Kedi Kumu' => 'https://images.unsplash.com/photo-1574158622682-e40e69881006?w=800&h=800&fit=crop',
        'Kedi Oyuncak' => 'https://images.unsplash.com/photo-1574158622682-e40e69881006?w=800&h=800&fit=crop',
        'Köpek Oyuncak' => 'https://images.unsplash.com/photo-1552053831-71594a27632d?w=800&h=800&fit=crop',
        'Tasma' => 'https://images.unsplash.com/photo-1552053831-71594a27632d?w=800&h=800&fit=crop',
        'Yatak' => 'https://images.unsplash.com/photo-1552053831-71594a27632d?w=800&h=800&fit=crop',
        'Taşıma Çantası' => 'https://images.unsplash.com/photo-1552053831-71594a27632d?w=800&h=800&fit=crop',
        'Bakım' => 'https://images.unsplash.com/photo-1552053831-71594a27632d?w=800&h=800&fit=crop',
        'Mama Kabı' => 'https://images.unsplash.com/photo-1552053831-71594a27632d?w=800&h=800&fit=crop',
        'Vitamin' => 'https://images.unsplash.com/photo-1552053831-71594a27632d?w=800&h=800&fit=crop',
        'Tırmalama' => 'https://images.unsplash.com/photo-1574158622682-e40e69881006?w=800&h=800&fit=crop',
        'Eğitim' => 'https://images.unsplash.com/photo-1552053831-71594a27632d?w=800&h=800&fit=crop',
        
        // Moda
        'Elbise' => 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?w=800&h=800&fit=crop',
        'Pantolon' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=800&h=800&fit=crop',
        'Gömlek' => 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?w=800&h=800&fit=crop',
        'Ceket' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=800&h=800&fit=crop',
        'Çanta' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=800&h=800&fit=crop',
        'Takı' => 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=800&h=800&fit=crop',
        'Aksesuar' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=800&h=800&fit=crop',
        'Şapka' => 'https://images.unsplash.com/photo-1521369909029-2afed882baee?w=800&h=800&fit=crop',
        'Gözlük' => 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=800&h=800&fit=crop',
        'Mont' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=800&h=800&fit=crop',
        'Etek' => 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?w=800&h=800&fit=crop',
        'Sweatshirt' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=800&h=800&fit=crop',
        'Tişört' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=800&h=800&fit=crop',
        'Şort' => 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?w=800&h=800&fit=crop',
        'Tayt' => 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?w=800&h=800&fit=crop',
        'Yelek' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=800&h=800&fit=crop',
        'Kemer' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=800&h=800&fit=crop',
        'Çorap' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=800&h=800&fit=crop',
        'İç Giyim' => 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?w=800&h=800&fit=crop',
    ];

    public function run()
    {
        $this->command->info('Ürün resimleri güncelleniyor...');
        
        // Son 1 saat içinde eklenen ürünleri al (yeni eklenen ürünler)
        $products = DB::connection('products_db')
            ->table('products')
            ->where('created_at', '>=', now()->subDay())
            ->get(['id', 'name', 'category_id', 'main_image']);
        
        if ($products->isEmpty()) {
            $this->command->warn('Güncellenecek ürün bulunamadı!');
            return;
        }
        
        $this->command->info("Toplam {$products->count()} ürün bulundu.");
        
        $updated = 0;
        
        foreach ($products as $product) {
            try {
                // Kategori bilgisini al
                $category = DB::connection('products_db')
                    ->table('categories')
                    ->where('id', $product->category_id)
                    ->first(['name']);
                
                $categoryName = $category->name ?? '';
                
                // Ürün adından kategori tahmin et
                $imageUrl = $this->getImageUrl($product->name, $categoryName);
                
                // Güncelle
                DB::connection('products_db')
                    ->table('products')
                    ->where('id', $product->id)
                    ->update([
                        'main_image' => $imageUrl,
                        'gallery' => json_encode([$imageUrl]),
                        'updated_at' => now(),
                    ]);
                
                $updated++;
                $this->command->info("  ✓ {$product->name} - {$imageUrl}");
                
            } catch (\Exception $e) {
                $this->command->error("  ❌ Hata: {$product->name} - {$e->getMessage()}");
            }
        }
        
        $this->command->info("");
        $this->command->info("✅ Toplam {$updated} ürün resmi güncellendi!");
    }
    
    private function getImageUrl($productName, $categoryName)
    {
        // Önce kategori adına göre ara
        foreach ($this->categoryImages as $key => $url) {
            if (stripos($categoryName, $key) !== false || stripos($productName, $key) !== false) {
                return $url;
            }
        }
        
        // Eğer bulunamazsa, ürün adından tahmin et
        $keywords = [
            'Halı' => $this->categoryImages['Halı'],
            'Koltuk' => $this->categoryImages['Koltuk'],
            'Masa' => $this->categoryImages['Masa'],
            'Yatak' => $this->categoryImages['Yatak'],
            'Bebek' => $this->categoryImages['Bebek'],
            'Oyuncak' => $this->categoryImages['Oyuncak'],
            'Kozmetik' => $this->categoryImages['Cilt Bakımı'],
            'Kitap' => $this->categoryImages['Kitap'],
            'Spor' => $this->categoryImages['Spor Kıyafeti'],
            'Telefon' => $this->categoryImages['Telefon'],
            'Laptop' => $this->categoryImages['Laptop'],
            'Oto' => $this->categoryImages['Oto'],
            'Kedi' => $this->categoryImages['Kedi'],
            'Köpek' => $this->categoryImages['Köpek'],
            'Elbise' => $this->categoryImages['Elbise'],
            'Pantolon' => $this->categoryImages['Pantolon'],
            'Ayakkabı' => $this->categoryImages['Ayakkabı'],
        ];
        
        foreach ($keywords as $keyword => $url) {
            if (stripos($productName, $keyword) !== false) {
                return $url;
            }
        }
        
        // Varsayılan resim
        return 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=800&h=800&fit=crop';
    }
}



















