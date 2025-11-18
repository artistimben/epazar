<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\CustomerCreditCard;
use App\Models\CustomerCredit;
use App\Models\CustomerCoupon;
use App\Models\PaymentHistory;
use App\Models\CustomerSession;
use App\Models\AccountActivityLog;
use App\Models\VendorFollow;
use App\Models\EliteMembership;
use App\Models\CustomerPoint;
use App\Models\Announcement;
use App\Models\AnnouncementRead;
use App\Models\LotteryCampaign;
use App\Models\LotteryEntry;
use App\Models\Order;
use App\Models\OrderReturn;
use App\Models\Cancellation;
use App\Models\Vendor;
use Carbon\Carbon;

class CustomerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // ================== Ödeme & Finans ==================

    /**
     * Kredi Kartlarım
     */
    public function creditCards()
    {
        $user = Auth::user();
        $cards = $user->creditCards()
            ->where('is_active', true)
            ->orderBy('is_default', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('customer.finance.credit-cards', compact('cards'));
    }

    public function storeCreditCard(Request $request)
    {
        $request->validate([
            'card_name' => 'required|string|max:255',
            'card_number' => 'required|string|size:16',
            'expiry_month' => 'required|string|size:2',
            'expiry_year' => 'required|string|size:4',
            'cvv' => 'required|string|size:3',
        ]);

        $user = Auth::user();

        // Kart numarasını maskele
        $cardNumber = $request->card_number;
        $maskedNumber = '****-****-****-' . substr($cardNumber, -4);

        // Kart tipini belirle
        $cardType = $this->detectCardType($cardNumber);

        // Dummy token (gerçek uygulamada ödeme sağlayıcısından alınmalı)
        $token = 'tok_' . uniqid();

        // İlk kart ise varsayılan yap
        $isDefault = $user->creditCards()->count() === 0;

        CustomerCreditCard::create([
            'user_id' => $user->id,
            'card_name' => $request->card_name,
            'card_number_masked' => $maskedNumber,
            'card_type' => $cardType,
            'expiry_month' => $request->expiry_month,
            'expiry_year' => $request->expiry_year,
            'token' => $token,
            'is_default' => $isDefault,
        ]);

        // Aktivite log
        AccountActivityLog::create([
            'user_id' => $user->id,
            'action' => 'credit_card_added',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'description' => 'Yeni kredi kartı eklendi',
        ]);

        return redirect()->route('customer.credit-cards')
            ->with('success', 'Kredi kartı başarıyla eklendi.');
    }

    public function deleteCreditCard($id)
    {
        $user = Auth::user();
        $card = $user->creditCards()->findOrFail($id);
        $card->delete();

        return redirect()->route('customer.credit-cards')
            ->with('success', 'Kredi kartı silindi.');
    }

    /**
     * Krediler & Puanlar
     */
    public function credits()
    {
        $user = Auth::user();
        
        // Kredi hesabı yoksa oluştur
        $credit = $user->credit;
        if (!$credit) {
            $credit = CustomerCredit::create([
                'user_id' => $user->id,
                'balance' => 0,
                'total_earned' => 0,
                'total_spent' => 0,
                'points' => 0,
            ]);
        }

        // Son işlemler
        $transactions = $user->hasMany(\App\Models\CreditTransaction::class)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        return view('customer.finance.credits', compact('credit', 'transactions'));
    }

    /**
     * Kuponlarım
     */
    public function coupons()
    {
        $user = Auth::user();
        
        $activeCoupons = $user->coupons()
            ->where('is_active', true)
            ->where('is_used', false)
            ->where(function($query) {
                $query->whereNull('valid_until')
                    ->orWhere('valid_until', '>', now());
            })
            ->orderBy('valid_until', 'asc')
            ->get();

        $usedCoupons = $user->coupons()
            ->where('is_used', true)
            ->orderBy('used_at', 'desc')
            ->limit(10)
            ->get();

        $expiredCoupons = $user->coupons()
            ->where('is_active', true)
            ->where('is_used', false)
            ->where('valid_until', '<=', now())
            ->orderBy('valid_until', 'desc')
            ->limit(10)
            ->get();

        return view('customer.finance.coupons', compact('activeCoupons', 'usedCoupons', 'expiredCoupons'));
    }

    /**
     * Ödeme Geçmişi
     */
    public function paymentHistory(Request $request)
    {
        $user = Auth::user();
        
        $query = $user->paymentHistory()
            ->with('order')
            ->orderBy('created_at', 'desc');

        // Filtreler
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $payments = $query->paginate(20);

        // İstatistikler
        $stats = [
            'total_payments' => $user->paymentHistory()->where('status', 'completed')->count(),
            'total_amount' => $user->paymentHistory()->where('status', 'completed')->sum('amount'),
            'failed_payments' => $user->paymentHistory()->where('status', 'failed')->count(),
            'refunded_amount' => $user->paymentHistory()->where('status', 'refunded')->sum('amount'),
        ];

        return view('customer.finance.payment-history', compact('payments', 'stats'));
    }

    // ================== Siparişler ==================

    /**
     * Sipariş Detayı
     */
    public function showOrder($id)
    {
        $user = Auth::user();
        
        try {
            $order = DB::connection('orders_db')
                ->table('orders')
                ->where('id', $id)
                ->where('user_id', $user->id)
                ->first();

            if (!$order) {
                return redirect()->route('customer.orders')
                    ->with('error', 'Sipariş bulunamadı veya bu siparişe erişim yetkiniz yok.');
            }

            // Sipariş kalemleri
            $orderItems = DB::connection('orders_db')
                ->table('order_items')
                ->where('order_id', $id)
                ->get();

            // Ürün bilgilerini ekle
            foreach ($orderItems as $item) {
                if ($item->product_id) {
                    $product = DB::connection('products_db')
                        ->table('products')
                        ->where('id', $item->product_id)
                        ->first();
                    $item->product = $product;
                }
            }

            return view('customer.orders.show', compact('order', 'orderItems'));

        } catch (\Exception $e) {
            \Log::error('Customer order show error: ' . $e->getMessage());
            return redirect()->route('customer.orders')
                ->with('error', 'Sipariş detayı yüklenirken hata oluştu.');
        }
    }

    /**
     * Tekrar Sipariş Ver
     */
    public function reorder()
    {
        $user = Auth::user();
        $recentOrders = $user->orders()
            ->with('items.product')
            ->where('status', 'delivered')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('customer.orders.reorder', compact('recentOrders'));
    }

    public function processReorder($orderId)
    {
        $user = Auth::user();
        $order = $user->orders()->findOrFail($orderId);

        // Sepete ekle (gerçek implementasyon gerekli)
        foreach ($order->items as $item) {
            // Cart::add($item->product_id, $item->quantity);
        }

        return redirect()->route('cart.index')
            ->with('success', 'Ürünler sepete eklendi.');
    }

    /**
     * Sipariş Geçmişi
     */
    public function orderHistory(Request $request)
    {
        $user = Auth::user();
        
        $query = $user->orders()
            ->with(['items.product', 'vendor'])
            ->orderBy('created_at', 'desc');

        // Filtreler
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->paginate(15);

        // İstatistikler
        $stats = [
            'total_orders' => $user->orders()->count(),
            'pending_orders' => $user->orders()->where('status', 'pending')->count(),
            'delivered_orders' => $user->orders()->where('status', 'delivered')->count(),
            'cancelled_orders' => $user->orders()->where('status', 'cancelled')->count(),
        ];

        return view('customer.orders.history', compact('orders', 'stats'));
    }

    /**
     * İade & İptal
     */
    public function returns()
    {
        $user = Auth::user();
        
        $returns = OrderReturn::whereHas('order', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })
        ->with(['order.items.product'])
        ->orderBy('created_at', 'desc')
        ->get();

        $cancellations = Cancellation::whereHas('order', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })
        ->with(['order.items.product'])
        ->orderBy('created_at', 'desc')
        ->get();

        return view('customer.orders.returns', compact('returns', 'cancellations'));
    }

    // ================== Güvenlik & Hesap ==================

    /**
     * Şifre Değiştir
     */
    public function passwordForm()
    {
        return view('customer.security.password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Mevcut şifre yanlış.']);
        }

        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        // Aktivite log
        AccountActivityLog::create([
            'user_id' => $user->id,
            'action' => 'password_changed',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'description' => 'Şifre değiştirildi',
        ]);

        return back()->with('success', 'Şifre başarıyla değiştirildi.');
    }

    /**
     * Oturum Yönetimi
     */
    public function sessions()
    {
        $user = Auth::user();
        $sessions = $user->sessions()
            ->orderBy('last_activity', 'desc')
            ->get();

        return view('customer.security.sessions', compact('sessions'));
    }

    public function terminateSession($id)
    {
        $user = Auth::user();
        $session = $user->sessions()->findOrFail($id);
        
        // Mevcut oturum değilse sil
        if (!$session->is_current) {
            $session->delete();
        }

        return back()->with('success', 'Oturum sonlandırıldı.');
    }

    /**
     * Hesap Aktiviteleri
     */
    public function accountActivity(Request $request)
    {
        $user = Auth::user();
        
        $query = $user->activityLog()
            ->orderBy('created_at', 'desc');

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        $activities = $query->paginate(30);

        return view('customer.security.activity', compact('activities'));
    }

    // ================== Sosyal ==================

    /**
     * Takip Edilen Satıcılar
     */
    public function follows()
    {
        $user = Auth::user();
        $follows = $user->vendorFollows()
            ->with('vendor')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('customer.social.follows', compact('follows'));
    }

    public function toggleFollow(Request $request, $vendorId)
    {
        $user = Auth::user();
        $vendor = Vendor::findOrFail($vendorId);

        $follow = $user->vendorFollows()->where('vendor_id', $vendorId)->first();

        if ($follow) {
            $follow->delete();
            $message = 'Satıcı takipten çıkarıldı.';
        } else {
            VendorFollow::create([
                'user_id' => $user->id,
                'vendor_id' => $vendorId,
                'notifications_enabled' => true,
            ]);
            $message = 'Satıcı takip edildi.';
        }

        return back()->with('success', $message);
    }

    /**
     * Elite Üyelik
     */
    public function elite()
    {
        $user = Auth::user();
        
        // Elite üyelik yoksa oluştur
        $membership = $user->eliteMembership;
        if (!$membership) {
            $membership = EliteMembership::create([
                'user_id' => $user->id,
                'tier' => 'bronze',
                'points' => 0,
                'lifetime_spending' => $user->total_spent ?? 0,
                'is_active' => true,
                'membership_start_date' => now(),
                'points_reset_date' => now()->addYear(),
            ]);
        }

        // Puan geçmişi
        $pointsHistory = $user->points()
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Son 12 aylık puan kazanımı
        $monthlyPoints = $user->points()
            ->where('created_at', '>=', now()->subMonths(12))
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, SUM(points) as total_points')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Toplam aktif puan
        $totalActivePoints = $user->getTotalActivePoints();

        // Puan kazanım yöntemleri
        $pointSources = [
            'purchase' => $user->getPointsBySource('purchase'),
            'review' => $user->getPointsBySource('review'),
            'photo_review' => $user->getPointsBySource('photo_review'),
            'referral' => $user->getPointsBySource('referral'),
            'birthday' => $user->getPointsBySource('birthday'),
        ];

        // Tier ilerlemesi
        $progress = $membership->getProgressToNextTier();
        $nextTierRequirements = $membership->getNextTierRequirements();
        $benefits = $membership->getTierBenefits();

        return view('customer.social.elite', compact(
            'membership', 
            'pointsHistory', 
            'monthlyPoints', 
            'totalActivePoints', 
            'pointSources', 
            'progress', 
            'nextTierRequirements', 
            'benefits'
        ));
    }

    /**
     * Puan Geçmişi
     */
    public function pointsHistory(Request $request)
    {
        $user = Auth::user();
        
        $query = $user->points()->orderBy('created_at', 'desc');

        // Filtreler
        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $points = $query->paginate(20);

        // İstatistikler
        $stats = [
            'total_earned' => $user->points()->sum('points'),
            'total_used' => $user->points()->where('is_used', true)->sum('points'),
            'active_points' => $user->getTotalActivePoints(),
            'expired_points' => $user->points()->expired()->sum('points'),
        ];

        return view('customer.points.history', compact('points', 'stats'));
    }

    // ================== Destek & Bilgi ==================

    /**
     * Yardım Merkezi
     */
    public function help()
    {
        $faqs = [
            [
                'category' => 'Sipariş',
                'question' => 'Siparişimi nasıl takip edebilirim?',
                'answer' => 'Siparişlerim sayfasından sipariş detaylarına tıklayarak kargo takip numarasını görebilirsiniz.'
            ],
            [
                'category' => 'İade',
                'question' => 'Ürün iadesi nasıl yapılır?',
                'answer' => 'Sipariş detayları sayfasından "İade Talebi Oluştur" butonuna tıklayarak iade sürecini başlatabilirsiniz.'
            ],
            [
                'category' => 'Ödeme',
                'question' => 'Hangi ödeme yöntemleri kabul ediliyor?',
                'answer' => 'Kredi kartı, banka kartı, havale/EFT ve kapıda ödeme seçeneklerini kullanabilirsiniz.'
            ],
        ];

        return view('customer.support.help', compact('faqs'));
    }

    /**
     * Duyurular
     */
    public function announcements()
    {
        $user = Auth::user();
        
        $announcements = Announcement::active()
            ->whereIn('target', ['all', 'customers'])
            ->orderBy('published_at', 'desc')
            ->get();

        // Okunmuş duyurular
        $readIds = $user->hasMany(AnnouncementRead::class)
            ->pluck('announcement_id')
            ->toArray();

        return view('customer.support.announcements', compact('announcements', 'readIds'));
    }

    public function markAnnouncementAsRead($id)
    {
        $user = Auth::user();
        
        AnnouncementRead::firstOrCreate([
            'announcement_id' => $id,
            'user_id' => $user->id,
        ], [
            'read_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    // ================== Analitik ==================

    /**
     * İstatistikler
     */
    public function statistics()
    {
        $user = Auth::user();

        $stats = [
            'total_orders' => $user->orders()->count(),
            'total_spent' => $user->orders()->where('status', 'delivered')->sum('total_amount'),
            'average_order' => $user->orders()->where('status', 'delivered')->avg('total_amount'),
            'total_savings' => 150.00, // Kuponlardan kazanç (hesaplanmalı)
            'favorite_category' => $this->getFavoriteCategory($user),
            'monthly_spending' => $this->getMonthlySpending($user),
            'order_status_breakdown' => $this->getOrdersByStatus($user),
        ];

        return view('customer.analytics.statistics', compact('stats'));
    }

    /**
     * Çekiliş Kampanyaları
     */
    public function lottery()
    {
        $user = Auth::user();
        
        $activeCampaigns = LotteryCampaign::where('status', 'active')
            ->where('is_active', true)
            ->where('ends_at', '>', now())
            ->orderBy('ends_at', 'asc')
            ->get();

        $myEntries = $user->lotteryEntries()
            ->with('campaign')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $completedCampaigns = LotteryCampaign::where('status', 'completed')
            ->where('is_active', true)
            ->orderBy('draw_date', 'desc')
            ->limit(5)
            ->get();

        return view('customer.lottery.index', compact('activeCampaigns', 'myEntries', 'completedCampaigns'));
    }

    // ================== Helper Methods ==================

    private function detectCardType($number)
    {
        $firstDigit = substr($number, 0, 1);
        $firstTwo = substr($number, 0, 2);

        if ($firstDigit == '4') {
            return 'Visa';
        } elseif (in_array($firstTwo, ['51', '52', '53', '54', '55'])) {
            return 'MasterCard';
        } elseif (in_array($firstTwo, ['34', '37'])) {
            return 'American Express';
        } else {
            return 'Diğer';
        }
    }

    private function getFavoriteCategory($user)
    {
        $categoryId = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('orders.user_id', $user->id)
            ->groupBy('products.category_id')
            ->orderByRaw('COUNT(*) DESC')
            ->value('products.category_id');

        if ($categoryId) {
            $category = \App\Models\Category::find($categoryId);
            return $category ? $category->name : 'Yok';
        }

        return 'Yok';
    }

    private function getMonthlySpending($user)
    {
        $data = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $amount = $user->orders()
                ->where('status', 'delivered')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('total_amount');
            
            $data[] = [
                'month' => $date->format('M Y'),
                'amount' => $amount
            ];
        }
        return $data;
    }

    private function getOrdersByStatus($user)
    {
        return [
            'pending' => $user->orders()->where('status', 'pending')->count(),
            'processing' => $user->orders()->where('status', 'processing')->count(),
            'shipped' => $user->orders()->where('status', 'shipped')->count(),
            'delivered' => $user->orders()->where('status', 'delivered')->count(),
            'cancelled' => $user->orders()->where('status', 'cancelled')->count(),
        ];
    }
}
