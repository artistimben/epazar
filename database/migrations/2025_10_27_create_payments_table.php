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
        Schema::connection('payments_db')->create('payments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('payment_number', 50)->unique()->comment('Ödeme numarası');
            $table->uuid('order_id')->comment('Sipariş ID (orders_db)');
            $table->uuid('user_id')->comment('Müşteri ID (users_db)');
            
            // Ödeme bilgileri
            $table->decimal('amount', 10, 2)->comment('Ödeme tutarı');
            $table->string('currency', 3)->default('TRY');
            $table->enum('payment_method', [
                'credit_card',
                'debit_card',
                'bank_transfer',
                'cash_on_delivery',
                'wallet',
                'installment',
                'other'
            ])->default('cash_on_delivery');
            
            // Durum bilgileri
            $table->enum('status', [
                'pending', // Beklemede
                'processing', // İşleniyor
                'completed', // Tamamlandı
                'failed', // Başarısız
                'cancelled', // İptal edildi
                'refunded', // İade edildi
                'partially_refunded' // Kısmi iade
            ])->default('pending');
            
            // Kart bilgileri (maskeli)
            $table->string('card_brand', 50)->nullable()->comment('Kart markası (Visa, MasterCard)');
            $table->string('card_last4', 4)->nullable()->comment('Kart son 4 hane');
            $table->string('card_holder_name', 255)->nullable();
            
            // Taksit bilgileri
            $table->integer('installment')->default(1)->comment('Taksit sayısı');
            $table->decimal('installment_amount', 10, 2)->nullable()->comment('Taksit tutarı');
            
            // Ödeme sağlayıcısı bilgileri
            $table->string('provider', 50)->nullable()->comment('Ödeme sağlayıcısı (iyzico, stripe)');
            $table->string('provider_transaction_id', 255)->nullable()->comment('Sağlayıcı işlem ID');
            $table->json('provider_response')->nullable()->comment('Sağlayıcı yanıtı');
            
            // Tarihler
            $table->timestamp('paid_at')->nullable()->comment('Ödeme tarihi');
            $table->timestamp('failed_at')->nullable();
            $table->timestamp('refunded_at')->nullable();
            
            // Hata bilgileri
            $table->text('error_message')->nullable();
            $table->string('error_code', 50)->nullable();
            
            // IP ve güvenlik
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // İndeksler
            $table->index('payment_number');
            $table->index('order_id');
            $table->index('user_id');
            $table->index('status');
            $table->index('provider_transaction_id');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('payments_db')->dropIfExists('payments');
    }
};

