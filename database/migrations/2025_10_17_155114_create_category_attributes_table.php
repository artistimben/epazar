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
        if (!Schema::hasTable('category_attributes')) {
            Schema::create('category_attributes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('category_id')->constrained()->onDelete('cascade');
                $table->string('name'); // Özellik adı (örn: Renk, Beden, MHz)
                $table->string('slug'); // URL dostu ad
                $table->enum('type', ['text', 'number', 'select', 'multiselect', 'color', 'size', 'boolean']); // Özellik tipi
                $table->json('options')->nullable(); // Seçenekler (select için)
                $table->string('unit')->nullable(); // Birim (MHz, GB, cm vb.)
                $table->boolean('is_required')->default(false); // Zorunlu mu?
                $table->boolean('is_variant')->default(false); // Varyant oluşturur mu?
                $table->boolean('is_filterable')->default(true); // Filtreleme için kullanılabilir mi?
                $table->integer('sort_order')->default(0); // Sıralama
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                
                $table->index(['category_id', 'is_active']);
                $table->unique(['category_id', 'slug']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('category_attributes');
    }
};
