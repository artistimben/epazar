@extends('layouts.admin')

@section('title', 'Ödeme Yöntemleri')
@section('page-title', 'Ödeme Yöntemleri')
@section('page-subtitle', 'Ödeme yöntemlerini yönetin ve yapılandırın')

@section('content')
<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Toplam İşlem</h6>
                        <h3 class="mb-0">{{ number_format($totalTransactions) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-credit-card display-4"></i>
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
                        <h6 class="card-title">Toplam Tutar</h6>
                        <h3 class="mb-0">₺{{ number_format($totalAmount, 2) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-cash-stack display-4"></i>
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
                        <h6 class="card-title">Aktif Yöntem</h6>
                        <h3 class="mb-0">{{ $activeMethods }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-check-circle display-4"></i>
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
                        <h6 class="card-title">Pasif Yöntem</h6>
                        <h3 class="mb-0">{{ $inactiveMethods }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-pause-circle display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Ödeme Yöntemleri</h5>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPaymentMethodModal">
                    <i class="bi bi-plus-circle me-2"></i>Yeni Ödeme Yöntemi
                </button>
            </div>
            <div class="card-body">
                @if($paymentMethods->count() > 0)
                    <div class="row">
                        @foreach($paymentMethods as $method)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <i class="bi {{ $method['icon'] }} fs-3 text-{{ $method['color'] }} me-3"></i>
                                        <div>
                                            <h6 class="card-title mb-0">{{ $method['name'] }}</h6>
                                            <small class="text-muted">{{ $method['provider'] }}</small>
                                        </div>
                                    </div>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="#" onclick="editPaymentMethod({{ $method['id'] }})">
                                                <i class="bi bi-pencil me-2"></i>Düzenle
                                            </a></li>
                                            <li><a class="dropdown-item" href="#" onclick="togglePaymentMethodStatus({{ $method['id'] }})">
                                                <i class="bi bi-{{ $method['status'] === 'active' ? 'pause' : 'play' }} me-2"></i>
                                                {{ $method['status'] === 'active' ? 'Pasif Yap' : 'Aktif Yap' }}
                                            </a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><a class="dropdown-item text-danger" href="#" onclick="deletePaymentMethod({{ $method['id'] }})">
                                                <i class="bi bi-trash me-2"></i>Sil
                                            </a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted">Durum:</span>
                                            @if($method['status'] === 'active')
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-secondary">Pasif</span>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted">Komisyon:</span>
                                            <strong>%{{ $method['commission_rate'] }}</strong>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted">Min. Tutar:</span>
                                            <strong>₺{{ number_format($method['min_amount'], 2) }}</strong>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted">Max. Tutar:</span>
                                            <strong>₺{{ number_format($method['max_amount'], 2) }}</strong>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted">İşlem Sayısı:</span>
                                            <strong>{{ number_format($method['transactions_count']) }}</strong>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted">Toplam Tutar:</span>
                                            <strong>₺{{ number_format($method['total_amount'], 2) }}</strong>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <small class="text-muted">{{ $method['description'] }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-credit-card display-1 text-muted"></i>
                        <h5 class="mt-3">Ödeme yöntemi bulunmuyor</h5>
                        <p class="text-muted">İlk ödeme yönteminizi eklemek için yukarıdaki butona tıklayın.</p>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPaymentMethodModal">
                            <i class="bi bi-plus-circle me-2"></i>Ödeme Yöntemi Ekle
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Add Payment Method Modal -->
<div class="modal fade" id="addPaymentMethodModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Yeni Ödeme Yöntemi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addPaymentMethodForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">Ödeme Yöntemi Adı</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="provider" class="form-label">Sağlayıcı</label>
                                <input type="text" class="form-control" id="provider" name="provider" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="type" class="form-label">Tür</label>
                                <select class="form-select" id="type" name="type" required>
                                    <option value="">Tür seçin</option>
                                    <option value="card">Kredi Kartı</option>
                                    <option value="debit">Banka Kartı</option>
                                    <option value="transfer">Havale/EFT</option>
                                    <option value="digital">Dijital Cüzdan</option>
                                    <option value="international">Uluslararası</option>
                                    <option value="cash">Nakit</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="commission_rate" class="form-label">Komisyon Oranı (%)</label>
                                <input type="number" class="form-control" id="commission_rate" name="commission_rate" step="0.01" min="0" max="100" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="min_amount" class="form-label">Minimum Tutar</label>
                                <input type="number" class="form-control" id="min_amount" name="min_amount" step="0.01" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="max_amount" class="form-label">Maksimum Tutar</label>
                                <input type="number" class="form-control" id="max_amount" name="max_amount" step="0.01" min="1" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Açıklama</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-primary">Kaydet</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Payment Method Modal -->
<div class="modal fade" id="editPaymentMethodModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ödeme Yöntemi Düzenle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editPaymentMethodForm">
                <div class="modal-body">
                    <input type="hidden" id="edit_id" name="id">
                    <!-- Same form fields as add modal -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_name" class="form-label">Ödeme Yöntemi Adı</label>
                                <input type="text" class="form-control" id="edit_name" name="name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_provider" class="form-label">Sağlayıcı</label>
                                <input type="text" class="form-control" id="edit_provider" name="provider" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_type" class="form-label">Tür</label>
                                <select class="form-select" id="edit_type" name="type" required>
                                    <option value="">Tür seçin</option>
                                    <option value="card">Kredi Kartı</option>
                                    <option value="debit">Banka Kartı</option>
                                    <option value="transfer">Havale/EFT</option>
                                    <option value="digital">Dijital Cüzdan</option>
                                    <option value="international">Uluslararası</option>
                                    <option value="cash">Nakit</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_status" class="form-label">Durum</label>
                                <select class="form-select" id="edit_status" name="status" required>
                                    <option value="active">Aktif</option>
                                    <option value="inactive">Pasif</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_commission_rate" class="form-label">Komisyon Oranı (%)</label>
                                <input type="number" class="form-control" id="edit_commission_rate" name="commission_rate" step="0.01" min="0" max="100" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_min_amount" class="form-label">Minimum Tutar</label>
                                <input type="number" class="form-control" id="edit_min_amount" name="min_amount" step="0.01" min="0" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_max_amount" class="form-label">Maksimum Tutar</label>
                                <input type="number" class="form-control" id="edit_max_amount" name="max_amount" step="0.01" min="1" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_description" class="form-label">Açıklama</label>
                                <textarea class="form-control" id="edit_description" name="description" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-primary">Güncelle</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function editPaymentMethod(id) {
    // Gerçek uygulamada AJAX ile veri yüklenir
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = 'Test Ödeme Yöntemi';
    document.getElementById('edit_provider').value = 'Test Provider';
    document.getElementById('edit_type').value = 'card';
    document.getElementById('edit_status').value = 'active';
    document.getElementById('edit_commission_rate').value = '2.9';
    document.getElementById('edit_min_amount').value = '1';
    document.getElementById('edit_max_amount').value = '50000';
    document.getElementById('edit_description').value = 'Test açıklama';
    
    const modal = new bootstrap.Modal(document.getElementById('editPaymentMethodModal'));
    modal.show();
}

function togglePaymentMethodStatus(id) {
    if (confirm('Bu ödeme yönteminin durumunu değiştirmek istediğinizden emin misiniz?')) {
        fetch(`/admin/payment-methods/${id}/toggle-status`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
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

function deletePaymentMethod(id) {
    if (confirm('Bu ödeme yöntemini silmek istediğinizden emin misiniz? Bu işlem geri alınamaz!')) {
        fetch(`/admin/payment-methods/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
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

document.getElementById('addPaymentMethodForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('/admin/payment-methods', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            name: formData.get('name'),
            type: formData.get('type'),
            provider: formData.get('provider'),
            commission_rate: formData.get('commission_rate'),
            min_amount: formData.get('min_amount'),
            max_amount: formData.get('max_amount'),
            description: formData.get('description')
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Ödeme yöntemi başarıyla eklendi!');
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

document.getElementById('editPaymentMethodForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const id = formData.get('id');
    
    fetch(`/admin/payment-methods/${id}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            name: formData.get('name'),
            type: formData.get('type'),
            provider: formData.get('provider'),
            status: formData.get('status'),
            commission_rate: formData.get('commission_rate'),
            min_amount: formData.get('min_amount'),
            max_amount: formData.get('max_amount'),
            description: formData.get('description')
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Ödeme yöntemi başarıyla güncellendi!');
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

