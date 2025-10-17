@extends('layouts.admin')

@section('title', 'Banner Yönetimi')
@section('page-title', 'Banner Yönetimi')
@section('page-subtitle', 'Site bannerlarını yönetin ve takip edin')

@section('content')
<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Toplam Banner</h6>
                        <h3 class="mb-0">{{ $stats['total_banners'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-image display-4"></i>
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
                        <h6 class="card-title">Aktif Banner</h6>
                        <h3 class="mb-0">{{ $stats['active_banners'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-eye display-4"></i>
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
                        <h6 class="card-title">Toplam Tıklama</h6>
                        <h3 class="mb-0">{{ number_format($stats['total_clicks']) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-cursor display-4"></i>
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
                        <h6 class="card-title">Ort. CTR</h6>
                        <h3 class="mb-0">%{{ number_format($stats['avg_ctr'], 1) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-graph-up display-4"></i>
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
                <h5 class="card-title mb-0">Bannerlar</h5>
                <a href="{{ route('admin.banners.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Yeni Banner
                </a>
            </div>
            <div class="card-body">
                @if($banners->count() > 0)
                    <div class="row">
                        @foreach($banners as $banner)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100">
                                <div class="position-relative">
                                    <img src="{{ $banner['image_url'] }}" class="card-img-top" alt="{{ $banner['alt_text'] }}" style="height: 200px; object-fit: cover;">
                                    <div class="position-absolute top-0 end-0 m-2">
                                        @if($banner['status'] === 'active')
                                            <span class="badge bg-success">Aktif</span>
                                        @elseif($banner['status'] === 'scheduled')
                                            <span class="badge bg-warning">Planlandı</span>
                                        @else
                                            <span class="badge bg-secondary">Pasif</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h6 class="card-title">{{ $banner['title'] }}</h6>
                                    <p class="card-text small text-muted">{{ $banner['alt_text'] }}</p>
                                    
                                    <div class="row text-center mb-3">
                                        <div class="col-4">
                                            <div class="border rounded p-2">
                                                <h6 class="mb-0 text-primary">{{ number_format($banner['clicks']) }}</h6>
                                                <small class="text-muted">Tıklama</small>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="border rounded p-2">
                                                <h6 class="mb-0 text-info">{{ number_format($banner['impressions']) }}</h6>
                                                <small class="text-muted">Gösterim</small>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="border rounded p-2">
                                                <h6 class="mb-0 text-success">%{{ number_format($banner['ctr'], 1) }}</h6>
                                                <small class="text-muted">CTR</small>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="small text-muted">
                                        <div class="d-flex justify-content-between">
                                            <span>Pozisyon:</span>
                                            <span>{{ ucfirst(str_replace('_', ' ', $banner['position'])) }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span>Öncelik:</span>
                                            <span>{{ $banner['priority'] }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span>Başlangıç:</span>
                                            <span>{{ $banner['start_date']->format('d.m.Y') }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span>Bitiş:</span>
                                            <span>{{ $banner['end_date']->format('d.m.Y') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <div class="btn-group w-100" role="group">
                                        <a href="{{ route('admin.banners.edit', $banner['id']) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button class="btn btn-outline-info btn-sm" onclick="viewBannerAnalytics({{ $banner['id'] }})">
                                            <i class="bi bi-graph-up"></i>
                                        </button>
                                        <button class="btn btn-outline-{{ $banner['status'] === 'active' ? 'warning' : 'success' }} btn-sm" 
                                                onclick="toggleBannerStatus({{ $banner['id'] }}, '{{ $banner['status'] }}')">
                                            <i class="bi bi-{{ $banner['status'] === 'active' ? 'pause' : 'play' }}"></i>
                                        </button>
                                        <button class="btn btn-outline-danger btn-sm" onclick="deleteBanner({{ $banner['id'] }})">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-image display-1 text-muted"></i>
                        <h5 class="mt-3">Banner bulunmuyor</h5>
                        <p class="text-muted">İlk bannerınızı oluşturmak için yukarıdaki butona tıklayın.</p>
                        <a href="{{ route('admin.banners.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2"></i>Banner Oluştur
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function viewBannerAnalytics(id) {
    alert('Banner analitikleri görüntülenecek. ID: ' + id);
}

function toggleBannerStatus(id, currentStatus) {
    const action = currentStatus === 'active' ? 'durdurmak' : 'aktifleştirmek';
    if (confirm(`Bu bannerı ${action} istediğinizden emin misiniz?`)) {
        fetch(`/admin/banners/${id}/toggle-status`, {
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

function deleteBanner(id) {
    if (confirm('Bu bannerı silmek istediğinizden emin misiniz? Bu işlem geri alınamaz!')) {
        fetch(`/admin/banners/${id}`, {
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
</script>
@endsection

