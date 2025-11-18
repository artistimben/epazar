<?php

namespace App\Services\Microservices;

use App\Repositories\ProductRepository;
use App\Services\CacheService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProductService
{
    protected ProductRepository $productRepository;

    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    /**
     * Create a new product
     */
    public function create(array $productData): object
    {
        // Validate required fields
        $this->validateProductData($productData);

        // Generate slug if not provided
        if (!isset($productData['slug'])) {
            $productData['slug'] = $this->generateUniqueSlug($productData['name']);
        }

        // Set default values
        $productData = array_merge([
            'is_active' => true,
            'is_featured' => false,
            'stock_quantity' => 0,
            'total_sales' => 0,
            'view_count' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ], $productData);

        try {
            $product = $this->productRepository->create($productData);
            
            Log::info('Product created successfully', [
                'product_id' => $product->id,
                'vendor_id' => $product->vendor_id,
                'name' => $product->name
            ]);

            return $product;
        } catch (\Exception $e) {
            Log::error('Product creation failed', [
                'vendor_id' => $productData['vendor_id'],
                'name' => $productData['name'],
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Update product
     */
    public function update(string $productId, array $productData): object
    {
        $product = $this->productRepository->findById($productId);
        
        if (!$product) {
            throw new \Exception('Product not found');
        }

        // Remove fields that shouldn't be updated directly
        unset($productData['id'], $productData['created_at']);

        // Generate new slug if name changed
        if (isset($productData['name']) && $productData['name'] !== $product->name) {
            $productData['slug'] = $this->generateUniqueSlug($productData['name']);
        }

        $updated = $this->productRepository->update($productId, $productData);
        
        if (!$updated) {
            throw new \Exception('Failed to update product');
        }

        Log::info('Product updated successfully', [
            'product_id' => $productId,
            'changes' => array_keys($productData)
        ]);

        return $this->productRepository->findById($productId);
    }

    /**
     * Delete product
     */
    public function delete(string $productId): bool
    {
        $product = $this->productRepository->findById($productId);
        
        if (!$product) {
            throw new \Exception('Product not found');
        }

        $result = $this->productRepository->delete($productId);
        
        if ($result) {
            Log::info('Product deleted successfully', [
                'product_id' => $productId,
                'vendor_id' => $product->vendor_id
            ]);
        }

        return $result;
    }

    /**
     * Get product with full details
     */
    public function getProductDetails(string $productId): array
    {
        $product = $this->productRepository->findById($productId);
        
        if (!$product) {
            throw new \Exception('Product not found');
        }

        return [
            'product' => $product,
            'variants' => $this->productRepository->getVariants($productId),
            'attributes' => $this->productRepository->getAttributes($productId),
            'reviews' => $this->productRepository->getReviews($productId),
            'related_products' => $this->productRepository->getRelated($productId),
            'stats' => $this->productRepository->getProductStats($productId)
        ];
    }

    /**
     * Search products
     */
    public function searchProducts(array $searchParams = []): array
    {
        $query = $searchParams['query'] ?? '';
        $filters = $searchParams['filters'] ?? [];
        $page = $searchParams['page'] ?? 1;
        $limit = $searchParams['limit'] ?? 20;

        $products = $this->productRepository->search($query, $filters, $page, $limit);
        
        return [
            'products' => $products,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $limit,
                'total' => $products->count(),
                'has_more' => $products->count() === $limit
            ],
            'filters_applied' => $filters
        ];
    }

    /**
     * Get products by category
     */
    public function getProductsByCategory(string $categoryId, array $params = []): array
    {
        $page = $params['page'] ?? 1;
        $limit = $params['limit'] ?? 20;
        $sortBy = $params['sort_by'] ?? 'created_at';
        $sortOrder = $params['sort_order'] ?? 'desc';

        $products = $this->productRepository->getByCategory($categoryId, $page, $limit);
        
        return [
            'products' => $products,
            'category_id' => $categoryId,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $limit,
                'total' => $products->count(),
                'has_more' => $products->count() === $limit
            ]
        ];
    }

    /**
     * Get products by vendor
     */
    public function getProductsByVendor(string $vendorId, array $params = []): array
    {
        $page = $params['page'] ?? 1;
        $limit = $params['limit'] ?? 20;

        $products = $this->productRepository->getByVendor($vendorId, $page, $limit);
        
        return [
            'products' => $products,
            'vendor_id' => $vendorId,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $limit,
                'total' => $products->count(),
                'has_more' => $products->count() === $limit
            ]
        ];
    }

    /**
     * Get featured products
     */
    public function getFeaturedProducts(int $limit = 10): Collection
    {
        return $this->productRepository->getFeatured($limit);
    }

    /**
     * Get best selling products
     */
    public function getBestSellingProducts(int $limit = 10): Collection
    {
        return $this->productRepository->getBestSellers($limit);
    }

    /**
     * Get discounted products
     */
    public function getDiscountedProducts(int $limit = 10): Collection
    {
        return $this->productRepository->getDiscounted($limit);
    }

    /**
     * Update product stock
     */
    public function updateStock(string $productId, int $quantity, string $operation = 'set'): bool
    {
        $product = $this->productRepository->findById($productId);
        
        if (!$product) {
            throw new \Exception('Product not found');
        }

        $result = $this->productRepository->updateStock($productId, $quantity, $operation);
        
        if ($result) {
            Log::info('Product stock updated', [
                'product_id' => $productId,
                'operation' => $operation,
                'quantity' => $quantity,
                'new_stock' => $this->productRepository->findById($productId)->stock_quantity
            ]);
        }

        return $result;
    }

    /**
     * Reserve product stock
     */
    public function reserveStock(string $productId, int $quantity): bool
    {
        $product = $this->productRepository->findById($productId);
        
        if (!$product) {
            throw new \Exception('Product not found');
        }

        if ($product->stock_quantity < $quantity) {
            throw new \Exception('Insufficient stock');
        }

        return $this->updateStock($productId, $quantity, 'subtract');
    }

    /**
     * Release reserved stock
     */
    public function releaseStock(string $productId, int $quantity): bool
    {
        return $this->updateStock($productId, $quantity, 'add');
    }

    /**
     * Increment product view count
     */
    public function incrementViewCount(string $productId): bool
    {
        $product = $this->productRepository->findById($productId);
        
        if (!$product) {
            return false;
        }

        $result = $this->productRepository->update($productId, [
            'view_count' => $product->view_count + 1
        ]);

        // Invalidate product cache
        CacheService::invalidateProductCache($productId, $product->vendor_id);

        return $result;
    }

    /**
     * Mark product as featured
     */
    public function setFeatured(string $productId, bool $featured = true): bool
    {
        $updateData = [
            'is_featured' => $featured
        ];

        if ($featured) {
            $updateData['featured_at'] = now();
        } else {
            $updateData['featured_at'] = null;
        }

        return $this->productRepository->update($productId, $updateData);
    }

    /**
     * Get stock alerts
     */
    public function getStockAlerts(int $threshold = 10): Collection
    {
        return $this->productRepository->getStockAlerts($threshold);
    }

    /**
     * Bulk update products
     */
    public function bulkUpdate(array $productIds, array $updateData): array
    {
        $results = [];
        
        foreach ($productIds as $productId) {
            try {
                $this->update($productId, $updateData);
                $results[$productId] = ['success' => true];
            } catch (\Exception $e) {
                $results[$productId] = ['success' => false, 'error' => $e->getMessage()];
            }
        }

        return $results;
    }

    /**
     * Get product recommendations
     */
    public function getRecommendations(string $productId, int $limit = 4): Collection
    {
        $product = $this->productRepository->findById($productId);
        
        if (!$product) {
            return collect();
        }

        // Get related products from same category
        $recommendations = $this->productRepository->getRelated($productId, $limit);
        
        // If not enough recommendations, get best sellers from same category
        if ($recommendations->count() < $limit) {
            $bestSellers = $this->productRepository->getBestSellers($limit);
            $additional = $bestSellers->where('category_id', $product->category_id)
                ->where('id', '!=', $productId)
                ->take($limit - $recommendations->count());
            
            $recommendations = $recommendations->merge($additional);
        }

        return $recommendations->unique('id')->take($limit);
    }

    /**
     * Validate product data
     */
    private function validateProductData(array $data): void
    {
        $required = ['name', 'description', 'price', 'vendor_id', 'category_id'];
        
        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new \Exception("Field {$field} is required");
            }
        }

        // Validate price
        if (!is_numeric($data['price']) || $data['price'] <= 0) {
            throw new \Exception('Price must be a positive number');
        }

        // Validate stock quantity
        if (isset($data['stock_quantity']) && (!is_numeric($data['stock_quantity']) || $data['stock_quantity'] < 0)) {
            throw new \Exception('Stock quantity must be a non-negative number');
        }
    }

    /**
     * Generate unique slug
     */
    private function generateUniqueSlug(string $name): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while ($this->productRepository->findBySlug($slug)) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Get product analytics
     */
    public function getProductAnalytics(string $productId): array
    {
        return $this->productRepository->getProductStats($productId);
    }

    /**
     * Get vendor product analytics
     */
    public function getVendorProductAnalytics(string $vendorId): array
    {
        // This would typically aggregate data from multiple sources
        return [
            'total_products' => $this->productRepository->getByVendor($vendorId)->count(),
            'active_products' => $this->productRepository->getByVendor($vendorId)->where('is_active', true)->count(),
            'featured_products' => $this->productRepository->getByVendor($vendorId)->where('is_featured', true)->count(),
            'low_stock_products' => $this->productRepository->getByVendor($vendorId)->where('stock_quantity', '<', 10)->count(),
            'total_views' => $this->productRepository->getByVendor($vendorId)->sum('view_count'),
            'total_sales' => $this->productRepository->getByVendor($vendorId)->sum('total_sales')
        ];
    }
}
