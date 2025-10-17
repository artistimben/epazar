<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Payment Controller - Ödeme Sistemi Entegrasyonu
 * 
 * Features:
 * - Multiple payment gateways
 * - Payment processing
 * - Payment verification
 * - Refund management
 * - Payment analytics
 * - Security features
 */
class PaymentController extends Controller
{
    /**
     * Process payment
     */
    public function process(Request $request): JsonResponse
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'payment_method' => 'required|in:credit_card,bank_transfer,paypal,stripe',
            'amount' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
        ]);

        $order = DB::table('orders')->where('id', $request->order_id)->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Sipariş bulunamadı.',
            ], 404);
        }

        if ($order->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Bu sipariş zaten işlenmiş.',
            ], 400);
        }

        try {
            // Create payment record
            $paymentId = DB::table('payments')->insertGetId([
                'order_id' => $order->id,
                'payment_method' => $request->payment_method,
                'amount' => $request->amount,
                'currency' => $request->currency,
                'status' => 'pending',
                'transaction_id' => $this->generateTransactionId(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Process payment based on method
            $result = $this->processPayment($request->payment_method, $request->all());

            if ($result['success']) {
                // Update payment status
                DB::table('payments')
                    ->where('id', $paymentId)
                    ->update([
                        'status' => 'completed',
                        'transaction_id' => $result['transaction_id'],
                        'gateway_response' => json_encode($result['gateway_response']),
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
                    'payment_id' => $paymentId,
                    'transaction_id' => $result['transaction_id'],
                ]);
            } else {
                // Update payment status
                DB::table('payments')
                    ->where('id', $paymentId)
                    ->update([
                        'status' => 'failed',
                        'gateway_response' => json_encode($result['gateway_response']),
                        'updated_at' => now(),
                    ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Ödeme işlemi başarısız: ' . $result['message'],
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
     * Process payment based on method
     */
    private function processPayment(string $method, array $data): array
    {
        switch ($method) {
            case 'credit_card':
                return $this->processCreditCard($data);
            case 'bank_transfer':
                return $this->processBankTransfer($data);
            case 'paypal':
                return $this->processPayPal($data);
            case 'stripe':
                return $this->processStripe($data);
            default:
                return [
                    'success' => false,
                    'message' => 'Desteklenmeyen ödeme yöntemi.',
                ];
        }
    }

    /**
     * Process credit card payment
     */
    private function processCreditCard(array $data): array
    {
        // Simulate credit card processing
        // In real implementation, integrate with payment gateway like Stripe, PayPal, etc.
        
        $cardNumber = $data['card_number'] ?? '';
        $expiryDate = $data['expiry_date'] ?? '';
        $cvv = $data['cvv'] ?? '';
        $cardholderName = $data['cardholder_name'] ?? '';

        // Basic validation
        if (empty($cardNumber) || empty($expiryDate) || empty($cvv) || empty($cardholderName)) {
            return [
                'success' => false,
                'message' => 'Kart bilgileri eksik.',
                'gateway_response' => ['error' => 'missing_card_info'],
            ];
        }

        // Simulate processing delay
        usleep(500000); // 0.5 seconds

        // Simulate success (90% success rate)
        if (rand(1, 10) <= 9) {
            return [
                'success' => true,
                'transaction_id' => 'CC_' . time() . '_' . rand(1000, 9999),
                'gateway_response' => [
                    'status' => 'approved',
                    'auth_code' => rand(100000, 999999),
                    'processor_response' => '00',
                ],
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Kart işlemi reddedildi.',
                'gateway_response' => [
                    'status' => 'declined',
                    'error_code' => '05',
                    'error_message' => 'Do not honor',
                ],
            ];
        }
    }

    /**
     * Process bank transfer
     */
    private function processBankTransfer(array $data): array
    {
        // Bank transfer is always successful (manual verification required)
        return [
            'success' => true,
            'transaction_id' => 'BT_' . time() . '_' . rand(1000, 9999),
            'gateway_response' => [
                'status' => 'pending',
                'message' => 'Banka transferi bekleniyor.',
            ],
        ];
    }

    /**
     * Process PayPal payment
     */
    private function processPayPal(array $data): array
    {
        // Simulate PayPal processing
        $paypalToken = $data['paypal_token'] ?? '';

        if (empty($paypalToken)) {
            return [
                'success' => false,
                'message' => 'PayPal token eksik.',
                'gateway_response' => ['error' => 'missing_paypal_token'],
            ];
        }

        // Simulate processing
        usleep(300000); // 0.3 seconds

        return [
            'success' => true,
            'transaction_id' => 'PP_' . time() . '_' . rand(1000, 9999),
            'gateway_response' => [
                'status' => 'completed',
                'paypal_transaction_id' => 'PP' . rand(100000000, 999999999),
            ],
        ];
    }

    /**
     * Process Stripe payment
     */
    private function processStripe(array $data): array
    {
        // Simulate Stripe processing
        $stripeToken = $data['stripe_token'] ?? '';

        if (empty($stripeToken)) {
            return [
                'success' => false,
                'message' => 'Stripe token eksik.',
                'gateway_response' => ['error' => 'missing_stripe_token'],
            ];
        }

        // Simulate processing
        usleep(400000); // 0.4 seconds

        return [
            'success' => true,
            'transaction_id' => 'ST_' . time() . '_' . rand(1000, 9999),
            'gateway_response' => [
                'status' => 'succeeded',
                'stripe_charge_id' => 'ch_' . rand(1000000000000000000, 9999999999999999999),
            ],
        ];
    }

    /**
     * Verify payment
     */
    public function verify(Request $request): JsonResponse
    {
        $request->validate([
            'payment_id' => 'required|exists:payments,id',
            'transaction_id' => 'required|string',
        ]);

        $payment = DB::table('payments')
            ->where('id', $request->payment_id)
            ->where('transaction_id', $request->transaction_id)
            ->first();

        if (!$payment) {
            return response()->json([
                'success' => false,
                'message' => 'Ödeme bulunamadı.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'payment' => $payment,
        ]);
    }

    /**
     * Process refund
     */
    public function refund(Request $request): JsonResponse
    {
        $request->validate([
            'payment_id' => 'required|exists:payments,id',
            'amount' => 'required|numeric|min:0',
            'reason' => 'required|string',
        ]);

        $payment = DB::table('payments')->where('id', $request->payment_id)->first();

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

        if ($request->amount > $payment->amount) {
            return response()->json([
                'success' => false,
                'message' => 'İade tutarı ödeme tutarından fazla olamaz.',
            ], 400);
        }

        try {
            // Create refund record
            $refundId = DB::table('refunds')->insertGetId([
                'payment_id' => $payment->id,
                'amount' => $request->amount,
                'reason' => $request->reason,
                'status' => 'pending',
                'refund_id' => $this->generateRefundId(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Process refund
            $result = $this->processRefund($payment->payment_method, $payment->transaction_id, $request->amount);

            if ($result['success']) {
                // Update refund status
                DB::table('refunds')
                    ->where('id', $refundId)
                    ->update([
                        'status' => 'completed',
                        'gateway_response' => json_encode($result['gateway_response']),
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
                ]);
            } else {
                // Update refund status
                DB::table('refunds')
                    ->where('id', $refundId)
                    ->update([
                        'status' => 'failed',
                        'gateway_response' => json_encode($result['gateway_response']),
                        'updated_at' => now(),
                    ]);

                return response()->json([
                    'success' => false,
                    'message' => 'İade işlemi başarısız: ' . $result['message'],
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
     * Process refund based on payment method
     */
    private function processRefund(string $method, string $transactionId, float $amount): array
    {
        // Simulate refund processing
        usleep(200000); // 0.2 seconds

        // Simulate success (95% success rate)
        if (rand(1, 100) <= 95) {
            return [
                'success' => true,
                'gateway_response' => [
                    'status' => 'refunded',
                    'refund_id' => 'REF_' . time() . '_' . rand(1000, 9999),
                    'amount' => $amount,
                ],
            ];
        } else {
            return [
                'success' => false,
                'message' => 'İade işlemi reddedildi.',
                'gateway_response' => [
                    'status' => 'failed',
                    'error_code' => 'REFUND_DECLINED',
                ],
            ];
        }
    }

    /**
     * Get payment methods
     */
    public function getPaymentMethods(): JsonResponse
    {
        $methods = [
            [
                'id' => 'credit_card',
                'name' => 'Kredi Kartı',
                'icon' => 'credit-card',
                'enabled' => true,
                'fees' => 2.5,
            ],
            [
                'id' => 'bank_transfer',
                'name' => 'Banka Transferi',
                'icon' => 'bank',
                'enabled' => true,
                'fees' => 0,
            ],
            [
                'id' => 'paypal',
                'name' => 'PayPal',
                'icon' => 'paypal',
                'enabled' => true,
                'fees' => 3.4,
            ],
            [
                'id' => 'stripe',
                'name' => 'Stripe',
                'icon' => 'stripe',
                'enabled' => true,
                'fees' => 2.9,
            ],
        ];

        return response()->json([
            'success' => true,
            'methods' => $methods,
        ]);
    }

    /**
     * Generate transaction ID
     */
    private function generateTransactionId(): string
    {
        return 'TXN_' . time() . '_' . rand(1000, 9999);
    }

    /**
     * Generate refund ID
     */
    private function generateRefundId(): string
    {
        return 'REF_' . time() . '_' . rand(1000, 9999);
    }
}
