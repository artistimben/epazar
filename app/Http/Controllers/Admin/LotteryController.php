<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LotteryCampaign;
use App\Models\LotteryEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LotteryController extends Controller
{
    public function index(Request $request)
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        try {
            $query = DB::connection('orders_db')->table('lottery_campaigns');

            // Search functionality
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('title', 'LIKE', "%{$search}%")
                      ->orWhere('description', 'LIKE', "%{$search}%");
                });
            }

            // Filter by status
            if ($request->has('status') && $request->status) {
                $query->where('status', $request->status);
            }

            $campaigns = $query->orderBy('created_at', 'desc')->paginate(20);

            $stats = [
                'total' => DB::connection('orders_db')->table('lottery_campaigns')->count(),
                'active' => DB::connection('orders_db')->table('lottery_campaigns')->where('status', 'active')->count(),
                'upcoming' => DB::connection('orders_db')->table('lottery_campaigns')->where('starts_at', '>', now())->count(),
                'completed' => DB::connection('orders_db')->table('lottery_campaigns')->where('status', 'completed')->count(),
            ];

            return view('admin.lottery.index', compact('campaigns', 'stats'));
        } catch (\Exception $e) {
            \Log::error('Error fetching lottery campaigns: ' . $e->getMessage());
            $campaigns = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 20);
            $stats = ['total' => 0, 'active' => 0, 'upcoming' => 0, 'completed' => 0];
            return view('admin.lottery.index', compact('campaigns', 'stats'));
        }
    }

    public function create()
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        return view('admin.lottery.create');
    }

    public function store(Request $request)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'prize' => 'required|string|max:255',
                'total_tickets' => 'required|integer|min:1',
                'min_purchase' => 'required|numeric|min:0',
                'starts_at' => 'required|date',
                'ends_at' => 'required|date|after:starts_at',
                'draw_date' => 'required|date|after:ends_at',
            ]);

            $validated['tickets_used'] = 0;
            $validated['status'] = 'pending';
            $validated['is_active'] = true;
            $validated['created_at'] = now();
            $validated['updated_at'] = now();

            DB::connection('orders_db')->table('lottery_campaigns')->insert($validated);

            return redirect()->route('admin.lottery.index')->with('success', 'Çekiliş kampanyası başarıyla oluşturuldu');
        } catch (\Exception $e) {
            \Log::error('Error creating lottery campaign: ' . $e->getMessage());
            return back()->with('error', 'Çekiliş kampanyası oluşturulurken hata oluştu: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        try {
            $campaign = DB::connection('orders_db')->table('lottery_campaigns')->where('id', $id)->first();

            if (!$campaign) {
                return redirect()->route('admin.lottery.index')->with('error', 'Kampanya bulunamadı');
            }

            return view('admin.lottery.edit', compact('campaign'));
        } catch (\Exception $e) {
            \Log::error('Error fetching lottery campaign: ' . $e->getMessage());
            return redirect()->route('admin.lottery.index')->with('error', 'Kampanya yüklenirken hata oluştu');
        }
    }

    public function update(Request $request, $id)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'prize' => 'required|string|max:255',
                'total_tickets' => 'required|integer|min:1',
                'min_purchase' => 'required|numeric|min:0',
                'starts_at' => 'required|date',
                'ends_at' => 'required|date|after:starts_at',
                'draw_date' => 'required|date|after:ends_at',
                'status' => 'required|in:pending,active,completed,cancelled',
            ]);

            $validated['updated_at'] = now();

            DB::connection('orders_db')->table('lottery_campaigns')
                ->where('id', $id)
                ->update($validated);

            return redirect()->route('admin.lottery.index')->with('success', 'Çekiliş kampanyası başarıyla güncellendi');
        } catch (\Exception $e) {
            \Log::error('Error updating lottery campaign: ' . $e->getMessage());
            return back()->with('error', 'Kampanya güncellenirken hata oluştu: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            DB::connection('orders_db')->table('lottery_campaigns')->where('id', $id)->delete();
            return response()->json(['success' => true, 'message' => 'Çekiliş kampanyası başarıyla silindi']);
        } catch (\Exception $e) {
            \Log::error('Error deleting lottery campaign: ' . $e->getMessage());
            return response()->json(['error' => 'Silme hatası: ' . $e->getMessage()], 500);
        }
    }

    public function toggle($id)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $campaign = DB::connection('orders_db')->table('lottery_campaigns')->where('id', $id)->first();

            if (!$campaign) {
                return response()->json(['error' => 'Kampanya bulunamadı'], 404);
            }

            DB::connection('orders_db')->table('lottery_campaigns')
                ->where('id', $id)
                ->update([
                    'is_active' => !$campaign->is_active,
                    'updated_at' => now(),
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Kampanya durumu güncellendi',
                'is_active' => !$campaign->is_active
            ]);
        } catch (\Exception $e) {
            \Log::error('Error toggling lottery campaign: ' . $e->getMessage());
            return response()->json(['error' => 'Hata oluştu'], 500);
        }
    }

    public function entries($id)
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        try {
            $campaign = DB::connection('orders_db')->table('lottery_campaigns')->where('id', $id)->first();

            if (!$campaign) {
                return redirect()->route('admin.lottery.index')->with('error', 'Kampanya bulunamadı');
            }

            $entries = DB::connection('orders_db')->table('lottery_entries')
                ->join('users_db.users', 'lottery_entries.user_id', '=', 'users.id')
                ->where('lottery_campaign_id', $id)
                ->select('lottery_entries.*', 'users.name as user_name', 'users.email as user_email')
                ->orderBy('lottery_entries.created_at', 'desc')
                ->paginate(50);

            return view('admin.lottery.entries', compact('campaign', 'entries'));
        } catch (\Exception $e) {
            \Log::error('Error fetching lottery entries: ' . $e->getMessage());
            return redirect()->route('admin.lottery.index')->with('error', 'Katılımcılar yüklenirken hata oluştu');
        }
    }

    public function draw($id)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $campaign = DB::connection('orders_db')->table('lottery_campaigns')->where('id', $id)->first();

            if (!$campaign) {
                return response()->json(['error' => 'Kampanya bulunamadı'], 404);
            }

            if ($campaign->status !== 'active') {
                return response()->json(['error' => 'Sadece aktif kampanyalar için çekiliş yapılabilir'], 400);
            }

            // Get all entries
            $entries = DB::connection('orders_db')->table('lottery_entries')
                ->where('lottery_campaign_id', $id)
                ->get();

            if ($entries->isEmpty()) {
                return response()->json(['error' => 'Çekilişe katılım yok'], 400);
            }

            // Random winner selection
            $winner = $entries->random();

            // Update entry as winner
            DB::connection('orders_db')->table('lottery_entries')
                ->where('id', $winner->id)
                ->update(['is_winner' => true, 'updated_at' => now()]);

            // Update campaign
            DB::connection('orders_db')->table('lottery_campaigns')
                ->where('id', $id)
                ->update([
                    'status' => 'completed',
                    'winners' => json_encode([$winner->id]),
                    'updated_at' => now(),
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Çekiliş başarıyla tamamlandı',
                'winner' => $winner
            ]);
        } catch (\Exception $e) {
            \Log::error('Error drawing lottery: ' . $e->getMessage());
            return response()->json(['error' => 'Çekiliş yapılırken hata oluştu: ' . $e->getMessage()], 500);
        }
    }
}

