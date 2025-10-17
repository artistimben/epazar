<?php

require_once __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Vendor;
use Illuminate\Support\Facades\Hash;

echo "Creating test users...\n";

// Admin User
$admin = User::firstOrCreate(
    ['email' => 'admin@test.com'],
    [
        'name' => 'Admin User',
        'email' => 'admin@test.com',
        'password' => Hash::make('admin123'),
        'role' => 'admin',
        'email_verified_at' => now(),
    ]
);
echo "Admin created: admin@test.com / admin123\n";

// Vendor User
$vendorUser = User::firstOrCreate(
    ['email' => 'vendor@test.com'],
    [
        'name' => 'Test Vendor',
        'email' => 'vendor@test.com',
        'password' => Hash::make('vendor123'),
        'role' => 'vendor',
        'email_verified_at' => now(),
    ]
);

// Create vendor profile if doesn't exist
if (!$vendorUser->vendor) {
    Vendor::create([
        'user_id' => $vendorUser->id,
        'business_name' => 'Test Vendor Store',
        'business_email' => 'vendor@test.com',
        'contact_person' => 'Test Vendor',
        'phone' => '05551234567',
        'address' => 'Test Address',
        'tax_number' => '1234567890',
        'status' => 'active',
    ]);
}
echo "Vendor created: vendor@test.com / vendor123\n";

// Customer User
$customer = User::firstOrCreate(
    ['email' => 'customer@test.com'],
    [
        'name' => 'Test Customer',
        'email' => 'customer@test.com',
        'password' => Hash::make('customer123'),
        'role' => 'customer',
        'email_verified_at' => now(),
    ]
);
echo "Customer created: customer@test.com / customer123\n";

echo "\nTest users created successfully!\n";
echo "Login credentials:\n";
echo "Admin: admin@test.com / admin123\n";
echo "Vendor: vendor@test.com / vendor123\n";
echo "Customer: customer@test.com / customer123\n";
