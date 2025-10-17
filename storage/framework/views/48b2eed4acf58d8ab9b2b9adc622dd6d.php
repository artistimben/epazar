

<?php $__env->startSection('title', 'Rol Yönetimi'); ?>
<?php $__env->startSection('page-title', 'Rol Yönetimi'); ?>
<?php $__env->startSection('page-subtitle', 'Kullanıcı rollerini yönetin'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Roller</h5>
                <a href="<?php echo e(route('admin.roles.create')); ?>" class="btn btn-trendyol">
                    <i class="bi bi-plus-circle me-2"></i>Yeni Rol
                </a>
            </div>
            <div class="card-body">
                <?php if(count($roles) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Rol Adı</th>
                                    <th>Görünen Ad</th>
                                    <th>Açıklama</th>
                                    <th>Kullanıcı Sayısı</th>
                                    <th>Yetkiler</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <strong><?php echo e(ucfirst($role['name'])); ?></strong>
                                        <br><small class="text-muted"><?php echo e($role['name']); ?></small>
                                    </td>
                                    <td><?php echo e($role['display_name']); ?></td>
                                    <td><?php echo e($role['description']); ?></td>
                                    <td>
                                        <span class="badge bg-primary"><?php echo e($role['user_count']); ?> kullanıcı</span>
                                    </td>
                                    <td>
                                        <?php if($role['name'] === 'admin'): ?>
                                            <span class="badge bg-danger">Tam Yetki</span>
                                        <?php elseif($role['name'] === 'vendor'): ?>
                                            <span class="badge bg-warning">Satıcı Yetkileri</span>
                                        <?php else: ?>
                                            <span class="badge bg-info">Müşteri Yetkileri</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="<?php echo e(route('admin.roles.edit', $role['id'])); ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <?php if($role['name'] !== 'admin'): ?>
                                                <form action="<?php echo e(route('admin.roles.destroy', $role['id'])); ?>" method="POST" class="d-inline">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                            onclick="return confirm('Bu rolü silmek istediğinizden emin misiniz?')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="bi bi-shield-check display-1 text-muted"></i>
                        <h5 class="mt-3">Henüz rol bulunmuyor</h5>
                        <p class="text-muted">İlk rolünüzü oluşturmak için yukarıdaki butona tıklayın.</p>
                        <a href="<?php echo e(route('admin.roles.create')); ?>" class="btn btn-trendyol">
                            <i class="bi bi-plus-circle me-2"></i>Rol Oluştur
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Role Permissions Info -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Rol Yetkileri</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="border rounded p-3">
                            <h6 class="text-danger"><i class="bi bi-shield-fill-check me-2"></i>Administrator</h6>
                            <ul class="list-unstyled small">
                                <li>✓ Tüm admin paneli erişimi</li>
                                <li>✓ Kullanıcı yönetimi</li>
                                <li>✓ Sistem ayarları</li>
                                <li>✓ Raporlar ve analitik</li>
                                <li>✓ Rol yönetimi</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="border rounded p-3">
                            <h6 class="text-warning"><i class="bi bi-shop me-2"></i>Satıcı</h6>
                            <ul class="list-unstyled small">
                                <li>✓ Ürün yönetimi</li>
                                <li>✓ Sipariş takibi</li>
                                <li>✓ Stok yönetimi</li>
                                <li>✓ Satış raporları</li>
                                <li>✗ Kullanıcı yönetimi</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="border rounded p-3">
                            <h6 class="text-info"><i class="bi bi-person me-2"></i>Müşteri</h6>
                            <ul class="list-unstyled small">
                                <li>✓ Profil yönetimi</li>
                                <li>✓ Sipariş geçmişi</li>
                                <li>✓ Favoriler</li>
                                <li>✓ Değerlendirmeler</li>
                                <li>✗ Admin erişimi</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ticaret\resources\views/admin/roles/index.blade.php ENDPATH**/ ?>