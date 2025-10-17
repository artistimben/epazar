<?php

namespace App\Http\Controllers\Integration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Payment Integration Controller - Ödeme Entegrasyonu
 * 
 * Features:
 * - İyzico integration
 * - PayTR integration
 * - Garanti Bank integration
 * - Akbank integration
 * - Payment processing
 * - Refund processing
 */
class PaymentIntegrationController extends Controller
{
    /**
     * Get available payment providers
     */
    public function getProviders(): JsonResponse
    {
        $providers = [
            'iyzico' => [
                'name' => 'İyzico',
                'code' => 'iyzico',
                'logo' => '/images/payments/iyzico.png',
                'features' => ['credit_card', 'installment', 'refund', '3d_secure'],
                'supported_cards' => ['visa', 'mastercard', 'amex'],
                'commission_rate' => 2.9,
                'currency' => 'TRY',
            ],
            'paytr' => [
                'name' => 'PayTR',
                'code' => 'paytr',
                'logo' => '/images/payments/paytr.png',
                'features' => ['credit_card', 'installment', 'refund', '3d_secure'],
                'supported_cards' => ['visa', 'mastercard', 'amex'],
                'commission_rate' => 2.8,
                'currency' => 'TRY',
            ],
            'garanti' => [
                'name' => 'Garanti Bank',
                'code' => 'garanti',
                'logo' => '/images/payments/garanti.png',
                'features' => ['credit_card', 'installment', 'refund', '3d_secure'],
                'supported_cards' => ['visa', 'mastercard', 'amex'],
                'commission_rate' => 2.5,
                'currency' => 'TRY',
            ],
            'akbank' => [
                'name' => 'Akbank',
                'code' => 'akbank',
                'logo' => '/images/payments/akbank.png',
                'features' => ['credit_card', 'installment', 'refund', '3d_secure'],
                'supported_cards' => ['visa', 'mastercard', 'amex'],
                'commission_rate' => 2.6,
                'currency' => 'TRY',
            ],
        ];

        return response()->json([
            'success' => true,
            'providers' => $providers,
        ]);
    }

    /**
     * Process payment
     */
    public function processPayment(Request $request): JsonResponse
    {
        $request->validate([
            'provider' => 'required|in:iyzico,paytr,garanti,akbank',
            'order_id' => 'required|exists:orders,id',
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|string|size:3',
            'payment_method' => 'required|in:credit_card,installment',
            'installment_count' => 'nullable|integer|min:1|max:12',
            'card_token' => 'nullable|string',
            'return_url' => 'required|url',
        ]);

        $order = DB::table('orders')
            ->where('id', $request->order_id)
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Sipariş bulunamadı.',
            ], 404);
        }

        try {
            // Create payment record
            $paymentData = [
                'order_id' => $order->id,
                'provider' => $request->provider,
                'amount' => $request->amount,
                'currency' => $request->currency,
                'payment_method' => $request->payment_method,
                'installment_count' => $request->installment_count ?? 1,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $paymentId = DB::table('payments')->insertGetId($paymentData);

            // Process payment with provider
            $providerResponse = $this->processPaymentWithProvider($request->provider, $request->all());

            if ($providerResponse['success']) {
                // Update payment record
                DB::table('payments')
                    ->where('id', $paymentId)
                    ->update([
                        'transaction_id' => $providerResponse['transaction_id'],
                        'status' => 'completed',
                        'provider_response' => json_encode($providerResponse),
                        'updated_at' => now(),
                    ]);

                // Update order status
                DB::table('orders')
                    ->where('id', $order->id)
                    ->update([
                        'status' => 'processing',
                        'payment_status' => 'paid',
                        'updated_at' => now(),
                    ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Ödeme başarıyla tamamlandı.',
                    'data' => [
                        'payment_id' => $paymentId,
                        'transaction_id' => $providerResponse['transaction_id'],
                        'amount' => $request->amount,
                        'currency' => $request->currency,
                    ],
                ]);
            } else {
                // Update payment record
                DB::table('payments')
                    ->where('id', $paymentId)
                    ->update([
                        'status' => 'failed',
                        'provider_response' => json_encode($providerResponse),
                        'updated_at' => now(),
                    ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Ödeme işlemi başarısız: ' . $providerResponse['message'],
                ], 400);
            }

        } catch (\Exception $e) {
            Log::error('Payment processing error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Ödeme işlemi sırasında hata oluştu.',
            ], 500);
        }
    }

    /**
     * Process payment with specific provider
     */
    private function processPaymentWithProvider(string $provider, array $data): array
    {
        switch ($provider) {
            case 'iyzico':
                return $this->processIyzicoPayment($data);
            case 'paytr':
                return $this->processPaytrPayment($data);
            case 'garanti':
                return $this->processGarantiPayment($data);
            case 'akbank':
                return $this->processAkbankPayment($data);
            default:
                return [
                    'success' => false,
                    'message' => 'Desteklenmeyen ödeme sağlayıcısı.',
                ];
        }
    }

    /**
     * Process İyzico payment
     */
    private function processIyzicoPayment(array $data): array
    {
        try {
            $apiUrl = config('payments.iyzico.api_url');
            $apiKey = config('payments.iyzico.api_key');
            $secretKey = config('payments.iyzico.secret_key');

            $payload = [
                'locale' => 'tr',
                'conversationId' => uniqid(),
                'price' => $data['amount'],
                'paidPrice' => $data['amount'],
                'currency' => $data['currency'],
                'installment' => $data['installment_count'] ?? 1,
                'paymentChannel' => 'WEB',
                'paymentGroup' => 'PRODUCT',
                'callbackUrl' => $data['return_url'],
                'basketId' => $data['order_id'],
                'paymentCard' => [
                    'cardToken' => $data['card_token'],
                ],
            ];

            // Simulate API call
            $response = $this->simulatePaymentApiCall('iyzico', $payload);

            if ($response['success']) {
                return [
                    'success' => true,
                    'transaction_id' => $response['transaction_id'],
                    'payment_id' => $response['payment_id'],
                    'status' => 'success',
                ];
            } else {
                return [
                    'success' => false,
                    'message' => $response['message'],
                ];
            }

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'İyzico API hatası: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Process PayTR payment
     */
    private function processPaytrPayment(array $data): array
    {
        try {
            $merchantId = config('payments.paytr.merchant_id');
            $merchantKey = config('payments.paytr.merchant_key');
            $merchantSalt = config('payments.paytr.merchant_salt');

            $payload = [
                'merchant_id' => $merchantId,
                'user_ip' => request()->ip(),
                'merchant_oid' => $data['order_id'],
                'email' => 'customer@example.com',
                'payment_amount' => $data['amount'] * 100, // PayTR expects amount in kuruş
                'paytr_token' => $this->generatePaytrToken($data, $merchantKey, $merchantSalt),
                'user_basket' => base64_encode(json_encode([
                    ['Ürün', $data['amount'], 1]
                ])),
                'debug_on' => 0,
                'no_installment' => $data['installment_count'] == 1 ? 1 : 0,
                'max_installment' => $data['installment_count'] ?? 1,
                'user_name' => 'Customer',
                'user_address' => 'Address',
                'user_phone' => '5555555555',
                'merchant_ok_url' => $data['return_url'],
                'merchant_fail_url' => $data['return_url'],
            ];

            // Simulate API call
            $response = $this->simulatePaymentApiCall('paytr', $payload);

            if ($response['success']) {
                return [
                    'success' => true,
                    'transaction_id' => $response['transaction_id'],
                    'payment_id' => $response['payment_id'],
                    'status' => 'success',
                ];
            } else {
                return [
                    'success' => false,
                    'message' => $response['message'],
                ];
            }

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'PayTR API hatası: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Process Garanti Bank payment
     */
    private function processGarantiPayment(array $data): array
    {
        try {
            $terminalId = config('payments.garanti.terminal_id');
            $merchantId = config('payments.garanti.merchant_id');
            $password = config('payments.garanti.password');

            $payload = [
                'Mode' => 'PROD',
                'Version' => 'v0.01',
                'Terminal' => [
                    'ProvUserID' => 'PROVAUT',
                    'HashData' => $this->generateGarantiHash($data, $password),
                    'UserID' => 'PROVAUT',
                    'ID' => $terminalId,
                    'MerchantID' => $merchantId,
                ],
                'Customer' => [
                    'IPAddress' => request()->ip(),
                    'EmailAddress' => 'customer@example.com',
                ],
                'Order' => [
                    'OrderID' => $data['order_id'],
                    'GroupID' => '',
                ],
                'Transaction' => [
                    'Type' => 'sales',
                    'Amount' => $data['amount'] * 100,
                    'CurrencyCode' => 949, // TRY
                    'CardholderPresentCode' => '13',
                    'MotoInd' => 'N',
                ],
                'Payment' => [
                    'Number' => $data['installment_count'] ?? 1,
                ],
            ];

            // Simulate API call
            $response = $this->simulatePaymentApiCall('garanti', $payload);

            if ($response['success']) {
                return [
                    'success' => true,
                    'transaction_id' => $response['transaction_id'],
                    'payment_id' => $response['payment_id'],
                    'status' => 'success',
                ];
            } else {
                return [
                    'success' => false,
                    'message' => $response['message'],
                ];
            }

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Garanti Bank API hatası: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Process Akbank payment
     */
    private function processAkbankPayment(array $data): array
    {
        try {
            $merchantId = config('payments.akbank.merchant_id');
            $merchantKey = config('payments.akbank.merchant_key');

            $payload = [
                'merchantId' => $merchantId,
                'orderId' => $data['order_id'],
                'amount' => $data['amount'] * 100,
                'currency' => $data['currency'],
                'installment' => $data['installment_count'] ?? 1,
                'cardToken' => $data['card_token'],
                'returnUrl' => $data['return_url'],
                'cancelUrl' => $data['return_url'],
            ];

            // Simulate API call
            $response = $this->simulatePaymentApiCall('akbank', $payload);

            if ($response['success']) {
                return [
                    'success' => true,
                    'transaction_id' => $response['transaction_id'],
                    'payment_id' => $response['payment_id'],
                    'status' => 'success',
                ];
            } else {
                return [
                    'success' => false,
                    'message' => $response['message'],
                ];
            }

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Akbank API hatası: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Process refund
     */
    public function processRefund(Request $request): JsonResponse
    {
        $request->validate([
            'payment_id' => 'required|exists:payments,id',
            'amount' => 'required|numeric|min:0.01',
            'reason' => 'required|string|max:255',
        ]);

        $payment = DB::table('payments')
            ->where('id', $request->payment_id)
            ->first();

        if (!$payment) {
            return response()->json([
                'success' => false,
                'message' => 'Ödeme bulunamadı.',
            ], 404);
        }

        if ($payment->status !== 'completed') {
            return response()->json([
                'success' => false,
                'message' => 'Sadece tamamlanmış ödemeler iade edilebilir.',
            ], 400);
        }

        try {
            // Create refund record
            $refundData = [
                'payment_id' => $payment->id,
                'amount' => $request->amount,
                'reason' => $request->reason,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $refundId = DB::table('refunds')->insertGetId($refundData);

            // Process refund with provider
            $providerResponse = $this->processRefundWithProvider($payment->provider, $payment->transaction_id, $request->amount);

            if ($providerResponse['success']) {
                // Update refund record
                DB::table('refunds')
                    ->where('id', $refundId)
                    ->update([
                        'status' => 'completed',
                        'provider_refund_id' => $providerResponse['refund_id'],
                        'updated_at' => now(),
                    ]);

                // Update payment status
                DB::table('payments')
                    ->where('id', $payment->id)
                    ->update([
                        'status' => 'refunded',
                        'updated_at' => now(),
                    ]);

                return response()->json([
                    'success' => true,
                    'message' => 'İade başarıyla tamamlandı.',
                    'refund_id' => $refundId,
                    'provider_refund_id' => $providerResponse['refund_id'],
                ]);
            } else {
                // Update refund record
                DB::table('refunds')
                    ->where('id', $refundId)
                    ->update([
                        'status' => 'failed',
                        'updated_at' => now(),
                    ]);

                return response()->json([
                    'success' => false,
                    'message' => 'İade işlemi başarısız: ' . $providerResponse['message'],
                ], 400);
            }

        } catch (\Exception $e) {
            Log::error('Refund processing error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'İade işlemi sırasında hata oluştu.',
            ], 500);
        }
    }

    /**
     * Process refund with specific provider
     */
    private function processRefundWithProvider(string $provider, string $transactionId, float $amount): array
    {
        switch ($provider) {
            case 'iyzico':
                return $this->processIyzicoRefund($transactionId, $amount);
            case 'paytr':
                return $this->processPaytrRefund($transactionId, $amount);
            case 'garanti':
                return $this->processGarantiRefund($transactionId, $amount);
            case 'akbank':
                return $this->processAkbankRefund($transactionId, $amount);
            default:
                return [
                    'success' => false,
                    'message' => 'Desteklenmeyen ödeme sağlayıcısı.',
                ];
        }
    }

    /**
     * Process İyzico refund
     */
    private function processIyzicoRefund(string $transactionId, float $amount): array
    {
        try {
            // Simulate refund API call
            $response = $this->simulateRefundApiCall('iyzico', $transactionId, $amount);

            if ($response['success']) {
                return [
                    'success' => true,
                    'refund_id' => $response['refund_id'],
                ];
            } else {
                return [
                    'success' => false,
                    'message' => $response['message'],
                ];
            }

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'İyzico iade hatası: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Process PayTR refund
     */
    private function processPaytrRefund(string $transactionId, float $amount): array
    {
        try {
            // Simulate refund API call
            $response = $this->simulateRefundApiCall('paytr', $transactionId, $amount);

            if ($response['success']) {
                return [
                    'success' => true,
                    'refund_id' => $response['refund_id'],
                ];
            } else {
                return [
                    'success' => false,
                    'message' => $response['message'],
                ];
            }

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'PayTR iade hatası: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Process Garanti Bank refund
     */
    private function processGarantiRefund(string $transactionId, float $amount): array
    {
        try {
            // Simulate refund API call
            $response = $this->simulateRefundApiCall('garanti', $transactionId, $amount);

            if ($response['success']) {
                return [
                    'success' => true,
                    'refund_id' => $response['refund_id'],
                ];
            } else {
                return [
                    'success' => false,
                    'message' => $response['message'],
                ];
            }

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Garanti Bank iade hatası: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Process Akbank refund
     */
    private function processAkbankRefund(string $transactionId, float $amount): array
    {
        try {
            // Simulate refund API call
            $response = $this->simulateRefundApiCall('akbank', $transactionId, $amount);

            if ($response['success']) {
                return [
                    'success' => true,
                    'refund_id' => $response['refund_id'],
                ];
            } else {
                return [
                    'success' => false,
                    'message' => $response['message'],
                ];
            }

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Akbank iade hatası: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Get payment status
     */
    public function getPaymentStatus(Request $request): JsonResponse
    {
        $request->validate([
            'payment_id' => 'required|exists:payments,id',
        ]);

        $payment = DB::table('payments')
            ->where('id', $request->payment_id)
            ->first();

        if (!$payment) {
            return response()->json([
                'success' => false,
                'message' => 'Ödeme bulunamadı.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'payment' => [
                'id' => $payment->id,
                'order_id' => $payment->order_id,
                'provider' => $payment->provider,
                'amount' => $payment->amount,
                'currency' => $payment->currency,
                'status' => $payment->status,
                'transaction_id' => $payment->transaction_id,
                'created_at' => $payment->created_at,
                'updated_at' => $payment->updated_at,
            ],
        ]);
    }

    /**
     * Generate PayTR token
     */
    private function generatePaytrToken(array $data, string $merchantKey, string $merchantSalt): string
    {
        $hashString = $data['order_id'] . $merchantId . $data['amount'] * 100 . $merchantSalt;
        return base64_encode(hash_hmac('sha256', $hashString, $merchantKey, true));
    }

    /**
     * Generate Garanti hash
     */
    private function generateGarantiHash(array $data, string $password): string
    {
        $hashString = $data['order_id'] . $data['amount'] * 100 . $password;
        return strtoupper(sha1($hashString));
    }

    /**
     * Simulate payment API call
     */
    private function simulatePaymentApiCall(string $provider, array $payload): array
    {
        // Simulate API response
        usleep(800000); // 0.8 seconds delay

        // 90% success rate
        if (rand(1, 10) <= 9) {
            return [
                'success' => true,
                'transaction_id' => $provider . '_' . time() . '_' . rand(1000, 9999),
                'payment_id' => 'PAY_' . time() . '_' . rand(1000, 9999),
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Ödeme işlemi reddedildi',
            ];
        }
    }

    /**
     * Simulate refund API call
     */
    private function simulateRefundApiCall(string $provider, string $transactionId, float $amount): array
    {
        // Simulate API response
        usleep(600000); // 0.6 seconds delay

        // 95% success rate
        if (rand(1, 100) <= 95) {
            return [
                'success' => true,
                'refund_id' => 'REF_' . time() . '_' . rand(1000, 9999),
            ];
        } else {
            return [
                'success' => false,
                'message' => 'İade işlemi reddedildi',
            ];
        }
    }
}
