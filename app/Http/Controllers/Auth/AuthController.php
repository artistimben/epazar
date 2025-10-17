<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Show login form
     */
    public function showLoginForm()
    {
        return view('auth.customer.login');
    }

    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6'
        ], [
            'email.required' => 'E-posta adresi gereklidir',
            'email.email' => 'Geçerli bir e-posta adresi giriniz',
            'password.required' => 'Şifre gereklidir',
            'password.min' => 'Şifre en az 6 karakter olmalıdır'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except('password'));
        }

        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();
            
            // Check if user account is active
            if ($user->status !== 'active') {
                Auth::logout();
                return redirect()->back()
                    ->withErrors(['email' => 'Hesabınız aktif değil. Lütfen destek ile iletişime geçin.'])
                    ->withInput($request->except('password'));
            }
            
            $request->session()->regenerate();
            
            // Check if user is a vendor
            if ($user->role === 'vendor' && $user->vendor) {
                return redirect()->intended(route('vendor.dashboard'));
            }
            
            return redirect()->intended('/musteri');
        }

        return redirect()->back()
            ->withErrors(['email' => 'E-posta veya şifre hatalı'])
            ->withInput($request->except('password'));
    }

    /**
     * Show registration form
     */
    public function showRegisterForm()
    {
        return view('auth.customer.register');
    }

    /**
     * Handle registration request
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10'
        ], [
            'name.required' => 'Ad Soyad gereklidir',
            'email.required' => 'E-posta adresi gereklidir',
            'email.email' => 'Geçerli bir e-posta adresi giriniz',
            'email.unique' => 'Bu e-posta adresi zaten kullanılıyor',
            'password.required' => 'Şifre gereklidir',
            'password.min' => 'Şifre en az 6 karakter olmalıdır',
            'password.confirmed' => 'Şifreler eşleşmiyor'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except('password', 'password_confirmation'));
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'role' => 'customer',
            'status' => 'active',
            'address' => [
                'address' => $request->address,
                'city' => $request->city,
                'postal_code' => $request->postal_code
            ]
        ]);

        Auth::login($user);

        return redirect()->route('customer.dashboard')
            ->with('success', 'Hesabınız başarıyla oluşturuldu!');
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Başarıyla çıkış yaptınız');
    }
}

