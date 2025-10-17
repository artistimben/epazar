<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

/**
 * Analytics Controller - Analitik ve Raporlama Sistemi
 * 
 * Features:
 * - Sales analytics
 * - User analytics
 * - Product analytics
 * - Revenue tracking
 * - Performance metrics
 * - Custom reports
 */
class AnalyticsController extends Controller
{
    /**
     * Dashboard analytics
     */
    public function dashboard(): View
    {
        $cacheKey = 'analytics_dashboard';
        
        $analytics = Cache::remember($cacheKey, 300, function () {
            return [
                'overview' => $this->getOverviewStats(),
                'sales' => $this->getSalesAnalytics(),
                'users' => $this->getUserAnalytics(),
                'products' => $this->getProductAnalytics(),
                'revenue' => $this->getRevenueAnalytics(),
            ];
        });

        return view('analytics.dashboard', compact('analytics'));
    }

    /**
     * Sales analytics
     */
    public function sales(Request $request): View
    {
        $period = $request->get('period', '30d');
        $cacheKey = "sales_analytics_{$period}";
        
        $analytics = Cache::remember($cacheKey, 600, function () use ($period) {
            return [
                'salesData' => $this->getSalesData($period),
                'topProducts' => $this->getTopProducts($period),
                'topVendors' => $this->getTopVendors($period),
                'salesByCategory' => $this->getSalesByCategory($period),
                'salesByRegion' => $this->getSalesByRegion($period),
            ];
        });

        return view('analytics.sales', compact('analytics', 'period'));
    }

    /**
     * User analytics
     */
    public function users(Request $request): View
    {
        $period = $request->get('period', '30d');
        $cacheKey = "user_analytics_{$period}";
        
        $analytics = Cache::remember($cacheKey, 600, function () use ($period) {
            return [
                'userGrowth' => $this->getUserGrowth($period),
                'userActivity' => $this->getUserActivity($period),
                'userSegments' => $this->getUserSegments($period),
                'topCustomers' => $this->getTopCustomers($period),
                'userRetention' => $this->getUserRetention($period),
            ];
        });

        return view('analytics.users', compact('analytics', 'period'));
    }

    /**
     * Product analytics
     */
    public function products(Request $request): View
    {
        $period = $request->get('period', '30d');
        $cacheKey = "product_analytics_{$period}";
        
        $analytics = Cache::remember($cacheKey, 600, function () use ($period) {
            return [
                'productPerformance' => $this->getProductPerformance($period),
                'categoryPerformance' => $this->getCategoryPerformance($period),
                'inventoryAnalytics' => $this->getInventoryAnalytics($period),
                'productTrends' => $this->getProductTrends($period),
                'lowStockProducts' => $this->getLowStockProducts(),
            ];
        });

        return view('analytics.products', compact('analytics', 'period'));
    }

    /**
     * Revenue analytics
     */
    public function revenue(Request $request): View
    {
        $period = $request->get('period', '30d');
        $cacheKey = "revenue_analytics_{$period}";
        
        $analytics = Cache::remember($cacheKey, 600, function () use ($period) {
            return [
                'revenueData' => $this->getRevenueData($period),
                'revenueBySource' => $this->getRevenueBySource($period),
                'revenueByRegion' => $this->getRevenueByRegion($period),
                'revenueTrends' => $this->getRevenueTrends($period),
                'profitMargins' => $this->getProfitMargins($period),
            ];
        });

        return view('analytics.revenue', compact('analytics', 'period'));
    }

    /**
     * Custom reports
     */
    public function reports(Request $request): View
    {
        $reports = [
            'sales_report' => 'Satış Raporu',
            'user_report' => 'Kullanıcı Raporu',
            'product_report' => 'Ürün Raporu',
            'revenue_report' => 'Gelir Raporu',
            'inventory_report' => 'Stok Raporu',
            'vendor_report' => 'Satıcı Raporu',
        ];

        return view('analytics.reports', compact('reports'));
    }

    /**
     * Generate custom report
     */
    public function generateReport(Request $request): JsonResponse
    {
        $request->validate([
            'report_type' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'format' => 'required|in:json,csv,pdf',
        ]);

        $reportType = $request->report_type;
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $format = $request->format;

        try {
            $data = $this->generateReportData($reportType, $startDate, $endDate);

            if ($format === 'json') {
                return response()->json([
                    'success' => true,
                    'data' => $data,
                ]);
            } elseif ($format === 'csv') {
                return $this->exportToCsv($data, $reportType);
            } elseif ($format === 'pdf') {
                return $this->exportToPdf($data, $reportType);
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Rapor oluşturulurken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get overview statistics
     */
    private function getOverviewStats(): array
    {
        return [
            'total_users' => DB::table('users')->count(),
            'total_vendors' => DB::table('vendors')->count(),
            'total_products' => DB::table('products')->count(),
            'total_orders' => DB::table('orders')->count(),
            'total_revenue' => DB::table('orders')->sum('total_amount'),
            'avg_order_value' => DB::table('orders')->avg('total_amount'),
            'conversion_rate' => $this->calculateConversionRate(),
            'customer_satisfaction' => $this->calculateCustomerSatisfaction(),
        ];
    }

    /**
     * Get sales analytics
     */
    private function getSalesAnalytics(): array
    {
        return [
            'daily_sales' => $this->getDailySales(),
            'monthly_sales' => $this->getMonthlySales(),
            'sales_growth' => $this->calculateSalesGrowth(),
            'top_selling_products' => $this->getTopSellingProducts(),
            'sales_by_hour' => $this->getSalesByHour(),
        ];
    }

    /**
     * Get user analytics
     */
    private function getUserAnalytics(): array
    {
        return [
            'new_users' => $this->getNewUsers(),
            'active_users' => $this->getActiveUsers(),
            'user_retention' => $this->getUserRetention(),
            'user_segments' => $this->getUserSegments(),
            'user_behavior' => $this->getUserBehavior(),
        ];
    }

    /**
     * Get product analytics
     */
    private function getProductAnalytics(): array
    {
        return [
            'product_performance' => $this->getProductPerformance(),
            'category_performance' => $this->getCategoryPerformance(),
            'inventory_status' => $this->getInventoryStatus(),
            'product_trends' => $this->getProductTrends(),
            'low_stock_alerts' => $this->getLowStockAlerts(),
        ];
    }

    /**
     * Get revenue analytics
     */
    private function getRevenueAnalytics(): array
    {
        return [
            'revenue_trends' => $this->getRevenueTrends(),
            'revenue_by_source' => $this->getRevenueBySource(),
            'revenue_by_region' => $this->getRevenueByRegion(),
            'profit_margins' => $this->getProfitMargins(),
            'revenue_forecast' => $this->getRevenueForecast(),
        ];
    }

    /**
     * Get sales data for specific period
     */
    private function getSalesData(string $period): array
    {
        $dateCondition = $this->getDateCondition($period);
        
        return DB::table('orders')
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as orders'), DB::raw('SUM(total_amount) as revenue'))
            ->whereRaw($dateCondition)
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->toArray();
    }

    /**
     * Get top products for specific period
     */
    private function getTopProducts(string $period): array
    {
        $dateCondition = $this->getDateCondition($period);
        
        return DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->whereRaw($dateCondition)
            ->select('products.name', DB::raw('SUM(order_items.quantity) as total_sold'), DB::raw('SUM(order_items.quantity * order_items.price) as total_revenue'))
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_sold', 'desc')
            ->limit(10)
            ->get()
            ->toArray();
    }

    /**
     * Get top vendors for specific period
     */
    private function getTopVendors(string $period): array
    {
        $dateCondition = $this->getDateCondition($period);
        
        return DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('vendors', 'order_items.vendor_id', '=', 'vendors.id')
            ->whereRaw($dateCondition)
            ->select('vendors.business_name', DB::raw('SUM(order_items.quantity) as total_sold'), DB::raw('SUM(order_items.quantity * order_items.price) as total_revenue'))
            ->groupBy('vendors.id', 'vendors.business_name')
            ->orderBy('total_revenue', 'desc')
            ->limit(10)
            ->get()
            ->toArray();
    }

    /**
     * Get sales by category for specific period
     */
    private function getSalesByCategory(string $period): array
    {
        $dateCondition = $this->getDateCondition($period);
        
        return DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->whereRaw($dateCondition)
            ->select('categories.name', DB::raw('SUM(order_items.quantity) as total_sold'), DB::raw('SUM(order_items.quantity * order_items.price) as total_revenue'))
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('total_revenue', 'desc')
            ->get()
            ->toArray();
    }

    /**
     * Get sales by region for specific period
     */
    private function getSalesByRegion(string $period): array
    {
        $dateCondition = $this->getDateCondition($period);
        
        return DB::table('orders')
            ->whereRaw($dateCondition)
            ->select(DB::raw('SUBSTRING(shipping_address, 1, 2) as region'), DB::raw('COUNT(*) as orders'), DB::raw('SUM(total_amount) as revenue'))
            ->groupBy('region')
            ->orderBy('revenue', 'desc')
            ->get()
            ->toArray();
    }

    /**
     * Get user growth for specific period
     */
    private function getUserGrowth(string $period): array
    {
        $dateCondition = $this->getDateCondition($period);
        
        return DB::table('users')
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as new_users'))
            ->whereRaw($dateCondition)
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->toArray();
    }

    /**
     * Get user activity for specific period
     */
    private function getUserActivity(string $period): array
    {
        $dateCondition = $this->getDateCondition($period);
        
        return DB::table('users')
            ->join('orders', 'users.id', '=', 'orders.user_id')
            ->whereRaw($dateCondition)
            ->select(DB::raw('DATE(orders.created_at) as date'), DB::raw('COUNT(DISTINCT users.id) as active_users'))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->toArray();
    }

    /**
     * Get user segments for specific period
     */
    private function getUserSegments(string $period): array
    {
        return [
            'new_customers' => DB::table('users')->where('created_at', '>=', now()->subDays(30))->count(),
            'returning_customers' => DB::table('users')->where('created_at', '<', now()->subDays(30))->count(),
            'high_value_customers' => DB::table('users')
                ->join('orders', 'users.id', '=', 'orders.user_id')
                ->groupBy('users.id')
                ->having(DB::raw('SUM(orders.total_amount)'), '>', 1000)
                ->count(),
            'inactive_customers' => DB::table('users')
                ->leftJoin('orders', 'users.id', '=', 'orders.user_id')
                ->whereNull('orders.id')
                ->count(),
        ];
    }

    /**
     * Get top customers for specific period
     */
    private function getTopCustomers(string $period): array
    {
        $dateCondition = $this->getDateCondition($period);
        
        return DB::table('users')
            ->join('orders', 'users.id', '=', 'orders.user_id')
            ->whereRaw($dateCondition)
            ->select('users.name', 'users.email', DB::raw('COUNT(orders.id) as total_orders'), DB::raw('SUM(orders.total_amount) as total_spent'))
            ->groupBy('users.id', 'users.name', 'users.email')
            ->orderBy('total_spent', 'desc')
            ->limit(10)
            ->get()
            ->toArray();
    }

    /**
     * Get user retention for specific period
     */
    private function getUserRetention(string $period): array
    {
        // Simplified retention calculation
        $totalUsers = DB::table('users')->count();
        $activeUsers = DB::table('users')
            ->join('orders', 'users.id', '=', 'orders.user_id')
            ->where('orders.created_at', '>=', now()->subDays(30))
            ->distinct('users.id')
            ->count();

        return [
            'total_users' => $totalUsers,
            'active_users' => $activeUsers,
            'retention_rate' => $totalUsers > 0 ? ($activeUsers / $totalUsers) * 100 : 0,
        ];
    }

    /**
     * Get product performance for specific period
     */
    private function getProductPerformance(string $period): array
    {
        $dateCondition = $this->getDateCondition($period);
        
        return DB::table('products')
            ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
            ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereRaw($dateCondition)
            ->select('products.name', 'products.price', 'products.stock_quantity', DB::raw('SUM(order_items.quantity) as total_sold'), DB::raw('SUM(order_items.quantity * order_items.price) as total_revenue'))
            ->groupBy('products.id', 'products.name', 'products.price', 'products.stock_quantity')
            ->orderBy('total_revenue', 'desc')
            ->limit(20)
            ->get()
            ->toArray();
    }

    /**
     * Get category performance for specific period
     */
    private function getCategoryPerformance(string $period): array
    {
        $dateCondition = $this->getDateCondition($period);
        
        return DB::table('categories')
            ->leftJoin('products', 'categories.id', '=', 'products.category_id')
            ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
            ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereRaw($dateCondition)
            ->select('categories.name', DB::raw('COUNT(DISTINCT products.id) as total_products'), DB::raw('SUM(order_items.quantity) as total_sold'), DB::raw('SUM(order_items.quantity * order_items.price) as total_revenue'))
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('total_revenue', 'desc')
            ->get()
            ->toArray();
    }

    /**
     * Get inventory analytics for specific period
     */
    private function getInventoryAnalytics(string $period): array
    {
        return [
            'total_products' => DB::table('products')->count(),
            'in_stock' => DB::table('products')->where('stock_quantity', '>', 0)->count(),
            'out_of_stock' => DB::table('products')->where('stock_quantity', '=', 0)->count(),
            'low_stock' => DB::table('products')->where('stock_quantity', '<=', 10)->count(),
            'total_inventory_value' => DB::table('products')->sum(DB::raw('price * stock_quantity')),
        ];
    }

    /**
     * Get product trends for specific period
     */
    private function getProductTrends(string $period): array
    {
        $dateCondition = $this->getDateCondition($period);
        
        return DB::table('products')
            ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
            ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereRaw($dateCondition)
            ->select(DB::raw('DATE(orders.created_at) as date'), DB::raw('COUNT(DISTINCT products.id) as products_sold'), DB::raw('SUM(order_items.quantity) as total_quantity'))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->toArray();
    }

    /**
     * Get low stock products
     */
    private function getLowStockProducts(): array
    {
        return DB::table('products')
            ->join('vendors', 'products.vendor_id', '=', 'vendors.id')
            ->where('products.stock_quantity', '<=', 10)
            ->select('products.name', 'products.stock_quantity', 'vendors.business_name')
            ->orderBy('products.stock_quantity', 'asc')
            ->limit(20)
            ->get()
            ->toArray();
    }

    /**
     * Get revenue data for specific period
     */
    private function getRevenueData(string $period): array
    {
        $dateCondition = $this->getDateCondition($period);
        
        return DB::table('orders')
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_amount) as revenue'))
            ->whereRaw($dateCondition)
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->toArray();
    }

    /**
     * Get revenue by source for specific period
     */
    private function getRevenueBySource(string $period): array
    {
        $dateCondition = $this->getDateCondition($period);
        
        return DB::table('orders')
            ->whereRaw($dateCondition)
            ->select('payment_method', DB::raw('SUM(total_amount) as revenue'))
            ->groupBy('payment_method')
            ->orderBy('revenue', 'desc')
            ->get()
            ->toArray();
    }

    /**
     * Get revenue by region for specific period
     */
    private function getRevenueByRegion(string $period): array
    {
        $dateCondition = $this->getDateCondition($period);
        
        return DB::table('orders')
            ->whereRaw($dateCondition)
            ->select(DB::raw('SUBSTRING(shipping_address, 1, 2) as region'), DB::raw('SUM(total_amount) as revenue'))
            ->groupBy('region')
            ->orderBy('revenue', 'desc')
            ->get()
            ->toArray();
    }

    /**
     * Get revenue trends for specific period
     */
    private function getRevenueTrends(string $period): array
    {
        $dateCondition = $this->getDateCondition($period);
        
        return DB::table('orders')
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_amount) as revenue'))
            ->whereRaw($dateCondition)
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->toArray();
    }

    /**
     * Get profit margins for specific period
     */
    private function getProfitMargins(string $period): array
    {
        // Simplified profit margin calculation
        $dateCondition = $this->getDateCondition($period);
        
        $revenue = DB::table('orders')
            ->whereRaw($dateCondition)
            ->sum('total_amount');
        
        $costs = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereRaw($dateCondition)
            ->sum(DB::raw('order_items.quantity * order_items.price * 0.7')); // Assuming 30% profit margin
        
        return [
            'revenue' => $revenue,
            'costs' => $costs,
            'profit' => $revenue - $costs,
            'margin' => $revenue > 0 ? (($revenue - $costs) / $revenue) * 100 : 0,
        ];
    }

    /**
     * Get revenue forecast
     */
    private function getRevenueForecast(): array
    {
        // Simplified forecast based on recent trends
        $recentRevenue = DB::table('orders')
            ->where('created_at', '>=', now()->subDays(30))
            ->sum('total_amount');
        
        $dailyAverage = $recentRevenue / 30;
        
        return [
            'next_7_days' => $dailyAverage * 7,
            'next_30_days' => $dailyAverage * 30,
            'next_90_days' => $dailyAverage * 90,
        ];
    }

    /**
     * Calculate conversion rate
     */
    private function calculateConversionRate(): float
    {
        $totalUsers = DB::table('users')->count();
        $usersWithOrders = DB::table('users')
            ->join('orders', 'users.id', '=', 'orders.user_id')
            ->distinct('users.id')
            ->count();
        
        return $totalUsers > 0 ? ($usersWithOrders / $totalUsers) * 100 : 0;
    }

    /**
     * Calculate customer satisfaction
     */
    private function calculateCustomerSatisfaction(): float
    {
        // Simplified satisfaction calculation based on order completion rate
        $totalOrders = DB::table('orders')->count();
        $completedOrders = DB::table('orders')->where('status', 'delivered')->count();
        
        return $totalOrders > 0 ? ($completedOrders / $totalOrders) * 100 : 0;
    }

    /**
     * Get date condition for period
     */
    private function getDateCondition(string $period): string
    {
        switch ($period) {
            case '7d':
                return "created_at >= '" . now()->subDays(7)->format('Y-m-d') . "'";
            case '30d':
                return "created_at >= '" . now()->subDays(30)->format('Y-m-d') . "'";
            case '90d':
                return "created_at >= '" . now()->subDays(90)->format('Y-m-d') . "'";
            case '1y':
                return "created_at >= '" . now()->subYear()->format('Y-m-d') . "'";
            default:
                return "created_at >= '" . now()->subDays(30)->format('Y-m-d') . "'";
        }
    }

    /**
     * Generate report data
     */
    private function generateReportData(string $reportType, string $startDate, string $endDate): array
    {
        switch ($reportType) {
            case 'sales_report':
                return $this->generateSalesReport($startDate, $endDate);
            case 'user_report':
                return $this->generateUserReport($startDate, $endDate);
            case 'product_report':
                return $this->generateProductReport($startDate, $endDate);
            case 'revenue_report':
                return $this->generateRevenueReport($startDate, $endDate);
            case 'inventory_report':
                return $this->generateInventoryReport($startDate, $endDate);
            case 'vendor_report':
                return $this->generateVendorReport($startDate, $endDate);
            default:
                throw new \Exception('Geçersiz rapor türü');
        }
    }

    /**
     * Generate sales report
     */
    private function generateSalesReport(string $startDate, string $endDate): array
    {
        return DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->select('orders.*', 'users.name as user_name', 'users.email as user_email')
            ->get()
            ->toArray();
    }

    /**
     * Generate user report
     */
    private function generateUserReport(string $startDate, string $endDate): array
    {
        return DB::table('users')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get()
            ->toArray();
    }

    /**
     * Generate product report
     */
    private function generateProductReport(string $startDate, string $endDate): array
    {
        return DB::table('products')
            ->join('vendors', 'products.vendor_id', '=', 'vendors.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->whereBetween('products.created_at', [$startDate, $endDate])
            ->select('products.*', 'vendors.business_name', 'categories.name as category_name')
            ->get()
            ->toArray();
    }

    /**
     * Generate revenue report
     */
    private function generateRevenueReport(string $startDate, string $endDate): array
    {
        return DB::table('orders')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_amount) as revenue'), DB::raw('COUNT(*) as orders'))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->toArray();
    }

    /**
     * Generate inventory report
     */
    private function generateInventoryReport(string $startDate, string $endDate): array
    {
        return DB::table('products')
            ->join('vendors', 'products.vendor_id', '=', 'vendors.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('products.*', 'vendors.business_name', 'categories.name as category_name')
            ->get()
            ->toArray();
    }

    /**
     * Generate vendor report
     */
    private function generateVendorReport(string $startDate, string $endDate): array
    {
        return DB::table('vendors')
            ->join('users', 'vendors.user_id', '=', 'users.id')
            ->whereBetween('vendors.created_at', [$startDate, $endDate])
            ->select('vendors.*', 'users.name as user_name', 'users.email as user_email')
            ->get()
            ->toArray();
    }

    /**
     * Export to CSV
     */
    private function exportToCsv(array $data, string $reportType): \Illuminate\Http\Response
    {
        $filename = $reportType . '_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($data) {
            $file = fopen('php://output', 'w');
            
            if (!empty($data)) {
                // CSV headers
                fputcsv($file, array_keys((array)$data[0]));
                
                // CSV data
                foreach ($data as $row) {
                    fputcsv($file, (array)$row);
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export to PDF
     */
    private function exportToPdf(array $data, string $reportType): \Illuminate\Http\Response
    {
        // Simplified PDF export
        $filename = $reportType . '_' . date('Y-m-d_H-i-s') . '.pdf';
        
        return response()->json([
            'success' => true,
            'message' => 'PDF export functionality will be implemented with a PDF library like TCPDF or DomPDF.',
            'data' => $data,
        ]);
    }
}
