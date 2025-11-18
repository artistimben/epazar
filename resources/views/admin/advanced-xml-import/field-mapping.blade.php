@extends('layouts.admin')

@section('title', 'Etiket Ayarları - Gelişmiş XML Entegrasyonu')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-download mr-2"></i>
            Gelişmiş XML Entegrasyonu
        </h1>
        <div class="d-flex align-items-center">
            <select class="form-control mr-2" id="importSelector" style="width: 200px;">
                <option value="">İçe aktarmayı seçin:</option>
                @if($import)
                    <option value="{{ $import->id }}" selected>{{ $import->name }}</option>
                @endif
            </select>
            <button class="btn btn-primary mr-2" onclick="createNewImport()">
                <i class="fas fa-plus"></i> Yeni içe aktarma ekle
            </button>
            <button class="btn btn-success" onclick="saveImport()">
                <i class="fas fa-save"></i> İçe aktarmayı kaydet
            </button>
        </div>
    </div>

    <!-- Steps Navigation -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="step-item" onclick="goToStep(1)">
                            <div class="step-number">1</div>
                            <div class="step-content">
                                <div class="step-title">Ayarı içe aktar</div>
                                <div class="step-subtitle">Ana besleme ayarı</div>
                            </div>
                        </div>
                        <div class="step-item active" id="step2">
                            <div class="step-number">2</div>
                            <div class="step-content">
                                <div class="step-title">Etiket ayarları</div>
                                <div class="step-subtitle">Ürün verilerine etiket atayın</div>
                            </div>
                        </div>
                        <div class="step-item" onclick="goToStep(3)">
                            <div class="step-number">3</div>
                            <div class="step-content">
                                <div class="step-title">İçe Aktar & CRON</div>
                                <div class="step-subtitle">İçe aktarmayı başlatın</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row">
        <!-- Left Panel - Label Preview -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-tags mr-2"></i>
                        Etiket Önizleme
                    </h6>
                </div>
                <div class="card-body">
                    <div id="xml-preview">
                        @if($import && $import->xml_size_mb > 0)
                            <div class="xml-structure">
                                <div class="xml-line">
                                    <span class="xml-tag">&lt;{{ $import->product_tag }}&gt;</span>
                                </div>
                                <div class="xml-line">
                                    <span class="xml-tag">&lt;{{ $import->product_tag }}ITEM&gt;</span>
                                </div>
                                
                                @if($availableFields)
                                    @foreach($availableFields as $field)
                                        <div class="xml-field-row">
                                            <div class="xml-field">
                                                <span class="xml-tag">&lt;{{ strtoupper($field) }}&gt;</span>
                                                <span class="xml-value">{{ $field }} örnek değer {{ rand(100, 999) }}</span>
                                                <span class="xml-tag">&lt;/{{ strtoupper($field) }}&gt;</span>
                                            </div>
                                            <div class="field-mapping">
                                                <label>İçerik:</label>
                                                <select class="form-control field-select" data-field="{{ $field }}">
                                                    <option value="- atla -">- atla -</option>
                                                    <option value="name">Ürün adı (tr-tr)</option>
                                                    <option value="description">Ürün açıklaması (tr-tr)</option>
                                                    <option value="meta_description">Meta açıklama (tr-tr)</option>
                                                    <option value="meta_keywords">Meta anahtar kelimeler (tr-tr)</option>
                                                    <option value="tags">Ürün etiketleri (tr-tr)</option>
                                                    <option value="model">Model</option>
                                                    <option value="sku">SKU</option>
                                                    <option value="upc">UPC</option>
                                                    <option value="ean">EAN</option>
                                                    <option value="jan">JAN</option>
                                                    <option value="isbn">ISBN</option>
                                                    <option value="mpn">MPN</option>
                                                    <option value="quantity">Miktar</option>
                                                    <option value="price">Fiyat</option>
                                                    <option value="special_price">Özel fiyat</option>
                                                    <option value="cost_price">Maliyet fiyatı</option>
                                                    <option value="weight">Ağırlık</option>
                                                    <option value="length">Uzunluk</option>
                                                    <option value="width">Genişlik</option>
                                                    <option value="height">Yükseklik</option>
                                                    <option value="category">Kategori</option>
                                                    <option value="manufacturer">Üretici</option>
                                                    <option value="status">Durum</option>
                                                    <option value="feature_group">Özellik grubu (tr-tr)</option>
                                                    <option value="feature_name">Özellik adı (tr-tr)</option>
                                                    <option value="feature_value">Özellik değeri (tr-tr)</option>
                                                    @for($i = 1; $i <= 17; $i++)
                                                        <option value="image_{{ $i }}">Ürün resmi {{ sprintf('%02d', $i) }}</option>
                                                    @endfor
                                                </select>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle"></i>
                                        XML analiz edilmedi. Lütfen önce XML URL'sini girin ve indirin.
                                    </div>
                                @endif
                                
                                <div class="xml-line">
                                    <span class="xml-tag">&lt;/{{ $import->product_tag }}ITEM&gt;</span>
                                </div>
                                <div class="xml-line">
                                    <span class="xml-tag">&lt;/{{ $import->product_tag }}&gt;</span>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                Önce XML ayarlarını tamamlayın.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Panel - Product Preview -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="fas fa-eye mr-2"></i>
                        Ürün Önizlemesi
                    </h6>
                </div>
                <div class="card-body">
                    <div class="product-preview">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Tür</th>
                                    <th>Değer</th>
                                </tr>
                            </thead>
                            <tbody id="preview-table">
                                <tr>
                                    <td colspan="2" class="text-center text-muted">
                                        Eşleştirmeleri yapın
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('styles')
<style>
.step-item {
    display: flex;
    align-items: center;
    padding: 15px;
    border-radius: 8px;
    transition: all 0.3s ease;
    cursor: pointer;
}

.step-item.active {
    background-color: #007bff;
    color: white;
}

.step-item:not(.active) {
    background-color: #f8f9fa;
    color: #6c757d;
}

.step-number {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: rgba(255, 255, 255, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    margin-right: 15px;
}

.step-item:not(.active) .step-number {
    background-color: #dee2e6;
    color: #6c757d;
}

.step-title {
    font-weight: bold;
    margin-bottom: 2px;
}

.step-subtitle {
    font-size: 0.9em;
    opacity: 0.8;
}

.xml-structure {
    font-family: 'Courier New', monospace;
    background-color: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    border: 1px solid #dee2e6;
}

.xml-line {
    margin-bottom: 10px;
    color: #495057;
}

.xml-field-row {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
    padding: 10px;
    background-color: white;
    border-radius: 5px;
    border: 1px solid #e9ecef;
}

.xml-field {
    flex: 1;
    font-family: 'Courier New', monospace;
    color: #495057;
}

.xml-tag {
    color: #007bff;
    font-weight: bold;
}

.xml-value {
    color: #28a745;
    margin: 0 5px;
}

.field-mapping {
    margin-left: 20px;
    min-width: 250px;
}

.field-mapping label {
    font-size: 0.9em;
    font-weight: 600;
    margin-bottom: 5px;
    display: block;
}

.field-select {
    font-size: 0.9em;
}

.product-preview {
    max-height: 400px;
    overflow-y: auto;
}

.preview-table td {
    padding: 8px;
    font-size: 0.9em;
}
</style>
@endsection

@section('scripts')
<script>
let currentImportId = {{ $import->id ?? 'null' }};
let fieldMappings = {};

// Field select change handler
document.addEventListener('change', function(e) {
    if (e.target.classList.contains('field-select')) {
        const field = e.target.dataset.field;
        const value = e.target.value;
        
        fieldMappings[field] = value;
        updatePreview();
    }
});

function updatePreview() {
    const previewTable = document.getElementById('preview-table');
    previewTable.innerHTML = '';
    
    Object.keys(fieldMappings).forEach(field => {
        const mapping = fieldMappings[field];
        if (mapping !== '- atla -') {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${mapping}</td>
                <td>${field} örnek değer</td>
            `;
            previewTable.appendChild(row);
        }
    });
    
    if (previewTable.children.length === 0) {
        previewTable.innerHTML = `
            <tr>
                <td colspan="2" class="text-center text-muted">
                    Eşleştirmeleri yapın
                </td>
            </tr>
        `;
    }
}

function saveImport() {
    if (!currentImportId) {
        alert('Lütfen bir import seçin');
        return;
    }

    fetch(`/admin/advanced-xml-import/${currentImportId}/field-mappings`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            field_mappings: fieldMappings
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Alan eşleştirmeleri kaydedildi');
        } else {
            alert('Hata: ' + data.message);
        }
    })
    .catch(error => {
        alert('Kaydetme sırasında hata oluştu');
        console.error('Error:', error);
    });
}

function goToStep(step) {
    if (step === 1) {
        window.location.href = '/admin/advanced-xml-import';
    } else if (step === 3) {
        window.location.href = `/admin/advanced-xml-import/${currentImportId}/import`;
    }
}

function createNewImport() {
    window.location.href = '/admin/advanced-xml-import';
}

// Load existing field mappings
@if($import && $import->field_mappings)
    fieldMappings = @json($import->field_mappings);
    
    // Set select values
    Object.keys(fieldMappings).forEach(field => {
        const select = document.querySelector(`select[data-field="${field}"]`);
        if (select) {
            select.value = fieldMappings[field];
        }
    });
    
    updatePreview();
@endif
</script>
@endsection
