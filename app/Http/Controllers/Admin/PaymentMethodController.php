<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    /**
     * Display payment methods
     */
    public function index()
    {
        $paymentMethods = collect([
            [
                'id' => 1,
                'name' => 'Kredi Kartı',
                'type' => 'card',
                'provider' => 'İyzico',
                'status' => 'active',
                'commission_rate' => 2.9,
                'min_amount' => 1,
                'max_amount' => 50000,
                'description' => 'Visa, Mastercard, American Express kartları',
                'icon' => 'bi-credit-card',
                'color' => 'primary',
                'transactions_count' => 1250,
                'total_amount' => 125000
            ],
            [
                'id' => 2,
                'name' => 'Banka Kartı',
                'type' => 'debit',
                'provider' => 'İyzico',
                'status' => 'active',
                'commission_rate' => 1.9,
                'min_amount' => 1,
                'max_amount' => 25000,
                'description' => 'Banka kartları ve debit kartlar',
                'icon' => 'bi-bank',
                'color' => 'success',
                'transactions_count' => 850,
                'total_amount' => 85000
            ],
            [
                'id' => 3,
                'name' => 'Havale/EFT',
                'type' => 'transfer',
                'provider' => 'Banka',
                'status' => 'active',
                'commission_rate' => 0,
                'min_amount' => 50,
                'max_amount' => 100000,
                'description' => 'Banka havalesi ve EFT işlemleri',
                'icon' => 'bi-arrow-left-right',
                'color' => 'info',
                'transactions_count' => 320,
                'total_amount' => 45000
            ],
            [
                'id' => 4,
                'name' => 'Papara',
                'type' => 'digital',
                'provider' => 'Papara',
                'status' => 'active',
                'commission_rate' => 2.5,
                'min_amount' => 1,
                'max_amount' => 15000,
                'description' => 'Papara dijital cüzdan',
                'icon' => 'bi-wallet2',
                'color' => 'warning',
                'transactions_count' => 680,
                'total_amount' => 68000
            ],
            [
                'id' => 5,
                'name' => 'PayPal',
                'type' => 'international',
                'provider' => 'PayPal',
                'status' => 'inactive',
                'commission_rate' => 3.4,
                'min_amount' => 10,
                'max_amount' => 25000,
                'description' => 'Uluslararası PayPal ödemeleri',
                'icon' => 'bi-paypal',
                'color' => 'secondary',
                'transactions_count' => 45,
                'total_amount' => 8500
            ],
            [
                'id' => 6,
                'name' => 'Kapıda Ödeme',
                'type' => 'cash',
                'provider' => 'Kargo',
                'status' => 'active',
                'commission_rate' => 5,
                'min_amount' => 1,
                'max_amount' => 5000,
                'description' => 'Kapıda nakit ödeme',
                'icon' => 'bi-cash-coin',
                'color' => 'dark',
                'transactions_count' => 180,
                'total_amount' => 18000
            ]
        ]);
        
        // İstatistikler
        $totalTransactions = $paymentMethods->sum('transactions_count');
        $totalAmount = $paymentMethods->sum('total_amount');
        $activeMethods = $paymentMethods->where('status', 'active')->count();
        $inactiveMethods = $paymentMethods->where('status', 'inactive')->count();
        
        return view('admin.payment-methods.index', compact(
            'paymentMethods',
            'totalTransactions',
            'totalAmount',
            'activeMethods',
            'inactiveMethods'
        ));
    }

    /**
     * Store a new payment method
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:card,debit,transfer,digital,international,cash',
            'provider' => 'required|string|max:255',
            'commission_rate' => 'required|numeric|min:0|max:100',
            'min_amount' => 'required|numeric|min:0',
            'max_amount' => 'required|numeric|min:1',
            'description' => 'nullable|string|max:500'
        ]);

        // Gerçek uygulamada payment method kaydedilir
        
        return response()->json([
            'success' => true,
            'message' => 'Ödeme yöntemi başarıyla eklendi!'
        ]);
    }

    /**
     * Update payment method
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:card,debit,transfer,digital,international,cash',
            'provider' => 'required|string|max:255',
            'commission_rate' => 'required|numeric|min:0|max:100',
            'min_amount' => 'required|numeric|min:0',
            'max_amount' => 'required|numeric|min:1',
            'status' => 'required|string|in:active,inactive',
            'description' => 'nullable|string|max:500'
        ]);

        // Gerçek uygulamada payment method güncellenir
        
        return response()->json([
            'success' => true,
            'message' => 'Ödeme yöntemi başarıyla güncellendi!'
        ]);
    }

    /**
     * Delete payment method
     */
    public function destroy($id)
    {
        // Gerçek uygulamada payment method silinir
        
        return response()->json([
            'success' => true,
            'message' => 'Ödeme yöntemi başarıyla silindi!'
        ]);
    }

    /**
     * Toggle payment method status
     */
    public function toggleStatus($id)
    {
        // Gerçek uygulamada status toggle edilir
        
        return response()->json([
            'success' => true,
            'message' => 'Ödeme yöntemi durumu güncellendi!'
        ]);
    }
}
