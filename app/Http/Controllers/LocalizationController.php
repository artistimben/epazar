<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LocalizationController extends Controller
{
    public function switchLanguage(Request $request)
    {
        $locale = $request->input('locale');
        
        $supportedLocales = array_keys(config('localization.supported_locales'));
        
        if (in_array($locale, $supportedLocales)) {
            Session::put('locale', $locale);
        }
        
        return redirect()->back();
    }
    
    public function switchCurrency(Request $request)
    {
        $currency = $request->input('currency');
        
        $supportedCurrencies = array_keys(config('localization.exchange_rates'));
        
        if (in_array($currency, $supportedCurrencies)) {
            Session::put('currency', $currency);
        }
        
        return redirect()->back();
    }
}

