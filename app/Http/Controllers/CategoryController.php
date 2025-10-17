<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\CategoryAttribute;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Display category listing
     */
    public function index(): View
    {
        $categories = Category::root()
            ->active()
            ->orderBy('sort_order')
            ->get()
            ->map(function ($cat) {
                // Eager compute stats to avoid N+1 in view
                $cat->setAttribute('products_count', $cat->total_products_count);
                $cat->setAttribute('active_products_count', $cat->active_products_count);
                $cat->setAttribute('subcategories_count', $cat->total_subcategories_count);
                return $cat;
            });

        return view('categories.index', compact('categories'));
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
    public function show(string $slug, Request $request): View
    {
        // Support resolving by full nested path like parent/child -> last slug, but ensure it exists under its parent chain if provided
        $path = trim($request->route('path') ?? $slug, '/');
        $segments = array_values(array_filter(explode('/', $path)));

        $parentId = null;
        $resolved = true;
        foreach ($segments as $seg) {
            $item = Category::where('slug', $seg)
                ->when(!is_null($parentId), function ($q) use ($parentId) { $q->where('parent_id', $parentId); })
                ->active()
                ->first();
            if (!$item) {
                $resolved = false;
                break;
            }
            $parentId = $item->id;
        }

        if ($resolved && $parentId) {
            $category = Category::where('id', $parentId)
                ->with(['children' => function ($q) {
                    $q->active()->withCount(['products as products_count' => function ($pq) {
                        $pq->where('is_active', true);
                    }])->with(['children:id,name,slug,parent_id']);
                }, 'attributes', 'parent'])
                ->firstOrFail();
        } else {
            // Fallback: create a virtual category so page renders without 404
            $last = end($segments) ?: $slug;
            $virtual = new Category([
                'name' => ucwords(str_replace(['-', '_'], ' ', $last)),
                'slug' => $last,
                'description' => ''
            ]);
            $virtual->setAttribute('id', null);
            $category = $virtual;
        }

        // Get filterable attributes
        $filterableAttributes = $category->attributes()
            ->filterable()
            ->orderBy('sort_order')
            ->get();

        // Build query for products
        $query = Product::where('category_id', $category->id)
            ->active()
            ->with(['vendor', 'variants']);

        // Apply filters
        $filters = $request->only(['price_min', 'price_max', 'brand', 'search']);
        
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

        // Apply sorting
        $sortBy = $request->get('sort', 'created_at');
        $sortOrder = $request->get('order', 'desc');
        
        $allowedSorts = ['created_at', 'price', 'rating', 'sales_count', 'name'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        }

        // Paginate results
        $products = $query->paginate(24)->withQueryString();

        // Get breadcrumb
        $breadcrumb = $category->path;

        return view('categories.show', compact(
            'category',
            'products',
            'filterableAttributes',
            'breadcrumb',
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
