<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\OrderReturn;
use App\Models\Cancellation;
use App\Models\VendorTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReturnController extends Controller
{
    public function returns(Request $request): View
    {
        $vendor = Auth::user()->vendor;
        
        $query = OrderReturn::where('vendor_id', $vendor->id)
            ->with(['order', 'customer', 'orderItem']);
        
        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        
        $returns = $query->orderBy('created_at', 'desc')->paginate(20);
        
        // Stats
        $pendingCount = OrderReturn::where('vendor_id', $vendor->id)
            ->where('status', 'pending')->count();
            
        $approvedCount = OrderReturn::where('vendor_id', $vendor->id)
            ->where('status', 'approved')->count();
            
        $rejectedCount = OrderReturn::where('vendor_id', $vendor->id)
            ->where('status', 'rejected')->count();
        
        return view('vendor.returns.index', compact('returns', 'pendingCount', 'approvedCount', 'rejectedCount'));
    }
    
    public function showReturn($id): View
    {
        $vendor = Auth::user()->vendor;
        
        $return = OrderReturn::where('vendor_id', $vendor->id)
            ->with(['order.items', 'customer', 'orderItem'])
            ->findOrFail($id);
        
        return view('vendor.returns.show', compact('return'));
    }
    
    public function approveReturn(Request $request, $id)
    {
        $vendor = Auth::user()->vendor;
        
        $return = OrderReturn::where('vendor_id', $vendor->id)
            ->where('status', 'pending')
            ->findOrFail($id);
        
        $request->validate([
            'vendor_notes' => 'nullable|string',
            'refund_amount' => 'nullable|numeric|min:0'
        ]);
        
        DB::beginTransaction();
        try {
            $return->update([
                'status' => 'approved',
                'approved_at' => now(),
                'approved_by' => Auth::id(),
                'vendor_notes' => $request->vendor_notes,
                'refund_amount' => $request->refund_amount ?? $return->order->total_amount
            ]);
            
            // Create refund transaction
            VendorTransaction::create([
                'vendor_id' => $vendor->id,
                'order_id' => $return->order_id,
                'type' => 'refund',
                'amount' => $return->refund_amount,
                'commission_amount' => 0,
                'net_amount' => -$return->refund_amount,
                'status' => 'completed',
                'reference_number' => 'REF-' . strtoupper(uniqid()),
                'description' => 'İade - ' . $return->return_number,
                'processed_at' => now()
            ]);
            
            DB::commit();
            
            return redirect()->route('vendor.returns.show', $id)
                ->with('success', 'İade talebi onaylandı ve iade işlemi başlatıldı.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Bir hata oluştu: ' . $e->getMessage());
        }
    }
    
    public function rejectReturn(Request $request, $id)
    {
        $vendor = Auth::user()->vendor;
        
        $return = OrderReturn::where('vendor_id', $vendor->id)
            ->where('status', 'pending')
            ->findOrFail($id);
        
        $request->validate([
            'vendor_notes' => 'required|string'
        ]);
        
        $return->update([
            'status' => 'rejected',
            'rejected_at' => now(),
            'vendor_notes' => $request->vendor_notes
        ]);
        
        return redirect()->route('vendor.returns.show', $id)
            ->with('success', 'İade talebi reddedildi.');
    }
    
    public function cancellations(Request $request): View
    {
        $vendor = Auth::user()->vendor;
        
        $query = Cancellation::where('vendor_id', $vendor->id)
            ->with(['order', 'customer']);
        
        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $cancellations = $query->orderBy('created_at', 'desc')->paginate(20);
        
        // Stats
        $pendingCount = Cancellation::where('vendor_id', $vendor->id)
            ->where('status', 'pending')->count();
            
        $approvedCount = Cancellation::where('vendor_id', $vendor->id)
            ->where('status', 'approved')->count();
        
        return view('vendor.returns.cancellations', compact('cancellations', 'pendingCount', 'approvedCount'));
    }
    
    public function showCancellation($id): View
    {
        $vendor = Auth::user()->vendor;
        
        $cancellation = Cancellation::where('vendor_id', $vendor->id)
            ->with(['order', 'customer'])
            ->findOrFail($id);
        
        return view('vendor.returns.show-cancellation', compact('cancellation'));
    }
    
    public function approveCancellation(Request $request, $id)
    {
        $vendor = Auth::user()->vendor;
        
        $cancellation = Cancellation::where('vendor_id', $vendor->id)
            ->where('status', 'pending')
            ->findOrFail($id);
        
        $request->validate([
            'vendor_notes' => 'nullable|string'
        ]);
        
        DB::beginTransaction();
        try {
            $cancellation->update([
                'status' => 'approved',
                'approved_at' => now(),
                'vendor_notes' => $request->vendor_notes,
                'refund_amount' => $cancellation->order->total_amount
            ]);
            
            // Update order status
            $cancellation->order->update(['status' => 'cancelled']);
            
            // Create refund transaction
            VendorTransaction::create([
                'vendor_id' => $vendor->id,
                'order_id' => $cancellation->order_id,
                'type' => 'refund',
                'amount' => $cancellation->refund_amount,
                'commission_amount' => 0,
                'net_amount' => -$cancellation->refund_amount,
                'status' => 'completed',
                'reference_number' => 'CAN-' . strtoupper(uniqid()),
                'description' => 'İptal - ' . $cancellation->cancellation_number,
                'processed_at' => now()
            ]);
            
            DB::commit();
            
            return redirect()->route('vendor.cancellations.show', $id)
                ->with('success', 'İptal talebi onaylandı.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Bir hata oluştu: ' . $e->getMessage());
        }
    }
}

