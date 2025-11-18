@extends('customer.layout')

@section('title', 'Siparişlerim')

@section('customer_content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1">Siparişlerim</h4>
                            <p class="text-muted mb-0">Tüm siparişlerinizi buradan takip edebilirsiniz</p>
                        </div>
                        <div>
                            <select class="form-select">
                                <option>Tüm Siparişler</option>
                                <option>Bekleyen</option>
                                <option>İşleniyor</option>
                                <option>Kargoda</option>
                                <option>Teslim Edildi</option>
                                <option>İptal Edildi</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(Auth::user()->orders()->count() > 0)
        @foreach(Auth::user()->orders()->latest()->get() as $order)
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-md-2">
                        <div>
                            <small class="text-muted">Sipariş No</small>
                            <div class="fw-bold">#{{ $order->order_number ?? $order->id }}</div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div>
                            <small class="text-muted">Tarih</small>
                            <div>{{ $order->created_at->format('d.m.Y H:i') }}</div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div>
                            <small class="text-muted">Tutar</small>
                            <div class="fw-bold text-primary">₺{{ number_format($order->total_amount ?? 0, 2) }}</div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div>
                            <small class="text-muted">Ürün Sayısı</small>
                            <div>{{ $order->items->count() }} ürün</div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div>
                            <small class="text-muted">Durum</small>
                            <div>
                                @switch($order->status)
                                    @case('pending')
                                        <span class="badge bg-warning">Beklemede</span>
                                        @break
                                    @case('processing')
                                        <span class="badge bg-info">İşleniyor</span>
                                        @break
                                    @case('shipped')
                                        <span class="badge bg-primary">Kargoda</span>
                                        @break
                                    @case('delivered')
                                        <span class="badge bg-success">Teslim Edildi</span>
                                        @break
                                    @case('cancelled')
                                        <span class="badge bg-danger">İptal Edildi</span>
                                        @break
                                    @default
                                        <span class="badge bg-secondary">{{ $order->status }}</span>
                                @endswitch
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 text-end">
                        <a href="{{ route('customer.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> Detay
                        </a>
                    </div>
                </div>

                @if($order->items->count() > 0)
                <hr class="my-3">
                <div class="row">
                    @foreach($order->items->take(3) as $item)
                    <div class="col-md-4">
                        <div class="d-flex align-items-center">
                            @if($item->product && $item->product->main_image)
                                <img src="{{ $item->product->main_image }}" alt="{{ $item->product_name }}" 
                                     class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;">
                            @else
                                <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" 
                                     style="width: 60px; height: 60px;">
                                    <i class="bi bi-image text-muted"></i>
                                </div>
                            @endif
                            <div>
                                <div class="fw-bold small">{{ $item->product_name }}</div>
                                <small class="text-muted">{{ $item->quantity }} adet</small>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    @if($order->items->count() > 3)
                    <div class="col-md-12 mt-2">
                        <small class="text-muted">ve {{ $order->items->count() - 3 }} ürün daha...</small>
                    </div>
                    @endif
                </div>
                @endif
            </div>
        </div>
        @endforeach
    @else
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-cart-x fs-1 text-muted mb-3"></i>
                <h5 class="text-muted">Henüz siparişiniz bulunmuyor</h5>
                <p class="text-muted mb-4">Hemen alışverişe başlayın ve ilk siparişinizi verin!</p>
                <a href="{{ route('home') }}" class="btn btn-primary">
                    <i class="bi bi-shop me-2"></i>Alışverişe Başla
                </a>
            </div>
        </div>
    @endif
</div>
@endsection

