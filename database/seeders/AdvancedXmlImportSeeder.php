<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AdvancedXmlImport;

class AdvancedXmlImportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AdvancedXmlImport::create([
            'name' => 'Demo Import',
            'xml_url' => 'https://example.com/demo.xml',
            'download_images' => true,
            'import_parts' => 1,
            'product_tag' => 'SHOP',
            'primary_key' => 'product_id',
            'multiple_feed' => false,
            'global_language' => 'tr',
            'out_of_stock_status' => '2-3_days',
            'tax_class' => 'none',
            'length_class' => 'centimeter',
            'weight_class' => 'kilogram',
            'status' => 'active',
        ]);
    }
}
