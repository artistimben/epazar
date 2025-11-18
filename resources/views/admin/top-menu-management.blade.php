@extends('layouts.admin')

@section('title', 'Üst Menü Yönetimi')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1"><i class="bi bi-grid-3x3-gap"></i> Üst Menü Yönetimi</h2>
            <p class="text-muted mb-0">Ana sayfanın üst kısmında görünecek menü öğelerini oluşturabilir, sıralayabilir ve özelleştirebilirsiniz.</p>
        </div>
        <button class="btn btn-primary" onclick="openAddModal()">
            <i class="bi bi-plus-circle me-2"></i>Yeni Menü Öğesi Ekle
        </button>
    </div>

    <!-- Info Alert -->
    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i>
        <strong>Bilgi:</strong> Ana sayfanın üst kısmında görünecek menü öğelerini oluşturabilir, sıralayabilir ve özelleştirebilirsiniz.
    </div>

    <!-- Menu Items Table -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-list me-2"></i> Mevcut Menü Öğeleri</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="60">Sıra</th>
                            <th width="80">İkon</th>
                            <th>Başlık</th>
                            <th>Kategori</th>
                            <th width="120">Etiket</th>
                            <th width="100" class="text-center">Durum</th>
                            <th width="120" class="text-center">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($menuItems as $item)
                        <tr>
                            <td><span class="badge bg-secondary">{{ $item->sort_order }}</span></td>
                            <td>
                                @if($item->icon_image)
                                <img src="{{ asset('storage/' . $item->icon_image) }}" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;" alt="{{ $item->title }}">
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
                                <span class="badge" style="background-color: {{ $item->badge_color ?? '#FF6A00' }}">{{ $item->badge_text }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="form-check form-switch d-inline-block">
                                    <input class="form-check-input" type="checkbox" {{ $item->is_active ? 'checked' : '' }} onchange="toggleStatus({{ $item->id }}, this)">
                                </div>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-info" onclick="editItem({{ $item->id }})">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteItem({{ $item->id }})">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-inbox display-4 text-muted"></i>
                                <p class="mt-3 text-muted">Henüz menü öğesi eklenmemiş.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal" id="menuModal" tabindex="-1" style="display: none; background: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-lg" style="margin-top: 100px;">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalTitle"><i class="bi bi-plus-circle me-2"></i>Yeni Menü Öğesi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="menuForm">
                @csrf
                <input type="hidden" id="itemId" name="id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select name="category_id" id="categoryId" class="form-select" required>
                                <option value="">Kategori Seçin</option>
                                    @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @if($category->children->count() > 0)
                                        @foreach($category->children as $child)
                                            <option value="{{ $child->id }}">-- {{ $child->name }}</option>
                                            @if($child->children->count() > 0)
                                                @foreach($child->children as $subChild)
                                                    <option value="{{ $subChild->id }}">---- {{ $subChild->name }}</option>
                                                @endforeach
                                            @endif
                                        @endforeach
                                    @endif
                                    @endforeach
                            </select>
                                </div>

                        <div class="col-md-8 mb-3">
                            <label class="form-label">Menü Başlığı <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="menuTitle" class="form-control" required>
                            </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Sıralama</label>
                            <input type="number" name="sort_order" id="sortOrder" class="form-control" value="0" min="0">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Bootstrap İkon (Opsiyonel)</label>
                            <input type="text" name="icon" id="menuIcon" class="form-control" placeholder="bi-bag-heart">
                            <small class="text-muted">Örn: bi-bag-heart, bi-cart, bi-gift</small>
                    </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">İkon Resmi (Opsiyonel)</label>
                            <input type="file" name="icon_image" id="iconImage" class="form-control" accept="image/*">
                            <div id="currentImagePreview" class="mt-2"></div>
                    </div>

                        <div class="col-md-8 mb-3">
                            <label class="form-label">Badge Metni (Opsiyonel)</label>
                            <input type="text" name="badge_text" id="badgeText" class="form-control" placeholder="Örn: Yeni, İndirim">
                    </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Badge Rengi</label>
                            <input type="color" name="badge_color" id="badgeColor" class="form-control form-control-color" value="#FF6A00">
                    </div>

                        <div class="col-md-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" id="isActive" checked>
                                <label class="form-check-label" for="isActive">Aktif</label>
                    </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-2"></i>Kaydet
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal" id="deleteModal" tabindex="-1" style="display: none; background: rgba(0,0,0,0.5);">
    <div class="modal-dialog" style="margin-top: 100px;">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="bi bi-exclamation-triangle me-2"></i>Silme Onayı</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Bu menü öğesini silmek istediğinizden emin misiniz?</p>
                <p class="text-danger mb-0"><strong>Bu işlem geri alınamaz!</strong></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Sil</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let currentDeleteId = null;

document.addEventListener('DOMContentLoaded', function() {
    // Form submit
    document.getElementById('menuForm').addEventListener('submit', function(e) {
        e.preventDefault();
        saveMenuItem();
    });

    // Delete confirm
    document.getElementById('confirmDelete').addEventListener('click', function() {
        if (currentDeleteId) {
            performDelete(currentDeleteId);
        }
    });

    // Close buttons
    document.querySelectorAll('[data-bs-dismiss="modal"]').forEach(btn => {
        btn.addEventListener('click', function() {
            closeModal(this.closest('.modal').id);
        });
    });

    // Close on backdrop click
    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal(this.id);
            }
        });
        });
    });

function openModal(modalId) {
    const modal = document.getElementById(modalId);
    modal.style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

function openAddModal() {
    document.getElementById('modalTitle').innerHTML = '<i class="bi bi-plus-circle me-2"></i>Yeni Menü Öğesi';
    document.getElementById('menuForm').reset();
    document.getElementById('itemId').value = '';
    document.getElementById('currentImagePreview').innerHTML = '';
    document.getElementById('isActive').checked = true;
    openModal('menuModal');
}

function editItem(id) {
    fetch(`/admin/top-menu/${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('modalTitle').innerHTML = '<i class="bi bi-pencil me-2"></i>Menü Öğesini Düzenle';
            document.getElementById('itemId').value = data.id;
            document.getElementById('categoryId').value = data.category_id;
            document.getElementById('menuTitle').value = data.title;
            document.getElementById('menuIcon').value = data.icon || '';
            document.getElementById('badgeText').value = data.badge_text || '';
            document.getElementById('badgeColor').value = data.badge_color || '#FF6A00';
            document.getElementById('sortOrder').value = data.sort_order;
            document.getElementById('isActive').checked = data.is_active;
            
            if (data.icon_image) {
                document.getElementById('currentImagePreview').innerHTML = `
                    <img src="/storage/${data.icon_image}" style="width: 50px; height: 50px; border-radius: 8px; object-fit: cover;" alt="Mevcut Resim">
                    <small class="d-block text-muted">Mevcut Resim</small>
                `;
            }
            
            openModal('menuModal');
        })
        .catch(error => {
            showAlert('Veri yüklenirken hata oluştu!', 'danger');
        });
}

function saveMenuItem() {
    const formData = new FormData(document.getElementById('menuForm'));
    const itemId = document.getElementById('itemId').value;
    const url = itemId ? `/admin/top-menu/${itemId}` : '/admin/top-menu';
    const method = 'POST';

    if (itemId) {
        formData.append('_method', 'PUT');
    }

    formData.set('is_active', document.getElementById('isActive').checked ? 1 : 0);

    fetch(url, {
        method: method,
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(data.message, 'success');
            closeModal('menuModal');
            setTimeout(() => location.reload(), 1000);
        } else {
            showAlert(data.message || 'Bir hata oluştu!', 'danger');
        }
    })
    .catch(error => {
        showAlert('Kayıt sırasında hata oluştu!', 'danger');
    });
}

function toggleStatus(id, checkbox) {
    fetch(`/admin/top-menu/${id}/toggle`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            _method: 'PUT',
            is_active: checkbox.checked
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(data.message, 'success');
        } else {
            checkbox.checked = !checkbox.checked;
            showAlert('Durum güncellenemedi!', 'danger');
        }
    })
    .catch(error => {
        checkbox.checked = !checkbox.checked;
        showAlert('Bir hata oluştu!', 'danger');
    });
}

function deleteItem(id) {
    currentDeleteId = id;
    openModal('deleteModal');
}

function performDelete(id) {
    fetch(`/admin/top-menu/${id}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ _method: 'DELETE' })
    })
    .then(response => response.json())
    .then(data => {
        closeModal('deleteModal');
        if (data.success) {
            showAlert(data.message, 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showAlert('Silme işlemi başarısız!', 'danger');
        }
    })
    .catch(error => {
        closeModal('deleteModal');
        showAlert('Bir hata oluştu!', 'danger');
    });
}

function showAlert(message, type) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 99999; min-width: 300px;';
    alertDiv.innerHTML = `
        <i class="bi bi-${type === 'success' ? 'check-circle' : 'exclamation-triangle'}-fill me-2"></i>${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}
</script>
@endsection
