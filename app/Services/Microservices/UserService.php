<?php

namespace App\Services\Microservices;

use App\Repositories\UserRepository;
use App\Services\CacheService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class UserService
{
    protected UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Register a new user
     */
    public function register(array $userData): object
    {
        // Validate required fields
        $this->validateRegistrationData($userData);

        // Hash password
        $userData['password'] = Hash::make($userData['password']);
        
        // Generate slug for username
        if (!isset($userData['slug'])) {
            $userData['slug'] = Str::slug($userData['name']);
        }

        // Set default values
        $userData = array_merge([
            'role' => 'customer',
            'is_active' => true,
            'email_verified_at' => null,
            'created_at' => now(),
            'updated_at' => now()
        ], $userData);

        try {
            $user = $this->userRepository->create($userData);
            
            // Create initial credit record
            $this->userRepository->updateUserCredits($user->id, 0, 'set');
            
            // Log user registration
            Log::info('User registered successfully', [
                'user_id' => $user->id,
                'email' => $user->email,
                'role' => $user->role
            ]);

            return $user;
        } catch (\Exception $e) {
            Log::error('User registration failed', [
                'email' => $userData['email'],
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Authenticate user
     */
    public function authenticate(string $email, string $password): ?object
    {
        $user = $this->userRepository->findByEmail($email);
        
        if (!$user || !Hash::check($password, $user->password)) {
            return null;
        }

        if (!$user->is_active) {
            throw new \Exception('Account is deactivated');
        }

        // Update last login
        $this->userRepository->update($user->id, [
            'last_login_at' => now()
        ]);

        return $user;
    }

    /**
     * Update user profile
     */
    public function updateProfile(string $userId, array $profileData): object
    {
        // Remove sensitive fields that shouldn't be updated directly
        unset($profileData['password'], $profileData['email'], $profileData['role']);

        $updated = $this->userRepository->update($userId, $profileData);
        
        if (!$updated) {
            throw new \Exception('Failed to update profile');
        }

        return $this->userRepository->findById($userId);
    }

    /**
     * Change user password
     */
    public function changePassword(string $userId, string $currentPassword, string $newPassword): bool
    {
        $user = $this->userRepository->findById($userId);
        
        if (!Hash::check($currentPassword, $user->password)) {
            throw new \Exception('Current password is incorrect');
        }

        return $this->userRepository->update($userId, [
            'password' => Hash::make($newPassword)
        ]);
    }

    /**
     * Get user dashboard data
     */
    public function getDashboardData(string $userId): array
    {
        return [
            'user' => $this->userRepository->findById($userId),
            'stats' => $this->userRepository->getUserStats($userId),
            'recent_activity' => $this->userRepository->getUserActivityLogs($userId, 10),
            'credits' => $this->userRepository->getUserCredits($userId),
            'elite_membership' => $this->userRepository->getEliteMembership($userId)
        ];
    }

    /**
     * Add credits to user account
     */
    public function addCredits(string $userId, float $amount, string $reason = null): bool
    {
        $result = $this->userRepository->updateUserCredits($userId, $amount, 'add');
        
        if ($result) {
            // Log the credit transaction
            Log::info('Credits added to user account', [
                'user_id' => $userId,
                'amount' => $amount,
                'reason' => $reason
            ]);
        }

        return $result;
    }

    /**
     * Deduct credits from user account
     */
    public function deductCredits(string $userId, float $amount, string $reason = null): bool
    {
        $credits = $this->userRepository->getUserCredits($userId);
        
        if (!$credits || $credits->balance < $amount) {
            throw new \Exception('Insufficient credits');
        }

        $result = $this->userRepository->updateUserCredits($userId, $amount, 'subtract');
        
        if ($result) {
            // Log the credit transaction
            Log::info('Credits deducted from user account', [
                'user_id' => $userId,
                'amount' => $amount,
                'reason' => $reason
            ]);
        }

        return $result;
    }

    /**
     * Activate elite membership
     */
    public function activateEliteMembership(string $userId, int $months = 12): bool
    {
        $result = $this->userRepository->activateEliteMembership($userId, $months);
        
        if ($result) {
            Log::info('Elite membership activated', [
                'user_id' => $userId,
                'months' => $months
            ]);
        }

        return $result;
    }

    /**
     * Deactivate user account
     */
    public function deactivateAccount(string $userId): bool
    {
        $result = $this->userRepository->update($userId, [
            'is_active' => false,
            'deactivated_at' => now()
        ]);

        if ($result) {
            // Invalidate all user sessions
            CacheService::invalidateUserCache($userId);
            
            Log::info('User account deactivated', [
                'user_id' => $userId
            ]);
        }

        return $result;
    }

    /**
     * Reactivate user account
     */
    public function reactivateAccount(string $userId): bool
    {
        $result = $this->userRepository->update($userId, [
            'is_active' => true,
            'deactivated_at' => null
        ]);

        if ($result) {
            Log::info('User account reactivated', [
                'user_id' => $userId
            ]);
        }

        return $result;
    }

    /**
     * Get user search results
     */
    public function searchUsers(array $filters = [], int $page = 1, int $limit = 20): array
    {
        $users = $this->userRepository->paginate($page, $limit, $filters);
        
        return [
            'users' => $users,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $limit,
                'total' => $users->count(),
                'has_more' => $users->count() === $limit
            ]
        ];
    }

    /**
     * Validate registration data
     */
    private function validateRegistrationData(array $data): void
    {
        $required = ['name', 'email', 'password'];
        
        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new \Exception("Field {$field} is required");
            }
        }

        // Check if email already exists
        if ($this->userRepository->findByEmail($data['email'])) {
            throw new \Exception('Email already exists');
        }

        // Validate email format
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new \Exception('Invalid email format');
        }

        // Validate password strength
        if (strlen($data['password']) < 8) {
            throw new \Exception('Password must be at least 8 characters long');
        }
    }

    /**
     * Get user permissions
     */
    public function getUserPermissions(string $userId): array
    {
        $user = $this->userRepository->findById($userId);
        
        $permissions = [];
        
        switch ($user->role) {
            case 'admin':
                $permissions = ['*']; // All permissions
                break;
            case 'vendor':
                $permissions = [
                    'products.create',
                    'products.update',
                    'products.delete',
                    'orders.view',
                    'orders.update',
                    'analytics.view'
                ];
                break;
            case 'customer':
                $permissions = [
                    'profile.view',
                    'profile.update',
                    'orders.view',
                    'orders.create'
                ];
                break;
        }

        return $permissions;
    }

    /**
     * Check if user has permission
     */
    public function hasPermission(string $userId, string $permission): bool
    {
        $permissions = $this->getUserPermissions($userId);
        
        return in_array('*', $permissions) || in_array($permission, $permissions);
    }

    /**
     * Create user session
     */
    public function createSession(string $userId, array $sessionData = []): object
    {
        $sessionId = Str::random(40);
        $expiresAt = now()->addHours(24);

        $sessionData = array_merge($sessionData, [
            'id' => $sessionId,
            'user_id' => $userId,
            'expires_at' => $expiresAt,
            'last_activity' => now(),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // Store session in database
        DB::connection('users_db')->table('customer_sessions')->insert($sessionData);

        // Invalidate user sessions cache
        CacheService::forget("user:sessions:{$userId}", [CacheService::TAG_USERS]);

        return (object) $sessionData;
    }

    /**
     * Validate session
     */
    public function validateSession(string $sessionId): ?object
    {
        $sessions = $this->userRepository->getUserSessions(''); // Get all sessions
        $session = $sessions->where('id', $sessionId)->first();

        if (!$session || $session->expires_at < now()) {
            return null;
        }

        // Update last activity
        DB::connection('users_db')
            ->table('customer_sessions')
            ->where('id', $sessionId)
            ->update(['last_activity' => now()]);

        return $this->userRepository->findById($session->user_id);
    }

    /**
     * Destroy user session
     */
    public function destroySession(string $sessionId): bool
    {
        $result = DB::connection('users_db')
            ->table('customer_sessions')
            ->where('id', $sessionId)
            ->delete();

        // Clear cache
        CacheService::flush([CacheService::TAG_USERS]);

        return $result > 0;
    }

    /**
     * Destroy all user sessions
     */
    public function destroyAllSessions(string $userId): bool
    {
        $result = DB::connection('users_db')
            ->table('customer_sessions')
            ->where('user_id', $userId)
            ->delete();

        // Clear cache
        CacheService::invalidateUserCache($userId);

        return $result > 0;
    }
}
