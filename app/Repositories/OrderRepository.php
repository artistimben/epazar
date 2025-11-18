<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;
use App\Services\CacheService;
use Illuminate\Support\Collection;

class OrderRepository
{
    protected string $connection = 'orders_db';
    protected string $readConnection = 'orders_db_read';

    /**
     * Find order by ID with caching
     */
    public function findById(string $id): ?object
    {
        return CacheService::remember(
            "order:{$id}",
            function () use ($id) {
                return DB::connection($this->readConnection)
                    ->table('orders')
                    ->where('id', $id)
                    ->first();
            },
            CacheService::TTL_LONG,
            [CacheService::TAG_ORDERS]
        );
    }

    /**
     * Find order by order number with caching
     */
    public function findByOrderNumber(string $orderNumber): ?object
    {
        return CacheService::remember(
            "order:number:{$orderNumber}",
            function () use ($orderNumber) {
                return DB::connection($this->readConnection)
                    ->table('orders')
                    ->where('order_number', $orderNumber)
                    ->first();
            },
            CacheService::TTL_LONG,
            [CacheService::TAG_ORDERS]
        );
    }

    /**
     * Create new order
     */
    public function create(array $data): object
    {
        $orderId = DB::connection($this->connection)
            ->table('orders')
            ->insertGetId($data);

        // Invalidate user orders cache
        if (!empty($data['user_id'])) {
            CacheService::forget("orders:user:{$data['user_id']}", [CacheService::TAG_ORDERS]);
        }

        return $this->findById($orderId);
    }

    /**
     * Update order
     */
    public function update(string $id, array $data): bool
    {
        $order = $this->findById($id);
        
        $result = DB::connection($this->connection)
            ->table('orders')
            ->where('id', $id)
            ->update(array_merge($data, ['updated_at' => now()]));

        // Invalidate cache
        CacheService::invalidateOrderCache($id, $order?->user_id);

        return $result > 0;
    }

    /**
     * Cancel order
     */
    public function cancel(string $id, string $reason = null): bool
    {
        $order = $this->findById($id);
        
        $result = DB::connection($this->connection)
            ->table('orders')
            ->where('id', $id)
            ->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancel_reason' => $reason,
                'updated_at' => now()
            ]);

        // Invalidate cache
        CacheService::invalidateOrderCache($id, $order?->user_id);

        return $result > 0;
    }

    /**
     * Get orders by user with caching
     */
    public function getByUser(string $userId, int $page = 1, int $limit = 20): Collection
    {
        $offset = ($page - 1) * $limit;
        
        return CacheService::remember(
            "orders:user:{$userId}:{$page}:{$limit}",
            function () use ($userId, $offset, $limit) {
                return DB::connection($this->readConnection)
                    ->table('orders')
                    ->where('user_id', $userId)
                    ->offset($offset)
                    ->limit($limit)
                    ->orderBy('created_at', 'desc')
                    ->get();
            },
            CacheService::TTL_MEDIUM,
            [CacheService::TAG_ORDERS]
        );
    }

    /**
     * Get orders by vendor with caching
     */
    public function getByVendor(string $vendorId, int $page = 1, int $limit = 20): Collection
    {
        $offset = ($page - 1) * $limit;
        
        return CacheService::remember(
            "orders:vendor:{$vendorId}:{$page}:{$limit}",
            function () use ($vendorId, $offset, $limit) {
                return DB::connection($this->readConnection)
                    ->table('orders')
                    ->where('vendor_id', $vendorId)
                    ->offset($offset)
                    ->limit($limit)
                    ->orderBy('created_at', 'desc')
                    ->get();
            },
            CacheService::TTL_MEDIUM,
            [CacheService::TAG_ORDERS]
        );
    }

    /**
     * Get order items
     */
    public function getOrderItems(string $orderId): Collection
    {
        return CacheService::remember(
            "order:items:{$orderId}",
            function () use ($orderId) {
                return DB::connection($this->readConnection)
                    ->table('order_items')
                    ->where('order_id', $orderId)
                    ->get();
            },
            CacheService::TTL_MEDIUM,
            [CacheService::TAG_ORDERS]
        );
    }

    /**
     * Create order items
     */
    public function createOrderItems(string $orderId, array $items): bool
    {
        $itemsData = array_map(function ($item) use ($orderId) {
            return array_merge($item, [
                'order_id' => $orderId,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }, $items);

        $result = DB::connection($this->connection)
            ->table('order_items')
            ->insert($itemsData);

        // Invalidate cache
        CacheService::forget("order:items:{$orderId}", [CacheService::TAG_ORDERS]);

        return $result;
    }

    /**
     * Update order status
     */
    public function updateStatus(string $id, string $status, array $metadata = []): bool
    {
        $order = $this->findById($id);
        
        $updateData = [
            'status' => $status,
            'updated_at' => now()
        ];

        // Add status-specific timestamps
        switch ($status) {
            case 'confirmed':
                $updateData['confirmed_at'] = now();
                break;
            case 'processing':
                $updateData['processing_at'] = now();
                break;
            case 'shipped':
                $updateData['shipped_at'] = now();
                break;
            case 'delivered':
                $updateData['delivered_at'] = now();
                break;
            case 'cancelled':
                $updateData['cancelled_at'] = now();
                break;
        }

        $updateData = array_merge($updateData, $metadata);

        $result = DB::connection($this->connection)
            ->table('orders')
            ->where('id', $id)
            ->update($updateData);

        // Invalidate cache
        CacheService::invalidateOrderCache($id, $order?->user_id);

        return $result > 0;
    }

    /**
     * Get order shipments
     */
    public function getShipments(string $orderId): Collection
    {
        return CacheService::remember(
            "order:shipments:{$orderId}",
            function () use ($orderId) {
                return DB::connection($this->readConnection)
                    ->table('shipments')
                    ->where('order_id', $orderId)
                    ->orderBy('created_at', 'desc')
                    ->get();
            },
            CacheService::TTL_MEDIUM,
            [CacheService::TAG_ORDERS]
        );
    }

    /**
     * Create shipment
     */
    public function createShipment(string $orderId, array $data): object
    {
        $shipmentId = DB::connection($this->connection)
            ->table('shipments')
            ->insertGetId(array_merge($data, [
                'order_id' => $orderId,
                'created_at' => now(),
                'updated_at' => now()
            ]));

        // Invalidate cache
        CacheService::forget("order:shipments:{$orderId}", [CacheService::TAG_ORDERS]);

        return DB::connection($this->readConnection)
            ->table('shipments')
            ->where('id', $shipmentId)
            ->first();
    }

    /**
     * Get order returns
     */
    public function getReturns(string $orderId): Collection
    {
        return CacheService::remember(
            "order:returns:{$orderId}",
            function () use ($orderId) {
                return DB::connection($this->readConnection)
                    ->table('order_returns')
                    ->where('order_id', $orderId)
                    ->orderBy('created_at', 'desc')
                    ->get();
            },
            CacheService::TTL_MEDIUM,
            [CacheService::TAG_ORDERS]
        );
    }

    /**
     * Create return request
     */
    public function createReturn(string $orderId, array $data): object
    {
        $returnId = DB::connection($this->connection)
            ->table('order_returns')
            ->insertGetId(array_merge($data, [
                'order_id' => $orderId,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now()
            ]));

        // Invalidate cache
        CacheService::forget("order:returns:{$orderId}", [CacheService::TAG_ORDERS]);

        return DB::connection($this->readConnection)
            ->table('order_returns')
            ->where('id', $returnId)
            ->first();
    }

    /**
     * Get order payment history
     */
    public function getPaymentHistory(string $orderId): Collection
    {
        return CacheService::remember(
            "order:payments:{$orderId}",
            function () use ($orderId) {
                return DB::connection($this->readConnection)
                    ->table('payment_history')
                    ->where('order_id', $orderId)
                    ->orderBy('created_at', 'desc')
                    ->get();
            },
            CacheService::TTL_MEDIUM,
            [CacheService::TAG_ORDERS]
        );
    }

    /**
     * Create payment record
     */
    public function createPaymentRecord(string $orderId, array $data): object
    {
        $paymentId = DB::connection($this->connection)
            ->table('payment_history')
            ->insertGetId(array_merge($data, [
                'order_id' => $orderId,
                'created_at' => now(),
                'updated_at' => now()
            ]));

        // Invalidate cache
        CacheService::forget("order:payments:{$orderId}", [CacheService::TAG_ORDERS]);

        return DB::connection($this->readConnection)
            ->table('payment_history')
            ->where('id', $paymentId)
            ->first();
    }

    /**
     * Get order analytics
     */
    public function getOrderAnalytics(array $filters = []): array
    {
        $cacheKey = 'order:analytics:' . md5(serialize($filters));
        
        return CacheService::remember(
            $cacheKey,
            function () use ($filters) {
                $query = DB::connection($this->readConnection)
                    ->table('orders');

                // Apply date filters
                if (!empty($filters['start_date'])) {
                    $query->where('created_at', '>=', $filters['start_date']);
                }
                if (!empty($filters['end_date'])) {
                    $query->where('created_at', '<=', $filters['end_date']);
                }

                // Apply status filter
                if (!empty($filters['status'])) {
                    $query->where('status', $filters['status']);
                }

                return [
                    'total_orders' => $query->count(),
                    'total_amount' => $query->sum('total_amount'),
                    'average_order_value' => $query->avg('total_amount'),
                    'orders_by_status' => $query->selectRaw('status, COUNT(*) as count')
                        ->groupBy('status')
                        ->get(),
                    'orders_by_day' => $query->selectRaw('DATE(created_at) as date, COUNT(*) as count, SUM(total_amount) as total')
                        ->groupBy('date')
                        ->orderBy('date', 'desc')
                        ->limit(30)
                        ->get(),
                ];
            },
            CacheService::TTL_SHORT,
            [CacheService::TAG_ORDERS]
        );
    }

    /**
     * Get order statistics for user
     */
    public function getUserOrderStats(string $userId): array
    {
        return CacheService::remember(
            "order:stats:user:{$userId}",
            function () use ($userId) {
                return [
                    'total_orders' => DB::connection($this->readConnection)
                        ->table('orders')
                        ->where('user_id', $userId)
                        ->count(),
                    'total_spent' => DB::connection($this->readConnection)
                        ->table('orders')
                        ->where('user_id', $userId)
                        ->where('status', 'completed')
                        ->sum('total_amount'),
                    'pending_orders' => DB::connection($this->readConnection)
                        ->table('orders')
                        ->where('user_id', $userId)
                        ->whereIn('status', ['pending', 'confirmed', 'processing'])
                        ->count(),
                    'last_order' => DB::connection($this->readConnection)
                        ->table('orders')
                        ->where('user_id', $userId)
                        ->orderBy('created_at', 'desc')
                        ->first(),
                ];
            },
            CacheService::TTL_MEDIUM,
            [CacheService::TAG_ORDERS]
        );
    }

    /**
     * Get order statistics for vendor
     */
    public function getVendorOrderStats(string $vendorId): array
    {
        return CacheService::remember(
            "order:stats:vendor:{$vendorId}",
            function () use ($vendorId) {
                return [
                    'total_orders' => DB::connection($this->readConnection)
                        ->table('orders')
                        ->where('vendor_id', $vendorId)
                        ->count(),
                    'total_revenue' => DB::connection($this->readConnection)
                        ->table('orders')
                        ->where('vendor_id', $vendorId)
                        ->where('status', 'completed')
                        ->sum('total_amount'),
                    'pending_orders' => DB::connection($this->readConnection)
                        ->table('orders')
                        ->where('vendor_id', $vendorId)
                        ->whereIn('status', ['pending', 'confirmed', 'processing'])
                        ->count(),
                    'orders_by_status' => DB::connection($this->readConnection)
                        ->table('orders')
                        ->where('vendor_id', $vendorId)
                        ->selectRaw('status, COUNT(*) as count')
                        ->groupBy('status')
                        ->get(),
                ];
            },
            CacheService::TTL_MEDIUM,
            [CacheService::TAG_ORDERS]
        );
    }
}
