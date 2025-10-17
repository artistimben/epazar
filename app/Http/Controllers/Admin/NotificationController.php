<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;

class NotificationController extends Controller
{
    /**
     * Display notification management
     */
    public function index()
    {
        $notificationStats = [
            'total_notifications' => 25480,
            'sent_today' => 1250,
            'pending_notifications' => 45,
            'failed_notifications' => 12,
            'delivery_rate' => 98.5,
            'open_rate' => 25.8,
            'click_rate' => 8.2,
            'unsubscribe_rate' => 0.5
        ];
        
        $recentNotifications = collect([
            [
                'id' => 1,
                'title' => 'Yeni Sipariş Bildirimi',
                'type' => 'order',
                'recipient' => 'Ahmet Yılmaz',
                'recipient_email' => 'ahmet@example.com',
                'status' => 'sent',
                'sent_at' => Carbon::now()->subMinutes(15),
                'delivery_status' => 'delivered',
                'opened' => true,
                'clicked' => false
            ],
            [
                'id' => 2,
                'title' => 'Kampanya Bildirimi',
                'type' => 'campaign',
                'recipient' => 'Fatma Demir',
                'recipient_email' => 'fatma@example.com',
                'status' => 'sent',
                'sent_at' => Carbon::now()->subMinutes(30),
                'delivery_status' => 'delivered',
                'opened' => true,
                'clicked' => true
            ],
            [
                'id' => 3,
                'title' => 'Stok Uyarısı',
                'type' => 'inventory',
                'recipient' => 'Müşteri Temsilcisi 1',
                'recipient_email' => 'support@boztech.com',
                'status' => 'pending',
                'sent_at' => null,
                'delivery_status' => 'pending',
                'opened' => false,
                'clicked' => false
            ],
            [
                'id' => 4,
                'title' => 'Sistem Bakım Bildirimi',
                'type' => 'system',
                'recipient' => 'Tüm Kullanıcılar',
                'recipient_email' => 'broadcast',
                'status' => 'sent',
                'sent_at' => Carbon::now()->subHour(),
                'delivery_status' => 'delivered',
                'opened' => false,
                'clicked' => false
            ]
        ]);
        
        $notificationTemplates = collect([
            [
                'id' => 1,
                'name' => 'Yeni Sipariş',
                'type' => 'order',
                'subject' => 'Siparişiniz Alındı - #{order_number}',
                'content' => 'Merhaba {customer_name},\n\n{order_number} numaralı siparişiniz başarıyla alınmıştır.\n\nSipariş Detayları:\n{order_details}\n\nToplam Tutar: {total_amount} TL\n\nTeşekkürler.',
                'variables' => ['customer_name', 'order_number', 'order_details', 'total_amount'],
                'active' => true,
                'created_at' => Carbon::now()->subDays(30)
            ],
            [
                'id' => 2,
                'name' => 'Kampanya Duyurusu',
                'type' => 'campaign',
                'subject' => 'Özel Kampanya - {campaign_name}',
                'content' => 'Merhaba {customer_name},\n\n{campaign_name} kampanyamız başladı!\n\n{campaign_description}\n\nİndirim Oranı: %{discount_rate}\n\nKampanyayı incelemek için tıklayın: {campaign_url}',
                'variables' => ['customer_name', 'campaign_name', 'campaign_description', 'discount_rate', 'campaign_url'],
                'active' => true,
                'created_at' => Carbon::now()->subDays(15)
            ],
            [
                'id' => 3,
                'name' => 'Stok Uyarısı',
                'type' => 'inventory',
                'subject' => 'Stok Uyarısı - {product_name}',
                'content' => 'Uyarı!\n\n{product_name} ürününün stoğu kritik seviyeye düştü.\n\nMevcut Stok: {current_stock}\nMinimum Stok: {min_stock}\n\nLütfen stok güncellemesi yapın.',
                'variables' => ['product_name', 'current_stock', 'min_stock'],
                'active' => true,
                'created_at' => Carbon::now()->subDays(7)
            ],
            [
                'id' => 4,
                'name' => 'Sistem Bakımı',
                'type' => 'system',
                'subject' => 'Sistem Bakım Duyurusu',
                'content' => 'Sayın Kullanıcılarımız,\n\n{maintance_date} tarihinde sistem bakımı yapılacaktır.\n\nBakım Saati: {maintance_time}\nSüre: {duration}\n\nBu süre zarfında sistem erişimi kısıtlı olacaktır.\n\nAnlayışınız için teşekkürler.',
                'variables' => ['maintance_date', 'maintance_time', 'duration'],
                'active' => false,
                'created_at' => Carbon::now()->subDays(3)
            ]
        ]);
        
        return view('admin.notifications.index', compact('notificationStats', 'recentNotifications', 'notificationTemplates'));
    }

    /**
     * Send notification
     */
    public function send(Request $request)
    {
        $request->validate([
            'type' => 'required|string|in:order,campaign,inventory,system,custom',
            'recipient_type' => 'required|string|in:all,customers,vendors,admins,specific',
            'recipient_ids' => 'nullable|array',
            'subject' => 'required|string|max:255',
            'content' => 'required|string|max:5000',
            'template_id' => 'nullable|integer',
            'send_immediately' => 'boolean',
            'scheduled_at' => 'nullable|date|after:now'
        ]);

        $notificationData = [
            'type' => $request->type,
            'recipient_type' => $request->recipient_type,
            'subject' => $request->subject,
            'content' => $request->content,
            'send_immediately' => $request->send_immediately ?? true,
            'scheduled_at' => $request->scheduled_at
        ];

        if ($request->recipient_type === 'specific' && $request->recipient_ids) {
            $notificationData['recipient_ids'] = $request->recipient_ids;
        }

        $estimatedRecipients = $this->calculateRecipients($request->recipient_type, $request->recipient_ids ?? []);
        
        return response()->json([
            'success' => true,
            'message' => 'Bildirim gönderim işlemi başlatıldı!',
            'estimated_recipients' => $estimatedRecipients,
            'scheduled_time' => $request->scheduled_at ? Carbon::parse($request->scheduled_at)->format('d.m.Y H:i') : 'Hemen'
        ]);
    }

    /**
     * Get notification templates
     */
    public function getTemplates()
    {
        $templates = collect([
            [
                'id' => 1,
                'name' => 'Yeni Sipariş',
                'type' => 'order',
                'subject' => 'Siparişiniz Alındı - #{order_number}',
                'variables' => ['customer_name', 'order_number', 'order_details', 'total_amount']
            ],
            [
                'id' => 2,
                'name' => 'Kampanya Duyurusu',
                'type' => 'campaign',
                'subject' => 'Özel Kampanya - {campaign_name}',
                'variables' => ['customer_name', 'campaign_name', 'campaign_description', 'discount_rate', 'campaign_url']
            ],
            [
                'id' => 3,
                'name' => 'Stok Uyarısı',
                'type' => 'inventory',
                'subject' => 'Stok Uyarısı - {product_name}',
                'variables' => ['product_name', 'current_stock', 'min_stock']
            ]
        ]);
        
        return response()->json($templates);
    }

    /**
     * Get notification statistics
     */
    public function getStats()
    {
        $stats = [
            'today' => [
                'sent' => 1250,
                'delivered' => 1235,
                'opened' => 320,
                'clicked' => 85,
                'failed' => 15
            ],
            'this_week' => [
                'sent' => 8750,
                'delivered' => 8625,
                'opened' => 2150,
                'clicked' => 580,
                'failed' => 125
            ],
            'this_month' => [
                'sent' => 25480,
                'delivered' => 25100,
                'opened' => 6580,
                'clicked' => 1850,
                'failed' => 380
            ]
        ];
        
        return response()->json($stats);
    }

    /**
     * Test notification
     */
    public function testNotification(Request $request)
    {
        $request->validate([
            'test_email' => 'required|email',
            'subject' => 'required|string|max:255',
            'content' => 'required|string|max:5000'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Test bildirimi başarıyla gönderildi!',
            'sent_to' => $request->test_email
        ]);
    }

    /**
     * Calculate estimated recipients
     */
    private function calculateRecipients($type, $specificIds = [])
    {
        $counts = [
            'all' => 15420,
            'customers' => 12500,
            'vendors' => 850,
            'admins' => 15,
            'specific' => count($specificIds)
        ];
        
        return $counts[$type] ?? 0;
    }
}
