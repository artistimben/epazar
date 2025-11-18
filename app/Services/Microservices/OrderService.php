<?php

namespace App\Services\Microservices;

use App\Repositories\OrderRepository;
use App\Services\CacheService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class OrderService
{
    protected OrderRepository $orderRepository;

    public function __construct(OrderRepository $orderRepository)
    {
        $this->orderRepository = $orderRepository;
    }

    /**
     * Create a new order
     */
    public function create(array $orderData): object
    {
        // Validate order data
        $this->validateOrderData($orderData);

        // Generate order number
        $orderData['order_number'] = $this->generateOrderNumber();
        
        // Set default values
        $orderData = array_merge([
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now()
        ], $orderData);

        try {
            $order = $this->orderRepository->create($orderData);
            
            // Create order items if provided
            if (!empty($orderData['items'])) {
                $this->orderRepository->createOrderItems($order->id, $orderData['items']);
            }
            
            Log::info('Order created successfully', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'user_id' => $order->user_id,
                'total_amount' => $order->total_amount
            ]);

            return $order;
        } catch (\Exception $e) {
            Log::error('Order creation failed', [
                'user_id' => $orderData['user_id'],
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Update order
     */
    public function update(string $orderId, array $orderData): object
    {
        $order = $this->orderRepository->findById($orderId);
        
        if (!$order) {
            throw new \Exception('Order not found');
        }

        // Remove fields that shouldn't be updated directly
        unset($orderData['id'], $orderData['order_number'], $orderData['created_at']);

        $updated = $this->orderRepository->update($orderId, $orderData);
        
        if (!$updated) {
            throw new \Exception('Failed to update order');
        }

        Log::info('Order updated successfully', [
            'order_id' => $orderId,
            'changes' => array_keys($orderData)
        ]);

        return $this->orderRepository->findById($orderId);
    }

    /**
     * Cancel order
     */
    public function cancel(string $orderId, string $reason = null): bool
    {
        $order = $this->orderRepository->findById($orderId);
        
        if (!$order) {
            throw new \Exception('Order not found');
        }

        if (in_array($order->status, ['completed', 'cancelled', 'shipped'])) {
            throw new \Exception('Order cannot be cancelled in current status');
        }

        $result = $this->orderRepository->cancel($orderId, $reason);
        
        if ($result) {
            // Release reserved stock
            $this->releaseReservedStock($orderId);
            
            Log::info('Order cancelled successfully', [
                'order_id' => $orderId,
                'reason' => $reason
            ]);
        }

        return $result;
    }

    /**
     * Update order status
     */
    public function updateStatus(string $orderId, string $status, array $metadata = []): bool
    {
        $order = $this->orderRepository->findById($orderId);
        
        if (!$order) {
            throw new \Exception('Order not found');
        }

        $result = $this->orderRepository->updateStatus($orderId, $status, $metadata);
        
        if ($result) {
            Log::info('Order status updated', [
                'order_id' => $orderId,
                'old_status' => $order->status,
                'new_status' => $status,
                'metadata' => $metadata
            ]);
        }

        return $result;
    }

    /**
     * Get order details
     */
    public function getOrderDetails(string $orderId): array
    {
        $order = $this->orderRepository->findById($orderId);
        
        if (!$order) {
            throw new \Exception('Order not found');
        }

        return [
            'order' => $order,
            'items' => $this->orderRepository->getOrderItems($orderId),
            'shipments' => $this->orderRepository->getShipments($orderId),
            'returns' => $this->orderRepository->getReturns($orderId),
            'payment_history' => $this->orderRepository->getPaymentHistory($orderId)
        ];
    }

    /**
     * Get orders by user
     */
    public function getUserOrders(string $userId, array $params = []): array
    {
        $page = $params['page'] ?? 1;
        $limit = $params['limit'] ?? 20;
        $status = $params['status'] ?? null;

        $orders = $this->orderRepository->getByUser($userId, $page, $limit);
        
        // Filter by status if provided
        if ($status) {
            $orders = $orders->where('status', $status);
        }
        
        return [
            'orders' => $orders,
            'user_id' => $userId,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $limit,
                'total' => $orders->count(),
                'has_more' => $orders->count() === $limit
            ]
        ];
    }

    /**
     * Get orders by vendor
     */
    public function getVendorOrders(string $vendorId, array $params = []): array
    {
        $page = $params['page'] ?? 1;
        $limit = $params['limit'] ?? 20;
        $status = $params['status'] ?? null;

        $orders = $this->orderRepository->getByVendor($vendorId, $page, $limit);
        
        // Filter by status if provided
        if ($status) {
            $orders = $orders->where('status', $status);
        }
        
        return [
            'orders' => $orders,
            'vendor_id' => $vendorId,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $limit,
                'total' => $orders->count(),
                'has_more' => $orders->count() === $limit
            ]
        ];
    }

    /**
     * Create shipment
     */
    public function createShipment(string $orderId, array $shipmentData): object
    {
        $order = $this->orderRepository->findById($orderId);
        
        if (!$order) {
            throw new \Exception('Order not found');
        }

        // Generate tracking number if not provided
        if (!isset($shipmentData['tracking_number'])) {
            $shipmentData['tracking_number'] = $this->generateTrackingNumber();
        }

        $shipment = $this->orderRepository->createShipment($orderId, $shipmentData);
        
        // Update order status to shipped if this is the first shipment
        if ($order->status === 'processing') {
            $this->updateStatus($orderId, 'shipped');
        }

        Log::info('Shipment created successfully', [
            'order_id' => $orderId,
            'tracking_number' => $shipment->tracking_number
        ]);

        return $shipment;
    }

    /**
     * Create return request
     */
    public function createReturn(string $orderId, array $returnData): object
    {
        $order = $this->orderRepository->findById($orderId);
        
        if (!$order) {
            throw new \Exception('Order not found');
        }

        if (!in_array($order->status, ['completed', 'delivered'])) {
            throw new \Exception('Order must be completed or delivered to create return');
        }

        $return = $this->orderRepository->createReturn($orderId, $returnData);
        
        Log::info('Return request created', [
            'order_id' => $orderId,
            'return_id' => $return->id,
            'reason' => $returnData['reason'] ?? 'Not specified'
        ]);

        return $return;
    }

    /**
     * Process payment
     */
    public function processPayment(string $orderId, array $paymentData): object
    {
        $order = $this->orderRepository->findById($orderId);
        
        if (!$order) {
            throw new \Exception('Order not found');
        }

        // Create payment record
        $payment = $this->orderRepository->createPaymentRecord($orderId, $paymentData);
        
        // Update order status based on payment result
        if ($paymentData['status'] === 'successful') {
            $this->updateStatus($orderId, 'confirmed');
        } elseif ($paymentData['status'] === 'failed') {
            $this->updateStatus($orderId, 'payment_failed');
        }

        Log::info('Payment processed', [
            'order_id' => $orderId,
            'payment_id' => $payment->id,
            'status' => $paymentData['status'],
            'amount' => $paymentData['amount']
        ]);

        return $payment;
    }

    /**
     * Get order analytics
     */
    public function getOrderAnalytics(array $filters = []): array
    {
        return $this->orderRepository->getOrderAnalytics($filters);
    }

    /**
     * Get user order statistics
     */
    public function getUserOrderStats(string $userId): array
    {
        return $this->orderRepository->getUserOrderStats($userId);
    }

    /**
     * Get vendor order statistics
     */
    public function getVendorOrderStats(string $vendorId): array
    {
        return $this->orderRepository->getVendorOrderStats($vendorId);
    }

    /**
     * Calculate order total
     */
    public function calculateOrderTotal(array $items, array $discounts = []): array
    {
        $subtotal = 0;
        $taxAmount = 0;
        $discountAmount = 0;
        $shippingCost = 0;

        // Calculate subtotal from items
        foreach ($items as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        // Apply discounts
        foreach ($discounts as $discount) {
            if ($discount['type'] === 'percentage') {
                $discountAmount += ($subtotal * $discount['value']) / 100;
            } elseif ($discount['type'] === 'fixed') {
                $discountAmount += $discount['value'];
            }
        }

        // Calculate tax (assuming 18% VAT)
        $taxableAmount = $subtotal - $discountAmount;
        $taxAmount = $taxableAmount * 0.18;

        // Calculate shipping cost (simplified)
        $shippingCost = $subtotal > 150 ? 0 : 25; // Free shipping over 150 TL

        $total = $subtotal - $discountAmount + $taxAmount + $shippingCost;

        return [
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'tax_amount' => $taxAmount,
            'shipping_cost' => $shippingCost,
            'total' => $total
        ];
    }

    /**
     * Validate order data
     */
    private function validateOrderData(array $data): void
    {
        $required = ['user_id', 'vendor_id', 'total_amount'];
        
        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new \Exception("Field {$field} is required");
            }
        }

        // Validate total amount
        if (!is_numeric($data['total_amount']) || $data['total_amount'] <= 0) {
            throw new \Exception('Total amount must be a positive number');
        }

        // Validate items if provided
        if (!empty($data['items'])) {
            foreach ($data['items'] as $item) {
                if (empty($item['product_id']) || empty($item['quantity']) || empty($item['price'])) {
                    throw new \Exception('Each item must have product_id, quantity, and price');
                }
            }
        }
    }

    /**
     * Generate order number
     */
    private function generateOrderNumber(): string
    {
        $prefix = 'ORD';
        $timestamp = now()->format('Ymd');
        $random = str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
        
        return $prefix . $timestamp . $random;
    }

    /**
     * Generate tracking number
     */
    private function generateTrackingNumber(): string
    {
        $prefix = 'TRK';
        $random = strtoupper(Str::random(10));
        
        return $prefix . $random;
    }

    /**
     * Release reserved stock when order is cancelled
     */
    private function releaseReservedStock(string $orderId): void
    {
        $items = $this->orderRepository->getOrderItems($orderId);
        
        foreach ($items as $item) {
            // This would typically call the ProductService to release stock
            // For now, we'll just log the action
            Log::info('Releasing reserved stock for cancelled order', [
                'order_id' => $orderId,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity
            ]);
        }
    }

    /**
     * Get order timeline
     */
    public function getOrderTimeline(string $orderId): array
    {
        $order = $this->orderRepository->findById($orderId);
        
        if (!$order) {
            throw new \Exception('Order not found');
        }

        $timeline = [
            [
                'event' => 'order_created',
                'timestamp' => $order->created_at,
                'description' => 'Order created'
            ]
        ];

        // Add status change events
        if ($order->confirmed_at) {
            $timeline[] = [
                'event' => 'order_confirmed',
                'timestamp' => $order->confirmed_at,
                'description' => 'Order confirmed'
            ];
        }

        if ($order->processing_at) {
            $timeline[] = [
                'event' => 'order_processing',
                'timestamp' => $order->processing_at,
                'description' => 'Order processing started'
            ];
        }

        if ($order->shipped_at) {
            $timeline[] = [
                'event' => 'order_shipped',
                'timestamp' => $order->shipped_at,
                'description' => 'Order shipped'
            ];
        }

        if ($order->delivered_at) {
            $timeline[] = [
                'event' => 'order_delivered',
                'timestamp' => $order->delivered_at,
                'description' => 'Order delivered'
            ];
        }

        if ($order->cancelled_at) {
            $timeline[] = [
                'event' => 'order_cancelled',
                'timestamp' => $order->cancelled_at,
                'description' => 'Order cancelled'
            ];
        }

        // Sort by timestamp
        usort($timeline, function ($a, $b) {
            return strtotime($a['timestamp']) - strtotime($b['timestamp']);
        });

        return $timeline;
    }

    /**
     * Get order summary for dashboard
     */
    public function getOrderSummary(array $filters = []): array
    {
        $analytics = $this->orderRepository->getOrderAnalytics($filters);
        
        return [
            'total_orders' => $analytics['total_orders'],
            'total_revenue' => $analytics['total_amount'],
            'average_order_value' => $analytics['average_order_value'],
            'orders_by_status' => $analytics['orders_by_status'],
            'recent_orders' => $analytics['orders_by_day']->take(7)
        ];
    }
}
