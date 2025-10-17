<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Session;

class CurrencyHelper
{
    public static function convert($amount, $toCurrency = null)
    {
        if ($toCurrency === null) {
            $toCurrency = Session::get('currency', 'TRY');
        }

        $rates = config('localization.exchange_rates');
        
        if (!isset($rates[$toCurrency])) {
            return $amount;
        }

        return $amount * $rates[$toCurrency];
    }

    public static function format($amount, $currency = null)
    {
        if ($currency === null) {
            $currency = Session::get('currency', 'TRY');
        }

        $converted = self::convert($amount, $currency);
        $symbol = self::getSymbol($currency);

        return $symbol . number_format($converted, 2);
    }

    public static function getSymbol($currency = null)
    {
        if ($currency === null) {
            $currency = Session::get('currency', 'TRY');
        }

        $symbols = [
            'TRY' => '₺',
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'SAR' => 'ر.س'
        ];

        return $symbols[$currency] ?? $currency;
    }

    public static function getCurrentCurrency()
    {
        return Session::get('currency', 'TRY');
    }
}

