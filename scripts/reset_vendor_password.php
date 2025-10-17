<?php

/**
 * Script to reset vendor password
 * Run: php scripts/reset_vendor_password.php
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "==============================================\n";
echo "RESETTING VENDOR PASSWORDS\n";
echo "==============================================\n\n";

// Reset vendor@test.com password
$vendor = User::where('email', 'vendor@test.com')->first();

if ($vendor) {
    $vendor->password = Hash::make('password');
    $vendor->save();
    
    echo "✅ vendor@test.com şifresi 'password' olarak güncellendi.\n";
    echo "   Email: vendor@test.com\n";
    echo "   Şifre: password\n";
    echo "   Role: {$vendor->role}\n";
    echo "   Status: {$vendor->status}\n\n";
} else {
    echo "❌ vendor@test.com hesabı bulunamadı!\n\n";
}

// Reset satici@test.com password
$vendor2 = User::where('email', 'satici@test.com')->first();

if ($vendor2) {
    $vendor2->password = Hash::make('password');
    $vendor2->save();
    
    echo "✅ satici@test.com şifresi 'password' olarak güncellendi.\n";
    echo "   Email: satici@test.com\n";
    echo "   Şifre: password\n";
    echo "   Role: {$vendor2->role}\n";
    echo "   Status: {$vendor2->status}\n\n";
} else {
    echo "❌ satici@test.com hesabı bulunamadı!\n\n";
}

// Reset admin passwords too
$admin = User::where('email', 'admin@test.com')->first();

if ($admin) {
    $admin->password = Hash::make('password');
    $admin->save();
    
    echo "✅ admin@test.com şifresi 'password' olarak güncellendi.\n";
    echo "   Email: admin@test.com\n";
    echo "   Şifre: password\n";
    echo "   Role: {$admin->role}\n";
    echo "   Status: {$admin->status}\n\n";
} else {
    echo "❌ admin@test.com hesabı bulunamadı!\n\n";
}

// Reset customer passwords
$customers = User::where('role', 'customer')->get();
foreach ($customers as $customer) {
    $customer->password = Hash::make('password');
    $customer->save();
}

echo "✅ Tüm müşteri şifreleri 'password' olarak güncellendi.\n";
echo "   (" . $customers->count() . " müşteri hesabı)\n\n";

echo "==============================================\n";
echo "GÜNCEL GİRİŞ BİLGİLERİ:\n";
echo "==============================================\n\n";

echo "🔧 ADMIN:\n";
echo "  • admin@test.com / password\n\n";

echo "🏪 SATICI:\n";
echo "  • vendor@test.com / password\n";
echo "  • satici@test.com / password\n\n";

echo "👤 MÜŞTERİ:\n";
echo "  • user@test.com / password\n";
echo "  • musteri@test.com / password\n";
echo "  • satici2@test.com / password\n";
echo "  • user@example.com / password\n";
echo "  • test@test.com / password\n";
echo "  • customer@test.com / password\n\n";

echo "🌐 PANEL URL'LERİ:\n";
echo "  • Admin: http://127.0.0.1:8000/admin\n";
echo "  • Satıcı: http://127.0.0.1:8000/satici\n";
echo "  • Müşteri: http://127.0.0.1:8000/musteri\n\n";

echo "✅ Artık tüm hesaplar 'password' şifresi ile giriş yapabilir!\n";
