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
        Schema::create('xml_import_sessions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vendor_id')->index();
            $table->string('xml_file_path')->nullable();
            $table->string('xml_url')->nullable();
            $table->enum('status', ['parsing', 'category_mapping', 'field_mapping', 'importing', 'completed', 'failed'])->default('parsing');
            $table->integer('total_products')->default(0);
            $table->integer('total_categories')->default(0);
            $table->integer('processed_products')->default(0);
            $table->integer('successful_products')->default(0);
            $table->integer('failed_products')->default(0);
            $table->integer('current_step')->default(1)->comment('1-6 arası wizard adımı');
            $table->json('settings')->nullable()->comment('Import ayarları');
            $table->json('category_mappings')->nullable()->comment('Kategori eşleştirmeleri cache');
            $table->json('field_mappings')->nullable()->comment('Alan eşleştirmeleri cache');
            $table->json('parsed_data')->nullable()->comment('Parse edilmiş XML verisi');
            $table->text('error_message')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('status');
            $table->index(['vendor_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('xml_import_sessions');
    }
};
