@extends('layouts.admin')

@section('title', 'İçe Aktar & CRON - Gelişmiş XML Entegrasyonu')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-download mr-2"></i>
            Gelişmiş XML Entegrasyonu
        </h1>
        <div class="d-flex align-items-center">
            <select class="form-control mr-2" id="importSelector" style="width: 200px;">
                <option value="">İçe aktarmayı seçin:</option>
                @if($import)
                    <option value="{{ $import->id }}" selected>{{ $import->name }}</option>
                @endif
            </select>
            <button class="btn btn-primary mr-2" onclick="createNewImport()">
                <i class="fas fa-plus"></i> Yeni içe aktarma ekle
            </button>
            <button class="btn btn-success" onclick="saveImport()">
                <i class="fas fa-save"></i> İçe aktarmayı kaydet
            </button>
        </div>
    </div>

    <!-- Steps Navigation -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="step-item" onclick="goToStep(1)">
                            <div class="step-number">1</div>
                            <div class="step-content">
                                <div class="step-title">Ayarı içe aktar</div>
                                <div class="step-subtitle">Ana besleme ayarı</div>
                            </div>
                        </div>
                        <div class="step-item" onclick="goToStep(2)">
                            <div class="step-number">2</div>
                            <div class="step-content">
                                <div class="step-title">Etiket ayarları</div>
                                <div class="step-subtitle">Ürün verilerine etiket atayın</div>
                            </div>
                        </div>
                        <div class="step-item active" id="step3">
                            <div class="step-number">3</div>
                            <div class="step-content">
                                <div class="step-title">İçe Aktar & CRON</div>
                                <div class="step-subtitle">İçe aktarmayı başlatın</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row">
        <!-- Left Panel - Import Actions -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-play mr-2"></i>
                        İçe Aktar & CRON
                    </h6>
                </div>
                <div class="card-body">
                    <div class="import-instructions">
                        <p>
                            İçe aktarmayı <strong>"Şimdi İçe Aktar"</strong> düğmesini tıklayarak başlatabilir 
                            veya her gün otomatik içe aktarma için bir CRON işi ayarlayabilirsiniz. 
                            Birden fazla içe aktarma parçanız varsa, lütfen CRON'u ayarlayın 
                            kez ara 5 dakika veya daha fazla.
                        </p>
                    </div>

                    <div class="import-actions">
                        <button class="btn btn-success btn-lg mr-3" onclick="startImport()">
                            <i class="fas fa-play mr-2"></i>
                            Şimdi içe aktar
                        </button>
                        <button class="btn btn-warning btn-lg" onclick="testImport()">
                            <i class="fas fa-flask mr-2"></i>
                            İçe aktarma testi
                        </button>
                    </div>

                    <!-- Import Progress -->
                    <div id="import-progress" class="mt-4" style="display: none;">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold">Import İlerlemesi</h6>
                            </div>
                            <div class="card-body">
                                <div class="progress mb-3">
                                    <div class="progress-bar" role="progressbar" style="width: 0%" id="progress-bar"></div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="stat-item">
                                            <strong>Toplam:</strong>
                                            <span id="total-items">0</span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="stat-item">
                                            <strong>İşlenen:</strong>
                                            <span id="processed-items">0</span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="stat-item">
                                            <strong>Başarılı:</strong>
                                            <span id="successful-items">0</span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="stat-item">
                                            <strong>Başarısız:</strong>
                                            <span id="failed-items">0</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <button class="btn btn-danger btn-sm" onclick="cancelImport()">
                                        <i class="fas fa-stop mr-2"></i>
                                        İçe aktarmayı iptal et
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Test Results -->
                    <div id="test-results" class="mt-4" style="display: none;">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold">Test Sonuçları</h6>
                            </div>
                            <div class="card-body">
                                <div id="test-content"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CRON Links -->
            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="fas fa-clock mr-2"></i>
                        CRON Bağlantıları
                    </h6>
                </div>
                <div class="card-body">
                    <div class="cron-url">
                        <label>CRON URL:</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="cron-url" readonly 
                                   value="{{ $import->getCronUrl() ?? '' }}">
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="button" onclick="copyCronUrl()">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="cron-instructions mt-3">
                        <h6>CRON Kurulum Talimatları:</h6>
                        <ol>
                            <li>Sunucunuzda crontab'ı düzenleyin: <code>crontab -e</code></li>
                            <li>Aşağıdaki satırı ekleyin:</li>
                        </ol>
                        <div class="alert alert-info">
                            <code>*/5 * * * * curl -s "{{ $import->getCronUrl() ?? 'CRON_URL' }}"</code>
                        </div>
                        <p class="text-muted">
                            Bu komut her 5 dakikada bir import'u çalıştırır. 
                            İhtiyacınıza göre sıklığı değiştirebilirsiniz.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Panel - Import Status -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="fas fa-info-circle mr-2"></i>
                        Import Durumu
                    </h6>
                </div>
                <div class="card-body">
                    <div class="status-item">
                        <strong>Durum:</strong>
                        <span id="import-status" class="badge badge-secondary">{{ $import->status ?? 'Bilinmiyor' }}</span>
                    </div>
                    <div class="status-item">
                        <strong>Toplam Ürün:</strong>
                        <span id="total-products">{{ $import->total_products ?? 0 }}</span>
                    </div>
                    <div class="status-item">
                        <strong>İşlenen:</strong>
                        <span id="processed-products">{{ $import->processed_products ?? 0 }}</span>
                    </div>
                    <div class="status-item">
                        <strong>Başarılı:</strong>
                        <span id="successful-products">{{ $import->successful_products ?? 0 }}</span>
                    </div>
                    <div class="status-item">
                        <strong>Başarısız:</strong>
                        <span id="failed-products">{{ $import->failed_products ?? 0 }}</span>
                    </div>
                    <div class="status-item">
                        <strong>Son Import:</strong>
                        <span id="last-import">{{ $import->last_import_time ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <!-- Recent Logs -->
            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="fas fa-history mr-2"></i>
                        Son İçe Aktarmalar
                    </h6>
                </div>
                <div class="card-body">
                    <div id="recent-logs">
                        @if($import && $import->logs->count() > 0)
                            @foreach($import->logs->take(5) as $log)
                                <div class="log-item">
                                    <div class="log-header">
                                        <span class="log-date">{{ $log->created_at->format('d.m.Y H:i') }}</span>
                                        <span class="badge badge-{{ $log->status === 'completed' ? 'success' : ($log->status === 'failed' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($log->status) }}
                                        </span>
                                    </div>
                                    <div class="log-stats">
                                        {{ $log->successful_items }}/{{ $log->total_items }} başarılı
                                        @if($log->duration)
                                            ({{ $log->duration }}s)
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p class="text-muted">Henüz import logu yok.</p>
                        @endif
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('admin.advanced-xml-import.logs', $import->id) }}" class="btn btn-sm btn-outline-primary">
                            Tüm Logları Görüntüle
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('styles')
<style>
.step-item {
    display: flex;
    align-items: center;
    padding: 15px;
    border-radius: 8px;
    transition: all 0.3s ease;
    cursor: pointer;
}

.step-item.active {
    background-color: #007bff;
    color: white;
}

.step-item:not(.active) {
    background-color: #f8f9fa;
    color: #6c757d;
}

.step-number {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: rgba(255, 255, 255, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    margin-right: 15px;
}

.step-item:not(.active) .step-number {
    background-color: #dee2e6;
    color: #6c757d;
}

.step-title {
    font-weight: bold;
    margin-bottom: 2px;
}

.step-subtitle {
    font-size: 0.9em;
    opacity: 0.8;
}

.import-instructions {
    background-color: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    border-left: 4px solid #007bff;
    margin-bottom: 20px;
}

.import-actions {
    text-align: center;
    margin: 30px 0;
}

.stat-item {
    text-align: center;
    margin-bottom: 10px;
}

.status-item {
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
}

.status-item:last-child {
    border-bottom: none;
    margin-bottom: 0;
}

.log-item {
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
}

.log-item:last-child {
    border-bottom: none;
    margin-bottom: 0;
}

.log-header {
    display: flex;
    justify-content: between;
    align-items: center;
    margin-bottom: 5px;
}

.log-date {
    font-size: 0.9em;
    color: #6c757d;
}

.log-stats {
    font-size: 0.8em;
    color: #495057;
}

.cron-url {
    margin-bottom: 20px;
}

.cron-url label {
    font-weight: 600;
    margin-bottom: 5px;
    display: block;
}

.cron-instructions h6 {
    margin-bottom: 15px;
}

.cron-instructions ol {
    margin-bottom: 15px;
}

.cron-instructions code {
    background-color: #f8f9fa;
    padding: 2px 4px;
    border-radius: 3px;
}
</style>
@endsection

@section('scripts')
<script>
let currentImportId = {{ $import->id ?? 'null' }};
let importInterval = null;

function startImport() {
    if (!currentImportId) {
        alert('Lütfen bir import seçin');
        return;
    }

    if (confirm('Import başlatılsın mı?')) {
        fetch(`/admin/advanced-xml-import/${currentImportId}/start`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({})
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Import başlatıldı');
                showProgress();
                startProgressMonitoring();
            } else {
                alert('Hata: ' + data.message);
            }
        })
        .catch(error => {
            alert('Import başlatılırken hata oluştu');
            console.error('Error:', error);
        });
    }
}

function testImport() {
    if (!currentImportId) {
        alert('Lütfen bir import seçin');
        return;
    }

    const testResults = document.getElementById('test-results');
    testResults.style.display = 'block';
    testResults.querySelector('#test-content').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Test çalıştırılıyor...';

    fetch(`/admin/advanced-xml-import/${currentImportId}/test`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({})
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayTestResults(data.result);
        } else {
            document.getElementById('test-content').innerHTML = '<div class="alert alert-danger">' + data.message + '</div>';
        }
    })
    .catch(error => {
        document.getElementById('test-content').innerHTML = '<div class="alert alert-danger">Test sırasında hata oluştu</div>';
        console.error('Error:', error);
    });
}

function displayTestResults(result) {
    const content = document.getElementById('test-content');
    let html = '<div class="alert alert-success"><i class="fas fa-check"></i> Test başarıyla tamamlandı</div>';
    
    html += '<div class="row">';
    html += '<div class="col-md-6">';
    html += '<h6>XML Bilgileri:</h6>';
    html += '<ul>';
    html += `<li>Toplam Ürün: ${result.xml_info.total_products}</li>`;
    html += `<li>XML Boyutu: ${result.xml_info.xml_size_mb} MB</li>`;
    html += '</ul>';
    html += '</div>';
    html += '<div class="col-md-6">';
    html += '<h6>Test Sonuçları:</h6>';
    html += `<p>${result.test_count} ürün test edildi</p>`;
    html += '</div>';
    html += '</div>';

    content.innerHTML = html;
}

function showProgress() {
    document.getElementById('import-progress').style.display = 'block';
}

function startProgressMonitoring() {
    importInterval = setInterval(() => {
        updateProgress();
    }, 2000);
}

function updateProgress() {
    if (!currentImportId) return;

    fetch(`/admin/advanced-xml-import/${currentImportId}/status`)
        .then(response => response.json())
        .then(data => {
            if (data.log) {
                const progress = data.log.progress_percentage || 0;
                document.getElementById('progress-bar').style.width = progress + '%';
                document.getElementById('total-items').textContent = data.log.total_items || 0;
                document.getElementById('processed-items').textContent = data.log.processed_items || 0;
                document.getElementById('successful-items').textContent = data.log.successful_items || 0;
                document.getElementById('failed-items').textContent = data.log.failed_items || 0;

                // Update status
                const statusBadge = document.getElementById('import-status');
                statusBadge.textContent = data.log.status;
                statusBadge.className = 'badge badge-' + (data.log.status === 'completed' ? 'success' : (data.log.status === 'failed' ? 'danger' : 'warning'));

                // Stop monitoring if completed or failed
                if (data.log.status === 'completed' || data.log.status === 'failed') {
                    clearInterval(importInterval);
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

function cancelImport() {
    if (confirm('Import iptal edilsin mi?')) {
        clearInterval(importInterval);
        document.getElementById('import-progress').style.display = 'none';
    }
}

function copyCronUrl() {
    const cronUrl = document.getElementById('cron-url');
    cronUrl.select();
    document.execCommand('copy');
    alert('CRON URL kopyalandı');
}

function goToStep(step) {
    if (step === 1) {
        window.location.href = '/admin/advanced-xml-import';
    } else if (step === 2) {
        window.location.href = `/admin/advanced-xml-import/${currentImportId}/field-mapping`;
    }
}

function createNewImport() {
    window.location.href = '/admin/advanced-xml-import';
}

function saveImport() {
    alert('Import ayarları kaydedildi');
}

// Cleanup on page unload
window.addEventListener('beforeunload', function() {
    if (importInterval) {
        clearInterval(importInterval);
    }
});
</script>
@endsection
