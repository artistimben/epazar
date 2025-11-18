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
        Schema::create('xml_field_mappings', function (Blueprint $table) {
            $table->id();
            $table->string('vendor_id', 36)->index(); // UUID from vendors table
            $table->string('xml_field_name')->comment('XML alanı adı');
            $table->string('system_field_name')->comment('Sistem alanı adı');
            $table->boolean('is_custom_attribute')->default(false)->comment('Özel attribute mi?');
            $table->string('transform_function')->nullable()->comment('Dönüştürme fonksiyonu');
            $table->boolean('is_required')->default(false)->comment('Zorunlu alan mı?');
            $table->string('default_value')->nullable()->comment('Varsayılan değer');
            $table->json('validation_rules')->nullable()->comment('Validasyon kuralları');
            $table->timestamps();
            
            // Indexes
            $table->index(['vendor_id', 'xml_field_name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('xml_field_mappings');
    }
};
