@extends('layouts.admin')

@section('title', 'Kampanya Düzenle')
@section('page-title', 'Kampanya Düzenle')
@section('page-subtitle', 'Kampanya bilgilerini güncelleyin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Kampanya Bilgileri</h5>
            </div>
            <div class="card-body">
                <form id="campaignEditForm">
                    <input type="hidden" id="campaign_id" value="{{ $campaign['id'] }}">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_name" class="form-label">Kampanya Adı</label>
                                <input type="text" class="form-control" id="edit_name" name="name" value="{{ $campaign['name'] }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_type" class="form-label">Kampanya Türü</label>
                                <select class="form-select" id="edit_type" name="type" required>
                                    <option value="">Tür seçin</option>
                                    <option value="discount" {{ $campaign['type'] === 'discount' ? 'selected' : '' }}>İndirim</option>
                                    <option value="welcome" {{ $campaign['type'] === 'welcome' ? 'selected' : '' }}>Hoş Geldin</option>
                                    <option value="seasonal" {{ $campaign['type'] === 'seasonal' ? 'selected' : '' }}>Sezonsal</option>
                                    <option value="flash" {{ $campaign['type'] === 'flash' ? 'selected' : '' }}>Flash Sale</option>
                                    <option value="referral" {{ $campaign['type'] === 'referral' ? 'selected' : '' }}>Referans</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_discount_type" class="form-label">İndirim Türü</label>
                                <select class="form-select" id="edit_discount_type" name="discount_type" required>
                                    <option value="">Tür seçin</option>
                                    <option value="percentage" {{ $campaign['discount_type'] === 'percentage' ? 'selected' : '' }}>Yüzde (%)</option>
                                    <option value="fixed" {{ $campaign['discount_type'] === 'fixed' ? 'selected' : '' }}>Sabit Tutar (₺)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_discount_value" class="form-label">İndirim Değeri</label>
                                <input type="number" class="form-control" id="edit_discount_value" name="discount_value" value="{{ $campaign['discount_value'] }}" step="0.01" min="0" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_start_date" class="form-label">Başlangıç Tarihi</label>
                                <input type="datetime-local" class="form-control" id="edit_start_date" name="start_date" value="{{ $campaign['start_date']->format('Y-m-d\TH:i') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_end_date" class="form-label">Bitiş Tarihi</label>
                                <input type="datetime-local" class="form-control" id="edit_end_date" name="end_date" value="{{ $campaign['end_date']->format('Y-m-d\TH:i') }}" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_budget" class="form-label">Bütçe (₺)</label>
                                <input type="number" class="form-control" id="edit_budget" name="budget" value="{{ $campaign['budget'] }}" step="0.01" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_target_audience" class="form-label">Hedef Kitle</label>
                                <select class="form-select" id="edit_target_audience" name="target_audience" required>
                                    <option value="">Hedef kitle seçin</option>
                                    <option value="all" {{ $campaign['target_audience'] === 'all' ? 'selected' : '' }}>Tüm Kullanıcılar</option>
                                    <option value="new_users" {{ $campaign['target_audience'] === 'new_users' ? 'selected' : '' }}>Yeni Kullanıcılar</option>
                                    <option value="vip_customers" {{ $campaign['target_audience'] === 'vip_customers' ? 'selected' : '' }}>VIP Müşteriler</option>
                                    <option value="inactive_users" {{ $campaign['target_audience'] === 'inactive_users' ? 'selected' : '' }}>Pasif Kullanıcılar</option>
                                    <option value="couples" {{ $campaign['target_audience'] === 'couples' ? 'selected' : '' }}>Çiftler</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_description" class="form-label">Açıklama</label>
                        <textarea class="form-control" id="edit_description" name="description" rows="3">{{ $campaign['description'] }}</textarea>
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('admin.campaigns.index') }}" class="btn btn-secondary me-2">İptal</a>
                        <button type="submit" class="btn btn-primary">Kampanyayı Güncelle</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('campaignEditForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const campaignId = document.getElementById('campaign_id').value;
    const formData = new FormData(this);
    
    fetch(`/admin/campaigns/${campaignId}`, {
        method: 'PUT',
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
            alert('Kampanya başarıyla güncellendi!');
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

