@extends('admin.layout')

@section('title', 'İade Detayı #' . $return->return_number)

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3"><i class="bi bi-arrow-return-left"></i> İade #{{ $return->return_number }}</h1>
            <p class="text-muted">Sipariş: #{{ $return->order_number }}</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('admin.returns.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Geri Dön
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <!-- İade Kalemleri -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">İade Edilen Ürünler</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Ürün</th>
                                    <th>Adet</th>
                                    <th>İade Tutarı</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($returnItems as $item)
                                <tr>
                                    <td>{{ $item->product_name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ number_format($item->refund_amount, 2) }} ₺</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- İade Bilgileri -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">İade Detayları</h5>
                </div>
                <div class="card-body">
                    <p><strong>Müşteri:</strong> {{ $return->customer_name }}</p>
                    <p><strong>İade Sebebi:</strong><br>{{ $return->reason }}</p>
                    @if($return->reason_description)
                    <p><strong>Açıklama:</strong><br>{{ $return->reason_description }}</p>
                    @endif
                    @if($return->rejection_reason)
                    <div class="alert alert-danger">
                        <strong>Red Sebebi:</strong><br>{{ $return->rejection_reason }}
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- İşlemler -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">İşlemler</h5>
                </div>
                <div class="card-body">
                    <p><strong>Durum:</strong>
                        @php
                            $statusColors = [
                                'pending' => 'warning',
                                'approved' => 'success',
                                'rejected' => 'danger',
                                'received' => 'info',
                                'refunded' => 'primary',
                            ];
                        @endphp
                        <span class="badge bg-{{ $statusColors[$return->status] ?? 'secondary' }}">
                            {{ ucfirst($return->status) }}
                        </span>
                    </p>

                    @if($return->status === 'pending')
                    <button class="btn btn-success w-100 mb-2" onclick="approveReturn()">
                        <i class="bi bi-check-circle"></i> Onayla
                    </button>
                    <button class="btn btn-danger w-100" onclick="rejectReturn()">
                        <i class="bi bi-x-circle"></i> Reddet
                    </button>
                    @endif

                    @if($return->status === 'approved')
                    <button class="btn btn-info w-100 mb-2" onclick="markAsReceived()">
                        <i class="bi bi-box-arrow-in-down"></i> Ürün Teslim Alındı
                    </button>
                    @endif

                    @if($return->status === 'received')
                    <button class="btn btn-primary w-100" onclick="processRefund()">
                        <i class="bi bi-cash"></i> İade Ödemesi Yap
                    </button>
                    @endif
                </div>
            </div>

            <!-- İade Tutarı -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">İade Tutarı</h5>
                </div>
                <div class="card-body">
                    <h3 class="text-center text-primary">{{ number_format($return->refund_amount, 2) }} ₺</h3>
                    @if($return->refund_method)
                    <p class="text-center"><small>Yöntem: {{ ucfirst($return->refund_method) }}</small></p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function approveReturn() {
    if (!confirm('İade talebini onaylamak istediğinize emin misiniz?')) return;
    
    fetch('{{ route('admin.returns.approve', $return->id) }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('İade talebi onaylandı!');
            window.location.reload();
        } else {
            alert('Hata: ' + (data.message || 'Bir hata oluştu'));
        }
    });
}

function rejectReturn() {
    const reason = prompt('Red sebebini giriniz:');
    if (!reason) return;
    
    fetch('{{ route('admin.returns.reject', $return->id) }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ rejection_reason: reason })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('İade talebi reddedildi!');
            window.location.reload();
        } else {
            alert('Hata: ' + (data.message || 'Bir hata oluştu'));
        }
    });
}

function markAsReceived() {
    if (!confirm('Ürün teslim alındı olarak işaretlensin mi?')) return;
    
    fetch('{{ route('admin.returns.mark-received', $return->id) }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('İade ürünü teslim alındı olarak işaretlendi!');
            window.location.reload();
        } else {
            alert('Hata: ' + (data.message || 'Bir hata oluştu'));
        }
    });
}

function processRefund() {
    if (!confirm('İade ödemesi yapılsın mı?')) return;
    
    fetch('{{ route('admin.returns.process-refund', $return->id) }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('İade ödemesi tamamlandı!');
            window.location.reload();
        } else {
            alert('Hata: ' + (data.message || 'Bir hata oluştu'));
        }
    });
}
</script>
@endsection

