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
        if (!Schema::connection('catalog_db')->hasTable('category_attributes')) {
            Schema::connection('catalog_db')->create('category_attributes', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('category_id');
                $table->string('name'); // Özellik adı
                $table->string('slug'); // URL dostu ad
                $table->enum('type', ['text', 'number', 'select', 'multiselect', 'color', 'size', 'boolean', 'date']);
                $table->json('options')->nullable(); // Seçenekler
                $table->string('unit')->nullable(); // Birim
                $table->boolean('is_required')->default(false);
                $table->boolean('is_variant')->default(false);
                $table->boolean('is_filterable')->default(true);
                $table->boolean('is_searchable')->default(true);
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->string('marketplace')->nullable(); // trendyol, n11, hepsiburada
                $table->string('label')->nullable(); // Display label
                $table->timestamps();
                
                $table->index(['category_id', 'is_active']);
                $table->index(['category_id', 'slug']);
                $table->index('marketplace');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('catalog_db')->dropIfExists('category_attributes');
    }
};

