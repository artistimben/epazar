<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    /**
     * Sipariş listesi
     */
    public function index(Request $request)
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        try {
            $query = DB::connection('orders_db')->table('orders');

            // Arama
            if ($request->has('search') && $request->search) {
                $searchTerm = $request->search;
                
                // Önce müşteri adı veya email'e göre user_id'leri bul
                $matchingUserIds = DB::connection('users_db')
                    ->table('users')
                    ->where('name', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('email', 'LIKE', "%{$searchTerm}%")
                    ->pluck('id');
                
                $query->where(function($q) use ($request, $matchingUserIds) {
                    $q->where('order_number', 'LIKE', "%{$request->search}%");
                    
                    // Eğer müşteri adı/email ile eşleşen kullanıcılar varsa, onların siparişlerini de dahil et
                    if ($matchingUserIds->isNotEmpty()) {
                        $q->orWhereIn('user_id', $matchingUserIds);
                    }
                });
            }

            // Durum filtreleme
            if ($request->has('status') && $request->status) {
                $query->where('status', $request->status);
            }

            // Ödeme durumu filtreleme
            if ($request->has('payment_status') && $request->payment_status) {
                $query->where('payment_status', $request->payment_status);
            }

            // Tarih filtreleme
            if ($request->has('date_from') && $request->date_from) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }
            if ($request->has('date_to') && $request->date_to) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }

            $orders = $query->orderBy('created_at', 'desc')->paginate(20);

            // Müşteri bilgilerini users_db'den çek ve siparişlere ekle
            $customerIds = $orders->pluck('user_id')->unique()->filter();
            if ($customerIds->isNotEmpty()) {
                $customersData = DB::connection('users_db')
                    ->table('users')
                    ->whereIn('id', $customerIds)
                    ->select('id', 'name', 'email')
                    ->get()
                    ->keyBy('id');
                
                foreach ($orders as $order) {
                    if (isset($order->user_id) && isset($customersData[$order->user_id])) {
                        $order->customer_name = $customersData[$order->user_id]->name;
                        $order->customer_email = $customersData[$order->user_id]->email;
                    } else {
                        $order->customer_name = $order->customer_name ?? 'Bilinmiyor';
                        $order->customer_email = $order->customer_email ?? null;
                    }
                }
            } else {
                foreach ($orders as $order) {
                    $order->customer_name = $order->customer_name ?? 'Bilinmiyor';
                    $order->customer_email = $order->customer_email ?? null;
                }
            }

            // İstatistikler
            $stats = [
                'total' => DB::connection('orders_db')->table('orders')->count(),
                'pending' => DB::connection('orders_db')->table('orders')->where('status', 'pending')->count(),
                'confirmed' => DB::connection('orders_db')->table('orders')->where('status', 'confirmed')->count(),
                'processing' => DB::connection('orders_db')->table('orders')->where('status', 'processing')->count(),
                'shipped' => DB::connection('orders_db')->table('orders')->where('status', 'shipped')->count(),
                'delivered' => DB::connection('orders_db')->table('orders')->where('status', 'delivered')->count(),
                'cancelled' => DB::connection('orders_db')->table('orders')->where('status', 'cancelled')->count(),
                'total_revenue' => DB::connection('orders_db')->table('orders')
                    ->whereIn('status', ['delivered', 'shipped'])
                    ->sum('total_amount'),
            ];

            return view('admin.orders.index', compact('orders', 'stats'));

        } catch (\Exception $e) {
            Log::error('Admin orders index error: ' . $e->getMessage());
            return back()->with('error', 'Siparişler yüklenirken hata oluştu.');
        }
    }

    /**
     * Sipariş detayı
     */
    public function show($id)
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        try {
            $order = DB::connection('orders_db')->table('orders')->where('id', $id)->first();

            if (!$order) {
                return redirect()->route('admin.orders.index')->with('error', 'Sipariş bulunamadı.');
            }

            // Müşteri bilgilerini users_db'den çek ve siparişe ekle
            if (isset($order->user_id)) {
                $customer = DB::connection('users_db')
                    ->table('users')
                    ->where('id', $order->user_id)
                    ->select('id', 'name', 'email', 'phone')
                    ->first();
                
                if ($customer) {
                    $order->customer_name = $customer->name;
                    $order->customer_email = $customer->email;
                    $order->customer_phone = $customer->phone ?? $order->customer_phone ?? null;
                } else {
                    $order->customer_name = $order->customer_name ?? 'Bilinmiyor';
                    $order->customer_email = $order->customer_email ?? null;
                    $order->customer_phone = $order->customer_phone ?? null;
                }
            } else {
                $order->customer_name = $order->customer_name ?? 'Bilinmiyor';
                $order->customer_email = $order->customer_email ?? null;
                $order->customer_phone = $order->customer_phone ?? null;
            }

            // Sipariş kalemleri
            $orderItems = DB::connection('orders_db')->table('order_items')
                ->where('order_id', $id)
                ->get();

            return view('admin.orders.show', compact('order', 'orderItems'));

        } catch (\Exception $e) {
            Log::error('Admin order show error: ' . $e->getMessage());
            return back()->with('error', 'Sipariş detayı yüklenirken hata oluştu.');
        }
    }

    /**
     * Sipariş durumu güncelleme
     */
    public function updateStatus(Request $request, $id)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['success' => false, 'message' => 'Yetkiniz yok.'], 403);
        }

        try {
            $request->validate([
                'status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled,refunded',
                'tracking_number' => 'nullable|string',
                'shipping_company' => 'nullable|string',
                'admin_note' => 'nullable|string',
            ]);

            $updateData = [
                'status' => $request->status,
                'updated_at' => now(),
            ];

            if ($request->tracking_number) {
                $updateData['tracking_number'] = $request->tracking_number;
            }

            if ($request->shipping_company) {
                $updateData['shipping_company'] = $request->shipping_company;
            }

            if ($request->admin_note) {
                $updateData['admin_note'] = $request->admin_note;
            }

            if ($request->status === 'shipped' && !DB::connection('orders_db')->table('orders')->where('id', $id)->value('shipped_at')) {
                $updateData['shipped_at'] = now();
            }

            if ($request->status === 'delivered' && !DB::connection('orders_db')->table('orders')->where('id', $id)->value('delivered_at')) {
                $updateData['delivered_at'] = now();
                
                // Sipariş kalemleri için iade son tarihini ayarla (14 gün)
                DB::connection('orders_db')->table('order_items')
                    ->where('order_id', $id)
                    ->update([
                        'return_deadline' => now()->addDays(14),
                        'status' => 'delivered'
                    ]);
            }

            DB::connection('orders_db')->table('orders')->where('id', $id)->update($updateData);

            return response()->json([
                'success' => true,
                'message' => 'Sipariş durumu güncellendi.',
            ]);

        } catch (\Exception $e) {
            Log::error('Admin order update status error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Durum güncellenirken hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Sipariş iptal etme
     */
    public function cancel(Request $request, $id)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['success' => false, 'message' => 'Yetkiniz yok.'], 403);
        }

        try {
            $order = DB::connection('orders_db')->table('orders')->where('id', $id)->first();

            if (!$order) {
                return response()->json(['success' => false, 'message' => 'Sipariş bulunamadı.'], 404);
            }

            // Sadece pending ve confirmed durumundaki siparişler iptal edilebilir
            if (!in_array($order->status, ['pending', 'confirmed'])) {
                return response()->json(['success' => false, 'message' => 'Bu sipariş iptal edilemez.'], 400);
            }

            DB::connection('orders_db')->table('orders')->where('id', $id)->update([
                'status' => 'cancelled',
                'admin_note' => $request->cancel_reason ?? 'Admin tarafından iptal edildi',
                'updated_at' => now(),
            ]);

            // Sipariş kalemleri durumunu da güncelle
            DB::connection('orders_db')->table('order_items')->where('order_id', $id)->update([
                'status' => 'cancelled',
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Sipariş iptal edildi.',
            ]);

        } catch (\Exception $e) {
            Log::error('Admin order cancel error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Sipariş iptal edilirken hata oluştu.'
            ], 500);
        }
    }
}

