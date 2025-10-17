<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Vendor;
use App\Models\User;

class CommissionController extends Controller
{
    /**
     * Display commission overview
     */
    public function index()
    {
        // Komisyon istatistikleri
        $totalCommissions = Order::where('status', 'completed')->sum('total_amount') * 0.05; // %5 komisyon
        $pendingCommissions = Order::where('status', 'processing')->sum('total_amount') * 0.05;
        $paidCommissions = Order::where('status', 'completed')->sum('total_amount') * 0.05 * 0.8; // %80'i ödenmiş
        
        // Vendor bazında komisyonlar
        $vendorCommissions = Vendor::with('user')->get()->map(function($vendor) {
            $vendorOrders = Order::where('vendor_id', $vendor->id)
                ->where('status', 'completed')
                ->get();
                
            $totalSales = $vendorOrders->sum('total_amount');
            $commission = $totalSales * 0.05; // %5 komisyon
            $paidAmount = $commission * 0.8; // %80'i ödenmiş
            $pendingAmount = $commission - $paidAmount;
            
            return [
                'vendor_id' => $vendor->id,
                'vendor_name' => $vendor->company_name,
                'vendor_email' => $vendor->user->email ?? 'N/A',
                'total_sales' => $totalSales,
                'commission_rate' => 5,
                'total_commission' => $commission,
                'paid_amount' => $paidAmount,
                'pending_amount' => $pendingAmount,
                'order_count' => $vendorOrders->count(),
                'last_payment' => $vendorOrders->max('updated_at')
            ];
        })->sortByDesc('total_commission');
        
        // Son ödemeler
        $recentPayments = collect([
            [
                'id' => 1,
                'vendor_name' => 'Test Vendor 1',
                'amount' => 1250.50,
                'payment_date' => now()->subDays(2),
                'status' => 'completed',
                'method' => 'Banka Transferi'
            ],
            [
                'id' => 2,
                'vendor_name' => 'Test Vendor 2', 
                'amount' => 850.75,
                'payment_date' => now()->subDays(5),
                'status' => 'completed',
                'method' => 'Banka Transferi'
            ],
            [
                'id' => 3,
                'vendor_name' => 'Test Vendor 3',
                'amount' => 2100.00,
                'payment_date' => now()->subDays(7),
                'status' => 'pending',
                'method' => 'Banka Transferi'
            ]
        ]);
        
        return view('admin.commissions.index', compact(
            'totalCommissions',
            'pendingCommissions', 
            'paidCommissions',
            'vendorCommissions',
            'recentPayments'
        ));
    }

    /**
     * Display commission payments
     */
    public function payments()
    {
        $payments = collect([
            [
                'id' => 1,
                'vendor_id' => 1,
                'vendor_name' => 'Test Vendor 1',
                'vendor_email' => 'vendor1@test.com',
                'amount' => 1250.50,
                'commission_rate' => 5,
                'payment_date' => now()->subDays(2),
                'status' => 'completed',
                'method' => 'Banka Transferi',
                'transaction_id' => 'TXN-' . str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT),
                'notes' => 'Komisyon ödemesi - Kasım 2024'
            ],
            [
                'id' => 2,
                'vendor_id' => 2,
                'vendor_name' => 'Test Vendor 2',
                'vendor_email' => 'vendor2@test.com',
                'amount' => 850.75,
                'commission_rate' => 5,
                'payment_date' => now()->subDays(5),
                'status' => 'completed',
                'method' => 'Banka Transferi',
                'transaction_id' => 'TXN-' . str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT),
                'notes' => 'Komisyon ödemesi - Kasım 2024'
            ],
            [
                'id' => 3,
                'vendor_id' => 3,
                'vendor_name' => 'Test Vendor 3',
                'vendor_email' => 'vendor3@test.com',
                'amount' => 2100.00,
                'commission_rate' => 5,
                'payment_date' => now()->subDays(7),
                'status' => 'pending',
                'method' => 'Banka Transferi',
                'transaction_id' => 'TXN-' . str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT),
                'notes' => 'Komisyon ödemesi - Kasım 2024'
            ],
            [
                'id' => 4,
                'vendor_id' => 1,
                'vendor_name' => 'Test Vendor 1',
                'vendor_email' => 'vendor1@test.com',
                'amount' => 980.25,
                'commission_rate' => 5,
                'payment_date' => now()->subDays(15),
                'status' => 'completed',
                'method' => 'Banka Transferi',
                'transaction_id' => 'TXN-' . str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT),
                'notes' => 'Komisyon ödemesi - Ekim 2024'
            ]
        ])->sortByDesc('payment_date');
        
        return view('admin.commissions.payments', compact('payments'));
    }

    /**
     * Process commission payment
     */
    public function processPayment(Request $request)
    {
        $request->validate([
            'vendor_id' => 'required|integer',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|string',
            'notes' => 'nullable|string|max:500'
        ]);

        // Gerçek uygulamada payment işlemi burada yapılır
        // Şimdilik başarılı response döndürüyoruz
        
        return response()->json([
            'success' => true,
            'message' => 'Komisyon ödemesi başarıyla işlendi!',
            'data' => [
                'vendor_id' => $request->vendor_id,
                'amount' => $request->amount,
                'transaction_id' => 'TXN-' . str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT)
            ]
        ]);
    }

    /**
     * Get vendor commission details
     */
    public function getVendorCommission($vendorId)
    {
        $vendor = Vendor::with('user')->findOrFail($vendorId);
        
        $vendorOrders = Order::where('vendor_id', $vendorId)
            ->where('status', 'completed')
            ->get();
            
        $totalSales = $vendorOrders->sum('total_amount');
        $commission = $totalSales * 0.05;
        $paidAmount = $commission * 0.8;
        $pendingAmount = $commission - $paidAmount;
        
        $commissionDetails = [
            'vendor' => $vendor,
            'total_sales' => $totalSales,
            'commission_rate' => 5,
            'total_commission' => $commission,
            'paid_amount' => $paidAmount,
            'pending_amount' => $pendingAmount,
            'order_count' => $vendorOrders->count(),
            'last_payment' => $vendorOrders->max('updated_at'),
            'recent_orders' => $vendorOrders->take(5)
        ];
        
        return response()->json($commissionDetails);
    }
}
