<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ShipmentController extends Controller
{
    public function index(Request $request): View
    {
        $vendor = Auth::user()->vendor;
        
        $query = Shipment::where('vendor_id', $vendor->id)->with('order.customer');
        
        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('carrier')) {
            $query->where('carrier', $request->carrier);
        }
        
        if ($request->filled('tracking_number')) {
            $query->where('tracking_number', 'LIKE', '%' . $request->tracking_number . '%');
        }
        
        $shipments = $query->orderBy('created_at', 'desc')->paginate(20);
        
        // Stats
        $pendingCount = Shipment::where('vendor_id', $vendor->id)->pending()->count();
        $inTransitCount = Shipment::where('vendor_id', $vendor->id)->inTransit()->count();
        $deliveredCount = Shipment::where('vendor_id', $vendor->id)->delivered()->count();
        
        return view('vendor.shipments.index', compact(
            'shipments',
            'pendingCount',
            'inTransitCount',
            'deliveredCount'
        ));
    }
    
    public function create(): View
    {
        $vendor = Auth::user()->vendor;
        
        // Get orders that don't have shipments yet
        $orders = Order::where('vendor_id', $vendor->id)
            ->where('status', 'processing')
            ->whereDoesntHave('shipment')
            ->with('customer')
            ->get();
        
        return view('vendor.shipments.create', compact('orders'));
    }
    
    public function store(Request $request)
    {
        $vendor = Auth::user()->vendor;
        
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'carrier' => 'required|string',
            'weight' => 'nullable|numeric|min:0',
            'package_size' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);
        
        $order = Order::where('vendor_id', $vendor->id)->findOrFail($request->order_id);
        
        // Check if shipment already exists
        if ($order->shipment) {
            return back()->with('error', 'Bu sipariş için zaten kargo kaydı oluşturulmuş.');
        }
        
        $trackingNumber = $this->generateTrackingNumber($request->carrier);
        
        $shipment = Shipment::create([
            'order_id' => $order->id,
            'vendor_id' => $vendor->id,
            'tracking_number' => $trackingNumber,
            'carrier' => $request->carrier,
            'status' => 'pending',
            'shipping_address' => $order->shipping_address ?? [],
            'weight' => $request->weight,
            'package_size' => $request->package_size,
            'notes' => $request->notes
        ]);
        
        // Update order status
        $order->update(['status' => 'shipped']);
        
        return redirect()->route('vendor.shipments.show', $shipment->id)
            ->with('success', 'Kargo kaydı oluşturuldu.');
    }
    
    public function show($id): View
    {
        $vendor = Auth::user()->vendor;
        
        $shipment = Shipment::where('vendor_id', $vendor->id)
            ->with(['order.customer', 'order.items'])
            ->findOrFail($id);
        
        return view('vendor.shipments.show', compact('shipment'));
    }
    
    public function updateStatus(Request $request, $id)
    {
        $vendor = Auth::user()->vendor;
        
        $shipment = Shipment::where('vendor_id', $vendor->id)->findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:pending,picked_up,in_transit,out_for_delivery,delivered,failed,returned',
            'description' => 'required|string',
            'location' => 'nullable|string'
        ]);
        
        $shipment->update([
            'status' => $request->status
        ]);
        
        // Add tracking history
        $shipment->addTrackingUpdate($request->status, $request->description, $request->location);
        
        // Update timestamps
        if ($request->status == 'picked_up' && !$shipment->shipped_at) {
            $shipment->update(['shipped_at' => now()]);
        }
        
        if ($request->status == 'delivered' && !$shipment->delivered_at) {
            $shipment->update(['delivered_at' => now()]);
            $shipment->order->update(['status' => 'delivered']);
        }
        
        return redirect()->route('vendor.shipments.show', $id)
            ->with('success', 'Kargo durumu güncellendi.');
    }
    
    private function generateTrackingNumber($carrier): string
    {
        $prefix = strtoupper(substr($carrier, 0, 3));
        $random = strtoupper(uniqid());
        return $prefix . '-' . $random;
    }
}

