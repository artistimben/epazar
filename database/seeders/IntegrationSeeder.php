<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IntegrationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample categories
        $categories = [
            [
                'name' => 'Elektronik',
                'slug' => 'elektronik',
                'description' => 'Elektronik ürünler kategorisi',
                'is_active' => true,
                'is_featured' => true,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Giyim',
                'slug' => 'giyim',
                'description' => 'Giyim ve aksesuar ürünleri',
                'is_active' => true,
                'is_featured' => true,
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Ev & Yaşam',
                'slug' => 'ev-yasam',
                'description' => 'Ev ve yaşam ürünleri',
                'is_active' => true,
                'is_featured' => false,
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Spor & Outdoor',
                'slug' => 'spor-outdoor',
                'description' => 'Spor ve outdoor ürünleri',
                'is_active' => true,
                'is_featured' => false,
                'sort_order' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kitap & Hobi',
                'slug' => 'kitap-hobi',
                'description' => 'Kitap ve hobi ürünleri',
                'is_active' => true,
                'is_featured' => false,
                'sort_order' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('categories')->insert($categories);

        // Create sample vendors
        $vendors = [
            [
                'user_id' => 1, // Assuming user with ID 1 exists
                'business_name' => 'TechStore',
                'business_type' => 'Elektronik Mağazası',
                'tax_number' => '1234567890',
                'tax_office' => 'Kadıköy',
                'business_address' => 'Kadıköy, İstanbul',
                'business_phone' => '+90 212 555 0123',
                'business_email' => 'info@techstore.com',
                'website' => 'https://techstore.com',
                'description' => 'Teknoloji ürünleri satışı',
                'commission_rate' => 5.00,
                'status' => 'approved',
                'is_featured' => true,
                'rating' => 4.8,
                'total_orders' => 1250,
                'total_sales' => 125000.00,
                'approved_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 2, // Assuming user with ID 2 exists
                'business_name' => 'FashionHub',
                'business_type' => 'Giyim Mağazası',
                'tax_number' => '0987654321',
                'tax_office' => 'Beşiktaş',
                'business_address' => 'Beşiktaş, İstanbul',
                'business_phone' => '+90 212 555 0456',
                'business_email' => 'info@fashionhub.com',
                'website' => 'https://fashionhub.com',
                'description' => 'Moda ve giyim ürünleri',
                'commission_rate' => 4.50,
                'status' => 'approved',
                'is_featured' => true,
                'rating' => 4.6,
                'total_orders' => 890,
                'total_sales' => 89000.00,
                'approved_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('vendors')->insert($vendors);

        // Create sample products
        $products = [
            [
                'vendor_id' => 1,
                'category_id' => 1,
                'name' => 'iPhone 15 Pro',
                'slug' => 'iphone-15-pro',
                'short_description' => 'Apple iPhone 15 Pro 128GB',
                'long_description' => 'En yeni iPhone 15 Pro modeli, 128GB depolama kapasitesi ile.',
                'main_image' => 'products/iphone-15-pro.jpg',
                'price' => 45999.00,
                'compare_price' => 49999.00,
                'discount_percentage' => 8.00,
                'stock_quantity' => 50,
                'sku' => 'IPH15P-128',
                'barcode' => '1234567890123',
                'weight' => 0.187,
                'dimensions' => json_encode(['length' => 14.67, 'width' => 7.15, 'height' => 0.83]),
                'is_active' => true,
                'is_featured' => true,
                'rating' => 4.9,
                'review_count' => 125,
                'view_count' => 2500,
                'sale_count' => 45,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'vendor_id' => 1,
                'category_id' => 1,
                'name' => 'Samsung Galaxy S24',
                'slug' => 'samsung-galaxy-s24',
                'short_description' => 'Samsung Galaxy S24 256GB',
                'long_description' => 'Samsung Galaxy S24 modeli, 256GB depolama kapasitesi ile.',
                'main_image' => 'products/samsung-s24.jpg',
                'price' => 32999.00,
                'compare_price' => 35999.00,
                'discount_percentage' => 8.33,
                'stock_quantity' => 75,
                'sku' => 'SGS24-256',
                'barcode' => '1234567890124',
                'weight' => 0.167,
                'dimensions' => json_encode(['length' => 14.7, 'width' => 7.0, 'height' => 0.76]),
                'is_active' => true,
                'is_featured' => true,
                'rating' => 4.7,
                'review_count' => 89,
                'view_count' => 1800,
                'sale_count' => 32,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'vendor_id' => 2,
                'category_id' => 2,
                'name' => 'Nike Air Max 270',
                'slug' => 'nike-air-max-270',
                'short_description' => 'Nike Air Max 270 Erkek Spor Ayakkabı',
                'long_description' => 'Nike Air Max 270 erkek spor ayakkabısı, konfor ve stil bir arada.',
                'main_image' => 'products/nike-air-max-270.jpg',
                'price' => 2499.00,
                'compare_price' => 2999.00,
                'discount_percentage' => 16.67,
                'stock_quantity' => 120,
                'sku' => 'NAM270-42',
                'barcode' => '1234567890125',
                'weight' => 0.8,
                'dimensions' => json_encode(['length' => 32, 'width' => 12, 'height' => 10]),
                'is_active' => true,
                'is_featured' => false,
                'rating' => 4.5,
                'review_count' => 67,
                'view_count' => 1200,
                'sale_count' => 28,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('products')->insert($products);

        // Create sample communication templates
        $templates = [
            [
                'name' => 'Sipariş Onayı',
                'type' => 'email',
                'subject' => 'Siparişiniz Onaylandı - {{order_number}}',
                'content' => '<h2>Merhaba {{customer_name}},</h2><p>Siparişiniz başarıyla onaylandı. Sipariş numaranız: {{order_number}}</p><p>Toplam tutar: {{total_amount}} TL</p><p>Teşekkürler!</p>',
                'variables' => json_encode(['customer_name', 'order_number', 'total_amount']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kargo Bildirimi',
                'type' => 'sms',
                'subject' => null,
                'content' => 'Merhaba {{customer_name}}, siparişiniz kargoya verildi. Takip no: {{tracking_number}}',
                'variables' => json_encode(['customer_name', 'tracking_number']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('communication_templates')->insert($templates);

        // Create sample webhooks
        $webhooks = [
            [
                'name' => 'Sipariş Webhook',
                'url' => 'https://example.com/webhooks/orders',
                'events' => json_encode(['order.created', 'order.updated', 'order.cancelled']),
                'secret' => 'wh_' . bin2hex(random_bytes(16)),
                'is_active' => true,
                'retry_count' => 3,
                'timeout' => 30,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Ödeme Webhook',
                'url' => 'https://example.com/webhooks/payments',
                'events' => json_encode(['payment.completed', 'payment.failed']),
                'secret' => 'wh_' . bin2hex(random_bytes(16)),
                'is_active' => true,
                'retry_count' => 3,
                'timeout' => 30,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('webhooks')->insert($webhooks);
    }
}
