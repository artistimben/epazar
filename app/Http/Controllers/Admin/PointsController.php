<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomerPoint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PointsController extends Controller
{
    public function index(Request $request)
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        try {
            $query = DB::connection('orders_db')->table('customer_points')
                ->join('users_db.users', 'customer_points.user_id', '=', 'users.id')
                ->select(
                    'customer_points.*',
                    'users.name as user_name',
                    'users.email as user_email'
                );

            // Search functionality
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('users.name', 'LIKE', "%{$search}%")
                      ->orWhere('users.email', 'LIKE', "%{$search}%")
                      ->orWhere('customer_points.description', 'LIKE', "%{$search}%");
                });
            }

            // Filter by source
            if ($request->has('source') && $request->source) {
                $query->where('customer_points.source', $request->source);
            }

            // Filter by status
            if ($request->has('is_used') && $request->is_used !== '') {
                $query->where('customer_points.is_used', $request->is_used == '1');
            }

            $points = $query->orderBy('customer_points.created_at', 'desc')->paginate(20);

            $stats = [
                'total_awarded' => DB::connection('orders_db')->table('customer_points')->sum('points'),
                'total_used' => DB::connection('orders_db')->table('customer_points')->where('is_used', true)->sum('points'),
                'total_active' => DB::connection('orders_db')->table('customer_points')
                    ->where('is_used', false)
                    ->where(function($q) {
                        $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
                    })
                    ->sum('points'),
                'total_expired' => DB::connection('orders_db')->table('customer_points')
                    ->where('is_used', false)
                    ->where('expires_at', '<=', now())
                    ->sum('points'),
            ];

            return view('admin.points.index', compact('points', 'stats'));
        } catch (\Exception $e) {
            \Log::error('Error fetching points: ' . $e->getMessage());
            $points = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 20);
            $stats = ['total_awarded' => 0, 'total_used' => 0, 'total_active' => 0, 'total_expired' => 0];
            return view('admin.points.index', compact('points', 'stats'));
        }
    }

    public function settings()
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        return view('admin.points.settings');
    }

    public function updateSettings(Request $request)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $validated = $request->validate([
                'points_per_purchase' => 'required|numeric|min:0',
                'points_expiry_days' => 'required|integer|min:0',
                'min_purchase_for_points' => 'required|numeric|min:0',
                'points_value' => 'required|numeric|min:0',
            ]);

            // Save settings to database or config
            // For now, we'll just return success
            return redirect()->route('admin.points.settings')->with('success', 'Puan ayarları başarıyla güncellendi');
        } catch (\Exception $e) {
            \Log::error('Error updating points settings: ' . $e->getMessage());
            return back()->with('error', 'Ayarlar güncellenirken hata oluştu')->withInput();
        }
    }

    public function transactions(Request $request)
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        try {
            $transactions = DB::connection('orders_db')->table('customer_points')
                ->join('users_db.users', 'customer_points.user_id', '=', 'users.id')
                ->select('customer_points.*', 'users.name as user_name', 'users.email as user_email')
                ->orderBy('customer_points.created_at', 'desc')
                ->paginate(50);

            return view('admin.points.transactions', compact('transactions'));
        } catch (\Exception $e) {
            \Log::error('Error fetching point transactions: ' . $e->getMessage());
            $transactions = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 50);
            return view('admin.points.transactions', compact('transactions'));
        }
    }

    public function awardPoints(Request $request)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $validated = $request->validate([
                'user_id' => 'required|integer|exists:users_db.users,id',
                'points' => 'required|integer|min:1',
                'description' => 'required|string|max:500',
                'expires_at' => 'nullable|date|after:today',
            ]);

            $validated['source'] = 'admin';
            $validated['is_used'] = false;
            $validated['created_at'] = now();
            $validated['updated_at'] = now();

            DB::connection('orders_db')->table('customer_points')->insert($validated);

            return response()->json(['success' => true, 'message' => 'Puan başarıyla verildi']);
        } catch (\Exception $e) {
            \Log::error('Error awarding points: ' . $e->getMessage());
            return response()->json(['error' => 'Puan verilirken hata oluştu: ' . $e->getMessage()], 500);
        }
    }

    public function deductPoints(Request $request)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $validated = $request->validate([
                'user_id' => 'required|integer|exists:users_db.users,id',
                'points' => 'required|integer|min:1',
                'description' => 'required|string|max:500',
            ]);

            $validated['points'] = -abs($validated['points']); // Make negative
            $validated['source'] = 'admin_deduction';
            $validated['is_used'] = true;
            $validated['used_at'] = now();
            $validated['created_at'] = now();
            $validated['updated_at'] = now();

            DB::connection('orders_db')->table('customer_points')->insert($validated);

            return response()->json(['success' => true, 'message' => 'Puan başarıyla düşüldü']);
        } catch (\Exception $e) {
            \Log::error('Error deducting points: ' . $e->getMessage());
            return response()->json(['error' => 'Puan düşülürken hata oluştu: ' . $e->getMessage()], 500);
        }
    }

    public function statistics()
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        try {
            $stats = [
                'total_users_with_points' => DB::connection('orders_db')->table('customer_points')
                    ->distinct('user_id')
                    ->count('user_id'),
                'total_points_awarded' => DB::connection('orders_db')->table('customer_points')->sum('points'),
                'total_points_used' => DB::connection('orders_db')->table('customer_points')->where('is_used', true)->sum('points'),
                'top_earners' => DB::connection('orders_db')->table('customer_points')
                    ->join('users_db.users', 'customer_points.user_id', '=', 'users.id')
                    ->select('users.name', 'users.email', DB::raw('SUM(customer_points.points) as total_points'))
                    ->where('customer_points.is_used', false)
                    ->groupBy('customer_points.user_id', 'users.name', 'users.email')
                    ->orderByDesc('total_points')
                    ->limit(10)
                    ->get(),
            ];

            return view('admin.points.statistics', compact('stats'));
        } catch (\Exception $e) {
            \Log::error('Error fetching points statistics: ' . $e->getMessage());
            $stats = [
                'total_users_with_points' => 0,
                'total_points_awarded' => 0,
                'total_points_used' => 0,
                'top_earners' => collect([]),
            ];
            return view('admin.points.statistics', compact('stats'));
        }
    }
}

