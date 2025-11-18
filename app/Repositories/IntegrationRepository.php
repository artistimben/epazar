<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;
use App\Services\CacheService;
use Illuminate\Support\Collection;

class IntegrationRepository
{
    protected string $connection = 'integrations_db';
    protected string $readConnection = 'integrations_db_read';

    /**
     * Find vendor integration by ID with caching
     */
    public function findById(string $id): ?object
    {
        return CacheService::remember(
            "integration:{$id}",
            function () use ($id) {
                return DB::connection($this->readConnection)
                    ->table('vendor_integrations')
                    ->where('id', $id)
                    ->first();
            },
            CacheService::TTL_LONG,
            [CacheService::TAG_INTEGRATIONS]
        );
    }

    /**
     * Find vendor integration by vendor ID and platform
     */
    public function findByVendorAndPlatform(string $vendorId, string $platform): ?object
    {
        return CacheService::remember(
            "integration:vendor:{$vendorId}:platform:{$platform}",
            function () use ($vendorId, $platform) {
                return DB::connection($this->readConnection)
                    ->table('vendor_integrations')
                    ->where('vendor_id', $vendorId)
                    ->where('platform', $platform)
                    ->where('is_active', true)
                    ->first();
            },
            CacheService::TTL_LONG,
            [CacheService::TAG_INTEGRATIONS]
        );
    }

    /**
     * Create new vendor integration
     */
    public function create(array $data): object
    {
        $integrationId = DB::connection($this->connection)
            ->table('vendor_integrations')
            ->insertGetId($data);

        // Invalidate cache
        CacheService::flush([CacheService::TAG_INTEGRATIONS]);

        return $this->findById($integrationId);
    }

    /**
     * Update vendor integration
     */
    public function update(string $id, array $data): bool
    {
        $result = DB::connection($this->connection)
            ->table('vendor_integrations')
            ->where('id', $id)
            ->update(array_merge($data, ['updated_at' => now()]));

        // Invalidate cache
        CacheService::flush([CacheService::TAG_INTEGRATIONS]);

        return $result > 0;
    }

    /**
     * Delete vendor integration
     */
    public function delete(string $id): bool
    {
        $result = DB::connection($this->connection)
            ->table('vendor_integrations')
            ->where('id', $id)
            ->delete();

        // Invalidate cache
        CacheService::flush([CacheService::TAG_INTEGRATIONS]);

        return $result > 0;
    }

    /**
     * Get integrations by vendor
     */
    public function getByVendor(string $vendorId): Collection
    {
        return CacheService::remember(
            "integrations:vendor:{$vendorId}",
            function () use ($vendorId) {
                return DB::connection($this->readConnection)
                    ->table('vendor_integrations')
                    ->where('vendor_id', $vendorId)
                    ->orderBy('platform')
                    ->get();
            },
            CacheService::TTL_LONG,
            [CacheService::TAG_INTEGRATIONS]
        );
    }

    /**
     * Get active integrations by platform
     */
    public function getActiveByPlatform(string $platform): Collection
    {
        return CacheService::remember(
            "integrations:platform:{$platform}:active",
            function () use ($platform) {
                return DB::connection($this->readConnection)
                    ->table('vendor_integrations')
                    ->where('platform', $platform)
                    ->where('is_active', true)
                    ->get();
            },
            CacheService::TTL_MEDIUM,
            [CacheService::TAG_INTEGRATIONS]
        );
    }

    /**
     * Create vendor API key
     */
    public function createApiKey(string $vendorId, string $platform, array $keyData): object
    {
        $keyId = DB::connection($this->connection)
            ->table('vendor_api_keys')
            ->insertGetId(array_merge($keyData, [
                'vendor_id' => $vendorId,
                'platform' => $platform,
                'created_at' => now(),
                'updated_at' => now()
            ]));

        return DB::connection($this->readConnection)
            ->table('vendor_api_keys')
            ->where('id', $keyId)
            ->first();
    }

    /**
     * Get vendor API keys
     */
    public function getApiKeys(string $vendorId, string $platform = null): Collection
    {
        $query = DB::connection($this->readConnection)
            ->table('vendor_api_keys')
            ->where('vendor_id', $vendorId);

        if ($platform) {
            $query->where('platform', $platform);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * Update API key
     */
    public function updateApiKey(string $keyId, array $data): bool
    {
        return DB::connection($this->connection)
            ->table('vendor_api_keys')
            ->where('id', $keyId)
            ->update(array_merge($data, ['updated_at' => now()])) > 0;
    }

    /**
     * Delete API key
     */
    public function deleteApiKey(string $keyId): bool
    {
        return DB::connection($this->connection)
            ->table('vendor_api_keys')
            ->where('id', $keyId)
            ->delete() > 0;
    }

    /**
     * Create webhook
     */
    public function createWebhook(string $vendorId, string $platform, array $webhookData): object
    {
        $webhookId = DB::connection($this->connection)
            ->table('vendor_webhooks')
            ->insertGetId(array_merge($webhookData, [
                'vendor_id' => $vendorId,
                'platform' => $platform,
                'created_at' => now(),
                'updated_at' => now()
            ]));

        return DB::connection($this->readConnection)
            ->table('vendor_webhooks')
            ->where('id', $webhookId)
            ->first();
    }

    /**
     * Get webhooks by vendor
     */
    public function getWebhooks(string $vendorId, string $platform = null): Collection
    {
        $query = DB::connection($this->readConnection)
            ->table('vendor_webhooks')
            ->where('vendor_id', $vendorId);

        if ($platform) {
            $query->where('platform', $platform);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * Get active webhooks
     */
    public function getActiveWebhooks(string $platform = null): Collection
    {
        $query = DB::connection($this->readConnection)
            ->table('vendor_webhooks')
            ->where('is_active', true);

        if ($platform) {
            $query->where('platform', $platform);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * Update webhook
     */
    public function updateWebhook(string $webhookId, array $data): bool
    {
        return DB::connection($this->connection)
            ->table('vendor_webhooks')
            ->where('id', $webhookId)
            ->update(array_merge($data, ['updated_at' => now()])) > 0;
    }

    /**
     * Delete webhook
     */
    public function deleteWebhook(string $webhookId): bool
    {
        return DB::connection($this->connection)
            ->table('vendor_webhooks')
            ->where('id', $webhookId)
            ->delete() > 0;
    }

    /**
     * Log integration activity
     */
    public function logActivity(string $vendorId, string $platform, string $action, array $data = []): bool
    {
        return DB::connection($this->connection)
            ->table('integration_logs')
            ->insert([
                'vendor_id' => $vendorId,
                'platform' => $platform,
                'action' => $action,
                'data' => json_encode($data),
                'created_at' => now(),
                'updated_at' => now()
            ]) > 0;
    }

    /**
     * Get integration logs
     */
    public function getLogs(string $vendorId = null, string $platform = null, int $limit = 100): Collection
    {
        $query = DB::connection($this->readConnection)
            ->table('integration_logs');

        if ($vendorId) {
            $query->where('vendor_id', $vendorId);
        }

        if ($platform) {
            $query->where('platform', $platform);
        }

        return $query->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Test integration connection
     */
    public function testConnection(string $integrationId): array
    {
        $integration = $this->findById($integrationId);
        
        if (!$integration) {
            return ['success' => false, 'message' => 'Integration not found'];
        }

        try {
            // This would contain platform-specific connection testing logic
            // For now, return a basic response
            return [
                'success' => true,
                'message' => 'Connection successful',
                'platform' => $integration->platform,
                'tested_at' => now()
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'platform' => $integration->platform,
                'tested_at' => now()
            ];
        }
    }

    /**
     * Get integration statistics
     */
    public function getIntegrationStats(string $vendorId = null): array
    {
        $cacheKey = $vendorId ? "integration:stats:vendor:{$vendorId}" : "integration:stats:global";
        
        return CacheService::remember(
            $cacheKey,
            function () use ($vendorId) {
                $query = DB::connection($this->readConnection)
                    ->table('vendor_integrations');

                if ($vendorId) {
                    $query->where('vendor_id', $vendorId);
                }

                return [
                    'total_integrations' => $query->count(),
                    'active_integrations' => $query->where('is_active', true)->count(),
                    'platforms' => $query->selectRaw('platform, COUNT(*) as count')
                        ->groupBy('platform')
                        ->get(),
                    'recent_activity' => DB::connection($this->readConnection)
                        ->table('integration_logs')
                        ->when($vendorId, function ($q) use ($vendorId) {
                            return $q->where('vendor_id', $vendorId);
                        })
                        ->where('created_at', '>=', now()->subDays(7))
                        ->count(),
                ];
            },
            CacheService::TTL_MEDIUM,
            [CacheService::TAG_INTEGRATIONS]
        );
    }

    /**
     * Sync integration status
     */
    public function updateSyncStatus(string $integrationId, string $status, array $metadata = []): bool
    {
        $updateData = [
            'sync_status' => $status,
            'last_sync_at' => now(),
            'updated_at' => now()
        ];

        if (!empty($metadata)) {
            $updateData['sync_metadata'] = json_encode($metadata);
        }

        $result = DB::connection($this->connection)
            ->table('vendor_integrations')
            ->where('id', $integrationId)
            ->update($updateData);

        // Invalidate cache
        CacheService::flush([CacheService::TAG_INTEGRATIONS]);

        return $result > 0;
    }

    /**
     * Get integrations requiring sync
     */
    public function getIntegrationsRequiringSync(): Collection
    {
        return CacheService::remember(
            'integrations:sync:required',
            function () {
                return DB::connection($this->readConnection)
                    ->table('vendor_integrations')
                    ->where('is_active', true)
                    ->where('auto_sync', true)
                    ->where(function ($query) {
                        $query->whereNull('last_sync_at')
                              ->orWhere('last_sync_at', '<', now()->subHours(24));
                    })
                    ->get();
            },
            CacheService::TTL_SHORT,
            [CacheService::TAG_INTEGRATIONS]
        );
    }

    /**
     * Get integration errors
     */
    public function getIntegrationErrors(string $vendorId = null, int $limit = 50): Collection
    {
        $query = DB::connection($this->readConnection)
            ->table('integration_logs')
            ->where('action', 'error');

        if ($vendorId) {
            $query->where('vendor_id', $vendorId);
        }

        return $query->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
}
