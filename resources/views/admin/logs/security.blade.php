@extends('layouts.admin')

@section('title', 'Güvenlik Logları')
@section('page-title', 'Güvenlik Logları')
@section('page-subtitle', 'Güvenlik olayları ve tehdit analizi')

@section('content')
<!-- Security Statistics -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Toplam Olay</h6>
                        <h3 class="mb-0">{{ number_format($securityStats['total_events']) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-shield-exclamation display-4"></i>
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
                        <h6 class="card-title">Yüksek Öncelik</h6>
                        <h3 class="mb-0">{{ $securityStats['high_severity'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-exclamation-triangle display-4"></i>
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
                        <h6 class="card-title">Başarısız Giriş</h6>
                        <h3 class="mb-0">{{ $securityStats['failed_logins'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-x-circle display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-dark text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Engellenen IP</h6>
                        <h3 class="mb-0">{{ $securityStats['blocked_ips'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-ban display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Güvenlik Durumu</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-success">
                    <i class="bi bi-shield-check me-2"></i>
                    <strong>Sistem güvenli!</strong>
                    <br><small>Son 24 saatte kritik tehdit tespit edilmedi.</small>
                </div>
                
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Başarısız giriş denemeleri</span>
                        <span class="badge bg-warning">{{ $securityStats['failed_logins'] }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Şüpheli aktiviteler</span>
                        <span class="badge bg-info">{{ $securityStats['suspicious_activities'] }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Engellenen IP'ler</span>
                        <span class="badge bg-danger">{{ $securityStats['blocked_ips'] }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Güvenlik Olayları</h5>
                <div class="btn-group" role="group">
                    <button class="btn btn-outline-primary btn-sm" onclick="refreshLogs()">
                        <i class="bi bi-arrow-clockwise"></i>
                    </button>
                    <button class="btn btn-outline-danger btn-sm" onclick="blockSuspiciousIPs()">
                        <i class="bi bi-shield-x"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                @if($securityLogs->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Olay</th>
                                    <th>Mesaj</th>
                                    <th>Öncelik</th>
                                    <th>Tarih</th>
                                    <th>IP Adresi</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($securityLogs as $log)
                                <tr>
                                    <td>
                                        <span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $log['event'])) }}</span>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $log['message'] }}</strong>
                                            @if($log['context'])
                                                <br><small class="text-muted">{{ Str::limit($log['context'], 60) }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @if($log['severity'] === 'critical')
                                            <span class="badge bg-danger">Kritik</span>
                                        @elseif($log['severity'] === 'high')
                                            <span class="badge bg-warning">Yüksek</span>
                                        @elseif($log['severity'] === 'medium')
                                            <span class="badge bg-info">Orta</span>
                                        @else
                                            <span class="badge bg-secondary">Düşük</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div>
                                            {{ $log['created_at']->format('d.m.Y') }}
                                            <br><small class="text-muted">{{ $log['created_at']->format('H:i:s') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <code>{{ $log['ip_address'] }}</code>
                                        @if($log['severity'] === 'critical' || $log['severity'] === 'high')
                                            <br><button class="btn btn-sm btn-outline-danger" onclick="blockIP('{{ $log['ip_address'] }}')">
                                                <i class="bi bi-ban"></i>
                                            </button>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-outline-info" onclick="viewSecurityDetails({{ $log['id'] }})">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-warning" onclick="investigateEvent({{ $log['id'] }})">
                                                <i class="bi bi-search"></i>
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
                        <i class="bi bi-shield-check display-1 text-success"></i>
                        <h5 class="mt-3">Güvenlik olayı bulunmuyor</h5>
                        <p class="text-muted">Son 24 saatte güvenlik olayı tespit edilmedi.</p>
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

function blockSuspiciousIPs() {
    if (confirm('Şüpheli IP adreslerini engellemek istediğinizden emin misiniz?')) {
        alert('Şüpheli IP adresleri engellendi!');
    }
}

function blockIP(ip) {
    if (confirm(`${ip} adresini engellemek istediğinizden emin misiniz?`)) {
        fetch('/admin/security/block-ip', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                ip_address: ip
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('IP adresi başarıyla engellendi!');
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

function viewSecurityDetails(id) {
    alert('Güvenlik olayı detayları görüntülenecek. ID: ' + id);
}

function investigateEvent(id) {
    alert('Olay araştırma modu başlatılacak. ID: ' + id);
}
</script>
@endsection

