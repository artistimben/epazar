@extends('layouts.admin')

@section('title', 'Komisyon Ödemeleri')
@section('page-title', 'Komisyon Ödemeleri')
@section('page-subtitle', 'Tüm komisyon ödemelerini takip edin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Ödeme Geçmişi</h5>
                <div class="btn-group">
                    <button class="btn btn-outline-success" onclick="bulkPayment()">
                        <i class="bi bi-credit-card me-2"></i>Toplu Ödeme
                    </button>
                    <button class="btn btn-outline-primary" onclick="exportPayments()">
                        <i class="bi bi-download me-2"></i>Dışa Aktar
                    </button>
                    <a href="{{ route('admin.commissions.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Komisyonlara Dön
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($payments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>İşlem ID</th>
                                    <th>Satıcı</th>
                                    <th>Tutar</th>
                                    <th>Komisyon Oranı</th>
                                    <th>Ödeme Yöntemi</th>
                                    <th>Durum</th>
                                    <th>Ödeme Tarihi</th>
                                    <th>Notlar</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($payments as $payment)
                                <tr>
                                    <td>
                                        <strong>{{ $payment['transaction_id'] }}</strong>
                                        <br><small class="text-muted">#{{ $payment['id'] }}</small>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $payment['vendor_name'] }}</strong>
                                            <br><small class="text-muted">{{ $payment['vendor_email'] }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <strong>₺{{ number_format($payment['amount'], 2) }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $payment['commission_rate'] }}%</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $payment['method'])) }}</span>
                                    </td>
                                    <td>
                                        @if($payment['status'] === 'completed')
                                            <span class="badge bg-success">Tamamlandı</span>
                                        @elseif($payment['status'] === 'pending')
                                            <span class="badge bg-warning">Bekliyor</span>
                                        @elseif($payment['status'] === 'failed')
                                            <span class="badge bg-danger">Başarısız</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($payment['status']) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($payment['payment_date'])
                                            {{ $payment['payment_date']->format('d.m.Y H:i') }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($payment['notes'])
                                            <span class="text-muted" title="{{ $payment['notes'] }}">
                                                {{ Str::limit($payment['notes'], 30) }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-outline-primary" 
                                                    onclick="viewPaymentDetails({{ $payment['id'] }})">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            @if($payment['status'] === 'pending')
                                                <button class="btn btn-sm btn-outline-success" 
                                                        onclick="approvePayment({{ $payment['id'] }})">
                                                    <i class="bi bi-check"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger" 
                                                        onclick="rejectPayment({{ $payment['id'] }})">
                                                    <i class="bi bi-x"></i>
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
                        <i class="bi bi-credit-card display-1 text-muted"></i>
                        <h5 class="mt-3">Ödeme bulunmuyor</h5>
                        <p class="text-muted">Komisyon ödemeleri burada listelenecek.</p>
                        <a href="{{ route('admin.commissions.index') }}" class="btn btn-primary">
                            <i class="bi bi-arrow-left me-2"></i>Komisyonlara Dön
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Payment Details Modal -->
<div class="modal fade" id="paymentDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ödeme Detayları</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="paymentDetailsContent">
                <div class="text-center">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Yükleniyor...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Payment Modal -->
<div class="modal fade" id="bulkPaymentModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Toplu Komisyon Ödemesi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="bulkPaymentForm">
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        Bekleyen komisyonu olan tüm satıcılara toplu ödeme yapabilirsiniz.
                    </div>
                    
                    <div class="mb-3">
                        <label for="bulkPaymentMethod" class="form-label">Ödeme Yöntemi</label>
                        <select class="form-select" id="bulkPaymentMethod" name="payment_method" required>
                            <option value="">Ödeme yöntemi seçin</option>
                            <option value="bank_transfer">Banka Transferi</option>
                            <option value="papara">Papara</option>
                            <option value="paypal">PayPal</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="bulkNotes" class="form-label">Genel Notlar</label>
                        <textarea class="form-control" id="bulkNotes" name="notes" rows="3" placeholder="Toplu ödeme ile ilgili notlar..."></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Ödeme Yapılacak Satıcılar</label>
                        <div class="border rounded p-3" style="max-height: 200px; overflow-y: auto;">
                            <div id="vendorsList">
                                <!-- AJAX ile yüklenecek -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-primary">Toplu Ödeme Yap</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function viewPaymentDetails(paymentId) {
    const modal = new bootstrap.Modal(document.getElementById('paymentDetailsModal'));
    modal.show();
    
    // Gerçek uygulamada AJAX ile detaylar yüklenir
    document.getElementById('paymentDetailsContent').innerHTML = `
        <div class="row">
            <div class="col-md-6">
                <h6>Ödeme Bilgileri</h6>
                <p><strong>İşlem ID:</strong> TXN-${String(paymentId).padStart(6, '0')}</p>
                <p><strong>Tutar:</strong> ₺${(Math.random() * 2000 + 500).toFixed(2)}</p>
                <p><strong>Yöntem:</strong> Banka Transferi</p>
                <p><strong>Durum:</strong> Tamamlandı</p>
            </div>
            <div class="col-md-6">
                <h6>Satıcı Bilgileri</h6>
                <p><strong>Firma:</strong> Test Vendor ${paymentId}</p>
                <p><strong>E-posta:</strong> vendor${paymentId}@test.com</p>
                <p><strong>Ödeme Tarihi:</strong> ${new Date().toLocaleDateString('tr-TR')}</p>
                <p><strong>Notlar:</strong> Komisyon ödemesi</p>
            </div>
        </div>
    `;
}

function approvePayment(paymentId) {
    if (confirm('Bu ödemeyi onaylamak istediğinizden emin misiniz?')) {
        alert('Ödeme onaylandı! (Demo)');
        location.reload();
    }
}

function rejectPayment(paymentId) {
    if (confirm('Bu ödemeyi reddetmek istediğinizden emin misiniz?')) {
        alert('Ödeme reddedildi! (Demo)');
        location.reload();
    }
}

function bulkPayment() {
    const modal = new bootstrap.Modal(document.getElementById('bulkPaymentModal'));
    modal.show();
    
    // Gerçek uygulamada AJAX ile bekleyen komisyonlar yüklenir
    document.getElementById('vendorsList').innerHTML = `
        <div class="form-check">
            <input class="form-check-input" type="checkbox" value="1" id="vendor1" checked>
            <label class="form-check-label" for="vendor1">
                Test Vendor 1 - ₺250.50 (Bekleyen)
            </label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" value="2" id="vendor2" checked>
            <label class="form-check-label" for="vendor2">
                Test Vendor 2 - ₺180.75 (Bekleyen)
            </label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" value="3" id="vendor3">
            <label class="form-check-label" for="vendor3">
                Test Vendor 3 - ₺420.00 (Bekleyen)
            </label>
        </div>
    `;
}

function exportPayments() {
    alert('Ödeme listesi Excel formatında dışa aktarılacak...');
}

document.getElementById('bulkPaymentForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const selectedVendors = Array.from(document.querySelectorAll('#vendorsList input[type="checkbox"]:checked'))
        .map(cb => cb.value);
    
    if (selectedVendors.length === 0) {
        alert('Lütfen en az bir satıcı seçin!');
        return;
    }
    
    const formData = new FormData(this);
    
    // Gerçek uygulamada AJAX ile toplu ödeme işlenir
    alert(`${selectedVendors.length} satıcıya toplu ödeme başlatılıyor...`);
    
    setTimeout(() => {
        alert('Toplu ödeme başarıyla tamamlandı!');
        location.reload();
    }, 2000);
});
</script>
@endsection

