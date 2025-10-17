@extends('layouts.admin')

@section('title', 'Banner Düzenle')
@section('page-title', 'Banner Düzenle')
@section('page-subtitle', 'Banner bilgilerini güncelleyin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Banner Bilgileri</h5>
            </div>
            <div class="card-body">
                <form id="bannerEditForm" enctype="multipart/form-data">
                    <input type="hidden" id="banner_id" value="{{ $banner['id'] }}">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_title" class="form-label">Banner Başlığı</label>
                                <input type="text" class="form-control" id="edit_title" name="title" value="{{ $banner['title'] }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_type" class="form-label">Banner Türü</label>
                                <select class="form-select" id="edit_type" name="type" required>
                                    <option value="">Tür seçin</option>
                                    <option value="hero" {{ $banner['type'] === 'hero' ? 'selected' : '' }}>Hero Banner</option>
                                    <option value="sidebar" {{ $banner['type'] === 'sidebar' ? 'selected' : '' }}>Sidebar Banner</option>
                                    <option value="product" {{ $banner['type'] === 'product' ? 'selected' : '' }}>Ürün Banner</option>
                                    <option value="footer" {{ $banner['type'] === 'footer' ? 'selected' : '' }}>Footer Banner</option>
                                    <option value="popup" {{ $banner['type'] === 'popup' ? 'selected' : '' }}>Popup Banner</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_position" class="form-label">Pozisyon</label>
                                <select class="form-select" id="edit_position" name="position" required>
                                    <option value="">Pozisyon seçin</option>
                                    <option value="homepage_top" {{ $banner['position'] === 'homepage_top' ? 'selected' : '' }}>Ana Sayfa Üst</option>
                                    <option value="category_sidebar" {{ $banner['position'] === 'category_sidebar' ? 'selected' : '' }}>Kategori Sidebar</option>
                                    <option value="product_bottom" {{ $banner['position'] === 'product_bottom' ? 'selected' : '' }}>Ürün Sayfası Alt</option>
                                    <option value="footer_top" {{ $banner['position'] === 'footer_top' ? 'selected' : '' }}>Footer Üst</option>
                                    <option value="popup_center" {{ $banner['position'] === 'popup_center' ? 'selected' : '' }}>Popup Merkez</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_priority" class="form-label">Öncelik (1-10)</label>
                                <input type="number" class="form-control" id="edit_priority" name="priority" value="{{ $banner['priority'] }}" min="1" max="10" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_image" class="form-label">Banner Resmi</label>
                        <input type="file" class="form-control" id="edit_image" name="image" accept="image/*">
                        <div class="form-text">Yeni resim seçmezseniz mevcut resim korunur. Desteklenen formatlar: JPG, PNG, GIF. Maksimum boyut: 2MB</div>
                        @if(isset($banner['image_url']))
                            <div class="mt-2">
                                <img src="{{ $banner['image_url'] }}" alt="Mevcut Banner" class="img-thumbnail" style="max-width: 200px;">
                            </div>
                        @endif
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_alt_text" class="form-label">Alt Metin</label>
                        <input type="text" class="form-control" id="edit_alt_text" name="alt_text" value="{{ $banner['alt_text'] }}" required>
                        <div class="form-text">SEO için önemli: Bannerın ne olduğunu açıklayın</div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_link_url" class="form-label">Link URL</label>
                                <input type="url" class="form-control" id="edit_link_url" name="link_url" value="{{ $banner['link_url'] }}" placeholder="https://example.com">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_link_text" class="form-label">Link Metni</label>
                                <input type="text" class="form-control" id="edit_link_text" name="link_text" value="{{ $banner['link_text'] }}" placeholder="Kampanyayı İncele">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_start_date" class="form-label">Başlangıç Tarihi</label>
                                <input type="datetime-local" class="form-control" id="edit_start_date" name="start_date" value="{{ $banner['start_date']->format('Y-m-d\TH:i') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_end_date" class="form-label">Bitiş Tarihi</label>
                                <input type="datetime-local" class="form-control" id="edit_end_date" name="end_date" value="{{ $banner['end_date']->format('Y-m-d\TH:i') }}" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary me-2">İptal</a>
                        <button type="submit" class="btn btn-primary">Banner Güncelle</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('bannerEditForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const bannerId = document.getElementById('banner_id').value;
    const formData = new FormData(this);
    
    fetch(`/admin/banners/${bannerId}`, {
        method: 'PUT',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Banner başarıyla güncellendi!');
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

