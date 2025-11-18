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
        Schema::connection('products_db')->create('carriers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->comment('Kargo şirketi adı');
            $table->string('code', 50)->unique()->comment('Kargo şirketi kodu');
            $table->string('logo')->nullable()->comment('Logo URL');
            $table->text('description')->nullable()->comment('Açıklama');
            $table->string('website')->nullable()->comment('Web sitesi');
            $table->string('phone')->nullable()->comment('Telefon');
            $table->string('email')->nullable()->comment('E-posta');
            $table->enum('pricing_type', ['desi', 'kg', 'fixed', 'desi_kg'])->default('desi_kg')->comment('Fiyatlandırma tipi');
            $table->decimal('base_price', 10, 2)->default(0)->comment('Temel fiyat');
            $table->boolean('is_active')->default(true)->comment('Aktif mi?');
            $table->integer('sort_order')->default(0)->comment('Sıralama');
            $table->timestamps();
            
            $table->index('code');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('products_db')->dropIfExists('carriers');
    }
};
