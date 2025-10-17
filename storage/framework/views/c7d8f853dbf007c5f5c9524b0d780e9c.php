

<?php $__env->startSection('title', 'Ürün Yönetimi'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-0">Ürün Yönetimi</h2>
            <p class="text-muted mb-0">Ürünleri düzenleyin ve yönetin</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Toplam Ürün</h6>
                            <h3 class="mb-0"><?php echo e($products->total()); ?></h3>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-box fs-1"></i>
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
                            <h6 class="card-title">Aktif Ürün</h6>
                            <h3 class="mb-0"><?php echo e($products->where('is_active', true)->count()); ?></h3>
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
                            <h6 class="card-title">Stokta Yok</h6>
                            <h3 class="mb-0"><?php echo e($products->where('stock_quantity', 0)->count()); ?></h3>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-exclamation-triangle fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Öne Çıkan</h6>
                            <h3 class="mb-0"><?php echo e($products->where('is_featured', true)->count()); ?></h3>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-star fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('admin.products')); ?>">
                <div class="row">
                    <div class="col-md-3">
                        <label class="form-label">Arama</label>
                        <input type="text" name="search" class="form-control" placeholder="Ürün adı, SKU..." value="<?php echo e(request('search')); ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Kategori</label>
                        <select name="category_id" class="form-select">
                            <option value="">Tümü</option>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($category->id); ?>" <?php echo e(request('category_id') == $category->id ? 'selected' : ''); ?>>
                                    <?php echo e($category->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Durum</label>
                        <select name="status" class="form-select">
                            <option value="">Tümü</option>
                            <option value="active" <?php echo e(request('status') == 'active' ? 'selected' : ''); ?>>Aktif</option>
                            <option value="inactive" <?php echo e(request('status') == 'inactive' ? 'selected' : ''); ?>>Pasif</option>
                            <option value="out_of_stock" <?php echo e(request('status') == 'out_of_stock' ? 'selected' : ''); ?>>Stokta Yok</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Fiyat Aralığı</label>
                        <div class="input-group">
                            <input type="number" name="min_price" class="form-control" placeholder="Min" value="<?php echo e(request('min_price')); ?>">
                            <input type="number" name="max_price" class="form-control" placeholder="Max" value="<?php echo e(request('max_price')); ?>">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search"></i> Filtrele
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Products Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Ürün Listesi</h5>
            <div class="btn-group">
                <button type="button" class="btn btn-outline-primary" onclick="exportProducts()">
                    <i class="bi bi-download"></i> Dışa Aktar
                </button>
                <button type="button" class="btn btn-primary" onclick="addProduct()">
                    <i class="bi bi-plus"></i> Yeni Ürün
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Görsel</th>
                            <th>Ürün</th>
                            <th>Kategori</th>
                            <th>Fiyat</th>
                            <th>Stok</th>
                            <th>Durum</th>
                            <th>Tarih</th>
                            <th>İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <?php if($product->main_image): ?>
                                    <img src="<?php echo e($product->main_image); ?>" alt="<?php echo e($product->name); ?>" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                        <i class="bi bi-image text-muted"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div>
                                    <strong><?php echo e($product->name ?? 'Ürün Adı Yok'); ?></strong>
                                    <?php if($product->sku): ?>
                                        <br><small class="text-muted">SKU: <?php echo e($product->sku); ?></small>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <?php if($product->category): ?>
                                    <span class="badge bg-info"><?php echo e($product->category->name); ?></span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong>₺<?php echo e(number_format($product->price ?? 0, 2)); ?></strong>
                                <?php if($product->compare_price && $product->compare_price > $product->price): ?>
                                    <br><small class="text-muted text-decoration-line-through">₺<?php echo e(number_format($product->compare_price, 2)); ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-<?php echo e(($product->stock_quantity ?? 0) > 0 ? 'success' : 'danger'); ?>">
                                    <?php echo e($product->stock_quantity ?? 0); ?>

                                </span>
                            </td>
                            <td>
                                <div>
                                    <span class="badge bg-<?php echo e($product->is_active ? 'success' : 'danger'); ?>">
                                        <?php echo e($product->is_active ? 'Aktif' : 'Pasif'); ?>

                                    </span>
                                    <?php if($product->is_featured): ?>
                                        <br><span class="badge bg-warning mt-1">Öne Çıkan</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td><?php echo e($product->created_at ? $product->created_at->format('d.m.Y') : '-'); ?></td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="viewProduct(<?php echo e($product->id); ?>)">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="editProduct(<?php echo e($product->id); ?>)">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteProduct(<?php echo e($product->id); ?>)">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">Ürün bulunamadı</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination Bottom -->
    <?php if($products->hasPages()): ?>
        <div class="d-flex justify-content-center mt-4">
            <?php echo e($products->appends(request()->query())->links()); ?>

        </div>
    <?php endif; ?>
</div>

<script>
    function viewProduct(id) {
        alert('Ürün detayları yakında eklenecek. ID: ' + id);
    }

    function editProduct(id) {
        alert('Ürün düzenleme yakında eklenecek. ID: ' + id);
    }

    function deleteProduct(id) {
        if (confirm('Bu ürünü silmek istediğinizden emin misiniz?')) {
            alert('Ürün silme yakında eklenecek. ID: ' + id);
        }
    }

    function addProduct() {
        alert('Yeni ürün ekleme yakında eklenecek.');
    }

    function exportProducts() {
        alert('Ürün dışa aktarma yakında eklenecek.');
    }
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ticaret\resources\views/admin/products/index.blade.php ENDPATH**/ ?>