<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        // Check if locale is set in session
        if (Session::has('locale')) {
            $locale = Session::get('locale');
        } else {
            // Get from browser or use default
            $locale = $this->getPreferredLocale($request);
        }

        // Validate locale
        $supportedLocales = array_keys(config('localization.supported_locales'));
        if (!in_array($locale, $supportedLocales)) {
            $locale = config('localization.default_locale');
        }

        App::setLocale($locale);

        return $next($request);
    }

    private function getPreferredLocale(Request $request): string
    {
        $browserLocale = substr($request->server('HTTP_ACCEPT_LANGUAGE') ?? '', 0, 2);
        $supportedLocales = array_keys(config('localization.supported_locales'));

        if (in_array($browserLocale, $supportedLocales)) {
            return $browserLocale;
        }

        return config('localization.default_locale');
    }
}

