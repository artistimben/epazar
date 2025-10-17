@extends('vendor.layout')

@section('title', 'Raporlar')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Raporlar ve Analizler</h2>

    <div class="row">
        <!-- Sales Report -->
        <div class="col-md-4 mb-4">
            <div class="card h-100 hover-shadow">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-chart-line fa-3x text-primary"></i>
                    </div>
                    <h5 class="card-title">Satış Raporu</h5>
                    <p class="card-text">Satış performansınızı, günlük satışları ve en çok satan ürünleri görüntüleyin.</p>
                    <a href="{{ route('vendor.reports.sales') }}" class="btn btn-primary">
                        <i class="fas fa-eye"></i> Raporu Görüntüle
                    </a>
                </div>
            </div>
        </div>

        <!-- Products Report -->
        <div class="col-md-4 mb-4">
            <div class="card h-100 hover-shadow">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-box fa-3x text-success"></i>
                    </div>
                    <h5 class="card-title">Ürün Raporu</h5>
                    <p class="card-text">Ürün stok durumu, satış performansı ve envanter analizlerini inceleyin.</p>
                    <a href="{{ route('vendor.reports.products') }}" class="btn btn-success">
                        <i class="fas fa-eye"></i> Raporu Görüntüle
                    </a>
                </div>
            </div>
        </div>

        <!-- Finance Report -->
        <div class="col-md-4 mb-4">
            <div class="card h-100 hover-shadow">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-coins fa-3x text-warning"></i>
                    </div>
                    <h5 class="card-title">Finans Raporu</h5>
                    <p class="card-text">Gelir-gider durumu, komisyonlar ve finansal analizlerinizi görüntüleyin.</p>
                    <a href="{{ route('vendor.reports.finance') }}" class="btn btn-warning">
                        <i class="fas fa-eye"></i> Raporu Görüntüle
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Export -->
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="mb-0">Hızlı Export</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <form method="GET" action="{{ route('vendor.reports.export-sales') }}">
                        <div class="mb-3">
                            <label>Satış Raporu (CSV)</label>
                            <input type="date" name="start_date" class="form-control mb-2" value="{{ now()->startOfMonth()->format('Y-m-d') }}">
                            <input type="date" name="end_date" class="form-control mb-2" value="{{ now()->format('Y-m-d') }}">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-download"></i> İndir
                            </button>
                        </div>
                    </form>
                </div>
                <div class="col-md-4">
                    <form method="GET" action="{{ route('vendor.reports.export-products') }}">
                        <div class="mb-3">
                            <label>Ürün Raporu (CSV)</label>
                            <p class="text-muted"><small>Tüm ürünlerinizin listesi</small></p>
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fas fa-download"></i> İndir
                            </button>
                        </div>
                    </form>
                </div>
                <div class="col-md-4">
                    <form method="GET" action="{{ route('vendor.reports.export-finance') }}">
                        <div class="mb-3">
                            <label>Finans Raporu (CSV)</label>
                            <input type="date" name="start_date" class="form-control mb-2" value="{{ now()->startOfMonth()->format('Y-m-d') }}">
                            <input type="date" name="end_date" class="form-control mb-2" value="{{ now()->format('Y-m-d') }}">
                            <button type="submit" class="btn btn-warning w-100">
                                <i class="fas fa-download"></i> İndir
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-shadow {
        transition: all 0.3s ease;
    }
    .hover-shadow:hover {
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        transform: translateY(-5px);
    }
</style>
@endsection

