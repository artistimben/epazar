<?php

namespace App\GraphQL\Queries;

use App\Services\Microservices\ProductService;
use App\Services\Microservices\CatalogService;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class ProductQuery
{
    protected ProductService $productService;
    protected CatalogService $catalogService;

    public function __construct(ProductService $productService, CatalogService $catalogService)
    {
        $this->productService = $productService;
        $this->catalogService = $catalogService;
    }

    /**
     * Get product by ID or slug
     */
    public function product($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        if (isset($args['id'])) {
            $product = $this->productService->getProductRepository()->findById($args['id']);
        } elseif (isset($args['slug'])) {
            $product = $this->productService->getProductRepository()->findBySlug($args['slug']);
        } else {
            throw new \Exception('Either id or slug must be provided');
        }

        if (!$product) {
            throw new \Exception('Product not found');
        }

        // Increment view count
        $this->productService->incrementViewCount($product->id);

        return $product;
    }

    /**
     * Search products
     */
    public function products($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $page = $args['page'] ?? 1;
        $limit = $args['limit'] ?? 20;
        $filters = $args['filters'] ?? [];

        $searchParams = [
            'page' => $page,
            'limit' => $limit,
            'filters' => $filters
        ];

        $result = $this->productService->searchProducts($searchParams);
        
        return $result['products'];
    }

    /**
     * Get featured products
     */
    public function featuredProducts($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $limit = $args['limit'] ?? 10;
        
        return $this->productService->getFeaturedProducts($limit);
    }

    /**
     * Get best selling products
     */
    public function bestSellingProducts($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $limit = $args['limit'] ?? 10;
        
        return $this->productService->getBestSellingProducts($limit);
    }

    /**
     * Get discounted products
     */
    public function discountedProducts($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $limit = $args['limit'] ?? 10;
        
        return $this->productService->getDiscountedProducts($limit);
    }

    /**
     * Get products by category
     */
    public function productsByCategory($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $categoryId = $args['categoryId'];
        $page = $args['page'] ?? 1;
        $limit = $args['limit'] ?? 20;

        $params = [
            'page' => $page,
            'limit' => $limit
        ];

        $result = $this->productService->getProductsByCategory($categoryId, $params);
        
        return $result['products'];
    }

    /**
     * Get products by vendor
     */
    public function productsByVendor($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $vendorId = $args['vendorId'];
        $page = $args['page'] ?? 1;
        $limit = $args['limit'] ?? 20;

        $params = [
            'page' => $page,
            'limit' => $limit
        ];

        $result = $this->productService->getProductsByVendor($vendorId, $params);
        
        return $result['products'];
    }

    /**
     * Get product stats
     */
    public function productStats($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $productId = $args['productId'];
        
        return $this->productService->getProductAnalytics($productId);
    }
}
