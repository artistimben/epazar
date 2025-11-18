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
        \Log::info('VENDOR MIDDLEWARE CHECK', [
            'url' => $request->url(),
            'Auth::check()' => Auth::check(),
            'Auth::id()' => Auth::id(),
            'session_id' => $request->session()->getId()
        ]);

        // Eğer giriş yapılmamışsa unified login'e yönlendir
        if (!Auth::check()) {
            \Log::warning('VENDOR MIDDLEWARE - NOT AUTHENTICATED, REDIRECTING TO LOGIN');
            return redirect()->route('login')
                ->with('error', 'Lütfen giriş yapınız.');
        }

        $user = Auth::user();
        \Log::info('VENDOR MIDDLEWARE - USER AUTHENTICATED', [
            'user_id' => $user->id,
            'role' => $user->role,
            'is_active' => $user->is_active
        ]);

        // Eğer kullanıcı vendor değilse, hata sayfası göster
        if ($user->role !== 'vendor') {
            \Log::warning('VENDOR MIDDLEWARE - USER IS NOT VENDOR', [
                'user_id' => $user->id,
                'role' => $user->role
            ]);
            return response()->view('errors.403', [], 403);
        }

        // Kullanıcı hesabı aktif değilse hata sayfası göster
        if (!$user->is_active) {
            \Log::warning('VENDOR MIDDLEWARE - USER NOT ACTIVE', [
                'user_id' => $user->id
            ]);
            return response()->view('errors.403', [
                'error_message' => 'Hesabınız aktif değil. Lütfen destek ile iletişime geçin.'
            ], 403);
        }

        \Log::info('VENDOR MIDDLEWARE - PASSED');
        return $next($request);
    }
}
