<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\CategoryAttribute;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    /**
     * Display category listing
     */
    public function index(Request $request): View
    {
        // Ana kategorileri getir
        $categories = \DB::connection('products_db')->table('categories')
            ->where('is_active', 1)
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        // Tüm ürünleri getir (sadece onaylı)
        $query = \DB::connection('products_db')->table('products')
            ->where('is_active', 1)
            ->where('admin_approved', 1)
            ->where('admin_rejected', 0);

        // Fiyat aralığını hesapla (tüm ürünlerden)
        $priceRange = \DB::connection('products_db')->table('products')
            ->where('is_active', 1)
            ->where('admin_approved', 1)
            ->where('admin_rejected', 0)
            ->selectRaw('MIN(price) as min_price, MAX(price) as max_price')
            ->first();

        // Markaları getir (satıcılar)
        $brands = \DB::connection('products_db')->table('products')
            ->join('products_db.vendors', 'products.vendor_id', '=', 'vendors.id')
            ->where('products.is_active', 1)
            ->where('products.admin_approved', 1)
            ->where('products.admin_rejected', 0)
            ->select('vendors.business_name', \DB::raw('COUNT(*) as product_count'))
            ->groupBy('vendors.id', 'vendors.business_name')
            ->orderBy('product_count', 'desc')
            ->get();

        // Ürün özelliklerinden filtre seçenekleri çıkar
        $attributeOptions = \DB::connection('products_db')->table('products')
            ->where('is_active', 1)
            ->where('admin_approved', 1)
            ->where('admin_rejected', 0)
            ->whereNotNull('attributes')
            ->select('attributes')
            ->limit(1000) // Performance için limit
            ->get()
            ->pluck('attributes')
            ->map(function($attr) {
                return is_string($attr) ? json_decode($attr, true) : $attr;
            })
            ->filter()
            ->toArray();

        // Özellikleri düzenle - Gerçek ürün özelliklerini bul
        $filterAttributes = [];
        
        foreach ($attributeOptions as $attrs) {
            if (is_array($attrs)) {
                foreach ($attrs as $key => $value) {
                    // Ürün Özellikleri altındaki teknik özellikleri kontrol et
                    if ($key === 'Ürün Özellikleri' && is_array($value)) {
                        foreach ($value as $techKey => $techValue) {
                            if (!is_string($techValue) || strlen($techValue) > 50) continue;
                            if (is_numeric($techValue)) continue;
                            if (empty(trim($techValue))) continue;
                            
                            if (!isset($filterAttributes[$techKey])) {
                                $filterAttributes[$techKey] = [];
                            }
                            $filterAttributes[$techKey][] = trim($techValue);
                        }
                        continue;
                    }
                    
                    // XML field prefixlerini atla
                    if (str_starts_with($key, 'Fiyat_') || 
                        str_starts_with($key, 'AnaGrup_') || 
                        str_starts_with($key, 'AltGrup_') || 
                        str_starts_with($key, 'Kategoriler_') || 
                        str_starts_with($key, 'urunResimleri_') || 
                        str_starts_with($key, 'TeknikOzellikler_')) {
                        continue;
                    }
                    
                    // Atlanacak field'lar
                    $skipKeys = ['Detay', 'Doviz', 'Kdv', 'Desi', 'Kod', 'Barkod', 'Miktar', 'AnaResim', 'Aciklama'];
                    if (in_array($key, $skipKeys)) continue;
                    
                    // String değer kontrolü
                    if (!is_string($value) || strlen($value) > 50) continue;
                    if (is_numeric($value)) continue;
                    if (empty(trim($value))) continue;
                    
                    if (!isset($filterAttributes[$key])) {
                        $filterAttributes[$key] = [];
                    }
                    $filterAttributes[$key][] = trim($value);
                }
            }
        }

        // Unique values - Sadece 2-30 arası farklı değeri olanları göster
        $finalAttributes = [];
        foreach ($filterAttributes as $key => $values) {
            $uniqueValues = array_values(array_unique($values));
            if (count($uniqueValues) >= 2 && count($uniqueValues) <= 30) {
                $finalAttributes[$key] = $uniqueValues;
            }
        }
        $filterAttributes = $finalAttributes;

        // Apply filters
        $filters = $request->only(['price_min', 'price_max', 'brand', 'search', 'in_stock', 'category']);
        
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        
        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }
        
        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }
        
        if ($request->filled('brand')) {
            $query->join('products_db.vendors as filter_vendor', 'products.vendor_id', '=', 'filter_vendor.id')
                ->where('filter_vendor.business_name', $request->brand);
        }
        
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'LIKE', "%{$request->search}%")
                  ->orWhere('description', 'LIKE', "%{$request->search}%");
            });
        }

        if ($request->filled('in_stock') && $request->in_stock == '1') {
            $query->where('stock_quantity', '>', 0);
        }

        // Özellik filtrelerini uygula
        foreach ($request->all() as $key => $value) {
            if (str_starts_with($key, 'attr_') && !empty($value)) {
                $attrName = str_replace('attr_', '', $key);
                $attrName = str_replace('_', ' ', $attrName);
                $query->whereRaw("JSON_EXTRACT(attributes, '$.\"{$attrName}\"') = ?", [$value]);
            }
        }

        // Apply sorting
        $sortBy = $request->get('sort', 'created_at');
        $sortOrder = $request->get('order', 'desc');
        
        $allowedSorts = ['created_at', 'price', 'name', 'stock_quantity'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy('products.' . $sortBy, $sortOrder);
        }

        // Select ürün bilgileri
        $query->select(
            'products.id',
            'products.name',
            'products.slug',
            'products.price',
            'products.compare_price',
            'products.main_image',
            'products.stock_quantity',
            'products.currency',
            'products.category_id',
            'products.created_at'
        );

        // Paginate results
        $products = $query->paginate(24)->withQueryString();

        return view('categories.index', compact(
            'categories',
            'products',
            'priceRange',
            'brands',
            'filterAttributes',
            'filters'
        ));
    }

    /**
     * Display category tree (for navigation)
     */
    public function tree(): JsonResponse
    {
        $tree = Category::getTree();
        
        return response()->json([
            'success' => true,
            'data' => $tree
        ]);
    }

    /**
     * Display single category with products
     */
    public function show(string $path, Request $request): View
    {
        // Support resolving by full nested path like parent/child -> last slug, but ensure it exists under its parent chain if provided
        $path = trim($path, '/');
        $segments = array_values(array_filter(explode('/', $path)));

        $parentId = null;
        $resolved = true;
        foreach ($segments as $seg) {
            $item = \DB::connection('products_db')->table('categories')
                ->where('slug', $seg)
                ->when(!is_null($parentId), function ($q) use ($parentId) { $q->where('parent_id', $parentId); })
                ->where('is_active', 1)
                ->first();
            if (!$item) {
                $resolved = false;
                break;
            }
            $parentId = $item->id;
        }

        if ($resolved && $parentId) {
            $category = \DB::connection('products_db')->table('categories')
                ->where('id', $parentId)
                ->first();
                
            if (!$category) {
                abort(404);
            }
            
            // Alt kategorileri getir
            $children = \DB::connection('products_db')->table('categories')
                ->where('parent_id', $parentId)
                ->where('is_active', 1)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get();
            
            // Her alt kategori için ürün sayısını hesapla (kendi + alt kategorilerinin ürünleri)
            foreach ($children as $child) {
                // Alt kategorinin kendi alt kategorilerini bul
                $childCategoryIds = [$child->id];
                $grandChildren = \DB::connection('products_db')->table('categories')
                    ->where('parent_id', $child->id)
                    ->where('is_active', 1)
                    ->pluck('id')
                    ->toArray();
                
                if (!empty($grandChildren)) {
                    $childCategoryIds = array_merge($childCategoryIds, $grandChildren);
                }
                
                // Bu kategori ve alt kategorilerindeki ürün sayısını hesapla
                $child->product_count = \DB::connection('products_db')->table('products')
                    ->whereIn('category_id', $childCategoryIds)
                    ->where('is_active', 1)
                    ->where('admin_approved', 1)
                    ->where('admin_rejected', 0)
                    ->count();
            }
        } else {
            abort(404);
        }

        // Alt kategorilerin ID'lerini topla (tıklanan kategori + alt kategorileri)
        $categoryIds = [$category->id];
        if ($children && count($children) > 0) {
            foreach ($children as $child) {
                $categoryIds[] = $child->id;
                
                // Alt kategorinin kendi alt kategorilerini de ekle
                $grandChildren = \DB::connection('products_db')->table('categories')
                    ->where('parent_id', $child->id)
                    ->where('is_active', 1)
                    ->pluck('id')
                    ->toArray();
                
                if (!empty($grandChildren)) {
                    $categoryIds = array_merge($categoryIds, $grandChildren);
                }
            }
        }

        // Build query for products - Hem seçili kategori hem de alt kategorilerin ürünlerini getir
        $query = \DB::connection('products_db')->table('products')
            ->whereIn('category_id', $categoryIds)
            ->where('is_active', 1)
            ->where('admin_approved', 1)
            ->where('admin_rejected', 0);

        // Fiyat aralığını hesapla (tüm ürünlerden)
        $priceRange = \DB::connection('products_db')->table('products')
            ->whereIn('category_id', $categoryIds)
            ->where('is_active', 1)
            ->where('admin_approved', 1)
            ->where('admin_rejected', 0)
            ->selectRaw('MIN(price) as min_price, MAX(price) as max_price')
            ->first();

        // Markaları getir (satıcılar)
        $brands = \DB::connection('products_db')->table('products')
            ->join('products_db.vendors', 'products.vendor_id', '=', 'vendors.id')
            ->whereIn('products.category_id', $categoryIds)
            ->where('products.is_active', 1)
            ->where('products.admin_approved', 1)
            ->where('products.admin_rejected', 0)
            ->select('vendors.business_name', \DB::raw('COUNT(*) as product_count'))
            ->groupBy('vendors.id', 'vendors.business_name')
            ->orderBy('product_count', 'desc')
            ->get();

        // Ürün özelliklerinden filtre seçenekleri çıkar (JSON attributes alanından)
        $attributeOptions = \DB::connection('products_db')->table('products')
            ->whereIn('category_id', $categoryIds)
            ->where('is_active', 1)
            ->where('admin_approved', 1)
            ->where('admin_rejected', 0)
            ->whereNotNull('attributes')
            ->select('attributes')
            ->get()
            ->pluck('attributes')
            ->map(function($attr) {
                return is_string($attr) ? json_decode($attr, true) : $attr;
            })
            ->filter()
            ->toArray();

        // Özellikleri düzenle - Gerçek ürün özelliklerini bul
        $filterAttributes = [];
        
        foreach ($attributeOptions as $attrs) {
            if (is_array($attrs)) {
                foreach ($attrs as $key => $value) {
                    // Ürün Özellikleri altındaki teknik özellikleri kontrol et
                    if ($key === 'Ürün Özellikleri' && is_array($value)) {
                        foreach ($value as $techKey => $techValue) {
                            if (!is_string($techValue) || strlen($techValue) > 50) continue;
                            if (is_numeric($techValue)) continue;
                            if (empty(trim($techValue))) continue;
                            
                            if (!isset($filterAttributes[$techKey])) {
                                $filterAttributes[$techKey] = [];
                            }
                            $filterAttributes[$techKey][] = trim($techValue);
                        }
                        continue;
                    }
                    
                    // XML field prefixlerini atla
                    if (str_starts_with($key, 'Fiyat_') || 
                        str_starts_with($key, 'AnaGrup_') || 
                        str_starts_with($key, 'AltGrup_') || 
                        str_starts_with($key, 'Kategoriler_') || 
                        str_starts_with($key, 'urunResimleri_') || 
                        str_starts_with($key, 'TeknikOzellikler_')) {
                        continue;
                    }
                    
                    // Atlanacak field'lar
                    $skipKeys = ['Detay', 'Doviz', 'Kdv', 'Desi', 'Kod', 'Barkod', 'Miktar', 'AnaResim', 'Aciklama'];
                    if (in_array($key, $skipKeys)) continue;
                    
                    // String değer kontrolü
                    if (!is_string($value) || strlen($value) > 50) continue;
                    if (is_numeric($value)) continue;
                    if (empty(trim($value))) continue;
                    
                    if (!isset($filterAttributes[$key])) {
                        $filterAttributes[$key] = [];
                    }
                    $filterAttributes[$key][] = trim($value);
                }
            }
        }

        // Unique values - Sadece 2-30 arası farklı değeri olanları göster
        $finalAttributes = [];
        foreach ($filterAttributes as $key => $values) {
            $uniqueValues = array_values(array_unique($values));
            if (count($uniqueValues) >= 2 && count($uniqueValues) <= 30) {
                $finalAttributes[$key] = $uniqueValues;
            }
        }
        $filterAttributes = $finalAttributes;

        // Apply filters
        $filters = $request->only(['price_min', 'price_max', 'brand', 'search', 'in_stock']);
        
        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }
        
        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }
        
        if ($request->filled('brand')) {
            $query->join('products_db.vendors as filter_vendor', 'products.vendor_id', '=', 'filter_vendor.id')
                ->where('filter_vendor.business_name', $request->brand);
        }
        
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'LIKE', "%{$request->search}%")
                  ->orWhere('description', 'LIKE', "%{$request->search}%");
            });
        }

        if ($request->filled('in_stock') && $request->in_stock == '1') {
            $query->where('stock_quantity', '>', 0);
        }

        // Özellik filtrelerini uygula
        foreach ($request->all() as $key => $value) {
            if (str_starts_with($key, 'attr_') && !empty($value)) {
                $attrName = str_replace('attr_', '', $key);
                $attrName = str_replace('_', ' ', $attrName);
                $query->whereRaw("JSON_EXTRACT(attributes, '$.\"{$attrName}\"') = ?", [$value]);
            }
        }

        // Apply sorting
        $sortBy = $request->get('sort', 'created_at');
        $sortOrder = $request->get('order', 'desc');
        
        $allowedSorts = ['created_at', 'price', 'name', 'stock_quantity'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy('products.' . $sortBy, $sortOrder);
        }

        // Select ürün bilgileri
        $query->select(
            'products.id',
            'products.name',
            'products.slug',
            'products.price',
            'products.compare_price',
            'products.main_image',
            'products.stock_quantity',
            'products.currency',
            'products.vendor_id',
            'products.created_at'
        );

        // Paginate results
        $products = $query->paginate(24)->withQueryString();
        
        // Vendor bilgilerini yükle
        $vendorIds = $products->pluck('vendor_id')->unique()->filter();
        $vendors = [];
        if ($vendorIds->isNotEmpty()) {
            $vendorsData = DB::connection('products_db')
                ->table('vendors')
                ->whereIn('id', $vendorIds)
                ->get()
                ->keyBy('id');
            
            // Her ürüne vendor bilgisini ekle
            foreach ($products as $product) {
                if (isset($product->vendor_id) && isset($vendorsData[$product->vendor_id])) {
                    $product->vendor = $vendorsData[$product->vendor_id];
                } else {
                    $product->vendor = null;
                }
            }
        } else {
            // Vendor yoksa null ekle
            foreach ($products as $product) {
                $product->vendor = null;
            }
        }

        return view('categories.show', compact(
            'category',
            'children',
            'products',
            'priceRange',
            'brands',
            'filterAttributes',
            'filters'
        ));
    }

    /**
     * Get category products (AJAX)
     */
    public function products(string $slug, Request $request): JsonResponse
    {
        $category = Category::where('slug', $slug)->active()->firstOrFail();
        
        $query = Product::where('category_id', $category->id)
            ->active()
            ->with(['vendor', 'variants']);

        // Apply filters (same as show method)
        $this->applyFilters($query, $request);

        $products = $query->paginate(24);

        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }

    /**
     * Search categories
     */
    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q', '');
        
        if (strlen($query) < 2) {
            return response()->json([
                'success' => true,
                'data' => []
            ]);
        }

        $categories = Category::search($query);

        return response()->json([
            'success' => true,
            'data' => $categories
        ]);
    }

    /**
     * Get category attributes
     */
    public function attributes(string $slug): JsonResponse
    {
        $category = Category::where('slug', $slug)->active()->firstOrFail();
        
        $attributes = $category->attributes()
            ->filterable()
            ->orderBy('sort_order')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $attributes
        ]);
    }

    /**
     * Get attribute values with counts
     */
    public function attributeValues(int $attributeId): JsonResponse
    {
        $attribute = CategoryAttribute::findOrFail($attributeId);
        $values = $attribute->getValuesWithCounts();

        return response()->json([
            'success' => true,
            'data' => $values
        ]);
    }

    /**
     * Get category statistics
     */
    public function statistics(string $slug): JsonResponse
    {
        $category = Category::where('slug', $slug)->active()->firstOrFail();
        
        $stats = [
            'products_count' => $category->products_count,
            'subcategories_count' => $category->children()->count(),
            'price_range' => $this->getCategoryPriceRange($category),
            'top_brands' => $this->getTopBrands($category),
            'recent_products' => $this->getRecentProducts($category)
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Apply filters to query
     */
    private function applyFilters($query, Request $request): void
    {
        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }
        
        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }
        
        if ($request->filled('brand')) {
            $query->whereHas('vendor', function($q) use ($request) {
                $q->where('business_name', 'LIKE', "%{$request->brand}%");
            });
        }
        
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'LIKE', "%{$request->search}%")
                  ->orWhere('description', 'LIKE', "%{$request->search}%");
            });
        }

        // Apply attribute filters
        foreach ($request->all() as $key => $value) {
            if (str_starts_with($key, 'attr_') && !empty($value)) {
                $attributeId = str_replace('attr_', '', $key);
                $query->whereHas('attributes', function($q) use ($attributeId, $value) {
                    $q->where('category_attribute_id', $attributeId)
                      ->where('value', $value);
                });
            }
        }
    }

    /**
     * Get category price range
     */
    private function getCategoryPriceRange(Category $category): array
    {
        $products = $category->products()->active();
        
        return [
            'min' => $products->min('price') ?? 0,
            'max' => $products->max('price') ?? 0
        ];
    }

    /**
     * Get top brands in category
     */
    private function getTopBrands(Category $category): array
    {
        return $category->products()
            ->active()
            ->with('vendor')
            ->get()
            ->groupBy('vendor.business_name')
            ->map(function($products) {
                return [
                    'name' => $products->first()->vendor->business_name,
                    'count' => $products->count()
                ];
            })
            ->sortByDesc('count')
            ->take(10)
            ->values()
            ->toArray();
    }

    /**
     * Get recent products in category
     */
    private function getRecentProducts(Category $category): array
    {
        return $category->products()
            ->active()
            ->with(['vendor', 'variants'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get()
            ->toArray();
    }
}
