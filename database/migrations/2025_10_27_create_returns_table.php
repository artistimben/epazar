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
        Schema::connection('orders_db')->create('returns', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('return_number', 50)->unique()->comment('İade numarası');
            $table->uuid('order_id')->comment('Sipariş ID');
            $table->uuid('user_id')->comment('Müşteri ID');
            
            // İade nedeni
            $table->enum('reason', [
                'defective', // Kusurlu ürün
                'wrong_item', // Yanlış ürün
                'not_as_described', // Açıklamaya uygun değil
                'changed_mind', // Fikir değiştirme
                'damaged', // Hasarlı
                'other' // Diğer
            ])->comment('İade nedeni');
            $table->text('reason_description')->nullable()->comment('İade nedeni detayı');
            
            // Durum bilgileri
            $table->enum('status', [
                'pending', // Beklemede
                'approved', // Onaylandı
                'rejected', // Reddedildi
                'received', // Ürün alındı
                'refunded', // Para iadesi yapıldı
                'completed' // Tamamlandı
            ])->default('pending');
            
            // İade tutarları
            $table->decimal('refund_amount', 10, 2)->comment('İade edilecek tutar');
            $table->decimal('refunded_amount', 10, 2)->default(0)->comment('İade edilen tutar');
            $table->enum('refund_method', ['original', 'bank_transfer', 'store_credit'])->default('original');
            
            // IBAN bilgileri (banka havalesi için)
            $table->string('bank_name', 100)->nullable();
            $table->string('account_holder', 255)->nullable();
            $table->string('iban', 34)->nullable();
            
            // Kargo bilgileri
            $table->string('return_tracking_number', 100)->nullable();
            $table->string('return_shipping_company', 100)->nullable();
            
            // Onay/Red bilgileri
            $table->uuid('approved_by')->nullable()->comment('Onaylayan admin ID');
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('rejected_at')->nullable();
            
            // Resimler (ürünün durumunu gösteren)
            $table->json('images')->nullable()->comment('İade resimleri');
            
            $table->timestamps();
            $table->softDeletes();
            
            // İndeksler
            $table->index('return_number');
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
        Schema::connection('orders_db')->dropIfExists('returns');
    }
};

