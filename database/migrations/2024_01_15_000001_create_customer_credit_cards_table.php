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
        Schema::create('customer_credit_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('card_name');
            $table->string('card_number_masked'); // Son 4 hane + maskelenmiş
            $table->string('card_type'); // Visa, MasterCard, etc.
            $table->string('expiry_month', 2);
            $table->string('expiry_year', 4);
            $table->string('token')->unique(); // Ödeme sağlayıcı token'ı
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['user_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_credit_cards');
    }
};
