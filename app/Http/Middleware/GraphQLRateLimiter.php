<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class GraphQLRateLimiter
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        $ip = $request->ip();
        
        // Different limits based on authentication status
        $limits = $this->getLimits($user);
        
        // Check rate limits
        $rateLimitResult = $this->checkRateLimit($user, $ip, $limits);
        
        if (!$rateLimitResult['allowed']) {
            Log::warning('GraphQL rate limit exceeded', [
                'user_id' => $user?->id,
                'ip' => $ip,
                'limit' => $rateLimitResult['limit'],
                'remaining' => $rateLimitResult['remaining'],
                'reset_time' => $rateLimitResult['reset_time']
            ]);
            
            return response()->json([
                'error' => 'Rate limit exceeded',
                'message' => 'Too many requests. Please try again later.',
                'retry_after' => $rateLimitResult['retry_after']
            ], 429, [
                'X-RateLimit-Limit' => $rateLimitResult['limit'],
                'X-RateLimit-Remaining' => $rateLimitResult['remaining'],
                'X-RateLimit-Reset' => $rateLimitResult['reset_time'],
                'Retry-After' => $rateLimitResult['retry_after']
            ]);
        }
        
        // Add rate limit headers to response
        $response = $next($request);
        
        $response->headers->set('X-RateLimit-Limit', $rateLimitResult['limit']);
        $response->headers->set('X-RateLimit-Remaining', $rateLimitResult['remaining']);
        $response->headers->set('X-RateLimit-Reset', $rateLimitResult['reset_time']);
        
        return $response;
    }

    /**
     * Get rate limits based on user type
     */
    private function getLimits($user): array
    {
        if (!$user) {
            // Guest users
            return [
                'requests_per_minute' => 60,
                'requests_per_hour' => 1000,
                'requests_per_day' => 10000
            ];
        }
        
        switch ($user->role) {
            case 'admin':
                return [
                    'requests_per_minute' => 1000,
                    'requests_per_hour' => 50000,
                    'requests_per_day' => 1000000
                ];
                
            case 'vendor':
                return [
                    'requests_per_minute' => 200,
                    'requests_per_hour' => 10000,
                    'requests_per_day' => 100000
                ];
                
            case 'customer':
                return [
                    'requests_per_minute' => 100,
                    'requests_per_hour' => 5000,
                    'requests_per_day' => 50000
                ];
                
            default:
                return [
                    'requests_per_minute' => 60,
                    'requests_per_hour' => 1000,
                    'requests_per_day' => 10000
                ];
        }
    }

    /**
     * Check rate limit for user/IP
     */
    private function checkRateLimit($user, string $ip, array $limits): array
    {
        $identifier = $user ? "user:{$user->id}" : "ip:{$ip}";
        
        // Check minute limit
        $minuteKey = "graphql:minute:{$identifier}:" . now()->format('Y-m-d H:i');
        $minuteCount = Cache::get($minuteKey, 0);
        
        if ($minuteCount >= $limits['requests_per_minute']) {
            return [
                'allowed' => false,
                'limit' => $limits['requests_per_minute'],
                'remaining' => 0,
                'reset_time' => now()->addMinute()->timestamp,
                'retry_after' => 60
            ];
        }
        
        // Check hour limit
        $hourKey = "graphql:hour:{$identifier}:" . now()->format('Y-m-d H');
        $hourCount = Cache::get($hourKey, 0);
        
        if ($hourCount >= $limits['requests_per_hour']) {
            return [
                'allowed' => false,
                'limit' => $limits['requests_per_hour'],
                'remaining' => 0,
                'reset_time' => now()->addHour()->timestamp,
                'retry_after' => 3600
            ];
        }
        
        // Check day limit
        $dayKey = "graphql:day:{$identifier}:" . now()->format('Y-m-d');
        $dayCount = Cache::get($dayKey, 0);
        
        if ($dayCount >= $limits['requests_per_day']) {
            return [
                'allowed' => false,
                'limit' => $limits['requests_per_day'],
                'remaining' => 0,
                'reset_time' => now()->addDay()->timestamp,
                'retry_after' => 86400
            ];
        }
        
        // Increment counters
        Cache::put($minuteKey, $minuteCount + 1, now()->addMinute());
        Cache::put($hourKey, $hourCount + 1, now()->addHour());
        Cache::put($dayKey, $dayCount + 1, now()->addDay());
        
        return [
            'allowed' => true,
            'limit' => $limits['requests_per_minute'],
            'remaining' => $limits['requests_per_minute'] - ($minuteCount + 1),
            'reset_time' => now()->addMinute()->timestamp,
            'retry_after' => 0
        ];
    }
}
