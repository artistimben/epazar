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
        Schema::table('categories', function (Blueprint $table) {
            // is_featured kolonunu ekle (eğer yoksa)
            if (!Schema::hasColumn('categories', 'is_featured')) {
                $table->boolean('is_featured')->default(false)->after('is_active');
            }
            
            // banner_image kolonunu ekle (eğer yoksa)
            if (!Schema::hasColumn('categories', 'banner_image')) {
                $table->string('banner_image')->nullable()->after('icon');
            }
            
            // seo_keywords kolonunu ekle (eğer yoksa)
            if (!Schema::hasColumn('categories', 'seo_keywords')) {
                $table->json('seo_keywords')->nullable()->after('meta_keywords');
            }
            
            // custom_fields kolonunu ekle (eğer yoksa)
            if (!Schema::hasColumn('categories', 'custom_fields')) {
                $table->json('custom_fields')->nullable()->after('seo_keywords');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            if (Schema::hasColumn('categories', 'is_featured')) {
                $table->dropColumn('is_featured');
            }
            
            if (Schema::hasColumn('categories', 'banner_image')) {
                $table->dropColumn('banner_image');
            }
            
            if (Schema::hasColumn('categories', 'seo_keywords')) {
                $table->dropColumn('seo_keywords');
            }
            
            if (Schema::hasColumn('categories', 'custom_fields')) {
                $table->dropColumn('custom_fields');
            }
        });
    }
};
