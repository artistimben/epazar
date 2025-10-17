@extends('layouts.admin')

@section('title', 'Yeni Kampanya Oluştur')
@section('page-title', 'Yeni Kampanya Oluştur')
@section('page-subtitle', 'Yeni bir pazarlama kampanyası oluşturun')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Kampanya Bilgileri</h5>
            </div>
            <div class="card-body">
                <form id="campaignForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">Kampanya Adı</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="type" class="form-label">Kampanya Türü</label>
                                <select class="form-select" id="type" name="type" required>
                                    <option value="">Tür seçin</option>
                                    <option value="discount">İndirim</option>
                                    <option value="welcome">Hoş Geldin</option>
                                    <option value="seasonal">Sezonsal</option>
                                    <option value="flash">Flash Sale</option>
                                    <option value="referral">Referans</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="discount_type" class="form-label">İndirim Türü</label>
                                <select class="form-select" id="discount_type" name="discount_type" required>
                                    <option value="">Tür seçin</option>
                                    <option value="percentage">Yüzde (%)</option>
                                    <option value="fixed">Sabit Tutar (₺)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="discount_value" class="form-label">İndirim Değeri</label>
                                <input type="number" class="form-control" id="discount_value" name="discount_value" step="0.01" min="0" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="start_date" class="form-label">Başlangıç Tarihi</label>
                                <input type="datetime-local" class="form-control" id="start_date" name="start_date" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="end_date" class="form-label">Bitiş Tarihi</label>
                                <input type="datetime-local" class="form-control" id="end_date" name="end_date" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="budget" class="form-label">Bütçe (₺)</label>
                                <input type="number" class="form-control" id="budget" name="budget" step="0.01" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="target_audience" class="form-label">Hedef Kitle</label>
                                <select class="form-select" id="target_audience" name="target_audience" required>
                                    <option value="">Hedef kitle seçin</option>
                                    <option value="all">Tüm Kullanıcılar</option>
                                    <option value="new_users">Yeni Kullanıcılar</option>
                                    <option value="vip_customers">VIP Müşteriler</option>
                                    <option value="inactive_users">Pasif Kullanıcılar</option>
                                    <option value="couples">Çiftler</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Açıklama</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('admin.campaigns.index') }}" class="btn btn-secondary me-2">İptal</a>
                        <button type="submit" class="btn btn-primary">Kampanyayı Oluştur</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('campaignForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('/admin/campaigns', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            name: formData.get('name'),
            type: formData.get('type'),
            discount_type: formData.get('discount_type'),
            discount_value: formData.get('discount_value'),
            start_date: formData.get('start_date'),
            end_date: formData.get('end_date'),
            budget: formData.get('budget'),
            target_audience: formData.get('target_audience'),
            description: formData.get('description')
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Kampanya başarıyla oluşturuldu!');
            window.location.href = '/admin/campaigns';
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

