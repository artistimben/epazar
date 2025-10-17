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
        Schema::create('lottery_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lottery_campaign_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('order_id')->nullable()->constrained()->onDelete('set null');
            $table->string('ticket_number')->unique();
            $table->integer('tickets_count')->default(1);
            $table->boolean('is_winner')->default(false);
            $table->timestamps();
            
            $table->index(['lottery_campaign_id', 'user_id']);
            $table->index('is_winner');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lottery_entries');
    }
};
