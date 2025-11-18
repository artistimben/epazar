<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection('users_db')->create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('slug')->unique();
            $table->string('phone')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('role')->default('customer');
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_login_at')->nullable();
            $table->timestamp('deactivated_at')->nullable();
            $table->rememberToken();
            $table->timestamps();

            // Optimized indexes for high performance
            $table->index(['email', 'is_active'], 'idx_email_active');
            $table->index(['role', 'is_active'], 'idx_role_active');
            $table->index(['created_at'], 'idx_created_at');
            $table->index(['last_login_at'], 'idx_last_login');
            $table->index(['deactivated_at'], 'idx_deactivated');
            
            // Composite index for common queries
            $table->index(['is_active', 'created_at'], 'idx_active_created');
            $table->index(['role', 'is_active', 'created_at'], 'idx_role_active_created');
        });

        // Add full-text search index for name field
        DB::connection('users_db')->statement('ALTER TABLE users ADD FULLTEXT(name)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('users_db')->dropIfExists('users');
    }
};
