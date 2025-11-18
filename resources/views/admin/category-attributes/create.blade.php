@extends('layouts.admin')

@section('title', 'Yeni Kategori Özelliği')
@section('page-title', 'Yeni Kategori Özelliği')
@section('page-description', 'Yeni bir kategori özelliği ekleyin')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Özellik Bilgileri</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.category-attributes.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="category_id" class="form-label">Kategori *</label>
                            <select class="form-select @error('category_id') is-invalid @enderror" 
                                    id="category_id" name="category_id" required>
                                <option value="">Kategori Seçiniz</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" 
                                        {{ (old('category_id', request('category_id')) == $category->id) ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Özellik Adı (İngilizce) *</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name') }}" required
                                       placeholder="Örn: color, size, brand">
                                <small class="text-muted">API için kullanılacak ad (snake_case)</small>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="label" class="form-label">Etiket (Türkçe) *</label>
                                <input type="text" class="form-control @error('label') is-invalid @enderror" 
                                       id="label" name="label" value="{{ old('label') }}" required
                                       placeholder="Örn: Renk, Beden, Marka">
                                <small class="text-muted">Kullanıcıya gösterilecek ad</small>
                                @error('label')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="type" class="form-label">Özellik Tipi *</label>
                            <select class="form-select @error('type') is-invalid @enderror" 
                                    id="type" name="type" required onchange="toggleOptions()">
                                <option value="">Seçiniz</option>
                                <option value="text" {{ old('type') == 'text' ? 'selected' : '' }}>Metin</option>
                                <option value="number" {{ old('type') == 'number' ? 'selected' : '' }}>Sayı</option>
                                <option value="select" {{ old('type') == 'select' ? 'selected' : '' }}>Seçim (Tek)</option>
                                <option value="multiselect" {{ old('type') == 'multiselect' ? 'selected' : '' }}>Seçim (Çoklu)</option>
                                <option value="color" {{ old('type') == 'color' ? 'selected' : '' }}>Renk</option>
                                <option value="size" {{ old('type') == 'size' ? 'selected' : '' }}>Beden</option>
                                <option value="boolean" {{ old('type') == 'boolean' ? 'selected' : '' }}>Evet/Hayır</option>
                                <option value="date" {{ old('type') == 'date' ? 'selected' : '' }}>Tarih</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3" id="optionsDiv" style="display: none;">
                            <label for="options" class="form-label">Seçenekler (JSON)</label>
                            <textarea class="form-control @error('options') is-invalid @enderror" 
                                      id="options" name="options" rows="4">{{ old('options') }}</textarea>
                            <small class="text-muted">Örn: ["Siyah","Beyaz","Mavi"] veya {"S":"Small","M":"Medium","L":"Large"}</small>
                            @error('options')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="is_required" name="is_required" value="1"
                                   {{ old('is_required') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_required">
                                Bu özellik zorunlu mu?
                            </label>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('admin.category-attributes.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Geri Dön
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i>Özelliği Kaydet
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
function toggleOptions() {
    const type = document.getElementById('type').value;
    const optionsDiv = document.getElementById('optionsDiv');
    
    if (type === 'select' || type === 'multiselect' || type === 'color' || type === 'size') {
        optionsDiv.style.display = 'block';
    } else {
        optionsDiv.style.display = 'none';
    }
}

// Check on page load
document.addEventListener('DOMContentLoaded', function() {
    toggleOptions();
});
</script>
@endsection
@endsection
