<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MicroserviceUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Admin Hesabı Oluştur (users_db)
        $this->createAdmin();
        
        // 2. 2 Müşteri Hesabı Oluştur (users_db)
        $this->createCustomers();
        
        // 3. 10 Satıcı (Vendor) Hesabı Oluştur (users_db + products_db)
        $this->createVendors();
        
        $this->command->info('✅ Admin, müşteri ve satıcı hesapları başarıyla oluşturuldu!');
    }

    /**
     * Admin hesabı oluştur
     */
    private function createAdmin(): void
    {
        DB::connection('users_db')->table('users')->insert([
            'id' => Str::uuid(),
            'name' => 'Sistem Yöneticisi',
            'email' => 'admin@boztech.com',
            'password' => Hash::make('admin123'),
            'phone' => '+90 532 123 4567',
            'role' => 'admin',
            'is_active' => true,
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info('✓ Admin hesabı oluşturuldu (admin@boztech.com / admin123)');
    }

    /**
     * 2 Müşteri hesabı oluştur
     */
    private function createCustomers(): void
    {
        $customers = [
            [
                'name' => 'Ahmet Yılmaz',
                'email' => 'ahmet.yilmaz@gmail.com',
                'phone' => '+90 532 234 5678',
                'tc_no' => '12345678901',
                'birth_date' => '1985-05-15',
                'gender' => 'male',
                'address' => 'Atatürk Mah. Cumhuriyet Cad. No:123 Daire:5',
                'city' => 'İstanbul',
                'district' => 'Kadıköy',
                'postal_code' => '34710',
            ],
            [
                'name' => 'Ayşe Demir',
                'email' => 'ayse.demir@hotmail.com',
                'phone' => '+90 533 345 6789',
                'tc_no' => '98765432109',
                'birth_date' => '1990-08-22',
                'gender' => 'female',
                'address' => 'İnönü Mah. Gazi Cad. No:45 Kat:3',
                'city' => 'Ankara',
                'district' => 'Çankaya',
                'postal_code' => '06100',
            ],
        ];

        foreach ($customers as $customer) {
            $userId = Str::uuid();
            
            // User kaydı (users_db)
            DB::connection('users_db')->table('users')->insert([
                'id' => $userId,
                'name' => $customer['name'],
                'email' => $customer['email'],
                'password' => Hash::make('12345678'),
                'phone' => $customer['phone'],
                'role' => 'customer',
                'is_active' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Müşteri detay bilgileri (users_db - customer_profiles tablosu)
            DB::connection('users_db')->table('customer_profiles')->insert([
                'id' => Str::uuid(),
                'user_id' => $userId,
                'tc_no' => $customer['tc_no'],
                'birth_date' => $customer['birth_date'],
                'gender' => $customer['gender'],
                'address' => $customer['address'],
                'city' => $customer['city'],
                'district' => $customer['district'],
                'postal_code' => $customer['postal_code'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Müşteri puanı başlangıç (users_db)
            DB::connection('users_db')->table('customer_points')->insert([
                'id' => Str::uuid(),
                'user_id' => $userId,
                'total_points' => rand(100, 500),
                'available_points' => rand(50, 200),
                'used_points' => rand(0, 100),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->command->info("✓ Müşteri hesabı oluşturuldu ({$customer['email']} / 12345678)");
        }
    }

    /**
     * 10 Satıcı hesabı oluştur
     */
    private function createVendors(): void
    {
        $vendors = [
            [
                'name' => 'Mehmet Kaya',
                'email' => 'mehmet.kaya@teknostore.com',
                'business_name' => 'Tekno Store',
                'business_type' => 'limited',
                'tax_office' => 'Kadıköy V.D.',
                'tax_number' => '1234567890',
                'company_title' => 'Tekno Store Elektronik Tic. Ltd. Şti.',
                'authorized_person' => 'Mehmet Kaya',
                'phone' => '+90 216 456 7890',
                'mobile' => '+90 532 456 7890',
                'address' => 'Organize Sanayi Bölgesi 4. Cad. No:78',
                'city' => 'İstanbul',
                'district' => 'Kartal',
                'postal_code' => '34860',
                'category' => 'Elektronik',
                'iban' => 'TR33 0006 1005 1978 6457 8413 26',
                'bank_name' => 'İş Bankası',
            ],
            [
                'name' => 'Zeynep Çelik',
                'email' => 'zeynep@modaevi.com',
                'business_name' => 'Moda Evi',
                'business_type' => 'individual',
                'tax_office' => 'Şişli V.D.',
                'tax_number' => '2345678901',
                'company_title' => 'Zeynep Çelik',
                'authorized_person' => 'Zeynep Çelik',
                'phone' => '+90 212 234 5678',
                'mobile' => '+90 533 234 5678',
                'address' => 'Tekstil Sitesi A Blok No:45',
                'city' => 'İstanbul',
                'district' => 'Şişli',
                'postal_code' => '34360',
                'category' => 'Giyim & Moda',
                'iban' => 'TR44 0001 2009 4520 0005 0000 01',
                'bank_name' => 'Ziraat Bankası',
            ],
            [
                'name' => 'Ali Özkan',
                'email' => 'ali@evdekorasyon.com',
                'business_name' => 'Ev Dekorasyon',
                'business_type' => 'limited',
                'tax_office' => 'Ankara V.D.',
                'tax_number' => '3456789012',
                'company_title' => 'Ev Dekorasyon San. ve Tic. Ltd. Şti.',
                'authorized_person' => 'Ali Özkan',
                'phone' => '+90 312 345 6789',
                'mobile' => '+90 534 345 6789',
                'address' => 'Mobilya Sitesi 2. Sokak No:12',
                'city' => 'Ankara',
                'district' => 'Yenimahalle',
                'postal_code' => '06170',
                'category' => 'Ev & Yaşam',
                'iban' => 'TR55 0006 2000 1234 0006 2987 54',
                'bank_name' => 'Garanti BBVA',
            ],
            [
                'name' => 'Fatma Aydın',
                'email' => 'fatma@kitapdunyasi.com',
                'business_name' => 'Kitap Dünyası',
                'business_type' => 'individual',
                'tax_office' => 'İzmir V.D.',
                'tax_number' => '4567890123',
                'company_title' => 'Fatma Aydın',
                'authorized_person' => 'Fatma Aydın',
                'phone' => '+90 232 456 7890',
                'mobile' => '+90 535 456 7890',
                'address' => 'Kültür Mah. Kitap Sok. No:23',
                'city' => 'İzmir',
                'district' => 'Konak',
                'postal_code' => '35250',
                'category' => 'Kitap & Kırtasiye',
                'iban' => 'TR66 0004 6006 8888 8000 1234 56',
                'bank_name' => 'Akbank',
            ],
            [
                'name' => 'Hasan Yurt',
                'email' => 'hasan@spor365.com',
                'business_name' => 'Spor 365',
                'business_type' => 'limited',
                'tax_office' => 'Bursa V.D.',
                'tax_number' => '5678901234',
                'company_title' => 'Spor 365 Tic. Ltd. Şti.',
                'authorized_person' => 'Hasan Yurt',
                'phone' => '+90 224 567 8901',
                'mobile' => '+90 536 567 8901',
                'address' => 'Sanayi Mah. Spor Cad. No:67',
                'city' => 'Bursa',
                'district' => 'Osmangazi',
                'postal_code' => '16220',
                'category' => 'Spor & Outdoor',
                'iban' => 'TR77 0009 9012 3456 7890 1234 56',
                'bank_name' => 'Yapı Kredi',
            ],
            [
                'name' => 'Elif Güneş',
                'email' => 'elif@kozmetikdunyasi.com',
                'business_name' => 'Kozmetik Dünyası',
                'business_type' => 'limited',
                'tax_office' => 'Antalya V.D.',
                'tax_number' => '6789012345',
                'company_title' => 'Kozmetik Dünyası San. Tic. Ltd. Şti.',
                'authorized_person' => 'Elif Güneş',
                'phone' => '+90 242 678 9012',
                'mobile' => '+90 537 678 9012',
                'address' => 'Güzellik Plaza Kat:5',
                'city' => 'Antalya',
                'district' => 'Muratpaşa',
                'postal_code' => '07100',
                'category' => 'Kozmetik & Kişisel Bakım',
                'iban' => 'TR88 0001 5001 5800 7301 2345 67',
                'bank_name' => 'Vakıfbank',
            ],
            [
                'name' => 'Mustafa Şahin',
                'email' => 'mustafa@otomobildunyasi.com',
                'business_name' => 'Otomobil Dünyası',
                'business_type' => 'limited',
                'tax_office' => 'Kocaeli V.D.',
                'tax_number' => '7890123456',
                'company_title' => 'Otomobil Dünyası Oto. Tic. Ltd. Şti.',
                'authorized_person' => 'Mustafa Şahin',
                'phone' => '+90 262 789 0123',
                'mobile' => '+90 538 789 0123',
                'address' => 'Sanayi Sitesi D Blok No:34',
                'city' => 'Kocaeli',
                'district' => 'İzmit',
                'postal_code' => '41040',
                'category' => 'Otomotiv & Motosiklet',
                'iban' => 'TR99 0010 3000 0000 0012 3456 78',
                'bank_name' => 'Fibabanka',
            ],
            [
                'name' => 'Aylin Kara',
                'email' => 'aylin@bebemerkezi.com',
                'business_name' => 'Bebek Merkezi',
                'business_type' => 'individual',
                'tax_office' => 'Adana V.D.',
                'tax_number' => '8901234567',
                'company_title' => 'Aylin Kara',
                'authorized_person' => 'Aylin Kara',
                'phone' => '+90 322 890 1234',
                'mobile' => '+90 539 890 1234',
                'address' => 'Çocuk Dünyası Sok. No:12',
                'city' => 'Adana',
                'district' => 'Seyhan',
                'postal_code' => '01120',
                'category' => 'Anne & Bebek',
                'iban' => 'TR11 0020 3000 0123 4567 8901 23',
                'bank_name' => 'Denizbank',
            ],
            [
                'name' => 'Burak Arslan',
                'email' => 'burak@oyuncakdunyasi.com',
                'business_name' => 'Oyuncak Dünyası',
                'business_type' => 'limited',
                'tax_office' => 'Gaziantep V.D.',
                'tax_number' => '9012345678',
                'company_title' => 'Oyuncak Dünyası Tic. Ltd. Şti.',
                'authorized_person' => 'Burak Arslan',
                'phone' => '+90 342 901 2345',
                'mobile' => '+90 531 901 2345',
                'address' => 'Oyuncak Çarşısı No:56',
                'city' => 'Gaziantep',
                'district' => 'Şehitkamil',
                'postal_code' => '27090',
                'category' => 'Oyuncak & Hobi',
                'iban' => 'TR22 0011 1000 0000 0087 6543 21',
                'bank_name' => 'QNB Finansbank',
            ],
            [
                'name' => 'Selin Toprak',
                'email' => 'selin@petshop.com',
                'business_name' => 'Pet Shop',
                'business_type' => 'individual',
                'tax_office' => 'İzmir V.D.',
                'tax_number' => '0123456789',
                'company_title' => 'Selin Toprak',
                'authorized_person' => 'Selin Toprak',
                'phone' => '+90 232 012 3456',
                'mobile' => '+90 532 012 3456',
                'address' => 'Hayvan Sevgisi Cad. No:89',
                'city' => 'İzmir',
                'district' => 'Bornova',
                'postal_code' => '35100',
                'category' => 'Pet Shop',
                'iban' => 'TR33 0012 4567 8901 2345 6789 01',
                'bank_name' => 'TEB',
            ],
        ];

        foreach ($vendors as $vendor) {
            $userId = Str::uuid();
            $vendorId = Str::uuid();
            
            // 1. User kaydı (users_db)
            DB::connection('users_db')->table('users')->insert([
                'id' => $userId,
                'name' => $vendor['name'],
                'email' => $vendor['email'],
                'password' => Hash::make('vendor123'),
                'phone' => $vendor['mobile'],
                'role' => 'vendor',
                'is_active' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // 2. Vendor kaydı (products_db - çünkü satıcı bilgileri ürünlerle ilişkili)
            DB::connection('products_db')->table('vendors')->insert([
                'id' => $vendorId,
                'user_id' => $userId,
                'business_name' => $vendor['business_name'],
                'business_type' => $vendor['business_type'],
                'tax_office' => $vendor['tax_office'],
                'tax_number' => $vendor['tax_number'],
                'company_title' => $vendor['company_title'],
                'authorized_person' => $vendor['authorized_person'],
                'phone' => $vendor['phone'],
                'mobile' => $vendor['mobile'],
                'address' => $vendor['address'],
                'city' => $vendor['city'],
                'district' => $vendor['district'],
                'postal_code' => $vendor['postal_code'],
                'category' => $vendor['category'],
                'iban' => $vendor['iban'],
                'bank_name' => $vendor['bank_name'],
                'commission_rate' => rand(5, 15), // %5-15 arası komisyon
                'status' => 'active',
                'is_verified' => true,
                'rating' => rand(40, 50) / 10, // 4.0-5.0 arası puan
                'total_sales' => rand(100, 1000),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // 3. Vendor API Key (integrations_db)
            DB::connection('integrations_db')->table('vendor_api_keys')->insert([
                'id' => Str::uuid(),
                'vendor_id' => $vendorId,
                'api_key' => 'vnd_' . Str::random(32),
                'api_secret' => Hash::make(Str::random(64)),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->command->info("✓ Satıcı hesabı oluşturuldu ({$vendor['business_name']} - {$vendor['email']} / vendor123)");
        }
    }
}

