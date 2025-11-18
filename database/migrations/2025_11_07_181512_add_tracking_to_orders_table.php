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
        Schema::connection('orders_db')->table('orders', function (Blueprint $table) {
            if (!Schema::connection('orders_db')->hasColumn('orders', 'tracking_number')) {
                $table->string('tracking_number', 100)->nullable()->comment('Kargo takip numarası');
            }
            if (!Schema::connection('orders_db')->hasColumn('orders', 'shipping_status')) {
                $table->enum('shipping_status', [
                    'preparing',      // Kargo hazırlanıyor
                    'ready',         // Sipariş alındı
                    'shipped',       // Kargolanıyor
                    'in_transit',    // Yola çıktı
                    'out_for_delivery', // Dağıtıma çıktı
                    'delivered',     // Teslim edildi
                    'returned',      // İade edildi
                    'cancelled'      // İptal edildi
                ])->nullable()->default('preparing')->comment('Kargo durumu');
            }
            if (!Schema::connection('orders_db')->hasColumn('orders', 'carrier_id')) {
                $table->unsignedBigInteger('carrier_id')->nullable()->comment('Kargo şirketi ID');
            }
            if (!Schema::connection('orders_db')->hasColumn('orders', 'shipping_cost')) {
                $table->decimal('shipping_cost', 10, 2)->default(0)->comment('Kargo ücreti');
            }
            
            if (!Schema::connection('orders_db')->hasIndex('orders', 'orders_tracking_number_index')) {
                $table->index('tracking_number');
            }
            if (!Schema::connection('orders_db')->hasIndex('orders', 'orders_shipping_status_index')) {
                $table->index('shipping_status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('orders_db')->table('orders', function (Blueprint $table) {
            if (Schema::connection('orders_db')->hasColumn('orders', 'tracking_number')) {
                $table->dropColumn('tracking_number');
            }
            if (Schema::connection('orders_db')->hasColumn('orders', 'shipping_status')) {
                $table->dropColumn('shipping_status');
            }
            if (Schema::connection('orders_db')->hasColumn('orders', 'carrier_id')) {
                $table->dropColumn('carrier_id');
            }
            if (Schema::connection('orders_db')->hasColumn('orders', 'shipping_cost')) {
                $table->dropColumn('shipping_cost');
            }
        });
    }
};
