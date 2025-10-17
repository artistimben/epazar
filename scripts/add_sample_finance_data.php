<?php

/**
 * Script to add sample finance data for testing customer finance modules
 * Run: php scripts/add_sample_finance_data.php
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

echo "Adding sample finance data...\n\n";

// Get a customer user (role = 'customer')
$user = User::where('role', 'customer')->first();

if (!$user) {
    echo "No customer users found. Creating a sample customer...\n";
    $user = User::create([
        'name' => 'Test Müşteri',
        'email' => 'musteri@test.com',
        'password' => bcrypt('password123'),
        'role' => 'customer',
        'status' => 'active',
        'phone' => '05551234567',
    ]);
    echo "Created user: {$user->email} (password: password123)\n\n";
} else {
    echo "Using existing customer: {$user->email}\n\n";
}

// 1. Add sample credit cards
echo "Adding sample credit cards...\n";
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
    echo "✓ Added 2 credit cards\n\n";
} else {
    echo "✓ Credit cards already exist\n\n";
}

// 2. Add/Update customer credit balance
echo "Setting up customer credit balance...\n";
$credit = $user->credit;
if (!$credit) {
    $credit = CustomerCredit::create([
        'user_id' => $user->id,
        'balance' => 150.00,
        'total_earned' => 500.00,
        'total_spent' => 350.00,
        'points' => 250,
    ]);
    echo "✓ Created credit account with 150.00 ₺ balance and 250 points\n\n";
} else {
    $credit->update([
        'balance' => 150.00,
        'total_earned' => 500.00,
        'total_spent' => 350.00,
        'points' => 250,
    ]);
    echo "✓ Updated credit account with 150.00 ₺ balance and 250 points\n\n";
}

// 3. Add credit transactions
echo "Adding credit transactions...\n";
if ($user->hasMany(CreditTransaction::class)->count() === 0) {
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
    echo "✓ Added 3 credit transactions\n\n";
} else {
    echo "✓ Credit transactions already exist\n\n";
}

// 4. Add sample coupons
echo "Adding sample coupons...\n";
if ($user->coupons()->count() === 0) {
    // Active coupons
    CustomerCoupon::create([
        'user_id' => $user->id,
        'code' => 'WELCOME50',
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
        'code' => 'FREESHIP',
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
        'code' => 'SUMMER100',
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
        'code' => 'SPRING20',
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
        'code' => 'EXPIRED50',
        'title' => 'Süresi Dolmuş Kupon',
        'description' => '%50 indirim kuponu',
        'type' => 'percentage',
        'value' => 50.00,
        'min_purchase' => 100.00,
        'valid_until' => Carbon::now()->subDays(5),
        'is_active' => true,
        'is_used' => false,
    ]);

    echo "✓ Added 5 coupons (3 active, 1 used, 1 expired)\n\n";
} else {
    echo "✓ Coupons already exist\n\n";
}

// 5. Add payment history
echo "Adding payment history...\n";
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

    echo "✓ Added 6 payment records (4 completed, 1 failed, 1 refunded)\n\n";
} else {
    echo "✓ Payment history already exists\n\n";
}

echo "✅ All sample finance data has been added successfully!\n\n";
echo "You can now login with:\n";
echo "Email: {$user->email}\n";
echo "Password: " . ($user->email === 'musteri@test.com' ? 'password123' : '(your existing password)') . "\n\n";
echo "Visit these URLs to test:\n";
echo "- http://127.0.0.1:8000/musteri/kredi-kartlarim\n";
echo "- http://127.0.0.1:8000/musteri/kredi-bakiyem\n";
echo "- http://127.0.0.1:8000/musteri/kuponlarim\n";
echo "- http://127.0.0.1:8000/musteri/odeme-gecmisi\n";

