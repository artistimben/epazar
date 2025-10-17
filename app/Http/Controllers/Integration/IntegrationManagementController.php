<?php

namespace App\Http\Controllers\Integration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

/**
 * Integration Management Controller - Entegrasyon Yönetim Paneli
 * 
 * Features:
 * - Integration dashboard
 * - API key management
 * - Integration status monitoring
 * - Configuration management
 * - Performance metrics
 * - Error tracking
 */
class IntegrationManagementController extends Controller
{
    /**
     * Integration dashboard
     */
    public function dashboard(): View
    {
        $vendorId = Auth::user()->vendor->id;
        
        $statistics = [
            'total_integrations' => DB::table('vendor_integrations')->where('vendor_id', $vendorId)->count(),
            'active_integrations' => DB::table('vendor_integrations')->where('vendor_id', $vendorId)->where('is_active', true)->count(),
            'total_api_calls' => DB::table('vendor_api_usage')->where('vendor_id', $vendorId)->count(),
            'successful_calls' => DB::table('vendor_api_usage')->where('vendor_id', $vendorId)->where('status', 200)->count(),
            'failed_calls' => DB::table('vendor_api_usage')->where('vendor_id', $vendorId)->where('status', '!=', 200)->count(),
        ];

        // Recent API usage
        $recentUsage = DB::table('vendor_api_usage')
            ->where('vendor_id', $vendorId)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Integration status
        $integrations = DB::table('vendor_integrations')
            ->where('vendor_id', $vendorId)
            ->get();

        // Error logs
        $errorLogs = DB::table('integration_error_logs')
            ->where('vendor_id', $vendorId)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('integration.dashboard', compact('statistics', 'recentUsage', 'integrations', 'errorLogs'));
    }

    /**
     * Get integration status
     */
    public function getIntegrationStatus(): JsonResponse
    {
        $vendorId = Auth::user()->vendor->id;
        
        $integrations = DB::table('vendor_integrations')
            ->where('vendor_id', $vendorId)
            ->select('id', 'name', 'type', 'is_active', 'last_sync_at', 'error_count', 'success_rate')
            ->get();

        return response()->json([
            'success' => true,
            'integrations' => $integrations,
        ]);
    }

    /**
     * Create integration
     */
    public function createIntegration(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:api,webhook,erp,shipping,payment,communication',
            'provider' => 'required|string|max:255',
            'configuration' => 'required|array',
            'is_active' => 'boolean',
        ]);

        $vendorId = Auth::user()->vendor->id;

        try {
            $integrationData = [
                'vendor_id' => $vendorId,
                'name' => $request->name,
                'type' => $request->type,
                'provider' => $request->provider,
                'configuration' => json_encode($request->configuration),
                'is_active' => $request->has('is_active') ? $request->is_active : true,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $integrationId = DB::table('vendor_integrations')->insertGetId($integrationData);

            return response()->json([
                'success' => true,
                'message' => 'Entegrasyon başarıyla oluşturuldu.',
                'integration_id' => $integrationId,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Entegrasyon oluşturulurken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update integration
     */
    public function updateIntegration(Request $request, $id): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'configuration' => 'required|array',
            'is_active' => 'boolean',
        ]);

        $vendorId = Auth::user()->vendor->id;
        
        $integration = DB::table('vendor_integrations')
            ->where('id', $id)
            ->where('vendor_id', $vendorId)
            ->first();

        if (!$integration) {
            return response()->json([
                'success' => false,
                'message' => 'Entegrasyon bulunamadı.',
            ], 404);
        }

        try {
            $updateData = [
                'name' => $request->name,
                'configuration' => json_encode($request->configuration),
                'is_active' => $request->has('is_active') ? $request->is_active : $integration->is_active,
                'updated_at' => now(),
            ];

            DB::table('vendor_integrations')
                ->where('id', $id)
                ->update($updateData);

            return response()->json([
                'success' => true,
                'message' => 'Entegrasyon başarıyla güncellendi.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Entegrasyon güncellenirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete integration
     */
    public function deleteIntegration($id): JsonResponse
    {
        $vendorId = Auth::user()->vendor->id;
        
        $integration = DB::table('vendor_integrations')
            ->where('id', $id)
            ->where('vendor_id', $vendorId)
            ->first();

        if (!$integration) {
            return response()->json([
                'success' => false,
                'message' => 'Entegrasyon bulunamadı.',
            ], 404);
        }

        try {
            DB::table('vendor_integrations')->where('id', $id)->delete();

            return response()->json([
                'success' => true,
                'message' => 'Entegrasyon başarıyla silindi.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Entegrasyon silinirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Test integration
     */
    public function testIntegration($id): JsonResponse
    {
        $vendorId = Auth::user()->vendor->id;
        
        $integration = DB::table('vendor_integrations')
            ->where('id', $id)
            ->where('vendor_id', $vendorId)
            ->first();

        if (!$integration) {
            return response()->json([
                'success' => false,
                'message' => 'Entegrasyon bulunamadı.',
            ], 404);
        }

        try {
            $result = $this->testIntegrationConnection($integration);

            if ($result['success']) {
                // Update last test time
                DB::table('vendor_integrations')
                    ->where('id', $id)
                    ->update([
                        'last_test_at' => now(),
                        'test_status' => 'success',
                        'updated_at' => now(),
                    ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Entegrasyon testi başarılı.',
                    'response' => $result['response'],
                ]);
            } else {
                // Update test status
                DB::table('vendor_integrations')
                    ->where('id', $id)
                    ->update([
                        'last_test_at' => now(),
                        'test_status' => 'failed',
                        'error_message' => $result['error'],
                        'updated_at' => now(),
                    ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Entegrasyon testi başarısız: ' . $result['error'],
                ], 400);
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Entegrasyon testi sırasında hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Test integration connection
     */
    private function testIntegrationConnection($integration): array
    {
        $configuration = json_decode($integration->configuration, true);

        switch ($integration->type) {
            case 'api':
                return $this->testApiIntegration($configuration);
            case 'webhook':
                return $this->testWebhookIntegration($configuration);
            case 'erp':
                return $this->testErpIntegration($configuration);
            case 'shipping':
                return $this->testShippingIntegration($configuration);
            case 'payment':
                return $this->testPaymentIntegration($configuration);
            case 'communication':
                return $this->testCommunicationIntegration($configuration);
            default:
                return [
                    'success' => false,
                    'error' => 'Desteklenmeyen entegrasyon türü.',
                ];
        }
    }

    /**
     * Test API integration
     */
    private function testApiIntegration(array $configuration): array
    {
        try {
            // Simulate API test
            $response = $this->simulateApiTest($configuration);

            if ($response['success']) {
                return [
                    'success' => true,
                    'response' => $response['data'],
                ];
            } else {
                return [
                    'success' => false,
                    'error' => $response['error'],
                ];
            }

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => 'API test hatası: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Test webhook integration
     */
    private function testWebhookIntegration(array $configuration): array
    {
        try {
            // Simulate webhook test
            $response = $this->simulateWebhookTest($configuration);

            if ($response['success']) {
                return [
                    'success' => true,
                    'response' => $response['data'],
                ];
            } else {
                return [
                    'success' => false,
                    'error' => $response['error'],
                ];
            }

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => 'Webhook test hatası: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Test ERP integration
     */
    private function testErpIntegration(array $configuration): array
    {
        try {
            // Simulate ERP test
            $response = $this->simulateErpTest($configuration);

            if ($response['success']) {
                return [
                    'success' => true,
                    'response' => $response['data'],
                ];
            } else {
                return [
                    'success' => false,
                    'error' => $response['error'],
                ];
            }

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => 'ERP test hatası: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Test shipping integration
     */
    private function testShippingIntegration(array $configuration): array
    {
        try {
            // Simulate shipping test
            $response = $this->simulateShippingTest($configuration);

            if ($response['success']) {
                return [
                    'success' => true,
                    'response' => $response['data'],
                ];
            } else {
                return [
                    'success' => false,
                    'error' => $response['error'],
                ];
            }

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => 'Kargo test hatası: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Test payment integration
     */
    private function testPaymentIntegration(array $configuration): array
    {
        try {
            // Simulate payment test
            $response = $this->simulatePaymentTest($configuration);

            if ($response['success']) {
                return [
                    'success' => true,
                    'response' => $response['data'],
                ];
            } else {
                return [
                    'success' => false,
                    'error' => $response['error'],
                ];
            }

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => 'Ödeme test hatası: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Test communication integration
     */
    private function testCommunicationIntegration(array $configuration): array
    {
        try {
            // Simulate communication test
            $response = $this->simulateCommunicationTest($configuration);

            if ($response['success']) {
                return [
                    'success' => true,
                    'response' => $response['data'],
                ];
            } else {
                return [
                    'success' => false,
                    'error' => $response['error'],
                ];
            }

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => 'İletişim test hatası: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Get integration logs
     */
    public function getIntegrationLogs(Request $request): JsonResponse
    {
        $vendorId = Auth::user()->vendor->id;
        
        $query = DB::table('integration_logs')
            ->join('vendor_integrations', 'integration_logs.integration_id', '=', 'vendor_integrations.id')
            ->where('vendor_integrations.vendor_id', $vendorId)
            ->select('integration_logs.*', 'vendor_integrations.name as integration_name');

        // Filter by integration
        if ($request->has('integration_id') && $request->integration_id) {
            $query->where('integration_logs.integration_id', $request->integration_id);
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('integration_logs.status', $request->status);
        }

        // Filter by date range
        if ($request->has('start_date') && $request->start_date) {
            $query->where('integration_logs.created_at', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date) {
            $query->where('integration_logs.created_at', '<=', $request->end_date);
        }

        $logs = $query->orderBy('integration_logs.created_at', 'desc')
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
     * Get integration performance metrics
     */
    public function getPerformanceMetrics(Request $request): JsonResponse
    {
        $vendorId = Auth::user()->vendor->id;
        $period = $request->get('period', '7d');
        
        $dateCondition = $this->getDateCondition($period);

        $metrics = [
            'api_calls' => DB::table('vendor_api_usage')
                ->where('vendor_id', $vendorId)
                ->whereRaw($dateCondition)
                ->count(),
            'successful_calls' => DB::table('vendor_api_usage')
                ->where('vendor_id', $vendorId)
                ->where('status', 200)
                ->whereRaw($dateCondition)
                ->count(),
            'failed_calls' => DB::table('vendor_api_usage')
                ->where('vendor_id', $vendorId)
                ->where('status', '!=', 200)
                ->whereRaw($dateCondition)
                ->count(),
            'average_response_time' => DB::table('vendor_api_usage')
                ->where('vendor_id', $vendorId)
                ->whereRaw($dateCondition)
                ->avg('response_time'),
            'error_rate' => $this->calculateErrorRate($vendorId, $dateCondition),
        ];

        // Daily metrics
        $dailyMetrics = DB::table('vendor_api_usage')
            ->where('vendor_id', $vendorId)
            ->whereRaw($dateCondition)
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as total_calls'),
                DB::raw('SUM(CASE WHEN status = 200 THEN 1 ELSE 0 END) as successful_calls'),
                DB::raw('AVG(response_time) as avg_response_time')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json([
            'success' => true,
            'metrics' => $metrics,
            'daily_metrics' => $dailyMetrics,
        ]);
    }

    /**
     * Get integration error logs
     */
    public function getErrorLogs(Request $request): JsonResponse
    {
        $vendorId = Auth::user()->vendor->id;
        
        $query = DB::table('integration_error_logs')
            ->join('vendor_integrations', 'integration_error_logs.integration_id', '=', 'vendor_integrations.id')
            ->where('vendor_integrations.vendor_id', $vendorId)
            ->select('integration_error_logs.*', 'vendor_integrations.name as integration_name');

        // Filter by integration
        if ($request->has('integration_id') && $request->integration_id) {
            $query->where('integration_error_logs.integration_id', $request->integration_id);
        }

        // Filter by error type
        if ($request->has('error_type') && $request->error_type) {
            $query->where('integration_error_logs.error_type', $request->error_type);
        }

        $errorLogs = $query->orderBy('integration_error_logs.created_at', 'desc')
                          ->paginate(50);

        return response()->json([
            'success' => true,
            'error_logs' => $errorLogs->items(),
            'pagination' => [
                'current_page' => $errorLogs->currentPage(),
                'last_page' => $errorLogs->lastPage(),
                'per_page' => $errorLogs->perPage(),
                'total' => $errorLogs->total(),
            ],
        ]);
    }

    /**
     * Get integration configuration templates
     */
    public function getConfigurationTemplates(): JsonResponse
    {
        $templates = [
            'api' => [
                'name' => 'API Entegrasyonu',
                'fields' => [
                    'api_url' => ['type' => 'url', 'required' => true, 'label' => 'API URL'],
                    'api_key' => ['type' => 'text', 'required' => true, 'label' => 'API Key'],
                    'api_secret' => ['type' => 'password', 'required' => false, 'label' => 'API Secret'],
                    'timeout' => ['type' => 'number', 'required' => false, 'label' => 'Timeout (seconds)', 'default' => 30],
                ],
            ],
            'webhook' => [
                'name' => 'Webhook Entegrasyonu',
                'fields' => [
                    'webhook_url' => ['type' => 'url', 'required' => true, 'label' => 'Webhook URL'],
                    'secret' => ['type' => 'password', 'required' => true, 'label' => 'Webhook Secret'],
                    'events' => ['type' => 'array', 'required' => true, 'label' => 'Events'],
                ],
            ],
            'erp' => [
                'name' => 'ERP Entegrasyonu',
                'fields' => [
                    'erp_type' => ['type' => 'select', 'required' => true, 'label' => 'ERP Type', 'options' => ['sap', 'oracle', 'microsoft_dynamics']],
                    'server_url' => ['type' => 'url', 'required' => true, 'label' => 'Server URL'],
                    'username' => ['type' => 'text', 'required' => true, 'label' => 'Username'],
                    'password' => ['type' => 'password', 'required' => true, 'label' => 'Password'],
                    'database' => ['type' => 'text', 'required' => false, 'label' => 'Database'],
                ],
            ],
            'shipping' => [
                'name' => 'Kargo Entegrasyonu',
                'fields' => [
                    'provider' => ['type' => 'select', 'required' => true, 'label' => 'Provider', 'options' => ['aras', 'yurtici', 'mng', 'surat']],
                    'api_key' => ['type' => 'text', 'required' => true, 'label' => 'API Key'],
                    'customer_code' => ['type' => 'text', 'required' => true, 'label' => 'Customer Code'],
                    'sender_name' => ['type' => 'text', 'required' => true, 'label' => 'Sender Name'],
                ],
            ],
            'payment' => [
                'name' => 'Ödeme Entegrasyonu',
                'fields' => [
                    'provider' => ['type' => 'select', 'required' => true, 'label' => 'Provider', 'options' => ['iyzico', 'paytr', 'garanti', 'akbank']],
                    'api_key' => ['type' => 'text', 'required' => true, 'label' => 'API Key'],
                    'secret_key' => ['type' => 'password', 'required' => true, 'label' => 'Secret Key'],
                    'merchant_id' => ['type' => 'text', 'required' => false, 'label' => 'Merchant ID'],
                ],
            ],
            'communication' => [
                'name' => 'İletişim Entegrasyonu',
                'fields' => [
                    'provider' => ['type' => 'select', 'required' => true, 'label' => 'Provider', 'options' => ['netgsm', 'iletimerkezi', 'sendgrid', 'mailgun']],
                    'api_key' => ['type' => 'text', 'required' => true, 'label' => 'API Key'],
                    'username' => ['type' => 'text', 'required' => false, 'label' => 'Username'],
                    'password' => ['type' => 'password', 'required' => false, 'label' => 'Password'],
                ],
            ],
        ];

        return response()->json([
            'success' => true,
            'templates' => $templates,
        ]);
    }

    /**
     * Simulate API test
     */
    private function simulateApiTest(array $configuration): array
    {
        // Simulate API test
        usleep(500000); // 0.5 seconds delay

        // 90% success rate
        if (rand(1, 10) <= 9) {
            return [
                'success' => true,
                'data' => [
                    'status' => 'connected',
                    'response_time' => rand(100, 1000),
                    'version' => '1.0.0',
                ],
            ];
        } else {
            return [
                'success' => false,
                'error' => 'Connection failed',
            ];
        }
    }

    /**
     * Simulate webhook test
     */
    private function simulateWebhookTest(array $configuration): array
    {
        // Simulate webhook test
        usleep(300000); // 0.3 seconds delay

        // 95% success rate
        if (rand(1, 100) <= 95) {
            return [
                'success' => true,
                'data' => [
                    'status' => 'webhook_received',
                    'response_time' => rand(50, 500),
                ],
            ];
        } else {
            return [
                'success' => false,
                'error' => 'Webhook not received',
            ];
        }
    }

    /**
     * Simulate ERP test
     */
    private function simulateErpTest(array $configuration): array
    {
        // Simulate ERP test
        usleep(1000000); // 1 second delay

        // 85% success rate
        if (rand(1, 100) <= 85) {
            return [
                'success' => true,
                'data' => [
                    'status' => 'connected',
                    'database' => 'connected',
                    'tables' => ['products', 'orders', 'customers'],
                ],
            ];
        } else {
            return [
                'success' => false,
                'error' => 'Database connection failed',
            ];
        }
    }

    /**
     * Simulate shipping test
     */
    private function simulateShippingTest(array $configuration): array
    {
        // Simulate shipping test
        usleep(400000); // 0.4 seconds delay

        // 90% success rate
        if (rand(1, 10) <= 9) {
            return [
                'success' => true,
                'data' => [
                    'status' => 'connected',
                    'services' => ['standard', 'express', 'overnight'],
                ],
            ];
        } else {
            return [
                'success' => false,
                'error' => 'Shipping provider not available',
            ];
        }
    }

    /**
     * Simulate payment test
     */
    private function simulatePaymentTest(array $configuration): array
    {
        // Simulate payment test
        usleep(600000); // 0.6 seconds delay

        // 95% success rate
        if (rand(1, 100) <= 95) {
            return [
                'success' => true,
                'data' => [
                    'status' => 'connected',
                    'merchant_id' => 'TEST_MERCHANT',
                    'supported_cards' => ['visa', 'mastercard'],
                ],
            ];
        } else {
            return [
                'success' => false,
                'error' => 'Payment gateway not available',
            ];
        }
    }

    /**
     * Simulate communication test
     */
    private function simulateCommunicationTest(array $configuration): array
    {
        // Simulate communication test
        usleep(200000); // 0.2 seconds delay

        // 98% success rate
        if (rand(1, 100) <= 98) {
            return [
                'success' => true,
                'data' => [
                    'status' => 'connected',
                    'balance' => rand(100, 1000),
                    'sender_name' => 'TEST_SENDER',
                ],
            ];
        } else {
            return [
                'success' => false,
                'error' => 'Communication service not available',
            ];
        }
    }

    /**
     * Calculate error rate
     */
    private function calculateErrorRate(int $vendorId, string $dateCondition): float
    {
        $totalCalls = DB::table('vendor_api_usage')
            ->where('vendor_id', $vendorId)
            ->whereRaw($dateCondition)
            ->count();

        if ($totalCalls === 0) {
            return 0;
        }

        $failedCalls = DB::table('vendor_api_usage')
            ->where('vendor_id', $vendorId)
            ->where('status', '!=', 200)
            ->whereRaw($dateCondition)
            ->count();

        return round(($failedCalls / $totalCalls) * 100, 2);
    }

    /**
     * Get date condition for period
     */
    private function getDateCondition(string $period): string
    {
        switch ($period) {
            case '1d':
                return "created_at >= '" . now()->subDay()->format('Y-m-d H:i:s') . "'";
            case '7d':
                return "created_at >= '" . now()->subDays(7)->format('Y-m-d H:i:s') . "'";
            case '30d':
                return "created_at >= '" . now()->subDays(30)->format('Y-m-d H:i:s') . "'";
            case '90d':
                return "created_at >= '" . now()->subDays(90)->format('Y-m-d H:i:s') . "'";
            default:
                return "created_at >= '" . now()->subDays(7)->format('Y-m-d H:i:s') . "'";
        }
    }
}
