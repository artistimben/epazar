<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CarrierController extends Controller
{
    /**
     * Kargo şirketleri listesi
     */
    public function index()
    {
        try {
            $carriers = DB::connection('products_db')
                ->table('carriers')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get();

            return view('admin.carriers.index', compact('carriers'));
        } catch (\Exception $e) {
            Log::error('Admin carrier index error: ' . $e->getMessage());
            return back()->with('error', 'Kargo şirketleri yüklenirken hata oluştu.');
        }
    }

    /**
     * Yeni kargo şirketi formu
     */
    public function create()
    {
        return view('admin.carriers.create');
    }

    /**
     * Kargo şirketi kaydet
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'code' => 'required|string|max:50',
            'logo' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'website' => 'nullable|url|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
            'pricing_type' => 'required|in:desi,kg,fixed,desi_kg',
            'base_price' => 'required|numeric|min:0',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        try {
            $code = $request->code ?: Str::slug($request->name);
            
            // Kod benzersizlik kontrolü (cross-database için manuel kontrol)
            $existingCarrier = DB::connection('products_db')
                ->table('carriers')
                ->where('code', $code)
                ->first();
            
            if ($existingCarrier) {
                return back()->withInput()->with('error', 'Bu kod zaten kullanılıyor. Lütfen farklı bir kod girin.');
            }

            $carrierId = DB::connection('products_db')
                ->table('carriers')
                ->insertGetId([
                    'name' => $request->name,
                    'code' => $code,
                    'logo' => $request->logo,
                    'description' => $request->description,
                    'website' => $request->website,
                    'phone' => $request->phone,
                    'email' => $request->email,
                    'pricing_type' => $request->pricing_type,
                    'base_price' => $request->base_price,
                    'is_active' => $request->has('is_active') ? 1 : 0,
                    'sort_order' => $request->sort_order ?? 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

            return redirect()->route('admin.carriers.index')
                ->with('success', 'Kargo şirketi başarıyla eklendi.');
        } catch (\Exception $e) {
            Log::error('Admin carrier store error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Kargo şirketi eklenirken hata oluştu: ' . $e->getMessage());
        }
    }

    /**
     * Kargo şirketi düzenleme formu
     */
    public function edit($id)
    {
        try {
            $carrier = DB::connection('products_db')
                ->table('carriers')
                ->where('id', $id)
                ->first();

            if (!$carrier) {
                return redirect()->route('admin.carriers.index')
                    ->with('error', 'Kargo şirketi bulunamadı.');
            }

            $pricing = DB::connection('products_db')
                ->table('carrier_pricing')
                ->where('carrier_id', $id)
                ->orderBy('type')
                ->orderBy('min_value')
                ->get();

            return view('admin.carriers.edit', compact('carrier', 'pricing'));
        } catch (\Exception $e) {
            Log::error('Admin carrier edit error: ' . $e->getMessage());
            return back()->with('error', 'Kargo şirketi yüklenirken hata oluştu.');
        }
    }

    /**
     * Kargo şirketi güncelle
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'code' => 'required|string|max:50',
            'logo' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'website' => 'nullable|url|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
            'pricing_type' => 'required|in:desi,kg,fixed,desi_kg',
            'base_price' => 'required|numeric|min:0',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        try {
            // Kod benzersizlik kontrolü (cross-database için manuel kontrol)
            $existingCarrier = DB::connection('products_db')
                ->table('carriers')
                ->where('code', $request->code)
                ->where('id', '!=', $id)
                ->first();
            
            if ($existingCarrier) {
                return back()->withInput()->with('error', 'Bu kod zaten kullanılıyor. Lütfen farklı bir kod girin.');
            }
            DB::connection('products_db')
                ->table('carriers')
                ->where('id', $id)
                ->update([
                    'name' => $request->name,
                    'code' => $request->code,
                    'logo' => $request->logo,
                    'description' => $request->description,
                    'website' => $request->website,
                    'phone' => $request->phone,
                    'email' => $request->email,
                    'pricing_type' => $request->pricing_type,
                    'base_price' => $request->base_price,
                    'is_active' => $request->has('is_active') ? 1 : 0,
                    'sort_order' => $request->sort_order ?? 0,
                    'updated_at' => now(),
                ]);

            return redirect()->route('admin.carriers.index')
                ->with('success', 'Kargo şirketi başarıyla güncellendi.');
        } catch (\Exception $e) {
            Log::error('Admin carrier update error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Kargo şirketi güncellenirken hata oluştu: ' . $e->getMessage());
        }
    }

    /**
     * Kargo şirketi sil
     */
    public function destroy($id)
    {
        try {
            // Kargo şirketini kullanan ürün var mı kontrol et
            $productCount = DB::connection('products_db')
                ->table('products')
                ->where('carrier_id', $id)
                ->count();

            if ($productCount > 0) {
                return back()->with('error', 'Bu kargo şirketi ' . $productCount . ' üründe kullanılıyor. Önce ürünlerden kaldırın.');
            }

            DB::connection('products_db')
                ->table('carrier_pricing')
                ->where('carrier_id', $id)
                ->delete();

            DB::connection('products_db')
                ->table('carriers')
                ->where('id', $id)
                ->delete();

            return redirect()->route('admin.carriers.index')
                ->with('success', 'Kargo şirketi başarıyla silindi.');
        } catch (\Exception $e) {
            Log::error('Admin carrier destroy error: ' . $e->getMessage());
            return back()->with('error', 'Kargo şirketi silinirken hata oluştu: ' . $e->getMessage());
        }
    }

    /**
     * Fiyatlandırma kaydet
     */
    public function storePricing(Request $request, $carrierId)
    {
        $request->validate([
            'type' => 'required|in:desi,kg',
            'min_value' => 'required|numeric|min:0',
            'max_value' => 'nullable|numeric|min:0|gt:min_value',
            'price' => 'required|numeric|min:0',
            'price_per_unit' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        try {
            DB::connection('products_db')
                ->table('carrier_pricing')
                ->insert([
                    'carrier_id' => $carrierId,
                    'type' => $request->type,
                    'min_value' => $request->min_value,
                    'max_value' => $request->max_value,
                    'price' => $request->price,
                    'price_per_unit' => $request->price_per_unit,
                    'is_active' => $request->has('is_active') ? 1 : 0,
                    'sort_order' => $request->sort_order ?? 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

            return back()->with('success', 'Fiyatlandırma başarıyla eklendi.');
        } catch (\Exception $e) {
            Log::error('Admin carrier pricing store error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Fiyatlandırma eklenirken hata oluştu: ' . $e->getMessage());
        }
    }

    /**
     * Fiyatlandırma güncelle
     */
    public function updatePricing(Request $request, $carrierId, $pricingId)
    {
        $request->validate([
            'type' => 'required|in:desi,kg',
            'min_value' => 'required|numeric|min:0',
            'max_value' => 'nullable|numeric|min:0|gt:min_value',
            'price' => 'required|numeric|min:0',
            'price_per_unit' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        try {
            DB::connection('products_db')
                ->table('carrier_pricing')
                ->where('id', $pricingId)
                ->where('carrier_id', $carrierId)
                ->update([
                    'type' => $request->type,
                    'min_value' => $request->min_value,
                    'max_value' => $request->max_value,
                    'price' => $request->price,
                    'price_per_unit' => $request->price_per_unit,
                    'is_active' => $request->has('is_active') ? 1 : 0,
                    'sort_order' => $request->sort_order ?? 0,
                    'updated_at' => now(),
                ]);

            return back()->with('success', 'Fiyatlandırma başarıyla güncellendi.');
        } catch (\Exception $e) {
            Log::error('Admin carrier pricing update error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Fiyatlandırma güncellenirken hata oluştu: ' . $e->getMessage());
        }
    }

    /**
     * Fiyatlandırma sil
     */
    public function destroyPricing($carrierId, $pricingId)
    {
        try {
            DB::connection('products_db')
                ->table('carrier_pricing')
                ->where('id', $pricingId)
                ->where('carrier_id', $carrierId)
                ->delete();

            return back()->with('success', 'Fiyatlandırma başarıyla silindi.');
        } catch (\Exception $e) {
            Log::error('Admin carrier pricing destroy error: ' . $e->getMessage());
            return back()->with('error', 'Fiyatlandırma silinirken hata oluştu: ' . $e->getMessage());
        }
    }

    /**
     * Kargo fiyatı hesapla (AJAX)
     */
    public function calculatePrice(Request $request)
    {
        $request->validate([
            'carrier_id' => 'required|integer',
            'desi' => 'nullable|numeric|min:0',
            'weight' => 'nullable|numeric|min:0',
        ]);

        try {
            $carrier = DB::connection('products_db')
                ->table('carriers')
                ->where('id', $request->carrier_id)
                ->where('is_active', 1)
                ->first();

            if (!$carrier) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kargo şirketi bulunamadı.',
                ], 404);
            }

            $price = $carrier->base_price;

            // Desi bazlı fiyatlandırma
            if ($request->desi && in_array($carrier->pricing_type, ['desi', 'desi_kg'])) {
                $desiPricing = DB::connection('products_db')
                    ->table('carrier_pricing')
                    ->where('carrier_id', $request->carrier_id)
                    ->where('type', 'desi')
                    ->where('is_active', 1)
                    ->where('min_value', '<=', $request->desi)
                    ->where(function($query) use ($request) {
                        $query->whereNull('max_value')
                              ->orWhere('max_value', '>=', $request->desi);
                    })
                    ->orderBy('min_value', 'desc')
                    ->first();

                if ($desiPricing) {
                    $price = $desiPricing->price;
                    if ($desiPricing->price_per_unit && $request->desi > $desiPricing->min_value) {
                        $extraUnits = $request->desi - $desiPricing->min_value;
                        $price += $extraUnits * $desiPricing->price_per_unit;
                    }
                }
            }

            // KG bazlı fiyatlandırma
            if ($request->weight && in_array($carrier->pricing_type, ['kg', 'desi_kg'])) {
                $kgPricing = DB::connection('products_db')
                    ->table('carrier_pricing')
                    ->where('carrier_id', $request->carrier_id)
                    ->where('type', 'kg')
                    ->where('is_active', 1)
                    ->where('min_value', '<=', $request->weight)
                    ->where(function($query) use ($request) {
                        $query->whereNull('max_value')
                              ->orWhere('max_value', '>=', $request->weight);
                    })
                    ->orderBy('min_value', 'desc')
                    ->first();

                if ($kgPricing) {
                    $kgPrice = $kgPricing->price;
                    if ($kgPricing->price_per_unit && $request->weight > $kgPricing->min_value) {
                        $extraUnits = $request->weight - $kgPricing->min_value;
                        $kgPrice += $extraUnits * $kgPricing->price_per_unit;
                    }
                    // Desi ve KG varsa en yüksek olanı al
                    $price = max($price, $kgPrice);
                }
            }

            return response()->json([
                'success' => true,
                'price' => round($price, 2),
            ]);
        } catch (\Exception $e) {
            Log::error('Admin carrier calculate price error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Fiyat hesaplanırken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }
}
