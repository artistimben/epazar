@extends('vendor.layout')

@section('title', 'Otomatik Import')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">Otomatik Import</h2>
                    <p class="text-muted mb-0">Diğer sitelerden otomatik ürün içe aktarma ayarları</p>
                </div>
                <a href="{{ route('vendor.auto-import.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus me-2"></i>Yeni Otomatik Import
                </a>
            </div>

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="mb-0">{{ $importStats->total_imports ?? 0 }}</h4>
                                    <small>Toplam Import</small>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-arrow-repeat display-6"></i>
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
                                    <h4 class="mb-0">{{ $importStats->active_imports ?? 0 }}</h4>
                                    <small>Aktif Import</small>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-play-circle display-6"></i>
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
                                    <h4 class="mb-0">{{ $importStats->total_products_imported ?? 0 }}</h4>
                                    <small>Toplam Ürün</small>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-box display-6"></i>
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
                                    <h4 class="mb-0">{{ $importStats->last_run ? \Carbon\Carbon::parse($importStats->last_run)->diffForHumans() : 'Hiç' }}</h4>
                                    <small>Son Çalışma</small>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-clock display-6"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Auto Imports Table -->
            @if($autoImports->count() > 0)
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-arrow-repeat me-2"></i>Otomatik Import Ayarları
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Ad</th>
                                    <th>Kaynak</th>
                                    <th>Tür</th>
                                    <th>Sıklık</th>
                                    <th>Durum</th>
                                    <th>Toplam Ürün</th>
                                    <th>Son Çalışma</th>
                                    <th>Sonraki Çalışma</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($autoImports as $import)
                                <tr>
                                    <td>
                                        <div>
                                            <div class="fw-medium">{{ $import->name }}</div>
                                            @if($import->notes)
                                                <small class="text-muted">{{ Str::limit($import->notes, 50) }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @switch($import->source_type)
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
                                            <span class="text-truncate" style="max-width: 200px;" title="{{ $import->source_url }}">
                                                {{ parse_url($import->source_url, PHP_URL_HOST) }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            @switch($import->source_type)
                                                @case('xml_feed') XML Feed @break
                                                @case('api') API @break
                                                @case('url') URL @break
                                            @endswitch
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">
                                            @switch($import->import_frequency)
                                                @case('hourly') Saatlik @break
                                                @case('daily') Günlük @break
                                                @case('weekly') Haftalık @break
                                                @case('monthly') Aylık @break
                                            @endswitch
                                        </span>
                                    </td>
                                    <td>
                                        @if($import->is_active)
                                            <span class="badge bg-success">
                                                <i class="bi bi-play-circle me-1"></i>Aktif
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="bi bi-pause-circle me-1"></i>Pasif
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="fw-medium">{{ $import->total_imported }}</span>
                                    </td>
                                    <td>
                                        @if($import->last_run_at)
                                            <div>
                                                <div class="fw-medium">{{ \Carbon\Carbon::parse($import->last_run_at)->format('d.m.Y') }}</div>
                                                <small class="text-muted">{{ \Carbon\Carbon::parse($import->last_run_at)->format('H:i') }}</small>
                                            </div>
                                        @else
                                            <span class="text-muted">Hiç çalışmadı</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($import->next_run_at)
                                            <div>
                                                <div class="fw-medium">{{ \Carbon\Carbon::parse($import->next_run_at)->format('d.m.Y') }}</div>
                                                <small class="text-muted">{{ \Carbon\Carbon::parse($import->next_run_at)->format('H:i') }}</small>
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-outline-primary toggle-btn" 
                                                    data-id="{{ $import->id }}" 
                                                    data-active="{{ $import->is_active }}"
                                                    title="{{ $import->is_active ? 'Durdur' : 'Başlat' }}">
                                                @if($import->is_active)
                                                    <i class="bi bi-pause"></i>
                                                @else
                                                    <i class="bi bi-play"></i>
                                                @endif
                                            </button>
                                            <button class="btn btn-outline-success run-btn" 
                                                    data-id="{{ $import->id }}"
                                                    title="Şimdi Çalıştır">
                                                <i class="bi bi-arrow-right-circle"></i>
                                            </button>
                                            <a href="{{ route('vendor.auto-import.edit', $import->id) }}" 
                                               class="btn btn-outline-secondary" title="Düzenle">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="{{ route('vendor.auto-import.logs', $import->id) }}" 
                                               class="btn btn-outline-info" title="Logları Görüntüle">
                                                <i class="bi bi-list-ul"></i>
                                            </a>
                                            <button class="btn btn-outline-danger delete-btn" 
                                                    data-id="{{ $import->id }}"
                                                    data-name="{{ $import->name }}"
                                                    title="Sil">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @else
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="bi bi-arrow-repeat display-1 text-muted mb-3"></i>
                    <h5 class="text-muted">Henüz otomatik import ayarı yapılmamış</h5>
                    <p class="text-muted">Diğer sitelerden otomatik ürün çekmek için ilk ayarınızı oluşturun</p>
                    <a href="{{ route('vendor.auto-import.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus me-2"></i>Yeni Otomatik Import
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Otomatik Import Sil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p><strong id="deleteImportName"></strong> adlı otomatik import'u silmek istediğinizden emin misiniz?</p>
                <p class="text-danger"><small>Bu işlem geri alınamaz.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Sil</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle button functionality
    document.querySelectorAll('.toggle-btn').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.dataset.id;
            const isActive = this.dataset.active === '1';
            
            fetch(`/satici/auto-import/${id}/toggle`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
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
        });
    });

    // Run button functionality
    document.querySelectorAll('.run-btn').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.dataset.id;
            
            if (confirm('Bu otomatik import\'u şimdi çalıştırmak istediğinizden emin misiniz?')) {
                fetch(`/satici/auto-import/${id}/run`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Import işlemi başlatıldı');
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
        });
    });

    // Delete button functionality
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.dataset.id;
            const name = this.dataset.name;
            
            document.getElementById('deleteImportName').textContent = name;
            document.getElementById('confirmDelete').dataset.id = id;
            
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        });
    });

    document.getElementById('confirmDelete').addEventListener('click', function() {
        const id = this.dataset.id;
        
        fetch(`/satici/auto-import/${id}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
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
    });
});
</script>
@endsection
