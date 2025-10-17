@extends('layouts.admin')

@section('title', 'Analitik')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-0">Analitik & Raporlar</h2>
            <p class="text-muted mb-0">Platform performansını ve istatistikleri görüntüleyin</p>
        </div>
        <div class="btn-group">
            <button type="button" class="btn btn-outline-primary" onclick="exportAnalytics()">
                <i class="bi bi-download"></i> Rapor İndir
            </button>
            <button type="button" class="btn btn-primary" onclick="refreshAnalytics()">
                <i class="bi bi-arrow-clockwise"></i> Yenile
            </button>
        </div>
    </div>

    <!-- Analytics Overview Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Toplam Satış</h6>
                            <h3 class="mb-0">₺0</h3>
                            <small>Bu ay</small>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-graph-up fs-1"></i>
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
                            <h6 class="card-title">Toplam Sipariş</h6>
                            <h3 class="mb-0">0</h3>
                            <small>Bu ay</small>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-cart fs-1"></i>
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
                            <h6 class="card-title">Aktif Kullanıcı</h6>
                            <h3 class="mb-0">0</h3>
                            <small>Son 30 gün</small>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-people fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Dönüşüm Oranı</h6>
                            <h3 class="mb-0">%0</h3>
                            <small>Bu ay</small>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-percent fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <!-- Sales Chart -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Satış Grafiği (Son 7 Gün)</h5>
                </div>
                <div class="card-body">
                    <div class="text-center py-5">
                        <i class="bi bi-graph-up text-muted" style="font-size: 4rem;"></i>
                        <p class="text-muted mt-3">Grafik verileri burada görüntülenecek</p>
                        <small class="text-muted">Chart.js veya benzeri bir kütüphane entegre edilecek</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Categories -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">En Popüler Kategoriler</h5>
                </div>
                <div class="card-body">
                    @if(isset($analytics['categoryStats']) && count($analytics['categoryStats']) > 0)
                        @foreach($analytics['categoryStats']->take(5) as $category)
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <strong>{{ $category->name }}</strong>
                                <br><small class="text-muted">{{ $category->product_count }} ürün</small>
                            </div>
                            <span class="badge bg-primary">{{ $category->product_count }}</span>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center py-3">
                            <i class="bi bi-tags text-muted" style="font-size: 2rem;"></i>
                            <p class="text-muted mt-2 mb-0">Henüz kategori verisi yok</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Data Tables Row -->
    <div class="row">
        <!-- Top Products -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">En Çok Satan Ürünler</h5>
                </div>
                <div class="card-body">
                    @if(isset($analytics['topProducts']) && count($analytics['topProducts']) > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Ürün</th>
                                        <th>Satış</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($analytics['topProducts']->take(5) as $product)
                                    <tr>
                                        <td>
                                            <strong>{{ $product->name }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-success">{{ $product->total_sold }} adet</span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="bi bi-box text-muted" style="font-size: 2rem;"></i>
                            <p class="text-muted mt-2 mb-0">Henüz satış verisi yok</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Top Vendors -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">En Başarılı Satıcılar</h5>
                </div>
                <div class="card-body">
                    @if(isset($analytics['topVendors']) && count($analytics['topVendors']) > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Satıcı</th>
                                        <th>Gelir</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($analytics['topVendors']->take(5) as $vendor)
                                    <tr>
                                        <td>
                                            <strong>{{ $vendor->business_name }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-success">₺{{ number_format($vendor->total_revenue, 2) }}</span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="bi bi-building text-muted" style="font-size: 2rem;"></i>
                            <p class="text-muted mt-2 mb-0">Henüz satıcı verisi yok</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Analytics -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Detaylı Analitik</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="text-center">
                                <h4 class="text-primary">0</h4>
                                <p class="text-muted mb-0">Günlük Ortalama Sipariş</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h4 class="text-success">₺0</h4>
                                <p class="text-muted mb-0">Ortalama Sepet Tutarı</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h4 class="text-warning">0%</h4>
                                <p class="text-muted mb-0">Müşteri Geri Dönüş Oranı</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h4 class="text-info">0</h4>
                                <p class="text-muted mb-0">Aktif Ürün Sayısı</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function refreshAnalytics() {
        location.reload();
    }

    function exportAnalytics() {
        alert('Analitik raporu dışa aktarma özelliği yakında eklenecek.');
    }

    // Auto refresh every 5 minutes
    setInterval(function() {
        // Optionally refresh data without full page reload
        console.log('Analytics data could be refreshed here');
    }, 300000);
</script>
@endsection

