<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\StockAlert;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StockAlertController extends Controller
{
    public function index(Request $request): View
    {
        $vendor = Auth::user()->vendor;
        
        $query = StockAlert::where('vendor_id', $vendor->id)
            ->with('product');
        
        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('alert_type')) {
            $query->where('alert_type', $request->alert_type);
        }
        
        $alerts = $query->orderBy('created_at', 'desc')->paginate(20);
        
        // Stats
        $activeCount = StockAlert::where('vendor_id', $vendor->id)->active()->count();
        $outOfStockCount = StockAlert::where('vendor_id', $vendor->id)
            ->active()
            ->outOfStock()
            ->count();
        $lowStockCount = StockAlert::where('vendor_id', $vendor->id)
            ->active()
            ->lowStock()
            ->count();
        
        return view('vendor.stock-alerts.index', compact(
            'alerts',
            'activeCount',
            'outOfStockCount',
            'lowStockCount'
        ));
    }
    
    public function resolve($id)
    {
        $vendor = Auth::user()->vendor;
        
        $alert = StockAlert::where('vendor_id', $vendor->id)
            ->where('status', 'active')
            ->findOrFail($id);
        
        $alert->update([
            'status' => 'resolved',
            'resolved_at' => now()
        ]);
        
        return redirect()->route('vendor.stock-alerts.index')
            ->with('success', 'Uyarı çözüldü olarak işaretlendi.');
    }
    
    public function ignore($id)
    {
        $vendor = Auth::user()->vendor;
        
        $alert = StockAlert::where('vendor_id', $vendor->id)
            ->where('status', 'active')
            ->findOrFail($id);
        
        $alert->update(['status' => 'ignored']);
        
        return redirect()->route('vendor.stock-alerts.index')
            ->with('success', 'Uyarı yoksayıldı.');
    }
    
    public function checkStock()
    {
        $vendor = Auth::user()->vendor;
        
        // Get products with low stock
        $lowStockProducts = Product::where('vendor_id', $vendor->id)
            ->where('stock', '>', 0)
            ->where('stock', '<=', 10)
            ->get();
            
        // Get products out of stock
        $outOfStockProducts = Product::where('vendor_id', $vendor->id)
            ->where('stock', 0)
            ->get();
            
        $createdAlerts = 0;
        
        // Create alerts for low stock products
        foreach ($lowStockProducts as $product) {
            $existingAlert = StockAlert::where('vendor_id', $vendor->id)
                ->where('product_id', $product->id)
                ->where('status', 'active')
                ->where('alert_type', 'low_stock')
                ->first();
                
            if (!$existingAlert) {
                StockAlert::create([
                    'vendor_id' => $vendor->id,
                    'product_id' => $product->id,
                    'threshold' => 10,
                    'current_stock' => $product->stock,
                    'alert_type' => 'low_stock',
                    'status' => 'active'
                ]);
                $createdAlerts++;
            }
        }
        
        // Create alerts for out of stock products
        foreach ($outOfStockProducts as $product) {
            $existingAlert = StockAlert::where('vendor_id', $vendor->id)
                ->where('product_id', $product->id)
                ->where('status', 'active')
                ->where('alert_type', 'out_of_stock')
                ->first();
                
            if (!$existingAlert) {
                StockAlert::create([
                    'vendor_id' => $vendor->id,
                    'product_id' => $product->id,
                    'threshold' => 0,
                    'current_stock' => 0,
                    'alert_type' => 'out_of_stock',
                    'status' => 'active'
                ]);
                $createdAlerts++;
            }
        }
        
        return redirect()->route('vendor.stock-alerts.index')
            ->with('success', $createdAlerts . ' yeni stok uyarısı oluşturuldu.');
    }
}

