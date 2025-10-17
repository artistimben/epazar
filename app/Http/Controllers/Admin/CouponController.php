<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CustomerCoupon;
use App\Models\Promotion;

class CouponController extends Controller
{
    /**
     * Display a listing of coupons
     */
    public function index()
    {
        $coupons = CustomerCoupon::with(['user'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        return view('admin.coupons.index', compact('coupons'));
    }

    /**
     * Show the form for creating a new coupon
     */
    public function create()
    {
        return view('admin.coupons.create');
    }

    /**
     * Store a newly created coupon
     */
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|unique:customer_coupons,code',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'min_order_amount' => 'nullable|numeric|min:0',
            'max_discount_amount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'expires_at' => 'nullable|date|after:now',
            'description' => 'nullable|string|max:500'
        ]);

        CustomerCoupon::create([
            'user_id' => null, // Global coupon
            'code' => strtoupper($request->code),
            'discount_type' => $request->discount_type,
            'discount_value' => $request->discount_value,
            'min_order_amount' => $request->min_order_amount,
            'max_discount_amount' => $request->max_discount_amount,
            'usage_limit' => $request->usage_limit,
            'expires_at' => $request->expires_at,
            'description' => $request->description,
            'is_active' => true
        ]);

        return redirect()->route('admin.coupons.index')
            ->with('success', 'Kupon başarıyla oluşturuldu!');
    }

    /**
     * Show the form for editing a coupon
     */
    public function edit($id)
    {
        $coupon = CustomerCoupon::findOrFail($id);
        return view('admin.coupons.edit', compact('coupon'));
    }

    /**
     * Update the specified coupon
     */
    public function update(Request $request, $id)
    {
        $coupon = CustomerCoupon::findOrFail($id);
        
        $request->validate([
            'code' => 'required|string|unique:customer_coupons,code,' . $id,
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'min_order_amount' => 'nullable|numeric|min:0',
            'max_discount_amount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'expires_at' => 'nullable|date',
            'description' => 'nullable|string|max:500'
        ]);

        $coupon->update([
            'code' => strtoupper($request->code),
            'discount_type' => $request->discount_type,
            'discount_value' => $request->discount_value,
            'min_order_amount' => $request->min_order_amount,
            'max_discount_amount' => $request->max_discount_amount,
            'usage_limit' => $request->usage_limit,
            'expires_at' => $request->expires_at,
            'description' => $request->description,
            'is_active' => $request->has('is_active')
        ]);

        return redirect()->route('admin.coupons.index')
            ->with('success', 'Kupon başarıyla güncellendi!');
    }

    /**
     * Remove the specified coupon
     */
    public function destroy($id)
    {
        $coupon = CustomerCoupon::findOrFail($id);
        $coupon->delete();

        return redirect()->route('admin.coupons.index')
            ->with('success', 'Kupon başarıyla silindi!');
    }
}
