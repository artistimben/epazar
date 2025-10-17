<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $cacheKey = 'products_' . md5($request->fullUrl());
        
        $products = Cache::remember($cacheKey, 300, function () use ($request) {
            $query = Product::with(['vendor', 'category'])
                ->active()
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
    
    public function show($slug)
    {
        $cacheKey = 'product_' . $slug;
        
        $product = Cache::remember($cacheKey, 600, function () use ($slug) {
            return Product::with(['vendor', 'category', 'reviews.user'])
                ->where('slug', $slug)
                ->active()
                ->firstOrFail();
        });
        
        // Increment view count
        $product->increment('view_count');
        
        // Get related products
        $relatedProducts = Cache::remember("related_products_{$product->id}", 3600, function () use ($product) {
            return Product::with(['vendor', 'category'])
                ->where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)
                ->active()
                ->inStock()
                ->limit(8)
                ->get();
        });
        
        return response()->json([
            'message' => 'Product detail page has been removed',
            'product' => $product,
            'relatedProducts' => $relatedProducts
        ]);
    }
    
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        $category = $request->get('category');
        $minPrice = $request->get('min_price');
        $maxPrice = $request->get('max_price');
        $sort = $request->get('sort', 'relevance');
        
        $cacheKey = 'search_' . md5($request->fullUrl());
        
        $results = Cache::remember($cacheKey, 300, function () use ($query, $category, $minPrice, $maxPrice, $sort) {
            $searchQuery = Product::with(['vendor', 'category'])
                ->active()
                ->inStock();
            
            if ($query) {
                $searchQuery->where(function ($q) use ($query) {
                    $q->where('name', 'like', '%' . $query . '%')
                      ->orWhere('description', 'like', '%' . $query . '%')
                      ->orWhere('sku', 'like', '%' . $query . '%');
                });
            }
            
            if ($category) {
                $searchQuery->byCategory($category);
            }
            
            if ($minPrice) {
                $searchQuery->where('price', '>=', $minPrice);
            }
            
            if ($maxPrice) {
                $searchQuery->where('price', '<=', $maxPrice);
            }
            
            switch ($sort) {
                case 'price_asc':
                    $searchQuery->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $searchQuery->orderBy('price', 'desc');
                    break;
                case 'name':
                    $searchQuery->orderBy('name', 'asc');
                    break;
                case 'rating':
                    $searchQuery->orderBy('rating', 'desc');
                    break;
                default:
                    $searchQuery->orderBy('created_at', 'desc');
            }
            
            return $searchQuery->paginate(24);
        });
        
        return view('products.search', compact('results', 'query'));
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
                ->inStock()
                ->orderBy('is_featured', 'desc')
                ->orderBy('rating', 'desc')
                ->paginate(24);
        });
        
        return view('products.category', compact('category', 'products'));
    }
}