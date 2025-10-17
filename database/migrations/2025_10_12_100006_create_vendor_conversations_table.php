<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->constrained()->onDelete('cascade');
            $table->foreignId('customer_id')->constrained('users')->onDelete('cascade');
            $table->string('subject');
            $table->enum('status', ['open', 'closed', 'archived'])->default('open');
            $table->foreignId('last_message_id')->nullable()->constrained('vendor_messages')->onDelete('set null');
            $table->timestamp('last_message_at')->nullable();
            $table->integer('unread_vendor_count')->default(0);
            $table->integer('unread_customer_count')->default(0);
            $table->timestamps();
            
            $table->index(['vendor_id', 'status']);
            $table->index(['customer_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_conversations');
    }
};

