<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->integer('threshold'); // Alert when stock falls below this
            $table->integer('current_stock');
            $table->enum('alert_type', ['low_stock', 'out_of_stock', 'restock_needed']);
            $table->enum('status', ['active', 'resolved', 'ignored'])->default('active');
            $table->boolean('notification_sent')->default(false);
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
            
            $table->index(['vendor_id', 'status']);
            $table->index(['product_id', 'status']);
            $table->index('alert_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_alerts');
    }
};

