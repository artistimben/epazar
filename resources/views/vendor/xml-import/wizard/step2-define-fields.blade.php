@extends('vendor.layout')

@section('page-title', 'Adım 2: Alan Tanımlama')
@section('page-subtitle', 'XML alanlarını tanımlayın')

@section('content')
<div class="container-fluid">
    <!-- Wizard Progress -->
    <div class="wizard-progress mb-4">
        <div class="step completed">✓ 1. XML Yükle</div>
        <div class="step active">2. Alan Tanımlama</div>
        <div class="step">3. Kategori Eşleştir</div>
        <div class="step">4. Ayarlar</div>
        <div class="step">5. İçe Aktar</div>
        <div class="step">6. Sonuç</div>
    </div>

    @if(!empty($previousMappings) && count($previousMappings) > 0)
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill"></i>
        <strong>Kaydedilmiş Alan Tanımlamaları Yüklendi!</strong>
        <p class="mb-0">Önceki import'tan {{ count($previousMappings) }} alan tanımlaması otomatik olarak yüklendi. İsterseniz değiştirebilirsiniz.</p>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle"></i> <strong>{{ session('error') }}</strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    
    <!-- LocalStorage Bilgi Mesajı (JavaScript ile doldurulacak) -->
    <div id="localStorageInfo" class="alert alert-success alert-dismissible fade show d-none" role="alert">
        <i class="bi bi-cloud-check-fill"></i>
        <strong>Seçimleriniz Hatırlandı!</strong>
        <p class="mb-0">Önceki seçimleriniz otomatik olarak yüklendi. Değişiklik yapabilir veya olduğu gibi kullanabilirsiniz.</p>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    
    <div class="alert alert-info py-2 mb-3">
        <i class="bi bi-info-circle"></i> <strong>XML'deki alanları tanımlayın:</strong> Her alan için dropdown'dan uygun sistem alanını seçin.
        <span class="text-success fw-bold">Seçimleriniz otomatik olarak kaydediliyor! ✅</span>
    </div>

    <div class="card">
        <div class="card-header bg-white sticky-top shadow-sm" style="z-index: 10;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="m-0">XML Alanları ve Tanımlamaları</h5>
                    <small class="text-muted">{{ count($availableFields) }} alan bulundu</small>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-warning btn-sm" id="clearSavedBtn" title="Kaydedilmiş seçimleri temizle">
                        <i class="bi bi-trash"></i> Kayıtlı Seçimleri Sil
                    </button>
                    <button type="button" class="btn btn-success" id="saveBtn">
                        <i class="bi bi-check-circle"></i> Kaydet ve Devam Et
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <form id="fieldDefinitionForm">
                @csrf
                
                <div class="table-responsive" style="max-height: calc(100vh - 350px); overflow-y: auto;">
                    <table class="table table-bordered table-hover mb-0">
                        <thead class="table-light sticky-top" style="top: 0; z-index: 5;">
                            <tr>
                                <th width="25%">XML Alanı</th>
                                <th width="35%">Sistem Alanı</th>
                                <th width="40%">Önizleme (İlk 3 Ürün)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($availableFields as $xmlField)
                            <tr>
                                <td>
                                    <strong class="text-primary">{{ $xmlField }}</strong>
                                    @if(isset($previousMappings[$xmlField]))
                                    <span class="badge bg-success ms-2">Kayıtlı</span>
                                    @endif
                                </td>
                                <td>
                                    <select class="form-select form-select-sm" name="field_mappings[{{ $xmlField }}]" id="field_{{ $xmlField }}">
                                        <option value="">-- Seçmeyin / Atla --</option>
                                        <optgroup label="Temel Alanlar">
                                            <option value="xml_product_id" {{ (isset($previousMappings[$xmlField]) && $previousMappings[$xmlField] === 'xml_product_id') ? 'selected' : '' }}>Ürün ID (Zorunlu)</option>
                                            <option value="name" {{ (isset($previousMappings[$xmlField]) && $previousMappings[$xmlField] === 'name') ? 'selected' : '' }}>Ürün Adı (Zorunlu)</option>
                                            <option value="category" {{ (isset($previousMappings[$xmlField]) && $previousMappings[$xmlField] === 'category') ? 'selected' : '' }}>Kategori (Zorunlu)</option>
                                            <option value="price" {{ (isset($previousMappings[$xmlField]) && $previousMappings[$xmlField] === 'price') ? 'selected' : '' }}>Fiyat</option>
                                            <option value="cost_price" {{ (isset($previousMappings[$xmlField]) && $previousMappings[$xmlField] === 'cost_price') ? 'selected' : '' }}>Maliyet Fiyatı</option>
                                            <option value="currency" {{ (isset($previousMappings[$xmlField]) && $previousMappings[$xmlField] === 'currency') ? 'selected' : '' }}>Para Birimi</option>
                                            <option value="vat_rate" {{ (isset($previousMappings[$xmlField]) && $previousMappings[$xmlField] === 'vat_rate') ? 'selected' : '' }}>KDV Oranı (%)</option>
                                            <option value="stock" {{ (isset($previousMappings[$xmlField]) && $previousMappings[$xmlField] === 'stock') ? 'selected' : '' }}>Stok</option>
                                            <option value="description" {{ (isset($previousMappings[$xmlField]) && $previousMappings[$xmlField] === 'description') ? 'selected' : '' }}>Açıklama</option>
                                            <option value="brand" {{ (isset($previousMappings[$xmlField]) && $previousMappings[$xmlField] === 'brand') ? 'selected' : '' }}>Marka</option>
                                            <option value="barcode" {{ (isset($previousMappings[$xmlField]) && $previousMappings[$xmlField] === 'barcode') ? 'selected' : '' }}>Barkod</option>
                                            <option value="images" {{ (isset($previousMappings[$xmlField]) && $previousMappings[$xmlField] === 'images') ? 'selected' : '' }}>Resim URL</option>
                                        </optgroup>
                                        <optgroup label="Ürün Özellikleri">
                                            <option value="technical_specs" {{ (isset($previousMappings[$xmlField]) && $previousMappings[$xmlField] === 'technical_specs') ? 'selected' : '' }}>Teknik Özellikler (TeknikOzellikler)</option>
                                        </optgroup>
                                        <optgroup label="Diğer">
                                            <option value="attributes" {{ (isset($previousMappings[$xmlField]) && $previousMappings[$xmlField] === 'attributes') ? 'selected' : '' }}>Özellikler (Attributes)</option>
                                        </optgroup>
                                    </select>
                                    <small class="text-muted d-block mt-1" id="hint_{{ $xmlField }}"></small>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        @foreach($sampleProducts as $index => $product)
                                            @if(isset($product[$xmlField]))
                                                <div class="mb-1">
                                                    <span class="badge bg-secondary">{{ $index + 1 }}</span>
                                                    {{ substr($product[$xmlField], 0, 60) }}{{ strlen($product[$xmlField]) > 60 ? '...' : '' }}
                                                </div>
                                            @endif
                                        @endforeach
                                    </small>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-3 border-top bg-light">
                    <div class="alert alert-warning mb-0">
                        <strong>⚠️ Zorunlu Alanlar:</strong> En az şu alanları seçmelisiniz:
                        <ul class="mb-0">
                            <li><strong>Ürün ID:</strong> Ürünleri tanımlamak için</li>
                            <li><strong>Ürün Adı:</strong> Ürün başlığı için</li>
                            <li><strong>Kategori:</strong> Kategori eşleştirmesi için</li>
                        </ul>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.wizard-progress {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    margin-bottom: 15px;
}
.wizard-progress .step {
    flex: 1;
    text-align: center;
    padding: 8px 5px;
    background: #f0f0f0;
    margin: 0 3px;
    border-radius: 6px;
    font-weight: 500;
    font-size: 13px;
}
.wizard-progress .step.active {
    background: var(--brand-primary);
    color: white;
}
.wizard-progress .step.completed {
    background: #28a745;
    color: white;
}

/* Sticky table header */
.table-responsive {
    position: relative;
}

.sticky-top {
    position: sticky;
    background: white;
}
</style>

@endsection

@section('scripts')
<script>
const STORAGE_KEY = 'xml_field_mappings_saved';

// LocalStorage'dan kayıtlı seçimleri yükle
function loadSavedMappings() {
    try {
        const saved = localStorage.getItem(STORAGE_KEY);
        if (saved) {
            return JSON.parse(saved);
        }
    } catch (e) {
        console.error('LocalStorage okuma hatası:', e);
    }
    return null;
}

// Seçimleri LocalStorage'a kaydet
function saveMappingsToLocalStorage() {
    const mappings = {};
    document.querySelectorAll('select[name^="field_mappings"]').forEach(select => {
        const xmlField = select.id.replace('field_', '');
        mappings[xmlField] = select.value; // Boş olanlar da kaydedilir!
    });
    
    try {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(mappings));
        console.log('✅ Seçimler LocalStorage\'a kaydedildi:', mappings);
        return true;
    } catch (e) {
        console.error('LocalStorage yazma hatası:', e);
        return false;
    }
}

// Kayıtlı seçimleri temizle
document.getElementById('clearSavedBtn')?.addEventListener('click', function() {
    if (confirm('Kayıtlı tüm seçimleri silmek istediğinizden emin misiniz?\n\nBu işlem sonrası sayfayı yenilemeniz gerekecek.')) {
        localStorage.removeItem(STORAGE_KEY);
        alert('✅ Kayıtlı seçimler silindi!\n\nSayfa yenileniyor...');
        location.reload();
    }
});

// Sayfa yüklendiğinde bilgi mesajını göster
const savedMappings = loadSavedMappings();
if (savedMappings && Object.keys(savedMappings).length > 0) {
    const infoDiv = document.getElementById('localStorageInfo');
    if (infoDiv) {
        infoDiv.classList.remove('d-none');
        const loadedCount = Object.keys(savedMappings).length;
        infoDiv.querySelector('p').textContent = `Daha önce ${loadedCount} alan için yaptığınız seçimler otomatik olarak yüklendi. Değişiklik yapabilir veya olduğu gibi kullanabilirsiniz.`;
    }
}

// Auto-suggest based on field names
document.querySelectorAll('select[name^="field_mappings"]').forEach(select => {
    const xmlField = select.id.replace('field_', '');
    const xmlFieldLower = xmlField.toLowerCase();
    
    // Önce LocalStorage'dan yükle
    if (savedMappings && savedMappings.hasOwnProperty(xmlField)) {
        select.value = savedMappings[xmlField];
        console.log(`📦 "${xmlField}" için kayıtlı değer yüklendi:`, savedMappings[xmlField]);
    } 
    // LocalStorage'da yoksa ve previousMappings de yoksa otomatik tahmin yap
    else if (!select.value || select.value === '') {
        // Auto-select based on field name similarity
        if (xmlFieldLower.includes('id') || xmlFieldLower.includes('sku') || xmlFieldLower.includes('productid') || xmlFieldLower === 'kod') {
            select.value = 'xml_product_id';
        } else if (xmlFieldLower.includes('name') || xmlFieldLower.includes('title') || xmlFieldLower.includes('baslik') || xmlFieldLower.includes('isim')) {
            select.value = 'name';
        } else if (xmlFieldLower.includes('category') || xmlFieldLower.includes('kategori') || xmlFieldLower.includes('cat')) {
            select.value = 'category';
        } else if (xmlFieldLower.includes('maliyet') || xmlFieldLower.includes('cost_price') || xmlFieldLower.includes('costprice')) {
            select.value = 'cost_price';
        } else if (xmlFieldLower.includes('currency') || xmlFieldLower.includes('parabirimi') || xmlFieldLower.includes('para_birimi') || xmlFieldLower.includes('doviz')) {
            select.value = 'currency';
        } else if (xmlFieldLower.includes('price') || xmlFieldLower.includes('fiyat')) {
            select.value = 'price';
        } else if (xmlFieldLower.includes('stock') || xmlFieldLower.includes('stok') || xmlFieldLower.includes('quantity')) {
            select.value = 'stock';
        } else if (xmlFieldLower.includes('description') || xmlFieldLower.includes('desc') || xmlFieldLower.includes('aciklama')) {
            select.value = 'description';
        } else if (xmlFieldLower.includes('brand') || xmlFieldLower.includes('marka') || xmlFieldLower.includes('manufacturer')) {
            select.value = 'brand';
        } else if (xmlFieldLower.includes('barcode') || xmlFieldLower.includes('barkod') || xmlFieldLower.includes('ean')) {
            select.value = 'barcode';
        } else if (xmlFieldLower.includes('image') || xmlFieldLower.includes('img') || xmlFieldLower.includes('resim') || xmlFieldLower.includes('photo')) {
            select.value = 'images';
        }
    }
    
    // Show hint
    updateHint(select);
    
    // Add change listener - her değişiklikte LocalStorage'a kaydet
    select.addEventListener('change', function() {
        updateHint(this);
        saveMappingsToLocalStorage(); // Otomatik kaydet
    });
});

function updateHint(select) {
    const hintDiv = document.getElementById('hint_' + select.id.replace('field_', ''));
    const selectedValue = select.value;
    
    let hint = '';
    if (selectedValue === 'xml_product_id') hint = '✓ Bu alan ürün ID olarak kullanılacak';
    else if (selectedValue === 'name') hint = '✓ Bu alan ürün adı olarak kullanılacak';
    else if (selectedValue === 'category') hint = '✓ Bu alan kategori eşleştirmesi için kullanılacak';
    else if (selectedValue === 'price') hint = 'Fiyat bilgisi bu alandan alınacak';
    else if (selectedValue === 'cost_price') hint = 'Maliyet fiyatı bilgisi bu alandan alınacak';
    else if (selectedValue === 'currency') hint = 'Para birimi bilgisi bu alandan alınacak (TRY, USD, EUR)';
    else if (selectedValue === 'stock') hint = 'Stok bilgisi bu alandan alınacak';
    
    if (hintDiv) {
        hintDiv.textContent = hint;
        hintDiv.style.color = selectedValue ? '#28a745' : '#6c757d';
    }
}

// Form submit
document.getElementById('saveBtn').addEventListener('click', function(e) {
    e.preventDefault();
    
    // Önce LocalStorage'a kaydet
    if (!saveMappingsToLocalStorage()) {
        console.warn('⚠️ LocalStorage\'a kaydedilemedi ama devam ediyor...');
    }
    
    const form = document.getElementById('fieldDefinitionForm');
    const formData = new FormData(form);
    const mappings = {};
    
    formData.forEach((value, key) => {
        if (key.startsWith('field_mappings[') && value) {
            const field = key.match(/\[(.*?)\]/)[1];
            mappings[field] = value;
        }
    });
    
    // Validate required fields
    const hasProductId = Object.values(mappings).includes('xml_product_id');
    const hasName = Object.values(mappings).includes('name');
    const hasCategory = Object.values(mappings).includes('category');
    
    // Check for duplicate mappings to xml_product_id
    const xmlProductIdFields = [];
    for (const [xmlField, systemField] of Object.entries(mappings)) {
        if (systemField === 'xml_product_id') {
            xmlProductIdFields.push(xmlField);
        }
    }
    
    console.log('Mappings:', mappings);
    console.log('Has Product ID:', hasProductId);
    console.log('Has Name:', hasName);
    console.log('Has Category:', hasCategory);
    console.log('xml_product_id mapped fields:', xmlProductIdFields);
    
    if (Object.keys(mappings).length === 0) {
        alert('❌ HATA: Hiçbir alan seçilmedi!\n\nLütfen dropdown menülerden alanları seçin!');
        return;
    }
    
    if (!hasProductId || !hasName || !hasCategory) {
        alert('❌ HATA: Zorunlu alanlar eksik!\n\nMutlaka seçmeniz gerekenler:\n• Ürün ID (xml_product_id)\n• Ürün Adı (name)\n• Kategori (category)\n\nSeçili alan sayısı: ' + Object.keys(mappings).length);
        return;
    }
    
    // CRITICAL: Check if multiple fields are mapped to xml_product_id
    if (xmlProductIdFields.length > 1) {
        alert('❌ KRİTİK HATA: Birden fazla alan "Ürün ID"ye map edilmiş!\n\n' +
              'Bu alanlar xml_product_id olarak işaretlenmiş:\n' +
              xmlProductIdFields.map((f, i) => `${i+1}. ${f}`).join('\n') +
              '\n\n⚠️ SADECE "Kod" alanı "Ürün ID (Zorunlu)" olarak seçilmeli!\n' +
              '\n"Kategoriler_AnaKategoriId" ve "Kategoriler_AltKategoriId" alanlarını\n' +
              '"-- Seçmeyin / Atla --" olarak bırakın!\n\n' +
              'Lütfen sayfayı yenileyin ve tekrar deneyin.');
        return;
    }
    
    // Check if category-related ID fields are incorrectly mapped
    const problematicFields = [];
    for (const [xmlField, systemField] of Object.entries(mappings)) {
        if ((xmlField.includes('KategoriId') || xmlField.includes('CategoryId')) && 
            systemField === 'xml_product_id') {
            problematicFields.push(xmlField);
        }
    }
    
    if (problematicFields.length > 0) {
        alert('❌ HATA: Kategori ID alanları yanlış eşleştirilmiş!\n\n' +
              'Bu alanlar "Ürün ID" olarak işaretlenmiş (YANLIŞ):\n' +
              problematicFields.map((f, i) => `${i+1}. ${f}`).join('\n') +
              '\n\n⚠️ Bunlar kategori ID\'leridir, ürün ID\'si DEĞİL!\n' +
              'Lütfen bu alanları "-- Seçmeyin / Atla --" olarak bırakın.');
        return;
    }
    
    const saveBtn = document.getElementById('saveBtn');
    saveBtn.disabled = true;
    saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Kaydediliyor...';
    
    console.log('Sending request to save field mappings...');
    console.log('Field mappings to send:', mappings);
    
    fetch('{{ route("vendor.xml-import.wizard.save-field-definitions", $sessionId) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ field_mappings: mappings })
    })
    .then(response => {
        console.log('Response status:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        if (data.success) {
            console.log('Success! Redirecting to:', data.redirect);
            window.location.href = data.redirect;
        } else {
            alert('❌ HATA: ' + data.message);
            saveBtn.disabled = false;
            saveBtn.innerHTML = '<i class="bi bi-check-circle"></i> Kaydet ve Devam Et';
        }
    })
    .catch(error => {
        console.error('❌ AJAX Error:', error);
        alert('❌ AJAX Hatası: ' + error.message);
        saveBtn.disabled = false;
        saveBtn.innerHTML = '<i class="bi bi-check-circle"></i> Kaydet ve Devam Et';
    });
});
</script>
@endsection

