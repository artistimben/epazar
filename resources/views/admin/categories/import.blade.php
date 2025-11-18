@extends('layouts.admin')

@section('title', 'Kategori İçe Aktar')
@section('page-title', 'Kategori İçe Aktar')
@section('page-description', 'E-ticaret platformlarından kategori verilerini içe aktarın')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Statistics -->
        <div class="col-12 mb-4">
            <div class="row">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Toplam Kategori
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['total']) }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="bi bi-folder2 fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Pazaryeri Platformu
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['marketplace'] ?? 0) }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="bi bi-cart fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        N11
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['n11']) }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="bi bi-shop fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        Manuel
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['manual']) }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="bi bi-pencil fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Import Form -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="bi bi-upload me-2"></i>Kategori Verisi İçe Aktar
                    </h6>
                </div>
                <div class="card-body">
                    <form id="importForm" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="source" class="form-label">Kaynak Platform</label>
                            <select class="form-select" id="source" name="source" required>
                                <option value="marketplace" selected>Pazaryeri Platformu</option>
                                <option value="n11">N11</option>
                                <option value="hepsiburada">Hepsiburada</option>
                                <option value="other">Diğer</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">İçe Aktarma Yöntemi</label>
                            <div class="btn-group w-100" role="group">
                                <input type="radio" class="btn-check" name="import_method" id="method_file" value="file" checked>
                                <label class="btn btn-outline-primary" for="method_file">
                                    <i class="bi bi-file-earmark-arrow-up me-2"></i>Dosya Yükle
                                </label>

                                <input type="radio" class="btn-check" name="import_method" id="method_paste" value="paste">
                                <label class="btn btn-outline-primary" for="method_paste">
                                    <i class="bi bi-clipboard me-2"></i>JSON Yapıştır
                                </label>
                            </div>
                        </div>

                        <!-- File Upload Method -->
                        <div id="file_method" class="import-method">
                            <div class="mb-3">
                                <label for="json_file" class="form-label">JSON Dosyası</label>
                                <input type="file" class="form-control" id="json_file" name="json_file" accept=".json">
                                <small class="text-muted">E-ticaret platformlarından aldığınız kategori JSON dosyasını yükleyin</small>
                            </div>
                        </div>

                        <!-- Paste Method -->
                        <div id="paste_method" class="import-method" style="display: none;">
                            <div class="mb-3">
                                <label for="json_content" class="form-label">JSON İçeriği</label>
                                <textarea class="form-control font-monospace" id="json_content" name="json_content" 
                                          rows="10" placeholder='{"categories": [...]}'></textarea>
                                <small class="text-muted">JSON formatındaki kategori verisini buraya yapıştırın</small>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Önemli:</strong> Sistem kategorileri hiyerarşik olarak işleyecek ve seviyelerine göre (level) ekleyecektir.
                            Alt kategoriler otomatik olarak doğru parent ile ilişkilendirilecektir.
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-cloud-upload me-2"></i>İçe Aktarmayı Başlat
                            </button>
                            <a href="{{ route('admin.categories') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Kategorilere Dön
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Instructions -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="bi bi-question-circle me-2"></i>Nasıl Kullanılır?
                    </h6>
                </div>
                <div class="card-body">
                    <h6 class="font-weight-bold">Pazaryeri Platformları İçin:</h6>
                    <ol class="small mb-3">
                        <li>Pazaryeri kategori API'sinden JSON alın</li>
                        <li>Dosyayı bilgisayarınıza kaydedin</li>
                        <li>Buradan yükleyin veya içeriği yapıştırın</li>
                    </ol>

                    <h6 class="font-weight-bold">N11 İçin:</h6>
                    <ol class="small mb-3">
                        <li>N11 kategori listesini JSON formatında alın</li>
                        <li>Dosya yükleyin veya JSON yapıştırın</li>
                    </ol>

                    <h6 class="font-weight-bold">JSON Formatı:</h6>
                    <pre class="bg-light p-2 rounded small"><code>{
  "categories": [
    {
      "id": "1",
      "name": "Elektronik",
      "subCategories": [
        {
          "id": "2",
          "name": "Bilgisayar",
          ...
        }
      ]
    }
  ]
}</code></pre>

                    <div class="alert alert-warning small mb-0">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Mevcut kategoriler güncellenecek, yeni kategoriler eklenecektir.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Progress Modal -->
<div class="modal fade" id="progressModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-cloud-upload me-2"></i>Kategoriler İçe Aktarılıyor
                </h5>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                        <span class="visually-hidden">Yükleniyor...</span>
                    </div>
                </div>
                <div class="progress mb-3">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" 
                         style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <p class="text-center text-muted mb-0">Lütfen bekleyin, işlem devam ediyor...</p>
            </div>
        </div>
    </div>
</div>

<!-- Results Modal -->
<div class="modal fade" id="resultsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-check-circle me-2"></i>İçe Aktarma Sonuçları
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="resultsContent">
                <!-- Results will be inserted here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kapat</button>
                <a href="{{ route('admin.categories') }}" class="btn btn-primary">
                    <i class="bi bi-folder2 me-2"></i>Kategorileri Görüntüle
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle import method
    const fileMethodRadio = document.getElementById('method_file');
    const pasteMethodRadio = document.getElementById('method_paste');
    const fileMethodDiv = document.getElementById('file_method');
    const pasteMethodDiv = document.getElementById('paste_method');

    fileMethodRadio.addEventListener('change', function() {
        if (this.checked) {
            fileMethodDiv.style.display = 'block';
            pasteMethodDiv.style.display = 'none';
        }
    });

    pasteMethodRadio.addEventListener('change', function() {
        if (this.checked) {
            fileMethodDiv.style.display = 'none';
            pasteMethodDiv.style.display = 'block';
        }
    });

    // Handle form submission
    const form = document.getElementById('importForm');
    const progressModal = new bootstrap.Modal(document.getElementById('progressModal'));
    const resultsModal = new bootstrap.Modal(document.getElementById('resultsModal'));

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        // Show progress modal
        progressModal.show();

        // Create FormData
        const formData = new FormData(form);

        // Send AJAX request
        fetch('{{ route("admin.categories.import.process") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            // Hide progress modal
            progressModal.hide();

            // Show results
            showResults(data);
        })
        .catch(error => {
            console.error('Error:', error);
            progressModal.hide();
            alert('İşlem sırasında bir hata oluştu: ' + error.message);
        });
    });

    function showResults(data) {
        const resultsContent = document.getElementById('resultsContent');
        
        let html = '';

        if (data.success) {
            html += `
                <div class="alert alert-success">
                    <h5 class="alert-heading">
                        <i class="bi bi-check-circle me-2"></i>${data.message}
                    </h5>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h3 class="mb-0">${data.stats.total}</h3>
                                <small class="text-muted">Toplam</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <h3 class="mb-0">${data.stats.imported}</h3>
                                <small>Yeni Eklenen</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body text-center">
                                <h3 class="mb-0">${data.stats.updated}</h3>
                                <small>Güncellenen</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body text-center">
                                <h3 class="mb-0">${data.stats.errors}</h3>
                                <small>Hata</small>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            if (data.errors && data.errors.length > 0) {
                html += `
                    <div class="alert alert-warning">
                        <h6 class="alert-heading">Hatalar:</h6>
                        <ul class="mb-0 small">
                            ${data.errors.map(error => `<li>${error}</li>`).join('')}
                        </ul>
                    </div>
                `;
            }
        } else {
            html += `
                <div class="alert alert-danger">
                    <h5 class="alert-heading">
                        <i class="bi bi-exclamation-triangle me-2"></i>Hata
                    </h5>
                    <p class="mb-0">${data.message}</p>
                </div>
            `;
        }

        resultsContent.innerHTML = html;
        resultsModal.show();
    }
});
</script>
@endsection

