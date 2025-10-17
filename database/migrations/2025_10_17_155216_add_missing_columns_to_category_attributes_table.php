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
        Schema::table('category_attributes', function (Blueprint $table) {
            $table->string('unit')->nullable()->after('options'); // Birim (MHz, GB, cm vb.)
            $table->boolean('is_variant')->default(false)->after('is_required'); // Varyant oluşturur mu?
            $table->boolean('is_active')->default(true)->after('is_searchable'); // Aktif mi?
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('category_attributes', function (Blueprint $table) {
            $table->dropColumn(['unit', 'is_variant', 'is_active']);
        });
    }
};
