<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\ShippingController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\ApiDocumentationController;

// Admin Controllers
use App\Http\Controllers\Admin\AdminController;

// Vendor Controllers
use App\Http\Controllers\Vendor\VendorController;
use App\Http\Controllers\Vendor\AutoImportController;
use App\Http\Controllers\Vendor\AdvancedXMLImportController;

// Integration Controllers
use App\Http\Controllers\Integration\VendorApiController;
use App\Http\Controllers\Integration\ShippingIntegrationController;
use App\Http\Controllers\Integration\PaymentIntegrationController;
use App\Http\Controllers\Integration\CommunicationIntegrationController;
use App\Http\Controllers\Integration\WebhookController;
use App\Http\Controllers\Integration\IntegrationManagementController;
use App\Http\Controllers\LocalizationController;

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

// Ana Route - Welcome Page
Route::get('/', function () {
    // Veritabanından veri çek
    $featuredProducts = \App\Models\Product::with(['vendor', 'category'])
        ->where('is_active', true)
        ->where('is_featured', true)
        ->orderBy('created_at', 'desc')
        ->limit(6)
        ->get();

    // Ana kategorileri ve alt kategorilerini yükle (mega menü için)
    $mainCategories = \App\Models\Category::with(['children.children'])
        ->whereNull('parent_id')
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->limit(8)
        ->get();

    $topVendors = \App\Models\Vendor::where('status', 'active')
        ->orderBy('created_at', 'desc')
        ->limit(6)
        ->get();

    // Rastgele 4 ürün çek - her yenilemede değişsin
    $randomProducts = \App\Models\Product::with(['vendor', 'category'])
        ->where('is_active', true)
        ->inRandomOrder()
        ->limit(4)
        ->get();

    // Çok satılanlar - sale_count'a göre sırala
    $bestSellers = \App\Models\Product::with(['vendor', 'category'])
        ->where('is_active', true)
        ->where('sale_count', '>', 0)
        ->orderBy('sale_count', 'desc')
        ->limit(4)
        ->get();

    // İndirimdeki ürünler - compare_price < price
    $discountedProducts = \App\Models\Product::with(['vendor', 'category'])
        ->where('is_active', true)
        ->where('compare_price', '>', 0)
        ->whereColumn('compare_price', '<', 'price')
        ->orderBy('created_at', 'desc')
        ->limit(4)
        ->get();

    // Üst menü öğelerini çek
    $topMenuItems = \App\Models\TopMenuItem::with(['category.children.children'])
        ->active()
        ->ordered()
        ->get();

    return view('welcome', compact('featuredProducts', 'mainCategories', 'topVendors', 'randomProducts', 'bestSellers', 'discountedProducts', 'topMenuItems'));
})->name('home');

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

// Category Tree Routes
Route::get('/kategori-agaci', [App\Http\Controllers\CategoryTreeController::class, 'index'])->name('categories.tree');
Route::get('/api/category-tree', [App\Http\Controllers\CategoryTreeController::class, 'getCategoryTree'])->name('api.category-tree');
Route::get('/api/category-path/{categoryId}', [App\Http\Controllers\CategoryTreeController::class, 'getCategoryPath'])->name('api.category-path');
Route::post('/cart/add', [App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [App\Http\Controllers\CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [App\Http\Controllers\CartController::class, 'clear'])->name('cart.clear');
Route::get('/cart/count', [App\Http\Controllers\CartController::class, 'getCount'])->name('cart.count');

// Localization Routes
Route::post('/language/switch', [LocalizationController::class, 'switchLanguage'])->name('language.switch');
Route::post('/currency/switch', [LocalizationController::class, 'switchCurrency'])->name('currency.switch');

// Product Routes - Ana katalog ve ürün detayları
Route::get('/catalog', function() {
    $controller = new \App\Http\Controllers\ProductController();
    return $controller->index(request());
})->name('products.index');

Route::get('/urun/{slug}', function($slug) {
    $product = \App\Models\Product::where('slug', $slug)
        ->with(['vendor', 'category'])
        ->first();
    
    if (!$product) {
        abort(404, 'Ürün bulunamadı');
    }
    
    // İlgili ürünler
    $relatedProducts = \App\Models\Product::where('category_id', $product->category_id)
        ->where('id', '!=', $product->id)
        ->where('is_active', true)
        ->limit(4)
        ->get();
    
    return view('products.show', compact('product', 'relatedProducts'));
})->name('products.show');

// Category Routes
Route::get('/categories', function() {
    $controller = new \App\Http\Controllers\CategoryController();
    return $controller->index();
})->name('categories.index');

// Category routes (support nested subcategory paths)
Route::get('/category/{path}', function($path) {
    $segments = explode('/', $path);
    $slug = end($segments);
    $controller = new \App\Http\Controllers\CategoryController();
    return $controller->show($slug, request());
})->where('path', '.*')->name('categories.show');

// Alternative routes for compatibility
Route::get('/products', function() {
    $controller = new \App\Http\Controllers\ProductController();
    return $controller->index(request());
})->name('products.index');

Route::get('/products/{slug}', function($slug) {
    return view('products.show');
})->name('products.show');

// Authentication Routes
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\VendorAuthController;
use App\Http\Controllers\Auth\AdminAuthController;

// Customer Authentication
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('customer.login');
Route::post('/login', [AuthController::class, 'login'])->name('customer.login.submit');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('customer.register');
Route::post('/register', [AuthController::class, 'register'])->name('customer.register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('customer.logout');

// Vendor Authentication
Route::get('/satici/login', [VendorAuthController::class, 'showLoginForm'])->name('vendor.login');
Route::post('/satici/login', [VendorAuthController::class, 'login'])->name('vendor.login.submit');
Route::get('/satici/register', [VendorAuthController::class, 'showRegisterForm'])->name('vendor.register');
Route::post('/satici/register', [VendorAuthController::class, 'register'])->name('vendor.register.submit');
Route::post('/satici/logout', [VendorAuthController::class, 'logout'])->name('vendor.logout');

// Admin Authentication
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::get('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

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
    })->name('customer.profile');
    
    Route::get('/orders', function () {
        return view('customer.orders');
    })->name('customer.orders');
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
    Route::get('/languages', [LanguageController::class, 'getLanguages'])->name('languages');
    Route::get('/current', [LanguageController::class, 'getCurrentLanguage'])->name('current');
    Route::post('/switch', [LanguageController::class, 'switchLanguage'])->name('switch');
    Route::get('/translations', [LanguageController::class, 'getTranslations'])->name('translations');
    Route::put('/translation', [LanguageController::class, 'updateTranslation'])->name('updateTranslation');
    Route::put('/translations/bulk', [LanguageController::class, 'bulkUpdateTranslations'])->name('bulkUpdate');
    Route::get('/missing', [LanguageController::class, 'getMissingTranslations'])->name('missing');
    Route::post('/auto-translate', [LanguageController::class, 'autoTranslate'])->name('autoTranslate');
    Route::get('/statistics', [LanguageController::class, 'getLanguageStatistics'])->name('statistics');
    Route::post('/import', [LanguageController::class, 'importTranslations'])->name('import');
    Route::get('/detect', [LanguageController::class, 'detectLanguage'])->name('detect');
});

// API Documentation Routes
Route::prefix('api')->name('api.')->group(function () {
    Route::get('/docs', [ApiDocumentationController::class, 'index'])->name('docs');
    Route::get('/endpoints', [ApiDocumentationController::class, 'getEndpoints'])->name('endpoints');
    Route::get('/status', [ApiDocumentationController::class, 'getStatus'])->name('status');
    Route::get('/changelog', [ApiDocumentationController::class, 'getChangelog'])->name('changelog');
    Route::get('/error-codes', [ApiDocumentationController::class, 'getErrorCodes'])->name('errorCodes');
    Route::get('/testing-tools', [ApiDocumentationController::class, 'getTestingTools'])->name('testingTools');
});

// Admin Routes (Protected)
Route::prefix('admin')->name('admin.')->middleware(['admin'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/vendors', [AdminController::class, 'vendors'])->name('vendors');
    Route::get('/products', [AdminController::class, 'products'])->name('products');
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::get('/analytics', [AdminController::class, 'analytics'])->name('analytics');
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::put('/settings', [AdminController::class, 'updateSettings'])->name('updateSettings');
    Route::post('/settings', [AdminController::class, 'updateSettings'])->name('updateSettingsPost');
    Route::post('/settings/test', [AdminController::class, 'testUpdate'])->name('testUpdate');
    Route::post('/clear-cache', [AdminController::class, 'clearCache'])->name('clearCache');
    Route::get('/logs', [AdminController::class, 'logs'])->name('logs');
    Route::get('/homepage', [AdminController::class, 'homepage'])->name('homepage');
    Route::put('/homepage', [AdminController::class, 'updateHomepage'])->name('homepage.update');
    
    // Kategori Yönetimi
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
    Route::get('/categories/tree', [AdminController::class, 'categoriesTree'])->name('categories.tree');
    Route::get('/categories/{id}', [AdminController::class, 'showCategory'])->name('categories.show');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::put('/categories/{id}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{id}', [AdminController::class, 'destroyCategory'])->name('categories.destroy');
    Route::put('/categories/{id}/toggle', [AdminController::class, 'toggleCategory'])->name('categories.toggle');
    
    // Kategori Özellik Yönetimi
    Route::resource('category-attributes', \App\Http\Controllers\Admin\CategoryAttributeController::class);
    
    // XML Import
    Route::prefix('xml-import')->name('xml-import.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\XMLImportController::class, 'index'])->name('index');
        Route::post('/analyze', [App\Http\Controllers\Admin\XMLImportController::class, 'analyze'])->name('analyze');
        Route::post('/upload', [App\Http\Controllers\Admin\XMLImportController::class, 'upload'])->name('upload');
        Route::get('/history', [App\Http\Controllers\Admin\XMLImportController::class, 'history'])->name('history');
        Route::get('/{id}', [App\Http\Controllers\Admin\XMLImportController::class, 'show'])->name('show');
    });
    
    // Banner Management
    Route::prefix('banners')->name('banners.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\BannerController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\Admin\BannerController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Admin\BannerController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [App\Http\Controllers\Admin\BannerController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\Admin\BannerController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\Admin\BannerController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/toggle', [App\Http\Controllers\Admin\BannerController::class, 'toggle'])->name('toggle');
    });
    
    // SEO Management
    Route::prefix('seo')->name('seo.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\SeoController::class, 'index'])->name('index');
        Route::post('/settings', [App\Http\Controllers\Admin\SeoController::class, 'updateSettings'])->name('updateSettings');
        Route::get('/pages', [App\Http\Controllers\Admin\SeoController::class, 'pages'])->name('pages');
        Route::put('/pages/{id}', [App\Http\Controllers\Admin\SeoController::class, 'updatePage'])->name('updatePage');
        Route::get('/sitemap.xml', [App\Http\Controllers\Admin\SeoController::class, 'sitemap'])->name('sitemap');
        Route::get('/robots.txt', [App\Http\Controllers\Admin\SeoController::class, 'robots'])->name('robots');
    });
    
    // Backup Management
    Route::prefix('backup')->name('backup.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\BackupController::class, 'index'])->name('index');
        Route::post('/create', [App\Http\Controllers\Admin\BackupController::class, 'create'])->name('create');
        Route::get('/download/{filename}', [App\Http\Controllers\Admin\BackupController::class, 'download'])->name('download');
        Route::post('/restore', [App\Http\Controllers\Admin\BackupController::class, 'restore'])->name('restore');
        Route::delete('/{filename}', [App\Http\Controllers\Admin\BackupController::class, 'delete'])->name('delete');
    });
    
    // Performance Management
    Route::prefix('performance')->name('performance.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\PerformanceController::class, 'index'])->name('index');
        Route::post('/clear-cache', [App\Http\Controllers\Admin\PerformanceController::class, 'clearCache'])->name('clearCache');
        Route::post('/optimize-database', [App\Http\Controllers\Admin\PerformanceController::class, 'optimizeDatabase'])->name('optimizeDatabase');
        Route::post('/generate-sitemap', [App\Http\Controllers\Admin\PerformanceController::class, 'generateSitemap'])->name('generateSitemap');
    });
    
    // API Keys Management
    Route::prefix('api-keys')->name('api-keys.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\ApiKeyController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\Admin\ApiKeyController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Admin\ApiKeyController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [App\Http\Controllers\Admin\ApiKeyController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\Admin\ApiKeyController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\Admin\ApiKeyController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/toggle', [App\Http\Controllers\Admin\ApiKeyController::class, 'toggle'])->name('toggle');
        Route::post('/{id}/regenerate', [App\Http\Controllers\Admin\ApiKeyController::class, 'regenerate'])->name('regenerate');
        Route::get('/{id}/usage', [App\Http\Controllers\Admin\ApiKeyController::class, 'usage'])->name('usage');
    });
    
    // Site Yönetimi
    Route::get('/site-management', function () {
        return view('admin.site-management');
    })->name('site-management');
    
    // Footer Yönetimi
    Route::get('/footer-management', function () {
        return view('admin.footer-management');
    })->name('footer-management');
    
    // İçerik Yönetimi
    Route::get('/content-management', function () {
        return view('admin.content-management');
    })->name('content-management');
    
    // Tema Yönetimi
    Route::get('/theme-management', function () {
        return view('admin.theme-management');
    })->name('theme-management');
    
    // Banner Yönetimi
    Route::get('/banner-management', function () {
        return view('admin.banner-management');
    })->name('banner-management');
    
    // E-posta Şablonları
    Route::get('/email-templates', function () {
        return view('admin.email-templates');
    })->name('email-templates');
    
    // Çoklu Dil
    Route::get('/multi-language', function () {
        return view('admin.multi-language');
    })->name('multi-language');
    
    // Üst Menü Yönetimi
    Route::get('/top-menu-management', [AdminController::class, 'topMenuManagement'])->name('top-menu-management');
    Route::prefix('top-menu')->name('top-menu.')->group(function () {
        Route::get('/{id}', [AdminController::class, 'getTopMenuItem'])->name('get');
        Route::post('/', [AdminController::class, 'storeTopMenuItem'])->name('store');
        Route::put('/{id}', [AdminController::class, 'updateTopMenuItem'])->name('update');
        Route::put('/{id}/toggle', [AdminController::class, 'toggleTopMenuItem'])->name('toggle');
        Route::delete('/{id}', [AdminController::class, 'deleteTopMenuItem'])->name('destroy');
    });

    // Footer API Routes
    Route::prefix('footer')->name('footer.')->group(function () {
        Route::get('/items', [AdminController::class, 'getFooterItems'])->name('items');
        Route::get('/items/{id}', [AdminController::class, 'getFooterItem'])->name('item');
        Route::post('/items', [AdminController::class, 'createFooterItem'])->name('create');
        Route::put('/items/{id}', [AdminController::class, 'updateFooterItem'])->name('update');
        Route::delete('/items/{id}', [AdminController::class, 'deleteFooterItem'])->name('delete');
        Route::put('/items/{id}/toggle', [AdminController::class, 'toggleFooterItem'])->name('toggle');
        Route::post('/regenerate', [AdminController::class, 'regenerateFooter'])->name('regenerate');
    });
});

// Vendor Routes (Protected)
Route::prefix('satici')->name('vendor.')->middleware(['vendor'])->group(function () {
    Route::get('/', [VendorController::class, 'dashboard'])->name('dashboard');
    Route::get('/products', [VendorController::class, 'products'])->name('products');
    Route::get('/products/create', [VendorController::class, 'createProduct'])->name('products.create');
    Route::post('/products', [VendorController::class, 'storeProduct'])->name('products.store');
        Route::get('/products/{id}/edit', [VendorController::class, 'editProduct'])->name('products.edit');
        Route::put('/products/{id}', [VendorController::class, 'updateProduct'])->name('products.update');
        Route::get('/category-attributes', [VendorController::class, 'getCategoryAttributes'])->name('category-attributes');
        Route::get('/products/{id}/attributes', [VendorController::class, 'getProductAttributes'])->name('products.attributes');
    Route::delete('/products/{id}/images', [VendorController::class, 'deleteProductImage'])->name('products.delete-image');
    Route::post('/products/{id}/remove-image', [VendorController::class, 'removeProductImage'])->name('products.remove-image');
    Route::get('/orders', [VendorController::class, 'orders'])->name('orders');
    Route::get('/analytics', [VendorController::class, 'analytics'])->name('analytics');
    Route::get('/inventory', [VendorController::class, 'inventory'])->name('inventory');
    Route::put('/inventory', [VendorController::class, 'updateInventory'])->name('inventory.update');
    
    // Finance Management
    Route::prefix('finance')->name('finance.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Vendor\FinanceController::class, 'index'])->name('index');
        Route::get('/transactions', [\App\Http\Controllers\Vendor\FinanceController::class, 'transactions'])->name('transactions');
        Route::get('/payouts', [\App\Http\Controllers\Vendor\FinanceController::class, 'payouts'])->name('payouts');
        Route::post('/payouts', [\App\Http\Controllers\Vendor\FinanceController::class, 'requestPayout'])->name('request-payout');
    });
    
    // Return and Cancellation Management
    Route::prefix('returns')->name('returns.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Vendor\ReturnController::class, 'returns'])->name('index');
        Route::get('/{id}', [\App\Http\Controllers\Vendor\ReturnController::class, 'showReturn'])->name('show');
        Route::post('/{id}/approve', [\App\Http\Controllers\Vendor\ReturnController::class, 'approveReturn'])->name('approve');
        Route::post('/{id}/reject', [\App\Http\Controllers\Vendor\ReturnController::class, 'rejectReturn'])->name('reject');
    });
    
    Route::prefix('cancellations')->name('cancellations.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Vendor\ReturnController::class, 'cancellations'])->name('index');
        Route::get('/{id}', [\App\Http\Controllers\Vendor\ReturnController::class, 'showCancellation'])->name('show');
        Route::post('/{id}/approve', [\App\Http\Controllers\Vendor\ReturnController::class, 'approveCancellation'])->name('approve');
    });
    
    // Message System
    Route::prefix('messages')->name('messages.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Vendor\MessageController::class, 'index'])->name('index');
        Route::get('/compose', [\App\Http\Controllers\Vendor\MessageController::class, 'compose'])->name('compose');
        Route::post('/send', [\App\Http\Controllers\Vendor\MessageController::class, 'send'])->name('send');
        Route::get('/{id}', [\App\Http\Controllers\Vendor\MessageController::class, 'show'])->name('show');
        Route::post('/{id}/reply', [\App\Http\Controllers\Vendor\MessageController::class, 'reply'])->name('reply');
        Route::post('/{id}/mark-read', [\App\Http\Controllers\Vendor\MessageController::class, 'markAsRead'])->name('mark-read');
        Route::get('/mark-all-read', [\App\Http\Controllers\Vendor\MessageController::class, 'markAllAsRead'])->name('mark-all-read');
    });
    
    // Notification System
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Vendor\NotificationController::class, 'index'])->name('index');
        Route::post('/{id}/mark-read', [\App\Http\Controllers\Vendor\NotificationController::class, 'markAsRead'])->name('mark-read');
        Route::post('/{id}/mark-unread', [\App\Http\Controllers\Vendor\NotificationController::class, 'markAsUnread'])->name('mark-unread');
        Route::get('/mark-all-read', [\App\Http\Controllers\Vendor\NotificationController::class, 'markAllAsRead'])->name('mark-all-read');
        Route::delete('/{id}', [\App\Http\Controllers\Vendor\NotificationController::class, 'delete'])->name('delete');
        Route::delete('/', [\App\Http\Controllers\Vendor\NotificationController::class, 'deleteAll'])->name('delete-all');
        Route::get('/api/unread-count', [\App\Http\Controllers\Vendor\NotificationController::class, 'getUnreadCount'])->name('unread-count');
        Route::get('/api/latest', [\App\Http\Controllers\Vendor\NotificationController::class, 'getLatest'])->name('latest');
    });
    
    // Reports and Export
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Vendor\ReportController::class, 'index'])->name('index');
        Route::get('/sales', [\App\Http\Controllers\Vendor\ReportController::class, 'sales'])->name('sales');
        Route::get('/products', [\App\Http\Controllers\Vendor\ReportController::class, 'products'])->name('products');
        Route::get('/finance', [\App\Http\Controllers\Vendor\ReportController::class, 'finance'])->name('finance');
        Route::get('/export/sales', [\App\Http\Controllers\Vendor\ReportController::class, 'exportSales'])->name('export-sales');
        Route::get('/export/products', [\App\Http\Controllers\Vendor\ReportController::class, 'exportProducts'])->name('export-products');
        Route::get('/export/finance', [\App\Http\Controllers\Vendor\ReportController::class, 'exportFinance'])->name('export-finance');
    });
    
    // Shipment Management
    Route::prefix('shipments')->name('shipments.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Vendor\ShipmentController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Vendor\ShipmentController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\Vendor\ShipmentController::class, 'store'])->name('store');
        Route::get('/{id}', [\App\Http\Controllers\Vendor\ShipmentController::class, 'show'])->name('show');
        Route::post('/{id}/update-status', [\App\Http\Controllers\Vendor\ShipmentController::class, 'updateStatus'])->name('update-status');
    });
    
    // Promotion Management
    Route::prefix('promotions')->name('promotions.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Vendor\PromotionController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Vendor\PromotionController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\Vendor\PromotionController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [\App\Http\Controllers\Vendor\PromotionController::class, 'edit'])->name('edit');
        Route::put('/{id}', [\App\Http\Controllers\Vendor\PromotionController::class, 'update'])->name('update');
        Route::post('/{id}/toggle', [\App\Http\Controllers\Vendor\PromotionController::class, 'toggle'])->name('toggle');
        Route::delete('/{id}', [\App\Http\Controllers\Vendor\PromotionController::class, 'destroy'])->name('destroy');
        Route::get('/{id}/usages', [\App\Http\Controllers\Vendor\PromotionController::class, 'usages'])->name('usages');
    });
    
    // Review Management
    Route::prefix('reviews')->name('reviews.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Vendor\ReviewController::class, 'index'])->name('index');
        Route::get('/{id}', [\App\Http\Controllers\Vendor\ReviewController::class, 'show'])->name('show');
        Route::post('/{id}/approve', [\App\Http\Controllers\Vendor\ReviewController::class, 'approve'])->name('approve');
        Route::post('/{id}/reject', [\App\Http\Controllers\Vendor\ReviewController::class, 'reject'])->name('reject');
        Route::post('/{id}/respond', [\App\Http\Controllers\Vendor\ReviewController::class, 'respond'])->name('respond');
        Route::delete('/{id}/respond', [\App\Http\Controllers\Vendor\ReviewController::class, 'deleteResponse'])->name('delete-response');
    });
    
    // Stock Alert Management
    Route::prefix('stock-alerts')->name('stock-alerts.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Vendor\StockAlertController::class, 'index'])->name('index');
        Route::get('/check', [\App\Http\Controllers\Vendor\StockAlertController::class, 'checkStock'])->name('check');
        Route::post('/{id}/resolve', [\App\Http\Controllers\Vendor\StockAlertController::class, 'resolve'])->name('resolve');
        Route::post('/{id}/ignore', [\App\Http\Controllers\Vendor\StockAlertController::class, 'ignore'])->name('ignore');
    });
    
    // Localization Settings
    Route::get('/settings/localization', function () {
        return view('vendor.settings.localization');
    })->name('settings.localization');
    
    // XML Import System (Advanced Only)
    Route::prefix('xml-import')->name('xml-import.')->group(function () {
        Route::get('/', [AdvancedXMLImportController::class, 'index'])->name('index');
        Route::post('/analyze', [AdvancedXMLImportController::class, 'analyze'])->name('analyze');
        Route::get('/categories', [AdvancedXMLImportController::class, 'getCategories'])->name('categories');
        Route::post('/check-duplicates', [AdvancedXMLImportController::class, 'checkDuplicates'])->name('check-duplicates');
        Route::post('/upload', [AdvancedXMLImportController::class, 'advancedUpload'])->name('upload');
        Route::get('/progress/{id}', [AdvancedXMLImportController::class, 'progress'])->name('progress');
        Route::get('/history', [AdvancedXMLImportController::class, 'history'])->name('history');
        Route::get('/{id}', [AdvancedXMLImportController::class, 'show'])->name('show');
        Route::get('/template/{type}', [AdvancedXMLImportController::class, 'downloadTemplate'])->name('template');
    });
    
    // Auto Import System
    Route::prefix('auto-import')->name('auto-import.')->group(function () {
        Route::get('/', [AutoImportController::class, 'index'])->name('index');
        Route::get('/create', [AutoImportController::class, 'create'])->name('create');
        Route::post('/', [AutoImportController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AutoImportController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AutoImportController::class, 'update'])->name('update');
        Route::delete('/{id}', [AutoImportController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/toggle', [AutoImportController::class, 'toggle'])->name('toggle');
        Route::post('/{id}/run', [AutoImportController::class, 'run'])->name('run');
        Route::get('/{id}/logs', [AutoImportController::class, 'logs'])->name('logs');
    });
    
    // API Key Management
    Route::get('/api-key', function () {
        return view('vendor.api-key');
    })->name('api-key');
});

// Integration Routes
Route::prefix('integration')->name('integration.')->group(function () {
    // Vendor API Integration
    Route::prefix('vendor-api')->name('vendorApi.')->group(function () {
        Route::post('/generate-key', [VendorApiController::class, 'generateApiKey'])->name('generateKey');
        Route::get('/keys', [VendorApiController::class, 'getApiKeys'])->name('keys');
        Route::put('/deactivate-key', [VendorApiController::class, 'deactivateApiKey'])->name('deactivateKey');
        Route::post('/sync-products', [VendorApiController::class, 'syncProducts'])->name('syncProducts');
        Route::get('/orders', [VendorApiController::class, 'getOrders'])->name('orders');
        Route::put('/orders/status', [VendorApiController::class, 'updateOrderStatus'])->name('updateOrderStatus');
        Route::put('/stock', [VendorApiController::class, 'updateStock'])->name('updateStock');
        Route::get('/webhooks', [VendorApiController::class, 'getWebhooks'])->name('webhooks');
        Route::post('/webhooks', [VendorApiController::class, 'createWebhook'])->name('createWebhook');
        Route::post('/webhooks/{id}/test', [VendorApiController::class, 'testWebhook'])->name('testWebhook');
        Route::get('/usage', [VendorApiController::class, 'getApiUsage'])->name('usage');
    });

    // Shipping Integration
    Route::prefix('shipping')->name('shipping.')->group(function () {
        Route::get('/providers', [ShippingIntegrationController::class, 'getProviders'])->name('providers');
        Route::post('/create-label', [ShippingIntegrationController::class, 'createLabel'])->name('createLabel');
        Route::post('/track', [ShippingIntegrationController::class, 'trackShipment'])->name('track');
        Route::post('/request-pickup', [ShippingIntegrationController::class, 'requestPickup'])->name('requestPickup');
        Route::get('/rates', [ShippingIntegrationController::class, 'getShippingRates'])->name('rates');
    });

    // Payment Integration
    Route::prefix('payment')->name('payment.')->group(function () {
        Route::get('/providers', [PaymentIntegrationController::class, 'getProviders'])->name('providers');
        Route::post('/process', [PaymentIntegrationController::class, 'processPayment'])->name('process');
        Route::post('/refund', [PaymentIntegrationController::class, 'processRefund'])->name('refund');
        Route::get('/status', [PaymentIntegrationController::class, 'getPaymentStatus'])->name('status');
    });

    // Communication Integration
    Route::prefix('communication')->name('communication.')->group(function () {
        Route::get('/providers', [CommunicationIntegrationController::class, 'getProviders'])->name('providers');
        Route::post('/sms', [CommunicationIntegrationController::class, 'sendSms'])->name('sendSms');
        Route::post('/email', [CommunicationIntegrationController::class, 'sendEmail'])->name('sendEmail');
        Route::post('/templates', [CommunicationIntegrationController::class, 'createTemplate'])->name('createTemplate');
        Route::get('/templates', [CommunicationIntegrationController::class, 'getTemplates'])->name('templates');
        Route::post('/bulk-sms', [CommunicationIntegrationController::class, 'sendBulkSms'])->name('sendBulkSms');
        Route::get('/statistics', [CommunicationIntegrationController::class, 'getStatistics'])->name('statistics');
    });

    // Webhook System
    Route::prefix('webhooks')->name('webhooks.')->group(function () {
        Route::post('/', [WebhookController::class, 'createWebhook'])->name('create');
        Route::get('/', [WebhookController::class, 'getWebhooks'])->name('index');
        Route::put('/{id}', [WebhookController::class, 'updateWebhook'])->name('update');
        Route::delete('/{id}', [WebhookController::class, 'deleteWebhook'])->name('delete');
        Route::post('/{id}/test', [WebhookController::class, 'testWebhook'])->name('test');
        Route::post('/trigger', [WebhookController::class, 'triggerEvent'])->name('trigger');
        Route::get('/logs', [WebhookController::class, 'getWebhookLogs'])->name('logs');
        Route::post('/logs/{id}/retry', [WebhookController::class, 'retryWebhook'])->name('retry');
        Route::get('/statistics', [WebhookController::class, 'getWebhookStatistics'])->name('statistics');
        Route::post('/incoming', [WebhookController::class, 'handleIncomingWebhook'])->name('incoming');
    });

    // Integration Management
    Route::prefix('management')->name('management.')->group(function () {
        Route::get('/', [IntegrationManagementController::class, 'dashboard'])->name('dashboard');
        Route::get('/status', [IntegrationManagementController::class, 'getIntegrationStatus'])->name('status');
        Route::post('/', [IntegrationManagementController::class, 'createIntegration'])->name('create');
        Route::put('/{id}', [IntegrationManagementController::class, 'updateIntegration'])->name('update');
        Route::delete('/{id}', [IntegrationManagementController::class, 'deleteIntegration'])->name('delete');
        Route::post('/{id}/test', [IntegrationManagementController::class, 'testIntegration'])->name('test');
        Route::get('/logs', [IntegrationManagementController::class, 'getIntegrationLogs'])->name('logs');
        Route::get('/performance', [IntegrationManagementController::class, 'getPerformanceMetrics'])->name('performance');
        Route::get('/errors', [IntegrationManagementController::class, 'getErrorLogs'])->name('errors');
        Route::get('/templates', [IntegrationManagementController::class, 'getConfigurationTemplates'])->name('templates');
    });
});

// Admin Integration Routes
Route::prefix('admin/integration')->name('admin.integration.')->group(function () {
    Route::get('/shipping', [ShippingIntegrationController::class, 'adminIndex'])->name('shipping');
    Route::post('/shipping/methods', [ShippingIntegrationController::class, 'createMethod'])->name('shipping.createMethod');
    Route::put('/shipping/methods/{id}', [ShippingIntegrationController::class, 'updateMethod'])->name('shipping.updateMethod');
    Route::delete('/shipping/methods/{id}', [ShippingIntegrationController::class, 'deleteMethod'])->name('shipping.deleteMethod');
    Route::post('/shipping/zones', [ShippingIntegrationController::class, 'createZone'])->name('shipping.createZone');
    Route::put('/shipping/zones/{id}', [ShippingIntegrationController::class, 'updateZone'])->name('shipping.updateZone');
    Route::delete('/shipping/zones/{id}', [ShippingIntegrationController::class, 'deleteZone'])->name('shipping.deleteZone');
});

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

// Main Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    // Dashboard
    Route::get('/', [App\Http\Controllers\Admin\AdminController::class, 'dashboard'])->name('dashboard');
    
    // Users & Vendors
    Route::get('/users', [App\Http\Controllers\Admin\AdminController::class, 'users'])->name('users');
    Route::get('/vendors', [App\Http\Controllers\Admin\AdminController::class, 'vendors'])->name('vendors');
    
    // Products & Categories
    Route::get('/products', [App\Http\Controllers\Admin\AdminController::class, 'products'])->name('products');
    Route::get('/categories', [App\Http\Controllers\Admin\AdminController::class, 'categories'])->name('categories');
    
    // Orders & Analytics
    Route::get('/orders', [App\Http\Controllers\Admin\AdminController::class, 'orders'])->name('orders');
    Route::get('/analytics', [App\Http\Controllers\Admin\AdminController::class, 'analytics'])->name('analytics');
    
    // Settings
    Route::get('/settings', [App\Http\Controllers\Admin\AdminController::class, 'settings'])->name('settings');
    Route::put('/settings', [App\Http\Controllers\Admin\AdminController::class, 'updateSettings'])->name('updateSettings');
    Route::post('/settings', [App\Http\Controllers\Admin\AdminController::class, 'updateSettings'])->name('updateSettingsPost');
    Route::post('/settings/test', [App\Http\Controllers\Admin\AdminController::class, 'testUpdate'])->name('testUpdate');
    Route::post('/clear-cache', [App\Http\Controllers\Admin\AdminController::class, 'clearCache'])->name('clearCache');
    
    // Site Management
    Route::get('/site-management', [App\Http\Controllers\Admin\AdminController::class, 'siteManagement'])->name('site-management');
    Route::get('/footer-management', [App\Http\Controllers\Admin\AdminController::class, 'footerManagement'])->name('footer-management');
    
    // New Modules - Priority (Kupon, Stok, Kampanya, Finansal Raporlar)
    Route::prefix('coupons')->name('coupons.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\CouponController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\Admin\CouponController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Admin\CouponController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [App\Http\Controllers\Admin\CouponController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\Admin\CouponController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\Admin\CouponController::class, 'destroy'])->name('destroy');
    });
    
    Route::prefix('inventory')->name('inventory.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\InventoryController::class, 'index'])->name('index');
        Route::get('/alerts', [App\Http\Controllers\Admin\InventoryController::class, 'alerts'])->name('alerts');
        Route::post('/update-stock', [App\Http\Controllers\Admin\InventoryController::class, 'updateStock'])->name('updateStock');
        Route::get('/reports', [App\Http\Controllers\Admin\InventoryController::class, 'reports'])->name('reports');
        Route::post('/resolve-alert/{id}', [App\Http\Controllers\Admin\InventoryController::class, 'resolveAlert'])->name('resolveAlert');
    });
    
    Route::prefix('campaigns')->name('campaigns.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\CampaignController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\Admin\CampaignController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Admin\CampaignController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [App\Http\Controllers\Admin\CampaignController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\Admin\CampaignController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\Admin\CampaignController::class, 'destroy'])->name('destroy');
    });
    
    Route::prefix('financial-reports')->name('financial-reports.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\FinancialReportController::class, 'index'])->name('index');
        Route::get('/revenue', [App\Http\Controllers\Admin\FinancialReportController::class, 'revenue'])->name('revenue');
        Route::get('/expenses', [App\Http\Controllers\Admin\FinancialReportController::class, 'expenses'])->name('expenses');
        Route::get('/profit-loss', [App\Http\Controllers\Admin\FinancialReportController::class, 'profitLoss'])->name('profitLoss');
    });
    
    // Medium Priority (Banner, Satış Raporları, Müşteri Hizmetleri)
    Route::prefix('banners')->name('banners.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\BannerController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\Admin\BannerController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Admin\BannerController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [App\Http\Controllers\Admin\BannerController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\Admin\BannerController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\Admin\BannerController::class, 'destroy'])->name('destroy');
    });
    
    Route::prefix('sales-reports')->name('sales-reports.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\SalesReportController::class, 'index'])->name('index');
        Route::get('/daily', [App\Http\Controllers\Admin\SalesReportController::class, 'daily'])->name('daily');
        Route::get('/monthly', [App\Http\Controllers\Admin\SalesReportController::class, 'monthly'])->name('monthly');
        Route::get('/yearly', [App\Http\Controllers\Admin\SalesReportController::class, 'yearly'])->name('yearly');
    });
    
    Route::prefix('customer-support')->name('customer-support.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\CustomerSupportController::class, 'index'])->name('index');
        Route::get('/tickets', [App\Http\Controllers\Admin\CustomerSupportController::class, 'tickets'])->name('tickets');
        Route::get('/{id}/ticket', [App\Http\Controllers\Admin\CustomerSupportController::class, 'showTicket'])->name('showTicket');
        Route::post('/{id}/reply', [App\Http\Controllers\Admin\CustomerSupportController::class, 'replyTicket'])->name('replyTicket');
    });
    
    // Low Priority (Rol, API, Backup)
    Route::prefix('roles')->name('roles.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\RoleController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\Admin\RoleController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Admin\RoleController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [App\Http\Controllers\Admin\RoleController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\Admin\RoleController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\Admin\RoleController::class, 'destroy'])->name('destroy');
    });
    
    Route::prefix('api-keys')->name('api-keys.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\ApiKeyController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\Admin\ApiKeyController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Admin\ApiKeyController::class, 'store'])->name('store');
        Route::delete('/{id}', [App\Http\Controllers\Admin\ApiKeyController::class, 'destroy'])->name('destroy');
    });
    
    Route::prefix('backup')->name('backup.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\BackupController::class, 'index'])->name('index');
        Route::post('/create', [App\Http\Controllers\Admin\BackupController::class, 'create'])->name('create');
        Route::post('/restore', [App\Http\Controllers\Admin\BackupController::class, 'restore'])->name('restore');
        Route::delete('/{id}', [App\Http\Controllers\Admin\BackupController::class, 'destroy'])->name('destroy');
    });
    
    // Additional modules for completeness
    Route::prefix('warehouses')->name('warehouses.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\WarehouseController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\Admin\WarehouseController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Admin\WarehouseController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [App\Http\Controllers\Admin\WarehouseController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\Admin\WarehouseController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\Admin\WarehouseController::class, 'destroy'])->name('destroy');
        Route::get('/{id}/products', [App\Http\Controllers\Admin\WarehouseController::class, 'products'])->name('products');
        Route::post('/transfer', [App\Http\Controllers\Admin\WarehouseController::class, 'transfer'])->name('transfer');
    });
    
    Route::prefix('commissions')->name('commissions.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\CommissionController::class, 'index'])->name('index');
        Route::get('/payments', [App\Http\Controllers\Admin\CommissionController::class, 'payments'])->name('payments');
        Route::post('/process-payment', [App\Http\Controllers\Admin\CommissionController::class, 'processPayment'])->name('processPayment');
        Route::get('/vendor/{id}', [App\Http\Controllers\Admin\CommissionController::class, 'getVendorCommission'])->name('vendor');
    });
    
    Route::prefix('payment-methods')->name('payment-methods.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\PaymentMethodController::class, 'index'])->name('index');
        Route::post('/', [App\Http\Controllers\Admin\PaymentMethodController::class, 'store'])->name('store');
        Route::put('/{id}', [App\Http\Controllers\Admin\PaymentMethodController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\Admin\PaymentMethodController::class, 'destroy'])->name('destroy');
    });
    
    Route::prefix('email-marketing')->name('email-marketing.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\EmailMarketingController::class, 'index'])->name('index');
        Route::get('/campaigns', [App\Http\Controllers\Admin\EmailMarketingController::class, 'campaigns'])->name('campaigns');
        Route::post('/send', [App\Http\Controllers\Admin\EmailMarketingController::class, 'send'])->name('send');
    });
    
    Route::prefix('seo')->name('seo.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\SeoController::class, 'index'])->name('index');
        Route::post('/update', [App\Http\Controllers\Admin\SeoController::class, 'update'])->name('update');
    });
    
    Route::prefix('messaging')->name('messaging.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\MessagingController::class, 'index'])->name('index');
        Route::get('/conversations', [App\Http\Controllers\Admin\MessagingController::class, 'conversations'])->name('conversations');
    });
    
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('index');
        Route::post('/send', [App\Http\Controllers\Admin\NotificationController::class, 'send'])->name('send');
    });
    
    Route::prefix('logs')->name('logs.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\LogController::class, 'index'])->name('index');
        Route::get('/system', [App\Http\Controllers\Admin\LogController::class, 'system'])->name('system');
        Route::get('/security', [App\Http\Controllers\Admin\LogController::class, 'security'])->name('security');
    });
    
    Route::prefix('performance')->name('performance.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\PerformanceController::class, 'index'])->name('index');
        Route::get('/metrics', [App\Http\Controllers\Admin\PerformanceController::class, 'metrics'])->name('metrics');
    });
});
