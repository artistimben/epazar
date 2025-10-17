@extends('layouts.admin')

@section('title', 'Log Yönetimi')
@section('page-title', 'Log Yönetimi')
@section('page-subtitle', 'Sistem loglarını görüntüleyin ve yönetin')

@section('content')
<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Toplam Log</h6>
                        <h3 class="mb-0">{{ number_format($logStats['total_logs']) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-journal-text display-4"></i>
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
                        <h6 class="card-title">Hata Logları</h6>
                        <h3 class="mb-0">{{ number_format($logStats['error_logs']) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-exclamation-triangle display-4"></i>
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
                        <h6 class="card-title">Uyarı Logları</h6>
                        <h3 class="mb-0">{{ number_format($logStats['warning_logs']) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-exclamation-circle display-4"></i>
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
                        <h6 class="card-title">Disk Kullanımı</h6>
                        <h3 class="mb-0">{{ $logStats['disk_usage'] }} MB</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-hdd display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Log Types -->
    <div class="col-md-3">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Log Türleri</h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <a href="{{ route('admin.logs.index') }}" class="list-group-item list-group-item-action {{ request()->routeIs('admin.logs.index') ? 'active' : '' }}">
                        <i class="bi bi-journal-text me-2"></i>Tüm Loglar
                        <span class="badge bg-primary float-end">{{ number_format($logStats['total_logs']) }}</span>
                    </a>
                    <a href="{{ route('admin.logs.system') }}" class="list-group-item list-group-item-action {{ request()->routeIs('admin.logs.system') ? 'active' : '' }}">
                        <i class="bi bi-gear me-2"></i>Sistem Logları
                        <span class="badge bg-secondary float-end">1,250</span>
                    </a>
                    <a href="{{ route('admin.logs.security') }}" class="list-group-item list-group-item-action {{ request()->routeIs('admin.logs.security') ? 'active' : '' }}">
                        <i class="bi bi-shield-check me-2"></i>Güvenlik Logları
                        <span class="badge bg-warning float-end">850</span>
                    </a>
                </div>
                
                <hr>
                
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-primary" onclick="downloadLogs()">
                        <i class="bi bi-download me-2"></i>Log İndir
                    </button>
                    <button class="btn btn-outline-danger" onclick="clearLogs()">
                        <i class="bi bi-trash me-2"></i>Log Temizle
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Log List -->
    <div class="col-md-9">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Son Loglar</h5>
                <div class="btn-group" role="group">
                    <button class="btn btn-outline-primary btn-sm" onclick="refreshLogs()">
                        <i class="bi bi-arrow-clockwise"></i>
                    </button>
                    <button class="btn btn-outline-secondary btn-sm" onclick="filterLogs()">
                        <i class="bi bi-funnel"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                @if($recentLogs->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Seviye</th>
                                    <th>Mesaj</th>
                                    <th>Tarih</th>
                                    <th>Kullanıcı</th>
                                    <th>IP</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentLogs as $log)
                                <tr>
                                    <td>
                                        @if($log['level'] === 'error')
                                            <span class="badge bg-danger">Error</span>
                                        @elseif($log['level'] === 'warning')
                                            <span class="badge bg-warning">Warning</span>
                                        @elseif($log['level'] === 'critical')
                                            <span class="badge bg-dark">Critical</span>
                                        @else
                                            <span class="badge bg-info">Info</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $log['message'] }}</strong>
                                            @if($log['context'])
                                                <br><small class="text-muted">{{ Str::limit($log['context'], 50) }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            {{ $log['created_at']->format('d.m.Y') }}
                                            <br><small class="text-muted">{{ $log['created_at']->format('H:i:s') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($log['user_id'])
                                            <span class="badge bg-secondary">ID: {{ $log['user_id'] }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <code>{{ $log['ip_address'] }}</code>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-outline-info" onclick="viewLogDetails({{ $log['id'] }})">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" onclick="deleteLog({{ $log['id'] }})">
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
                        <i class="bi bi-journal-text display-1 text-muted"></i>
                        <h5 class="mt-3">Log bulunmuyor</h5>
                        <p class="text-muted">Henüz sistem logu oluşmamış.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function refreshLogs() {
    location.reload();
}

function filterLogs() {
    alert('Log filtreleme özelliği açılacak...');
}

function viewLogDetails(id) {
    alert('Log detayları görüntülenecek. ID: ' + id);
}

function deleteLog(id) {
    if (confirm('Bu logu silmek istediğinizden emin misiniz?')) {
        alert('Log silindi. ID: ' + id);
    }
}

function downloadLogs() {
    const logType = prompt('Log türü seçin:\n1. Tüm loglar\n2. Sistem logları\n3. Güvenlik logları\n4. Uygulama logları\n\nNumara girin (1-4):');
    
    if (logType && ['1', '2', '3', '4'].includes(logType)) {
        const types = ['all', 'system', 'security', 'application'];
        const selectedType = types[parseInt(logType) - 1];
        
        fetch('/admin/logs/download', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                log_type: selectedType
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Log indirme işlemi başlatıldı!');
                window.open(data.download_url, '_blank');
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

function clearLogs() {
    if (confirm('Logları temizlemek istediğinizden emin misiniz? Bu işlem geri alınamaz!')) {
        const logType = prompt('Temizlenecek log türü:\n1. Tüm loglar\n2. Sistem logları\n3. Güvenlik logları\n4. Uygulama logları\n\nNumara girin (1-4):');
        
        if (logType && ['1', '2', '3', '4'].includes(logType)) {
            const types = ['all', 'system', 'security', 'application'];
            const selectedType = types[parseInt(logType) - 1];
            
            fetch('/admin/logs/clear', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    log_type: selectedType,
                    older_than_days: 30
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Loglar başarıyla temizlendi!');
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
}
</script>
@endsection

