<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class VendorMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Eğer giriş yapılmamışsa vendor login'e yönlendir
        if (!Auth::check()) {
            return redirect()->route('vendor.login')
                ->with('error', 'Lütfen giriş yapınız.');
        }

        // Eğer kullanıcı vendor değilse veya vendor kaydı yoksa, hata sayfası göster
        if (Auth::user()->role !== 'vendor' || !Auth::user()->vendor) {
            return response()->view('errors.403', [], 403);
        }

        // Vendor hesabı aktif değilse hata sayfası göster
        if (Auth::user()->vendor->status !== 'active') {
            return response()->view('errors.403', [
                'error_message' => 'Satıcı hesabınız aktif değil. Lütfen destek ile iletişime geçin.'
            ], 403);
        }

        return $next($request);
    }
}
