<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomerCoupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RewardCouponController extends Controller
{
    public function index(Request $request)
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        try {
            $query = DB::connection('orders_db')->table('customer_coupons');

            // Search functionality
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('code', 'LIKE', "%{$search}%")
                      ->orWhere('description', 'LIKE', "%{$search}%");
                });
            }

            // Filter by type
            if ($request->has('type') && $request->type) {
                $query->where('type', $request->type);
            }

            // Filter by status
            if ($request->has('is_active') && $request->is_active !== '') {
                $query->where('is_active', $request->is_active == '1');
            }

            $coupons = $query->orderBy('created_at', 'desc')->paginate(20);

            $stats = [
                'total' => DB::connection('orders_db')->table('customer_coupons')->count(),
                'active' => DB::connection('orders_db')->table('customer_coupons')->where('is_active', true)->count(),
                'used' => DB::connection('orders_db')->table('customer_coupons')->where('is_used', true)->count(),
                'expired' => DB::connection('orders_db')->table('customer_coupons')
                    ->where('expires_at', '<=', now())
                    ->where('is_used', false)
                    ->count(),
            ];

            return view('admin.reward-coupons.index', compact('coupons', 'stats'));
        } catch (\Exception $e) {
            \Log::error('Error fetching reward coupons: ' . $e->getMessage());
            $coupons = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 20);
            $stats = ['total' => 0, 'active' => 0, 'used' => 0, 'expired' => 0];
            return view('admin.reward-coupons.index', compact('coupons', 'stats'));
        }
    }

    public function create()
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        return view('admin.reward-coupons.create');
    }

    public function store(Request $request)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $validated = $request->validate([
                'user_id' => 'nullable|integer|exists:users_db.users,id',
                'code' => 'nullable|string|max:50|unique:orders_db.customer_coupons,code',
                'type' => 'required|in:percentage,fixed',
                'value' => 'required|numeric|min:0',
                'min_purchase' => 'required|numeric|min:0',
                'max_discount' => 'nullable|numeric|min:0',
                'description' => 'required|string|max:500',
                'expires_at' => 'required|date|after:today',
                'usage_limit' => 'nullable|integer|min:1',
            ]);

            // Generate coupon code if not provided
            if (empty($validated['code'])) {
                $validated['code'] = 'REWARD-' . strtoupper(Str::random(8));
            }

            $validated['is_used'] = false;
            $validated['is_active'] = true;
            $validated['times_used'] = 0;
            $validated['created_at'] = now();
            $validated['updated_at'] = now();

            DB::connection('orders_db')->table('customer_coupons')->insert($validated);

            return redirect()->route('admin.reward-coupons.index')->with('success', 'Ödül kuponu başarıyla oluşturuldu');
        } catch (\Exception $e) {
            \Log::error('Error creating reward coupon: ' . $e->getMessage());
            return back()->with('error', 'Kupon oluşturulurken hata oluştu: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        try {
            $coupon = DB::connection('orders_db')->table('customer_coupons')->where('id', $id)->first();

            if (!$coupon) {
                return redirect()->route('admin.reward-coupons.index')->with('error', 'Kupon bulunamadı');
            }

            return view('admin.reward-coupons.edit', compact('coupon'));
        } catch (\Exception $e) {
            \Log::error('Error fetching reward coupon: ' . $e->getMessage());
            return redirect()->route('admin.reward-coupons.index')->with('error', 'Kupon yüklenirken hata oluştu');
        }
    }

    public function update(Request $request, $id)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $validated = $request->validate([
                'type' => 'required|in:percentage,fixed',
                'value' => 'required|numeric|min:0',
                'min_purchase' => 'required|numeric|min:0',
                'max_discount' => 'nullable|numeric|min:0',
                'description' => 'required|string|max:500',
                'expires_at' => 'required|date',
                'usage_limit' => 'nullable|integer|min:1',
            ]);

            $validated['updated_at'] = now();

            DB::connection('orders_db')->table('customer_coupons')
                ->where('id', $id)
                ->update($validated);

            return redirect()->route('admin.reward-coupons.index')->with('success', 'Ödül kuponu başarıyla güncellendi');
        } catch (\Exception $e) {
            \Log::error('Error updating reward coupon: ' . $e->getMessage());
            return back()->with('error', 'Kupon güncellenirken hata oluştu: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            DB::connection('orders_db')->table('customer_coupons')->where('id', $id)->delete();
            return response()->json(['success' => true, 'message' => 'Ödül kuponu başarıyla silindi']);
        } catch (\Exception $e) {
            \Log::error('Error deleting reward coupon: ' . $e->getMessage());
            return response()->json(['error' => 'Silme hatası: ' . $e->getMessage()], 500);
        }
    }

    public function toggle($id)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $coupon = DB::connection('orders_db')->table('customer_coupons')->where('id', $id)->first();

            if (!$coupon) {
                return response()->json(['error' => 'Kupon bulunamadı'], 404);
            }

            DB::connection('orders_db')->table('customer_coupons')
                ->where('id', $id)
                ->update([
                    'is_active' => !$coupon->is_active,
                    'updated_at' => now(),
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Kupon durumu güncellendi',
                'is_active' => !$coupon->is_active
            ]);
        } catch (\Exception $e) {
            \Log::error('Error toggling reward coupon: ' . $e->getMessage());
            return response()->json(['error' => 'Hata oluştu'], 500);
        }
    }

    public function usage($id)
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        try {
            $coupon = DB::connection('orders_db')->table('customer_coupons')->where('id', $id)->first();

            if (!$coupon) {
                return redirect()->route('admin.reward-coupons.index')->with('error', 'Kupon bulunamadı');
            }

            // Get usage history from orders
            $usageHistory = DB::connection('orders_db')->table('orders')
                ->join('users_db.users', 'orders.user_id', '=', 'users.id')
                ->where('orders.coupon_code', $coupon->code)
                ->select('orders.*', 'users.name as user_name', 'users.email as user_email')
                ->orderBy('orders.created_at', 'desc')
                ->paginate(20);

            return view('admin.reward-coupons.usage', compact('coupon', 'usageHistory'));
        } catch (\Exception $e) {
            \Log::error('Error fetching coupon usage: ' . $e->getMessage());
            return redirect()->route('admin.reward-coupons.index')->with('error', 'Kupon kullanım geçmişi yüklenirken hata oluştu');
        }
    }
}

