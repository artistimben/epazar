<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Performance Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains performance optimization settings for the Ticaret
    | marketplace system designed to handle 30+ million products and
    | thousands of concurrent users.
    |
    */
    
    'cache' => [
        'default_ttl' => 3600, // 1 hour
        'product_ttl' => 1800, // 30 minutes
        'category_ttl' => 7200, // 2 hours
        'user_ttl' => 1800, // 30 minutes
        'search_ttl' => 300, // 5 minutes
    ],
    
    'database' => [
        'read_write_separation' => true,
        'connection_pooling' => true,
        'query_cache' => true,
        'slow_query_threshold' => 1000, // milliseconds
    ],
    
    'search' => [
        'driver' => 'meilisearch',
        'index_prefix' => 'ticaret_',
        'batch_size' => 1000,
        'auto_index' => true,
    ],
    
    'images' => [
        'optimization' => true,
        'webp_conversion' => true,
        'lazy_loading' => true,
        'cdn_enabled' => true,
        'max_width' => 1200,
        'max_height' => 1200,
        'quality' => 85,
    ],
    
    'queue' => [
        'batch_size' => 100,
        'max_tries' => 3,
        'timeout' => 300,
        'retry_after' => 90,
    ],
    
    'rate_limiting' => [
        'api_requests' => 1000, // per minute
        'search_requests' => 100, // per minute
        'upload_requests' => 10, // per minute
    ],
    
    'memory' => [
        'max_execution_time' => 300,
        'memory_limit' => '512M',
        'opcache_enabled' => true,
    ],
    
    'monitoring' => [
        'slow_queries' => true,
        'memory_usage' => true,
        'cache_hit_ratio' => true,
        'response_times' => true,
    ],
];
