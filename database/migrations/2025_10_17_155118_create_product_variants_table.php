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
        // Table already exists, skip creation
        if (!Schema::hasTable('product_variants')) {
            Schema::create('product_variants', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id')->constrained()->onDelete('cascade');
                $table->string('sku')->unique(); // Varyant SKU
                $table->string('name'); // Varyant adı (örn: "Kırmızı - M", "16GB - Siyah")
                $table->decimal('price', 10, 2)->nullable(); // Varyant fiyatı (ana ürün fiyatından farklıysa)
                $table->decimal('compare_price', 10, 2)->nullable(); // Karşılaştırma fiyatı
                $table->integer('stock_quantity')->default(0); // Stok miktarı
                $table->enum('stock_status', ['in_stock', 'out_of_stock', 'pre_order'])->default('in_stock');
                $table->string('main_image')->nullable(); // Varyant ana resmi
                $table->json('gallery')->nullable(); // Varyant galeri resimleri
                $table->json('attributes'); // Varyant özellikleri JSON
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
                
                $table->index(['product_id', 'is_active']);
                $table->index('sku');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
