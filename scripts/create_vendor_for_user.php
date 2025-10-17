<?php

/**
 * Script to create vendor record for vendor@test.com
 * Run: php scripts/create_vendor_for_user.php
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Vendor;

echo "==============================================\n";
echo "CREATING VENDOR RECORDS FOR USERS\n";
echo "==============================================\n\n";

// Get vendor users
$vendorUsers = User::where('role', 'vendor')->get();

foreach ($vendorUsers as $user) {
    echo "Processing: {$user->email}\n";
    
    // Check if user already has a vendor record
    $existingVendor = Vendor::where('user_id', $user->id)->first();
    
    if ($existingVendor) {
        echo "  ✅ Already has vendor record (ID: {$existingVendor->id})\n";
    } else {
        // Create vendor record
        $vendor = Vendor::create([
            'user_id' => $user->id,
            'business_name' => $user->name . ' Mağazası',
            'business_email' => $user->email,
            'business_phone' => '05551234567',
            'tax_number' => '1234567890',
            'business_address' => json_encode([
                'address' => 'Test Mahallesi, Test Sokak No:1',
                'city' => 'İstanbul',
                'district' => 'Kadıköy',
                'postal_code' => '34000'
            ]),
            'description' => 'Test satıcı hesabı',
            'status' => 'active',
            'verification_status' => 'verified',
            'commission_rate' => 5.0,
            'total_sales' => 0,
            'total_products' => 0,
            'total_orders' => 0,
        ]);
        
        echo "  ✅ Created vendor record (ID: {$vendor->id})\n";
    }
    
    echo "\n";
}

// Verify all relations
echo "==============================================\n";
echo "VERIFICATION:\n";
echo "==============================================\n";

foreach ($vendorUsers as $user) {
    $vendor = $user->vendor;
    if ($vendor) {
        echo "✅ {$user->email} -> Vendor ID: {$vendor->id} ({$vendor->business_name})\n";
    } else {
        echo "❌ {$user->email} -> No vendor record\n";
    }
}

echo "\n==============================================\n";
echo "✅ Vendor records created successfully!\n";
echo "Now vendor@test.com can access the vendor panel.\n";
echo "==============================================\n";
