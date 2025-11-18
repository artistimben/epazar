<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'catalog_db';

    public function up(): void
    {
        Schema::create('xml_category_mappings', function (Blueprint $table) {
            $table->id();
            $table->string('provider', 50)->index(); // trendyol, hepsiburada, n11, generic
            $table->string('external_category_id')->nullable()->index(); // Category ID from XML
            $table->string('external_category_name'); // Category name from XML
            $table->text('external_category_path')->nullable(); // Full path from XML
            
            $table->unsignedBigInteger('local_category_id')->nullable()->index(); // Our category ID
            $table->string('mapping_type', 20)->default('manual'); // auto, manual, fuzzy
            $table->integer('similarity_score')->nullable(); // 0-100 for auto-mapped categories
            
            $table->boolean('is_verified')->default(false); // Admin verified
            $table->boolean('is_active')->default(true);
            
            $table->integer('product_count')->default(0); // How many products use this mapping
            $table->timestamp('last_used_at')->nullable();
            
            $table->json('metadata')->nullable(); // Additional info
            
            $table->timestamps();
            
            // Unique constraint
            $table->unique(['provider', 'external_category_id', 'external_category_name'], 'unique_external_category');
            
            // Note: Cannot add foreign key to catalog_db.categories due to cross-database constraint limitations
            // The relationship is maintained at application level
            
            // Indexes
            $table->index('is_active');
            $table->index('mapping_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('xml_category_mappings');
    }
};

