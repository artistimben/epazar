<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;
use App\Services\CacheService;
use Illuminate\Support\Collection;

class AnalyticsRepository
{
    protected string $connection = 'analytics_db';
    protected string $readConnection = 'analytics_db_read';

    /**
     * Get sales analytics
     */
    public function getSalesAnalytics(array $filters = []): array
    {
        $cacheKey = 'analytics:sales:' . md5(serialize($filters));
        
        return CacheService::remember(
            $cacheKey,
            function () use ($filters) {
                $query = DB::connection($this->readConnection)
                    ->table('vendor_transactions');

                // Apply date filters
                if (!empty($filters['start_date'])) {
                    $query->where('created_at', '>=', $filters['start_date']);
                }
                if (!empty($filters['end_date'])) {
                    $query->where('created_at', '<=', $filters['end_date']);
                }

                // Apply vendor filter
                if (!empty($filters['vendor_id'])) {
                    $query->where('vendor_id', $filters['vendor_id']);
                }

                return [
                    'total_sales' => $query->sum('amount'),
                    'total_transactions' => $query->count(),
                    'average_transaction' => $query->avg('amount'),
                    'sales_by_day' => $query->selectRaw('DATE(created_at) as date, SUM(amount) as total, COUNT(*) as count')
                        ->groupBy('date')
                        ->orderBy('date', 'desc')
                        ->limit(30)
                        ->get(),
                    'sales_by_vendor' => $query->selectRaw('vendor_id, SUM(amount) as total, COUNT(*) as count')
                        ->groupBy('vendor_id')
                        ->orderBy('total', 'desc')
                        ->limit(20)
                        ->get(),
                ];
            },
            CacheService::TTL_SHORT,
            [CacheService::TAG_ANALYTICS]
        );
    }

    /**
     * Get revenue analytics
     */
    public function getRevenueAnalytics(array $filters = []): array
    {
        $cacheKey = 'analytics:revenue:' . md5(serialize($filters));
        
        return CacheService::remember(
            $cacheKey,
            function () use ($filters) {
                $query = DB::connection($this->readConnection)
                    ->table('vendor_payouts');

                // Apply date filters
                if (!empty($filters['start_date'])) {
                    $query->where('created_at', '>=', $filters['start_date']);
                }
                if (!empty($filters['end_date'])) {
                    $query->where('created_at', '<=', $filters['end_date']);
                }

                return [
                    'total_revenue' => $query->sum('amount'),
                    'total_payouts' => $query->count(),
                    'average_payout' => $query->avg('amount'),
                    'revenue_by_month' => $query->selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, SUM(amount) as total')
                        ->groupBy('year', 'month')
                        ->orderBy('year', 'desc')
                        ->orderBy('month', 'desc')
                        ->limit(12)
                        ->get(),
                    'pending_payouts' => DB::connection($this->readConnection)
                        ->table('vendor_payouts')
                        ->where('status', 'pending')
                        ->sum('amount'),
                ];
            },
            CacheService::TTL_SHORT,
            [CacheService::TAG_ANALYTICS]
        );
    }

    /**
     * Get credit transaction analytics
     */
    public function getCreditAnalytics(array $filters = []): array
    {
        $cacheKey = 'analytics:credit:' . md5(serialize($filters));
        
        return CacheService::remember(
            $cacheKey,
            function () use ($filters) {
                $query = DB::connection($this->readConnection)
                    ->table('credit_transactions');

                // Apply date filters
                if (!empty($filters['start_date'])) {
                    $query->where('created_at', '>=', $filters['start_date']);
                }
                if (!empty($filters['end_date'])) {
                    $query->where('created_at', '<=', $filters['end_date']);
                }

                return [
                    'total_credits_issued' => $query->where('type', 'credit')->sum('amount'),
                    'total_credits_redeemed' => $query->where('type', 'debit')->sum('amount'),
                    'total_transactions' => $query->count(),
                    'credits_by_type' => $query->selectRaw('type, SUM(amount) as total, COUNT(*) as count')
                        ->groupBy('type')
                        ->get(),
                    'top_users' => $query->selectRaw('user_id, SUM(CASE WHEN type = "credit" THEN amount ELSE 0 END) as earned, SUM(CASE WHEN type = "debit" THEN amount ELSE 0 END) as spent')
                        ->groupBy('user_id')
                        ->orderBy('earned', 'desc')
                        ->limit(20)
                        ->get(),
                ];
            },
            CacheService::TTL_SHORT,
            [CacheService::TAG_ANALYTICS]
        );
    }

    /**
     * Get vendor performance analytics
     */
    public function getVendorPerformance(string $vendorId, array $filters = []): array
    {
        $cacheKey = "analytics:vendor:{$vendorId}:" . md5(serialize($filters));
        
        return CacheService::remember(
            $cacheKey,
            function () use ($vendorId, $filters) {
                $transactionQuery = DB::connection($this->readConnection)
                    ->table('vendor_transactions')
                    ->where('vendor_id', $vendorId);

                $payoutQuery = DB::connection($this->readConnection)
                    ->table('vendor_payouts')
                    ->where('vendor_id', $vendorId);

                // Apply date filters
                if (!empty($filters['start_date'])) {
                    $transactionQuery->where('created_at', '>=', $filters['start_date']);
                    $payoutQuery->where('created_at', '>=', $filters['start_date']);
                }
                if (!empty($filters['end_date'])) {
                    $transactionQuery->where('created_at', '<=', $filters['end_date']);
                    $payoutQuery->where('created_at', '<=', $filters['end_date']);
                }

                return [
                    'total_sales' => $transactionQuery->sum('amount'),
                    'total_transactions' => $transactionQuery->count(),
                    'total_payouts' => $payoutQuery->sum('amount'),
                    'average_transaction' => $transactionQuery->avg('amount'),
                    'sales_by_month' => $transactionQuery->selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, SUM(amount) as total')
                        ->groupBy('year', 'month')
                        ->orderBy('year', 'desc')
                        ->orderBy('month', 'desc')
                        ->limit(12)
                        ->get(),
                    'pending_payout' => DB::connection($this->readConnection)
                        ->table('vendor_payouts')
                        ->where('vendor_id', $vendorId)
                        ->where('status', 'pending')
                        ->sum('amount'),
                ];
            },
            CacheService::TTL_SHORT,
            [CacheService::TAG_ANALYTICS]
        );
    }

    /**
     * Get dashboard statistics
     */
    public function getDashboardStats(): array
    {
        return CacheService::remember(
            'analytics:dashboard:stats',
            function () {
                return [
                    'total_users' => DB::connection('users_db_read')->table('users')->whereNull('deleted_at')->count(),
                    'total_products' => DB::connection('products_db_read')->table('products')->where('is_active', true)->whereNull('deleted_at')->count(),
                    'total_orders' => DB::connection('orders_db_read')->table('orders')->count(),
                    'total_vendors' => DB::connection('users_db_read')->table('users')->where('role', 'vendor')->whereNull('deleted_at')->count(),
                    'revenue_today' => DB::connection($this->readConnection)
                        ->table('vendor_transactions')
                        ->whereDate('created_at', today())
                        ->sum('amount'),
                    'orders_today' => DB::connection('orders_db_read')
                        ->table('orders')
                        ->whereDate('created_at', today())
                        ->count(),
                    'pending_orders' => DB::connection('orders_db_read')
                        ->table('orders')
                        ->whereIn('status', ['pending', 'confirmed'])
                        ->count(),
                    'low_stock_products' => DB::connection('products_db_read')
                        ->table('products')
                        ->where('stock_quantity', '<', 10)
                        ->where('is_active', true)
                        ->count(),
                ];
            },
            CacheService::TTL_SHORT,
            [CacheService::TAG_ANALYTICS]
        );
    }

    /**
     * Get top performing vendors
     */
    public function getTopVendors(int $limit = 10, array $filters = []): Collection
    {
        $cacheKey = "analytics:top:vendors:{$limit}:" . md5(serialize($filters));
        
        return CacheService::remember(
            $cacheKey,
            function () use ($limit, $filters) {
                $query = DB::connection($this->readConnection)
                    ->table('vendor_transactions')
                    ->selectRaw('vendor_id, SUM(amount) as total_sales, COUNT(*) as total_orders, AVG(amount) as avg_order_value')
                    ->groupBy('vendor_id');

                // Apply date filters
                if (!empty($filters['start_date'])) {
                    $query->where('created_at', '>=', $filters['start_date']);
                }
                if (!empty($filters['end_date'])) {
                    $query->where('created_at', '<=', $filters['end_date']);
                }

                return $query->orderBy('total_sales', 'desc')
                    ->limit($limit)
                    ->get();
            },
            CacheService::TTL_SHORT,
            [CacheService::TAG_ANALYTICS]
        );
    }

    /**
     * Get top selling products
     */
    public function getTopProducts(int $limit = 10, array $filters = []): Collection
    {
        $cacheKey = "analytics:top:products:{$limit}:" . md5(serialize($filters));
        
        return CacheService::remember(
            $cacheKey,
            function () use ($limit, $filters) {
                $query = DB::connection('orders_db_read')
                    ->table('order_items')
                    ->join('orders', 'order_items.order_id', '=', 'orders.id')
                    ->selectRaw('order_items.product_id, SUM(order_items.quantity) as total_sold, SUM(order_items.total_price) as total_revenue')
                    ->where('orders.status', 'completed')
                    ->groupBy('order_items.product_id');

                // Apply date filters
                if (!empty($filters['start_date'])) {
                    $query->where('orders.created_at', '>=', $filters['start_date']);
                }
                if (!empty($filters['end_date'])) {
                    $query->where('orders.created_at', '<=', $filters['end_date']);
                }

                return $query->orderBy('total_sold', 'desc')
                    ->limit($limit)
                    ->get();
            },
            CacheService::TTL_SHORT,
            [CacheService::TAG_ANALYTICS]
        );
    }

    /**
     * Get user activity analytics
     */
    public function getUserActivityAnalytics(array $filters = []): array
    {
        $cacheKey = 'analytics:user:activity:' . md5(serialize($filters));
        
        return CacheService::remember(
            $cacheKey,
            function () use ($filters) {
                $query = DB::connection('users_db_read')
                    ->table('account_activity_logs');

                // Apply date filters
                if (!empty($filters['start_date'])) {
                    $query->where('created_at', '>=', $filters['start_date']);
                }
                if (!empty($filters['end_date'])) {
                    $query->where('created_at', '<=', $filters['end_date']);
                }

                return [
                    'total_activities' => $query->count(),
                    'unique_users' => $query->distinct('user_id')->count('user_id'),
                    'activities_by_type' => $query->selectRaw('action, COUNT(*) as count')
                        ->groupBy('action')
                        ->orderBy('count', 'desc')
                        ->get(),
                    'activities_by_day' => $query->selectRaw('DATE(created_at) as date, COUNT(*) as count')
                        ->groupBy('date')
                        ->orderBy('date', 'desc')
                        ->limit(30)
                        ->get(),
                ];
            },
            CacheService::TTL_SHORT,
            [CacheService::TAG_ANALYTICS]
        );
    }

    /**
     * Create credit transaction
     */
    public function createCreditTransaction(array $data): object
    {
        $transactionId = DB::connection($this->connection)
            ->table('credit_transactions')
            ->insertGetId($data);

        return DB::connection($this->readConnection)
            ->table('credit_transactions')
            ->where('id', $transactionId)
            ->first();
    }

    /**
     * Create vendor transaction
     */
    public function createVendorTransaction(array $data): object
    {
        $transactionId = DB::connection($this->connection)
            ->table('vendor_transactions')
            ->insertGetId($data);

        return DB::connection($this->readConnection)
            ->table('vendor_transactions')
            ->where('id', $transactionId)
            ->first();
    }

    /**
     * Create vendor payout
     */
    public function createVendorPayout(array $data): object
    {
        $payoutId = DB::connection($this->connection)
            ->table('vendor_payouts')
            ->insertGetId($data);

        return DB::connection($this->readConnection)
            ->table('vendor_payouts')
            ->where('id', $payoutId)
            ->first();
    }

    /**
     * Update vendor payout status
     */
    public function updatePayoutStatus(string $payoutId, string $status): bool
    {
        return DB::connection($this->connection)
            ->table('vendor_payouts')
            ->where('id', $payoutId)
            ->update([
                'status' => $status,
                'updated_at' => now()
            ]) > 0;
    }

    /**
     * Get financial summary
     */
    public function getFinancialSummary(array $filters = []): array
    {
        $cacheKey = 'analytics:financial:summary:' . md5(serialize($filters));
        
        return CacheService::remember(
            $cacheKey,
            function () use ($filters) {
                $transactionQuery = DB::connection($this->readConnection)
                    ->table('vendor_transactions');
                $payoutQuery = DB::connection($this->readConnection)
                    ->table('vendor_payouts');
                $creditQuery = DB::connection($this->readConnection)
                    ->table('credit_transactions');

                // Apply date filters
                if (!empty($filters['start_date'])) {
                    $transactionQuery->where('created_at', '>=', $filters['start_date']);
                    $payoutQuery->where('created_at', '>=', $filters['start_date']);
                    $creditQuery->where('created_at', '>=', $filters['start_date']);
                }
                if (!empty($filters['end_date'])) {
                    $transactionQuery->where('created_at', '<=', $filters['end_date']);
                    $payoutQuery->where('created_at', '<=', $filters['end_date']);
                    $creditQuery->where('created_at', '<=', $filters['end_date']);
                }

                return [
                    'total_revenue' => $transactionQuery->sum('amount'),
                    'total_payouts' => $payoutQuery->sum('amount'),
                    'total_credits_issued' => $creditQuery->where('type', 'credit')->sum('amount'),
                    'total_credits_redeemed' => $creditQuery->where('type', 'debit')->sum('amount'),
                    'net_profit' => $transactionQuery->sum('amount') - $payoutQuery->sum('amount'),
                    'pending_payouts' => DB::connection($this->readConnection)
                        ->table('vendor_payouts')
                        ->where('status', 'pending')
                        ->sum('amount'),
                ];
            },
            CacheService::TTL_SHORT,
            [CacheService::TAG_ANALYTICS]
        );
    }
}
