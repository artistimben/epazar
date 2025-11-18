<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'orders_db';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection('orders_db')->create('order_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('product_id');
            $table->string('vendor_id', 36); // UUID from vendors table
            $table->string('product_name');
            $table->string('product_sku');
            $table->string('product_image', 500)->nullable();
            $table->integer('quantity');
            $table->decimal('unit_price', 15, 2);
            $table->decimal('total_price', 15, 2);
            $table->decimal('discount_amount', 15, 2)->default(0.00);
            $table->decimal('tax_amount', 15, 2)->default(0.00);
            $table->json('product_variants')->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 50)->default('pending');
            $table->timestamps();
            
            // Indexes for performance
            $table->index('order_id');
            $table->index('product_id');
            $table->index('vendor_id');
            $table->index('status');
            $table->index(['vendor_id', 'status']);
            $table->index(['order_id', 'vendor_id']);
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

