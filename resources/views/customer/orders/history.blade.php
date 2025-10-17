@extends('customer.layout')

@section('customer_content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-clock-history me-2"></i>Sipariş Geçmişi</h2>

    <!-- Statistics -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6 class="card-title">Toplam Sipariş</h6>
                    <h3 class="mb-0">{{ $stats['total_orders'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6 class="card-title">Bekleyen</h6>
                    <h3 class="mb-0">{{ $stats['pending_orders'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6 class="card-title">Teslim Edildi</h6>
                    <h3 class="mb-0">{{ $stats['delivered_orders'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h6 class="card-title">İptal Edildi</h6>
                    <h3 class="mb-0">{{ $stats['cancelled_orders'] }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Durum</label>
                    <select name="status" class="form-select">
                        <option value="">Tümü</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Bekliyor</option>
                        <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>İşleniyor</option>
                        <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Kargoda</option>
                        <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Teslim Edildi</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>İptal</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Başlangıç</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Bitiş</label>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary d-block w-100">Filtrele</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Orders List -->
    <div class="card">
        <div class="card-body">
            @forelse($orders as $order)
            <div class="border rounded p-3 mb-3">
                <div class="row">
                    <div class="col-md-8">
                        <h5>Sipariş #{{ $order->id }}</h5>
                        <p class="mb-1">
                            <i class="bi bi-calendar me-2"></i>{{ $order->created_at->format('d.m.Y H:i') }}
                        </p>
                        @if($order->vendor)
                            <p class="mb-1">
                                <i class="bi bi-shop me-2"></i>{{ $order->vendor->business_name }}
                            </p>
                        @endif
                        <p class="mb-0">
                            <strong>{{ $order->items->count() }} Ürün</strong> - 
                            <strong>{{ number_format($order->total_amount, 2) }} ₺</strong>
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        @php
                            $badge = match($order->status) {
                                'pending' => 'bg-warning',
                                'processing' => 'bg-info',
                                'shipped' => 'bg-primary',
                                'delivered' => 'bg-success',
                                'cancelled' => 'bg-danger',
                                default => 'bg-secondary'
                            };
                            $text = match($order->status) {
                                'pending' => 'Bekliyor',
                                'processing' => 'İşleniyor',
                                'shipped' => 'Kargoda',
                                'delivered' => 'Teslim Edildi',
                                'cancelled' => 'İptal',
                                default => $order->status
                            };
                        @endphp
                        <span class="badge {{ $badge }} mb-2">{{ $text }}</span>
                        <div class="mt-2">
                            <a href="{{ route('customer.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                Detaylar
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <p class="text-center text-muted">Sipariş bulunmamaktadır.</p>
            @endforelse

            <div class="mt-3">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
