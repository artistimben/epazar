<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Artisan;

class PerformanceController extends Controller
{
    public function index(): View
    {
        $stats = $this->getPerformanceStats();
        $cacheStats = $this->getCacheStats();
        $databaseStats = $this->getDatabaseStats();
        $systemStats = $this->getSystemStats();

        return view('admin.performance.index', compact(
            'stats', 'cacheStats', 'databaseStats', 'systemStats'
        ));
    }

    public function clearCache()
    {
        try {
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('route:clear');
            Artisan::call('view:clear');
            
            return redirect()->route('admin.performance.index')
                ->with('success', 'Tüm cache\'ler temizlendi.');
                
        } catch (\Exception $e) {
            return redirect()->route('admin.performance.index')
                ->with('error', 'Cache temizlenirken hata: ' . $e->getMessage());
        }
    }

    public function optimizeDatabase()
    {
        try {
            Artisan::call('migrate:status');
            
            // Database optimization queries
            DB::statement('OPTIMIZE TABLE users');
            DB::statement('OPTIMIZE TABLE products');
            DB::statement('OPTIMIZE TABLE orders');
            DB::statement('OPTIMIZE TABLE categories');
            
            return redirect()->route('admin.performance.index')
                ->with('success', 'Veritabanı optimize edildi.');
                
        } catch (\Exception $e) {
            return redirect()->route('admin.performance.index')
                ->with('error', 'Veritabanı optimize edilirken hata: ' . $e->getMessage());
        }
    }

    public function generateSitemap()
    {
        try {
            Artisan::call('sitemap:generate');
            
            return redirect()->route('admin.performance.index')
                ->with('success', 'Sitemap oluşturuldu.');
                
        } catch (\Exception $e) {
            return redirect()->route('admin.performance.index')
                ->with('error', 'Sitemap oluşturulurken hata: ' . $e->getMessage());
        }
    }

    private function getPerformanceStats()
    {
        return [
            'page_load_time' => $this->getPageLoadTime(),
            'memory_usage' => memory_get_usage(true),
            'peak_memory' => memory_get_peak_usage(true),
            'query_count' => $this->getQueryCount(),
            'cache_hit_rate' => $this->getCacheHitRate(),
        ];
    }

    private function getCacheStats()
    {
        $cacheDriver = config('cache.default');
        
        return [
            'driver' => $cacheDriver,
            'size' => $this->getCacheSize(),
            'hit_rate' => $this->getCacheHitRate(),
            'miss_rate' => 100 - $this->getCacheHitRate(),
        ];
    }

    private function getDatabaseStats()
    {
        $tables = ['users', 'products', 'orders', 'categories', 'vendors'];
        $stats = [];
        
        foreach ($tables as $table) {
            $stats[$table] = [
                'rows' => DB::table($table)->count(),
                'size' => $this->getTableSize($table),
            ];
        }
        
        return $stats;
    }

    private function getSystemStats()
    {
        return [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
            'max_execution_time' => ini_get('max_execution_time'),
            'memory_limit' => ini_get('memory_limit'),
            'upload_max_filesize' => ini_get('upload_max_filesize'),
            'post_max_size' => ini_get('post_max_size'),
        ];
    }

    private function getPageLoadTime()
    {
        $start = microtime(true);
        // Simulate page load
        DB::table('users')->count();
        $end = microtime(true);
        
        return round(($end - $start) * 1000, 2); // Convert to milliseconds
    }

    private function getQueryCount()
    {
        return DB::getQueryLog() ? count(DB::getQueryLog()) : 0;
    }

    private function getCacheHitRate()
    {
        // This would need to be implemented based on your cache driver
        return 85; // Placeholder
    }

    private function getCacheSize()
    {
        $cacheDriver = config('cache.default');
        
        if ($cacheDriver === 'file') {
            $cachePath = storage_path('framework/cache');
            return $this->getDirectorySize($cachePath);
        }
        
        return 0; // Placeholder for other drivers
    }

    private function getTableSize($table)
    {
        $result = DB::select("
            SELECT 
                ROUND(((data_length + index_length) / 1024 / 1024), 2) AS 'Size in MB'
            FROM information_schema.TABLES 
            WHERE table_schema = ? AND table_name = ?
        ", [config('database.connections.mysql.database'), $table]);
        
        return $result[0]->{'Size in MB'} ?? 0;
    }

    private function getDirectorySize($directory)
    {
        $size = 0;
        if (is_dir($directory)) {
            foreach (glob($directory . '/*') as $file) {
                $size += is_file($file) ? filesize($file) : $this->getDirectorySize($file);
            }
        }
        return $size;
    }
}