

<?php $__env->startSection('title', 'XML İçe Aktarma'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">XML İçe Aktarma</h2>
                    <p class="text-muted mb-0">Diğer sistemlerden XML dosyası ile ürün ve kategori içe aktarın</p>
                </div>
                <div>
                    <a href="<?php echo e(route('vendor.xml-import.advanced')); ?>" class="btn btn-primary me-2">
                        <i class="bi bi-gear me-2"></i>Gelişmiş Import
                    </a>
                    <a href="<?php echo e(route('vendor.xml-import.history')); ?>" class="btn btn-outline-primary">
                        <i class="bi bi-clock-history me-2"></i>Geçmiş
                    </a>
                </div>
            </div>

            <!-- Upload Form -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-upload me-2"></i>XML Dosyası Yükle
                    </h5>
                </div>
                <div class="card-body">
                    <form action="<?php echo e(route('vendor.xml-import.upload')); ?>" method="POST" enctype="multipart/form-data" id="xmlUploadForm">
                        <?php echo csrf_field(); ?>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="xml_file" class="form-label">XML Dosyası</label>
                                    <input type="file" class="form-control <?php $__errorArgs = ['xml_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                           id="xml_file" name="xml_file" accept=".xml" required>
                                    <?php $__errorArgs = ['xml_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    <small class="form-text text-muted">Maksimum 10MB, sadece XML dosyaları</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="import_type" class="form-label">İçe Aktarma Türü</label>
                                    <select class="form-select <?php $__errorArgs = ['import_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                            id="import_type" name="import_type" required>
                                        <option value="">Tür Seçin</option>
                                        <option value="products">Sadece Ürünler</option>
                                        <option value="categories">Sadece Kategoriler</option>
                                        <option value="full">Tam İçe Aktarma</option>
                                    </select>
                                    <?php $__errorArgs = ['import_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="auto_activate" name="auto_activate" value="1">
                                    <label class="form-check-label" for="auto_activate">
                                        İçe aktarılan ürünleri otomatik aktif et
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="update_existing" name="update_existing" value="1">
                                    <label class="form-check-label" for="update_existing">
                                        Mevcut ürünleri güncelle (SKU bazında)
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <a href="<?php echo e(route('vendor.xml-import.template', 'products')); ?>" class="btn btn-outline-secondary me-2">
                                    <i class="bi bi-download me-2"></i>Ürün Şablonu
                                </a>
                                <a href="<?php echo e(route('vendor.xml-import.template', 'categories')); ?>" class="btn btn-outline-secondary">
                                    <i class="bi bi-download me-2"></i>Kategori Şablonu
                                </a>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-upload me-2"></i>XML'i İçe Aktar
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Recent Imports -->
            <?php if($imports->count() > 0): ?>
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-clock-history me-2"></i>Son İçe Aktarma İşlemleri
                    </h5>
                </div>
                <div class="card-body">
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
                                            <span><?php echo e($import->original_filename); ?></span>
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
                                    <td><?php echo e($import->total_items); ?></td>
                                    <td>
                                        <span class="text-success"><?php echo e($import->successful_items); ?></span>
                                    </td>
                                    <td>
                                        <?php if($import->failed_items > 0): ?>
                                            <span class="text-danger"><?php echo e($import->failed_items); ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">0</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo e(\Carbon\Carbon::parse($import->created_at)->format('d.m.Y H:i')); ?></td>
                                    <td>
                                        <a href="<?php echo e(route('vendor.xml-import.show', $import->id)); ?>" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="bi bi-file-earmark-xml display-1 text-muted mb-3"></i>
                    <h5 class="text-muted">Henüz XML içe aktarma işlemi yapılmamış</h5>
                    <p class="text-muted">Yukarıdaki formu kullanarak ilk XML dosyanızı yükleyin</p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Progress Modal -->
<div class="modal fade" id="progressModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">XML İçe Aktarma</h5>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Yükleniyor...</span>
                    </div>
                </div>
                <p class="text-center mb-0">XML dosyanız işleniyor, lütfen bekleyin...</p>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
document.getElementById('xmlUploadForm').addEventListener('submit', function(e) {
    const progressModal = new bootstrap.Modal(document.getElementById('progressModal'));
    progressModal.show();
});

// Auto-refresh for processing imports
setInterval(function() {
    const processingRows = document.querySelectorAll('.badge.bg-warning');
    if (processingRows.length > 0) {
        location.reload();
    }
}, 5000);
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('vendor.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ticaret\resources\views/vendor/xml-import/index.blade.php ENDPATH**/ ?>