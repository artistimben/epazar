<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class CacheService
{
    /**
     * Cache tags for different microservices
     */
    const TAG_USERS = 'users';
    const TAG_PRODUCTS = 'products';
    const TAG_ORDERS = 'orders';
    const TAG_CATALOG = 'catalog';
    const TAG_INTEGRATIONS = 'integrations';
    const TAG_ANALYTICS = 'analytics';

    /**
     * Cache TTL (Time To Live) in seconds
     */
    const TTL_SHORT = 300;   // 5 minutes
    const TTL_MEDIUM = 1800; // 30 minutes
    const TTL_LONG = 3600;   // 1 hour
    const TTL_VERY_LONG = 86400; // 24 hours

    /**
     * Get cached data with fallback
     */
    public static function get(string $key, $default = null, array $tags = [])
    {
        try {
            if (empty($tags)) {
                return Cache::get($key, $default);
            }
            
            return Cache::tags($tags)->get($key, $default);
        } catch (\Exception $e) {
            Log::error('Cache get error', [
                'key' => $key,
                'tags' => $tags,
                'error' => $e->getMessage()
            ]);
            return $default;
        }
    }

    /**
     * Set cached data with TTL and tags
     */
    public static function set(string $key, $value, int $ttl = null, array $tags = [])
    {
        try {
            $ttl = $ttl ?? self::TTL_MEDIUM;
            
            if (empty($tags)) {
                return Cache::put($key, $value, $ttl);
            }
            
            return Cache::tags($tags)->put($key, $value, $ttl);
        } catch (\Exception $e) {
            Log::error('Cache set error', [
                'key' => $key,
                'ttl' => $ttl,
                'tags' => $tags,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Remember cached data with callback
     */
    public static function remember(string $key, callable $callback, int $ttl = null, array $tags = [])
    {
        try {
            $ttl = $ttl ?? self::TTL_MEDIUM;
            
            if (empty($tags)) {
                return Cache::remember($key, $ttl, $callback);
            }
            
            return Cache::tags($tags)->remember($key, $ttl, $callback);
        } catch (\Exception $e) {
            Log::error('Cache remember error', [
                'key' => $key,
                'ttl' => $ttl,
                'tags' => $tags,
                'error' => $e->getMessage()
            ]);
            return $callback();
        }
    }

    /**
     * Forget cached data
     */
    public static function forget(string $key, array $tags = [])
    {
        try {
            if (empty($tags)) {
                return Cache::forget($key);
            }
            
            return Cache::tags($tags)->forget($key);
        } catch (\Exception $e) {
            Log::error('Cache forget error', [
                'key' => $key,
                'tags' => $tags,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Flush cache by tags
     */
    public static function flush(array $tags)
    {
        try {
            return Cache::tags($tags)->flush();
        } catch (\Exception $e) {
            Log::error('Cache flush error', [
                'tags' => $tags,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * User-related cache operations
     */
    public static function getUser(string $userId)
    {
        return self::get("user:{$userId}", null, [self::TAG_USERS]);
    }

    public static function setUser(string $userId, $userData)
    {
        return self::set("user:{$userId}", $userData, self::TTL_LONG, [self::TAG_USERS]);
    }

    public static function forgetUser(string $userId)
    {
        return self::forget("user:{$userId}", [self::TAG_USERS]);
    }

    public static function flushUsers()
    {
        return self::flush([self::TAG_USERS]);
    }

    /**
     * Product-related cache operations
     */
    public static function getProduct(string $productId)
    {
        return self::get("product:{$productId}", null, [self::TAG_PRODUCTS]);
    }

    public static function setProduct(string $productId, $productData)
    {
        return self::set("product:{$productId}", $productData, self::TTL_LONG, [self::TAG_PRODUCTS]);
    }

    public static function forgetProduct(string $productId)
    {
        return self::forget("product:{$productId}", [self::TAG_PRODUCTS]);
    }

    public static function getProductsByVendor(string $vendorId)
    {
        return self::get("products:vendor:{$vendorId}", null, [self::TAG_PRODUCTS]);
    }

    public static function setProductsByVendor(string $vendorId, $productsData)
    {
        return self::set("products:vendor:{$vendorId}", $productsData, self::TTL_MEDIUM, [self::TAG_PRODUCTS]);
    }

    public static function flushProducts()
    {
        return self::flush([self::TAG_PRODUCTS]);
    }

    /**
     * Category-related cache operations
     */
    public static function getCategory(string $categoryId)
    {
        return self::get("category:{$categoryId}", null, [self::TAG_CATALOG]);
    }

    public static function setCategory(string $categoryId, $categoryData)
    {
        return self::set("category:{$categoryId}", $categoryData, self::TTL_VERY_LONG, [self::TAG_CATALOG]);
    }

    public static function getCategoryTree()
    {
        return self::get("category:tree", null, [self::TAG_CATALOG]);
    }

    public static function setCategoryTree($treeData)
    {
        return self::set("category:tree", $treeData, self::TTL_VERY_LONG, [self::TAG_CATALOG]);
    }

    public static function flushCatalog()
    {
        return self::flush([self::TAG_CATALOG]);
    }

    /**
     * Order-related cache operations
     */
    public static function getOrder(string $orderId)
    {
        return self::get("order:{$orderId}", null, [self::TAG_ORDERS]);
    }

    public static function setOrder(string $orderId, $orderData)
    {
        return self::set("order:{$orderId}", $orderData, self::TTL_LONG, [self::TAG_ORDERS]);
    }

    public static function getOrdersByUser(string $userId)
    {
        return self::get("orders:user:{$userId}", null, [self::TAG_ORDERS]);
    }

    public static function setOrdersByUser(string $userId, $ordersData)
    {
        return self::set("orders:user:{$userId}", $ordersData, self::TTL_MEDIUM, [self::TAG_ORDERS]);
    }

    public static function flushOrders()
    {
        return self::flush([self::TAG_ORDERS]);
    }

    /**
     * Analytics-related cache operations
     */
    public static function getAnalytics(string $key)
    {
        return self::get("analytics:{$key}", null, [self::TAG_ANALYTICS]);
    }

    public static function setAnalytics(string $key, $data, int $ttl = null)
    {
        return self::set("analytics:{$key}", $data, $ttl ?? self::TTL_MEDIUM, [self::TAG_ANALYTICS]);
    }

    public static function flushAnalytics()
    {
        return self::flush([self::TAG_ANALYTICS]);
    }

    /**
     * Smart cache invalidation
     */
    public static function invalidateProductCache(string $productId, string $vendorId = null)
    {
        // Remove product cache
        self::forgetProduct($productId);
        
        // Remove vendor products cache if vendor ID provided
        if ($vendorId) {
            self::forget("products:vendor:{$vendorId}", [self::TAG_PRODUCTS]);
        }
        
        // Remove category cache as product might affect category listings
        self::flushCatalog();
    }

    public static function invalidateUserCache(string $userId)
    {
        // Remove user cache
        self::forgetUser($userId);
        
        // Remove user orders cache
        self::forget("orders:user:{$userId}", [self::TAG_ORDERS]);
    }

    public static function invalidateOrderCache(string $orderId, string $userId = null)
    {
        // Remove order cache
        self::forget("order:{$orderId}", [self::TAG_ORDERS]);
        
        // Remove user orders cache if user ID provided
        if ($userId) {
            self::forget("orders:user:{$userId}", [self::TAG_ORDERS]);
        }
    }

    /**
     * Cache statistics
     */
    public static function getStats()
    {
        try {
            // This is a simplified version - in production you'd want more detailed stats
            return [
                'cache_driver' => config('cache.default'),
                'redis_host' => config('database.redis.default.host'),
                'redis_port' => config('database.redis.default.port'),
                'cache_prefix' => config('database.redis.options.prefix'),
            ];
        } catch (\Exception $e) {
            Log::error('Cache stats error', ['error' => $e->getMessage()]);
            return [];
        }
    }
}
