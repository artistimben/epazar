<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PromotionController extends Controller
{
    public function index(Request $request): View
    {
        $vendor = Auth::user()->vendor;
        
        $query = Promotion::where('vendor_id', $vendor->id);
        
        // Filters
        if ($request->filled('status')) {
            if ($request->status == 'active') {
                $query->active();
            } elseif ($request->status == 'expired') {
                $query->expired();
            } elseif ($request->status == 'inactive') {
                $query->where('is_active', false);
            }
        }
        
        $promotions = $query->orderBy('created_at', 'desc')->paginate(20);
        
        // Stats
        $activeCount = Promotion::where('vendor_id', $vendor->id)->active()->count();
        $expiredCount = Promotion::where('vendor_id', $vendor->id)->expired()->count();
        $totalUsages = Promotion::where('vendor_id', $vendor->id)->sum('used_count');
        
        return view('vendor.promotions.index', compact(
            'promotions',
            'activeCount',
            'expiredCount',
            'totalUsages'
        ));
    }
    
    public function create(): View
    {
        $vendor = Auth::user()->vendor;
        
        $categories = Category::all();
        $products = Product::where('vendor_id', $vendor->id)->get();
        
        return view('vendor.promotions.create', compact('categories', 'products'));
    }
    
    public function store(Request $request)
    {
        $vendor = Auth::user()->vendor;
        
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:promotions,code',
            'description' => 'nullable|string',
            'type' => 'required|in:percentage,fixed_amount,buy_x_get_y,free_shipping',
            'discount_value' => 'required_if:type,percentage,fixed_amount|nullable|numeric|min:0',
            'min_purchase_amount' => 'nullable|numeric|min:0',
            'max_discount_amount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'usage_per_customer' => 'required|integer|min:1',
            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after:starts_at',
            'applicable_products' => 'nullable|array',
            'applicable_categories' => 'nullable|array'
        ]);
        
        $code = $request->code ?? strtoupper(Str::random(8));
        
        Promotion::create([
            'vendor_id' => $vendor->id,
            'name' => $request->name,
            'code' => $code,
            'description' => $request->description,
            'type' => $request->type,
            'discount_value' => $request->discount_value,
            'min_purchase_amount' => $request->min_purchase_amount,
            'max_discount_amount' => $request->max_discount_amount,
            'usage_limit' => $request->usage_limit,
            'usage_per_customer' => $request->usage_per_customer,
            'applicable_products' => $request->applicable_products,
            'applicable_categories' => $request->applicable_categories,
            'is_active' => true,
            'starts_at' => $request->starts_at,
            'expires_at' => $request->expires_at
        ]);
        
        return redirect()->route('vendor.promotions.index')
            ->with('success', 'Kampanya oluşturuldu.');
    }
    
    public function edit($id): View
    {
        $vendor = Auth::user()->vendor;
        
        $promotion = Promotion::where('vendor_id', $vendor->id)->findOrFail($id);
        $categories = Category::all();
        $products = Product::where('vendor_id', $vendor->id)->get();
        
        return view('vendor.promotions.edit', compact('promotion', 'categories', 'products'));
    }
    
    public function update(Request $request, $id)
    {
        $vendor = Auth::user()->vendor;
        
        $promotion = Promotion::where('vendor_id', $vendor->id)->findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:promotions,code,' . $id,
            'description' => 'nullable|string',
            'type' => 'required|in:percentage,fixed_amount,buy_x_get_y,free_shipping',
            'discount_value' => 'required_if:type,percentage,fixed_amount|nullable|numeric|min:0',
            'min_purchase_amount' => 'nullable|numeric|min:0',
            'max_discount_amount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'usage_per_customer' => 'required|integer|min:1',
            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after:starts_at',
            'applicable_products' => 'nullable|array',
            'applicable_categories' => 'nullable|array'
        ]);
        
        $promotion->update([
            'name' => $request->name,
            'code' => $request->code,
            'description' => $request->description,
            'type' => $request->type,
            'discount_value' => $request->discount_value,
            'min_purchase_amount' => $request->min_purchase_amount,
            'max_discount_amount' => $request->max_discount_amount,
            'usage_limit' => $request->usage_limit,
            'usage_per_customer' => $request->usage_per_customer,
            'applicable_products' => $request->applicable_products,
            'applicable_categories' => $request->applicable_categories,
            'starts_at' => $request->starts_at,
            'expires_at' => $request->expires_at
        ]);
        
        return redirect()->route('vendor.promotions.index')
            ->with('success', 'Kampanya güncellendi.');
    }
    
    public function toggle($id)
    {
        $vendor = Auth::user()->vendor;
        
        $promotion = Promotion::where('vendor_id', $vendor->id)->findOrFail($id);
        $promotion->update(['is_active' => !$promotion->is_active]);
        
        $status = $promotion->is_active ? 'aktif' : 'pasif';
        
        return redirect()->route('vendor.promotions.index')
            ->with('success', 'Kampanya ' . $status . ' hale getirildi.');
    }
    
    public function destroy($id)
    {
        $vendor = Auth::user()->vendor;
        
        $promotion = Promotion::where('vendor_id', $vendor->id)->findOrFail($id);
        $promotion->delete();
        
        return redirect()->route('vendor.promotions.index')
            ->with('success', 'Kampanya silindi.');
    }
    
    public function usages($id): View
    {
        $vendor = Auth::user()->vendor;
        
        $promotion = Promotion::where('vendor_id', $vendor->id)
            ->with('usages.order', 'usages.user')
            ->findOrFail($id);
        
        return view('vendor.promotions.usages', compact('promotion'));
    }
}

