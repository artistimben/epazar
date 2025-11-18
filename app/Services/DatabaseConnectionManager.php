<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DatabaseConnectionManager
{
    /**
     * Get read connection for a microservice
     */
    public static function getReadConnection(string $service): string
    {
        $readConnections = [
            'users' => 'users_db_read',
            'products' => 'products_db_read',
            'orders' => 'orders_db_read',
            'catalog' => 'catalog_db_read',
            'integrations' => 'integrations_db_read',
            'analytics' => 'analytics_db_read'
        ];

        return $readConnections[$service] ?? $service . '_db_read';
    }

    /**
     * Get write connection for a microservice
     */
    public static function getWriteConnection(string $service): string
    {
        $writeConnections = [
            'users' => 'users_db',
            'products' => 'products_db',
            'orders' => 'orders_db',
            'catalog' => 'catalog_db',
            'integrations' => 'integrations_db',
            'analytics' => 'analytics_db'
        ];

        return $writeConnections[$service] ?? $service . '_db';
    }

    /**
     * Execute read query with automatic connection selection
     */
    public static function read(string $service, callable $callback)
    {
        $connection = self::getReadConnection($service);
        
        try {
            return DB::connection($connection)->transaction(function () use ($callback, $connection) {
                return $callback(DB::connection($connection));
            });
        } catch (\Exception $e) {
            Log::error('Read query failed', [
                'service' => $service,
                'connection' => $connection,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Execute write query with automatic connection selection
     */
    public static function write(string $service, callable $callback)
    {
        $connection = self::getWriteConnection($service);
        
        try {
            return DB::connection($connection)->transaction(function () use ($callback, $connection) {
                return $callback(DB::connection($connection));
            });
        } catch (\Exception $e) {
            Log::error('Write query failed', [
                'service' => $service,
                'connection' => $connection,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Execute read query with fallback to write connection
     */
    public static function readWithFallback(string $service, callable $callback)
    {
        try {
            return self::read($service, $callback);
        } catch (\Exception $e) {
            Log::warning('Read connection failed, falling back to write connection', [
                'service' => $service,
                'error' => $e->getMessage()
            ]);
            
            return self::write($service, $callback);
        }
    }

    /**
     * Check connection health
     */
    public static function checkConnectionHealth(string $service): array
    {
        $readConnection = self::getReadConnection($service);
        $writeConnection = self::getWriteConnection($service);
        
        $health = [
            'service' => $service,
            'read_connection' => $readConnection,
            'write_connection' => $writeConnection,
            'read_healthy' => false,
            'write_healthy' => false,
            'read_latency' => null,
            'write_latency' => null
        ];

        // Test read connection
        try {
            $start = microtime(true);
            DB::connection($readConnection)->select('SELECT 1');
            $health['read_healthy'] = true;
            $health['read_latency'] = round((microtime(true) - $start) * 1000, 2);
        } catch (\Exception $e) {
            Log::error('Read connection health check failed', [
                'service' => $service,
                'connection' => $readConnection,
                'error' => $e->getMessage()
            ]);
        }

        // Test write connection
        try {
            $start = microtime(true);
            DB::connection($writeConnection)->select('SELECT 1');
            $health['write_healthy'] = true;
            $health['write_latency'] = round((microtime(true) - $start) * 1000, 2);
        } catch (\Exception $e) {
            Log::error('Write connection health check failed', [
                'service' => $service,
                'connection' => $writeConnection,
                'error' => $e->getMessage()
            ]);
        }

        return $health;
    }

    /**
     * Get all connection health status
     */
    public static function getAllConnectionHealth(): array
    {
        $services = ['users', 'products', 'orders', 'catalog', 'integrations', 'analytics'];
        $health = [];

        foreach ($services as $service) {
            $health[$service] = self::checkConnectionHealth($service);
        }

        return $health;
    }

    /**
     * Get connection statistics
     */
    public static function getConnectionStats(): array
    {
        $services = ['users', 'products', 'orders', 'catalog', 'integrations', 'analytics'];
        $stats = [
            'total_services' => count($services),
            'healthy_read_connections' => 0,
            'healthy_write_connections' => 0,
            'average_read_latency' => 0,
            'average_write_latency' => 0,
            'services' => []
        ];

        $totalReadLatency = 0;
        $totalWriteLatency = 0;

        foreach ($services as $service) {
            $health = self::checkConnectionHealth($service);
            
            if ($health['read_healthy']) {
                $stats['healthy_read_connections']++;
                $totalReadLatency += $health['read_latency'];
            }
            
            if ($health['write_healthy']) {
                $stats['healthy_write_connections']++;
                $totalWriteLatency += $health['write_latency'];
            }
            
            $stats['services'][$service] = $health;
        }

        if ($stats['healthy_read_connections'] > 0) {
            $stats['average_read_latency'] = round($totalReadLatency / $stats['healthy_read_connections'], 2);
        }
        
        if ($stats['healthy_write_connections'] > 0) {
            $stats['average_write_latency'] = round($totalWriteLatency / $stats['healthy_write_connections'], 2);
        }

        return $stats;
    }

    /**
     * Execute cross-service transaction
     */
    public static function crossServiceTransaction(array $operations): bool
    {
        $connections = [];
        
        // Collect all unique connections
        foreach ($operations as $operation) {
            $service = $operation['service'];
            $type = $operation['type']; // 'read' or 'write'
            
            $connection = $type === 'read' 
                ? self::getReadConnection($service)
                : self::getWriteConnection($service);
                
            if (!in_array($connection, $connections)) {
                $connections[] = $connection;
            }
        }

        try {
            // Start transactions on all connections
            foreach ($connections as $connection) {
                DB::connection($connection)->beginTransaction();
            }

            // Execute operations
            foreach ($operations as $operation) {
                $service = $operation['service'];
                $type = $operation['type'];
                $callback = $operation['callback'];
                
                $connection = $type === 'read' 
                    ? self::getReadConnection($service)
                    : self::getWriteConnection($service);
                    
                $callback(DB::connection($connection));
            }

            // Commit all transactions
            foreach ($connections as $connection) {
                DB::connection($connection)->commit();
            }

            return true;

        } catch (\Exception $e) {
            // Rollback all transactions
            foreach ($connections as $connection) {
                try {
                    DB::connection($connection)->rollBack();
                } catch (\Exception $rollbackException) {
                    Log::error('Failed to rollback transaction', [
                        'connection' => $connection,
                        'error' => $rollbackException->getMessage()
                    ]);
                }
            }

            Log::error('Cross-service transaction failed', [
                'services' => array_column($operations, 'service'),
                'error' => $e->getMessage()
            ]);

            throw $e;
        }
    }
}
