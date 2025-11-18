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
        \Log::info('CUSTOMER MIDDLEWARE CHECK', [
            'url' => $request->url(),
            'Auth::check()' => Auth::check(),
            'Auth::id()' => Auth::id(),
            'session_id' => $request->session()->getId()
        ]);

        // Eğer giriş yapılmamışsa unified login'e yönlendir
        if (!Auth::check()) {
            \Log::warning('CUSTOMER MIDDLEWARE - NOT AUTHENTICATED, REDIRECTING TO LOGIN');
            return redirect()->route('login')
                ->with('error', 'Lütfen giriş yapınız.');
        }

        $user = Auth::user();
        \Log::info('CUSTOMER MIDDLEWARE - USER AUTHENTICATED', [
            'user_id' => $user->id,
            'role' => $user->role
        ]);

        // Eğer kullanıcı customer değilse, hata sayfası göster
        if ($user->role !== 'customer') {
            \Log::warning('CUSTOMER MIDDLEWARE - USER IS NOT CUSTOMER', [
                'user_id' => $user->id,
                'role' => $user->role
            ]);
            return response()->view('errors.403', [], 403);
        }

        \Log::info('CUSTOMER MIDDLEWARE - PASSED');
        return $next($request);
    }
}
