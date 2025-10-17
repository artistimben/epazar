@extends('layouts.admin')

@section('title', 'Yeni API Anahtarı Oluştur')
@section('page-title', 'Yeni API Anahtarı Oluştur')
@section('page-subtitle', 'Yeni bir API anahtarı oluşturun')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">API Anahtarı Bilgileri</h5>
            </div>
            <div class="card-body">
                <form id="apiKeyForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">Anahtar Adı</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                                <div class="form-text">Bu anahtarı tanımlayıcı bir isim verin</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="user_id" class="form-label">Kullanıcı</label>
                                <select class="form-select" id="user_id" name="user_id" required>
                                    <option value="">Kullanıcı seçin</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user['id'] }}">{{ $user['name'] }} ({{ $user['email'] }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Açıklama</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        <div class="form-text">Bu anahtarın ne için kullanılacağını açıklayın</div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="expires_at" class="form-label">Son Kullanma Tarihi</label>
                                <input type="date" class="form-control" id="expires_at" name="expires_at">
                                <div class="form-text">Boş bırakırsanız süresiz olur</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="rate_limit" class="form-label">İstek Limiti (saatlik)</label>
                                <input type="number" class="form-control" id="rate_limit" name="rate_limit" value="1000" min="1" max="10000" required>
                                <div class="form-text">Saatte maksimum kaç istek yapılabilir</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="ip_whitelist" class="form-label">IP Beyaz Listesi</label>
                        <textarea class="form-control" id="ip_whitelist" name="ip_whitelist" rows="3" placeholder="192.168.1.0/24&#10;10.0.0.0/8"></textarea>
                        <div class="form-text">Her satıra bir IP aralığı yazın. Boş bırakırsanız tüm IP'lerden erişim sağlanır</div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">İzinler</label>
                        <div class="row">
                            @foreach($permissions as $permission => $description)
                                <div class="col-md-6 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission }}" id="perm_{{ $loop->index }}">
                                        <label class="form-check-label" for="perm_{{ $loop->index }}">
                                            {{ $description }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="form-text">Bu anahtarın hangi işlemleri yapabileceğini seçin</div>
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('admin.api-keys.index') }}" class="btn btn-secondary me-2">İptal</a>
                        <button type="submit" class="btn btn-primary">API Anahtarı Oluştur</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Güvenlik Notları</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-warning">
                    <h6><i class="bi bi-exclamation-triangle me-2"></i>Önemli Güvenlik Bilgileri</h6>
                    <ul class="mb-0 small">
                        <li>API anahtarını güvenli bir yerde saklayın</li>
                        <li>Anahtarı kod içinde hardcode etmeyin</li>
                        <li>HTTPS üzerinden kullanın</li>
                        <li>Gereksiz izinleri vermeyin</li>
                        <li>IP kısıtlaması kullanın</li>
                        <li>Düzenli olarak anahtarları yenileyin</li>
                    </ul>
                </div>
                
                <div class="alert alert-info">
                    <h6><i class="bi bi-info-circle me-2"></i>API Kullanımı</h6>
                    <p class="mb-0 small">API anahtarınızı şu şekilde kullanabilirsiniz:</p>
                    <code class="small d-block mt-2">
                        Authorization: Bearer YOUR_API_KEY
                    </code>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('apiKeyForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const selectedPermissions = Array.from(document.querySelectorAll('input[name="permissions[]"]:checked')).map(cb => cb.value);
    
    if (selectedPermissions.length === 0) {
        alert('En az bir izin seçmelisiniz!');
        return;
    }
    
    const requestData = {
        name: formData.get('name'),
        description: formData.get('description'),
        user_id: formData.get('user_id'),
        expires_at: formData.get('expires_at'),
        rate_limit: formData.get('rate_limit'),
        ip_whitelist: formData.get('ip_whitelist'),
        permissions: selectedPermissions
    };
    
    fetch('/admin/api-keys', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(requestData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(`API anahtarı başarıyla oluşturuldu!\n\nAPI Anahtarı: ${data.api_key}\n\n${data.warning}`);
            window.location.href = '/admin/api-keys';
        } else {
            alert('Hata: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Bir hata oluştu');
    });
});
</script>
@endsection

