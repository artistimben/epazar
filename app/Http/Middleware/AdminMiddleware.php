<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Eğer giriş yapılmamışsa admin login'e yönlendir
        if (!Auth::check()) {
            return redirect()->route('admin.login')
                ->with('error', 'Lütfen giriş yapınız.');
        }

        // Eğer kullanıcı admin değilse, hata sayfası göster (logout yapma)
        if (Auth::user()->role !== 'admin') {
            return response()->view('errors.403', [], 403);
        }

        return $next($request);
    }
}

