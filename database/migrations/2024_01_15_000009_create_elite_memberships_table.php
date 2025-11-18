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
        Schema::connection('users_db')->create('elite_memberships', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->enum('tier', ['bronze', 'silver', 'gold', 'platinum', 'elite'])->default('bronze');
            $table->integer('points')->default(0);
            $table->decimal('lifetime_spending', 10, 2)->default(0);
            $table->timestamp('tier_expires_at')->nullable();
            $table->json('benefits')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('user_id');
            $table->index(['tier', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('users_db')->dropIfExists('elite_memberships');
    }
};
