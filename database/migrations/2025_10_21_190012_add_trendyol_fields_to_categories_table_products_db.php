<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'products_db';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection('products_db')->table('categories', function (Blueprint $table) {
            // Check if columns don't exist before adding
            if (!Schema::connection('products_db')->hasColumn('categories', 'external_id')) {
                $table->string('external_id')->nullable()->after('id');
            }
            if (!Schema::connection('products_db')->hasColumn('categories', 'source')) {
                $table->string('source')->nullable()->after('external_id')->comment('trendyol, n11, hepsiburada, etc.');
            }
            if (!Schema::connection('products_db')->hasColumn('categories', 'level')) {
                $table->integer('level')->default(0)->after('parent_id');
            }
            if (!Schema::connection('products_db')->hasColumn('categories', 'path')) {
                $table->text('path')->nullable()->after('level');
            }
            if (!Schema::connection('products_db')->hasColumn('categories', 'is_active')) {
                $table->boolean('is_active')->default(1)->after('path');
            }
            
            // Add indexes for better performance
            if (!Schema::connection('products_db')->hasColumn('categories', 'external_id')) {
                $table->index(['external_id', 'source']);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('products_db')->table('categories', function (Blueprint $table) {
            $table->dropColumn(['external_id', 'source', 'level', 'path', 'is_active']);
        });
    }
};
