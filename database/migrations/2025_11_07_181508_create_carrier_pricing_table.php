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
        Schema::connection('products_db')->create('carrier_pricing', function (Blueprint $table) {
            $table->id();
            $table->foreignId('carrier_id')->constrained('carriers')->onDelete('cascade');
            $table->string('type', 20)->comment('desi veya kg');
            $table->decimal('min_value', 10, 2)->default(0)->comment('Minimum değer (desi veya kg)');
            $table->decimal('max_value', 10, 2)->nullable()->comment('Maximum değer (desi veya kg), null ise sınırsız');
            $table->decimal('price', 10, 2)->comment('Fiyat');
            $table->decimal('price_per_unit', 10, 2)->nullable()->comment('Birim başına fiyat (her ek desi/kg için)');
            $table->integer('sort_order')->default(0)->comment('Sıralama');
            $table->boolean('is_active')->default(true)->comment('Aktif mi?');
            $table->timestamps();
            
            $table->index(['carrier_id', 'type']);
            $table->index(['carrier_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('products_db')->dropIfExists('carrier_pricing');
    }
};
