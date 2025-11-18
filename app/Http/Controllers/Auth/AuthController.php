<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    /**
     * Show unified login form
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle login request - unified for all roles (customer, vendor, admin)
     */
    public function login(Request $request)
    {
        \Log::info('LOGIN ATTEMPT START', [
            'email' => $request->email,
            'has_remember' => $request->has('remember')
        ]);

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
            \Log::warning('LOGIN VALIDATION FAILED', ['errors' => $validator->errors()]);
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except('password'));
        }

        // Mikroservis users_db'den kullanıcı bilgisi al
        $user = DB::connection('users_db')
            ->table('users')
            ->where('email', $request->email)
            ->first();

        \Log::info('USER LOOKUP', [
            'email' => $request->email,
            'user_found' => $user ? 'YES' : 'NO',
            'user_id' => $user ? $user->id : null,
            'user_role' => $user ? $user->role : null
        ]);

        if (!$user) {
            \Log::warning('USER NOT FOUND', ['email' => $request->email]);
            return redirect()->back()
                ->withErrors(['email' => 'Bu email adresi ile kayıtlı kullanıcı bulunamadı.'])
                ->withInput($request->except('password'));
        }

        // Check if user account is active
        if (!$user->is_active) {
            \Log::warning('USER NOT ACTIVE', ['user_id' => $user->id]);
            return redirect()->back()
                ->withErrors(['email' => 'Hesabınız aktif değil. Lütfen destek ile iletişime geçin.'])
                ->withInput($request->except('password'));
        }

        // Şifre kontrolü
        if (!Hash::check($request->password, $user->password)) {
            \Log::warning('PASSWORD MISMATCH', ['user_id' => $user->id]);
            return redirect()->back()
                ->withErrors(['email' => 'E-posta veya şifre hatalı.'])
                ->withInput($request->except('password'));
        }

        \Log::info('PASSWORD VERIFIED', ['user_id' => $user->id, 'role' => $user->role]);

        $remember = $request->has('remember');
        
           // Role göre işlem yap
           if ($user->role === 'admin') {
            \Log::info('ADMIN LOGIN', ['user_id' => $user->id]);
            // Admin için session-based auth
            $request->session()->put('admin_user', [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ]);
            
            // Session'u migrate et
            $request->session()->migrate(true);
            
            \Log::info('ADMIN SESSION CREATED', [
                'session_id' => $request->session()->getId(),
                'admin_user' => session('admin_user')
            ]);
               
               return redirect()->route('admin.dashboard')
                   ->with('success', 'Admin paneline hoş geldiniz, ' . $user->name . '!');
        } else {
            \Log::info('CUSTOMER/VENDOR LOGIN START', ['user_id' => $user->id, 'role' => $user->role]);
            
            // Customer ve Vendor için Laravel Auth - User model'den login et
            $userModel = User::where('email', $request->email)->first();
            
            \Log::info('USER MODEL FETCHED', [
                'model_found' => $userModel ? 'YES' : 'NO',
                'model_id' => $userModel ? $userModel->id : null,
                'model_role' => $userModel ? $userModel->role : null,
                'model_connection' => $userModel ? $userModel->getConnectionName() : null
            ]);
            
               if ($userModel) {
                \Log::info('CALLING Auth::login()', [
                    'user_id' => $userModel->id,
                    'remember' => $remember
                ]);
                
                Auth::login($userModel, $remember);
                
                \Log::info('AUTH CHECK AFTER LOGIN', [
                    'Auth::check()' => Auth::check(),
                    'Auth::id()' => Auth::id(),
                    'Auth::user()' => Auth::user() ? Auth::user()->id : null,
                    'session_id' => $request->session()->getId()
                ]);
                
                // Role göre yönlendir - intended() kullan
                $intendedUrl = $userModel->role === 'vendor' 
                    ? route('vendor.dashboard') 
                    : route('customer.dashboard');
                
                if ($userModel->role === 'vendor') {
                    \Log::info('REDIRECTING TO VENDOR DASHBOARD');
                } else {
                    \Log::info('REDIRECTING TO CUSTOMER DASHBOARD');
                }
                
                return redirect()->intended($intendedUrl)
                    ->with('success', $userModel->role === 'vendor' ? 'Satıcı paneline hoş geldiniz!' : 'Hoş geldiniz!');
            } else {
                \Log::error('USER MODEL NOT FOUND AFTER QUERY', ['email' => $request->email]);
            }
        }

        \Log::error('LOGIN FAILED - REACHED END WITHOUT SUCCESS');
        return redirect()->back()
            ->withErrors(['email' => 'Giriş başarısız oldu.'])
            ->withInput($request->except('password'));
    }

    /**
     * Show registration form
     */
    public function showRegisterForm()
    {
        return view('auth.register');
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
            'is_active' => 1,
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

