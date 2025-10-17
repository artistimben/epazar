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
        $user = Auth::user();
        $vendor = $user->vendor;
        
        if (!$vendor) {
            return response()->view('errors.403', [
                'error_message' => 'Bu kullanıcının satıcı kaydı bulunamadı. Lütfen satıcı hesabı ile giriş yapın.'
            ], 403);
        }
        
        $vendorId = $vendor->id;
        
        $cacheKey = "vendor_dashboard_{$vendorId}";
        
        $stats = Cache::remember($cacheKey, 300, function () use ($vendorId) {
            return [
                'total_products' => DB::table('products')->where('vendor_id', $vendorId)->count(),
                'active_products' => DB::table('products')->where('vendor_id', $vendorId)->where('is_active', true)->count(),
                'total_orders' => DB::table('order_items')->where('vendor_id', $vendorId)->count(),
                'total_sales' => DB::table('order_items')->where('vendor_id', $vendorId)->sum(DB::raw('quantity * unit_price')),
                'pending_orders' => DB::table('order_items')
                    ->join('orders', 'order_items.order_id', '=', 'orders.id')
                    ->where('order_items.vendor_id', $vendorId)
                    ->where('orders.status', 'pending')
                    ->count(),
                'low_stock_products' => DB::table('products')
                    ->where('vendor_id', $vendorId)
                    ->where('stock_quantity', '<=', 10)
                    ->count(),
            ];
        });

        // Recent orders
        $recentOrders = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('order_items.vendor_id', $vendorId)
            ->select('orders.*', 'users.name as customer_name', 'products.name as product_name', 'order_items.quantity', 'order_items.unit_price', 'order_items.total_price')
            ->orderBy('orders.created_at', 'desc')
            ->limit(10)
            ->get();

        // Top selling products
        $topProducts = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('order_items.vendor_id', $vendorId)
            ->select('products.name', DB::raw('SUM(order_items.quantity) as total_sold'))
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();

        return view('vendor.dashboard', compact('stats', 'recentOrders', 'topProducts'));
    }

    /**
     * Product Management
     */
    public function products(Request $request): View
    {
        $vendorId = Auth::user()->vendor->id;
        
        $query = DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->where('products.vendor_id', $vendorId)
            ->select('products.*', 'categories.name as category_name');

        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('products.name', 'LIKE', "%{$request->search}%")
                  ->orWhere('products.sku', 'LIKE', "%{$request->search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('products.is_active', $request->status === 'active');
        }

        // Filter by stock status
        if ($request->has('stock') && $request->stock) {
            if ($request->stock === 'low') {
                $query->where('products.stock_quantity', '<=', 10);
            } elseif ($request->stock === 'out') {
                $query->where('products.stock_quantity', '=', 0);
            }
        }

        $products = $query->orderBy('products.created_at', 'desc')
                         ->paginate(20);

        $categories = DB::table('categories')->orderBy('name')->get();

        return view('vendor.products.index', compact('products', 'categories'));
    }

    /**
     * Add New Product
     */
    public function createProduct(): View
    {
        $categories = DB::table('categories')->orderBy('name')->get();
        return view('vendor.products.create', compact('categories'));
    }

    /**
     * Store New Product
     */
    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'short_description' => 'required|string|max:500',
            'long_description' => 'required|string',
            'sku' => 'nullable|string|unique:products,sku',
            'barcode' => 'nullable|string',
            'compare_price' => 'nullable|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'min_stock_level' => 'nullable|integer|min:0',
            'weight' => 'nullable|numeric|min:0',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $vendorId = Auth::user()->vendor->id;

        // Generate unique slug
        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $counter = 1;
        while (DB::table('products')->where('slug', $slug)->exists()) {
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
            'compare_price' => $request->compare_price,
            'cost_price' => $request->cost_price,
            'stock_quantity' => $request->stock_quantity,
            'min_stock_level' => $request->min_stock_level ?: 0,
            'weight' => $request->weight,
            'is_active' => $request->has('is_active'),
            'is_featured' => $request->has('is_featured'),
            'created_at' => now(),
            'updated_at' => now(),
        ];

        $productId = DB::table('products')->insertGetId($productData);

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
            
            DB::table('products')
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
                    
                    ProductAttributeValue::create([
                        'product_id' => $productId,
                        'category_attribute_id' => $attributeId,
                        'value' => $value,
                        'display_value' => $value,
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
        $vendorId = Auth::user()->vendor->id;
        
        $product = DB::table('products')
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

        $categories = DB::table('categories')->orderBy('name')->get();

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
            return response()->json([
                'success' => true,
                'product' => $product,
                'gallery' => $gallery,
                'categories' => $categories
            ]);
        }

        // Normal istek ise view dön
        return view('vendor.products.edit', compact('product', 'categories'));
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
        
        $attributes = CategoryAttribute::where('category_id', $categoryId)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
        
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
        $vendorId = Auth::user()->vendor->id;
        
        $product = DB::table('products')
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
                'category_id' => 'required|exists:categories,id',
                'price' => 'required|numeric|min:0',
                'stock_quantity' => 'nullable|integer|min:0',
                'short_description' => 'required|string|max:500',
                'long_description' => 'required|string',
                'sku' => 'nullable|string|unique:products,sku,' . $id,
                'barcode' => 'nullable|string',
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
            while (DB::table('products')->where('slug', $slug)->where('id', '!=', $id)->exists()) {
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
            'compare_price' => $request->compare_price,
            'cost_price' => $request->cost_price,
            'stock_quantity' => $request->stock_quantity,
            'min_stock_level' => $request->min_stock_level ?: 0,
            'weight' => $request->weight,
            'sku' => $request->sku,
            'barcode' => $request->barcode,
            'is_active' => $request->has('is_active'),
            'is_featured' => $request->has('is_featured'),
            'updated_at' => now(),
        ];

        DB::table('products')->where('id', $id)->update($updateData);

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
            DB::table('products')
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
        $vendorId = Auth::user()->vendor->id;
        
        $product = DB::table('products')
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
                DB::table('products')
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
                
                DB::table('products')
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
        $vendorId = Auth::user()->vendor->id;
        
        $product = DB::table('products')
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
            DB::table('products')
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
        $vendorId = Auth::user()->vendor->id;
        
        $query = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('order_items.vendor_id', $vendorId)
            ->select('orders.*', 'users.name as customer_name', 'users.email as customer_email', 'products.name as product_name', 'order_items.quantity', 'order_items.unit_price as item_price', 'order_items.total_price');

        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('orders.order_number', 'LIKE', "%{$request->search}%")
                  ->orWhere('users.name', 'LIKE', "%{$request->search}%")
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
        $vendorId = Auth::user()->vendor->id;
        
        $cacheKey = "vendor_analytics_{$vendorId}";
        
        $analytics = Cache::remember($cacheKey, 600, function () use ($vendorId) {
            // Sales data for last 30 days
            $salesData = DB::table('order_items')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->where('order_items.vendor_id', $vendorId)
                ->where('orders.created_at', '>=', now()->subDays(30))
                ->select(DB::raw('DATE(orders.created_at) as date'), DB::raw('SUM(order_items.quantity * order_items.unit_price) as total'))
                ->groupBy('date')
                ->orderBy('date')
                ->get();

            // Top selling products
            $topProducts = DB::table('order_items')
                ->join('products', 'order_items.product_id', '=', 'products.id')
                ->where('order_items.vendor_id', $vendorId)
                ->select('products.name', DB::raw('SUM(order_items.quantity) as total_sold'), DB::raw('SUM(order_items.quantity * order_items.unit_price) as total_revenue'))
                ->groupBy('products.id', 'products.name')
                ->orderBy('total_sold', 'desc')
                ->limit(10)
                ->get();

            // Monthly revenue
            $monthlyRevenue = DB::table('order_items')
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
        $vendorId = Auth::user()->vendor->id;
        
        $products = DB::table('products')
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
            'products.*.id' => 'required|exists:products,id',
            'products.*.stock_quantity' => 'required|integer|min:0',
        ]);

        $vendorId = Auth::user()->vendor->id;

        foreach ($request->products as $productData) {
            DB::table('products')
                ->where('id', $productData['id'])
                ->where('vendor_id', $vendorId)
                ->update([
                    'stock_quantity' => $productData['stock_quantity'],
                    'updated_at' => now()
                ]);
        }

        return redirect()->back()->with('success', 'Stok bilgileri başarıyla güncellendi.');
    }

}
