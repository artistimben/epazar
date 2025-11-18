<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CurrencyExchangeRate extends Model
{
    use HasFactory;

    protected $fillable = [
        'currency_code',
        'currency_name',
        'buying_rate',
        'selling_rate',
        'rate_to_try',
        'symbol',
        'is_active',
        'last_updated_at',
    ];

    protected $casts = [
        'buying_rate' => 'decimal:6',
        'selling_rate' => 'decimal:6',
        'rate_to_try' => 'decimal:6',
        'is_active' => 'boolean',
        'last_updated_at' => 'datetime',
    ];

    /**
     * Get all active currencies
     */
    public static function getActiveCurrencies()
    {
        return self::where('is_active', true)->get();
    }

    /**
     * Get rate for a specific currency
     */
    public static function getRate($currencyCode)
    {
        $currency = self::where('currency_code', $currencyCode)
            ->where('is_active', true)
            ->first();

        return $currency ? $currency->rate_to_try : 1;
    }

    /**
     * Convert amount from one currency to another
     */
    public static function convert($amount, $fromCurrency, $toCurrency)
    {
        if ($fromCurrency === $toCurrency) {
            return $amount;
        }

        // Önce TRY'ye çevir
        $fromRate = self::getRate($fromCurrency);
        $amountInTRY = $amount * $fromRate;

        // Sonra hedef para birimine çevir
        $toRate = self::getRate($toCurrency);
        return $toRate > 0 ? $amountInTRY / $toRate : $amountInTRY;
    }

    /**
     * Format amount with currency symbol
     */
    public function formatAmount($amount)
    {
        return $this->symbol . ' ' . number_format($amount, 2, ',', '.');
    }
}

