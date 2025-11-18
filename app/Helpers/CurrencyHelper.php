<?php

namespace App\Helpers;

use App\Models\CurrencyExchangeRate;
use App\Services\TcmbExchangeRateService;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cache;

class CurrencyHelper
{
    /**
     * Convert amount from one currency to another using dynamic rates
     */
    public static function convert($amount, $fromCurrency = 'TRY', $toCurrency = null)
    {
        if ($toCurrency === null) {
            $toCurrency = Session::get('currency', 'TRY');
        }

        if ($fromCurrency === $toCurrency) {
            return $amount;
        }

        $exchangeService = app(TcmbExchangeRateService::class);
        return $exchangeService->convert($amount, $fromCurrency, $toCurrency);
    }

    /**
     * Format amount with currency symbol
     */
    public static function format($amount, $currency = null, $fromCurrency = 'TRY')
    {
        if ($currency === null) {
            $currency = Session::get('currency', 'TRY');
        }

        $converted = self::convert($amount, $fromCurrency, $currency);
        $symbol = self::getSymbol($currency);

        return $symbol . ' ' . number_format($converted, 2, ',', '.');
    }

    /**
     * Get currency symbol from database or fallback to static symbols
     */
    public static function getSymbol($currency = null)
    {
        if ($currency === null) {
            $currency = Session::get('currency', 'TRY');
        }

        // Try to get from database first
        $currencyModel = CurrencyExchangeRate::where('currency_code', $currency)
            ->where('is_active', true)
            ->first();
            
        if ($currencyModel) {
            return $currencyModel->symbol;
        }

        // Fallback to static symbols
        $symbols = [
            'TRY' => '₺',
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'SAR' => 'ر.س'
        ];

        return $symbols[$currency] ?? $currency;
    }

    /**
     * Get current user's selected currency
     */
    public static function getCurrentCurrency()
    {
        return Session::get('currency', 'TRY');
    }

    /**
     * Get all active currencies
     */
    public static function getActiveCurrencies()
    {
        return Cache::remember('active_currencies', 3600, function () {
            return CurrencyExchangeRate::where('is_active', true)
                ->orderBy('currency_code')
                ->get();
        });
    }

    /**
     * Get exchange rate for a specific currency
     */
    public static function getRate($currency)
    {
        return CurrencyExchangeRate::getRate($currency);
    }

    /**
     * Get last update time of exchange rates
     */
    public static function getLastUpdateTime()
    {
        $exchangeService = app(TcmbExchangeRateService::class);
        return $exchangeService->getLastUpdateTime();
    }
}

