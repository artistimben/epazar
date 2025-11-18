<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'products_db';

    public function up(): void
    {
        Schema::connection('products_db')->table('products', function (Blueprint $table) {
            // Source tracking
            $table->string('source_provider', 50)->nullable()->index()->after('vendor_id'); // trendyol, hepsiburada, n11, generic
            $table->string('source_product_id')->nullable()->index()->after('source_provider'); // External product ID
            $table->string('source_sku')->nullable()->index()->after('source_product_id'); // External SKU
            $table->text('source_url')->nullable()->after('source_sku'); // Original product URL
            
            // XML attributes as JSON
            $table->json('xml_attributes')->nullable()->after('attributes'); // Raw XML attributes
            
            // Import tracking
            $table->timestamp('last_synced_at')->nullable()->after('updated_at');
            $table->boolean('is_imported')->default(false)->index()->after('last_synced_at');
            $table->unsignedBigInteger('import_log_id')->nullable()->index()->after('is_imported');
            
            // Unique constraint for source tracking
            $table->unique(['source_provider', 'source_product_id'], 'unique_source_product');
        });
    }

    public function down(): void
    {
        Schema::connection('products_db')->table('products', function (Blueprint $table) {
            $table->dropIndex(['source_provider']);
            $table->dropIndex(['source_product_id']);
            $table->dropIndex(['source_sku']);
            $table->dropIndex(['is_imported']);
            $table->dropIndex(['import_log_id']);
            $table->dropUnique('unique_source_product');
            
            $table->dropColumn([
                'source_provider',
                'source_product_id',
                'source_sku',
                'source_url',
                'xml_attributes',
                'last_synced_at',
                'is_imported',
                'import_log_id',
            ]);
        });
    }
};

