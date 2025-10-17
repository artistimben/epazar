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
        Schema::table('top_menu_items', function (Blueprint $table) {
            $table->string('icon_image')->nullable()->after('icon'); // Yüklenmiş ikon resmi
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('top_menu_items', function (Blueprint $table) {
            $table->dropColumn('icon_image');
        });
    }
};
