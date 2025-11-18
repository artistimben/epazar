@extends('layouts.admin')

@section('title', 'Kategori Yönetimi')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-0">Kategori Yönetimi</h2>
            <p class="text-muted mb-0">Kategorileri düzenleyin ve yönetin</p>
        </div>
        <div>
            <button class="btn btn-success me-2" onclick="expandAll()">
                <i class="bi bi-arrows-expand"></i> Tümünü Aç
            </button>
            <button class="btn btn-primary me-2" onclick="createNewCategory()">
                <i class="bi bi-plus"></i> Yeni Kategori
            </button>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Toplam Kategori</h6>
                            <h3 class="mb-0">{{ $stats['total'] }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-tags fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Aktif Kategori</h6>
                            <h3 class="mb-0">{{ $stats['active'] }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-check-circle fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Ana Kategori</h6>
                            <h3 class="mb-0">{{ $stats['main'] }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-folder fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Pasif Kategori</h6>
                            <h3 class="mb-0">{{ $stats['inactive'] }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-x-circle fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Category Tree -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Kategori Ağacı</h5>
        </div>
        <div class="card-body">
            <div class="category-tree">
                @php
                    // İkonlar ve renkler tüm recursive çağrılar için paylaşılacak
                    $adminCategoryIcons = [
                        'bi-laptop', 'bi-phone', 'bi-tv', 'bi-headphones', 'bi-camera', 
                        'bi-watch', 'bi-bag', 'bi-house', 'bi-car-front', 'bi-book',
                        'bi-gift', 'bi-heart-pulse', 'bi-bicycle', 'bi-palette', 'bi-music-note'
                    ];
                    $adminCategoryColors = [
                        '#8B5CF6', '#3B82F6', '#10B981', '#F59E0B', '#EF4444',
                        '#EC4899', '#6366F1', '#14B8A6', '#F97316', '#8B5CF6',
                        '#06B6D4', '#84CC16', '#A855F7', '#F43F5E', '#0EA5E9'
                    ];
                @endphp
                
                @foreach($categoriesTree as $category)
                    @include('admin.partials.category-tree-item', [
                        'category' => $category,
                        'level' => 0,
                        'adminCategoryIcons' => $adminCategoryIcons,
                        'adminCategoryColors' => $adminCategoryColors
                    ])
                @endforeach
                                                            </div>
                                                    </div>
    </div>
</div>

<!-- Category Modal -->
<div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <form id="categoryForm" enctype="multipart/form-data">
            <div class="modal-header">
                    <h5 class="modal-title" id="categoryModalLabel">Yeni Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
                <div class="modal-body">
                    <div class="alert alert-info" id="moveWarning" style="display: none; border-left: 4px solid #ffc107; font-size: 0.95rem;">
                        <i class="bi bi-info-circle"></i>
                        <strong>Kategori Taşıma:</strong> Üst kategori seçtiğinizde, bu kategori ve tüm alt kategorileri yeni konuma taşınacaktır.
                    </div>
                    
                    <!-- Tabs -->
                    <ul class="nav nav-tabs" id="categoryTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general" type="button">
                                <i class="bi bi-info-circle me-1"></i>Genel Bilgiler
                            </button>
                        </li>
                        <li class="nav-item" role="presentation" id="attributes-tab-li" style="display:none;">
                            <button class="nav-link" id="attributes-tab" data-bs-toggle="tab" data-bs-target="#attributes" type="button">
                                <i class="bi bi-list-check me-1"></i>Kategori Özellikleri
                            </button>
                        </li>
                    </ul>
                    
                    <div class="tab-content mt-3" id="categoryTabContent">
                        <!-- Genel Bilgiler Tab -->
                        <div class="tab-pane fade show active" id="general" role="tabpanel">
                            <div class="mb-3">
                                <label class="form-label">Kategori Adı</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Üst Kategori</label>
                                <div id="cascadeCategoryContainer">
                                    <select class="form-select mb-2" id="categoryLevel0" data-level="0" name="parent_id">
                                        <option value="">-- Seçim Yok (Ana Kategori Olacak) --</option>
                                        @foreach($parentCategories as $parent)
                                            <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <small class="text-muted">
                                    <i class="bi bi-info-circle"></i> Bir kategori seçerseniz, alt kategorileri otomatik yüklenir. Hiçbir şey seçmezseniz ana kategori oluşturulur.
                                </small>
                            </div>
                            <div class="mb-3" style="display: none;">
                                <label class="form-label">Kategori Resmi (Kapalı - Icon sistemi kullanılıyor)</label>
                                <div id="currentImagePreview" style="display: none; margin-bottom: 10px;">
                                    <img id="categoryImagePreview" src="" alt="Kategori Resmi" style="max-width: 200px; max-height: 200px; border-radius: 8px; border: 2px solid #e9ecef;">
                                    <button type="button" class="btn btn-sm btn-danger ms-2" onclick="removeCurrentImage()">
                                        <i class="bi bi-trash"></i> Resmi Kaldır
                                    </button>
                                </div>
                                <input type="file" class="form-control" name="image" id="categoryImageInput" accept="image/*" onchange="previewImage(this)" disabled>
                                <small class="text-muted">Icon sistemi kullanıldığı için resim yükleme kapalı</small>
                                <input type="hidden" name="remove_image" id="removeImageFlag" value="0">
                            </div>
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> <strong>Kategori Görselleri:</strong> Artık renkli iconlar kullanılıyor, resim yüklemeye gerek yok.
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Açıklama</label>
                                <textarea class="form-control" name="description" rows="3"></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Sıra</label>
                                        <input type="number" class="form-control" name="sort_order" value="1">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Durum</label>
                                        <select class="form-select" name="is_active">
                                            <option value="1">Aktif</option>
                                            <option value="0">Pasif</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Kategori Özellikleri Tab -->
                        <div class="tab-pane fade" id="attributes" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h6 class="mb-0">Kategori Özellikleri</h6>
                                    <small class="text-muted">Bu kategorideki ürünlerin sahip olması gereken özellikler</small>
                                </div>
                                <button type="button" class="btn btn-sm btn-success" onclick="autoGenerateCategoryAttributes()" id="autoGenerateBtn">
                                    <i class="bi bi-magic me-1"></i>Otomatik Oluştur
                                </button>
                            </div>
                            
                            <div id="categoryAttributesContainer">
                                <div class="text-center text-muted py-4">
                                    <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                    <p class="mt-2">Önce kategoriyi kaydedin, sonra özellik ekleyebilirsiniz</p>
                                </div>
                            </div>
                            
                            <button type="button" class="btn btn-primary btn-sm mt-3" onclick="addNewAttribute()" id="addAttributeBtn" style="display:none;">
                                <i class="bi bi-plus-circle me-1"></i>Yeni Özellik Ekle
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-primary">Kaydet</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Attribute Edit Modal -->
<div class="modal fade" id="attributeEditModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Özellik Düzenle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="attributeEditForm">
                    <input type="hidden" id="editAttrId">
                    <div class="mb-3">
                        <label class="form-label">Özellik Adı *</label>
                        <input type="text" class="form-control" id="editAttrName" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tip *</label>
                        <select class="form-select" id="editAttrType" required>
                            <option value="text">Metin</option>
                            <option value="number">Sayı</option>
                            <option value="select">Seçim</option>
                            <option value="multiselect">Çoklu Seçim</option>
                            <option value="color">Renk</option>
                            <option value="size">Beden</option>
                            <option value="boolean">Evet/Hayır</option>
                        </select>
                    </div>
                    <div class="mb-3" id="editOptionsContainer" style="display:none;">
                        <label class="form-label">Seçenekler (virgülle ayırın)</label>
                        <textarea class="form-control" id="editAttrOptions" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Birim</label>
                        <input type="text" class="form-control" id="editAttrUnit">
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="editAttrRequired">
                        <label class="form-check-label" for="editAttrRequired">Zorunlu</label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                <button type="button" class="btn btn-primary" onclick="saveAttributeEdit()">Kaydet</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('styles')
<style>
.cursor-pointer {
    cursor: pointer;
    transition: all 0.3s ease;
}

.cursor-pointer:hover {
    background-color: #f8f9fa;
    transform: translateX(5px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.category-card.selected {
    background-color: #007bff !important;
    color: white !important;
    border-color: #007bff !important;
}

.category-card.selected .badge {
    background-color: rgba(255,255,255,0.2) !important;
    color: white !important;
}

.category-tree {
    max-height: 600px;
    overflow-y: auto;
    padding: 15px;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    background-color: #f8f9fa;
}

.subcategories {
    border-left: 2px solid #e9ecef;
    margin-left: 15px;
    padding-left: 15px;
    transition: all 0.3s ease;
}

.subcategories .category-card {
    border-left: 3px solid #dee2e6;
    background-color: #f8f9fa;
}

.subcategories .subcategories .category-card {
    border-left: 3px solid #adb5bd;
    background-color: #e9ecef;
}

.subcategories .subcategories .subcategories .category-card {
    border-left: 3px solid #6c757d;
    background-color: #dee2e6;
}

/* Modal z-index düzeltmeleri - Admin header'dan (10000) ve dropdown'lardan (99999) daha yüksek */
.modal {
    z-index: 100000 !important;
}

.modal-backdrop,
.custom-modal-backdrop {
    z-index: 99998 !important;
}

.modal.show {
    z-index: 100000 !important;
}

/* Modal içeriğinin tıklanabilir olduğundan emin ol */
.modal-dialog {
    position: relative;
    z-index: 100001 !important;
    pointer-events: auto;
}

.modal-content {
    position: relative;
    z-index: 100002 !important;
    pointer-events: auto;
}
</style>
@endsection

<script>
console.log('=== JAVASCRIPT YÜKLENDİ ===');

let selectedCategoryId = null;

// Resim önizleme fonksiyonu (artık kullanılmıyor, icon sistemi var)
function previewImage(input) {
    // Icon sistemi kullanıldığı için devre dışı
    return;
}

// Mevcut resmi kaldır (artık kullanılmıyor)
function removeCurrentImage() {
    // Icon sistemi kullanıldığı için devre dışı
    return;
}

function toggleMoveWarning() {
    const categoryLevel0 = document.getElementById('categoryLevel0');
    const warning = document.getElementById('moveWarning');
    
    if (!warning) {
        console.warn('moveWarning element not found');
        return;
    }
    
    const titleElement = document.querySelector('#categoryModal .modal-title');
    const isEdit = titleElement && titleElement.textContent === 'Kategori Düzenle';
    
    if (isEdit && categoryLevel0 && categoryLevel0.value) {
        warning.style.display = 'block';
    } else {
        warning.style.display = 'none';
    }
}

// Taşıma uyarısını güncelle
function updateMoveWarning(newParentId) {
    const warning = document.getElementById('moveWarning');
    if (!warning) return;
    
    const titleElement = document.querySelector('#categoryModal .modal-title');
    const isEdit = titleElement && titleElement.textContent === 'Kategori Düzenle';
    
    // Sadece düzenleme modunda ve parent seçilmişse göster
    if (!isEdit || !newParentId || newParentId === '') {
        warning.style.display = 'none';
        return;
    }
    
    // Form'dan kategori bilgisini al
    const form = document.getElementById('categoryForm');
    const categoryId = form ? form.dataset.categoryId : null;
    
    if (categoryId) {
        // Kategori bilgisini fetch ile al
        fetch(`/admin/categories/${categoryId}`, {
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.children_count > 0) {
                const warningText = `
                    <i class="bi bi-exclamation-triangle"></i>
                    <strong>⚠️ Dikkat: Toplu Taşıma!</strong>
                    <br>
                    <span class="mt-2 d-block">
                        Bu kategorinin <strong class="text-danger">${data.data.children_count} alt kategorisi</strong> var.
                        <br>
                        Üst kategoriyi değiştirdiğinizde, <strong>"${data.data.name}"</strong> kategorisi ve 
                        <strong class="text-danger">TÜM ${data.data.children_count} ALT KATEGORİSİ</strong> birlikte yeni konuma taşınacaktır.
                    </span>
                `;
                warning.innerHTML = warningText;
                warning.classList.remove('alert-info');
                warning.classList.add('alert-warning');
                warning.style.display = 'block';
                console.log(`⚠️ Toplu taşıma uyarısı gösteriliyor: ${data.data.children_count} alt kategori`);
            } else {
                // Alt kategori yoksa basit mesaj
                const warningText = `
                    <i class="bi bi-info-circle"></i>
                    <strong>Kategori Taşınıyor</strong>
                    <br>
                    <span class="mt-2 d-block">
                        Bu kategori seçtiğiniz yeni üst kategorinin altına taşınacaktır.
                    </span>
                `;
                warning.innerHTML = warningText;
                warning.classList.remove('alert-warning');
                warning.classList.add('alert-info');
                warning.style.display = 'block';
            }
        })
        .catch(error => {
            console.error('Uyarı güncelleme hatası:', error);
        });
    }
}

// Cascade Category Selection
function loadSubCategories(selectElement) {
    const parentId = selectElement.value;
    const currentLevel = parseInt(selectElement.dataset.level);
    const container = document.getElementById('cascadeCategoryContainer');
    
    console.log('loadSubCategories çağrıldı:', {
        parentId: parentId,
        currentLevel: currentLevel,
        selectElement: selectElement
    });
    
    // Sonraki seviyelerdeki tüm select'leri kaldır
    const allSelects = container.querySelectorAll('select');
    allSelects.forEach((select) => {
        if (parseInt(select.dataset.level) > currentLevel) {
            console.log('Daha yüksek seviye select kaldırılıyor:', select.id);
            select.remove();
        }
    });
    
    // Tüm select'lerden name attribute'ünü kaldır
    container.querySelectorAll('select').forEach(select => {
        select.removeAttribute('name');
    });
    
    // Sadece şu anki select'e name="parent_id" ekle (en son seçilen)
    selectElement.setAttribute('name', 'parent_id');
    console.log(`✅ name="parent_id" ${selectElement.id} select'ine eklendi`);
    
    // Parent ID'yi hidden input'a kaydet
    const finalParentIdInput = document.getElementById('finalParentId');
    if (parentId === '' || parentId === null || parentId === undefined) {
        finalParentIdInput.value = '';
        console.log('finalParentId BOŞ olarak set edildi (ana kategori)');
    } else {
        finalParentIdInput.value = parentId;
        console.log('finalParentId set edildi:', parentId);
    }
    
    // Taşıma uyarısını güncelle
    updateMoveWarning(parentId);
    
    // Eğer seçim yapılmadıysa dur
    if (!parentId) {
        return;
    }
    
    // Alt kategorileri yükle
    fetch(`/admin/categories/${parentId}/children`)
        .then(response => {
            console.log('Response status:', response.status);
            console.log('Response headers:', response.headers);
            
            // Önce text olarak al, sonra JSON parse et
            return response.text().then(text => {
                console.log('Raw response:', text);
                try {
                    return JSON.parse(text);
                } catch (e) {
                    console.error('JSON parse error:', e);
                    console.error('Response was:', text.substring(0, 500));
                    throw new Error('Server returned non-JSON response: ' + text.substring(0, 100));
                }
            });
        })
        .then(data => {
            console.log('Parsed data:', data);
            if (data.success && data.children && data.children.length > 0) {
                // Yeni select oluştur
                const nextLevel = currentLevel + 1;
                const newSelect = document.createElement('select');
                newSelect.className = 'form-select mb-2';
                newSelect.id = `categoryLevel${nextLevel}`;
                newSelect.dataset.level = nextLevel;
                // name attribute yok - loadSubCategories içinde eklenecek
                
                // Event listener ekle
                newSelect.addEventListener('change', function() {
                    console.log(`🔵 categoryLevel${nextLevel} changed:`, this.value);
                    loadSubCategories(this);
                });
                
                // İlk option
                const defaultOption = document.createElement('option');
                defaultOption.value = '';
                defaultOption.textContent = '-- Alt Kategori Seç --';
                newSelect.appendChild(defaultOption);
                
                // Alt kategorileri ekle
                data.children.forEach(child => {
                    const option = document.createElement('option');
                    option.value = child.id;
                    option.textContent = child.name;
                    newSelect.appendChild(option);
                });
                
                // Container'a ekle
                container.appendChild(newSelect);
            }
        })
        .catch(error => {
            console.error('Alt kategoriler yüklenirken hata:', error);
        });
}

// Reset cascade category selects
function resetCascadeSelects() {
    const container = document.getElementById('cascadeCategoryContainer');
    if (!container) return;
    
    // Sadece seviye 0'dan sonraki select'leri kaldır
    const allSelects = container.querySelectorAll('select');
    allSelects.forEach((select) => {
        const level = parseInt(select.dataset.level);
        if (level > 0) {
            select.remove();
        } else {
            // İlk select'i sıfırla
            select.value = '';
        }
    });
    
    // Hidden input'u sıfırla
    const hiddenInput = document.getElementById('finalParentId');
    if (hiddenInput) {
        hiddenInput.value = '';
    }
}

function testEditCategory() {
    console.log('=== TEST EDIT CATEGORY ===');
    
    // Test with the first category ID we know exists
    const testId = 455; // Aksesuar category
    console.log('Testing edit with category ID:', testId);
    
    // Check if CSRF token exists
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    if (csrfToken) {
        console.log('CSRF Token found:', csrfToken.getAttribute('content'));
    } else {
        console.error('CSRF Token not found!');
        alert('CSRF Token bulunamadı!');
        return;
    }
    
    // Test the API call directly
    fetch(`/admin/categories/${testId}`, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken.getAttribute('content')
        }
    })
    .then(response => {
        console.log('Test API Response:', response);
        console.log('Test API Status:', response.status);
        console.log('Test API Headers:', response.headers);
        
        const contentType = response.headers.get('content-type');
        console.log('Test API Content-Type:', contentType);
        
        if (!contentType || !contentType.includes('application/json')) {
            return response.text().then(text => {
                console.error('Test API Non-JSON response:', text);
                alert('API JSON döndürmedi: ' + text.substring(0, 200));
            });
        }
        
        return response.json();
    })
    .then(data => {
        console.log('Test API Data:', data);
        if (data.success) {
            alert('Test başarılı! Kategori: ' + data.data.name);
        } else {
            alert('Test başarısız: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Test API Error:', error);
        alert('Test hatası: ' + error.message);
    });
}

function selectCategory(categoryId) {
    console.log('Kategori seçildi:', categoryId);
    
    // Remove previous selection
    document.querySelectorAll('.category-card').forEach(card => {
        card.classList.remove('selected');
    });
    
    // Add selection to current category
    const categoryCard = document.querySelector(`[data-id="${categoryId}"] .category-card`);
    if (categoryCard) {
        categoryCard.classList.add('selected');
    }
    
    selectedCategoryId = categoryId;
}

// LAZY LOADING VERSION - AJAX ile alt kategorileri yükler
function toggleArrowLazy(categoryId, level) {
    const arrow = document.getElementById(`arrow-${categoryId}`);
    const subcategories = document.getElementById(`subcategories-${categoryId}`);
    const categoryItem = document.querySelector(`[data-id="${categoryId}"]`);
    
    if (!arrow || !subcategories) {
        console.warn('Toggle failed:', { categoryId, arrow: !!arrow, subcategories: !!subcategories });
        return;
    }
    
    // Açıyoruz
    if (arrow.classList.contains('bi-chevron-right')) {
        arrow.classList.remove('bi-chevron-right');
        arrow.classList.add('bi-chevron-down');
        
        // Daha önce yüklendi mi kontrol et
        const isLoaded = categoryItem.dataset.loaded === 'true';
        
        if (!isLoaded) {
            // AJAX ile yükle
            subcategories.innerHTML = '<div class="text-center py-2"><div class="spinner-border spinner-border-sm text-primary"></div> <small>Yükleniyor...</small></div>';
            subcategories.style.display = 'block';
            
            fetch(`/admin/categories/${categoryId}/children`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        subcategories.innerHTML = data.html;
                        categoryItem.dataset.loaded = 'true';
                    } else {
                        subcategories.innerHTML = '<div class="text-danger py-2"><small>Yükleme hatası</small></div>';
                    }
                })
                .catch(error => {
                    console.error('Lazy load error:', error);
                    subcategories.innerHTML = '<div class="text-danger py-2"><small>Yükleme hatası: ' + error.message + '</small></div>';
                });
        } else {
            // Zaten yüklendi, sadece göster
            subcategories.style.display = 'block';
        }
    } else {
        // Kapatıyoruz
        arrow.classList.remove('bi-chevron-down');
        arrow.classList.add('bi-chevron-right');
        subcategories.style.display = 'none';
        
        // Alt kategorilerin de alt kategorilerini kapat
        const childArrows = subcategories.querySelectorAll('.bi-chevron-down');
        childArrows.forEach(childArrow => {
            childArrow.classList.remove('bi-chevron-down');
            childArrow.classList.add('bi-chevron-right');
        });
        
        const childSubcategories = subcategories.querySelectorAll('.subcategories');
        childSubcategories.forEach(childSub => {
            childSub.style.display = 'none';
        });
    }
}

// Eski toggleArrow fonksiyonu (compatibility için)
function toggleArrow(categoryId) {
    toggleArrowLazy(categoryId, 0);
}

// Helper: Basit MD5 hash (renk için)
function md5Hash(str) {
    let hash = 0;
    for (let i = 0; i < str.length; i++) {
        const char = str.charCodeAt(i);
        hash = ((hash << 5) - hash) + char;
        hash = hash & hash;
    }
    return Math.abs(hash).toString(16).padStart(6, '0');
}

// Helper: Rengi koyulaştır
function darkenColor(hex) {
    const r = parseInt(hex.substring(1, 3), 16);
    const g = parseInt(hex.substring(3, 5), 16);
    const b = parseInt(hex.substring(5, 7), 16);
    const factor = 0.7;
    return '#' + 
        Math.floor(r * factor).toString(16).padStart(2, '0') +
        Math.floor(g * factor).toString(16).padStart(2, '0') +
        Math.floor(b * factor).toString(16).padStart(2, '0');
}

function expandAll() {
    console.log('Tüm kategoriler açılıyor...');
    
    // Tüm okları aşağı duruma getir
    const allArrows = document.querySelectorAll('.bi-chevron-right');
    allArrows.forEach(arrow => {
        arrow.classList.remove('bi-chevron-right');
        arrow.classList.add('bi-chevron-down');
    });
    
    // Tüm alt kategorileri göster
    const allSubcategories = document.querySelectorAll('.subcategories');
    allSubcategories.forEach(sub => {
        sub.style.display = 'block';
    });
    
    console.log('Tüm kategoriler açıldı');
}

function createNewCategory() {
    console.log('Yeni kategori oluşturuluyor...');
    
    // Modal elementini kontrol et
    const modalElement = document.getElementById('categoryModal');
    if (!modalElement) {
        console.error('Modal element bulunamadı!');
        alert('Modal element bulunamadı!');
        return;
    }
    
    console.log('Modal element bulundu:', modalElement);
    
    // Önce eski modal instance'ını kapat ve backdrop'ları temizle
    let existingModal = bootstrap.Modal.getInstance(modalElement);
    if (existingModal) {
        console.log('Eski modal instance bulundu, kapatılıyor...');
        existingModal.hide();
        existingModal.dispose();
    }
    
    // Tüm modal backdrop'ları temizle (hem Bootstrap hem de custom)
    document.querySelectorAll('.modal-backdrop').forEach(backdrop => backdrop.remove());
    
    const oldCustomBackdrop = document.getElementById('customBackdrop');
    if (oldCustomBackdrop) {
        oldCustomBackdrop.remove();
    }
    
    document.body.classList.remove('modal-open');
    document.body.style.removeProperty('overflow');
    document.body.style.removeProperty('padding-right');
    
    // Yeni modal instance oluştur ve aç (PORTAL PATTERN)
    try {
        console.log('Modal açılıyor (PORTAL PATTERN - Yeni Kategori)...');
        
        // Modal'ı body'nin SONUNA taşı
        if (modalElement.parentNode !== document.body) {
            document.body.appendChild(modalElement);
            console.log('Modal body\'nin sonuna taşındı');
        }
        
        // Custom backdrop oluştur
        const customBackdrop = document.createElement('div');
        customBackdrop.className = 'custom-modal-backdrop';
        customBackdrop.id = 'customBackdrop';
        customBackdrop.style.cssText = `
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            width: 100vw !important;
            height: 100vh !important;
            background-color: rgba(0, 0, 0, 0.6) !important;
            z-index: 999998 !important;
            display: block !important;
        `;
        document.body.appendChild(customBackdrop);
        console.log('Custom backdrop eklendi (z-index: 999998)');
        
        // Modal'a agresif inline style'lar
        modalElement.style.cssText = `
            display: block !important;
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            width: 100% !important;
            height: 100% !important;
            overflow-x: hidden !important;
            overflow-y: auto !important;
            outline: 0 !important;
            z-index: 999999 !important;
            opacity: 1 !important;
            visibility: visible !important;
            pointer-events: auto !important;
        `;
        modalElement.classList.add('show');
        modalElement.setAttribute('aria-modal', 'true');
        modalElement.setAttribute('role', 'dialog');
        modalElement.removeAttribute('aria-hidden');
        
        // Modal-dialog ve modal-content'e agresif style'lar
        const modalDialog = modalElement.querySelector('.modal-dialog');
        const modalContent = modalElement.querySelector('.modal-content');
        
        if (modalDialog) {
            modalDialog.style.cssText = `
                position: relative !important;
                z-index: 1000000 !important;
                pointer-events: auto !important;
                margin: 1.75rem auto !important;
            `;
            console.log('Modal-dialog ayarlandı (z-index: 1000000)');
        }
        
        if (modalContent) {
            modalContent.style.cssText = `
                position: relative !important;
                z-index: 1000001 !important;
                pointer-events: auto !important;
                background: white !important;
                box-shadow: 0 10px 50px rgba(0,0,0,0.5) !important;
            `;
            console.log('Modal-content ayarlandı (z-index: 1000001)');
        }
        
        document.body.classList.add('modal-open');
        document.body.style.overflow = 'hidden';
        document.body.style.paddingRight = '0px';
        
        console.log('✅ Modal açıldı (PORTAL PATTERN)');
        console.log('Modal parent:', modalElement.parentNode.tagName);
        if (modalDialog) console.log('Dialog z-index:', window.getComputedStyle(modalDialog).zIndex);
        if (modalContent) console.log('Content z-index:', window.getComputedStyle(modalContent).zIndex);
        
        // ESC tuşu ile kapatma
        const escHandler = (e) => {
            if (e.key === 'Escape') {
                closeModal();
            }
        };
        document.addEventListener('keydown', escHandler);
        
        // İptal butonu ve X butonu için kapatma
        const closeButtons = modalElement.querySelectorAll('[data-bs-dismiss="modal"]');
        closeButtons.forEach(btn => {
            btn.onclick = (e) => {
                e.preventDefault();
                closeModal();
            };
        });
        
        // Modal kapatma fonksiyonu
        window.closeModal = () => {
            console.log('Modal kapatılıyor...');
            modalElement.style.display = 'none';
            modalElement.classList.remove('show');
            modalElement.setAttribute('aria-hidden', 'true');
            modalElement.removeAttribute('aria-modal');
            modalElement.removeAttribute('role');
            
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
            
            const backdrop = document.getElementById('customBackdrop');
            if (backdrop) {
                backdrop.remove();
            }
            
            document.removeEventListener('keydown', escHandler);
            console.log('Modal kapatıldı');
        };
        
    } catch (error) {
        console.error('Modal açılırken hata:', error);
        alert('Modal açılırken hata: ' + error.message);
        return;
    }
    
    // Form başlığını değiştir
    const titleElement = document.querySelector('#categoryModal .modal-title');
    if (titleElement) {
        titleElement.textContent = 'Yeni Kategori';
        console.log('Modal başlığı değiştirildi');
    } else {
        console.error('Modal başlığı bulunamadı!');
    }
    
    // Form alanlarını temizle
    const nameInput = document.querySelector('input[name="name"]');
    const descTextarea = document.querySelector('textarea[name="description"]');
    const sortInput = document.querySelector('input[name="sort_order"]');
    const activeSelect = document.querySelector('select[name="is_active"]');
    const imageInput = document.getElementById('categoryImageInput');
    const imagePreview = document.getElementById('currentImagePreview');
    
    if (nameInput) nameInput.value = '';
    if (descTextarea) descTextarea.value = '';
    if (sortInput) sortInput.value = '1';
    if (activeSelect) activeSelect.value = '1';
    if (imageInput) imageInput.value = '';
    if (imagePreview) imagePreview.style.display = 'none';
    const removeFlag = document.getElementById('removeImageFlag');
    if (removeFlag) removeFlag.value = '0';
    
    // Reset cascade category selects
    resetCascadeSelects();
    
    // Form action'ını güncelle
    const form = document.getElementById('categoryForm');
    if (form) {
        form.action = '/admin/categories';
        form.method = 'POST';
        // Clear the category ID from dataset
        if (form.dataset.categoryId) {
            delete form.dataset.categoryId;
        }
        // Also clear any attributes that might interfere
        form.removeAttribute('data-category-id');
        console.log('Form güncellendi:', form.action, form.method);
    }
    
    // Hide move warning for new category
    const warning = document.getElementById('moveWarning');
    if (warning) {
        warning.style.display = 'none';
    }
    
    console.log('Form alanları temizlendi');
}

function editCategory(id) {
    console.log('=== EDIT CATEGORY BAŞLADI ===');
    console.log('Kategori düzenleniyor:', id);
    
    // Modal elementini kontrol et
    const modalElement = document.getElementById('categoryModal');
    if (!modalElement) {
        console.error('Modal element bulunamadı!');
        alert('Modal element bulunamadı!');
        return;
    }
    
    console.log('Modal element bulundu:', modalElement);
    
    // ÖNCE TÜM MODAL'LARI KAPAT VE TEMİZLE
    let existingModal = bootstrap.Modal.getInstance(modalElement);
    if (existingModal) {
        console.log('Eski modal instance bulundu, kapatılıyor...');
        try {
            existingModal.hide();
            existingModal.dispose();
        } catch (e) {
            console.warn('Modal dispose hatası:', e);
        }
    }
    
    // Tüm modal backdrop'ları temizle (hem Bootstrap hem de custom)
    document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
        console.log('Bootstrap backdrop kaldırılıyor:', backdrop);
        backdrop.remove();
    });
    
    const oldCustomBackdrop = document.getElementById('customBackdrop');
    if (oldCustomBackdrop) {
        console.log('Eski custom backdrop kaldırılıyor');
        oldCustomBackdrop.remove();
    }
    
    // Body'den modal class'larını temizle
    document.body.classList.remove('modal-open');
    document.body.style.overflow = '';
    document.body.style.paddingRight = '';
    
    // Kısa bir gecikme ile backdrop'ların tamamen temizlenmesini garanti et
    setTimeout(() => {
        // SONRA VERİYİ YÜKLE
        console.log('Kategori bilgileri alınıyor...');
        console.log('Fetch URL:', `/admin/categories/${id}`);
        
        fetch(`/admin/categories/${id}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => {
            console.log('Response alındı:', response);
            console.log('Response status:', response.status);
            
            // Check if response is JSON
            const contentType = response.headers.get('content-type');
            console.log('Content-Type:', contentType);
            
            if (!contentType || !contentType.includes('application/json')) {
                return response.text().then(text => {
                    console.error('Non-JSON response received:', text);
                    throw new Error('Server returned non-JSON response: ' + text.substring(0, 200));
                });
            }
            
            return response.json();
        })
        .then(data => {
            console.log('Data alındı:', data);
            if (!data.success) {
                console.error('API hatası:', data);
                alert('HATA: ' + (data.message || 'Bilinmeyen hata'));
                return;
            }
            
            const category = data.data;
            console.log('Kategori verisi:', category);
            
            // VERİ GELDİ, ŞİMDİ MODAL AÇ (PORTAL PATTERN - Body'nin sonuna taşı)
            try {
                console.log('Modal açılıyor (PORTAL PATTERN)...');
                
                // Modal'ı mevcut konumundan çıkar ve body'nin SONUNA ekle (en üstte olsun)
                if (modalElement.parentNode !== document.body) {
                    document.body.appendChild(modalElement);
                    console.log('Modal body\'nin sonuna taşındı');
                }
                
                // Custom backdrop oluştur ve body'nin SONUNA ekle
                const customBackdrop = document.createElement('div');
                customBackdrop.className = 'custom-modal-backdrop';
                customBackdrop.id = 'customBackdrop';
                customBackdrop.style.cssText = `
                    position: fixed !important;
                    top: 0 !important;
                    left: 0 !important;
                    right: 0 !important;
                    bottom: 0 !important;
                    width: 100vw !important;
                    height: 100vh !important;
                    background-color: rgba(0, 0, 0, 0.6) !important;
                    z-index: 999998 !important;
                    display: block !important;
                `;
                document.body.appendChild(customBackdrop);
                console.log('Custom backdrop eklendi (z-index: 999998)');
                
                // Modal'a agresif inline style'lar
                modalElement.style.cssText = `
                    display: block !important;
                    position: fixed !important;
                    top: 0 !important;
                    left: 0 !important;
                    right: 0 !important;
                    bottom: 0 !important;
                    width: 100% !important;
                    height: 100% !important;
                    overflow-x: hidden !important;
                    overflow-y: auto !important;
                    outline: 0 !important;
                    z-index: 999999 !important;
                    opacity: 1 !important;
                    visibility: visible !important;
                    pointer-events: auto !important;
                `;
                modalElement.classList.add('show');
                modalElement.setAttribute('aria-modal', 'true');
                modalElement.setAttribute('role', 'dialog');
                modalElement.removeAttribute('aria-hidden');
                
                // Modal-dialog'a agresif style'lar
                const modalDialog = modalElement.querySelector('.modal-dialog');
                const modalContent = modalElement.querySelector('.modal-content');
                
                if (modalDialog) {
                    modalDialog.style.cssText = `
                        position: relative !important;
                        z-index: 1000000 !important;
                        pointer-events: auto !important;
                        margin: 1.75rem auto !important;
                    `;
                    console.log('Modal-dialog ayarlandı (z-index: 1000000)');
                }
                
                if (modalContent) {
                    modalContent.style.cssText = `
                        position: relative !important;
                        z-index: 1000001 !important;
                        pointer-events: auto !important;
                        background: white !important;
                        box-shadow: 0 10px 50px rgba(0,0,0,0.5) !important;
                    `;
                    console.log('Modal-content ayarlandı (z-index: 1000001)');
                }
                
                document.body.classList.add('modal-open');
                document.body.style.overflow = 'hidden';
                document.body.style.paddingRight = '0px';
                
                console.log('✅ Modal açıldı (PORTAL PATTERN)');
                console.log('Modal parent:', modalElement.parentNode.tagName);
                console.log('Modal z-index:', window.getComputedStyle(modalElement).zIndex);
                console.log('Backdrop z-index:', window.getComputedStyle(customBackdrop).zIndex);
                if (modalDialog) console.log('Dialog z-index:', window.getComputedStyle(modalDialog).zIndex);
                if (modalContent) console.log('Content z-index:', window.getComputedStyle(modalContent).zIndex);
                
                // ESC tuşu ile kapatma
                const escHandler = (e) => {
                    if (e.key === 'Escape') {
                        closeModal();
                    }
                };
                document.addEventListener('keydown', escHandler);
                
                // İptal butonu ve X butonu için kapatma
                const closeButtons = modalElement.querySelectorAll('[data-bs-dismiss="modal"]');
                closeButtons.forEach(btn => {
                    btn.onclick = (e) => {
                        e.preventDefault();
                        closeModal();
                    };
                });
                
                // Modal kapatma fonksiyonu
                window.closeModal = () => {
                    console.log('Modal kapatılıyor...');
                    modalElement.style.display = 'none';
                    modalElement.classList.remove('show');
                    modalElement.setAttribute('aria-hidden', 'true');
                    modalElement.removeAttribute('aria-modal');
                    modalElement.removeAttribute('role');
                    
                    document.body.classList.remove('modal-open');
                    document.body.style.overflow = '';
                    document.body.style.paddingRight = '';
                    
                    const backdrop = document.getElementById('customBackdrop');
                    if (backdrop) {
                        backdrop.remove();
                    }
                    
                    document.removeEventListener('keydown', escHandler);
                    console.log('Modal kapatıldı');
                };
                
            } catch (error) {
                console.error('Modal açılırken hata:', error);
                alert('Modal açılırken hata: ' + error.message);
                return;
            }
            
            // Form başlığını değiştir
            const titleElement = document.querySelector('#categoryModal .modal-title');
            if (titleElement) {
                titleElement.textContent = 'Kategori Düzenle';
            }
            
            // Form alanlarını doldur
            const nameInput = document.querySelector('input[name="name"]');
            const descTextarea = document.querySelector('textarea[name="description"]');
            const sortInput = document.querySelector('input[name="sort_order"]');
            const activeSelect = document.querySelector('select[name="is_active"]');
            
            if (nameInput) nameInput.value = category.name || '';
            if (descTextarea) descTextarea.value = category.description || '';
            if (sortInput) sortInput.value = category.sort_order || 1;
            if (activeSelect) activeSelect.value = category.is_active ? '1' : '0';
            
                // Cascade parent select'i ayarla
                const categoryLevel0 = document.getElementById('categoryLevel0');
                const finalParentId = document.getElementById('finalParentId');
                if (categoryLevel0) {
                    categoryLevel0.value = category.parent_id || '';
                }
                if (finalParentId) {
                    finalParentId.value = category.parent_id || '';
                }
                
                // Alt kategori sayısını göster (taşıma uyarısı için)
                if (category.children_count && category.children_count > 0) {
                    const moveWarning = document.getElementById('moveWarning');
                    if (moveWarning) {
                        const warningText = `
                            <i class="bi bi-exclamation-triangle"></i>
                            <strong>Önemli Bilgi:</strong> Bu kategorinin <strong>${category.children_count} alt kategorisi</strong> var.
                            <br>
                            <span class="mt-2 d-block">
                                Üst kategoriyi değiştirirseniz, bu kategori ve <strong>TÜM ALT KATEGORİLERİ</strong> birlikte yeni konuma taşınacaktır.
                            </span>
                        `;
                        moveWarning.innerHTML = warningText;
                        moveWarning.classList.remove('alert-info');
                        moveWarning.classList.add('alert-warning');
                        moveWarning.style.display = 'block';
                        console.log(`⚠️ Kategori ${category.children_count} alt kategoriye sahip - Taşıma uyarısı gösteriliyor`);
                    }
                }
            
            // Resim alanlarını temizle (artık resim yok, sadece iconlar var)
            const imagePreview = document.getElementById('categoryImagePreview');
            const imagePreviewContainer = document.getElementById('currentImagePreview');
            if (imagePreview) imagePreview.src = '';
            if (imagePreviewContainer) imagePreviewContainer.style.display = 'none';
            const removeFlag = document.getElementById('removeImageFlag');
            if (removeFlag) removeFlag.value = '0';
            
            // Form action'ını güncelle
            const form = document.getElementById('categoryForm');
            if (form) {
                form.action = `/admin/categories/${id}`;
                form.method = 'PUT';
                form.dataset.categoryId = id;
                console.log('Form güncellendi:', form.action, form.dataset.categoryId);
            }
            
            // Show move warning if parent is selected
            setTimeout(() => {
                if (typeof toggleMoveWarning === 'function') {
                    toggleMoveWarning();
                }
            }, 100);
            
            // Show attributes tab and load attributes
            const attributesTabLi = document.getElementById('attributes-tab-li');
            if (attributesTabLi) {
                attributesTabLi.style.display = 'block';
            }
            
            // Load category attributes
            if (typeof loadCategoryAttributes === 'function') {
                loadCategoryAttributes(id);
            }
            
            console.log('Form alanları dolduruldu');
        })
        .catch(error => {
            console.error('Fetch hatası:', error);
            alert('HATA: Kategori yüklenemedi.\n\n' + error.message);
        });
    }, 100); // 100ms gecikme ile backdrop'ların temizlenmesini bekle
}

function loadCategoryAttributes(categoryId) {
    // Önce kategorinin leaf node olup olmadığını kontrol et
    fetch(`/admin/categories/${categoryId}/is-leaf`)
        .then(response => response.json())
        .then(data => {
            if (!data.is_leaf) {
                // Üst kategori - Uyarı göster
                const container = document.getElementById('categoryAttributesContainer');
                if (container) {
                    container.innerHTML = `
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i>
                        <strong>Bu kategoriye özellik eklenemez!</strong>
                        <p class="mb-0">Sadece en alt seviye kategorilere (alt kategorisi olmayan) özellik ekleyebilirsiniz.</p>
                        <p class="mb-0 mt-2"><strong>Bu kategorinin alt kategorileri:</strong></p>
                        <ul class="mb-0 mt-1">
                            ${data.children.map(c => '<li>' + c.name + '</li>').join('')}
                        </ul>
                    </div>
                `;
                }
                const addBtn = document.getElementById('addAttributeBtn');
                const autoBtn = document.getElementById('autoGenerateBtn');
                if (addBtn) addBtn.style.display = 'none';
                if (autoBtn) autoBtn.style.display = 'none';
                return;
            }
            
            // Leaf kategori - Normal akış
            fetch(`/admin/category-attributes/category/${categoryId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        renderCategoryAttributes(data.attributes);
                        const addBtn = document.getElementById('addAttributeBtn');
                        const autoBtn = document.getElementById('autoGenerateBtn');
                        if (addBtn) addBtn.style.display = 'block';
                        if (autoBtn) autoBtn.style.display = 'inline-block';
                    }
                })
                .catch(error => {
                    console.error('Error loading attributes:', error);
                });
        })
        .catch(error => {
            console.error('Error checking category type:', error);
        });
}

function renderCategoryAttributes(attributes) {
    const container = document.getElementById('categoryAttributesContainer');
    
    if (!container) {
        console.warn('categoryAttributesContainer not found');
        return;
    }
    
    if (attributes.length === 0) {
        container.innerHTML = `
            <div class="text-center text-muted py-4">
                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                <p class="mt-2">Henüz özellik eklenmemiş</p>
            </div>
        `;
        return;
    }
    
    let html = '<div class="table-responsive"><table class="table table-sm"><thead><tr>';
    html += '<th>Özellik</th><th>Tip</th><th>Zorunlu</th><th>İşlemler</th>';
    html += '</tr></thead><tbody>';
    
    attributes.forEach(attr => {
        html += `<tr>
            <td><strong>${attr.name}</strong></td>
            <td><span class="badge bg-info">${attr.type}</span></td>
            <td>${attr.is_required ? '<span class="badge bg-danger">Evet</span>' : '<span class="badge bg-secondary">Hayır</span>'}</td>
            <td>
                <button class="btn btn-sm btn-warning" onclick="editAttributeInline(${attr.id})">
                    <i class="bi bi-pencil"></i>
                </button>
                <button class="btn btn-sm btn-danger" onclick="deleteAttribute(${attr.id})">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        </tr>`;
    });
    
    html += '</tbody></table></div>';
    container.innerHTML = html;
}

function autoGenerateCategoryAttributes() {
    const form = document.getElementById('categoryForm');
    if (!form) {
        console.error('categoryForm not found');
        return;
    }
    
    const categoryId = form.dataset.categoryId;
    if (!categoryId) {
        alert('Önce kategoriyi kaydedin');
        return;
    }
    
    if (!confirm('Kategori adına göre otomatik özellikler oluşturulsun mu?')) {
        return;
    }
    
    fetch(`/admin/category-attributes/auto-generate/${categoryId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            loadCategoryAttributes(categoryId);
        } else {
            alert(data.error || 'Özellikler oluşturulamadı');
        }
    })
    .catch(error => {
        alert('Hata: ' + error.message);
    });
}

function editAttributeInline(attrId) {
    fetch(`/admin/category-attributes/attribute/${attrId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const attr = data.attribute;
                document.getElementById('editAttrId').value = attr.id;
                document.getElementById('editAttrName').value = attr.name;
                document.getElementById('editAttrType').value = attr.type;
                document.getElementById('editAttrUnit').value = attr.unit || '';
                document.getElementById('editAttrRequired').checked = attr.is_required == 1;
                
                // Handle options
                if (attr.options) {
                    try {
                        const opts = JSON.parse(attr.options);
                        if (Array.isArray(opts)) {
                            document.getElementById('editAttrOptions').value = opts.join(', ');
                        }
                    } catch (e) {
                        document.getElementById('editAttrOptions').value = attr.options;
                    }
                }
                
                // Show options field if needed
                const type = attr.type;
                document.getElementById('editOptionsContainer').style.display = 
                    ['select', 'multiselect', 'color', 'size'].includes(type) ? 'block' : 'none';
                
                const modal = new bootstrap.Modal(document.getElementById('attributeEditModal'));
                modal.show();
            }
        });
}

function saveAttributeEdit() {
    const attrId = document.getElementById('editAttrId').value;
    const form = document.getElementById('categoryForm');
    
    if (!form) {
        console.error('categoryForm not found');
        return;
    }
    
    const categoryId = form.dataset.categoryId;
    
    const data = {
        _method: 'PUT',
        category_id: categoryId,
        name: document.getElementById('editAttrName').value,
        label: document.getElementById('editAttrName').value,
        type: document.getElementById('editAttrType').value,
        unit: document.getElementById('editAttrUnit').value,
        is_required: document.getElementById('editAttrRequired').checked ? 1 : 0,
        options: null,
        sort_order: 0
    };
    
    // Handle options
    const optionsText = document.getElementById('editAttrOptions').value;
    if (optionsText) {
        const opts = optionsText.split(',').map(o => o.trim()).filter(o => o);
        data.options = JSON.stringify(opts);
    }
    
    fetch(`/admin/category-attributes/${attrId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(response => {
        if (response.success) {
            bootstrap.Modal.getInstance(document.getElementById('attributeEditModal')).hide();
            loadCategoryAttributes(categoryId);
            alert('Özellik güncellendi');
        }
    })
    .catch(error => {
        alert('Hata: ' + error.message);
    });
}

function deleteAttribute(attrId) {
    if (!confirm('Bu özelliği silmek istediğinizden emin misiniz?')) {
        return;
    }
    
    const form = document.getElementById('categoryForm');
    if (!form) {
        console.error('categoryForm not found');
        return;
    }
    
    const categoryId = form.dataset.categoryId;
    
    fetch(`/admin/category-attributes/${attrId}`, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadCategoryAttributes(categoryId);
            alert('Özellik silindi');
        }
    })
    .catch(error => {
        alert('Hata: ' + error.message);
    });
}

// Type change handler for edit modal
document.addEventListener('DOMContentLoaded', function() {
    const editType = document.getElementById('editAttrType');
    if (editType) {
        editType.addEventListener('change', function() {
            const type = this.value;
            document.getElementById('editOptionsContainer').style.display = 
                ['select', 'multiselect', 'color', 'size'].includes(type) ? 'block' : 'none';
        });
    }
    
    // Cascade category select event listener
    const categoryLevel0 = document.getElementById('categoryLevel0');
    if (categoryLevel0) {
        categoryLevel0.addEventListener('change', function() {
            console.log('🔵 categoryLevel0 changed:', this.value);
            loadSubCategories(this);
        });
    }
});

function deleteCategory(id) {
    if (confirm('Bu kategoriyi silmek istediğinizden emin misiniz?')) {
        console.log('Kategori siliniyor:', id);
        
        fetch(`/admin/categories/${id}`, {
            method: 'DELETE',
                headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                alert('Kategori başarıyla silindi!');
                    location.reload();
                } else {
                alert('Kategori silinirken hata oluştu: ' + data.message);
                }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Kategori silinirken hata oluştu!');
            });
        }
    }

// Modal kapatıldığında backdrop'ları temizle
document.addEventListener('DOMContentLoaded', function() {
    const modalElement = document.getElementById('categoryModal');
    if (modalElement) {
        modalElement.addEventListener('hidden.bs.modal', function () {
            console.log('Modal kapatıldı, custom backdrop temizleniyor...');
            
            // Custom backdrop'u kaldır
            setTimeout(() => {
                const customBackdrop = document.getElementById('customBackdrop');
                if (customBackdrop) {
                    customBackdrop.remove();
                    console.log('Custom backdrop kaldırıldı');
                }
                
                // Bootstrap backdrop'larını da temizle (varsa)
                document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
                    backdrop.remove();
                });
                
                // Body'den modal class'larını temizle
                document.body.classList.remove('modal-open');
                document.body.style.overflow = '';
                document.body.style.paddingRight = '';
                
                console.log('Backdrop temizleme tamamlandı');
            }, 100);
        });
    }
});

// Form submission
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM yüklendi, form event listener ekleniyor...');
    
    const form = document.getElementById('categoryForm');
    console.log('Form element:', form);
    
    if (form) {
        console.log('Form bulundu, event listener ekleniyor...');
        
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            console.log('=== FORM SUBMIT BAŞLADI ===');
            console.log('Form action:', form.action);
            console.log('Form method:', form.method);
            
            const formData = new FormData(form);
            console.log('FormData oluşturuldu');
            
            // FormData içeriğini detaylı logla
            console.log('=== FORM VERİLERİ ===');
            for (let [key, value] of formData.entries()) {
                if (key === 'parent_id') {
                    console.log('  ✅ ' + key + ': "' + value + '"' + (value === '' ? ' (ANA KATEGORİ)' : ''));
                } else {
                    console.log('  ' + key + ': "' + value + '"');
                }
            }
            
            const isEdit = form.dataset.categoryId && form.dataset.categoryId !== '' && form.dataset.categoryId !== 'undefined';
            const categoryId = isEdit ? form.dataset.categoryId : null;
            
            console.log('IsEdit:', isEdit);
            console.log('CategoryId:', categoryId);
            
            const url = isEdit ? `/admin/categories/${categoryId}` : '/admin/categories';
            const method = isEdit ? 'PUT' : 'POST';
            
            console.log('Fetch URL:', url);
            console.log('Fetch Method:', method);
            
            // For PUT requests, we need to add _method field to formData
            if (isEdit) {
                formData.append('_method', 'PUT');
                console.log('Added _method=PUT to formData');
            }
            
            // FormData kullanırken Content-Type header'ı EKLEME (browser otomatik halleder)
            fetch(url, {
                method: 'POST', // Always use POST for form submissions with method spoofing
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                    // NOT: Content-Type header'ı EKLEMİYORUZ - FormData ile browser otomatik ayarlıyor
                }
            })
            .then(response => {
                console.log('Response alındı:', response);
                console.log('Response status:', response.status);
                console.log('Response ok:', response.ok);
                
                // Check if response is JSON
                const contentType = response.headers.get('content-type');
                console.log('Content-Type:', contentType);
                
                if (!contentType || !contentType.includes('application/json')) {
                    return response.text().then(text => {
                        console.error('Non-JSON response received:', text);
                        throw new Error('Server returned non-JSON response: ' + text.substring(0, 200));
                    });
                }
                
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                
                // Session expired - redirect to login
                if (data.redirect) {
                    alert(data.message || 'Oturum süreniz dolmuş. Giriş sayfasına yönlendiriliyorsunuz.');
                    window.location.href = data.redirect;
                    return;
                }
                
                if (data.success) {
                    // Modalı kapat
                    if (typeof closeModal === 'function') {
                        closeModal();
                    }
                    alert(isEdit ? 'Kategori başarıyla güncellendi!' : 'Kategori başarıyla oluşturuldu!');
                    location.reload();
                } else {
                    // Hata mesajını detaylı göster
                    let errorMessage = 'HATA: ' + (data.message || 'Bilinmeyen hata');
                    
                    // Validation errors varsa göster
                    if (data.errors) {
                        errorMessage += '\n\nEksik/Hatalı Alanlar:\n';
                        for (let field in data.errors) {
                            errorMessage += '• ' + field + ': ' + data.errors[field].join(', ') + '\n';
                        }
                    }
                    
                    alert(errorMessage);
                    console.error('Error details:', data);
                }
            })
            .catch(error => {
                console.error('Fetch hatası:', error);
                alert('İSTEK HATASI:\n' + error.message + '\n\nConsole (F12) açıp detayları kontrol edin.');
            });
        });

        console.log('Form event listener eklendi');
    } else {
        console.error('Form element bulunamadı!');
    }
});
</script>

