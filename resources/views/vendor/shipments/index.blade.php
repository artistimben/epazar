@extends('vendor.layout')

@section('title', 'Kargo Takibi')
@section('page-title', 'Kargo Takibi')
@section('page-subtitle', 'Gönderdiğiniz kargoları takip edin')

@section('content')

<div class="card">
    <div class="card-body">
        @if($shipments->count() > 0)
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Sipariş No</th>
                        <th>Kargo Takip No</th>
                        <th>Durum</th>
                        <th>Tarih</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($shipments as $shipment)
                    <tr>
                        <td>{{ $shipment->order_number }}</td>
                        <td>{{ $shipment->tracking_number ?? '-' }}</td>
                        <td>
                            <span class="badge bg-info">{{ $shipment->status }}</span>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($shipment->created_at)->format('d.m.Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $shipments->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-truck fs-1 text-muted"></i>
            <p class="text-muted mt-3 mb-0">Henüz kargo kaydı bulunmuyor</p>
        </div>
        @endif
    </div>
</div>

@endsection
