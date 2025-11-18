@extends('layouts.admin')

@section('title', 'Kategori Özellikleri')
@section('page-title', 'Kategori Özellikleri')
@section('page-description', 'Kategorilere özel ürün özelliklerini yönetin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Left Sidebar: Category List -->
        <div class="col-md-3">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="bi bi-folder-fill me-2"></i>Kategoriler
                    </h6>
                </div>
                <div class="card-body p-0" style="max-height: 70vh; overflow-y: auto;">
                    <div class="list-group list-group-flush" id="category-list">
                        @if(isset($categories) && count($categories) > 0)
                            @foreach($categories as $rootCategory)
                                <a href="#" class="list-group-item list-group-item-action category-item" 
                                   data-id="{{ $rootCategory->id }}" 
                                   data-name="{{ $rootCategory->name }}"
                                   style="padding-left: 1rem;">
                                    <i class="bi bi-folder me-2"></i>
                                    <strong>{{ $rootCategory->name }}</strong>
                                </a>
                                
                                @if(isset($rootCategory->children) && count($rootCategory->children) > 0)
                                    @foreach($rootCategory->children as $child)
                                        <a href="#" class="list-group-item list-group-item-action category-item" 
                                           data-id="{{ $child->id }}" 
                                           data-name="{{ $child->name }}"
                                           style="padding-left: 2.5rem;">
                                            <i class="bi bi-folder2-open me-2"></i>
                                            {{ $child->name }}
                                        </a>
                                        
                                        @if(isset($child->children) && count($child->children) > 0)
                                            @foreach($child->children as $subChild)
                                                <a href="#" class="list-group-item list-group-item-action category-item" 
                                                   data-id="{{ $subChild->id }}" 
                                                   data-name="{{ $subChild->name }}"
                                                   style="padding-left: 4rem;">
                                                    <i class="bi bi-folder2-open me-2"></i>
                                                    {{ $subChild->name }}
                                                </a>
                                                
                                                @if(isset($subChild->children) && count($subChild->children) > 0)
                                                    @foreach($subChild->children as $subSubChild)
                                                        <a href="#" class="list-group-item list-group-item-action category-item" 
                                                           data-id="{{ $subSubChild->id }}" 
                                                           data-name="{{ $subSubChild->name }}"
                                                           style="padding-left: 5.5rem;">
                                                            <i class="bi bi-folder2-open me-2"></i>
                                                            {{ $subSubChild->name }}
                                                        </a>
                                                    @endforeach
                                                @endif
                                            @endforeach
                                        @endif
                                    @endforeach
                                @endif
                            @endforeach
                        @else
                            <div class="p-3 text-muted text-center">Kategori bulunamadı</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Panel: Attributes -->
        <div class="col-md-9">
            <div class="card shadow">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="bi bi-list-check me-2"></i>
                            <span id="category-name">Kategori Özellikleri</span>
                        </h6>
                        <small class="text-muted" id="attribute-count"></small>
                    </div>
                    <div class="btn-group">
                        <button id="auto-generate-btn" class="btn btn-sm btn-success" disabled title="Kategori adına göre otomatik özellik ekle">
                            <i class="bi bi-magic me-1"></i>Otomatik Oluştur
                        </button>
                        <button id="add-attribute-btn" class="btn btn-sm btn-primary" disabled>
                            <i class="bi bi-plus-circle me-1"></i>Yeni Özellik
                        </button>
                    </div>
                </div>
                <div class="card-body" id="attributes-container">
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-arrow-left" style="font-size: 3rem;"></i>
                        <p class="mt-3">Sol taraftan bir kategori seçin</p>
        </div>
                </div>
                </div>
            </div>
        </div>
    </div>

<!-- Edit Attribute Modal -->
<div class="modal fade" id="editAttributeModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Özelliği Düzenle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="edit-attribute-form">
                    <input type="hidden" id="edit-attribute-id">
                    <input type="hidden" id="edit-category-id">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit-name" class="form-label">Özellik Adı *</label>
                            <input type="text" class="form-control" id="edit-name" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="edit-type" class="form-label">Tip *</label>
                            <select class="form-select" id="edit-type" required>
                                <option value="text">Metin</option>
                                <option value="number">Sayı</option>
                                <option value="select">Seçim (Tek)</option>
                                <option value="multiselect">Seçim (Çoklu)</option>
                                <option value="boolean">Evet/Hayır</option>
                                <option value="color">Renk</option>
                                <option value="size">Beden</option>
                                <option value="date">Tarih</option>
                            </select>
        </div>
    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit-unit" class="form-label">Birim</label>
                            <input type="text" class="form-control" id="edit-unit" placeholder="örn: cm, kg, GB">
        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="edit-sort-order" class="form-label">Sıra</label>
                            <input type="number" class="form-control" id="edit-sort-order" value="0">
                </div>
                </div>
                    
                    <div class="mb-3" id="edit-options-container" style="display: none;">
                        <label for="edit-options" class="form-label">Seçenekler (virgülle ayırın)</label>
                        <textarea class="form-control" id="edit-options" rows="3" 
                                  placeholder="örn: Siyah, Beyaz, Mavi, Kırmızı"></textarea>
                        <small class="form-text text-muted">Her seçeneği virgülle ayırın</small>
                </div>
                    
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="edit-is-required">
                        <label class="form-check-label" for="edit-is-required">
                            Bu özellik zorunlu mu?
                        </label>
                </div>
            </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                <button type="button" class="btn btn-primary" id="save-attribute-btn">
                    <i class="bi bi-check-circle me-1"></i>Kaydet
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let selectedCategoryId = null;

document.addEventListener('DOMContentLoaded', function() {
    console.log('Page loaded, initializing...');
    
    // Category click handler with delegation
    document.getElementById('category-list').addEventListener('click', function(e) {
        const categoryItem = e.target.closest('.category-item');
        if (!categoryItem) return;
        
        e.preventDefault();
        console.log('Category clicked');
        
        // Remove active class from all items
        document.querySelectorAll('.category-item').forEach(item => {
            item.classList.remove('active');
        });
        
        // Add active class to clicked item
        categoryItem.classList.add('active');
        
        const categoryId = categoryItem.dataset.id;
        const categoryName = categoryItem.dataset.name;
        
        selectedCategoryId = categoryId;
        loadCategoryAttributes(categoryId, categoryName);
    });
    
    // Add attribute button
    document.getElementById('add-attribute-btn').addEventListener('click', function() {
        if (selectedCategoryId) {
            window.location.href = `/admin/category-attributes/create?category_id=${selectedCategoryId}`;
        }
    });
    
    // Auto-generate attributes button
    document.getElementById('auto-generate-btn').addEventListener('click', function() {
        if (selectedCategoryId) {
            autoGenerateAttributes(selectedCategoryId);
        }
    });
    
    // Edit attribute modal type change handler
    document.getElementById('edit-type').addEventListener('change', function() {
        const type = this.value;
        const optionsContainer = document.getElementById('edit-options-container');
        if (type === 'select' || type === 'multiselect' || type === 'color' || type === 'size') {
            optionsContainer.style.display = 'block';
        } else {
            optionsContainer.style.display = 'none';
        }
    });
    
    // Save attribute button
    document.getElementById('save-attribute-btn').addEventListener('click', function() {
        saveAttribute();
    });
});

function loadCategoryAttributes(categoryId, categoryName) {
    console.log('Loading attributes for category:', categoryId);
    
    document.getElementById('category-name').textContent = categoryName;
    document.getElementById('attribute-count').textContent = 'Yükleniyor...';
    document.getElementById('attributes-container').innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary"></div><p class="mt-2">Yükleniyor...</p></div>';
    
    fetch(`/admin/category-attributes/category/${categoryId}`)
        .then(response => response.json())
        .then(data => {
            console.log('Attributes loaded:', data);
            if (data.success) {
                document.getElementById('attribute-count').textContent = `${data.count} özellik`;
                renderAttributes(data.attributes);
                document.getElementById('add-attribute-btn').disabled = false;
                document.getElementById('auto-generate-btn').disabled = false;
            }
        })
        .catch(error => {
            console.error('Error loading attributes:', error);
            document.getElementById('attributes-container').innerHTML = '<div class="alert alert-danger">Özellikler yüklenirken hata oluştu</div>';
            document.getElementById('attribute-count').textContent = '';
        });
}

function autoGenerateAttributes(categoryId) {
    if (!confirm('Bu kategori için otomatik özellikler oluşturulsun mu? Kategori adına göre uygun özellikler eklenecektir.')) {
        return;
    }
    
    const btn = document.getElementById('auto-generate-btn');
    const originalHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Oluşturuluyor...';
    
    fetch(`/admin/category-attributes/auto-generate/${categoryId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(response => {
        if (response.success) {
            showAlert('success', response.message);
            loadCategoryAttributes(selectedCategoryId, document.getElementById('category-name').textContent);
        } else {
            showAlert('warning', response.error || 'Özellikler oluşturulamadı');
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        }
    })
    .catch(error => {
        showAlert('danger', 'Özellikler oluşturulurken hata oluştu');
        btn.disabled = false;
        btn.innerHTML = originalHtml;
    });
}

function renderAttributes(attributes) {
    if (attributes.length === 0) {
        document.getElementById('attributes-container').innerHTML = `
            <div class="text-center text-muted py-5">
                <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                <p class="mt-3">Bu kategori için henüz özellik eklenmemiş</p>
                <div class="d-flex gap-2 justify-content-center">
                    <button class="btn btn-success btn-sm" onclick="document.getElementById('auto-generate-btn').click()">
                        <i class="bi bi-magic me-1"></i>Otomatik Oluştur
                    </button>
                    <button class="btn btn-primary btn-sm" onclick="document.getElementById('add-attribute-btn').click()">
                        <i class="bi bi-plus-circle me-1"></i>Manuel Ekle
                    </button>
                </div>
            </div>
        `;
        return;
    }
    
    const typeBadges = {
        'text': 'badge bg-primary',
        'number': 'badge bg-success',
        'select': 'badge bg-info',
        'multiselect': 'badge bg-warning',
        'boolean': 'badge bg-secondary',
        'color': 'badge bg-danger',
        'size': 'badge bg-dark',
        'date': 'badge bg-info'
    };
    
    const typeLabels = {
        'text': 'Metin',
        'number': 'Sayı',
        'select': 'Seçim',
        'multiselect': 'Çoklu',
        'boolean': 'Evet/Hayır',
        'color': 'Renk',
        'size': 'Beden',
        'date': 'Tarih'
    };
    
    let html = `
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead class="table-light">
                    <tr>
                        <th style="width: 30%">Özellik Adı</th>
                        <th style="width: 15%">Tip</th>
                        <th style="width: 10%">Birim</th>
                        <th style="width: 10%">Zorunlu</th>
                        <th style="width: 20%">Seçenekler</th>
                        <th style="width: 15%" class="text-end">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
    `;
    
    attributes.forEach(function(attr) {
        let options = '';
        if (attr.options) {
            try {
                const opts = JSON.parse(attr.options);
                if (Array.isArray(opts)) {
                    options = opts.slice(0, 3).join(', ');
                    if (opts.length > 3) options += '...';
                }
            } catch(e) {
                options = attr.options;
            }
        }
        
        html += `
            <tr>
                <td><strong>${attr.name}</strong></td>
                <td><span class="${typeBadges[attr.type] || 'badge bg-secondary'}">${typeLabels[attr.type] || attr.type}</span></td>
                <td>${attr.unit || '-'}</td>
                <td>${attr.is_required ? '<span class="badge bg-danger">Evet</span>' : '<span class="badge bg-secondary">Hayır</span>'}</td>
                <td><small class="text-muted">${options || '-'}</small></td>
                <td class="text-end">
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-warning" onclick="editAttribute(${attr.id})" title="Düzenle">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-danger" onclick="deleteAttribute(${attr.id}, '${attr.name}')" title="Sil">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    });
    
    html += `
                </tbody>
            </table>
        </div>
    `;
    
    document.getElementById('attributes-container').innerHTML = html;
}

function editAttribute(attrId) {
    fetch(`/admin/category-attributes/attribute/${attrId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const attr = data.attribute;
                
                document.getElementById('edit-attribute-id').value = attr.id;
                document.getElementById('edit-category-id').value = attr.category_id;
                document.getElementById('edit-name').value = attr.name;
                document.getElementById('edit-type').value = attr.type;
                document.getElementById('edit-unit').value = attr.unit || '';
                document.getElementById('edit-sort-order').value = attr.sort_order || 0;
                document.getElementById('edit-is-required').checked = attr.is_required == 1;
                
                // Handle options
                if (attr.options) {
                    try {
                        const opts = JSON.parse(attr.options);
                        if (Array.isArray(opts)) {
                            document.getElementById('edit-options').value = opts.join(', ');
                        } else {
                            document.getElementById('edit-options').value = attr.options;
                        }
                    } catch(e) {
                        document.getElementById('edit-options').value = attr.options;
                    }
                } else {
                    document.getElementById('edit-options').value = '';
                }
                
                // Show/hide options based on type
                const optionsContainer = document.getElementById('edit-options-container');
                if (['select', 'multiselect', 'color', 'size'].includes(attr.type)) {
                    optionsContainer.style.display = 'block';
                } else {
                    optionsContainer.style.display = 'none';
                }
                
                // Show modal
                const modal = new bootstrap.Modal(document.getElementById('editAttributeModal'));
                modal.show();
            }
        })
        .catch(error => {
            alert('Özellik bilgileri yüklenirken hata oluştu');
        });
}

function saveAttribute() {
    const attrId = document.getElementById('edit-attribute-id').value;
    const categoryId = document.getElementById('edit-category-id').value;
    const name = document.getElementById('edit-name').value;
    const type = document.getElementById('edit-type').value;
    const unit = document.getElementById('edit-unit').value;
    const sortOrder = document.getElementById('edit-sort-order').value;
    const isRequired = document.getElementById('edit-is-required').checked ? 1 : 0;
    const optionsText = document.getElementById('edit-options').value;
    
    // Convert options to array
    let options = null;
    if (optionsText) {
        options = optionsText.split(',').map(opt => opt.trim()).filter(opt => opt.length > 0);
    }
    
    const data = {
        _method: 'PUT',
        category_id: categoryId,
        name: name,
        label: name,
        type: type,
        unit: unit,
        sort_order: sortOrder,
        is_required: isRequired,
        options: options ? JSON.stringify(options) : null
    };
    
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
            const modal = bootstrap.Modal.getInstance(document.getElementById('editAttributeModal'));
            modal.hide();
            loadCategoryAttributes(selectedCategoryId, document.getElementById('category-name').textContent);
            showAlert('success', 'Özellik başarıyla güncellendi');
        }
    })
    .catch(error => {
        alert('Güncelleme hatası: ' + error.message);
    });
}

function deleteAttribute(attrId, attrName) {
    if (!confirm(`"${attrName}" özelliğini silmek istediğinizden emin misiniz?`)) {
        return;
    }
    
    fetch(`/admin/category-attributes/${attrId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
    .then(response => {
        if (response.success) {
            loadCategoryAttributes(selectedCategoryId, document.getElementById('category-name').textContent);
            showAlert('success', 'Özellik başarıyla silindi');
        }
    })
    .catch(error => {
        alert('Silme hatası: ' + error.message);
    });
}

function showAlert(type, message) {
    const alertHtml = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    const container = document.querySelector('.container-fluid');
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = alertHtml;
    container.insertBefore(tempDiv.firstElementChild, container.firstChild);
    
    setTimeout(function() {
        const alert = container.querySelector('.alert');
        if (alert) {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }
    }, 3000);
}
</script>

<style>
.category-item:hover {
    background-color: #f8f9fc;
}

.category-item.active {
    background-color: #4e73df;
    color: white !important;
}

.category-item.active i {
    color: white !important;
}

.table th {
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.85rem;
}

.btn-group-sm > .btn, .btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}
</style>
@endsection
