@extends('vendor.layout')

@section('title', 'Otomatik Import Düzenle')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">Otomatik Import Düzenle</h2>
                    <p class="text-muted mb-0">{{ $autoImport->name }}</p>
                </div>
                <a href="{{ route('vendor.auto-import.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Geri Dön
                </a>
            </div>

            <form action="{{ route('vendor.auto-import.update', $autoImport->id) }}" method="POST" id="autoImportForm">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <!-- Basic Settings -->
                    <div class="col-md-8">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="bi bi-gear me-2"></i>Temel Ayarlar
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Import Adı</label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                                   id="name" name="name" value="{{ old('name', $autoImport->name) }}" required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="form-text text-muted">Bu import için açıklayıcı bir isim</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="source_type" class="form-label">Kaynak Türü</label>
                                            <select class="form-select @error('source_type') is-invalid @enderror" 
                                                    id="source_type" name="source_type" required>
                                                <option value="">Tür Seçin</option>
                                                <option value="xml_feed" {{ old('source_type', $autoImport->source_type) === 'xml_feed' ? 'selected' : '' }}>XML Feed</option>
                                                <option value="api" {{ old('source_type', $autoImport->source_type) === 'api' ? 'selected' : '' }}>API</option>
                                                <option value="url" {{ old('source_type', $autoImport->source_type) === 'url' ? 'selected' : '' }}>URL</option>
                                            </select>
                                            @error('source_type')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="source_url" class="form-label">Kaynak URL</label>
                                    <input type="url" class="form-control @error('source_url') is-invalid @enderror" 
                                           id="source_url" name="source_url" value="{{ old('source_url', $autoImport->source_url) }}" required>
                                    @error('source_url')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">XML feed, API endpoint veya ürün listesi URL'i</small>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="import_frequency" class="form-label">Import Sıklığı</label>
                                            <select class="form-select @error('import_frequency') is-invalid @enderror" 
                                                    id="import_frequency" name="import_frequency" required>
                                                <option value="">Sıklık Seçin</option>
                                                <option value="hourly" {{ old('import_frequency', $autoImport->import_frequency) === 'hourly' ? 'selected' : '' }}>Saatlik</option>
                                                <option value="daily" {{ old('import_frequency', $autoImport->import_frequency) === 'daily' ? 'selected' : '' }}>Günlük</option>
                                                <option value="weekly" {{ old('import_frequency', $autoImport->import_frequency) === 'weekly' ? 'selected' : '' }}>Haftalık</option>
                                                <option value="monthly" {{ old('import_frequency', $autoImport->import_frequency) === 'monthly' ? 'selected' : '' }}>Aylık</option>
                                            </select>
                                            @error('import_frequency')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">İşlem Seçenekleri</label>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" 
                                                       {{ old('is_active', $autoImport->is_active) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_active">
                                                    Otomatik import'u aktif et
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="auto_activate" name="auto_activate" value="1" 
                                                       {{ old('auto_activate', $autoImport->auto_activate) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="auto_activate">
                                                    İçe aktarılan ürünleri otomatik aktif et
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="update_existing" name="update_existing" value="1" 
                                                       {{ old('update_existing', $autoImport->update_existing) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="update_existing">
                                                    Mevcut ürünleri güncelle
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="notes" class="form-label">Notlar</label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                                              id="notes" name="notes" rows="3">{{ old('notes', $autoImport->notes) }}</textarea>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Bu import hakkında notlar</small>
                                </div>
                            </div>
                        </div>

                        <!-- API Settings -->
                        <div class="card mb-4" id="apiSettings" style="display: none;">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="bi bi-key me-2"></i>API Ayarları
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="api_key" class="form-label">API Anahtarı</label>
                                            <input type="text" class="form-control @error('api_key') is-invalid @enderror" 
                                                   id="api_key" name="api_key" value="{{ old('api_key', $autoImport->api_key) }}">
                                            @error('api_key')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="api_secret" class="form-label">API Secret</label>
                                            <input type="password" class="form-control @error('api_secret') is-invalid @enderror" 
                                                   id="api_secret" name="api_secret" value="{{ old('api_secret', $autoImport->api_secret) }}">
                                            @error('api_secret')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="headers" class="form-label">Ek HTTP Headers (JSON)</label>
                                    <textarea class="form-control @error('headers') is-invalid @enderror" 
                                              id="headers" name="headers" rows="3" 
                                              placeholder='{"Authorization": "Bearer token", "Content-Type": "application/json"}'>{{ old('headers', $autoImport->headers ? json_encode(json_decode($autoImport->headers), JSON_PRETTY_PRINT) : '') }}</textarea>
                                    @error('headers')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">API istekleri için ek header'lar (JSON formatında)</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Advanced Settings -->
                    <div class="col-md-4">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="bi bi-sliders me-2"></i>Gelişmiş Ayarlar
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="category_mapping" class="form-label">Kategori Eşleştirme (JSON)</label>
                                    <textarea class="form-control @error('category_mapping') is-invalid @enderror" 
                                              id="category_mapping" name="category_mapping" rows="4" 
                                              placeholder='{"Kaynak Kategori": "Hedef Kategori", "Elektronik": "Teknoloji"}'>{{ old('category_mapping', $autoImport->category_mapping ? json_encode(json_decode($autoImport->category_mapping), JSON_PRETTY_PRINT) : '') }}</textarea>
                                    @error('category_mapping')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Kaynak kategori adlarını hedef kategorilere eşleştirin</small>
                                </div>

                                <div class="mb-3">
                                    <label for="field_mapping" class="form-label">Alan Eşleştirme (JSON)</label>
                                    <textarea class="form-control @error('field_mapping') is-invalid @enderror" 
                                              id="field_mapping" name="field_mapping" rows="4" 
                                              placeholder='{"kaynak_alan": "hedef_alan", "title": "name", "price": "price"}'>{{ old('field_mapping', $autoImport->field_mapping ? json_encode(json_decode($autoImport->field_mapping), JSON_PRETTY_PRINT) : '') }}</textarea>
                                    @error('field_mapping')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Kaynak alan adlarını hedef alanlara eşleştirin</small>
                                </div>

                                <div class="mb-3">
                                    <label for="filters" class="form-label">Filtreler (JSON)</label>
                                    <textarea class="form-control @error('filters') is-invalid @enderror" 
                                              id="filters" name="filters" rows="4" 
                                              placeholder='{"min_price": 10, "max_price": 1000, "categories": ["Elektronik"]}'>{{ old('filters', $autoImport->filters ? json_encode(json_decode($autoImport->filters), JSON_PRETTY_PRINT) : '') }}</textarea>
                                    @error('filters')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">İçe aktarılacak ürünleri filtrelemek için</small>
                                </div>
                            </div>
                        </div>

                        <!-- Import Statistics -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="bi bi-bar-chart me-2"></i>İstatistikler
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-6 mb-3">
                                        <div class="border-end">
                                            <h5 class="text-primary mb-1">{{ $autoImport->total_imported }}</h5>
                                            <small class="text-muted">Toplam Ürün</small>
                                        </div>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <h5 class="text-info mb-1">{{ $autoImport->status }}</h5>
                                        <small class="text-muted">Durum</small>
                                    </div>
                                    <div class="col-12">
                                        @if($autoImport->last_run_at)
                                            <small class="text-muted">
                                                <strong>Son Çalışma:</strong><br>
                                                {{ \Carbon\Carbon::parse($autoImport->last_run_at)->format('d.m.Y H:i') }}
                                            </small>
                                        @else
                                            <small class="text-muted">Henüz çalışmadı</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('vendor.auto-import.index') }}" class="btn btn-outline-secondary">
                                        <i class="bi bi-x me-2"></i>İptal
                                    </a>
                                    <div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-save me-2"></i>Güncelle
                                        </button>
                                        <a href="{{ route('vendor.auto-import.logs', $autoImport->id) }}" class="btn btn-outline-info ms-2">
                                            <i class="bi bi-list-ul me-2"></i>Logları Görüntüle
                                        </a>
                                    </div>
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
    const sourceTypeSelect = document.getElementById('source_type');
    const apiSettings = document.getElementById('apiSettings');

    // Show/hide API settings based on source type
    function toggleApiSettings() {
        if (sourceTypeSelect.value === 'api') {
            apiSettings.style.display = 'block';
        } else {
            apiSettings.style.display = 'none';
        }
    }

    sourceTypeSelect.addEventListener('change', toggleApiSettings);
    
    // Initial call
    toggleApiSettings();

    // JSON validation for textareas
    function validateJSON(textarea) {
        const value = textarea.value.trim();
        if (value === '') return true;
        
        try {
            JSON.parse(value);
            textarea.classList.remove('is-invalid');
            textarea.classList.add('is-valid');
            return true;
        } catch (e) {
            textarea.classList.remove('is-valid');
            textarea.classList.add('is-invalid');
            return false;
        }
    }

    // Add JSON validation to relevant textareas
    const jsonTextareas = ['category_mapping', 'field_mapping', 'filters', 'headers'];
    jsonTextareas.forEach(id => {
        const textarea = document.getElementById(id);
        if (textarea) {
            textarea.addEventListener('blur', () => validateJSON(textarea));
            textarea.addEventListener('input', () => {
                if (textarea.classList.contains('is-invalid')) {
                    validateJSON(textarea);
                }
            });
        }
    });

    // Form submission validation
    document.getElementById('autoImportForm').addEventListener('submit', function(e) {
        let isValid = true;
        
        // Validate JSON fields
        jsonTextareas.forEach(id => {
            const textarea = document.getElementById(id);
            if (textarea && textarea.value.trim() !== '') {
                if (!validateJSON(textarea)) {
                    isValid = false;
                }
            }
        });

        if (!isValid) {
            e.preventDefault();
            alert('Lütfen JSON formatında hata olan alanları düzeltin.');
        }
    });
});
</script>
@endsection
