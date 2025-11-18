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
        Schema::table('xml_import_sessions', function (Blueprint $table) {
            if (!Schema::hasColumn('xml_import_sessions', 'auto_update_enabled')) {
                $table->boolean('auto_update_enabled')->default(false)->after('completed_at');
            }
            if (!Schema::hasColumn('xml_import_sessions', 'auto_update_interval_minutes')) {
                $table->integer('auto_update_interval_minutes')->nullable()->after('auto_update_enabled')->comment('Otomatik güncelleme aralığı (dakika)');
            }
            if (!Schema::hasColumn('xml_import_sessions', 'auto_update_xml_url')) {
                $table->string('auto_update_xml_url')->nullable()->after('auto_update_interval_minutes')->comment('Otomatik güncelleme için XML URL');
            }
            if (!Schema::hasColumn('xml_import_sessions', 'auto_update_username')) {
                $table->string('auto_update_username')->nullable()->after('auto_update_xml_url')->comment('HTTP Basic Auth kullanıcı adı');
            }
            if (!Schema::hasColumn('xml_import_sessions', 'auto_update_password')) {
                $table->string('auto_update_password')->nullable()->after('auto_update_username')->comment('HTTP Basic Auth şifre');
            }
            if (!Schema::hasColumn('xml_import_sessions', 'auto_update_last_run_at')) {
                $table->timestamp('auto_update_last_run_at')->nullable()->after('auto_update_password')->comment('Son otomatik güncelleme zamanı');
            }
            if (!Schema::hasColumn('xml_import_sessions', 'auto_update_next_run_at')) {
                $table->timestamp('auto_update_next_run_at')->nullable()->after('auto_update_last_run_at')->comment('Sonraki otomatik güncelleme zamanı');
            }
            if (!Schema::hasColumn('xml_import_sessions', 'auto_update_total_runs')) {
                $table->integer('auto_update_total_runs')->default(0)->after('auto_update_next_run_at')->comment('Toplam otomatik güncelleme sayısı');
            }
            if (!Schema::hasColumn('xml_import_sessions', 'auto_update_status')) {
                $table->enum('auto_update_status', ['active', 'paused', 'error'])->default('active')->after('auto_update_total_runs')->comment('Otomatik güncelleme durumu');
            }
            if (!Schema::hasColumn('xml_import_sessions', 'auto_update_last_error')) {
                $table->text('auto_update_last_error')->nullable()->after('auto_update_status')->comment('Son hata mesajı');
            }
        });
        
        // Indexes (only if they don't exist)
        try {
            $indexes = DB::select("SHOW INDEX FROM xml_import_sessions WHERE Key_name = 'xml_sessions_auto_update_idx'");
            if (empty($indexes)) {
                Schema::table('xml_import_sessions', function (Blueprint $table) {
                    $table->index(['auto_update_enabled', 'auto_update_next_run_at'], 'xml_sessions_auto_update_idx');
                });
            }
        } catch (\Exception $e) {
            // Index might already exist, ignore
        }
        
        try {
            $indexes = DB::select("SHOW INDEX FROM xml_import_sessions WHERE Key_name = 'xml_sessions_auto_status_idx'");
            if (empty($indexes)) {
                Schema::table('xml_import_sessions', function (Blueprint $table) {
                    $table->index('auto_update_status', 'xml_sessions_auto_status_idx');
                });
            }
        } catch (\Exception $e) {
            // Index might already exist, ignore
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('xml_import_sessions', function (Blueprint $table) {
            $table->dropIndex('xml_sessions_auto_update_idx');
            $table->dropIndex('xml_sessions_auto_status_idx');
            $table->dropColumn([
                'auto_update_enabled',
                'auto_update_interval_minutes',
                'auto_update_xml_url',
                'auto_update_username',
                'auto_update_password',
                'auto_update_last_run_at',
                'auto_update_next_run_at',
                'auto_update_total_runs',
                'auto_update_status',
                'auto_update_last_error'
            ]);
        });
    }
};
