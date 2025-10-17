@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-description', 'Sistem genelinde önemli metrikleri ve istatistikleri görüntüleyin')

@section('content')
<div class="container-fluid">
    <!-- İstatistik Kartları -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Toplam Kullanıcı
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['total_users'] ?? 0) }}</div>
                            <div class="text-success text-xs">
                                <i class="bi bi-arrow-up"></i> +12.5%
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-people text-primary" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Toplam Ürün
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['total_products'] ?? 0) }}</div>
                            <div class="text-success text-xs">
                                <i class="bi bi-arrow-up"></i> +8.3%
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-box text-success" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Bu Ay Sipariş
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['total_orders'] ?? 0) }}</div>
                            <div class="text-success text-xs">
                                <i class="bi bi-arrow-up"></i> +15.2%
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-cart-check text-info" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Bu Ay Gelir
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">₺{{ number_format($stats['total_revenue'] ?? 0, 0) }}</div>
                            <div class="text-success text-xs">
                                <i class="bi bi-arrow-up"></i> +22.1%
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-currency-dollar text-warning" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik ve Tablolar -->
    <div class="row">
        <!-- Satış Grafiği -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Satış Grafiği (Son 7 Gün)</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <div class="text-center py-5">
                            <i class="bi bi-graph-up text-primary" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-3">Grafik verileri burada görüntülenecek</p>
                            <small class="text-muted">Chart.js veya başka bir grafik kütüphanesi entegre edilebilir</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Son Siparişler -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Son Siparişler</h6>
                    <a href="#" class="btn btn-sm btn-primary">Tümü →</a>
                </div>
                <div class="card-body">
                    @forelse($recentOrders->take(3) as $order)
                        <div class="d-flex align-items-center mb-3">
                            <div class="flex-grow-1">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    #ORD-{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}
                                </div>
                                <div class="h6 mb-0 font-weight-bold text-gray-800">{{ $order->user_name }}</div>
                                <div class="text-xs text-muted">₺{{ number_format($order->total_amount, 2) }}</div>
                            </div>
                            <div class="text-right">
                                @switch($order->status)
                                    @case('pending')
                                        <span class="badge bg-warning">İşleniyor</span>
                                        @break
                                    @case('processing')
                                        <span class="badge bg-info">Hazırlanıyor</span>
                                        @break
                                    @case('shipped')
                                        <span class="badge bg-primary">Kargoda</span>
                                        @break
                                    @case('delivered')
                                        <span class="badge bg-success">Teslim Edildi</span>
                                        @break
                                    @case('cancelled')
                                        <span class="badge bg-danger">İptal Edildi</span>
                                        @break
                                    @default
                                        <span class="badge bg-secondary">{{ $order->status }}</span>
                                @endswitch
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-3">
                            <i class="bi bi-cart-x text-muted" style="font-size: 2rem;"></i>
                            <p class="text-muted mt-2">Henüz sipariş bulunmuyor</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Detaylı İstatistikler -->
    <div class="row">
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Ürün İstatistikleri</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="text-center">
                                <div class="h4 text-success">{{ $stats['active_products'] ?? 0 }}</div>
                                <div class="text-xs text-muted">Aktif Ürün</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <div class="h4 text-warning">{{ $stats['featured_products'] ?? 0 }}</div>
                                <div class="text-xs text-muted">Öne Çıkan</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Kategori İstatistikleri</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="text-center">
                                <div class="h4 text-info">{{ $stats['total_categories'] ?? 0 }}</div>
                                <div class="text-xs text-muted">Toplam Kategori</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <div class="h4 text-success">{{ $stats['active_categories'] ?? 0 }}</div>
                                <div class="text-xs text-muted">Aktif Kategori</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}

.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}

.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}

.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}

.text-xs {
    font-size: 0.7rem;
}

.text-gray-800 {
    color: #5a5c69 !important;
}

.font-weight-bold {
    font-weight: 700 !important;
}

.font-weight-bolder {
    font-weight: 800 !important;
}

.text-uppercase {
    text-transform: uppercase !important;
}

.chart-area {
    position: relative;
    height: 10rem;
    width: 100%;
}
</style>
@endsection

