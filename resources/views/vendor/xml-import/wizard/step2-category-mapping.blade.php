@extends('vendor.layout')

@section('page-title', 'Adım 3: Kategori Eşleştir')
@section('page-subtitle', 'XML kategorilerini sistem kategorileriyle eşleştirin')

@section('content')
<div class="container-fluid">
    <!-- Wizard Progress -->
    <div class="wizard-progress mb-4">
        <div class="step completed">✓ 1. XML Yükle</div>
        <div class="step completed">✓ 2. Alan Tanımlama</div>
        <div class="step active">3. Kategori Eşleştir</div>
        <div class="step">4. Ayarlar</div>
        <div class="step">5. İçe Aktar</div>
        <div class="step">6. Sonuç</div>
    </div>

    <!-- Important Notice -->
    <div class="alert alert-info mb-3">
        <i class="bi bi-info-circle-fill"></i>
        <strong>Önemli:</strong> XML'den içe aktarılacak ürünlerin kategorilerini sistem kategorileriyle eşleştirmelisiniz. 
        Eşleştirilmeyen kategorilerdeki ürünler içe aktarılmayacaktır!
    </div>

    <!-- Warning about Auto-Match -->
    <div class="alert alert-warning mb-3">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <strong>Dikkat:</strong> 
        <ul class="mb-0 mt-2">
            <li><strong>"Otomatik Eşleştir"</strong> butonu TÜM XML kategorilerini eşleştirir.</li>
            <li>Sadece belirli kategorileri içe aktarmak istiyorsanız, <strong>manuel olarak</strong> soldaki kategoriye tıklayıp sağdaki sistem kategorisini seçin.</li>
            <li>İstemediğiniz eşleştirmeleri kaldırmak için kategori üzerindeki <strong>X</strong> butonunu kullanın.</li>
            <li>Tüm eşleştirmeleri silip baştan başlamak için <strong>"Tüm Eşleştirmeleri Temizle"</strong> butonunu kullanın.</li>
        </ul>
    </div>

    <!-- Profile Management -->
    <div class="card mb-3">
        <div class="card-header bg-info text-white">
            <h6 class="mb-0"><i class="bi bi-bookmark-star"></i> Eşleştirme Profilleri</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <label class="form-label">Kayıtlı Profil Seç</label>
                    <select class="form-select" id="profileSelect" onchange="loadProfile(this.value)">
                        <option value="">-- Yeni Eşleştirme --</option>
                        @foreach(\App\Models\CategoryMappingProfile::orderBy('is_default', 'desc')->orderBy('name')->get() as $profile)
                            <option value="{{ $profile->id }}" {{ $profile->is_default ? 'selected' : '' }}>
                                {{ $profile->name }} {{ $profile->is_default ? '(Varsayılan)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="form-label">&nbsp;</label>
                    <div>
                        <button class="btn btn-success" onclick="saveProfile()">
                            <i class="bi bi-save"></i> Profil Olarak Kaydet
                        </button>
                        <button class="btn btn-warning" onclick="updateProfile()" id="updateProfileBtn" style="display:none;">
                            <i class="bi bi-arrow-repeat"></i> Profili Güncelle
                        </button>
                        <button class="btn btn-danger" onclick="deleteProfile()" id="deleteProfileBtn" style="display:none;">
                            <i class="bi bi-trash"></i> Profili Sil
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="row mb-3">
        <div class="col-md-12">
            <button class="btn btn-primary" onclick="autoMatchAll()">
                <i class="bi bi-magic"></i> Otomatik Eşleştir
            </button>
            <button class="btn btn-danger" onclick="clearAllMappings()">
                <i class="bi bi-trash"></i> Tüm Eşleştirmeleri Temizle
            </button>
            <button class="btn btn-success float-end" onclick="continueNext()">
                Devam Et <i class="bi bi-arrow-right"></i>
            </button>
        </div>
    </div>

    <div class="row">
        <!-- Sol Panel: XML Kategorileri -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="m-0"><i class="bi bi-file-earmark-xml text-warning"></i> XML Kategorileri</h5>
                    <small class="text-muted">{{ count($xmlCategories) }} kategori bulundu</small>
                </div>
                <div class="card-body" style="max-height: 600px; overflow-y: auto;">
                    <div id="xml-categories">
                        @forelse($xmlCategories as $xmlCategory => $productCount)
                        <div class="xml-category-item mb-2 p-3 border rounded" data-xml-category="{{ $xmlCategory }}">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $xmlCategory }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $productCount }} ürün</small>
                                </div>
                                <div>
                                    <span class="mapping-status" data-category="{{ $xmlCategory }}">
                                        <span class="badge bg-warning">Bekliyor</span>
                                    </span>
                                </div>
                            </div>
                            <div class="mapped-info mt-2" style="display: none;">
                                <div class="alert alert-success alert-sm p-2 mb-0">
                                    <i class="bi bi-check-circle"></i> <span class="mapped-category-name"></span>
                                    <button class="btn btn-sm btn-link text-danger float-end" onclick="unmapCategory(this)">
                                        <i class="bi bi-x"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="alert alert-warning">XML'de kategori bulunamadı</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Sağ Panel: Sistem Kategorileri -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="m-0"><i class="bi bi-folder text-primary"></i> Sistem Kategorileri</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <input type="text" class="form-control" id="category-search" placeholder="Kategori ara..." onkeyup="searchSystemCategories(this.value)">
                    </div>
                    <div id="system-categories" style="max-height: 500px; overflow-y: auto;">
                        @foreach($systemCategories as $category)
                        <div class="system-category-item p-2 border-bottom category-selectable" data-category-id="{{ $category->id }}" data-category-name="{{ $category->name }}" onclick="selectSystemCategory(this)">
                            <i class="bi bi-folder2"></i> {{ $category->name }}
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="status-message" class="mt-3"></div>
</div>

<style>
.wizard-progress {
    display: flex;
    justify-content: space-between;
    padding: 20px 0;
}
.wizard-progress .step {
    flex: 1;
    text-align: center;
    padding: 10px;
    background: #f0f0f0;
    margin: 0 5px;
    border-radius: 8px;
    font-weight: 500;
}
.wizard-progress .step.active {
    background: var(--brand-primary);
    color: white;
}
.wizard-progress .step.completed {
    background: #28a745;
    color: white;
}
.xml-category-item {
    cursor: pointer;
    transition: all 0.2s;
}
.xml-category-item:hover {
    background-color: #f8f9fa;
}
.xml-category-item.selected {
    border: 2px solid var(--brand-primary) !important;
    background-color: #e7f3ff;
}
.xml-category-item.mapped {
    border-color: #28a745 !important;
    background-color: #d4edda;
}
.category-selectable {
    cursor: pointer;
    transition: all 0.2s;
}
.category-selectable:hover {
    background-color: #e7f3ff;
}
</style>

@endsection

@section('scripts')
<script>
let selectedXmlCategory = null;

// Select XML category
document.querySelectorAll('.xml-category-item').forEach(item => {
    item.addEventListener('click', function(e) {
        if (e.target.closest('.btn-link')) return; // Don't select if clicking unmap button
        
        document.querySelectorAll('.xml-category-item').forEach(el => el.classList.remove('selected'));
        this.classList.add('selected');
        selectedXmlCategory = this.getAttribute('data-xml-category');
    });
});

// Select system category and map
function selectSystemCategory(element) {
    if (!selectedXmlCategory) {
        alert('Lütfen önce soldaki bir XML kategorisi seçin');
        return;
    }
    
    const categoryId = element.getAttribute('data-category-id');
    const categoryName = element.getAttribute('data-category-name');
    
    // Save mapping
    saveCategoryMapping(selectedXmlCategory, categoryId, categoryName);
}

// Save category mapping
function saveCategoryMapping(xmlCategory, categoryId, categoryName) {
    fetch('{{ route("vendor.xml-import.wizard.save-category-mapping", $sessionId) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            mapping_id: 0, // Will be created
            category_id: categoryId,
            xml_category: xmlCategory
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update UI
            const xmlItem = document.querySelector(`[data-xml-category="${xmlCategory}"]`);
            xmlItem.classList.remove('selected');
            xmlItem.classList.add('mapped');
            
            const statusBadge = xmlItem.querySelector('.mapping-status');
            statusBadge.innerHTML = '<span class="badge bg-success">✓ Eşleşti</span>';
            
            const mappedInfo = xmlItem.querySelector('.mapped-info');
            mappedInfo.style.display = 'block';
            mappedInfo.querySelector('.mapped-category-name').textContent = categoryName;
            
            selectedXmlCategory = null;
        } else {
            alert('Eşleştirme kaydedilemedi: ' + data.message);
        }
    });
}

// Auto-match all categories
function autoMatchAll() {
    if (!confirm('DİKKAT: Bu işlem XML\'deki TÜM kategorileri sistem kategorileriyle otomatik olarak eşleştirecek. Sadece belirli kategorileri içe aktarmak istiyorsanız, manuel olarak tek tek seçmelisiniz. Devam etmek istiyor musunuz?')) {
        return;
    }
    
    const statusDiv = document.getElementById('status-message');
    statusDiv.innerHTML = '<div class="alert alert-info">Otomatik eşleştirme yapılıyor...</div>';
    
    fetch('{{ route("vendor.xml-import.wizard.auto-match-categories", $sessionId) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ threshold: 80 })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            statusDiv.innerHTML = '<div class="alert alert-success">✓ Otomatik eşleştirme tamamlandı! Sayfa yenileniyor...</div>';
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            statusDiv.innerHTML = '<div class="alert alert-danger">Hata: ' + data.message + '</div>';
        }
    });
}

// Search system categories
function searchSystemCategories(query) {
    const items = document.querySelectorAll('.system-category-item');
    query = query.toLowerCase();
    
    items.forEach(item => {
        const name = item.getAttribute('data-category-name').toLowerCase();
        if (name.includes(query)) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

// Unmap category
function unmapCategory(button) {
    const xmlItem = button.closest('.xml-category-item');
    const xmlCategory = xmlItem.getAttribute('data-xml-category');
    
    if (!confirm('Bu eşleştirmeyi kaldırmak istediğinizden emin misiniz?')) {
        return;
    }
    
    // Call API to delete from database
    fetch('{{ route("vendor.xml-import.wizard.delete-category-mapping", $sessionId) }}', {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            xml_category: xmlCategory
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update UI
            xmlItem.classList.remove('mapped');
            xmlItem.querySelector('.mapping-status').innerHTML = '<span class="badge bg-warning">Bekliyor</span>';
            xmlItem.querySelector('.mapped-info').style.display = 'none';
        } else {
            alert('Eşleştirme kaldırılamadı: ' + data.message);
        }
    });
}

// Clear all mappings
function clearAllMappings() {
    if (!confirm('TÜM kategori eşleştirmelerini silmek istediğinizden emin misiniz? Bu işlem geri alınamaz!')) {
        return;
    }
    
    const statusDiv = document.getElementById('status-message');
    statusDiv.innerHTML = '<div class="alert alert-info">Eşleştirmeler temizleniyor...</div>';
    
    fetch('{{ route("vendor.xml-import.wizard.clear-all-category-mappings", $sessionId) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            statusDiv.innerHTML = '<div class="alert alert-success">✓ Tüm eşleştirmeler temizlendi! Sayfa yenileniyor...</div>';
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            statusDiv.innerHTML = '<div class="alert alert-danger">Hata: ' + data.message + '</div>';
        }
    });
}

// Continue to next step
function continueNext() {
    fetch('{{ route("vendor.xml-import.wizard.category-mapping-complete", $sessionId) }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success || data.redirect) {
            window.location.href = data.redirect || '{{ route("vendor.xml-import.wizard.import-settings", $sessionId) }}';
        }
    });
}

// Profile Management Functions
let currentProfileId = null;

// Load Profile
function loadProfile(profileId) {
    if (!profileId) {
        currentProfileId = null;
        document.getElementById('updateProfileBtn').style.display = 'none';
        document.getElementById('deleteProfileBtn').style.display = 'none';
        clearAllMappings();
        return;
    }
    
    currentProfileId = profileId;
    document.getElementById('updateProfileBtn').style.display = 'inline-block';
    document.getElementById('deleteProfileBtn').style.display = 'inline-block';
    
    const statusDiv = document.getElementById('status-message');
    statusDiv.innerHTML = '<div class="alert alert-info">Profil yükleniyor...</div>';
    
    fetch(`/vendor/category-mapping-profiles/${profileId}/load`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Önce tüm eşleştirmeleri temizle
                document.querySelectorAll('.xml-category-item').forEach(item => {
                    item.classList.remove('mapped');
                    item.querySelector('.mapping-status').innerHTML = '<span class="badge bg-warning">Bekliyor</span>';
                    item.querySelector('.mapped-info').style.display = 'none';
                });
                
                // Profildeki eşleştirmeleri uygula
                data.mappings.forEach(mapping => {
                    const xmlItem = document.querySelector(`[data-xml-category="${mapping.xml_category}"]`);
                    if (xmlItem) {
                        const systemCat = document.querySelector(`[data-category-id="${mapping.system_category_id}"]`);
                        if (systemCat) {
                            mapCategory(
                                mapping.xml_category,
                                mapping.system_category_id,
                                systemCat.getAttribute('data-category-name')
                            );
                        }
                    }
                });
                
                statusDiv.innerHTML = `<div class="alert alert-success">
                    <i class="bi bi-check-circle"></i> Profil "${data.profile.name}" yüklendi! ${data.mappings.length} eşleştirme uygulandı.
                </div>`;
            } else {
                statusDiv.innerHTML = `<div class="alert alert-danger">Hata: ${data.message}</div>`;
            }
        });
}

// Save New Profile
function saveProfile() {
    const profileName = prompt('Profil için bir isim girin:');
    if (!profileName) return;
    
    const mappings = getCurrentMappings();
    if (mappings.length === 0) {
        alert('Kaydedilecek eşleştirme yok! Önce kategori eşleştirmesi yapın.');
        return;
    }
    
    const statusDiv = document.getElementById('status-message');
    statusDiv.innerHTML = '<div class="alert alert-info">Profil kaydediliyor...</div>';
    
    fetch('/vendor/category-mapping-profiles', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            name: profileName,
            mappings: mappings
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            statusDiv.innerHTML = `<div class="alert alert-success">
                <i class="bi bi-check-circle"></i> Profil "${profileName}" başarıyla kaydedildi!
            </div>`;
            location.reload();
        } else {
            statusDiv.innerHTML = `<div class="alert alert-danger">Hata: ${data.message}</div>`;
        }
    });
}

// Update Existing Profile
function updateProfile() {
    if (!currentProfileId) return;
    
    if (!confirm('Bu profili güncellemek istediğinize emin misiniz?')) return;
    
    const mappings = getCurrentMappings();
    const statusDiv = document.getElementById('status-message');
    statusDiv.innerHTML = '<div class="alert alert-info">Profil güncelleniyor...</div>';
    
    fetch(`/vendor/category-mapping-profiles/${currentProfileId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            mappings: mappings
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            statusDiv.innerHTML = `<div class="alert alert-success">
                <i class="bi bi-check-circle"></i> Profil güncellendi!
            </div>`;
        } else {
            statusDiv.innerHTML = `<div class="alert alert-danger">Hata: ${data.message}</div>`;
        }
    });
}

// Delete Profile
function deleteProfile() {
    if (!currentProfileId) return;
    
    if (!confirm('Bu profili silmek istediğinize emin misiniz? Bu işlem geri alınamaz!')) return;
    
    const statusDiv = document.getElementById('status-message');
    statusDiv.innerHTML = '<div class="alert alert-info">Profil siliniyor...</div>';
    
    fetch(`/vendor/category-mapping-profiles/${currentProfileId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            statusDiv.innerHTML = `<div class="alert alert-success">
                <i class="bi bi-check-circle"></i> Profil silindi!
            </div>`;
            setTimeout(() => location.reload(), 1500);
        } else {
            statusDiv.innerHTML = `<div class="alert alert-danger">Hata: ${data.message}</div>`;
        }
    });
}

// Get Current Mappings
function getCurrentMappings() {
    const mappings = [];
    document.querySelectorAll('.xml-category-item.mapped').forEach(item => {
        const xmlCategory = item.getAttribute('data-xml-category');
        const mappedInfo = item.querySelector('.mapped-info');
        const categoryName = mappedInfo.querySelector('.mapped-category-name').textContent;
        
        // Find system category ID
        const systemCat = Array.from(document.querySelectorAll('[data-category-id]')).find(
            cat => cat.getAttribute('data-category-name') === categoryName
        );
        
        if (systemCat) {
            mappings.push({
                xml_category: xmlCategory,
                system_category_id: parseInt(systemCat.getAttribute('data-category-id'))
            });
        }
    });
    return mappings;
}

// Load existing mappings on page load
document.addEventListener('DOMContentLoaded', function() {
    const existingMappings = @json($mappings);
    
    console.log('Mevcut kategori eşleştirmeleri:', existingMappings);
    
    // Show existing mapped categories
    if (existingMappings.mapped && existingMappings.mapped.length > 0) {
        let mappedCount = 0;
        existingMappings.mapped.forEach(mapping => {
            const xmlItem = document.querySelector(`[data-xml-category="${mapping.external_name}"]`);
            if (xmlItem) {
                xmlItem.classList.add('mapped');
                
                const statusBadge = xmlItem.querySelector('.mapping-status');
                statusBadge.innerHTML = '<span class="badge bg-success">✓ Eşleşti</span>';
                
                // Find category name
                const systemCategory = document.querySelector(`[data-category-id="${mapping.local_id}"]`);
                const categoryName = systemCategory ? systemCategory.getAttribute('data-category-name') : 'Kategori #' + mapping.local_id;
                
                const mappedInfo = xmlItem.querySelector('.mapped-info');
                mappedInfo.style.display = 'block';
                mappedInfo.querySelector('.mapped-category-name').textContent = categoryName;
                
                mappedCount++;
            }
        });
        
        if (mappedCount > 0) {
            const statusDiv = document.getElementById('status-message');
            statusDiv.innerHTML = `<div class="alert alert-success">
                <i class="bi bi-check-circle"></i> 
                <strong>${mappedCount} kategori eşleştirmesi yüklendi!</strong> 
                Daha önce kaydedilmiş eşleştirmeler otomatik olarak uygulandı.
            </div>`;
        }
    }
    
    // Auto-load default profile if exists
    const profileSelect = document.getElementById('profileSelect');
    if (profileSelect.value) {
        currentProfileId = profileSelect.value;
        document.getElementById('updateProfileBtn').style.display = 'inline-block';
        document.getElementById('deleteProfileBtn').style.display = 'inline-block';
    }
});
</script>
@endsection

