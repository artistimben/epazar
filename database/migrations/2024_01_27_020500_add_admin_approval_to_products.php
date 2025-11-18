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
        Schema::connection('products_db')->table('products', function (Blueprint $table) {
            $table->boolean('admin_approved')->default(false)->after('is_active');
            $table->timestamp('admin_approved_at')->nullable()->after('admin_approved');
            $table->unsignedBigInteger('admin_approved_by')->nullable()->after('admin_approved_at');
            $table->boolean('admin_rejected')->default(false)->after('admin_approved_by');
            $table->text('rejection_reason')->nullable()->after('admin_rejected');
            $table->timestamp('admin_rejected_at')->nullable()->after('rejection_reason');
            
            $table->index('admin_approved');
            $table->index('admin_rejected');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('products_db')->table('products', function (Blueprint $table) {
            $table->dropIndex(['admin_approved']);
            $table->dropIndex(['admin_rejected']);
            $table->dropColumn([
                'admin_approved',
                'admin_approved_at',
                'admin_approved_by',
                'admin_rejected',
                'rejection_reason',
                'admin_rejected_at'
            ]);
        });
    }
};

