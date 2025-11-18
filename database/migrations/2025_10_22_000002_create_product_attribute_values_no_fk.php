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
        if (!Schema::hasTable('product_attribute_values')) {
            Schema::create('product_attribute_values', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('product_id'); // No foreign key constraint
                $table->unsignedBigInteger('category_attribute_id'); // No foreign key constraint
                $table->text('value'); // Özellik değeri
                $table->string('display_value')->nullable(); // Görüntüleme değeri
                $table->boolean('is_variant')->default(false); // Varyant oluşturur mu?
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
        Schema::dropIfExists('product_attribute_values');
    }
};

