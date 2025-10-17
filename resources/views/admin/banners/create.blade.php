@extends('layouts.admin')

@section('title', 'Yeni Banner Oluştur')
@section('page-title', 'Yeni Banner Oluştur')
@section('page-subtitle', 'Yeni bir banner oluşturun')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Banner Bilgileri</h5>
            </div>
            <div class="card-body">
                <form id="bannerForm" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="title" class="form-label">Banner Başlığı</label>
                                <input type="text" class="form-control" id="title" name="title" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="type" class="form-label">Banner Türü</label>
                                <select class="form-select" id="type" name="type" required>
                                    <option value="">Tür seçin</option>
                                    <option value="hero">Hero Banner</option>
                                    <option value="sidebar">Sidebar Banner</option>
                                    <option value="product">Ürün Banner</option>
                                    <option value="footer">Footer Banner</option>
                                    <option value="popup">Popup Banner</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="position" class="form-label">Pozisyon</label>
                                <select class="form-select" id="position" name="position" required>
                                    <option value="">Pozisyon seçin</option>
                                    <option value="homepage_top">Ana Sayfa Üst</option>
                                    <option value="category_sidebar">Kategori Sidebar</option>
                                    <option value="product_bottom">Ürün Sayfası Alt</option>
                                    <option value="footer_top">Footer Üst</option>
                                    <option value="popup_center">Popup Merkez</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="priority" class="form-label">Öncelik (1-10)</label>
                                <input type="number" class="form-control" id="priority" name="priority" min="1" max="10" value="1" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="image" class="form-label">Banner Resmi</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
                        <div class="form-text">Desteklenen formatlar: JPG, PNG, GIF. Maksimum boyut: 2MB</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="alt_text" class="form-label">Alt Metin</label>
                        <input type="text" class="form-control" id="alt_text" name="alt_text" required>
                        <div class="form-text">SEO için önemli: Bannerın ne olduğunu açıklayın</div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="link_url" class="form-label">Link URL</label>
                                <input type="url" class="form-control" id="link_url" name="link_url" placeholder="https://example.com">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="link_text" class="form-label">Link Metni</label>
                                <input type="text" class="form-control" id="link_text" name="link_text" placeholder="Kampanyayı İncele">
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
                    
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary me-2">İptal</a>
                        <button type="submit" class="btn btn-primary">Banner Oluştur</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('bannerForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('/admin/banners', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Banner başarıyla oluşturuldu!');
            window.location.href = '/admin/banners';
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

