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
        Schema::create('product_attribute_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_attribute_id')->constrained()->onDelete('cascade');
            $table->text('value'); // Özellik değeri
            $table->string('display_value')->nullable(); // Görüntüleme değeri
            $table->boolean('is_variant')->default(false); // Varyant oluşturur mu?
            $table->timestamps();
            
            $table->index(['product_id', 'category_attribute_id']);
            $table->unique(['product_id', 'category_attribute_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_attribute_values');
    }
};
