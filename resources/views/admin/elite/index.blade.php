@extends('layouts.admin')

@section('title', 'Elite Üyelik Yönetimi')
@section('page-title', 'Elite Üyelik')
@section('page-description', 'Elite üyelik sistemini yönetin')

@section('content')
<div class="container-fluid">
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-left-primary">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Toplam Üye</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_members'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-success">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Aktif</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['active'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-info">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Beklemede</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['pending'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-warning">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Süresi Dolmuş</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['expired'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="btn-group">
                <a href="{{ route('admin.elite.members') }}" class="btn btn-primary">
                    <i class="bi bi-people me-1"></i>Tüm Üyeler
                </a>
                <a href="{{ route('admin.elite.settings') }}" class="btn btn-success">
                    <i class="bi bi-gear me-1"></i>Ayarlar
                </a>
                <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#grantMembershipModal">
                    <i class="bi bi-award me-1"></i>Üyelik Ver
                </button>
            </div>
        </div>
    </div>

    <!-- Elite Benefits Card -->
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Elite Üyelik Avantajları</h6>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            <strong>Özel İndirimler:</strong> Tüm ürünlerde ekstra %10 indirim
                        </li>
                        <li class="list-group-item">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            <strong>Ücretsiz Kargo:</strong> Tüm siparişlerde ücretsiz kargo
                        </li>
                        <li class="list-group-item">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            <strong>Öncelikli Destek:</strong> 7/24 öncelikli müşteri desteği
                        </li>
                        <li class="list-group-item">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            <strong>Erken Erişim:</strong> Yeni ürün ve kampanyalara erken erişim
                        </li>
                        <li class="list-group-item">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            <strong>Ekstra Puanlar:</strong> Her alışverişte 2x puan kazancı
                        </li>
                        <li class="list-group-item">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            <strong>Özel Hediyeler:</strong> Doğum günü ve yıldönümü hediyeleri
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Üyelik İstatistikleri</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Aktif Üyeler</span>
                            <span class="text-success font-weight-bold">{{ $stats['active'] }}</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-success" role="progressbar" 
                                 style="width: {{ $stats['total_members'] > 0 ? ($stats['active'] / $stats['total_members']) * 100 : 0 }}%">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Beklemede</span>
                            <span class="text-info font-weight-bold">{{ $stats['pending'] }}</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-info" role="progressbar" 
                                 style="width: {{ $stats['total_members'] > 0 ? ($stats['pending'] / $stats['total_members']) * 100 : 0 }}%">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Süresi Dolmuş</span>
                            <span class="text-warning font-weight-bold">{{ $stats['expired'] }}</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-warning" role="progressbar" 
                                 style="width: {{ $stats['total_members'] > 0 ? ($stats['expired'] / $stats['total_members']) * 100 : 0 }}%">
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="text-center">
                        <h4 class="text-primary">{{ $stats['total_members'] }}</h4>
                        <p class="text-muted">Toplam Elite Üye</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Grant Membership Modal -->
<div class="modal fade" id="grantMembershipModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Elite Üyelik Ver</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="grantMembershipForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kullanıcı ID</label>
                        <input type="number" class="form-control" name="user_id" required>
                        <small class="form-text text-muted">Kullanıcı ID'sini girin</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Başlangıç Tarihi</label>
                        <input type="date" class="form-control" name="starts_at" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Bitiş Tarihi</label>
                        <input type="date" class="form-control" name="expires_at" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notlar (Opsiyonel)</label>
                        <textarea class="form-control" name="notes" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-primary">Üyelik Ver</button>
                </div>
            </form>
        </div>
    </div>
</div>

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Grant membership form
    document.getElementById('grantMembershipForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const userId = formData.get('user_id');
        
        fetch(`/admin/elite/grant/${userId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert('Hata: ' + data.error);
            }
        })
        .catch(error => alert('Bir hata oluştu'));
    });
});
</script>
@endsection
@endsection

<style>
.border-left-primary { border-left: 0.25rem solid #4e73df !important; }
.border-left-success { border-left: 0.25rem solid #1cc88a !important; }
.border-left-info { border-left: 0.25rem solid #36b9cc !important; }
.border-left-warning { border-left: 0.25rem solid #f6c23e !important; }
.text-xs { font-size: 0.7rem; }
.text-gray-800 { color: #5a5c69 !important; }
</style>

