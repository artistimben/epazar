<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\Vendor;
use Carbon\Carbon;

class FinancialReportController extends Controller
{
    /**
     * Display financial reports overview
     */
    public function index()
    {
        // Genel finansal istatistikler
        $totalRevenue = Order::where('status', 'completed')->sum('total_amount');
        $totalOrders = Order::count();
        $completedOrders = Order::where('status', 'completed')->count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();
        
        // Aylık gelir trendi (son 12 ay)
        $monthlyRevenue = collect();
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $revenue = Order::where('status', 'completed')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('total_amount');
                
            $monthlyRevenue->push([
                'month' => $date->format('M Y'),
                'revenue' => $revenue
            ]);
        }
        
        // Kategori bazında satışlar
        $categorySales = Product::with('category')
            ->whereHas('orderItems', function($query) {
                $query->whereHas('order', function($orderQuery) {
                    $orderQuery->where('status', 'completed');
                });
            })
            ->get()
            ->groupBy('category.name')
            ->map(function($products) {
                return $products->sum('price');
            })
            ->sortDesc()
            ->take(10);
        
        // En çok satan ürünler
        $topProducts = Product::with(['category', 'vendor'])
            ->whereHas('orderItems', function($query) {
                $query->whereHas('order', function($orderQuery) {
                    $orderQuery->where('status', 'completed');
                });
            })
            ->get()
            ->sortByDesc('sale_count')
            ->take(10);
        
        // Satıcı bazında performans
        $vendorPerformance = Vendor::with('user')->get()->map(function($vendor) {
            $orders = Order::where('vendor_id', $vendor->id)
                ->where('status', 'completed')
                ->get();
                
            return [
                'vendor_name' => $vendor->company_name,
                'total_sales' => $orders->sum('total_amount'),
                'order_count' => $orders->count(),
                'avg_order_value' => $orders->count() > 0 ? $orders->sum('total_amount') / $orders->count() : 0
            ];
        })->sortByDesc('total_sales')->take(10);
        
        return view('admin.financial-reports.index', compact(
            'totalRevenue',
            'totalOrders',
            'completedOrders',
            'pendingOrders',
            'cancelledOrders',
            'monthlyRevenue',
            'categorySales',
            'topProducts',
            'vendorPerformance'
        ));
    }

    /**
     * Display revenue report
     */
    public function revenue()
    {
        $revenue = collect([
            [
                'period' => 'Bu Ay',
                'amount' => Order::where('status', 'completed')
                    ->whereMonth('created_at', Carbon::now()->month)
                    ->whereYear('created_at', Carbon::now()->year)
                    ->sum('total_amount'),
                'orders' => Order::where('status', 'completed')
                    ->whereMonth('created_at', Carbon::now()->month)
                    ->whereYear('created_at', Carbon::now()->year)
                    ->count()
            ],
            [
                'period' => 'Geçen Ay',
                'amount' => Order::where('status', 'completed')
                    ->whereMonth('created_at', Carbon::now()->subMonth()->month)
                    ->whereYear('created_at', Carbon::now()->subMonth()->year)
                    ->sum('total_amount'),
                'orders' => Order::where('status', 'completed')
                    ->whereMonth('created_at', Carbon::now()->subMonth()->month)
                    ->whereYear('created_at', Carbon::now()->subMonth()->year)
                    ->count()
            ],
            [
                'period' => 'Bu Yıl',
                'amount' => Order::where('status', 'completed')
                    ->whereYear('created_at', Carbon::now()->year)
                    ->sum('total_amount'),
                'orders' => Order::where('status', 'completed')
                    ->whereYear('created_at', Carbon::now()->year)
                    ->count()
            ],
            [
                'period' => 'Geçen Yıl',
                'amount' => Order::where('status', 'completed')
                    ->whereYear('created_at', Carbon::now()->subYear()->year)
                    ->sum('total_amount'),
                'orders' => Order::where('status', 'completed')
                    ->whereYear('created_at', Carbon::now()->subYear()->year)
                    ->count()
            ]
        ]);
        
        // Günlük gelir (son 30 gün)
        $dailyRevenue = collect();
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $amount = Order::where('status', 'completed')
                ->whereDate('created_at', $date)
                ->sum('total_amount');
                
            $dailyRevenue->push([
                'date' => $date->format('d.m.Y'),
                'amount' => $amount
            ]);
        }
        
        return view('admin.financial-reports.revenue', compact('revenue', 'dailyRevenue'));
    }

    /**
     * Display expenses report
     */
    public function expenses()
    {
        $expenses = collect([
            [
                'category' => 'Komisyon Ödemeleri',
                'amount' => Order::where('status', 'completed')->sum('total_amount') * 0.05,
                'percentage' => 5.0,
                'description' => 'Satıcılara ödenen komisyonlar'
            ],
            [
                'category' => 'Kargo Maliyetleri',
                'amount' => Order::where('status', 'completed')->count() * 25, // Ortalama kargo
                'percentage' => 2.5,
                'description' => 'Kargo şirketlerine ödenen ücretler'
            ],
            [
                'category' => 'Platform Maliyetleri',
                'amount' => 15000, // Sabit maliyet
                'percentage' => 1.0,
                'description' => 'Sunucu, domain, SSL vb.'
            ],
            [
                'category' => 'Pazarlama',
                'amount' => 25000, // Pazarlama bütçesi
                'percentage' => 3.0,
                'description' => 'Google Ads, sosyal medya vb.'
            ],
            [
                'category' => 'Personel',
                'amount' => 45000, // Aylık personel maliyeti
                'percentage' => 8.0,
                'description' => 'Maaşlar ve sosyal haklar'
            ]
        ]);
        
        $totalExpenses = $expenses->sum('amount');
        $totalRevenue = Order::where('status', 'completed')->sum('total_amount');
        $profitMargin = $totalRevenue > 0 ? (($totalRevenue - $totalExpenses) / $totalRevenue) * 100 : 0;
        
        return view('admin.financial-reports.expenses', compact('expenses', 'totalExpenses', 'totalRevenue', 'profitMargin'));
    }

    /**
     * Display profit & loss report
     */
    public function profitLoss()
    {
        $revenue = Order::where('status', 'completed')->sum('total_amount');
        
        $expenses = collect([
            'commission' => $revenue * 0.05,
            'shipping' => Order::where('status', 'completed')->count() * 25,
            'platform' => 15000,
            'marketing' => 25000,
            'personnel' => 45000,
            'other' => 8000
        ]);
        
        $totalExpenses = $expenses->sum();
        $grossProfit = $revenue - $expenses['commission'] - $expenses['shipping'];
        $netProfit = $revenue - $totalExpenses;
        $profitMargin = $revenue > 0 ? ($netProfit / $revenue) * 100 : 0;
        
        // Aylık kar/zarar trendi
        $monthlyPL = collect();
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthRevenue = Order::where('status', 'completed')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('total_amount');
                
            $monthExpenses = ($monthRevenue * 0.05) + (Order::where('status', 'completed')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count() * 25) + 10000; // Sabit maliyetler
                
            $monthlyPL->push([
                'month' => $date->format('M Y'),
                'revenue' => $monthRevenue,
                'expenses' => $monthExpenses,
                'profit' => $monthRevenue - $monthExpenses
            ]);
        }
        
        return view('admin.financial-reports.profit-loss', compact(
            'revenue',
            'expenses',
            'totalExpenses',
            'grossProfit',
            'netProfit',
            'profitMargin',
            'monthlyPL'
        ));
    }
}
