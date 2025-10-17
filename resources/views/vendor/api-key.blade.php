@extends('vendor.layout')

@section('title', 'API Anahtarı Yönetimi')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">API Anahtarı Yönetimi</h2>
                    <p class="text-muted mb-0">Diğer sistemlerin ürünlerinizi otomatik gönderebilmesi için API anahtarı</p>
                </div>
            </div>

            <!-- API Key Card -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-key me-2"></i>API Anahtarınız
                    </h5>
                </div>
                <div class="card-body">
                    @if(Auth::user()->api_key)
                        <div class="alert alert-success">
                            <h6 class="alert-heading">
                                <i class="bi bi-check-circle me-2"></i>API Anahtarınız Aktif
                            </h6>
                            <p class="mb-2">Diğer sistemler bu anahtarı kullanarak ürünlerinizi otomatik gönderebilir.</p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">API Anahtarı:</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="apiKey" 
                                       value="{{ Auth::user()->api_key }}" readonly>
                                <button class="btn btn-outline-secondary" type="button" id="toggleApiKey">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button class="btn btn-outline-primary" type="button" id="copyApiKey">
                                    <i class="bi bi-clipboard"></i>
                                </button>
                            </div>
                        </div>

                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Güvenlik Uyarısı:</strong> API anahtarınızı kimseyle paylaşmayın. Bu anahtar hesabınıza tam erişim sağlar.
                        </div>

                        <div class="d-flex gap-2">
                            <button class="btn btn-danger" id="regenerateApiKey">
                                <i class="bi bi-arrow-clockwise me-2"></i>Yenile
                            </button>
                            <button class="btn btn-outline-secondary" id="deactivateApiKey">
                                <i class="bi bi-x-circle me-2"></i>Deaktif Et
                            </button>
                        </div>
                    @else
                        <div class="alert alert-info">
                            <h6 class="alert-heading">
                                <i class="bi bi-info-circle me-2"></i>API Anahtarı Yok
                            </h6>
                            <p class="mb-3">Henüz API anahtarınız oluşturulmamış. Diğer sistemlerin ürünlerinizi otomatik gönderebilmesi için bir API anahtarı oluşturun.</p>
                            <button class="btn btn-primary" id="generateApiKey">
                                <i class="bi bi-plus-circle me-2"></i>API Anahtarı Oluştur
                            </button>
                        </div>
                    @endif
                </div>
            </div>

            <!-- API Usage Instructions -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-book me-2"></i>API Kullanım Kılavuzu
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Ürün Gönderme (JSON)</h6>
                            <pre class="bg-light p-3 rounded"><code>POST {{ url('/api/vendor/products') }}
Content-Type: application/json
X-API-Key: YOUR_API_KEY

{
  "products": [
    {
      "name": "Ürün Adı",
      "price": 99.99,
      "stock_quantity": 100,
      "description": "Ürün açıklaması",
      "sku": "UNIQUE-SKU",
      "category": "Kategori Adı"
    }
  ],
  "auto_activate": false,
  "update_existing": true
}</code></pre>
                        </div>
                        <div class="col-md-6">
                            <h6>XML Feed Gönderme</h6>
                            <pre class="bg-light p-3 rounded"><code>POST {{ url('/api/vendor/xml-feed') }}
Content-Type: application/json
X-API-Key: YOUR_API_KEY

{
  "xml_data": "&lt;products&gt;&lt;product&gt;&lt;name&gt;Ürün&lt;/name&gt;&lt;price&gt;99.99&lt;/price&gt;&lt;/product&gt;&lt;/products&gt;",
  "auto_activate": false,
  "update_existing": true
}</code></pre>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <h6>Ürün Durumu Sorgulama</h6>
                        <pre class="bg-light p-3 rounded"><code>GET {{ url('/api/vendor/products/{sku}') }}
X-API-Key: YOUR_API_KEY</code></pre>
                    </div>

                    <div class="mt-4">
                        <a href="{{ url('/api/docs') }}" class="btn btn-outline-primary" target="_blank">
                            <i class="bi bi-book me-2"></i>Tam API Dokümantasyonu
                        </a>
                    </div>
                </div>
            </div>

            <!-- Auto Import Integration -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-arrow-repeat me-2"></i>Otomatik Import Entegrasyonu
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">Diğer sistemler bu API'yi kullanarak ürünlerini otomatik olarak gönderebilir. Ayrıca siz de otomatik import ayarları ile diğer sitelerden ürün çekebilirsiniz.</p>
                    
                    <div class="d-flex gap-2">
                        <a href="{{ route('vendor.auto-import.index') }}" class="btn btn-primary">
                            <i class="bi bi-arrow-repeat me-2"></i>Otomatik Import Ayarları
                        </a>
                        <a href="{{ route('vendor.xml-import.index') }}" class="btn btn-outline-primary">
                            <i class="bi bi-file-earmark-xml me-2"></i>XML İçe Aktarma
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const apiKeyInput = document.getElementById('apiKey');
    const toggleBtn = document.getElementById('toggleApiKey');
    const copyBtn = document.getElementById('copyApiKey');
    const generateBtn = document.getElementById('generateApiKey');
    const regenerateBtn = document.getElementById('regenerateApiKey');
    const deactivateBtn = document.getElementById('deactivateApiKey');

    // Toggle API key visibility
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function() {
            const type = apiKeyInput.getAttribute('type') === 'password' ? 'text' : 'password';
            apiKeyInput.setAttribute('type', type);
            
            const icon = this.querySelector('i');
            icon.className = type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
        });
    }

    // Copy API key
    if (copyBtn) {
        copyBtn.addEventListener('click', function() {
            apiKeyInput.select();
            document.execCommand('copy');
            
            // Show feedback
            const icon = this.querySelector('i');
            const originalClass = icon.className;
            icon.className = 'bi bi-check';
            
            setTimeout(() => {
                icon.className = originalClass;
            }, 2000);
        });
    }

    // Generate API key
    if (generateBtn) {
        generateBtn.addEventListener('click', function() {
            if (confirm('Yeni bir API anahtarı oluşturulacak. Bu işlem geri alınamaz. Devam etmek istiyor musunuz?')) {
                fetch('/api/vendor/generate-key', {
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
            }
        });
    }

    // Regenerate API key
    if (regenerateBtn) {
        regenerateBtn.addEventListener('click', function() {
            if (confirm('API anahtarınız yenilenecek ve eski anahtar çalışmayacak. Devam etmek istiyor musunuz?')) {
                fetch('/api/vendor/generate-key', {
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
            }
        });
    }

    // Deactivate API key
    if (deactivateBtn) {
        deactivateBtn.addEventListener('click', function() {
            if (confirm('API anahtarınız deaktif edilecek ve diğer sistemler ürün gönderemeyecek. Devam etmek istiyor musunuz?')) {
                fetch('/api/vendor/deactivate-key', {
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
            }
        });
    }
});
</script>
@endsection
