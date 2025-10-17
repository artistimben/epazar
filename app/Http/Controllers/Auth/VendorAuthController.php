<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class VendorAuthController extends Controller
{
    /**
     * Show vendor login form
     */
    public function showLoginForm()
    {
        return view('auth.vendor.login');
    }

    /**
     * Handle vendor login request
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
            
            // Check if user is a vendor
            if ($user->role !== 'vendor' || !$user->vendor) {
                Auth::logout();
                return redirect()->back()
                    ->withErrors(['email' => 'Bu hesap satıcı hesabı değil'])
                    ->withInput($request->except('password'));
            }

            // Check vendor status
            if ($user->vendor->status !== 'active') {
                Auth::logout();
                return redirect()->back()
                    ->withErrors(['email' => 'Satıcı hesabınız aktif değil. Lütfen destek ile iletişime geçin.'])
                    ->withInput($request->except('password'));
            }

            $request->session()->regenerate();
            
            return redirect()->intended(route('vendor.dashboard'));
        }

        return redirect()->back()
            ->withErrors(['email' => 'E-posta veya şifre hatalı'])
            ->withInput($request->except('password'));
    }

    /**
     * Show vendor registration form
     */
    public function showRegisterForm()
    {
        return view('auth.vendor.register');
    }

    /**
     * Handle vendor registration request
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'phone' => 'required|string|max:20',
            'business_name' => 'required|string|max:255',
            'business_email' => 'required|string|email|max:255|unique:vendors',
            'business_phone' => 'required|string|max:20',
            'tax_number' => 'required|string|max:50',
            'business_address' => 'required|string',
            'description' => 'nullable|string'
        ], [
            'name.required' => 'Ad Soyad gereklidir',
            'email.required' => 'E-posta adresi gereklidir',
            'email.unique' => 'Bu e-posta adresi zaten kullanılıyor',
            'password.required' => 'Şifre gereklidir',
            'password.min' => 'Şifre en az 6 karakter olmalıdır',
            'password.confirmed' => 'Şifreler eşleşmiyor',
            'business_name.required' => 'İşletme adı gereklidir',
            'business_email.required' => 'İşletme e-posta adresi gereklidir',
            'business_email.unique' => 'Bu işletme e-posta adresi zaten kullanılıyor',
            'business_phone.required' => 'İşletme telefonu gereklidir',
            'tax_number.required' => 'Vergi numarası gereklidir',
            'business_address.required' => 'İşletme adresi gereklidir'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except('password', 'password_confirmation'));
        }

        DB::beginTransaction();

        try {
            // Create user account
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'phone' => $request->phone,
                'role' => 'vendor',
                'status' => 'active'
            ]);

            // Create vendor profile
            $vendor = Vendor::create([
                'user_id' => $user->id,
                'business_name' => $request->business_name,
                'business_email' => $request->business_email,
                'business_phone' => $request->business_phone,
                'tax_number' => $request->tax_number,
                'business_address' => $request->business_address,
                'description' => $request->description,
                'status' => 'pending', // Admin onayı bekliyor
                'verification_status' => 'pending',
                'commission_rate' => 10.00, // Default %10
                'total_sales' => 0,
                'total_products' => 0,
                'total_orders' => 0,
                'rating' => 0,
                'review_count' => 0
            ]);

            DB::commit();

            Auth::login($user);

            return redirect()->route('vendor.dashboard')
                ->with('success', 'Satıcı hesabınız başarıyla oluşturuldu! Admin onayından sonra ürün eklemeye başlayabilirsiniz.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->withErrors(['error' => 'Bir hata oluştu: ' . $e->getMessage()])
                ->withInput($request->except('password', 'password_confirmation'));
        }
    }

    /**
     * Handle vendor logout request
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

