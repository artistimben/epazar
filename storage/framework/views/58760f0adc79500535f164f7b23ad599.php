

<?php $__env->startSection('title', 'Kategori Yönetimi'); ?>

<?php $__env->startSection('content'); ?>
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
            <button class="btn btn-warning" onclick="testEditCategory()">
                <i class="bi bi-bug"></i> Test Edit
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
                            <h3 class="mb-0"><?php echo e($stats['total']); ?></h3>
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
                            <h3 class="mb-0"><?php echo e($stats['active']); ?></h3>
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
                            <h3 class="mb-0"><?php echo e($stats['main']); ?></h3>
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
                            <h3 class="mb-0"><?php echo e($stats['inactive']); ?></h3>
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
                <?php $__currentLoopData = $categoriesTree; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="category-item mb-2" data-id="<?php echo e($category->id); ?>">
                        <!-- Ana Kategori -->
                        <div class="category-card p-3 border rounded cursor-pointer" onclick="selectCategory(<?php echo e($category->id); ?>)">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <?php if($category->children && $category->children->count() > 0): ?>
                                        <button class="btn btn-sm btn-outline-secondary me-2" onclick="event.stopPropagation(); toggleArrow(<?php echo e($category->id); ?>)">
                                            <i class="bi bi-chevron-right" id="arrow-<?php echo e($category->id); ?>"></i>
                                        </button>
                                    <?php else: ?>
                                        <div class="me-4"></div>
                                <?php endif; ?>
                                    <div style="width: 48px; height: 48px; border-radius: 8px; overflow: hidden; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, <?php echo e('#' . substr(md5($category->name), 0, 6)); ?>, <?php echo e('#' . substr(md5($category->name . 'dark'), 0, 6)); ?>); flex-shrink: 0; margin-right: 12px;">
                                        <?php if($category->image && file_exists(public_path('storage/categories/' . $category->image))): ?>
                                            <img src="<?php echo e($category->image_url); ?>" alt="<?php echo e($category->name); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                        <?php else: ?>
                                            <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($category->name)); ?>&size=128&background=<?php echo e(substr(md5($category->name), 0, 6)); ?>&color=fff&bold=true&format=svg" alt="<?php echo e($category->name); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <h6 class="mb-1"><?php echo e($category->name); ?></h6>
                                        <span class="badge bg-primary"><?php echo e($category->children ? $category->children->count() : 0); ?> alt</span>
                                    </div>
                                </div>
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-outline-primary" onclick="event.stopPropagation(); editCategory(<?php echo e($category->id); ?>)">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-outline-danger" onclick="event.stopPropagation(); deleteCategory(<?php echo e($category->id); ?>)">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- 2. Seviye Kategoriler -->
                        <?php if($category->children && $category->children->count() > 0): ?>
                            <div class="subcategories ms-4" id="subcategories-<?php echo e($category->id); ?>" style="display: none;">
                                <?php $__currentLoopData = $category->children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="category-item mb-2" data-id="<?php echo e($child->id); ?>">
                                        <div class="category-card p-2 border rounded cursor-pointer bg-light" onclick="selectCategory(<?php echo e($child->id); ?>)">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div class="d-flex align-items-center">
                                                    <?php if($child->children && $child->children->count() > 0): ?>
                                                        <button class="btn btn-sm btn-outline-secondary me-2" onclick="event.stopPropagation(); toggleArrow(<?php echo e($child->id); ?>)">
                                                            <i class="bi bi-chevron-right" id="arrow-<?php echo e($child->id); ?>"></i>
                                                        </button>
                                                    <?php else: ?>
                                                        <div class="me-4"></div>
                                                    <?php endif; ?>
                                                    <div style="width: 40px; height: 40px; border-radius: 6px; overflow: hidden; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, <?php echo e('#' . substr(md5($child->name), 0, 6)); ?>, <?php echo e('#' . substr(md5($child->name . 'light'), 0, 6)); ?>); flex-shrink: 0; margin-right: 10px;">
                                                        <?php if($child->image && file_exists(public_path('storage/categories/' . $child->image))): ?>
                                                            <img src="<?php echo e($child->image_url); ?>" alt="<?php echo e($child->name); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                                        <?php else: ?>
                                                            <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($child->name)); ?>&size=128&background=<?php echo e(substr(md5($child->name), 0, 6)); ?>&color=fff&bold=true&format=svg" alt="<?php echo e($child->name); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                                        <?php endif; ?>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-1 text-secondary">├─ <?php echo e($child->name); ?></h6>
                                                        <span class="badge bg-info"><?php echo e($child->children ? $child->children->count() : 0); ?> alt</span>
                                                    </div>
                                                </div>
                                                <div class="btn-group btn-group-sm">
                                                    <button class="btn btn-outline-primary" onclick="event.stopPropagation(); editCategory(<?php echo e($child->id); ?>)">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    <button class="btn btn-outline-danger" onclick="event.stopPropagation(); deleteCategory(<?php echo e($child->id); ?>)">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- 3. Seviye Kategoriler -->
                                        <?php if($child->children && $child->children->count() > 0): ?>
                                            <div class="subcategories ms-4" id="subcategories-<?php echo e($child->id); ?>" style="display: none;">
                                                <?php $__currentLoopData = $child->children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $grandchild): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <div class="category-item mb-2" data-id="<?php echo e($grandchild->id); ?>">
                                                        <div class="category-card p-2 border rounded cursor-pointer bg-light" onclick="selectCategory(<?php echo e($grandchild->id); ?>)">
                                                            <div class="d-flex align-items-center justify-content-between">
                                                                <div class="d-flex align-items-center">
                                                                    <?php if($grandchild->children && $grandchild->children->count() > 0): ?>
                                                                        <button class="btn btn-sm btn-outline-secondary me-2" onclick="event.stopPropagation(); toggleArrow(<?php echo e($grandchild->id); ?>)">
                                                                            <i class="bi bi-chevron-right" id="arrow-<?php echo e($grandchild->id); ?>"></i>
                                                                        </button>
                                                                    <?php else: ?>
                                                                        <div class="me-4"></div>
                                                                    <?php endif; ?>
                                                                    <div style="width: 36px; height: 36px; border-radius: 6px; overflow: hidden; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, <?php echo e('#' . substr(md5($grandchild->name), 0, 6)); ?>, <?php echo e('#' . substr(md5($grandchild->name . 'bg'), 0, 6)); ?>); flex-shrink: 0; margin-right: 10px;">
                                                                        <?php if($grandchild->image && file_exists(public_path('storage/categories/' . $grandchild->image))): ?>
                                                                            <img src="<?php echo e($grandchild->image_url); ?>" alt="<?php echo e($grandchild->name); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                                                        <?php else: ?>
                                                                            <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode(substr($grandchild->name, 0, 2))); ?>&size=64&background=<?php echo e(substr(md5($grandchild->name), 0, 6)); ?>&color=fff&bold=true&format=svg&font-size=0.4" alt="<?php echo e($grandchild->name); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                                                        <?php endif; ?>
                                                                    </div>
                                                                    <div>
                                                                        <h6 class="mb-1 text-muted">├─ <?php echo e($grandchild->name); ?></h6>
                                                                        <span class="badge bg-success"><?php echo e($grandchild->children ? $grandchild->children->count() : 0); ?> alt</span>
                                                                    </div>
                                                                </div>
                                                                <div class="btn-group btn-group-sm">
                                                                    <button class="btn btn-outline-primary" onclick="event.stopPropagation(); editCategory(<?php echo e($grandchild->id); ?>)">
                                                                        <i class="bi bi-pencil"></i>
                                                                    </button>
                                                                    <button class="btn btn-outline-danger" onclick="event.stopPropagation(); deleteCategory(<?php echo e($grandchild->id); ?>)">
                                                                        <i class="bi bi-trash"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
            </div>
            
                                                        <!-- 4. Seviye Kategoriler -->
                                                        <?php if($grandchild->children && $grandchild->children->count() > 0): ?>
                                                            <div class="subcategories ms-4" id="subcategories-<?php echo e($grandchild->id); ?>" style="display: none;">
                                                                <?php $__currentLoopData = $grandchild->children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $greatGrandchild): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                    <div class="category-item mb-2" data-id="<?php echo e($greatGrandchild->id); ?>">
                                                                        <div class="category-card p-2 border rounded cursor-pointer bg-light" onclick="selectCategory(<?php echo e($greatGrandchild->id); ?>)">
                                                                            <div class="d-flex align-items-center justify-content-between">
                                                                                <div class="d-flex align-items-center">
                                                                                    <div class="me-4"></div>
                                                                                    <div style="width: 32px; height: 32px; border-radius: 4px; overflow: hidden; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, <?php echo e('#' . substr(md5($greatGrandchild->name), 0, 6)); ?>, <?php echo e('#' . substr(md5($greatGrandchild->name . 'x'), 0, 6)); ?>); flex-shrink: 0; margin-right: 8px;">
                                                                                        <?php if($greatGrandchild->image && file_exists(public_path('storage/categories/' . $greatGrandchild->image))): ?>
                                                                                            <img src="<?php echo e($greatGrandchild->image_url); ?>" alt="<?php echo e($greatGrandchild->name); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                                                                        <?php else: ?>
                                                                                            <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode(substr($greatGrandchild->name, 0, 2))); ?>&size=64&background=<?php echo e(substr(md5($greatGrandchild->name), 0, 6)); ?>&color=fff&bold=true&format=svg&font-size=0.35" alt="<?php echo e($greatGrandchild->name); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                                                                        <?php endif; ?>
                                                                                    </div>
                                                                                    <div>
                                                                                        <h6 class="mb-1 text-muted">├─ <?php echo e($greatGrandchild->name); ?></h6>
                                                                                        <span class="badge bg-warning">0 alt</span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="btn-group btn-group-sm">
                                                                                    <button class="btn btn-outline-primary" onclick="event.stopPropagation(); editCategory(<?php echo e($greatGrandchild->id); ?>)">
                                                                                        <i class="bi bi-pencil"></i>
                                                                                    </button>
                                                                                    <button class="btn btn-outline-danger" onclick="event.stopPropagation(); deleteCategory(<?php echo e($greatGrandchild->id); ?>)">
                                                                                        <i class="bi bi-trash"></i>
                                                                                    </button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</div>

<!-- Category Modal -->
<div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="categoryForm" enctype="multipart/form-data">
            <div class="modal-header">
                    <h5 class="modal-title" id="categoryModalLabel">Yeni Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
                <div class="modal-body">
                    <div class="alert alert-info" id="moveWarning" style="display: none;">
                        <i class="bi bi-info-circle"></i>
                        <strong>Kategori Taşıma:</strong> Üst kategori seçtiğinizde, bu kategori ve tüm alt kategorileri yeni konuma taşınacaktır. Bu işlem geri alınamaz.
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori Adı</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Üst Kategori</label>
                        <select class="form-select" name="parent_id" id="parentSelect" onchange="toggleMoveWarning()">
                            <option value="">Ana Kategori</option>
                            <?php $__currentLoopData = $parentCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $parent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($parent->id); ?>"><?php echo e($parent->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori Resmi</label>
                        <div id="currentImagePreview" style="display: none; margin-bottom: 10px;">
                            <img id="categoryImagePreview" src="" alt="Kategori Resmi" style="max-width: 200px; max-height: 200px; border-radius: 8px; border: 2px solid #e9ecef;">
                            <button type="button" class="btn btn-sm btn-danger ms-2" onclick="removeCurrentImage()">
                                <i class="bi bi-trash"></i> Resmi Kaldır
                            </button>
                        </div>
                        <input type="file" class="form-control" name="image" id="categoryImageInput" accept="image/*" onchange="previewImage(this)">
                        <small class="text-muted">Kategori için görsel yükleyin (JPG, PNG, GIF - Maks. 2MB)</small>
                        <input type="hidden" name="remove_image" id="removeImageFlag" value="0">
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
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-primary">Kaydet</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('styles'); ?>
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
</style>
<?php $__env->stopSection(); ?>

<script>
console.log('=== JAVASCRIPT YÜKLENDİ ===');

let selectedCategoryId = null;

// Resim önizleme fonksiyonu
function previewImage(input) {
    const preview = document.getElementById('categoryImagePreview');
    const previewContainer = document.getElementById('currentImagePreview');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            previewContainer.style.display = 'block';
            document.getElementById('removeImageFlag').value = '0';
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}

// Mevcut resmi kaldır
function removeCurrentImage() {
    const preview = document.getElementById('categoryImagePreview');
    const previewContainer = document.getElementById('currentImagePreview');
    const fileInput = document.getElementById('categoryImageInput');
    
    preview.src = '';
    previewContainer.style.display = 'none';
    fileInput.value = '';
    document.getElementById('removeImageFlag').value = '1';
}

function toggleMoveWarning() {
    const parentSelect = document.getElementById('parentSelect');
    const warning = document.getElementById('moveWarning');
    const isEdit = document.querySelector('#categoryModal .modal-title').textContent === 'Kategori Düzenle';
    
    if (isEdit && parentSelect.value) {
        warning.style.display = 'block';
    } else {
        warning.style.display = 'none';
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

function toggleArrow(categoryId) {
    console.log('toggleArrow çağrıldı:', categoryId);
    const arrow = document.getElementById(`arrow-${categoryId}`);
    const subcategories = document.getElementById(`subcategories-${categoryId}`);
    
    if (arrow && subcategories) {
        if (arrow.classList.contains('bi-chevron-right')) {
            // Aç
            arrow.classList.remove('bi-chevron-right');
            arrow.classList.add('bi-chevron-down');
            subcategories.style.display = 'block';
        } else {
            // Kapat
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
}

function expandAll() {
    console.log('Tüm kategoriler açılıyor...');
    
    // Tüm okları açık duruma getir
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
    
    // Modalı aç
    try {
        const modal = new bootstrap.Modal(modalElement);
        console.log('Modal instance oluşturuldu:', modal);
        modal.show();
        console.log('Modal açıldı');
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
    const parentSelect = document.querySelector('select[name="parent_id"]');
    const activeSelect = document.querySelector('select[name="is_active"]');
    const imageInput = document.getElementById('categoryImageInput');
    const imagePreview = document.getElementById('currentImagePreview');
    
    if (nameInput) nameInput.value = '';
    if (descTextarea) descTextarea.value = '';
    if (sortInput) sortInput.value = '1';
    if (parentSelect) parentSelect.value = '';
    if (activeSelect) activeSelect.value = '1';
    if (imageInput) imageInput.value = '';
    if (imagePreview) imagePreview.style.display = 'none';
    document.getElementById('removeImageFlag').value = '0';
    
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
    
    // Modalı aç
    try {
        const modal = new bootstrap.Modal(modalElement);
        console.log('Modal instance oluşturuldu:', modal);
        modal.show();
        console.log('Modal açıldı');
    } catch (error) {
        console.error('Modal açılırken hata:', error);
        alert('Modal açılırken hata: ' + error.message);
        return;
    }
    
    // Form başlığını değiştir
    const titleElement = document.querySelector('#categoryModal .modal-title');
    if (titleElement) {
        titleElement.textContent = 'Kategori Düzenle';
        console.log('Modal başlığı değiştirildi');
    } else {
        console.error('Modal başlığı bulunamadı!');
    }
    
    // Form alanlarını doldur (AJAX ile kategori bilgilerini getir)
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
            console.log('Response headers:', response.headers);
            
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
            if (data.success) {
                const category = data.data;
                console.log('Kategori verisi:', category);
                
                // Form alanlarını doldur
                const nameInput = document.querySelector('input[name="name"]');
                const descTextarea = document.querySelector('textarea[name="description"]');
                const sortInput = document.querySelector('input[name="sort_order"]');
                const parentSelect = document.querySelector('select[name="parent_id"]');
                const activeSelect = document.querySelector('select[name="is_active"]');
                const imagePreview = document.getElementById('categoryImagePreview');
                const imagePreviewContainer = document.getElementById('currentImagePreview');
                
                if (nameInput) nameInput.value = category.name || '';
                if (descTextarea) descTextarea.value = category.description || '';
                if (sortInput) sortInput.value = category.sort_order || 1;
                if (parentSelect) parentSelect.value = category.parent_id || '';
                if (activeSelect) activeSelect.value = category.is_active ? '1' : '0';
                
                // Resim göster
                if (category.image && category.image_url) {
                    imagePreview.src = category.image_url;
                    imagePreviewContainer.style.display = 'block';
                } else {
                    imagePreview.src = '';
                    imagePreviewContainer.style.display = 'none';
                }
                document.getElementById('removeImageFlag').value = '0';
                
                       // Form action'ını güncelle
                       const form = document.getElementById('categoryForm');
                       if (form) {
                           form.action = `/admin/categories/${id}`;
                           form.method = 'PUT';
                           console.log('Form güncellendi:', form.action, form.method);
                           
                           // Store the category ID for later use
                           form.dataset.categoryId = id;
                           console.log('Category ID stored in form dataset:', form.dataset.categoryId);
                       }
                       
                       // Show move warning if parent is selected
                       setTimeout(() => {
                           toggleMoveWarning();
                       }, 100);
                       
                       console.log('Form alanları dolduruldu');
            } else {
                console.error('API hatası:', data);
                alert('Kategori bilgileri alınamadı: ' + (data.message || 'Bilinmeyen hata'));
            }
        })
        .catch(error => {
            console.error('Fetch hatası:', error);
            alert('Kategori bilgileri alınırken hata oluştu: ' + error.message);
        });
}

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

// Form submission
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM yüklendi, form event listener ekleniyor...');
    
    const form = document.getElementById('categoryForm');
    console.log('Form element:', form);
    
    if (form) {
        console.log('Form bulundu, event listener ekleniyor...');
        
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            console.log('Form submit eventi tetiklendi...');
            console.log('Form action:', form.action);
            console.log('Form method:', form.method);
            
            const formData = new FormData(form);
            console.log('FormData oluşturuldu');
            
            // FormData içeriğini logla
            for (let [key, value] of formData.entries()) {
                console.log(key + ': ' + value);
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
            
            fetch(url, {
                method: 'POST', // Always use POST for form submissions with method spoofing
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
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
                if (data.success) {
                    alert(isEdit ? 'Kategori başarıyla güncellendi!' : 'Kategori başarıyla oluşturuldu!');
                    location.reload();
                } else {
                    alert('Hata: ' + (data.message || 'Bilinmeyen hata'));
                }
            })
            .catch(error => {
                console.error('Fetch hatası:', error);
                alert('İşlem sırasında hata oluştu: ' + error.message);
            });
        });

        console.log('Form event listener eklendi');
    } else {
        console.error('Form element bulunamadı!');
    }
});
</script>


<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ticaret\resources\views/admin/categories.blade.php ENDPATH**/ ?>