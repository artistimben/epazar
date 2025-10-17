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
        Schema::create('footer_items', function (Blueprint $table) {
            $table->id();
            $table->string('section'); // kurumsal, ticaret, social, mobile, support
            $table->string('title');
            $table->string('url')->nullable();
            $table->string('icon')->nullable(); // Bootstrap icon class
            $table->string('button_text')->nullable(); // For mobile apps
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->json('extra_data')->nullable(); // For additional data like support info
            $table->timestamps();
            
            $table->index(['section', 'sort_order']);
            $table->index(['section', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('footer_items');
    }
};
