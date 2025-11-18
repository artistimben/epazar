<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    /**
     * Get current vendor ID
     */
    private function getVendorId()
    {
        $vendor = DB::connection('products_db')->table('vendors')
            ->where('user_id', Auth::id())
            ->first();
        
        return $vendor ? $vendor->id : null;
    }

    /**
     * Satıcının siparişleri
     */
    public function index(Request $request)
    {
        try {
            $vendorId = $this->getVendorId();
            
            if (!$vendorId) {
                return redirect()->route('vendor.dashboard')->with('error', 'Satıcı bulunamadı.');
            }

            // Satıcıya ait sipariş kalemlerini getir (her kalem için ayrı satır)
            $query = DB::connection('orders_db')->table('order_items')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->leftJoin('products_db.products', 'order_items.product_id', '=', 'products.id')
                ->select(
                    'order_items.id as order_item_id',
                    'orders.id as order_id',
                    'orders.order_number',
                    'orders.user_id as customer_id',
                    'orders.status as order_status',
                    'orders.payment_status',
                    'orders.created_at',
                    'order_items.product_name',
                    'order_items.quantity',
                    'order_items.unit_price as item_price',
                    'order_items.total_price',
                    'order_items.status',
                    'order_items.shipping_status',
                    'order_items.tracking_number',
                    'order_items.carrier_id',
                    'order_items.shipping_cost'
                )
                ->where('order_items.vendor_id', $vendorId);

            // Arama
            if ($request->has('search') && $request->search) {
                $query->where(function($q) use ($request) {
                    $q->where('orders.order_number', 'LIKE', "%{$request->search}%")
                      ->orWhere('order_items.product_name', 'LIKE', "%{$request->search}%");
                });
            }

            // Tab filtering
            if ($request->has('tab')) {
                if ($request->tab === 'new') {
                    $query->where('order_items.status', 'pending')
                          ->where('order_items.shipping_status', 'preparing');
                } elseif ($request->tab === 'processing') {
                    $query->where('order_items.status', 'processing')
                          ->whereNotIn('order_items.shipping_status', ['delivered', 'cancelled']);
                } elseif ($request->tab === 'in_transit') {
                    $query->whereIn('order_items.shipping_status', ['shipped', 'in_transit', 'out_for_delivery']);
                } elseif ($request->tab === 'delivered') {
                    $query->where('order_items.shipping_status', 'delivered');
                } elseif ($request->tab === 'reshipments') {
                    $query->where('order_items.shipping_status', 'returned');
                } elseif ($request->tab === 'pending') {
                    $query->where('order_items.status', 'pending');
                }
            }

            // Durum filtreleme (sipariş kalemi durumuna göre)
            if ($request->has('status') && $request->status) {
                $query->where('order_items.status', $request->status);
            }
            
            // Kargo durumu filtreleme
            if ($request->has('shipping_status') && $request->shipping_status) {
                $query->where('order_items.shipping_status', $request->shipping_status);
            }

            // Additional filters
            if ($request->has('customer_name') && $request->customer_name) {
                $customerIds = DB::connection('users_db')->table('users')
                    ->where('name', 'LIKE', "%{$request->customer_name}%")
                    ->pluck('id');
                $query->whereIn('orders.user_id', $customerIds);
            }

            if ($request->has('package_no') && $request->package_no) {
                // Package number filtering - assuming it's stored somewhere
                $query->where('order_items.tracking_number', 'LIKE', "%{$request->package_no}%");
            }

            if ($request->has('product_name') && $request->product_name) {
                $query->where('order_items.product_name', 'LIKE', "%{$request->product_name}%");
            }

            if ($request->has('barcode') && $request->barcode) {
                $query->join('products_db.products', 'order_items.product_id', '=', 'products.id')
                      ->where('products.barcode', 'LIKE', "%{$request->barcode}%");
            }

            if ($request->has('tracking_code') && $request->tracking_code) {
                $query->where('order_items.tracking_number', 'LIKE', "%{$request->tracking_code}%");
            }

            // Tarih filtreleme
            if ($request->has('date_from') && $request->date_from) {
                $query->whereDate('orders.created_at', '>=', $request->date_from);
            }
            if ($request->has('date_to') && $request->date_to) {
                $query->whereDate('orders.created_at', '<=', $request->date_to);
            }

            $orderItems = $query->orderBy('orders.created_at', 'desc')
                ->orderBy('order_items.id')
                ->get();
            
            // Get customer names for orders
            $customerIds = $orderItems->pluck('customer_id')->unique()->filter();
            $customersData = [];
            if ($customerIds->isNotEmpty()) {
                $customersData = DB::connection('users_db')
                    ->table('users')
                    ->whereIn('id', $customerIds)
                    ->select('id', 'name', 'email')
                    ->get()
                    ->keyBy('id');
                
                foreach ($orderItems as $item) {
                    if (isset($item->customer_id) && isset($customersData[$item->customer_id])) {
                        $item->customer_name = $customersData[$item->customer_id]->name;
                        $item->customer_email = $customersData[$item->customer_id]->email;
                    } else {
                        $item->customer_name = 'Bilinmiyor';
                        $item->customer_email = null;
                    }
                }
            } else {
                foreach ($orderItems as $item) {
                    $item->customer_name = 'Bilinmiyor';
                    $item->customer_email = null;
                }
            }
            
            // Sipariş kalemlerini sipariş numarasına göre grupla
            $groupedOrders = $orderItems->groupBy('order_id');
            
            // Her sipariş için toplam tutarı hesapla
            $ordersSummary = [];
            foreach ($groupedOrders as $orderId => $items) {
                $firstItem = $items->first();
                $ordersSummary[$orderId] = [
                    'order_id' => $orderId,
                    'order_number' => $firstItem->order_number,
                    'customer_name' => $firstItem->customer_name,
                    'customer_email' => $firstItem->customer_email,
                    'order_status' => $firstItem->order_status,
                    'payment_status' => $firstItem->payment_status,
                    'created_at' => $firstItem->created_at,
                    'items' => $items,
                    'total_amount' => $items->sum('total_price'),
                    'total_quantity' => $items->sum('quantity'),
                    'item_count' => $items->count(),
                ];
            }
            
            // Pagination için sipariş ID'lerini al
            $orderIds = collect($ordersSummary)->keys();
            $perPage = $request->get('per_page', 20);
            $currentPage = $request->get('page', 1);
            $offset = ($currentPage - 1) * $perPage;
            $paginatedOrderIds = $orderIds->slice($offset, $perPage)->values();
            
            // Paginated orders
            $paginatedOrders = collect($ordersSummary)->only($paginatedOrderIds)->values();
            
            // Paginator oluştur
            $orders = new \Illuminate\Pagination\LengthAwarePaginator(
                $paginatedOrders,
                $orderIds->count(),
                $perPage,
                $currentPage,
                ['path' => $request->url(), 'query' => $request->query()]
            );
            
            $orders->appends($request->query());

            // İstatistikler
            try {
                $baseQuery = DB::connection('orders_db')->table('order_items')
                    ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
                    ->where('order_items.vendor_id', $vendorId);

                $stats = [
                    'total_orders' => (clone $baseQuery)->distinct()->count('order_items.order_id'),
                    'total_revenue' => (clone $baseQuery)
                        ->whereIn('orders.status', ['delivered', 'shipped'])
                        ->sum('order_items.total_price'),
                    'pending' => (clone $baseQuery)
                        ->where('orders.status', 'pending')
                        ->distinct()
                        ->count('order_items.order_id'),
                    'processing' => (clone $baseQuery)
                        ->where('orders.status', 'processing')
                        ->distinct()
                        ->count('order_items.order_id'),
                ];

                // Tab istatistikleri (paket bazında)
                $tabStats = [
                    'all' => (clone $baseQuery)->distinct()->count('order_items.id'),
                    'new' => (clone $baseQuery)
                        ->where('order_items.status', 'pending')
                        ->where('order_items.shipping_status', 'preparing')
                        ->count('order_items.id'),
                    'processing' => (clone $baseQuery)
                        ->where('order_items.status', 'processing')
                        ->whereNotIn('order_items.shipping_status', ['delivered', 'cancelled'])
                        ->count('order_items.id'),
                    'in_transit' => (clone $baseQuery)
                        ->whereIn('order_items.shipping_status', ['shipped', 'in_transit', 'out_for_delivery'])
                        ->count('order_items.id'),
                    'delivered' => (clone $baseQuery)
                        ->where('order_items.shipping_status', 'delivered')
                        ->count('order_items.id'),
                    'reshipments' => (clone $baseQuery)
                        ->where('order_items.shipping_status', 'returned')
                        ->count('order_items.id'),
                    'pending' => (clone $baseQuery)
                        ->where('order_items.status', 'pending')
                        ->count('order_items.id'),
                ];

                // Geciken siparişler (3 günden fazla bekleyen)
                $delayedStats = [
                    'new' => (clone $baseQuery)
                        ->where('order_items.status', 'pending')
                        ->where('order_items.shipping_status', 'preparing')
                        ->whereDate('orders.created_at', '<=', now()->subDays(3))
                        ->count('order_items.id'),
                    'processing' => (clone $baseQuery)
                        ->where('order_items.status', 'processing')
                        ->whereNotIn('order_items.shipping_status', ['delivered', 'cancelled'])
                        ->whereDate('orders.created_at', '<=', now()->subDays(3))
                        ->count('order_items.id'),
                ];

                // Bugün kargolanması gereken siparişler
                $todayToShip = (clone $baseQuery)
                    ->whereIn('order_items.status', ['pending', 'processing'])
                    ->whereNotIn('order_items.shipping_status', ['shipped', 'delivered', 'cancelled'])
                    ->whereDate('orders.created_at', '<=', now()->subDays(2))
                    ->count('order_items.id');

            } catch (\Exception $e) {
                Log::error('Vendor orders stats error: ' . $e->getMessage());
                $stats = [
                    'total_orders' => 0,
                    'total_revenue' => 0,
                    'pending' => 0,
                    'processing' => 0,
                ];
                $tabStats = [
                    'all' => 0, 'new' => 0, 'processing' => 0, 'in_transit' => 0,
                    'delivered' => 0, 'reshipments' => 0, 'pending' => 0,
                ];
                $delayedStats = ['new' => 0, 'processing' => 0];
                $todayToShip = 0;
            }

            return view('vendor.orders.index', compact('orders', 'stats', 'tabStats', 'delayedStats', 'todayToShip'));

        } catch (\Exception $e) {
            Log::error('Vendor orders index error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            
            // Eğer back() çalışmazsa dashboard'a yönlendir
            try {
                return back()->with('error', 'Siparişler yüklenirken hata oluştu: ' . $e->getMessage());
            } catch (\Exception $backError) {
                return redirect()->route('vendor.dashboard')->with('error', 'Siparişler yüklenirken hata oluştu.');
            }
        }
    }

    /**
     * Sipariş detayı
     */
    public function show($orderId)
    {
        try {
            $vendorId = $this->getVendorId();
            
            if (!$vendorId) {
                return redirect()->route('vendor.dashboard')->with('error', 'Satıcı bulunamadı.');
            }

            // Sipariş bilgileri
            $order = DB::connection('orders_db')->table('orders')
                ->where('id', $orderId)
                ->first();

            if (!$order) {
                return redirect()->route('vendor.orders.index')->with('error', 'Sipariş bulunamadı.');
            }

            // Satıcıya ait sipariş kalemleri
            $orderItems = DB::connection('orders_db')->table('order_items')
                ->where('order_id', $orderId)
                ->where('vendor_id', $vendorId)
                ->get();

            if ($orderItems->isEmpty()) {
                return redirect()->route('vendor.orders.index')->with('error', 'Bu siparişte size ait ürün bulunmuyor.');
            }

            return view('vendor.orders.show', compact('order', 'orderItems'));

        } catch (\Exception $e) {
            Log::error('Vendor order show error: ' . $e->getMessage());
            return back()->with('error', 'Sipariş detayı yüklenirken hata oluştu.');
        }
    }

    /**
     * Sipariş kalemi durumunu güncelle
     */
    public function updateStatus(Request $request, $orderItemId)
    {
        try {
            $vendorId = $this->getVendorId();
            
            if (!$vendorId) {
                return response()->json(['success' => false, 'message' => 'Satıcı bulunamadı.'], 403);
            }

            $request->validate([
                'status' => 'nullable|in:pending,processing,shipped,delivered,cancelled',
                'shipping_status' => 'nullable|in:preparing,ready,shipped,in_transit,out_for_delivery,delivered,returned,cancelled',
                'tracking_number' => 'nullable|string|max:100',
            ]);

            // Sipariş kaleminin bu satıcıya ait olduğunu kontrol et
            $orderItem = DB::connection('orders_db')->table('order_items')
                ->where('id', $orderItemId)
                ->where('vendor_id', $vendorId)
                ->first();

            if (!$orderItem) {
                return response()->json(['success' => false, 'message' => 'Bu sipariş kalemi size ait değil.'], 404);
            }

            // Güncelleme verileri
            $updateData = [
                'updated_at' => now(),
            ];

            // Sipariş kalemi durumu güncelle
            if ($request->has('status')) {
                $updateData['status'] = $request->status;
            }

            // Kargo durumu güncelle
            if ($request->has('shipping_status')) {
                $updateData['shipping_status'] = $request->shipping_status;
                
                // Kargo durumuna göre sipariş durumunu otomatik senkronize et
                // Eğer status manuel olarak güncellenmemişse, shipping_status'e göre ayarla
                if (!$request->has('status')) {
                    $newStatus = match($request->shipping_status) {
                        'delivered' => 'delivered',  // Teslim edildi
                        'shipped', 'in_transit', 'out_for_delivery' => 'shipped',  // Kargoda
                        'preparing', 'ready' => 'processing',  // İşleniyor
                        'cancelled' => 'cancelled',  // İptal edildi
                        'returned' => 'processing',  // İade - işleme alındı
                        default => $orderItem->status  // Mevcut durumu koru
                    };
                    $updateData['status'] = $newStatus;
                }
            }

            // Takip numarası güncelle
            if ($request->has('tracking_number')) {
                $updateData['tracking_number'] = $request->tracking_number;
            }

            // Sipariş kalemi durumunu güncelle
            DB::connection('orders_db')->table('order_items')
                ->where('id', $orderItemId)
                ->where('vendor_id', $vendorId)
                ->update($updateData);

            // Sipariş genel durumunu sipariş kalemlerinin durumlarına göre hesapla
            $orderItems = DB::connection('orders_db')->table('order_items')
                ->where('order_id', $orderItem->order_id)
                ->get();

            $orderStatus = $this->calculateOrderStatus($orderItems);

            // Sipariş genel durumunu güncelle
            DB::connection('orders_db')->table('orders')
                ->where('id', $orderItem->order_id)
                ->update([
                    'status' => $orderStatus,
                    'updated_at' => now(),
                ]);

            $statusMessages = [
                'pending' => 'Beklemede',
                'processing' => 'İşleniyor',
                'shipped' => 'Kargoya verildi',
                'delivered' => 'Teslim edildi',
                'cancelled' => 'İptal edildi'
            ];

            $shippingStatusMessages = [
                'preparing' => 'Kargo hazırlanıyor',
                'ready' => 'Sipariş alındı',
                'shipped' => 'Kargolanıyor',
                'in_transit' => 'Yola çıktı',
                'out_for_delivery' => 'Dağıtıma çıktı',
                'delivered' => 'Teslim edildi',
                'returned' => 'İade edildi',
                'cancelled' => 'İptal edildi'
            ];

            $message = '';
            if ($request->has('status')) {
                $message = 'Sipariş kalemi durumu "' . ($statusMessages[$request->status] ?? $request->status) . '" olarak güncellendi.';
            }
            if ($request->has('shipping_status')) {
                $message .= ($message ? ' ' : '') . 'Kargo durumu: "' . ($shippingStatusMessages[$request->shipping_status] ?? $request->shipping_status) . '"';
            }
            if ($request->has('tracking_number') && $request->tracking_number) {
                $message .= ($message ? ' ' : '') . 'Takip numarası: ' . $request->tracking_number;
            }

            return response()->json([
                'success' => true,
                'message' => $message ?: 'Güncelleme başarılı.',
            ]);

        } catch (\Exception $e) {
            Log::error('Vendor update order item status error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'İşlem sırasında hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Sipariş genel durumunu sipariş kalemlerinin durumlarına göre hesapla
     */
    private function calculateOrderStatus($orderItems)
    {
        if ($orderItems->isEmpty()) {
            return 'pending';
        }

        $statuses = $orderItems->pluck('status')->toArray();
        
        // Tüm kalemler teslim edildiyse
        if (count(array_unique($statuses)) === 1 && $statuses[0] === 'delivered') {
            return 'delivered';
        }
        
        // Tüm kalemler iptal edildiyse
        if (count(array_unique($statuses)) === 1 && $statuses[0] === 'cancelled') {
            return 'cancelled';
        }
        
        // Herhangi biri iptal edildiyse ama hepsi değilse
        if (in_array('cancelled', $statuses) && !in_array('delivered', $statuses)) {
            return 'processing';
        }
        
        // Herhangi biri kargoda ise
        if (in_array('shipped', $statuses)) {
            return 'shipped';
        }
        
        // Herhangi biri işleniyor ise
        if (in_array('processing', $statuses)) {
            return 'processing';
        }
        
        // Varsayılan olarak beklemede
        return 'pending';
    }

    /**
     * Sipariş kalemini hazırlandı olarak işaretle
     */
    public function markAsProcessing(Request $request, $orderItemId)
    {
        try {
            $vendorId = $this->getVendorId();
            
            if (!$vendorId) {
                return response()->json(['success' => false, 'message' => 'Satıcı bulunamadı.'], 403);
            }

            $orderItem = DB::connection('orders_db')->table('order_items')
                ->where('id', $orderItemId)
                ->where('vendor_id', $vendorId)
                ->first();

            if (!$orderItem) {
                return response()->json(['success' => false, 'message' => 'Sipariş kalemi bulunamadı.'], 404);
            }

            DB::connection('orders_db')->table('order_items')
                ->where('id', $orderItemId)
                ->update([
                    'status' => 'processing',
                    'updated_at' => now(),
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Ürün hazırlanıyor olarak işaretlendi.',
            ]);

        } catch (\Exception $e) {
            Log::error('Vendor mark as processing error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'İşlem sırasında hata oluştu.'
            ], 500);
        }
    }
}

