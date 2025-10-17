<?php

require_once __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Hash;
use App\Models\User;

$email = $argv[1] ?? 'admin@ticaret.com';
$password = $argv[2] ?? 'AdminSecure123!';
$name = $argv[3] ?? 'System Admin';

try {
    $user = User::where('email', $email)->first();

    if (!$user) {
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
            'status' => 'active',
        ]);
        echo "✅ Created admin user: {$email}\n";
    } else {
        $updated = false;
        if ($user->role !== 'admin') { $user->role = 'admin'; $updated = true; }
        if ($user->status !== 'active') { $user->status = 'active'; $updated = true; }
        // Always reset password to provided one for recovery
        $user->password = Hash::make($password);
        $updated = true;
        if ($updated) {
            $user->save();
            echo "✅ Updated admin user: {$email}\n";
        } else {
            echo "ℹ️ Admin user already configured: {$email}\n";
        }
    }

    echo "Login with -> Email: {$email} | Password: {$password}\n";
    exit(0);
} catch (Throwable $e) {
    fwrite(STDERR, "❌ Error: " . $e->getMessage() . "\n");
    exit(1);
}


