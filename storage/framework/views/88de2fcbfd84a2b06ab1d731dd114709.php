

<?php $__env->startSection('title', 'Ürün Yönetimi'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">
        <i class="bi bi-box me-2"></i>Ürün Yönetimi
    </h2>
    <div>
        <a href="<?php echo e(route('vendor.products.create')); ?>" class="btn btn-primary me-2">
            <i class="bi bi-plus-circle me-1"></i>Yeni Ürün
        </a>
        <button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#importModal">
            <i class="bi bi-upload me-1"></i>Toplu Yükle
        </button>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo e(route('vendor.products')); ?>" class="row g-3">
            <div class="col-md-3">
                <label for="search" class="form-label">Ürün Ara</label>
                <input type="text" class="form-control" id="search" name="search" 
                       value="<?php echo e(request('search')); ?>" placeholder="Ürün adı, SKU...">
            </div>
            <div class="col-md-3">
                <label for="category" class="form-label">Kategori</label>
                <select class="form-select" id="category" name="category">
                    <option value="">Tüm Kategoriler</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($category->id); ?>" 
                                <?php echo e(request('category') == $category->id ? 'selected' : ''); ?>>
                            <?php echo e($category->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label">Durum</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Tümü</option>
                    <option value="active" <?php echo e(request('status') == 'active' ? 'selected' : ''); ?>>Aktif</option>
                    <option value="inactive" <?php echo e(request('status') == 'inactive' ? 'selected' : ''); ?>>Pasif</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="stock" class="form-label">Stok Durumu</label>
                <select class="form-select" id="stock" name="stock">
                    <option value="">Tümü</option>
                    <option value="in_stock" <?php echo e(request('stock') == 'in_stock' ? 'selected' : ''); ?>>Stokta</option>
                    <option value="out_of_stock" <?php echo e(request('stock') == 'out_of_stock' ? 'selected' : ''); ?>>Stokta Yok</option>
                    <option value="low_stock" <?php echo e(request('stock') == 'low_stock' ? 'selected' : ''); ?>>Az Stok</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i>
                    </button>
                    <a href="<?php echo e(route('vendor.products')); ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Products Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Ürünler (<?php echo e($products->total()); ?> ürün)</h5>
        <div class="btn-group" role="group">
            <input type="radio" class="btn-check" name="view" id="gridView" autocomplete="off">
            <label class="btn btn-outline-primary" for="gridView">
                <i class="bi bi-grid-3x3"></i>
            </label>
            <input type="radio" class="btn-check" name="view" id="listView" autocomplete="off" checked>
            <label class="btn btn-outline-primary" for="listView">
                <i class="bi bi-list"></i>
            </label>
        </div>
    </div>
    <div class="card-body p-0">
        <?php if($products->count() > 0): ?>
            <!-- Grid View -->
            <div id="gridViewContent" class="p-3 d-none">
                <div class="row g-3">
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card product-card h-100">
                            <div class="position-relative">
                                <img src="<?php echo e($product->main_image ?? 'https://via.placeholder.com/300x200?text=Ürün+Resmi'); ?>" 
                                     class="card-img-top" alt="<?php echo e($product->name); ?>" style="height: 200px; object-fit: cover;">
                                <div class="position-absolute top-0 end-0 m-2">
                                    <span class="badge <?php echo e($product->is_active ? 'bg-success' : 'bg-danger'); ?>">
                                        <?php echo e($product->is_active ? 'Aktif' : 'Pasif'); ?>

                                    </span>
                                </div>
                            </div>
                            <div class="card-body">
                                <h6 class="card-title"><?php echo e(Str::limit($product->name, 50)); ?></h6>
                                <p class="card-text text-muted small"><?php echo e(Str::limit($product->description, 80)); ?></p>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-bold text-primary"><?php echo e(number_format($product->price, 0, ',', '.')); ?> ₺</span>
                                    <small class="text-muted">Stok: <?php echo e($product->stock_quantity ?? 0); ?></small>
                                </div>
                                <div class="d-flex gap-1">
                                    <button onclick="openEditModal(<?php echo e($product->id); ?>)" 
                                       class="btn btn-outline-primary btn-sm flex-fill">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <a href="/urun/<?php echo e($product->slug); ?>" 
                                       class="btn btn-outline-secondary btn-sm flex-fill" target="_blank">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <button class="btn btn-outline-danger btn-sm" 
                                            onclick="deleteProduct(<?php echo e($product->id); ?>)">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <!-- List View -->
            <div id="listViewContent" class="">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="60">Resim</th>
                                <th>Ürün Adı</th>
                                <th>Kategori</th>
                                <th>Fiyat</th>
                                <th>Stok</th>
                                <th>Durum</th>
                                <th width="120">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>
                                    <img src="<?php echo e($product->main_image ?? 'https://via.placeholder.com/60x60?text=Resim'); ?>" 
                                         class="rounded" width="60" height="60" style="object-fit: cover;">
                                </td>
                                <td>
                                    <div>
                                        <strong><?php echo e($product->name); ?></strong>
                                        <br>
                                        <small class="text-muted"><?php echo e(Str::limit($product->description, 50)); ?></small>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">
                                        <?php echo e($product->category_name ?? 'Kategori Yok'); ?>

                                    </span>
                                </td>
                                <td class="fw-bold"><?php echo e(number_format($product->price, 0, ',', '.')); ?> ₺</td>
                                <td>
                                    <span class="<?php echo e(($product->stock_quantity ?? 0) > 10 ? 'text-success' : 'text-danger'); ?>">
                                        <?php echo e($product->stock_quantity ?? 0); ?>

                                    </span>
                                </td>
                                <td>
                                    <span class="badge <?php echo e($product->is_active ? 'bg-success' : 'bg-danger'); ?>">
                                        <?php echo e($product->is_active ? 'Aktif' : 'Pasif'); ?>

                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button onclick="openEditModal(<?php echo e($product->id); ?>)" 
                                           class="btn btn-outline-primary" title="Düzenle">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <a href="/urun/<?php echo e($product->slug); ?>" 
                                           class="btn btn-outline-secondary" title="Görüntüle" target="_blank">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <button class="btn btn-outline-danger" 
                                                onclick="deleteProduct(<?php echo e($product->id); ?>)" title="Sil">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="card-footer">
                <?php echo e($products->links()); ?>

            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-box text-muted" style="font-size: 4rem;"></i>
                <h4 class="mt-3 text-muted">Henüz ürün bulunmuyor</h4>
                <p class="text-muted">İlk ürününüzü ekleyerek başlayın.</p>
                <a href="<?php echo e(route('vendor.products.create')); ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>İlk Ürününüzü Ekleyin
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ürünleri Toplu Yükle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Excel dosyası ile ürünlerinizi toplu olarak yükleyebilirsiniz.</p>
                <div class="mb-3">
                    <label for="importFile" class="form-label">Excel Dosyası</label>
                    <input type="file" class="form-control" id="importFile" accept=".xlsx,.xls">
                </div>
                <div class="alert alert-info">
                    <small>
                        <i class="bi bi-info-circle me-1"></i>
                        Desteklenen formatlar: .xlsx, .xls<br>
                        Maksimum dosya boyutu: 10MB
                    </small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                <button type="button" class="btn btn-primary">Yükle</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Product Modal -->
<div class="modal fade" id="editProductModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-pencil me-2"></i>Ürün Düzenle
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="editProductModalBody">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Yükleniyor...</span>
                    </div>
                    <p class="mt-3">Ürün bilgileri yükleniyor...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>İptal
                </button>
                <button type="button" class="btn btn-primary" onclick="saveProductChanges()">
                    <i class="bi bi-check-circle me-1"></i>Değişiklikleri Kaydet
                </button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
// View toggle functionality
document.addEventListener('DOMContentLoaded', function() {
    const gridView = document.getElementById('gridView');
    const listView = document.getElementById('listView');
    const gridContent = document.getElementById('gridViewContent');
    const listContent = document.getElementById('listViewContent');

    gridView.addEventListener('change', function() {
        if (this.checked) {
            gridContent.classList.remove('d-none');
            listContent.classList.add('d-none');
        }
    });

    listView.addEventListener('change', function() {
        if (this.checked) {
            listContent.classList.remove('d-none');
            gridContent.classList.add('d-none');
        }
    });
});

let currentProductId = null;

// Modal açma fonksiyonu
function openEditModal(productId) {
    currentProductId = productId;
    const modal = new bootstrap.Modal(document.getElementById('editProductModal'));
    const modalBody = document.getElementById('editProductModalBody');
    
    // Yükleniyor göster
    modalBody.innerHTML = `
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Yükleniyor...</span>
            </div>
            <p class="mt-3">Ürün bilgileri yükleniyor...</p>
        </div>
    `;
    
    modal.show();
    
    // CSRF token'ı al
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                     document.querySelector('input[name="_token"]')?.value ||
                     '<?php echo e(csrf_token()); ?>';
    
    // AJAX ile ürün bilgilerini yükle
    fetch(`/satici/products/${productId}/edit`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        console.log('Product main_image:', data.product?.main_image);
        console.log('Gallery data:', data.gallery);
        if (data.success) {
            // Gallery'nin array olduğundan emin ol
            const gallery = Array.isArray(data.gallery) ? data.gallery : [];
            console.log('Final gallery array:', gallery);
            renderEditForm(data.product, data.categories, gallery);
        } else {
            modalBody.innerHTML = `
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle me-2"></i>Hata: ${data.message || 'Ürün bilgileri yüklenemedi'}
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        modalBody.innerHTML = `
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle me-2"></i>Ürün bilgileri yüklenirken bir hata oluştu: ${error.message}
            </div>
        `;
    });
}

         // Form render fonksiyonu
         function renderEditForm(product, categories, gallery = []) {
    const modalBody = document.getElementById('editProductModalBody');
    
    // Gallery'nin array olduğundan emin ol
    if (!Array.isArray(gallery)) {
        gallery = [];
    }
    
    let categoryOptions = '<option value="">Kategori Seçin</option>';
    categories.forEach(cat => {
        categoryOptions += `<option value="${cat.id}" ${cat.id == product.category_id ? 'selected' : ''}>${cat.name}</option>`;
    });
    
    modalBody.innerHTML = `
        <form id="editProductForm">
            <!-- Temel Bilgiler -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="border-bottom pb-2 mb-3">Temel Bilgiler</h5>
                </div>
                <div class="col-md-6">
                    <label for="edit_name" class="form-label">Ürün Adı <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="edit_name" name="name" value="${product.name || ''}" required>
                </div>
                <div class="col-md-6">
                    <label for="edit_category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                    <select class="form-select" id="edit_category_id" name="category_id" required>
                        ${categoryOptions}
                    </select>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="edit_sku" class="form-label">SKU</label>
                    <input type="text" class="form-control" id="edit_sku" name="sku" value="${product.sku || ''}">
                </div>
                <div class="col-md-6">
                    <label for="edit_barcode" class="form-label">Barkod</label>
                    <input type="text" class="form-control" id="edit_barcode" name="barcode" value="${product.barcode || ''}">
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="edit_short_description" class="form-label">Kısa Açıklama <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="edit_short_description" name="short_description" rows="3" required>${product.short_description || ''}</textarea>
                </div>
                <div class="col-md-6">
                    <label for="edit_long_description" class="form-label">Detaylı Açıklama <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="edit_long_description" name="long_description" rows="3" required>${product.description || ''}</textarea>
                </div>
            </div>

            <!-- Fiyat Bilgileri -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="border-bottom pb-2 mb-3">Fiyat Bilgileri</h5>
                </div>
                <div class="col-md-4">
                    <label for="edit_price" class="form-label">Satış Fiyatı (₺) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" class="form-control" id="edit_price" name="price" value="${product.price || ''}" required>
                </div>
                <div class="col-md-4">
                    <label for="edit_compare_price" class="form-label">Karşılaştırma Fiyatı (₺)</label>
                    <input type="number" step="0.01" class="form-control" id="edit_compare_price" name="compare_price" value="${product.compare_price || ''}">
                </div>
                <div class="col-md-4">
                    <label for="edit_cost_price" class="form-label">Maliyet Fiyatı (₺)</label>
                    <input type="number" step="0.01" class="form-control" id="edit_cost_price" name="cost_price" value="${product.cost_price || ''}">
                </div>
            </div>

            <!-- Stok Bilgileri -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="border-bottom pb-2 mb-3">Stok Bilgileri</h5>
                </div>
                <div class="col-md-4">
                    <label for="edit_stock_quantity" class="form-label">Stok Miktarı</label>
                    <input type="number" class="form-control" id="edit_stock_quantity" name="stock_quantity" value="${product.stock_quantity || 0}">
                </div>
                <div class="col-md-4">
                    <label for="edit_min_stock_level" class="form-label">Minimum Stok Seviyesi</label>
                    <input type="number" class="form-control" id="edit_min_stock_level" name="min_stock_level" value="${product.min_stock_level || 0}">
                </div>
                <div class="col-md-4">
                    <label for="edit_weight" class="form-label">Ağırlık (kg)</label>
                    <input type="number" step="0.01" class="form-control" id="edit_weight" name="weight" value="${product.weight || ''}">
                </div>
            </div>

            <!-- Resimler -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="border-bottom pb-2 mb-3">Resimler</h5>
                </div>
                
                <!-- Mevcut Resimler -->
                <div class="col-12 mb-3">
                    <label class="form-label">Mevcut Resimler</label>
                    <div class="row" id="existingImages">
                        ${Array.isArray(gallery) && gallery.length > 0 ? gallery.map((image, index) => {
                            // Resim yolunu düzelt
                            let imageUrl = image;
                            console.log('Processing image:', image, 'index:', index);
                            
                            if (image.startsWith('http')) {
                                // URL resimler
                                imageUrl = image;
                                console.log('URL image:', imageUrl);
                            } else if (image.startsWith('/')) {
                                // Zaten tam yol
                                imageUrl = image;
                                console.log('Full path image:', imageUrl);
                            } else if (image.startsWith('images/')) {
                                // Storage resimler
                                imageUrl = '/' + image;
                                console.log('Storage image:', imageUrl);
                            } else {
                                // Diğer durumlar için storage'a ekle
                                imageUrl = '/storage/' + image;
                                console.log('Default storage image:', imageUrl);
                            }
                            
                            return `
                            <div class="col-md-3 mb-2">
                                <div class="position-relative">
                                    <img src="${imageUrl}" 
                                         class="img-thumbnail" style="max-height: 120px; width: 100%; object-fit: cover;" 
                                         alt="Ürün Resmi ${index + 1}"
                                         onerror="this.src='https://via.placeholder.com/120x120?text=Resim+Yok'">
                                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1" 
                                            onclick="removeImage('${image}', ${index})" title="Resmi Sil">
                                        <i class="bi bi-x"></i>
                                    </button>
                                    ${index === 0 ? '<span class="badge bg-primary position-absolute bottom-0 start-0 m-1">Ana Resim</span>' : ''}
                                </div>
                            </div>
                            `;
                        }).join('') : '<div class="col-12"><p class="text-muted">Henüz resim yüklenmemiş.</p></div>'}
                    </div>
                </div>
                
                <!-- Yeni Resim Yükleme -->
                <div class="col-12">
                    <label for="edit_images" class="form-label">Yeni Resimler Yükle</label>
                    <input type="file" class="form-control" id="edit_images" name="images[]" accept="image/*" multiple>
                    <small class="form-text text-muted">Birden fazla resim seçebilirsiniz. Yeni resimler mevcut resimlere eklenecektir.</small>
                </div>
            </div>

            <!-- Durum Ayarları -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="border-bottom pb-2 mb-3">Durum Ayarları</h5>
                </div>
                <div class="col-md-6">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="edit_is_active" name="is_active" value="1" ${product.is_active ? 'checked' : ''}>
                        <label class="form-check-label" for="edit_is_active">
                            Ürün Aktif
                        </label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="edit_is_featured" name="is_featured" value="1" ${product.is_featured ? 'checked' : ''}>
                        <label class="form-check-label" for="edit_is_featured">
                            Öne Çıkan Ürün
                        </label>
                    </div>
                </div>
            </div>
        </form>
    `;
}

// Değişiklikleri kaydet
function saveProductChanges() {
    if (!currentProductId) return;
    
    const form = document.getElementById('editProductForm');
    const formData = new FormData(form);
    
    // Checkbox değerlerini kontrol et
    if (!document.getElementById('edit_is_active').checked) {
        formData.set('is_active', '0');
    }
    if (!document.getElementById('edit_is_featured').checked) {
        formData.set('is_featured', '0');
    }
    
    // CSRF token ekle
    formData.append('_method', 'PUT');
    
    // Kaydet butonunu devre dışı bırak
    const saveBtn = event.target;
    saveBtn.disabled = true;
    saveBtn.innerHTML = '<i class="spinner-border spinner-border-sm me-1"></i>Kaydediliyor...';
    
    // CSRF token'ı al
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                     document.querySelector('input[name="_token"]')?.value ||
                     '<?php echo e(csrf_token()); ?>';
    
    fetch(`/satici/products/${currentProductId}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Modal'ı kapat
            const modal = bootstrap.Modal.getInstance(document.getElementById('editProductModal'));
            modal.hide();
            
            // Sayfayı yenile
            location.reload();
        } else {
            alert('Hata: ' + (data.message || 'Ürün güncellenirken bir hata oluştu'));
            saveBtn.disabled = false;
            saveBtn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Değişiklikleri Kaydet';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Ürün güncellenirken bir hata oluştu');
        saveBtn.disabled = false;
        saveBtn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Değişiklikleri Kaydet';
    });
}

         // Resim silme fonksiyonu
         function removeImage(imagePath, index) {
             if (confirm('Bu resmi silmek istediğinizden emin misiniz?')) {
                 fetch(`/satici/products/${currentProductId}/remove-image`, {
                     method: 'POST',
                     headers: {
                         'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                         'Content-Type': 'application/json',
                     },
                     body: JSON.stringify({
                         image_path: imagePath,
                         image_index: index
                     })
                 })
                 .then(response => response.json())
                 .then(data => {
                     if (data.success) {
                         // Resmi DOM'dan kaldır
                         const imageElement = document.querySelector(`img[src="${imagePath.startsWith('/') ? imagePath : '/' + imagePath}"]`);
                         if (imageElement) {
                             imageElement.closest('.col-md-3').remove();
                         }
                         
                         // Eğer hiç resim kalmadıysa mesaj göster
                         const existingImages = document.getElementById('existingImages');
                         if (existingImages.children.length === 0) {
                             existingImages.innerHTML = '<div class="col-12"><p class="text-muted">Henüz resim yüklenmemiş.</p></div>';
                         }
                     } else {
                         alert('Hata: ' + data.message);
                     }
                 })
                 .catch(error => {
                     console.error('Error:', error);
                     alert('Resim silinirken bir hata oluştu');
                 });
             }
         }

         function deleteProduct(productId) {
    if (confirm('Bu ürünü silmek istediğinizden emin misiniz?')) {
        fetch(`/satici/products/${productId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Hata: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Bir hata oluştu');
        });
    }
}
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('vendor.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ticaret\resources\views/vendor/products/index.blade.php ENDPATH**/ ?>