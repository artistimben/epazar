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
     * Bu migration, slug ve sku kolonlarını vendor_id ile birlikte unique yapar.
     * Böylece farklı satıcılar aynı slug/sku ile ürün ekleyebilir.
     */
    public function up(): void
    {
        Schema::connection('products_db')->table('products', function (Blueprint $table) {
            // Önce mevcut unique constraint'leri kaldır
            // MySQL'de unique index'leri kaldırmak için index ismini bulmamız gerekiyor
        });

        // MySQL'de unique constraint'leri kaldır
        try {
            // Slug unique index'ini kaldır
            DB::connection('products_db')->statement('ALTER TABLE products DROP INDEX products_slug_unique');
        } catch (\Exception $e) {
            // Index yoksa veya farklı isimle tanımlıysa devam et
            try {
                DB::connection('products_db')->statement('ALTER TABLE products DROP INDEX slug');
            } catch (\Exception $e2) {
                // İndeks bulunamadı, devam et
            }
        }

        try {
            // SKU unique index'ini kaldır
            DB::connection('products_db')->statement('ALTER TABLE products DROP INDEX products_sku_unique');
        } catch (\Exception $e) {
            // Index yoksa veya farklı isimle tanımlıysa devam et
            try {
                DB::connection('products_db')->statement('ALTER TABLE products DROP INDEX sku');
            } catch (\Exception $e2) {
                // İndeks bulunamadı, devam et
            }
        }

        // Yeni composite unique index'leri ekle (vendor_id + slug, vendor_id + sku)
        Schema::connection('products_db')->table('products', function (Blueprint $table) {
            // vendor_id + slug için unique index (aynı satıcı aynı slug'a sahip olamaz)
            $table->unique(['vendor_id', 'slug'], 'products_vendor_slug_unique');
            
            // vendor_id + sku için unique index (aynı satıcı aynı sku'ya sahip olamaz)
            $table->unique(['vendor_id', 'sku'], 'products_vendor_sku_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('products_db')->table('products', function (Blueprint $table) {
            // Composite unique index'leri kaldır
            $table->dropUnique('products_vendor_slug_unique');
            $table->dropUnique('products_vendor_sku_unique');
        });

        // Eski unique constraint'leri geri ekle
        Schema::connection('products_db')->table('products', function (Blueprint $table) {
            $table->unique('slug', 'products_slug_unique');
            $table->unique('sku', 'products_sku_unique');
        });
    }
};
