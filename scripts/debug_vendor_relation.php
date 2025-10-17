<?php

/**
 * Script to debug vendor-user relation
 * Run: php scripts/debug_vendor_relation.php
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Vendor;

echo "==============================================\n";
echo "DEBUGGING VENDOR RELATION\n";
echo "==============================================\n\n";

// Check vendor@test.com
$user = User::where('email', 'vendor@test.com')->first();

if ($user) {
    echo "User found:\n";
    echo "  ID: {$user->id}\n";
    echo "  Name: {$user->name}\n";
    echo "  Email: {$user->email}\n";
    echo "  Role: {$user->role}\n\n";
    
    // Check vendor relation
    $vendor = $user->vendor;
    if ($vendor) {
        echo "Vendor relation found:\n";
        echo "  Vendor ID: {$vendor->id}\n";
        echo "  Business Name: {$vendor->business_name}\n";
        echo "  Status: {$vendor->status}\n";
    } else {
        echo "❌ No vendor relation found!\n";
        
        // Check if vendor exists in database
        $vendorRecord = Vendor::where('user_id', $user->id)->first();
        if ($vendorRecord) {
            echo "But vendor record exists in DB:\n";
            echo "  Vendor ID: {$vendorRecord->id}\n";
            echo "  Business Name: {$vendorRecord->business_name}\n";
        } else {
            echo "No vendor record in database either!\n";
        }
    }
} else {
    echo "❌ User vendor@test.com not found!\n";
}

echo "\n==============================================\n";

// Check all vendor users
echo "All vendor users:\n";
$vendorUsers = User::where('role', 'vendor')->get();
foreach ($vendorUsers as $u) {
    $v = $u->vendor;
    echo "  {$u->email}: " . ($v ? "Vendor ID {$v->id}" : "No vendor") . "\n";
}

echo "\n==============================================\n";

// Check all vendors
echo "All vendors:\n";
$vendors = Vendor::all();
foreach ($vendors as $v) {
    echo "  Vendor ID {$v->id}: user_id = {$v->user_id}\n";
}
