@extends('vendor.layout')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2><i class="bi bi-clock-history"></i> İçe Aktarma Geçmişi</h2>
                <p class="text-muted">Tüm XML import işlemlerinizin geçmişi</p>
            </div>
            <a href="{{ route('vendor.xml-import.index') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Yeni İçe Aktarma
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('vendor.xml-import.logs') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Durum</label>
                    <select name="status" class="form-select">
                        <option value="">Tümü</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Tamamlandı</option>
                        <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>İşleniyor</option>
                        <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Başarısız</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tedarikçi</label>
                    <select name="provider" class="form-select">
                        <option value="">Tümü</option>
                        @foreach(config('xmlimport.providers') as $key => $provider)
                            <option value="{{ $key }}" {{ request('provider') === $key ? 'selected' : '' }}>
                                {{ $provider['name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">&nbsp;</label>
                    <div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-filter"></i> Filtrele
                        </button>
                        <a href="{{ route('vendor.xml-import.logs') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Temizle
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Logs Table -->
    <div class="card">
        <div class="card-body">
            @if($logs->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tedarikçi</th>
                            <th>Kaynak</th>
                            <th>Durum</th>
                            <th>İstatistikler</th>
                            <th>Süre</th>
                            <th>Tarih</th>
                            <th>İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $log)
                        <tr>
                            <td><strong>#{{ $log->id }}</strong></td>
                            <td>
                                <span class="badge bg-secondary">{{ strtoupper($log->provider) }}</span>
                            </td>
                            <td>
                                @if($log->source_type === 'file')
                                    <i class="bi bi-file-earmark"></i> Dosya
                                @else
                                    <i class="bi bi-link-45deg"></i> URL
                                @endif
                                <br>
                                <small class="text-muted">{{ basename($log->source_path) }}</small>
                            </td>
                            <td>
                                @if($log->status === 'completed')
                                    <span class="badge bg-success">Tamamlandı</span>
                                @elseif($log->status === 'processing')
                                    <span class="badge bg-info">
                                        <span class="spinner-border spinner-border-sm"></span> İşleniyor
                                    </span>
                                @elseif($log->status === 'failed')
                                    <span class="badge bg-danger">Başarısız</span>
                                @else
                                    <span class="badge bg-warning">{{ ucfirst($log->status) }}</span>
                                @endif
                            </td>
                            <td>
                                <small>
                                    <i class="bi bi-plus-circle text-success"></i> {{ $log->created_products ?? 0 }} Yeni<br>
                                    <i class="bi bi-arrow-repeat text-info"></i> {{ $log->updated_products ?? 0 }} Güncellendi<br>
                                    <i class="bi bi-x-circle text-danger"></i> {{ $log->failed_products ?? 0 }} Hatalı
                                </small>
                            </td>
                            <td>
                                @if($log->processing_time)
                                    {{ round($log->processing_time, 2) }}s
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                {{ $log->created_at->format('d.m.Y H:i') }}
                                <br>
                                <small class="text-muted">{{ $log->created_at->diffForHumans() }}</small>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('vendor.xml-import.log', $log->id) }}" class="btn btn-info" title="Detaylar">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if($log->status === 'failed')
                                    <button class="btn btn-warning retry-import" data-id="{{ $log->id }}" title="Tekrar Dene">
                                        <i class="bi bi-arrow-clockwise"></i>
                                    </button>
                                    @endif
                                    <button class="btn btn-danger delete-log" data-id="{{ $log->id }}" title="Sil">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                {{ $logs->links() }}
            </div>
            @else
            <div class="alert alert-info text-center">
                <i class="bi bi-info-circle"></i> Henüz içe aktarma işlemi bulunmuyor.
            </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Retry import
    document.querySelectorAll('.retry-import').forEach(btn => {
        btn.addEventListener('click', function() {
            if (!confirm('Bu import işlemini tekrar denemek istediğinizden emin misiniz?')) {
                return;
            }
            
            const importId = this.dataset.id;
            
            fetch(`{{ url('satici/xml-import') }}/${importId}/retry`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message);
                if (data.success) {
                    location.reload();
                }
            })
            .catch(error => {
                alert('Bir hata oluştu: ' + error.message);
            });
        });
    });

    // Delete log
    document.querySelectorAll('.delete-log').forEach(btn => {
        btn.addEventListener('click', function() {
            if (!confirm('Bu kaydı silmek istediğinizden emin misiniz?')) {
                return;
            }
            
            const importId = this.dataset.id;
            
            fetch(`{{ url('satici/xml-import') }}/${importId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message);
                if (data.success) {
                    location.reload();
                }
            })
            .catch(error => {
                alert('Bir hata oluştu: ' + error.message);
            });
        });
    });

    // Auto-refresh processing imports every 10 seconds
    setInterval(() => {
        const hasProcessing = document.querySelector('.badge .spinner-border');
        if (hasProcessing) {
            location.reload();
        }
    }, 10000);
});
</script>
@endsection

