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
        if (!Schema::connection('integrations_db')->hasColumn('advanced_xml_imports', 'vendor_id')) {
            Schema::connection('integrations_db')->table('advanced_xml_imports', function (Blueprint $table) {
                $table->string('vendor_id', 36)->after('id')->comment('Satıcı ID - UUID from vendors table');
                // Note: No foreign key constraint - vendors table is in products_db (microservices architecture)
            });
        }
        
        // Index'i kontrol et ve ekle
        $connection = Schema::connection('integrations_db')->getConnection();
        $indexes = $connection->select("SHOW INDEXES FROM advanced_xml_imports WHERE Key_name = 'advanced_xml_imports_vendor_id_index'");
        if (empty($indexes)) {
            Schema::connection('integrations_db')->table('advanced_xml_imports', function (Blueprint $table) {
                $table->index('vendor_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::connection('integrations_db')->hasColumn('advanced_xml_imports', 'vendor_id')) {
            Schema::connection('integrations_db')->table('advanced_xml_imports', function (Blueprint $table) {
                $connection = Schema::connection('integrations_db')->getConnection();
                $indexes = $connection->select("SHOW INDEXES FROM advanced_xml_imports WHERE Key_name = 'advanced_xml_imports_vendor_id_index'");
                if (!empty($indexes)) {
                    $table->dropIndex(['vendor_id']);
                }
                $table->dropColumn('vendor_id');
            });
        }
    }
};
