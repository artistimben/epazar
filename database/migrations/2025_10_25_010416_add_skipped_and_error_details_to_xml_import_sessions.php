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
        Schema::table('xml_import_sessions', function (Blueprint $table) {
            $table->integer('skipped_products')->default(0)->after('failed_products');
            $table->json('error_details')->nullable()->after('error_message')->comment('Detaylı hata bilgileri');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('xml_import_sessions', function (Blueprint $table) {
            $table->dropColumn(['skipped_products', 'error_details']);
        });
    }
};
