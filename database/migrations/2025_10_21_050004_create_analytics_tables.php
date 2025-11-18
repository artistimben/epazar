<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Credit Transactions Table
        Schema::connection('analytics_db')->create('credit_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->enum('type', ['credit', 'debit']);
            $table->decimal('amount', 10, 2);
            $table->string('description')->nullable();
            $table->string('reference_type')->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->timestamps();

            // Indexes for analytics queries
            $table->index(['user_id', 'type'], 'idx_user_type');
            $table->index(['type', 'created_at'], 'idx_type_created');
            $table->index(['user_id', 'created_at'], 'idx_user_created');
            $table->index(['created_at'], 'idx_created_at');
        });

        // Vendor Transactions Table
        Schema::connection('analytics_db')->create('vendor_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vendor_id');
            $table->unsignedBigInteger('order_id');
            $table->decimal('amount', 10, 2);
            $table->string('type')->default('sale');
            $table->string('description')->nullable();
            $table->timestamps();

            // Performance indexes
            $table->index(['vendor_id', 'created_at'], 'idx_vendor_created');
            $table->index(['order_id'], 'idx_order_id');
            $table->index(['type', 'created_at'], 'idx_type_created');
            $table->index(['created_at'], 'idx_created_at');
        });

        // Vendor Payouts Table
        Schema::connection('analytics_db')->create('vendor_payouts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vendor_id');
            $table->decimal('amount', 10, 2);
            $table->string('status')->default('pending');
            $table->string('payment_method')->nullable();
            $table->string('reference_id')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            // Indexes for payout management
            $table->index(['vendor_id', 'status'], 'idx_vendor_status');
            $table->index(['status', 'created_at'], 'idx_status_created');
            $table->index(['created_at'], 'idx_created_at');
            $table->index(['processed_at'], 'idx_processed_at');
        });

        // Partition analytics tables by month for better performance
        DB::connection('analytics_db')->statement('
            ALTER TABLE credit_transactions PARTITION BY RANGE (YEAR(created_at) * 100 + MONTH(created_at)) (
                PARTITION p202310 VALUES LESS THAN (202311),
                PARTITION p202311 VALUES LESS THAN (202312),
                PARTITION p202312 VALUES LESS THAN (202401),
                PARTITION p202401 VALUES LESS THAN (202402),
                PARTITION p202402 VALUES LESS THAN (202403),
                PARTITION p202403 VALUES LESS THAN (202404),
                PARTITION p202404 VALUES LESS THAN (202405),
                PARTITION p202405 VALUES LESS THAN (202406),
                PARTITION p202406 VALUES LESS THAN (202407),
                PARTITION p202407 VALUES LESS THAN (202408),
                PARTITION p202408 VALUES LESS THAN (202409),
                PARTITION p202409 VALUES LESS THAN (202410),
                PARTITION p202410 VALUES LESS THAN (202411),
                PARTITION p202411 VALUES LESS THAN (202412),
                PARTITION p202412 VALUES LESS THAN (202501),
                PARTITION p_future VALUES LESS THAN MAXVALUE
            )
        ');

        DB::connection('analytics_db')->statement('
            ALTER TABLE vendor_transactions PARTITION BY RANGE (YEAR(created_at) * 100 + MONTH(created_at)) (
                PARTITION p202310 VALUES LESS THAN (202311),
                PARTITION p202311 VALUES LESS THAN (202312),
                PARTITION p202312 VALUES LESS THAN (202401),
                PARTITION p202401 VALUES LESS THAN (202402),
                PARTITION p202402 VALUES LESS THAN (202403),
                PARTITION p202403 VALUES LESS THAN (202404),
                PARTITION p202404 VALUES LESS THAN (202405),
                PARTITION p202405 VALUES LESS THAN (202406),
                PARTITION p202406 VALUES LESS THAN (202407),
                PARTITION p202407 VALUES LESS THAN (202408),
                PARTITION p202408 VALUES LESS THAN (202409),
                PARTITION p202409 VALUES LESS THAN (202410),
                PARTITION p202410 VALUES LESS THAN (202411),
                PARTITION p202411 VALUES LESS THAN (202412),
                PARTITION p202412 VALUES LESS THAN (202501),
                PARTITION p_future VALUES LESS THAN MAXVALUE
            )
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('analytics_db')->dropIfExists('vendor_payouts');
        Schema::connection('analytics_db')->dropIfExists('vendor_transactions');
        Schema::connection('analytics_db')->dropIfExists('credit_transactions');
    }
};
