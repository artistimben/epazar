<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ApiThrottling
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $throttleType = 'default')
    {
        $throttleConfig = $this->getThrottleConfig($throttleType);
        $identifier = $this->getIdentifier($request);
        
        // Check if request should be throttled
        $throttleResult = $this->checkThrottle($identifier, $throttleConfig);
        
        if (!$throttleResult['allowed']) {
            Log::warning('API throttling triggered', [
                'identifier' => $identifier,
                'throttle_type' => $throttleType,
                'limit' => $throttleConfig['limit'],
                'window' => $throttleConfig['window'],
                'retry_after' => $throttleResult['retry_after']
            ]);
            
            return response()->json([
                'error' => 'Too Many Requests',
                'message' => 'API rate limit exceeded. Please slow down your requests.',
                'retry_after' => $throttleResult['retry_after']
            ], 429, [
                'Retry-After' => $throttleResult['retry_after'],
                'X-RateLimit-Limit' => $throttleConfig['limit'],
                'X-RateLimit-Remaining' => 0,
                'X-RateLimit-Reset' => $throttleResult['reset_time']
            ]);
        }
        
        $response = $next($request);
        
        // Add throttling headers
        $response->headers->set('X-RateLimit-Limit', $throttleConfig['limit']);
        $response->headers->set('X-RateLimit-Remaining', $throttleResult['remaining']);
        $response->headers->set('X-RateLimit-Reset', $throttleResult['reset_time']);
        
        return $response;
    }

    /**
     * Get throttle configuration based on type
     */
    private function getThrottleConfig(string $throttleType): array
    {
        $configs = [
            'default' => [
                'limit' => 1000,
                'window' => 3600, // 1 hour
                'burst_limit' => 100 // Burst requests allowed
            ],
            'strict' => [
                'limit' => 100,
                'window' => 3600,
                'burst_limit' => 10
            ],
            'lenient' => [
                'limit' => 10000,
                'window' => 3600,
                'burst_limit' => 1000
            ],
            'upload' => [
                'limit' => 50,
                'window' => 3600,
                'burst_limit' => 5
            ],
            'search' => [
                'limit' => 500,
                'window' => 3600,
                'burst_limit' => 50
            ]
        ];
        
        return $configs[$throttleType] ?? $configs['default'];
    }

    /**
     * Get unique identifier for throttling
     */
    private function getIdentifier(Request $request): string
    {
        $user = $request->user();
        
        if ($user) {
            return "user:{$user->id}";
        }
        
        // For guest users, use IP + User-Agent hash
        $ip = $request->ip();
        $userAgent = $request->userAgent() ?? 'unknown';
        $hash = hash('sha256', $ip . $userAgent);
        
        return "guest:{$hash}";
    }

    /**
     * Check throttle limits
     */
    private function checkThrottle(string $identifier, array $config): array
    {
        $now = now();
        $windowStart = $now->copy()->subSeconds($config['window']);
        
        // Get current request count for the window
        $key = "api:throttle:{$identifier}:" . $now->format('Y-m-d-H');
        $currentCount = Cache::get($key, 0);
        
        // Check burst limit (requests in last minute)
        $burstKey = "api:burst:{$identifier}:" . $now->format('Y-m-d-H-i');
        $burstCount = Cache::get($burstKey, 0);
        
        // Check if limits are exceeded
        if ($currentCount >= $config['limit']) {
            $resetTime = $now->copy()->addHour()->timestamp;
            $retryAfter = 3600;
            
            return [
                'allowed' => false,
                'remaining' => 0,
                'reset_time' => $resetTime,
                'retry_after' => $retryAfter
            ];
        }
        
        if ($burstCount >= $config['burst_limit']) {
            $resetTime = $now->copy()->addMinute()->timestamp;
            $retryAfter = 60;
            
            return [
                'allowed' => false,
                'remaining' => 0,
                'reset_time' => $resetTime,
                'retry_after' => $retryAfter
            ];
        }
        
        // Increment counters
        Cache::put($key, $currentCount + 1, $now->copy()->addHour());
        Cache::put($burstKey, $burstCount + 1, $now->copy()->addMinute());
        
        return [
            'allowed' => true,
            'remaining' => $config['limit'] - ($currentCount + 1),
            'reset_time' => $now->copy()->addHour()->timestamp,
            'retry_after' => 0
        ];
    }
}
