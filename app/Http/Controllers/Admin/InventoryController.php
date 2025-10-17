<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\StockAlert;

class InventoryController extends Controller
{
    /**
     * Display inventory dashboard
     */
    public function index()
    {
        $totalProducts = Product::count();
        $lowStockProducts = Product::where('stock_quantity', '<=', 10)->count();
        $outOfStockProducts = Product::where('stock_quantity', 0)->count();
        
        $recentProducts = Product::with(['vendor', 'category'])
            ->orderBy('updated_at', 'desc')
            ->limit(10)
            ->get();
            
        return view('admin.inventory.index', compact(
            'totalProducts', 
            'lowStockProducts', 
            'outOfStockProducts', 
            'recentProducts'
        ));
    }

    /**
     * Display stock alerts
     */
    public function alerts()
    {
        $alerts = StockAlert::with(['product.vendor', 'product.category'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        return view('admin.inventory.alerts', compact('alerts'));
    }

    /**
     * Update stock quantity
     */
    public function updateStock(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'stock_quantity' => 'required|integer|min:0',
            'reason' => 'nullable|string|max:255'
        ]);

        $product = Product::findOrFail($request->product_id);
        $oldStock = $product->stock_quantity;
        
        $product->update([
            'stock_quantity' => $request->stock_quantity
        ]);

        // Create stock alert if needed
        if ($request->stock_quantity <= 10 && $oldStock > 10) {
            StockAlert::create([
                'product_id' => $product->id,
                'alert_type' => 'low_stock',
                'message' => 'Ürün stoku kritik seviyeye düştü',
                'is_resolved' => false
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Stok başarıyla güncellendi!'
        ]);
    }

    /**
     * Display inventory reports
     */
    public function reports()
    {
        $lowStockProducts = Product::with(['vendor', 'category'])
            ->where('stock_quantity', '<=', 10)
            ->where('stock_quantity', '>', 0)
            ->orderBy('stock_quantity', 'asc')
            ->get();
            
        $outOfStockProducts = Product::with(['vendor', 'category'])
            ->where('stock_quantity', 0)
            ->orderBy('updated_at', 'desc')
            ->get();
            
        $topSellingProducts = Product::with(['vendor', 'category'])
            ->where('sale_count', '>', 0)
            ->orderBy('sale_count', 'desc')
            ->limit(20)
            ->get();

        return view('admin.inventory.reports', compact(
            'lowStockProducts', 
            'outOfStockProducts', 
            'topSellingProducts'
        ));
    }

    /**
     * Resolve stock alert
     */
    public function resolveAlert($id)
    {
        $alert = StockAlert::findOrFail($id);
        $alert->update(['is_resolved' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Uyarı başarıyla çözüldü!'
        ]);
    }
}
