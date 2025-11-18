<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Str;

class AddImagesToProductsSeeder extends Seeder
{
    /**
     * Ürün isimlerine göre resim URL'leri
     */
    private $productImages = [
        'Samsung Galaxy S24' => [
            'main' => 'https://images.unsplash.com/photo-1610945415295-d9bbf067e59c?w=800&h=800&fit=crop',
            'gallery' => [
                'https://images.unsplash.com/photo-1610945415295-d9bbf067e59c?w=800&h=800&fit=crop',
                'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=800&h=800&fit=crop',
            ]
        ],
        'iPhone 15 Pro' => [
            'main' => 'https://images.unsplash.com/photo-1695048133142-1a20484d2569?w=800&h=800&fit=crop',
            'gallery' => [
                'https://images.unsplash.com/photo-1695048133142-1a20484d2569?w=800&h=800&fit=crop',
                'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?w=800&h=800&fit=crop',
            ]
        ],
        'Sony WH-1000XM5' => [
            'main' => 'https://images.unsplash.com/photo-1546435770-a3e426bf472b?w=800&h=800&fit=crop',
            'gallery' => [
                'https://images.unsplash.com/photo-1546435770-a3e426bf472b?w=800&h=800&fit=crop',
                'https://images.unsplash.com/photo-1484704849700-f032a568e944?w=800&h=800&fit=crop',
            ]
        ],
        'MacBook Air' => [
            'main' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=800&h=800&fit=crop',
            'gallery' => [
                'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=800&h=800&fit=crop',
                'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=800&h=800&fit=crop',
            ]
        ],
        'Samsung 65"' => [
            'main' => 'https://images.unsplash.com/photo-1593359677879-a4bb92f829d1?w=800&h=800&fit=crop',
            'gallery' => [
                'https://images.unsplash.com/photo-1593359677879-a4bb92f829d1?w=800&h=800&fit=crop',
                'https://images.unsplash.com/photo-1522869635100-9f4c5e86aa37?w=800&h=800&fit=crop',
            ]
        ],
        'Nike Air Max' => [
            'main' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=800&h=800&fit=crop',
            'gallery' => [
                'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=800&h=800&fit=crop',
                'https://images.unsplash.com/photo-1460353581641-37baddab0fa2?w=800&h=800&fit=crop',
            ]
        ],
        'Adidas Originals' => [
            'main' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=800&h=800&fit=crop',
            'gallery' => [
                'https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=800&h=800&fit=crop',
                'https://images.unsplash.com/photo-1521223890158-f9f7c3d5d504?w=800&h=800&fit=crop',
            ]
        ],
        'Levi\'s 501' => [
            'main' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=800&h=800&fit=crop',
            'gallery' => [
                'https://images.unsplash.com/photo-1542272604-787c3835535d?w=800&h=800&fit=crop',
                'https://images.unsplash.com/photo-1473966968600-fa801b869a1a?w=800&h=800&fit=crop',
            ]
        ],
        'Tefal Actifry' => [
            'main' => 'https://images.unsplash.com/photo-1585515320310-259814833e62?w=800&h=800&fit=crop',
            'gallery' => [
                'https://images.unsplash.com/photo-1585515320310-259814833e62?w=800&h=800&fit=crop',
                'https://images.unsplash.com/photo-1556910103-1c02745aae4d?w=800&h=800&fit=crop',
            ]
        ],
        'Dyson V15' => [
            'main' => 'https://images.unsplash.com/photo-1558317374-067fb5f30001?w=800&h=800&fit=crop',
            'gallery' => [
                'https://images.unsplash.com/photo-1558317374-067fb5f30001?w=800&h=800&fit=crop',
                'https://images.unsplash.com/photo-1581578731548-c64695cc6952?w=800&h=800&fit=crop',
            ]
        ],
        'Philips Airfryer' => [
            'main' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?w=800&h=800&fit=crop',
            'gallery' => [
                'https://images.unsplash.com/photo-1556910103-1c02745aae4d?w=800&h=800&fit=crop',
                'https://images.unsplash.com/photo-1585515320310-259814833e62?w=800&h=800&fit=crop',
            ]
        ],
        'Xiaomi Mi Robot' => [
            'main' => 'https://images.unsplash.com/photo-1558317374-067fb5f30001?w=800&h=800&fit=crop',
            'gallery' => [
                'https://images.unsplash.com/photo-1558317374-067fb5f30001?w=800&h=800&fit=crop',
                'https://images.unsplash.com/photo-1581578731548-c64695cc6952?w=800&h=800&fit=crop',
            ]
        ],
    ];

    public function run()
    {
        $this->command->info('Ürünlere resimler ekleniyor...');
        
        // Resmi olmayan tüm ürünleri al
        $products = Product::whereNull('main_image')
            ->orWhere('main_image', '')
            ->get();
        
        if ($products->isEmpty()) {
            $this->command->warn('Resmi olmayan ürün bulunamadı.');
            return;
        }

        $this->command->info("Toplam {$products->count()} ürüne resim eklenecek.");

        $updated = 0;
        foreach ($products as $product) {
            $imageData = $this->findImageForProduct($product->name);
            
            if ($imageData) {
                $product->update([
                    'main_image' => $imageData['main'],
                    'gallery' => $imageData['gallery'],
                ]);
                
                $this->command->info("  ✓ {$product->name}");
                $updated++;
            } else {
                $this->command->warn("  ⚠ Resim bulunamadı: {$product->name}");
            }
        }

        $this->command->info("✅ {$updated} ürüne resim eklendi!");
    }

    /**
     * Ürün ismine göre resim bul
     */
    private function findImageForProduct(string $productName)
    {
        foreach ($this->productImages as $key => $images) {
            if (stripos($productName, $key) !== false) {
                return $images;
            }
        }
        
        // Eşleşme bulunamazsa varsayılan resim
        return [
            'main' => 'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=800&h=800&fit=crop',
            'gallery' => [
                'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=800&h=800&fit=crop',
            ]
        ];
    }
}

