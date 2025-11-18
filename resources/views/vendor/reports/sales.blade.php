@extends('vendor.layout')

@section('title', 'Satış Raporları')
@section('page-title', 'Satış Raporları')
@section('page-subtitle', 'Detaylı satış raporlarınızı görüntüleyin')

@section('content')

<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Aylık Satış Raporu</h5>
    </div>
    <div class="card-body">
        @if(count($reports['monthlySales']) > 0)
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Ay/Yıl</th>
                        <th class="text-end">Toplam Satış</th>
                        <th class="text-end">Satılan Miktar</th>
                        <th class="text-end">Sipariş Sayısı</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reports['monthlySales'] as $sale)
                    <tr>
                        <td>{{ \Carbon\Carbon::create($sale->year, $sale->month, 1)->format('F Y') }}</td>
                        <td class="text-end"><strong>₺{{ number_format($sale->total_sales, 2) }}</strong></td>
                        <td class="text-end">{{ number_format($sale->total_quantity) }} adet</td>
                        <td class="text-end">{{ $sale->total_orders }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-graph-down fs-1 text-muted"></i>
            <p class="text-muted mt-3 mb-0">Henüz satış verisi bulunmuyor</p>
        </div>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Kategori Bazında Satışlar (Son 30 Gün)</h5>
    </div>
    <div class="card-body">
        @if(count($reports['categorySales']) > 0)
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th class="text-end">Toplam Satış</th>
                        <th class="text-end">Satılan Miktar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reports['categorySales'] as $sale)
                    <tr>
                        <td>{{ $sale->category_name }}</td>
                        <td class="text-end"><strong>₺{{ number_format($sale->total_sales, 2) }}</strong></td>
                        <td class="text-end">{{ number_format($sale->total_quantity) }} adet</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-box fs-1 text-muted"></i>
            <p class="text-muted mt-3 mb-0">Henüz kategori bazında satış verisi bulunmuyor</p>
        </div>
        @endif
    </div>
</div>

@endsection
