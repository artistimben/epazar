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
        Schema::create('shipping_labels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->enum('provider', ['aras', 'yurtici', 'mng', 'surat']);
            $table->string('tracking_number')->unique();
            $table->string('provider_tracking_number')->nullable();
            $table->enum('package_type', ['document', 'package', 'heavy']);
            $table->decimal('weight', 8, 2);
            $table->json('dimensions'); // {length, width, height}
            $table->decimal('declared_value', 10, 2);
            $table->enum('status', ['created', 'ready', 'shipped', 'delivered', 'failed'])->default('created');
            $table->string('label_url')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamps();
            
            $table->index(['order_id']);
            $table->index(['provider']);
            $table->index(['status']);
            $table->index(['tracking_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipping_labels');
    }
};
