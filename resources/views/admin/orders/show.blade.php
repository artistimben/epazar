@extends('admin.layout')

@section('title', 'Sipariş Detayı #' . $order->order_number)

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3"><i class="bi bi-cart"></i> Sipariş #{{ $order->order_number }}</h1>
            <p class="text-muted">{{ \Carbon\Carbon::parse($order->created_at)->format('d.m.Y H:i') }}</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Geri Dön
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Sol Panel -->
        <div class="col-md-8">
            <!-- Sipariş Kalemleri -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Sipariş Kalemleri</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Ürün</th>
                                    <th>Fiyat</th>
                                    <th>Adet</th>
                                    <th>Toplam</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orderItems as $item)
                                <tr>
                                    <td>
                                        <strong>{{ $item->product_name }}</strong>
                                        @if($item->product_sku)
                                        <br><small class="text-muted">SKU: {{ $item->product_sku }}</small>
                                        @endif
                                    </td>
                                    <td>{{ number_format($item->unit_price ?? $item->price ?? 0, 2) }} ₺</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td><strong>{{ number_format($item->total_price ?? $item->total ?? 0, 2) }} ₺</strong></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6 offset-md-6">
                            <table class="table table-sm">
                                <tr>
                                    <td>Ara Toplam:</td>
                                    <td class="text-end">{{ number_format($order->subtotal, 2) }} ₺</td>
                                </tr>
                                <tr>
                                    <td>KDV:</td>
                                    <td class="text-end">{{ number_format($order->tax_amount, 2) }} ₺</td>
                                </tr>
                                <tr>
                                    <td>Kargo:</td>
                                    <td class="text-end">{{ number_format($order->shipping_cost, 2) }} ₺</td>
                                </tr>
                                @if($order->discount_amount > 0)
                                <tr>
                                    <td>İndirim:</td>
                                    <td class="text-end text-success">-{{ number_format($order->discount_amount, 2) }} ₺</td>
                                </tr>
                                @endif
                                <tr class="table-primary">
                                    <th>Toplam:</th>
                                    <th class="text-end">{{ number_format($order->total_amount, 2) }} {{ $order->currency }}</th>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Müşteri Bilgileri -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Müşteri Bilgileri</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Ad Soyad:</strong> {{ $order->customer_name }}</p>
                            <p><strong>E-posta:</strong> {{ $order->customer_email }}</p>
                            <p><strong>Telefon:</strong> {{ $order->customer_phone }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Teslimat Adresi:</strong><br>
                            {{ $order->shipping_address ?? 'Belirtilmemiş' }}<br>
                            @if(isset($order->shipping_district) || isset($order->shipping_city))
                                {{ ($order->shipping_district ?? '') . ($order->shipping_district && $order->shipping_city ? ' / ' : '') . ($order->shipping_city ?? '') }}
                            @endif
                            @if(isset($order->shipping_postal_code))
                                <br>{{ $order->shipping_postal_code }}
                            @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sağ Panel -->
        <div class="col-md-4">
            <!-- Durum Güncelleme -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Sipariş Durumu</h5>
                </div>
                <div class="card-body">
                    <form id="updateStatusForm">
                        <div class="mb-3">
                            <label class="form-label">Durum</label>
                            <select class="form-select" name="status" id="orderStatus">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Beklemede</option>
                                <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Onaylandı</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Hazırlanıyor</option>
                                <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Kargoda</option>
                                <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Teslim Edildi</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>İptal</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kargo Firması</label>
                            <input type="text" class="form-control" name="shipping_company" value="{{ $order->shipping_company ?? '' }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Takip Numarası</label>
                            <input type="text" class="form-control" name="tracking_number" value="{{ $order->tracking_number ?? '' }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Admin Notu</label>
                            <textarea class="form-control" name="admin_note" rows="3">{{ $order->admin_note ?? '' }}</textarea>
                        </div>

                        <button type="button" class="btn btn-primary w-100" onclick="updateOrderStatus()">
                            <i class="bi bi-check-circle"></i> Durumu Güncelle
                        </button>
                    </form>
                </div>
            </div>

            <!-- Ödeme Bilgileri -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Ödeme Bilgileri</h5>
                </div>
                <div class="card-body">
                    <p><strong>Ödeme Yöntemi:</strong> {{ ucfirst($order->payment_method) }}</p>
                    <p><strong>Ödeme Durumu:</strong>
                        @if($order->payment_status === 'paid')
                            <span class="badge bg-success">Ödendi</span>
                        @else
                            <span class="badge bg-warning">Bekliyor</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updateOrderStatus() {
    const formData = new FormData(document.getElementById('updateStatusForm'));
    
    fetch('{{ route('admin.orders.update-status', $order->id) }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Sipariş durumu güncellendi!');
            window.location.reload();
        } else {
            alert('Hata: ' + (data.message || 'Bir hata oluştu'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('İşlem sırasında bir hata oluştu.');
    });
}
</script>
@endsection

