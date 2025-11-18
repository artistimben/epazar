@extends('vendor.layout')

@section('title', 'Gelir Raporları')
@section('page-title', 'Gelir Raporları')
@section('page-subtitle', 'Aylık gelir raporlarınızı görüntüleyin')

@section('content')

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Aylık Gelir Raporu (Son 12 Ay)</h5>
    </div>
    <div class="card-body">
        @if(count($reports['monthlyRevenue']) > 0)
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Ay/Yıl</th>
                        <th class="text-end">Toplam Gelir</th>
                        <th class="text-end">Sipariş Sayısı</th>
                        <th class="text-end">Ortalama Sipariş Değeri</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reports['monthlyRevenue'] as $revenue)
                    <tr>
                        <td>{{ \Carbon\Carbon::create($revenue->year, $revenue->month, 1)->format('F Y') }}</td>
                        <td class="text-end"><strong>₺{{ number_format($revenue->revenue, 2) }}</strong></td>
                        <td class="text-end">{{ $revenue->order_count }}</td>
                        <td class="text-end">₺{{ number_format($revenue->order_count > 0 ? $revenue->revenue / $revenue->order_count : 0, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-cash-stack fs-1 text-muted"></i>
            <p class="text-muted mt-3 mb-0">Henüz gelir verisi bulunmuyor</p>
        </div>
        @endif
    </div>
</div>

@endsection

