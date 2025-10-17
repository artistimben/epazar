<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LogController extends Controller
{
    /**
     * Display system logs
     */
    public function index()
    {
        $logStats = [
            'total_logs' => 25480,
            'error_logs' => 1250,
            'warning_logs' => 3200,
            'info_logs' => 21030,
            'critical_logs' => 45,
            'today_logs' => 1250,
            'last_week_logs' => 8500,
            'disk_usage' => 125.5 // MB
        ];
        
        $recentLogs = collect([
            [
                'id' => 1,
                'level' => 'error',
                'message' => 'Database connection failed',
                'context' => '{"connection": "mysql", "host": "localhost"}',
                'created_at' => Carbon::now()->subMinutes(5),
                'user_id' => null,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Laravel/10.0'
            ],
            [
                'id' => 2,
                'level' => 'warning',
                'message' => 'Low disk space detected',
                'context' => '{"disk": "C:", "free_space": "2.1GB"}',
                'created_at' => Carbon::now()->subMinutes(15),
                'user_id' => 1,
                'ip_address' => '192.168.1.100',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)'
            ],
            [
                'id' => 3,
                'level' => 'info',
                'message' => 'User login successful',
                'context' => '{"user_id": 15, "email": "admin@boztech.com"}',
                'created_at' => Carbon::now()->subMinutes(30),
                'user_id' => 15,
                'ip_address' => '192.168.1.50',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)'
            ],
            [
                'id' => 4,
                'level' => 'critical',
                'message' => 'Payment gateway timeout',
                'context' => '{"gateway": "stripe", "order_id": 12345}',
                'created_at' => Carbon::now()->subHour(),
                'user_id' => null,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Laravel/10.0'
            ],
            [
                'id' => 5,
                'level' => 'info',
                'message' => 'New order created',
                'context' => '{"order_id": 12346, "amount": 250.00}',
                'created_at' => Carbon::now()->subHour(2),
                'user_id' => 25,
                'ip_address' => '192.168.1.75',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)'
            ]
        ]);
        
        return view('admin.logs.index', compact('logStats', 'recentLogs'));
    }

    /**
     * Display system logs
     */
    public function system()
    {
        $systemLogs = collect([
            [
                'id' => 1,
                'level' => 'error',
                'message' => 'MySQL server connection timeout',
                'context' => '{"server": "mysql", "timeout": "30s", "retries": 3}',
                'created_at' => Carbon::now()->subMinutes(10),
                'file' => 'database.php',
                'line' => 45
            ],
            [
                'id' => 2,
                'level' => 'warning',
                'memory usage high',
                'context' => '{"memory_usage": "85%", "limit": "128M"}',
                'created_at' => Carbon::now()->subMinutes(25),
                'file' => 'app.php',
                'line' => 123
            ],
            [
                'id' => 3,
                'level' => 'info',
                'Cache cleared successfully',
                'context' => '{"cache_type": "application", "size": "25MB"}',
                'created_at' => Carbon::now()->subHour(),
                'file' => 'cache.php',
                'line' => 67
            ],
            [
                'id' => 4,
                'level' => 'critical',
                'Disk space critically low',
                'context' => '{"disk": "C:", "free_space": "500MB", "threshold": "1GB"}',
                'created_at' => Carbon::now()->subHour(2),
                'file' => 'system.php',
                'line' => 89
            ]
        ]);
        
        $logLevels = ['emergency', 'alert', 'critical', 'error', 'warning', 'notice', 'info', 'debug'];
        
        return view('admin.logs.system', compact('systemLogs', 'logLevels'));
    }

    /**
     * Display security logs
     */
    public function security()
    {
        $securityLogs = collect([
            [
                'id' => 1,
                'event' => 'failed_login',
                'message' => 'Failed login attempt',
                'context' => '{"email": "hacker@example.com", "ip": "192.168.1.200", "attempts": 5}',
                'created_at' => Carbon::now()->subMinutes(5),
                'user_id' => null,
                'ip_address' => '192.168.1.200',
                'severity' => 'high'
            ],
            [
                'id' => 2,
                'event' => 'suspicious_activity',
                'message' => 'Multiple failed API requests',
                'context' => '{"endpoint": "/api/orders", "requests": 100, "timeframe": "1min"}',
                'created_at' => Carbon::now()->subMinutes(15),
                'user_id' => null,
                'ip_address' => '10.0.0.50',
                'severity' => 'medium'
            ],
            [
                'id' => 3,
                'event' => 'admin_access',
                'message' => 'Admin panel access',
                'context' => '{"user_id": 1, "email": "admin@boztech.com", "page": "/admin/dashboard"}',
                'created_at' => Carbon::now()->subMinutes(30),
                'user_id' => 1,
                'ip_address' => '192.168.1.100',
                'severity' => 'low'
            ],
            [
                'id' => 4,
                'event' => 'password_change',
                'message' => 'Password changed successfully',
                'context' => '{"user_id": 15, "email": "user@example.com"}',
                'created_at' => Carbon::now()->subHour(),
                'user_id' => 15,
                'ip_address' => '192.168.1.75',
                'severity' => 'low'
            ],
            [
                'id' => 5,
                'event' => 'sql_injection_attempt',
                'message' => 'Potential SQL injection detected',
                'context' => '{"query": "SELECT * FROM users WHERE id = \'1 OR 1=1\'", "ip": "192.168.1.250"}',
                'created_at' => Carbon::now()->subHour(2),
                'user_id' => null,
                'ip_address' => '192.168.1.250',
                'severity' => 'critical'
            ]
        ]);
        
        $securityStats = [
            'total_events' => 1250,
            'high_severity' => 25,
            'medium_severity' => 150,
            'low_severity' => 1075,
            'blocked_ips' => 8,
            'failed_logins' => 125,
            'suspicious_activities' => 45
        ];
        
        return view('admin.logs.security', compact('securityLogs', 'securityStats'));
    }

    /**
     * Download logs
     */
    public function download(Request $request)
    {
        $request->validate([
            'log_type' => 'required|string|in:all,system,security,application',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
            'level' => 'nullable|string|in:emergency,alert,critical,error,warning,notice,info,debug'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Log dosyası indirme işlemi başlatıldı!',
            'download_url' => '/admin/logs/download/prepared-logs.zip'
        ]);
    }

    /**
     * Clear logs
     */
    public function clear(Request $request)
    {
        $request->validate([
            'log_type' => 'required|string|in:all,system,security,application',
            'older_than_days' => 'nullable|integer|min:1|max:365'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Seçilen loglar başarıyla temizlendi!'
        ]);
    }
}
