<?php

namespace App\GraphQL\Mutations;

use App\Services\Microservices\ProductService;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class ProductMutation
{
    protected ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    /**
     * Create a new product
     */
    public function createProduct($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $user = $context->request()->user();
        
        if (!$user) {
            throw new \Exception('Authentication required');
        }

        $input = $args['input'];
        
        // Set vendor_id to current user if not provided
        if (!isset($input['vendor_id'])) {
            $input['vendor_id'] = $user->id;
        }

        return $this->productService->create($input);
    }

    /**
     * Update product
     */
    public function updateProduct($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $user = $context->request()->user();
        
        if (!$user) {
            throw new \Exception('Authentication required');
        }

        $id = $args['id'];
        $input = $args['input'];

        // Check if user owns the product or is admin
        $product = $this->productService->getProductRepository()->findById($id);
        
        if (!$product) {
            throw new \Exception('Product not found');
        }

        if ($product->vendor_id !== $user->id && $user->role !== 'admin') {
            throw new \Exception('Unauthorized to update this product');
        }

        return $this->productService->update($id, $input);
    }

    /**
     * Delete product
     */
    public function deleteProduct($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $user = $context->request()->user();
        
        if (!$user) {
            throw new \Exception('Authentication required');
        }

        $id = $args['id'];

        // Check if user owns the product or is admin
        $product = $this->productService->getProductRepository()->findById($id);
        
        if (!$product) {
            throw new \Exception('Product not found');
        }

        if ($product->vendor_id !== $user->id && $user->role !== 'admin') {
            throw new \Exception('Unauthorized to delete this product');
        }

        return $this->productService->delete($id);
    }

    /**
     * Update product stock
     */
    public function updateStock($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $user = $context->request()->user();
        
        if (!$user) {
            throw new \Exception('Authentication required');
        }

        $productId = $args['productId'];
        $quantity = $args['quantity'];
        $operation = $args['operation'] ?? 'set';

        // Check if user owns the product or is admin
        $product = $this->productService->getProductRepository()->findById($productId);
        
        if (!$product) {
            throw new \Exception('Product not found');
        }

        if ($product->vendor_id !== $user->id && $user->role !== 'admin') {
            throw new \Exception('Unauthorized to update this product');
        }

        return $this->productService->updateStock($productId, $quantity, $operation);
    }

    /**
     * Set product as featured
     */
    public function setFeatured($rootValue, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $user = $context->request()->user();
        
        if (!$user) {
            throw new \Exception('Authentication required');
        }

        $productId = $args['productId'];
        $featured = $args['featured'];

        // Check if user owns the product or is admin
        $product = $this->productService->getProductRepository()->findById($productId);
        
        if (!$product) {
            throw new \Exception('Product not found');
        }

        if ($product->vendor_id !== $user->id && $user->role !== 'admin') {
            throw new \Exception('Unauthorized to modify this product');
        }

        return $this->productService->setFeatured($productId, $featured);
    }
}
