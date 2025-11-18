<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class LoggingService
{
    /**
     * Log levels by service
     */
    const SERVICE_LOG_LEVELS = [
        'users' => 'info',
        'products' => 'info',
        'orders' => 'info',
        'catalog' => 'info',
        'integrations' => 'warning',
        'analytics' => 'info',
        'system' => 'error'
    ];

    /**
     * Log service activity
     */
    public static function logServiceActivity(string $service, string $action, array $data = [], string $level = null): void
    {
        $level = $level ?? self::SERVICE_LOG_LEVELS[$service] ?? 'info';
        
        $logData = array_merge([
            'service' => $service,
            'action' => $action,
            'timestamp' => now()->toISOString(),
            'request_id' => request()->header('X-Request-ID', uniqid())
        ], $data);

        // Log to Laravel's default log
        Log::channel('daily')->{$level}("Service Activity: {$service}.{$action}", $logData);
        
        // Log to service-specific file
        self::logToServiceFile($service, $action, $logData, $level);
    }

    /**
     * Log to service-specific file
     */
    private static function logToServiceFile(string $service, string $action, array $data, string $level): void
    {
        $date = Carbon::now()->format('Y-m-d');
        $filename = "logs/services/{$service}/{$date}.log";
        
        $logEntry = [
            'timestamp' => $data['timestamp'],
            'level' => strtoupper($level),
            'service' => $service,
            'action' => $action,
            'data' => $data
        ];
        
        $logLine = json_encode($logEntry) . PHP_EOL;
        
        Storage::disk('local')->append($filename, $logLine);
    }

    /**
     * Log API request
     */
    public static function logApiRequest(string $endpoint, array $requestData = [], array $responseData = [], float $responseTime = null): void
    {
        $logData = [
            'endpoint' => $endpoint,
            'method' => request()->method(),
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'user_id' => request()->user()?->id,
            'request_size' => strlen(json_encode($requestData)),
            'response_time' => $responseTime,
            'status' => $responseData['status'] ?? 'unknown'
        ];

        Log::channel('daily')->info('API Request', $logData);
        
        // Log to API-specific file
        $date = Carbon::now()->format('Y-m-d');
        $filename = "logs/api/{$date}.log";
        
        $logEntry = [
            'timestamp' => now()->toISOString(),
            'level' => 'INFO',
            'type' => 'api_request',
            'data' => $logData
        ];
        
        Storage::disk('local')->append($filename, json_encode($logEntry) . PHP_EOL);
    }

    /**
     * Log performance metrics
     */
    public static function logPerformance(string $operation, float $duration, array $metrics = []): void
    {
        $logData = [
            'operation' => $operation,
            'duration_ms' => round($duration * 1000, 2),
            'metrics' => $metrics,
            'timestamp' => now()->toISOString()
        ];

        Log::channel('daily')->info('Performance Metric', $logData);
        
        // Log slow operations
        if ($duration > 1.0) { // More than 1 second
            Log::channel('daily')->warning('Slow Operation', $logData);
        }
        
        // Log to performance file
        $date = Carbon::now()->format('Y-m-d');
        $filename = "logs/performance/{$date}.log";
        
        $logEntry = [
            'timestamp' => now()->toISOString(),
            'level' => $duration > 1.0 ? 'WARNING' : 'INFO',
            'type' => 'performance',
            'data' => $logData
        ];
        
        Storage::disk('local')->append($filename, json_encode($logEntry) . PHP_EOL);
    }

    /**
     * Log database query
     */
    public static function logDatabaseQuery(string $connection, string $query, float $duration, array $bindings = []): void
    {
        $logData = [
            'connection' => $connection,
            'query' => $query,
            'duration_ms' => round($duration * 1000, 2),
            'bindings' => $bindings,
            'timestamp' => now()->toISOString()
        ];

        // Only log slow queries
        if ($duration > 0.1) { // More than 100ms
            Log::channel('daily')->warning('Slow Database Query', $logData);
            
            // Log to database-specific file
            $date = Carbon::now()->format('Y-m-d');
            $filename = "logs/database/{$date}.log";
            
            $logEntry = [
                'timestamp' => now()->toISOString(),
                'level' => 'WARNING',
                'type' => 'slow_query',
                'data' => $logData
            ];
            
            Storage::disk('local')->append($filename, json_encode($logEntry) . PHP_EOL);
        }
    }

    /**
     * Log cache operations
     */
    public static function logCacheOperation(string $operation, string $key, bool $hit = null, float $duration = null): void
    {
        $logData = [
            'operation' => $operation,
            'key' => $key,
            'hit' => $hit,
            'duration_ms' => $duration ? round($duration * 1000, 2) : null,
            'timestamp' => now()->toISOString()
        ];

        if ($operation === 'miss' && $hit === false) {
            Log::channel('daily')->debug('Cache Miss', $logData);
        }
        
        // Log to cache-specific file
        $date = Carbon::now()->format('Y-m-d');
        $filename = "logs/cache/{$date}.log";
        
        $logEntry = [
            'timestamp' => now()->toISOString(),
            'level' => $hit === false ? 'DEBUG' : 'INFO',
            'type' => 'cache_operation',
            'data' => $logData
        ];
        
        Storage::disk('local')->append($filename, json_encode($logEntry) . PHP_EOL);
    }

    /**
     * Log error with context
     */
    public static function logError(\Throwable $exception, array $context = []): void
    {
        $logData = [
            'error' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'trace' => $exception->getTraceAsString(),
            'context' => $context,
            'timestamp' => now()->toISOString()
        ];

        Log::channel('daily')->error('Application Error', $logData);
        
        // Log to error-specific file
        $date = Carbon::now()->format('Y-m-d');
        $filename = "logs/errors/{$date}.log";
        
        $logEntry = [
            'timestamp' => now()->toISOString(),
            'level' => 'ERROR',
            'type' => 'application_error',
            'data' => $logData
        ];
        
        Storage::disk('local')->append($filename, json_encode($logEntry) . PHP_EOL);
    }

    /**
     * Get log statistics for a service
     */
    public static function getLogStats(string $service, string $date = null): array
    {
        $date = $date ?? Carbon::now()->format('Y-m-d');
        $filename = "logs/services/{$service}/{$date}.log";
        
        if (!Storage::disk('local')->exists($filename)) {
            return [
                'total_logs' => 0,
                'by_level' => [],
                'by_action' => [],
                'error_count' => 0
            ];
        }
        
        $logs = collect(explode(PHP_EOL, Storage::disk('local')->get($filename)))
            ->filter()
            ->map(fn($line) => json_decode($line, true))
            ->filter();
        
        $stats = [
            'total_logs' => $logs->count(),
            'by_level' => $logs->groupBy('level')->map->count(),
            'by_action' => $logs->groupBy('data.action')->map->count(),
            'error_count' => $logs->where('level', 'ERROR')->count()
        ];
        
        return $stats;
    }

    /**
     * Clean up old log files
     */
    public static function cleanupOldLogs(int $daysToKeep = 30): int
    {
        $cutoffDate = Carbon::now()->subDays($daysToKeep);
        $deletedCount = 0;
        
        $logDirectories = [
            'logs/services',
            'logs/api',
            'logs/performance',
            'logs/database',
            'logs/cache',
            'logs/errors'
        ];
        
        foreach ($logDirectories as $directory) {
            if (Storage::disk('local')->exists($directory)) {
                $files = Storage::disk('local')->files($directory);
                
                foreach ($files as $file) {
                    $filename = basename($file, '.log');
                    
                    try {
                        $fileDate = Carbon::createFromFormat('Y-m-d', $filename);
                        
                        if ($fileDate->lt($cutoffDate)) {
                            Storage::disk('local')->delete($file);
                            $deletedCount++;
                        }
                    } catch (\Exception $e) {
                        // Skip files that don't match date format
                        continue;
                    }
                }
            }
        }
        
        Log::info('Log cleanup completed', [
            'deleted_files' => $deletedCount,
            'cutoff_date' => $cutoffDate->format('Y-m-d')
        ]);
        
        return $deletedCount;
    }
}
