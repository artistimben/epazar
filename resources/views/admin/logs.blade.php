@extends('layouts.admin')

@section('title', 'Sistem Logları')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-0">Sistem Logları</h2>
            <p class="text-muted mb-0">Uygulama loglarını görüntüleyin ve takip edin</p>
        </div>
        <div class="btn-group">
            <button type="button" class="btn btn-outline-danger" onclick="clearLogs()">
                <i class="bi bi-trash"></i> Logları Temizle
            </button>
            <button type="button" class="btn btn-outline-primary" onclick="downloadLogs()">
                <i class="bi bi-download"></i> İndir
            </button>
            <button type="button" class="btn btn-primary" onclick="refreshLogs()">
                <i class="bi bi-arrow-clockwise"></i> Yenile
            </button>
        </div>
    </div>

    <!-- Log Statistics -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">ERROR</h6>
                            <h3 class="mb-0" id="error-count">0</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-exclamation-triangle fs-1"></i>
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
                            <h6 class="card-title">WARNING</h6>
                            <h3 class="mb-0" id="warning-count">0</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-exclamation-circle fs-1"></i>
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
                            <h6 class="card-title">INFO</h6>
                            <h3 class="mb-0" id="info-count">0</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-info-circle fs-1"></i>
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
                            <h6 class="card-title">DEBUG</h6>
                            <h3 class="mb-0" id="debug-count">0</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-bug fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Log Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-3">
                    <label for="log-level" class="form-label">Log Seviyesi</label>
                    <select class="form-select" id="log-level" onchange="filterLogs()">
                        <option value="">Tümü</option>
                        <option value="ERROR">ERROR</option>
                        <option value="WARNING">WARNING</option>
                        <option value="INFO">INFO</option>
                        <option value="DEBUG">DEBUG</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="search-log" class="form-label">Arama</label>
                    <input type="text" class="form-control" id="search-log" placeholder="Log içeriğinde ara..." onkeyup="filterLogs()">
                </div>
                <div class="col-md-3">
                    <label for="log-date" class="form-label">Tarih</label>
                    <input type="date" class="form-control" id="log-date" onchange="filterLogs()">
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="button" class="btn btn-outline-secondary" onclick="clearFilters()">
                            <i class="bi bi-x-circle"></i> Filtreleri Temizle
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Logs Display -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Log Kayıtları</h5>
            <small class="text-muted">Son 100 kayıt gösteriliyor</small>
        </div>
        <div class="card-body">
            @if(isset($error) && $error)
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle"></i> {{ $error }}
                </div>
            @elseif(empty($logs) || count($logs) == 0)
                <div class="text-center py-5">
                    <i class="bi bi-file-text text-muted" style="font-size: 4rem;"></i>
                    <p class="text-muted mt-3">Henüz log kaydı bulunmuyor</p>
                    <small class="text-muted">Uygulama kullanıldıkça log kayıtları burada görünecek</small>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-sm table-hover" id="logs-table">
                        <thead class="table-dark">
                            <tr>
                                <th style="width: 120px;">Tarih/Saat</th>
                                <th style="width: 80px;">Seviye</th>
                                <th>Mesaj</th>
                                <th style="width: 100px;">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($logs as $index => $log)
                                @if(trim($log) !== '')
                                    @php
                                        $logParts = explode('] ', $log, 2);
                                        $dateTime = isset($logParts[0]) ? str_replace('[', '', $logParts[0]) : '';
                                        $message = isset($logParts[1]) ? $logParts[1] : $log;
                                        
                                        // Log level detection
                                        $level = 'INFO';
                                        if (strpos($message, 'ERROR') !== false) $level = 'ERROR';
                                        elseif (strpos($message, 'WARNING') !== false) $level = 'WARNING';
                                        elseif (strpos($message, 'DEBUG') !== false) $level = 'DEBUG';
                                        
                                        // CSS class for log level
                                        $levelClass = 'secondary';
                                        if ($level === 'ERROR') $levelClass = 'danger';
                                        elseif ($level === 'WARNING') $levelClass = 'warning';
                                        elseif ($level === 'INFO') $levelClass = 'info';
                                        elseif ($level === 'DEBUG') $levelClass = 'success';
                                    @endphp
                                    <tr class="log-row" data-level="{{ $level }}" data-date="{{ $dateTime }}" data-message="{{ strtolower($message) }}">
                                        <td>
                                            <small class="text-muted">{{ $dateTime }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $levelClass }}">{{ $level }}</span>
                                        </td>
                                        <td>
                                            <div class="log-message" style="max-width: 600px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                                {{ $message }}
                                            </div>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="viewLogDetail('{{ $index }}', `{{ addslashes($log) }}`)">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Log Detail Modal -->
<div class="modal fade" id="logDetailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Log Detayı</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <pre id="logDetailContent" class="bg-light p-3 rounded" style="max-height: 400px; overflow-y: auto; font-size: 12px;"></pre>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kapat</button>
                <button type="button" class="btn btn-primary" onclick="copyLogDetail()">Kopyala</button>
            </div>
        </div>
    </div>
</div>

<script>
    function filterLogs() {
        const level = document.getElementById('log-level').value;
        const search = document.getElementById('search-log').value.toLowerCase();
        const date = document.getElementById('log-date').value;
        
        const rows = document.querySelectorAll('.log-row');
        let visibleCount = 0;
        
        rows.forEach(row => {
            const rowLevel = row.getAttribute('data-level');
            const rowMessage = row.getAttribute('data-message');
            const rowDate = row.getAttribute('data-date');
            
            let show = true;
            
            if (level && rowLevel !== level) show = false;
            if (search && !rowMessage.includes(search)) show = false;
            if (date && !rowDate.includes(date)) show = false;
            
            row.style.display = show ? '' : 'none';
            if (show) visibleCount++;
        });
        
        // Update counts
        updateLogCounts();
    }
    
    function updateLogCounts() {
        const levels = ['ERROR', 'WARNING', 'INFO', 'DEBUG'];
        levels.forEach(level => {
            const count = document.querySelectorAll(`.log-row[data-level="${level}"]:not([style*="display: none"])`).length;
            document.getElementById(`${level.toLowerCase()}-count`).textContent = count;
        });
    }
    
    function clearFilters() {
        document.getElementById('log-level').value = '';
        document.getElementById('search-log').value = '';
        document.getElementById('log-date').value = '';
        filterLogs();
    }
    
    function viewLogDetail(index, logContent) {
        document.getElementById('logDetailContent').textContent = logContent;
        new bootstrap.Modal(document.getElementById('logDetailModal')).show();
    }
    
    function copyLogDetail() {
        const content = document.getElementById('logDetailContent').textContent;
        navigator.clipboard.writeText(content).then(() => {
            alert('Log içeriği kopyalandı!');
        });
    }
    
    function refreshLogs() {
        location.reload();
    }
    
    function clearLogs() {
        if (confirm('Tüm log kayıtları silinecek. Bu işlem geri alınamaz. Devam etmek istiyor musunuz?')) {
            // Implement log clearing functionality
            alert('Log temizleme özelliği yakında eklenecek.');
        }
    }
    
    function downloadLogs() {
        // Implement log download functionality
        alert('Log indirme özelliği yakında eklenecek.');
    }
    
    // Initialize log counts on page load
    document.addEventListener('DOMContentLoaded', function() {
        updateLogCounts();
    });
    
    // Auto refresh every 30 seconds
    setInterval(function() {
        // Optionally implement auto-refresh
        console.log('Logs could be auto-refreshed here');
    }, 30000);
</script>
@endsection

