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
        // USERS_DB - Kullanıcı ve Müşteri Tabloları
        Schema::connection('users_db')->create('users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('phone', 20)->nullable();
            $table->enum('role', ['admin', 'vendor', 'customer'])->default('customer');
            $table->boolean('is_active')->default(true);
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamps();
            
            $table->index(['email', 'role']);
            $table->index('created_at');
        });

        Schema::connection('users_db')->create('customer_profiles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id');
            $table->string('tc_no', 11)->nullable();
            $table->date('birth_date')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->text('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('district', 100)->nullable();
            $table->string('postal_code', 10)->nullable();
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->index('user_id');
        });

        Schema::connection('users_db')->create('customer_points', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id');
            $table->integer('total_points')->default(0);
            $table->integer('available_points')->default(0);
            $table->integer('used_points')->default(0);
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->index('user_id');
        });

        // PRODUCTS_DB - Satıcı Tablosu
        Schema::connection('products_db')->create('vendors', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id');
            $table->string('business_name');
            $table->enum('business_type', ['individual', 'limited', 'corporation'])->default('individual');
            $table->string('tax_office')->nullable();
            $table->string('tax_number', 20)->nullable();
            $table->string('company_title')->nullable();
            $table->string('authorized_person')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('mobile', 20)->nullable();
            $table->text('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('district', 100)->nullable();
            $table->string('postal_code', 10)->nullable();
            $table->string('category', 100)->nullable();
            $table->string('iban', 32)->nullable();
            $table->string('bank_name', 100)->nullable();
            $table->decimal('commission_rate', 5, 2)->default(10.00);
            $table->enum('status', ['pending', 'active', 'suspended', 'banned'])->default('pending');
            $table->boolean('is_verified')->default(false);
            $table->decimal('rating', 3, 2)->default(0.00);
            $table->integer('total_sales')->default(0);
            $table->timestamps();
            
            $table->index(['user_id', 'status']);
            $table->index('business_name');
            $table->index('created_at');
        });

        // INTEGRATIONS_DB - Satıcı API Keys
        Schema::connection('integrations_db')->create('vendor_api_keys', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('vendor_id');
            $table->string('api_key', 100)->unique();
            $table->string('api_secret');
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_used_at')->nullable();
            $table->timestamps();
            
            $table->index(['vendor_id', 'is_active']);
            $table->index('api_key');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('integrations_db')->dropIfExists('vendor_api_keys');
        Schema::connection('products_db')->dropIfExists('vendors');
        Schema::connection('users_db')->dropIfExists('customer_points');
        Schema::connection('users_db')->dropIfExists('customer_profiles');
        Schema::connection('users_db')->dropIfExists('users');
    }
};
