@extends('vendor.layout')

@section('page-title', 'Adım 6: İçe Aktarma Sonuçları')
@section('page-subtitle', 'İçe aktarma tamamlandı!')

@section('content')
<div class="container-fluid">
    <!-- Wizard Progress -->
    <div class="wizard-progress mb-4">
        <div class="step completed">✓ 1. XML Yükle</div>
        <div class="step completed">✓ 2. Alan Tanımlama</div>
        <div class="step completed">✓ 3. Kategori Eşleştir</div>
        <div class="step completed">✓ 4. Ayarlar</div>
        <div class="step completed">✓ 5. İçe Aktar</div>
        <div class="step active">6. Sonuç</div>
    </div>

    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-check-circle text-success" style="font-size: 5rem;"></i>
            <h2 class="mt-3">İçe Aktarma Tamamlandı!</h2>
            
            <div class="row mt-5">
                <div class="col-md-3 col-6 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="text-primary">{{ $session->total_products ?? 0 }}</h3>
                            <p class="text-muted">Toplam Ürün</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 col-6 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="text-success">{{ $session->successful_products ?? 0 }}</h3>
                            <p class="text-muted">Başarılı</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 col-6 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="text-warning">{{ $session->skipped_products ?? 0 }}</h3>
                            <p class="text-muted">Atlanan</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 col-6 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="text-danger">{{ $session->failed_products ?? 0 }}</h3>
                            <p class="text-muted">Hatalı</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-12 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="text-info">{{ $session->created_at ? \Carbon\Carbon::parse($session->created_at)->diffForHumans() : '-' }}</h3>
                            <p class="text-muted">Süre</p>
                        </div>
                    </div>
                </div>
            </div>

            @if(($session->skipped_products ?? 0) > 0 || ($session->failed_products ?? 0) > 0)
            <div class="alert alert-warning mt-4">
                <h5 class="alert-heading">⚠️ Dikkat</h5>
                @if(($session->skipped_products ?? 0) > 0)
                <p class="mb-2"><strong>{{ $session->skipped_products }}</strong> ürün atlandi. Nedenler:</p>
                <ul class="mb-2">
                    <li>Boş veya tekrarlayan ürün ID'leri</li>
                    <li>Eşleştirilmemiş kategoriler</li>
                    <li>Boş kategori alanı</li>
                </ul>
                @endif
                @if(($session->failed_products ?? 0) > 0)
                <p class="mb-0"><strong>{{ $session->failed_products }}</strong> ürün başarısız oldu. Lütfen log dosyalarını kontrol edin.</p>
                @endif
            </div>

            @php
                $errorDetails = is_string($session->error_details) ? json_decode($session->error_details, true) : [];
            @endphp

            @if(!empty($errorDetails) && count($errorDetails) > 0)
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Hata Detayları</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-sm table-striped">
                            <thead class="sticky-top bg-light">
                                <tr>
                                    <th>#</th>
                                    <th>Ürün ID</th>
                                    <th>Ürün Adı</th>
                                    <th>Hata</th>
                                    <th>Zaman</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(array_slice($errorDetails, 0, 50) as $error)
                                <tr>
                                    <td>{{ $error['product_index'] ?? '-' }}</td>
                                    <td>{{ $error['product_id'] ?? '-' }}</td>
                                    <td>{{ \Illuminate\Support\Str::limit($error['product_name'] ?? '-', 30) }}</td>
                                    <td><small>{{ $error['error'] ?? '-' }}</small></td>
                                    <td><small>{{ isset($error['timestamp']) ? \Carbon\Carbon::parse($error['timestamp'])->format('H:i:s') : '-' }}</small></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @if(count($errorDetails) > 50)
                        <p class="text-muted text-center mb-0"><small>İlk 50 hata gösteriliyor. Toplam: {{ count($errorDetails) }} hata</small></p>
                        @endif
                    </div>
                </div>
            </div>
            @endif
            @endif

            <!-- Otomatik Güncelleme Ayarları -->
            <div class="card mt-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Otomatik Güncelleme Ayarları</h5>
                </div>
                <div class="card-body">
                    <form id="autoUpdateForm">
                        @csrf
                        <input type="hidden" name="session_id" value="{{ $session->id }}">
                        
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="autoUpdateEnabled" name="auto_update_enabled" 
                                       {{ ($session->auto_update_enabled ?? false) ? 'checked' : '' }}>
                                <label class="form-check-label" for="autoUpdateEnabled">
                                    <strong>XML'i otomatik olarak çekmek ister misiniz?</strong>
                                </label>
                            </div>
                            <small class="text-muted">Aktif edildiğinde, belirttiğiniz aralıklarla XML dosyası otomatik olarak indirilip güncellenecektir.</small>
                        </div>

                        <div id="autoUpdateSettings" style="display: {{ ($session->auto_update_enabled ?? false) ? 'block' : 'none' }};">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Güncelleme Aralığı (Dakika)</label>
                                    <input type="number" class="form-control" name="auto_update_interval_minutes" 
                                           value="{{ $session->auto_update_interval_minutes ?? 60 }}" 
                                           min="5" max="10080" step="5" required>
                                    <small class="text-muted">
                                        <i class="bi bi-info-circle"></i> 
                                        En az 5 dakika, en fazla 10080 dakika (7 gün). 
                                        Önerilen: 60 dakika (1 saat)
                                    </small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">XML URL veya IP Adresi</label>
                                    <input type="text" class="form-control" name="auto_update_xml_url" 
                                           value="{{ $session->auto_update_xml_url ?? $session->xml_url ?? '' }}" 
                                           placeholder="http://example.com/products.xml">
                                    <small class="text-muted">XML dosyasının bulunduğu URL veya IP adresi</small>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Kullanıcı Adı (Opsiyonel)</label>
                                    <input type="text" class="form-control" name="auto_update_username" 
                                           value="{{ $session->auto_update_username ?? '' }}" 
                                           placeholder="HTTP Basic Auth için">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Şifre (Opsiyonel)</label>
                                    <input type="password" class="form-control" name="auto_update_password" 
                                           placeholder="Şifre kaydedilmişse değiştirmek için girin">
                                    <small class="text-muted">Şifre kaydedilmişse boş bırakın, değiştirmek için yeni şifre girin</small>
                                </div>
                            </div>

                            @if($session->auto_update_enabled ?? false)
                            <div class="alert alert-info">
                                <h6 class="alert-heading"><i class="bi bi-info-circle"></i> Otomatik Güncelleme Durumu</h6>
                                <p class="mb-1">
                                    <strong>Durum:</strong> 
                                    <span class="badge bg-{{ ($session->auto_update_status ?? 'active') === 'active' ? 'success' : (($session->auto_update_status ?? 'active') === 'error' ? 'danger' : 'warning') }}">
                                        {{ ($session->auto_update_status ?? 'active') === 'active' ? 'Aktif' : (($session->auto_update_status ?? 'active') === 'error' ? 'Hata' : 'Duraklatıldı') }}
                                    </span>
                                </p>
                                @if($session->auto_update_last_run_at)
                                <p class="mb-1">
                                    <strong>Son Güncelleme:</strong> 
                                    {{ \Carbon\Carbon::parse($session->auto_update_last_run_at)->diffForHumans() }}
                                    ({{ \Carbon\Carbon::parse($session->auto_update_last_run_at)->format('d.m.Y H:i') }})
                                </p>
                                @endif
                                @if($session->auto_update_next_run_at)
                                <p class="mb-1">
                                    <strong>Sonraki Güncelleme:</strong> 
                                    {{ \Carbon\Carbon::parse($session->auto_update_next_run_at)->diffForHumans() }}
                                    ({{ \Carbon\Carbon::parse($session->auto_update_next_run_at)->format('d.m.Y H:i') }})
                                </p>
                                @endif
                                <p class="mb-0">
                                    <strong>Toplam Güncelleme:</strong> {{ $session->auto_update_total_runs ?? 0 }} kez
                                </p>
                                @if($session->auto_update_last_error)
                                <div class="mt-2">
                                    <strong class="text-danger">Son Hata:</strong>
                                    <small class="text-danger">{{ $session->auto_update_last_error }}</small>
                                </div>
                                @endif
                            </div>
                            @endif
                        </div>

                        <div id="autoUpdateStatus" class="mb-3"></div>

                        <button type="submit" class="btn btn-success btn-lg w-100" id="saveAutoUpdateBtn">
                            <i class="bi bi-save"></i> Otomatik Güncelleme Ayarlarını Kaydet
                        </button>
                    </form>
                </div>
            </div>

            <div class="mt-5">
                <a href="{{ route('vendor.products') }}" class="btn btn-primary btn-lg me-2">
                    <i class="bi bi-box"></i> Ürünleri Görüntüle
                </a>
                <a href="{{ route('vendor.xml-import.wizard.start') }}" class="btn btn-outline-secondary btn-lg">
                    <i class="bi bi-arrow-repeat"></i> Yeni İçe Aktarma
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.wizard-progress {
    display: flex;
    justify-content-between;
    padding: 20px 0;
}
.wizard-progress .step {
    flex: 1;
    text-align: center;
    padding: 10px;
    background: #f0f0f0;
    margin: 0 5px;
    border-radius: 8px;
    font-weight: 500;
}
.wizard-progress .step.active {
    background: var(--brand-primary);
    color: white;
}
.wizard-progress .step.completed {
    background: #28a745;
    color: white;
}
</style>

@endsection

@section('scripts')
<script>
// Otomatik güncelleme checkbox toggle
document.getElementById('autoUpdateEnabled').addEventListener('change', function() {
    const settingsDiv = document.getElementById('autoUpdateSettings');
    if (this.checked) {
        settingsDiv.style.display = 'block';
        // Required alanları zorunlu yap
        settingsDiv.querySelector('input[name="auto_update_interval_minutes"]').required = true;
        settingsDiv.querySelector('input[name="auto_update_xml_url"]').required = true;
    } else {
        settingsDiv.style.display = 'none';
        // Required alanları opsiyonel yap
        settingsDiv.querySelector('input[name="auto_update_interval_minutes"]').required = false;
        settingsDiv.querySelector('input[name="auto_update_xml_url"]').required = false;
    }
});

// Otomatik güncelleme formu
document.getElementById('autoUpdateForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const statusDiv = document.getElementById('autoUpdateStatus');
    const saveBtn = document.getElementById('saveAutoUpdateBtn');
    
    saveBtn.disabled = true;
    statusDiv.innerHTML = '<div class="alert alert-info"><i class="bi bi-hourglass-split"></i> Kaydediliyor...</div>';
    
    fetch('{{ route("vendor.xml-import.wizard.save-auto-update") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            statusDiv.innerHTML = '<div class="alert alert-success"><i class="bi bi-check-circle"></i> ' + data.message + '</div>';
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            statusDiv.innerHTML = '<div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> Hata: ' + data.message + '</div>';
            saveBtn.disabled = false;
        }
    })
    .catch(error => {
        statusDiv.innerHTML = '<div class="alert alert-danger"><i class="bi bi-x-circle"></i> Bir hata oluştu: ' + error.message + '</div>';
        saveBtn.disabled = false;
    });
});
</script>
@endsection

