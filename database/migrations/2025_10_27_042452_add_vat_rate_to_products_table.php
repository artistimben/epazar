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
        Schema::connection('products_db')->table('products', function (Blueprint $table) {
            $table->decimal('vat_rate', 5, 2)->nullable()->after('cost_price')->comment('KDV oranı (%)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('products_db')->table('products', function (Blueprint $table) {
            $table->dropColumn('vat_rate');
        });
    }
};
