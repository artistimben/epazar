<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Admin Yetkisi Kontrolü Middleware
 * 
 * Sadece admin kullanıcılarının erişebileceği route'ları korur
 */
class AdminOnly
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Admin session kontrolü
        if (!session()->has('admin_user')) {
            // AJAX isteği ise JSON döndür
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu işlem için admin yetkisi gerekiyor!'
                ], 403);
            }
            
            // Normal istek ise login sayfasına yönlendir
            return redirect()->route('admin.login')
                ->with('error', 'Bu sayfaya erişmek için admin girişi yapmanız gerekiyor.');
        }

        return $next($request);
    }
}

