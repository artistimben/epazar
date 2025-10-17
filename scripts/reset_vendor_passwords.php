<?php

require_once __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\\Contracts\\Console\\Kernel')->bootstrap();

use Illuminate\Support\Facades\Hash;
use App\Models\Vendor;

$newPassword = $argv[1] ?? 'Vendor123!';

$vendors = Vendor::with('user')->orderBy('id')->get();

if ($vendors->isEmpty()) {
    echo "No vendors found.\n";
    exit(0);
}

foreach ($vendors as $v) {
    $user = $v->user;
    if (!$user) {
        continue;
    }
    // Only reset for actual vendor users; avoid touching admin accounts
    if (strtolower((string) $user->role) !== 'vendor') {
        continue;
    }
    $user->password = Hash::make($newPassword);
    $user->save();
    printf("[%d] %s | %s | %s | status=%s | temp_password=%s\n",
        $v->id,
        $user->email,
        $user->name,
        $v->business_name,
        $v->status ?? '-',
        $newPassword
    );
}


