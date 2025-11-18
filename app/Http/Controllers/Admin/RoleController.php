<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        try {
            // Get role statistics from users
            $stats = [
                'total_admins' => DB::connection('users_db')->table('users')->where('role', 'admin')->count(),
                'total_vendors' => DB::connection('users_db')->table('users')->where('role', 'vendor')->count(),
                'total_customers' => DB::connection('users_db')->table('users')->where('role', 'customer')->count(),
                'total_users' => DB::connection('users_db')->table('users')->count(),
            ];

            // Get users by role
            $query = DB::connection('users_db')->table('users');

            // Filter by role
            if ($request->has('role') && $request->role) {
                $query->where('role', $request->role);
            }

            // Search
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%");
                });
            }

            $users = $query->orderBy('created_at', 'desc')->paginate(20);

            return view('admin.roles.index', compact('stats', 'users'));
        } catch (\Exception $e) {
            \Log::error('Error fetching roles: ' . $e->getMessage());
            $stats = [
                'total_admins' => 0,
                'total_vendors' => 0,
                'total_customers' => 0,
                'total_users' => 0,
            ];
            $users = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 20);
            return view('admin.roles.index', compact('stats', 'users'));
        }
    }

    public function permissions()
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        // Define role permissions
        $rolePermissions = [
            'admin' => [
                'dashboard_access' => true,
                'user_management' => true,
                'vendor_management' => true,
                'product_management' => true,
                'order_management' => true,
                'financial_management' => true,
                'marketing_management' => true,
                'rewards_management' => true,
                'system_management' => true,
                'settings_management' => true,
            ],
            'vendor' => [
                'dashboard_access' => true,
                'user_management' => false,
                'vendor_management' => false,
                'product_management' => true, // Only their own products
                'order_management' => true, // Only their own orders
                'financial_management' => true, // Only their own finances
                'marketing_management' => true, // Only their own promotions
                'rewards_management' => false,
                'system_management' => false,
                'settings_management' => false,
            ],
            'customer' => [
                'dashboard_access' => true,
                'user_management' => false,
                'vendor_management' => false,
                'product_management' => false,
                'order_management' => true, // Only view their own orders
                'financial_management' => false,
                'marketing_management' => false,
                'rewards_management' => false,
                'system_management' => false,
                'settings_management' => false,
            ],
        ];

        return view('admin.roles.permissions', compact('rolePermissions'));
    }

    public function updateRole(Request $request, $userId)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $validated = $request->validate([
                'role' => 'required|in:admin,vendor,customer',
            ]);

            $user = DB::connection('users_db')->table('users')->where('id', $userId)->first();

            if (!$user) {
                return response()->json(['error' => 'Kullanıcı bulunamadı'], 404);
            }

            // Prevent changing own role
            $adminUser = session('admin_user');
            if ($user->id === $adminUser['id']) {
                return response()->json(['error' => 'Kendi rolünüzü değiştiremezsiniz'], 400);
            }

            DB::connection('users_db')->table('users')
                ->where('id', $userId)
                ->update([
                    'role' => $validated['role'],
                    'updated_at' => now(),
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Kullanıcı rolü başarıyla güncellendi',
                'role' => $validated['role']
            ]);
        } catch (\Exception $e) {
            \Log::error('Error updating user role: ' . $e->getMessage());
            return response()->json(['error' => 'Rol güncelleme hatası: ' . $e->getMessage()], 500);
        }
    }

    public function createAdmin(Request $request)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users_db.users,email',
                'password' => 'required|string|min:8',
            ]);

            $validated['password'] = bcrypt($validated['password']);
            $validated['role'] = 'admin';
            $validated['is_active'] = true;
            $validated['email_verified_at'] = now();
            $validated['created_at'] = now();
            $validated['updated_at'] = now();

            DB::connection('users_db')->table('users')->insert($validated);

            return response()->json([
                'success' => true,
                'message' => 'Yeni admin başarıyla oluşturuldu'
            ]);
        } catch (\Exception $e) {
            \Log::error('Error creating admin: ' . $e->getMessage());
            return response()->json(['error' => 'Admin oluşturma hatası: ' . $e->getMessage()], 500);
        }
    }

    public function activityLog(Request $request)
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        try {
            // Get recent role changes (from account_activity_logs if exists)
            $activities = DB::connection('users_db')
                ->table('account_activity_logs')
                ->join('users', 'account_activity_logs.user_id', '=', 'users.id')
                ->select('account_activity_logs.*', 'users.name as user_name', 'users.email as user_email')
                ->where('account_activity_logs.action_type', 'role_change')
                ->orderBy('account_activity_logs.created_at', 'desc')
                ->paginate(50);

            return view('admin.roles.activity', compact('activities'));
        } catch (\Exception $e) {
            \Log::error('Error fetching activity log: ' . $e->getMessage());
            $activities = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 50);
            return view('admin.roles.activity', compact('activities'));
        }
    }
}

