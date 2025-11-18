<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class PerformanceMonitor
{
    /**
     * Monitor database query performance
     */
    public static function monitorQuery(string $connection, string $query, float $duration, array $bindings = []): void
    {
        $metrics = [
            'connection' => $connection,
            'query_type' => self::getQueryType($query),
            'duration_ms' => round($duration * 1000, 2),
            'timestamp' => now()->toISOString()
        ];

        // Log slow queries
        if ($duration > 0.1) {
            LoggingService::logDatabaseQuery($connection, $query, $duration, $bindings);
        }

        // Store metrics for analysis
        self::storeMetric('database_query', $metrics);
    }

    /**
     * Monitor cache performance
     */
    public static function monitorCache(string $operation, string $key, bool $hit, float $duration = null): void
    {
        $metrics = [
            'operation' => $operation,
            'hit' => $hit,
            'duration_ms' => $duration ? round($duration * 1000, 2) : null,
            'timestamp' => now()->toISOString()
        ];

        LoggingService::logCacheOperation($operation, $key, $hit, $duration);
        self::storeMetric('cache_operation', $metrics);
    }

    /**
     * Monitor API response time
     */
    public static function monitorApiResponse(string $endpoint, float $duration, int $statusCode, array $requestData = []): void
    {
        $metrics = [
            'endpoint' => $endpoint,
            'duration_ms' => round($duration * 1000, 2),
            'status_code' => $statusCode,
            'timestamp' => now()->toISOString()
        ];

        LoggingService::logApiRequest($endpoint, $requestData, ['status' => $statusCode], $duration);
        self::storeMetric('api_response', $metrics);
    }

    /**
     * Monitor service performance
     */
    public static function monitorService(string $service, string $operation, float $duration, array $context = []): void
    {
        $metrics = [
            'service' => $service,
            'operation' => $operation,
            'duration_ms' => round($duration * 1000, 2),
            'context' => $context,
            'timestamp' => now()->toISOString()
        ];

        LoggingService::logPerformance("{$service}.{$operation}", $duration, $context);
        self::storeMetric('service_operation', $metrics);
    }

    /**
     * Get system performance summary
     */
    public static function getPerformanceSummary(string $period = '1h'): array
    {
        $startTime = Carbon::now()->sub($period);
        
        return [
            'period' => $period,
            'start_time' => $startTime->toISOString(),
            'end_time' => now()->toISOString(),
            'database_performance' => self::getDatabasePerformance($startTime),
            'cache_performance' => self::getCachePerformance($startTime),
            'api_performance' => self::getApiPerformance($startTime),
            'service_performance' => self::getServicePerformance($startTime)
        ];
    }

    /**
     * Get database performance metrics
     */
    private static function getDatabasePerformance(Carbon $startTime): array
    {
        $metrics = self::getMetrics('database_query', $startTime);
        
        if (empty($metrics)) {
            return [
                'total_queries' => 0,
                'average_duration_ms' => 0,
                'slow_queries' => 0,
                'slowest_query_type' => null
            ];
        }
        
        $totalQueries = count($metrics);
        $averageDuration = array_sum(array_column($metrics, 'duration_ms')) / $totalQueries;
        $slowQueries = count(array_filter($metrics, fn($m) => $m['duration_ms'] > 100));
        
        $queryTypes = array_count_values(array_column($metrics, 'query_type'));
        $slowestQueryType = array_key_first(array_flip($queryTypes));
        
        return [
            'total_queries' => $totalQueries,
            'average_duration_ms' => round($averageDuration, 2),
            'slow_queries' => $slowQueries,
            'slowest_query_type' => $slowestQueryType,
            'performance_score' => self::calculatePerformanceScore($averageDuration, 100)
        ];
    }

    /**
     * Get cache performance metrics
     */
    private static function getCachePerformance(Carbon $startTime): array
    {
        $metrics = self::getMetrics('cache_operation', $startTime);
        
        if (empty($metrics)) {
            return [
                'total_operations' => 0,
                'hit_rate' => 0,
                'average_duration_ms' => 0,
                'performance_score' => 0
            ];
        }
        
        $totalOperations = count($metrics);
        $hits = count(array_filter($metrics, fn($m) => $m['hit'] === true));
        $hitRate = ($hits / $totalOperations) * 100;
        
        $durations = array_filter(array_column($metrics, 'duration_ms'));
        $averageDuration = !empty($durations) ? array_sum($durations) / count($durations) : 0;
        
        return [
            'total_operations' => $totalOperations,
            'hit_rate' => round($hitRate, 2),
            'average_duration_ms' => round($averageDuration, 2),
            'performance_score' => self::calculatePerformanceScore($hitRate, 80)
        ];
    }

    /**
     * Get API performance metrics
     */
    private static function getApiPerformance(Carbon $startTime): array
    {
        $metrics = self::getMetrics('api_response', $startTime);
        
        if (empty($metrics)) {
            return [
                'total_requests' => 0,
                'average_response_time_ms' => 0,
                'success_rate' => 0,
                'performance_score' => 0
            ];
        }
        
        $totalRequests = count($metrics);
        $averageResponseTime = array_sum(array_column($metrics, 'duration_ms')) / $totalRequests;
        $successfulRequests = count(array_filter($metrics, fn($m) => $m['status_code'] >= 200 && $m['status_code'] < 300));
        $successRate = ($successfulRequests / $totalRequests) * 100;
        
        return [
            'total_requests' => $totalRequests,
            'average_response_time_ms' => round($averageResponseTime, 2),
            'success_rate' => round($successRate, 2),
            'performance_score' => self::calculatePerformanceScore($averageResponseTime, 200, true)
        ];
    }

    /**
     * Get service performance metrics
     */
    private static function getServicePerformance(Carbon $startTime): array
    {
        $metrics = self::getMetrics('service_operation', $startTime);
        
        if (empty($metrics)) {
            return [
                'total_operations' => 0,
                'average_duration_ms' => 0,
                'services' => [],
                'performance_score' => 0
            ];
        }
        
        $totalOperations = count($metrics);
        $averageDuration = array_sum(array_column($metrics, 'duration_ms')) / $totalOperations;
        
        $services = [];
        foreach ($metrics as $metric) {
            $service = $metric['service'];
            if (!isset($services[$service])) {
                $services[$service] = [
                    'operations' => 0,
                    'total_duration' => 0,
                    'average_duration' => 0
                ];
            }
            
            $services[$service]['operations']++;
            $services[$service]['total_duration'] += $metric['duration_ms'];
        }
        
        foreach ($services as $service => &$data) {
            $data['average_duration'] = round($data['total_duration'] / $data['operations'], 2);
        }
        
        return [
            'total_operations' => $totalOperations,
            'average_duration_ms' => round($averageDuration, 2),
            'services' => $services,
            'performance_score' => self::calculatePerformanceScore($averageDuration, 1000)
        ];
    }

    /**
     * Store performance metric
     */
    private static function storeMetric(string $type, array $metric): void
    {
        $key = "performance:{$type}:" . now()->format('Y-m-d-H');
        
        // Store in Redis for real-time access
        Cache::store('redis')->push($key, $metric);
        
        // Keep only last 24 hours of data
        Cache::store('redis')->expire($key, 86400);
    }

    /**
     * Get metrics from cache
     */
    private static function getMetrics(string $type, Carbon $startTime): array
    {
        $metrics = [];
        $current = $startTime->copy();
        
        while ($current->lte(now())) {
            $key = "performance:{$type}:" . $current->format('Y-m-d-H');
            $hourlyMetrics = Cache::store('redis')->get($key, []);
            
            if (is_array($hourlyMetrics)) {
                $metrics = array_merge($metrics, $hourlyMetrics);
            }
            
            $current->addHour();
        }
        
        // Filter by timestamp
        return array_filter($metrics, function ($metric) use ($startTime) {
            return isset($metric['timestamp']) && 
                   Carbon::parse($metric['timestamp'])->gte($startTime);
        });
    }

    /**
     * Calculate performance score (0-100)
     */
    private static function calculatePerformanceScore(float $value, float $threshold, bool $inverse = false): int
    {
        if ($inverse) {
            // Lower is better (e.g., response time)
            $score = max(0, 100 - (($value / $threshold) * 100));
        } else {
            // Higher is better (e.g., hit rate)
            $score = min(100, ($value / $threshold) * 100);
        }
        
        return round($score);
    }

    /**
     * Get query type from SQL
     */
    private static function getQueryType(string $query): string
    {
        $query = trim(strtoupper($query));
        
        if (strpos($query, 'SELECT') === 0) return 'SELECT';
        if (strpos($query, 'INSERT') === 0) return 'INSERT';
        if (strpos($query, 'UPDATE') === 0) return 'UPDATE';
        if (strpos($query, 'DELETE') === 0) return 'DELETE';
        if (strpos($query, 'CREATE') === 0) return 'CREATE';
        if (strpos($query, 'DROP') === 0) return 'DROP';
        
        return 'OTHER';
    }

    /**
     * Get real-time system metrics
     */
    public static function getRealTimeMetrics(): array
    {
        return [
            'timestamp' => now()->toISOString(),
            'memory_usage' => memory_get_usage(true),
            'memory_peak' => memory_get_peak_usage(true),
            'active_connections' => self::getActiveConnections(),
            'cache_stats' => self::getCacheStats(),
            'queue_stats' => self::getQueueStats()
        ];
    }

    /**
     * Get active database connections
     */
    private static function getActiveConnections(): int
    {
        try {
            return DB::connection()->select('SHOW STATUS LIKE "Threads_connected"')[0]->Value ?? 0;
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Get cache statistics
     */
    private static function getCacheStats(): array
    {
        try {
            $redis = Cache::store('redis');
            return [
                'hit_rate' => $redis->get('cache:hit_rate', 0),
                'miss_rate' => $redis->get('cache:miss_rate', 0),
                'total_keys' => $redis->get('cache:total_keys', 0)
            ];
        } catch (\Exception $e) {
            return ['error' => 'Cache stats unavailable'];
        }
    }

    /**
     * Get queue statistics
     */
    private static function getQueueStats(): array
    {
        try {
            $queues = ['default', 'image-processing', 'email', 'notifications', 'integrations', 'analytics'];
            $stats = [];
            
            foreach ($queues as $queue) {
                $stats[$queue] = Cache::store('redis')->get("queue:{$queue}:size", 0);
            }
            
            return $stats;
        } catch (\Exception $e) {
            return ['error' => 'Queue stats unavailable'];
        }
    }
}
