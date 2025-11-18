<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Product;
use App\Models\Vendor;
use App\Models\FooterItem;
use App\Models\TopMenuItem;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Support\Str;

/**
 * Admin Controller - E-ticaret Platform Yönetimi
 * 
 * Features:
 * - Dashboard analytics
 * - User management
 * - Vendor management
 * - Product management
 * - Order management
 * - System settings
 */
class AdminController extends Controller
{
    // Middleware kontrolü routes/web.php'de tanımlıdır

    /**
     * Admin Dashboard
     */
    public function dashboard(): View
    {
        $cacheKey = 'admin_dashboard_stats';
        
        $stats = Cache::remember($cacheKey, 300, function () {
            $stats = [
                'total_users' => DB::table('users')->count(),
                'total_vendors' => DB::table('vendors')->count(),
                'total_products' => DB::table('products')->count(),
                'total_orders' => DB::table('orders')->count(),
                'total_revenue' => DB::table('orders')->sum('total_amount'),
                'pending_orders' => DB::table('orders')->where('status', 'pending')->count(),
                'active_products' => DB::table('products')->where('is_active', true)->count(),
                'inactive_products' => DB::table('products')->where('is_active', false)->count(),
                'featured_products' => DB::table('products')->where('is_featured', true)->count(),
                'total_categories' => DB::connection('catalog_db')->table('categories')->count(),
                'active_categories' => DB::connection('catalog_db')->table('categories')->where('is_active', true)->count(),
            ];
            
            // Reviews table might not exist yet
            try {
                $stats['total_reviews'] = DB::table('reviews')->count();
                $stats['average_rating'] = DB::table('reviews')->avg('rating');
            } catch (\Exception $e) {
                $stats['total_reviews'] = 0;
                $stats['average_rating'] = 0;
            }
            
            return $stats;
        });

        // Recent activities
        $recentOrders = DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->select('orders.*', 'users.name as user_name')
            ->orderBy('orders.created_at', 'desc')
            ->limit(10)
            ->get();

        $recentProducts = DB::table('products')
            ->join('vendors', 'products.vendor_id', '=', 'vendors.id')
            ->select('products.*', 'vendors.business_name')
            ->orderBy('products.created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'recentProducts'));
    }

    /**
     * User Management
     */
    public function users(Request $request): View
    {
        $query = User::with('vendor');

        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'LIKE', "%{$request->search}%")
                  ->orWhere('email', 'LIKE', "%{$request->search}%");
            });
        }

        // Filter by role
        if ($request->has('role') && $request->role) {
            $query->where('role', $request->role);
        }

        $users = $query->orderBy('created_at', 'desc')
                      ->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Vendor Management
     */
    public function vendors(Request $request): View
    {
        $query = Vendor::with(['user']);

        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('business_name', 'LIKE', "%{$request->search}%")
                  ->orWhere('business_email', 'LIKE', "%{$request->search}%")
                  ->orWhereHas('user', function ($userQuery) use ($request) {
                      $userQuery->where('name', 'LIKE', "%{$request->search}%");
                  });
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status === '1' ? 'active' : 'inactive');
        }

        $vendors = $query->orderBy('created_at', 'desc')
                        ->paginate(20);

        return view('admin.vendors.index', compact('vendors'));
    }

    /**
     * Product Management
     */
    public function products(Request $request): View
    {
        $query = Product::with(['vendor', 'category']);

        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'LIKE', "%{$request->search}%")
                  ->orWhere('sku', 'LIKE', "%{$request->search}%")
                  ->orWhereHas('vendor', function ($vendorQuery) use ($request) {
                      $vendorQuery->where('business_name', 'LIKE', "%{$request->search}%");
                  });
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('is_active', $request->status === 'active');
        }

        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }

        $products = $query->orderBy('created_at', 'desc')
                         ->paginate(20);

        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    /**
     * Order Management
     */
    public function orders(Request $request): View
    {
        $query = DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->select('orders.*', 'users.name as user_name', 'users.email as user_email');

        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('orders.order_number', 'LIKE', "%{$request->search}%")
                  ->orWhere('users.name', 'LIKE', "%{$request->search}%")
                  ->orWhere('users.email', 'LIKE', "%{$request->search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('orders.status', $request->status);
        }

        $orders = $query->orderBy('orders.created_at', 'desc')
                       ->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Analytics Dashboard
     */
    public function analytics(): View
    {
        $cacheKey = 'admin_analytics';
        
        $analytics = Cache::remember($cacheKey, 600, function () {
            // Sales analytics
            $salesData = DB::table('orders')
                ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_amount) as total'))
                ->where('created_at', '>=', now()->subDays(30))
                ->groupBy('date')
                ->orderBy('date')
                ->get();

            // Top products
            $topProducts = DB::table('order_items')
                ->join('products', 'order_items.product_id', '=', 'products.id')
                ->select('products.name', DB::raw('SUM(order_items.quantity) as total_sold'))
                ->groupBy('products.id', 'products.name')
                ->orderBy('total_sold', 'desc')
                ->limit(10)
                ->get();

            // Top vendors
            $topVendors = DB::table('order_items')
                ->join('vendors', 'order_items.vendor_id', '=', 'vendors.id')
                ->select('vendors.business_name', DB::raw('SUM(order_items.quantity * order_items.unit_price) as total_revenue'))
                ->groupBy('vendors.id', 'vendors.business_name')
                ->orderBy('total_revenue', 'desc')
                ->limit(10)
                ->get();

            // Category distribution
            $categoryStats = DB::table('products')
                ->join('categories', 'products.category_id', '=', 'categories.id')
                ->select('categories.name', DB::raw('COUNT(products.id) as product_count'))
                ->groupBy('categories.id', 'categories.name')
                ->orderBy('product_count', 'desc')
                ->get();

            return [
                'salesData' => $salesData,
                'topProducts' => $topProducts,
                'topVendors' => $topVendors,
                'categoryStats' => $categoryStats
            ];
        });

        return view('admin.analytics', compact('analytics'));
    }

    /**
     * System Settings
     */
    public function settings(): View
    {
        // Debug: Log current settings
        \Log::info('settings method called', [
            'current_site_name' => Setting::get('site_name', 'Boztech Epazar')
        ]);
        
        // Settings değişkenlerini veritabanından al
        $site_name = Setting::get('site_name', 'Boztech Epazar');
        $site_url = Setting::get('site_url', 'http://localhost:8000');
        $admin_email = Setting::get('admin_email', 'admin@boztech.com');
        $currency = Setting::get('currency', 'TRY');
        $tax_rate = Setting::get('tax_rate', 18);
        $shipping_cost = Setting::get('shipping_cost', 25);
        $free_shipping_limit = Setting::get('free_shipping_limit', 150);
        $commission_rate = Setting::get('commission_rate', 5);
        $max_upload_size = Setting::get('max_upload_size', 10);
        $allowed_file_types = Setting::get('allowed_file_types', 'jpg,jpeg,png,gif,pdf');
        $site_description = Setting::get('site_description', 'Modern e-ticaret platformu');
        $maintenance_mode = Setting::get('maintenance_mode', false);
        $registration_enabled = Setting::get('registration_enabled', true);
        $email_verification = Setting::get('email_verification', true);

        return view('admin.settings', compact(
            'site_name', 'site_url', 'admin_email', 'currency', 'tax_rate',
            'shipping_cost', 'free_shipping_limit', 'commission_rate',
            'max_upload_size', 'allowed_file_types', 'site_description',
            'maintenance_mode', 'registration_enabled', 'email_verification'
        ));
    }

    /**
     * Test method for debugging - now updates all settings
     */
    public function testUpdate(Request $request)
    {
        \Log::info('testUpdate called', $request->all());
        
        // Update all settings
        if ($request->has('site_name')) {
            Setting::set('site_name', $request->site_name, 'string', 'general', 'Site adı');
        }
        if ($request->has('site_url')) {
            Setting::set('site_url', $request->site_url, 'string', 'general', 'Site URL');
        }
        if ($request->has('admin_email')) {
            Setting::set('admin_email', $request->admin_email, 'string', 'general', 'Admin e-posta');
        }
        if ($request->has('site_description')) {
            Setting::set('site_description', $request->site_description, 'string', 'general', 'Site açıklaması');
        }
        if ($request->has('currency')) {
            Setting::set('currency', $request->currency, 'string', 'financial', 'Para birimi');
        }
        if ($request->has('tax_rate')) {
            Setting::set('tax_rate', $request->tax_rate, 'number', 'financial', 'KDV oranı');
        }
        if ($request->has('shipping_cost')) {
            Setting::set('shipping_cost', $request->shipping_cost, 'number', 'financial', 'Kargo ücreti');
        }
        if ($request->has('free_shipping_limit')) {
            Setting::set('free_shipping_limit', $request->free_shipping_limit, 'number', 'financial', 'Ücretsiz kargo limiti');
        }
        if ($request->has('commission_rate')) {
            Setting::set('commission_rate', $request->commission_rate, 'number', 'financial', 'Komisyon oranı');
        }
        if ($request->has('max_upload_size')) {
            Setting::set('max_upload_size', $request->max_upload_size, 'number', 'system', 'Maksimum dosya boyutu');
        }
        if ($request->has('allowed_file_types')) {
            Setting::set('allowed_file_types', $request->allowed_file_types, 'string', 'system', 'İzin verilen dosya türleri');
        }
        if ($request->has('maintenance_mode')) {
            Setting::set('maintenance_mode', $request->maintenance_mode === 'on' || $request->maintenance_mode === '1', 'boolean', 'system', 'Bakım modu');
        }
        if ($request->has('registration_enabled')) {
            Setting::set('registration_enabled', $request->registration_enabled === 'on' || $request->registration_enabled === '1', 'boolean', 'system', 'Kayıt açık');
        }
        if ($request->has('email_verification')) {
            Setting::set('email_verification', $request->email_verification === 'on' || $request->email_verification === '1', 'boolean', 'system', 'E-posta doğrulama');
        }
        
        // Clear all settings cache
        Setting::clearCache();
        
        \Log::info('All settings updated successfully');
        
        return response()->json([
            'success' => true, 
            'message' => 'Tüm ayarlar başarıyla güncellendi!', 
            'data' => $request->all()
        ]);
    }

    /**
     * Update System Settings
     */
    public function updateSettings(Request $request)
    {
        // Debug: Log the request
        \Log::info('updateSettings called', [
            'method' => $request->method(),
            'data' => $request->all(),
            'site_name' => $request->site_name,
            'test_field' => $request->test_field,
            'debug_route' => $request->debug_route,
            'headers' => $request->headers->all()
        ]);
        
        $request->validate([
            'site_name' => 'required|string|max:255',
            'site_url' => 'required|url',
            'admin_email' => 'required|email',
            'currency' => 'required|string|max:3',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'shipping_cost' => 'required|numeric|min:0',
            'free_shipping_limit' => 'required|numeric|min:0',
            'commission_rate' => 'required|numeric|min:0|max:100',
            'max_upload_size' => 'required|numeric|min:1',
            'allowed_file_types' => 'required|string',
            'site_description' => 'required|string',
            'maintenance_mode' => 'boolean',
            'registration_enabled' => 'boolean',
            'email_verification' => 'boolean',
        ]);

        // Update settings in database
        Setting::set('site_name', $request->site_name, 'string', 'general', 'Site adı');
        Setting::set('site_url', $request->site_url, 'string', 'general', 'Site URL');
        Setting::set('admin_email', $request->admin_email, 'string', 'general', 'Admin e-posta adresi');
        Setting::set('site_description', $request->site_description, 'string', 'general', 'Site açıklaması');
        
        Setting::set('currency', $request->currency, 'string', 'financial', 'Para birimi');
        Setting::set('tax_rate', $request->tax_rate, 'number', 'financial', 'KDV oranı (%)');
        Setting::set('shipping_cost', $request->shipping_cost, 'number', 'financial', 'Kargo ücreti');
        Setting::set('free_shipping_limit', $request->free_shipping_limit, 'number', 'financial', 'Ücretsiz kargo limiti');
        Setting::set('commission_rate', $request->commission_rate, 'number', 'financial', 'Komisyon oranı (%)');
        
        Setting::set('max_upload_size', $request->max_upload_size, 'number', 'system', 'Maksimum dosya yükleme boyutu (MB)');
        Setting::set('allowed_file_types', $request->allowed_file_types, 'string', 'system', 'İzin verilen dosya türleri');
        Setting::set('maintenance_mode', $request->has('maintenance_mode'), 'boolean', 'system', 'Bakım modu');
        Setting::set('registration_enabled', $request->has('registration_enabled'), 'boolean', 'system', 'Kayıt açık');
        Setting::set('email_verification', $request->has('email_verification'), 'boolean', 'system', 'E-posta doğrulama');

        // Clear all settings cache
        Setting::clearCache();

        return redirect()->back()->with('success', 'Ayarlar başarıyla güncellendi.');
    }

    /**
     * Category Management
     */
    public function categories(Request $request): View
    {
        $query = Category::with(['parent', 'children'])
            ->withCount(['products', 'children']);

        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'LIKE', "%{$request->search}%")
                  ->orWhere('slug', 'LIKE', "%{$request->search}%");
            });
        }

        // Filter by parent
        if ($request->has('parent_id')) {
            if ($request->parent_id === 'null' || $request->parent_id === '') {
                $query->whereNull('parent_id');
            } else {
                $query->where('parent_id', $request->parent_id);
            }
        }

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('is_active', $request->status === 'active');
        }

        $categories = $query->orderBy('sort_order')
                           ->orderBy('name')
                           ->paginate(50);

        // Get all parent categories for filter
        $parentCategories = Category::whereNull('parent_id')
            ->orderBy('name')
            ->get();

        // Category statistics
        $stats = [
            'total' => Category::count(),
            'active' => Category::where('is_active', true)->count(),
            'inactive' => Category::where('is_active', false)->count(),
            'main' => Category::whereNull('parent_id')->count(),
        ];

        // Get categories in tree structure for tree view
        $categoriesTree = Category::with(['children.children.children'])
            ->withCount('children')
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.categories', compact('categories', 'categoriesTree', 'parentCategories', 'stats'));
    }

    /**
     * Get Categories Tree (AJAX)
     */
    public function categoriesTree(Request $request)
    {
        $categories = Category::whereNull('parent_id')
            ->with(['children' => function($query) {
                $query->with('children')->orderBy('sort_order');
            }])
            ->orderBy('sort_order')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $categories
        ]);
    }

    /**
     * Get Category Children (AJAX Lazy Loading)
     */
    public function getCategoryChildren($id)
    {
        try {
            $children = Category::where('parent_id', $id)
                ->withCount('children')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get();

            // Her child için HTML render et
            $html = '';
            foreach ($children as $index => $child) {
                $adminCategoryIcons = [
                    'bi-laptop', 'bi-phone', 'bi-tv', 'bi-headphones', 'bi-camera', 
                    'bi-watch', 'bi-bag', 'bi-house', 'bi-car-front', 'bi-book',
                    'bi-gift', 'bi-heart-pulse', 'bi-bicycle', 'bi-palette', 'bi-music-note'
                ];
                $adminCategoryColors = [
                    '#8B5CF6', '#3B82F6', '#10B981', '#F59E0B', '#EF4444',
                    '#EC4899', '#6366F1', '#14B8A6', '#F97316', '#8B5CF6',
                    '#06B6D4', '#84CC16', '#A855F7', '#F43F5E', '#0EA5E9'
                ];
                
                $html .= view('admin.partials.category-tree-item-ajax', [
                    'category' => $child,
                    'level' => $child->parent ? $this->getCategoryLevel($child) : 1,
                    'adminCategoryIcons' => $adminCategoryIcons,
                    'adminCategoryColors' => $adminCategoryColors,
                    'index' => $index
                ])->render();
            }

            return response()->json([
                'success' => true,
                'html' => $html,
                'count' => $children->count()
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Alt kategoriler yüklenirken hata: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get category level (depth in tree)
     */
    private function getCategoryLevel($category, $level = 0)
    {
        if (!$category->parent_id) {
            return $level;
        }
        return $this->getCategoryLevel($category->parent, $level + 1);
    }

    /**
     * Show Category
     */
    public function showCategory($id)
    {
        try {
            $category = Category::find($id);
            
            if (!$category) {
                \Log::error('Category not found', ['id' => $id]);
                return response()->json([
                    'success' => false,
                    'message' => 'Kategori bulunamadı (ID: ' . $id . '). Lütfen kategori listesini yenileyin.'
                ], 404);
            }
            
            // Include image_url in the response
            $categoryData = $category->toArray();
            $categoryData['image_url'] = $category->image_url;
            
            return response()->json([
                'success' => true,
                'data' => $categoryData
            ]);
        } catch (\Exception $e) {
            \Log::error('Show category error', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            \Log::error('Category show error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Kategori bulunamadı: ' . $e->getMessage()
            ], 404);
        }
    }

    /**
     * Store New Category
     */
    public function storeCategory(Request $request)
    {
        // Sadece admin yetkisi kontrolü
        if (!session()->has('admin_user')) {
            return response()->json([
                'success' => false,
                'message' => 'Bu işlem için admin yetkisi gerekiyor!'
            ], 403);
        }
        
        // Debug logging
        \Log::info('storeCategory called', [
            'method' => $request->method(),
            'data' => $request->all(),
            'is_ajax' => $request->ajax(),
            'expects_json' => $request->expectsJson()
        ]);
        
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'slug' => 'nullable|string|max:255',
                'description' => 'nullable|string',
                'parent_id' => 'nullable',
                'sort_order' => 'nullable|integer|min:0',
                'is_active' => 'nullable|boolean',
                'is_featured' => 'nullable|boolean',
                'meta_title' => 'nullable|string|max:255',
                'meta_description' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation error in storeCategory', [
                'errors' => $e->errors()
            ]);
            
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Doğrulama hatası',
                    'errors' => $e->errors()
                ], 422);
            }
            
            throw $e;
        }

        $data = $request->all();
        
        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . Str::slug($request->name) . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/categories', $imageName);
            $data['image'] = $imageName;
        }
        
        try {
            // Auto-generate slug if not provided, but make sure it's unique
            if (empty($data['slug'])) {
                $baseSlug = Str::slug($data['name']);
                $slug = $baseSlug;
                $counter = 1;
                
                // Check if slug already exists in products_db
                while (\DB::connection('products_db')->table('categories')->where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . $counter;
                    $counter++;
                }
                
                $data['slug'] = $slug;
            }

            // Set defaults
            $data['is_active'] = $request->has('is_active') ? true : false;
            $data['is_featured'] = $request->has('is_featured') ? true : false;
            $data['sort_order'] = $data['sort_order'] ?? 0;
            
            // Veritabanına kaydet - products_db'ye
            $categoryId = \DB::connection('products_db')->table('categories')->insertGetId([
                'name' => $data['name'],
                'slug' => $data['slug'],
                'description' => $data['description'] ?? null,
                'parent_id' => $data['parent_id'] ?? null,
                'sort_order' => $data['sort_order'],
                'is_active' => $data['is_active'],
                'is_featured' => $data['is_featured'] ?? false,
                'meta_title' => $data['meta_title'] ?? null,
                'meta_description' => $data['meta_description'] ?? null,
                'image' => $data['image'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            $category = \DB::connection('products_db')->table('categories')->find($categoryId);

            \Log::info('Category created successfully', ['id' => $categoryId]);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Kategori başarıyla oluşturuldu.',
                    'data' => $category
                ]);
            }

            return redirect()->route('admin.categories')
                ->with('success', 'Kategori başarıyla oluşturuldu.');
        } catch (\Exception $e) {
            \Log::error('Error creating category', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kategori oluşturulurken hata oluştu: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->withErrors(['error' => 'Kategori oluşturulurken hata oluştu.']);
        }
    }

    /**
     * Update Category
     */
    public function updateCategory(Request $request, $id)
    {
        // Sadece admin yetkisi kontrolü
        if (!session()->has('admin_user')) {
            return response()->json([
                'success' => false,
                'message' => 'Bu işlem için admin yetkisi gerekiyor!'
            ], 403);
        }
        
        try {
            // Debug logging
            \Log::info('updateCategory called', [
                'id' => $id,
                'method' => $request->method(),
                'data' => $request->all(),
                'is_ajax' => $request->ajax(),
                'expects_json' => $request->expectsJson()
            ]);
            
            $category = Category::findOrFail($id);

            // Log current category state
            \Log::info('Current category state', [
                'id' => $category->id,
                'name' => $category->name,
                'parent_id' => $category->parent_id,
                'children_count' => $category->children()->count()
            ]);

            $request->validate([
                'name' => 'required|string|max:255',
                'slug' => 'nullable|string|max:255|unique:categories,slug,' . $id,
                'description' => 'nullable|string',
                'parent_id' => 'nullable|exists:categories,id',
                'sort_order' => 'nullable|integer|min:0',
                'is_active' => 'nullable|boolean',
                'is_featured' => 'nullable|boolean',
                'meta_title' => 'nullable|string|max:255',
                'meta_description' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'remove_image' => 'nullable|boolean',
            ]);

            $data = $request->all();
            
            // Parent ID boş string ise NULL yap
            if (isset($data['parent_id']) && $data['parent_id'] === '') {
                $data['parent_id'] = null;
            }
            
            // Handle image removal
            if ($request->input('remove_image') == '1') {
                if ($category->image && \Storage::exists('public/categories/' . $category->image)) {
                    \Storage::delete('public/categories/' . $category->image);
                }
                $data['image'] = null;
            }
            
            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($category->image && \Storage::exists('public/categories/' . $category->image)) {
                    \Storage::delete('public/categories/' . $category->image);
                }
                
                $image = $request->file('image');
                $imageName = time() . '_' . Str::slug($request->name) . '.' . $image->getClientOriginalExtension();
                $image->storeAs('public/categories', $imageName);
                $data['image'] = $imageName;
            }
            
            // Prevent setting a category as its own parent
            if (isset($data['parent_id']) && $data['parent_id'] == $id) {
                $data['parent_id'] = null;
            }
            
            // Prevent circular references (child becoming parent of its parent)
            if (isset($data['parent_id']) && $data['parent_id']) {
                $potentialParent = Category::find($data['parent_id']);
                if ($potentialParent && $this->isDescendant($category, $potentialParent)) {
                    if ($request->expectsJson()) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Bir kategori kendi alt kategorisinin alt kategorisi olamaz.'
                        ], 422);
                    }
                    return redirect()->back()->with('error', 'Bir kategori kendi alt kategorisinin alt kategorisi olamaz.');
                }
            }
            
            // Auto-generate slug if not provided, but make sure it's unique
            if (empty($data['slug'])) {
                $baseSlug = Str::slug($data['name']);
                $slug = $baseSlug;
                $counter = 1;
                
                // Check if slug already exists for other categories
                while (Category::where('slug', $slug)->where('id', '!=', $id)->exists()) {
                    $slug = $baseSlug . '-' . $counter;
                    $counter++;
                }
                
                $data['slug'] = $slug;
            }

            // Set defaults
            $data['is_active'] = $request->has('is_active') ? true : false;
            $data['is_featured'] = $request->has('is_featured') ? true : false;

            // Log data before update
            \Log::info('Data to be updated', $data);

            $category->update($data);

            // Log after update
            $category->refresh();
            \Log::info('Category after update', [
                'id' => $category->id,
                'name' => $category->name,
                'parent_id' => $category->parent_id,
                'children_count' => $category->children()->count()
            ]);

            // Clear cache
            Cache::forget('category_tree');
            Cache::forget('main_categories');
            Cache::forget('admin_category_tree'); // Deprecated
            Cache::forget('admin_category_tree_root'); // Lazy loading için

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Kategori başarıyla güncellendi.',
                    'data' => $category->fresh()
                ]);
            }

            return redirect()->route('admin.categories')
                ->with('success', 'Kategori başarıyla güncellendi.');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Doğrulama hatası',
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        } catch (\Exception $e) {
            \Log::error('Category update error: ' . $e->getMessage());
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kategori güncellenirken hata oluştu: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->route('admin.categories')
                ->with('error', 'Kategori güncellenirken hata oluştu.');
        }
    }
    
    /**
     * Check if a category is a descendant of another category
     */
    private function isDescendant($category, $potentialParent)
    {
        $current = $category;
        while ($current->parent_id) {
            if ($current->parent_id == $potentialParent->id) {
                return true;
            }
            $current = $current->parent;
            if (!$current) break;
        }
        return false;
    }

    /**
     * Delete Category
     */
    public function destroyCategory($id)
    {
        // Sadece admin yetkisi kontrolü
        if (!session()->has('admin_user')) {
            return response()->json([
                'success' => false,
                'message' => 'Bu işlem için admin yetkisi gerekiyor!'
            ], 403);
        }
        
        try {
            // products_db connection üzerinden kategoriyi bul
            $category = \DB::connection('products_db')->table('categories')->where('id', $id)->first();
            
            if (!$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kategori bulunamadı!'
                ], 404);
            }

            // Check if category has children
            $childrenCount = \DB::connection('products_db')->table('categories')
                ->where('parent_id', $id)
                ->count();
                
            if ($childrenCount > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu kategorinin alt kategorileri var. Önce alt kategorileri silin.'
                ], 400);
            }

            // Check if category has products
            $productsCount = \DB::connection('products_db')->table('products')
                ->where('category_id', $id)
                ->count();
                
            if ($productsCount > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu kategoride ürünler var. Önce ürünleri başka kategoriye taşıyın.'
                ], 400);
            }

            // Delete category
            \DB::connection('products_db')->table('categories')->where('id', $id)->delete();

            // Clear cache
            Cache::forget('category_tree');
            Cache::forget('main_categories');
            Cache::forget('admin_category_tree'); // Deprecated
            Cache::forget('admin_category_tree_root'); // Lazy loading için

            return response()->json([
                'success' => true,
                'message' => 'Kategori başarıyla silindi.'
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Category delete error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Kategori silinirken hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle Category Status
     */
    public function toggleCategory($id)
    {
        // Sadece admin yetkisi kontrolü
        if (!session()->has('admin_user')) {
            return response()->json([
                'success' => false,
                'message' => 'Bu işlem için admin yetkisi gerekiyor!'
            ], 403);
        }
        
        try {
            // products_db connection üzerinden kategoriyi bul
            $category = \DB::connection('products_db')->table('categories')->where('id', $id)->first();
            
            if (!$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kategori bulunamadı!'
                ], 404);
            }
            
            // Toggle is_active
            $newStatus = !$category->is_active;
            \DB::connection('products_db')->table('categories')
                ->where('id', $id)
                ->update(['is_active' => $newStatus]);

            // Clear cache
            Cache::forget('category_tree');
            Cache::forget('main_categories');
            Cache::forget('admin_category_tree'); // Deprecated
            Cache::forget('admin_category_tree_root'); // Lazy loading için

            return response()->json([
                'success' => true,
                'message' => 'Kategori durumu güncellendi.',
                'is_active' => $newStatus
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Category toggle error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Kategori durumu güncellenirken hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Clear Cache
     */
    public function clearCache()
    {
        try {
            \Artisan::call('cache:clear');
            \Artisan::call('config:clear');
            \Artisan::call('route:clear');
            \Artisan::call('view:clear');

            return response()->json([
                'success' => true,
                'message' => 'Cache başarıyla temizlendi!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Cache temizlenirken hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * View Logs
     */
    public function logs()
    {
        try {
            $logFile = storage_path('logs/laravel.log');
            
            if (!file_exists($logFile)) {
                return view('admin.logs', ['logs' => [], 'error' => 'Log dosyası bulunamadı.']);
            }

            $logs = file_get_contents($logFile);
            $logLines = explode("\n", $logs);
            $recentLogs = array_slice(array_reverse($logLines), 0, 100); // Son 100 satır

            return view('admin.logs', ['logs' => $recentLogs]);
        } catch (\Exception $e) {
            return view('admin.logs', ['logs' => [], 'error' => 'Log dosyası okunamadı: ' . $e->getMessage()]);
        }
    }

    /**
     * Homepage Management
     */
    public function homepage(): View
    {
        // Ana sayfa istatistikleri
        $stats = [
            'total_products' => Product::count(),
            'featured_products' => Product::where('is_featured', true)->count(),
            'total_categories' => Category::count(),
            'main_categories' => Category::whereNull('parent_id')->count(),
            'total_vendors' => Vendor::count(),
            'active_vendors' => Vendor::where('status', 'active')->count(),
            'total_orders' => \App\Models\Order::count(),
            'pending_orders' => \App\Models\Order::where('status', 'pending')->count(),
        ];

        // Öne çıkan ürünler
        $featuredProducts = Product::with(['vendor', 'category'])
            ->where('is_active', true)
            ->where('is_featured', true)
            ->where('admin_approved', true)
            ->where('admin_rejected', false)
            ->orderBy('created_at', 'desc')
            ->limit(12)
            ->get();

        // Ana kategoriler
        $mainCategories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->limit(8)
            ->get();

        // Öne çıkan satıcılar
        $topVendors = Vendor::where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        return view('admin.homepage', compact('stats', 'featuredProducts', 'mainCategories', 'topVendors'));
    }

    /**
     * Update Homepage Settings
     */
    public function updateHomepage(Request $request)
    {
        $request->validate([
            'featured_product_ids' => 'array',
            'main_category_ids' => 'array',
            'top_vendor_ids' => 'array',
        ]);

        // Öne çıkan ürünleri güncelle
        if ($request->has('featured_product_ids')) {
            // Önce tüm ürünlerin featured durumunu false yap
            Product::where('is_featured', true)->update(['is_featured' => false]);
            
            // Seçilen ürünleri featured yap
            if (!empty($request->featured_product_ids)) {
                Product::whereIn('id', $request->featured_product_ids)->update(['is_featured' => true]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Ana sayfa ayarları başarıyla güncellendi!'
        ]);
    }

    /**
     * Footer Management Methods
     */
    
    /**
     * Get all footer items
     */
    public function getFooterItems(Request $request)
    {
        $items = FooterItem::orderBy('section')
                          ->orderBy('sort_order')
                          ->orderBy('title')
                          ->get();
        
        return response()->json([
            'success' => true,
            'data' => $items,
            'sections' => FooterItem::getSectionNames(),
            'count' => $items->count()
        ]);
    }
    
    
    /**
     * Get single footer item
     */
    public function getFooterItem($id)
    {
        $item = FooterItem::findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data' => $item
        ]);
    }
    
    /**
     * Create new footer item
     */
    public function createFooterItem(Request $request)
    {
        $request->validate([
            'section' => 'required|in:kurumsal,ticaret,social,mobile,support',
            'title' => 'required|string|max:255',
            'url' => 'nullable|string|max:500',
            'icon' => 'nullable|string|max:100',
            'button_text' => 'nullable|string|max:255',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean'
        ]);
        
        $footerItem = FooterItem::create($request->all());
        
        // Clear footer cache
        $this->clearFooterCache();
        
        return response()->json([
            'success' => true,
            'message' => 'Footer öğesi başarıyla oluşturuldu!',
            'data' => $footerItem
        ]);
    }
    
    /**
     * Update footer item
     */
    public function updateFooterItem(Request $request, $id)
    {
        $footerItem = FooterItem::findOrFail($id);
        
        $request->validate([
            'section' => 'sometimes|in:kurumsal,ticaret,social,mobile,support',
            'title' => 'sometimes|string|max:255',
            'url' => 'nullable|url',
            'icon' => 'nullable|string|max:50',
            'button_text' => 'nullable|string|max:255',
            'sort_order' => 'sometimes|integer|min:0',
            'is_active' => 'sometimes|boolean',
            'extra_data' => 'nullable|array'
        ]);
        
        $footerItem->update($request->all());
        
        // Clear footer cache
        $this->clearFooterCache();
        
        return response()->json([
            'success' => true,
            'message' => 'Footer öğesi başarıyla güncellendi!',
            'data' => $footerItem
        ]);
    }
    
    /**
     * Delete footer item
     */
    public function deleteFooterItem($id)
    {
        $footerItem = FooterItem::findOrFail($id);
        $footerItem->delete();
        
        // Clear footer cache
        $this->clearFooterCache();
        
        return response()->json([
            'success' => true,
            'message' => 'Footer öğesi başarıyla silindi!'
        ]);
    }
    
    /**
     * Toggle footer item status
     */
    public function toggleFooterItem(Request $request, $id)
    {
        $footerItem = FooterItem::findOrFail($id);
        $footerItem->update(['is_active' => !$footerItem->is_active]);
        
        // Clear footer cache
        $this->clearFooterCache();
        
        return response()->json([
            'success' => true,
            'message' => 'Footer öğesi durumu güncellendi!',
            'data' => $footerItem
        ]);
    }
    
    /**
     * Regenerate footer cache
     */
    public function regenerateFooter()
    {
        $this->clearFooterCache();
        
        return response()->json([
            'success' => true,
            'message' => 'Footer cache başarıyla yenilendi!'
        ]);
    }
    
    /**
     * Clear footer cache
     */
    private function clearFooterCache()
    {
        $cacheFile = public_path('cache/footer.html');
        if (file_exists($cacheFile)) {
            unlink($cacheFile);
        }
    }

    /**
     * ====================================
     * TOP MENU MANAGEMENT
     * ====================================
     */

    /**
     * Display top menu management page
     */
    public function topMenuManagement()
    {
        $menuItems = TopMenuItem::with('category')
            ->orderBy('sort_order')
            ->get();
            
        // Kategorileri tree yapısında yükle
        $categories = Category::with(['children.children.children'])
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
            
        return view('admin.top-menu-management', compact('menuItems', 'categories'));
    }

    /**
     * Store new top menu item
     */
    public function storeTopMenuItem(Request $request)
    {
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

        // Resim yükleme işlemi
        if ($request->hasFile('icon_image')) {
            $image = $request->file('icon_image');
            $imageName = 'menu_icon_' . time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('menu-icons', $imageName, 'public');
            $validated['icon_image'] = $imagePath;
        }

        $menuItem = TopMenuItem::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Menü öğesi başarıyla oluşturuldu!',
            'data' => $menuItem
        ]);
    }

    /**
     * Get single top menu item
     */
    public function getTopMenuItem($id)
    {
        $menuItem = TopMenuItem::with('category')->findOrFail($id);
        return response()->json($menuItem);
    }

    /**
     * Update top menu item
     */
    public function updateTopMenuItem(Request $request, $id)
    {
        $menuItem = TopMenuItem::findOrFail($id);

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

        // Resim yükleme işlemi
        if ($request->hasFile('icon_image')) {
            // Eski resmi sil
            if ($menuItem->icon_image && \Storage::disk('public')->exists($menuItem->icon_image)) {
                \Storage::disk('public')->delete($menuItem->icon_image);
            }
            
            $image = $request->file('icon_image');
            $imageName = 'menu_icon_' . time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('menu-icons', $imageName, 'public');
            $validated['icon_image'] = $imagePath;
        }

        $menuItem->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Menü öğesi başarıyla güncellendi!',
            'data' => $menuItem
        ]);
    }

    /**
     * Toggle top menu item status
     */
    public function toggleTopMenuItem(Request $request, $id)
    {
        $menuItem = TopMenuItem::findOrFail($id);
        $menuItem->update([
            'is_active' => $request->is_active ?? !$menuItem->is_active
        ]);

        // Cache'leri temizle
        Cache::forget('top_menu_items');
        \Artisan::call('cache:clear');
        \Artisan::call('view:clear');

        return response()->json([
            'success' => true,
            'message' => 'Durum başarıyla güncellendi!',
            'is_active' => $menuItem->is_active
        ]);
    }

    /**
     * Delete top menu item
     */
    public function deleteTopMenuItem($id)
    {
        $menuItem = TopMenuItem::findOrFail($id);
        $menuItem->delete();

        return response()->json([
            'success' => true,
            'message' => 'Menü öğesi başarıyla silindi!'
        ]);
    }

    /**
     * Show category import page
     */
    public function importCategoriesPage()
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        $stats = [
            'total' => DB::connection('products_db')->table('categories')->count(),
            'marketplace' => DB::connection('products_db')->table('categories')->where('source', 'trendyol')->orWhere('source', 'marketplace')->count(),
            'n11' => DB::connection('products_db')->table('categories')->where('source', 'n11')->count(),
            'manual' => DB::connection('products_db')->table('categories')->whereNull('source')->count(),
        ];

        return view('admin.categories.import', compact('stats'));
    }

    /**
     * Process category import
     */
    public function importCategories(Request $request)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $source = $request->input('source', 'trendyol');
            $jsonData = null;

            // Check if file uploaded
            if ($request->hasFile('json_file')) {
                $file = $request->file('json_file');
                $jsonData = file_get_contents($file->getRealPath());
            } 
            // Check if JSON pasted
            elseif ($request->has('json_content') && !empty($request->input('json_content'))) {
                $jsonData = $request->input('json_content');
            }

            if (!$jsonData) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lütfen bir JSON dosyası yükleyin veya JSON içeriği yapıştırın.'
                ], 400);
            }

            // Parse JSON
            $data = json_decode($jsonData, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                return response()->json([
                    'success' => false,
                    'message' => 'Geçersiz JSON formatı: ' . json_last_error_msg()
                ], 400);
            }

            // Process categories
            $categories = $this->flattenCategories($data);
            
            $imported = 0;
            $updated = 0;
            $errors = [];

            foreach ($categories as $category) {
                try {
                    $result = $this->importCategory($category, $source);
                    if ($result['action'] === 'created') {
                        $imported++;
                    } else {
                        $updated++;
                    }
                } catch (\Exception $e) {
                    $errors[] = $category['name'] . ': ' . $e->getMessage();
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Kategoriler başarıyla import edildi!',
                'stats' => [
                    'total' => count($categories),
                    'imported' => $imported,
                    'updated' => $updated,
                    'errors' => count($errors)
                ],
                'errors' => $errors
            ]);

        } catch (\Exception $e) {
            \Log::error('Category import error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Import sırasında hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    private function flattenCategories($data, $parentId = null, $level = 0)
    {
        $result = [];

        // Handle different JSON structures
        if (isset($data['categories'])) {
            $categories = $data['categories'];
        } elseif (isset($data['result'])) {
            $categories = $data['result'];
        } elseif (is_array($data) && isset($data[0])) {
            $categories = $data;
        } else {
            $categories = [$data];
        }

        foreach ($categories as $category) {
            if (!is_array($category)) {
                continue;
            }

            // Extract category data
            $categoryData = [
                'id' => $category['id'] ?? $category['categoryId'] ?? null,
                'name' => $category['name'] ?? $category['categoryName'] ?? 'Bilinmeyen',
                'parent_id' => $parentId,
                'level' => $level,
                'external_id' => $category['id'] ?? $category['categoryId'] ?? null,
                'path' => $category['path'] ?? null,
            ];

            $result[] = $categoryData;

            // Process subcategories
            if (isset($category['subCategories']) && is_array($category['subCategories'])) {
                $subCategories = $this->flattenCategories(
                    ['categories' => $category['subCategories']], 
                    $categoryData['id'], 
                    $level + 1
                );
                $result = array_merge($result, $subCategories);
            } elseif (isset($category['children']) && is_array($category['children'])) {
                $subCategories = $this->flattenCategories(
                    ['categories' => $category['children']], 
                    $categoryData['id'], 
                    $level + 1
                );
                $result = array_merge($result, $subCategories);
            }
        }

        return $result;
    }

    private function importCategory($categoryData, $source = 'trendyol')
    {
        // Check if category already exists
        $existing = DB::connection('products_db')
            ->table('categories')
            ->where('external_id', $categoryData['external_id'])
            ->where('source', $source)
            ->first();

        if ($existing) {
            // Update existing category
            DB::connection('products_db')
                ->table('categories')
                ->where('id', $existing->id)
                ->update([
                    'name' => $categoryData['name'],
                    'level' => $categoryData['level'],
                    'updated_at' => now(),
                ]);
            return ['action' => 'updated', 'id' => $existing->id];
        }

        // Generate slug
        $slug = Str::slug($categoryData['name']);
        
        // Ensure unique slug
        $baseSlug = $slug;
        $counter = 1;
        while (DB::connection('products_db')->table('categories')->where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        // Find parent_id in our database if parent_external_id exists
        $parentId = null;
        if ($categoryData['parent_id']) {
            $parent = DB::connection('products_db')
                ->table('categories')
                ->where('external_id', $categoryData['parent_id'])
                ->where('source', $source)
                ->first();
            
            if ($parent) {
                $parentId = $parent->id;
            }
        }

        // Insert new category
        $id = DB::connection('products_db')->table('categories')->insertGetId([
            'name' => $categoryData['name'],
            'slug' => $slug,
            'parent_id' => $parentId,
            'level' => $categoryData['level'],
            'external_id' => $categoryData['external_id'],
            'source' => $source,
            'path' => $categoryData['path'],
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return ['action' => 'created', 'id' => $id];
    }
}
