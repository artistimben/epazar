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
        Schema::connection('orders_db')->create('return_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('return_id')->comment('İade ID');
            $table->uuid('order_item_id')->comment('Sipariş kalemi ID');
            $table->uuid('product_id')->comment('Ürün ID');
            $table->uuid('vendor_id')->comment('Satıcı ID');
            
            // Ürün bilgileri
            $table->string('product_name', 500);
            $table->string('product_sku', 100)->nullable();
            
            // İade miktarı
            $table->integer('quantity')->default(1)->comment('İade edilen adet');
            $table->integer('max_quantity')->comment('Maksimum iade edilebilir adet');
            
            // Fiyat bilgileri
            $table->decimal('unit_price', 10, 2)->comment('Birim fiyat');
            $table->decimal('refund_amount', 10, 2)->comment('İade tutarı');
            
            // İade durumu
            $table->enum('condition', ['unopened', 'opened', 'used', 'damaged'])->default('unopened')
                ->comment('Ürün durumu');
            $table->text('condition_notes')->nullable();
            
            $table->timestamps();
            
            // İndeksler
            $table->index('return_id');
            $table->index('order_item_id');
            $table->index('product_id');
            $table->index('vendor_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('orders_db')->dropIfExists('return_items');
    }
};

