

<?php $__env->startSection('title', 'Kargo Yönetimi'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-0">Kargo Yönetimi</h2>
            <p class="text-muted mb-0">Kargo şirketlerini ve fiyatlandırmalarını yönetin</p>
        </div>
        <a href="<?php echo e(route('admin.carriers.create')); ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Yeni Kargo Şirketi
        </a>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i><?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i><?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Kargo Şirketleri Listesi -->
    <div class="card">
        <div class="card-body">
            <?php if($carriers->count() > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Ad</th>
                                <th>Kod</th>
                                <th>Fiyatlandırma Tipi</th>
                                <th>Temel Fiyat</th>
                                <th>Durum</th>
                                <th>Sıralama</th>
                                <th>İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $carriers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $carrier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($carrier->id); ?></td>
                                    <td>
                                        <strong><?php echo e($carrier->name); ?></strong>
                                        <?php if($carrier->logo): ?>
                                            <img src="<?php echo e($carrier->logo); ?>" alt="<?php echo e($carrier->name); ?>" class="ms-2" style="max-height: 30px;">
                                        <?php endif; ?>
                                    </td>
                                    <td><code><?php echo e($carrier->code); ?></code></td>
                                    <td>
                                        <?php switch($carrier->pricing_type):
                                            case ('desi'): ?> Desi <?php break; ?>
                                            <?php case ('kg'): ?> KG <?php break; ?>
                                            <?php case ('fixed'): ?> Sabit <?php break; ?>
                                            <?php case ('desi_kg'): ?> Desi + KG <?php break; ?>
                                        <?php endswitch; ?>
                                    </td>
                                    <td><?php echo e(number_format($carrier->base_price, 2)); ?> ₺</td>
                                    <td>
                                        <?php if($carrier->is_active): ?>
                                            <span class="badge bg-success">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Pasif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo e($carrier->sort_order); ?></td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="<?php echo e(route('admin.carriers.edit', $carrier->id)); ?>" class="btn btn-outline-primary" title="Düzenle">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="<?php echo e(route('admin.carriers.destroy', $carrier->id)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Bu kargo şirketini silmek istediğinizden emin misiniz?');">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn btn-outline-danger" title="Sil">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-truck fs-1 text-muted"></i>
                    <p class="text-muted mt-3">Henüz kargo şirketi eklenmemiş.</p>
                    <a href="<?php echo e(route('admin.carriers.create')); ?>" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i>İlk Kargo Şirketini Ekle
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ticaret\resources\views/admin/carriers/index.blade.php ENDPATH**/ ?>