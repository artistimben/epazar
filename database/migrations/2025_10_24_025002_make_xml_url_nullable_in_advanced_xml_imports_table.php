<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'integrations_db';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection('integrations_db')->table('advanced_xml_imports', function (Blueprint $table) {
            $table->string('xml_url')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('integrations_db')->table('advanced_xml_imports', function (Blueprint $table) {
            $table->string('xml_url')->nullable(false)->change();
        });
    }
};
