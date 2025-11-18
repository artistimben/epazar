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
        if (!Schema::connection('products_db')->hasTable('product_attribute_values')) {
            Schema::connection('products_db')->create('product_attribute_values', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('product_id');
                $table->unsignedBigInteger('category_attribute_id');
                $table->text('value'); // Özellik değeri
                $table->string('display_value')->nullable(); // Görüntüleme değeri
                $table->boolean('is_variant')->default(false);
                $table->timestamps();
                
                $table->index(['product_id', 'category_attribute_id']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('products_db')->dropIfExists('product_attribute_values');
    }
};

