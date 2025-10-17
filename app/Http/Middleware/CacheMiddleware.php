<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Response;

class CacheMiddleware
{
    public function handle(Request $request, Closure $next, $ttl = 300)
    {
        // Only cache GET requests
        if ($request->method() !== 'GET') {
            return $next($request);
        }
        
        // Generate cache key
        $cacheKey = 'page_' . md5($request->fullUrl());
        
        // Check if cached version exists
        if (Cache::has($cacheKey)) {
            return Response::make(Cache::get($cacheKey))
                ->header('X-Cache', 'HIT');
        }
        
        // Process request
        $response = $next($request);
        
        // Cache successful responses
        if ($response->getStatusCode() === 200) {
            Cache::put($cacheKey, $response->getContent(), $ttl);
            $response->header('X-Cache', 'MISS');
        }
        
        return $response;
    }
}
