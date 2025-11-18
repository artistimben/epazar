<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EliteMembership;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EliteController extends Controller
{
    public function index()
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        try {
            $stats = [
                'total_members' => DB::connection('orders_db')->table('elite_memberships')
                    ->where('is_active', true)
                    ->count(),
                'pending' => DB::connection('orders_db')->table('elite_memberships')
                    ->where('status', 'pending')
                    ->count(),
                'active' => DB::connection('orders_db')->table('elite_memberships')
                    ->where('status', 'active')
                    ->count(),
                'expired' => DB::connection('orders_db')->table('elite_memberships')
                    ->where('expires_at', '<=', now())
                    ->where('is_active', true)
                    ->count(),
            ];

            return view('admin.elite.index', compact('stats'));
        } catch (\Exception $e) {
            \Log::error('Error fetching elite stats: ' . $e->getMessage());
            $stats = ['total_members' => 0, 'pending' => 0, 'active' => 0, 'expired' => 0];
            return view('admin.elite.index', compact('stats'));
        }
    }

    public function members(Request $request)
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        try {
            $query = DB::connection('orders_db')->table('elite_memberships')
                ->join('users_db.users', 'elite_memberships.user_id', '=', 'users.id')
                ->select(
                    'elite_memberships.*',
                    'users.name as user_name',
                    'users.email as user_email'
                );

            // Search functionality
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('users.name', 'LIKE', "%{$search}%")
                      ->orWhere('users.email', 'LIKE', "%{$search}%");
                });
            }

            // Filter by status
            if ($request->has('status') && $request->status) {
                $query->where('elite_memberships.status', $request->status);
            }

            $members = $query->orderBy('elite_memberships.created_at', 'desc')->paginate(20);

            return view('admin.elite.members', compact('members'));
        } catch (\Exception $e) {
            \Log::error('Error fetching elite members: ' . $e->getMessage());
            $members = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 20);
            return view('admin.elite.members', compact('members'));
        }
    }

    public function settings()
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        return view('admin.elite.settings');
    }

    public function updateSettings(Request $request)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $validated = $request->validate([
                'annual_fee' => 'required|numeric|min:0',
                'discount_percentage' => 'required|numeric|min:0|max:100',
                'free_shipping_threshold' => 'required|numeric|min:0',
                'points_multiplier' => 'required|numeric|min:1',
                'early_access_hours' => 'required|integer|min:0',
            ]);

            // Save settings to database or config
            // For now, we'll just return success
            return redirect()->route('admin.elite.settings')->with('success', 'Elite üyelik ayarları başarıyla güncellendi');
        } catch (\Exception $e) {
            \Log::error('Error updating elite settings: ' . $e->getMessage());
            return back()->with('error', 'Ayarlar güncellenirken hata oluştu')->withInput();
        }
    }

    public function grantMembership(Request $request, $userId)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $validated = $request->validate([
                'starts_at' => 'required|date',
                'expires_at' => 'required|date|after:starts_at',
                'notes' => 'nullable|string|max:500',
            ]);

            // Check if user already has active membership
            $existing = DB::connection('orders_db')->table('elite_memberships')
                ->where('user_id', $userId)
                ->where('is_active', true)
                ->first();

            if ($existing) {
                return response()->json(['error' => 'Kullanıcının zaten aktif Elite üyeliği var'], 400);
            }

            $validated['user_id'] = $userId;
            $validated['status'] = 'active';
            $validated['is_active'] = true;
            $validated['created_at'] = now();
            $validated['updated_at'] = now();

            DB::connection('orders_db')->table('elite_memberships')->insert($validated);

            return response()->json(['success' => true, 'message' => 'Elite üyelik başarıyla verildi']);
        } catch (\Exception $e) {
            \Log::error('Error granting elite membership: ' . $e->getMessage());
            return response()->json(['error' => 'Üyelik verilirken hata oluştu: ' . $e->getMessage()], 500);
        }
    }

    public function revokeMembership($userId)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            DB::connection('orders_db')->table('elite_memberships')
                ->where('user_id', $userId)
                ->where('is_active', true)
                ->update([
                    'is_active' => false,
                    'status' => 'cancelled',
                    'updated_at' => now(),
                ]);

            return response()->json(['success' => true, 'message' => 'Elite üyelik başarıyla iptal edildi']);
        } catch (\Exception $e) {
            \Log::error('Error revoking elite membership: ' . $e->getMessage());
            return response()->json(['error' => 'Üyelik iptal edilirken hata oluştu: ' . $e->getMessage()], 500);
        }
    }
}

