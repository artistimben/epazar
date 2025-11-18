@extends('vendor.layout')

@section('page-title', 'Adım 1: XML Yükle')
@section('page-subtitle', 'XML dosyanızı yükleyerek başlayın')

@section('content')
<div class="container-fluid">
    <!-- Wizard Progress -->
    <div class="wizard-progress mb-4">
        <div class="step active">1. XML Yükle</div>
        <div class="step">2. Kategori Eşleştir</div>
        <div class="step">3. Alan Eşleştir</div>
        <div class="step">4. Ayarlar</div>
        <div class="step">5. İçe Aktar</div>
        <div class="step">6. Sonuç</div>
    </div>

    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h5 class="m-0"><i class="bi bi-cloud-upload me-2"></i>XML Dosyası Yükle</h5>
                </div>
                <div class="card-body">
                    <!-- Upload Method Selection -->
                    <ul class="nav nav-pills mb-4" id="uploadMethodTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="file-upload-tab" data-bs-toggle="tab" data-bs-target="#file-upload" type="button" role="tab" aria-controls="file-upload" aria-selected="true">
                                <i class="bi bi-file-earmark-arrow-up"></i> Dosya Yükle
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="url-upload-tab" data-bs-toggle="tab" data-bs-target="#url-upload" type="button" role="tab" aria-controls="url-upload" aria-selected="false">
                                <i class="bi bi-link-45deg"></i> URL/IP'den İndir
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="uploadMethodTabContent">
                        <!-- File Upload Tab -->
                        <div class="tab-pane fade show active" id="file-upload" role="tabpanel">
                            <form id="uploadForm" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="session_id" value="{{ $session }}">
                                <input type="hidden" name="upload_method" value="file">
                                
                                <div class="mb-4">
                                    <label class="form-label">XML Dosyası Seç</label>
                                    <input type="file" class="form-control" name="xml_file" accept=".xml" required>
                                    <small class="text-muted">Maksimum dosya boyutu: 100 MB</small>
                                </div>

                                <div id="upload-status" class="mb-3"></div>

                                <button type="submit" class="btn btn-primary btn-lg w-100" id="uploadBtn">
                                    <i class="bi bi-upload"></i> Yükle ve Devam Et
                                </button>
                            </form>
                        </div>

                        <!-- URL Upload Tab -->
                        <div class="tab-pane fade" id="url-upload" role="tabpanel">
                            <form id="urlUploadForm">
                                @csrf
                                <input type="hidden" name="session_id" value="{{ $session }}">
                                <input type="hidden" name="upload_method" value="url">
                                
                                <div class="mb-4">
                                    <label class="form-label">XML URL veya IP Adresi</label>
                                    <input type="text" class="form-control" name="xml_url" 
                                           placeholder="http://example.com/products.xml veya http://192.168.1.100/products.xml" 
                                           required>
                                    <small class="text-muted">
                                        <i class="bi bi-info-circle"></i> 
                                        HTTP veya HTTPS protokolü ile başlayan bir URL veya IP adresi girin. 
                                        Örnek: http://192.168.1.100/xml/products.xml
                                    </small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Kullanıcı Adı (Opsiyonel)</label>
                                    <input type="text" class="form-control" name="username" placeholder="HTTP Basic Auth için">
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Şifre (Opsiyonel)</label>
                                    <input type="password" class="form-control" name="password" placeholder="HTTP Basic Auth için">
                                </div>

                                <div id="url-upload-status" class="mb-3"></div>

                                <button type="submit" class="btn btn-primary btn-lg w-100" id="urlUploadBtn">
                                    <i class="bi bi-download"></i> İndir ve Devam Et
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.wizard-progress {
    display: flex;
    justify-content: space-between;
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
</style>

@endsection

@section('scripts')
<script>
// File Upload Form
document.getElementById('uploadForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const statusDiv = document.getElementById('upload-status');
    const uploadBtn = document.getElementById('uploadBtn');
    
    uploadBtn.disabled = true;
    statusDiv.innerHTML = '<div class="alert alert-info"><i class="bi bi-hourglass-split"></i> Yükleniyor ve analiz ediliyor...</div>';
    
    fetch('{{ route("vendor.xml-import.wizard.upload") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            statusDiv.innerHTML = '<div class="alert alert-success"><i class="bi bi-check-circle"></i> XML başarıyla yüklendi!</div>';
            setTimeout(() => {
                window.location.href = data.redirect;
            }, 1000);
        } else {
            statusDiv.innerHTML = '<div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> Hata: ' + data.message + '</div>';
            uploadBtn.disabled = false;
        }
    })
    .catch(error => {
        statusDiv.innerHTML = '<div class="alert alert-danger"><i class="bi bi-x-circle"></i> Bir hata oluştu: ' + error.message + '</div>';
        uploadBtn.disabled = false;
    });
});

// URL Upload Form
document.getElementById('urlUploadForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const statusDiv = document.getElementById('url-upload-status');
    const uploadBtn = document.getElementById('urlUploadBtn');
    
    uploadBtn.disabled = true;
    statusDiv.innerHTML = '<div class="alert alert-info"><i class="bi bi-hourglass-split"></i> XML dosyası indiriliyor ve analiz ediliyor...</div>';
    
    fetch('{{ route("vendor.xml-import.wizard.upload") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            statusDiv.innerHTML = '<div class="alert alert-success"><i class="bi bi-check-circle"></i> XML başarıyla indirildi ve yüklendi!</div>';
            setTimeout(() => {
                window.location.href = data.redirect;
            }, 1000);
        } else {
            statusDiv.innerHTML = '<div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> Hata: ' + data.message + '</div>';
            uploadBtn.disabled = false;
        }
    })
    .catch(error => {
        statusDiv.innerHTML = '<div class="alert alert-danger"><i class="bi bi-x-circle"></i> Bir hata oluştu: ' + error.message + '</div>';
        uploadBtn.disabled = false;
    });
});
</script>
@endsection

