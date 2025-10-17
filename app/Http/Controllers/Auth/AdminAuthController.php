<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdminAuthController extends Controller
{
    /**
     * Show admin login form
     */
    public function showLoginForm()
    {
        return view('auth.admin.login');
    }

    /**
     * Handle admin login request
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except('password'));
        }

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            // Check if user account is active
            if ($user->status !== 'active') {
                Auth::logout();
                return redirect()->back()
                    ->withErrors(['email' => 'Hesabınız aktif değil. Lütfen destek ile iletişime geçin.'])
                    ->withInput($request->except('password'));
            }
            
            // Check if user is admin
            if ($user->role !== 'admin') {
                Auth::logout();
                return redirect()->back()
                    ->withErrors(['email' => 'Bu hesap admin yetkisine sahip değil.'])
                    ->withInput($request->except('password'));
            }

            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Admin paneline hoş geldiniz!');
        }

        return redirect()->back()
            ->withErrors(['email' => 'Giriş bilgileri hatalı.'])
            ->withInput($request->except('password'));
    }

    /**
     * Handle admin logout request
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'Başarıyla çıkış yaptınız');
    }
}
