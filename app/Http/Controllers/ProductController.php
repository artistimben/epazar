<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $cacheKey = 'products_' . md5($request->fullUrl());
        
        $products = Cache::remember($cacheKey, 300, function () use ($request) {
            $query = Product::with(['vendor', 'category'])
                ->active()
                ->approved()
                ->inStock();
            
            // Category filter
            if ($request->has('category')) {
                $query->byCategory($request->category);
            }
            
            // Price range filter
            if ($request->has('min_price')) {
                $query->where('price', '>=', $request->min_price);
            }
            if ($request->has('max_price')) {
                $query->where('price', '<=', $request->max_price);
            }
            
            // Search filter
            if ($request->has('search')) {
                $query->where(function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->search . '%')
                      ->orWhere('description', 'like', '%' . $request->search . '%')
                      ->orWhere('sku', 'like', '%' . $request->search . '%');
                });
            }
            
            // Sort options
            $sortBy = $request->get('sort', 'created_at');
            $sortOrder = $request->get('order', 'desc');
            
            switch ($sortBy) {
                case 'price':
                    $query->orderBy('price', $sortOrder);
                    break;
                case 'name':
                    $query->orderBy('name', $sortOrder);
                    break;
                case 'rating':
                    $query->orderBy('rating', $sortOrder);
                    break;
                default:
                    $query->orderBy('created_at', $sortOrder);
            }
            
            return $query->paginate(24);
        });
        
        return view('products.index', compact('products'));
    }
    
    public function show($vendorSlug, $productSlug)
    {
        // First, find vendor by slug (business_name'den slug oluştur veya vendor-ID formatını kontrol et)
        $vendor = null;
        
        // Eğer vendor slug 'vendor-' ile başlıyorsa, ID'den bul
        if (str_starts_with($vendorSlug, 'vendor-')) {
            $vendorId = str_replace('vendor-', '', $vendorSlug);
            $vendor = DB::connection('products_db')
                ->table('vendors')
                ->where('id', $vendorId)
                ->where('status', 'active')
                ->first();
        } else {
            // Business name'den slug oluşturarak bul
            $vendor = DB::connection('products_db')
                ->table('vendors')
                ->where('status', 'active')
                ->get()
                ->filter(function($v) use ($vendorSlug) {
                    return Str::slug($v->business_name ?? '') === $vendorSlug;
                })
                ->first();
        }
        
        if (!$vendor) {
            abort(404, 'Satıcı bulunamadı');
        }
        
        // Use Product model with eager loading - vendor_id ile filtrele
        $product = Product::with(['category.parent.parent.parent.parent.parent', 'vendor'])
            ->where('slug', $productSlug)
            ->where('vendor_id', $vendor->id)
            ->where('is_active', true)
            ->first();
        
        \Log::info('PRODUCT SHOW DEBUG', [
            'vendor_slug' => $vendorSlug,
            'product_slug' => $productSlug,
            'vendor_id' => $vendor->id ?? null,
            'product_found' => $product ? 'YES' : 'NO',
            'product_id' => $product->id ?? null,
            'admin_approved' => $product->admin_approved ?? null,
            'admin_rejected' => $product->admin_rejected ?? null,
            'auth_check' => auth()->check(),
            'auth_role' => auth()->check() ? auth()->user()->role : null,
            'session_admin' => session()->has('admin_user')
        ]);
        
        if (!$product) {
            abort(404, 'Ürün bulunamadı');
        }
        
        // Onay kontrolü: Sadece admin veya ürünün sahibi satıcı onaylanmamış ürünleri görebilir
        if (!$product->admin_approved || $product->admin_rejected) {
            $isAdmin = session()->has('admin_user');
            $isOwner = false;
            
            // Satıcı kontrolü - Auth::user() kullanarak vendor ID'yi bul
            if (auth()->check() && auth()->user()->role === 'vendor') {
                $vendor = DB::connection('products_db')
                    ->table('vendors')
                    ->where('user_id', auth()->user()->id)
                    ->first();
                
                \Log::info('VENDOR CHECK', [
                    'vendor_found' => $vendor ? 'YES' : 'NO',
                    'vendor_id' => $vendor->id ?? null,
                    'product_vendor_id' => $product->vendor_id,
                    'is_owner' => $vendor && ($product->vendor_id == $vendor->id)
                ]);
                
                if ($vendor) {
                    $isOwner = ($product->vendor_id == $vendor->id);
                }
            }
            
            \Log::info('ACCESS CONTROL', [
                'is_admin' => $isAdmin,
                'is_owner' => $isOwner,
                'will_abort' => !$isAdmin && !$isOwner
            ]);
            
            // Admin değilse ve sahibi değilse 404
            if (!$isAdmin && !$isOwner) {
                abort(404, 'Bu ürün henüz yayınlanmamış veya kaldırılmış.');
            }
        }
        
        // Vendor already loaded via eager loading
        // Add default vendor properties if vendor not found
        if (!$product->vendor) {
            // Try to load vendor manually from database
            $vendorData = DB::connection('products_db')
                ->table('vendors')
                ->where('id', $product->vendor_id)
                ->first();
            
            if ($vendorData) {
                $product->vendor = (object)[
                    'id' => $vendorData->id,
                    'business_name' => $vendorData->business_name ?? null,
                    'name' => $vendorData->business_name ?? 'Platform Satıcısı',
                    'email' => $vendorData->business_email ?? 'info@platform.com',
                    'rating' => $vendorData->rating ?? 0,
                    'is_verified' => ($vendorData->verification_status ?? null) === 'verified' || ($vendorData->is_verified ?? false)
                ];
            } else {
                $product->vendor = (object)[
                    'id' => $product->vendor_id,
                    'business_name' => null,
                    'name' => 'Platform Satıcısı',
                    'email' => 'info@platform.com',
                    'rating' => 0,
                    'is_verified' => false
                ];
            }
        } else {
            // Always reload vendor from DB to ensure we have business_name
            $vendorData = DB::connection('products_db')
                ->table('vendors')
                ->where('id', $product->vendor_id)
                ->first();
            
            if ($vendorData) {
                // Override vendor properties with fresh data from DB
                $product->vendor->business_name = $vendorData->business_name ?? null;
                $product->vendor->name = $vendorData->business_name ?? 'Satıcı Mağazası';
                $product->vendor->rating = $vendorData->rating ?? 0;
                $product->vendor->is_verified = ($vendorData->verification_status ?? null) === 'verified' || ($vendorData->is_verified ?? false);
            } else {
                // If vendor not found in DB, set defaults
                $product->vendor->business_name = null;
                $product->vendor->name = 'Satıcı Mağazası';
                $product->vendor->rating = 0;
                $product->vendor->is_verified = false;
            }
        }
        
        // Add category_name helper for backward compatibility
        $product->category_name = $product->category->name ?? null;
        
        // Add missing properties with defaults
        $product->sold_count = $product->sold_count ?? 0;
        $product->likes_count = $product->likes_count ?? 0;
        $product->questions_count = 0; // Will be implemented later
        
        // Convert price to TRY using TCMB rates
        $exchangeService = app(\App\Services\TcmbExchangeRateService::class);
        $product->original_currency = $product->currency ?? 'TRY';
        $product->original_price = $product->price;
        
        // If product is in foreign currency, convert to TRY
        if ($product->currency && $product->currency !== 'TRY') {
            $product->price_in_try = $exchangeService->convert($product->price, $product->currency, 'TRY');
            $product->compare_price_in_try = $product->compare_price ? $exchangeService->convert($product->compare_price, $product->currency, 'TRY') : null;
        } else {
            $product->price_in_try = $product->price;
            $product->compare_price_in_try = $product->compare_price;
        }
        
        // Increment view count
        DB::connection('products_db')
            ->table('products')
            ->where('id', $product->id)
            ->increment('view_count');
        
        // Get related products (without cache for now)
        $relatedProducts = DB::connection('products_db')
            ->table('products')
            ->leftJoin('catalog_db.categories', 'products.category_id', '=', 'categories.id')
            ->where('products.category_id', $product->category_id)
            ->where('products.id', '!=', $product->id)
            ->where('products.is_active', true)
            ->where('products.stock_quantity', '>', 0)
            ->select('products.*', 'categories.name as category_name')
            ->limit(8)
            ->get();
        
        // Get reviews with user info (if table exists)
        try {
            $product->reviews = DB::connection('products_db')
                ->table('reviews')
                ->leftJoin('users_db.users', 'reviews.user_id', '=', 'users.id')
                ->where('reviews.product_id', $product->id)
                ->where('reviews.is_approved', true)
                ->select(
                    'reviews.*',
                    'users.name as user_name'
                )
                ->orderBy('reviews.created_at', 'desc')
                ->limit(10)
                ->get()
                ->map(function($review) {
                    $review->user = (object)['name' => $review->user_name];
                    $review->created_at = \Carbon\Carbon::parse($review->created_at);
                    return $review;
                });
            
            $product->reviews_count = count($product->reviews);
        } catch (\Exception $e) {
            // Reviews table doesn't exist yet, use empty array
            $product->reviews = [];
            $product->reviews_count = 0;
        }
        
        return view('products.show', compact('product', 'relatedProducts'));
    }
    
    /**
     * Legacy product show by slug only (backward compatibility)
     */
    public function showBySlug($slug)
    {
        // Find product by slug
        $product = Product::with(['category.parent.parent.parent.parent.parent', 'vendor'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->first();
        
        if (!$product || !$product->vendor) {
            abort(404, 'Ürün bulunamadı');
        }
        
        // Redirect to new vendor-scoped URL
        $vendorSlug = Str::slug($product->vendor->business_name ?? $product->vendor->id);
        return redirect()->route('products.show', [$vendorSlug, $product->slug], 301);
    }
    
    /**
     * Public vendor shop page - show vendor's products
     */
    public function vendorShop($id)
    {
        // Get vendor info
        $vendor = DB::connection('products_db')
            ->table('vendors')
            ->where('id', $id)
            ->where('status', 'active')
            ->first();
        
        if (!$vendor) {
            abort(404, 'Satıcı bulunamadı');
        }
        
        // Get vendor's active products
        $products = Product::with(['category', 'vendor'])
            ->where('vendor_id', $id)
            ->where('is_active', true)
            ->where('admin_approved', true)
            ->orderBy('created_at', 'desc')
            ->paginate(24);
        
        return view('vendor.shop', compact('vendor', 'products'));
    }
    
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        $category = $request->get('category');
        $minPrice = $request->get('min_price');
        $maxPrice = $request->get('max_price');
        $sort = $request->get('sort', 'relevance');
        $brand = $request->get('brand');
        $inStock = $request->get('in_stock');
        $onSale = $request->get('on_sale');
        $isFeatured = $request->get('featured');
        $isNew = $request->get('new');
        
        // Arama sonuçlarını getir - duplicate önlemek için id'ye göre grupla
        $searchQuery = Product::with(['vendor', 'category'])
            ->active()
            ->approved();
        
        // Stok filtresi
        if ($inStock) {
            $searchQuery->inStock();
        }
        
        if ($query) {
            $searchQuery->where(function ($q) use ($query) {
                $q->where('name', 'like', '%' . $query . '%')
                  ->orWhere('description', 'like', '%' . $query . '%')
                  ->orWhere('sku', 'like', '%' . $query . '%');
            });
        }
        
        if ($category) {
            $searchQuery->where('category_id', $category);
        }
        
        // Fiyat aralığı
        if ($minPrice) {
            $searchQuery->where('price', '>=', $minPrice);
        }
        
        if ($maxPrice) {
            $searchQuery->where('price', '<=', $maxPrice);
        }
        
        // Marka filtresi - attributes JSON field olduğu için özel kontrol
        if ($brand) {
            $searchQuery->whereRaw("JSON_EXTRACT(attributes, '$.\"Ürün Özellikleri\".\"Marka\"') = ?", [$brand]);
        }
        
        // İndirimli ürünler
        if ($onSale) {
            $searchQuery->whereNotNull('compare_price')
                ->whereRaw('compare_price > price');
        }
        
        // Öne çıkan ürünler
        if ($isFeatured) {
            $searchQuery->where('is_featured', 1);
        }
        
        // Yeni ürünler (son 30 gün)
        if ($isNew) {
            $searchQuery->where('created_at', '>=', now()->subDays(30));
        }
        
        // Sıralama
        switch ($sort) {
            case 'price_asc':
                $searchQuery->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $searchQuery->orderBy('price', 'desc');
                break;
            case 'newest':
                $searchQuery->orderBy('created_at', 'desc');
                break;
            case 'popular':
                $searchQuery->orderBy('view_count', 'desc');
                break;
            case 'rating':
                $searchQuery->orderBy('rating', 'desc');
                break;
            default:
                $searchQuery->orderBy('created_at', 'desc');
        }
        
        // TÜM arama sonuçlarından kategori ID'lerini al (paginate'ten ÖNCE)
        // Sadece DOĞRUDAN ürün içeren kategorileri al
        $categoryCounts = (clone $searchQuery)
            ->select('category_id', DB::raw('count(*) as product_count'))
            ->groupBy('category_id')
            ->pluck('product_count', 'category_id')
            ->toArray();
        
        $directCategoryIds = array_keys($categoryCounts);
        
        // Sadece bu kategorileri getir (parent'larını ekleme)
        $categories = Category::whereIn('id', $directCategoryIds)
            ->orderBy('name')
            ->get();
        
        // ŞİMDİ paginate et
        $results = $searchQuery->paginate(24);
        
        // Duplicate ürünleri temizle (aynı ID'ye sahip ürünleri kaldır)
        $uniqueProducts = $results->getCollection()->unique('id');
        $results->setCollection($uniqueProducts);
        
        // Marka listesini oluştur - arama sorgusundan tüm ürünlerin markalarını al
        $brands = [];
        
        // Aynı arama kriterlerini kullan
        $brandQuery = (clone $searchQuery)->select('attributes')->get();
        
        $brandQuery->each(function($product) use (&$brands) {
            if ($product->attributes) {
                // attributes zaten array veya string olabilir, kontrol et
                $attrs = is_string($product->attributes) 
                    ? json_decode($product->attributes, true) 
                    : $product->attributes;
                
                if (is_array($attrs) && isset($attrs['Ürün Özellikleri']['Marka'])) {
                    $brandName = $attrs['Ürün Özellikleri']['Marka'];
                    if (!in_array($brandName, $brands)) {
                        $brands[] = $brandName;
                    }
                }
            }
        });
        
        sort($brands);
        
        // Fiyat aralığını hesapla - arama sonuçlarına göre
        $priceRange = [
            'min' => (int) (clone $searchQuery)->min('price') ?: 0,
            'max' => (int) (clone $searchQuery)->max('price') ?: 99999
        ];
        
        return view('products.search', compact('results', 'query', 'categories', 'categoryCounts', 'brands', 'priceRange'));
    }
    
    public function category($slug)
    {
        $cacheKey = 'category_products_' . $slug;
        
        $category = Cache::remember($cacheKey . '_info', 3600, function () use ($slug) {
            return Category::where('slug', $slug)
                ->active()
                ->firstOrFail();
        });
        
        $products = Cache::remember($cacheKey, 300, function () use ($category) {
            return Product::with(['vendor', 'category'])
                ->where('category_id', $category->id)
                ->active()
                ->approved()
                ->inStock()
                ->orderBy('is_featured', 'desc')
                ->orderBy('rating', 'desc')
                ->paginate(24);
        });
        
        return view('products.category', compact('category', 'products'));
    }
}