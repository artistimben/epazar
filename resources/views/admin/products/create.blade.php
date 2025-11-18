@extends('layouts.admin')

@section('title', 'Yeni Ürün Ekle')
@section('page-title', 'Yeni Ürün')
@section('page-description', 'Sisteme yeni bir ürün ekleyin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="row">
                    <!-- Main Product Information -->
                    <div class="col-lg-8">
                        <div class="card shadow mb-4">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold text-primary">Temel Bilgiler</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Ürün Adı *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="slug" class="form-label">URL (Slug)</label>
                                    <input type="text" class="form-control @error('slug') is-invalid @enderror" 
                                           id="slug" name="slug" value="{{ old('slug') }}" 
                                           placeholder="Otomatik oluşturulacak">
                                    <small class="text-muted">Boş bırakılırsa otomatik oluşturulur</small>
                                    @error('slug')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">Ürün Açıklaması *</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="6" required>{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="short_description" class="form-label">Kısa Açıklama</label>
                                    <textarea class="form-control @error('short_description') is-invalid @enderror" 
                                              id="short_description" name="short_description" rows="3">{{ old('short_description') }}</textarea>
                                    @error('short_description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Pricing & Stock -->
                        <div class="card shadow mb-4">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold text-primary">Fiyat & Stok</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="price" class="form-label">Fiyat (₺) *</label>
                                        <input type="number" step="0.01" 
                                               class="form-control @error('price') is-invalid @enderror" 
                                               id="price" name="price" value="{{ old('price') }}" required>
                                        @error('price')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="compare_price" class="form-label">Karşılaştırma Fiyatı (₺)</label>
                                        <input type="number" step="0.01" 
                                               class="form-control @error('compare_price') is-invalid @enderror" 
                                               id="compare_price" name="compare_price" value="{{ old('compare_price') }}">
                                        <small class="text-muted">İndirimli fiyat gösterimi için</small>
                                        @error('compare_price')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="cost_price" class="form-label">Maliyet Fiyatı (₺)</label>
                                        <input type="number" step="0.01" 
                                               class="form-control @error('cost_price') is-invalid @enderror" 
                                               id="cost_price" name="cost_price" value="{{ old('cost_price') }}">
                                        @error('cost_price')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="sku" class="form-label">SKU (Stok Kodu) *</label>
                                        <input type="text" class="form-control @error('sku') is-invalid @enderror" 
                                               id="sku" name="sku" value="{{ old('sku') }}" required>
                                        @error('sku')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="stock" class="form-label">Stok Miktarı *</label>
                                        <input type="number" class="form-control @error('stock') is-invalid @enderror" 
                                               id="stock" name="stock" value="{{ old('stock', 0) }}" required>
                                        @error('stock')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Shipping -->
                        <div class="card shadow mb-4">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold text-primary">Kargo Bilgileri</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3 mb-3">
                                        <label for="weight" class="form-label">Ağırlık (kg)</label>
                                        <input type="number" step="0.01" 
                                               class="form-control @error('weight') is-invalid @enderror" 
                                               id="weight" name="weight" value="{{ old('weight') }}">
                                        @error('weight')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label for="width" class="form-label">En (cm)</label>
                                        <input type="number" step="0.01" 
                                               class="form-control @error('width') is-invalid @enderror" 
                                               id="width" name="width" value="{{ old('width') }}">
                                        @error('width')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label for="height" class="form-label">Yükseklik (cm)</label>
                                        <input type="number" step="0.01" 
                                               class="form-control @error('height') is-invalid @enderror" 
                                               id="height" name="height" value="{{ old('height') }}">
                                        @error('height')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-3 mb-3">
                                        <label for="length" class="form-label">Uzunluk (cm)</label>
                                        <input type="number" step="0.01" 
                                               class="form-control @error('length') is-invalid @enderror" 
                                               id="length" name="length" value="{{ old('length') }}">
                                        @error('length')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Product Attributes (Dynamic) -->
                        <div class="card shadow mb-4" id="product-attributes-card" style="display: none;">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold text-primary">
                                    <i class="bi bi-list-stars me-2"></i>Ürün Özellikleri
                                </h6>
                            </div>
                            <div class="card-body">
                                <div id="attributes-container">
                                    <div class="text-center text-muted py-3">
                                        <i class="bi bi-info-circle me-2"></i>
                                        Kategori seçildiğinde özellikler yüklenecektir
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="col-lg-4">
                        <!-- Status -->
                        <div class="card shadow mb-4">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold text-primary">Durum</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Yayın Durumu *</label>
                                    <select class="form-select @error('status') is-invalid @enderror" 
                                            id="status" name="status" required>
                                        <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Taslak</option>
                                        <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Aktif</option>
                                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Pasif</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" 
                                           {{ old('is_featured') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_featured">
                                        Öne Çıkan Ürün
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Organization -->
                        <div class="card shadow mb-4">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold text-primary">Organizasyon</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="category_id" class="form-label">Kategori *</label>
                                    <select class="form-select @error('category_id') is-invalid @enderror" 
                                            id="category_id" name="category_id" required>
                                        <option value="">Kategori Seçiniz</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="vendor_id" class="form-label">Satıcı *</label>
                                    <select class="form-select @error('vendor_id') is-invalid @enderror" 
                                            id="vendor_id" name="vendor_id" required>
                                        <option value="">Satıcı Seçiniz</option>
                                        @foreach($vendors as $vendor)
                                            <option value="{{ $vendor->id }}" {{ old('vendor_id') == $vendor->id ? 'selected' : '' }}>
                                                {{ $vendor->business_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('vendor_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Images -->
                        <div class="card shadow mb-4">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold text-primary">Görseller</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="main_image" class="form-label">Ana Görsel URL</label>
                                    <input type="text" class="form-control @error('main_image') is-invalid @enderror" 
                                           id="main_image" name="main_image" value="{{ old('main_image') }}" 
                                           placeholder="https://...">
                                    @error('main_image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="gallery" class="form-label">Galeri (JSON)</label>
                                    <textarea class="form-control @error('gallery') is-invalid @enderror" 
                                              id="gallery" name="gallery" rows="3" 
                                              placeholder='["https://...","https://..."]'>{{ old('gallery') }}</textarea>
                                    <small class="text-muted">JSON array formatında URL listesi</small>
                                    @error('gallery')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="card shadow mb-4">
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-save me-1"></i>Ürünü Kaydet
                                    </button>
                                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                                        <i class="bi bi-x-lg me-1"></i>İptal
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const categorySelect = document.getElementById('category_id');
    const attributesCard = document.getElementById('product-attributes-card');
    const attributesContainer = document.getElementById('attributes-container');

    // Generate slug from name
    const nameInput = document.getElementById('name');
    const slugInput = document.getElementById('slug');
    
    nameInput.addEventListener('input', function() {
        if (!slugInput.value || slugInput.dataset.autoGenerated) {
            const slug = this.value
                .toLowerCase()
                .replace(/ğ/g, 'g')
                .replace(/ü/g, 'u')
                .replace(/ş/g, 's')
                .replace(/ı/g, 'i')
                .replace(/ö/g, 'o')
                .replace(/ç/g, 'c')
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
            slugInput.value = slug;
            slugInput.dataset.autoGenerated = 'true';
        }
    });

    slugInput.addEventListener('input', function() {
        if (this.value) {
            delete this.dataset.autoGenerated;
        }
    });

    // Load category attributes
    categorySelect.addEventListener('change', function() {
        const categoryId = this.value;
        
        if (!categoryId) {
            attributesCard.style.display = 'none';
            attributesContainer.innerHTML = `
                <div class="text-center text-muted py-3">
                    <i class="bi bi-info-circle me-2"></i>
                    Kategori seçildiğinde özellikler yüklenecektir
                </div>
            `;
            return;
        }

        // Show loading state
        attributesCard.style.display = 'block';
        attributesContainer.innerHTML = `
            <div class="text-center py-3">
                <div class="spinner-border spinner-border-sm text-primary me-2" role="status">
                    <span class="visually-hidden">Yükleniyor...</span>
                </div>
                Kategori özellikleri yükleniyor...
            </div>
        `;

        // Fetch category attributes
        fetch(`/admin/products/category/${categoryId}/attributes`)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.attributes && data.attributes.length > 0) {
                    renderAttributes(data.attributes);
                } else {
                    attributesContainer.innerHTML = `
                        <div class="alert alert-info mb-0">
                            <i class="bi bi-info-circle me-2"></i>
                            Bu kategori için tanımlanmış özellik bulunmamaktadır.
                        </div>
                    `;
                }
            })
            .catch(error => {
                console.error('Error fetching attributes:', error);
                attributesContainer.innerHTML = `
                    <div class="alert alert-danger mb-0">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Özellikler yüklenirken bir hata oluştu.
                    </div>
                `;
            });
    });

    function renderAttributes(attributes) {
        let html = '<div class="row">';
        
        attributes.forEach(attr => {
            html += `<div class="col-md-6 mb-3">`;
            html += `<label for="attr_${attr.id}" class="form-label">${attr.attribute_name}</label>`;
            
            // Check if attribute has predefined values
            if (attr.attribute_values && attr.attribute_values !== '') {
                // Parse values (can be JSON or comma-separated)
                let values = [];
                try {
                    values = JSON.parse(attr.attribute_values);
                } catch (e) {
                    values = attr.attribute_values.split(',').map(v => v.trim());
                }
                
                if (values.length > 0) {
                    // Render as select dropdown
                    html += `<select class="form-select" id="attr_${attr.id}" name="attributes[${attr.id}]">`;
                    html += `<option value="">Seçiniz</option>`;
                    values.forEach(value => {
                        html += `<option value="${value}">${value}</option>`;
                    });
                    html += `</select>`;
                } else {
                    // Render as text input
                    html += `<input type="text" class="form-control" id="attr_${attr.id}" 
                             name="attributes[${attr.id}]" placeholder="${attr.attribute_name} giriniz">`;
                }
            } else {
                // Render as text input
                html += `<input type="text" class="form-control" id="attr_${attr.id}" 
                         name="attributes[${attr.id}]" placeholder="${attr.attribute_name} giriniz">`;
            }
            
            if (attr.attribute_unit) {
                html += `<small class="text-muted">Birim: ${attr.attribute_unit}</small>`;
            }
            
            html += `</div>`;
        });
        
        html += '</div>';
        attributesContainer.innerHTML = html;
    }
});
</script>
@endsection

