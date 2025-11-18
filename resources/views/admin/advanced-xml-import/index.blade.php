@extends('layouts.admin')

@section('title', 'Gelişmiş XML Entegrasyonu')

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
                @foreach($imports as $import)
                    <option value="{{ $import->id }}">{{ $import->name }}</option>
                @endforeach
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
                        <div class="step-item active" id="step1">
                            <div class="step-number">1</div>
                            <div class="step-content">
                                <div class="step-title">Ayarı içe aktar</div>
                                <div class="step-subtitle">Ana besleme ayarı</div>
                            </div>
                        </div>
                        <div class="step-item" id="step2">
                            <div class="step-number">2</div>
                            <div class="step-content">
                                <div class="step-title">Etiket ayarları</div>
                                <div class="step-subtitle">Ürün verilerine etiket atayın</div>
                            </div>
                        </div>
                        <div class="step-item" id="step3">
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
        <!-- Left Panel -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-cog mr-2"></i>
                        Ana ayar
                    </h6>
                </div>
                <div class="card-body">
                    <form id="mainSettingsForm">
                        <!-- XML Connection -->
                        <div class="form-group row">
                            <div class="col-md-6">
                                <label for="xml_url">XML dosyasına bağlantı</label>
                                <div class="input-group">
                                    <input type="url" class="form-control" id="xml_url" name="xml_url" 
                                           placeholder="XML dosya URL'si" required>
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary" type="button" onclick="downloadXml()">
                                            İndir
                                        </button>
                                    </div>
                                </div>
                                <div id="xml-status" class="mt-2"></div>
                            </div>
                        </div>

                        <!-- Download Images -->
                        <div class="form-group row">
                            <div class="col-md-6">
                                <label>Görüntüleri indirin ve kontrol edin</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="download_images" id="download_images_yes" value="1" checked>
                                    <label class="form-check-label" for="download_images_yes">
                                        Evet
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="download_images" id="download_images_no" value="0">
                                    <label class="form-check-label" for="download_images_no">
                                        Hayır
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Import Parts -->
                        <div class="form-group row">
                            <div class="col-md-6">
                                <label for="import_parts">Bölünmüş içe aktarma</label>
                                <select class="form-control" id="import_parts" name="import_parts">
                                    <option value="1">1 part(s)</option>
                                    <option value="2">2 part(s)</option>
                                    <option value="3">3 part(s)</option>
                                    <option value="4">4 part(s)</option>
                                    <option value="5">5 part(s)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Product Tag -->
                        <div class="form-group row">
                            <div class="col-md-6">
                                <label for="product_tag">Ürün etiketini öğelerle tekrarla</label>
                                <select class="form-control" id="product_tag" name="product_tag">
                                    <option value="SHOP">SHOP</option>
                                    <option value="PRODUCT">PRODUCT</option>
                                    <option value="ITEM">ITEM</option>
                                    <option value="GOODS">GOODS</option>
                                </select>
                            </div>
                        </div>

                        <!-- Primary Key -->
                        <div class="form-group row">
                            <div class="col-md-6">
                                <label for="primary_key">Benzersiz Ürün ID veya Ürün Kodu</label>
                                <select class="form-control" id="primary_key" name="primary_key">
                                    <option value="product_id">Ürün ID</option>
                                    <option value="sku">Ürün Kodu</option>
                                    <option value="model">Model</option>
                                </select>
                            </div>
                        </div>

                        <!-- Multiple Feed -->
                        <div class="form-group row">
                            <div class="col-md-6">
                                <label for="multiple_feed">Yalnızca bu beslemedeki ürünleri kontrol edin</label>
                                <select class="form-control" id="multiple_feed" name="multiple_feed">
                                    <option value="0">Hayır</option>
                                    <option value="1">Evet</option>
                                </select>
                            </div>
                        </div>

                        <!-- Global Language -->
                        <div class="form-group row">
                            <div class="col-md-6">
                                <label for="global_language">Çeviri için ana dil</label>
                                <select class="form-control" id="global_language" name="global_language">
                                    <option value="tr">Türkçe</option>
                                    <option value="en">İngilizce</option>
                                    <option value="de">Almanca</option>
                                    <option value="fr">Fransızca</option>
                                </select>
                            </div>
                        </div>

                        <!-- Out of Stock Status -->
                        <div class="form-group row">
                            <div class="col-md-6">
                                <label for="out_of_stock_status">Ürün miktarı 0 olduğunda durum</label>
                                <select class="form-control" id="out_of_stock_status" name="out_of_stock_status">
                                    <option value="2-3_days">2-3 gün içinde</option>
                                    <option value="1_week">1 hafta içinde</option>
                                    <option value="2_weeks">2 hafta içinde</option>
                                    <option value="out_of_stock">Stokta yok</option>
                                </select>
                            </div>
                        </div>

                        <!-- Tax Class -->
                        <div class="form-group row">
                            <div class="col-md-6">
                                <label for="tax_class">Ürün fiyatı için vergi oranı</label>
                                <select class="form-control" id="tax_class" name="tax_class">
                                    <option value="none">Yok</option>
                                    <option value="standard">Standart</option>
                                    <option value="reduced">İndirimli</option>
                                    <option value="zero">Sıfır</option>
                                </select>
                            </div>
                        </div>

                        <!-- Length Class -->
                        <div class="form-group row">
                            <div class="col-md-6">
                                <label for="length_class">Ürün uzunluk sınıfı</label>
                                <select class="form-control" id="length_class" name="length_class">
                                    <option value="centimeter">Centimeter</option>
                                    <option value="millimeter">Millimeter</option>
                                    <option value="inch">Inch</option>
                                </select>
                            </div>
                        </div>

                        <!-- Weight Class -->
                        <div class="form-group row">
                            <div class="col-md-6">
                                <label for="weight_class">Ürün ağırlık sınıfı</label>
                                <select class="form-control" id="weight_class" name="weight_class">
                                    <option value="kilogram">Kilogram</option>
                                    <option value="gram">Gram</option>
                                    <option value="pound">Pound</option>
                                </select>
                            </div>
                        </div>

                        <!-- Default Manufacturer -->
                        <div class="form-group row">
                            <div class="col-md-6">
                                <label for="default_manufacturer_id">XML'de değilse</label>
                                <select class="form-control" id="default_manufacturer_id" name="default_manufacturer_id">
                                    <option value="">- seç -</option>
                                    <option value="1">Üretici 1</option>
                                    <option value="2">Üretici 2</option>
                                </select>
                            </div>
                        </div>

                        <!-- Default Feature Group -->
                        <div class="form-group row">
                            <div class="col-md-6">
                                <label for="default_feature_group">xmlde değilse, öznitelik grubunun adı</label>
                                <input type="text" class="form-control" id="default_feature_group" name="default_feature_group">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right Panel - Info -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="fas fa-info-circle mr-2"></i>
                        Bilgi
                    </h6>
                </div>
                <div class="card-body">
                    <div class="info-item">
                        <strong>Toplam çalışan:</strong>
                        <span id="total-workers">-</span>
                    </div>
                    <div class="info-item">
                        <strong>XML boyutu:</strong>
                        <span id="xml-size">0 MB</span>
                    </div>
                    <div class="info-item">
                        <strong>XMLdeki Ürünler:</strong>
                        <span id="xml-products">-</span>
                    </div>
                    <div class="info-item">
                        <strong>Son içe aktarma zamanı:</strong>
                        <span id="last-import-time">-</span>
                    </div>
                    <div class="info-item">
                        <strong>Son içe aktarma başlangıcı:</strong>
                        <span id="last-import-start">-</span>
                    </div>
                    <div class="info-item">
                        <strong>Son içe aktarma sonu:</strong>
                        <span id="last-import-end">-</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal for New Import -->
<div class="modal fade" id="newImportModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Yeni İçe Aktarma Oluştur</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="newImportForm">
                    <div class="form-group">
                        <label for="import_name">Import Adı</label>
                        <input type="text" class="form-control" id="import_name" name="name" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">İptal</button>
                <button type="button" class="btn btn-primary" onclick="createImport()">Oluştur</button>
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

.info-item {
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
}

.info-item:last-child {
    border-bottom: none;
    margin-bottom: 0;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    font-weight: 600;
    margin-bottom: 5px;
}
</style>
@endsection

@section('scripts')
<script>
let currentImportId = null;

// Import selector change
document.getElementById('importSelector').addEventListener('change', function() {
    if (this.value) {
        loadImport(this.value);
    }
});

function loadImport(importId) {
    // Import verilerini yükle
    fetch(`/admin/advanced-xml-import/${importId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                populateForm(data.import);
                updateInfo(data.import);
                currentImportId = importId;
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

function populateForm(importData) {
    // Form alanlarını doldur
    document.getElementById('xml_url').value = importData.xml_url || '';
    document.getElementById('import_parts').value = importData.import_parts || '1';
    document.getElementById('product_tag').value = importData.product_tag || 'SHOP';
    document.getElementById('primary_key').value = importData.primary_key || 'product_id';
    document.getElementById('multiple_feed').value = importData.multiple_feed || '0';
    document.getElementById('global_language').value = importData.global_language || 'tr';
    document.getElementById('out_of_stock_status').value = importData.out_of_stock_status || '2-3_days';
    document.getElementById('tax_class').value = importData.tax_class || 'none';
    document.getElementById('length_class').value = importData.length_class || 'centimeter';
    document.getElementById('weight_class').value = importData.weight_class || 'kilogram';
    document.getElementById('default_manufacturer_id').value = importData.default_manufacturer_id || '';
    document.getElementById('default_feature_group').value = importData.default_feature_group || '';
    
    // Radio buttons
    if (importData.download_images) {
        document.getElementById('download_images_yes').checked = true;
    } else {
        document.getElementById('download_images_no').checked = true;
    }
}

function updateInfo(importData) {
    document.getElementById('xml-size').textContent = importData.xml_size_mb + ' MB';
    document.getElementById('xml-products').textContent = importData.total_products || '-';
    document.getElementById('last-import-time').textContent = importData.last_import_time || '-';
    document.getElementById('last-import-start').textContent = importData.last_import_start || '-';
    document.getElementById('last-import-end').textContent = importData.last_import_end || '-';
}

function downloadXml() {
    const xmlUrl = document.getElementById('xml_url').value;
    if (!xmlUrl) {
        alert('Lütfen XML URL\'sini girin');
        return;
    }

    const statusDiv = document.getElementById('xml-status');
    statusDiv.innerHTML = '<i class="fas fa-spinner fa-spin"></i> XML indiriliyor...';

    fetch('/admin/advanced-xml-import/download-xml', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            xml_url: xmlUrl
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            statusDiv.innerHTML = '<i class="fas fa-check text-success"></i> XML başarıyla indirildi';
            updateInfo(data.analysis);
        } else {
            statusDiv.innerHTML = '<i class="fas fa-times text-danger"></i> ' + data.message;
        }
    })
    .catch(error => {
        statusDiv.innerHTML = '<i class="fas fa-times text-danger"></i> XML indirme hatası';
        console.error('Error:', error);
    });
}

function createNewImport() {
    $('#newImportModal').modal('show');
}

function createImport() {
    const name = document.getElementById('import_name').value;
    if (!name) {
        alert('Lütfen import adını girin');
        return;
    }

    fetch('/admin/advanced-xml-import', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            name: name,
            xml_url: document.getElementById('xml_url').value,
            download_images: document.querySelector('input[name="download_images"]:checked').value === '1',
            import_parts: document.getElementById('import_parts').value,
            product_tag: document.getElementById('product_tag').value,
            primary_key: document.getElementById('primary_key').value,
            multiple_feed: document.getElementById('multiple_feed').value === '1',
            global_language: document.getElementById('global_language').value,
            out_of_stock_status: document.getElementById('out_of_stock_status').value,
            tax_class: document.getElementById('tax_class').value,
            length_class: document.getElementById('length_class').value,
            weight_class: document.getElementById('weight_class').value,
            default_manufacturer_id: document.getElementById('default_manufacturer_id').value,
            default_feature_group: document.getElementById('default_feature_group').value,
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            $('#newImportModal').modal('hide');
            location.reload();
        } else {
            alert('Hata: ' + data.message);
        }
    })
    .catch(error => {
        alert('Import oluşturulurken hata oluştu');
        console.error('Error:', error);
    });
}

function saveImport() {
    if (!currentImportId) {
        alert('Lütfen bir import seçin');
        return;
    }

    const formData = new FormData(document.getElementById('mainSettingsForm'));
    const data = Object.fromEntries(formData.entries());

    fetch(`/admin/advanced-xml-import/${currentImportId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Import başarıyla kaydedildi');
        } else {
            alert('Hata: ' + data.message);
        }
    })
    .catch(error => {
        alert('Kaydetme sırasında hata oluştu');
        console.error('Error:', error);
    });
}
</script>
@endsection
