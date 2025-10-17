<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vendor;

class VendorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vendors = [
            [
                'business_name' => 'TechStore Pro',
                'description' => 'Elektronik ürünlerde uzman, kaliteli teknoloji çözümleri sunan güvenilir satıcı.',
                'email' => 'info@techstorepro.com',
                'phone' => '+90 212 555 0101',
                'address' => 'Maslak Mahallesi, Büyükdere Caddesi No:123, Sarıyer/İstanbul',
                'tax_number' => '1234567890',
                'website' => 'https://techstorepro.com',
                'rating' => 4.8,
                'total_orders' => 15420,
                'total_sales' => 2850000,
                'is_verified' => true,
                'is_active' => true,
                'speciality' => 'Elektronik',
                'established_year' => 2015,
                'employee_count' => 25
            ],
            [
                'business_name' => 'Fashion World',
                'description' => 'Moda dünyasının öncü markalarını uygun fiyatlarla sunan, trend takip eden moda mağazası.',
                'email' => 'info@fashionworld.com',
                'phone' => '+90 212 555 0202',
                'address' => 'Nişantaşı Mahallesi, Abdi İpekçi Caddesi No:45, Şişli/İstanbul',
                'tax_number' => '2345678901',
                'website' => 'https://fashionworld.com',
                'rating' => 4.6,
                'total_orders' => 12350,
                'total_sales' => 1950000,
                'is_verified' => true,
                'is_active' => true,
                'speciality' => 'Moda',
                'established_year' => 2018,
                'employee_count' => 18
            ],
            [
                'business_name' => 'Home & Living Center',
                'description' => 'Ev dekorasyonu ve yaşam ürünlerinde geniş ürün yelpazesi ile hizmet veren uzman mağaza.',
                'email' => 'info@homeliving.com',
                'phone' => '+90 212 555 0303',
                'address' => 'Kadıköy Mahallesi, Moda Caddesi No:78, Kadıköy/İstanbul',
                'tax_number' => '3456789012',
                'website' => 'https://homeliving.com',
                'rating' => 4.7,
                'total_orders' => 9870,
                'total_sales' => 1650000,
                'is_verified' => true,
                'is_active' => true,
                'speciality' => 'Ev & Yaşam',
                'established_year' => 2016,
                'employee_count' => 22
            ],
            [
                'business_name' => 'SportMax',
                'description' => 'Spor ekipmanları ve outdoor ürünlerde profesyonel çözümler sunan spor mağazası.',
                'email' => 'info@sportmax.com',
                'phone' => '+90 212 555 0404',
                'address' => 'Beşiktaş Mahallesi, Barbaros Bulvarı No:156, Beşiktaş/İstanbul',
                'tax_number' => '4567890123',
                'website' => 'https://sportmax.com',
                'rating' => 4.5,
                'total_orders' => 8760,
                'total_sales' => 1420000,
                'is_verified' => true,
                'is_active' => true,
                'speciality' => 'Spor & Outdoor',
                'established_year' => 2017,
                'employee_count' => 15
            ],
            [
                'business_name' => 'Beauty Paradise',
                'description' => 'Kozmetik ve kişisel bakım ürünlerinde dünya markalarını uygun fiyatlarla sunan güzellik mağazası.',
                'email' => 'info@beautyparadise.com',
                'phone' => '+90 212 555 0505',
                'address' => 'Beyoğlu Mahallesi, İstiklal Caddesi No:234, Beyoğlu/İstanbul',
                'tax_number' => '5678901234',
                'website' => 'https://beautyparadise.com',
                'rating' => 4.9,
                'total_orders' => 18920,
                'total_sales' => 3200000,
                'is_verified' => true,
                'is_active' => true,
                'speciality' => 'Kozmetik',
                'established_year' => 2014,
                'employee_count' => 28
            ],
            [
                'business_name' => 'Baby Care Plus',
                'description' => 'Anne ve bebek ürünlerinde güvenilir markaları sunan, bebek bakımında uzman mağaza.',
                'email' => 'info@babycareplus.com',
                'phone' => '+90 212 555 0606',
                'address' => 'Ataşehir Mahallesi, Barbaros Mahallesi No:89, Ataşehir/İstanbul',
                'tax_number' => '6789012345',
                'website' => 'https://babycareplus.com',
                'rating' => 4.8,
                'total_orders' => 11200,
                'total_sales' => 1850000,
                'is_verified' => true,
                'is_active' => true,
                'speciality' => 'Anne & Bebek',
                'established_year' => 2019,
                'employee_count' => 20
            ],
            [
                'business_name' => 'Market Express',
                'description' => 'Günlük ihtiyaç ürünlerini hızlı teslimat ile sunan, güvenilir süpermarket zinciri.',
                'email' => 'info@marketexpress.com',
                'phone' => '+90 212 555 0707',
                'address' => 'Ümraniye Mahallesi, Dudullu Caddesi No:67, Ümraniye/İstanbul',
                'tax_number' => '7890123456',
                'website' => 'https://marketexpress.com',
                'rating' => 4.4,
                'total_orders' => 25600,
                'total_sales' => 4200000,
                'is_verified' => true,
                'is_active' => true,
                'speciality' => 'Süpermarket',
                'established_year' => 2013,
                'employee_count' => 45
            ],
            [
                'business_name' => 'Book World',
                'description' => 'Kitap ve hobi malzemelerinde geniş koleksiyon sunan, kültür ve sanat dostu mağaza.',
                'email' => 'info@bookworld.com',
                'phone' => '+90 212 555 0808',
                'address' => 'Cihangir Mahallesi, Akarsu Caddesi No:12, Beyoğlu/İstanbul',
                'tax_number' => '8901234567',
                'website' => 'https://bookworld.com',
                'rating' => 4.7,
                'total_orders' => 6540,
                'total_sales' => 980000,
                'is_verified' => true,
                'is_active' => true,
                'speciality' => 'Kitap & Hobi',
                'established_year' => 2012,
                'employee_count' => 12
            ],
            [
                'business_name' => 'Auto Parts Pro',
                'description' => 'Otomotiv yedek parçaları ve aksesuarlarında uzman, kaliteli ürünler sunan otomotiv mağazası.',
                'email' => 'info@autopartspro.com',
                'phone' => '+90 212 555 0909',
                'address' => 'Sultangazi Mahallesi, Sanayi Caddesi No:345, Sultangazi/İstanbul',
                'tax_number' => '9012345678',
                'website' => 'https://autopartspro.com',
                'rating' => 4.6,
                'total_orders' => 7890,
                'total_sales' => 1350000,
                'is_verified' => true,
                'is_active' => true,
                'speciality' => 'Otomotiv',
                'established_year' => 2011,
                'employee_count' => 16
            ],
            [
                'business_name' => 'Pet Care Center',
                'description' => 'Evcil hayvan bakımı ve beslenme ürünlerinde uzman, hayvan dostu petshop.',
                'email' => 'info@petcarecenter.com',
                'phone' => '+90 212 555 1010',
                'address' => 'Bostancı Mahallesi, Bağdat Caddesi No:567, Kadıköy/İstanbul',
                'tax_number' => '0123456789',
                'website' => 'https://petcarecenter.com',
                'rating' => 4.8,
                'total_orders' => 5430,
                'total_sales' => 780000,
                'is_verified' => true,
                'is_active' => true,
                'speciality' => 'Petshop',
                'established_year' => 2020,
                'employee_count' => 10
            ]
        ];

        foreach ($vendors as $vendorData) {
            Vendor::create($vendorData);
        }
    }
}
