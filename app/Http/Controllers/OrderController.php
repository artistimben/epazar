<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

/**
 * Order Controller - Sipariş Yönetim Sistemi
 * 
 * Features:
 * - Order creation
 * - Order tracking
 * - Order status management
 * - Payment processing
 * - Shipping management
 * - Order analytics
 */
class OrderController extends Controller
{
    /**
     * Display order listing
     */
    public function index(Request $request): View
    {
        $query = DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->select('orders.*', 'users.name as user_name', 'users.email as user_email');

        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('orders.order_number', 'LIKE', "%{$request->search}%")
                  ->orWhere('users.name', 'LIKE', "%{$request->search}%")
                  ->orWhere('users.email', 'LIKE', "%{$request->search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('orders.status', $request->status);
        }

        // Filter by date range
        if ($request->has('date_from') && $request->date_from) {
            $query->where('orders.created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->where('orders.created_at', '<=', $request->date_to);
        }

        $orders = $query->orderBy('orders.created_at', 'desc')
                       ->paginate(20);

        return view('orders.index', compact('orders'));
    }

    /**
     * Display single order
     */
    public function show($id): View
    {
        $order = DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->where('orders.id', $id)
            ->select('orders.*', 'users.name as user_name', 'users.email as user_email', 'users.phone as user_phone')
            ->first();

        if (!$order) {
            abort(404, 'Sipariş bulunamadı');
        }

        $orderItems = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('vendors', 'order_items.vendor_id', '=', 'vendors.id')
            ->where('order_items.order_id', $id)
            ->select('order_items.*', 'products.name as product_name', 'products.main_image', 'vendors.business_name')
            ->get();

        return view('orders.show', compact('order', 'orderItems'));
    }

    /**
     * Create new order
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'shipping_address' => 'required|string',
            'billing_address' => 'required|string',
            'payment_method' => 'required|string',
        ]);

        try {
            DB::beginTransaction();

            // Generate order number
            $orderNumber = 'ORD-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

            // Calculate total amount
            $totalAmount = 0;
            $orderItems = [];

            foreach ($request->items as $item) {
                $product = DB::table('products')->where('id', $item['product_id'])->first();
                
                if (!$product) {
                    throw new \Exception('Ürün bulunamadı: ' . $item['product_id']);
                }

                if ($product->stock_quantity < $item['quantity']) {
                    throw new \Exception('Yetersiz stok: ' . $product->name);
                }

                $itemTotal = $product->price * $item['quantity'];
                $totalAmount += $itemTotal;

                $orderItems[] = [
                    'product_id' => $item['product_id'],
                    'vendor_id' => $product->vendor_id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'total' => $itemTotal,
                ];
            }

            // Create order
            $orderId = DB::table('orders')->insertGetId([
                'user_id' => Auth::id(),
                'order_number' => $orderNumber,
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'shipping_address' => $request->shipping_address,
                'billing_address' => $request->billing_address,
                'payment_method' => $request->payment_method,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Create order items
            foreach ($orderItems as $item) {
                $item['order_id'] = $orderId;
                $item['created_at'] = now();
                $item['updated_at'] = now();
                
                DB::table('order_items')->insert($item);

                // Update product stock
                DB::table('products')
                    ->where('id', $item['product_id'])
                    ->decrement('stock_quantity', $item['quantity']);

                // Update product sales count
                DB::table('products')
                    ->where('id', $item['product_id'])
                    ->increment('sales_count', $item['quantity']);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Sipariş başarıyla oluşturuldu.',
                'order_id' => $orderId,
                'order_number' => $orderNumber,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Sipariş oluşturulurken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update order status
     */
    public function updateStatus(Request $request, $id): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
            'notes' => 'nullable|string',
        ]);

        $order = DB::table('orders')->where('id', $id)->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Sipariş bulunamadı.',
            ], 404);
        }

        DB::table('orders')
            ->where('id', $id)
            ->update([
                'status' => $request->status,
                'updated_at' => now(),
            ]);

        // Log status change
        DB::table('order_status_logs')->insert([
            'order_id' => $id,
            'status' => $request->status,
            'notes' => $request->notes,
            'created_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Sipariş durumu güncellendi.',
        ]);
    }

    /**
     * Cancel order
     */
    public function cancel($id): JsonResponse
    {
        $order = DB::table('orders')->where('id', $id)->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Sipariş bulunamadı.',
            ], 404);
        }

        if ($order->status === 'cancelled') {
            return response()->json([
                'success' => false,
                'message' => 'Sipariş zaten iptal edilmiş.',
            ], 400);
        }

        if (in_array($order->status, ['shipped', 'delivered'])) {
            return response()->json([
                'success' => false,
                'message' => 'Kargoya verilmiş veya teslim edilmiş siparişler iptal edilemez.',
            ], 400);
        }

        try {
            DB::beginTransaction();

            // Update order status
            DB::table('orders')
                ->where('id', $id)
                ->update([
                    'status' => 'cancelled',
                    'updated_at' => now(),
                ]);

            // Restore product stock
            $orderItems = DB::table('order_items')->where('order_id', $id)->get();
            
            foreach ($orderItems as $item) {
                DB::table('products')
                    ->where('id', $item->product_id)
                    ->increment('stock_quantity', $item->quantity);

                DB::table('products')
                    ->where('id', $item->product_id)
                    ->decrement('sales_count', $item->quantity);
            }

            // Log status change
            DB::table('order_status_logs')->insert([
                'order_id' => $id,
                'status' => 'cancelled',
                'notes' => 'Sipariş iptal edildi.',
                'created_at' => now(),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Sipariş başarıyla iptal edildi.',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Sipariş iptal edilirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Track order
     */
    public function track($orderNumber): View
    {
        $order = DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->where('orders.order_number', $orderNumber)
            ->select('orders.*', 'users.name as user_name')
            ->first();

        if (!$order) {
            abort(404, 'Sipariş bulunamadı');
        }

        $orderItems = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('vendors', 'order_items.vendor_id', '=', 'vendors.id')
            ->where('order_items.order_id', $order->id)
            ->select('order_items.*', 'products.name as product_name', 'products.main_image', 'vendors.business_name')
            ->get();

        $statusLogs = DB::table('order_status_logs')
            ->where('order_id', $order->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('orders.track', compact('order', 'orderItems', 'statusLogs'));
    }

    /**
     * Order analytics
     */
    public function analytics(): View
    {
        $cacheKey = 'order_analytics';
        
        $analytics = Cache::remember($cacheKey, 600, function () {
            // Order statistics
            $orderStats = [
                'total_orders' => DB::table('orders')->count(),
                'pending_orders' => DB::table('orders')->where('status', 'pending')->count(),
                'processing_orders' => DB::table('orders')->where('status', 'processing')->count(),
                'shipped_orders' => DB::table('orders')->where('status', 'shipped')->count(),
                'delivered_orders' => DB::table('orders')->where('status', 'delivered')->count(),
                'cancelled_orders' => DB::table('orders')->where('status', 'cancelled')->count(),
            ];

            // Revenue statistics
            $revenueStats = [
                'total_revenue' => DB::table('orders')->sum('total_amount'),
                'monthly_revenue' => DB::table('orders')
                    ->where('created_at', '>=', now()->startOfMonth())
                    ->sum('total_amount'),
                'daily_revenue' => DB::table('orders')
                    ->where('created_at', '>=', now()->startOfDay())
                    ->sum('total_amount'),
            ];

            // Order trends
            $orderTrends = DB::table('orders')
                ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as count'), DB::raw('SUM(total_amount) as revenue'))
                ->where('created_at', '>=', now()->subDays(30))
                ->groupBy('date')
                ->orderBy('date')
                ->get();

            // Top customers
            $topCustomers = DB::table('orders')
                ->join('users', 'orders.user_id', '=', 'users.id')
                ->select('users.name', 'users.email', DB::raw('COUNT(orders.id) as order_count'), DB::raw('SUM(orders.total_amount) as total_spent'))
                ->groupBy('users.id', 'users.name', 'users.email')
                ->orderBy('total_spent', 'desc')
                ->limit(10)
                ->get();

            return [
                'orderStats' => $orderStats,
                'revenueStats' => $revenueStats,
                'orderTrends' => $orderTrends,
                'topCustomers' => $topCustomers,
            ];
        });

        return view('orders.analytics', compact('analytics'));
    }

    /**
     * Export orders
     */
    public function export(Request $request)
    {
        $query = DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->select('orders.*', 'users.name as user_name', 'users.email as user_email');

        // Apply filters
        if ($request->has('status') && $request->status) {
            $query->where('orders.status', $request->status);
        }

        if ($request->has('date_from') && $request->date_from) {
            $query->where('orders.created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->where('orders.created_at', '<=', $request->date_to);
        }

        $orders = $query->orderBy('orders.created_at', 'desc')->get();

        // Generate CSV
        $filename = 'orders_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($orders) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'Sipariş No',
                'Müşteri Adı',
                'Müşteri E-posta',
                'Toplam Tutar',
                'Durum',
                'Ödeme Yöntemi',
                'Oluşturma Tarihi',
            ]);

            // CSV data
            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->order_number,
                    $order->user_name,
                    $order->user_email,
                    $order->total_amount,
                    $order->status,
                    $order->payment_method,
                    $order->created_at,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
