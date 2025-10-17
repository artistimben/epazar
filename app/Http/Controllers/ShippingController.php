<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

/**
 * Shipping Controller - Kargo ve Teslimat Yönetimi
 * 
 * Features:
 * - Shipping methods
 * - Shipping zones
 * - Shipping rates
 * - Order tracking
 * - Delivery management
 * - Shipping analytics
 */
class ShippingController extends Controller
{
    /**
     * Display shipping methods
     */
    public function index(): View
    {
        $shippingMethods = DB::table('shipping_methods')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('shipping.index', compact('shippingMethods'));
    }

    /**
     * Calculate shipping cost
     */
    public function calculate(Request $request): JsonResponse
    {
        $request->validate([
            'shipping_method_id' => 'required|exists:shipping_methods,id',
            'weight' => 'required|numeric|min:0',
            'dimensions' => 'required|array',
            'dimensions.length' => 'required|numeric|min:0',
            'dimensions.width' => 'required|numeric|min:0',
            'dimensions.height' => 'required|numeric|min:0',
            'destination_city' => 'required|string',
            'destination_district' => 'required|string',
            'order_value' => 'required|numeric|min:0',
        ]);

        $shippingMethod = DB::table('shipping_methods')
            ->where('id', $request->shipping_method_id)
            ->where('is_active', true)
            ->first();

        if (!$shippingMethod) {
            return response()->json([
                'success' => false,
                'message' => 'Geçersiz kargo yöntemi.',
            ], 400);
        }

        try {
            $shippingCost = $this->calculateShippingCost(
                $shippingMethod,
                $request->weight,
                $request->dimensions,
                $request->destination_city,
                $request->destination_district,
                $request->order_value
            );

            $estimatedDelivery = $this->calculateEstimatedDelivery(
                $shippingMethod,
                $request->destination_city,
                $request->destination_district
            );

            return response()->json([
                'success' => true,
                'shipping_cost' => $shippingCost,
                'estimated_delivery' => $estimatedDelivery,
                'shipping_method' => $shippingMethod,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Kargo hesaplama sırasında hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Calculate shipping cost based on method and parameters
     */
    private function calculateShippingCost($shippingMethod, $weight, $dimensions, $city, $district, $orderValue): float
    {
        $baseCost = $shippingMethod->base_cost;
        $costPerKg = $shippingMethod->cost_per_kg;
        $costPerCm3 = $shippingMethod->cost_per_cm3;
        $free_shipping_threshold = $shippingMethod->free_shipping_threshold;

        // Check if order qualifies for free shipping
        if ($free_shipping_threshold && $orderValue >= $free_shipping_threshold) {
            return 0;
        }

        // Calculate weight-based cost
        $weightCost = $weight * $costPerKg;

        // Calculate volume-based cost
        $volume = $dimensions['length'] * $dimensions['width'] * $dimensions['height'];
        $volumeCost = $volume * $costPerCm3;

        // Get zone multiplier
        $zoneMultiplier = $this->getZoneMultiplier($city, $district);

        // Calculate total cost
        $totalCost = ($baseCost + $weightCost + $volumeCost) * $zoneMultiplier;

        // Apply minimum and maximum limits
        if ($shippingMethod->min_cost && $totalCost < $shippingMethod->min_cost) {
            $totalCost = $shippingMethod->min_cost;
        }

        if ($shippingMethod->max_cost && $totalCost > $shippingMethod->max_cost) {
            $totalCost = $shippingMethod->max_cost;
        }

        return round($totalCost, 2);
    }

    /**
     * Get zone multiplier for shipping cost
     */
    private function getZoneMultiplier($city, $district): float
    {
        $zone = DB::table('shipping_zones')
            ->where('city', $city)
            ->where('district', $district)
            ->first();

        return $zone ? $zone->multiplier : 1.0;
    }

    /**
     * Calculate estimated delivery time
     */
    private function calculateEstimatedDelivery($shippingMethod, $city, $district): array
    {
        $baseDays = $shippingMethod->delivery_days;
        $zone = DB::table('shipping_zones')
            ->where('city', $city)
            ->where('district', $district)
            ->first();

        $additionalDays = $zone ? $zone->additional_days : 0;
        $totalDays = $baseDays + $additionalDays;

        $deliveryDate = now()->addDays($totalDays);

        return [
            'days' => $totalDays,
            'date' => $deliveryDate->format('Y-m-d'),
            'formatted_date' => $deliveryDate->format('d.m.Y'),
        ];
    }

    /**
     * Create shipping label
     */
    public function createLabel(Request $request): JsonResponse
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'shipping_method_id' => 'required|exists:shipping_methods,id',
            'tracking_number' => 'nullable|string|unique:shipping_labels,tracking_number',
        ]);

        $order = DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->where('orders.id', $request->order_id)
            ->select('orders.*', 'users.name as customer_name', 'users.phone as customer_phone')
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Sipariş bulunamadı.',
            ], 404);
        }

        try {
            // Generate tracking number if not provided
            $trackingNumber = $request->tracking_number ?: $this->generateTrackingNumber();

            // Create shipping label
            $labelId = DB::table('shipping_labels')->insertGetId([
                'order_id' => $order->id,
                'shipping_method_id' => $request->shipping_method_id,
                'tracking_number' => $trackingNumber,
                'status' => 'created',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Update order status
            DB::table('orders')
                ->where('id', $order->id)
                ->update([
                    'status' => 'shipped',
                    'tracking_number' => $trackingNumber,
                    'shipped_at' => now(),
                    'updated_at' => now(),
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Kargo etiketi oluşturuldu.',
                'label_id' => $labelId,
                'tracking_number' => $trackingNumber,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Kargo etiketi oluşturulurken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Generate tracking number
     */
    private function generateTrackingNumber(): string
    {
        $prefix = 'TRK';
        $timestamp = time();
        $random = rand(1000, 9999);
        
        return $prefix . $timestamp . $random;
    }

    /**
     * Track shipment
     */
    public function track($trackingNumber): View
    {
        $label = DB::table('shipping_labels')
            ->join('orders', 'shipping_labels.order_id', '=', 'orders.id')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->join('shipping_methods', 'shipping_labels.shipping_method_id', '=', 'shipping_methods.id')
            ->where('shipping_labels.tracking_number', $trackingNumber)
            ->select(
                'shipping_labels.*',
                'orders.order_number',
                'orders.shipping_address',
                'orders.status as order_status',
                'users.name as customer_name',
                'shipping_methods.name as shipping_method_name'
            )
            ->first();

        if (!$label) {
            abort(404, 'Kargo takip numarası bulunamadı');
        }

        // Get tracking history
        $trackingHistory = DB::table('shipping_tracking')
            ->where('tracking_number', $trackingNumber)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('shipping.track', compact('label', 'trackingHistory'));
    }

    /**
     * Update tracking status
     */
    public function updateTracking(Request $request): JsonResponse
    {
        $request->validate([
            'tracking_number' => 'required|string',
            'status' => 'required|string',
            'location' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $label = DB::table('shipping_labels')
            ->where('tracking_number', $request->tracking_number)
            ->first();

        if (!$label) {
            return response()->json([
                'success' => false,
                'message' => 'Kargo etiketi bulunamadı.',
            ], 404);
        }

        try {
            // Update label status
            DB::table('shipping_labels')
                ->where('tracking_number', $request->tracking_number)
                ->update([
                    'status' => $request->status,
                    'updated_at' => now(),
                ]);

            // Add tracking history
            DB::table('shipping_tracking')->insert([
                'tracking_number' => $request->tracking_number,
                'status' => $request->status,
                'location' => $request->location,
                'description' => $request->description,
                'created_at' => now(),
            ]);

            // Update order status if delivered
            if ($request->status === 'delivered') {
                DB::table('orders')
                    ->where('id', $label->order_id)
                    ->update([
                        'status' => 'delivered',
                        'delivered_at' => now(),
                        'updated_at' => now(),
                    ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Kargo durumu güncellendi.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Kargo durumu güncellenirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get shipping methods for admin
     */
    public function adminIndex(): View
    {
        $shippingMethods = DB::table('shipping_methods')
            ->orderBy('sort_order')
            ->get();

        $shippingZones = DB::table('shipping_zones')
            ->orderBy('city')
            ->orderBy('district')
            ->get();

        return view('admin.shipping.index', compact('shippingMethods', 'shippingZones'));
    }

    /**
     * Create shipping method
     */
    public function createMethod(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'base_cost' => 'required|numeric|min:0',
            'cost_per_kg' => 'required|numeric|min:0',
            'cost_per_cm3' => 'required|numeric|min:0',
            'min_cost' => 'nullable|numeric|min:0',
            'max_cost' => 'nullable|numeric|min:0',
            'free_shipping_threshold' => 'nullable|numeric|min:0',
            'delivery_days' => 'required|integer|min:1',
            'sort_order' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ]);

        try {
            $methodId = DB::table('shipping_methods')->insertGetId([
                'name' => $request->name,
                'description' => $request->description,
                'base_cost' => $request->base_cost,
                'cost_per_kg' => $request->cost_per_kg,
                'cost_per_cm3' => $request->cost_per_cm3,
                'min_cost' => $request->min_cost,
                'max_cost' => $request->max_cost,
                'free_shipping_threshold' => $request->free_shipping_threshold,
                'delivery_days' => $request->delivery_days,
                'sort_order' => $request->sort_order,
                'is_active' => $request->has('is_active'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Kargo yöntemi oluşturuldu.',
                'method_id' => $methodId,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Kargo yöntemi oluşturulurken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update shipping method
     */
    public function updateMethod(Request $request, $id): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'base_cost' => 'required|numeric|min:0',
            'cost_per_kg' => 'required|numeric|min:0',
            'cost_per_cm3' => 'required|numeric|min:0',
            'min_cost' => 'nullable|numeric|min:0',
            'max_cost' => 'nullable|numeric|min:0',
            'free_shipping_threshold' => 'nullable|numeric|min:0',
            'delivery_days' => 'required|integer|min:1',
            'sort_order' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $method = DB::table('shipping_methods')->where('id', $id)->first();

        if (!$method) {
            return response()->json([
                'success' => false,
                'message' => 'Kargo yöntemi bulunamadı.',
            ], 404);
        }

        try {
            DB::table('shipping_methods')
                ->where('id', $id)
                ->update([
                    'name' => $request->name,
                    'description' => $request->description,
                    'base_cost' => $request->base_cost,
                    'cost_per_kg' => $request->cost_per_kg,
                    'cost_per_cm3' => $request->cost_per_cm3,
                    'min_cost' => $request->min_cost,
                    'max_cost' => $request->max_cost,
                    'free_shipping_threshold' => $request->free_shipping_threshold,
                    'delivery_days' => $request->delivery_days,
                    'sort_order' => $request->sort_order,
                    'is_active' => $request->has('is_active'),
                    'updated_at' => now(),
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Kargo yöntemi güncellendi.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Kargo yöntemi güncellenirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete shipping method
     */
    public function deleteMethod($id): JsonResponse
    {
        $method = DB::table('shipping_methods')->where('id', $id)->first();

        if (!$method) {
            return response()->json([
                'success' => false,
                'message' => 'Kargo yöntemi bulunamadı.',
            ], 404);
        }

        try {
            DB::table('shipping_methods')->where('id', $id)->delete();

            return response()->json([
                'success' => true,
                'message' => 'Kargo yöntemi silindi.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Kargo yöntemi silinirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create shipping zone
     */
    public function createZone(Request $request): JsonResponse
    {
        $request->validate([
            'city' => 'required|string|max:255',
            'district' => 'required|string|max:255',
            'multiplier' => 'required|numeric|min:0',
            'additional_days' => 'required|integer|min:0',
        ]);

        try {
            $zoneId = DB::table('shipping_zones')->insertGetId([
                'city' => $request->city,
                'district' => $request->district,
                'multiplier' => $request->multiplier,
                'additional_days' => $request->additional_days,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Kargo bölgesi oluşturuldu.',
                'zone_id' => $zoneId,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Kargo bölgesi oluşturulurken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update shipping zone
     */
    public function updateZone(Request $request, $id): JsonResponse
    {
        $request->validate([
            'city' => 'required|string|max:255',
            'district' => 'required|string|max:255',
            'multiplier' => 'required|numeric|min:0',
            'additional_days' => 'required|integer|min:0',
        ]);

        $zone = DB::table('shipping_zones')->where('id', $id)->first();

        if (!$zone) {
            return response()->json([
                'success' => false,
                'message' => 'Kargo bölgesi bulunamadı.',
            ], 404);
        }

        try {
            DB::table('shipping_zones')
                ->where('id', $id)
                ->update([
                    'city' => $request->city,
                    'district' => $request->district,
                    'multiplier' => $request->multiplier,
                    'additional_days' => $request->additional_days,
                    'updated_at' => now(),
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Kargo bölgesi güncellendi.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Kargo bölgesi güncellenirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete shipping zone
     */
    public function deleteZone($id): JsonResponse
    {
        $zone = DB::table('shipping_zones')->where('id', $id)->first();

        if (!$zone) {
            return response()->json([
                'success' => false,
                'message' => 'Kargo bölgesi bulunamadı.',
            ], 404);
        }

        try {
            DB::table('shipping_zones')->where('id', $id)->delete();

            return response()->json([
                'success' => true,
                'message' => 'Kargo bölgesi silindi.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Kargo bölgesi silinirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get shipping analytics
     */
    public function getAnalytics(): JsonResponse
    {
        $analytics = [
            'total_shipments' => DB::table('shipping_labels')->count(),
            'delivered_shipments' => DB::table('shipping_labels')->where('status', 'delivered')->count(),
            'in_transit_shipments' => DB::table('shipping_labels')->where('status', 'in_transit')->count(),
            'pending_shipments' => DB::table('shipping_labels')->where('status', 'pending')->count(),
            'average_delivery_time' => $this->calculateAverageDeliveryTime(),
            'shipping_methods_usage' => DB::table('shipping_labels')
                ->join('shipping_methods', 'shipping_labels.shipping_method_id', '=', 'shipping_methods.id')
                ->select('shipping_methods.name', DB::raw('COUNT(*) as count'))
                ->groupBy('shipping_methods.id', 'shipping_methods.name')
                ->orderBy('count', 'desc')
                ->get(),
            'delivery_by_zone' => DB::table('shipping_labels')
                ->join('orders', 'shipping_labels.order_id', '=', 'orders.id')
                ->select(DB::raw('SUBSTRING(orders.shipping_address, 1, 2) as zone'), DB::raw('COUNT(*) as count'))
                ->groupBy('zone')
                ->orderBy('count', 'desc')
                ->get(),
        ];

        return response()->json([
            'success' => true,
            'analytics' => $analytics,
        ]);
    }

    /**
     * Calculate average delivery time
     */
    private function calculateAverageDeliveryTime(): float
    {
        $deliveredOrders = DB::table('orders')
            ->where('status', 'delivered')
            ->whereNotNull('shipped_at')
            ->whereNotNull('delivered_at')
            ->get();

        if ($deliveredOrders->isEmpty()) {
            return 0;
        }

        $totalDays = 0;
        foreach ($deliveredOrders as $order) {
            $shippedAt = \Carbon\Carbon::parse($order->shipped_at);
            $deliveredAt = \Carbon\Carbon::parse($order->delivered_at);
            $totalDays += $shippedAt->diffInDays($deliveredAt);
        }

        return round($totalDays / $deliveredOrders->count(), 1);
    }
}
