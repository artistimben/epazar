<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection('catalog_db')->create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('image')->nullable();
            $table->integer('view_count')->default(0);
            $table->timestamps();
            $table->softDeletes();

            // Performance indexes
            $table->index(['parent_id', 'is_active'], 'idx_parent_active');
            $table->index(['is_active', 'sort_order'], 'idx_active_sort');
            $table->index(['slug'], 'idx_slug');
            $table->index(['view_count'], 'idx_view_count');
            $table->index(['created_at'], 'idx_created_at');
            
            // Composite indexes for hierarchical queries
            $table->index(['parent_id', 'is_active', 'sort_order'], 'idx_parent_active_sort');
            $table->index(['is_active', 'parent_id'], 'idx_active_parent');
            
            // Foreign key constraint
            $table->foreign('parent_id')->references('id')->on('categories')->onDelete('cascade');
        });

        // Full-text search index
        DB::connection('catalog_db')->statement('ALTER TABLE categories ADD FULLTEXT(name, description)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('catalog_db')->dropIfExists('categories');
    }
};
