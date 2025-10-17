@extends('customer.layout')

@section('customer_content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-arrow-repeat me-2"></i>Tekrar Sipariş Ver</h2>

    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i>
        Son siparişlerinizden tekrar sipariş verebilirsiniz.
    </div>

    <div class="row">
        @forelse($recentOrders as $order)
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Sipariş #{{ $order->id }}</span>
                        <small class="text-muted">{{ $order->created_at->format('d.m.Y') }}</small>
                    </div>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        @foreach($order->items as $item)
                        <div class="d-flex align-items-center mb-2 pb-2 border-bottom">
                            @if($item->product && $item->product->image)
                                <img src="{{ asset('storage/' . $item->product->image) }}" 
                                     alt="{{ $item->product->name }}" 
                                     style="width: 50px; height: 50px; object-fit: cover;" 
                                     class="me-3">
                            @endif
                            <div class="flex-grow-1">
                                <div class="fw-bold">{{ $item->product->name ?? 'Ürün' }}</div>
                                <small class="text-muted">Adet: {{ $item->quantity }}</small>
                            </div>
                            <div class="text-end">
                                <strong>{{ number_format($item->price * $item->quantity, 2) }} ₺</strong>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <strong>Toplam: {{ number_format($order->total_amount, 2) }} ₺</strong>
                        <form action="{{ route('customer.reorder.process', $order->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-cart-plus me-2"></i>Sepete Ekle
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-circle me-2"></i>
                Henüz tamamlanmış siparişiniz bulunmamaktadır.
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection
