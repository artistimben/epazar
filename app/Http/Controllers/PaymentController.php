<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;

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
     * Show checkout page
     */
    public function checkout()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('sepet.index')->with('error', 'Sepetiniz boş.');
        }
        
        $cartItems = [];
        $subtotal = 0;
        
        foreach ($cart as $productId => $item) {
            $product = Product::with('vendor')->find($productId);
            if ($product) {
                $priceInTry = $product->getPriceInTry();
                $itemSubtotal = $priceInTry * $item['quantity'];
                
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'price' => $priceInTry,
                    'subtotal' => $itemSubtotal
                ];
                $subtotal += $itemSubtotal;
            }
        }
        
        // KDV hesaplama (%20)
        $taxRate = 0.20;
        $taxAmount = $subtotal * $taxRate;
        $total = $subtotal + $taxAmount;
        
        return view('payment.checkout', compact('cartItems', 'subtotal', 'taxAmount', 'total'));
    }
    
    /**
     * Complete checkout - Create order and process payment
     */
    public function completeCheckout(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|string',
            'cardholder_name' => 'required_if:payment_method,credit_card|nullable|string',
            'card_number' => 'required_if:payment_method,credit_card|nullable|string',
            'expiry_date' => 'required_if:payment_method,credit_card|nullable|string',
            'cvv' => 'required_if:payment_method,credit_card|nullable|string',
            'order_note' => 'nullable|string',
        ]);

        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('sepet.index')->with('error', 'Sepetiniz boş.');
        }

        try {
            DB::beginTransaction();

            // Prepare order items
            $orderItems = [];
            $subtotal = 0;
            $firstVendorId = null;
            
            foreach ($cart as $productId => $item) {
                $product = Product::with('vendor')->find($productId);
                if (!$product) {
                    continue;
                }
                
                // Get first vendor ID for order
                if ($firstVendorId === null && $product->vendor_id) {
                    $firstVendorId = $product->vendor_id;
                }
                
                $priceInTry = $product->getPriceInTry();
                $itemSubtotal = $priceInTry * $item['quantity'];
                
                // Get vendor ID as string (UUID format)
                $vendorId = $product->vendor_id;
                if (is_numeric($vendorId)) {
                    // If numeric, we need to get the UUID from vendors table
                    $vendor = DB::connection('products_db')->table('vendors')->where('id', $vendorId)->first();
                    $vendorId = $vendor->id ?? (string)$vendorId;
                } else {
                    $vendorId = (string)$vendorId;
                }
                
                $orderItems[] = [
                    'product_id' => $productId,
                    'vendor_id' => $vendorId,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku ?? 'SKU-' . $productId,
                    'product_image' => $product->main_image ?? null,
                    'quantity' => $item['quantity'],
                    'unit_price' => $priceInTry,
                    'total_price' => $itemSubtotal,
                ];
                
                $subtotal += $itemSubtotal;
            }

            if (empty($orderItems)) {
                throw new \Exception('Sepetinizde geçerli ürün bulunamadı.');
            }

            // If no vendor found, use default vendor ID 1
            if ($firstVendorId === null) {
                $firstVendorId = 1;
            }

            // Calculate shipping cost from products
            $totalShippingCost = 0;
            $firstCarrierId = null;
            foreach ($orderItems as $item) {
                $product = Product::find($item['product_id']);
                if ($product && $product->shipping_cost) {
                    $totalShippingCost += $product->shipping_cost * $item['quantity'];
                    if (!$firstCarrierId && $product->carrier_id) {
                        $firstCarrierId = $product->carrier_id;
                    }
                }
            }

            // Calculate tax and total
            $taxRate = 0.20;
            $taxAmount = $subtotal * $taxRate;
            $total = $subtotal + $taxAmount + $totalShippingCost;

            // Generate order number
            $orderNumber = 'ORD-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

            // Create order
            $orderId = DB::connection('orders_db')->table('orders')->insertGetId([
                'user_id' => Auth::id() ?? 1,
                'vendor_id' => $firstVendorId,
                'order_number' => $orderNumber,
                'total_amount' => $total,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'shipping_cost' => $totalShippingCost,
                'carrier_id' => $firstCarrierId,
                'shipping_status' => 'preparing',
                'status' => 'pending',
                'payment_status' => 'pending',
                'payment_method' => $request->payment_method,
                'shipping_address' => Auth::user()->address ?? 'Adres bilgisi eksik',
                'billing_address' => Auth::user()->address ?? 'Adres bilgisi eksik',
                'notes' => $request->order_note,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Create order items
            foreach ($orderItems as $item) {
                $product = Product::find($item['product_id']);
                
                $orderItemData = [
                    'order_id' => $orderId,
                    'product_id' => $item['product_id'],
                    'vendor_id' => $item['vendor_id'],
                    'product_name' => $item['product_name'],
                    'product_sku' => $item['product_sku'],
                    'product_image' => $item['product_image'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'], // order_items tablosunda 'unit_price' alanı var
                    'total_price' => $item['total_price'], // order_items tablosunda 'total_price' alanı var
                    'status' => 'pending',
                    'shipping_status' => 'preparing',
                    'carrier_id' => $product->carrier_id ?? null,
                    'shipping_cost' => ($product->shipping_cost ?? 0) * $item['quantity'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                
                DB::connection('orders_db')->table('order_items')->insert($orderItemData);

                // Update product stock
                Product::where('id', $item['product_id'])->decrement('stock_quantity', $item['quantity']);
            }

            // Process payment
            $paymentData = [
                'order_id' => $orderId,
                'payment_method' => $request->payment_method,
                'amount' => $total,
                'currency' => 'TRY',
            ];

            if ($request->payment_method === 'credit_card') {
                $paymentData['cardholder_name'] = $request->cardholder_name;
                $paymentData['card_number'] = $request->card_number;
                $paymentData['expiry_date'] = $request->expiry_date;
                $paymentData['cvv'] = $request->cvv;
            }

            $paymentResult = $this->processPayment($request->payment_method, $paymentData);

            if ($paymentResult['success']) {
                // Update order status
                DB::connection('orders_db')->table('orders')
                    ->where('id', $orderId)
                    ->update([
                        'status' => 'processing',
                        'payment_status' => 'paid',
                        'updated_at' => now(),
                    ]);

                // Create payment record
                DB::connection('orders_db')->table('payments')->insert([
                    'order_id' => $orderId,
                    'payment_method' => $request->payment_method,
                    'amount' => $total,
                    'currency' => 'TRY',
                    'status' => 'completed',
                    'transaction_id' => $paymentResult['transaction_id'] ?? $this->generateTransactionId(),
                    'gateway_response' => json_encode($paymentResult['gateway_response'] ?? []),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Clear cart
                session()->forget('cart');

                DB::commit();

                return redirect()->route('customer.dashboard')
                    ->with('success', 'Siparişiniz başarıyla oluşturuldu! Sipariş numaranız: ' . $orderNumber);
            } else {
                // Payment failed
                DB::connection('orders_db')->table('orders')
                    ->where('id', $orderId)
                    ->update([
                        'status' => 'payment_failed',
                        'payment_status' => 'failed',
                        'updated_at' => now(),
                    ]);

                DB::rollBack();

                return back()->with('error', 'Ödeme işlemi başarısız: ' . ($paymentResult['message'] ?? 'Bilinmeyen hata'));
            }

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Checkout error: ' . $e->getMessage());
            
            return back()->with('error', 'Sipariş oluşturulurken hata oluştu: ' . $e->getMessage());
        }
    }
    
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
