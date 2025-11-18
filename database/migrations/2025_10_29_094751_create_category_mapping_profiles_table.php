<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'catalog_db';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Kategori eşleştirme profilleri
        Schema::connection('catalog_db')->create('category_mapping_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // Profil ismi (örn: "Trendyol Eşleştirmesi")
            $table->text('description')->nullable(); // Açıklama
            $table->boolean('is_default')->default(false); // Varsayılan profil mi?
            $table->timestamps();
            
            $table->index('name');
            $table->index('is_default');
        });

        // Kategori eşleştirme detayları
        Schema::connection('catalog_db')->create('category_mapping_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('profile_id');
            $table->string('xml_category'); // XML'den gelen kategori ismi
            $table->unsignedBigInteger('system_category_id')->nullable(); // Sistem kategorisi
            $table->timestamps();
            
            $table->index('profile_id');
            $table->index('xml_category');
            $table->index('system_category_id');
            $table->unique(['profile_id', 'xml_category']); // Aynı profilde aynı XML kategorisi bir kez
            
            // Foreign key constraint (cascade delete on profile)
            $table->foreign('profile_id')
                  ->references('id')
                  ->on('category_mapping_profiles')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('catalog_db')->dropIfExists('category_mapping_items');
        Schema::connection('catalog_db')->dropIfExists('category_mapping_profiles');
    }
};
