<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

// Controllers (Only the ones actually used)
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdvancedXmlImportController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\ShippingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Test Route - Ürünleri kontrol et
Route::get('/test-products', function () {
    $total = DB::connection('products_db')->table('products')->count();
    $active = DB::connection('products_db')->table('products')->where('is_active', 1)->count();
    $approved = DB::connection('products_db')->table('products')->where('admin_approved', 1)->count();
    $activeAndApproved = DB::connection('products_db')->table('products')
        ->where('is_active', 1)
        ->where('admin_approved', 1)
        ->where('admin_rejected', 0)
        ->count();
    
    $products = DB::connection('products_db')->table('products')
        ->where('is_active', 1)
        ->where('admin_approved', 1)
        ->where('admin_rejected', 0)
        ->orderBy('created_at', 'desc')
        ->limit(5)
        ->get(['id', 'name', 'slug', 'price', 'main_image', 'created_at']);
    
    return response()->json([
        'total_products' => $total,
        'active_products' => $active,
        'approved_products' => $approved,
        'active_and_approved' => $activeAndApproved,
        'sample_products' => $products
    ]);
});

// Ana Route - Welcome Page (Mikroservis Veritabanları ile)
Route::get('/', function () {
    try {
        // Mikroservis veritabanlarından veri çek
        $topVendors = collect([]);
        $randomProducts = collect([]);
        $bestSellers = collect([]);
        $discountedProducts = collect([]);
        
        // Üst menü öğelerini yükle
        $topMenuItems = \App\Models\TopMenuItem::with('category.children')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
        
        // PERFORMANS OPTİMİZASYONU: Cache kullan ve sadece 2 seviye kategori yükle
        $mainCategories = \Cache::remember('homepage_categories_optimized', 3600, function() {
            $mainCats = DB::connection('products_db')
                ->table('categories')
                ->select('id', 'name', 'slug', 'image', 'icon')
                ->where('is_active', 1)
                ->whereNull('parent_id')
                ->orderBy('sort_order', 'asc')
                ->orderBy('name', 'asc')
                ->limit(15)
                ->get();
            
            // Her ana kategori için SADECE ALT KATEGORİLERİ yükle (max 15 tane)
            foreach ($mainCats as $mainCat) {
                $mainCat->children = DB::connection('products_db')
                    ->table('categories')
                    ->select('id', 'name', 'slug', 'image', 'icon')
                    ->where('parent_id', $mainCat->id)
                    ->where('is_active', 1)
                    ->orderBy('sort_order', 'asc')
                    ->orderBy('name', 'asc')
                    ->limit(15)
                    ->get();
                
                // Alt kategoriler için children sayısını ekle ama yükleme
                foreach ($mainCat->children as $child) {
                    $child->children_count = DB::connection('products_db')
                        ->table('categories')
                        ->where('parent_id', $child->id)
                        ->where('is_active', 1)
                        ->count();
                    $child->children = collect([]); // Boş collection
                }
            }
            
            return $mainCats;
        });
        
        // En son eklenen onaylı ürünleri getir
        $featuredProducts = DB::connection('products_db')
            ->table('products')
            ->select(
                'id',
                'name',
                'slug',
                'price',
                'compare_price',
                'main_image',
                'description',
                'currency'
            )
            ->where('is_active', 1)
            ->where('admin_approved', 1)
            ->where('admin_rejected', 0)
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        return view('welcome', compact('featuredProducts', 'mainCategories', 'topVendors', 'randomProducts', 'bestSellers', 'discountedProducts', 'topMenuItems'));
        
    } catch (\Exception $e) {
        \Log::error('Ana sayfa hatası: ' . $e->getMessage());
        \Log::error('Stack trace: ' . $e->getTraceAsString());
        
        // Veritabanı bağlantı hatası varsa basit sayfa göster
        return view('welcome', [
            'featuredProducts' => collect([]),
            'mainCategories' => collect([]),
            'topVendors' => collect([]),
            'randomProducts' => collect([]),
            'bestSellers' => collect([]),
            'discountedProducts' => collect([]),
            'topMenuItems' => collect([])
        ]);
    }
})->name('home');

// Ürün Detay Sayfası - Test Route
Route::get('/urun-test', function () {
    return 'ÜRÜN ROUTE ÇALIŞIYOR!';
});

// Ürün Detay Sayfası - Vendor-scoped (yeni format)
Route::get('/satici/{vendor_slug}/urun/{product_slug}', [App\Http\Controllers\ProductController::class, 'show'])->name('products.show');

// Eski format (backward compatibility için slug ile)
Route::get('/urun/{slug}', [App\Http\Controllers\ProductController::class, 'showBySlug'])->name('products.show.legacy');
Route::get('/arama', [App\Http\Controllers\ProductController::class, 'search'])->name('search');

// Footer Pages - Kurumsal
Route::get('/hakkimizda', function () {
    return view('pages.hakkimizda');
})->name('hakkimizda');

Route::get('/is-ortaklarimiz', function () {
    return view('pages.is-ortaklarimiz');
})->name('is-ortaklarimiz');

Route::get('/kariyer', function () {
    return view('pages.kariyer');
})->name('kariyer');

Route::get('/iletisim', function () {
    return view('pages.iletisim');
})->name('iletisim');

Route::get('/blog', function () {
    return view('pages.blog');
})->name('blog');

Route::get('/satici-ol', function () {
    return view('pages.satici-ol');
})->name('satici-ol');

Route::get('/yatirimci-iliskileri', function() {
    return app(App\Http\Controllers\PageController::class)->show('yatirimci-iliskileri');
})->name('yatirimci-iliskileri');

Route::get('/musteri-hizmetleri', function() {
    return app(App\Http\Controllers\PageController::class)->show('musteri-hizmetleri');
})->name('musteri-hizmetleri');

Route::get('/kvkk', function() {
    return app(App\Http\Controllers\PageController::class)->show('kvkk');
})->name('kvkk');

Route::get('/bilgi-guvenligi', function() {
    return app(App\Http\Controllers\PageController::class)->show('bilgi-guvenligi');
})->name('bilgi-guvenligi');

Route::get('/guvenli-alisveris', function() {
    return app(App\Http\Controllers\PageController::class)->show('guvenli-alisveris');
})->name('guvenli-alisveris');

Route::get('/is-sagligi', function() {
    return app(App\Http\Controllers\PageController::class)->show('is-sagligi');
})->name('is-sagligi');

// Footer Pages - Ticaret
Route::get('/odeme-ortagi-ol', function() {
    return app(App\Http\Controllers\PageController::class)->show('odeme-ortagi-ol');
})->name('odeme-ortagi-ol');

Route::get('/tedarikci-kurallar', function() {
    return app(App\Http\Controllers\PageController::class)->show('tedarikci-kurallar');
})->name('tedarikci-kurallar');

Route::get('/girisimci-kadinlar', function() {
    return app(App\Http\Controllers\PageController::class)->show('girisimci-kadinlar');
})->name('girisimci-kadinlar');

Route::get('/teslimat-noktasi-ol', function() {
    return app(App\Http\Controllers\PageController::class)->show('teslimat-noktasi-ol');
})->name('teslimat-noktasi-ol');

Route::get('/odeme-secenekleri', function() {
    return app(App\Http\Controllers\PageController::class)->show('odeme-secenekleri');
})->name('odeme-secenekleri');

Route::get('/banka-kampanyalari', function() {
    return app(App\Http\Controllers\PageController::class)->show('banka-kampanyalari');
})->name('banka-kampanyalari');

Route::get('/islem-rehberi', function() {
    return app(App\Http\Controllers\PageController::class)->show('islem-rehberi');
})->name('islem-rehberi');

// Footer Pages - Destek
Route::get('/cozum-merkezi', function() {
    return app(App\Http\Controllers\PageController::class)->show('cozum-merkezi');
})->name('cozum-merkezi');

Route::get('/etik-ihbar', function() {
    return app(App\Http\Controllers\PageController::class)->show('etik-ihbar');
})->name('etik-ihbar');

// Cart Routes - Sadece /sepet kullanıyoruz
Route::get('/sepet', [App\Http\Controllers\CartController::class, 'index'])->name('sepet.index');

// Payment/Checkout Routes
Route::get('/odeme', [App\Http\Controllers\PaymentController::class, 'checkout'])->name('payment.checkout');
Route::post('/odeme/tamamla', [App\Http\Controllers\PaymentController::class, 'completeCheckout'])->name('payment.complete');

// Category Tree Routes
// Route::get('/kategori-agaci', [App\Http\Controllers\CategoryTreeController::class, 'index'])->name('categories.tree');
// Route::get('/api/category-tree', [App\Http\Controllers\CategoryTreeController::class, 'getCategoryTree'])->name('api.category-tree');
// Route::get('/api/category-path/{categoryId}', [App\Http\Controllers\CategoryTreeController::class, 'getCategoryPath'])->name('api.category-path');
Route::post('/cart/add', [App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [App\Http\Controllers\CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [App\Http\Controllers\CartController::class, 'clear'])->name('cart.clear');
Route::get('/cart/count', [App\Http\Controllers\CartController::class, 'getCount'])->name('cart.count');

// Localization Routes
Route::post('/language/switch', [App\Http\Controllers\LanguageController::class, 'switchLanguage'])->name('language.switch');
Route::post('/currency/switch', [App\Http\Controllers\LanguageController::class, 'switchCurrency'])->name('currency.switch');

// Product Routes - Ana katalog ve ürün detayları
Route::get('/catalog', function() {
    $controller = new \App\Http\Controllers\ProductController();
    return $controller->index(request());
})->name('catalog');

// ÜRÜN ROUTE YUKARDA TANIMLANMIŞ - DUPLİKAT SİLİNDİ

// Category Routes
Route::get('/categories', [App\Http\Controllers\CategoryController::class, 'index'])->name('categories.index');

// Category routes (support nested subcategory paths)
Route::get('/category/{path}', [App\Http\Controllers\CategoryController::class, 'show'])->where('path', '.*')->name('categories.show');

// Public vendor shop page - UUID formatında ID bekliyor (products, dashboard gibi kelimelerle çakışmaması için)
Route::get('/satici/{id}', [App\Http\Controllers\ProductController::class, 'vendorShop'])
    ->where('id', '[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}')
    ->name('vendor.shop');

// Alternative routes for compatibility
Route::get('/products', function() {
    $controller = new \App\Http\Controllers\ProductController();
    return $controller->index(request());
})->name('products.index');

Route::get('/products/{slug}', function($slug) {
    return view('products.show');
})->name('products.detail');

// Authentication Routes - Unified Login System

// Vendor Routes
use App\Http\Controllers\Vendor\VendorController;

// Unified Login (Customer, Vendor, Admin)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// Customer Registration
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

// Unified Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout.get');

// Backward Compatibility Routes (redirect to unified login)
Route::get('/customer/login', function () {
    return redirect()->route('login');
})->name('customer.login');

Route::post('/customer/login', [AuthController::class, 'login']);

Route::get('/satici/login', function () {
    return redirect()->route('login');
})->name('vendor.login');

Route::post('/satici/login', [AuthController::class, 'login']);

Route::get('/admin/login', function () {
    return redirect()->route('login');
})->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'login']);

// Legacy logout routes
Route::post('/customer/logout', [AuthController::class, 'logout'])->name('customer.logout');
Route::post('/satici/logout', [AuthController::class, 'logout'])->name('vendor.logout');
Route::get('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout.post');

// Test session route
Route::get('/test-session', function () {
    return response()->json([
        'session_id' => session()->getId(),
        'has_admin_user' => session()->has('admin_user'),
        'admin_user' => session('admin_user'),
        'all_session' => session()->all(),
        'headers' => request()->headers->all()
    ]);
});

// Admin Dashboard (Protected)
Route::get('/admin', function () {
    // Debug logging
    \Log::info('Admin dashboard access attempt', [
        'session_id' => session()->getId(),
        'has_admin_user' => session()->has('admin_user'),
        'admin_user' => session('admin_user'),
        'all_session' => session()->all()
    ]);
    
    // Session kontrolü
    if (!session()->has('admin_user')) {
        \Log::warning('Admin dashboard access denied - no session');
        return redirect()->route('login')->with('error', 'Lütfen giriş yapın');
    }
    
    $adminUser = session('admin_user');
    \Log::info('Admin dashboard access granted', ['user' => $adminUser]);
    
    try {
        // Mikroservis veritabanlarından istatistikler
        $stats = [
            'total_users' => \DB::connection('users_db')->table('users')->count(),
            'total_customers' => \DB::connection('users_db')->table('users')->where('role', 'customer')->count(),
            'total_vendors' => \DB::connection('products_db')->table('vendors')->count(),
            'active_vendors' => \DB::connection('products_db')->table('vendors')->where('status', 'active')->count(),
            'total_products' => \DB::connection('products_db')->table('products')->count(),
            'active_products' => \DB::connection('products_db')->table('products')->where('status', 'active')->count(),
            'featured_products' => \DB::connection('products_db')->table('products')->where('is_featured', true)->count(),
            'total_categories' => \DB::connection('products_db')->table('categories')->count(),
            'active_categories' => \DB::connection('products_db')->table('categories')->where('is_active', true)->count(),
            'total_orders' => \DB::connection('orders_db')->table('orders')->whereMonth('created_at', now()->month)->count(),
            'total_revenue' => \DB::connection('orders_db')->table('orders')->whereMonth('created_at', now()->month)->sum('total_amount'),
        ];
        
        // Son siparişleri getir
        $recentOrders = \DB::connection('orders_db')->table('orders')
            ->join('users_db.users', 'orders.user_id', '=', 'users.id')
            ->select('orders.*', 'users.name as user_name')
            ->orderBy('orders.created_at', 'desc')
            ->limit(10)
            ->get();
    } catch (\Exception $e) {
        \Log::error('Error fetching stats: ' . $e->getMessage());
        $stats = [
            'total_users' => 0,
            'total_customers' => 0,
            'total_vendors' => 0,
            'active_vendors' => 0,
            'total_products' => 0,
            'active_products' => 0,
            'featured_products' => 0,
            'total_categories' => 0,
            'active_categories' => 0,
            'total_orders' => 0,
            'total_revenue' => 0,
        ];
        $recentOrders = collect([]);
    }
    
    return view('admin.dashboard', compact('adminUser', 'stats', 'recentOrders'));
})->name('admin.dashboard');

// Admin Management Routes (Protected)
Route::prefix('admin')->group(function () {
    // User Management
    // User Management Routes
    Route::get('/users', function (Illuminate\Http\Request $request) {
        if (!session()->has('admin_user')) {
            return redirect()->route('login');
        }
        
        try {
            $query = \DB::connection('users_db')->table('users');
            
            // Search functionality
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%");
                });
            }
            
    // Filter by role
    if ($request->has('role') && $request->role) {
        $query->where('role', $request->role);
    }
            
            // Filter by status
            if ($request->has('status') && $request->status !== '') {
                $query->where('is_active', $request->status == '1');
            }
            
            // Filter by date
            if ($request->has('date_filter') && $request->date_filter) {
                switch ($request->date_filter) {
                    case 'today':
                        $query->whereDate('created_at', today());
                        break;
                    case 'week':
                        $query->where('created_at', '>=', now()->subWeek());
                        break;
                    case 'month':
                        $query->where('created_at', '>=', now()->subMonth());
                        break;
                }
            }
            
            $users = $query->orderBy('created_at', 'desc')->paginate(20);
            
            return view('admin.users.index', compact('users'));
        } catch (\Exception $e) {
            \Log::error('Error fetching users: ' . $e->getMessage());
            $users = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 20);
            return view('admin.users.index', compact('users'));
        }
    })->name('admin.users');
    
    // View single user
    Route::get('/users/{id}', function ($id) {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        try {
            $user = \DB::connection('users_db')->table('users')->where('id', $id)->first();
            
            if (!$user) {
                return response()->json(['error' => 'Kullanıcı bulunamadı'], 404);
            }
            
            return response()->json(['success' => true, 'user' => $user]);
        } catch (\Exception $e) {
            \Log::error('Error fetching user: ' . $e->getMessage());
            return response()->json(['error' => 'Hata oluştu'], 500);
        }
    })->name('admin.users.show');
    
    // Update user
    Route::put('/users/{id}', function (Illuminate\Http\Request $request, $id) {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        try {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'nullable|string|max:20',
                'is_active' => 'boolean',
            ]);
            
            \DB::connection('users_db')->table('users')
                ->where('id', $id)
                ->update([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'] ?? null,
                    'is_active' => $request->has('is_active'),
                    'updated_at' => now(),
                ]);
            
            return response()->json(['success' => true, 'message' => 'Kullanıcı başarıyla güncellendi']);
        } catch (\Exception $e) {
            \Log::error('Error updating user: ' . $e->getMessage());
            return response()->json(['error' => 'Güncelleme hatası: ' . $e->getMessage()], 500);
        }
    })->name('admin.users.update');
    
    // Toggle user status
    Route::post('/users/{id}/toggle', function ($id) {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        try {
            $user = \DB::connection('users_db')->table('users')->where('id', $id)->first();
            
            if (!$user) {
                return response()->json(['error' => 'Kullanıcı bulunamadı'], 404);
            }
            
            \DB::connection('users_db')->table('users')
                ->where('id', $id)
                ->update([
                    'is_active' => !$user->is_active,
                    'updated_at' => now(),
                ]);
            
            return response()->json([
                'success' => true, 
                'message' => 'Kullanıcı durumu güncellendi',
                'is_active' => !$user->is_active
            ]);
        } catch (\Exception $e) {
            \Log::error('Error toggling user status: ' . $e->getMessage());
            return response()->json(['error' => 'Hata oluştu'], 500);
        }
    })->name('admin.users.toggle');
    
    // Delete user
    Route::delete('/users/{id}', function ($id) {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        try {
            $user = \DB::connection('users_db')->table('users')->where('id', $id)->first();
            
            if (!$user) {
                return response()->json(['error' => 'Kullanıcı bulunamadı'], 404);
            }
            
        // Prevent deleting admin users
        if ($user->role === 'admin') {
            return response()->json(['error' => 'Admin kullanıcıları silinemez'], 403);
        }
            
            \DB::connection('users_db')->table('users')->where('id', $id)->delete();
            
            return response()->json(['success' => true, 'message' => 'Kullanıcı başarıyla silindi']);
        } catch (\Exception $e) {
            \Log::error('Error deleting user: ' . $e->getMessage());
            return response()->json(['error' => 'Silme hatası: ' . $e->getMessage()], 500);
        }
    })->name('admin.users.delete');
    
    // Vendor Management Routes
    Route::get('/vendors', function (Illuminate\Http\Request $request) {
        if (!session()->has('admin_user')) {
            return redirect()->route('login');
        }
        
        try {
            $query = \DB::connection('products_db')->table('vendors');
            
            // Search functionality
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('business_name', 'LIKE', "%{$search}%")
                      ->orWhere('business_email', 'LIKE', "%{$search}%");
                });
            }
            
            // Filter by status
            if ($request->has('status') && $request->status !== '') {
                $status = $request->status == '1' ? 'active' : 'inactive';
                $query->where('status', $status);
            }
            
            $vendors = $query->orderBy('created_at', 'desc')->paginate(20);
            
            return view('admin.vendors.index', compact('vendors'));
        } catch (\Exception $e) {
            \Log::error('Error fetching vendors: ' . $e->getMessage());
            $vendors = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 20);
            return view('admin.vendors.index', compact('vendors'));
        }
    })->name('admin.vendors');
    
    // View single vendor
    Route::get('/vendors/{id}', function ($id) {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        try {
            $vendor = \DB::connection('products_db')->table('vendors')->where('id', $id)->first();
            
            if (!$vendor) {
                return response()->json(['error' => 'Satıcı bulunamadı'], 404);
            }
            
            return response()->json(['success' => true, 'vendor' => $vendor]);
        } catch (\Exception $e) {
            \Log::error('Error fetching vendor: ' . $e->getMessage());
            return response()->json(['error' => 'Hata oluştu'], 500);
        }
    })->name('admin.vendors.show');
    
    // Update vendor
    Route::put('/vendors/{id}', function (Illuminate\Http\Request $request, $id) {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        try {
            $data = $request->validate([
                'business_name' => 'required|string|max:255',
                'business_email' => 'required|email|max:255',
                'business_phone' => 'nullable|string|max:20',
                'status' => 'required|in:active,inactive',
            ]);
            
            \DB::connection('products_db')->table('vendors')
                ->where('id', $id)
                ->update([
                    'business_name' => $data['business_name'],
                    'business_email' => $data['business_email'],
                    'business_phone' => $data['business_phone'] ?? null,
                    'status' => $data['status'],
                    'updated_at' => now(),
                ]);
            
            return response()->json(['success' => true, 'message' => 'Satıcı başarıyla güncellendi']);
        } catch (\Exception $e) {
            \Log::error('Error updating vendor: ' . $e->getMessage());
            return response()->json(['error' => 'Güncelleme hatası: ' . $e->getMessage()], 500);
        }
    })->name('admin.vendors.update');
    
    // Toggle vendor status
    Route::post('/vendors/{id}/toggle', function ($id) {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        try {
            $vendor = \DB::connection('products_db')->table('vendors')->where('id', $id)->first();
            
            if (!$vendor) {
                return response()->json(['error' => 'Satıcı bulunamadı'], 404);
            }
            
            $newStatus = $vendor->status === 'active' ? 'inactive' : 'active';
            
            \DB::connection('products_db')->table('vendors')
                ->where('id', $id)
                ->update([
                    'status' => $newStatus,
                    'updated_at' => now(),
                ]);
            
            return response()->json([
                'success' => true, 
                'message' => 'Satıcı durumu güncellendi',
                'status' => $newStatus
            ]);
        } catch (\Exception $e) {
            \Log::error('Error toggling vendor status: ' . $e->getMessage());
            return response()->json(['error' => 'Hata oluştu'], 500);
        }
    })->name('admin.vendors.toggle');
    
    // Delete vendor
    Route::delete('/vendors/{id}', function ($id) {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        try {
            $vendor = \DB::connection('products_db')->table('vendors')->where('id', $id)->first();
            
            if (!$vendor) {
                return response()->json(['error' => 'Satıcı bulunamadı'], 404);
            }
            
            // Check if vendor has products
            $productCount = \DB::connection('products_db')->table('products')->where('vendor_id', $id)->count();
            
            if ($productCount > 0) {
                return response()->json(['error' => 'Bu satıcının ürünleri var. Önce ürünleri silmelisiniz.'], 403);
            }
            
            \DB::connection('products_db')->table('vendors')->where('id', $id)->delete();
            
            return response()->json(['success' => true, 'message' => 'Satıcı başarıyla silindi']);
        } catch (\Exception $e) {
            \Log::error('Error deleting vendor: ' . $e->getMessage());
            return response()->json(['error' => 'Silme hatası: ' . $e->getMessage()], 500);
        }
    })->name('admin.vendors.delete');
    
    // Product & Catalog Management
    Route::prefix('products')->name('admin.products.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\ProductController::class, 'index'])->name('index');
        Route::get('/pending-approval', [\App\Http\Controllers\Admin\ProductController::class, 'pendingApproval'])->name('pending-approval');
        Route::get('/create', [\App\Http\Controllers\Admin\ProductController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\Admin\ProductController::class, 'store'])->name('store');
        Route::get('/category/{categoryId}/attributes', [\App\Http\Controllers\Admin\ProductController::class, 'getCategoryAttributes'])->name('category-attributes');
        Route::post('/{id}/approve', [\App\Http\Controllers\Admin\ProductController::class, 'approve'])->name('approve');
        Route::post('/{id}/reject', [\App\Http\Controllers\Admin\ProductController::class, 'reject'])->name('reject');
        Route::post('/bulk-approve', [\App\Http\Controllers\Admin\ProductController::class, 'bulkApprove'])->name('bulk-approve');
        Route::post('/approve-all', [\App\Http\Controllers\Admin\ProductController::class, 'approveAll'])->name('approve-all');
        Route::post('/delete-all', [\App\Http\Controllers\Admin\ProductController::class, 'deleteAll'])->name('delete-all'); // GEÇİCİ: Test amaçlı
        Route::get('/{id}', [\App\Http\Controllers\Admin\ProductController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [\App\Http\Controllers\Admin\ProductController::class, 'edit'])->name('edit');
        Route::put('/{id}', [\App\Http\Controllers\Admin\ProductController::class, 'update'])->name('update');
        Route::delete('/{id}', [\App\Http\Controllers\Admin\ProductController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/toggle', [\App\Http\Controllers\Admin\ProductController::class, 'toggleStatus'])->name('toggle');
        Route::post('/bulk-action', [\App\Http\Controllers\Admin\ProductController::class, 'bulkAction'])->name('bulk-action');
    });
    
    // Kategori Yönetimi
    Route::get('/categories', function (Illuminate\Http\Request $request) {
        if (!session()->has('admin_user')) {
            return redirect()->route('login');
        }
        
        try {
            $query = \DB::connection('products_db')->table('categories');
            
            // Search functionality
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('slug', 'LIKE', "%{$search}%");
                });
            }
            
            $categories = $query->orderBy('sort_order')->orderBy('name')->paginate(50);
            
            // Sadece ROOT kategorileri yükle (lazy loading için)
            $categoriesTree = \Cache::remember('admin_category_tree_root', 3600, function () {
                return \App\Models\Category::whereNull('parent_id')
                    ->withCount('children')
                    ->orderBy('sort_order')
                    ->orderBy('name')
                    ->get();
            });
            
            $parentCategories = $categoriesTree;
            
            $stats = [
                'total' => \DB::connection('products_db')->table('categories')->count(),
                'active' => \DB::connection('products_db')->table('categories')->where('is_active', true)->count(),
                'inactive' => \DB::connection('products_db')->table('categories')->where('is_active', false)->count(),
                'main' => \DB::connection('products_db')->table('categories')->whereNull('parent_id')->count(),
            ];
            
            return view('admin.categories', compact('categories', 'categoriesTree', 'parentCategories', 'stats'));
        } catch (\Exception $e) {
            \Log::error('Error fetching categories: ' . $e->getMessage());
            $categories = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 50);
            $categoriesTree = collect([]);
            $parentCategories = collect([]);
            $stats = ['total' => 0, 'active' => 0, 'inactive' => 0, 'main' => 0];
            return view('admin.categories', compact('categories', 'categoriesTree', 'parentCategories', 'stats'));
        }
    })->name('admin.categories');
    
    // AJAX - Alt kategorileri getir (lazy loading) - ÖNEMLİ: Bu route /categories/{id} route'undan ÖNCE olmalı!
    Route::get('/categories/{id}/children', function ($id) {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        try {
            \Log::info('Fetching children for category: ' . $id);
            
            // Kategoriler products_db'de
            $children = \DB::connection('products_db')
                ->table('categories')
                ->where('parent_id', $id)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get();
            
            \Log::info('Found ' . $children->count() . ' children');
            
            // Her child için children sayısını ekle
            foreach ($children as $child) {
                $child->children_count = \DB::connection('products_db')
                    ->table('categories')
                    ->where('parent_id', $child->id)
                    ->count();
            }
            
            return response()->json([
                'success' => true,
                'children' => $children
            ]);
        } catch (\Exception $e) {
            \Log::error('Error fetching child categories: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'error' => 'Error fetching children: ' . $e->getMessage()
            ], 500);
        }
    })->where('id', '[0-9]+')->name('admin.categories.children');
    
    // Kategorinin leaf node olup olmadığını kontrol et
    Route::get('/categories/{id}/is-leaf', function ($id) {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        $children = \DB::connection('products_db')
            ->table('categories')
            ->where('parent_id', $id)
            ->select('id', 'name')
            ->get();
        
        return response()->json([
            'is_leaf' => $children->isEmpty(),
            'children' => $children
        ]);
    })->where('id', '[0-9]+')->name('admin.categories.is-leaf');
    
    Route::get('/categories/tree', [\App\Http\Controllers\Admin\AdminController::class, 'categoriesTree'])->name('admin.categories.tree');
    Route::get('/categories/{id}/children', [\App\Http\Controllers\Admin\AdminController::class, 'getCategoryChildren'])->name('admin.categories.children');
    // Category import routes - disabled as per user request
    // Route::get('/categories/import', [\App\Http\Controllers\Admin\AdminController::class, 'importCategoriesPage'])->name('admin.categories.import');
    // Route::post('/categories/import', [\App\Http\Controllers\Admin\AdminController::class, 'importCategories'])->name('admin.categories.import.process');
    Route::get('/categories/{id}', [\App\Http\Controllers\Admin\AdminController::class, 'showCategory'])->where('id', '[0-9]+')->name('admin.categories.show');
    
    // Kategori ekleme/düzenleme/silme sadece admin için
    Route::middleware(['admin'])->group(function () {
        Route::post('/categories', [\App\Http\Controllers\Admin\AdminController::class, 'storeCategory'])->name('admin.categories.store');
        Route::put('/categories/{id}', [\App\Http\Controllers\Admin\AdminController::class, 'updateCategory'])->name('admin.categories.update');
        Route::delete('/categories/{id}', [\App\Http\Controllers\Admin\AdminController::class, 'destroyCategory'])->name('admin.categories.destroy');
        Route::put('/categories/{id}/toggle', [\App\Http\Controllers\Admin\AdminController::class, 'toggleCategory'])->name('admin.categories.toggle');
    });
    
    // Kategori Özellikleri Yönetimi
    Route::prefix('category-attributes')->name('admin.category-attributes.')->group(function () {
        // Herkes kategorilere ait özellikleri okuyabilir (satıcı ürün eklerken kategoriye göre özellik seçmesi için gerekli)
        Route::get('/', [\App\Http\Controllers\Admin\CategoryAttributeController::class, 'index'])->name('index');
        Route::get('/category/{id}', [\App\Http\Controllers\Admin\CategoryAttributeController::class, 'getAttributesByCategory'])->name('by-category');
        Route::get('/attribute/{id}', [\App\Http\Controllers\Admin\CategoryAttributeController::class, 'getAttribute'])->name('get-attribute');
        Route::get('/{id}', [\App\Http\Controllers\Admin\CategoryAttributeController::class, 'show'])->name('show');
        
        // Sadece admin kategori özellikleri ekleme/düzenleme/silme yapabilir
        Route::middleware(['admin'])->group(function () {
            Route::post('/auto-generate/{id}', [\App\Http\Controllers\Admin\CategoryAttributeController::class, 'autoGenerateAttributes'])->name('auto-generate');
            Route::get('/create', [\App\Http\Controllers\Admin\CategoryAttributeController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\CategoryAttributeController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [\App\Http\Controllers\Admin\CategoryAttributeController::class, 'edit'])->name('edit');
            Route::put('/{id}', [\App\Http\Controllers\Admin\CategoryAttributeController::class, 'update'])->name('update');
            Route::delete('/{id}', [\App\Http\Controllers\Admin\CategoryAttributeController::class, 'destroy'])->name('destroy');
        });
    });
    
    // Advanced XML Import Routes (Disabled - XML import is now vendor-specific)
    // Route::prefix('advanced-xml-import')->name('admin.advanced-xml-import.')->group(function () {
    //     Route::get('/', [AdvancedXmlImportController::class, 'index'])->name('index');
    //     Route::post('/', [AdvancedXmlImportController::class, 'store'])->name('store');
    //     Route::get('/{import}/edit', [AdvancedXmlImportController::class, 'edit'])->name('edit');
    //     Route::put('/{import}', [AdvancedXmlImportController::class, 'update'])->name('update');
    //     Route::delete('/{import}', [AdvancedXmlImportController::class, 'destroy'])->name('destroy');
    //     Route::post('/{import}/download-xml', [AdvancedXmlImportController::class, 'downloadXml'])->name('download-xml');
    //     Route::post('/{import}/field-mappings', [AdvancedXmlImportController::class, 'updateFieldMappings'])->name('field-mappings');
    //     Route::post('/{import}/start', [AdvancedXmlImportController::class, 'startImport'])->name('start');
    //     Route::post('/{import}/test', [AdvancedXmlImportController::class, 'testImport'])->name('test');
    //     Route::get('/{import}/cron', [AdvancedXmlImportController::class, 'cron'])->name('cron');
    //     Route::get('/{import}/status', [AdvancedXmlImportController::class, 'status'])->name('status');
    //     Route::get('/{import}/field-mapping', [AdvancedXmlImportController::class, 'fieldMapping'])->name('field-mapping');
    //     Route::get('/{import}/import', [AdvancedXmlImportController::class, 'import'])->name('import');
    //     Route::get('/{import}/logs', [AdvancedXmlImportController::class, 'logs'])->name('logs');
    // });
    
    // Order Management
    Route::get('/orders', function (Illuminate\Http\Request $request) {
        if (!session()->has('admin_user')) {
            return redirect()->route('login');
        }
        
        try {
            $query = \DB::connection('orders_db')->table('orders')
                ->join('users_db.users', 'orders.user_id', '=', 'users.id')
                ->select('orders.*', 'users.name as user_name', 'users.email as user_email');
            
            // Search functionality
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('orders.order_number', 'LIKE', "%{$search}%")
                      ->orWhere('users.name', 'LIKE', "%{$search}%")
                      ->orWhere('users.email', 'LIKE', "%{$search}%");
                });
            }
            
            // Filter by status
            if ($request->has('status') && $request->status) {
                $query->where('orders.status', $request->status);
            }
            
            $orders = $query->orderBy('orders.created_at', 'desc')->paginate(20);
            
            return view('admin.orders.index', compact('orders'));
        } catch (\Exception $e) {
            \Log::error('Error fetching orders: ' . $e->getMessage());
            $orders = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 20);
            return view('admin.orders.index', compact('orders'));
        }
    })->name('admin.orders');
    
    // Content Management
    Route::get('/banners', function () {
        if (!session()->has('admin_user')) {
            return redirect()->route('login');
        }
        return view('admin.banners.index');
    })->name('admin.banners.index');
    
    Route::get('/seo', function () {
        if (!session()->has('admin_user')) {
            return redirect()->route('login');
        }
        return view('admin.seo.index');
    })->name('admin.seo.index');
    
    // Reports & Analytics
    Route::get('/analytics', function () {
        if (!session()->has('admin_user')) {
            return redirect()->route('login');
        }
        return view('admin.analytics');
    })->name('admin.analytics');
    
    // System Management
    Route::get('/backup', function () {
        if (!session()->has('admin_user')) {
            return redirect()->route('login');
        }
        return view('admin.backup.index');
    })->name('admin.backup.index');
    
    Route::get('/performance', function () {
        if (!session()->has('admin_user')) {
            return redirect()->route('login');
        }
        return view('admin.performance.index');
    })->name('admin.performance.index');
    
    Route::get('/api-keys', function () {
        if (!session()->has('admin_user')) {
            return redirect()->route('login');
        }
        return view('admin.api-keys.index');
    })->name('admin.api-keys.index');
    
    // Settings
    Route::get('/settings', [AdminController::class, 'settings'])->name('admin.settings');
    Route::post('/settings', [AdminController::class, 'updateSettings'])->name('admin.updateSettings');
    Route::post('/settings/test', [AdminController::class, 'testUpdate'])->name('admin.testUpdate');
    
    // Theme Settings
    Route::get('/theme', function () {
        if (!session()->has('admin_user')) {
            return redirect()->route('login');
        }
        
        // Mevcut tema ayarlarını yükle
        $themeSettings = \App\Models\Setting::getGroup('theme');
        
        return view('admin.theme', [
            'primary_color' => $themeSettings['theme_primary_color'] ?? '#fd7e14',
            'secondary_color' => $themeSettings['theme_secondary_color'] ?? '#6c757d',
            'accent_color' => $themeSettings['theme_accent_color'] ?? '#0dcaf0',
            'success_color' => $themeSettings['theme_success_color'] ?? '#198754',
            'warning_color' => $themeSettings['theme_warning_color'] ?? '#ffc107',
            'danger_color' => $themeSettings['theme_danger_color'] ?? '#dc3545',
            'primary_font' => $themeSettings['theme_primary_font'] ?? 'roboto',
            'heading_font' => $themeSettings['theme_heading_font'] ?? 'opensans',
            'font_size' => $themeSettings['theme_font_size'] ?? 'medium',
            'line_height' => $themeSettings['theme_line_height'] ?? '1.6',
            'header_style' => $themeSettings['theme_header_style'] ?? 'fixed',
            'header_bg' => $themeSettings['theme_header_bg'] ?? '#ffffff',
            'header_transparent' => $themeSettings['theme_header_transparent'] ?? false,
            'footer_bg' => $themeSettings['theme_footer_bg'] ?? '#212529',
            'footer_text' => $themeSettings['theme_footer_text'] ?? '#ffffff',
            'copyright_text' => $themeSettings['theme_copyright_text'] ?? '© 2024 Boztech E-Ticaret',
            'dark_mode' => $themeSettings['theme_dark_mode'] ?? false,
            'compact_mode' => $themeSettings['theme_compact_mode'] ?? false,
            'animations' => $themeSettings['theme_animations'] ?? true,
            'rounded_corners' => $themeSettings['theme_rounded_corners'] ?? true,
        ]);
    })->name('admin.theme');
    
    Route::post('/theme/update', function (\Illuminate\Http\Request $request) {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        // Tema ayarlarını kaydet
        $themeSettings = [
            'primary_color' => $request->primary_color ?? '#fd7e14',
            'secondary_color' => $request->secondary_color ?? '#6c757d',
            'accent_color' => $request->accent_color ?? '#0dcaf0',
            'success_color' => $request->success_color ?? '#198754',
            'warning_color' => $request->warning_color ?? '#ffc107',
            'danger_color' => $request->danger_color ?? '#dc3545',
            'primary_font' => $request->primary_font ?? 'roboto',
            'heading_font' => $request->heading_font ?? 'opensans',
            'font_size' => $request->font_size ?? 'medium',
            'line_height' => $request->line_height ?? '1.6',
            'header_style' => $request->header_style ?? 'fixed',
            'header_bg' => $request->header_bg ?? '#ffffff',
            'header_transparent' => $request->header_transparent ?? false,
            'footer_bg' => $request->footer_bg ?? '#212529',
            'footer_text' => $request->footer_text ?? '#ffffff',
            'copyright_text' => $request->copyright_text ?? '© 2024 Boztech E-Ticaret',
            'dark_mode' => $request->dark_mode ?? false,
            'compact_mode' => $request->compact_mode ?? false,
            'animations' => $request->animations ?? true,
            'rounded_corners' => $request->rounded_corners ?? true,
        ];
        
        foreach ($themeSettings as $key => $value) {
            \App\Models\Setting::set(
                'theme_' . $key,
                $value,
                is_bool($value) ? 'boolean' : 'string',
                'theme',
                'Tema ayarı: ' . $key
            );
        }
        
        // Cache temizle
        \App\Models\Setting::clearCache();
        \Illuminate\Support\Facades\Artisan::call('view:clear');
        \Illuminate\Support\Facades\Artisan::call('cache:clear');
        
        return response()->json([
            'success' => true,
            'message' => 'Tema ayarları başarıyla kaydedildi ve uygulandı!',
            'data' => $themeSettings
        ]);
    })->name('admin.theme.update');
    
    // Rol Yönetimi
    Route::prefix('roles')->name('admin.roles.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\RoleController::class, 'index'])->name('index');
        Route::get('/permissions', [\App\Http\Controllers\Admin\RoleController::class, 'permissions'])->name('permissions');
        Route::post('/update/{userId}', [\App\Http\Controllers\Admin\RoleController::class, 'updateRole'])->name('update');
        Route::post('/create-admin', [\App\Http\Controllers\Admin\RoleController::class, 'createAdmin'])->name('create-admin');
        Route::get('/activity', [\App\Http\Controllers\Admin\RoleController::class, 'activityLog'])->name('activity');
    });
    
    // Üst Menü Yönetimi (Moved to admin middleware group below)
    
    // Ödüller & Sadakat Sistemi
    // Çekilişler Yönetimi
    Route::prefix('lottery')->name('admin.lottery.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\LotteryController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Admin\LotteryController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\Admin\LotteryController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [\App\Http\Controllers\Admin\LotteryController::class, 'edit'])->name('edit');
        Route::put('/{id}', [\App\Http\Controllers\Admin\LotteryController::class, 'update'])->name('update');
        Route::delete('/{id}', [\App\Http\Controllers\Admin\LotteryController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/toggle', [\App\Http\Controllers\Admin\LotteryController::class, 'toggle'])->name('toggle');
        Route::get('/{id}/entries', [\App\Http\Controllers\Admin\LotteryController::class, 'entries'])->name('entries');
        Route::post('/{id}/draw', [\App\Http\Controllers\Admin\LotteryController::class, 'draw'])->name('draw');
    });
    
    // Puan Sistemi Yönetimi
    Route::prefix('points')->name('admin.points.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\PointsController::class, 'index'])->name('index');
        Route::get('/settings', [\App\Http\Controllers\Admin\PointsController::class, 'settings'])->name('settings');
        Route::post('/settings', [\App\Http\Controllers\Admin\PointsController::class, 'updateSettings'])->name('update-settings');
        Route::get('/transactions', [\App\Http\Controllers\Admin\PointsController::class, 'transactions'])->name('transactions');
        Route::post('/award', [\App\Http\Controllers\Admin\PointsController::class, 'awardPoints'])->name('award');
        Route::post('/deduct', [\App\Http\Controllers\Admin\PointsController::class, 'deductPoints'])->name('deduct');
        Route::get('/statistics', [\App\Http\Controllers\Admin\PointsController::class, 'statistics'])->name('statistics');
    });
    
    // Ödül Kuponları Yönetimi
    Route::prefix('reward-coupons')->name('admin.reward-coupons.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\RewardCouponController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Admin\RewardCouponController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\Admin\RewardCouponController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [\App\Http\Controllers\Admin\RewardCouponController::class, 'edit'])->name('edit');
        Route::put('/{id}', [\App\Http\Controllers\Admin\RewardCouponController::class, 'update'])->name('update');
        Route::delete('/{id}', [\App\Http\Controllers\Admin\RewardCouponController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/toggle', [\App\Http\Controllers\Admin\RewardCouponController::class, 'toggle'])->name('toggle');
        Route::get('/{id}/usage', [\App\Http\Controllers\Admin\RewardCouponController::class, 'usage'])->name('usage');
    });
    
    // Elite Üyelik Yönetimi
    Route::prefix('elite')->name('admin.elite.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\EliteController::class, 'index'])->name('index');
        Route::get('/members', [\App\Http\Controllers\Admin\EliteController::class, 'members'])->name('members');
        Route::get('/settings', [\App\Http\Controllers\Admin\EliteController::class, 'settings'])->name('settings');
        Route::post('/settings', [\App\Http\Controllers\Admin\EliteController::class, 'updateSettings'])->name('update-settings');
        Route::post('/grant/{userId}', [\App\Http\Controllers\Admin\EliteController::class, 'grantMembership'])->name('grant');
        Route::post('/revoke/{userId}', [\App\Http\Controllers\Admin\EliteController::class, 'revokeMembership'])->name('revoke');
    });
});

// Customer Dashboard (Protected)
Route::middleware(['customer'])->group(function () {
    // New customer home route
    Route::get('/musteri', function () {
        return view('customer.dashboard');
    })->name('customer.dashboard');
    
    // Customer orders and profile under /musteri
    Route::get('/musteri/siparisler', function () {
        return view('customer.orders');
    })->name('customer.orders');
    
    Route::get('/musteri/siparisler/{id}', [\App\Http\Controllers\Customer\CustomerController::class, 'showOrder'])->name('customer.orders.show');
    
    Route::get('/musteri/profil', function () {
        return view('customer.profile');
    })->name('customer.profile');
    
    Route::get('/musteri/adresler', function () {
        return view('customer.addresses');
    })->name('customer.addresses');
    
    Route::get('/musteri/favoriler', function () {
        return view('customer.favorites');
    })->name('customer.favorites');
    
    Route::get('/musteri/degerlendirmeler', function () {
        return view('customer.reviews');
    })->name('customer.reviews');
    
    Route::get('/musteri/bildirimler', function () {
        return view('customer.notifications');
    })->name('customer.notifications');

    // Ödeme & Finans
    Route::get('/musteri/kredi-kartlarim', [\App\Http\Controllers\Customer\CustomerController::class, 'creditCards'])->name('customer.credit-cards');
    Route::post('/musteri/kredi-kartlarim', [\App\Http\Controllers\Customer\CustomerController::class, 'storeCreditCard'])->name('customer.credit-cards.store');
    Route::delete('/musteri/kredi-kartlarim/{id}', [\App\Http\Controllers\Customer\CustomerController::class, 'deleteCreditCard'])->name('customer.credit-cards.delete');
    Route::get('/musteri/kredi-bakiyem', [\App\Http\Controllers\Customer\CustomerController::class, 'credits'])->name('customer.credits');
    Route::get('/musteri/kuponlarim', [\App\Http\Controllers\Customer\CustomerController::class, 'coupons'])->name('customer.coupons');
    Route::get('/musteri/odeme-gecmisi', [\App\Http\Controllers\Customer\CustomerController::class, 'paymentHistory'])->name('customer.payment-history');
    
    // Sipariş Yönetimi
    Route::get('/musteri/tekrar-siparis', [\App\Http\Controllers\Customer\CustomerController::class, 'reorder'])->name('customer.reorder');
    Route::post('/musteri/tekrar-siparis/{orderId}', [\App\Http\Controllers\Customer\CustomerController::class, 'processReorder'])->name('customer.reorder.process');
    Route::get('/musteri/siparis-gecmisi', [\App\Http\Controllers\Customer\CustomerController::class, 'orderHistory'])->name('customer.order-history');
    Route::get('/musteri/iade-iptal', [\App\Http\Controllers\Customer\CustomerController::class, 'returns'])->name('customer.returns');
    
    // Güvenlik & Hesap
    Route::get('/musteri/sifre-degistir', [\App\Http\Controllers\Customer\CustomerController::class, 'passwordForm'])->name('customer.password');
    Route::put('/musteri/sifre-degistir', [\App\Http\Controllers\Customer\CustomerController::class, 'updatePassword'])->name('customer.password.update');
    Route::get('/musteri/oturumlarim', [\App\Http\Controllers\Customer\CustomerController::class, 'sessions'])->name('customer.sessions');
    Route::delete('/musteri/oturumlarim/{id}', [\App\Http\Controllers\Customer\CustomerController::class, 'terminateSession'])->name('customer.sessions.terminate');
    Route::get('/musteri/hesap-aktivitesi', [\App\Http\Controllers\Customer\CustomerController::class, 'accountActivity'])->name('customer.activity');
    
    // Sosyal & Takip
    Route::get('/musteri/takip-ettiklerim', [\App\Http\Controllers\Customer\CustomerController::class, 'follows'])->name('customer.follows');
    Route::post('/musteri/takip-ettiklerim/{vendorId}', [\App\Http\Controllers\Customer\CustomerController::class, 'toggleFollow'])->name('customer.follows.toggle');
    Route::get('/musteri/elite-uyelik', [\App\Http\Controllers\Customer\CustomerController::class, 'elite'])->name('customer.elite');
    Route::get('/musteri/puan-gecmisi', [\App\Http\Controllers\Customer\CustomerController::class, 'pointsHistory'])->name('customer.points-history');
    
    // Destek & Bilgi
    Route::get('/musteri/yardim-merkezi', [\App\Http\Controllers\Customer\CustomerController::class, 'help'])->name('customer.help');
    Route::get('/musteri/duyurular', [\App\Http\Controllers\Customer\CustomerController::class, 'announcements'])->name('customer.announcements');
    Route::post('/musteri/duyurular/{id}/okundu', [\App\Http\Controllers\Customer\CustomerController::class, 'markAnnouncementAsRead'])->name('customer.announcements.read');
    Route::get('/musteri/satici-mesajlarim', function () { return view('customer.placeholders.vendor-messages'); })->name('customer.vendor.messages');
    
    // İstatistik & Analitik
    Route::get('/musteri/istatistiklerim', [\App\Http\Controllers\Customer\CustomerController::class, 'statistics'])->name('customer.statistics');
    Route::get('/musteri/cekilisler', [\App\Http\Controllers\Customer\CustomerController::class, 'lottery'])->name('customer.lottery');
    
    // Keep old /dashboard for backward compatibility
    Route::get('/dashboard', function () {
        return redirect()->route('customer.dashboard');
    });
    
Route::get('/profile', function () {
        return view('customer.profile');
    })->name('customer.profile.legacy');
    
Route::get('/orders', function () {
        return view('customer.orders');
    })->name('customer.orders.legacy');
});

// Gereksiz cart route'ları kaldırıldı - sadece /sepet kullanıyoruz

// Order Routes
Route::prefix('orders')->name('orders.')->group(function () {
    Route::get('/', [OrderController::class, 'index'])->name('index');
    Route::get('/{id}', [OrderController::class, 'show'])->name('show');
    Route::post('/', [OrderController::class, 'store'])->name('store');
    Route::put('/{id}/status', [OrderController::class, 'updateStatus'])->name('updateStatus');
    Route::delete('/{id}/cancel', [OrderController::class, 'cancel'])->name('cancel');
    Route::get('/track/{orderNumber}', [OrderController::class, 'track'])->name('track');
    Route::get('/analytics', [OrderController::class, 'analytics'])->name('analytics');
    Route::get('/export', [OrderController::class, 'export'])->name('export');
});

// Payment Routes
Route::prefix('payments')->name('payments.')->group(function () {
    Route::post('/process', [PaymentController::class, 'process'])->name('process');
    Route::get('/verify', [PaymentController::class, 'verify'])->name('verify');
    Route::post('/refund', [PaymentController::class, 'refund'])->name('refund');
    Route::get('/methods', [PaymentController::class, 'getPaymentMethods'])->name('methods');
});

// Analytics Routes
Route::prefix('analytics')->name('analytics.')->group(function () {
    Route::get('/', [AnalyticsController::class, 'dashboard'])->name('dashboard');
    Route::get('/sales', [AnalyticsController::class, 'sales'])->name('sales');
    Route::get('/users', [AnalyticsController::class, 'users'])->name('users');
    Route::get('/products', [AnalyticsController::class, 'products'])->name('products');
    Route::get('/revenue', [AnalyticsController::class, 'revenue'])->name('revenue');
    Route::get('/reports', [AnalyticsController::class, 'reports'])->name('reports');
    Route::post('/generate-report', [AnalyticsController::class, 'generateReport'])->name('generateReport');
});

// Notification Routes
Route::prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::get('/unread-count', [NotificationController::class, 'getUnreadCount'])->name('unreadCount');
    Route::put('/{id}/read', [NotificationController::class, 'markAsRead'])->name('markAsRead');
    Route::put('/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('markAllAsRead');
    Route::delete('/{id}', [NotificationController::class, 'delete'])->name('delete');
    Route::post('/send', [NotificationController::class, 'send'])->name('send');
    Route::post('/send-bulk', [NotificationController::class, 'sendBulk'])->name('sendBulk');
    Route::get('/templates', [NotificationController::class, 'getTemplates'])->name('templates');
    Route::post('/send-template', [NotificationController::class, 'sendTemplate'])->name('sendTemplate');
    Route::get('/preferences', [NotificationController::class, 'getPreferences'])->name('preferences');
    Route::put('/preferences', [NotificationController::class, 'updatePreferences'])->name('updatePreferences');
    Route::get('/statistics', [NotificationController::class, 'getStatistics'])->name('statistics');
});

// Review Routes
Route::prefix('reviews')->name('reviews.')->group(function () {
    Route::get('/', [ReviewController::class, 'index'])->name('index');
    Route::post('/', [ReviewController::class, 'store'])->name('store');
    Route::put('/{id}', [ReviewController::class, 'update'])->name('update');
    Route::delete('/{id}', [ReviewController::class, 'delete'])->name('delete');
    Route::post('/{id}/helpful', [ReviewController::class, 'markHelpful'])->name('markHelpful');
    Route::post('/{id}/report', [ReviewController::class, 'report'])->name('report');
    Route::get('/user', [ReviewController::class, 'getUserReviews'])->name('user');
    Route::get('/analytics', [ReviewController::class, 'getAnalytics'])->name('analytics');
});

// Coupon Routes
Route::prefix('coupons')->name('coupons.')->group(function () {
    Route::get('/', [CouponController::class, 'index'])->name('index');
    Route::post('/apply', [CouponController::class, 'apply'])->name('apply');
    Route::post('/', [CouponController::class, 'store'])->name('store');
    Route::put('/{id}', [CouponController::class, 'update'])->name('update');
    Route::delete('/{id}', [CouponController::class, 'delete'])->name('delete');
    Route::get('/{id}/statistics', [CouponController::class, 'getUsageStatistics'])->name('statistics');
    Route::get('/user/history', [CouponController::class, 'getUserHistory'])->name('userHistory');
    Route::get('/available', [CouponController::class, 'getAvailableCoupons'])->name('available');
});

// Shipping Routes
Route::prefix('shipping')->name('shipping.')->group(function () {
    Route::get('/', [ShippingController::class, 'index'])->name('index');
    Route::post('/calculate', [ShippingController::class, 'calculate'])->name('calculate');
    Route::post('/create-label', [ShippingController::class, 'createLabel'])->name('createLabel');
    Route::get('/track/{trackingNumber}', [ShippingController::class, 'trackShipment'])->name('track');
    Route::put('/update-tracking', [ShippingController::class, 'updateTracking'])->name('updateTracking');
    Route::post('/request-pickup', [ShippingController::class, 'requestPickup'])->name('requestPickup');
    Route::get('/rates', [ShippingController::class, 'getShippingRates'])->name('rates');
    Route::get('/analytics', [ShippingController::class, 'getAnalytics'])->name('analytics');
});

// Language Routes
Route::prefix('language')->name('language.')->group(function () {
    // Route::get('/languages', [LanguageController::class, 'getLanguages'])->name('languages');
    // Route::get('/current', [LanguageController::class, 'getCurrentLanguage'])->name('current');
    // Route::post('/switch', [LanguageController::class, 'switchLanguage'])->name('switch');
    // Route::get('/translations', [LanguageController::class, 'getTranslations'])->name('translations');
    // Route::put('/translation', [LanguageController::class, 'updateTranslation'])->name('updateTranslation');
    // Route::put('/translations/bulk', [LanguageController::class, 'bulkUpdateTranslations'])->name('bulkUpdate');
    // Route::get('/missing', [LanguageController::class, 'getMissingTranslations'])->name('missing');
    // Route::post('/auto-translate', [LanguageController::class, 'autoTranslate'])->name('autoTranslate');
    // Route::get('/statistics', [LanguageController::class, 'getLanguageStatistics'])->name('statistics');
    // Route::post('/import', [LanguageController::class, 'importTranslations'])->name('import');
    // Route::get('/detect', [LanguageController::class, 'detectLanguage'])->name('detect');
});

// API Documentation Routes - Disabled (GraphQL will replace this)
// Route::prefix('api')->name('api.')->group(function () {
//     Route::get('/docs', [ApiDocumentationController::class, 'index'])->name('docs');
//     Route::get('/endpoints', [ApiDocumentationController::class, 'getEndpoints'])->name('endpoints');
//     Route::get('/status', [ApiDocumentationController::class, 'getStatus'])->name('status');
//     Route::get('/changelog', [ApiDocumentationController::class, 'getChangelog'])->name('changelog');
//     Route::get('/error-codes', [ApiDocumentationController::class, 'getErrorCodes'])->name('errorCodes');
//     Route::get('/testing-tools', [ApiDocumentationController::class, 'getTestingTools'])->name('testingTools');
// });

// Admin Routes (Protected) - DISABLED (conflict with main admin route)
// Route::prefix('admin')->name('admin.')->middleware(['admin'])->group(function () {
//     Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
//     Route::get('/users', [AdminController::class, 'users'])->name('users');
//     Route::get('/vendors', [AdminController::class, 'vendors'])->name('vendors');
//     Route::get('/products', [AdminController::class, 'products'])->name('products');
//     Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
//     Route::get('/analytics', [AdminController::class, 'analytics'])->name('analytics');
//     Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
//     Route::put('/settings', [AdminController::class, 'updateSettings'])->name('updateSettings');
//     Route::post('/settings', [AdminController::class, 'updateSettings'])->name('updateSettingsPost');
//     Route::post('/settings/test', [AdminController::class, 'testUpdate'])->name('testUpdate');
//     Route::post('/clear-cache', [AdminController::class, 'clearCache'])->name('clearCache');
//     Route::get('/logs', [AdminController::class, 'logs'])->name('logs');
//     Route::get('/homepage', [AdminController::class, 'homepage'])->name('homepage');
//     Route::put('/homepage', [AdminController::class, 'updateHomepage'])->name('homepage.update');
//     
//     // XML Import
//     Route::prefix('xml-import')->name('xml-import.')->group(function () {
//         Route::get('/', [App\Http\Controllers\Admin\XMLImportController::class, 'index'])->name('index');
//         Route::post('/analyze', [App\Http\Controllers\Admin\XMLImportController::class, 'analyze'])->name('analyze');
//         Route::post('/upload', [App\Http\Controllers\Admin\XMLImportController::class, 'upload'])->name('upload');
//         Route::get('/history', [App\Http\Controllers\Admin\XMLImportController::class, 'history'])->name('history');
//         Route::get('/{id}', [App\Http\Controllers\Admin\XMLImportController::class, 'show'])->name('show');
//     });
//     
//     // Banner Management
//     Route::prefix('banners')->name('banners.')->group(function () {
//         Route::get('/', [App\Http\Controllers\Admin\BannerController::class, 'index'])->name('index');
//         Route::get('/create', [App\Http\Controllers\Admin\BannerController::class, 'create'])->name('create');
//         Route::post('/', [App\Http\Controllers\Admin\BannerController::class, 'store'])->name('store');
//         Route::get('/{id}/edit', [App\Http\Controllers\Admin\BannerController::class, 'edit'])->name('edit');
//         Route::put('/{id}', [App\Http\Controllers\Admin\BannerController::class, 'update'])->name('update');
//         Route::delete('/{id}', [App\Http\Controllers\Admin\BannerController::class, 'destroy'])->name('destroy');
//         Route::post('/{id}/toggle', [App\Http\Controllers\Admin\BannerController::class, 'toggle'])->name('toggle');
//     });
//     
//     // SEO Management
//     Route::prefix('seo')->name('seo.')->group(function () {
//         Route::get('/', [App\Http\Controllers\Admin\SeoController::class, 'index'])->name('index');
//         Route::post('/settings', [App\Http\Controllers\Admin\SeoController::class, 'updateSettings'])->name('updateSettings');
//         Route::get('/pages', [App\Http\Controllers\Admin\SeoController::class, 'pages'])->name('pages');
//         Route::put('/pages/{id}', [App\Http\Controllers\Admin\SeoController::class, 'updatePage'])->name('updatePage');
//         Route::get('/sitemap.xml', [App\Http\Controllers\Admin\SeoController::class, 'sitemap'])->name('sitemap');
//         Route::get('/robots.txt', [App\Http\Controllers\Admin\SeoController::class, 'robots'])->name('robots');
//     });
//     
//     // Backup Management
//     Route::prefix('backup')->name('backup.')->group(function () {
//         Route::get('/', [App\Http\Controllers\Admin\BackupController::class, 'index'])->name('index');
//         Route::post('/create', [App\Http\Controllers\Admin\BackupController::class, 'create'])->name('create');
//         Route::get('/download/{filename}', [App\Http\Controllers\Admin\BackupController::class, 'download'])->name('download');
//         Route::post('/restore', [App\Http\Controllers\Admin\BackupController::class, 'restore'])->name('restore');
//         Route::delete('/{filename}', [App\Http\Controllers\Admin\BackupController::class, 'delete'])->name('delete');
//     });
//     
//     // Performance Management
//     Route::prefix('performance')->name('performance.')->group(function () {
//         Route::get('/', [App\Http\Controllers\Admin\PerformanceController::class, 'index'])->name('index');
//         Route::post('/clear-cache', [App\Http\Controllers\Admin\PerformanceController::class, 'clearCache'])->name('clearCache');
//         Route::post('/optimize-database', [App\Http\Controllers\Admin\PerformanceController::class, 'optimizeDatabase'])->name('optimizeDatabase');
//         Route::post('/generate-sitemap', [App\Http\Controllers\Admin\PerformanceController::class, 'generateSitemap'])->name('generateSitemap');
//     });
//     
//     // API Keys Management
//     Route::prefix('api-keys')->name('api-keys.')->group(function () {
//         Route::get('/', [App\Http\Controllers\Admin\ApiKeyController::class, 'index'])->name('index');
//         Route::get('/create', [App\Http\Controllers\Admin\ApiKeyController::class, 'create'])->name('create');
//         Route::post('/', [App\Http\Controllers\Admin\ApiKeyController::class, 'store'])->name('store');
//         Route::get('/{id}/edit', [App\Http\Controllers\Admin\ApiKeyController::class, 'edit'])->name('edit');
//         Route::put('/{id}', [App\Http\Controllers\Admin\ApiKeyController::class, 'update'])->name('update');
//         Route::delete('/{id}', [App\Http\Controllers\Admin\ApiKeyController::class, 'destroy'])->name('destroy');
//         Route::post('/{id}/toggle', [App\Http\Controllers\Admin\ApiKeyController::class, 'toggle'])->name('toggle');
//         Route::post('/{id}/regenerate', [App\Http\Controllers\Admin\ApiKeyController::class, 'regenerate'])->name('regenerate');
//         Route::get('/{id}/usage', [App\Http\Controllers\Admin\ApiKeyController::class, 'usage'])->name('usage');
//     });
//     
//     // Site Yönetimi
//     Route::get('/site-management', function () {
//         return view('admin.site-management');
//     })->name('site-management');
//     
//     // Footer Yönetimi
//     Route::get('/footer-management', function () {
//         return view('admin.footer-management');
//     })->name('footer-management');
//     
//     // İçerik Yönetimi
//     Route::get('/content-management', function () {
//         return view('admin.content-management');
//     })->name('content-management');
//     
//     // Tema Yönetimi
//     Route::get('/theme-management', function () {
//         return view('admin.theme-management');
//     })->name('theme-management');
//     
//     // Banner Yönetimi
//     Route::get('/banner-management', function () {
//         return view('admin.banner-management');
//     })->name('banner-management');
//     
//     // E-posta Şablonları
//     Route::get('/email-templates', function () {
//         return view('admin.email-templates');
//     })->name('email-templates');
//     
//     // Çoklu Dil
//     Route::get('/multi-language', function () {
//         return view('admin.multi-language');
//     })->name('multi-language');
//     
//     // Üst Menü Yönetimi
//     Route::get('/top-menu-management', [AdminController::class, 'topMenuManagement'])->name('top-menu-management');
//     Route::prefix('top-menu')->name('top-menu.')->group(function () {
//         Route::get('/{id}', [AdminController::class, 'getTopMenuItem'])->name('get');
//         Route::post('/', [AdminController::class, 'storeTopMenuItem'])->name('store');
//         Route::put('/{id}', [AdminController::class, 'updateTopMenuItem'])->name('update');
//         Route::put('/{id}/toggle', [AdminController::class, 'toggleTopMenuItem'])->name('toggle');
//         Route::delete('/{id}', [AdminController::class, 'deleteTopMenuItem'])->name('destroy');
//     });
//
//     // Footer API Routes
//     Route::prefix('footer')->name('footer.')->group(function () {
//         Route::get('/items', [AdminController::class, 'getFooterItems'])->name('items');
//         Route::get('/items/{id}', [AdminController::class, 'getFooterItem'])->name('item');
//         Route::post('/items', [AdminController::class, 'createFooterItem'])->name('create');
//         Route::put('/items/{id}', [AdminController::class, 'updateFooterItem'])->name('update');
//         Route::delete('/items/{id}', [AdminController::class, 'deleteFooterItem'])->name('delete');
//         Route::put('/items/{id}/toggle', [AdminController::class, 'toggleFooterItem'])->name('toggle');
//         Route::post('/regenerate', [AdminController::class, 'regenerateFooter'])->name('regenerate');
//     });
// }); // Commented out - belongs to disabled admin route group above

// Vendor Routes (Protected)
Route::prefix('satici')->name('vendor.')->middleware(['vendor'])->group(function () {
    Route::get('/', [VendorController::class, 'dashboard'])->name('dashboard');
    Route::get('/products', [VendorController::class, 'products'])->name('products');
    Route::get('/products/pending', [VendorController::class, 'pendingProducts'])->name('products.pending');
    Route::get('/products/rejected', [VendorController::class, 'rejectedProducts'])->name('products.rejected');
    Route::post('/products/{id}/resubmit', [VendorController::class, 'resubmitProduct'])->name('products.resubmit');
    Route::get('/products/create', [VendorController::class, 'createProduct'])->name('products.create');
    Route::post('/products', [VendorController::class, 'storeProduct'])->name('products.store');
        Route::get('/products/{id}/edit', [VendorController::class, 'editProduct'])->name('products.edit');
        Route::put('/products/{id}', [VendorController::class, 'updateProduct'])->name('products.update');
        Route::delete('/products/{id}', [VendorController::class, 'destroyProduct'])->name('products.destroy');
        Route::post('/products/bulk-delete', [VendorController::class, 'bulkDeleteProducts'])->name('products.bulk-delete');
        Route::delete('/products-delete-all', [VendorController::class, 'deleteAllProducts'])->name('products.delete-all');
        Route::get('/category-attributes', [VendorController::class, 'getCategoryAttributes'])->name('category-attributes');
        Route::get('/products/{id}/attributes', [VendorController::class, 'getProductAttributes'])->name('products.attributes');
    Route::delete('/products/{id}/images', [VendorController::class, 'deleteProductImage'])->name('products.delete-image');
    Route::post('/products/{id}/remove-image', [VendorController::class, 'removeProductImage'])->name('products.remove-image');
    Route::get('/orders', [VendorController::class, 'orders'])->name('orders');
    Route::get('/analytics', [VendorController::class, 'analytics'])->name('analytics');
    Route::get('/inventory', [VendorController::class, 'inventory'])->name('inventory');
    Route::put('/inventory', [VendorController::class, 'updateInventory'])->name('inventory.update');
    
    // Satış & Analiz
    Route::get('/sales-reports', [VendorController::class, 'salesReports'])->name('sales-reports');
    Route::get('/performance-analysis', [VendorController::class, 'performanceAnalysis'])->name('performance-analysis');
    Route::get('/excel-reports', [VendorController::class, 'excelReports'])->name('excel-reports');
    Route::get('/excel-reports/export', [VendorController::class, 'exportExcelReports'])->name('excel-reports.export');
    
    // Müşteri Hizmetleri
    Route::get('/messages', [VendorController::class, 'messages'])->name('messages');
    Route::get('/reviews', [VendorController::class, 'reviews'])->name('reviews');
    Route::get('/notifications', [VendorController::class, 'notifications'])->name('notifications');
    
    // Lojistik & Finans
    Route::get('/shipments', [VendorController::class, 'shipments'])->name('shipments');
    Route::get('/finance', [VendorController::class, 'finance'])->name('finance');
    Route::get('/revenue-reports', [VendorController::class, 'revenueReports'])->name('revenue-reports');
    Route::get('/payment-history', [VendorController::class, 'paymentHistory'])->name('payment-history');
    
    // Kampanyalar
    Route::get('/campaigns', [VendorController::class, 'campaigns'])->name('campaigns');
    Route::get('/discount-codes', [VendorController::class, 'discountCodes'])->name('discount-codes');
    Route::get('/promotions', [VendorController::class, 'promotions'])->name('promotions');
    
    // Sistem
    Route::get('/settings', [VendorController::class, 'settings'])->name('settings');
    Route::put('/settings', [VendorController::class, 'updateSettings'])->name('settings.update');
    
    // Finance Management
    Route::prefix('finance')->name('finance.')->group(function () {
        // Route::get('/', [\App\Http\Controllers\Vendor\FinanceController::class, 'index'])->name('index');
        // Route::get('/transactions', [\App\Http\Controllers\Vendor\FinanceController::class, 'transactions'])->name('transactions');
        // Route::get('/payouts', [\App\Http\Controllers\Vendor\FinanceController::class, 'payouts'])->name('payouts');
        // Route::post('/payouts', [\App\Http\Controllers\Vendor\FinanceController::class, 'requestPayout'])->name('request-payout');
    });
    
    // Return and Cancellation Management
    // Route::prefix('returns')->name('returns.')->group(function () {
    //     Route::get('/', [\App\Http\Controllers\Vendor\ReturnController::class, 'returns'])->name('index');
    //     Route::get('/{id}', [\App\Http\Controllers\Vendor\ReturnController::class, 'showReturn'])->name('show');
    //     Route::post('/{id}/approve', [\App\Http\Controllers\Vendor\ReturnController::class, 'approveReturn'])->name('approve');
    //     Route::post('/{id}/reject', [\App\Http\Controllers\Vendor\ReturnController::class, 'rejectReturn'])->name('reject');
    // });
    
    // Route::prefix('cancellations')->name('cancellations.')->group(function () {
    //     Route::get('/', [\App\Http\Controllers\Vendor\ReturnController::class, 'cancellations'])->name('index');
    //     Route::get('/{id}', [\App\Http\Controllers\Vendor\ReturnController::class, 'showCancellation'])->name('show');
    //     Route::post('/{id}/approve', [\App\Http\Controllers\Vendor\ReturnController::class, 'approveCancellation'])->name('approve');
    // });
    
    // Message System
    // Route::prefix('messages')->name('messages.')->group(function () {
    //     Route::get('/', [\App\Http\Controllers\Vendor\MessageController::class, 'index'])->name('index');
    //     Route::get('/compose', [\App\Http\Controllers\Vendor\MessageController::class, 'compose'])->name('compose');
    //     Route::post('/send', [\App\Http\Controllers\Vendor\MessageController::class, 'send'])->name('send');
    //     Route::get('/{id}', [\App\Http\Controllers\Vendor\MessageController::class, 'show'])->name('show');
    //     Route::post('/{id}/reply', [\App\Http\Controllers\Vendor\MessageController::class, 'reply'])->name('reply');
    //     Route::post('/{id}/mark-read', [\App\Http\Controllers\Vendor\MessageController::class, 'markAsRead'])->name('mark-read');
    //     Route::get('/mark-all-read', [\App\Http\Controllers\Vendor\MessageController::class, 'markAllAsRead'])->name('mark-all-read');
    // });
    
    // Notification System
    // Route::prefix('notifications')->name('notifications.')->group(function () {
    //     Route::get('/', [\App\Http\Controllers\Vendor\NotificationController::class, 'index'])->name('index');
    //     Route::post('/{id}/mark-read', [\App\Http\Controllers\Vendor\NotificationController::class, 'markAsRead'])->name('mark-read');
    //     Route::post('/{id}/mark-unread', [\App\Http\Controllers\Vendor\NotificationController::class, 'markAsUnread'])->name('mark-unread');
    //     Route::get('/mark-all-read', [\App\Http\Controllers\Vendor\NotificationController::class, 'markAllAsRead'])->name('mark-all-read');
    //     Route::delete('/{id}', [\App\Http\Controllers\Vendor\NotificationController::class, 'delete'])->name('delete');
    //     Route::delete('/', [\App\Http\Controllers\Vendor\NotificationController::class, 'deleteAll'])->name('delete-all');
    //     Route::get('/api/unread-count', [\App\Http\Controllers\Vendor\NotificationController::class, 'getUnreadCount'])->name('unread-count');
    //     Route::get('/api/latest', [\App\Http\Controllers\Vendor\NotificationController::class, 'getLatest'])->name('latest');
    // });
    
    // Reports and Export
    // Route::prefix('reports')->name('reports.')->group(function () {
    //     Route::get('/', [\App\Http\Controllers\Vendor\ReportController::class, 'index'])->name('index');
    //     Route::get('/sales', [\App\Http\Controllers\Vendor\ReportController::class, 'sales'])->name('sales');
    //     Route::get('/products', [\App\Http\Controllers\Vendor\ReportController::class, 'products'])->name('products');
    //     Route::get('/finance', [\App\Http\Controllers\Vendor\ReportController::class, 'finance'])->name('finance');
    //     Route::get('/export/sales', [\App\Http\Controllers\Vendor\ReportController::class, 'exportSales'])->name('export-sales');
    //     Route::get('/export/products', [\App\Http\Controllers\Vendor\ReportController::class, 'exportProducts'])->name('export-products');
    //     Route::get('/export/finance', [\App\Http\Controllers\Vendor\ReportController::class, 'exportFinance'])->name('export-finance');
    // });
    
    // Shipment Management
    // Route::prefix('shipments')->name('shipments.')->group(function () {
    //     Route::get('/', [\App\Http\Controllers\Vendor\ShipmentController::class, 'index'])->name('index');
    //     Route::get('/create', [\App\Http\Controllers\Vendor\ShipmentController::class, 'create'])->name('create');
    //     Route::post('/', [\App\Http\Controllers\Vendor\ShipmentController::class, 'store'])->name('store');
    //     Route::get('/{id}', [\App\Http\Controllers\Vendor\ShipmentController::class, 'show'])->name('show');
    //     Route::post('/{id}/update-status', [\App\Http\Controllers\Vendor\ShipmentController::class, 'updateStatus'])->name('update-status');
    // });
    
    // Promotion Management
    // Route::prefix('promotions')->name('promotions.')->group(function () {
    //     Route::get('/', [\App\Http\Controllers\Vendor\PromotionController::class, 'index'])->name('index');
    //     Route::get('/create', [\App\Http\Controllers\Vendor\PromotionController::class, 'create'])->name('create');
    //     Route::post('/', [\App\Http\Controllers\Vendor\PromotionController::class, 'store'])->name('store');
    //     Route::get('/{id}/edit', [\App\Http\Controllers\Vendor\PromotionController::class, 'edit'])->name('edit');
    //     Route::put('/{id}', [\App\Http\Controllers\Vendor\PromotionController::class, 'update'])->name('update');
    //     Route::post('/{id}/toggle', [\App\Http\Controllers\Vendor\PromotionController::class, 'toggle'])->name('toggle');
    //     Route::delete('/{id}', [\App\Http\Controllers\Vendor\PromotionController::class, 'destroy'])->name('destroy');
    //     Route::get('/{id}/usages', [\App\Http\Controllers\Vendor\PromotionController::class, 'usages'])->name('usages');
    // });
    
    // Review Management
    // Route::prefix('reviews')->name('reviews.')->group(function () {
    //     Route::get('/', [\App\Http\Controllers\Vendor\ReviewController::class, 'index'])->name('index');
    //     Route::get('/{id}', [\App\Http\Controllers\Vendor\ReviewController::class, 'show'])->name('show');
    //     Route::post('/{id}/approve', [\App\Http\Controllers\Vendor\ReviewController::class, 'approve'])->name('approve');
    //     Route::post('/{id}/reject', [\App\Http\Controllers\Vendor\ReviewController::class, 'reject'])->name('reject');
    //     Route::post('/{id}/respond', [\App\Http\Controllers\Vendor\ReviewController::class, 'respond'])->name('respond');
    //     Route::delete('/{id}/respond', [\App\Http\Controllers\Vendor\ReviewController::class, 'deleteResponse'])->name('delete-response');
    // });
    
    // Stock Alert Management
    // Route::prefix('stock-alerts')->name('stock-alerts.')->group(function () {
    //     Route::get('/', [\App\Http\Controllers\Vendor\StockAlertController::class, 'index'])->name('index');
    //     Route::get('/check', [\App\Http\Controllers\Vendor\StockAlertController::class, 'checkStock'])->name('check');
    //     Route::post('/{id}/resolve', [\App\Http\Controllers\Vendor\StockAlertController::class, 'resolve'])->name('resolve');
    //     Route::post('/{id}/ignore', [\App\Http\Controllers\Vendor\StockAlertController::class, 'ignore'])->name('ignore');
    // });
    
    // Localization Settings
    Route::get('/settings/localization', function () {
        return view('vendor.settings.localization');
    })->name('settings.localization');
    
    // XML Import System (Vendor Only)
    Route::prefix('xml-import')->name('xml-import.')->group(function () {
        Route::get('/', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'index'])->name('index');
        Route::post('/', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'store'])->name('store');
        Route::get('/{import}/edit', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'edit'])->name('edit');
        Route::put('/{import}', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'update'])->name('update');
        Route::delete('/{import}', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'destroy'])->name('destroy');
        
        Route::post('/{import}/download-xml', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'downloadXml'])->name('download-xml');
        Route::post('/{import}/upload-file', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'uploadXmlFile'])->name('upload-file');
        Route::get('/{import}/field-mapping', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'fieldMapping'])->name('field-mapping');
        Route::post('/{import}/field-mappings', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'updateFieldMappings'])->name('field-mappings');
        Route::get('/{import}/import', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'import'])->name('import');
        Route::post('/{import}/start', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'startImport'])->name('start');
        Route::post('/{import}/test', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'testImport'])->name('test');
        Route::get('/{import}/status', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'getImportStatus'])->name('status');
        Route::get('/{import}/cron', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'getCronJobLink'])->name('cron');
        Route::get('/{import}/logs', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'getImportLogs'])->name('logs');
        
        // WIZARD SYSTEM
        Route::prefix('wizard')->name('wizard.')->group(function () {
            Route::get('/start', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'startWizard'])->name('start');
            Route::post('/upload', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'uploadXmlWizard'])->name('upload');
            
            // Step 2: Define Fields
            Route::get('/{session}/define-fields', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'defineFieldsWizard'])->name('define-fields');
            Route::post('/{session}/save-field-definitions', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'saveFieldDefinitionsWizard'])->name('save-field-definitions');
            
            // Step 3: Category Mapping
            Route::get('/{session}/category-mapping', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'categoryMappingWizard'])->name('category-mapping');
            Route::post('/{session}/auto-match-categories', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'autoMatchCategoriesWizard'])->name('auto-match-categories');
            Route::post('/{session}/save-category-mapping', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'saveCategoryMappingWizard'])->name('save-category-mapping');
            Route::delete('/{session}/delete-category-mapping', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'deleteCategoryMapping'])->name('delete-category-mapping');
            Route::post('/{session}/clear-all-category-mappings', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'clearAllCategoryMappings'])->name('clear-all-category-mappings');
            Route::post('/{session}/category-mapping-complete', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'categoryMappingComplete'])->name('category-mapping-complete');
            
            // Step 3: Field Mapping (DEPRECATED - Now using define-fields in Step 2)
            // Route::get('/{session}/field-mapping', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'fieldMappingWizard'])->name('field-mapping');
            // Route::post('/{session}/save-field-mappings', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'saveFieldMappingsWizard'])->name('save-field-mappings');
            
            // Step 4: Import Settings
            Route::get('/{session}/import-settings', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'importSettingsWizard'])->name('import-settings');
            Route::post('/{session}/start-import', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'startImportWizard'])->name('start-import');
            
            // Step 5: Import Progress
            Route::get('/{session}/import-progress', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'importProgressWizard'])->name('import-progress');
            Route::get('/{session}/get-import-progress', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'getImportProgressWizard'])->name('get-import-progress');
            
            // Step 6: Import Results
            Route::get('/{session}/import-results', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'importResultsWizard'])->name('import-results');
            Route::post('/save-auto-update', [App\Http\Controllers\Vendor\VendorXmlImportController::class, 'saveAutoUpdate'])->name('save-auto-update');
        });
    });
    
    // Category Mapping Profile Management
    Route::prefix('category-mapping-profiles')->name('category-mapping-profiles.')->group(function () {
        Route::post('/', [App\Http\Controllers\Vendor\CategoryMappingProfileController::class, 'store'])->name('store');
        Route::get('/{id}/load', [App\Http\Controllers\Vendor\CategoryMappingProfileController::class, 'load'])->name('load');
        Route::put('/{id}', [App\Http\Controllers\Vendor\CategoryMappingProfileController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\Vendor\CategoryMappingProfileController::class, 'destroy'])->name('destroy');
    });
    
    // API Key Management
    Route::get('/api-key', function () {
        return view('vendor.api-key');
    })->name('api-key');
    
    // Sipariş Yönetimi
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [App\Http\Controllers\Vendor\OrderController::class, 'index'])->name('index');
        Route::get('/{id}', [App\Http\Controllers\Vendor\OrderController::class, 'show'])->name('show');
        Route::put('/items/{orderItemId}/status', [App\Http\Controllers\Vendor\OrderController::class, 'updateStatus'])->name('update-status');
        Route::post('/{id}/mark-processing', [App\Http\Controllers\Vendor\OrderController::class, 'markAsProcessing'])->name('mark-processing');
    });
    
    // İade Yönetimi
    Route::prefix('returns')->name('returns.')->group(function () {
        Route::get('/', [App\Http\Controllers\Vendor\ReturnController::class, 'index'])->name('index');
        Route::get('/{id}', [App\Http\Controllers\Vendor\ReturnController::class, 'show'])->name('show');
    });
    
    // İptal Yönetimi
    Route::prefix('cancellations')->name('cancellations.')->group(function () {
        Route::get('/', [App\Http\Controllers\Vendor\ReturnController::class, 'cancellations'])->name('index');
    });
});

// Admin Routes - Sipariş ve İade Yönetimi
Route::prefix('admin')->middleware(['admin'])->name('admin.')->group(function () {
    // Siparişler
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\OrderController::class, 'index'])->name('index');
        Route::get('/{id}', [App\Http\Controllers\Admin\OrderController::class, 'show'])->name('show');
        Route::post('/{id}/update-status', [App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('update-status');
        Route::post('/{id}/cancel', [App\Http\Controllers\Admin\OrderController::class, 'cancel'])->name('cancel');
    });
    
    // İadeler
    Route::prefix('returns')->name('returns.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\ReturnController::class, 'index'])->name('index');
        Route::get('/{id}', [App\Http\Controllers\Admin\ReturnController::class, 'show'])->name('show');
        Route::post('/{id}/approve', [App\Http\Controllers\Admin\ReturnController::class, 'approve'])->name('approve');
        Route::post('/{id}/reject', [App\Http\Controllers\Admin\ReturnController::class, 'reject'])->name('reject');
        Route::post('/{id}/mark-received', [App\Http\Controllers\Admin\ReturnController::class, 'markAsReceived'])->name('mark-received');
        Route::post('/{id}/process-refund', [App\Http\Controllers\Admin\ReturnController::class, 'processRefund'])->name('process-refund');
    });
    
    // Satış Raporları
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\ReportController::class, 'index'])->name('index');
        Route::get('/vendor/{id}', [App\Http\Controllers\Admin\ReportController::class, 'vendorReport'])->name('vendor');
    });
    
    // Kargo Yönetimi
    Route::prefix('carriers')->name('carriers.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\CarrierController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\Admin\CarrierController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Admin\CarrierController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [App\Http\Controllers\Admin\CarrierController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\Admin\CarrierController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\Admin\CarrierController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/pricing', [App\Http\Controllers\Admin\CarrierController::class, 'storePricing'])->name('pricing.store');
        Route::put('/{id}/pricing/{pricingId}', [App\Http\Controllers\Admin\CarrierController::class, 'updatePricing'])->name('pricing.update');
        Route::delete('/{id}/pricing/{pricingId}', [App\Http\Controllers\Admin\CarrierController::class, 'destroyPricing'])->name('pricing.destroy');
        Route::post('/calculate-price', [App\Http\Controllers\Admin\CarrierController::class, 'calculatePrice'])->name('calculate-price');
    });
    
    // Üst Menü Yönetimi
    Route::get('/top-menu', function () {
        $menuItems = \App\Models\TopMenuItem::with('category')
            ->orderBy('sort_order')
            ->get();
            
        $categories = \App\Models\Category::with(['children.children.children'])
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
            
        return view('admin.top-menu-management', compact('menuItems', 'categories'));
    })->name('top-menu');
    
    Route::prefix('top-menu')->name('top-menu.')->group(function () {
        Route::get('/{id}', function($id) {
            $menuItem = \App\Models\TopMenuItem::with('category')->findOrFail($id);
            return response()->json($menuItem);
        })->name('get');
        
        Route::post('/', function(\Illuminate\Http\Request $request) {
            $validated = $request->validate([
                'category_id' => 'required|exists:categories,id',
                'title' => 'required|string|max:255',
                'icon' => 'nullable|string|max:100',
                'icon_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
                'badge_text' => 'nullable|string|max:50',
                'badge_color' => 'nullable|string|max:7',
                'sort_order' => 'nullable|integer|min:0',
                'is_active' => 'nullable|boolean',
            ]);

            $validated['is_active'] = $request->has('is_active');
            $validated['sort_order'] = $validated['sort_order'] ?? 0;

            if ($request->hasFile('icon_image')) {
                $image = $request->file('icon_image');
                $imageName = 'menu_icon_' . time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $imagePath = $image->storeAs('menu-icons', $imageName, 'public');
                $validated['icon_image'] = $imagePath;
            }

            $menuItem = \App\Models\TopMenuItem::create($validated);

            // Cache'i temizle
            \Cache::forget('top_menu_items');

            return response()->json([
                'success' => true,
                'message' => 'Menü öğesi başarıyla oluşturuldu!',
                'data' => $menuItem
            ]);
        })->name('store');
        
        Route::put('/{id}', function(\Illuminate\Http\Request $request, $id) {
            $menuItem = \App\Models\TopMenuItem::findOrFail($id);

            $validated = $request->validate([
                'category_id' => 'required|exists:categories,id',
                'title' => 'required|string|max:255',
                'icon' => 'nullable|string|max:100',
                'icon_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
                'badge_text' => 'nullable|string|max:50',
                'badge_color' => 'nullable|string|max:7',
                'sort_order' => 'nullable|integer|min:0',
                'is_active' => 'nullable|boolean',
            ]);

            $validated['is_active'] = $request->has('is_active');

            if ($request->hasFile('icon_image')) {
                if ($menuItem->icon_image && \Storage::disk('public')->exists($menuItem->icon_image)) {
                    \Storage::disk('public')->delete($menuItem->icon_image);
                }
                
                $image = $request->file('icon_image');
                $imageName = 'menu_icon_' . time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $imagePath = $image->storeAs('menu-icons', $imageName, 'public');
                $validated['icon_image'] = $imagePath;
            }

            $menuItem->update($validated);

            // Cache'i temizle
            \Cache::forget('top_menu_items');

            return response()->json([
                'success' => true,
                'message' => 'Menü öğesi başarıyla güncellendi!',
                'data' => $menuItem
            ]);
        })->name('update');
        
        Route::put('/{id}/toggle', function($id) {
            $menuItem = \App\Models\TopMenuItem::findOrFail($id);
            $menuItem->is_active = !$menuItem->is_active;
            $menuItem->save();

            // Cache'i temizle
            \Cache::forget('top_menu_items');

            return response()->json([
                'success' => true,
                'message' => 'Menü öğesi durumu değiştirildi!',
                'data' => $menuItem
            ]);
        })->name('toggle');
        
        Route::delete('/{id}', function($id) {
            $menuItem = \App\Models\TopMenuItem::findOrFail($id);
            
            if ($menuItem->icon_image && \Storage::disk('public')->exists($menuItem->icon_image)) {
                \Storage::disk('public')->delete($menuItem->icon_image);
            }
            
            $menuItem->delete();

            // Cache'i temizle
            \Cache::forget('top_menu_items');

            return response()->json([
                'success' => true,
                'message' => 'Menü öğesi başarıyla silindi!'
            ]);
        })->name('destroy');
    });
});

// Integration Routes
Route::prefix('integration')->name('integration.')->group(function () {
    // Vendor API Integration
    // Route::prefix('vendor-api')->name('vendorApi.')->group(function () {
    //     Route::post('/generate-key', [VendorApiController::class, 'generateApiKey'])->name('generateKey');
    //     Route::get('/keys', [VendorApiController::class, 'getApiKeys'])->name('keys');
    //     Route::put('/deactivate-key', [VendorApiController::class, 'deactivateApiKey'])->name('deactivateKey');
    //     Route::post('/sync-products', [VendorApiController::class, 'syncProducts'])->name('syncProducts');
    //     Route::get('/orders', [VendorApiController::class, 'getOrders'])->name('orders');
    //     Route::put('/orders/status', [VendorApiController::class, 'updateOrderStatus'])->name('updateOrderStatus');
    //     Route::put('/stock', [VendorApiController::class, 'updateStock'])->name('updateStock');
    //     Route::get('/webhooks', [VendorApiController::class, 'getWebhooks'])->name('webhooks');
    //     Route::post('/webhooks', [VendorApiController::class, 'createWebhook'])->name('createWebhook');
    //     Route::post('/webhooks/{id}/test', [VendorApiController::class, 'testWebhook'])->name('testWebhook');
    //     Route::get('/usage', [VendorApiController::class, 'getApiUsage'])->name('usage');
    // });

    // Shipping Integration
    // Route::prefix('shipping')->name('shipping.')->group(function () {
    //     Route::get('/providers', [ShippingIntegrationController::class, 'getProviders'])->name('providers');
    //     Route::post('/create-label', [ShippingIntegrationController::class, 'createLabel'])->name('createLabel');
    //     Route::post('/track', [ShippingIntegrationController::class, 'trackShipment'])->name('track');
    //     Route::post('/request-pickup', [ShippingIntegrationController::class, 'requestPickup'])->name('requestPickup');
    //     Route::get('/rates', [ShippingIntegrationController::class, 'getShippingRates'])->name('rates');
    // });

    // Payment Integration
    // Route::prefix('payment')->name('payment.')->group(function () {
    //     Route::get('/providers', [PaymentIntegrationController::class, 'getProviders'])->name('providers');
    //     Route::post('/process', [PaymentIntegrationController::class, 'processPayment'])->name('process');
    //     Route::post('/refund', [PaymentIntegrationController::class, 'processRefund'])->name('refund');
    //     Route::get('/status', [PaymentIntegrationController::class, 'getPaymentStatus'])->name('status');
    // });

    // Communication Integration
    // Route::prefix('communication')->name('communication.')->group(function () {
    //     Route::get('/providers', [CommunicationIntegrationController::class, 'getProviders'])->name('providers');
    //     Route::post('/sms', [CommunicationIntegrationController::class, 'sendSms'])->name('sendSms');
    //     Route::post('/email', [CommunicationIntegrationController::class, 'sendEmail'])->name('sendEmail');
    //     Route::post('/templates', [CommunicationIntegrationController::class, 'createTemplate'])->name('createTemplate');
    //     Route::get('/templates', [CommunicationIntegrationController::class, 'getTemplates'])->name('templates');
    //     Route::post('/bulk-sms', [CommunicationIntegrationController::class, 'sendBulkSms'])->name('sendBulkSms');
    //     Route::get('/statistics', [CommunicationIntegrationController::class, 'getStatistics'])->name('statistics');
    // });

    // Webhook System
    // Route::prefix('webhooks')->name('webhooks.')->group(function () {
    //     Route::post('/', [WebhookController::class, 'createWebhook'])->name('create');
    //     Route::get('/', [WebhookController::class, 'getWebhooks'])->name('index');
    //     Route::put('/{id}', [WebhookController::class, 'updateWebhook'])->name('update');
    //     Route::delete('/{id}', [WebhookController::class, 'deleteWebhook'])->name('delete');
    //     Route::post('/{id}/test', [WebhookController::class, 'testWebhook'])->name('test');
    //     Route::post('/trigger', [WebhookController::class, 'triggerEvent'])->name('trigger');
    //     Route::get('/logs', [WebhookController::class, 'getWebhookLogs'])->name('logs');
    //     Route::post('/logs/{id}/retry', [WebhookController::class, 'retryWebhook'])->name('retry');
    //     Route::get('/statistics', [WebhookController::class, 'getWebhookStatistics'])->name('statistics');
    //     Route::post('/incoming', [WebhookController::class, 'handleIncomingWebhook'])->name('incoming');
    // });

    // Integration Management
    // Route::prefix('management')->name('management.')->group(function () {
    //     Route::get('/', [IntegrationManagementController::class, 'dashboard'])->name('dashboard');
    //     Route::get('/status', [IntegrationManagementController::class, 'getIntegrationStatus'])->name('status');
    //     Route::post('/', [IntegrationManagementController::class, 'createIntegration'])->name('create');
    //     Route::put('/{id}', [IntegrationManagementController::class, 'updateIntegration'])->name('update');
    //     Route::delete('/{id}', [IntegrationManagementController::class, 'deleteIntegration'])->name('delete');
    //     Route::post('/{id}/test', [IntegrationManagementController::class, 'testIntegration'])->name('test');
    //     Route::get('/logs', [IntegrationManagementController::class, 'getIntegrationLogs'])->name('logs');
    //     Route::get('/performance', [IntegrationManagementController::class, 'getPerformanceMetrics'])->name('performance');
    //     Route::get('/errors', [IntegrationManagementController::class, 'getErrorLogs'])->name('errors');
    //     Route::get('/templates', [IntegrationManagementController::class, 'getConfigurationTemplates'])->name('templates');
    // });
});

// Admin Integration Routes
// Route::prefix('admin/integration')->name('admin.integration.')->group(function () {
//     Route::get('/shipping', [ShippingIntegrationController::class, 'adminIndex'])->name('shipping');
//     Route::post('/shipping/methods', [ShippingIntegrationController::class, 'createMethod'])->name('shipping.createMethod');
//     Route::put('/shipping/methods/{id}', [ShippingIntegrationController::class, 'updateMethod'])->name('shipping.updateMethod');
//     Route::delete('/shipping/methods/{id}', [ShippingIntegrationController::class, 'deleteMethod'])->name('shipping.deleteMethod');
//     Route::post('/shipping/zones', [ShippingIntegrationController::class, 'createZone'])->name('shipping.createZone');
//     Route::put('/shipping/zones/{id}', [ShippingIntegrationController::class, 'updateZone'])->name('shipping.updateZone');
//     Route::delete('/shipping/zones/{id}', [ShippingIntegrationController::class, 'deleteZone'])->name('shipping.deleteZone');
// });

// Admin Coupon Routes
Route::prefix('admin/coupons')->name('admin.coupons.')->group(function () {
    Route::get('/', [CouponController::class, 'adminIndex'])->name('index');
    Route::get('/create', [CouponController::class, 'adminCreate'])->name('create');
    Route::get('/{id}/edit', [CouponController::class, 'adminEdit'])->name('edit');
});

// Admin Review Routes
Route::prefix('admin/reviews')->name('admin.reviews.')->group(function () {
    Route::get('/moderate', [ReviewController::class, 'moderate'])->name('moderate');
    Route::post('/{id}/approve', [ReviewController::class, 'approve'])->name('approve');
    Route::post('/{id}/reject', [ReviewController::class, 'reject'])->name('reject');
});

// Main Admin Routes - DISABLED (using session-based auth instead)
// All admin routes are now handled by the session-based authentication system above
