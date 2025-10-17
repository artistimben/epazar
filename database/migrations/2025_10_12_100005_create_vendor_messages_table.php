<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->constrained()->onDelete('cascade');
            $table->foreignId('customer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('order_id')->nullable()->constrained()->onDelete('set null');
            $table->string('subject');
            $table->text('message');
            $table->enum('sender_type', ['vendor', 'customer']);
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('vendor_messages')->onDelete('cascade');
            $table->json('attachments')->nullable();
            $table->timestamps();
            
            $table->index(['vendor_id', 'is_read']);
            $table->index(['customer_id', 'is_read']);
            $table->index('parent_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_messages');
    }
};

