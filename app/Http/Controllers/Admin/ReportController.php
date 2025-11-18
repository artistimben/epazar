<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReportController extends Controller
{
    /**
     * Satış raporları dashboard
     */
    public function index(Request $request)
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        try {
            // Tarih aralığı (varsayılan: son 30 gün)
            $dateFrom = $request->input('date_from', now()->subDays(30)->format('Y-m-d'));
            $dateTo = $request->input('date_to', now()->format('Y-m-d'));

            // Toplam satış
            $totalSales = DB::connection('orders_db')->table('orders')
                ->whereDate('created_at', '>=', $dateFrom)
                ->whereDate('created_at', '<=', $dateTo)
                ->whereIn('status', ['delivered', 'shipped'])
                ->sum('total_amount');

            // Toplam sipariş sayısı
            $totalOrders = DB::connection('orders_db')->table('orders')
                ->whereDate('created_at', '>=', $dateFrom)
                ->whereDate('created_at', '<=', $dateTo)
                ->count();

            // Ortalama sepet değeri
            $averageOrderValue = $totalOrders > 0 ? $totalSales / $totalOrders : 0;

            // Toplam iade
            $totalRefunds = DB::connection('orders_db')->table('returns')
                ->whereDate('created_at', '>=', $dateFrom)
                ->whereDate('created_at', '<=', $dateTo)
                ->where('status', 'refunded')
                ->sum('refunded_amount');

            // Günlük satışlar (grafik için)
            $dailySales = DB::connection('orders_db')->table('orders')
                ->select(
                    DB::raw('DATE(created_at) as date'),
                    DB::raw('SUM(total_amount) as total'),
                    DB::raw('COUNT(*) as count')
                )
                ->whereDate('created_at', '>=', $dateFrom)
                ->whereDate('created_at', '<=', $dateTo)
                ->whereIn('status', ['delivered', 'shipped'])
                ->groupBy('date')
                ->orderBy('date', 'asc')
                ->get();

            // En çok satan ürünler
            $topProducts = DB::connection('orders_db')->table('order_items')
                ->select(
                    'product_name',
                    'product_id',
                    DB::raw('SUM(quantity) as total_quantity'),
                    DB::raw('SUM(total) as total_revenue')
                )
                ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
                ->whereDate('orders.created_at', '>=', $dateFrom)
                ->whereDate('orders.created_at', '<=', $dateTo)
                ->whereIn('orders.status', ['delivered', 'shipped'])
                ->groupBy('product_id', 'product_name')
                ->orderByDesc('total_quantity')
                ->limit(10)
                ->get();

            // En çok satan satıcılar
            $topVendors = DB::connection('orders_db')->table('order_items')
                ->select(
                    'vendor_id',
                    DB::raw('COUNT(DISTINCT order_id) as order_count'),
                    DB::raw('SUM(total) as total_revenue')
                )
                ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
                ->whereDate('orders.created_at', '>=', $dateFrom)
                ->whereDate('orders.created_at', '<=', $dateTo)
                ->whereIn('orders.status', ['delivered', 'shipped'])
                ->groupBy('vendor_id')
                ->orderByDesc('total_revenue')
                ->limit(10)
                ->get();

            // Ödeme yöntemleri dağılımı
            $paymentMethods = DB::connection('orders_db')->table('orders')
                ->select(
                    'payment_method',
                    DB::raw('COUNT(*) as count'),
                    DB::raw('SUM(total_amount) as total')
                )
                ->whereDate('created_at', '>=', $dateFrom)
                ->whereDate('created_at', '<=', $dateTo)
                ->whereIn('status', ['delivered', 'shipped'])
                ->groupBy('payment_method')
                ->get();

            // Sipariş durumları
            $orderStatuses = DB::connection('orders_db')->table('orders')
                ->select(
                    'status',
                    DB::raw('COUNT(*) as count')
                )
                ->whereDate('created_at', '>=', $dateFrom)
                ->whereDate('created_at', '<=', $dateTo)
                ->groupBy('status')
                ->get();

            return view('admin.reports.index', compact(
                'totalSales',
                'totalOrders',
                'averageOrderValue',
                'totalRefunds',
                'dailySales',
                'topProducts',
                'topVendors',
                'paymentMethods',
                'orderStatuses',
                'dateFrom',
                'dateTo'
            ));

        } catch (\Exception $e) {
            Log::error('Admin reports index error: ' . $e->getMessage());
            return back()->with('error', 'Raporlar yüklenirken hata oluştu.');
        }
    }

    /**
     * Satıcı bazlı rapor
     */
    public function vendorReport(Request $request, $vendorId)
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        try {
            $dateFrom = $request->input('date_from', now()->subDays(30)->format('Y-m-d'));
            $dateTo = $request->input('date_to', now()->format('Y-m-d'));

            // Satıcı bilgileri
            $vendor = DB::connection('products_db')->table('vendors')
                ->leftJoin('users_db.users', 'vendors.user_id', '=', 'users.id')
                ->select('vendors.*', 'users.name as user_name', 'users.email')
                ->where('vendors.id', $vendorId)
                ->first();

            if (!$vendor) {
                return back()->with('error', 'Satıcı bulunamadı.');
            }

            // Satıcının toplam satışı
            $totalSales = DB::connection('orders_db')->table('order_items')
                ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
                ->whereDate('orders.created_at', '>=', $dateFrom)
                ->whereDate('orders.created_at', '<=', $dateTo)
                ->where('order_items.vendor_id', $vendorId)
                ->whereIn('orders.status', ['delivered', 'shipped'])
                ->sum('order_items.total');

            // Toplam sipariş sayısı
            $totalOrders = DB::connection('orders_db')->table('order_items')
                ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
                ->whereDate('orders.created_at', '>=', $dateFrom)
                ->whereDate('orders.created_at', '<=', $dateTo)
                ->where('order_items.vendor_id', $vendorId)
                ->whereIn('orders.status', ['delivered', 'shipped'])
                ->distinct('order_items.order_id')
                ->count('order_items.order_id');

            // Satıcının ürünleri
            $vendorProducts = DB::connection('orders_db')->table('order_items')
                ->select(
                    'product_name',
                    'product_id',
                    DB::raw('SUM(quantity) as total_quantity'),
                    DB::raw('SUM(total) as total_revenue')
                )
                ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
                ->whereDate('orders.created_at', '>=', $dateFrom)
                ->whereDate('orders.created_at', '<=', $dateTo)
                ->where('order_items.vendor_id', $vendorId)
                ->whereIn('orders.status', ['delivered', 'shipped'])
                ->groupBy('product_id', 'product_name')
                ->orderByDesc('total_revenue')
                ->limit(20)
                ->get();

            return view('admin.reports.vendor', compact(
                'vendor',
                'totalSales',
                'totalOrders',
                'vendorProducts',
                'dateFrom',
                'dateTo'
            ));

        } catch (\Exception $e) {
            Log::error('Admin vendor report error: ' . $e->getMessage());
            return back()->with('error', 'Satıcı raporu yüklenirken hata oluştu.');
        }
    }
}

