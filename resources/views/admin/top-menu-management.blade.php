@extends('layouts.admin')

@section('title', 'Üst Menü Yönetimi')

@section('styles')
<style>
/* Category Tree Dropdown Styles */
.category-tree-dropdown {
    position: relative;
    width: 100%;
}

.category-selected-display {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 0.75rem;
    border: 1px solid #ced4da;
    border-radius: 0.375rem;
    background: white;
    cursor: pointer;
    transition: all 0.2s;
}

.category-selected-display:hover {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

.category-selected-display .placeholder-text {
    color: #6c757d;
}

.category-selected-display .selected-text {
    color: #212529;
    font-weight: 500;
}

.category-tree-menu {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    margin-top: 4px;
    background: white;
    border: 1px solid #ced4da;
    border-radius: 0.375rem;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    max-height: 400px;
    overflow: hidden;
    z-index: 1050;
    display: none;
}

.category-tree-menu.active {
    display: block;
}

.tree-search {
    padding: 0.75rem;
    border-bottom: 1px solid #dee2e6;
    background: #f8f9fa;
}

.tree-search input {
    width: 100%;
}

.tree-items {
    max-height: 320px;
    overflow-y: auto;
    padding: 0.5rem 0;
}

.tree-item {
    user-select: none;
}

.tree-item-content {
    display: flex;
    align-items: center;
    padding: 0.5rem 0.75rem;
    cursor: pointer;
    transition: background 0.2s;
}

.tree-item-content:hover {
    background: #f8f9fa;
}

.tree-item.selected .tree-item-content {
    background: #e7f1ff;
    color: #0d6efd;
    font-weight: 500;
}

.tree-toggle {
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 0.5rem;
    cursor: pointer;
    transition: transform 0.2s;
}

.tree-toggle i {
    font-size: 14px;
}

.tree-toggle.expanded i {
    transform: rotate(90deg);
}

.tree-toggle-placeholder {
    width: 20px;
    height: 20px;
    display: inline-block;
    margin-right: 0.5rem;
}

.tree-item-label {
    flex: 1;
    display: flex;
    align-items: center;
}

.tree-children {
    overflow: hidden;
    transition: all 0.3s ease;
}

.tree-children.show {
    display: block !important;
}

.badge-sm {
    font-size: 0.7rem;
    padding: 0.2em 0.4em;
}

/* Scrollbar styling */
.tree-items::-webkit-scrollbar {
    width: 8px;
}

.tree-items::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.tree-items::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 4px;
}

.tree-items::-webkit-scrollbar-thumb:hover {
    background: #555;
}
</style>
@endsection

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2><i class="bi bi-ui-radios-grid me-2"></i>Üst Menü Yönetimi</h2>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMenuItemModal">
                    <i class="bi bi-plus-circle me-1"></i>Yeni Menü Öğesi Ekle
                </button>
            </div>
        </div>
    </div>

    <!-- Açıklama -->
    <div class="alert alert-info" role="alert">
        <i class="bi bi-info-circle me-2"></i>
        <strong>Bilgi:</strong> Ana sayfanın üst kısmında görünecek menü öğelerini buradan yönetebilirsiniz. 
        Kategorilerden seçim yaparak özel menü öğeleri oluşturabilir, sıralayabilir ve özelleştirebilirsiniz.
    </div>

    <!-- Menü Öğeleri Listesi -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-list-ul me-2"></i>Mevcut Menü Öğeleri</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="menuItemsTable">
                    <thead class="table-light">
                        <tr>
                            <th width="50">Sıra</th>
                            <th width="80">İkon</th>
                            <th>Başlık</th>
                            <th>Kategori</th>
                            <th>Etiket</th>
                            <th width="100">Durum</th>
                            <th width="150">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($menuItems as $item)
                        <tr data-menu-id="{{ $item->id }}">
                            <td>
                                <span class="badge bg-secondary">{{ $item->sort_order }}</span>
                            </td>
                            <td>
                                @if($item->icon_image)
                                <div style="width: 50px; height: 50px; border-radius: 50%; overflow: hidden; border: 2px solid #e0e0e0;">
                                    <img src="{{ asset('storage/' . $item->icon_image) }}" style="width: 100%; height: 100%; object-fit: cover;" alt="{{ $item->title }}">
                                </div>
                                @elseif($item->icon)
                                <div style="width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, #8B5CF6, #EC4899); display: flex; align-items: center; justify-content: center; color: white; font-size: 20px;">
                                    <i class="bi {{ $item->icon }}"></i>
                                </div>
                                @endif
                            </td>
                            <td><strong>{{ $item->title }}</strong></td>
                            <td>
                                @if($item->category)
                                <span class="badge bg-info">{{ $item->category->name }}</span>
                                @endif
                            </td>
                            <td>
                                @if($item->badge_text)
                                <span class="badge" style="background-color: {{ $item->badge_color ?? '#FF6A00' }}">
                                    {{ $item->badge_text }}
                                </span>
                                @endif
                            </td>
                            <td>
                                <div class="form-check form-switch">
                                    <input class="form-check-input status-toggle" type="checkbox" 
                                           data-id="{{ $item->id }}" 
                                           {{ $item->is_active ? 'checked' : '' }}>
                                </div>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-info edit-btn" data-id="{{ $item->id }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-danger delete-btn" data-id="{{ $item->id }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox display-4"></i>
                                <p class="mt-2">Henüz menü öğesi eklenmemiş. Yukarıdaki butonu kullanarak yeni menü öğesi ekleyebilirsiniz.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Menu Item Modal -->
<div class="modal fade" id="addMenuItemModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Yeni Menü Öğesi Ekle</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="addMenuItemForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <div class="category-tree-dropdown">
                            <input type="hidden" name="category_id" id="addCategoryId" required>
                            <div class="category-selected-display" id="addCategoryDisplay">
                                <span class="placeholder-text">Kategori Seçin (Ağaç Yapısında)</span>
                                <i class="bi bi-chevron-down"></i>
                            </div>
                            <div class="category-tree-menu" id="addCategoryTree">
                                <div class="tree-search">
                                    <input type="text" class="form-control form-control-sm" placeholder="Kategori ara..." id="addTreeSearch">
                                </div>
                                <div class="tree-items">
                                    @foreach($categories as $category)
                                        @include('admin.partials.category-tree-item', [
                                            'category' => $category, 
                                            'level' => 0,
                                            'targetPrefix' => 'add'
                                        ])
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Menü Başlığı</label>
                        <input type="text" name="title" class="form-control" placeholder="Örn: Yemek" required>
                        <small class="text-muted">Boş bırakırsanız kategori adı kullanılır</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">İkon (Bootstrap Icons)</label>
                        <input type="text" name="icon" id="addIcon" class="form-control" placeholder="Örn: bi-egg-fried">
                        <small class="text-muted">
                            <a href="https://icons.getbootstrap.com/" target="_blank">Bootstrap Icons</a> sayfasından seçin
                        </small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">İkon Resmi (Alternatif)</label>
                        <input type="file" name="icon_image" id="addIconImage" class="form-control" accept="image/*">
                        <small class="text-muted">Resim yüklerseniz, Bootstrap ikon yerine bu resim gösterilir</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Etiket Metni</label>
                        <input type="text" name="badge_text" class="form-control" placeholder="Örn: Yeni, İndirim">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Etiket Rengi</label>
                        <input type="color" name="badge_color" class="form-control form-control-color" value="#FF6A00">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sıra</label>
                        <input type="number" name="sort_order" class="form-control" value="0" min="0">
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="addIsActive" checked>
                            <label class="form-check-label" for="addIsActive">
                                Aktif
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>Kaydet
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Menu Item Modal -->
<div class="modal fade" id="editMenuItemModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>Menü Öğesini Düzenle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editMenuItemForm">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" id="editMenuItemId">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <div class="category-tree-dropdown">
                            <input type="hidden" name="category_id" id="editCategoryId" required>
                            <div class="category-selected-display" id="editCategoryDisplay">
                                <span class="placeholder-text">Kategori Seçin (Ağaç Yapısında)</span>
                                <i class="bi bi-chevron-down"></i>
                            </div>
                            <div class="category-tree-menu" id="editCategoryTree">
                                <div class="tree-search">
                                    <input type="text" class="form-control form-control-sm" placeholder="Kategori ara..." id="editTreeSearch">
                                </div>
                                <div class="tree-items">
                                    @foreach($categories as $category)
                                        @include('admin.partials.category-tree-item', [
                                            'category' => $category, 
                                            'level' => 0,
                                            'targetPrefix' => 'edit'
                                        ])
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Menü Başlığı</label>
                        <input type="text" name="title" id="editTitle" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">İkon (Bootstrap Icons)</label>
                        <input type="text" name="icon" id="editIcon" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">İkon Resmi (Alternatif)</label>
                        <input type="file" name="icon_image" id="editIconImage" class="form-control" accept="image/*">
                        <small class="text-muted">Resim yüklerseniz, Bootstrap ikon yerine bu resim gösterilir</small>
                        <div id="currentIconImage" class="mt-2"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Etiket Metni</label>
                        <input type="text" name="badge_text" id="editBadgeText" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Etiket Rengi</label>
                        <input type="color" name="badge_color" id="editBadgeColor" class="form-control form-control-color">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sıra</label>
                        <input type="number" name="sort_order" id="editSortOrder" class="form-control" min="0">
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="editIsActive">
                            <label class="form-check-label" for="editIsActive">
                                Aktif
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-save me-1"></i>Güncelle
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="bi bi-exclamation-triangle me-2"></i>Silme Onayı</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Bu menü öğesini silmek istediğinizden emin misiniz?</p>
                <p class="text-danger"><strong>Bu işlem geri alınamaz!</strong></p>
                <input type="hidden" id="deleteMenuItemId">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                    <i class="bi bi-trash me-1"></i>Sil
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // ===============================================
    // Category Tree Dropdown Functionality
    // ===============================================
    
    function initCategoryTreeDropdown(prefix) {
        const display = $(`#${prefix}CategoryDisplay`);
        const menu = $(`#${prefix}CategoryTree`);
        const hiddenInput = $(`#${prefix}CategoryId`);
        const searchInput = $(`#${prefix}TreeSearch`);
        
        // Toggle dropdown
        display.on('click', function(e) {
            e.stopPropagation();
            menu.toggleClass('active');
            
            // Close other dropdowns
            $('.category-tree-menu').not(menu).removeClass('active');
        });
        
        // Tree toggle (expand/collapse)
        menu.on('click', '.tree-toggle', function(e) {
            e.stopPropagation();
            const toggle = $(this);
            const treeItem = toggle.closest('.tree-item');
            const children = treeItem.children('.tree-children');
            
            if (children.length) {
                children.slideToggle(200);
                toggle.toggleClass('expanded');
            }
        });
        
        // Category selection
        menu.on('click', '.tree-item-label', function(e) {
            e.stopPropagation();
            const label = $(this);
            const categoryId = label.data('category-id');
            const categoryName = label.data('category-name');
            
            // Update hidden input
            hiddenInput.val(categoryId);
            
            // Update display
            display.find('.placeholder-text, .selected-text').remove();
            display.prepend(`<span class="selected-text">${categoryName}</span>`);
            
            // Update selection state
            menu.find('.tree-item').removeClass('selected');
            label.closest('.tree-item').addClass('selected');
            
            // Close dropdown
            menu.removeClass('active');
        });
        
        // Search functionality
        searchInput.on('input', function() {
            const searchTerm = $(this).val().toLowerCase();
            
            menu.find('.tree-item').each(function() {
                const item = $(this);
                const categoryName = item.data('category-name').toLowerCase();
                
                if (categoryName.includes(searchTerm)) {
                    item.show();
                    // Show all parents
                    item.parents('.tree-item').show();
                    item.parents('.tree-children').show();
                } else {
                    // Check if any children match
                    const hasMatchingChild = item.find('.tree-item:visible').length > 0;
                    if (!hasMatchingChild) {
                        item.hide();
                    }
                }
            });
        });
    }
    
    // Initialize both dropdowns
    initCategoryTreeDropdown('add');
    initCategoryTreeDropdown('edit');
    
    // Close dropdowns when clicking outside
    $(document).on('click', function() {
        $('.category-tree-menu').removeClass('active');
    });
    
    // Prevent closing when clicking inside menu
    $('.category-tree-menu').on('click', function(e) {
        e.stopPropagation();
    });
    
    // Reset category selection when modal closes
    $('#addMenuItemModal').on('hidden.bs.modal', function() {
        $('#addCategoryId').val('');
        $('#addCategoryDisplay .selected-text').remove();
        $('#addCategoryDisplay').prepend('<span class="placeholder-text">Kategori Seçin (Ağaç Yapısında)</span>');
        $('#addCategoryTree .tree-item').removeClass('selected');
        $('#addTreeSearch').val('');
        $('#addCategoryTree .tree-item').show();
    });
    
    $('#editMenuItemModal').on('hidden.bs.modal', function() {
        $('#editTreeSearch').val('');
        $('#editCategoryTree .tree-item').show();
    });
    
    // ===============================================
    // Original Form Handlers
    // ===============================================
    
    // Add Menu Item
    $('#addMenuItemForm').on('submit', function(e) {
        e.preventDefault();
        
        // FormData kullanarak dosya ve form verilerini birlikte gönder
        var formData = new FormData(this);
        
        // Checkbox değerini düzelt
        formData.set('is_active', $('#addIsActive').is(':checked') ? 1 : 0);
        
        $.ajax({
            url: '{{ route("admin.top-menu.store") }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('#addMenuItemModal').modal('hide');
                
                // Başarı bildirimi göster
                const alertDiv = $('<div class="alert alert-success alert-dismissible fade show position-fixed" style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;" role="alert">' +
                    '<i class="bi bi-check-circle-fill me-2"></i>' + (response.message || 'Menü öğesi başarıyla eklendi!') +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                    '</div>');
                $('body').append(alertDiv);
                
                setTimeout(function() {
                    location.reload();
                }, 1500);
            },
            error: function(xhr) {
                let errorMsg = 'Bir hata oluştu';
                if (xhr.responseJSON?.message) {
                    errorMsg = xhr.responseJSON.message;
                } else if (xhr.responseJSON?.errors) {
                    errorMsg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                }
                
                const alertDiv = $('<div class="alert alert-danger alert-dismissible fade show position-fixed" style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;" role="alert">' +
                    '<i class="bi bi-exclamation-triangle-fill me-2"></i>' + errorMsg +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                    '</div>');
                $('body').append(alertDiv);
                
                setTimeout(function() {
                    alertDiv.fadeOut(function() { $(this).remove(); });
                }, 5000);
            }
        });
    });

    // Edit Menu Item - Load Data
    $('.edit-btn').on('click', function() {
        const id = $(this).data('id');
        
        $.ajax({
            url: `/admin/top-menu/${id}`,
            method: 'GET',
            success: function(data) {
                $('#editMenuItemId').val(data.id);
                $('#editCategoryId').val(data.category_id);
                $('#editTitle').val(data.title);
                $('#editIcon').val(data.icon);
                $('#editBadgeText').val(data.badge_text);
                $('#editBadgeColor').val(data.badge_color || '#FF6A00');
                $('#editSortOrder').val(data.sort_order);
                $('#editIsActive').prop('checked', data.is_active);
                
                // Mevcut resmi göster
                if (data.icon_image) {
                    $('#currentIconImage').html(`
                        <div class="d-flex align-items-center gap-2">
                            <img src="/storage/${data.icon_image}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;" alt="Mevcut İkon">
                            <span class="text-muted">Mevcut Resim</span>
                        </div>
                    `);
                } else {
                    $('#currentIconImage').html('');
                }
                
                // Update category tree dropdown display
                if (data.category) {
                    const display = $('#editCategoryDisplay');
                    display.find('.placeholder-text, .selected-text').remove();
                    display.prepend(`<span class="selected-text">${data.category.name}</span>`);
                    
                    // Highlight selected category in tree
                    $('#editCategoryTree .tree-item').removeClass('selected');
                    $(`#editCategoryTree .tree-item[data-category-id="${data.category_id}"]`).addClass('selected');
                }
                
                $('#editMenuItemModal').modal('show');
            },
            error: function(xhr) {
                const alertDiv = $('<div class="alert alert-danger alert-dismissible fade show position-fixed" style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;" role="alert">' +
                    '<i class="bi bi-exclamation-triangle-fill me-2"></i>Veri yüklenirken hata oluştu!' +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                    '</div>');
                $('body').append(alertDiv);
                
                setTimeout(function() {
                    alertDiv.fadeOut(function() { $(this).remove(); });
                }, 4000);
            }
        });
    });

    // Update Menu Item
    $('#editMenuItemForm').on('submit', function(e) {
        e.preventDefault();
        const id = $('#editMenuItemId').val();
        
        // FormData kullanarak dosya ve form verilerini birlikte gönder
        var formData = new FormData(this);
        
        // PUT method için Laravel'e bildir
        formData.append('_method', 'PUT');
        
        // Checkbox değerini düzelt
        formData.set('is_active', $('#editIsActive').is(':checked') ? 1 : 0);
        
        $.ajax({
            url: `/admin/top-menu/${id}`,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('#editMenuItemModal').modal('hide');
                
                // Başarı bildirimi göster
                const alertDiv = $('<div class="alert alert-success alert-dismissible fade show position-fixed" style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;" role="alert">' +
                    '<i class="bi bi-check-circle-fill me-2"></i>' + (response.message || 'Menü öğesi başarıyla güncellendi!') +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                    '</div>');
                $('body').append(alertDiv);
                
                setTimeout(function() {
                    location.reload();
                }, 1500);
            },
            error: function(xhr) {
                let errorMsg = 'Bir hata oluştu';
                if (xhr.responseJSON?.message) {
                    errorMsg = xhr.responseJSON.message;
                } else if (xhr.responseJSON?.errors) {
                    errorMsg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                }
                
                const alertDiv = $('<div class="alert alert-danger alert-dismissible fade show position-fixed" style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;" role="alert">' +
                    '<i class="bi bi-exclamation-triangle-fill me-2"></i>' + errorMsg +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                    '</div>');
                $('body').append(alertDiv);
                
                setTimeout(function() {
                    alertDiv.fadeOut(function() { $(this).remove(); });
                }, 5000);
            }
        });
    });

    // Toggle Status
    $('.status-toggle').on('change', function() {
        const id = $(this).data('id');
        const isActive = $(this).is(':checked');
        const toggle = $(this);
        
        $.ajax({
            url: `/admin/top-menu/${id}/toggle`,
            method: 'PUT',
            data: {
                _token: '{{ csrf_token() }}',
                is_active: isActive
            },
            success: function(response) {
                // Başarılı bildirim göster
                const alertDiv = $('<div class="alert alert-success alert-dismissible fade show position-fixed" style="top: 20px; right: 20px; z-index: 9999;" role="alert">' +
                    '<i class="bi bi-check-circle me-2"></i>' + response.message +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                    '</div>');
                $('body').append(alertDiv);
                setTimeout(function() {
                    alertDiv.fadeOut(function() {
                        $(this).remove();
                    });
                }, 3000);
            },
            error: function(xhr) {
                const alertDiv = $('<div class="alert alert-danger alert-dismissible fade show position-fixed" style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;" role="alert">' +
                    '<i class="bi bi-exclamation-triangle-fill me-2"></i>Durum güncellenirken hata oluştu!' +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                    '</div>');
                $('body').append(alertDiv);
                
                setTimeout(function() {
                    alertDiv.fadeOut(function() { $(this).remove(); });
                }, 4000);
                
                // Revert checkbox
                toggle.prop('checked', !isActive);
            }
        });
    });

    // Delete Menu Item
    $('.delete-btn').on('click', function() {
        const id = $(this).data('id');
        $('#deleteMenuItemId').val(id);
        $('#deleteConfirmModal').modal('show');
    });

    $('#confirmDeleteBtn').on('click', function() {
        const id = $('#deleteMenuItemId').val();
        
        $.ajax({
            url: `/admin/top-menu/${id}`,
            method: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                $('#deleteConfirmModal').modal('hide');
                
                // Başarı bildirimi göster
                const alertDiv = $('<div class="alert alert-success alert-dismissible fade show position-fixed" style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;" role="alert">' +
                    '<i class="bi bi-check-circle-fill me-2"></i>' + (response.message || 'Menü öğesi başarıyla silindi!') +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                    '</div>');
                $('body').append(alertDiv);
                
                setTimeout(function() {
                    location.reload();
                }, 1500);
            },
            error: function(xhr) {
                $('#deleteConfirmModal').modal('hide');
                
                const alertDiv = $('<div class="alert alert-danger alert-dismissible fade show position-fixed" style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;" role="alert">' +
                    '<i class="bi bi-exclamation-triangle-fill me-2"></i>Silme işlemi başarısız oldu!' +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                    '</div>');
                $('body').append(alertDiv);
                
                setTimeout(function() {
                    alertDiv.fadeOut(function() { $(this).remove(); });
                }, 4000);
            }
        });
    });
});
</script>
@endsection


