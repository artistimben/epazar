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
        Schema::create('auto_import_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('auto_import_id')->constrained('auto_imports')->onDelete('cascade');
            $table->enum('status', ['running', 'completed', 'failed', 'cancelled'])->default('running');
            $table->timestamp('started_at');
            $table->timestamp('finished_at')->nullable();
            $table->integer('total_found')->default(0);
            $table->integer('total_imported')->default(0);
            $table->integer('total_updated')->default(0);
            $table->integer('total_errors')->default(0);
            $table->json('error_log')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['auto_import_id', 'status']);
            $table->index(['started_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('auto_import_logs');
    }
};
