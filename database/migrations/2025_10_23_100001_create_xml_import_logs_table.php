<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'products_db';

    public function up(): void
    {
        Schema::create('xml_import_logs', function (Blueprint $table) {
            $table->id();
            $table->string('provider', 50)->index(); // trendyol, hepsiburada, n11, generic
            $table->string('source_type', 20); // file, url
            $table->text('source_path')->nullable(); // file path or URL
            $table->string('status', 20)->default('pending'); // pending, processing, completed, failed, cancelled
            $table->string('vendor_id', 36)->nullable()->index(); // UUID from vendors table (if vendor-specific)
            
            // Statistics
            $table->integer('total_products')->default(0);
            $table->integer('processed_products')->default(0);
            $table->integer('created_products')->default(0);
            $table->integer('updated_products')->default(0);
            $table->integer('failed_products')->default(0);
            $table->integer('skipped_products')->default(0);
            $table->integer('deactivated_products')->default(0);
            
            // Categories
            $table->integer('total_categories')->default(0);
            $table->integer('mapped_categories')->default(0);
            $table->integer('unmapped_categories')->default(0);
            
            // Timing
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->integer('duration_seconds')->nullable();
            
            // Error handling
            $table->text('error_message')->nullable();
            $table->json('error_details')->nullable();
            $table->json('warnings')->nullable();
            
            // Settings used during import
            $table->json('import_settings')->nullable();
            
            // Results
            $table->json('import_summary')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index('status');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('xml_import_logs');
    }
};

