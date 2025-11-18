@extends('customer.layout')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Hesabınızın özeti ve son aktiviteleriniz')

@section('customer_content')

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stats-number">{{ Auth::user()->orders()->count() }}</div>
                        <div class="stats-label">Toplam Sipariş</div>
                    </div>
                    <div class="stats-icon primary">
                        <i class="bi bi-cart-check"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stats-number">{{ Auth::user()->orders()->where('status', 'pending')->count() }}</div>
                        <div class="stats-label">Bekleyen Sipariş</div>
                    </div>
                    <div class="stats-icon orange">
                        <i class="bi bi-clock-history"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stats-number">{{ Auth::user()->orders()->where('status', 'delivered')->count() }}</div>
                        <div class="stats-label">Tamamlanan</div>
                    </div>
                    <div class="stats-icon blue">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stats-number">₺{{ number_format(Auth::user()->orders()->sum('total_amount'), 2) }}</div>
                        <div class="stats-label">Toplam Harcama</div>
                    </div>
                    <div class="stats-icon gray">
                        <i class="bi bi-wallet2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Elite Üyelik Özeti -->
<div class="card mb-4">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Elite Üyelik Durumun</h5>
            <a href="{{ route('customer.elite') }}" class="btn btn-brand btn-sm">
                Detaylar <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
    <div class="card-body">
        @php
            try {
                $membership = Auth::user()->eliteMembership;
            } catch (\Exception $e) {
                $membership = null;
            }
            
            if (!$membership) {
                $membership = new \App\Models\EliteMembership([
                    'tier' => 'bronze',
                    'points' => 0,
                    'lifetime_spending' => Auth::user()->total_spent ?? 0,
                ]);
            }
            
            try {
                $progress = $membership->getProgressToNextTier();
                $totalActivePoints = Auth::user()->getTotalActivePoints();
            } catch (\Exception $e) {
                $progress = [
                    'spending_progress' => 0,
                    'points_progress' => 0,
                    'spending_remaining' => 1000,
                    'points_remaining' => 500
                ];
                $totalActivePoints = 0;
            }
        @endphp
        
        <div class="row align-items-center">
            <div class="col-md-4">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <div class="bg-warning rounded-circle p-3">
                            <i class="bi bi-trophy-fill text-white fs-4"></i>
                        </div>
                    </div>
                    <div>
                        <h6 class="mb-0">{{ $membership->getTierName() }} Üye</h6>
                        <p class="text-muted mb-0 small">Aktif üyelik seviyen</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center">
                    <h4 class="mb-0 text-primary">{{ $totalActivePoints }}</h4>
                    <p class="text-muted mb-0 small">Toplam Aktif Puan</p>
                </div>
            </div>
            <div class="col-md-4">
                @if($membership->getNextTier())
                    <div class="text-end">
                        <div class="progress mb-2" style="height: 6px;">
                            <div class="progress-bar bg-warning" style="width: {{ $progress['points_progress'] }}%"></div>
                        </div>
                        <small class="text-muted">
                            {{ ucfirst($membership->getNextTier()) }} için {{ $progress['points_remaining'] }} puan
                        </small>
                    </div>
                @else
                    <div class="text-end">
                        <span class="badge bg-success fs-6">En Yüksek Seviye!</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Son Siparişler</h5>
            <a href="{{ route('customer.orders') }}" class="btn btn-brand btn-sm">
                Tümünü Gör <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
    <div class="card-body">
        @if(Auth::user()->orders()->count() > 0)
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Sipariş No</th>
                            <th>Tarih</th>
                            <th>Tutar</th>
                            <th>Durum</th>
                            <th class="text-end">İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(Auth::user()->orders()->latest()->take(5)->get() as $order)
                        <tr>
                            <td><strong>#{{ $order->order_number ?? $order->id }}</strong></td>
                            <td>{{ $order->created_at->format('d.m.Y') }}</td>
                            <td><strong>₺{{ number_format($order->total_amount ?? 0, 2) }}</strong></td>
                            <td>
                                @switch($order->status)
                                    @case('pending')
                                        <span class="order-status pending">Beklemede</span>
                                        @break
                                    @case('processing')
                                        <span class="order-status processing">İşleniyor</span>
                                        @break
                                    @case('shipped')
                                        <span class="order-status shipped">Kargoda</span>
                                        @break
                                    @case('delivered')
                                        <span class="order-status delivered">Teslim Edildi</span>
                                        @break
                                    @case('cancelled')
                                        <span class="order-status cancelled">İptal Edildi</span>
                                        @break
                                    @default
                                        <span class="order-status">{{ $order->status }}</span>
                                @endswitch
                            </td>
                            <td class="text-end">
                                <a href="{{ route('customer.orders.show', $order->id) }}" class="btn btn-brand btn-sm">Detay</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-cart-x fs-1 text-muted"></i>
                <p class="text-muted mt-3 mb-0">Henüz siparişiniz bulunmuyor</p>
                <a href="{{ route('home') }}" class="btn btn-brand mt-3">
                    <i class="bi bi-shop me-2"></i>Alışverişe Başla
                </a>
            </div>
        @endif
    </div>
</div>

@endsection

@section('styles')
<style>
    .stats-card {
        transition: transform 0.2s ease;
        height: 100%;
    }
    
    .stats-card:hover {
        transform: translateY(-2px);
    }
    
    .stats-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        color: white;
    }
    
    .stats-icon.primary { background: linear-gradient(135deg, #00c851 0%, #00a043 100%); }
    .stats-icon.orange { background: linear-gradient(135deg, #f27a1a 0%, #e55a00 100%); }
    .stats-icon.blue { background: linear-gradient(135deg, #33b5e5 0%, #0099cc 100%); }
    .stats-icon.gray { background: linear-gradient(135deg, #6c757d 0%, #495057 100%); }
    
    .stats-number {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--brand-text);
        margin-bottom: 0.25rem;
    }
    
    .stats-label {
        color: var(--brand-text-light);
        font-size: 0.875rem;
        font-weight: 500;
    }
    
    .order-status {
        padding: 0.25rem 0.75rem;
        border-radius: 16px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
    }
    
    .order-status.pending { background: #fff3cd; color: #856404; }
    .order-status.processing { background: #cce5ff; color: #004085; }
    .order-status.shipped { background: #d1ecf1; color: #0c5460; }
    .order-status.delivered { background: #d4edda; color: #155724; }
    .order-status.cancelled { background: #f8d7da; color: #721c24; }
    
    .table {
        margin-bottom: 0;
    }
    
    .table th {
        border-top: none;
        font-weight: 600;
        color: var(--brand-text);
        font-size: 0.875rem;
    }
    
    .table td {
        border-top: 1px solid var(--brand-border);
        font-size: 0.875rem;
    }
</style>
@endsection