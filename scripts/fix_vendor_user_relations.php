<?php

/**
 * Script to fix vendor-user relations
 * Run: php scripts/fix_vendor_user_relations.php
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Vendor;

echo "==============================================\n";
echo "FIXING VENDOR-USER RELATIONS\n";
echo "==============================================\n\n";

// Get vendor users
$vendorUsers = User::where('role', 'vendor')->get();

echo "Found " . $vendorUsers->count() . " vendor users:\n";
foreach ($vendorUsers as $user) {
    echo "  • {$user->email} ({$user->name})\n";
}
echo "\n";

// Get available vendors
$vendors = Vendor::all();

echo "Found " . $vendors->count() . " vendors:\n";
foreach ($vendors as $vendor) {
    echo "  • {$vendor->name} (ID: {$vendor->id})\n";
}
echo "\n";

// Create vendor-user relations
foreach ($vendorUsers as $index => $user) {
    if ($index < $vendors->count()) {
        $vendor = $vendors[$index];
        
        // Check if user already has a vendor relation
        if (!$user->vendor) {
            // Create vendor relation by updating user_id in vendors table
            $vendor->user_id = $user->id;
            $vendor->save();
            
            echo "✅ Linked {$user->email} to vendor '{$vendor->name}'\n";
        } else {
            echo "ℹ️  {$user->email} already has vendor relation\n";
        }
    }
}

echo "\n";

// Verify relations
echo "==============================================\n";
echo "VERIFICATION:\n";
echo "==============================================\n";

foreach ($vendorUsers as $user) {
    $vendor = $user->vendor;
    if ($vendor) {
        echo "✅ {$user->email} -> {$vendor->name} (ID: {$vendor->id})\n";
    } else {
        echo "❌ {$user->email} -> No vendor relation\n";
    }
}

echo "\n==============================================\n";
echo "✅ Vendor-user relations fixed!\n";
echo "Now you can login to vendor panel.\n";
echo "==============================================\n";
