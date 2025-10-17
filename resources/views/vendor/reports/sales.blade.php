@extends('vendor.layout')

@section('title', 'Satış Raporu')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Satış Raporu</h2>
        <div>
            <form method="GET" action="{{ route('vendor.reports.export-sales') }}" class="d-inline">
                <input type="hidden" name="start_date" value="{{ $startDate }}">
                <input type="hidden" name="end_date" value="{{ $endDate }}">
                <button type="submit" class="btn btn-success me-2">
                    <i class="fas fa-download"></i> CSV İndir
                </button>
            </form>
            <a href="{{ route('vendor.reports.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Geri
            </a>
        </div>
    </div>

    <!-- Date Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row">
                <div class="col-md-4">
                    <label>Başlangıç Tarihi</label>
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date', now()->startOfMonth()->format('Y-m-d')) }}">
                </div>
                <div class="col-md-4">
                    <label>Bitiş Tarihi</label>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date', now()->format('Y-m-d')) }}">
                </div>
                <div class="col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary form-control">Filtrele</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6>Toplam Satış</h6>
                    <h3>{{ number_format($totalSales, 2) }} ₺</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6>Toplam Sipariş</h6>
                    <h3>{{ $totalOrders }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6>Ortalama Sipariş Değeri</h6>
                    <h3>{{ number_format($avgOrderValue, 2) }} ₺</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Daily Sales Chart -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Günlük Satışlar</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Tarih</th>
                            <th>Sipariş Sayısı</th>
                            <th>Toplam Satış</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dailySales as $sale)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($sale->date)->format('d.m.Y') }}</td>
                            <td>{{ $sale->order_count }}</td>
                            <td>{{ number_format($sale->total, 2) }} ₺</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center">Bu tarih aralığında satış bulunmuyor.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Top Products -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">En Çok Satan Ürünler</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Ürün Adı</th>
                            <th>Satılan Adet</th>
                            <th>Toplam Gelir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topProducts as $product)
                        <tr>
                            <td>{{ $product->product_name }}</td>
                            <td>{{ $product->total_quantity }}</td>
                            <td class="text-success fw-bold">{{ number_format($product->total_revenue, 2) }} ₺</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center">Bu tarih aralığında ürün satışı bulunmuyor.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

