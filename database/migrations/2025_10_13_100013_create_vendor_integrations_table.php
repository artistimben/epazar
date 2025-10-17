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
        Schema::create('vendor_integrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('type'); // marketplace, erp, accounting, etc.
            $table->string('provider'); // trendyol, n11, hepsiburada, etc.
            $table->json('configuration');
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_sync_at')->nullable();
            $table->integer('error_count')->default(0);
            $table->decimal('success_rate', 5, 2)->default(0);
            $table->timestamp('last_test_at')->nullable();
            $table->enum('test_status', ['pending', 'success', 'failed'])->default('pending');
            $table->text('error_message')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index(['vendor_id', 'is_active']);
            $table->index('provider');
            $table->index('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendor_integrations');
    }
};

