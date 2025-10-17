<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;

class EmailMarketingController extends Controller
{
    /**
     * Display email marketing dashboard
     */
    public function index()
    {
        $stats = [
            'total_subscribers' => 15420,
            'active_subscribers' => 12850,
            'unsubscribed' => 2570,
            'total_campaigns' => 45,
            'sent_emails' => 125000,
            'delivered_emails' => 118500,
            'opened_emails' => 35000,
            'clicked_emails' => 8500,
            'open_rate' => 29.5,
            'click_rate' => 7.2,
            'bounce_rate' => 2.1,
            'unsubscribe_rate' => 1.8
        ];
        
        $recentCampaigns = collect([
            [
                'id' => 1,
                'name' => 'Yılbaşı Kampanyası',
                'subject' => '🎉 Yılbaşı Özel İndirimleri Başladı!',
                'status' => 'sent',
                'sent_date' => Carbon::now()->subDays(2),
                'recipients' => 15000,
                'opened' => 4500,
                'clicked' => 850,
                'open_rate' => 30.0,
                'click_rate' => 5.7
            ],
            [
                'id' => 2,
                'name' => 'Yeni Ürün Duyurusu',
                'subject' => 'Yeni Sezon Ürünleri Geldi!',
                'status' => 'sent',
                'sent_date' => Carbon::now()->subDays(5),
                'recipients' => 12000,
                'opened' => 3200,
                'clicked' => 650,
                'open_rate' => 26.7,
                'click_rate' => 5.4
            ],
            [
                'id' => 3,
                'name' => 'Haftalık Bülten',
                'subject' => 'Bu Haftanın En Popüler Ürünleri',
                'status' => 'draft',
                'sent_date' => null,
                'recipients' => 0,
                'opened' => 0,
                'clicked' => 0,
                'open_rate' => 0,
                'click_rate' => 0
            ],
            [
                'id' => 4,
                'name' => 'Sepet Terk Edildi',
                'subject' => 'Sepetinizdeki ürünler sizi bekliyor!',
                'status' => 'scheduled',
                'sent_date' => Carbon::now()->addHours(2),
                'recipients' => 2500,
                'opened' => 0,
                'clicked' => 0,
                'open_rate' => 0,
                'click_rate' => 0
            ]
        ]);
        
        return view('admin.email-marketing.index', compact('stats', 'recentCampaigns'));
    }

    /**
     * Display campaigns
     */
    public function campaigns()
    {
        $campaigns = collect([
            [
                'id' => 1,
                'name' => 'Yılbaşı Kampanyası',
                'type' => 'promotional',
                'subject' => '🎉 Yılbaşı Özel İndirimleri Başladı!',
                'status' => 'sent',
                'template' => 'new_year_campaign',
                'sent_date' => Carbon::now()->subDays(2),
                'scheduled_date' => null,
                'recipients' => 15000,
                'delivered' => 14700,
                'opened' => 4500,
                'clicked' => 850,
                'bounced' => 300,
                'unsubscribed' => 150,
                'open_rate' => 30.0,
                'click_rate' => 5.7,
                'bounce_rate' => 2.0,
                'unsubscribe_rate' => 1.0
            ],
            [
                'id' => 2,
                'name' => 'Yeni Ürün Duyurusu',
                'type' => 'announcement',
                'subject' => 'Yeni Sezon Ürünleri Geldi!',
                'status' => 'sent',
                'template' => 'new_products',
                'sent_date' => Carbon::now()->subDays(5),
                'scheduled_date' => null,
                'recipients' => 12000,
                'delivered' => 11750,
                'opened' => 3200,
                'clicked' => 650,
                'bounced' => 250,
                'unsubscribed' => 100,
                'open_rate' => 26.7,
                'click_rate' => 5.4,
                'bounce_rate' => 2.1,
                'unsubscribe_rate' => 0.8
            ],
            [
                'id' => 3,
                'name' => 'Haftalık Bülten',
                'type' => 'newsletter',
                'subject' => 'Bu Haftanın En Popüler Ürünleri',
                'status' => 'draft',
                'template' => 'weekly_newsletter',
                'sent_date' => null,
                'scheduled_date' => null,
                'recipients' => 0,
                'delivered' => 0,
                'opened' => 0,
                'clicked' => 0,
                'bounced' => 0,
                'unsubscribed' => 0,
                'open_rate' => 0,
                'click_rate' => 0,
                'bounce_rate' => 0,
                'unsubscribe_rate' => 0
            ],
            [
                'id' => 4,
                'name' => 'Sepet Terk Edildi',
                'type' => 'abandoned_cart',
                'subject' => 'Sepetinizdeki ürünler sizi bekliyor!',
                'status' => 'scheduled',
                'template' => 'abandoned_cart',
                'sent_date' => null,
                'scheduled_date' => Carbon::now()->addHours(2),
                'recipients' => 2500,
                'delivered' => 0,
                'opened' => 0,
                'clicked' => 0,
                'bounced' => 0,
                'unsubscribed' => 0,
                'open_rate' => 0,
                'click_rate' => 0,
                'bounce_rate' => 0,
                'unsubscribe_rate' => 0
            ]
        ]);
        
        return view('admin.email-marketing.campaigns', compact('campaigns'));
    }

    /**
     * Send email campaign
     */
    public function send(Request $request)
    {
        $request->validate([
            'campaign_id' => 'required|integer',
            'recipients' => 'required|array',
            'subject' => 'required|string|max:255',
            'template' => 'required|string',
            'scheduled_date' => 'nullable|date|after:now'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'E-posta kampanyası başarıyla gönderildi!'
        ]);
    }

    /**
     * Get campaign analytics
     */
    public function analytics($id)
    {
        $campaign = [
            'id' => $id,
            'name' => 'Test Kampanya',
            'subject' => 'Test E-posta',
            'sent_date' => Carbon::now()->subDays(1),
            'recipients' => 10000,
            'delivered' => 9800,
            'opened' => 2900,
            'clicked' => 580,
            'bounced' => 200,
            'unsubscribed' => 50,
            'open_rate' => 29.0,
            'click_rate' => 5.8,
            'bounce_rate' => 2.0,
            'unsubscribe_rate' => 0.5
        ];
        
        // Günlük açılma istatistikleri
        $dailyOpens = collect([
            ['date' => Carbon::now()->subDays(6)->format('d.m'), 'opens' => 450],
            ['date' => Carbon::now()->subDays(5)->format('d.m'), 'opens' => 520],
            ['date' => Carbon::now()->subDays(4)->format('d.m'), 'opens' => 380],
            ['date' => Carbon::now()->subDays(3)->format('d.m'), 'opens' => 620],
            ['date' => Carbon::now()->subDays(2)->format('d.m'), 'opens' => 480],
            ['date' => Carbon::now()->subDays(1)->format('d.m'), 'opens' => 290]
        ]);
        
        return response()->json([
            'campaign' => $campaign,
            'daily_opens' => $dailyOpens
        ]);
    }
}
