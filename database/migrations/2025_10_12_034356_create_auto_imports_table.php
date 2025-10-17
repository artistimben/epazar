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
        Schema::create('auto_imports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->constrained('vendors')->onDelete('cascade');
            $table->string('name');
            $table->enum('source_type', ['url', 'api', 'xml_feed'])->default('xml_feed');
            $table->text('source_url');
            $table->enum('import_frequency', ['hourly', 'daily', 'weekly', 'monthly'])->default('daily');
            $table->boolean('is_active')->default(true);
            $table->boolean('auto_activate')->default(false);
            $table->boolean('update_existing')->default(true);
            $table->json('category_mapping')->nullable();
            $table->json('field_mapping')->nullable();
            $table->json('filters')->nullable();
            $table->string('api_key')->nullable();
            $table->string('api_secret')->nullable();
            $table->json('headers')->nullable();
            $table->text('notes')->nullable();
            $table->integer('total_imported')->default(0);
            $table->timestamp('last_run_at')->nullable();
            $table->timestamp('next_run_at')->nullable();
            $table->enum('status', ['active', 'paused', 'error'])->default('active');
            $table->timestamps();
            
            $table->index(['vendor_id', 'is_active']);
            $table->index(['next_run_at']);
            $table->index(['status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('auto_imports');
    }
};
