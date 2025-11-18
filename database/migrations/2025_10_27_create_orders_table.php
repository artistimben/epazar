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
        Schema::connection('orders_db')->create('orders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('order_number', 50)->unique()->comment('Sipariş numarası');
            
            // Müşteri bilgileri
            $table->uuid('user_id')->comment('Müşteri ID (users_db)');
            $table->string('customer_name', 255);
            $table->string('customer_email', 255);
            $table->string('customer_phone', 50);
            
            // Adres bilgileri
            $table->text('shipping_address');
            $table->string('shipping_city', 100);
            $table->string('shipping_district', 100)->nullable();
            $table->string('shipping_postal_code', 20)->nullable();
            $table->text('billing_address')->nullable();
            
            // Sipariş tutarları
            $table->decimal('subtotal', 10, 2)->comment('Ara toplam');
            $table->decimal('tax_amount', 10, 2)->default(0)->comment('KDV tutarı');
            $table->decimal('shipping_cost', 10, 2)->default(0)->comment('Kargo ücreti');
            $table->decimal('discount_amount', 10, 2)->default(0)->comment('İndirim tutarı');
            $table->decimal('total_amount', 10, 2)->comment('Toplam tutar');
            $table->string('currency', 3)->default('TRY');
            
            // Durum bilgileri
            $table->enum('status', ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded'])
                ->default('pending')->comment('Sipariş durumu');
            $table->enum('payment_status', ['pending', 'paid', 'failed', 'refunded', 'partially_refunded'])
                ->default('pending')->comment('Ödeme durumu');
            $table->enum('payment_method', ['credit_card', 'bank_transfer', 'cash_on_delivery', 'other'])
                ->default('cash_on_delivery');
            
            // Kargo bilgileri
            $table->string('shipping_company', 100)->nullable()->comment('Kargo firması');
            $table->string('tracking_number', 100)->nullable()->comment('Takip numarası');
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            
            // Notlar
            $table->text('customer_note')->nullable()->comment('Müşteri notu');
            $table->text('admin_note')->nullable()->comment('Admin notu');
            
            // IP ve kullanıcı aracısı
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // İndeksler
            $table->index('user_id');
            $table->index('order_number');
            $table->index('status');
            $table->index('payment_status');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('orders_db')->dropIfExists('orders');
    }
};

