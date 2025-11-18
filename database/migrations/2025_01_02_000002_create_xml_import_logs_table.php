<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'integrations_db';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection('integrations_db')->create('advanced_xml_import_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('import_id')->constrained('advanced_xml_imports')->onDelete('cascade');
            $table->enum('status', ['running', 'completed', 'failed', 'cancelled'])->default('running');
            $table->integer('total_items')->default(0);
            $table->integer('processed_items')->default(0);
            $table->integer('successful_items')->default(0);
            $table->integer('failed_items')->default(0);
            $table->json('statistics')->nullable()->comment('Detaylı istatistikler');
            $table->text('error_log')->nullable()->comment('Hata logları');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            
            $table->index(['import_id', 'status']);
            $table->index('started_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('integrations_db')->dropIfExists('advanced_xml_import_logs');
    }
};
