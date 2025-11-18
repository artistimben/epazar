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
        Schema::connection('users_db')->table('elite_memberships', function (Blueprint $table) {
            $table->timestamp('membership_start_date')->nullable()->after('tier_expires_at');
            $table->timestamp('points_reset_date')->nullable()->after('membership_start_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('users_db')->table('elite_memberships', function (Blueprint $table) {
            $table->dropColumn(['membership_start_date', 'points_reset_date']);
        });
    }
};
