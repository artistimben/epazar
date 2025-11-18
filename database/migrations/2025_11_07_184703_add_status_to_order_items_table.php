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
        Schema::connection('orders_db')->table('order_items', function (Blueprint $table) {
            // Sipariş kalemi durumu - zaten var, sadece enum değerlerini kontrol et
            // Mevcut status kolonu string, enum'a çevirmeye gerek yok
            
            // Kargo durumu
            if (!Schema::connection('orders_db')->hasColumn('order_items', 'shipping_status')) {
                $table->enum('shipping_status', [
                    'preparing',      // Kargo hazırlanıyor
                    'ready',         // Sipariş alındı
                    'shipped',       // Kargolanıyor
                    'in_transit',    // Yola çıktı
                    'out_for_delivery', // Dağıtıma çıktı
                    'delivered',     // Teslim edildi
                    'returned',      // İade edildi
                    'cancelled'      // İptal edildi
                ])->nullable()->default('preparing')->after('status')->comment('Kargo durumu');
            }
            
            // Takip numarası
            if (!Schema::connection('orders_db')->hasColumn('order_items', 'tracking_number')) {
                $table->string('tracking_number', 100)->nullable()->after('shipping_status')->comment('Kargo takip numarası');
            }
            
            // Kargo şirketi ID
            if (!Schema::connection('orders_db')->hasColumn('order_items', 'carrier_id')) {
                $table->unsignedBigInteger('carrier_id')->nullable()->after('tracking_number')->comment('Kargo şirketi ID');
            }
            
            // Kargo ücreti
            if (!Schema::connection('orders_db')->hasColumn('order_items', 'shipping_cost')) {
                $table->decimal('shipping_cost', 10, 2)->default(0)->after('carrier_id')->comment('Kargo ücreti');
            }
            
            // İndeksler
            if (!Schema::connection('orders_db')->hasIndex('order_items', 'order_items_status_index')) {
                $table->index('status');
            }
            if (!Schema::connection('orders_db')->hasIndex('order_items', 'order_items_shipping_status_index')) {
                $table->index('shipping_status');
            }
            if (!Schema::connection('orders_db')->hasIndex('order_items', 'order_items_tracking_number_index')) {
                $table->index('tracking_number');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('orders_db')->table('order_items', function (Blueprint $table) {
            // status kolonu zaten var, silme
            if (Schema::connection('orders_db')->hasColumn('order_items', 'shipping_status')) {
                $table->dropIndex('order_items_shipping_status_index');
                $table->dropColumn('shipping_status');
            }
            if (Schema::connection('orders_db')->hasColumn('order_items', 'tracking_number')) {
                $table->dropIndex('order_items_tracking_number_index');
                $table->dropColumn('tracking_number');
            }
            if (Schema::connection('orders_db')->hasColumn('order_items', 'carrier_id')) {
                $table->dropColumn('carrier_id');
            }
            if (Schema::connection('orders_db')->hasColumn('order_items', 'shipping_cost')) {
                $table->dropColumn('shipping_cost');
            }
        });
    }
};
