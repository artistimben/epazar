@extends('layouts.admin')

@section('title', 'Komisyon Yönetimi')
@section('page-title', 'Komisyon Yönetimi')
@section('page-subtitle', 'Satıcı komisyonlarını takip edin ve yönetin')

@section('content')
<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Toplam Komisyon</h6>
                        <h3 class="mb-0">₺{{ number_format($totalCommissions, 2) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-calculator display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Bekleyen Komisyon</h6>
                        <h3 class="mb-0">₺{{ number_format($pendingCommissions, 2) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-clock display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Ödenen Komisyon</h6>
                        <h3 class="mb-0">₺{{ number_format($paidCommissions, 2) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-check-circle display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Vendor Commissions -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Satıcı Komisyonları</h5>
                <a href="{{ route('admin.commissions.payments') }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-credit-card me-2"></i>Ödemeler
                </a>
            </div>
            <div class="card-body">
                @if($vendorCommissions->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Satıcı</th>
                                    <th>Toplam Satış</th>
                                    <th>Komisyon Oranı</th>
                                    <th>Toplam Komisyon</th>
                                    <th>Ödenen</th>
                                    <th>Bekleyen</th>
                                    <th>Sipariş</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($vendorCommissions as $commission)
                                <tr>
                                    <td>
                                        <div>
                                            <strong>{{ $commission['vendor_name'] }}</strong>
                                            <br><small class="text-muted">{{ $commission['vendor_email'] }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <strong>₺{{ number_format($commission['total_sales'], 2) }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $commission['commission_rate'] }}%</span>
                                    </td>
                                    <td>
                                        <strong>₺{{ number_format($commission['total_commission'], 2) }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-success">₺{{ number_format($commission['paid_amount'], 2) }}</span>
                                    </td>
                                    <td>
                                        @if($commission['pending_amount'] > 0)
                                            <span class="badge bg-warning">₺{{ number_format($commission['pending_amount'], 2) }}</span>
                                        @else
                                            <span class="badge bg-secondary">₺0.00</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">{{ $commission['order_count'] }} sipariş</span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-outline-primary" 
                                                    onclick="viewVendorDetails({{ $commission['vendor_id'] }})">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            @if($commission['pending_amount'] > 0)
                                                <button class="btn btn-sm btn-outline-success" 
                                                        onclick="processPayment({{ $commission['vendor_id'] }}, '{{ $commission['vendor_name'] }}', {{ $commission['pending_amount'] }})">
                                                    <i class="bi bi-credit-card"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-calculator display-1 text-muted"></i>
                        <h5 class="mt-3">Komisyon verisi bulunmuyor</h5>
                        <p class="text-muted">Satıcıların siparişleri tamamlandıkça komisyonlar burada görünecek.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Recent Payments -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Son Ödemeler</h5>
            </div>
            <div class="card-body">
                @if($recentPayments->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentPayments as $payment)
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <strong>{{ $payment['vendor_name'] }}</strong>
                                <br><small class="text-muted">{{ $payment['method'] }}</small>
                            </div>
                            <div class="text-end">
                                <strong>₺{{ number_format($payment['amount'], 2) }}</strong>
                                <br>
                                @if($payment['status'] === 'completed')
                                    <span class="badge bg-success">Tamamlandı</span>
                                @else
                                    <span class="badge bg-warning">Bekliyor</span>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <div class="text-center mt-3">
                        <a href="{{ route('admin.commissions.payments') }}" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-list me-2"></i>Tüm Ödemeleri Görüntüle
                        </a>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-credit-card display-1 text-muted"></i>
                        <h6 class="mt-3">Henüz ödeme bulunmuyor</h6>
                        <p class="text-muted small">Komisyon ödemeleri burada görünecek.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Komisyon Ödemesi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="paymentForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Satıcı</label>
                        <input type="text" class="form-control" id="vendorName" readonly>
                        <input type="hidden" id="vendorId" name="vendor_id">
                    </div>
                    
                    <div class="mb-3">
                        <label for="amount" class="form-label">Ödeme Tutarı</label>
                        <input type="number" class="form-control" id="amount" name="amount" step="0.01" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="paymentMethod" class="form-label">Ödeme Yöntemi</label>
                        <select class="form-select" id="paymentMethod" name="payment_method" required>
                            <option value="">Ödeme yöntemi seçin</option>
                            <option value="bank_transfer">Banka Transferi</option>
                            <option value="papara">Papara</option>
                            <option value="paypal">PayPal</option>
                            <option value="other">Diğer</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notlar (Opsiyonel)</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Ödeme ile ilgili notlar..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-primary">Ödemeyi İşle</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Vendor Details Modal -->
<div class="modal fade" id="vendorDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Satıcı Detayları</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="vendorDetailsContent">
                <div class="text-center">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Yükleniyor...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function viewVendorDetails(vendorId) {
    const modal = new bootstrap.Modal(document.getElementById('vendorDetailsModal'));
    modal.show();
    
    fetch(`/admin/commissions/vendor/${vendorId}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('vendorDetailsContent').innerHTML = `
                <div class="row">
                    <div class="col-md-6">
                        <h6>Satıcı Bilgileri</h6>
                        <p><strong>Firma:</strong> ${data.vendor.company_name}</p>
                        <p><strong>E-posta:</strong> ${data.vendor.user.email}</p>
                        <p><strong>Telefon:</strong> ${data.vendor.phone || 'N/A'}</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Komisyon Bilgileri</h6>
                        <p><strong>Toplam Satış:</strong> ₺${data.total_sales.toLocaleString('tr-TR', {minimumFractionDigits: 2})}</p>
                        <p><strong>Komisyon Oranı:</strong> %${data.commission_rate}</p>
                        <p><strong>Toplam Komisyon:</strong> ₺${data.total_commission.toLocaleString('tr-TR', {minimumFractionDigits: 2})}</p>
                        <p><strong>Ödenen:</strong> ₺${data.paid_amount.toLocaleString('tr-TR', {minimumFractionDigits: 2})}</p>
                        <p><strong>Bekleyen:</strong> ₺${data.pending_amount.toLocaleString('tr-TR', {minimumFractionDigits: 2})}</p>
                    </div>
                </div>
                <hr>
                <h6>Son Siparişler</h6>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Sipariş ID</th>
                                <th>Tutar</th>
                                <th>Tarih</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${data.recent_orders.map(order => `
                                <tr>
                                    <td>#${order.id}</td>
                                    <td>₺${order.total_amount.toLocaleString('tr-TR', {minimumFractionDigits: 2})}</td>
                                    <td>${new Date(order.updated_at).toLocaleDateString('tr-TR')}</td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>
            `;
        })
        .catch(error => {
            document.getElementById('vendorDetailsContent').innerHTML = `
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Satıcı bilgileri yüklenirken bir hata oluştu.
                </div>
            `;
        });
}

function processPayment(vendorId, vendorName, pendingAmount) {
    document.getElementById('vendorId').value = vendorId;
    document.getElementById('vendorName').value = vendorName;
    document.getElementById('amount').value = pendingAmount;
    
    const modal = new bootstrap.Modal(document.getElementById('paymentModal'));
    modal.show();
}

document.getElementById('paymentForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('/admin/commissions/process-payment', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            vendor_id: formData.get('vendor_id'),
            amount: formData.get('amount'),
            payment_method: formData.get('payment_method'),
            notes: formData.get('notes')
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Ödeme başarıyla işlendi! İşlem ID: ' + data.data.transaction_id);
            location.reload();
        } else {
            alert('Hata: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Bir hata oluştu');
    });
});
</script>
@endsection

