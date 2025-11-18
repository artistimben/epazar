<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection('products_db')->create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('short_description')->nullable();
            $table->decimal('price', 10, 2);
            $table->decimal('compare_price', 10, 2)->nullable();
            $table->string('sku')->nullable();
            $table->string('barcode')->nullable();
            $table->unsignedBigInteger('vendor_id');
            $table->unsignedBigInteger('category_id');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->integer('stock_quantity')->default(0);
            $table->integer('total_sales')->default(0);
            $table->integer('view_count')->default(0);
            $table->decimal('weight', 8, 2)->nullable();
            $table->string('dimensions')->nullable();
            $table->text('tags')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('main_image')->nullable();
            $table->json('gallery_images')->nullable();
            $table->timestamp('featured_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Critical performance indexes
            $table->index(['vendor_id', 'is_active'], 'idx_vendor_active');
            $table->index(['category_id', 'is_active'], 'idx_category_active');
            $table->index(['vendor_id', 'category_id', 'is_active'], 'idx_vendor_category_active');
            $table->index(['is_featured', 'is_active'], 'idx_featured_active');
            $table->index(['stock_quantity'], 'idx_stock');
            $table->index(['price'], 'idx_price');
            $table->index(['total_sales'], 'idx_sales');
            $table->index(['view_count'], 'idx_views');
            $table->index(['created_at'], 'idx_created_at');
            $table->index(['featured_at'], 'idx_featured_at');
            
            // Composite indexes for common queries
            $table->index(['is_active', 'is_featured', 'featured_at'], 'idx_active_featured_at');
            $table->index(['vendor_id', 'is_active', 'created_at'], 'idx_vendor_active_created');
            $table->index(['category_id', 'is_active', 'price'], 'idx_category_active_price');
            $table->index(['is_active', 'stock_quantity'], 'idx_active_stock');
            
            // Search and filtering indexes
            $table->index(['sku'], 'idx_sku');
            $table->index(['barcode'], 'idx_barcode');
            $table->index(['tags'], 'idx_tags');
        });

        // Full-text search indexes for product search
        DB::connection('products_db')->statement('ALTER TABLE products ADD FULLTEXT(name, description, tags)');
        
        // Additional full-text index for short description
        DB::connection('products_db')->statement('ALTER TABLE products ADD FULLTEXT(short_description)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('products_db')->dropIfExists('products');
    }
};
