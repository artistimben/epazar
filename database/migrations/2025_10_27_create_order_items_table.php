<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection('orders_db')->create('order_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('order_id')->comment('Sipariş ID');
            $table->uuid('product_id')->comment('Ürün ID (products_db)');
            $table->uuid('vendor_id')->comment('Satıcı ID (products_db)');
            
            // Ürün bilgileri (snapshot - ürün silinse bile kalması için)
            $table->string('product_name', 500);
            $table->string('product_sku', 100)->nullable();
            $table->text('product_image')->nullable();
            $table->json('product_attributes')->nullable()->comment('Varyant bilgileri');
            
            // Fiyat bilgileri
            $table->decimal('price', 10, 2)->comment('Birim fiyat');
            $table->integer('quantity')->default(1)->comment('Adet');
            $table->decimal('tax_rate', 5, 2)->default(0)->comment('KDV oranı');
            $table->decimal('tax_amount', 10, 2)->default(0)->comment('KDV tutarı');
            $table->decimal('discount_amount', 10, 2)->default(0)->comment('İndirim tutarı');
            $table->decimal('total', 10, 2)->comment('Toplam (quantity * price - discount + tax)');
            
            // Durum bilgileri
            $table->enum('status', ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded'])
                ->default('pending');
            $table->boolean('is_returnable')->default(true)->comment('İade edilebilir mi?');
            $table->timestamp('return_deadline')->nullable()->comment('İade son tarihi');
            
            $table->timestamps();
            
            // İndeksler
            $table->index('order_id');
            $table->index('product_id');
            $table->index('vendor_id');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('orders_db')->dropIfExists('order_items');
    }
};

