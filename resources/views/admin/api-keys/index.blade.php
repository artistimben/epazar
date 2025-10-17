@extends('layouts.admin')

@section('title', 'API Yönetimi')
@section('page-title', 'API Yönetimi')
@section('page-subtitle', 'API anahtarları ve kullanım istatistikleri')

@section('content')
<!-- API Statistics -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Toplam API Anahtarı</h6>
                        <h3 class="mb-0">{{ $apiStats['total_keys'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-key display-4"></i>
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
                        <h6 class="card-title">Aktif Anahtarlar</h6>
                        <h3 class="mb-0">{{ $apiStats['active_keys'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-check-circle display-4"></i>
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
                        <h6 class="card-title">Toplam İstek</h6>
                        <h3 class="mb-0">{{ number_format($apiStats['total_requests']) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-arrow-up-circle display-4"></i>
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
                        <h6 class="card-title">Başarı Oranı</h6>
                        <h3 class="mb-0">%{{ $apiStats['success_rate'] }}</h3>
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
                <h5 class="card-title mb-0">API Anahtarları</h5>
                <a href="{{ route('admin.api-keys.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Yeni API Anahtarı
                </a>
            </div>
            <div class="card-body">
                @if($apiKeys->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Anahtar Adı</th>
                                    <th>Anahtar</th>
                                    <th>Kullanıcı</th>
                                    <th>Durum</th>
                                    <th>İzinler</th>
                                    <th>Son Kullanım</th>
                                    <th>Kullanım</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($apiKeys as $key)
                                <tr>
                                    <td>
                                        <div>
                                            <strong>{{ $key['name'] }}</strong>
                                            <br><small class="text-muted">{{ $key['description'] }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <code class="small">{{ $key['key_preview'] }}</code>
                                        <br><button class="btn btn-sm btn-outline-secondary" onclick="copyApiKey('{{ $key['key'] }}')">
                                            <i class="bi bi-copy"></i>
                                        </button>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $key['user_name'] }}</strong>
                                            <br><small class="text-muted">ID: {{ $key['user_id'] }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($key['status'] === 'active')
                                            <span class="badge bg-success">Aktif</span>
                                        @elseif($key['status'] === 'suspended')
                                            <span class="badge bg-danger">Askıda</span>
                                            @if(isset($key['suspension_reason']))
                                                <br><small class="text-danger">{{ $key['suspension_reason'] }}</small>
                                            @endif
                                        @elseif($key['status'] === 'expired')
                                            <span class="badge bg-secondary">Süresi Dolmuş</span>
                                        @else
                                            <span class="badge bg-warning">{{ ucfirst($key['status']) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @foreach(array_slice($key['permissions'], 0, 2) as $permission)
                                            <span class="badge bg-info small">{{ $permissions[$permission] ?? $permission }}</span><br>
                                        @endforeach
                                        @if(count($key['permissions']) > 2)
                                            <small class="text-muted">+{{ count($key['permissions']) - 2 }} daha</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($key['last_used'])
                                            <div>
                                                {{ $key['last_used']->format('d.m.Y') }}
                                                <br><small class="text-muted">{{ $key['last_used']->format('H:i:s') }}</small>
                                            </div>
                                        @else
                                            <span class="text-muted">Hiç kullanılmamış</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="small">
                                            <div class="d-flex justify-content-between">
                                                <span>Toplam:</span>
                                                <span class="text-primary">{{ number_format($key['usage_count']) }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span>Limit:</span>
                                                <span class="text-info">{{ number_format($key['rate_limit']) }}/saat</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-outline-info" onclick="viewUsageStats({{ $key['id'] }})">
                                                <i class="bi bi-graph-up"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-{{ $key['status'] === 'active' ? 'warning' : 'success' }}" 
                                                    onclick="toggleKeyStatus({{ $key['id'] }}, '{{ $key['status'] }}')">
                                                <i class="bi bi-{{ $key['status'] === 'active' ? 'pause' : 'play' }}"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-secondary" onclick="regenerateKey({{ $key['id'] }})">
                                                <i class="bi bi-arrow-clockwise"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" onclick="deleteKey({{ $key['id'] }})">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-key display-1 text-muted"></i>
                        <h5 class="mt-3">API anahtarı bulunmuyor</h5>
                        <p class="text-muted">İlk API anahtarınızı oluşturmak için yukarıdaki butona tıklayın.</p>
                        <a href="{{ route('admin.api-keys.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2"></i>API Anahtarı Oluştur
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
function copyApiKey(key) {
    navigator.clipboard.writeText(key).then(() => {
        alert('API anahtarı panoya kopyalandı!');
    }).catch(err => {
        console.error('Kopyalama hatası:', err);
        alert('Kopyalama başarısız!');
    });
}

function viewUsageStats(id) {
    fetch(`/admin/api-keys/${id}/usage-stats`)
        .then(response => response.json())
        .then(data => {
            let message = `API Anahtarı Kullanım İstatistikleri:\n\n`;
            message += `Toplam İstek: ${data.total_requests}\n`;
            message += `Bugün: ${data.requests_today}\n`;
            message += `Bu Hafta: ${data.requests_this_week}\n`;
            message += `Bu Ay: ${data.requests_this_month}\n`;
            message += `Başarı Oranı: %${data.success_rate}\n`;
            message += `Ort. Yanıt Süresi: ${data.avg_response_time}ms\n`;
            message += `Hata Oranı: %${data.error_rate}\n`;
            message += `En Çok Kullanılan Endpoint: ${data.most_used_endpoint}\n`;
            message += `En Yoğun Saat: ${data.peak_usage_hour}`;
            
            alert(message);
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Kullanım istatistikleri yüklenirken bir hata oluştu');
        });
}

function toggleKeyStatus(id, currentStatus) {
    const action = currentStatus === 'active' ? 'askıya almak' : 'aktifleştirmek';
    if (confirm(`Bu API anahtarını ${action} istediğinizden emin misiniz?`)) {
        fetch(`/admin/api-keys/${id}/toggle-status`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('API anahtarı durumu güncellendi!');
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

function regenerateKey(id) {
    if (confirm('Bu API anahtarını yenilemek istediğinizden emin misiniz?\n\nUYARI: Eski anahtar artık çalışmayacak!')) {
        fetch(`/admin/api-keys/${id}/regenerate`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(`API anahtarı yenilendi!\n\nYeni anahtar: ${data.new_api_key}\n\n${data.warning}`);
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

function deleteKey(id) {
    if (confirm('Bu API anahtarını silmek istediğinizden emin misiniz?\n\nUYARI: Bu işlem geri alınamaz!')) {
        fetch(`/admin/api-keys/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('API anahtarı başarıyla silindi!');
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

