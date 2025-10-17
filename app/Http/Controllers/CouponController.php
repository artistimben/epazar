<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

/**
 * Coupon Controller - Kupon ve İndirim Sistemi
 * 
 * Features:
 * - Coupon management
 * - Discount codes
 * - Promotional campaigns
 * - Bulk discounts
 * - Category discounts
 * - User-specific discounts
 */
class CouponController extends Controller
{
    /**
     * Display available coupons
     */
    public function index(Request $request): View
    {
        $query = DB::table('coupons')
            ->where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now());

        // Filter by type
        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }

        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }

        $coupons = $query->orderBy('created_at', 'desc')
                        ->paginate(20);

        $categories = DB::table('categories')->orderBy('name')->get();

        return view('coupons.index', compact('coupons', 'categories'));
    }

    /**
     * Validate and apply coupon
     */
    public function apply(Request $request): JsonResponse
    {
        $request->validate([
            'coupon_code' => 'required|string',
            'cart_items' => 'required|array',
            'cart_items.*.product_id' => 'required|exists:products,id',
            'cart_items.*.quantity' => 'required|integer|min:1',
            'cart_items.*.price' => 'required|numeric|min:0',
        ]);

        $couponCode = strtoupper(trim($request->coupon_code));
        $userId = Auth::id();

        // Get coupon
        $coupon = DB::table('coupons')
            ->where('code', $couponCode)
            ->where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->first();

        if (!$coupon) {
            return response()->json([
                'success' => false,
                'message' => 'Geçersiz kupon kodu.',
            ], 400);
        }

        // Check usage limits
        if ($coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit) {
            return response()->json([
                'success' => false,
                'message' => 'Kupon kullanım limiti dolmuş.',
            ], 400);
        }

        // Check user usage limit
        if ($coupon->user_usage_limit) {
            $userUsageCount = DB::table('coupon_usages')
                ->where('coupon_id', $coupon->id)
                ->where('user_id', $userId)
                ->count();

            if ($userUsageCount >= $coupon->user_usage_limit) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu kuponu daha fazla kullanamazsınız.',
                ], 400);
            }
        }

        // Check minimum order amount
        $cartTotal = array_sum(array_map(function($item) {
            return $item['quantity'] * $item['price'];
        }, $request->cart_items));

        if ($coupon->minimum_amount && $cartTotal < $coupon->minimum_amount) {
            return response()->json([
                'success' => false,
                'message' => 'Minimum sipariş tutarı: ₺' . number_format($coupon->minimum_amount, 2),
            ], 400);
        }

        // Check maximum discount amount
        if ($coupon->maximum_discount && $cartTotal > $coupon->maximum_discount) {
            return response()->json([
                'success' => false,
                'message' => 'Maksimum indirim tutarı: ₺' . number_format($coupon->maximum_discount, 2),
            ], 400);
        }

        // Calculate discount
        $discount = $this->calculateDiscount($coupon, $cartTotal, $request->cart_items);

        if ($discount <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Bu kupon sepetinize uygulanamaz.',
            ], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Kupon başarıyla uygulandı.',
            'discount' => $discount,
            'discount_type' => $coupon->type,
            'discount_value' => $coupon->value,
            'final_amount' => $cartTotal - $discount,
        ]);
    }

    /**
     * Calculate discount amount
     */
    private function calculateDiscount($coupon, $cartTotal, $cartItems): float
    {
        $discount = 0;

        switch ($coupon->type) {
            case 'percentage':
                $discount = ($cartTotal * $coupon->value) / 100;
                break;
            case 'fixed':
                $discount = $coupon->value;
                break;
            case 'free_shipping':
                $discount = 0; // Free shipping is handled separately
                break;
            case 'buy_x_get_y':
                $discount = $this->calculateBuyXGetYDiscount($coupon, $cartItems);
                break;
            case 'category_discount':
                $discount = $this->calculateCategoryDiscount($coupon, $cartItems);
                break;
            case 'product_discount':
                $discount = $this->calculateProductDiscount($coupon, $cartItems);
                break;
        }

        // Apply maximum discount limit
        if ($coupon->maximum_discount && $discount > $coupon->maximum_discount) {
            $discount = $coupon->maximum_discount;
        }

        return round($discount, 2);
    }

    /**
     * Calculate buy X get Y discount
     */
    private function calculateBuyXGetYDiscount($coupon, $cartItems): float
    {
        $discount = 0;
        $buyX = $coupon->buy_x;
        $getY = $coupon->get_y;
        $discountValue = $coupon->value;

        foreach ($cartItems as $item) {
            $quantity = $item['quantity'];
            $price = $item['price'];

            if ($quantity >= $buyX) {
                $freeItems = floor($quantity / $buyX) * $getY;
                $discount += $freeItems * $price;
            }
        }

        return $discount;
    }

    /**
     * Calculate category discount
     */
    private function calculateCategoryDiscount($coupon, $cartItems): float
    {
        $discount = 0;
        $categoryId = $coupon->category_id;
        $discountType = $coupon->type;
        $discountValue = $coupon->value;

        foreach ($cartItems as $item) {
            $product = DB::table('products')->where('id', $item['product_id'])->first();
            
            if ($product && $product->category_id == $categoryId) {
                $itemTotal = $item['quantity'] * $item['price'];
                
                if ($discountType === 'percentage') {
                    $discount += ($itemTotal * $discountValue) / 100;
                } else {
                    $discount += $discountValue;
                }
            }
        }

        return $discount;
    }

    /**
     * Calculate product discount
     */
    private function calculateProductDiscount($coupon, $cartItems): float
    {
        $discount = 0;
        $productIds = json_decode($coupon->product_ids, true) ?? [];
        $discountType = $coupon->type;
        $discountValue = $coupon->value;

        foreach ($cartItems as $item) {
            if (in_array($item['product_id'], $productIds)) {
                $itemTotal = $item['quantity'] * $item['price'];
                
                if ($discountType === 'percentage') {
                    $discount += ($itemTotal * $discountValue) / 100;
                } else {
                    $discount += $discountValue;
                }
            }
        }

        return $discount;
    }

    /**
     * Create new coupon
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'code' => 'required|string|unique:coupons,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'type' => 'required|in:percentage,fixed,free_shipping,buy_x_get_y,category_discount,product_discount',
            'value' => 'required|numeric|min:0',
            'minimum_amount' => 'nullable|numeric|min:0',
            'maximum_discount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'user_usage_limit' => 'nullable|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'category_id' => 'nullable|exists:categories,id',
            'product_ids' => 'nullable|array',
            'product_ids.*' => 'exists:products,id',
            'buy_x' => 'nullable|integer|min:1',
            'get_y' => 'nullable|integer|min:1',
        ]);

        try {
            $couponData = [
                'code' => strtoupper(trim($request->code)),
                'name' => $request->name,
                'description' => $request->description,
                'type' => $request->type,
                'value' => $request->value,
                'minimum_amount' => $request->minimum_amount,
                'maximum_discount' => $request->maximum_discount,
                'usage_limit' => $request->usage_limit,
                'user_usage_limit' => $request->user_usage_limit,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'category_id' => $request->category_id,
                'product_ids' => $request->product_ids ? json_encode($request->product_ids) : null,
                'buy_x' => $request->buy_x,
                'get_y' => $request->get_y,
                'is_active' => $request->has('is_active'),
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $couponId = DB::table('coupons')->insertGetId($couponData);

            return response()->json([
                'success' => true,
                'message' => 'Kupon başarıyla oluşturuldu.',
                'coupon_id' => $couponId,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Kupon oluşturulurken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update coupon
     */
    public function update(Request $request, $id): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'type' => 'required|in:percentage,fixed,free_shipping,buy_x_get_y,category_discount,product_discount',
            'value' => 'required|numeric|min:0',
            'minimum_amount' => 'nullable|numeric|min:0',
            'maximum_discount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'user_usage_limit' => 'nullable|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'category_id' => 'nullable|exists:categories,id',
            'product_ids' => 'nullable|array',
            'product_ids.*' => 'exists:products,id',
            'buy_x' => 'nullable|integer|min:1',
            'get_y' => 'nullable|integer|min:1',
        ]);

        $coupon = DB::table('coupons')->where('id', $id)->first();

        if (!$coupon) {
            return response()->json([
                'success' => false,
                'message' => 'Kupon bulunamadı.',
            ], 404);
        }

        try {
            $updateData = [
                'name' => $request->name,
                'description' => $request->description,
                'type' => $request->type,
                'value' => $request->value,
                'minimum_amount' => $request->minimum_amount,
                'maximum_discount' => $request->maximum_discount,
                'usage_limit' => $request->usage_limit,
                'user_usage_limit' => $request->user_usage_limit,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'category_id' => $request->category_id,
                'product_ids' => $request->product_ids ? json_encode($request->product_ids) : null,
                'buy_x' => $request->buy_x,
                'get_y' => $request->get_y,
                'is_active' => $request->has('is_active'),
                'updated_at' => now(),
            ];

            DB::table('coupons')->where('id', $id)->update($updateData);

            return response()->json([
                'success' => true,
                'message' => 'Kupon başarıyla güncellendi.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Kupon güncellenirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete coupon
     */
    public function delete($id): JsonResponse
    {
        $coupon = DB::table('coupons')->where('id', $id)->first();

        if (!$coupon) {
            return response()->json([
                'success' => false,
                'message' => 'Kupon bulunamadı.',
            ], 404);
        }

        try {
            DB::table('coupons')->where('id', $id)->delete();

            return response()->json([
                'success' => true,
                'message' => 'Kupon başarıyla silindi.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Kupon silinirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get coupon usage statistics
     */
    public function getUsageStatistics($id): JsonResponse
    {
        $coupon = DB::table('coupons')->where('id', $id)->first();

        if (!$coupon) {
            return response()->json([
                'success' => false,
                'message' => 'Kupon bulunamadı.',
            ], 404);
        }

        $statistics = [
            'total_usage' => DB::table('coupon_usages')->where('coupon_id', $id)->count(),
            'total_discount' => DB::table('coupon_usages')->where('coupon_id', $id)->sum('discount_amount'),
            'usage_by_date' => DB::table('coupon_usages')
                ->where('coupon_id', $id)
                ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as count'))
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
            'top_users' => DB::table('coupon_usages')
                ->join('users', 'coupon_usages.user_id', '=', 'users.id')
                ->where('coupon_usages.coupon_id', $id)
                ->select('users.name', 'users.email', DB::raw('COUNT(*) as usage_count'))
                ->groupBy('users.id', 'users.name', 'users.email')
                ->orderBy('usage_count', 'desc')
                ->limit(10)
                ->get(),
        ];

        return response()->json([
            'success' => true,
            'statistics' => $statistics,
        ]);
    }

    /**
     * Get user's coupon usage history
     */
    public function getUserHistory(): JsonResponse
    {
        $userId = Auth::id();
        
        $history = DB::table('coupon_usages')
            ->join('coupons', 'coupon_usages.coupon_id', '=', 'coupons.id')
            ->join('orders', 'coupon_usages.order_id', '=', 'orders.id')
            ->where('coupon_usages.user_id', $userId)
            ->select('coupon_usages.*', 'coupons.name as coupon_name', 'coupons.code as coupon_code', 'orders.order_number')
            ->orderBy('coupon_usages.created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'history' => $history,
        ]);
    }

    /**
     * Get available coupons for user
     */
    public function getAvailableCoupons(): JsonResponse
    {
        $userId = Auth::id();
        
        $coupons = DB::table('coupons')
            ->where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->where(function ($query) use ($userId) {
                $query->whereNull('user_usage_limit')
                      ->orWhereRaw('(SELECT COUNT(*) FROM coupon_usages WHERE coupon_id = coupons.id AND user_id = ?) < user_usage_limit', [$userId]);
            })
            ->select('id', 'code', 'name', 'description', 'type', 'value', 'minimum_amount', 'maximum_discount', 'end_date')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'coupons' => $coupons,
        ]);
    }

    /**
     * Admin: Manage coupons
     */
    public function adminIndex(Request $request): View
    {
        $query = DB::table('coupons');

        // Filter by status
        if ($request->has('status') && $request->status) {
            if ($request->status === 'active') {
                $query->where('is_active', true)
                      ->where('start_date', '<=', now())
                      ->where('end_date', '>=', now());
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            } elseif ($request->status === 'expired') {
                $query->where('end_date', '<', now());
            }
        }

        $coupons = $query->orderBy('created_at', 'desc')
                        ->paginate(20);

        return view('admin.coupons.index', compact('coupons'));
    }

    /**
     * Admin: Create coupon form
     */
    public function adminCreate(): View
    {
        $categories = DB::table('categories')->orderBy('name')->get();
        $products = DB::table('products')->orderBy('name')->get();

        return view('admin.coupons.create', compact('categories', 'products'));
    }

    /**
     * Admin: Edit coupon form
     */
    public function adminEdit($id): View
    {
        $coupon = DB::table('coupons')->where('id', $id)->first();

        if (!$coupon) {
            abort(404, 'Kupon bulunamadı');
        }

        $categories = DB::table('categories')->orderBy('name')->get();
        $products = DB::table('products')->orderBy('name')->get();

        return view('admin.coupons.edit', compact('coupon', 'categories', 'products'));
    }
}
