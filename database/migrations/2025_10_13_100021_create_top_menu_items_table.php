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
        Schema::create('top_menu_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->string('title'); // Menu item başlığı (kategori adından farklı olabilir)
            $table->string('icon')->nullable(); // Bootstrap icon sınıfı
            $table->string('badge_text')->nullable(); // "Yeni", "İndirim" gibi etiketler
            $table->string('badge_color')->nullable(); // Badge rengi
            $table->integer('sort_order')->default(0); // Sıralama
            $table->boolean('is_active')->default(true); // Aktif/Pasif
            $table->timestamps();
            
            // Indexes (foreign key kaldırıldı çünkü categories farklı veritabanında)
            $table->index(['is_active', 'sort_order']);
            $table->index('category_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('top_menu_items');
    }
};

