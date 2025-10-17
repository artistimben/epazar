<?php

require_once __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\EliteMembership;
use App\Models\CustomerPoint;

echo "Test verileri oluşturuluyor...\n";

$user = User::first();
if (!$user) {
    echo "Kullanıcı bulunamadı!\n";
    exit(1);
}

echo "Kullanıcı: {$user->name}\n";

// Elite üyelik oluştur
$membership = $user->eliteMembership;
if (!$membership) {
    $membership = EliteMembership::create([
        'user_id' => $user->id,
        'tier' => 'bronze',
        'points' => 150,
        'lifetime_spending' => 2500,
        'is_active' => true,
        'membership_start_date' => now()->subMonths(6),
        'points_reset_date' => now()->addYear(),
    ]);
    echo "Elite üyelik oluşturuldu.\n";
} else {
    echo "Elite üyelik zaten mevcut.\n";
}

// Test puanları oluştur
$points = [
    ['amount' => 100, 'source' => 'purchase', 'source_id' => 1, 'description' => 'Sipariş #1234'],
    ['amount' => 50, 'source' => 'review', 'source_id' => 1, 'description' => 'Ürün değerlendirmesi'],
    ['amount' => 25, 'source' => 'photo_review', 'source_id' => 1, 'description' => 'Fotoğraflı değerlendirme'],
    ['amount' => 75, 'source' => 'purchase', 'source_id' => 2, 'description' => 'Sipariş #5678'],
    ['amount' => 30, 'source' => 'referral', 'source_id' => null, 'description' => 'Arkadaş daveti'],
];

foreach ($points as $pointData) {
    $user->awardPoints(
        $pointData['amount'],
        $pointData['source'],
        $pointData['source_id'],
        $pointData['description']
    );
}

echo "Test puanları oluşturuldu.\n";
echo "Toplam aktif puan: " . $user->getTotalActivePoints() . "\n";
echo "Elite üyelik seviyesi: " . $membership->getTierName() . "\n";

echo "Test verileri başarıyla oluşturuldu!\n";
