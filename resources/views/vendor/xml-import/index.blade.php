@extends('vendor.layout')

@section('page-title', 'Gelişmiş XML Entegrasyonu')
@section('page-subtitle', 'XML dosyalarından ürün içe aktarın')

@section('content')
<div class="container-fluid">
    @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            {{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Header Buttons -->
    <div class="d-flex justify-content-end align-items-center mb-4">
        <div class="d-flex align-items-center gap-2">
            <select class="form-select" id="importSelector" style="width: 250px;">
                <option value="">İçe aktarmayı seçin:</option>
                @foreach($imports as $import)
                    <option value="{{ $import->id }}">{{ $import->name }}</option>
                @endforeach
            </select>
            <button class="btn btn-primary" onclick="createNewImport()">
                <i class="bi bi-plus-lg"></i> Yeni içe aktarma ekle
            </button>
            <button class="btn btn-success" onclick="saveImport()">
                <i class="bi bi-save"></i> İçe aktarmayı kaydet
            </button>
        </div>
    </div>

    <!-- Steps Navigation -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between position-relative">
                        <div class="step-item active" id="step1">
                            <div class="step-circle">
                                <span class="step-number">1</span>
                            </div>
                            <div class="step-content">
                                <div class="step-title">Ayarı içe aktar</div>
                                <div class="step-subtitle">Ana besleme ayarı</div>
                            </div>
                        </div>
                        <div class="step-item" id="step2">
                            <div class="step-circle">
                                <span class="step-number">2</span>
                            </div>
                            <div class="step-content">
                                <div class="step-title">Etiket ayarları</div>
                                <div class="step-subtitle">Ürün verilerine etiket atayın</div>
                            </div>
                        </div>
                        <div class="step-item" id="step3">
                            <div class="step-circle">
                                <span class="step-number">3</span>
                            </div>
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
        <!-- Left Panel -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h6 class="m-0 fw-bold">
                        <i class="bi bi-gear me-2"></i>
                        Ana ayar
                    </h6>
                </div>
                <div class="card-body">
                    <form id="mainSettingsForm">
                        @csrf
                        <input type="hidden" id="import_id" name="import_id">
                        <input type="hidden" id="import_name" name="name" value="Yeni Import">

                        <!-- XML Connection -->
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label class="form-label">XML Kaynağı</label>
                                
                                <!-- Tab Navigation -->
                                <ul class="nav nav-tabs mb-3" id="xmlSourceTab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="url-tab" data-bs-toggle="tab" data-bs-target="#url-panel" type="button" role="tab">
                                            <i class="bi bi-link-45deg me-1"></i>URL'den
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="file-tab" data-bs-toggle="tab" data-bs-target="#file-panel" type="button" role="tab">
                                            <i class="bi bi-upload me-1"></i>Dosya Yükle
                                        </button>
                                    </li>
                                </ul>
                                
                                <!-- Tab Content -->
                                <div class="tab-content" id="xmlSourceTabContent">
                                    <!-- URL Panel -->
                                    <div class="tab-pane fade show active" id="url-panel" role="tabpanel">
                                        <label for="xml_url" class="form-label">XML dosyasına bağlantı</label>
                                        <div class="input-group">
                                            <input type="url" class="form-control" id="xml_url" name="xml_url" 
                                                   placeholder="XML dosya URL'si">
                                            <button class="btn btn-outline-secondary" type="button" onclick="downloadXml()">
                                                <i class="bi bi-download"></i> İndir
                                            </button>
                                        </div>
                                        <small class="text-muted">Örnek: https://example.com/products.xml</small>
                                    </div>
                                    
                                    <!-- File Upload Panel -->
                                    <div class="tab-pane fade" id="file-panel" role="tabpanel">
                                        <label for="xml_file" class="form-label">XML Dosyası Seç</label>
                                        <input type="file" class="form-control mb-2" id="xml_file" name="xml_file" 
                                               accept=".xml,application/xml,text/xml" onchange="handleFileSelect(event)">
                                        <button class="btn btn-primary w-100" type="button" onclick="uploadXmlFile()" id="uploadBtn" disabled>
                                            <i class="bi bi-cloud-upload"></i> Yükle ve Analiz Et
                                        </button>
                                        <small class="text-muted d-block mt-2">Maksimum dosya boyutu: 50 MB (.xml uzantılı dosya)</small>
                                    </div>
                                </div>
                                
                                <div id="xml-status" class="mt-2"></div>
                            </div>
                        </div>

                        <!-- Download Images -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Görüntüleri indirin ve kontrol edin</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="download_images" id="download_images_yes" value="1" checked>
                                    <label class="form-check-label" for="download_images_yes">
                                        Evet
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="download_images" id="download_images_no" value="0">
                                    <label class="form-check-label" for="download_images_no">
                                        Hayır
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="import_parts" class="form-label">Bölünmüş içe aktarma</label>
                                <input type="number" class="form-control" id="import_parts" name="import_parts" value="1" min="1">
                            </div>
                        </div>

                        <!-- Product Tag & Primary Key -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="product_tag" class="form-label">Ürün etiketini öğelerle tekrarla</label>
                                <input type="text" class="form-control" id="product_tag" name="product_tag" value="SHOP" required>
                            </div>

                            <div class="col-md-6">
                                <label for="primary_key" class="form-label">Benzersiz Ürün ID veya Ürün Kodu</label>
                                <input type="text" class="form-control" id="primary_key" name="primary_key" value="product_id" required>
                            </div>
                        </div>

                        <!-- Multiple Feed & Language -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Çoklu besleme aktif</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="multiple_feed" id="multiple_feed_yes" value="1">
                                    <label class="form-check-label" for="multiple_feed_yes">
                                        Evet
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="multiple_feed" id="multiple_feed_no" value="0" checked>
                                    <label class="form-check-label" for="multiple_feed_no">
                                        Hayır
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="global_language" class="form-label">Küresel dil</label>
                                <select class="form-select" id="global_language" name="global_language">
                                    <option value="tr" selected>Türkçe</option>
                                    <option value="en">English</option>
                                </select>
                            </div>
                        </div>

                        <!-- Out of Stock Status -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="out_of_stock_status" class="form-label">Stokta yok durumu</label>
                                <select class="form-select" id="out_of_stock_status" name="out_of_stock_status">
                                    <option value="2-3_days" selected>2-3 gün içinde</option>
                                    <option value="out_of_stock">Stokta yok</option>
                                    <option value="preorder">Ön sipariş</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="tax_class" class="form-label">Vergi sınıfı</label>
                                <select class="form-select" id="tax_class" name="tax_class">
                                    <option value="none" selected>Yok</option>
                                    <option value="standard">Standart (%20)</option>
                                    <option value="reduced">İndirimli (%10)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Length & Weight Class -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="length_class" class="form-label">Uzunluk sınıfı</label>
                                <select class="form-select" id="length_class" name="length_class">
                                    <option value="centimeter" selected>Santimetre</option>
                                    <option value="meter">Metre</option>
                                    <option value="inch">İnç</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="weight_class" class="form-label">Ağırlık sınıfı</label>
                                <select class="form-select" id="weight_class" name="weight_class">
                                    <option value="kilogram" selected>Kilogram</option>
                                    <option value="gram">Gram</option>
                                    <option value="pound">Pound</option>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right Panel -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="m-0 fw-bold">
                        <i class="bi bi-info-circle me-2"></i>
                        Bilgi
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Toplam çalışan:</strong>
                        <span id="info-total-workers">-</span>
                    </div>
                    <div class="mb-3">
                        <strong>XML boyutu:</strong>
                        <span id="info-xml-size">0 MB</span>
                    </div>
                    <div class="mb-3">
                        <strong>XMLdeki Ürünler:</strong>
                        <span id="info-xml-products">-</span>
                    </div>
                    <div class="mb-3">
                        <strong>Son içe aktarma zamanı:</strong>
                        <span id="info-last-import">-</span>
                    </div>
                    <div class="mb-3">
                        <strong>Son içe aktarma başlangıcı:</strong>
                        <span id="info-last-start">-</span>
                    </div>
                    <div class="mb-3">
                        <strong>Son içe aktarma sonu:</strong>
                        <span id="info-last-end">-</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let currentImport = null;

// Import selector değiştiğinde
document.getElementById('importSelector').addEventListener('change', function() {
    const importId = this.value;
    if (importId) {
        loadImport(importId);
    } else {
        resetForm();
    }
});

// Yeni import oluştur
function createNewImport() {
    resetForm();
    currentImport = null;
}

// Import kaydet
function saveImport() {
    const formData = new FormData(document.getElementById('mainSettingsForm'));
    const importId = document.getElementById('import_id').value;
    
    // Eğer yeni import ise, name alanını ekle
    if (!importId) {
        const importName = document.getElementById('import_name').value;
        formData.append('name', importName);
    }
    
    const url = importId ? 
        `{{ route('vendor.xml-import.index') }}/${importId}` : 
        `{{ route('vendor.xml-import.store') }}`;
    
    const method = importId ? 'PUT' : 'POST';
    
    // PUT metodunu simüle et
    if (method === 'PUT') {
        formData.append('_method', 'PUT');
    }
    
    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Kayıt başarılı!');
            
            // Eğer yeni import ise, import_id'yi güncelle ve selector'a ekle
            if (!importId && data.import) {
                document.getElementById('import_id').value = data.import.id;
                
                // Selector'a ekle
                const selector = document.getElementById('importSelector');
                const option = new Option(data.import.name, data.import.id, true, true);
                selector.add(option);
            } else {
                window.location.reload();
            }
        } else {
            alert('Hata: ' + (data.message || 'Bilinmeyen hata'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Bir hata oluştu');
    });
}

// XML indir
function downloadXml() {
    const xmlUrl = document.getElementById('xml_url').value;
    const importId = document.getElementById('import_id').value;
    
    if (!xmlUrl) {
        alert('Lütfen XML URL\'si girin');
        return;
    }
    
    if (!importId) {
        alert('Lütfen önce içe aktarmayı kaydedin');
        return;
    }
    
    const statusDiv = document.getElementById('xml-status');
    statusDiv.innerHTML = '<div class="spinner-border spinner-border-sm text-primary" role="status"></div> İndiriliyor...';
    
    fetch(`{{ route('vendor.xml-import.index') }}/${importId}/download-xml`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            statusDiv.innerHTML = '<div class="alert alert-success">XML başarıyla indirildi!</div>';
            if (data.data) {
                document.getElementById('info-xml-size').textContent = data.data.xml_size_mb + ' MB';
                document.getElementById('info-xml-products').textContent = data.data.total_products;
            }
        } else {
            statusDiv.innerHTML = '<div class="alert alert-danger">Hata: ' + data.message + '</div>';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        statusDiv.innerHTML = '<div class="alert alert-danger">Bir hata oluştu</div>';
    });
}

// Dosya seçildiğinde
function handleFileSelect(event) {
    const file = event.target.files[0];
    const uploadBtn = document.getElementById('uploadBtn');
    
    if (file) {
        // Dosya boyutu kontrolü (50 MB)
        const maxSize = 50 * 1024 * 1024; // 50 MB in bytes
        if (file.size > maxSize) {
            alert('Dosya boyutu 50 MB\'den büyük olamaz!');
            event.target.value = '';
            uploadBtn.disabled = true;
            return;
        }
        
        // Dosya tipi kontrolü
        if (!file.name.endsWith('.xml')) {
            alert('Lütfen sadece .xml uzantılı dosya yükleyin!');
            event.target.value = '';
            uploadBtn.disabled = true;
            return;
        }
        
        uploadBtn.disabled = false;
    } else {
        uploadBtn.disabled = true;
    }
}

// XML dosyası yükle
function uploadXmlFile() {
    const fileInput = document.getElementById('xml_file');
    let importId = document.getElementById('import_id').value;
    const statusDiv = document.getElementById('xml-status');
    
    if (!fileInput.files || !fileInput.files[0]) {
        alert('Lütfen bir dosya seçin');
        return;
    }
    
    // Eğer import yoksa otomatik oluştur
    if (!importId) {
        statusDiv.innerHTML = '<div class="spinner-border spinner-border-sm text-primary" role="status"></div> İçe aktarma oluşturuluyor...';
        
        // Önce import'u kaydet
        const formData = new FormData(document.getElementById('mainSettingsForm'));
        formData.append('name', 'Yeni XML Import - ' + new Date().toLocaleString('tr-TR'));
        
        fetch('{{ route('vendor.xml-import.store') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.import) {
                importId = data.import.id;
                document.getElementById('import_id').value = importId;
                
                // Selector'a ekle
                const selector = document.getElementById('importSelector');
                const option = new Option(data.import.name, data.import.id, true, true);
                selector.add(option);
                
                // Şimdi dosyayı yükle
                uploadXmlFileActual(importId, fileInput, statusDiv);
            } else {
                statusDiv.innerHTML = '<div class="alert alert-danger">Import oluşturulamadı: ' + (data.message || 'Bilinmeyen hata') + '</div>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            statusDiv.innerHTML = '<div class="alert alert-danger">Bir hata oluştu</div>';
        });
        
        return;
    }
    
    // Import varsa direkt yükle
    uploadXmlFileActual(importId, fileInput, statusDiv);
}

// Gerçek yükleme fonksiyonu
function uploadXmlFileActual(importId, fileInput, statusDiv) {
    
    const file = fileInput.files[0];
    const formData = new FormData();
    formData.append('xml_file', file);
    formData.append('_token', document.querySelector('input[name="_token"]').value);
    
    statusDiv.innerHTML = '<div class="spinner-border spinner-border-sm text-primary" role="status"></div> Yükleniyor...';
    document.getElementById('uploadBtn').disabled = true;
    
    fetch(`{{ route('vendor.xml-import.index') }}/${importId}/upload-file`, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            statusDiv.innerHTML = '<div class="alert alert-success">XML başarıyla yüklendi ve analiz edildi!</div>';
            if (data.data) {
                document.getElementById('info-xml-size').textContent = data.data.xml_size_mb + ' MB';
                document.getElementById('info-xml-products').textContent = data.data.total_products;
            }
            // Dosya inputunu temizle
            fileInput.value = '';
            document.getElementById('uploadBtn').disabled = true;
        } else {
            statusDiv.innerHTML = '<div class="alert alert-danger">Hata: ' + data.message + '</div>';
            document.getElementById('uploadBtn').disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        statusDiv.innerHTML = '<div class="alert alert-danger">Bir hata oluştu</div>';
        document.getElementById('uploadBtn').disabled = false;
    });
}

// Import yükle
function loadImport(importId) {
    fetch(`{{ route('vendor.xml-import.index') }}/${importId}/status`)
    .then(response => response.json())
    .then(data => {
        if (data.success && data.import) {
            const imp = data.import;
            document.getElementById('import_id').value = importId;
            document.getElementById('xml_url').value = imp.xml_url || '';
            document.getElementById('import_parts').value = imp.import_parts || 1;
            document.getElementById('product_tag').value = imp.product_tag || 'SHOP';
            document.getElementById('primary_key').value = imp.primary_key || 'product_id';
            
            // Update info panel
            document.getElementById('info-xml-size').textContent = (imp.xml_size_mb || 0) + ' MB';
            document.getElementById('info-xml-products').textContent = imp.total_products || '-';
            document.getElementById('info-last-import').textContent = imp.last_import_time || '-';
        }
    })
    .catch(error => {
        console.error('Error loading import:', error);
    });
}

// Formu sıfırla
function resetForm() {
    document.getElementById('mainSettingsForm').reset();
    document.getElementById('import_id').value = '';
    document.getElementById('xml-status').innerHTML = '';
}
</script>
@endsection

@section('styles')
<style>
.card {
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
}

.card-header {
    background: white;
    border-bottom: 1px solid var(--brand-border);
}

.step-item {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
}

.step-item:not(:last-child)::after {
    content: '';
    position: absolute;
    top: 25px;
    left: 60%;
    width: 80%;
    height: 2px;
    background: #e0e0e0;
    z-index: 0;
}

.step-item.active:not(:last-child)::after {
    background: var(--brand-primary);
}

.step-circle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: #e0e0e0;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 10px;
    z-index: 1;
    position: relative;
}

.step-item.active .step-circle {
    background: var(--brand-primary);
    color: white;
}

.step-number {
    font-size: 20px;
    font-weight: bold;
}

.step-content {
    text-align: center;
}

.step-title {
    font-weight: 600;
    font-size: 14px;
    margin-bottom: 4px;
}

.step-subtitle {
    font-size: 12px;
    color: #666;
}
</style>
@endsection
