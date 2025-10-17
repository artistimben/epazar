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
        // Communication Templates Table - ÖNCE OLUŞTURULMALI
        Schema::create('communication_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['sms', 'email']);
            $table->string('subject')->nullable();
            $table->longText('content');
            $table->json('variables')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['type']);
            $table->index(['is_active']);
        });

        // SMS Messages Table
        Schema::create('sms_messages', function (Blueprint $table) {
            $table->id();
            $table->enum('provider', ['netgsm', 'iletimerkezi']);
            $table->json('phone_numbers');
            $table->text('message');
            $table->boolean('unicode')->default(false);
            $table->foreignId('template_id')->nullable()->constrained('communication_templates')->onDelete('set null');
            $table->enum('status', ['pending', 'sent', 'failed'])->default('pending');
            $table->string('provider_message_id')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
            
            $table->index(['provider']);
            $table->index(['status']);
            $table->index(['created_at']);
        });

        // Email Messages Table
        Schema::create('email_messages', function (Blueprint $table) {
            $table->id();
            $table->enum('provider', ['sendgrid', 'mailgun']);
            $table->json('to');
            $table->string('subject');
            $table->longText('content');
            $table->foreignId('template_id')->nullable()->constrained('communication_templates')->onDelete('set null');
            $table->json('attachments')->nullable();
            $table->enum('status', ['pending', 'sent', 'failed'])->default('pending');
            $table->string('provider_message_id')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
            
            $table->index(['provider']);
            $table->index(['status']);
            $table->index(['created_at']);
        });

        // Bulk SMS Messages Table
        Schema::create('bulk_sms_messages', function (Blueprint $table) {
            $table->id();
            $table->enum('provider', ['netgsm', 'iletimerkezi']);
            $table->integer('recipient_count');
            $table->text('message');
            $table->foreignId('template_id')->nullable()->constrained('communication_templates')->onDelete('set null');
            $table->enum('status', ['pending', 'sent', 'failed'])->default('pending');
            $table->string('provider_bulk_id')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
            
            $table->index(['provider']);
            $table->index(['status']);
        });

        // SMS Recipients Table
        Schema::create('sms_recipients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bulk_sms_id')->constrained('bulk_sms_messages')->onDelete('cascade');
            $table->string('phone_number');
            $table->string('name')->nullable();
            $table->enum('status', ['pending', 'sent', 'failed'])->default('pending');
            $table->text('error_message')->nullable();
            $table->timestamps();
            
            $table->index(['bulk_sms_id']);
            $table->index(['status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sms_recipients');
        Schema::dropIfExists('bulk_sms_messages');
        Schema::dropIfExists('communication_templates');
        Schema::dropIfExists('email_messages');
        Schema::dropIfExists('sms_messages');
    }
};
