<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\VendorTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $vendor = Auth::user()->vendor;
        
        return view('vendor.reports.index', compact('vendor'));
    }
    
    public function sales(Request $request): View
    {
        $vendor = Auth::user()->vendor;
        
        $startDate = $request->input('start_date', now()->startOfMonth());
        $endDate = $request->input('end_date', now()->endOfMonth());
        
        // Sales summary
        $totalSales = Order::where('vendor_id', $vendor->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('total_amount');
            
        $totalOrders = Order::where('vendor_id', $vendor->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();
            
        $avgOrderValue = $totalOrders > 0 ? $totalSales / $totalOrders : 0;
        
        // Daily sales
        $dailySales = Order::where('vendor_id', $vendor->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as order_count'),
                DB::raw('SUM(total_amount) as total')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();
            
        // Top products
        $topProducts = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.vendor_id', $vendor->id)
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->select(
                'order_items.product_id',
                'order_items.product_name',
                DB::raw('SUM(order_items.quantity) as total_quantity'),
                DB::raw('SUM(order_items.price * order_items.quantity) as total_revenue')
            )
            ->groupBy('order_items.product_id', 'order_items.product_name')
            ->orderBy('total_revenue', 'desc')
            ->limit(10)
            ->get();
        
        return view('vendor.reports.sales', compact(
            'totalSales',
            'totalOrders',
            'avgOrderValue',
            'dailySales',
            'topProducts',
            'startDate',
            'endDate'
        ));
    }
    
    public function products(): View
    {
        $vendor = Auth::user()->vendor;
        
        $products = Product::where('vendor_id', $vendor->id)
            ->withCount('orderItems')
            ->with('category')
            ->paginate(50);
            
        // Stock summary
        $lowStockCount = Product::where('vendor_id', $vendor->id)
            ->where('stock', '<', 10)
            ->count();
            
        $outOfStockCount = Product::where('vendor_id', $vendor->id)
            ->where('stock', 0)
            ->count();
            
        $totalProducts = Product::where('vendor_id', $vendor->id)->count();
        $activeProducts = Product::where('vendor_id', $vendor->id)->where('is_active', true)->count();
        
        return view('vendor.reports.products', compact(
            'products',
            'lowStockCount',
            'outOfStockCount',
            'totalProducts',
            'activeProducts'
        ));
    }
    
    public function finance(Request $request): View
    {
        $vendor = Auth::user()->vendor;
        
        $startDate = $request->input('start_date', now()->startOfMonth());
        $endDate = $request->input('end_date', now()->endOfMonth());
        
        // Financial summary
        $totalIncome = VendorTransaction::where('vendor_id', $vendor->id)
            ->where('type', 'income')
            ->where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('net_amount');
            
        $totalExpenses = VendorTransaction::where('vendor_id', $vendor->id)
            ->where('type', 'expense')
            ->where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('amount');
            
        $totalCommissions = VendorTransaction::where('vendor_id', $vendor->id)
            ->where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('commission_amount');
            
        $totalRefunds = VendorTransaction::where('vendor_id', $vendor->id)
            ->where('type', 'refund')
            ->where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('amount');
            
        $netProfit = $totalIncome - $totalExpenses - $totalCommissions;
        
        // Transaction breakdown
        $transactionsByType = VendorTransaction::where('vendor_id', $vendor->id)
            ->where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select('type', DB::raw('COUNT(*) as count'), DB::raw('SUM(net_amount) as total'))
            ->groupBy('type')
            ->get();
        
        return view('vendor.reports.finance', compact(
            'totalIncome',
            'totalExpenses',
            'totalCommissions',
            'totalRefunds',
            'netProfit',
            'transactionsByType',
            'startDate',
            'endDate'
        ));
    }
    
    public function exportSales(Request $request)
    {
        $vendor = Auth::user()->vendor;
        
        $startDate = $request->input('start_date', now()->startOfMonth());
        $endDate = $request->input('end_date', now()->endOfMonth());
        
        $orders = Order::where('vendor_id', $vendor->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with(['customer', 'items'])
            ->get();
        
        $filename = 'sales-report-' . now()->format('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($orders) {
            $file = fopen('php://output', 'w');
            
            // Header
            fputcsv($file, ['Sipariş No', 'Müşteri', 'Tarih', 'Durum', 'Tutar', 'Komisyon', 'Net Tutar']);
            
            // Data
            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->id,
                    $order->customer->name ?? '',
                    $order->created_at->format('Y-m-d H:i'),
                    $order->status,
                    $order->total_amount,
                    $order->commission_amount ?? 0,
                    $order->total_amount - ($order->commission_amount ?? 0)
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    public function exportProducts()
    {
        $vendor = Auth::user()->vendor;
        
        $products = Product::where('vendor_id', $vendor->id)
            ->with('category')
            ->get();
        
        $filename = 'products-report-' . now()->format('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($products) {
            $file = fopen('php://output', 'w');
            
            // Header
            fputcsv($file, ['ID', 'Ürün Adı', 'SKU', 'Kategori', 'Fiyat', 'Stok', 'Durum']);
            
            // Data
            foreach ($products as $product) {
                fputcsv($file, [
                    $product->id,
                    $product->name,
                    $product->sku,
                    $product->category->name ?? '',
                    $product->price,
                    $product->stock,
                    $product->is_active ? 'Aktif' : 'Pasif'
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    public function exportFinance(Request $request)
    {
        $vendor = Auth::user()->vendor;
        
        $startDate = $request->input('start_date', now()->startOfMonth());
        $endDate = $request->input('end_date', now()->endOfMonth());
        
        $transactions = VendorTransaction::where('vendor_id', $vendor->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();
        
        $filename = 'finance-report-' . now()->format('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($transactions) {
            $file = fopen('php://output', 'w');
            
            // Header
            fputcsv($file, ['Tarih', 'Referans No', 'Tür', 'Tutar', 'Komisyon', 'Net Tutar', 'Durum']);
            
            // Data
            foreach ($transactions as $transaction) {
                fputcsv($file, [
                    $transaction->created_at->format('Y-m-d H:i'),
                    $transaction->reference_number,
                    $transaction->type,
                    $transaction->amount,
                    $transaction->commission_amount,
                    $transaction->net_amount,
                    $transaction->status
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}

