<?php

/**
 * Script to add sample finance data for ALL customer accounts
 * Run: php scripts/add_finance_data_all_customers.php
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\CustomerCreditCard;
use App\Models\CustomerCredit;
use App\Models\CustomerCoupon;
use App\Models\PaymentHistory;
use App\Models\CreditTransaction;
use Carbon\Carbon;

echo "==============================================\n";
echo "Adding sample finance data to ALL customers...\n";
echo "==============================================\n\n";

// Get all customer users
$customers = User::where('role', 'customer')->get();

if ($customers->isEmpty()) {
    echo "❌ No customer users found in database.\n";
    exit(1);
}

echo "Found " . $customers->count() . " customer(s).\n\n";

foreach ($customers as $user) {
    echo "----------------------------------------\n";
    echo "Processing: {$user->name} ({$user->email})\n";
    echo "----------------------------------------\n";
    
    // 1. Add sample credit cards
    if ($user->creditCards()->count() === 0) {
        CustomerCreditCard::create([
            'user_id' => $user->id,
            'card_name' => 'Banka Kartım',
            'card_number_masked' => '****-****-****-1234',
            'card_type' => 'Visa',
            'expiry_month' => '12',
            'expiry_year' => '2026',
            'token' => 'tok_' . uniqid(),
            'is_default' => true,
            'is_active' => true,
        ]);

        CustomerCreditCard::create([
            'user_id' => $user->id,
            'card_name' => 'İş Kartım',
            'card_number_masked' => '****-****-****-5678',
            'card_type' => 'MasterCard',
            'expiry_month' => '06',
            'expiry_year' => '2027',
            'token' => 'tok_' . uniqid(),
            'is_default' => false,
            'is_active' => true,
        ]);
        echo "  ✓ Added 2 credit cards\n";
    } else {
        echo "  ✓ Credit cards already exist ({$user->creditCards()->count()} cards)\n";
    }

    // 2. Add/Update customer credit balance
    $credit = $user->credit;
    if (!$credit) {
        $credit = CustomerCredit::create([
            'user_id' => $user->id,
            'balance' => 150.00,
            'total_earned' => 500.00,
            'total_spent' => 350.00,
            'points' => 250,
        ]);
        echo "  ✓ Created credit account (150.00 ₺ balance, 250 points)\n";
    } else {
        $credit->update([
            'balance' => 150.00,
            'total_earned' => 500.00,
            'total_spent' => 350.00,
            'points' => 250,
        ]);
        echo "  ✓ Updated credit account (150.00 ₺ balance, 250 points)\n";
    }

    // 3. Add credit transactions
    $transactionCount = CreditTransaction::where('user_id', $user->id)->count();
    if ($transactionCount === 0) {
        CreditTransaction::create([
            'user_id' => $user->id,
            'type' => 'earned',
            'amount' => 50.00,
            'description' => 'Alışveriş iadesi',
            'reference_type' => 'order',
            'reference_id' => 1,
            'balance_after' => 150.00,
            'created_at' => Carbon::now()->subDays(5),
        ]);

        CreditTransaction::create([
            'user_id' => $user->id,
            'type' => 'spent',
            'amount' => 25.00,
            'description' => 'Sipariş ödemesinde kullanıldı',
            'reference_type' => 'order',
            'reference_id' => 2,
            'balance_after' => 100.00,
            'created_at' => Carbon::now()->subDays(3),
        ]);

        CreditTransaction::create([
            'user_id' => $user->id,
            'type' => 'earned',
            'amount' => 100.00,
            'description' => 'Hoş geldin bonusu',
            'reference_type' => 'bonus',
            'reference_id' => null,
            'balance_after' => 125.00,
            'created_at' => Carbon::now()->subDays(1),
        ]);
        echo "  ✓ Added 3 credit transactions\n";
    } else {
        echo "  ✓ Credit transactions already exist ({$transactionCount} transactions)\n";
    }

    // 4. Add sample coupons
    if ($user->coupons()->count() === 0) {
        $uniqueId = strtoupper(substr(md5($user->id . time()), 0, 6));
        
        // Active coupons
        CustomerCoupon::create([
            'user_id' => $user->id,
            'code' => 'WELCOME50-' . $uniqueId,
            'title' => 'Hoş Geldin İndirimi',
            'description' => 'İlk alışverişinizde %50 indirim',
            'type' => 'percentage',
            'value' => 50.00,
            'min_purchase' => 100.00,
            'max_discount' => 200.00,
            'valid_until' => Carbon::now()->addDays(30),
            'is_active' => true,
            'is_used' => false,
        ]);

        CustomerCoupon::create([
            'user_id' => $user->id,
            'code' => 'FREESHIP-' . $uniqueId,
            'title' => 'Ücretsiz Kargo',
            'description' => 'Tüm siparişlerde ücretsiz kargo',
            'type' => 'free_shipping',
            'value' => 0,
            'min_purchase' => 50.00,
            'valid_until' => Carbon::now()->addDays(15),
            'is_active' => true,
            'is_used' => false,
        ]);

        CustomerCoupon::create([
            'user_id' => $user->id,
            'code' => 'SUMMER100-' . $uniqueId,
            'title' => 'Yaz İndirimi',
            'description' => '100 TL indirim kuponu',
            'type' => 'fixed',
            'value' => 100.00,
            'min_purchase' => 500.00,
            'valid_until' => Carbon::now()->addDays(7),
            'is_active' => true,
            'is_used' => false,
        ]);

        // Used coupon
        CustomerCoupon::create([
            'user_id' => $user->id,
            'code' => 'SPRING20-' . $uniqueId,
            'title' => 'Bahar İndirimi',
            'description' => '%20 indirim kuponu',
            'type' => 'percentage',
            'value' => 20.00,
            'min_purchase' => 200.00,
            'valid_until' => Carbon::now()->addMonth(),
            'is_active' => true,
            'is_used' => true,
            'used_at' => Carbon::now()->subDays(10),
        ]);

        // Expired coupon
        CustomerCoupon::create([
            'user_id' => $user->id,
            'code' => 'EXPIRED50-' . $uniqueId,
            'title' => 'Süresi Dolmuş Kupon',
            'description' => '%50 indirim kuponu',
            'type' => 'percentage',
            'value' => 50.00,
            'min_purchase' => 100.00,
            'valid_until' => Carbon::now()->subDays(5),
            'is_active' => true,
            'is_used' => false,
        ]);

        echo "  ✓ Added 5 coupons (3 active, 1 used, 1 expired)\n";
    } else {
        echo "  ✓ Coupons already exist ({$user->coupons()->count()} coupons)\n";
    }

    // 5. Add payment history
    if ($user->paymentHistory()->count() === 0) {
        PaymentHistory::create([
            'user_id' => $user->id,
            'order_id' => null,
            'transaction_id' => 'TXN' . uniqid(),
            'payment_method' => 'Kredi Kartı',
            'card_last4' => '1234',
            'amount' => 299.99,
            'currency' => 'TRY',
            'status' => 'completed',
            'created_at' => Carbon::now()->subDays(15),
        ]);

        PaymentHistory::create([
            'user_id' => $user->id,
            'order_id' => null,
            'transaction_id' => 'TXN' . uniqid(),
            'payment_method' => 'Kredi Kartı',
            'card_last4' => '5678',
            'amount' => 149.50,
            'currency' => 'TRY',
            'status' => 'completed',
            'created_at' => Carbon::now()->subDays(10),
        ]);

        PaymentHistory::create([
            'user_id' => $user->id,
            'order_id' => null,
            'transaction_id' => 'TXN' . uniqid(),
            'payment_method' => 'Havale/EFT',
            'card_last4' => null,
            'amount' => 599.00,
            'currency' => 'TRY',
            'status' => 'completed',
            'created_at' => Carbon::now()->subDays(7),
        ]);

        PaymentHistory::create([
            'user_id' => $user->id,
            'order_id' => null,
            'transaction_id' => 'TXN' . uniqid(),
            'payment_method' => 'Kredi Kartı',
            'card_last4' => '1234',
            'amount' => 89.90,
            'currency' => 'TRY',
            'status' => 'failed',
            'created_at' => Carbon::now()->subDays(3),
        ]);

        PaymentHistory::create([
            'user_id' => $user->id,
            'order_id' => null,
            'transaction_id' => 'TXN' . uniqid(),
            'payment_method' => 'Kredi Kartı',
            'card_last4' => '1234',
            'amount' => 199.00,
            'currency' => 'TRY',
            'status' => 'refunded',
            'created_at' => Carbon::now()->subDays(2),
        ]);

        PaymentHistory::create([
            'user_id' => $user->id,
            'order_id' => null,
            'transaction_id' => 'TXN' . uniqid(),
            'payment_method' => 'Kredi Kartı',
            'card_last4' => '5678',
            'amount' => 449.99,
            'currency' => 'TRY',
            'status' => 'completed',
            'created_at' => Carbon::now()->subHours(5),
        ]);

        echo "  ✓ Added 6 payment records (4 completed, 1 failed, 1 refunded)\n";
    } else {
        echo "  ✓ Payment history already exists ({$user->paymentHistory()->count()} records)\n";
    }
    
    echo "\n";
}

echo "==============================================\n";
echo "✅ Completed! All customers now have finance data.\n";
echo "==============================================\n\n";
echo "Available customer accounts:\n";
foreach ($customers as $customer) {
    echo "  • {$customer->email}\n";
}
echo "\nTest URLs:\n";
echo "  • http://127.0.0.1:8000/musteri/kredi-kartlarim\n";
echo "  • http://127.0.0.1:8000/musteri/kredi-bakiyem\n";
echo "  • http://127.0.0.1:8000/musteri/kuponlarim\n";
echo "  • http://127.0.0.1:8000/musteri/odeme-gecmisi\n";

