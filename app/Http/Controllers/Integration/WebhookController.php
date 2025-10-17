<?php

namespace App\Http\Controllers\Integration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

/**
 * Webhook Controller - Webhook Sistemi
 * 
 * Features:
 * - Webhook management
 * - Event handling
 * - Signature verification
 * - Retry mechanism
 * - Webhook logs
 * - Real-time notifications
 */
class WebhookController extends Controller
{
    /**
     * Create webhook endpoint
     */
    public function createWebhook(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|url',
            'events' => 'required|array',
            'events.*' => 'in:order.created,order.updated,order.cancelled,product.created,product.updated,product.deleted,payment.completed,payment.failed,user.registered,user.updated',
            'secret' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'retry_count' => 'integer|min:0|max:5',
            'timeout' => 'integer|min:5|max:60',
        ]);

        try {
            $webhookData = [
                'name' => $request->name,
                'url' => $request->url,
                'events' => json_encode($request->events),
                'secret' => $request->secret ?: $this->generateWebhookSecret(),
                'is_active' => $request->has('is_active') ? $request->is_active : true,
                'retry_count' => $request->retry_count ?? 3,
                'timeout' => $request->timeout ?? 30,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $webhookId = DB::table('webhooks')->insertGetId($webhookData);

            return response()->json([
                'success' => true,
                'message' => 'Webhook başarıyla oluşturuldu.',
                'data' => [
                    'webhook_id' => $webhookId,
                    'secret' => $webhookData['secret'],
                ],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Webhook oluşturulurken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get webhooks
     */
    public function getWebhooks(Request $request): JsonResponse
    {
        $query = DB::table('webhooks');

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('is_active', $request->status === 'active');
        }

        // Filter by event
        if ($request->has('event') && $request->event) {
            $query->whereRaw("JSON_CONTAINS(events, ?)", [json_encode($request->event)]);
        }

        $webhooks = $query->orderBy('created_at', 'desc')
                         ->paginate(20);

        return response()->json([
            'success' => true,
            'webhooks' => $webhooks->items(),
            'pagination' => [
                'current_page' => $webhooks->currentPage(),
                'last_page' => $webhooks->lastPage(),
                'per_page' => $webhooks->perPage(),
                'total' => $webhooks->total(),
            ],
        ]);
    }

    /**
     * Update webhook
     */
    public function updateWebhook(Request $request, $id): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|url',
            'events' => 'required|array',
            'events.*' => 'in:order.created,order.updated,order.cancelled,product.created,product.updated,product.deleted,payment.completed,payment.failed,user.registered,user.updated',
            'secret' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'retry_count' => 'integer|min:0|max:5',
            'timeout' => 'integer|min:5|max:60',
        ]);

        $webhook = DB::table('webhooks')->where('id', $id)->first();

        if (!$webhook) {
            return response()->json([
                'success' => false,
                'message' => 'Webhook bulunamadı.',
            ], 404);
        }

        try {
            $updateData = [
                'name' => $request->name,
                'url' => $request->url,
                'events' => json_encode($request->events),
                'secret' => $request->secret ?: $webhook->secret,
                'is_active' => $request->has('is_active') ? $request->is_active : $webhook->is_active,
                'retry_count' => $request->retry_count ?? $webhook->retry_count,
                'timeout' => $request->timeout ?? $webhook->timeout,
                'updated_at' => now(),
            ];

            DB::table('webhooks')
                ->where('id', $id)
                ->update($updateData);

            return response()->json([
                'success' => true,
                'message' => 'Webhook başarıyla güncellendi.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Webhook güncellenirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete webhook
     */
    public function deleteWebhook($id): JsonResponse
    {
        $webhook = DB::table('webhooks')->where('id', $id)->first();

        if (!$webhook) {
            return response()->json([
                'success' => false,
                'message' => 'Webhook bulunamadı.',
            ], 404);
        }

        try {
            DB::table('webhooks')->where('id', $id)->delete();

            return response()->json([
                'success' => true,
                'message' => 'Webhook başarıyla silindi.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Webhook silinirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Test webhook
     */
    public function testWebhook(Request $request, $id): JsonResponse
    {
        $request->validate([
            'event' => 'required|string',
            'data' => 'nullable|array',
        ]);

        $webhook = DB::table('webhooks')->where('id', $id)->first();

        if (!$webhook) {
            return response()->json([
                'success' => false,
                'message' => 'Webhook bulunamadı.',
            ], 404);
        }

        try {
            $testData = $request->data ?? [
                'test' => true,
                'message' => 'Bu bir test webhook\'udur.',
                'timestamp' => now()->toISOString(),
            ];

            $result = $this->sendWebhook($webhook, $request->event, $testData);

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'message' => 'Test webhook başarıyla gönderildi.',
                    'response' => $result['response'],
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Test webhook gönderilemedi: ' . $result['error'],
                ], 400);
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Test webhook sırasında hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Trigger webhook event
     */
    public function triggerEvent(Request $request): JsonResponse
    {
        $request->validate([
            'event' => 'required|string',
            'data' => 'required|array',
            'webhook_ids' => 'nullable|array',
            'webhook_ids.*' => 'exists:webhooks,id',
        ]);

        try {
            $event = $request->event;
            $data = $request->data;
            $webhookIds = $request->webhook_ids;

            // Get webhooks that listen to this event
            $query = DB::table('webhooks')
                ->where('is_active', true)
                ->whereRaw("JSON_CONTAINS(events, ?)", [json_encode($event)]);

            if ($webhookIds) {
                $query->whereIn('id', $webhookIds);
            }

            $webhooks = $query->get();

            $results = [];
            foreach ($webhooks as $webhook) {
                $result = $this->sendWebhook($webhook, $event, $data);
                $results[] = [
                    'webhook_id' => $webhook->id,
                    'webhook_name' => $webhook->name,
                    'success' => $result['success'],
                    'error' => $result['error'] ?? null,
                ];
            }

            return response()->json([
                'success' => true,
                'message' => count($webhooks) . ' webhook tetiklendi.',
                'results' => $results,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Webhook tetiklenirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get webhook logs
     */
    public function getWebhookLogs(Request $request): JsonResponse
    {
        $query = DB::table('webhook_logs')
            ->join('webhooks', 'webhook_logs.webhook_id', '=', 'webhooks.id')
            ->select('webhook_logs.*', 'webhooks.name as webhook_name', 'webhooks.url as webhook_url');

        // Filter by webhook
        if ($request->has('webhook_id') && $request->webhook_id) {
            $query->where('webhook_logs.webhook_id', $request->webhook_id);
        }

        // Filter by event
        if ($request->has('event') && $request->event) {
            $query->where('webhook_logs.event', $request->event);
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('webhook_logs.status', $request->status);
        }

        // Filter by date range
        if ($request->has('start_date') && $request->start_date) {
            $query->where('webhook_logs.created_at', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date) {
            $query->where('webhook_logs.created_at', '<=', $request->end_date);
        }

        $logs = $query->orderBy('webhook_logs.created_at', 'desc')
                     ->paginate(50);

        return response()->json([
            'success' => true,
            'logs' => $logs->items(),
            'pagination' => [
                'current_page' => $logs->currentPage(),
                'last_page' => $logs->lastPage(),
                'per_page' => $logs->perPage(),
                'total' => $logs->total(),
            ],
        ]);
    }

    /**
     * Retry failed webhook
     */
    public function retryWebhook($logId): JsonResponse
    {
        $log = DB::table('webhook_logs')->where('id', $logId)->first();

        if (!$log) {
            return response()->json([
                'success' => false,
                'message' => 'Webhook log bulunamadı.',
            ], 404);
        }

        if ($log->status === 'success') {
            return response()->json([
                'success' => false,
                'message' => 'Bu webhook zaten başarılı.',
            ], 400);
        }

        try {
            $webhook = DB::table('webhooks')->where('id', $log->webhook_id)->first();

            if (!$webhook) {
                return response()->json([
                    'success' => false,
                    'message' => 'Webhook bulunamadı.',
                ], 404);
            }

            $result = $this->sendWebhook($webhook, $log->event, json_decode($log->payload, true));

            if ($result['success']) {
                // Update log
                DB::table('webhook_logs')
                    ->where('id', $logId)
                    ->update([
                        'status' => 'success',
                        'response_status' => $result['response_status'],
                        'response_body' => $result['response_body'],
                        'retry_count' => $log->retry_count + 1,
                        'updated_at' => now(),
                    ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Webhook başarıyla yeniden gönderildi.',
                ]);
            } else {
                // Update log
                DB::table('webhook_logs')
                    ->where('id', $logId)
                    ->update([
                        'status' => 'failed',
                        'error_message' => $result['error'],
                        'retry_count' => $log->retry_count + 1,
                        'updated_at' => now(),
                    ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Webhook yeniden gönderilemedi: ' . $result['error'],
                ], 400);
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Webhook yeniden gönderilirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get webhook statistics
     */
    public function getWebhookStatistics(): JsonResponse
    {
        $statistics = [
            'total_webhooks' => DB::table('webhooks')->count(),
            'active_webhooks' => DB::table('webhooks')->where('is_active', true)->count(),
            'inactive_webhooks' => DB::table('webhooks')->where('is_active', false)->count(),
            'total_requests' => DB::table('webhook_logs')->count(),
            'successful_requests' => DB::table('webhook_logs')->where('status', 'success')->count(),
            'failed_requests' => DB::table('webhook_logs')->where('status', 'failed')->count(),
            'pending_requests' => DB::table('webhook_logs')->where('status', 'pending')->count(),
            'events' => DB::table('webhook_logs')
                ->select('event', DB::raw('COUNT(*) as count'))
                ->groupBy('event')
                ->orderBy('count', 'desc')
                ->get(),
            'webhooks' => DB::table('webhook_logs')
                ->join('webhooks', 'webhook_logs.webhook_id', '=', 'webhooks.id')
                ->select('webhooks.name', DB::raw('COUNT(*) as count'))
                ->groupBy('webhooks.id', 'webhooks.name')
                ->orderBy('count', 'desc')
                ->get(),
        ];

        return response()->json([
            'success' => true,
            'statistics' => $statistics,
        ]);
    }

    /**
     * Send webhook
     */
    private function sendWebhook($webhook, string $event, array $data): array
    {
        try {
            $payload = [
                'event' => $event,
                'data' => $data,
                'timestamp' => now()->toISOString(),
                'webhook_id' => $webhook->id,
            ];

            $signature = hash_hmac('sha256', json_encode($payload), $webhook->secret);

            $headers = [
                'Content-Type: application/json',
                'X-Webhook-Signature: ' . $signature,
                'X-Webhook-Event: ' . $event,
                'X-Webhook-Timestamp: ' . now()->timestamp,
            ];

            // Log webhook attempt
            $logId = DB::table('webhook_logs')->insertGetId([
                'webhook_id' => $webhook->id,
                'event' => $event,
                'payload' => json_encode($payload),
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Simulate HTTP request (in real implementation, use Guzzle HTTP client)
            $response = $this->simulateHttpRequest($webhook->url, $headers, $payload, $webhook->timeout);

            if ($response['success']) {
                // Update log
                DB::table('webhook_logs')
                    ->where('id', $logId)
                    ->update([
                        'status' => 'success',
                        'response_status' => $response['status'],
                        'response_body' => $response['body'],
                        'response_time' => $response['response_time'],
                        'updated_at' => now(),
                    ]);

                return [
                    'success' => true,
                    'response' => $response,
                ];
            } else {
                // Update log
                DB::table('webhook_logs')
                    ->where('id', $logId)
                    ->update([
                        'status' => 'failed',
                        'error_message' => $response['error'],
                        'response_time' => $response['response_time'],
                        'updated_at' => now(),
                    ]);

                return [
                    'success' => false,
                    'error' => $response['error'],
                ];
            }

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Simulate HTTP request
     */
    private function simulateHttpRequest(string $url, array $headers, array $payload, int $timeout): array
    {
        // Simulate HTTP request
        usleep(rand(100000, 500000)); // 0.1-0.5 seconds delay

        // 90% success rate
        if (rand(1, 10) <= 9) {
            return [
                'success' => true,
                'status' => 200,
                'body' => 'OK',
                'response_time' => rand(100, 1000), // milliseconds
            ];
        } else {
            return [
                'success' => false,
                'error' => 'Connection timeout',
                'response_time' => $timeout * 1000, // milliseconds
            ];
        }
    }

    /**
     * Generate webhook secret
     */
    private function generateWebhookSecret(): string
    {
        return 'wh_' . bin2hex(random_bytes(16));
    }

    /**
     * Verify webhook signature
     */
    public function verifySignature(Request $request): bool
    {
        $signature = $request->header('X-Webhook-Signature');
        $payload = $request->getContent();
        $secret = $request->header('X-Webhook-Secret');

        if (!$signature || !$secret) {
            return false;
        }

        $expectedSignature = hash_hmac('sha256', $payload, $secret);

        return hash_equals($signature, $expectedSignature);
    }

    /**
     * Handle incoming webhook
     */
    public function handleIncomingWebhook(Request $request): JsonResponse
    {
        // Verify signature
        if (!$this->verifySignature($request)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid signature',
            ], 401);
        }

        $event = $request->header('X-Webhook-Event');
        $data = $request->all();

        try {
            // Process incoming webhook
            $this->processIncomingWebhook($event, $data);

            return response()->json([
                'success' => true,
                'message' => 'Webhook processed successfully',
            ]);

        } catch (\Exception $e) {
            Log::error('Incoming webhook error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Webhook processing failed',
            ], 500);
        }
    }

    /**
     * Process incoming webhook
     */
    private function processIncomingWebhook(string $event, array $data): void
    {
        // Log incoming webhook
        DB::table('incoming_webhook_logs')->insert([
            'event' => $event,
            'payload' => json_encode($data),
            'processed_at' => now(),
            'created_at' => now(),
        ]);

        // Process based on event type
        switch ($event) {
            case 'order.updated':
                $this->processOrderUpdate($data);
                break;
            case 'payment.completed':
                $this->processPaymentCompleted($data);
                break;
            case 'product.updated':
                $this->processProductUpdate($data);
                break;
            default:
                Log::info('Unhandled webhook event: ' . $event);
        }
    }

    /**
     * Process order update
     */
    private function processOrderUpdate(array $data): void
    {
        // Update order status
        if (isset($data['order_id']) && isset($data['status'])) {
            DB::table('orders')
                ->where('id', $data['order_id'])
                ->update([
                    'status' => $data['status'],
                    'updated_at' => now(),
                ]);
        }
    }

    /**
     * Process payment completed
     */
    private function processPaymentCompleted(array $data): void
    {
        // Update payment status
        if (isset($data['payment_id']) && isset($data['status'])) {
            DB::table('payments')
                ->where('id', $data['payment_id'])
                ->update([
                    'status' => $data['status'],
                    'updated_at' => now(),
                ]);
        }
    }

    /**
     * Process product update
     */
    private function processProductUpdate(array $data): void
    {
        // Update product
        if (isset($data['product_id'])) {
            $updateData = [];
            
            if (isset($data['price'])) {
                $updateData['price'] = $data['price'];
            }
            
            if (isset($data['stock_quantity'])) {
                $updateData['stock_quantity'] = $data['stock_quantity'];
            }
            
            if (isset($data['is_active'])) {
                $updateData['is_active'] = $data['is_active'];
            }

            if (!empty($updateData)) {
                $updateData['updated_at'] = now();
                
                DB::table('products')
                    ->where('id', $data['product_id'])
                    ->update($updateData);
            }
        }
    }
}
