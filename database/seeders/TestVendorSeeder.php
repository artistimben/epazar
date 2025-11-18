<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class TestVendorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if user already exists
        $existingUser = DB::connection('users_db')
            ->table('users')
            ->where('email', 'satici@satici.com')
            ->first();

        if ($existingUser) {
            $this->command->info('User already exists!');
            $userId = $existingUser->id;
        } else {
            // Create vendor user
            $userId = (string) Str::uuid();
            DB::connection('users_db')->table('users')->insert([
                'id' => $userId,
                'name' => 'Test Satıcı',
                'email' => 'satici@satici.com',
                'password' => Hash::make('123456'),
                'phone' => '05551234567',
                'role' => 'vendor',
                'is_active' => 1,
                'status' => 'active',
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $this->command->info('Vendor user created!');
        }

        // Check if vendor profile already exists
        $existingVendor = DB::connection('products_db')
            ->table('vendors')
            ->where('user_id', $userId)
            ->first();

        if ($existingVendor) {
            $this->command->info('Vendor profile already exists!');
        } else {
            // Create vendor profile
            DB::connection('products_db')->table('vendors')->insert([
                'id' => (string) Str::uuid(),
                'user_id' => $userId,
                'business_name' => 'Test Satıcı Mağazası',
                'business_email' => 'satici@satici.com',
                'business_phone' => '05551234567',
                'tax_number' => '1234567890',
                'business_address' => 'Test Adres, İstanbul',
                'description' => 'Test satıcı hesabı',
                'status' => 'active',
                'verification_status' => 'verified',
                'commission_rate' => 10.00,
                'total_sales' => 0,
                'total_products' => 0,
                'total_orders' => 0,
                'rating' => 0,
                'review_count' => 0,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $this->command->info('Vendor profile created!');
        }

        $this->command->info('Test vendor setup completed!');
        $this->command->info('Email: satici@satici.com');
        $this->command->info('Password: 123456');
    }
}

