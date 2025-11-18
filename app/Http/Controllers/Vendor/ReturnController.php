<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ReturnController extends Controller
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
     * Satıcının iade talepleri
     */
    public function index(Request $request)
    {
        try {
            $vendorId = $this->getVendorId();
            
            if (!$vendorId) {
                return redirect()->route('vendor.dashboard')->with('error', 'Satıcı bulunamadı.');
            }

            // Satıcıya ait iade taleplerini getir
            $query = DB::connection('orders_db')->table('return_items')
                ->leftJoin('returns', 'return_items.return_id', '=', 'returns.id')
                ->leftJoin('orders', 'returns.order_id', '=', 'orders.id')
                ->select(
                    'returns.id as return_id',
                    'returns.return_number',
                    'returns.reason',
                    'returns.status',
                    'returns.created_at',
                    'orders.order_number',
                    DB::raw('SUM(return_items.refund_amount) as vendor_refund_amount'),
                    DB::raw('SUM(return_items.quantity) as total_items')
                )
                ->where('return_items.vendor_id', $vendorId);

            // Durum filtreleme
            if ($request->has('status') && $request->status) {
                $query->where('returns.status', $request->status);
            }

            $returns = $query->groupBy(
                'returns.id',
                'returns.return_number',
                'returns.reason',
                'returns.status',
                'returns.created_at',
                'orders.order_number'
            )
            ->orderBy('returns.created_at', 'desc')
            ->paginate(20);

            // İstatistikler
            $stats = [
                'total' => DB::connection('orders_db')->table('return_items')
                    ->leftJoin('returns', 'return_items.return_id', '=', 'returns.id')
                    ->where('return_items.vendor_id', $vendorId)
                    ->distinct('return_items.return_id')
                    ->count('return_items.return_id'),
                'pending' => DB::connection('orders_db')->table('return_items')
                    ->leftJoin('returns', 'return_items.return_id', '=', 'returns.id')
                    ->where('return_items.vendor_id', $vendorId)
                    ->where('returns.status', 'pending')
                    ->distinct('return_items.return_id')
                    ->count('return_items.return_id'),
                'approved' => DB::connection('orders_db')->table('return_items')
                    ->leftJoin('returns', 'return_items.return_id', '=', 'returns.id')
                    ->where('return_items.vendor_id', $vendorId)
                    ->where('returns.status', 'approved')
                    ->distinct('return_items.return_id')
                    ->count('return_items.return_id'),
                'refunded' => DB::connection('orders_db')->table('return_items')
                    ->leftJoin('returns', 'return_items.return_id', '=', 'returns.id')
                    ->where('return_items.vendor_id', $vendorId)
                    ->where('returns.status', 'refunded')
                    ->sum('return_items.refund_amount'),
            ];

            return view('vendor.returns.index', compact('returns', 'stats'));

        } catch (\Exception $e) {
            Log::error('Vendor returns index error: ' . $e->getMessage());
            return back()->with('error', 'İade talepleri yüklenirken hata oluştu.');
        }
    }

    /**
     * İade detayı
     */
    public function show($returnId)
    {
        try {
            $vendorId = $this->getVendorId();
            
            if (!$vendorId) {
                return redirect()->route('vendor.dashboard')->with('error', 'Satıcı bulunamadı.');
            }

            // İade bilgileri
            $return = DB::connection('orders_db')->table('returns')
                ->leftJoin('orders', 'returns.order_id', '=', 'orders.id')
                ->select('returns.*', 'orders.order_number', 'orders.customer_name')
                ->where('returns.id', $returnId)
                ->first();

            if (!$return) {
                return redirect()->route('vendor.returns.index')->with('error', 'İade talebi bulunamadı.');
            }

            // Satıcıya ait iade kalemleri
            $returnItems = DB::connection('orders_db')->table('return_items')
                ->where('return_id', $returnId)
                ->where('vendor_id', $vendorId)
                ->get();

            if ($returnItems->isEmpty()) {
                return redirect()->route('vendor.returns.index')->with('error', 'Bu iade talebinde size ait ürün bulunmuyor.');
            }

            return view('vendor.returns.show', compact('return', 'returnItems'));

        } catch (\Exception $e) {
            Log::error('Vendor return show error: ' . $e->getMessage());
            return back()->with('error', 'İade detayı yüklenirken hata oluştu.');
        }
    }

    /**
     * Satıcının iptal talepleri
     */
    public function cancellations(Request $request)
    {
        try {
            $vendorId = $this->getVendorId();
            
            if (!$vendorId) {
                return redirect()->route('vendor.dashboard')->with('error', 'Satıcı bulunamadı.');
            }

            // Satıcıya ait iptal taleplerini getir
            $query = DB::connection('orders_db')->table('cancellations')
                ->leftJoin('orders', 'cancellations.order_id', '=', 'orders.id')
                ->leftJoin('order_items', function($join) use ($vendorId) {
                    $join->on('orders.id', '=', 'order_items.order_id')
                         ->where('order_items.vendor_id', '=', $vendorId);
                })
                ->select(
                    'cancellations.*',
                    'orders.order_number',
                    'orders.customer_name'
                )
                ->whereNotNull('cancellations.id')
                ->groupBy('cancellations.id', 'cancellations.order_id', 'cancellations.reason', 
                         'cancellations.status', 'cancellations.created_at', 'orders.order_number', 
                         'orders.customer_name');

            // Durum filtreleme
            if ($request->has('status') && $request->status) {
                $query->where('cancellations.status', $request->status);
            }

            $cancellations = $query->orderBy('cancellations.created_at', 'desc')->paginate(20);

            // İstatistikler
            $stats = [
                'total' => DB::connection('orders_db')->table('cancellations')
                    ->leftJoin('orders', 'cancellations.order_id', '=', 'orders.id')
                    ->leftJoin('order_items', function($join) use ($vendorId) {
                        $join->on('orders.id', '=', 'order_items.order_id')
                             ->where('order_items.vendor_id', '=', $vendorId);
                    })
                    ->whereNotNull('cancellations.id')
                    ->distinct('cancellations.id')
                    ->count('cancellations.id'),
                'pending' => DB::connection('orders_db')->table('cancellations')
                    ->leftJoin('orders', 'cancellations.order_id', '=', 'orders.id')
                    ->leftJoin('order_items', function($join) use ($vendorId) {
                        $join->on('orders.id', '=', 'order_items.order_id')
                             ->where('order_items.vendor_id', '=', $vendorId);
                    })
                    ->where('cancellations.status', 'pending')
                    ->whereNotNull('cancellations.id')
                    ->distinct('cancellations.id')
                    ->count('cancellations.id'),
                'approved' => DB::connection('orders_db')->table('cancellations')
                    ->leftJoin('orders', 'cancellations.order_id', '=', 'orders.id')
                    ->leftJoin('order_items', function($join) use ($vendorId) {
                        $join->on('orders.id', '=', 'order_items.order_id')
                             ->where('order_items.vendor_id', '=', $vendorId);
                    })
                    ->where('cancellations.status', 'approved')
                    ->whereNotNull('cancellations.id')
                    ->distinct('cancellations.id')
                    ->count('cancellations.id'),
                'rejected' => DB::connection('orders_db')->table('cancellations')
                    ->leftJoin('orders', 'cancellations.order_id', '=', 'orders.id')
                    ->leftJoin('order_items', function($join) use ($vendorId) {
                        $join->on('orders.id', '=', 'order_items.order_id')
                             ->where('order_items.vendor_id', '=', $vendorId);
                    })
                    ->where('cancellations.status', 'rejected')
                    ->whereNotNull('cancellations.id')
                    ->distinct('cancellations.id')
                    ->count('cancellations.id'),
            ];

            return view('vendor.cancellations.index', compact('cancellations', 'stats'));

        } catch (\Exception $e) {
            Log::error('Vendor cancellations index error: ' . $e->getMessage());
            return back()->with('error', 'İptal talepleri yüklenirken hata oluştu.');
        }
    }
}

