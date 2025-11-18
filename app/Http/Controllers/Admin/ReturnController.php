<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReturnController extends Controller
{
    /**
     * İade talepleri listesi
     */
    public function index(Request $request)
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        try {
            $query = DB::connection('orders_db')->table('returns')
                ->leftJoin('orders', 'returns.order_id', '=', 'orders.id')
                ->select('returns.*', 'orders.order_number');

            // Arama
            if ($request->has('search') && $request->search) {
                $query->where(function($q) use ($request) {
                    $q->where('returns.return_number', 'LIKE', "%{$request->search}%")
                      ->orWhere('orders.order_number', 'LIKE', "%{$request->search}%");
                });
            }

            // Durum filtreleme
            if ($request->has('status') && $request->status) {
                $query->where('returns.status', $request->status);
            }

            $returns = $query->orderBy('returns.created_at', 'desc')->paginate(20);

            // İstatistikler
            $stats = [
                'total' => DB::connection('orders_db')->table('returns')->count(),
                'pending' => DB::connection('orders_db')->table('returns')->where('status', 'pending')->count(),
                'approved' => DB::connection('orders_db')->table('returns')->where('status', 'approved')->count(),
                'rejected' => DB::connection('orders_db')->table('returns')->where('status', 'rejected')->count(),
                'received' => DB::connection('orders_db')->table('returns')->where('status', 'received')->count(),
                'refunded' => DB::connection('orders_db')->table('returns')->where('status', 'refunded')->count(),
                'total_refund_amount' => DB::connection('orders_db')->table('returns')
                    ->where('status', 'refunded')
                    ->sum('refunded_amount'),
            ];

            return view('admin.returns.index', compact('returns', 'stats'));

        } catch (\Exception $e) {
            Log::error('Admin returns index error: ' . $e->getMessage());
            return back()->with('error', 'İade talepleri yüklenirken hata oluştu.');
        }
    }

    /**
     * İade detayı
     */
    public function show($id)
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        try {
            $return = DB::connection('orders_db')->table('returns')
                ->leftJoin('orders', 'returns.order_id', '=', 'orders.id')
                ->select('returns.*', 'orders.order_number', 'orders.customer_name', 'orders.customer_email')
                ->where('returns.id', $id)
                ->first();

            if (!$return) {
                return redirect()->route('admin.returns.index')->with('error', 'İade talebi bulunamadı.');
            }

            // İade kalemleri
            $returnItems = DB::connection('orders_db')->table('return_items')
                ->where('return_id', $id)
                ->get();

            return view('admin.returns.show', compact('return', 'returnItems'));

        } catch (\Exception $e) {
            Log::error('Admin return show error: ' . $e->getMessage());
            return back()->with('error', 'İade detayı yüklenirken hata oluştu.');
        }
    }

    /**
     * İade talebini onayla
     */
    public function approve(Request $request, $id)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['success' => false, 'message' => 'Yetkiniz yok.'], 403);
        }

        try {
            $return = DB::connection('orders_db')->table('returns')->where('id', $id)->first();

            if (!$return) {
                return response()->json(['success' => false, 'message' => 'İade talebi bulunamadı.'], 404);
            }

            if ($return->status !== 'pending') {
                return response()->json(['success' => false, 'message' => 'Bu iade talebi zaten işlenmiş.'], 400);
            }

            DB::connection('orders_db')->table('returns')->where('id', $id)->update([
                'status' => 'approved',
                'approved_by' => session('admin_user')->id,
                'approved_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'İade talebi onaylandı.',
            ]);

        } catch (\Exception $e) {
            Log::error('Admin return approve error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'İade onaylanırken hata oluştu.'
            ], 500);
        }
    }

    /**
     * İade talebini reddet
     */
    public function reject(Request $request, $id)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['success' => false, 'message' => 'Yetkiniz yok.'], 403);
        }

        try {
            $request->validate([
                'rejection_reason' => 'required|string|max:1000',
            ]);

            $return = DB::connection('orders_db')->table('returns')->where('id', $id)->first();

            if (!$return) {
                return response()->json(['success' => false, 'message' => 'İade talebi bulunamadı.'], 404);
            }

            if ($return->status !== 'pending') {
                return response()->json(['success' => false, 'message' => 'Bu iade talebi zaten işlenmiş.'], 400);
            }

            DB::connection('orders_db')->table('returns')->where('id', $id)->update([
                'status' => 'rejected',
                'rejection_reason' => $request->rejection_reason,
                'rejected_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'İade talebi reddedildi.',
            ]);

        } catch (\Exception $e) {
            Log::error('Admin return reject error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'İade reddedilirken hata oluştu.'
            ], 500);
        }
    }

    /**
     * İade ürününü alındı olarak işaretle
     */
    public function markAsReceived(Request $request, $id)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['success' => false, 'message' => 'Yetkiniz yok.'], 403);
        }

        try {
            $return = DB::connection('orders_db')->table('returns')->where('id', $id)->first();

            if (!$return) {
                return response()->json(['success' => false, 'message' => 'İade talebi bulunamadı.'], 404);
            }

            if ($return->status !== 'approved') {
                return response()->json(['success' => false, 'message' => 'İade henüz onaylanmamış.'], 400);
            }

            DB::connection('orders_db')->table('returns')->where('id', $id)->update([
                'status' => 'received',
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'İade ürünü alındı olarak işaretlendi.',
            ]);

        } catch (\Exception $e) {
            Log::error('Admin return mark as received error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'İade alındı işareti eklenirken hata oluştu.'
            ], 500);
        }
    }

    /**
     * İade ödemesini tamamla
     */
    public function processRefund(Request $request, $id)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['success' => false, 'message' => 'Yetkiniz yok.'], 403);
        }

        try {
            $return = DB::connection('orders_db')->table('returns')->where('id', $id)->first();

            if (!$return) {
                return response()->json(['success' => false, 'message' => 'İade talebi bulunamadı.'], 404);
            }

            if ($return->status !== 'received') {
                return response()->json(['success' => false, 'message' => 'İade ürünü henüz teslim alınmamış.'], 400);
            }

            // İade ödemesi oluştur (payments_db)
            $refundNumber = 'REF-' . strtoupper(substr(md5(uniqid()), 0, 10));
            
            DB::connection('payments_db')->table('refunds')->insert([
                'id' => \Illuminate\Support\Str::uuid(),
                'refund_number' => $refundNumber,
                'payment_id' => null, // Ödeme ID'si varsa buraya eklenebilir
                'return_id' => $id,
                'order_id' => $return->order_id,
                'user_id' => $return->user_id,
                'amount' => $return->refund_amount,
                'currency' => 'TRY',
                'refund_method' => $return->refund_method,
                'status' => 'completed',
                'bank_name' => $return->bank_name,
                'account_holder' => $return->account_holder,
                'iban' => $return->iban,
                'processed_by' => session('admin_user')->id,
                'processed_at' => now(),
                'completed_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // İade durumunu güncelle
            DB::connection('orders_db')->table('returns')->where('id', $id)->update([
                'status' => 'refunded',
                'refunded_amount' => $return->refund_amount,
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'İade ödemesi tamamlandı.',
            ]);

        } catch (\Exception $e) {
            Log::error('Admin return process refund error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'İade ödemesi işlenirken hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }
}

