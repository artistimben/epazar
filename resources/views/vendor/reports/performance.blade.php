@extends('vendor.layout')

@section('title', 'Performans Analizi')
@section('page-title', 'Performans Analizi')
@section('page-subtitle', 'Günlük ve ürün bazında performans metrikleriniz')

@section('content')

<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Günlük Performans (Son 30 Gün)</h5>
    </div>
    <div class="card-body">
        @if(count($analysis['dailyPerformance']) > 0)
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tarih</th>
                        <th class="text-end">Gelir</th>
                        <th class="text-end">Sipariş Sayısı</th>
                        <th class="text-end">Ortalama Sipariş Değeri</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($analysis['dailyPerformance'] as $perf)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($perf->date)->format('d.m.Y') }}</td>
                        <td class="text-end"><strong>₺{{ number_format($perf->revenue, 2) }}</strong></td>
                        <td class="text-end">{{ $perf->order_count }}</td>
                        <td class="text-end">₺{{ number_format($perf->avg_order_value, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-speedometer fs-1 text-muted"></i>
            <p class="text-muted mt-3 mb-0">Henüz performans verisi bulunmuyor</p>
        </div>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Ürün Performansı (Son 30 Gün)</h5>
    </div>
    <div class="card-body">
        @if(count($analysis['productPerformance']) > 0)
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Ürün</th>
                        <th class="text-end">Satılan Miktar</th>
                        <th class="text-end">Gelir</th>
                        <th class="text-end">Ortalama Fiyat</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($analysis['productPerformance'] as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td class="text-end"><strong>{{ number_format($product->total_sold) }} adet</strong></td>
                        <td class="text-end">₺{{ number_format($product->revenue, 2) }}</td>
                        <td class="text-end">₺{{ number_format($product->avg_price, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-box fs-1 text-muted"></i>
            <p class="text-muted mt-3 mb-0">Henüz ürün performans verisi bulunmuyor</p>
        </div>
        @endif
    </div>
</div>

@endsection

