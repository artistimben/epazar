

<?php $__env->startSection('title', 'Kategori Özellikleri'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">
                        <i class="bi bi-tags me-2"></i>Kategori Özellikleri
                    </h3>
                    <a href="<?php echo e(route('admin.category-attributes.create')); ?>" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Yeni Özellik
                    </a>
                </div>
                
                <div class="card-body">
                    <!-- Filtreler -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <select class="form-select" id="categoryFilter" onchange="filterTable()">
                                <option value="">Tüm Kategoriler</option>
                                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($category->id); ?>" 
                                        <?php echo e(request('category_id') == $category->id ? 'selected' : ''); ?>>
                                        <?php echo e($category->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" id="typeFilter" onchange="filterTable()">
                                <option value="">Tüm Tipler</option>
                                <option value="text" <?php echo e(request('type') == 'text' ? 'selected' : ''); ?>>Metin</option>
                                <option value="number" <?php echo e(request('type') == 'number' ? 'selected' : ''); ?>>Sayı</option>
                                <option value="select" <?php echo e(request('type') == 'select' ? 'selected' : ''); ?>>Seçim (Tek)</option>
                                <option value="multiselect" <?php echo e(request('type') == 'multiselect' ? 'selected' : ''); ?>>Seçim (Çoklu)</option>
                                <option value="color" <?php echo e(request('type') == 'color' ? 'selected' : ''); ?>>Renk</option>
                                <option value="size" <?php echo e(request('type') == 'size' ? 'selected' : ''); ?>>Beden</option>
                                <option value="boolean" <?php echo e(request('type') == 'boolean' ? 'selected' : ''); ?>>Evet/Hayır</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" id="statusFilter" onchange="filterTable()">
                                <option value="">Tüm Durumlar</option>
                                <option value="1" <?php echo e(request('is_active') == '1' ? 'selected' : ''); ?>>Aktif</option>
                                <option value="0" <?php echo e(request('is_active') == '0' ? 'selected' : ''); ?>>Pasif</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-outline-secondary" onclick="clearFilters()">
                                <i class="bi bi-x-circle me-2"></i>Temizle
                            </button>
                        </div>
                    </div>

                    <!-- Tablo -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Kategori</th>
                                    <th>Özellik Adı</th>
                                    <th>Tip</th>
                                    <th>Birim</th>
                                    <th>Zorunlu</th>
                                    <th>Varyant</th>
                                    <th>Filtreleme</th>
                                    <th>Sıralama</th>
                                    <th>Durum</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $attributes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attribute): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td><?php echo e($attribute->id); ?></td>
                                        <td>
                                            <span class="badge bg-info"><?php echo e($attribute->category->name); ?></span>
                                        </td>
                                        <td>
                                            <strong><?php echo e($attribute->name); ?></strong>
                                            <br>
                                            <small class="text-muted"><?php echo e($attribute->slug); ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                <?php echo e(\App\Models\CategoryAttribute::getTypeOptions()[$attribute->type] ?? $attribute->type); ?>

                                            </span>
                                        </td>
                                        <td><?php echo e($attribute->unit ?? '-'); ?></td>
                                        <td>
                                            <?php if($attribute->is_required): ?>
                                                <span class="badge bg-danger">Evet</span>
                                            <?php else: ?>
                                                <span class="badge bg-light text-dark">Hayır</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($attribute->is_variant): ?>
                                                <span class="badge bg-warning">Evet</span>
                                            <?php else: ?>
                                                <span class="badge bg-light text-dark">Hayır</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($attribute->is_filterable): ?>
                                                <span class="badge bg-success">Evet</span>
                                            <?php else: ?>
                                                <span class="badge bg-light text-dark">Hayır</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo e($attribute->sort_order); ?></td>
                                        <td>
                                            <?php if($attribute->is_active): ?>
                                                <span class="badge bg-success">Aktif</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Pasif</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="<?php echo e(route('admin.category-attributes.show', $attribute)); ?>" 
                                                   class="btn btn-sm btn-outline-info" title="Görüntüle">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="<?php echo e(route('admin.category-attributes.edit', $attribute)); ?>" 
                                                   class="btn btn-sm btn-outline-primary" title="Düzenle">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="<?php echo e(route('admin.category-attributes.destroy', $attribute)); ?>" 
                                                      method="POST" class="d-inline" 
                                                      onsubmit="return confirm('Bu özelliği silmek istediğinizden emin misiniz?')">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Sil">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="11" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="bi bi-inbox display-4 d-block mb-3"></i>
                                                Henüz kategori özelliği bulunmuyor.
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <?php if($attributes->hasPages()): ?>
                        <div class="d-flex justify-content-center mt-4">
                            <?php echo e($attributes->appends(request()->query())->links()); ?>

                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function filterTable() {
    const categoryId = document.getElementById('categoryFilter').value;
    const type = document.getElementById('typeFilter').value;
    const status = document.getElementById('statusFilter').value;
    
    const url = new URL(window.location);
    url.searchParams.set('category_id', categoryId);
    url.searchParams.set('type', type);
    url.searchParams.set('is_active', status);
    
    window.location.href = url.toString();
}

function clearFilters() {
    document.getElementById('categoryFilter').value = '';
    document.getElementById('typeFilter').value = '';
    document.getElementById('statusFilter').value = '';
    filterTable();
}
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ticaret\resources\views/admin/category-attributes/index.blade.php ENDPATH**/ ?>