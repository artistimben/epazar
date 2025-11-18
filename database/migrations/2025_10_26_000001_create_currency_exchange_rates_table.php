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
        Schema::create('currency_exchange_rates', function (Blueprint $table) {
            $table->id();
            $table->string('currency_code', 3)->unique(); // USD, EUR, TRY
            $table->string('currency_name', 50); // US Dollar, Euro, Turkish Lira
            $table->decimal('buying_rate', 15, 6)->nullable(); // Alış kuru
            $table->decimal('selling_rate', 15, 6)->nullable(); // Satış kuru
            $table->decimal('rate_to_try', 15, 6); // TRY'ye çevrim oranı (base currency)
            $table->string('symbol', 10)->default('₺'); // Para birimi sembolü
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_updated_at')->nullable(); // TCMB'den son güncelleme
            $table->timestamps();

            $table->index('currency_code');
            $table->index('is_active');
        });

        // Varsayılan para birimlerini ekle
        DB::table('currency_exchange_rates')->insert([
            [
                'currency_code' => 'TRY',
                'currency_name' => 'Türk Lirası',
                'buying_rate' => 1.000000,
                'selling_rate' => 1.000000,
                'rate_to_try' => 1.000000,
                'symbol' => '₺',
                'is_active' => true,
                'last_updated_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'currency_code' => 'USD',
                'currency_name' => 'Amerikan Doları',
                'buying_rate' => 1.000000,
                'selling_rate' => 1.000000,
                'rate_to_try' => 1.000000, // TCMB'den güncellenecek
                'symbol' => '$',
                'is_active' => true,
                'last_updated_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'currency_code' => 'EUR',
                'currency_name' => 'Euro',
                'buying_rate' => 1.000000,
                'selling_rate' => 1.000000,
                'rate_to_try' => 1.000000, // TCMB'den güncellenecek
                'symbol' => '€',
                'is_active' => true,
                'last_updated_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('currency_exchange_rates');
    }
};

