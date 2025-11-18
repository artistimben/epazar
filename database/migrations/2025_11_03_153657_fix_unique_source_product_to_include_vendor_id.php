<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    protected $connection = 'products_db';

    /**
     * Run the migrations.
     * 
     * Bu migration, source_product_id unique constraint'ini vendor_id ile birlikte yapar.
     * Böylece farklı satıcılar aynı source_product_id ile ürün ekleyebilir.
     */
    public function up(): void
    {
        // Önce mevcut unique constraint'i kaldır
        try {
            DB::connection('products_db')->statement('ALTER TABLE products DROP INDEX unique_source_product');
        } catch (\Exception $e) {
            // Index yoksa veya farklı isimle tanımlıysa devam et
            Log::warning("unique_source_product index'i kaldırılamadı: " . $e->getMessage());
        }

        // Yeni composite unique index ekle (vendor_id + source_provider + source_product_id)
        Schema::connection('products_db')->table('products', function (Blueprint $table) {
            // vendor_id + source_provider + source_product_id için unique index
            // Böylece aynı satıcı aynı source_product_id'ye sahip olamaz ama farklı satıcılar olabilir
            $table->unique(['vendor_id', 'source_provider', 'source_product_id'], 'unique_vendor_source_product');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('products_db')->table('products', function (Blueprint $table) {
            // Composite unique index'i kaldır
            $table->dropUnique('unique_vendor_source_product');
        });

        // Eski unique constraint'i geri ekle (vendor_id olmadan)
        Schema::connection('products_db')->table('products', function (Blueprint $table) {
            $table->unique(['source_provider', 'source_product_id'], 'unique_source_product');
        });
    }
};
