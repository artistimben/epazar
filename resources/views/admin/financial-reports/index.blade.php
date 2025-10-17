@extends('layouts.admin')

@section('title', 'Finansal Raporlar')
@section('page-title', 'Finansal Raporlar')
@section('page-subtitle', 'Gelir, gider ve kar analizleri')

@section('content')
<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Toplam Gelir</h6>
                        <h3 class="mb-0">₺{{ number_format($totalRevenue, 2) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-arrow-up-circle display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Tamamlanan Sipariş</h6>
                        <h3 class="mb-0">{{ number_format($completedOrders) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-check-circle display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Bekleyen Sipariş</h6>
                        <h3 class="mb-0">{{ number_format($pendingOrders) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-clock display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">İptal Edilen</h6>
                        <h3 class="mb-0">{{ number_format($cancelledOrders) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-x-circle display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Monthly Revenue Chart -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Aylık Gelir Trendi (Son 12 Ay)</h5>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="100"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Hızlı Erişim</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.financial-reports.revenue') }}" class="btn btn-outline-primary">
                        <i class="bi bi-graph-up me-2"></i>Gelir Raporu
                    </a>
                    <a href="{{ route('admin.financial-reports.expenses') }}" class="btn btn-outline-warning">
                        <i class="bi bi-graph-down me-2"></i>Gider Raporu
                    </a>
                    <a href="{{ route('admin.financial-reports.profitLoss') }}" class="btn btn-outline-success">
                        <i class="bi bi-calculator me-2"></i>Kar/Zarar Raporu
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <!-- Top Categories -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">En Çok Satış Yapan Kategoriler</h5>
            </div>
            <div class="card-body">
                @if($categorySales->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($categorySales as $category => $sales)
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <strong>{{ $category }}</strong>
                                <br><small class="text-muted">{{ $category }}</small>
                            </div>
                            <div class="text-end">
                                <strong>₺{{ number_format($sales, 2) }}</strong>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-bar-chart display-1 text-muted"></i>
                        <h6 class="mt-3">Kategori verisi bulunmuyor</h6>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Top Vendors -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">En İyi Performans Gösteren Satıcılar</h5>
            </div>
            <div class="card-body">
                @if($vendorPerformance->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($vendorPerformance as $vendor)
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <strong>{{ $vendor['vendor_name'] }}</strong>
                                <br><small class="text-muted">{{ $vendor['order_count'] }} sipariş</small>
                            </div>
                            <div class="text-end">
                                <strong>₺{{ number_format($vendor['total_sales'], 2) }}</strong>
                                <br><small class="text-muted">Ort: ₺{{ number_format($vendor['avg_order_value'], 2) }}</small>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-trophy display-1 text-muted"></i>
                        <h6 class="mt-3">Satıcı verisi bulunmuyor</h6>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Top Products -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">En Çok Satan Ürünler</h5>
            </div>
            <div class="card-body">
                @if($topProducts->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Sıra</th>
                                    <th>Ürün</th>
                                    <th>Kategori</th>
                                    <th>Satıcı</th>
                                    <th>Satış Sayısı</th>
                                    <th>Toplam Gelir</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topProducts as $index => $product)
                                <tr>
                                    <td>
                                        @if($index < 3)
                                            <span class="badge bg-warning">#{{ $index + 1 }}</span>
                                        @else
                                            <span class="badge bg-secondary">#{{ $index + 1 }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}" 
                                                     alt="{{ $product->name }}" 
                                                     class="rounded me-3" 
                                                     style="width: 40px; height: 40px; object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" 
                                                     style="width: 40px; height: 40px;">
                                                    <i class="bi bi-image text-muted"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <strong>{{ $product->name }}</strong>
                                                <br><small class="text-muted">SKU: {{ $product->sku }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $product->category->name ?? 'N/A' }}</td>
                                    <td>{{ $product->vendor->company_name ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-success">{{ $product->sale_count ?? 0 }}</span>
                                    </td>
                                    <td>
                                        <strong>₺{{ number_format(($product->sale_count ?? 0) * $product->price, 2) }}</strong>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-box display-1 text-muted"></i>
                        <h6 class="mt-3">Ürün verisi bulunmuyor</h6>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Monthly Revenue Chart
const ctx = document.getElementById('revenueChart').getContext('2d');
const revenueChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode($monthlyRevenue->pluck('month')) !!},
        datasets: [{
            label: 'Gelir (₺)',
            data: {!! json_encode($monthlyRevenue->pluck('revenue')) !!},
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '₺' + value.toLocaleString('tr-TR');
                    }
                }
            }
        }
    }
});
</script>
@endsection

