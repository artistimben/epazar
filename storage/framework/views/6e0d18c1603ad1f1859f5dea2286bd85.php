

<?php $__env->startSection('title', 'XML İçe Aktarma Geçmişi'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">XML İçe Aktarma Geçmişi</h2>
                    <p class="text-muted mb-0">Tüm XML içe aktarma işlemlerinizi görüntüleyin</p>
                </div>
                <a href="<?php echo e(route('vendor.xml-import.index')); ?>" class="btn btn-primary">
                    <i class="bi bi-plus me-2"></i>Yeni İçe Aktarma
                </a>
            </div>

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="mb-0"><?php echo e($imports->total()); ?></h4>
                                    <small>Toplam İşlem</small>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-file-earmark-xml display-6"></i>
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
                                    <h4 class="mb-0"><?php echo e($imports->where('status', 'completed')->count()); ?></h4>
                                    <small>Başarılı</small>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-check-circle display-6"></i>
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
                                    <h4 class="mb-0"><?php echo e($imports->where('status', 'processing')->count()); ?></h4>
                                    <small>İşleniyor</small>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-hourglass-split display-6"></i>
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
                                    <h4 class="mb-0"><?php echo e($imports->where('status', 'failed')->count()); ?></h4>
                                    <small>Başarısız</small>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-x-circle display-6"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label for="status" class="form-label">Durum</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">Tümü</option>
                                <option value="processing" <?php echo e(request('status') === 'processing' ? 'selected' : ''); ?>>İşleniyor</option>
                                <option value="completed" <?php echo e(request('status') === 'completed' ? 'selected' : ''); ?>>Tamamlandı</option>
                                <option value="failed" <?php echo e(request('status') === 'failed' ? 'selected' : ''); ?>>Başarısız</option>
                                <option value="cancelled" <?php echo e(request('status') === 'cancelled' ? 'selected' : ''); ?>>İptal Edildi</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="import_type" class="form-label">Tür</label>
                            <select class="form-select" id="import_type" name="import_type">
                                <option value="">Tümü</option>
                                <option value="products" <?php echo e(request('import_type') === 'products' ? 'selected' : ''); ?>>Ürünler</option>
                                <option value="categories" <?php echo e(request('import_type') === 'categories' ? 'selected' : ''); ?>>Kategoriler</option>
                                <option value="full" <?php echo e(request('import_type') === 'full' ? 'selected' : ''); ?>>Tam İçe Aktarma</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="date_from" class="form-label">Başlangıç Tarihi</label>
                            <input type="date" class="form-control" id="date_from" name="date_from" 
                                   value="<?php echo e(request('date_from')); ?>">
                        </div>
                        <div class="col-md-3">
                            <label for="date_to" class="form-label">Bitiş Tarihi</label>
                            <input type="date" class="form-control" id="date_to" name="date_to" 
                                   value="<?php echo e(request('date_to')); ?>">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="bi bi-search me-2"></i>Filtrele
                            </button>
                            <a href="<?php echo e(route('vendor.xml-import.history')); ?>" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-clockwise me-2"></i>Temizle
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Import History Table -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-clock-history me-2"></i>İçe Aktarma Geçmişi
                    </h5>
                </div>
                <div class="card-body">
                    <?php if($imports->count() > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Dosya Adı</th>
                                    <th>Tür</th>
                                    <th>Durum</th>
                                    <th>Toplam</th>
                                    <th>Başarılı</th>
                                    <th>Başarısız</th>
                                    <th>İşlem Süresi</th>
                                    <th>Tarih</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $imports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $import): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-file-earmark-xml text-primary me-2"></i>
                                            <div>
                                                <div class="fw-medium"><?php echo e($import->original_filename); ?></div>
                                                <small class="text-muted"><?php echo e($import->filename); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">
                                            <?php switch($import->import_type):
                                                case ('products'): ?> Ürünler <?php break; ?>
                                                <?php case ('categories'): ?> Kategoriler <?php break; ?>
                                                <?php case ('full'): ?> Tam İçe Aktarma <?php break; ?>
                                            <?php endswitch; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php switch($import->status):
                                            case ('processing'): ?>
                                                <span class="badge bg-warning">
                                                    <i class="bi bi-hourglass-split me-1"></i>İşleniyor
                                                </span>
                                                <?php break; ?>
                                            <?php case ('completed'): ?>
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-circle me-1"></i>Tamamlandı
                                                </span>
                                                <?php break; ?>
                                            <?php case ('failed'): ?>
                                                <span class="badge bg-danger">
                                                    <i class="bi bi-x-circle me-1"></i>Başarısız
                                                </span>
                                                <?php break; ?>
                                            <?php case ('cancelled'): ?>
                                                <span class="badge bg-secondary">
                                                    <i class="bi bi-stop-circle me-1"></i>İptal Edildi
                                                </span>
                                                <?php break; ?>
                                        <?php endswitch; ?>
                                    </td>
                                    <td>
                                        <span class="fw-medium"><?php echo e($import->total_items); ?></span>
                                    </td>
                                    <td>
                                        <span class="text-success fw-medium"><?php echo e($import->successful_items); ?></span>
                                    </td>
                                    <td>
                                        <?php if($import->failed_items > 0): ?>
                                            <span class="text-danger fw-medium"><?php echo e($import->failed_items); ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">0</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($import->status === 'completed' || $import->status === 'failed'): ?>
                                            <?php
                                                $updatedAt = \Carbon\Carbon::parse($import->updated_at);
                                                $createdAt = \Carbon\Carbon::parse($import->created_at);
                                                $duration = $updatedAt->diffInSeconds($createdAt);
                                                $minutes = floor($duration / 60);
                                                $seconds = $duration % 60;
                                            ?>
                                            <small class="text-muted">
                                                <?php echo e($minutes > 0 ? $minutes . 'dk ' : ''); ?><?php echo e($seconds); ?>sn
                                            </small>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="fw-medium"><?php echo e($import->created_at->format('d.m.Y')); ?></div>
                                            <small class="text-muted"><?php echo e($import->created_at->format('H:i:s')); ?></small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="<?php echo e(route('vendor.xml-import.show', $import->id)); ?>" 
                                               class="btn btn-outline-primary" title="Detayları Görüntüle">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <?php if($import->status === 'completed' && $import->successful_items > 0): ?>
                                                <?php if($import->import_type === 'products' || $import->import_type === 'full'): ?>
                                                <a href="<?php echo e(route('vendor.products')); ?>" 
                                                   class="btn btn-outline-success" title="Ürünleri Görüntüle">
                                                    <i class="bi bi-box"></i>
                                                </a>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        <?php echo e($imports->appends(request()->query())->links()); ?>

                    </div>
                    <?php else: ?>
                    <div class="text-center py-5">
                        <i class="bi bi-file-earmark-xml display-1 text-muted mb-3"></i>
                        <h5 class="text-muted">Henüz XML içe aktarma işlemi yapılmamış</h5>
                        <p class="text-muted">İlk XML dosyanızı yüklemek için yeni içe aktarma sayfasına gidin</p>
                        <a href="<?php echo e(route('vendor.xml-import.index')); ?>" class="btn btn-primary">
                            <i class="bi bi-plus me-2"></i>Yeni İçe Aktarma
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
// Auto-refresh for processing imports
setInterval(function() {
    const processingRows = document.querySelectorAll('.badge.bg-warning');
    if (processingRows.length > 0) {
        location.reload();
    }
}, 10000);
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('vendor.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ticaret\resources\views/vendor/xml-import/history.blade.php ENDPATH**/ ?>