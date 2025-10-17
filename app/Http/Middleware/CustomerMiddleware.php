<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CustomerMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Eğer giriş yapılmamışsa customer login'e yönlendir
        if (!Auth::check()) {
            return redirect()->route('customer.login')
                ->with('error', 'Lütfen giriş yapınız.');
        }

        // Eğer kullanıcı customer değilse, hata sayfası göster
        if (Auth::user()->role !== 'customer') {
            return response()->view('errors.403', [], 403);
        }

        return $next($request);
    }
}
