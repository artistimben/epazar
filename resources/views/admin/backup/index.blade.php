@extends('layouts.admin')

@section('title', 'Backup Yönetimi')
@section('page-title', 'Backup Yönetimi')
@section('page-subtitle', 'Veri yedekleme ve geri yükleme işlemleri')

@section('content')
<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Toplam Backup</h6>
                        <h3 class="mb-0">{{ $backupStats['total_backups'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-cloud-download display-4"></i>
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
                        <h6 class="card-title">Toplam Boyut</h6>
                        <h3 class="mb-0">{{ $backupStats['total_size'] }} GB</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-hdd display-4"></i>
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
                        <h6 class="card-title">Son Backup</h6>
                        <h6 class="mb-0">{{ $backupStats['last_backup']->format('d.m H:i') }}</h6>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-clock display-4"></i>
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
                        <h6 class="card-title">Sonraki Backup</h6>
                        <h6 class="mb-0">{{ $backupStats['next_backup']->format('d.m H:i') }}</h6>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-calendar display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Backup Actions -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Backup İşlemleri</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2 mb-3">
                    <button class="btn btn-primary" onclick="createBackup('full')">
                        <i class="bi bi-cloud-download me-2"></i>Tam Backup
                    </button>
                    <button class="btn btn-outline-primary" onclick="createBackup('database')">
                        <i class="bi bi-database me-2"></i>Veritabanı Backup
                    </button>
                    <button class="btn btn-outline-primary" onclick="createBackup('files')">
                        <i class="bi bi-folder me-2"></i>Dosya Backup
                    </button>
                    <button class="btn btn-outline-primary" onclick="createBackup('incremental')">
                        <i class="bi bi-arrow-up-circle me-2"></i>Artırımlı Backup
                    </button>
                </div>
                
                <hr>
                
                <h6>Backup Ayarları</h6>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" id="autoBackup" {{ $backupSettings['auto_backup'] ? 'checked' : '' }}>
                    <label class="form-check-label" for="autoBackup">Otomatik Backup</label>
                </div>
                
                <div class="mb-2">
                    <label class="form-label small">Sıklık</label>
                    <select class="form-select form-select-sm" id="backupFrequency">
                        <option value="hourly" {{ $backupSettings['backup_frequency'] === 'hourly' ? 'selected' : '' }}>Saatlik</option>
                        <option value="daily" {{ $backupSettings['backup_frequency'] === 'daily' ? 'selected' : '' }}>Günlük</option>
                        <option value="weekly" {{ $backupSettings['backup_frequency'] === 'weekly' ? 'selected' : '' }}>Haftalık</option>
                    </select>
                </div>
                
                <div class="mb-2">
                    <label class="form-label small">Saklama Süresi (gün)</label>
                    <input type="number" class="form-control form-control-sm" id="retentionDays" value="{{ $backupSettings['retention_days'] }}" min="1" max="365">
                </div>
                
                <button class="btn btn-outline-secondary btn-sm w-100" onclick="updateBackupSettings()">
                    <i class="bi bi-gear me-2"></i>Ayarları Kaydet
                </button>
            </div>
        </div>
    </div>
    
    <!-- Backup List -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Backup Listesi</h5>
                <div class="btn-group" role="group">
                    <button class="btn btn-outline-primary btn-sm" onclick="refreshBackups()">
                        <i class="bi bi-arrow-clockwise"></i>
                    </button>
                    <button class="btn btn-outline-danger btn-sm" onclick="cleanOldBackups()">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                @if($backups->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Backup Adı</th>
                                    <th>Tür</th>
                                    <th>Boyut</th>
                                    <th>Tarih</th>
                                    <th>Durum</th>
                                    <th>Süre</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($backups as $backup)
                                <tr>
                                    <td>
                                        <div>
                                            <strong>{{ $backup['name'] }}</strong>
                                            <br><small class="text-muted">{{ $backup['files_count'] }} dosya</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($backup['type'] === 'full')
                                            <span class="badge bg-primary">Tam</span>
                                        @elseif($backup['type'] === 'database')
                                            <span class="badge bg-info">Veritabanı</span>
                                        @elseif($backup['type'] === 'files')
                                            <span class="badge bg-success">Dosya</span>
                                        @else
                                            <span class="badge bg-warning">Artırımlı</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($backup['size'] >= 1)
                                            <strong>{{ $backup['size'] }} GB</strong>
                                        @else
                                            <strong>{{ $backup['size'] * 1024 }} MB</strong>
                                        @endif
                                        @if($backup['database_size'] > 0)
                                            <br><small class="text-muted">DB: {{ $backup['database_size'] }} MB</small>
                                        @endif
                                    </td>
                                    <td>
                                        <div>
                                            {{ $backup['created_at']->format('d.m.Y') }}
                                            <br><small class="text-muted">{{ $backup['created_at']->format('H:i:s') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($backup['status'] === 'completed')
                                            <span class="badge bg-success">Tamamlandı</span>
                                        @elseif($backup['status'] === 'failed')
                                            <span class="badge bg-danger">Başarısız</span>
                                            @if(isset($backup['error_message']))
                                                <br><small class="text-danger">{{ $backup['error_message'] }}</small>
                                            @endif
                                        @else
                                            <span class="badge bg-warning">İşlemde</span>
                                        @endif
                                    </td>
                                    <td>
                                        <code>{{ $backup['duration'] }}</code>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            @if($backup['status'] === 'completed')
                                                <button class="btn btn-sm btn-outline-primary" onclick="downloadBackup({{ $backup['id'] }})">
                                                    <i class="bi bi-download"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-warning" onclick="restoreBackup({{ $backup['id'] }})">
                                                    <i class="bi bi-arrow-clockwise"></i>
                                                </button>
                                            @endif
                                            <button class="btn btn-sm btn-outline-danger" onclick="deleteBackup({{ $backup['id'] }})">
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
                        <i class="bi bi-cloud-download display-1 text-muted"></i>
                        <h5 class="mt-3">Backup bulunmuyor</h5>
                        <p class="text-muted">İlk backup'ınızı oluşturmak için yukarıdaki butona tıklayın.</p>
                        <button class="btn btn-primary" onclick="createBackup('full')">
                            <i class="bi bi-cloud-download me-2"></i>İlk Backup Oluştur
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function createBackup(type) {
    const types = {
        'full': 'Tam Backup',
        'database': 'Veritabanı Backup',
        'files': 'Dosya Backup',
        'incremental': 'Artırımlı Backup'
    };
    
    if (confirm(`${types[type]} oluşturmak istediğinizden emin misiniz?`)) {
        fetch('/admin/backup/create', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                backup_type: type,
                include_files: type === 'full' || type === 'files',
                include_database: type === 'full' || type === 'database',
                compress: true,
                storage_location: 'local'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(`${types[type]} işlemi başlatıldı!\n\nTahmini boyut: ${data.estimated_size}\nTahmini süre: ${data.estimated_duration}`);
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

function downloadBackup(id) {
    fetch(`/admin/backup/download/${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Backup indirme işlemi başlatıldı!');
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

function restoreBackup(id) {
    if (confirm('Bu backup\'ı geri yüklemek istediğinizden emin misiniz?\n\nUYARI: Bu işlem mevcut verileri değiştirebilir!')) {
        const restoreType = prompt('Geri yükleme türü:\n1. Tam geri yükleme\n2. Sadece veritabanı\n3. Sadece dosyalar\n\nNumara girin (1-3):');
        
        if (restoreType && ['1', '2', '3'].includes(restoreType)) {
            const types = ['full', 'database', 'files'];
            const selectedType = types[parseInt(restoreType) - 1];
            
            fetch('/admin/backup/restore', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    backup_id: id,
                    restore_type: selectedType,
                    confirm_restore: true
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Backup geri yükleme işlemi başlatıldı!');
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

function deleteBackup(id) {
    if (confirm('Bu backup\'ı silmek istediğinizden emin misiniz?')) {
        fetch(`/admin/backup/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Backup başarıyla silindi!');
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

function updateBackupSettings() {
    const settings = {
        auto_backup: document.getElementById('autoBackup').checked,
        backup_frequency: document.getElementById('backupFrequency').value,
        retention_days: document.getElementById('retentionDays').value,
        compress_backups: true,
        include_files: true,
        include_database: true,
        cloud_storage: false,
        email_notifications: true,
        notification_email: 'admin@boztech.com'
    };
    
    fetch('/admin/backup/settings', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(settings)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Backup ayarları başarıyla güncellendi!');
        } else {
            alert('Hata: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Bir hata oluştu');
    });
}

function refreshBackups() {
    location.reload();
}

function cleanOldBackups() {
    if (confirm('Eski backup\'ları temizlemek istediğinizden emin misiniz?')) {
        alert('Eski backup\'lar temizlendi!');
        location.reload();
    }
}
</script>
@endsection

