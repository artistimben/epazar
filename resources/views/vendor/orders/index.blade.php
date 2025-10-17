@extends('vendor.layout')

@section('title', 'Sipariş Yönetimi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">
        <i class="bi bi-cart-check me-2"></i>Sipariş Yönetimi
    </h2>
    <div class="btn-group">
        <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
            <i class="bi bi-download me-1"></i>Dışa Aktar
        </button>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Excel</a></li>
            <li><a class="dropdown-item" href="#">PDF</a></li>
        </ul>
    </div>
</div>

<!-- Order Statistics -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Toplam Sipariş</h6>
                        <h4 class="mb-0">{{ $orders->total() }}</h4>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-cart3 fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Bekleyen</h6>
                        <h4 class="mb-0">{{ $orders->where('status', 'pending')->count() }}</h4>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-clock fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Tamamlanan</h6>
                        <h4 class="mb-0">{{ $orders->where('status', 'completed')->count() }}</h4>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-check-circle fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">İptal Edilen</h6>
                        <h4 class="mb-0">{{ $orders->where('status', 'cancelled')->count() }}</h4>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-x-circle fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('vendor.orders') }}" class="row g-3">
            <div class="col-md-3">
                <label for="search" class="form-label">Sipariş Ara</label>
                <input type="text" class="form-control" id="search" name="search" 
                       value="{{ request('search') }}" placeholder="Sipariş no, müşteri...">
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label">Durum</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Tümü</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Bekleyen</option>
                    <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>İşleniyor</option>
                    <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Kargoda</option>
                    <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Teslim Edildi</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>İptal Edildi</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="date_from" class="form-label">Başlangıç Tarihi</label>
                <input type="date" class="form-control" id="date_from" name="date_from" 
                       value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2">
                <label for="date_to" class="form-label">Bitiş Tarihi</label>
                <input type="date" class="form-control" id="date_to" name="date_to" 
                       value="{{ request('date_to') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i>
                    </button>
                    <a href="{{ route('vendor.orders') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Orders Table -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Siparişler ({{ $orders->total() }} sipariş)</h5>
    </div>
    <div class="card-body p-0">
        @if($orders->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Sipariş No</th>
                            <th>Müşteri</th>
                            <th>Ürünler</th>
                            <th>Tutar</th>
                            <th>Durum</th>
                            <th>Tarih</th>
                            <th width="120">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td>
                                <strong>#{{ $order->order_number ?? $order->id }}</strong>
                            </td>
                            <td>
                                <div>
                                    <strong>{{ $order->customer_name ?? 'Bilinmiyor' }}</strong>
                                    @if(isset($order->customer_email))
                                        <br><small class="text-muted">{{ $order->customer_email }}</small>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div>
                                    <strong>{{ $order->product_name ?? 'Ürün Bulunamadı' }}</strong>
                                    <br><small class="text-muted">Miktar: {{ $order->quantity ?? 1 }}</small>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <strong>{{ number_format($order->item_price * ($order->quantity ?? 1), 0, ',', '.') }} ₺</strong>
                                </div>
                            </td>
                            <td>
                                <span class="badge {{ $order->status == 'pending' ? 'bg-warning' : 
                                                     ($order->status == 'completed' ? 'bg-success' : 
                                                     ($order->status == 'cancelled' ? 'bg-danger' : 'bg-info')) }}">
                                    @switch($order->status)
                                        @case('pending') Bekleyen @break
                                        @case('processing') İşleniyor @break
                                        @case('shipped') Kargoda @break
                                        @case('delivered') Teslim Edildi @break
                                        @case('cancelled') İptal Edildi @break
                                        @default {{ ucfirst($order->status) }}
                                    @endswitch
                                </span>
                            </td>
                            <td>
                                <small>{{ $order->created_at ? $order->created_at->format('d.m.Y H:i') : 'Bilinmiyor' }}</small>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-primary" 
                                            data-bs-toggle="modal" data-bs-target="#orderModal{{ $order->id }}" title="Detay">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    @if($order->status == 'pending')
                                        <button type="button" class="btn btn-outline-success" 
                                                onclick="updateOrderStatus({{ $order->id }}, 'processing')" title="Onayla">
                                            <i class="bi bi-check"></i>
                                        </button>
                                    @endif
                                    @if(in_array($order->status, ['pending', 'processing']))
                                        <button type="button" class="btn btn-outline-danger" 
                                                onclick="updateOrderStatus({{ $order->id }}, 'cancelled')" title="İptal Et">
                                            <i class="bi bi-x"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        <!-- Order Detail Modal -->
                        <div class="modal fade" id="orderModal{{ $order->id }}" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Sipariş Detayı #{{ $order->order_number ?? $order->id }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <h6>Müşteri Bilgileri</h6>
                                                <p><strong>Ad:</strong> {{ $order->customer_name ?? 'Bilinmiyor' }}</p>
                                                @if(isset($order->customer_email))
                                                    <p><strong>E-posta:</strong> {{ $order->customer_email }}</p>
                                                @endif
                                            </div>
                                            <div class="col-md-6">
                                                <h6>Sipariş Bilgileri</h6>
                                                <p><strong>Durum:</strong> 
                                                    <span class="badge {{ $order->status == 'pending' ? 'bg-warning' : 
                                                                         ($order->status == 'completed' ? 'bg-success' : 
                                                                         ($order->status == 'cancelled' ? 'bg-danger' : 'bg-info')) }}">
                                                        @switch($order->status)
                                                            @case('pending') Bekleyen @break
                                                            @case('processing') İşleniyor @break
                                                            @case('shipped') Kargoda @break
                                                            @case('delivered') Teslim Edildi @break
                                                            @case('cancelled') İptal Edildi @break
                                                            @default {{ ucfirst($order->status) }}
                                                        @endswitch
                                                    </span>
                                                </p>
                                                <p><strong>Tarih:</strong> {{ $order->created_at ? $order->created_at->format('d.m.Y H:i') : 'Bilinmiyor' }}</p>
                                            </div>
                                        </div>
                                        <hr>
                                        <h6>Ürün Bilgileri</h6>
                                        <div class="table-responsive">
                                            <table class="table table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>Ürün</th>
                                                        <th>Miktar</th>
                                                        <th>Birim Fiyat</th>
                                                        <th>Toplam</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>{{ $order->product_name ?? 'Ürün Bulunamadı' }}</td>
                                                        <td>{{ $order->quantity ?? 1 }}</td>
                                                        <td>{{ number_format($order->item_price, 0, ',', '.') }} ₺</td>
                                                        <td>{{ number_format($order->item_price * ($order->quantity ?? 1), 0, ',', '.') }} ₺</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kapat</button>
                                        @if($order->status == 'pending')
                                            <button type="button" class="btn btn-success" 
                                                    onclick="updateOrderStatus({{ $order->id }}, 'processing')">
                                                Siparişi Onayla
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="card-footer">
                {{ $orders->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-cart-x text-muted" style="font-size: 4rem;"></i>
                <h4 class="mt-3 text-muted">Henüz sipariş bulunmuyor</h4>
                <p class="text-muted">Müşterileriniz ürünlerinizi satın aldığında siparişler burada görünecek.</p>
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
function updateOrderStatus(orderId, status) {
    if (confirm('Sipariş durumunu güncellemek istediğinizden emin misiniz?')) {
        fetch(`/satici/orders/${orderId}/status`, {
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                status: status
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Hata: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Bir hata oluştu');
        });
    }
}
</script>
@endsection
