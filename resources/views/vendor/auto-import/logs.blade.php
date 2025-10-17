@extends('vendor.layout')

@section('title', 'Import Logları')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">Import Logları</h2>
                    <p class="text-muted mb-0">{{ $autoImport->name }}</p>
                </div>
                <div>
                    <a href="{{ route('vendor.auto-import.edit', $autoImport->id) }}" class="btn btn-outline-secondary me-2">
                        <i class="bi bi-pencil me-2"></i>Düzenle
                    </a>
                    <a href="{{ route('vendor.auto-import.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Geri Dön
                    </a>
                </div>
            </div>

            <!-- Import Info -->
            <div class="row mb-4">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-info-circle me-2"></i>Import Bilgileri
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-borderless table-sm">
                                        <tr>
                                            <td><strong>Ad:</strong></td>
                                            <td>{{ $autoImport->name }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Kaynak:</strong></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @switch($autoImport->source_type)
                                                        @case('xml_feed')
                                                            <i class="bi bi-file-earmark-xml text-primary me-2"></i>
                                                            @break
                                                        @case('api')
                                                            <i class="bi bi-plug text-success me-2"></i>
                                                            @break
                                                        @case('url')
                                                            <i class="bi bi-link-45deg text-info me-2"></i>
                                                            @break
                                                    @endswitch
                                                    <span class="text-truncate" style="max-width: 300px;" title="{{ $autoImport->source_url }}">
                                                        {{ $autoImport->source_url }}
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Sıklık:</strong></td>
                                            <td>
                                                <span class="badge bg-info">
                                                    @switch($autoImport->import_frequency)
                                                        @case('hourly') Saatlik @break
                                                        @case('daily') Günlük @break
                                                        @case('weekly') Haftalık @break
                                                        @case('monthly') Aylık @break
                                                    @endswitch
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Durum:</strong></td>
                                            <td>
                                                @if($autoImport->is_active)
                                                    <span class="badge bg-success">
                                                        <i class="bi bi-play-circle me-1"></i>Aktif
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">
                                                        <i class="bi bi-pause-circle me-1"></i>Pasif
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-borderless table-sm">
                                        <tr>
                                            <td><strong>Toplam Ürün:</strong></td>
                                            <td>{{ $autoImport->total_imported }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Son Çalışma:</strong></td>
                                            <td>
                                                @if($autoImport->last_run_at)
                                                    {{ \Carbon\Carbon::parse($autoImport->last_run_at)->format('d.m.Y H:i') }}
                                                @else
                                                    <span class="text-muted">Hiç çalışmadı</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Sonraki Çalışma:</strong></td>
                                            <td>
                                                @if($autoImport->next_run_at)
                                                    {{ \Carbon\Carbon::parse($autoImport->next_run_at)->format('d.m.Y H:i') }}
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Oluşturulma:</strong></td>
                                            <td>{{ $autoImport->created_at->format('d.m.Y H:i') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-bar-chart me-2"></i>Toplam İstatistikler
                            </h5>
                        </div>
                        <div class="card-body">
                            @php
                                $totalFound = $logs->sum('total_found');
                                $totalImported = $logs->sum('total_imported');
                                $totalUpdated = $logs->sum('total_updated');
                                $totalErrors = $logs->sum('total_errors');
                            @endphp
                            <div class="row text-center">
                                <div class="col-6 mb-3">
                                    <div class="border-end">
                                        <h5 class="text-info mb-1">{{ $totalFound }}</h5>
                                        <small class="text-muted">Toplam Bulunan</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <h5 class="text-success mb-1">{{ $totalImported }}</h5>
                                    <small class="text-muted">İçe Aktarılan</small>
                                </div>
                                <div class="col-6">
                                    <div class="border-end">
                                        <h5 class="text-warning mb-1">{{ $totalUpdated }}</h5>
                                        <small class="text-muted">Güncellenen</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <h5 class="text-danger mb-1">{{ $totalErrors }}</h5>
                                    <small class="text-muted">Hatalar</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Logs Table -->
            @if($logs->count() > 0)
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-list-ul me-2"></i>Import Logları
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Durum</th>
                                    <th>Başlangıç</th>
                                    <th>Bitiş</th>
                                    <th>Süre</th>
                                    <th>Bulunan</th>
                                    <th>İçe Aktarılan</th>
                                    <th>Güncellenen</th>
                                    <th>Hatalar</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($logs as $log)
                                <tr>
                                    <td>
                                        @switch($log->status)
                                            @case('running')
                                                <span class="badge bg-warning">
                                                    <i class="bi bi-hourglass-split me-1"></i>Çalışıyor
                                                </span>
                                                @break
                                            @case('completed')
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-circle me-1"></i>Tamamlandı
                                                </span>
                                                @break
                                            @case('failed')
                                                <span class="badge bg-danger">
                                                    <i class="bi bi-x-circle me-1"></i>Başarısız
                                                </span>
                                                @break
                                            @case('cancelled')
                                                <span class="badge bg-secondary">
                                                    <i class="bi bi-stop-circle me-1"></i>İptal Edildi
                                                </span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td>
                                        <div>
                                            <div class="fw-medium">{{ $log->started_at->format('d.m.Y') }}</div>
                                            <small class="text-muted">{{ $log->started_at->format('H:i:s') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($log->finished_at)
                                            <div>
                                                <div class="fw-medium">{{ $log->finished_at->format('d.m.Y') }}</div>
                                                <small class="text-muted">{{ $log->finished_at->format('H:i:s') }}</small>
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($log->finished_at)
                                            @php
                                                $duration = $log->finished_at->diffInSeconds($log->started_at);
                                                $minutes = floor($duration / 60);
                                                $seconds = $duration % 60;
                                            @endphp
                                            <small class="text-muted">
                                                {{ $minutes > 0 ? $minutes . 'dk ' : '' }}{{ $seconds }}sn
                                            </small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="fw-medium">{{ $log->total_found }}</span>
                                    </td>
                                    <td>
                                        <span class="text-success fw-medium">{{ $log->total_imported }}</span>
                                    </td>
                                    <td>
                                        <span class="text-warning fw-medium">{{ $log->total_updated }}</span>
                                    </td>
                                    <td>
                                        @if($log->total_errors > 0)
                                            <span class="text-danger fw-medium">{{ $log->total_errors }}</span>
                                        @else
                                            <span class="text-muted">0</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($log->error_log || $log->notes)
                                            <button class="btn btn-sm btn-outline-info" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#logDetailModal" 
                                                    data-log-id="{{ $log->id }}"
                                                    data-errors="{{ $log->error_log }}"
                                                    data-notes="{{ $log->notes }}"
                                                    title="Detayları Görüntüle">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $logs->links() }}
                    </div>
                </div>
            </div>
            @else
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="bi bi-list-ul display-1 text-muted mb-3"></i>
                    <h5 class="text-muted">Henüz import logu bulunmuyor</h5>
                    <p class="text-muted">Bu otomatik import henüz çalışmamış veya log kaydı oluşmamış</p>
                </div>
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
                <h5 class="modal-title">Import Log Detayları</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="logDetails">
                    <!-- Content will be loaded here -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kapat</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const logDetailModal = document.getElementById('logDetailModal');
    
    logDetailModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const logId = button.getAttribute('data-log-id');
        const errors = button.getAttribute('data-errors');
        const notes = button.getAttribute('data-notes');
        
        const logDetails = document.getElementById('logDetails');
        let content = '';
        
        if (errors && errors !== 'null') {
            try {
                const errorData = JSON.parse(errors);
                if (errorData.errors && errorData.errors.length > 0) {
                    content += '<h6 class="text-danger mb-3">Hatalar:</h6>';
                    content += '<div class="table-responsive mb-4">';
                    content += '<table class="table table-sm">';
                    content += '<thead><tr><th width="50">#</th><th>Hata Mesajı</th></tr></thead>';
                    content += '<tbody>';
                    
                    errorData.errors.forEach((error, index) => {
                        content += `<tr><td>${index + 1}</td><td><code class="text-danger">${error}</code></td></tr>`;
                    });
                    
                    content += '</tbody></table></div>';
                }
                
                if (errorData.warnings && errorData.warnings.length > 0) {
                    content += '<h6 class="text-warning mb-3">Uyarılar:</h6>';
                    content += '<div class="table-responsive mb-4">';
                    content += '<table class="table table-sm">';
                    content += '<thead><tr><th width="50">#</th><th>Uyarı Mesajı</th></tr></thead>';
                    content += '<tbody>';
                    
                    errorData.warnings.forEach((warning, index) => {
                        content += `<tr><td>${index + 1}</td><td><code class="text-warning">${warning}</code></td></tr>`;
                    });
                    
                    content += '</tbody></table></div>';
                }
            } catch (e) {
                content += '<div class="alert alert-warning">Log verisi okunamadı</div>';
            }
        }
        
        if (notes && notes.trim() !== '') {
            content += '<h6 class="mb-3">Notlar:</h6>';
            content += `<div class="alert alert-info">${notes}</div>`;
        }
        
        if (content === '') {
            content = '<div class="text-center text-muted">Detay bilgisi bulunmuyor</div>';
        }
        
        logDetails.innerHTML = content;
    });
});
</script>
@endsection
