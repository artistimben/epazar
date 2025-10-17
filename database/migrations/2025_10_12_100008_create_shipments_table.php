<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('vendor_id')->constrained()->onDelete('cascade');
            $table->string('tracking_number')->unique();
            $table->string('carrier'); // Aras, MNG, Yurtiçi, etc
            $table->enum('status', ['pending', 'picked_up', 'in_transit', 'out_for_delivery', 'delivered', 'failed', 'returned'])->default('pending');
            $table->json('shipping_address');
            $table->decimal('weight', 8, 2)->nullable();
            $table->string('package_size')->nullable(); // small, medium, large
            $table->decimal('shipping_cost', 10, 2)->nullable();
            $table->text('notes')->nullable();
            $table->json('tracking_history')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
            
            $table->index(['vendor_id', 'status']);
            $table->index('tracking_number');
            $table->index('carrier');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};

