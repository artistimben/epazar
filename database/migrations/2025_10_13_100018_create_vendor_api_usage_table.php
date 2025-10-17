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
        Schema::create('vendor_api_usage', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->constrained()->onDelete('cascade');
            $table->string('endpoint');
            $table->string('method', 10); // GET, POST, PUT, DELETE
            $table->integer('status');
            $table->integer('response_time')->nullable(); // milliseconds
            $table->text('error_message')->nullable();
            $table->timestamp('created_at');
            
            // Indexes
            $table->index(['vendor_id', 'created_at']);
            $table->index('status');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendor_api_usage');
    }
};

