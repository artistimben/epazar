@extends('vendor.layout')

@section('title', 'XML İçe Aktarma Detayları')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">XML İçe Aktarma Detayları</h2>
                    <p class="text-muted mb-0">{{ $import->original_filename }}</p>
                </div>
                <a href="{{ route('vendor.xml-import.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Geri Dön
                </a>
            </div>

            <!-- Import Info -->
            <div class="row mb-4">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-info-circle me-2"></i>İçe Aktarma Bilgileri
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-borderless table-sm">
                                        <tr>
                                            <td><strong>Dosya Adı:</strong></td>
                                            <td>{{ $import->original_filename }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>İçe Aktarma Türü:</strong></td>
                                            <td>
                                                <span class="badge bg-info">
                                                    @switch($import->import_type)
                                                        @case('products') Ürünler @break
                                                        @case('categories') Kategoriler @break
                                                        @case('full') Tam İçe Aktarma @break
                                                    @endswitch
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Durum:</strong></td>
                                            <td>
                                                @switch($import->status)
                                                    @case('processing')
                                                        <span class="badge bg-warning">
                                                            <i class="bi bi-hourglass-split me-1"></i>İşleniyor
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
                                        </tr>
                                        <tr>
                                            <td><strong>Oluşturulma:</strong></td>
                                            <td>{{ $import->created_at->format('d.m.Y H:i:s') }}</td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-borderless table-sm">
                                        <tr>
                                            <td><strong>Otomatik Aktif:</strong></td>
                                            <td>
                                                @if($import->auto_activate)
                                                    <span class="badge bg-success">Evet</span>
                                                @else
                                                    <span class="badge bg-secondary">Hayır</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Mevcut Güncelle:</strong></td>
                                            <td>
                                                @if($import->update_existing)
                                                    <span class="badge bg-success">Evet</span>
                                                @else
                                                    <span class="badge bg-secondary">Hayır</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Güncellenme:</strong></td>
                                            <td>{{ $import->updated_at->format('d.m.Y H:i:s') }}</td>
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
                                <i class="bi bi-bar-chart me-2"></i>İstatistikler
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6 mb-3">
                                    <div class="border-end">
                                        <h4 class="text-primary mb-1">{{ $import->total_items }}</h4>
                                        <small class="text-muted">Toplam Öğe</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <h4 class="text-info mb-1">{{ $import->processed_items }}</h4>
                                    <small class="text-muted">İşlenen</small>
                                </div>
                                <div class="col-6">
                                    <div class="border-end">
                                        <h4 class="text-success mb-1">{{ $import->successful_items }}</h4>
                                        <small class="text-muted">Başarılı</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <h4 class="text-danger mb-1">{{ $import->failed_items }}</h4>
                                    <small class="text-muted">Başarısız</small>
                                </div>
                            </div>
                            
                            @if($import->total_items > 0)
                            <div class="mt-3">
                                <div class="progress">
                                    <div class="progress-bar bg-success" role="progressbar" 
                                         style="width: {{ ($import->successful_items / $import->total_items) * 100 }}%">
                                        {{ round(($import->successful_items / $import->total_items) * 100, 1) }}%
                                    </div>
                                    <div class="progress-bar bg-danger" role="progressbar" 
                                         style="width: {{ ($import->failed_items / $import->total_items) * 100 }}%">
                                        {{ round(($import->failed_items / $import->total_items) * 100, 1) }}%
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Error Log -->
            @if(!empty($errors) || !empty($warnings))
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-exclamation-triangle me-2"></i>Hata ve Uyarı Kayıtları
                    </h5>
                </div>
                <div class="card-body">
                    @if(!empty($errors))
                    <div class="alert alert-danger">
                        <i class="bi bi-x-circle me-2"></i>
                        Bu içe aktarma işleminde {{ count($errors) }} hata oluştu.
                    </div>
                    
                    <h6 class="text-danger mb-3">Hatalar:</h6>
                    <div class="table-responsive mb-4">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th width="50">#</th>
                                    <th>Hata Mesajı</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($errors as $index => $error)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <code class="text-danger">{{ $error }}</code>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif

                    @if(!empty($warnings))
                    <h6 class="text-warning mb-3">Uyarılar:</h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th width="50">#</th>
                                    <th>Uyarı Mesajı</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($warnings as $index => $warning)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <code class="text-warning">{{ $warning }}</code>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Success Message -->
            @if($import->status === 'completed' && $import->successful_items > 0)
            <div class="card">
                <div class="card-body">
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle me-2"></i>
                        <strong>Başarılı!</strong> {{ $import->successful_items }} öğe başarıyla içe aktarıldı.
                        @if($import->import_type === 'products' || $import->import_type === 'full')
                            <a href="{{ route('vendor.products') }}" class="alert-link ms-2">
                                Ürünleri görüntüle <i class="bi bi-arrow-right"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Auto-refresh if still processing
@if($import->status === 'processing')
setTimeout(function() {
    location.reload();
}, 3000);
@endif
</script>
@endsection
