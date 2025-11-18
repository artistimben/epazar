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
            if (!Schema::connection('products_db')->hasColumn('products', 'carrier_id')) {
                $table->foreignId('carrier_id')->nullable()->after('vendor_id')->constrained('carriers')->onDelete('set null')->comment('Kargo şirketi');
            }
            if (!Schema::connection('products_db')->hasColumn('products', 'shipping_cost')) {
                $table->decimal('shipping_cost', 10, 2)->nullable()->after('carrier_id')->comment('Kargo ücreti');
            }
            if (!Schema::connection('products_db')->hasColumn('products', 'shipping_weight')) {
                $table->decimal('shipping_weight', 8, 2)->nullable()->after('shipping_cost')->comment('Kargo ağırlığı (kg)');
            }
            if (!Schema::connection('products_db')->hasColumn('products', 'shipping_desi')) {
                $table->decimal('shipping_desi', 8, 2)->nullable()->after('shipping_weight')->comment('Kargo desi');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('products_db')->table('products', function (Blueprint $table) {
            if (Schema::connection('products_db')->hasColumn('products', 'carrier_id')) {
                $table->dropForeign(['carrier_id']);
                $table->dropColumn('carrier_id');
            }
            if (Schema::connection('products_db')->hasColumn('products', 'shipping_cost')) {
                $table->dropColumn('shipping_cost');
            }
            if (Schema::connection('products_db')->hasColumn('products', 'shipping_weight')) {
                $table->dropColumn('shipping_weight');
            }
            if (Schema::connection('products_db')->hasColumn('products', 'shipping_desi')) {
                $table->dropColumn('shipping_desi');
            }
        });
    }
};
