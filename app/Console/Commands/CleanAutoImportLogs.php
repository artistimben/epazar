<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CleanAutoImportLogs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'auto-import:clean-logs {--days=30 : Number of days to keep logs}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean old auto import logs';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = (int) $this->option('days');
        $cutoffDate = Carbon::now()->subDays($days);

        $this->info("Cleaning auto import logs older than {$days} days...");

        // Delete old logs
        $deletedCount = DB::table('auto_import_logs')
            ->where('created_at', '<', $cutoffDate)
            ->delete();

        $this->info("Deleted {$deletedCount} old auto import logs.");

        // Also clean old XML import logs
        $xmlDeletedCount = DB::table('xml_imports')
            ->where('created_at', '<', $cutoffDate)
            ->delete();

        $this->info("Deleted {$xmlDeletedCount} old XML import records.");

        $this->info('Log cleanup completed.');
    }
}
