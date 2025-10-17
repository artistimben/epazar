<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\VendorTransaction;
use App\Models\VendorPayout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FinanceController extends Controller
{
    public function index(Request $request): View
    {
        $vendor = Auth::user()->vendor;
        
        // Get balance summary
        $balance = VendorTransaction::where('vendor_id', $vendor->id)
            ->where('status', 'completed')
            ->sum('net_amount');
            
        $pendingBalance = VendorTransaction::where('vendor_id', $vendor->id)
            ->where('status', 'pending')
            ->sum('net_amount');
            
        // Monthly stats
        $currentMonth = now()->startOfMonth();
        $monthlyIncome = VendorTransaction::where('vendor_id', $vendor->id)
            ->where('type', 'income')
            ->where('status', 'completed')
            ->where('created_at', '>=', $currentMonth)
            ->sum('net_amount');
            
        $monthlyExpenses = VendorTransaction::where('vendor_id', $vendor->id)
            ->where('type', 'expense')
            ->where('status', 'completed')
            ->where('created_at', '>=', $currentMonth)
            ->sum('amount');
            
        $monthlyCommissions = VendorTransaction::where('vendor_id', $vendor->id)
            ->where('status', 'completed')
            ->where('created_at', '>=', $currentMonth)
            ->sum('commission_amount');
        
        // Recent transactions
        $transactions = VendorTransaction::where('vendor_id', $vendor->id)
            ->with('order')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        // Pending payouts
        $pendingPayouts = VendorPayout::where('vendor_id', $vendor->id)
            ->whereIn('status', ['pending', 'processing'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('vendor.finance.index', compact(
            'balance',
            'pendingBalance',
            'monthlyIncome',
            'monthlyExpenses',
            'monthlyCommissions',
            'transactions',
            'pendingPayouts'
        ));
    }
    
    public function transactions(Request $request): View
    {
        $vendor = Auth::user()->vendor;
        
        $query = VendorTransaction::where('vendor_id', $vendor->id)->with('order');
        
        // Filters
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $transactions = $query->orderBy('created_at', 'desc')->paginate(50);
        
        return view('vendor.finance.transactions', compact('transactions'));
    }
    
    public function payouts(): View
    {
        $vendor = Auth::user()->vendor;
        
        $payouts = VendorPayout::where('vendor_id', $vendor->id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        $availableBalance = VendorTransaction::where('vendor_id', $vendor->id)
            ->where('status', 'completed')
            ->sum('net_amount');
            
        $pendingPayouts = VendorPayout::where('vendor_id', $vendor->id)
            ->whereIn('status', ['pending', 'processing'])
            ->sum('amount');
            
        $withdrawableBalance = $availableBalance - $pendingPayouts;
        
        return view('vendor.finance.payouts', compact('payouts', 'availableBalance', 'withdrawableBalance'));
    }
    
    public function requestPayout(Request $request)
    {
        $vendor = Auth::user()->vendor;
        
        $request->validate([
            'amount' => 'required|numeric|min:100',
            'payout_method' => 'required|string',
            'notes' => 'nullable|string'
        ]);
        
        // Check available balance
        $availableBalance = VendorTransaction::where('vendor_id', $vendor->id)
            ->where('status', 'completed')
            ->sum('net_amount');
            
        $pendingPayouts = VendorPayout::where('vendor_id', $vendor->id)
            ->whereIn('status', ['pending', 'processing'])
            ->sum('amount');
            
        $withdrawableBalance = $availableBalance - $pendingPayouts;
        
        if ($request->amount > $withdrawableBalance) {
            return back()->with('error', 'Yetersiz bakiye!');
        }
        
        // Create payout request
        $payout = VendorPayout::create([
            'vendor_id' => $vendor->id,
            'amount' => $request->amount,
            'payout_method' => $request->payout_method,
            'bank_details' => $vendor->bank_info,
            'notes' => $request->notes,
            'reference_number' => 'PO-' . strtoupper(uniqid()),
            'requested_at' => now(),
            'status' => 'pending'
        ]);
        
        return redirect()->route('vendor.finance.payouts')
            ->with('success', 'Ödeme talebiniz alındı. İşleme konulacaktır.');
    }
}

