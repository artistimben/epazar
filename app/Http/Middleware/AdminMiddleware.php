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
        // Admin session kontrolü (session-based auth kullanıyoruz)
        $hasAdminSession = session()->has('admin_user');
        
        // Eğer admin session yoksa
        if (!$hasAdminSession) {
            // AJAX isteği ise JSON döndür
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Oturum süreniz dolmuş. Lütfen tekrar giriş yapınız.',
                    'redirect' => route('admin.login')
                ], 401);
            }
            
            // Normal istek ise redirect et
            return redirect()->route('admin.login')
                ->with('error', 'Lütfen giriş yapınız.');
        }

        // Auth::check() ile de kontrol et (ek güvenlik)
        if (Auth::check() && Auth::user()->role !== 'admin') {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu işlem için admin yetkisi gerekiyor.'
                ], 403);
            }
            
            return response()->view('errors.403', [], 403);
        }

        return $next($request);
    }
}

