<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Artisan;
use Carbon\Carbon;

class BackupController extends Controller
{
    public function index(): View
    {
        $backups = $this->getBackupList();
        
        $stats = [
            'total_backups' => count($backups),
            'total_size' => array_sum(array_column($backups, 'size')),
            'last_backup' => count($backups) > 0 ? $backups[0]['created_at'] : null,
        ];

        return view('admin.backup.index', compact('backups', 'stats'));
    }

    public function create()
    {
        try {
            $timestamp = Carbon::now()->format('Y-m-d_H-i-s');
            $filename = "backup_{$timestamp}.sql";
            
            // Database backup
            $this->createDatabaseBackup($filename);
            
            // Files backup
            $this->createFilesBackup($timestamp);
            
            return redirect()->route('admin.backup.index')
                ->with('success', 'Yedekleme başarıyla oluşturuldu.');
                
        } catch (\Exception $e) {
            return redirect()->route('admin.backup.index')
                ->with('error', 'Yedekleme oluşturulurken hata: ' . $e->getMessage());
        }
    }

    public function download($filename)
    {
        $filePath = storage_path("app/backups/{$filename}");
        
        if (!file_exists($filePath)) {
            abort(404, 'Yedek dosyası bulunamadı.');
        }

        return response()->download($filePath);
    }

    public function restore(Request $request)
    {
        $request->validate([
            'backup_file' => 'required|file|mimes:sql'
        ]);

        try {
            $file = $request->file('backup_file');
            $tempPath = $file->storeAs('temp', 'restore.sql');
            $fullPath = storage_path("app/{$tempPath}");
            
            // Database restore
            $this->restoreDatabase($fullPath);
            
            // Cleanup
            Storage::delete($tempPath);
            
            return redirect()->route('admin.backup.index')
                ->with('success', 'Yedekleme başarıyla geri yüklendi.');
                
        } catch (\Exception $e) {
            return redirect()->route('admin.backup.index')
                ->with('error', 'Geri yükleme sırasında hata: ' . $e->getMessage());
        }
    }

    public function delete($filename)
    {
        $filePath = storage_path("app/backups/{$filename}");
        
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        return redirect()->route('admin.backup.index')
            ->with('success', 'Yedek dosyası silindi.');
    }

    private function getBackupList()
    {
        $backupPath = storage_path('app/backups');
        
        if (!is_dir($backupPath)) {
            mkdir($backupPath, 0755, true);
        }

        $files = glob($backupPath . '/*.sql');
        $backups = [];

        foreach ($files as $file) {
            $backups[] = [
                'filename' => basename($file),
                'size' => filesize($file),
                'created_at' => Carbon::createFromTimestamp(filemtime($file)),
                'type' => 'database'
            ];
        }

        usort($backups, function($a, $b) {
            return $b['created_at']->timestamp - $a['created_at']->timestamp;
        });

        return $backups;
    }

    private function createDatabaseBackup($filename)
    {
        $backupPath = storage_path('app/backups');
        
        if (!is_dir($backupPath)) {
            mkdir($backupPath, 0755, true);
        }

        $filePath = $backupPath . '/' . $filename;
        
        $command = sprintf(
            'mysqldump --user=%s --password=%s --host=%s %s > %s',
            config('database.connections.mysql.username'),
            config('database.connections.mysql.password'),
            config('database.connections.mysql.host'),
            config('database.connections.mysql.database'),
            $filePath
        );

        exec($command);
    }

    private function createFilesBackup($timestamp)
    {
        $backupPath = storage_path("app/backups/files_{$timestamp}.zip");
        
        $zip = new \ZipArchive();
        if ($zip->open($backupPath, \ZipArchive::CREATE) === TRUE) {
            $this->addDirectoryToZip(public_path('images'), $zip, 'images');
            $this->addDirectoryToZip(storage_path('app/public'), $zip, 'storage');
            $zip->close();
        }
    }

    private function addDirectoryToZip($dir, $zip, $zipDir)
    {
        if (is_dir($dir)) {
            $files = scandir($dir);
            foreach ($files as $file) {
                if ($file != '.' && $file != '..') {
                    $filePath = $dir . '/' . $file;
                    if (is_dir($filePath)) {
                        $this->addDirectoryToZip($filePath, $zip, $zipDir . '/' . $file);
                    } else {
                        $zip->addFile($filePath, $zipDir . '/' . $file);
                    }
                }
            }
        }
    }

    private function restoreDatabase($filePath)
    {
        $command = sprintf(
            'mysql --user=%s --password=%s --host=%s %s < %s',
            config('database.connections.mysql.username'),
            config('database.connections.mysql.password'),
            config('database.connections.mysql.host'),
            config('database.connections.mysql.database'),
            $filePath
        );

        exec($command);
    }
}