<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'products_db';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection('products_db')->create('product_attributes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('category_attribute_id');
            $table->string('attribute_name');
            $table->text('attribute_value');
            $table->timestamps();
            
            // Indexes
            $table->index('product_id');
            $table->index('category_attribute_id');
            $table->index('attribute_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('products_db')->dropIfExists('product_attributes');
    }
};
