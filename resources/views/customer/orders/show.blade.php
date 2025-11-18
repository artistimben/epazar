@extends('customer.layout')

@section('title', 'Sipariş Detayı #' . ($order->order_number ?? $order->id))

@section('customer_content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1">
                                <i class="bi bi-cart-check"></i> Sipariş Detayı
                            </h4>
                            <p class="text-muted mb-0">
                                Sipariş No: <strong>#{{ $order->order_number ?? $order->id }}</strong> | 
                                Tarih: {{ \Carbon\Carbon::parse($order->created_at)->format('d.m.Y H:i') }}
                            </p>
                        </div>
                        <div>
                            <a href="{{ route('customer.orders') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Geri Dön
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Sol Panel - Sipariş Detayları -->
        <div class="col-lg-8">
            <!-- Sipariş Durumu -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h5 class="mb-3">Sipariş Durumu</h5>
                    <div class="d-flex align-items-center">
                        @switch($order->status)
                            @case('pending')
                                <span class="badge bg-warning fs-6 me-3">Beklemede</span>
                                @break
                            @case('confirmed')
                                <span class="badge bg-info fs-6 me-3">Onaylandı</span>
                                @break
                            @case('processing')
                                <span class="badge bg-info fs-6 me-3">İşleniyor</span>
                                @break
                            @case('shipped')
                                <span class="badge bg-primary fs-6 me-3">Kargoda</span>
                                @break
                            @case('delivered')
                                <span class="badge bg-success fs-6 me-3">Teslim Edildi</span>
                                @break
                            @case('cancelled')
                                <span class="badge bg-danger fs-6 me-3">İptal Edildi</span>
                                @break
                            @default
                                <span class="badge bg-secondary fs-6 me-3">{{ $order->status }}</span>
                        @endswitch
                        @if($order->tracking_number)
                            <div>
                                <small class="text-muted">Takip No:</small>
                                <strong>{{ $order->tracking_number }}</strong>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Sipariş Kalemleri -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Sipariş Kalemleri</h5>
                </div>
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Ürün</th>
                                    <th class="text-center">Adet</th>
                                    <th class="text-end">Birim Fiyat</th>
                                    <th class="text-end">Toplam</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orderItems as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if(isset($item->product) && $item->product->main_image)
                                                <img src="{{ $item->product->main_image }}" 
                                                     alt="{{ $item->product_name }}" 
                                                     class="rounded me-3" 
                                                     style="width: 60px; height: 60px; object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" 
                                                     style="width: 60px; height: 60px;">
                                                    <i class="bi bi-image text-muted"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <strong>{{ $item->product_name }}</strong>
                                                @if($item->product_sku)
                                                    <br><small class="text-muted">SKU: {{ $item->product_sku }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end">{{ number_format($item->unit_price ?? $item->price ?? 0, 2) }} ₺</td>
                                    <td class="text-end"><strong>{{ number_format($item->total_price ?? $item->total ?? 0, 2) }} ₺</strong></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Toplam Özet -->
                    <div class="row mt-4">
                        <div class="col-md-6 offset-md-6">
                            <table class="table table-sm">
                                <tr>
                                    <td>Ara Toplam:</td>
                                    <td class="text-end">{{ number_format($order->subtotal ?? 0, 2) }} ₺</td>
                                </tr>
                                @if(($order->tax_amount ?? 0) > 0)
                                <tr>
                                    <td>KDV:</td>
                                    <td class="text-end">{{ number_format($order->tax_amount, 2) }} ₺</td>
                                </tr>
                                @endif
                                @if(($order->shipping_cost ?? 0) > 0)
                                <tr>
                                    <td>Kargo:</td>
                                    <td class="text-end">{{ number_format($order->shipping_cost, 2) }} ₺</td>
                                </tr>
                                @endif
                                @if(($order->discount_amount ?? 0) > 0)
                                <tr>
                                    <td>İndirim:</td>
                                    <td class="text-end text-success">-{{ number_format($order->discount_amount, 2) }} ₺</td>
                                </tr>
                                @endif
                                <tr class="table-primary">
                                    <th>Toplam:</th>
                                    <th class="text-end">{{ number_format($order->total_amount ?? 0, 2) }} {{ $order->currency ?? '₺' }}</th>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Teslimat Adresi -->
            @if($order->shipping_address)
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Teslimat Adresi</h5>
                </div>
                <div class="card-body p-4">
                    <p class="mb-0">
                        {{ $order->shipping_address ?? 'Belirtilmemiş' }}<br>
                        @if(isset($order->shipping_district) || isset($order->shipping_city))
                            {{ (isset($order->shipping_district) ? $order->shipping_district : '') . (isset($order->shipping_district) && isset($order->shipping_city) ? ' / ' : '') . (isset($order->shipping_city) ? $order->shipping_city : '') }}<br>
                        @endif
                        @if(isset($order->shipping_postal_code) && $order->shipping_postal_code)
                            {{ $order->shipping_postal_code }}
                        @endif
                    </p>
                </div>
            </div>
            @endif
        </div>

        <!-- Sağ Panel - Özet Bilgiler -->
        <div class="col-lg-4">
            <!-- Ödeme Bilgileri -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Ödeme Bilgileri</h5>
                </div>
                <div class="card-body p-4">
                    <p class="mb-2">
                        <strong>Ödeme Yöntemi:</strong><br>
                        {{ ucfirst($order->payment_method ?? 'Belirtilmemiş') }}
                    </p>
                    <p class="mb-0">
                        <strong>Ödeme Durumu:</strong><br>
                        @if(($order->payment_status ?? '') === 'paid')
                            <span class="badge bg-success">Ödendi</span>
                        @else
                            <span class="badge bg-warning">Bekliyor</span>
                        @endif
                    </p>
                </div>
            </div>

            <!-- İşlemler -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">İşlemler</h5>
                </div>
                <div class="card-body p-4">
                    @if($order->status === 'delivered')
                        <a href="#" class="btn btn-outline-primary w-100 mb-2">
                            <i class="bi bi-star"></i> Değerlendir
                        </a>
                        <a href="{{ route('customer.reorder', $order->id) }}" class="btn btn-outline-success w-100 mb-2">
                            <i class="bi bi-arrow-repeat"></i> Tekrar Sipariş Ver
                        </a>
                    @endif
                    @if(in_array($order->status, ['pending', 'confirmed', 'processing']))
                        <form action="#" method="POST" class="mb-2">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger w-100" onclick="return confirm('Siparişi iptal etmek istediğinize emin misiniz?')">
                                <i class="bi bi-x-circle"></i> Siparişi İptal Et
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('customer.orders') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-list"></i> Tüm Siparişler
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

