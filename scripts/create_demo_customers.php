<?php

require_once __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\\Contracts\\Console\\Kernel')->bootstrap();

use Illuminate\Support\Facades\Hash;
use App\Models\User;

$users = [
    ['name' => 'Demo User', 'email' => 'user@example.com', 'password' => 'password123'],
    ['name' => 'Test User', 'email' => 'test@test.com', 'password' => 'test123'],
];

foreach ($users as $u) {
    $user = User::where('email', $u['email'])->first();
    if (!$user) {
        User::create([
            'name' => $u['name'],
            'email' => $u['email'],
            'password' => Hash::make($u['password']),
            'role' => 'customer',
            'status' => 'active'
        ]);
        echo "✅ Created: {$u['email']} | {$u['password']}\n";
    } else {
        $user->password = Hash::make($u['password']);
        $user->role = 'customer';
        $user->status = 'active';
        $user->save();
        echo "✅ Updated: {$u['email']} | {$u['password']}\n";
    }
}


