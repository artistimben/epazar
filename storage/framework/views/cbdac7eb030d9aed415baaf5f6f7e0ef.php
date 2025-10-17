

<?php $__env->startSection('title', 'Promosyon & Kampanya Yönetimi'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Promosyon & Kampanya Yönetimi</h2>
        <a href="<?php echo e(route('vendor.promotions.create')); ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> Yeni Kampanya
        </a>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6>Aktif Kampanyalar</h6>
                    <h3 class="mb-0"><?php echo e($activeCount); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h6>Süresi Dolmuş</h6>
                    <h3 class="mb-0"><?php echo e($expiredCount); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6>Toplam Kullanım</h6>
                    <h3 class="mb-0"><?php echo e($totalUsages); ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row">
                <div class="col-md-4">
                    <label>Durum</label>
                    <select name="status" class="form-control">
                        <option value="">Tümü</option>
                        <option value="active" <?php echo e(request('status') == 'active' ? 'selected' : ''); ?>>Aktif</option>
                        <option value="expired" <?php echo e(request('status') == 'expired' ? 'selected' : ''); ?>>Süresi Dolmuş</option>
                        <option value="inactive" <?php echo e(request('status') == 'inactive' ? 'selected' : ''); ?>>Pasif</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary form-control">Filtrele</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Promotions Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Kampanya Adı</th>
                            <th>Kod</th>
                            <th>Tür</th>
                            <th>İndirim</th>
                            <th>Kullanım</th>
                            <th>Süre</th>
                            <th>Durum</th>
                            <th>İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $promotions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $promotion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><strong><?php echo e($promotion->name); ?></strong></td>
                            <td><code><?php echo e($promotion->code); ?></code></td>
                            <td>
                                <span class="badge bg-info"><?php echo e($promotion->type_label); ?></span>
                            </td>
                            <td>
                                <?php if($promotion->type == 'percentage'): ?>
                                    %<?php echo e($promotion->discount_value); ?>

                                <?php elseif($promotion->type == 'fixed_amount'): ?>
                                    <?php echo e(number_format($promotion->discount_value, 2)); ?> ₺
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php echo e($promotion->used_count); ?>

                                <?php if($promotion->usage_limit): ?>
                                    / <?php echo e($promotion->usage_limit); ?>

                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($promotion->starts_at): ?>
                                    <?php echo e($promotion->starts_at->format('d.m.Y')); ?>

                                <?php else: ?>
                                    -
                                <?php endif; ?>
                                /
                                <?php if($promotion->expires_at): ?>
                                    <?php echo e($promotion->expires_at->format('d.m.Y')); ?>

                                <?php else: ?>
                                    ∞
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($promotion->isValid()): ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php elseif($promotion->expires_at && $promotion->expires_at->isPast()): ?>
                                    <span class="badge bg-danger">Süresi Doldu</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Pasif</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="<?php echo e(route('vendor.promotions.edit', $promotion->id)); ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?php echo e(route('vendor.promotions.usages', $promotion->id)); ?>" class="btn btn-sm btn-info">
                                        <i class="fas fa-chart-bar"></i>
                                    </a>
                                    <form method="POST" action="<?php echo e(route('vendor.promotions.toggle', $promotion->id)); ?>" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn btn-sm btn-warning">
                                            <i class="fas fa-toggle-<?php echo e($promotion->is_active ? 'on' : 'off'); ?>"></i>
                                        </button>
                                    </form>
                                    <form method="POST" action="<?php echo e(route('vendor.promotions.destroy', $promotion->id)); ?>" class="d-inline" onsubmit="return confirm('Silmek istediğinizden emin misiniz?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="text-center">Henüz kampanya bulunmuyor.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <?php echo e($promotions->links()); ?>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('vendor.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ticaret\resources\views/vendor/promotions/index.blade.php ENDPATH**/ ?>