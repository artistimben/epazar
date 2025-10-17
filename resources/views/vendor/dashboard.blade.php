@extends('vendor.layout')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Mağazanızın performansını takip edin ve satışlarınızı artırın')

@section('content')

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stats-number">₺{{ number_format($stats['total_sales'], 2) }}</div>
                        <div class="stats-label">Toplam Satış</div>
                    </div>
                    <div class="stats-icon primary">
                        <i class="bi bi-currency-dollar"></i>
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
                        <div class="stats-number">{{ $stats['total_orders'] }}</div>
                        <div class="stats-label">Toplam Sipariş</div>
                    </div>
                    <div class="stats-icon orange">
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
                        <div class="stats-number">{{ $stats['active_products'] }}</div>
                        <div class="stats-label">Aktif Ürün</div>
                    </div>
                    <div class="stats-icon blue">
                        <i class="bi bi-box"></i>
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
                        <div class="stats-number">{{ $stats['pending_orders'] }}</div>
                        <div class="stats-label">Bekleyen Sipariş</div>
                    </div>
                    <div class="stats-icon gray">
                        <i class="bi bi-clock-history"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Son Siparişler</h5>
            <a href="{{ route('vendor.orders') }}" class="btn btn-trendyol btn-sm">
                Tümünü Gör <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
    <div class="card-body">
    
    @if($recentOrders->count() > 0)
        @foreach($recentOrders as $order)
        <div class="order-item">
            <div class="row align-items-center">
                <div class="col-md-3">
                    <strong>#{{ $order->order_number ?? $order->id }}</strong>
                    <br>
                    <small class="text-muted">{{ $order->customer_name }}</small>
                </div>
                <div class="col-md-2">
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
                        @default
                            <span class="order-status">{{ $order->status }}</span>
                    @endswitch
                </div>
                <div class="col-md-2">
                    <strong>₺{{ number_format($order->price * $order->quantity, 2) }}</strong>
                </div>
                <div class="col-md-3">
                    <small class="text-muted">{{ $order->quantity }} x {{ $order->product_name }}</small>
                </div>
                <div class="col-md-2 text-end">
                    <a href="#" class="btn btn-vendor btn-sm">Detay</a>
                </div>
            </div>
        </div>
        @endforeach
    @else
        <div class="text-center py-5">
            <i class="bi bi-cart-x fs-1 text-muted"></i>
            <p class="text-muted mt-3 mb-0">Henüz sipariş bulunmuyor</p>
        </div>
    @endif
    </div>
</div>

<!-- Top Selling Products -->
@if($topProducts->count() > 0)
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0">En Çok Satan Ürünler</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Ürün</th>
                        <th class="text-end">Satılan Miktar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($topProducts as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td class="text-end"><strong>{{ $product->total_sold }}</strong> adet</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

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
        color: var(--trendyol-text);
        margin-bottom: 0.25rem;
    }
    
    .stats-label {
        color: var(--trendyol-text-light);
        font-size: 0.875rem;
        font-weight: 500;
    }
    
    .order-item {
        padding: 1rem;
        border: 1px solid var(--trendyol-border);
        border-radius: 8px;
        margin-bottom: 0.75rem;
        transition: all 0.2s ease;
    }
    
    .order-item:hover {
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        border-color: var(--trendyol-primary);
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
    
    .table {
        margin-bottom: 0;
    }
    
    .table th {
        border-top: none;
        font-weight: 600;
        color: var(--trendyol-text);
        font-size: 0.875rem;
    }
    
    .table td {
        border-top: 1px solid var(--trendyol-border);
        font-size: 0.875rem;
    }
</style>
@endsection

