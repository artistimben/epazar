<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'integrations_db';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection('integrations_db')->create('advanced_xml_imports', function (Blueprint $table) {
            $table->id();
            $table->string('vendor_id', 36)->comment('Satıcı ID - UUID from vendors table');
            $table->string('name')->comment('Import adı');
            $table->string('xml_url')->comment('XML dosya URL\'si');
            $table->boolean('download_images')->default(true)->comment('Görüntüleri indir');
            $table->integer('import_parts')->default(1)->comment('İçe aktarma parçaları');
            $table->string('product_tag')->default('SHOP')->comment('Ürün etiketi');
            $table->string('primary_key')->default('product_id')->comment('Birincil anahtar');
            $table->boolean('multiple_feed')->default(false)->comment('Çoklu besleme');
            $table->string('global_language')->default('tr')->comment('Küresel dil');
            $table->string('out_of_stock_status')->default('2-3_days')->comment('Stokta yok durumu');
            $table->string('tax_class')->default('none')->comment('Vergi sınıfı');
            $table->string('length_class')->default('centimeter')->comment('Uzunluk sınıfı');
            $table->string('weight_class')->default('kilogram')->comment('Ağırlık sınıfı');
            $table->integer('default_manufacturer_id')->nullable()->comment('Varsayılan üretici');
            $table->string('default_feature_group')->nullable()->comment('Varsayılan özellik grubu');
            $table->json('field_mappings')->nullable()->comment('Alan eşleştirmeleri');
            $table->json('import_settings')->nullable()->comment('Import ayarları');
            $table->enum('status', ['draft', 'active', 'paused', 'completed', 'failed'])->default('draft');
            $table->integer('total_products')->default(0)->comment('Toplam ürün sayısı');
            $table->integer('processed_products')->default(0)->comment('İşlenen ürün sayısı');
            $table->integer('successful_products')->default(0)->comment('Başarılı ürün sayısı');
            $table->integer('failed_products')->default(0)->comment('Başarısız ürün sayısı');
            $table->decimal('xml_size_mb', 10, 2)->default(0)->comment('XML boyutu (MB)');
            $table->timestamp('last_import_time')->nullable()->comment('Son import zamanı');
            $table->timestamp('last_import_start')->nullable()->comment('Son import başlangıcı');
            $table->timestamp('last_import_end')->nullable()->comment('Son import sonu');
            $table->integer('total_workers')->default(0)->comment('Toplam çalışan sayısı');
            $table->text('error_log')->nullable()->comment('Hata logları');
            $table->timestamps();
            
            // Note: No foreign key constraint - vendors table is in products_db (microservices architecture)
            $table->index(['status', 'created_at']);
            $table->index('name');
            $table->index('vendor_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('integrations_db')->dropIfExists('advanced_xml_imports');
    }
};
