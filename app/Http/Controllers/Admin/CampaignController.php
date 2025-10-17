<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CampaignController extends Controller
{
    /**
     * Display campaigns
     */
    public function index()
    {
        $campaigns = collect([
            [
                'id' => 1,
                'name' => 'Yılbaşı Kampanyası',
                'type' => 'discount',
                'status' => 'active',
                'discount_type' => 'percentage',
                'discount_value' => 20,
                'start_date' => Carbon::now()->subDays(5),
                'end_date' => Carbon::now()->addDays(25),
                'budget' => 50000,
                'spent' => 12500,
                'target_audience' => 'all',
                'impressions' => 125000,
                'clicks' => 8500,
                'conversions' => 320,
                'description' => 'Yılbaşı özel indirim kampanyası'
            ],
            [
                'id' => 2,
                'name' => 'Yeni Müşteri Kampanyası',
                'type' => 'welcome',
                'status' => 'active',
                'discount_type' => 'fixed',
                'discount_value' => 50,
                'start_date' => Carbon::now()->subDays(10),
                'end_date' => Carbon::now()->addDays(20),
                'budget' => 25000,
                'spent' => 8500,
                'target_audience' => 'new_users',
                'impressions' => 85000,
                'clicks' => 4200,
                'conversions' => 180,
                'description' => 'Yeni üyeler için özel kampanya'
            ],
            [
                'id' => 3,
                'name' => 'Sevgililer Günü',
                'type' => 'seasonal',
                'status' => 'scheduled',
                'discount_type' => 'percentage',
                'discount_value' => 15,
                'start_date' => Carbon::now()->addDays(15),
                'end_date' => Carbon::now()->addDays(22),
                'budget' => 30000,
                'spent' => 0,
                'target_audience' => 'couples',
                'impressions' => 0,
                'clicks' => 0,
                'conversions' => 0,
                'description' => 'Sevgililer Günü özel kampanya'
            ],
            [
                'id' => 4,
                'name' => 'Flash Sale',
                'type' => 'flash',
                'status' => 'completed',
                'discount_type' => 'percentage',
                'discount_value' => 40,
                'start_date' => Carbon::now()->subDays(20),
                'end_date' => Carbon::now()->subDays(18),
                'budget' => 15000,
                'spent' => 15000,
                'target_audience' => 'all',
                'impressions' => 200000,
                'clicks' => 15000,
                'conversions' => 850,
                'description' => '24 saatlik flash sale kampanyası'
            ]
        ]);
        
        $stats = [
            'total_campaigns' => $campaigns->count(),
            'active_campaigns' => $campaigns->where('status', 'active')->count(),
            'total_budget' => $campaigns->sum('budget'),
            'total_spent' => $campaigns->sum('spent'),
            'total_impressions' => $campaigns->sum('impressions'),
            'total_clicks' => $campaigns->sum('clicks'),
            'total_conversions' => $campaigns->sum('conversions')
        ];
        
        return view('admin.campaigns.index', compact('campaigns', 'stats'));
    }

    /**
     * Show create campaign form
     */
    public function create()
    {
        return view('admin.campaigns.create');
    }

    /**
     * Store campaign
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:discount,welcome,seasonal,flash,referral',
            'discount_type' => 'required|string|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'budget' => 'required|numeric|min:0',
            'target_audience' => 'required|string',
            'description' => 'nullable|string|max:500'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Kampanya başarıyla oluşturuldu!'
        ]);
    }

    /**
     * Show edit campaign form
     */
    public function edit($id)
    {
        $campaign = [
            'id' => $id,
            'name' => 'Test Kampanya',
            'type' => 'discount',
            'discount_type' => 'percentage',
            'discount_value' => 20,
            'start_date' => Carbon::now(),
            'end_date' => Carbon::now()->addDays(30),
            'budget' => 25000,
            'target_audience' => 'all',
            'description' => 'Test kampanya açıklaması'
        ];
        
        return view('admin.campaigns.edit', compact('campaign'));
    }

    /**
     * Update campaign
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:discount,welcome,seasonal,flash,referral',
            'discount_type' => 'required|string|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'budget' => 'required|numeric|min:0',
            'target_audience' => 'required|string',
            'description' => 'nullable|string|max:500'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Kampanya başarıyla güncellendi!'
        ]);
    }

    /**
     * Delete campaign
     */
    public function destroy($id)
    {
        return response()->json([
            'success' => true,
            'message' => 'Kampanya başarıyla silindi!'
        ]);
    }

    /**
     * Toggle campaign status
     */
    public function toggleStatus($id)
    {
        return response()->json([
            'success' => true,
            'message' => 'Kampanya durumu güncellendi!'
        ]);
    }
}
