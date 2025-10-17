@extends('layouts.admin')

@section('title', 'Sistem Logları')
@section('page-title', 'Sistem Logları')
@section('page-subtitle', 'Sistem performansı ve hata logları')

@section('content')
<div class="row">
    <div class="col-md-3">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Log Seviyeleri</h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <button class="list-group-item list-group-item-action" onclick="filterByLevel('all')">
                        <i class="bi bi-list me-2"></i>Tümü
                        <span class="badge bg-secondary float-end">1,250</span>
                    </button>
                    <button class="list-group-item list-group-item-action" onclick="filterByLevel('error')">
                        <i class="bi bi-exclamation-triangle me-2"></i>Hatalar
                        <span class="badge bg-danger float-end">45</span>
                    </button>
                    <button class="list-group-item list-group-item-action" onclick="filterByLevel('warning')">
                        <i class="bi bi-exclamation-circle me-2"></i>Uyarılar
                        <span class="badge bg-warning float-end">125</span>
                    </button>
                    <button class="list-group-item list-group-item-action" onclick="filterByLevel('info')">
                        <i class="bi bi-info-circle me-2"></i>Bilgi
                        <span class="badge bg-info float-end">1,080</span>
                    </button>
                    <button class="list-group-item list-group-item-action" onclick="filterByLevel('critical')">
                        <i class="bi bi-x-circle me-2"></i>Kritik
                        <span class="badge bg-dark float-end">8</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-9">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Sistem Logları</h5>
                <div class="btn-group" role="group">
                    <button class="btn btn-outline-primary btn-sm" onclick="refreshLogs()">
                        <i class="bi bi-arrow-clockwise"></i> Yenile
                    </button>
                    <button class="btn btn-outline-secondary btn-sm" onclick="exportLogs()">
                        <i class="bi bi-download"></i> Dışa Aktar
                    </button>
                </div>
            </div>
            <div class="card-body">
                @if($systemLogs->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover" id="systemLogsTable">
                            <thead>
                                <tr>
                                    <th>Seviye</th>
                                    <th>Mesaj</th>
                                    <th>Dosya</th>
                                    <th>Satır</th>
                                    <th>Tarih</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($systemLogs as $log)
                                <tr data-level="{{ $log['level'] }}">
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
                                                <br><small class="text-muted">{{ Str::limit($log['context'], 80) }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <code>{{ $log['file'] }}</code>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $log['line'] }}</span>
                                    </td>
                                    <td>
                                        <div>
                                            {{ $log['created_at']->format('d.m.Y') }}
                                            <br><small class="text-muted">{{ $log['created_at']->format('H:i:s') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-outline-info" onclick="viewLogDetails({{ $log['id'] }})">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-warning" onclick="copyLogText('{{ $log['message'] }}')">
                                                <i class="bi bi-copy"></i>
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
                        <i class="bi bi-gear display-1 text-muted"></i>
                        <h5 class="mt-3">Sistem logu bulunmuyor</h5>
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
function filterByLevel(level) {
    const rows = document.querySelectorAll('#systemLogsTable tbody tr');
    
    rows.forEach(row => {
        if (level === 'all' || row.dataset.level === level) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
    
    // Update active state
    document.querySelectorAll('.list-group-item').forEach(item => {
        item.classList.remove('active');
    });
    event.target.closest('.list-group-item').classList.add('active');
}

function refreshLogs() {
    location.reload();
}

function exportLogs() {
    alert('Sistem logları dışa aktarılacak...');
}

function viewLogDetails(id) {
    alert('Log detayları görüntülenecek. ID: ' + id);
}

function copyLogText(text) {
    navigator.clipboard.writeText(text).then(() => {
        alert('Log metni panoya kopyalandı!');
    }).catch(err => {
        console.error('Kopyalama hatası:', err);
        alert('Kopyalama başarısız!');
    });
}
</script>
@endsection

