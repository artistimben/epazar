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
        Schema::connection('payments_db')->create('refunds', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('refund_number', 50)->unique()->comment('İade numarası');
            $table->uuid('payment_id')->comment('Ödeme ID');
            $table->uuid('return_id')->nullable()->comment('İade talebi ID (orders_db)');
            $table->uuid('order_id')->comment('Sipariş ID (orders_db)');
            $table->uuid('user_id')->comment('Müşteri ID');
            
            // İade tutarları
            $table->decimal('amount', 10, 2)->comment('İade tutarı');
            $table->string('currency', 3)->default('TRY');
            $table->enum('refund_method', [
                'original', // Orijinal ödeme yöntemine
                'bank_transfer', // Banka havalesi
                'store_credit', // Mağaza kredisi
                'cash', // Nakit
                'other'
            ])->default('original');
            
            // Durum bilgileri
            $table->enum('status', [
                'pending', // Beklemede
                'processing', // İşleniyor
                'completed', // Tamamlandı
                'failed', // Başarısız
                'cancelled' // İptal edildi
            ])->default('pending');
            
            // Banka bilgileri (havale için)
            $table->string('bank_name', 100)->nullable();
            $table->string('account_holder', 255)->nullable();
            $table->string('iban', 34)->nullable();
            
            // Ödeme sağlayıcısı bilgileri
            $table->string('provider', 50)->nullable();
            $table->string('provider_refund_id', 255)->nullable()->comment('Sağlayıcı iade ID');
            $table->json('provider_response')->nullable();
            
            // İşleme bilgileri
            $table->uuid('processed_by')->nullable()->comment('İşleyen admin ID');
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('failed_at')->nullable();
            
            // Hata bilgileri
            $table->text('error_message')->nullable();
            $table->string('error_code', 50)->nullable();
            
            // Notlar
            $table->text('admin_note')->nullable();
            $table->text('reason')->nullable()->comment('İade nedeni');
            
            $table->timestamps();
            $table->softDeletes();
            
            // İndeksler
            $table->index('refund_number');
            $table->index('payment_id');
            $table->index('return_id');
            $table->index('order_id');
            $table->index('user_id');
            $table->index('status');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('payments_db')->dropIfExists('refunds');
    }
};

