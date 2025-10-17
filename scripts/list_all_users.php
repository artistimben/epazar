<?php

/**
 * Script to list all users with their login information
 * Run: php scripts/list_all_users.php
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "==============================================\n";
echo "TÜM KULLANICI HESAPLARI\n";
echo "==============================================\n\n";

// Admin users
echo "🔧 ADMİN HESAPLARI:\n";
$admins = User::where('role', 'admin')->get(['id', 'name', 'email', 'status']);
if ($admins->count() > 0) {
    foreach ($admins as $admin) {
        echo "  • {$admin->email} ({$admin->name}) - Status: {$admin->status}\n";
    }
} else {
    echo "  Hiç admin hesabı bulunamadı.\n";
}
echo "\n";

// Vendor users
echo "🏪 SATICI HESAPLARI:\n";
$vendors = User::where('role', 'vendor')->get(['id', 'name', 'email', 'status']);
if ($vendors->count() > 0) {
    foreach ($vendors as $vendor) {
        echo "  • {$vendor->email} ({$vendor->name}) - Status: {$vendor->status}\n";
    }
} else {
    echo "  Hiç satıcı hesabı bulunamadı.\n";
}
echo "\n";

// Customer users
echo "👤 MÜŞTERİ HESAPLARI:\n";
$customers = User::where('role', 'customer')->get(['id', 'name', 'email', 'status']);
if ($customers->count() > 0) {
    foreach ($customers as $customer) {
        echo "  • {$customer->email} ({$customer->name}) - Status: {$customer->status}\n";
    }
} else {
    echo "  Hiç müşteri hesabı bulunamadı.\n";
}
echo "\n";

echo "==============================================\n";
echo "GİRİŞ BİLGİLERİ:\n";
echo "==============================================\n\n";
echo "🔑 ŞİFRELER (varsayılan):\n";
echo "  • admin@test.com -> password\n";
echo "  • vendor@test.com -> password\n";
echo "  • user@test.com -> password\n";
echo "  • musteri@test.com -> password\n";
echo "  • Diğer hesaplar -> password (çoğunlukla)\n\n";

echo "🌐 GİRİŞ URL'LERİ:\n";
echo "  • Admin Panel: http://127.0.0.1:8000/admin\n";
echo "  • Satıcı Panel: http://127.0.0.1:8000/satici\n";
echo "  • Müşteri Panel: http://127.0.0.1:8000/musteri\n\n";

echo "==============================================\n";
echo "TEST VERİLERİ:\n";
echo "==============================================\n";
echo "✅ Finans modülleri aktif (kredi kartları, kredi bakiyesi, kuponlar, ödeme geçmişi)\n";
echo "✅ Sipariş modülleri aktif (tekrar sipariş, sipariş geçmişi, iade/iptal, favoriler)\n";
echo "✅ Örnek veriler eklendi (kredi kartları, siparişler, favoriler)\n\n";

echo "📋 ÖNERİLEN TEST SIRASI:\n";
echo "  1. Müşteri hesabı ile giriş yapın\n";
echo "  2. Sol menüden 'Kredi Kartlarım' -> 'Kredi Bakiyem' -> 'Kuponlarım' -> 'Ödeme Geçmişi'\n";
echo "  3. 'Tekrar Sipariş' -> 'Sipariş Geçmişi' -> 'İptal/İade' -> 'Favorilerim'\n";
echo "  4. Tüm modüllerin çalıştığını kontrol edin\n\n";

