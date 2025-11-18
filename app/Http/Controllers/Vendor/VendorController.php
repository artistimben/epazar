<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\CategoryAttribute;
use App\Models\ProductAttributeValue;

/**
 * Vendor Controller - Satıcı Yönetim Sistemi
 * 
 * Features:
 * - Vendor dashboard
 * - Product management
 * - Order management
 * - Sales analytics
 * - Inventory management
 * - Marketing tools
 */
class VendorController extends Controller
{
    /**
     * Vendor Dashboard
     */
    public function dashboard(): View|\Illuminate\Http\RedirectResponse
    {
        try {
            $user = Auth::user();
            
            // Mikroservis mimarisi: Manuel cross-database sorgu
            $vendor = DB::connection('products_db')
                ->table('vendors')
                ->where('user_id', $user->id)
                ->first();
            
            if (!$vendor) {
                \Log::warning('Vendor profile not found', ['user_id' => $user->id]);
                return response()->view('errors.403', [
                    'error_message' => 'Bu kullanıcının satıcı kaydı bulunamadı. Lütfen satıcı hesabı ile giriş yapın.'
                ], 403);
            }
            
            $vendorId = $vendor->id;
            
            $cacheKey = "vendor_dashboard_{$vendorId}";
            
            $stats = Cache::remember($cacheKey, 300, function () use ($vendorId) {
                return [
                    'total_products' => DB::connection('products_db')->table('products')->where('vendor_id', $vendorId)->count(),
                    'active_products' => DB::connection('products_db')->table('products')->where('vendor_id', $vendorId)->where('is_active', true)->count(),
                    'pending_approval' => DB::connection('products_db')->table('products')
                        ->where('vendor_id', $vendorId)
                        ->where('admin_approved', false)
                        ->where('admin_rejected', false)
                        ->count(),
                    'rejected_products' => DB::connection('products_db')->table('products')
                        ->where('vendor_id', $vendorId)
                        ->where('admin_rejected', true)
                        ->count(),
                    'total_orders' => DB::connection('orders_db')->table('order_items')->where('vendor_id', $vendorId)->count(),
                    'total_sales' => DB::connection('orders_db')->table('order_items')->where('vendor_id', $vendorId)->sum(DB::raw('quantity * unit_price')),
                    'pending_orders' => DB::connection('orders_db')->table('order_items')
                        ->join('orders', 'order_items.order_id', '=', 'orders.id')
                        ->where('order_items.vendor_id', $vendorId)
                        ->where('orders.status', 'pending')
                        ->count(),
                    'low_stock_products' => DB::connection('products_db')->table('products')
                        ->where('vendor_id', $vendorId)
                        ->where('stock_quantity', '<=', 10)
                        ->count(),
                ];
            });

            // Recent orders
            $recentOrders = collect([]);
            try {
                $recentOrders = DB::connection('orders_db')->table('order_items')
                    ->join('orders', 'order_items.order_id', '=', 'orders.id')
                    ->join('products_db.products', 'order_items.product_id', '=', 'products.id')
                    ->where('order_items.vendor_id', $vendorId)
                    ->select('orders.*', 'orders.user_id as customer_id', 'products.name as product_name', 'order_items.quantity', 'order_items.unit_price', 'order_items.total_price')
                    ->orderBy('orders.created_at', 'desc')
                    ->limit(10)
                    ->get();
                
                // Get customer names for orders
                $customerIds = $recentOrders->pluck('customer_id')->unique()->filter();
                if ($customerIds->isNotEmpty()) {
                    $customersData = DB::connection('users_db')
                        ->table('users')
                        ->whereIn('id', $customerIds)
                        ->select('id', 'name', 'email')
                        ->get()
                        ->keyBy('id');
                    
                    foreach ($recentOrders as $order) {
                        if (isset($order->customer_id) && isset($customersData[$order->customer_id])) {
                            $order->customer_name = $customersData[$order->customer_id]->name;
                            $order->customer_email = $customersData[$order->customer_id]->email;
                        } else {
                            $order->customer_name = 'Bilinmiyor';
                            $order->customer_email = null;
                        }
                    }
                } else {
                    foreach ($recentOrders as $order) {
                        $order->customer_name = 'Bilinmiyor';
                        $order->customer_email = null;
                    }
                }
            } catch (\Exception $e) {
                \Log::error('Vendor dashboard recent orders error: ' . $e->getMessage());
                // Continue without recent orders
            }

            // Top selling products
            $topProducts = collect([]);
            try {
                $topProducts = DB::connection('orders_db')->table('order_items')
                    ->join('products_db.products', 'order_items.product_id', '=', 'products.id')
                    ->where('order_items.vendor_id', $vendorId)
                    ->select('products.name', DB::raw('SUM(order_items.quantity) as total_sold'))
                    ->groupBy('products.id', 'products.name')
                    ->orderBy('total_sold', 'desc')
                    ->limit(5)
                    ->get();
            } catch (\Exception $e) {
                \Log::error('Vendor dashboard top products error: ' . $e->getMessage());
                // Continue without top products
            }

            return view('vendor.dashboard', compact('stats', 'recentOrders', 'topProducts'));
            
        } catch (\Exception $e) {
            \Log::error('Vendor dashboard error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('vendor.dashboard')->with('error', 'Dashboard yüklenirken bir hata oluştu. Lütfen sayfayı yenileyin.');
        }
    }

    /**
     * Product Management
     */
    public function products(Request $request): View
    {
        $vendorId = $this->getVendorId();
        
        $query = DB::connection('products_db')->table('products')
            ->leftJoin('catalog_db.categories', 'products.category_id', '=', 'categories.id')
            ->where('products.vendor_id', $vendorId)
            ->select('products.*', 'categories.name as category_name');

        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('products.name', 'LIKE', "%{$request->search}%")
                  ->orWhere('products.sku', 'LIKE', "%{$request->search}%");
            });
        }

        // Tab filtering
        if ($request->has('tab')) {
            if ($request->tab === 'active') {
                $query->where('products.is_active', true);
            } elseif ($request->tab === 'pending') {
                $query->where('products.admin_approved', false)
                      ->where('products.admin_rejected', false);
            } elseif ($request->tab === 'inactive') {
                $query->where('products.is_active', false);
            }
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('products.is_active', $request->status === 'active');
        }

        // Filter by stock status
        if ($request->has('stock') && $request->stock) {
            if ($request->stock === 'low_stock') {
                $query->where('products.stock_quantity', '<=', 10);
            } elseif ($request->stock === 'out_of_stock') {
                $query->where('products.stock_quantity', '=', 0);
            } elseif ($request->stock === 'in_stock') {
                $query->where('products.stock_quantity', '>', 0);
            }
        }

        // Additional filters
        if ($request->has('barcode') && $request->barcode) {
            $query->where('products.barcode', 'LIKE', "%{$request->barcode}%");
        }

        if ($request->has('sku') && $request->sku) {
            $query->where('products.sku', 'LIKE', "%{$request->sku}%");
        }

        if ($request->has('category') && $request->category) {
            $query->where('products.category_id', $request->category);
        }

        $perPage = $request->get('per_page', 20);
        $products = $query->orderBy('products.created_at', 'desc')
                         ->paginate($perPage)
                         ->withQueryString();

        $categories = DB::connection('catalog_db')->table('categories')->orderBy('name')->get();

        // Tab istatistikleri
        $tabStats = [
            'all' => DB::connection('products_db')->table('products')->where('vendor_id', $vendorId)->count(),
            'active' => DB::connection('products_db')->table('products')->where('vendor_id', $vendorId)->where('is_active', true)->count(),
            'pending' => DB::connection('products_db')->table('products')
                ->where('vendor_id', $vendorId)
                ->where('admin_approved', false)
                ->where('admin_rejected', false)
                ->count(),
            'inactive' => DB::connection('products_db')->table('products')->where('vendor_id', $vendorId)->where('is_active', false)->count(),
        ];

        return view('vendor.products.index', compact('products', 'categories', 'tabStats'));
    }

    /**
     * Pending Approval Products
     */
    public function pendingProducts(Request $request): View
    {
        $vendorId = $this->getVendorId();
        
        $query = DB::connection('products_db')->table('products')
            ->leftJoin('catalog_db.categories', 'products.category_id', '=', 'categories.id')
            ->where('products.vendor_id', $vendorId)
            ->where('products.admin_approved', false)
            ->where('products.admin_rejected', false)
            ->select(
                'products.id',
                'products.name',
                'products.sku',
                'products.price',
                'products.stock_quantity',
                'products.main_image',
                'products.gallery',
                'products.created_at',
                'categories.name as category_name'
            );

        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('products.name', 'LIKE', "%{$request->search}%")
                  ->orWhere('products.sku', 'LIKE', "%{$request->search}%");
            });
        }

        $products = $query->orderBy('products.created_at', 'desc')
                         ->paginate(20);

        $stats = [
            'pending' => DB::connection('products_db')->table('products')
                ->where('vendor_id', $vendorId)
                ->where('admin_approved', false)
                ->where('admin_rejected', false)
                ->count()
        ];

        return view('vendor.products.pending', compact('products', 'stats'));
    }

    /**
     * Rejected Products
     */
    public function rejectedProducts(Request $request): View
    {
        $vendorId = $this->getVendorId();
        
        $query = DB::connection('products_db')->table('products')
            ->leftJoin('catalog_db.categories', 'products.category_id', '=', 'categories.id')
            ->where('products.vendor_id', $vendorId)
            ->where('products.admin_rejected', true)
            ->select(
                'products.id',
                'products.name',
                'products.sku',
                'products.main_image',
                'products.gallery',
                'products.rejection_reason',
                'products.admin_rejected_at',
                'categories.name as category_name'
            );

        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('products.name', 'LIKE', "%{$request->search}%")
                  ->orWhere('products.sku', 'LIKE', "%{$request->search}%");
            });
        }

        $products = $query->orderBy('products.admin_rejected_at', 'desc')
                         ->paginate(20);

        $stats = [
            'rejected' => DB::connection('products_db')->table('products')
                ->where('vendor_id', $vendorId)
                ->where('admin_rejected', true)
                ->count()
        ];

        return view('vendor.products.rejected', compact('products', 'stats'));
    }

    /**
     * Resubmit Rejected Product
     */
    public function resubmitProduct($id)
    {
        try {
            $vendorId = $this->getVendorId();
            
            $product = DB::connection('products_db')
                ->table('products')
                ->where('id', $id)
                ->where('vendor_id', $vendorId)
                ->first();

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ürün bulunamadı'
                ], 404);
            }

            if (!$product->admin_rejected) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu ürün reddedilmemiş'
                ], 400);
            }

            DB::connection('products_db')
                ->table('products')
                ->where('id', $id)
                ->update([
                    'admin_rejected' => false,
                    'rejection_reason' => null,
                    'admin_rejected_at' => null,
                    'admin_approved' => false,
                    'admin_approved_at' => null,
                    'updated_at' => now()
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Ürün tekrar onaya gönderildi'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Bir hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Add New Product
     */
    public function createProduct(): View
    {
        // Sadece leaf node kategorileri getir (alt kategorisi olmayan)
        $categories = DB::table('categories as c')
            ->leftJoin('categories as children', 'c.id', '=', 'children.parent_id')
            ->whereNull('children.id')  // Alt kategorisi olmayanlar
            ->select('c.id', 'c.name', 'c.parent_id')
            ->orderBy('c.name')
            ->get();
        
        // Parent bilgilerini ekle (breadcrumb için)
        foreach ($categories as $category) {
            $parents = [];
            $currentId = $category->parent_id;
            while ($currentId) {
                $parent = DB::connection('catalog_db')->table('categories')->find($currentId);
                if ($parent) {
                    array_unshift($parents, $parent->name);
                    $currentId = $parent->parent_id;
                } else {
                    break;
                }
            }
            $category->full_path = !empty($parents) 
                ? implode(' > ', $parents) . ' > ' . $category->name 
                : $category->name;
        }
        
        $carriers = DB::connection('products_db')
            ->table('carriers')
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
        
        return view('vendor.products.create', compact('categories', 'carriers'));
    }

    /**
     * Store New Product
     */
    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => [
                'required',
                'exists:categories,id',
                function ($attribute, $value, $fail) {
                    // Kategorinin leaf node olduğunu kontrol et
                    $hasChildren = DB::connection('catalog_db')->table('categories')
                        ->where('parent_id', $value)
                        ->exists();
                    
                    if ($hasChildren) {
                        $fail('Lütfen en alt seviye bir kategori seçin. Seçtiğiniz kategorinin alt kategorileri var.');
                    }
                },
            ],
            'price' => 'required|numeric|min:0',
            'currency' => 'required|in:TRY,USD,EUR',
            'stock_quantity' => 'required|integer|min:0',
            'short_description' => 'required|string|max:500',
            'long_description' => 'required|string',
            'sku' => 'nullable|string|unique:products_db.products,sku',
            'barcode' => [
                'required',
                'string',
                'regex:/^[0-9]{8}$|^[0-9]{12,13}$|^[0-9]{14}$/',
                'unique:products_db.products,barcode',
                function ($attribute, $value, $fail) {
                    // EAN/UPC checksum validation
                    if (!$this->validateBarcodeChecksum($value)) {
                        $fail('Barkod geçersiz. Lütfen kontrol hanesi doğru bir barkod giriniz.');
                    }
                },
            ],
            'compare_price' => 'nullable|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'min_stock_level' => 'nullable|integer|min:0',
            'weight' => 'nullable|numeric|min:0',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Validate required category attributes
        $requiredAttributes = DB::connection('catalog_db')
            ->table('category_attributes')
            ->where('category_id', $request->category_id)
            ->where('is_required', true)
            ->where('is_active', true)
            ->get();

        $missingAttributes = [];
        foreach ($requiredAttributes as $attribute) {
            $value = $request->input("category_attributes.{$attribute->id}");
            
            // Check if the attribute value is empty
            if (empty($value) || (is_array($value) && count($value) === 0)) {
                $missingAttributes[] = $attribute->name;
            }
        }

        if (!empty($missingAttributes)) {
            return back()
                ->withErrors([
                    'category_attributes' => 'Lütfen şu zorunlu kategori özelliklerini doldurun: ' . implode(', ', $missingAttributes)
                ])
                ->withInput();
        }

        $vendorId = $this->getVendorId();

        // Generate unique slug
        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $counter = 1;
        while (DB::connection('products_db')->table('products')->where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        $productData = [
            'vendor_id' => $vendorId,
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->long_description,
            'short_description' => $request->short_description,
            'sku' => $request->sku ?: 'SKU-' . time(),
            'barcode' => $request->barcode,
            'price' => $request->price,
            'currency' => $request->input('currency', 'TRY'),
            'compare_price' => $request->compare_price,
            'cost_price' => $request->cost_price,
            'stock_quantity' => $request->stock_quantity,
            'min_stock_level' => $request->min_stock_level ?: 0,
            'weight' => $request->weight,
            'carrier_id' => $request->carrier_id,
            'shipping_cost' => $request->shipping_cost,
            'shipping_weight' => $request->shipping_weight,
            'shipping_desi' => $request->shipping_desi,
            'is_active' => $request->has('is_active'),
            'is_featured' => false, // Yeni ürünler varsayılan olarak öne çıkan değildir, sadece admin ayarlayabilir
            'created_at' => now(),
            'updated_at' => now(),
        ];

        $productId = DB::connection('products_db')->table('products')->insertGetId($productData);

        // Handle image uploads
        if ($request->hasFile('images')) {
            $galleryImages = [];
            $mainImage = null;
            
            foreach ($request->file('images') as $index => $image) {
                $filename = time() . '_' . $image->getClientOriginalName();
                $path = public_path('images/products/' . $productId);
                
                // Create directory if it doesn't exist
                if (!file_exists($path)) {
                    mkdir($path, 0755, true);
                }
                
                $image->move($path, $filename);
                $fullPath = 'images/products/' . $productId . '/' . $filename;
                
                if ($index === 0) {
                    $mainImage = $fullPath;
                }
                $galleryImages[] = $fullPath;
            }
            
            DB::connection('products_db')->table('products')
                ->where('id', $productId)
                ->update([
                    'main_image' => $mainImage,
                    'gallery' => json_encode($galleryImages)
                ]);
        }

        // Handle category attributes
        if ($request->has('category_attributes')) {
            $categoryAttributes = $request->input('category_attributes');
            
            foreach ($categoryAttributes as $attributeId => $value) {
                if (!empty($value)) {
                    // Handle multiselect values
                    if (is_array($value)) {
                        $value = json_encode($value);
                    }
                    
                    DB::connection('products_db')->table('product_attribute_values')->insert([
                        'product_id' => $productId,
                        'category_attribute_id' => $attributeId,
                        'value' => $value,
                        'display_value' => $value,
                        'is_variant' => false,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        return redirect()->route('vendor.products')->with('success', 'Ürün başarıyla eklendi.');
    }

    /**
     * Edit Product
     */
    public function editProduct(Request $request, $id)
    {
        $vendorId = $this->getVendorId();
        
        $product = DB::connection('products_db')->table('products')
            ->where('id', $id)
            ->where('vendor_id', $vendorId)
            ->first();

        if (!$product) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ürün bulunamadı'
                ], 404);
            }
            abort(404, 'Ürün bulunamadı');
        }

        // Sadece leaf node kategorileri getir (alt kategorisi olmayan)
        $categories = DB::connection('catalog_db')->table('categories as c')
            ->leftJoin('categories as children', 'c.id', '=', 'children.parent_id')
            ->whereNull('children.id')  // Alt kategorisi olmayanlar
            ->select('c.id', 'c.name', 'c.parent_id')
            ->orderBy('c.name')
            ->get();
        
        // Parent bilgilerini ekle (breadcrumb için)
        foreach ($categories as $category) {
            $parents = [];
            $currentId = $category->parent_id;
            while ($currentId) {
                $parent = DB::connection('catalog_db')->table('categories')->find($currentId);
                if ($parent) {
                    array_unshift($parents, $parent->name);
                    $currentId = $parent->parent_id;
                } else {
                    break;
                }
            }
            $category->full_path = !empty($parents) 
                ? implode(' > ', $parents) . ' > ' . $category->name 
                : $category->name;
        }

        // Gallery verilerini decode et
        $gallery = [];
        if ($product->gallery) {
            $decodedGallery = json_decode($product->gallery, true);
            $gallery = is_array($decodedGallery) ? $decodedGallery : [];
        }
        
        // Main image'ı da gallery'ye ekle (eğer varsa)
        if ($product->main_image && !empty($product->main_image)) {
            // Main image'ı gallery'nin başına ekle
            array_unshift($gallery, $product->main_image);
        }

        // AJAX isteği ise JSON dön
        if ($request->ajax() || $request->wantsJson()) {
            // Attributes JSON'unu decode et
            $attributes = [];
            if ($product->attributes) {
                $decodedAttributes = json_decode($product->attributes, true);
                $attributes = is_array($decodedAttributes) ? $decodedAttributes : [];
            }
            
            // Product object'ini array'e çevir ve attributes'ı ekle
            $productData = (array) $product;
            $productData['attributes'] = $attributes;
            
            return response()->json([
                'success' => true,
                'product' => $productData,
                'gallery' => $gallery,
                'categories' => $categories
            ]);
        }

        // Normal istek ise view dön
        $carriers = DB::connection('products_db')
            ->table('carriers')
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
        
        return view('vendor.products.edit', compact('product', 'categories', 'carriers'));
    }

    /**
     * Get category attributes for AJAX request
     */
    public function getCategoryAttributes(Request $request)
    {
        $categoryId = $request->input('category_id');
        
        if (!$categoryId) {
            return response()->json(['success' => false, 'message' => 'Kategori ID gerekli']);
        }
        
        $attributes = DB::connection('catalog_db')
            ->table('category_attributes')
            ->where('category_id', $categoryId)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(function($attr) {
                // Options JSON ise decode et
                if ($attr->options && is_string($attr->options)) {
                    $attr->options = json_decode($attr->options, true);
                }
                return $attr;
            });
        
        return response()->json([
            'success' => true,
            'attributes' => $attributes
        ]);
    }

    /**
     * Get product attribute values for editing
     */
    public function getProductAttributes(Request $request, $productId)
    {
        $attributeValues = ProductAttributeValue::where('product_id', $productId)->get();
        $values = [];
        
        foreach ($attributeValues as $attrValue) {
            $values[$attrValue->category_attribute_id] = $attrValue->value;
        }
        
        return response()->json([
            'success' => true,
            'values' => $values
        ]);
    }

    /**
     * Update Product
     */
    public function updateProduct(Request $request, $id)
    {
        $vendorId = $this->getVendorId();
        
        $product = DB::connection('products_db')->table('products')
            ->where('id', $id)
            ->where('vendor_id', $vendorId)
            ->first();

        if (!$product) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ürün bulunamadı'
                ], 404);
            }
            abort(404, 'Ürün bulunamadı');
        }

        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'category_id' => 'required|exists:catalog_db.categories,id',
                'price' => 'required|numeric|min:0',
                'currency' => 'required|in:TRY,USD,EUR',
                'stock_quantity' => 'nullable|integer|min:0',
                'short_description' => 'required|string|max:500',
                'long_description' => 'required|string',
                'sku' => 'nullable|string|unique:products_db.products,sku,' . $id,
                'barcode' => [
                    'required',
                    'string',
                    'regex:/^[0-9]{8}$|^[0-9]{12,13}$|^[0-9]{14}$/',
                    'unique:products_db.products,barcode,' . $id,
                    function ($attribute, $value, $fail) {
                        // EAN/UPC checksum validation
                        if (!$this->validateBarcodeChecksum($value)) {
                            $fail('Barkod geçersiz. Lütfen kontrol hanesi doğru bir barkod giriniz.');
                        }
                    },
                ],
                'compare_price' => 'nullable|numeric|min:0',
                'cost_price' => 'nullable|numeric|min:0',
                'min_stock_level' => 'nullable|integer|min:0',
                'weight' => 'nullable|numeric|min:0',
                'images' => 'nullable|array',
                'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Doğrulama hatası',
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        }

        // Generate unique slug if name changed
        $slug = Str::slug($request->name);
        if ($slug !== $product->slug) {
            $originalSlug = $slug;
            $counter = 1;
            while (DB::connection('products_db')->table('products')->where('slug', $slug)->where('id', '!=', $id)->exists()) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }
        }

        $updateData = [
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->long_description,
            'short_description' => $request->short_description,
            'price' => $request->price,
            'currency' => $request->input('currency', 'TRY'),
            'compare_price' => $request->compare_price,
            'cost_price' => $request->cost_price,
            'vat_rate' => $request->input('vat_rate', 0),
            'stock_quantity' => $request->stock_quantity,
            'min_stock_level' => $request->min_stock_level ?: 0,
            'weight' => $request->weight,
            'carrier_id' => $request->carrier_id,
            'shipping_cost' => $request->shipping_cost,
            'shipping_weight' => $request->shipping_weight,
            'shipping_desi' => $request->shipping_desi,
            'sku' => $request->sku,
            'barcode' => $request->barcode,
            'is_active' => $request->has('is_active'),
            // is_featured sadece admin tarafından ayarlanabilir, bu yüzden burada güncellenmez
            'updated_at' => now(),
        ];

        // Ürün özelliklerini işle (attributes JSON)
        if ($request->has('attributes')) {
            $attributesJson = $request->input('attributes');
            
            // JSON string ise decode et
            if (is_string($attributesJson)) {
                $attributes = json_decode($attributesJson, true);
            } else {
                $attributes = $attributesJson;
            }
            
            // Geçerli bir array ise kaydet
            if (is_array($attributes) && !empty($attributes)) {
                $updateData['attributes'] = json_encode($attributes);
            }
        }

        DB::connection('products_db')->table('products')->where('id', $id)->update($updateData);

        // Handle image uploads
        if ($request->hasFile('images')) {
            // Mevcut resimleri al - array olduğundan emin ol
            $existingGallery = [];
            if ($product->gallery) {
                $decodedGallery = json_decode($product->gallery, true);
                $existingGallery = is_array($decodedGallery) ? $decodedGallery : [];
            }
            $newGalleryImages = [];
            
            // Create directory if it doesn't exist
            $path = public_path('images/products/' . $id);
            if (!file_exists($path)) {
                mkdir($path, 0755, true);
            }
            
            foreach ($request->file('images') as $index => $image) {
                $filename = time() . '_' . $index . '_' . $image->getClientOriginalName();
                $image->move($path, $filename);
                $fullPath = 'images/products/' . $id . '/' . $filename;
                $newGalleryImages[] = $fullPath;
            }
            
            // Yeni resimleri mevcut resimlere ekle - array_merge güvenli
            $allGalleryImages = array_merge($existingGallery, $newGalleryImages);
            
            // Ana resim yoksa ilk resmi ana resim yap
            $mainImage = $product->main_image;
            if (!$mainImage && count($allGalleryImages) > 0) {
                $mainImage = $allGalleryImages[0];
            }
            
            // Update the product with combined images
            DB::connection('products_db')->table('products')
                ->where('id', $id)
                ->update([
                    'main_image' => $mainImage,
                    'gallery' => json_encode($allGalleryImages),
                    'updated_at' => now()
                ]);
        }

        // Handle category attributes update
        if ($request->has('category_attributes')) {
            // Önce mevcut özellik değerlerini sil
            ProductAttributeValue::where('product_id', $id)->delete();
            
            $categoryAttributes = $request->input('category_attributes');
            
            foreach ($categoryAttributes as $attributeId => $value) {
                if (!empty($value)) {
                    // Handle multiselect values
                    if (is_array($value)) {
                        $value = json_encode($value);
                    }
                    
                    ProductAttributeValue::create([
                        'product_id' => $id,
                        'category_attribute_id' => $attributeId,
                        'value' => $value,
                        'display_value' => $value,
                    ]);
                }
            }
        }

        // AJAX isteği ise JSON dön
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Ürün başarıyla güncellendi.'
            ]);
        }

        return redirect()->route('vendor.products')->with('success', 'Ürün başarıyla güncellendi.');
    }

    /**
     * Delete Product Image
     */
    public function deleteProductImage(Request $request, $id)
    {
        $vendorId = $this->getVendorId();
        
        $product = DB::connection('products_db')->table('products')
            ->where('id', $id)
            ->where('vendor_id', $vendorId)
            ->first();

        if (!$product) {
            return response()->json(['error' => 'Ürün bulunamadı'], 404);
        }

        $request->validate([
            'image_type' => 'required|in:main,gallery',
            'image_path' => 'required|string'
        ]);

        try {
            if ($request->image_type === 'main') {
                // Delete main image file
                if ($product->main_image && !str_starts_with($product->main_image, 'http')) {
                    $filePath = public_path($product->main_image);
                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }
                }
                
                // Update database - set main_image to null
                DB::connection('products_db')->table('products')
                    ->where('id', $id)
                    ->update(['main_image' => null]);
                    
            } elseif ($request->image_type === 'gallery') {
                // Delete gallery image file
                if (!str_starts_with($request->image_path, 'http')) {
                    $filePath = public_path($request->image_path);
                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }
                }
                
                // Update gallery array
                $gallery = $product->gallery ? json_decode($product->gallery, true) : [];
                $gallery = array_filter($gallery, function($image) use ($request) {
                    return $image !== $request->image_path;
                });
                
                DB::connection('products_db')->table('products')
                    ->where('id', $id)
                    ->update(['gallery' => json_encode(array_values($gallery))]);
            }

            return response()->json(['success' => 'Resim başarıyla silindi']);
            
        } catch (\Exception $e) {
            return response()->json(['error' => 'Resim silinirken hata oluştu: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Remove Product Image (New method for modal)
     */
    public function removeProductImage(Request $request, $id)
    {
        $vendorId = $this->getVendorId();
        
        $product = DB::connection('products_db')->table('products')
            ->where('id', $id)
            ->where('vendor_id', $vendorId)
            ->first();

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Ürün bulunamadı'
            ], 404);
        }

        $request->validate([
            'image_path' => 'required|string',
            'image_index' => 'required|integer'
        ]);

        try {
            // Dosyayı sil
            if (!str_starts_with($request->image_path, 'http')) {
                $filePath = public_path($request->image_path);
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }
            
            // Gallery array'inden resmi çıkar
            $gallery = $product->gallery ? json_decode($product->gallery, true) : [];
            $gallery = array_filter($gallery, function($image) use ($request) {
                return $image !== $request->image_path;
            });
            
            // Ana resimse, yeni ana resim belirle
            $mainImage = $product->main_image;
            if ($mainImage === $request->image_path) {
                $mainImage = count($gallery) > 0 ? $gallery[0] : null;
            }
            
            // Veritabanını güncelle
            DB::connection('products_db')->table('products')
                ->where('id', $id)
                ->update([
                    'main_image' => $mainImage,
                    'gallery' => json_encode(array_values($gallery))
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Resim başarıyla silindi'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Resim silinirken hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Order Management
     */
    public function orders(Request $request): View
    {
        $vendorId = $this->getVendorId();
        
        $query = DB::connection('orders_db')->table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products_db.products', 'order_items.product_id', '=', 'products.id')
            ->where('order_items.vendor_id', $vendorId)
            ->select('orders.*', 'orders.customer_id', 'products.name as product_name', 'order_items.quantity', 'order_items.unit_price as item_price', 'order_items.total_price');

        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('orders.order_number', 'LIKE', "%{$request->search}%")
                  ->orWhere('products.name', 'LIKE', "%{$request->search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('orders.status', $request->status);
        }

        $orders = $query->orderBy('orders.created_at', 'desc')
                       ->paginate(20);

        return view('vendor.orders.index', compact('orders'));
    }

    /**
     * Sales Analytics
     */
    public function analytics(): View
    {
        $vendorId = $this->getVendorId();
        
        $cacheKey = "vendor_analytics_{$vendorId}";
        
        $analytics = Cache::remember($cacheKey, 600, function () use ($vendorId) {
            // Sales data for last 30 days
            $salesData = DB::connection('orders_db')->table('order_items')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->where('order_items.vendor_id', $vendorId)
                ->where('orders.created_at', '>=', now()->subDays(30))
                ->select(DB::raw('DATE(orders.created_at) as date'), DB::raw('SUM(order_items.quantity * order_items.unit_price) as total'))
                ->groupBy('date')
                ->orderBy('date')
                ->get();

            // Top selling products
            $topProducts = DB::connection('orders_db')->table('order_items')
                ->join('products_db.products', 'order_items.product_id', '=', 'products.id')
                ->where('order_items.vendor_id', $vendorId)
                ->select('products.name', DB::raw('SUM(order_items.quantity) as total_sold'), DB::raw('SUM(order_items.quantity * order_items.unit_price) as total_revenue'))
                ->groupBy('products.id', 'products.name')
                ->orderBy('total_sold', 'desc')
                ->limit(10)
                ->get();

            // Monthly revenue
            $monthlyRevenue = DB::connection('orders_db')->table('order_items')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->where('order_items.vendor_id', $vendorId)
                ->where('orders.created_at', '>=', now()->subMonths(12))
                ->select(DB::raw('YEAR(orders.created_at) as year'), DB::raw('MONTH(orders.created_at) as month'), DB::raw('SUM(order_items.quantity * order_items.unit_price) as total'))
                ->groupBy('year', 'month')
                ->orderBy('year', 'desc')
                ->orderBy('month', 'desc')
                ->get();

            return [
                'salesData' => $salesData,
                'topProducts' => $topProducts,
                'monthlyRevenue' => $monthlyRevenue
            ];
        });

        return view('vendor.analytics', compact('analytics'));
    }

    /**
     * Inventory Management
     */
    public function inventory(): View
    {
        $vendorId = $this->getVendorId();
        
        $products = DB::connection('products_db')->table('products')
            ->where('vendor_id', $vendorId)
            ->select('id', 'name', 'sku', 'stock_quantity', 'price', 'is_active')
            ->orderBy('stock_quantity', 'asc')
            ->get();

        return view('vendor.inventory', compact('products'));
    }

    /**
     * Update Inventory
     */
    public function updateInventory(Request $request)
    {
        $request->validate([
            'products' => 'required|array',
            'products.*.id' => 'required|exists:products_db.products,id',
            'products.*.stock_quantity' => 'required|integer|min:0',
        ]);

        $vendorId = $this->getVendorId();

        foreach ($request->products as $productData) {
            DB::connection('products_db')->table('products')
                ->where('id', $productData['id'])
                ->where('vendor_id', $vendorId)
                ->update([
                    'stock_quantity' => $productData['stock_quantity'],
                    'updated_at' => now()
                ]);
        }

        return redirect()->back()->with('success', 'Stok bilgileri başarıyla güncellendi.');
    }

    /**
     * Delete Product
     */
    public function destroyProduct($id)
    {
        try {
            $vendorId = $this->getVendorId();
            
            // Ürünü bul ve sahiplik kontrolü yap
            $product = DB::connection('products_db')->table('products')
                ->where('id', $id)
                ->where('vendor_id', $vendorId)
                ->first();

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ürün bulunamadı veya bu ürün size ait değil.'
                ], 404);
            }

            // Önce ürün resimlerini sil
            if ($product->main_image && !str_starts_with($product->main_image, 'http')) {
                $mainImagePath = public_path($product->main_image);
                if (file_exists($mainImagePath)) {
                    @unlink($mainImagePath);
                }
            }

            // Gallery resimlerini sil
            if ($product->gallery) {
                $gallery = json_decode($product->gallery, true);
                if (is_array($gallery)) {
                    foreach ($gallery as $image) {
                        if (!str_starts_with($image, 'http')) {
                            $imagePath = public_path($image);
                            if (file_exists($imagePath)) {
                                @unlink($imagePath);
                            }
                        }
                    }
                }
            }

            // Ürün özellik değerlerini sil
            ProductAttributeValue::where('product_id', $id)->delete();

            // Ürünü sil
            DB::connection('products_db')->table('products')
                ->where('id', $id)
                ->delete();

            return response()->json([
                'success' => true,
                'message' => 'Ürün başarıyla silindi.'
            ]);

        } catch (\Exception $e) {
            \Log::error('Product deletion error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Ürün silinirken bir hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk Delete Products
     */
    public function bulkDeleteProducts(Request $request)
    {
        try {
            $request->validate([
                'product_ids' => 'required|array',
                'product_ids.*' => 'required|integer',
            ]);

            $vendorId = $this->getVendorId();
            $productIds = $request->product_ids;
            $deletedCount = 0;

            foreach ($productIds as $productId) {
                // Ürünü bul ve sahiplik kontrolü yap
                $product = DB::connection('products_db')->table('products')
                    ->where('id', $productId)
                    ->where('vendor_id', $vendorId)
                    ->first();

                if (!$product) {
                    continue; // Bu ürünü atla
                }

                // Ürün resimlerini sil
                if ($product->main_image && !str_starts_with($product->main_image, 'http')) {
                    $mainImagePath = public_path($product->main_image);
                    if (file_exists($mainImagePath)) {
                        @unlink($mainImagePath);
                    }
                }

                // Gallery resimlerini sil
                if ($product->gallery) {
                    $gallery = json_decode($product->gallery, true);
                    if (is_array($gallery)) {
                        foreach ($gallery as $image) {
                            if (!str_starts_with($image, 'http')) {
                                $imagePath = public_path($image);
                                if (file_exists($imagePath)) {
                                    @unlink($imagePath);
                                }
                            }
                        }
                    }
                }

                // Ürün özellik değerlerini sil
                ProductAttributeValue::where('product_id', $productId)->delete();

                // Ürünü sil
                DB::connection('products_db')->table('products')
                    ->where('id', $productId)
                    ->delete();

                $deletedCount++;
            }

            return response()->json([
                'success' => true,
                'message' => "{$deletedCount} ürün başarıyla silindi.",
                'deleted_count' => $deletedCount
            ]);

        } catch (\Exception $e) {
            \Log::error('Bulk product deletion error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Ürünler silinirken bir hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete All Vendor Products
     */
    public function deleteAllProducts()
    {
        try {
            $vendorId = $this->getVendorId();
            
            // Vendor'a ait tüm ürünleri al
            $products = DB::connection('products_db')->table('products')
                ->where('vendor_id', $vendorId)
                ->get();

            if ($products->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Silinecek ürün bulunamadı.'
                ], 404);
            }

            $deletedCount = 0;

            foreach ($products as $product) {
                // Ürün resimlerini sil
                if ($product->main_image && !str_starts_with($product->main_image, 'http')) {
                    $mainImagePath = public_path($product->main_image);
                    if (file_exists($mainImagePath)) {
                        @unlink($mainImagePath);
                    }
                }

                // Gallery resimlerini sil
                if ($product->gallery) {
                    $gallery = json_decode($product->gallery, true);
                    if (is_array($gallery)) {
                        foreach ($gallery as $image) {
                            if (!str_starts_with($image, 'http')) {
                                $imagePath = public_path($image);
                                if (file_exists($imagePath)) {
                                    @unlink($imagePath);
                                }
                            }
                        }
                    }
                }

                // Ürün özellik değerlerini sil
                ProductAttributeValue::where('product_id', $product->id)->delete();

                $deletedCount++;
            }

            // Tüm ürünleri sil
            DB::connection('products_db')->table('products')
                ->where('vendor_id', $vendorId)
                ->delete();

            return response()->json([
                'success' => true,
                'message' => "Tüm ürünleriniz ({$deletedCount} adet) başarıyla silindi.",
                'deleted_count' => $deletedCount
            ]);

        } catch (\Exception $e) {
            \Log::error('Delete all products error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Ürünler silinirken bir hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Satış Raporları
     */
    public function salesReports(): View
    {
        $vendorId = $this->getVendorId();
        
        $reports = Cache::remember("vendor_sales_reports_{$vendorId}", 600, function () use ($vendorId) {
            // Son 12 ay satış raporu
            $monthlySales = DB::connection('orders_db')->table('order_items')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->where('order_items.vendor_id', $vendorId)
                ->where('orders.created_at', '>=', now()->subMonths(12))
                ->select(
                    DB::raw('YEAR(orders.created_at) as year'),
                    DB::raw('MONTH(orders.created_at) as month'),
                    DB::raw('SUM(order_items.quantity * order_items.unit_price) as total_sales'),
                    DB::raw('SUM(order_items.quantity) as total_quantity'),
                    DB::raw('COUNT(DISTINCT orders.id) as total_orders')
                )
                ->groupBy('year', 'month')
                ->orderBy('year', 'desc')
                ->orderBy('month', 'desc')
                ->get();
            
            // Kategori bazında satışlar
            $categorySales = DB::connection('orders_db')->table('order_items')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->join('products_db.products', 'order_items.product_id', '=', 'products.id')
                ->join('catalog_db.categories', 'products.category_id', '=', 'categories.id')
                ->where('order_items.vendor_id', $vendorId)
                ->where('orders.created_at', '>=', now()->subDays(30))
                ->select(
                    'categories.name as category_name',
                    DB::raw('SUM(order_items.quantity * order_items.unit_price) as total_sales'),
                    DB::raw('SUM(order_items.quantity) as total_quantity')
                )
                ->groupBy('categories.id', 'categories.name')
                ->orderBy('total_sales', 'desc')
                ->get();
            
            return [
                'monthlySales' => $monthlySales,
                'categorySales' => $categorySales
            ];
        });
        
        return view('vendor.reports.sales', compact('reports'));
    }
    
    /**
     * Performans Analizi
     */
    public function performanceAnalysis(): View
    {
        $vendorId = $this->getVendorId();
        
        $analysis = Cache::remember("vendor_performance_{$vendorId}", 300, function () use ($vendorId) {
            // Günlük satış performansı (son 30 gün)
            $dailyPerformance = DB::connection('orders_db')->table('order_items')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->where('order_items.vendor_id', $vendorId)
                ->where('orders.created_at', '>=', now()->subDays(30))
                ->select(
                    DB::raw('DATE(orders.created_at) as date'),
                    DB::raw('SUM(order_items.quantity * order_items.unit_price) as revenue'),
                    DB::raw('COUNT(DISTINCT orders.id) as order_count'),
                    DB::raw('AVG(order_items.quantity * order_items.unit_price) as avg_order_value')
                )
                ->groupBy('date')
                ->orderBy('date', 'desc')
                ->get();
            
            // Ürün performansı
            $productPerformance = DB::connection('orders_db')->table('order_items')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->join('products_db.products', 'order_items.product_id', '=', 'products.id')
                ->where('order_items.vendor_id', $vendorId)
                ->where('orders.created_at', '>=', now()->subDays(30))
                ->select(
                    'products.name',
                    'products.id',
                    DB::raw('SUM(order_items.quantity) as total_sold'),
                    DB::raw('SUM(order_items.quantity * order_items.unit_price) as revenue'),
                    DB::raw('AVG(order_items.unit_price) as avg_price')
                )
                ->groupBy('products.id', 'products.name')
                ->orderBy('total_sold', 'desc')
                ->limit(20)
                ->get();
            
            return [
                'dailyPerformance' => $dailyPerformance,
                'productPerformance' => $productPerformance
            ];
        });
        
        return view('vendor.reports.performance', compact('analysis'));
    }
    
    /**
     * Excel Raporları
     */
    public function excelReports(): View
    {
        $vendorId = $this->getVendorId();
        
        $availableReports = [
            'sales' => 'Satış Raporu',
            'products' => 'Ürün Raporu',
            'orders' => 'Sipariş Raporu',
            'finance' => 'Finans Raporu',
            'inventory' => 'Stok Raporu'
        ];
        
        return view('vendor.reports.excel', compact('availableReports'));
    }
    
    /**
     * Excel Rapor Export
     */
    public function exportExcelReports(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:sales,products,orders,finance,inventory',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date'
        ]);
        
        $vendorId = $this->getVendorId();
        $reportType = $request->report_type;
        $startDate = $request->start_date ?: now()->subDays(30);
        $endDate = $request->end_date ?: now();
        
        // TODO: Excel export implementasyonu
        // Şimdilik placeholder
        return back()->with('info', 'Excel export özelliği yakında eklenecek.');
    }
    
    /**
     * Mesajlaşma
     */
    public function messages(): View
    {
        $vendorId = $this->getVendorId();
        
        // TODO: Mesajlaşma implementasyonu
        return view('vendor.messages.index');
    }
    
    /**
     * Müşteri Yorumları
     */
    public function reviews(): View
    {
        $vendorId = $this->getVendorId();
        
        try {
            // Önce reviews tablosunun var olup olmadığını kontrol et
            $reviewsTableExists = false;
            $connection = null;
            
            // products_db'de kontrol et
            try {
                $reviewsTableExists = DB::connection('products_db')
                    ->getSchemaBuilder()
                    ->hasTable('reviews');
                if ($reviewsTableExists) {
                    $connection = 'products_db';
                }
            } catch (\Exception $e) {
                // products_db'de yok
            }
            
            // Eğer products_db'de yoksa, default connection'da dene
            if (!$reviewsTableExists) {
                try {
                    $reviewsTableExists = DB::getSchemaBuilder()->hasTable('reviews');
                    if ($reviewsTableExists) {
                        $connection = 'default';
                    }
                } catch (\Exception $e) {
                    // Default connection'da da yok
                }
            }
            
            if ($reviewsTableExists && $connection) {
                // Önce vendor'a ait ürünleri al
                $productIds = DB::connection('products_db')
                    ->table('products')
                    ->where('vendor_id', $vendorId)
                    ->pluck('id')
                    ->toArray();
                
                if (empty($productIds)) {
                    // Vendor'a ait ürün yoksa boş liste
                    $reviews = new \Illuminate\Pagination\LengthAwarePaginator(
                        collect([]),
                        0,
                        20,
                        1
                    );
                } else {
                    // Reviews tablosundan verileri çek
                    $reviewsQuery = $connection === 'products_db' 
                        ? DB::connection('products_db')->table('reviews')
                        : DB::table('reviews');
                    
                    $reviews = $reviewsQuery
                        ->whereIn('product_id', $productIds)
                        ->orderBy('created_at', 'desc');
                    
                    // Product isimlerini ayrı sorgu ile al
                    $reviewsData = $reviews->get();
                    
                    // Product isimlerini ekle
                    $productNames = DB::connection('products_db')
                        ->table('products')
                        ->whereIn('id', $productIds)
                        ->pluck('name', 'id')
                        ->toArray();
                    
                    foreach ($reviewsData as $review) {
                        $review->product_name = $productNames[$review->product_id] ?? '-';
                    }
                    
                    // Manual pagination
                    $page = request()->get('page', 1);
                    $perPage = 20;
                    $offset = ($page - 1) * $perPage;
                    $items = $reviewsData->slice($offset, $perPage);
                    
                    $reviews = new \Illuminate\Pagination\LengthAwarePaginator(
                        $items,
                        $reviewsData->count(),
                        $perPage,
                        $page,
                        ['path' => request()->url(), 'query' => request()->query()]
                    );
                }
            } else {
                // Tablo hiç yoksa boş collection döndür
                $reviews = new \Illuminate\Pagination\LengthAwarePaginator(
                    collect([]),
                    0,
                    20,
                    1
                );
            }
        } catch (\Exception $e) {
            \Log::error('Reviews query error: ' . $e->getMessage());
            // Hata durumunda boş collection döndür
            $reviews = new \Illuminate\Pagination\LengthAwarePaginator(
                collect([]),
                0,
                20,
                1
            );
        }
        
        return view('vendor.reviews.index', compact('reviews'));
    }
    
    /**
     * Bildirimler
     */
    public function notifications(): View
    {
        $vendorId = $this->getVendorId();
        $user = Auth::user();
        
        try {
            // Önce notifications tablosunun var olup olmadığını kontrol et
            $notificationsTableExists = DB::getSchemaBuilder()->hasTable('notifications');
            
            if ($notificationsTableExists) {
                $notifications = DB::table('notifications')
                    ->where('notifiable_id', $user->id)
                    ->where('notifiable_type', 'App\Models\User')
                    ->orderBy('created_at', 'desc')
                    ->paginate(20);
            } else {
                // Tablo yoksa boş collection döndür
                $notifications = new \Illuminate\Pagination\LengthAwarePaginator(
                    collect([]),
                    0,
                    20,
                    1
                );
            }
        } catch (\Exception $e) {
            \Log::error('Notifications query error: ' . $e->getMessage());
            // Hata durumunda boş collection döndür
            $notifications = new \Illuminate\Pagination\LengthAwarePaginator(
                collect([]),
                0,
                20,
                1
            );
        }
        
        return view('vendor.notifications.index', compact('notifications'));
    }
    
    /**
     * Kargo Takibi
     */
    public function shipments(): View
    {
        $vendorId = $this->getVendorId();
        
        try {
            $shipmentsTableExists = DB::connection('orders_db')
                ->getSchemaBuilder()
                ->hasTable('shipments');
            
            if ($shipmentsTableExists) {
                $shipments = DB::connection('orders_db')->table('shipments')
                    ->join('orders', 'shipments.order_id', '=', 'orders.id')
                    ->join('order_items', function($join) use ($vendorId) {
                        $join->on('orders.id', '=', 'order_items.order_id')
                             ->where('order_items.vendor_id', '=', $vendorId);
                    })
                    ->select('shipments.*', 'orders.order_number')
                    ->distinct()
                    ->orderBy('shipments.created_at', 'desc')
                    ->paginate(20);
            } else {
                $shipments = new \Illuminate\Pagination\LengthAwarePaginator(
                    collect([]),
                    0,
                    20,
                    1
                );
            }
        } catch (\Exception $e) {
            \Log::error('Shipments query error: ' . $e->getMessage());
            $shipments = new \Illuminate\Pagination\LengthAwarePaginator(
                collect([]),
                0,
                20,
                1
            );
        }
        
        return view('vendor.shipments.index', compact('shipments'));
    }
    
    /**
     * Finans & Ödeme
     */
    public function finance(): View
    {
        $vendorId = $this->getVendorId();
        
        $finance = Cache::remember("vendor_finance_{$vendorId}", 300, function () use ($vendorId) {
            $totalRevenue = DB::connection('orders_db')->table('order_items')
                ->where('vendor_id', $vendorId)
                ->sum(DB::raw('quantity * unit_price'));
            
            // Delivered orders (pending payouts)
            $pendingPayouts = DB::connection('orders_db')->table('order_items')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->where('order_items.vendor_id', $vendorId)
                ->where('orders.status', 'delivered')
                ->sum(DB::raw('order_items.quantity * order_items.unit_price'));
            
            // Paid amount (vendor_payouts tablosundan alınabilir)
            $paidAmount = 0;
            
            // Eğer vendor_payouts tablosu varsa, oradan hesapla
            // Önce default connection'da kontrol et
            try {
                $payoutsTableExists = DB::getSchemaBuilder()->hasTable('vendor_payouts');
                
                if ($payoutsTableExists) {
                    // vendor_id UUID olabilir, string olarak kontrol et
                    $paidAmount = DB::table('vendor_payouts')
                        ->where('vendor_id', $vendorId)
                        ->where('status', 'completed')
                        ->sum('amount');
                }
            } catch (\Exception $e) {
                // Default connection'da yoksa orders_db'de kontrol et
                try {
                    $payoutsTableExists = DB::connection('orders_db')
                        ->getSchemaBuilder()
                        ->hasTable('vendor_payouts');
                    
                    if ($payoutsTableExists) {
                        $paidAmount = DB::connection('orders_db')->table('vendor_payouts')
                            ->where('vendor_id', $vendorId)
                            ->where('status', 'completed')
                            ->sum('amount');
                    }
                } catch (\Exception $e2) {
                    // Her iki connection'da da yoksa 0 olarak bırak
                }
            }
            
            return [
                'totalRevenue' => $totalRevenue ?? 0,
                'pendingPayouts' => $pendingPayouts ?? 0,
                'paidAmount' => $paidAmount ?? 0
            ];
        });
        
        return view('vendor.finance.index', compact('finance'));
    }
    
    /**
     * Gelir Raporları
     */
    public function revenueReports(): View
    {
        $vendorId = $this->getVendorId();
        
        $reports = Cache::remember("vendor_revenue_reports_{$vendorId}", 600, function () use ($vendorId) {
            $monthlyRevenue = DB::connection('orders_db')->table('order_items')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->where('order_items.vendor_id', $vendorId)
                ->where('orders.created_at', '>=', now()->subMonths(12))
                ->select(
                    DB::raw('YEAR(orders.created_at) as year'),
                    DB::raw('MONTH(orders.created_at) as month'),
                    DB::raw('SUM(order_items.quantity * order_items.unit_price) as revenue'),
                    DB::raw('COUNT(DISTINCT orders.id) as order_count')
                )
                ->groupBy('year', 'month')
                ->orderBy('year', 'desc')
                ->orderBy('month', 'desc')
                ->get();
            
            return [
                'monthlyRevenue' => $monthlyRevenue
            ];
        });
        
        return view('vendor.reports.revenue', compact('reports'));
    }
    
    /**
     * Ödeme Geçmişi
     */
    public function paymentHistory(): View
    {
        $vendorId = $this->getVendorId();
        
        try {
            $payoutsTableExists = DB::connection('orders_db')
                ->getSchemaBuilder()
                ->hasTable('vendor_payouts');
            
            if ($payoutsTableExists) {
                $payments = DB::connection('orders_db')->table('vendor_payouts')
                    ->where('vendor_id', $vendorId)
                    ->orderBy('created_at', 'desc')
                    ->paginate(20);
            } else {
                $payments = new \Illuminate\Pagination\LengthAwarePaginator(
                    collect([]),
                    0,
                    20,
                    1
                );
            }
        } catch (\Exception $e) {
            \Log::error('Payment history query error: ' . $e->getMessage());
            $payments = new \Illuminate\Pagination\LengthAwarePaginator(
                collect([]),
                0,
                20,
                1
            );
        }
        
        return view('vendor.finance.payment-history', compact('payments'));
    }
    
    /**
     * Kampanyalar
     */
    public function campaigns(): View
    {
        $vendorId = $this->getVendorId();
        
        try {
            $promotionsTableExists = DB::connection('products_db')
                ->getSchemaBuilder()
                ->hasTable('promotions');
            
            if ($promotionsTableExists) {
                $campaigns = DB::connection('products_db')->table('promotions')
                    ->where('vendor_id', $vendorId)
                    ->orderBy('created_at', 'desc')
                    ->paginate(20);
            } else {
                $campaigns = new \Illuminate\Pagination\LengthAwarePaginator(
                    collect([]),
                    0,
                    20,
                    1
                );
            }
        } catch (\Exception $e) {
            \Log::error('Campaigns query error: ' . $e->getMessage());
            $campaigns = new \Illuminate\Pagination\LengthAwarePaginator(
                collect([]),
                0,
                20,
                1
            );
        }
        
        return view('vendor.campaigns.index', compact('campaigns'));
    }
    
    /**
     * İndirim Kodları
     */
    public function discountCodes(): View
    {
        $vendorId = $this->getVendorId();
        
        try {
            $promotionsTableExists = DB::connection('products_db')
                ->getSchemaBuilder()
                ->hasTable('promotions');
            
            if ($promotionsTableExists) {
                $codes = DB::connection('products_db')->table('promotions')
                    ->where('vendor_id', $vendorId)
                    ->where('type', 'discount_code')
                    ->orderBy('created_at', 'desc')
                    ->paginate(20);
            } else {
                $codes = new \Illuminate\Pagination\LengthAwarePaginator(
                    collect([]),
                    0,
                    20,
                    1
                );
            }
        } catch (\Exception $e) {
            \Log::error('Discount codes query error: ' . $e->getMessage());
            $codes = new \Illuminate\Pagination\LengthAwarePaginator(
                collect([]),
                0,
                20,
                1
            );
        }
        
        return view('vendor.campaigns.discount-codes', compact('codes'));
    }
    
    /**
     * Promosyonlar
     */
    public function promotions(): View
    {
        return $this->campaigns();
    }
    
    /**
     * Genel Ayarlar
     */
    public function settings(): View
    {
        $vendorId = $this->getVendorId();
        
        $vendor = DB::connection('products_db')->table('vendors')
            ->where('id', $vendorId)
            ->first();
        
        return view('vendor.settings.index', compact('vendor'));
    }
    
    /**
     * Ayarları Güncelle
     */
    public function updateSettings(Request $request)
    {
        $vendorId = $this->getVendorId();
        
        if (!$vendorId) {
            return redirect()->back()->with('error', 'Satıcı bilgisi bulunamadı.');
        }
        
        // Validation
        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
            'tax_number' => 'nullable|string|max:50',
        ]);
        
        try {
            // Update vendor settings
            DB::connection('products_db')->table('vendors')
                ->where('id', $vendorId)
                ->update([
                    'business_name' => $validated['business_name'],
                    'tax_number' => $validated['tax_number'] ?? null,
                    'updated_at' => now(),
                ]);
            
            return redirect()->back()->with('success', 'Ayarlar başarıyla güncellendi.');
        } catch (\Exception $e) {
            \Log::error('Vendor settings update error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Ayarlar güncellenirken bir hata oluştu.')->withInput();
        }
    }
    
    /**
     * Get vendor ID for current authenticated user
     * Mikroservis mimarisi: Cross-database sorgu
     * @return string|null
     */
    private function getVendorId(): ?string
    {
        $user = Auth::user();
        
        $vendor = DB::connection('products_db')
            ->table('vendors')
            ->where('user_id', $user->id)
            ->first();
        
        return $vendor ? $vendor->id : null;
    }

    /**
     * Barkod checksum doğrulaması (EAN-8, EAN-13, UPC-A, ITF-14)
     * @param string $barcode
     * @return bool
     */
    private function validateBarcodeChecksum($barcode)
    {
        if (empty($barcode) || !is_numeric($barcode)) {
            return false;
        }

        $length = strlen($barcode);
        
        // Sadece 8, 12, 13, 14 haneli barkodları kabul et
        if (!in_array($length, [8, 12, 13, 14])) {
            return false;
        }

        $digits = str_split($barcode);
        $checkDigit = (int) array_pop($digits);
        
        // EAN/UPC checksum hesaplama
        $sum = 0;
        $digits = array_reverse($digits);
        
        foreach ($digits as $index => $digit) {
            $sum += ($index % 2 === 0) ? ((int) $digit * 3) : (int) $digit;
        }
        
        $calculatedCheck = (10 - ($sum % 10)) % 10;
        
        return $calculatedCheck === $checkDigit;
    }

}

