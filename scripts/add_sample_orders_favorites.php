<?php

/**
 * Script to add sample orders, returns, cancellations and favorites
 * Run: php scripts/add_sample_orders_favorites.php
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderReturn;
use App\Models\Cancellation;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

echo "==============================================\n";
echo "Adding sample orders and favorites...\n";
echo "==============================================\n\n";

// Get all customer users
$customers = User::where('role', 'customer')->get();

if ($customers->isEmpty()) {
    echo "❌ No customer users found in database.\n";
    exit(1);
}

// Get some products
$products = Product::where('is_active', true)->limit(20)->get();

if ($products->isEmpty()) {
    echo "❌ No products found in database.\n";
    exit(1);
}

echo "Found " . $customers->count() . " customer(s) and " . $products->count() . " products.\n\n";

foreach ($customers as $user) {
    echo "----------------------------------------\n";
    echo "Processing: {$user->name} ({$user->email})\n";
    echo "----------------------------------------\n";
    
    // 1. Add sample orders
    if ($user->orders()->count() === 0) {
        $orderCount = 0;
        
        // Get first vendor
        $vendor = \App\Models\Vendor::first();
        if (!$vendor) {
            echo "  ⚠ No vendor found, skipping orders\n";
            continue;
        }
        
        // Delivered orders
        for ($i = 0; $i < 3; $i++) {
            $order = Order::create([
                'user_id' => $user->id,
                'vendor_id' => $vendor->id,
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'status' => 'delivered',
                'payment_status' => 'paid',
                'subtotal' => 0,
                'tax_amount' => 0,
                'shipping_amount' => 15.00,
                'discount_amount' => 0,
                'total_amount' => 0,
                'currency' => 'TRY',
                'billing_address' => json_encode([
                    'name' => $user->name,
                    'phone' => '05551234567',
                    'address' => 'Örnek Mahalle, Test Sokak No:1',
                    'city' => 'İstanbul',
                    'district' => 'Kadıköy',
                    'postal_code' => '34000'
                ]),
                'shipping_address' => json_encode([
                    'name' => $user->name,
                    'phone' => '05551234567',
                    'address' => 'Örnek Mahalle, Test Sokak No:1',
                    'city' => 'İstanbul',
                    'district' => 'Kadıköy',
                    'postal_code' => '34000'
                ]),
                'created_at' => Carbon::now()->subDays(20 + $i * 5),
                'updated_at' => Carbon::now()->subDays(15 + $i * 5),
            ]);
            
            // Add order items
            $itemsCount = rand(1, 3);
            $orderTotal = 0;
            
            for ($j = 0; $j < $itemsCount; $j++) {
                $product = $products->random();
                $quantity = rand(1, 2);
                $unitPrice = rand(50, 500);
                $totalPrice = $unitPrice * $quantity;
                $orderTotal += $totalPrice;
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'vendor_id' => $vendor->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku ?? 'SKU-' . $product->id,
                    'product_image' => $product->image_url ?? null,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total_price' => $totalPrice,
                    'discount_amount' => 0,
                    'tax_amount' => 0,
                ]);
            }
            
            // Update order total
            $order->update([
                'subtotal' => $orderTotal,
                'tax_amount' => $orderTotal * 0.18,
                'total_amount' => $orderTotal + ($orderTotal * 0.18) + 15.00,
            ]);
            
            $orderCount++;
        }
        
        // Pending order
        $order = Order::create([
            'user_id' => $user->id,
            'vendor_id' => $vendor->id,
            'order_number' => 'ORD-' . strtoupper(uniqid()),
            'status' => 'pending',
            'payment_status' => 'pending',
            'subtotal' => 150.00,
            'tax_amount' => 27.00,
            'shipping_amount' => 15.00,
            'discount_amount' => 0,
            'total_amount' => 192.00,
            'currency' => 'TRY',
            'billing_address' => json_encode([
                'name' => $user->name,
                'phone' => '05551234567',
                'address' => 'Örnek Mahalle, Test Sokak No:1',
                'city' => 'İstanbul',
                'district' => 'Kadıköy',
                'postal_code' => '34000'
            ]),
            'shipping_address' => json_encode([
                'name' => $user->name,
                'phone' => '05551234567',
                'address' => 'Örnek Mahalle, Test Sokak No:1',
                'city' => 'İstanbul',
                'district' => 'Kadıköy',
                'postal_code' => '34000'
            ]),
            'created_at' => Carbon::now()->subHours(5),
        ]);
        
        $product = $products->random();
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'vendor_id' => $vendor->id,
            'product_name' => $product->name,
            'product_sku' => $product->sku ?? 'SKU-' . $product->id,
            'product_image' => $product->image_url ?? null,
            'quantity' => 1,
            'unit_price' => 150.00,
            'total_price' => 150.00,
            'discount_amount' => 0,
            'tax_amount' => 0,
        ]);
        
        $orderCount++;
        
        // Processing order
        $order = Order::create([
            'user_id' => $user->id,
            'vendor_id' => $vendor->id,
            'order_number' => 'ORD-' . strtoupper(uniqid()),
            'status' => 'processing',
            'payment_status' => 'paid',
            'subtotal' => 299.00,
            'tax_amount' => 53.82,
            'shipping_amount' => 0,
            'discount_amount' => 0,
            'total_amount' => 352.82,
            'currency' => 'TRY',
            'billing_address' => json_encode([
                'name' => $user->name,
                'phone' => '05551234567',
                'address' => 'Örnek Mahalle, Test Sokak No:1',
                'city' => 'İstanbul',
                'district' => 'Kadıköy',
                'postal_code' => '34000'
            ]),
            'shipping_address' => json_encode([
                'name' => $user->name,
                'phone' => '05551234567',
                'address' => 'Örnek Mahalle, Test Sokak No:1',
                'city' => 'İstanbul',
                'district' => 'Kadıköy',
                'postal_code' => '34000'
            ]),
            'created_at' => Carbon::now()->subDays(2),
        ]);
        
        $product = $products->random();
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'vendor_id' => $vendor->id,
            'product_name' => $product->name,
            'product_sku' => $product->sku ?? 'SKU-' . $product->id,
            'product_image' => $product->image_url ?? null,
            'quantity' => 1,
            'unit_price' => 299.00,
            'total_price' => 299.00,
            'discount_amount' => 0,
            'tax_amount' => 0,
        ]);
        
        $orderCount++;
        
        // Cancelled order
        $order = Order::create([
            'user_id' => $user->id,
            'vendor_id' => $vendor->id,
            'order_number' => 'ORD-' . strtoupper(uniqid()),
            'status' => 'cancelled',
            'payment_status' => 'refunded',
            'subtotal' => 89.00,
            'tax_amount' => 16.02,
            'shipping_amount' => 15.00,
            'discount_amount' => 0,
            'total_amount' => 120.02,
            'currency' => 'TRY',
            'billing_address' => json_encode([
                'name' => $user->name,
                'phone' => '05551234567',
                'address' => 'Örnek Mahalle, Test Sokak No:1',
                'city' => 'İstanbul',
                'district' => 'Kadıköy',
                'postal_code' => '34000'
            ]),
            'shipping_address' => json_encode([
                'name' => $user->name,
                'phone' => '05551234567',
                'address' => 'Örnek Mahalle, Test Sokak No:1',
                'city' => 'İstanbul',
                'district' => 'Kadıköy',
                'postal_code' => '34000'
            ]),
            'created_at' => Carbon::now()->subDays(7),
        ]);
        
        $product = $products->random();
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'vendor_id' => $vendor->id,
            'product_name' => $product->name,
            'product_sku' => $product->sku ?? 'SKU-' . $product->id,
            'product_image' => $product->image_url ?? null,
            'quantity' => 1,
            'unit_price' => 89.00,
            'total_price' => 89.00,
            'discount_amount' => 0,
            'tax_amount' => 0,
        ]);
        
        // Add cancellation record
        Cancellation::create([
            'order_id' => $order->id,
            'user_id' => $user->id,
            'reason' => 'Yanlış ürün sipariş ettim',
            'description' => 'Ürünü yanlışlıkla sipariş ettim, iptal etmek istiyorum.',
            'status' => 'approved',
            'created_at' => Carbon::now()->subDays(7),
            'approved_at' => Carbon::now()->subDays(6),
        ]);
        
        $orderCount++;
        
        echo "  ✓ Added {$orderCount} orders\n";
    } else {
        echo "  ✓ Orders already exist ({$user->orders()->count()} orders)\n";
    }
    
    // 2. Add order returns
    $deliveredOrders = $user->orders()->where('status', 'delivered')->get();
    if ($deliveredOrders->isNotEmpty() && OrderReturn::whereHas('order', function($q) use ($user) {
        $q->where('user_id', $user->id);
    })->count() === 0) {
        
        $returnOrder = $deliveredOrders->first();
        if ($returnOrder) {
            OrderReturn::create([
                'order_id' => $returnOrder->id,
                'user_id' => $user->id,
                'order_item_id' => $returnOrder->items->first()->id ?? null,
                'reason' => 'Ürün hasarlı geldi',
                'description' => 'Ürünün kutusu ezik ve içinde çizikler var.',
                'status' => 'pending',
                'refund_amount' => $returnOrder->total_amount,
                'created_at' => Carbon::now()->subDays(3),
            ]);
            
            echo "  ✓ Added 1 return request\n";
        }
    }
    
    // 3. Add favorites
    if (!DB::table('favorites')->where('user_id', $user->id)->exists()) {
        $favoriteProducts = $products->random(5);
        
        foreach ($favoriteProducts as $product) {
            DB::table('favorites')->insert([
                'user_id' => $user->id,
                'product_id' => $product->id,
                'created_at' => Carbon::now()->subDays(rand(1, 30)),
                'updated_at' => Carbon::now()->subDays(rand(1, 30)),
            ]);
        }
        
        echo "  ✓ Added 5 favorite products\n";
    } else {
        $count = DB::table('favorites')->where('user_id', $user->id)->count();
        echo "  ✓ Favorites already exist ({$count} favorites)\n";
    }
    
    echo "\n";
}

echo "==============================================\n";
echo "✅ Completed! All customers now have orders and favorites.\n";
echo "==============================================\n\n";
echo "Available customer accounts:\n";
foreach ($customers as $customer) {
    echo "  • {$customer->email}\n";
}
echo "\nTest URLs:\n";
echo "  • http://127.0.0.1:8000/musteri/tekrar-siparis (Tekrar Sipariş)\n";
echo "  • http://127.0.0.1:8000/musteri/siparislerim (Sipariş Geçmişi)\n";
echo "  • http://127.0.0.1:8000/musteri/iade-iptal (İade & İptal)\n";
echo "  • http://127.0.0.1:8000/musteri/favorilerim (Favorilerim)\n";

