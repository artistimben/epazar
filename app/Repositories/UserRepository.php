<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;
use App\Services\CacheService;
use Illuminate\Support\Collection;

class UserRepository
{
    protected string $connection = 'users_db';
    protected string $readConnection = 'users_db_read';

    /**
     * Find user by ID with caching
     */
    public function findById(string $id): ?object
    {
        return CacheService::remember(
            "user:{$id}",
            function () use ($id) {
                return DB::connection($this->readConnection)
                    ->table('users')
                    ->where('id', $id)
                    ->first();
            },
            CacheService::TTL_LONG,
            [CacheService::TAG_USERS]
        );
    }

    /**
     * Invalidate user cache
     */
    public static function invalidateUserCache(string $userId): void
    {
        CacheService::forget("user:{$userId}", [CacheService::TAG_USERS]);
        CacheService::forget("user:stats:{$userId}", [CacheService::TAG_USERS]);
        CacheService::forget("user:credits:{$userId}", [CacheService::TAG_USERS]);
        CacheService::forget("user:elite:{$userId}", [CacheService::TAG_USERS]);
        CacheService::forget("user:sessions:{$userId}", [CacheService::TAG_USERS]);
    }

    /**
     * Flush all user cache
     */
    public static function flushUsers(): void
    {
        CacheService::flush([CacheService::TAG_USERS]);
    }

    /**
     * Find user by email with caching
     */
    public function findByEmail(string $email): ?object
    {
        return CacheService::remember(
            "user:email:{$email}",
            function () use ($email) {
                return DB::connection($this->readConnection)
                    ->table('users')
                    ->where('email', $email)
                    ->first();
            },
            CacheService::TTL_MEDIUM,
            [CacheService::TAG_USERS]
        );
    }

    /**
     * Create new user
     */
    public function create(array $data): object
    {
        $userId = DB::connection($this->connection)
            ->table('users')
            ->insertGetId($data);

        // Invalidate cache
        CacheService::flushUsers();

        return $this->findById($userId);
    }

    /**
     * Update user
     */
    public function update(string $id, array $data): bool
    {
        $result = DB::connection($this->connection)
            ->table('users')
            ->where('id', $id)
            ->update(array_merge($data, ['updated_at' => now()]));

        // Invalidate user cache
        CacheService::invalidateUserCache($id);

        return $result > 0;
    }

    /**
     * Delete user (soft delete)
     */
    public function delete(string $id): bool
    {
        $result = DB::connection($this->connection)
            ->table('users')
            ->where('id', $id)
            ->update(['deleted_at' => now(), 'updated_at' => now()]);

        // Invalidate user cache
        CacheService::invalidateUserCache($id);

        return $result > 0;
    }

    /**
     * Get users with pagination
     */
    public function paginate(int $page = 1, int $limit = 20, array $filters = []): Collection
    {
        $offset = ($page - 1) * $limit;
        
        $query = DB::connection($this->readConnection)
            ->table('users')
            ->whereNull('deleted_at');

        // Apply filters
        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('email', 'like', '%' . $filters['search'] . '%');
            });
        }

        if (!empty($filters['role'])) {
            $query->where('role', $filters['role']);
        }

        if (!empty($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        return $query->offset($offset)
            ->limit($limit)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get user sessions
     */
    public function getUserSessions(string $userId): Collection
    {
        return CacheService::remember(
            "user:sessions:{$userId}",
            function () use ($userId) {
                return DB::connection($this->readConnection)
                    ->table('customer_sessions')
                    ->where('user_id', $userId)
                    ->where('expires_at', '>', now())
                    ->orderBy('last_activity', 'desc')
                    ->get();
            },
            CacheService::TTL_MEDIUM,
            [CacheService::TAG_USERS]
        );
    }

    /**
     * Get user activity logs
     */
    public function getUserActivityLogs(string $userId, int $limit = 50): Collection
    {
        return CacheService::remember(
            "user:activity:{$userId}:{$limit}",
            function () use ($userId, $limit) {
                return DB::connection($this->readConnection)
                    ->table('account_activity_logs')
                    ->where('user_id', $userId)
                    ->orderBy('created_at', 'desc')
                    ->limit($limit)
                    ->get();
            },
            CacheService::TTL_SHORT,
            [CacheService::TAG_USERS]
        );
    }

    /**
     * Get user credits
     */
    public function getUserCredits(string $userId): ?object
    {
        return CacheService::remember(
            "user:credits:{$userId}",
            function () use ($userId) {
                return DB::connection($this->readConnection)
                    ->table('customer_credits')
                    ->where('user_id', $userId)
                    ->first();
            },
            CacheService::TTL_MEDIUM,
            [CacheService::TAG_USERS]
        );
    }

    /**
     * Update user credits
     */
    public function updateUserCredits(string $userId, float $amount, string $type = 'add'): bool
    {
        $credit = $this->getUserCredits($userId);
        
        if (!$credit) {
            // Create new credit record
            DB::connection($this->connection)
                ->table('customer_credits')
                ->insert([
                    'user_id' => $userId,
                    'balance' => $type === 'add' ? $amount : -$amount,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
        } else {
            // Update existing credit
            $newBalance = $type === 'add' 
                ? $credit->balance + $amount 
                : $credit->balance - $amount;

            DB::connection($this->connection)
                ->table('customer_credits')
                ->where('user_id', $userId)
                ->update([
                    'balance' => $newBalance,
                    'updated_at' => now()
                ]);
        }

        // Invalidate cache
        CacheService::forget("user:credits:{$userId}", [CacheService::TAG_USERS]);

        return true;
    }

    /**
     * Get elite membership info
     */
    public function getEliteMembership(string $userId): ?object
    {
        return CacheService::remember(
            "user:elite:{$userId}",
            function () use ($userId) {
                return DB::connection($this->readConnection)
                    ->table('elite_memberships')
                    ->where('user_id', $userId)
                    ->where('is_active', true)
                    ->first();
            },
            CacheService::TTL_LONG,
            [CacheService::TAG_USERS]
        );
    }

    /**
     * Activate elite membership
     */
    public function activateEliteMembership(string $userId, int $months = 12): bool
    {
        $expiresAt = now()->addMonths($months);
        
        $result = DB::connection($this->connection)
            ->table('elite_memberships')
            ->updateOrInsert(
                ['user_id' => $userId],
                [
                    'is_active' => true,
                    'expires_at' => $expiresAt,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            );

        // Invalidate cache
        CacheService::forget("user:elite:{$userId}", [CacheService::TAG_USERS]);

        return $result;
    }

    /**
     * Get user statistics
     */
    public function getUserStats(string $userId): array
    {
        return CacheService::remember(
            "user:stats:{$userId}",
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
                    'credit_balance' => $this->getUserCredits($userId)?->balance ?? 0,
                    'elite_member' => $this->getEliteMembership($userId) ? true : false,
                    'last_login' => DB::connection($this->readConnection)
                        ->table('customer_sessions')
                        ->where('user_id', $userId)
                        ->max('last_activity'),
                ];
            },
            CacheService::TTL_MEDIUM,
            [CacheService::TAG_USERS]
        );
    }
}
