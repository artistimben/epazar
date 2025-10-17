@extends('layouts.admin')

@section('title', 'Kategori Özelliği Düzenle')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">
                        <i class="bi bi-pencil-square me-2"></i>Kategori Özelliği Düzenle
                    </h3>
                    <a href="{{ route('admin.category-attributes.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Geri Dön
                    </a>
                </div>
                
                <div class="card-body">
                    <form action="{{ route('admin.category-attributes.update', $categoryAttribute) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                                    <select class="form-select @error('category_id') is-invalid @enderror" 
                                            id="category_id" name="category_id" required>
                                        <option value="">Kategori Seçin</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" 
                                                {{ old('category_id', $categoryAttribute->category_id) == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Özellik Adı <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $categoryAttribute->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="type" class="form-label">Özellik Tipi <span class="text-danger">*</span></label>
                                    <select class="form-select @error('type') is-invalid @enderror" 
                                            id="type" name="type" required onchange="toggleOptionsField()">
                                        <option value="">Tip Seçin</option>
                                        @foreach($typeOptions as $value => $label)
                                            <option value="{{ $value }}" 
                                                {{ old('type', $categoryAttribute->type) == $value ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="unit" class="form-label">Birim</label>
                                    <input type="text" class="form-control @error('unit') is-invalid @enderror" 
                                           id="unit" name="unit" value="{{ old('unit', $categoryAttribute->unit) }}" 
                                           placeholder="örn: MHz, GB, cm, kg">
                                    @error('unit')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <!-- Seçenekler Alanı (Select ve Multiselect için) -->
                        <div class="mb-3" id="optionsField" style="display: none;">
                            <label for="options" class="form-label">Seçenekler</label>
                            <div id="optionsContainer">
                                @if(old('options') || $categoryAttribute->options)
                                    @foreach(old('options', $categoryAttribute->options ?? []) as $option)
                                        <div class="input-group mb-2">
                                            <input type="text" class="form-control" name="options[]" 
                                                   value="{{ $option }}" placeholder="Seçenek girin">
                                            <button type="button" class="btn btn-outline-danger" onclick="removeOption(this)">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="input-group mb-2">
                                        <input type="text" class="form-control" name="options[]" placeholder="Seçenek girin">
                                        <button type="button" class="btn btn-outline-danger" onclick="removeOption(this)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                @endif
                            </div>
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="addOption()">
                                <i class="bi bi-plus me-2"></i>Seçenek Ekle
                            </button>
                            @error('options')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="is_required" 
                                           name="is_required" value="1" 
                                           {{ old('is_required', $categoryAttribute->is_required) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_required">
                                        Zorunlu Alan
                                    </label>
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="is_variant" 
                                           name="is_variant" value="1" 
                                           {{ old('is_variant', $categoryAttribute->is_variant) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_variant">
                                        Varyant Oluşturur
                                    </label>
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="is_filterable" 
                                           name="is_filterable" value="1" 
                                           {{ old('is_filterable', $categoryAttribute->is_filterable) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_filterable">
                                        Filtreleme İçin Kullanılabilir
                                    </label>
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="is_searchable" 
                                           name="is_searchable" value="1" 
                                           {{ old('is_searchable', $categoryAttribute->is_searchable) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_searchable">
                                        Arama İçin Kullanılabilir
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="sort_order" class="form-label">Sıralama</label>
                                    <input type="number" class="form-control @error('sort_order') is-invalid @enderror" 
                                           id="sort_order" name="sort_order" 
                                           value="{{ old('sort_order', $categoryAttribute->sort_order) }}" min="0">
                                    @error('sort_order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-check mt-4">
                                    <input class="form-check-input" type="checkbox" id="is_active" 
                                           name="is_active" value="1" 
                                           {{ old('is_active', $categoryAttribute->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">
                                        Aktif
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.category-attributes.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-2"></i>İptal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Güncelle
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleOptionsField() {
    const type = document.getElementById('type').value;
    const optionsField = document.getElementById('optionsField');
    
    if (type === 'select' || type === 'multiselect') {
        optionsField.style.display = 'block';
    } else {
        optionsField.style.display = 'none';
    }
}

function addOption() {
    const container = document.getElementById('optionsContainer');
    const div = document.createElement('div');
    div.className = 'input-group mb-2';
    div.innerHTML = `
        <input type="text" class="form-control" name="options[]" placeholder="Seçenek girin">
        <button type="button" class="btn btn-outline-danger" onclick="removeOption(this)">
            <i class="bi bi-trash"></i>
        </button>
    `;
    container.appendChild(div);
}

function removeOption(button) {
    button.parentElement.remove();
}

// Sayfa yüklendiğinde seçenekler alanını kontrol et
document.addEventListener('DOMContentLoaded', function() {
    toggleOptionsField();
});
</script>
@endsection

