@extends('layouts.admin')

@section('title', 'Satıcı Yönetimi')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-0">Satıcı Yönetimi</h2>
            <p class="text-muted mb-0">Satıcıları düzenleyin ve yönetin</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Toplam Satıcı</h6>
                            <h3 class="mb-0">{{ $vendors->total() }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-building fs-1"></i>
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
                            <h6 class="card-title">Aktif Satıcı</h6>
                            <h3 class="mb-0">{{ $vendors->where('status', 'active')->count() }}</h3>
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
                            <h6 class="card-title">Bekleyen Onay</h6>
                            <h3 class="mb-0">0</h3>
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
                            <h6 class="card-title">Premium Satıcı</h6>
                            <h3 class="mb-0">0</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-star fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.vendors') }}">
                <div class="row">
                    <div class="col-md-4">
                        <label class="form-label">Arama</label>
                        <input type="text" name="search" class="form-control" placeholder="İşletme adı, email..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Durum</label>
                        <select name="status" class="form-select">
                            <option value="">Tümü</option>
                            <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Pasif</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Kategori</label>
                        <select name="category" class="form-select">
                            <option value="">Tümü</option>
                            <option value="electronics" {{ request('category') == 'electronics' ? 'selected' : '' }}>Elektronik</option>
                            <option value="fashion" {{ request('category') == 'fashion' ? 'selected' : '' }}>Moda</option>
                            <option value="home" {{ request('category') == 'home' ? 'selected' : '' }}>Ev & Yaşam</option>
                        </select>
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

    <!-- Vendors Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Satıcı Listesi</h5>
            <button type="button" class="btn btn-primary" onclick="addVendor()">
                <i class="bi bi-plus"></i> Yeni Satıcı
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>İşletme</th>
                            <th>İletişim</th>
                            <th>Kategori</th>
                            <th>Kayıt Tarihi</th>
                            <th>Durum</th>
                            <th>İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vendors as $vendor)
                        <tr>
                            <td>{{ $vendor->id }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                        <i class="bi bi-building"></i>
                                    </div>
                                    <div>
                                        <strong>{{ $vendor->business_name ?? 'İşletme Adı Yok' }}</strong>
                                        <br><small class="text-muted">ID: {{ $vendor->id }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <strong>{{ $vendor->business_email ?? '-' }}</strong>
                                    <br><small class="text-muted">{{ $vendor->business_phone ?? '-' }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $vendor->category ?? 'Genel' }}</span>
                            </td>
                            <td>{{ $vendor->created_at ? \Carbon\Carbon::parse($vendor->created_at)->format('d.m.Y H:i') : '-' }}</td>
                            <td>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" 
                                           id="vendorStatus{{ $vendor->id }}" 
                                           {{ $vendor->status == 'active' ? 'checked' : '' }}
                                           onchange="toggleVendorStatus('{{ $vendor->id }}')">
                                    <label class="form-check-label" for="vendorStatus{{ $vendor->id }}">
                                        <span class="badge bg-{{ $vendor->status == 'active' ? 'success' : 'danger' }}">
                                            {{ $vendor->status == 'active' ? 'Aktif' : 'Pasif' }}
                                        </span>
                                    </label>
                                </div>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-outline-primary" 
                                            onclick="viewVendor('{{ $vendor->id }}')" 
                                            title="Görüntüle">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" 
                                            onclick="editVendor('{{ $vendor->id }}')" 
                                            title="Düzenle">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger" 
                                            onclick="deleteVendor('{{ $vendor->id }}')" 
                                            title="Sil">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Satıcı bulunamadı</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($vendors->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $vendors->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- View Vendor Modal -->
<div class="modal fade" id="viewVendorModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Satıcı Detayları</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewVendorContent">
                <div class="text-center">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Yükleniyor...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Vendor Modal -->
<div class="modal fade" id="editVendorModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Satıcı Düzenle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editVendorForm">
                <div class="modal-body">
                    <input type="hidden" id="editVendorId">
                    <div class="mb-3">
                        <label class="form-label">İşletme Adı</label>
                        <input type="text" class="form-control" id="editVendorBusinessName" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">E-posta</label>
                        <input type="email" class="form-control" id="editVendorEmail" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Telefon</label>
                        <input type="text" class="form-control" id="editVendorPhone">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Durum</label>
                        <select class="form-select" id="editVendorStatus" required>
                            <option value="active">Aktif</option>
                            <option value="inactive">Pasif</option>
                        </select>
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

<script>
    // CSRF token setup for AJAX requests
    const csrfToken = '{{ csrf_token() }}';
    
    function viewVendor(id) {
        const modal = new bootstrap.Modal(document.getElementById('viewVendorModal'));
        modal.show();
        
        fetch(`/admin/vendors/${id}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const vendor = data.vendor;
                    document.getElementById('viewVendorContent').innerHTML = `
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table">
                                    <tr><th>ID:</th><td>${vendor.id}</td></tr>
                                    <tr><th>İşletme Adı:</th><td>${vendor.business_name || '-'}</td></tr>
                                    <tr><th>E-posta:</th><td>${vendor.business_email || '-'}</td></tr>
                                    <tr><th>Telefon:</th><td>${vendor.business_phone || '-'}</td></tr>
                                    <tr><th>Durum:</th><td><span class="badge bg-${vendor.status === 'active' ? 'success' : 'danger'}">${vendor.status === 'active' ? 'Aktif' : 'Pasif'}</span></td></tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table">
                                    <tr><th>Kayıt Tarihi:</th><td>${new Date(vendor.created_at).toLocaleString('tr-TR')}</td></tr>
                                    <tr><th>Son Güncelleme:</th><td>${new Date(vendor.updated_at).toLocaleString('tr-TR')}</td></tr>
                                </table>
                            </div>
                        </div>
                    `;
                } else {
                    document.getElementById('viewVendorContent').innerHTML = 
                        '<div class="alert alert-danger">Satıcı bulunamadı</div>';
                }
            })
            .catch(error => {
                document.getElementById('viewVendorContent').innerHTML = 
                    '<div class="alert alert-danger">Hata oluştu</div>';
            });
    }

    function editVendor(id) {
        fetch(`/admin/vendors/${id}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const vendor = data.vendor;
                    document.getElementById('editVendorId').value = vendor.id;
                    document.getElementById('editVendorBusinessName').value = vendor.business_name || '';
                    document.getElementById('editVendorEmail').value = vendor.business_email || '';
                    document.getElementById('editVendorPhone').value = vendor.business_phone || '';
                    document.getElementById('editVendorStatus').value = vendor.status || 'active';
                    
                    const modal = new bootstrap.Modal(document.getElementById('editVendorModal'));
                    modal.show();
                } else {
                    alert('Satıcı bulunamadı');
                }
            })
            .catch(error => {
                alert('Hata oluştu');
            });
    }

    document.getElementById('editVendorForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const id = document.getElementById('editVendorId').value;
        const formData = {
            business_name: document.getElementById('editVendorBusinessName').value,
            business_email: document.getElementById('editVendorEmail').value,
            business_phone: document.getElementById('editVendorPhone').value,
            status: document.getElementById('editVendorStatus').value
        };
        
        fetch(`/admin/vendors/${id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(formData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert(data.error || 'Hata oluştu');
            }
        })
        .catch(error => {
            alert('Güncelleme hatası');
        });
    });

    function deleteVendor(id) {
        if (!confirm('Bu satıcıyı silmek istediğinizden emin misiniz?')) {
            return;
        }
        
        fetch(`/admin/vendors/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert(data.error || 'Silme hatası');
            }
        })
        .catch(error => {
            alert('Silme hatası');
        });
    }

    function toggleVendorStatus(id) {
        fetch(`/admin/vendors/${id}/toggle`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Refresh to show updated status
                location.reload();
            } else {
                alert(data.error || 'Durum güncellenemedi');
                // Revert checkbox
                location.reload();
            }
        })
        .catch(error => {
            alert('Durum güncellenemedi');
            location.reload();
        });
    }

    function addVendor() {
        alert('Yeni satıcı ekleme özelliği yakında eklenecek.');
    }
</script>
@endsection

