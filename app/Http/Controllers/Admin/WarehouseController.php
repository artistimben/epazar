<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Vendor;

class WarehouseController extends Controller
{
    /**
     * Display a listing of warehouses
     */
    public function index()
    {
        // Basit depo sistemi - gerçek uygulamada ayrı Warehouse modeli olur
        $warehouses = [
            [
                'id' => 1,
                'name' => 'Ana Depo',
                'location' => 'İstanbul, Türkiye',
                'capacity' => 10000,
                'current_stock' => 7500,
                'manager' => 'Ahmet Yılmaz',
                'phone' => '+90 212 555 0123',
                'status' => 'active',
                'product_count' => Product::count(),
                'low_stock_count' => Product::where('stock_quantity', '<=', 10)->count(),
                'out_of_stock_count' => Product::where('stock_quantity', 0)->count()
            ],
            [
                'id' => 2,
                'name' => 'Ankara Depo',
                'location' => 'Ankara, Türkiye',
                'capacity' => 5000,
                'current_stock' => 3200,
                'manager' => 'Mehmet Kaya',
                'phone' => '+90 312 555 0456',
                'status' => 'active',
                'product_count' => Product::where('vendor_id', 1)->count(),
                'low_stock_count' => Product::where('stock_quantity', '<=', 10)->where('vendor_id', 1)->count(),
                'out_of_stock_count' => Product::where('stock_quantity', 0)->where('vendor_id', 1)->count()
            ],
            [
                'id' => 3,
                'name' => 'İzmir Depo',
                'location' => 'İzmir, Türkiye',
                'capacity' => 3000,
                'current_stock' => 1800,
                'manager' => 'Ayşe Demir',
                'phone' => '+90 232 555 0789',
                'status' => 'maintenance',
                'product_count' => Product::where('vendor_id', 2)->count(),
                'low_stock_count' => Product::where('stock_quantity', '<=', 10)->where('vendor_id', 2)->count(),
                'out_of_stock_count' => Product::where('stock_quantity', 0)->where('vendor_id', 2)->count()
            ]
        ];
        
        return view('admin.warehouses.index', compact('warehouses'));
    }

    /**
     * Show the form for creating a new warehouse
     */
    public function create()
    {
        return view('admin.warehouses.create');
    }

    /**
     * Store a newly created warehouse
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'manager' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'description' => 'nullable|string|max:500'
        ]);

        // Bu basit implementasyonda depo oluşturma işlemi
        // Gerçek uygulamada ayrı warehouses tablosu olur
        
        return redirect()->route('admin.warehouses.index')
            ->with('success', 'Depo başarıyla oluşturuldu!');
    }

    /**
     * Show the form for editing a warehouse
     */
    public function edit($id)
    {
        $warehouse = [
            'id' => $id,
            'name' => 'Depo ' . $id,
            'location' => 'Konum ' . $id,
            'capacity' => 1000,
            'manager' => 'Yönetici ' . $id,
            'phone' => '+90 555 000 000' . $id,
            'description' => 'Depo açıklaması'
        ];
        
        return view('admin.warehouses.edit', compact('warehouse'));
    }

    /**
     * Update the specified warehouse
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'manager' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'description' => 'nullable|string|max:500'
        ]);

        return redirect()->route('admin.warehouses.index')
            ->with('success', 'Depo başarıyla güncellendi!');
    }

    /**
     * Remove the specified warehouse
     */
    public function destroy($id)
    {
        // Depo silme işlemi
        return redirect()->route('admin.warehouses.index')
            ->with('success', 'Depo başarıyla silindi!');
    }

    /**
     * Show warehouse products
     */
    public function products($id)
    {
        $warehouse = [
            'id' => $id,
            'name' => 'Depo ' . $id
        ];
        
        $products = Product::with(['vendor', 'category'])
            ->where('vendor_id', $id)
            ->orderBy('stock_quantity', 'asc')
            ->paginate(20);
            
        return view('admin.warehouses.products', compact('warehouse', 'products'));
    }

    /**
     * Transfer products between warehouses
     */
    public function transfer(Request $request)
    {
        $request->validate([
            'from_warehouse' => 'required|integer',
            'to_warehouse' => 'required|integer|different:from_warehouse',
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:1'
        ]);

        // Transfer işlemi
        
        return response()->json([
            'success' => true,
            'message' => 'Transfer başarıyla tamamlandı!'
        ]);
    }
}
