@extends('layouts.admin')

@section('title', 'Sipariş Yönetimi')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-0">Sipariş Yönetimi</h2>
            <p class="text-muted mb-0">Siparişleri takip edin ve yönetin</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Toplam Sipariş</h6>
                            <h3 class="mb-0">{{ $orders->total() }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-cart fs-1"></i>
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
                            <h3 class="mb-0">{{ $orders->where('status', 'completed')->count() }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-check-circle fs-1"></i>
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
                            <h3 class="mb-0">{{ $orders->where('status', 'pending')->count() }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-clock fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Kargoda</h6>
                            <h3 class="mb-0">{{ $orders->where('status', 'shipped')->count() }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-truck fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.orders') }}">
                <div class="row">
                    <div class="col-md-3">
                        <label class="form-label">Arama</label>
                        <input type="text" name="search" class="form-control" placeholder="Sipariş no, müşteri..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Durum</label>
                        <select name="status" class="form-select">
                            <option value="">Tümü</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Bekleyen</option>
                            <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>İşleniyor</option>
                            <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Kargoda</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Tamamlandı</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>İptal</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Tarih</label>
                        <input type="date" name="date" class="form-control" value="{{ request('date') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tutar Aralığı</label>
                        <div class="input-group">
                            <input type="number" name="min_amount" class="form-control" placeholder="Min" value="{{ request('min_amount') }}">
                            <input type="number" name="max_amount" class="form-control" placeholder="Max" value="{{ request('max_amount') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search"></i> Filtrele
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Sipariş Listesi</h5>
            <div class="btn-group">
                <button type="button" class="btn btn-outline-primary" onclick="exportOrders()">
                    <i class="bi bi-download"></i> Dışa Aktar
                </button>
                <button type="button" class="btn btn-primary" onclick="addOrder()">
                    <i class="bi bi-plus"></i> Yeni Sipariş
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Sipariş No</th>
                            <th>Müşteri</th>
                            <th>Tutar</th>
                            <th>Durum</th>
                            <th>Tarih</th>
                            <th>Kargo</th>
                            <th>İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td>
                                <strong>#{{ $order->id }}</strong>
                                @if($order->order_number)
                                    <br><small class="text-muted">{{ $order->order_number }}</small>
                                @endif
                            </td>
                            <td>
                                <div>
                                    <strong>{{ $order->customer_name ?? 'Müşteri Adı Yok' }}</strong>
                                    <br><small class="text-muted">{{ $order->customer_email ?? $order->email ?? '-' }}</small>
                                </div>
                            </td>
                            <td>
                                <strong>₺{{ number_format($order->total_amount ?? $order->total ?? 0, 2) }}</strong>
                                @if($order->items_count ?? false)
                                    <br><small class="text-muted">{{ $order->items_count }} ürün</small>
                                @endif
                            </td>
                            <td>
                                @php
                                    $statusClass = match($order->status ?? 'pending') {
                                        'completed' => 'success',
                                        'processing' => 'primary',
                                        'shipped' => 'info',
                                        'cancelled' => 'danger',
                                        default => 'warning'
                                    };
                                    $statusText = match($order->status ?? 'pending') {
                                        'completed' => 'Tamamlandı',
                                        'processing' => 'İşleniyor',
                                        'shipped' => 'Kargoda',
                                        'cancelled' => 'İptal',
                                        default => 'Bekleyen'
                                    };
                                @endphp
                                <span class="badge bg-{{ $statusClass }}">{{ $statusText }}</span>
                            </td>
                            <td>
                                @if($order->created_at)
                                    @if(is_object($order->created_at))
                                        {{ $order->created_at->format('d.m.Y H:i') }}
                                    @else
                                        {{ \Carbon\Carbon::parse($order->created_at)->format('d.m.Y H:i') }}
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($order->shipping_method ?? false)
                                    <small class="text-muted">{{ $order->shipping_method }}</small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="viewOrder({{ $order->id }})">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="editOrder({{ $order->id }})">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-success" onclick="updateOrderStatus({{ $order->id }})">
                                        <i class="bi bi-arrow-up"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Sipariş bulunamadı</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($orders->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $orders->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    function viewOrder(id) {
        alert('Sipariş detayları yakında eklenecek. ID: ' + id);
    }

    function editOrder(id) {
        alert('Sipariş düzenleme yakında eklenecek. ID: ' + id);
    }

    function updateOrderStatus(id) {
        alert('Sipariş durumu güncelleme yakında eklenecek. ID: ' + id);
    }

    function addOrder() {
        alert('Yeni sipariş ekleme yakında eklenecek.');
    }

    function exportOrders() {
        alert('Sipariş dışa aktarma yakında eklenecek.');
    }
</script>
@endsection

