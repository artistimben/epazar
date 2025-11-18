@extends('vendor.layout')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2><i class="bi bi-file-earmark-text"></i> İçe Aktarma Detayı #{{ $log->id }}</h2>
                <p class="text-muted">{{ $log->created_at->format('d F Y, H:i') }}</p>
            </div>
            <a href="{{ route('vendor.xml-import.logs') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Geri Dön
            </a>
        </div>
    </div>

    <!-- Status Card -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <h6 class="text-muted">Durum</h6>
                            @if($log->status === 'completed')
                                <h4><span class="badge bg-success">Tamamlandı</span></h4>
                            @elseif($log->status === 'processing')
                                <h4><span class="badge bg-info">İşleniyor</span></h4>
                            @elseif($log->status === 'failed')
                                <h4><span class="badge bg-danger">Başarısız</span></h4>
                            @else
                                <h4><span class="badge bg-warning">{{ ucfirst($log->status) }}</span></h4>
                            @endif
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted">Tedarikçi</h6>
                            <h4><span class="badge bg-secondary">{{ strtoupper($log->provider) }}</span></h4>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted">Kaynak Tipi</h6>
                            <h4>
                                @if($log->source_type === 'file')
                                    <i class="bi bi-file-earmark"></i> Dosya
                                @else
                                    <i class="bi bi-link-45deg"></i> URL
                                @endif
                            </h4>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted">İşlem Süresi</h6>
                            <h4>
                                @if($log->processing_time)
                                    {{ round($log->processing_time, 2) }} saniye
                                @else
                                    -
                                @endif
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body text-center">
                    <h6 class="card-title">Yeni Ürünler</h6>
                    <h2>{{ $log->created_products ?? 0 }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body text-center">
                    <h6 class="card-title">Güncellenen Ürünler</h6>
                    <h2>{{ $log->updated_products ?? 0 }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-danger">
                <div class="card-body text-center">
                    <h6 class="card-title">Hatalı Ürünler</h6>
                    <h2>{{ $log->failed_products ?? 0 }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body text-center">
                    <h6 class="card-title">Atlanan Ürünler</h6>
                    <h2>{{ $log->skipped_products ?? 0 }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Source Information -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Kaynak Bilgisi</h5>
        </div>
        <div class="card-body">
            <table class="table table-borderless">
                <tr>
                    <th width="200">Kaynak Yolu:</th>
                    <td><code>{{ $log->source_path }}</code></td>
                </tr>
                <tr>
                    <th>Başlangıç Zamanı:</th>
                    <td>{{ $log->started_at ? $log->started_at->format('d.m.Y H:i:s') : '-' }}</td>
                </tr>
                <tr>
                    <th>Bitiş Zamanı:</th>
                    <td>{{ $log->completed_at ? $log->completed_at->format('d.m.Y H:i:s') : '-' }}</td>
                </tr>
                <tr>
                    <th>Toplam İşlenen Ürün:</th>
                    <td>{{ $log->total_products ?? 0 }}</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Import Settings -->
    @if($log->import_settings)
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">İçe Aktarma Ayarları</h5>
        </div>
        <div class="card-body">
            <pre class="bg-light p-3 rounded">{{ json_encode($log->import_settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
        </div>
    </div>
    @endif

    <!-- Error Messages -->
    @if($log->status === 'failed' && $log->error_message)
    <div class="card mb-4 border-danger">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Hata Mesajı</h5>
        </div>
        <div class="card-body">
            <pre class="text-danger mb-0">{{ $log->error_message }}</pre>
        </div>
    </div>
    @endif

    <!-- Error Details -->
    @if($log->error_details)
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Hata Detayları</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Satır</th>
                            <th>Ürün ID</th>
                            <th>Hata</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($log->error_details as $error)
                        <tr>
                            <td>{{ $error['line'] ?? '-' }}</td>
                            <td>{{ $error['product_id'] ?? '-' }}</td>
                            <td>{{ $error['error'] ?? $error['message'] ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- Actions -->
    <div class="card">
        <div class="card-body">
            <div class="d-flex gap-2">
                @if($log->status === 'failed')
                <button class="btn btn-warning" onclick="retryImport({{ $log->id }})">
                    <i class="bi bi-arrow-clockwise"></i> Tekrar Dene
                </button>
                @endif
                <button class="btn btn-danger" onclick="deleteLog({{ $log->id }})">
                    <i class="bi bi-trash"></i> Kaydı Sil
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function retryImport(importId) {
    if (!confirm('Bu import işlemini tekrar denemek istediğinizden emin misiniz?')) {
        return;
    }
    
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
            window.location.href = '{{ route('vendor.xml-import.logs') }}';
        }
    })
    .catch(error => {
        alert('Bir hata oluştu: ' + error.message);
    });
}

function deleteLog(importId) {
    if (!confirm('Bu kaydı silmek istediğinizden emin misiniz?')) {
        return;
    }
    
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
            window.location.href = '{{ route('vendor.xml-import.logs') }}';
        }
    })
    .catch(error => {
        alert('Bir hata oluştu: ' + error.message);
    });
}
</script>
@endsection

