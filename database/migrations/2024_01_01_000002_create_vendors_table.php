<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('business_name');
            $table->string('business_email')->unique();
            $table->string('business_phone')->nullable();
            $table->string('tax_number')->nullable();
            $table->string('business_address')->nullable();
            $table->string('logo')->nullable();
            $table->text('description')->nullable();
            $table->enum('status', ['active', 'inactive', 'pending', 'suspended'])->default('pending');
            $table->enum('verification_status', ['verified', 'unverified', 'rejected'])->default('unverified');
            $table->decimal('commission_rate', 5, 2)->default(5.00);
            $table->decimal('total_sales', 15, 2)->default(0);
            $table->integer('total_products')->default(0);
            $table->integer('total_orders')->default(0);
            $table->decimal('rating', 3, 2)->default(0);
            $table->integer('review_count')->default(0);
            $table->json('settings')->nullable();
            $table->json('bank_info')->nullable();
            $table->timestamps();
            
            // Indexes for performance
            $table->index(['status', 'verification_status']);
            $table->index('business_email');
            $table->index('created_at');
            $table->index('total_sales');
        });
    }

    public function down()
    {
        Schema::dropIfExists('vendors');
    }
};