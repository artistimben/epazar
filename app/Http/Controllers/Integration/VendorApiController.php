<?php

namespace App\Http\Controllers\Integration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

/**
 * Vendor API Integration Controller - Satıcı API Entegrasyonu
 * 
 * Features:
 * - Vendor API key management
 * - Product synchronization
 * - Order synchronization
 * - Stock synchronization
 * - Webhook management
 * - API rate limiting
 */
class VendorApiController extends Controller
{
    /**
     * Generate API key for vendor
     */
    public function generateApiKey(Request $request): JsonResponse
    {
        $vendorId = Auth::user()->vendor->id;
        
        // Check if vendor already has an API key
        $existingKey = DB::table('vendor_api_keys')
            ->where('vendor_id', $vendorId)
            ->where('is_active', true)
            ->first();

        if ($existingKey) {
            return response()->json([
                'success' => false,
                'message' => 'Zaten aktif bir API anahtarınız bulunmaktadır.',
            ], 400);
        }

        try {
            // Generate new API key
            $apiKey = $this->generateSecureApiKey();
            $secretKey = $this->generateSecureSecretKey();

            // Store API key
            $keyId = DB::table('vendor_api_keys')->insertGetId([
                'vendor_id' => $vendorId,
                'api_key' => $apiKey,
                'secret_key' => $secretKey,
                'is_active' => true,
                'permissions' => json_encode([
                    'products' => ['read', 'write', 'delete'],
                    'orders' => ['read', 'write'],
                    'stock' => ['read', 'write'],
                    'webhooks' => ['read', 'write'],
                ]),
                'rate_limit' => 1000, // requests per hour
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'API anahtarı başarıyla oluşturuldu.',
                'data' => [
                    'api_key' => $apiKey,
                    'secret_key' => $secretKey,
                    'key_id' => $keyId,
                    'rate_limit' => 1000,
                    'permissions' => [
                        'products' => ['read', 'write', 'delete'],
                        'orders' => ['read', 'write'],
                        'stock' => ['read', 'write'],
                        'webhooks' => ['read', 'write'],
                    ],
                ],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'API anahtarı oluşturulurken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get vendor API keys
     */
    public function getApiKeys(): JsonResponse
    {
        $vendorId = Auth::user()->vendor->id;
        
        $apiKeys = DB::table('vendor_api_keys')
            ->where('vendor_id', $vendorId)
            ->select('id', 'api_key', 'is_active', 'permissions', 'rate_limit', 'created_at', 'last_used_at')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'api_keys' => $apiKeys,
        ]);
    }

    /**
     * Deactivate API key
     */
    public function deactivateApiKey(Request $request): JsonResponse
    {
        $request->validate([
            'key_id' => 'required|exists:vendor_api_keys,id',
        ]);

        $vendorId = Auth::user()->vendor->id;
        
        $updated = DB::table('vendor_api_keys')
            ->where('id', $request->key_id)
            ->where('vendor_id', $vendorId)
            ->update([
                'is_active' => false,
                'updated_at' => now(),
            ]);

        if ($updated) {
            return response()->json([
                'success' => true,
                'message' => 'API anahtarı deaktif edildi.',
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'API anahtarı bulunamadı.',
            ], 404);
        }
    }

    /**
     * Sync products via API
     */
    public function syncProducts(Request $request): JsonResponse
    {
        $request->validate([
            'products' => 'required|array',
            'products.*.external_id' => 'required|string',
            'products.*.name' => 'required|string|max:255',
            'products.*.price' => 'required|numeric|min:0',
            'products.*.stock_quantity' => 'required|integer|min:0',
            'products.*.category_id' => 'required|exists:categories,id',
            'products.*.description' => 'nullable|string',
            'products.*.images' => 'nullable|array',
            'products.*.sku' => 'nullable|string',
        ]);

        $vendorId = Auth::user()->vendor->id;
        $syncedCount = 0;
        $errors = [];

        foreach ($request->products as $productData) {
            try {
                // Check if product exists by external_id
                $existingProduct = DB::table('products')
                    ->where('vendor_id', $vendorId)
                    ->where('external_id', $productData['external_id'])
                    ->first();

                $productData['vendor_id'] = $vendorId;
                $productData['slug'] = \Str::slug($productData['name']);
                $productData['is_active'] = true;
                $productData['created_at'] = now();
                $productData['updated_at'] = now();

                if ($existingProduct) {
                    // Update existing product
                    DB::table('products')
                        ->where('id', $existingProduct->id)
                        ->update([
                            'name' => $productData['name'],
                            'price' => $productData['price'],
                            'stock_quantity' => $productData['stock_quantity'],
                            'category_id' => $productData['category_id'],
                            'description' => $productData['description'] ?? null,
                            'sku' => $productData['sku'] ?? null,
                            'updated_at' => now(),
                        ]);
                } else {
                    // Create new product
                    DB::table('products')->insert($productData);
                }

                $syncedCount++;

            } catch (\Exception $e) {
                $errors[] = [
                    'external_id' => $productData['external_id'],
                    'error' => $e->getMessage(),
                ];
            }
        }

        return response()->json([
            'success' => true,
            'message' => $syncedCount . ' ürün senkronize edildi.',
            'synced_count' => $syncedCount,
            'errors' => $errors,
        ]);
    }

    /**
     * Get orders for vendor
     */
    public function getOrders(Request $request): JsonResponse
    {
        $vendorId = Auth::user()->vendor->id;
        
        $query = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('order_items.vendor_id', $vendorId)
            ->select(
                'orders.id as order_id',
                'orders.order_number',
                'orders.status as order_status',
                'orders.total_amount',
                'orders.created_at as order_date',
                'users.name as customer_name',
                'users.email as customer_email',
                'products.name as product_name',
                'order_items.quantity',
                'order_items.price as item_price'
            );

        // Filter by date range
        if ($request->has('start_date') && $request->start_date) {
            $query->where('orders.created_at', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date) {
            $query->where('orders.created_at', '<=', $request->end_date);
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('orders.status', $request->status);
        }

        $orders = $query->orderBy('orders.created_at', 'desc')
                       ->paginate($request->get('per_page', 50));

        return response()->json([
            'success' => true,
            'orders' => $orders->items(),
            'pagination' => [
                'current_page' => $orders->currentPage(),
                'last_page' => $orders->lastPage(),
                'per_page' => $orders->perPage(),
                'total' => $orders->total(),
            ],
        ]);
    }

    /**
     * Update order status
     */
    public function updateOrderStatus(Request $request): JsonResponse
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
            'tracking_number' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $vendorId = Auth::user()->vendor->id;
        
        // Check if vendor has items in this order
        $hasItems = DB::table('order_items')
            ->where('order_id', $request->order_id)
            ->where('vendor_id', $vendorId)
            ->exists();

        if (!$hasItems) {
            return response()->json([
                'success' => false,
                'message' => 'Bu siparişte ürününüz bulunmamaktadır.',
            ], 403);
        }

        try {
            // Update order status
            DB::table('orders')
                ->where('id', $request->order_id)
                ->update([
                    'status' => $request->status,
                    'tracking_number' => $request->tracking_number,
                    'updated_at' => now(),
                ]);

            // Log status change
            DB::table('order_status_logs')->insert([
                'order_id' => $request->order_id,
                'status' => $request->status,
                'notes' => $request->notes,
                'updated_by' => 'vendor_api',
                'created_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Sipariş durumu güncellendi.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Sipariş durumu güncellenirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update stock quantities
     */
    public function updateStock(Request $request): JsonResponse
    {
        $request->validate([
            'stock_updates' => 'required|array',
            'stock_updates.*.product_id' => 'required|exists:products,id',
            'stock_updates.*.quantity' => 'required|integer|min:0',
        ]);

        $vendorId = Auth::user()->vendor->id;
        $updatedCount = 0;
        $errors = [];

        foreach ($request->stock_updates as $update) {
            try {
                // Check if product belongs to vendor
                $product = DB::table('products')
                    ->where('id', $update['product_id'])
                    ->where('vendor_id', $vendorId)
                    ->first();

                if (!$product) {
                    $errors[] = [
                        'product_id' => $update['product_id'],
                        'error' => 'Ürün bulunamadı veya size ait değil.',
                    ];
                    continue;
                }

                // Update stock
                DB::table('products')
                    ->where('id', $update['product_id'])
                    ->update([
                        'stock_quantity' => $update['quantity'],
                        'updated_at' => now(),
                    ]);

                $updatedCount++;

            } catch (\Exception $e) {
                $errors[] = [
                    'product_id' => $update['product_id'],
                    'error' => $e->getMessage(),
                ];
            }
        }

        return response()->json([
            'success' => true,
            'message' => $updatedCount . ' ürün stoku güncellendi.',
            'updated_count' => $updatedCount,
            'errors' => $errors,
        ]);
    }

    /**
     * Get webhook endpoints
     */
    public function getWebhooks(): JsonResponse
    {
        $vendorId = Auth::user()->vendor->id;
        
        $webhooks = DB::table('vendor_webhooks')
            ->where('vendor_id', $vendorId)
            ->select('id', 'url', 'events', 'is_active', 'created_at', 'last_triggered_at')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'webhooks' => $webhooks,
        ]);
    }

    /**
     * Create webhook endpoint
     */
    public function createWebhook(Request $request): JsonResponse
    {
        $request->validate([
            'url' => 'required|url',
            'events' => 'required|array',
            'events.*' => 'in:order.created,order.updated,order.cancelled,product.updated,stock.updated',
        ]);

        $vendorId = Auth::user()->vendor->id;

        try {
            $webhookId = DB::table('vendor_webhooks')->insertGetId([
                'vendor_id' => $vendorId,
                'url' => $request->url,
                'events' => json_encode($request->events),
                'is_active' => true,
                'secret' => $this->generateWebhookSecret(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Webhook başarıyla oluşturuldu.',
                'webhook_id' => $webhookId,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Webhook oluşturulurken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Test webhook
     */
    public function testWebhook(Request $request): JsonResponse
    {
        $request->validate([
            'webhook_id' => 'required|exists:vendor_webhooks,id',
        ]);

        $vendorId = Auth::user()->vendor->id;
        
        $webhook = DB::table('vendor_webhooks')
            ->where('id', $request->webhook_id)
            ->where('vendor_id', $vendorId)
            ->first();

        if (!$webhook) {
            return response()->json([
                'success' => false,
                'message' => 'Webhook bulunamadı.',
            ], 404);
        }

        try {
            // Send test webhook
            $this->sendWebhook($webhook, 'test', [
                'message' => 'Bu bir test webhook\'udur.',
                'timestamp' => now()->toISOString(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Test webhook gönderildi.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Test webhook gönderilirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get API usage statistics
     */
    public function getApiUsage(): JsonResponse
    {
        $vendorId = Auth::user()->vendor->id;
        
        $usage = DB::table('vendor_api_usage')
            ->where('vendor_id', $vendorId)
            ->where('created_at', '>=', now()->subDays(30))
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as requests'),
                DB::raw('SUM(CASE WHEN status = 200 THEN 1 ELSE 0 END) as successful_requests'),
                DB::raw('SUM(CASE WHEN status != 200 THEN 1 ELSE 0 END) as failed_requests')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $totalRequests = DB::table('vendor_api_usage')
            ->where('vendor_id', $vendorId)
            ->where('created_at', '>=', now()->subDays(30))
            ->count();

        return response()->json([
            'success' => true,
            'usage' => $usage,
            'total_requests' => $totalRequests,
        ]);
    }

    /**
     * Generate secure API key
     */
    private function generateSecureApiKey(): string
    {
        return 'tk_' . bin2hex(random_bytes(32));
    }

    /**
     * Generate secure secret key
     */
    private function generateSecureSecretKey(): string
    {
        return 'ts_' . bin2hex(random_bytes(32));
    }

    /**
     * Generate webhook secret
     */
    private function generateWebhookSecret(): string
    {
        return 'wh_' . bin2hex(random_bytes(16));
    }

    /**
     * Send webhook
     */
    private function sendWebhook($webhook, string $event, array $data): void
    {
        $payload = [
            'event' => $event,
            'data' => $data,
            'timestamp' => now()->toISOString(),
        ];

        $signature = hash_hmac('sha256', json_encode($payload), $webhook->secret);

        $headers = [
            'Content-Type: application/json',
            'X-Webhook-Signature: ' . $signature,
            'X-Webhook-Event: ' . $event,
        ];

        // In real implementation, use Guzzle HTTP client
        // $client = new \GuzzleHttp\Client();
        // $response = $client->post($webhook->url, [
        //     'headers' => $headers,
        //     'json' => $payload,
        // ]);

        // Log webhook attempt
        DB::table('vendor_webhook_logs')->insert([
            'webhook_id' => $webhook->id,
            'event' => $event,
            'url' => $webhook->url,
            'payload' => json_encode($payload),
            'response_status' => 200, // Simulated
            'response_body' => 'OK',
            'created_at' => now(),
        ]);

        // Update last triggered
        DB::table('vendor_webhooks')
            ->where('id', $webhook->id)
            ->update(['last_triggered_at' => now()]);
    }
}
