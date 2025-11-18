<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection('orders_db')->create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('vendor_id');
            $table->string('status')->default('pending');
            $table->decimal('subtotal', 10, 2);
            $table->decimal('tax_amount', 10, 2)->default(0);
            $table->decimal('shipping_cost', 10, 2)->default(0);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2);
            $table->string('currency', 3)->default('TRY');
            $table->string('payment_method')->nullable();
            $table->string('payment_status')->default('pending');
            $table->text('shipping_address');
            $table->text('billing_address')->nullable();
            $table->text('notes')->nullable();
            $table->string('cancel_reason')->nullable();
            
            // Status timestamps
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('processing_at')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            
            $table->timestamps();

            // Critical performance indexes
            $table->index(['user_id', 'status'], 'idx_user_status');
            $table->index(['vendor_id', 'status'], 'idx_vendor_status');
            $table->index(['status'], 'idx_status');
            $table->index(['order_number'], 'idx_order_number');
            $table->index(['created_at'], 'idx_created_at');
            $table->index(['total_amount'], 'idx_total_amount');
            $table->index(['payment_status'], 'idx_payment_status');
            
            // Composite indexes for common queries
            $table->index(['user_id', 'created_at'], 'idx_user_created');
            $table->index(['vendor_id', 'created_at'], 'idx_vendor_created');
            $table->index(['status', 'created_at'], 'idx_status_created');
            $table->index(['user_id', 'status', 'created_at'], 'idx_user_status_created');
            $table->index(['vendor_id', 'status', 'created_at'], 'idx_vendor_status_created');
            
            // Date-based indexes for analytics
            $table->index(['confirmed_at'], 'idx_confirmed_at');
            $table->index(['shipped_at'], 'idx_shipped_at');
            $table->index(['delivered_at'], 'idx_delivered_at');
            $table->index(['cancelled_at'], 'idx_cancelled_at');
        });

        // Partitioning removed due to MariaDB limitations with function-based partitioning
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('orders_db')->dropIfExists('orders');
    }
};
