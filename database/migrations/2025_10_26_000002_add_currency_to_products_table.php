<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'products_db';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection('products_db')->table('products', function (Blueprint $table) {
            $table->string('currency', 3)->default('TRY')->after('cost_price'); // USD, EUR, TRY
            $table->index('currency');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('products_db')->table('products', function (Blueprint $table) {
            $table->dropIndex(['currency']);
            $table->dropColumn('currency');
        });
    }
};

